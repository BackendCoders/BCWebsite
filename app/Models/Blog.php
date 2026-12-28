<?php

namespace App\Models;

use App\Support\BlogHtmlSanitizer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Blog extends Model
{
    protected $fillable = [
        'category_id',
        'author_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'is_published',
        'published_at',
        'content_updated_at',
        'is_featured',
        'table_of_contents',
        'faqs',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'content_updated_at' => 'datetime',
        'is_featured' => 'boolean',
        'table_of_contents' => 'array',
        'faqs' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public static function authorsTableReady(): bool
    {
        try {
            return Schema::hasTable('authors') && Schema::hasColumn('blogs', 'author_id');
        } catch (\Throwable $exception) {
            // Author support was added after the original blog schema. Keep
            // public pages working when a deployment has not run that
            // migration yet (or its database is temporarily unavailable).
            return false;
        }
    }

    public static function contentUpdatedAtReady(): bool
    {
        try {
            return Schema::hasTable('blogs') && Schema::hasColumn('blogs', 'content_updated_at');
        } catch (\Throwable $exception) {
            return false;
        }
    }

    public function getResolvedAuthorAttribute(): ?Author
    {
        if (empty($this->author_id) || ! static::authorsTableReady()) {
            return null;
        }

        try {
            return $this->relationLoaded('author')
                ? $this->getRelation('author')
                : $this->author()->first();
        } catch (\Illuminate\Database\QueryException $exception) {
            // A deploy can race the schema check while the authors migration
            // is being applied. Fall back to the editorial author label.
            return null;
        }
    }

    public function getAuthorNameAttribute(): string
    {
        if ($author = $this->resolved_author) {
            return $author->name;
        }

        $vermaArticles = [
            'how-to-choose-a-website-development-company',
            'how-to-choose-a-website-development-company-in-kanpur',
            'custom-web-application-development-company-in-india-build-smarter-software-for-business-growth',
        ];

        if (in_array((string) $this->slug, $vermaArticles, true)) {
            return 'Ravindra Verma';
        }

        return 'Backend Coders India Editorial Team';
    }

    public function getIsIndividualAuthorAttribute(): bool
    {
        if ($this->resolved_author) {
            return true;
        }

        return $this->author_name === 'Ravindra Verma';
    }

    public function getTableOfContentsItemsAttribute(): array
    {
        return collect($this->extractHeadingsFromContent((string) $this->processed_content))
            ->values()
            ->all();
    }

    public function getSeoKeywordsAttribute(): array
    {
        $keywords = collect(explode(',', (string) $this->meta_keywords))
            ->map(fn ($keyword) => trim($keyword))
            ->filter()
            ->values();

        if ($keywords->isNotEmpty()) {
            return $keywords->all();
        }

        $fallbackSource = collect([
            (string) $this->title,
            (string) ($this->category?->name ?? ''),
            (string) $this->excerpt,
            strip_tags((string) $this->content),
        ])->implode(' ');

        if (trim($fallbackSource) === '') {
            return [];
        }

        $stopWords = [
            'a', 'an', 'and', 'are', 'as', 'at', 'be', 'by', 'for', 'from',
            'how', 'in', 'is', 'it', 'of', 'on', 'or', 'our', 'the', 'to',
            'we', 'what', 'when', 'where', 'which', 'with', 'your',
        ];

        return collect(preg_split('/[\s,]+/', Str::lower($fallbackSource)) ?: [])
            ->map(fn ($keyword) => trim(preg_replace('/[^a-z0-9\-]/i', '', $keyword)))
            ->filter(fn ($keyword) => $keyword !== '' && strlen($keyword) > 2)
            ->reject(fn ($keyword) => in_array($keyword, $stopWords, true))
            ->unique()
            ->take(8)
            ->values()
            ->all();
    }

    public function getProcessedContentAttribute(): ?string
    {
        $content = (new BlogHtmlSanitizer())->sanitize((string) ($this->content ?: ''));

        if (trim($content) === '') {
            return null;
        }

        $dom = new \DOMDocument('1.0', 'UTF-8');
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $content, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        // The article title is rendered by the page template. Normalize any
        // editor-inserted H1s in the body so each page has only one H1.
        $bodyH1s = [];
        foreach ($dom->getElementsByTagName('h1') as $heading) {
            $bodyH1s[] = $heading;
        }

        foreach ($bodyH1s as $heading) {
            if (trim($heading->textContent) === '') {
                $heading->parentNode?->removeChild($heading);
                continue;
            }

            $h2 = $dom->createElement('h2');
            foreach (iterator_to_array($heading->attributes) as $attribute) {
                $h2->setAttribute($attribute->name, $attribute->value);
            }
            while ($heading->firstChild) {
                $h2->appendChild($heading->firstChild);
            }
            $heading->parentNode?->replaceChild($h2, $heading);
        }

        $titleKey = Str::lower(preg_replace('/\s+/', ' ', trim((string) $this->title)));
        if ($titleKey !== '') {
            foreach (['h1', 'h2', 'h3', 'h4'] as $tagName) {
                $duplicates = [];
                foreach ($dom->getElementsByTagName($tagName) as $heading) {
                    $headingKey = Str::lower(preg_replace('/\s+/', ' ', trim($heading->textContent)));
                    if ($headingKey === $titleKey) {
                        $duplicates[] = $heading;
                    }
                }
                foreach ($duplicates as $heading) {
                    $heading->parentNode?->removeChild($heading);
                }
            }
        }

        $usedAnchors = [];
        $xpath = new \DOMXPath($dom);
        foreach ($xpath->query('//h2 | //h3') ?: [] as $node) {
            $text = trim($node->textContent);
            if ($text === '') {
                continue;
            }

            $anchor = Str::slug($text) ?: 'section';
            $baseAnchor = $anchor;
            $counter = 2;
            while (in_array($anchor, $usedAnchors, true)) {
                $anchor = $baseAnchor.'-'.$counter;
                $counter++;
            }
            $usedAnchors[] = $anchor;
            $node->setAttribute('id', $anchor);

            $existingClasses = array_filter(explode(' ', (string) $node->getAttribute('class')));
            $classes = array_values(array_unique(array_merge($existingClasses, ['scroll-mt-24'])));
            $node->setAttribute('class', implode(' ', $classes));
        }

        // Remove empty paragraphs (<p></p>, <p><br></p>, <p>&nbsp;</p>) to prevent excessive vertical whitespace
        $emptyParagraphs = [];
        foreach ($dom->getElementsByTagName('p') as $paragraph) {
            $hasMedia = $paragraph->getElementsByTagName('img')->length > 0
                || $paragraph->getElementsByTagName('iframe')->length > 0
                || $paragraph->getElementsByTagName('table')->length > 0;
            $textContent = trim(str_replace("\xC2\xA0", ' ', $paragraph->textContent));
            if (! $hasMedia && $textContent === '') {
                $emptyParagraphs[] = $paragraph;
            }
        }
        foreach ($emptyParagraphs as $paragraph) {
            $paragraph->parentNode?->removeChild($paragraph);
        }

        foreach ($dom->getElementsByTagName('img') as $img) {
            if (!$img->hasAttribute('loading')) {
                $img->setAttribute('loading', 'lazy');
            }
            if (!$img->hasAttribute('decoding')) {
                $img->setAttribute('decoding', 'async');
            }
            if (!$img->hasAttribute('onerror')) {
                $img->setAttribute('onerror', "this.style.display='none'");
            }

            $alt = trim($img->getAttribute('alt'));
            if ($alt === '') {
                $img->setAttribute('alt', $this->title . ' - Backend Coders India');
            }

            if (!$img->hasAttribute('width') || !$img->hasAttribute('height')) {
                $src = $img->getAttribute('src');
                if ($src && !Str::startsWith($src, ['http://', 'https://', '//', 'data:'])) {
                    $localPath = public_path(ltrim(str_replace(url('/'), '', $src), '/'));
                    if (file_exists($localPath)) {
                        $size = @getimagesize($localPath);
                        if ($size && $size[0] > 0 && $size[1] > 0) {
                            if (!$img->hasAttribute('width')) {
                                $img->setAttribute('width', (string) $size[0]);
                            }
                            if (!$img->hasAttribute('height')) {
                                $img->setAttribute('height', (string) $size[1]);
                            }
                        }
                    }
                }
            }
        }

        $html = '';
        $body = $dom->getElementsByTagName('body')->item(0);

        if ($body) {
            foreach ($body->childNodes as $child) {
                $html .= $dom->saveHTML($child);
            }
        } else {
            foreach ($dom->childNodes as $child) {
                if ($child->nodeType === XML_PI_NODE) {
                    continue;
                }
                $html .= $dom->saveHTML($child);
            }
        }

        $html = preg_replace('/<\?xml[^>]*\?>/i', '', $html);

        return trim($html) ?: null;
    }

    public function getRenderedContentAttribute(): ?string
    {
        $content = (new BlogHtmlSanitizer())->sanitize((string) ($this->content ?: ''));

        return trim($content) === '' ? null : trim($content);
    }

    private function extractHeadingsFromContent(string $content): array
    {
        $clean = trim($content);
        $clean = preg_replace('/<\?xml[^>]*\?>/i', '', $clean);

        if ($clean === '') {
            return [];
        }

        $dom = new \DOMDocument('1.0', 'UTF-8');
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="utf-8" ?>' . $clean, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $headings = [];
        $usedAnchors = [];

        $xpath = new \DOMXPath($dom);
        foreach ($xpath->query('//h2 | //h3') ?: [] as $node) {
            $title = trim($node->textContent);
            if ($title === '') {
                continue;
            }

            $anchor = $node->getAttribute('id') ?: (Str::slug($title) ?: 'section');
            $baseAnchor = $anchor;
            $counter = 2;
            while (in_array($anchor, $usedAnchors, true)) {
                $anchor = $baseAnchor.'-'.$counter;
                $counter++;
            }
            $usedAnchors[] = $anchor;
            $headings[] = ['title' => $title, 'anchor' => $anchor];
        }

        return $headings;
    }

    public function getFaqItemsAttribute(): array
    {
        return collect($this->faqs ?? [])
            ->filter()
            ->map(function ($item) {
                if (is_string($item)) {
                    return [
                        'question' => trim($item),
                        'answer' => '',
                    ];
                }

                return [
                    'question' => trim((string) data_get($item, 'question', '')),
                    'answer' => (string) data_get($item, 'answer', ''),
                ];
            })
            ->filter(fn ($item) => filled($item['question']))
            ->values()
            ->all();
    }

    public function getReadingTimeAttribute(): int
    {
        $source = trim(strip_tags((string) ($this->content ?: $this->excerpt ?: '')));

        return max(1, (int) ceil(str_word_count($source) / 200));
    }

    /**
     * Get the image URL for this blog post.
     * Works reliably on both local and production environments.
     */
    public function getImageUrl(): string
    {
        if (! $this->image) {
            return asset('assets/images/banner.png');
        }

        $path = $this->normalizeImagePath($this->image);

        if (Str::startsWith($path, ['http://', 'https://', '//', 'data:'])) {
            return $path;
        }

        // Check if optimized WebP version exists
        $webpPath = preg_replace('/\.(png|jpe?g)$/i', '.webp', $path);
        if ($webpPath !== $path) {
            if (Storage::disk('public')->exists($webpPath)) {
                return route('blogs.image', ['path' => $webpPath]);
            }
            if (file_exists(public_path($webpPath))) {
                return asset($webpPath);
            }
            if (file_exists(public_path('storage/' . $webpPath))) {
                return asset('storage/' . $webpPath);
            }
        }

        if (Storage::disk('public')->exists($path)) {
            return route('blogs.image', ['path' => $path]);
        }

        $publicPath = public_path($path);
        if (file_exists($publicPath)) {
            return asset($path);
        }

        $storagePublicPath = public_path('storage/' . $path);
        if (file_exists($storagePublicPath)) {
            return asset('storage/' . $path);
        }

        return asset('assets/images/banner.png');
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

    // ✅ AUTO SLUG GENERATION
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($blog) {
            if (empty($blog->slug) && !empty($blog->title)) {
                $blog->slug = Str::slug($blog->title);
            }
        });
    }
}
