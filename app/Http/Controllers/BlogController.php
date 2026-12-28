<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Blog;
use App\Models\Category;
use App\Services\BlogContentFormatter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index()
    {
        $relations = Blog::authorsTableReady() ? ['category', 'author'] : ['category'];
        $blogs = Blog::with($relations)->latest()->get();

        return view('blogs.index', compact('blogs'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $authors = Blog::authorsTableReady()
            ? Author::where('is_active', true)->orderBy('name')->get()
            : collect();

        return view('blogs.create', compact('categories', 'authors'));
    }

    public function store(Request $request)
    {
        try {
            $metaKeywords = $request->input('meta_keywords');
            $request->merge([
                'table_of_contents' => $this->normalizeTableOfContents($request->input('table_of_contents', [])),
                'faqs' => $this->normalizeFaqs($request->input('faqs', [])),
                'meta_keywords' => filled($metaKeywords) ? Str::limit(trim((string) $metaKeywords), 250, '') : null,
            ]);

            $data = $this->validateBlog($request);
            $data['category_id'] = $this->normalizeCategoryId($data['category_id'] ?? null);
            $data['slug'] = $this->resolveUniqueSlug($data['slug'] ?? '', $data['title']);
            $data['is_published'] = $request->boolean('is_published');
            $data['is_featured'] = $request->boolean('is_featured');
            $data['published_at'] = $data['is_published'] ? now() : null;
            $data['content_updated_at'] = null;

            if (! empty($data['meta_keywords'])) {
                $data['meta_keywords'] = Str::limit($data['meta_keywords'], 250, '');
            }

            $formattedContent = app(BlogContentFormatter::class)->format($data['content'] ?? '', $data['title'] ?? '', $data['meta_keywords'] ?? null);
            $data['content'] = $formattedContent['content'];
            $data['table_of_contents'] = $formattedContent['table_of_contents'];
            if (empty($data['faqs'])) {
                $data['faqs'] = $formattedContent['faqs'];
            }
            $data['image'] = $this->storeImage($request);
            if (! Blog::authorsTableReady()) {
                unset($data['author_id']);
            }
            if (! Blog::contentUpdatedAtReady()) {
                unset($data['content_updated_at']);
            }

            Blog::create($data);

            return redirect()->route('blogs.index')->with('success', 'Blog created successfully');
        } catch (\Illuminate\Validation\ValidationException $ve) {
            throw $ve;
        } catch (\Throwable $e) {
            Log::error('Blog store failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->withInput()->withErrors(['error' => 'Failed to save blog in database: ' . $e->getMessage()]);
        }
    }

    public function edit(Blog $blog)
    {
        $categories = Category::orderBy('name')->get();
        $authors = Blog::authorsTableReady()
            ? Author::where('is_active', true)->orderBy('name')->get()
            : collect();

        return view('blogs.edit', compact('blog', 'categories', 'authors'));
    }

    public function show(Blog $blog)
    {
        $blog->load('category');

        return view('blogs.show', compact('blog'));
    }

    public function image(Request $request, string $path)
    {
        $path = $this->normalizeImagePath($path);

        abort_unless(str_starts_with($path, 'blogs/'), 404);
        abort_unless(Storage::disk('public')->exists($path), 404);

        $fullPath = Storage::disk('public')->path($path);
        $width = (int) $request->query('w', 0);
        $height = (int) $request->query('h', 0);

        if ($width >= 40 && $width <= 1600 && extension_loaded('gd')) {
            $thumbPath = $this->getOrCreateThumbnail($fullPath, $path, $width, $height);
            if ($thumbPath && file_exists($thumbPath)) {
                $thumbMime = str_ends_with($thumbPath, '.webp') ? 'image/webp' : 'image/jpeg';

                return response()->file($thumbPath, [
                    'Content-Type' => $thumbMime,
                    'Cache-Control' => 'public, max-age=31536000, immutable',
                ]);
            }
        }

        $mimeType = Storage::disk('public')->mimeType($path)
            ?: File::mimeType($fullPath)
            ?: 'application/octet-stream';

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    private function getOrCreateThumbnail(string $fullPath, string $relativePath, int $targetWidth, int $targetHeight = 0): ?string
    {
        $info = @getimagesize($fullPath);
        if (! $info || empty($info[0]) || empty($info[1])) {
            return null;
        }

        [$srcW, $srcH, $type] = $info;
        $ext = function_exists('imagewebp') ? 'webp' : 'jpg';
        $cacheDir = storage_path('framework/cache/blog-thumbs');
        if (! is_dir($cacheDir)) {
            @mkdir($cacheDir, 0755, true);
        }

        $cacheKey = md5($relativePath.'|'.$targetWidth.'|'.$targetHeight.'|'.@filemtime($fullPath));
        $cacheFile = $cacheDir.DIRECTORY_SEPARATOR.$cacheKey.'.'.$ext;

        if (file_exists($cacheFile)) {
            return $cacheFile;
        }

        $srcImg = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($fullPath),
            IMAGETYPE_PNG => @imagecreatefrompng($fullPath),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($fullPath) : null,
            default => null,
        };

        if (! $srcImg) {
            return null;
        }

        $dstW = min($targetWidth, $srcW);
        $dstH = $targetHeight > 0 ? min($targetHeight, $srcH) : (int) round($srcH * ($dstW / $srcW));
        if ($dstW <= 0 || $dstH <= 0) {
            imagedestroy($srcImg);

            return null;
        }

        $dstImg = imagecreatetruecolor($dstW, $dstH);
        imagealphablending($dstImg, false);
        imagesavealpha($dstImg, true);
        imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);

        $saved = $ext === 'webp'
            ? @imagewebp($dstImg, $cacheFile, 82)
            : @imagejpeg($dstImg, $cacheFile, 82);

        imagedestroy($srcImg);
        imagedestroy($dstImg);

        return $saved ? $cacheFile : null;
    }

    public function update(Request $request, Blog $blog)
    {
        try {
            $metaKeywords = $request->input('meta_keywords');
            $request->merge([
                'table_of_contents' => $this->normalizeTableOfContents($request->input('table_of_contents', [])),
                'faqs' => $this->normalizeFaqs($request->input('faqs', [])),
                'meta_keywords' => filled($metaKeywords) ? Str::limit(trim((string) $metaKeywords), 250, '') : null,
            ]);

            $data = $this->validateBlog($request);
            $data['category_id'] = $this->normalizeCategoryId($data['category_id'] ?? null);
            $data['slug'] = $this->resolveUniqueSlug($data['slug'] ?? '', $data['title'], $blog->id);
            $data['is_published'] = $request->boolean('is_published');
            $data['is_featured'] = $request->boolean('is_featured');
            $data['published_at'] = $data['is_published'] ? ($blog->published_at ?? now()) : null;

            if (! empty($data['meta_keywords'])) {
                $data['meta_keywords'] = Str::limit($data['meta_keywords'], 250, '');
            }

            $formattedContent = app(BlogContentFormatter::class)->format($data['content'] ?? '', $data['title'] ?? '', $data['meta_keywords'] ?? null);
            $data['content'] = $formattedContent['content'];
            $data['image'] = $this->updateImage($request, $blog);

            $editorialChanged = (string) $blog->title !== (string) ($data['title'] ?? '')
                || (string) $blog->slug !== (string) ($data['slug'] ?? '')
                || (string) $blog->content !== (string) ($data['content'] ?? '')
                || (string) ($blog->excerpt ?? '') !== (string) ($data['excerpt'] ?? '')
                || (string) ($blog->meta_title ?? '') !== (string) ($data['meta_title'] ?? '')
                || (string) ($blog->meta_description ?? '') !== (string) ($data['meta_description'] ?? '')
                || (string) ($blog->image ?? '') !== (string) ($data['image'] ?? '');

            if ($data['is_published'] && $blog->is_published && $blog->published_at !== null && $editorialChanged && Blog::contentUpdatedAtReady()) {
                $data['content_updated_at'] = now();
            } else {
                unset($data['content_updated_at']);
            }
            $data['table_of_contents'] = $formattedContent['table_of_contents'];
            if (empty($data['faqs'])) {
                $data['faqs'] = $formattedContent['faqs'];
            }
            if (! Blog::authorsTableReady()) {
                unset($data['author_id']);
            }

            $blog->update($data);

            return redirect()->route('blogs.index')->with('success', 'Blog updated successfully');
        } catch (\Illuminate\Validation\ValidationException $ve) {
            throw $ve;
        } catch (\Throwable $e) {
            Log::error('Blog update failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->withInput()->withErrors(['error' => 'Failed to update blog in database: ' . $e->getMessage()]);
        }
    }

    public function destroy(Blog $blog)
    {
        $this->deleteImage($blog->image);
        $blog->delete();

        return redirect()->route('blogs.index')->with('success', 'Blog deleted successfully');
    }

    // private function validateBlog(Request $request): array
    // {
    //     return $request->validate([
    //         'category_id' => ['nullable', 'integer', 'exists:categories,id'],
    //         'title' => ['required', 'string', 'max:255'],
    //         'excerpt' => ['nullable', 'string'],
    //         'content' => ['nullable', 'string'],
    //         'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:4096'],
    //         'is_published' => ['nullable', 'boolean'],
    //     ]);
    // }

   
    private function validateBlog(Request $request): array
    {
        return $request->validate([
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif,gif,svg', 'max:10240'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'table_of_contents' => ['nullable', 'array'],
            'table_of_contents.*.title' => ['nullable', 'string', 'max:255'],
            'table_of_contents.*.anchor' => ['nullable', 'string', 'max:255'],
            'faqs' => ['nullable', 'array'],
            'faqs.*.question' => ['nullable', 'string', 'max:500'],
            'faqs.*.answer' => ['nullable', 'string'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
            'author_id' => Blog::authorsTableReady()
                ? ['nullable', 'integer', 'exists:authors,id']
                : ['nullable'],
        ]);
    }

    private function normalizeTableOfContents(mixed $tableOfContents): array
    {
        if (! is_array($tableOfContents)) {
            return [];
        }

        return collect($tableOfContents)
            ->map(function ($item, $index) {
                $title = trim((string) data_get($item, 'title', is_string($item) ? $item : ''));
                $anchor = trim((string) data_get($item, 'anchor', ''));

                if (! filled($title) && ! filled($anchor)) {
                    return null;
                }

                return [
                    'title' => $title ?: 'Section '.($index + 1),
                    'anchor' => $anchor ?: \Illuminate\Support\Str::slug($title ?: 'section-'.($index + 1)),
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    private function normalizeFaqs(mixed $faqs): array
    {
        if (! is_array($faqs)) {
            return [];
        }

        return collect($faqs)
            ->map(function ($faq) {
                $question = trim((string) data_get($faq, 'question', ''));
                $answer = (string) data_get($faq, 'answer', '');

                if (! filled($question) && ! filled($answer)) {
                    return null;
                }

                if (! filled($question) || ! filled($answer)) {
                    return null;
                }

                return [
                    'question' => $question,
                    'answer' => $answer,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    private function storeImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        try {
            return $request->file('image')->store('blogs', 'public');
        } catch (\Throwable $e) {
            Log::warning('Public storage storeImage failed, falling back to public/assets/images/blog: ' . $e->getMessage());
            $file = $request->file('image');
            $filename = 'featured_' . time() . '_' . Str::random(10) . '.' . ($file->getClientOriginalExtension() ?: 'webp');
            $dir = public_path('assets/images/blog');
            if (! is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
            $file->move($dir, $filename);

            return 'assets/images/blog/' . $filename;
        }
    }

    private function updateImage(Request $request, Blog $blog): ?string
    {
        if ($request->hasFile('image')) {
            $this->deleteImage($blog->image);

            try {
                return $request->file('image')->store('blogs', 'public');
            } catch (\Throwable $e) {
                Log::warning('Public storage updateImage failed, falling back to public/assets/images/blog: ' . $e->getMessage());
                $file = $request->file('image');
                $filename = 'featured_' . time() . '_' . Str::random(10) . '.' . ($file->getClientOriginalExtension() ?: 'webp');
                $dir = public_path('assets/images/blog');
                if (! is_dir($dir)) {
                    @mkdir($dir, 0755, true);
                }
                $file->move($dir, $filename);

                return 'assets/images/blog/' . $filename;
            }
        }

        return $blog->image;
    }

    private function deleteImage(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        } elseif (file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }

    private function normalizeCategoryId(mixed $categoryId): ?int
    {
        return filled($categoryId) ? (int) $categoryId : null;
    }

    private function makeUniqueSlug(string $title): string
    {
        return $this->resolveUniqueSlug('', $title);
    }

    private function resolveUniqueSlug(string $slug, string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug(trim($slug) !== '' ? $slug : $title);
        $base = $base !== '' ? $base : 'blog';
        $candidate = $base;
        $index = 1;

        while (
            Blog::where('slug', $candidate)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $candidate = $base.'-'.$index;
            $index++;
        }

        return $candidate;
    }

    private function normalizeImagePath(string $path): string
    {
        $path = trim(str_replace('\\', '/', $path));
        $path = ltrim($path, '/');

        if (Str::startsWith($path, 'public/')) {
            return Str::after($path, 'public/');
        }

        if (Str::startsWith($path, 'storage/')) {
            return Str::after($path, 'storage/');
        }

        return $path;
    }

    public function uploadEditorImage(Request $request)
    {
        try {
            $request->validate([
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp,svg,avif|max:10240',
            ]);

            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension() ?: 'webp';
            $filename = 'editor_' . time() . '_' . Str::random(10) . '.' . $extension;

            try {
                $path = $file->storeAs('blogs', $filename, 'public');
                $url = route('blogs.image', ['path' => $path]);
            } catch (\Throwable $e) {
                Log::warning('Public storage storeAs failed, falling back to public/assets/images/blog: ' . $e->getMessage());
                $dir = public_path('assets/images/blog');
                if (! is_dir($dir)) {
                    @mkdir($dir, 0755, true);
                }
                $file->move($dir, $filename);
                $path = 'assets/images/blog/' . $filename;
                $url = asset($path);
            }

            return response()->json([
                'success' => true,
                'url' => $url,
                'path' => $path,
                'filename' => $filename,
            ]);
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return response()->json([
                'success' => false,
                'message' => $ve->validator->errors()->first('image') ?: 'Invalid image file.',
            ], 422);
        } catch (\Throwable $e) {
            Log::error('Upload editor image error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Image upload failed: ' . $e->getMessage(),
            ], 500);
        }
    }
}
