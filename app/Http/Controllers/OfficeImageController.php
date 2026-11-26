<?php

namespace App\Http\Controllers;

use App\Models\OfficeImage;
use Database\Seeders\OfficeImageSeeder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OfficeImageController extends Controller
{
    public function index(Request $request)
    {
        try {
            if (! $this->ensureTableExists()) {
                $images = new LengthAwarePaginator([], 0, 15);
                $categories = OfficeImage::CATEGORIES;
                return view('office_images.index', compact('images', 'categories'))
                    ->with('warning', 'The office_images database table has not been migrated yet. Please run: php artisan migrate');
            }

            $query = OfficeImage::query();

            if ($request->filled('category')) {
                $query->where('category', $request->input('category'));
            }

            if ($request->filled('status')) {
                if ($request->input('status') === 'published') {
                    $query->where('is_published', true);
                } elseif ($request->input('status') === 'draft') {
                    $query->where('is_published', false);
                }
            }

            $images = $query->ordered()->paginate(15)->withQueryString();
        } catch (\Throwable $e) {
            Log::error('OfficeImageController@index error: ' . $e->getMessage(), [
                'exception' => $e,
            ]);
            $images = new LengthAwarePaginator([], 0, 15);
        }

        $categories = OfficeImage::CATEGORIES;

        return view('office_images.index', compact('images', 'categories'));
    }

    public function show(OfficeImage $officeImage)
    {
        return redirect()->route('office-images.edit', $officeImage);
    }

    public function create()
    {
        $categories = OfficeImage::CATEGORIES;
        return view('office_images.create', compact('categories'));
    }

    public function store(Request $request)
    {
        try {
            // Check if request payload exceeded post_max_size
            if (empty($request->all()) && empty($request->allFiles()) && (int) $request->header('CONTENT_LENGTH') > 0) {
                return back()->withInput()->withErrors(['error' => 'The uploaded data exceeds the server post_max_size limit in php.ini.']);
            }

            if (! $this->ensureTableExists()) {
                return back()->withInput()->withErrors(['error' => 'The office_images database table does not exist. Please run "php artisan migrate" on the server.']);
            }

            $request->validate([
                'category' => ['required', 'string', Rule::in(OfficeImage::CATEGORIES)],
                'title' => 'nullable|string|max:255',
                'caption' => 'nullable|string|max:1000',
                'alt_text' => 'nullable|string|max:255',
                'order' => 'nullable|integer',
                'is_featured' => 'nullable|boolean',
                'is_published' => 'nullable|boolean',
                'images' => 'nullable|array',
                'images.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,avif,gif|max:10240',
                'image' => 'nullable|file|mimes:jpeg,png,jpg,webp,avif,gif|max:10240',
                'manual_path' => 'nullable|string|max:255',
            ]);

            $category = $request->input('category');
            $order = (int) ($request->input('order') ?? 0);
            $isFeatured = $request->boolean('is_featured');
            $isPublished = $request->has('is_published') ? $request->boolean('is_published') : true;

            $uploadedCount = 0;

            // Multiple images upload support
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $file) {
                    if (! $file || ! $file->isValid()) {
                        continue;
                    }

                    $path = $this->storeUploadedFile($file);
                    $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    $title = $request->filled('title') ? $request->input('title') : ucwords(str_replace(['-', '_'], ' ', $filename));

                    OfficeImage::create([
                        'title' => $title,
                        'caption' => $request->input('caption'),
                        'alt_text' => $request->filled('alt_text') ? $request->input('alt_text') : $title . ' - Backend Coders India Kanpur',
                        'image_path' => $path,
                        'category' => $category,
                        'order' => $order++,
                        'is_featured' => $isFeatured,
                        'is_published' => $isPublished,
                    ]);

                    $uploadedCount++;
                }

                if ($uploadedCount > 0) {
                    return redirect()->route('office-images.index')->with('success', "{$uploadedCount} office images uploaded successfully.");
                }
            }

            // Single image upload
            $imagePath = null;
            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                $imagePath = $this->storeUploadedFile($request->file('image'));
            } elseif ($request->filled('manual_path')) {
                $imagePath = trim($request->input('manual_path'));
            }

            if (! $imagePath) {
                return back()->withInput()->withErrors(['image' => 'Please select an image file to upload or provide an image path.']);
            }

            OfficeImage::create([
                'title' => $request->input('title'),
                'caption' => $request->input('caption'),
                'alt_text' => $request->filled('alt_text') ? $request->input('alt_text') : ($request->input('title') ?: 'Backend Coders India Kanpur Office Workspace'),
                'image_path' => $imagePath,
                'category' => $category,
                'order' => $order,
                'is_featured' => $isFeatured,
                'is_published' => $isPublished,
            ]);

            return redirect()->route('office-images.index')->with('success', 'Office gallery image added successfully.');
        } catch (\Illuminate\Validation\ValidationException $ve) {
            throw $ve;
        } catch (\Throwable $e) {
            Log::error('OfficeImageController@store error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->withInput()->withErrors(['error' => 'Failed to save office image in database: ' . $e->getMessage()]);
        }
    }

    public function edit(OfficeImage $officeImage)
    {
        $categories = OfficeImage::CATEGORIES;
        return view('office_images.edit', compact('officeImage', 'categories'));
    }

    public function update(Request $request, OfficeImage $officeImage)
    {
        try {
            if (! $this->ensureTableExists()) {
                return back()->withInput()->withErrors(['error' => 'The office_images database table does not exist. Please run "php artisan migrate" on the server.']);
            }

            $request->validate([
                'category' => ['required', 'string', Rule::in(OfficeImage::CATEGORIES)],
                'title' => 'nullable|string|max:255',
                'caption' => 'nullable|string|max:1000',
                'alt_text' => 'nullable|string|max:255',
                'order' => 'nullable|integer',
                'is_featured' => 'nullable|boolean',
                'is_published' => 'nullable|boolean',
                'image' => 'nullable|file|mimes:jpeg,png,jpg,webp,avif,gif|max:10240',
                'manual_path' => 'nullable|string|max:255',
            ]);

            $data = [
                'title' => $request->input('title'),
                'caption' => $request->input('caption'),
                'alt_text' => $request->input('alt_text'),
                'category' => $request->input('category'),
                'order' => (int) ($request->input('order') ?? 0),
                'is_featured' => $request->boolean('is_featured'),
                'is_published' => $request->boolean('is_published'),
            ];

            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                $this->deleteStoredFile($officeImage->image_path);
                $data['image_path'] = $this->storeUploadedFile($request->file('image'));
            } elseif ($request->filled('manual_path')) {
                $data['image_path'] = trim($request->input('manual_path'));
            }

            $officeImage->update($data);

            return redirect()->route('office-images.index')->with('success', 'Office image updated successfully.');
        } catch (\Illuminate\Validation\ValidationException $ve) {
            throw $ve;
        } catch (\Throwable $e) {
            Log::error('OfficeImageController@update error: ' . $e->getMessage());
            return back()->withInput()->withErrors(['error' => 'Failed to update office image: ' . $e->getMessage()]);
        }
    }

    public function destroy(OfficeImage $officeImage)
    {
        try {
            $this->deleteStoredFile($officeImage->image_path);
            $officeImage->delete();

            return redirect()->route('office-images.index')->with('success', 'Office image deleted successfully.');
        } catch (\Throwable $e) {
            Log::error('OfficeImageController@destroy error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to delete office image: ' . $e->getMessage()]);
        }
    }

    public function toggle(OfficeImage $officeImage, string $field)
    {
        try {
            if (in_array($field, ['is_published', 'is_featured'], true)) {
                $officeImage->update([$field => ! $officeImage->$field]);
                return back()->with('success', 'Status updated successfully.');
            }

            return back();
        } catch (\Throwable $e) {
            Log::error('OfficeImageController@toggle error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to update status: ' . $e->getMessage()]);
        }
    }

    public function seedDefaults()
    {
        try {
            if (! $this->ensureTableExists()) {
                return back()->withErrors(['error' => 'Database table office_images could not be created. Please run php artisan migrate.']);
            }

            (new OfficeImageSeeder())->run();

            return redirect()->route('office-images.index')->with('success', 'Default office gallery images seeded successfully.');
        } catch (\Throwable $e) {
            Log::error('OfficeImageController@seedDefaults error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to seed default office images: ' . $e->getMessage()]);
        }
    }

    protected function ensureTableExists(): bool
    {
        try {
            if (Schema::hasTable('office_images')) {
                return true;
            }

            // Attempt auto-migration on production if table is not yet present
            Artisan::call('migrate', [
                '--path' => 'database/migrations/2026_11_17_100000_create_office_images_table.php',
                '--force' => true,
            ]);

            return Schema::hasTable('office_images');
        } catch (\Throwable $e) {
            Log::error('Auto-migration for office_images failed: ' . $e->getMessage());
            return false;
        }
    }

    public function serveFile(string $path)
    {
        $cleanPath = ltrim($path, '/');

        // 1. Check in storage/app/public/
        if (Storage::disk('public')->exists($cleanPath)) {
            $fullPath = Storage::disk('public')->path($cleanPath);
            $mime = File::mimeType($fullPath) ?: 'image/jpeg';
            return response()->file($fullPath, [
                'Content-Type' => $mime,
                'Cache-Control' => 'public, max-age=31536000, immutable',
            ]);
        }

        // 2. Check in public/assets/Office/
        $base = basename($cleanPath);
        if (file_exists(public_path('assets/Office/' . $base))) {
            return response()->file(public_path('assets/Office/' . $base));
        }

        // 3. Check in public/assets/images/
        if (file_exists(public_path('assets/images/' . $base))) {
            return response()->file(public_path('assets/images/' . $base));
        }

        // 4. Professional fallback image
        if (file_exists(public_path('assets/images/office.jpg'))) {
            return response()->file(public_path('assets/images/office.jpg'), [
                'Content-Type' => 'image/jpeg',
                'Cache-Control' => 'public, max-age=3600',
            ]);
        }

        abort(404);
    }

    protected function storeUploadedFile($file): string
    {
        $extension = $file->getClientOriginalExtension() ?: 'webp';
        $filename = 'office_' . time() . '_' . Str::random(10) . '.' . $extension;

        // 1. Save directly into public/assets/Office/ (always accessible on Hostinger without symlinks)
        $publicDir = public_path('assets/Office');
        if (! is_dir($publicDir)) {
            @mkdir($publicDir, 0755, true);
        }

        try {
            // Also store to storage disk
            $file->storeAs('office_gallery', $filename, 'public');
            $storageFull = storage_path('app/public/office_gallery/' . $filename);
            if (file_exists($storageFull)) {
                @copy($storageFull, $publicDir . DIRECTORY_SEPARATOR . $filename);
            } else {
                $file->move($publicDir, $filename);
            }
        } catch (\Throwable $storageError) {
            Log::warning('Storage disk put failed, saving directly to public/assets/Office: ' . $storageError->getMessage());
            $file->move($publicDir, $filename);
        }

        return 'assets/Office/' . $filename;
    }

    private function deleteStoredFile(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (str_starts_with($path, 'assets/')) {
            if (str_starts_with($path, 'assets/Office/office_') && file_exists(public_path($path))) {
                @unlink(public_path($path));
            }
            return;
        }

        try {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            } elseif (file_exists(public_path('storage/' . $path))) {
                @unlink(public_path('storage/' . $path));
            }
        } catch (\Throwable $e) {
            Log::warning('Failed to delete stored file: ' . $path . ' - ' . $e->getMessage());
        }
    }
}
