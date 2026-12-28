<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\CareerApplicationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SolutionController;
use App\Http\Controllers\ServiceDetailController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\BotmanController;
use App\Http\Controllers\OfficeImageController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\PublicReviewController;
use App\Http\Controllers\GoogleReviewAdminController;
use App\Http\Controllers\OutcomesController;


use App\Models\Page;

// Route::get('/', function () {
//     return view('welcome');
// });

// video route for caching and performance:;

Route::get('/video/{file}', function ($file) {

    $path = public_path("assets/images/$file");

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->file($path, [
        'Cache-Control' => 'public, max-age=31536000, immutable'
    ]);

});

// sitemap and robots assets
Route::get('/sitemap.xml', function () {
    $staticDefinitions = [
        '/' => ['view' => 'frontend/index.blade.php', 'slug' => 'home'],
        '/about' => ['view' => 'frontend/about.blade.php', 'slug' => 'about'],
        '/service' => ['view' => 'frontend/service.blade.php', 'slug' => 'service'],
        '/project' => ['view' => 'frontend/project.blade.php', 'slug' => 'project'],
        '/review' => ['view' => 'frontend/review.blade.php', 'slug' => 'review'],
        '/demo' => ['view' => 'frontend/demo.blade.php', 'slug' => 'demo'],
        '/team' => ['view' => 'frontend/team.blade.php', 'slug' => 'team'],
        '/owner' => ['view' => 'frontend/owner.blade.php', 'slug' => 'owner'],
        '/process' => ['view' => 'frontend/process.blade.php', 'slug' => 'process'],
        '/packages' => ['view' => 'frontend/packages.blade.php', 'slug' => 'packages'],
        '/career' => ['view' => 'frontend/career.blade.php', 'slug' => 'career'],
        '/contact' => ['view' => 'frontend/contact.blade.php', 'slug' => 'contact'],
        '/blog' => ['view' => 'frontend/blog.blade.php', 'slug' => 'blog'],
        '/faq' => ['view' => 'frontend/faq.blade.php', 'slug' => 'faq'],
        '/help' => ['view' => 'frontend/help.blade.php', 'slug' => 'help'],
        '/terms' => ['view' => 'frontend/terms.blade.php', 'slug' => 'terms'],
        '/privacy-policy' => ['view' => 'frontend/privacy_policy.blade.php', 'slug' => 'privacy-policy'],
        '/seo' => ['view' => 'frontend/seo.blade.php', 'slug' => 'seo'],
        '/digital-marketing-agency-kanpur' => ['view' => 'frontend/digital_marketing_kanpur.blade.php', 'slug' => 'digital-marketing-agency-kanpur'],
        '/software-company-kanpur' => ['view' => 'frontend/software_company_kanpur.blade.php', 'slug' => 'software-company-kanpur'],
        '/page/social-media-management' => ['view' => 'frontend/social_media.blade.php', 'slug' => 'social-media-management'],
        '/page/ppc-ads-google-ads' => ['view' => 'frontend/ads.blade.php', 'slug' => 'ppc-ads-google-ads'],
        '/page/local-seo' => ['view' => 'frontend/local_seo.blade.php', 'slug' => 'local-seo'],
        '/page/meta-ads' => ['view' => 'frontend/meta_ads.blade.php', 'slug' => 'meta-ads'],
        '/page/content-marketing' => ['view' => 'frontend/content_marketing.blade.php', 'slug' => 'content-marketing'],
        '/page/website-design-development' => ['view' => 'frontend/page.blade.php', 'slug' => 'website-design-development'],
        '/page/mobile-app-development' => ['view' => 'frontend/page.blade.php', 'slug' => 'mobile-app-development'],
        '/page/erp-pos-software' => ['view' => 'frontend/page.blade.php', 'slug' => 'erp-pos-software'],
        '/page/custom-web-applications' => ['view' => 'frontend/page.blade.php', 'slug' => 'custom-web-applications'],
        '/page/saas-development' => ['view' => 'frontend/page.blade.php', 'slug' => 'saas-development'],
        '/page/ecommerce-development' => ['view' => 'frontend/page.blade.php', 'slug' => 'ecommerce-development'],
        '/page/api-development' => ['view' => 'frontend/page.blade.php', 'slug' => 'api-development'],
        '/page/startup-mvp-development' => ['view' => 'frontend/page.blade.php', 'slug' => 'startup-mvp-development'],
    ];

    $staticSlugs = collect($staticDefinitions)->pluck('slug')->all();
    $pageUpdates = \App\Models\Page::query()
        ->whereIn('slug', $staticSlugs)
        ->pluck('updated_at', 'slug');

    $urls = collect();
    foreach ($staticDefinitions as $path => $def) {
        $loc = ($path === '/') ? rtrim(url('/'), '/') . '/' : url($path);
        $viewPath = resource_path('views/' . $def['view']);

        $timestamp = null;
        $dbUpdated = $pageUpdates->get($def['slug']);
        if ($dbUpdated) {
            $timestamp = $dbUpdated->timestamp;
        }
        if (file_exists($viewPath)) {
            $fileMtime = filemtime($viewPath);
            $timestamp = $timestamp ? max($timestamp, $fileMtime) : $fileMtime;
        }

        $lastmod = $timestamp ? \Carbon\Carbon::createFromTimestamp($timestamp)->toAtomString() : null;
        $urls->push(['loc' => $loc, 'lastmod' => $lastmod]);
    }

    $looksLikeTest = static fn ($value) => preg_match('/(?:lorem|ipsum|test|sample|placeholder|rerum-pariatur|aspernatur-sit|voluptatem-delectus)/i', (string) $value) === 1;

    $redirectingPageSlugs = [
        'home',
        'about-backend-coders-software-digital-marketing-company-in-kanpur',
        'software-digital-marketing-company-in-kanpur',
        'website-development-company-kanpur',
        'website-development-company-in-kanpur',
        'seo',
        'seo-services',
        'seo-services-kanpur',
        'seo-company-kanpur',
        'social-media-management',
        'seo-rocket-pro',
        'seo-rocket-pro-seo-audit-lead-generation-software',
        'faqs-backend-coders-india',
        'software-development-company-kanpur',
        'it-company-kanpur',
        'it-company-in-kanpur-web-software-digital-services-backend-coders-india',
        'meta',
        'content-marketing-to-rank-on-google',
    ];

    $excludedPageSlugs = array_unique(array_merge($staticSlugs, $redirectingPageSlugs));

    $urls = $urls->merge(\App\Models\Page::query()
        ->where('is_index', true)
        ->whereNotNull('slug')
        ->get(['slug', 'title', 'updated_at'])
        ->filter(fn ($page) => ! $looksLikeTest($page->slug) && ! $looksLikeTest($page->title)
            && ! in_array($page->slug, $excludedPageSlugs, true))
        ->map(fn ($page) => [
            'loc' => url('/page/'.$page->slug),
            'lastmod' => $page->updated_at?->toAtomString(),
        ]));

    $redirectingBlogMap = [
        'small-business-india' => 'how-seo-services-in-kanpur-help-businesses-grow-online',
        'how-to-choose-a-website-development-company-in-kanpur' => 'how-to-choose-a-website-development-company',
        '7-best-website-development-companies-in-kanpur-2026-comparison' => 'how-to-choose-a-website-development-company',
        'website-development-company-in-kanpur-build-a-website-that-drives-real-business-growth' => 'how-to-choose-a-website-development-company',
    ];

    $urls = $urls->merge(\App\Models\Blog::query()
        ->where('is_published', true)
        ->get(['slug', 'title', 'content', 'updated_at', 'published_at', 'created_at'])
        ->filter(fn ($blog) => ! $looksLikeTest($blog->slug) && ! $looksLikeTest($blog->title) && filled(strip_tags((string) $blog->content)))
        ->map(function ($blog) use ($redirectingBlogMap) {
            $slug = $blog->slug;
            if (isset($redirectingBlogMap[$slug])) {
                $slug = $redirectingBlogMap[$slug];
            }
            return [
                'slug' => $slug,
                'loc' => url('/blog/'.$slug),
                'lastmod' => ($blog->updated_at ?: $blog->published_at ?: $blog->created_at)?->toAtomString(),
            ];
        })
        ->reject(fn ($item) => in_array($item['slug'], array_keys($redirectingBlogMap), true))
        ->map(fn ($item) => ['loc' => $item['loc'], 'lastmod' => $item['lastmod']])
    );

    $urls = $urls->merge(\App\Models\Project::query()
        ->get(['title', 'updated_at'])
        ->filter(fn ($project) => ! $looksLikeTest($project->title))
        ->map(fn ($project) => [
            'loc' => url('/project/'.\Illuminate\Support\Str::slug($project->title)),
            'lastmod' => $project->updated_at?->toAtomString(),
        ]));

    if (\App\Models\Blog::authorsTableReady()) {
        $urls = $urls->merge(\App\Models\Author::query()
            ->where('is_active', true)
            ->whereHas('publishedBlogs')
            ->get(['slug', 'updated_at'])
            ->map(fn ($author) => [
                'loc' => url('/author/'.$author->slug),
                'lastmod' => $author->updated_at?->toAtomString(),
            ]));
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach ($urls->unique('loc') as $item) {
        $lastModified = $item['lastmod'] ?? null;
        $xml .= '<url><loc>'.e($item['loc']).'</loc>'.($lastModified ? '<lastmod>'.$lastModified.'</lastmod>' : '').'</url>';
    }
    $xml .= '</urlset>';

    return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
});

Route::get('/sitemap.html', function () {
    return response()->file(public_path('sitemap.html'), [
        'Content-Type' => 'text/html; charset=UTF-8',
    ]);
});

Route::get('/urllist.txt', function () {
    return response()->file(public_path('urllist.txt'), [
        'Content-Type' => 'text/plain; charset=UTF-8',
    ]);
});

Route::get('/robots.txt', function () {
    return response()->file(public_path('robots.txt'), [
        'Content-Type' => 'text/plain; charset=UTF-8',
    ]);
});

Route::get('/llms.txt', function () {
    return response()->file(public_path('llms.txt'), [
        'Content-Type' => 'text/plain; charset=UTF-8',
    ]);
});

Route::get('/ai-catalog.json', function () {
    $path = public_path('ai-catalog.json');
    abort_unless(is_file($path), 404);

    return response()->file($path, [
        'Content-Type' => 'application/json; charset=UTF-8',
    ]);
});

Route::get('/.well-known/ai-catalog.json', function () {
    $path = public_path('.well-known/ai-catalog.json');
    abort_unless(is_file($path), 404);

    return response()->file($path, [
        'Content-Type' => 'application/json; charset=UTF-8',
    ]);
});

Route::get('/{key}.txt', function ($key) {
    $indexNowKey = config('services.indexnow.key', env('INDEXNOW_KEY', '8f3b92a1c4e74d6b95e2f183709acbc4'));
    if ($key === $indexNowKey) {
        return response($indexNowKey, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
    abort(404);
})->where('key', '8f3b92a1c4e74d6b95e2f183709acbc4|[a-f0-9]{32}');

// frontend::
Route::get('/demo',[HomeController::class, 'demo'])->name('frontend.demo');

Route::get('/', [HomeController::class, 'index'])->name('frontend.index');
Route::get('/about', [HomeController::class, 'about'])->name('frontend.about');
Route::get('/service', [HomeController::class, 'service'])->name('frontend.service');
Route::get('/project', [HomeController::class, 'project'])->name('frontend.project');
Route::get('/team', [HomeController::class, 'team'])->name('frontend.team');
Route::get('/office-gallery', [HomeController::class, 'office_gallery'])->name('frontend.office_gallery');
Route::get('/office-gallery/events/{officeEvent}/images', [HomeController::class, 'officeGalleryEventImages'])->name('frontend.office_gallery.event_images');
Route::get('/owner', function () {
    $page = (object) [
        'title' => 'Ravindra Verma | Founder & CEO of Backend Coders India',
        'meta_title' => 'Ravindra Verma | Founder & CEO, Backend Coders India',
        'meta_description' => 'Meet Ravindra Verma, Founder and CEO of Backend Coders India in Kanpur. Learn about his leadership, technology vision, and the company he leads.',
        'og_image' => 'assets/images/ceo.png',
        'is_index' => true,
    ];

    $projects = \App\Models\Project::query()
        ->whereNotNull('title')
        ->orderByDesc('completed_at')
        ->take(3)
        ->get();

    return view('frontend.owner', compact('page', 'projects'));
})->name('frontend.owner');


// Route::get('/project/{slug}', [HomeController::class, 'project_detail'])
//     ->name('frontend.project-detail');
Route::get('/project/{slug}', [HomeController::class, 'project_detail'])
    ->name('frontend.project-detail');
Route::get('/projects', function () {
    if (auth()->check()) {
        return app(ProjectController::class)->index();
    }

    return redirect()->route('frontend.project', [], 301);
})->name('projects.index');

Route::get('/services', function () {
    if (auth()->check()) {
        return app(ServiceController::class)->index();
    }

    return redirect()->route('frontend.service', [], 301);
})->name('services.index');

Route::get('/contact', [HomeController::class, 'contact'])->name('frontend.contact');
Route::get('/reviews', [PublicReviewController::class, 'index'])->name('frontend.reviews');
Route::get('/review', fn (\Illuminate\Http\Request $request) => redirect()->route('frontend.reviews', $request->query(), 301))->name('frontend.review');
Route::get('/outcomes', OutcomesController::class)->name('frontend.outcomes');
Route::get('/process', [HomeController::class, 'process'])->name('frontend.process');
Route::get('/packages', [HomeController::class, 'packages'])->name('frontend.packages');
Route::get('/medical-store-website-up', [HomeController::class, 'medicalStoreUp'])->name('frontend.medical-store-up');
Route::get('/career', [HomeController::class, 'career'])->name('frontend.career');

// Friendly route aliases and redirects matching navigation labels
Route::get('/portfolio', fn () => redirect()->route('frontend.project', [], 301))->name('frontend.portfolio');
Route::get('/case-studies', fn () => redirect()->route('frontend.project', [], 301));
Route::get('/insights', fn () => redirect()->route('frontend.blog', [], 301));
Route::get('/careers', function () {
    if (auth()->check()) {
        return app(CareerController::class)->index();
    }

    return redirect()->route('frontend.career', [], 301);
})->name('careers.index');
Route::get('/demos', fn () => redirect()->route('frontend.demo', [], 301));
Route::get('/currentDemo.url', fn () => redirect()->route('frontend.demo', [], 301));
Route::get('/blog', [HomeController::class, 'blog'])->name('frontend.blog');
Route::get('/blog/category/{slug}', [HomeController::class, 'blogCategory'])->name('frontend.blog-category');
Route::get('/blog/how-to-choose-a-website-development-company-in-kanpur', fn () => redirect()->route('frontend.blog-detail', ['slug' => 'how-to-choose-a-website-development-company'], 301));
Route::get('/blog/7-best-website-development-companies-in-kanpur-2026-comparison', fn () => redirect()->route('frontend.blog-detail', ['slug' => 'how-to-choose-a-website-development-company'], 301));
Route::permanentRedirect(
    '/blog/small-business-india',
    '/blog/how-seo-services-in-kanpur-help-businesses-grow-online'
);
Route::permanentRedirect(
    '/blog/a-beginners-guide-to-local-seo-for-small-businesses',
    '/blog/what-is-local-seo-and-why-every-kanpur-business'
);
Route::permanentRedirect(
    '/blog/how-much-does-website-development-cost-for-startups-in-india-2026-guide',
    '/blog/website-development-cost-india-2026'
);
Route::get('/blog/how-to-choose-a-software-developmentcompanyin-india', function (\Illuminate\Http\Request $request) {
    return redirect()->route(
        'frontend.blog-detail',
        array_merge(['slug' => 'how-to-choose-a-software-development-company-in-india'], $request->query()),
        301
    );
});
Route::get('/blog/how-to-choose-a-software-development-companyin-india', function (\Illuminate\Http\Request $request) {
    return redirect()->route(
        'frontend.blog-detail',
        array_merge(['slug' => 'how-to-choose-a-software-development-company-in-india'], $request->query()),
        301
    );
});
Route::permanentRedirect(
    '/blog/blogwebsite-development-cost-india-2026',
    '/blog/website-development-cost-india-2026'
);
Route::get('/blog/website-development-company-in-kanpur-build-a-website-that-drives-real-business-growth', function () {
    return redirect()->route('frontend.blog-detail', ['slug' => 'how-to-choose-a-website-development-company'], 301);
});
Route::get('/blog/{slug}', [HomeController::class, 'blog_detail'])->name('frontend.blog-detail');
Route::get('/author/{slug}', [HomeController::class, 'author'])->name('frontend.author');
Route::get('/terms', [HomeController::class, 'terms'])->name('frontend.terms');

// Privacy policy: canonical hyphenated route and 301 redirect for legacy underscore URL
Route::get('/privacy-policy', [HomeController::class, 'privacy_policy'])->name('frontend.privacy_policy');
Route::get('/privacy_policy', function () {
    return redirect()->route('frontend.privacy_policy', [], 301);
});

Route::get('/faq', [HomeController::class, 'faq'])->name('frontend.faq');
Route::get('/FAQs', fn () => redirect()->route('frontend.faq', [], 301));
Route::get('/help', [HomeController::class, 'help'])->name('frontend.help');

// Hyphenated service aliases with 301 redirects for legacy underscored URLs
Route::get('/digital-marketing', [HomeController::class, 'digital_marketing'])->name('frontend.digital_marketing');
Route::get('/digital_marketing', function () {
    return redirect()->route('frontend.page', ['slug' => 'social-media-management'], 301);
});

Route::get('/software-development', [HomeController::class, 'software_development'])->name('frontend.software_development');
Route::get('/software_development', function () {
    return redirect()->route('frontend.page', ['slug' => 'custom-web-applications'], 301);
});

Route::get('/social-media', [HomeController::class, 'social_media'])->name('frontend.social_media');
Route::get('/social_media', function () {
    return redirect()->route('frontend.page', ['slug' => 'social-media-management'], 301);
});

Route::get('/page/seo-services', function () {
    $location = 'https://backendcodersindia.com/seo';
    $queryString = request()->getQueryString();

    if ($queryString !== null && $queryString !== '') {
        $location .= '?' . $queryString;
    }

    return redirect()->to($location, 301);
});
Route::get('/seo', [HomeController::class, 'seo'])->name('frontend.seo');
Route::get('/digital-marketing-agency-kanpur', [HomeController::class, 'digital_marketing_kanpur'])->name('frontend.digital_marketing_kanpur');
Route::get('/software-company-kanpur', [HomeController::class, 'software_company_kanpur'])->name('frontend.software_company_kanpur');
Route::get('/software-development-company-kanpur', fn () => redirect()->route('frontend.software_company_kanpur', [], 301));
Route::get('/it-company-kanpur', fn () => redirect()->route('frontend.software_company_kanpur', [], 301));
Route::get('/page/it-company-in-kanpur-web-software-digital-services-backend-coders-india', fn () => redirect()->route('frontend.software_company_kanpur', [], 301));
Route::get('/it-company-in-kanpur-web-software-digital-services-backend-coders-india', fn () => redirect()->route('frontend.software_company_kanpur', [], 301));

Route::get('/google-ads', [HomeController::class, 'google_ads'])->name('frontend.ads');
Route::get('/google_ads', function () {
    return redirect()->route('frontend.ads', [], 301);
});

Route::get('/meta-ads', fn () => redirect()->route('frontend.page', ['slug' => 'meta-ads'], 301))->name('frontend.meta_ads');
Route::get('/meta_ads', fn () => redirect()->route('frontend.page', ['slug' => 'meta-ads'], 301));
Route::get('/meta', fn () => redirect()->route('frontend.page', ['slug' => 'meta-ads'], 301));
Route::get('/page/meta', fn () => redirect()->route('frontend.page', ['slug' => 'meta-ads'], 301));

Route::get('/content-marketing', fn () => redirect()->route('frontend.page', ['slug' => 'content-marketing'], 301))->name('frontend.content_marketing');
Route::get('/content_marketing', fn () => redirect()->route('frontend.page', ['slug' => 'content-marketing'], 301));
Route::get('/content-marketing-to-rank-on-google', fn () => redirect()->route('frontend.page', ['slug' => 'content-marketing'], 301));
Route::get('/page/content-marketing-to-rank-on-google', fn () => redirect()->route('frontend.page', ['slug' => 'content-marketing'], 301));

Route::get('/local-seo', [HomeController::class, 'local_seo'])->name('frontend.local_seo');
Route::get('/local_seo', function () {
    return redirect()->route('frontend.page', ['slug' => 'local-seo'], 301);
});

Route::get('/custom-web', [HomeController::class, 'custom_web'])->name('frontend.custom_web');
Route::get('/custom_web', function () {
    return redirect()->route('frontend.custom_web', [], 301);
});
Route::get('/web', function () {
    return redirect()->route('frontend.page', ['slug' => 'website-design-development'], 301);
});
Route::get('/billing', fn () => redirect()->route('frontend.page', ['slug' => 'erp-pos-software'], 301));
Route::get('/billing-software-kanpur', fn () => redirect()->route('frontend.page', ['slug' => 'erp-pos-software'], 301));
Route::get('/page/website-development-company-kanpur', function () {
    return redirect()->route('frontend.page', ['slug' => 'website-design-development'], 301);
});
Route::get('/page/website-development-company-in-kanpur', function () {
    return redirect()->route('frontend.page', ['slug' => 'website-design-development'], 301);
});
Route::get('/page/home', function () {
    return redirect('/', 301);
});
Route::get('/page/software-digital-marketing-company-in-kanpur', function () {
    return redirect()->route('frontend.about', [], 301);
});
Route::get('/page/about-backend-coders-software-digital-marketing-company-in-kanpur', function () {
    return redirect()->route('frontend.about', [], 301);
});
Route::get('/seo-services-kanpur', fn () => redirect()->route('frontend.seo', [], 301));
Route::get('/seo-company-kanpur', fn () => redirect()->route('frontend.seo', [], 301));
Route::get('/social-media-management', fn () => redirect()->route('frontend.page', ['slug' => 'social-media-management'], 301));
Route::get('/page/faqs-backend-coders-india', fn () => redirect()->route('frontend.faq', [], 301));
Route::get('/page/{slug}', [HomeController::class, 'page'])->name('frontend.page');

// 301 Redirects for Legacy Service Page URLs
Route::get('/service/{slug}', [HomeController::class, 'legacyRedirect'])->where('slug', '.*');
Route::get('/services/{slug}', [HomeController::class, 'legacyRedirect'])->where('slug', '.*');
Route::get('/drupal-website-development-company-jaipur', [HomeController::class, 'legacyRedirect'])->defaults('slug', 'drupal-website-development-company-jaipur');
Route::get('/react-native-app-development-company-kanpur', [HomeController::class, 'legacyRedirect'])->defaults('slug', 'react-native-app-development-company-kanpur');

Route::get('/blog-images/{path}', [BlogController::class, 'image'])
    ->where('path', '.*')
    ->name('blogs.image');

Route::get('/office-media/{path}', [OfficeImageController::class, 'serveFile'])
    ->where('path', '.*')
    ->name('office-images.file');

Route::get('/media/{path}', [PageController::class, 'media'])
    ->where('path', '.*')
    ->name('media.file');

// Static Quill Stylesheet & Script Handlers (Ensures 200 OK + Correct Content-Type if hit through Laravel)
Route::get('/assets/css/quill.snow.css', function () {
    $candidates = [
        public_path('assets/css/quill.snow.css'),
        public_path('assets/vendor/quill/quill.snow.css'),
        base_path('assets/vendor/quill/quill.snow.css'),
    ];
    foreach ($candidates as $file) {
        if (file_exists($file)) {
            return response()->file($file, [
                'Content-Type' => 'text/css; charset=utf-8',
                'Cache-Control' => 'public, max-age=31536000, immutable',
            ]);
        }
    }
    abort(404);
});

Route::get('/assets/js/quill.min.js', function () {
    $candidates = [
        public_path('assets/js/quill.min.js'),
        public_path('assets/vendor/quill/quill.min.js'),
        base_path('assets/vendor/quill/quill.min.js'),
    ];
    foreach ($candidates as $file) {
        if (file_exists($file)) {
            return response()->file($file, [
                'Content-Type' => 'application/javascript; charset=utf-8',
                'Cache-Control' => 'public, max-age=31536000, immutable',
            ]);
        }
    }
    abort(404);
});

Route::get('/assets/vendor/quill/quill.snow.css', function () {
    $candidates = [
        public_path('assets/vendor/quill/quill.snow.css'),
        public_path('assets/css/quill.snow.css'),
        base_path('assets/vendor/quill/quill.snow.css'),
    ];
    foreach ($candidates as $file) {
        if (file_exists($file)) {
            return response()->file($file, [
                'Content-Type' => 'text/css; charset=utf-8',
                'Cache-Control' => 'public, max-age=31536000, immutable',
            ]);
        }
    }
    abort(404);
});

Route::get('/assets/vendor/quill/quill.min.js', function () {
    $candidates = [
        public_path('assets/vendor/quill/quill.min.js'),
        public_path('assets/js/quill.min.js'),
        base_path('assets/vendor/quill/quill.min.js'),
    ];
    foreach ($candidates as $file) {
        if (file_exists($file)) {
            return response()->file($file, [
                'Content-Type' => 'application/javascript; charset=utf-8',
                'Cache-Control' => 'public, max-age=31536000, immutable',
            ]);
        }
    }
    abort(404);
});

// Resilient Public Storage & Gallery Image Delivery (Works even without symlink)
Route::get('/storage/{path}', function (string $path) {
    $cleanPath = ltrim($path, '/');

    if (\Illuminate\Support\Facades\Storage::disk('public')->exists($cleanPath)) {
        $fullPath = \Illuminate\Support\Facades\Storage::disk('public')->path($cleanPath);
        $mime = \Illuminate\Support\Facades\File::mimeType($fullPath) ?: 'application/octet-stream';
        return response()->file($fullPath, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    $base = basename($cleanPath);
    if (file_exists(public_path('assets/Office/' . $base))) {
        return response()->file(public_path('assets/Office/' . $base));
    }
    if (file_exists(public_path('assets/images/' . $base))) {
        return response()->file(public_path('assets/images/' . $base));
    }

    if (str_starts_with($cleanPath, 'office_gallery/') || preg_match('/\.(jpe?g|png|webp|avif|gif)$/i', $cleanPath)) {
        if (file_exists(public_path('assets/images/office.jpg'))) {
            return response()->file(public_path('assets/images/office.jpg'), [
                'Content-Type' => 'image/jpeg',
                'Cache-Control' => 'public, max-age=3600',
            ]);
        }
    }

    abort(404);
})->where('path', '.*');

// Fallback image delivery for standalone uploaded hashes
Route::get('/{filename}', function (string $filename) {
    if (file_exists(public_path('assets/images/office.jpg'))) {
        return response()->file(public_path('assets/images/office.jpg'), [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
    abort(404);
})->where('filename', '[a-zA-Z0-9_-]{25,}\.(jpe?g|png|webp|avif)');




// smtp contact
Route::get('/captcha/refresh', [ContactController::class, 'refreshCaptcha'])->name('captcha.refresh');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
Route::post('/career/apply', [CareerApplicationController::class, 'store'])->name('career.apply');
Route::redirect('/admin/login', '/login')->name('admin.login');
// Route::post('/inquiry/leads', [CareerApplicationController::class, 'store'])->name('contact.send');



// DASHBOARD::

// Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
// Route::resource('categories', CategoryController::class);

// Route::resource('solutions', SolutionController::class);
// Route::get('/solutions/{solution}', [SolutionController::class, 'show'])
//     ->name('solutions.show');

// Route::resource('blogs', BlogController::class);
// Route::resource('careers', CareerController::class);
// Route::resource('projects', ProjectController::class);
// Route::resource('services', ServiceController::class);


// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');



Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    Route::get('/submissions', [DashboardController::class, 'submissions'])
        ->name('submissions.index');
    Route::get('/leads', [DashboardController::class, 'leads'])
        ->name('leads.index');
    Route::get('/leads/{application}', [DashboardController::class, 'showApplication'])
        ->name('leads.show');
    Route::get('/leads/{application}/resume', [DashboardController::class, 'applicationResume'])
        ->name('leads.resume');
    Route::delete('/leads/{application}', [DashboardController::class, 'destroyApplication'])
        ->name('leads.destroy');
    Route::get('/contact-leads', [DashboardController::class, 'contacts'])
        ->name('contacts.index');
    Route::get('/admin/reviews', [DashboardController::class, 'reviews'])
        ->name('reviews.index');
    Route::get('/contact-leads/{contact}', [DashboardController::class, 'showContact'])
        ->name('contacts.show');
    Route::post('/contact-leads/{contact}/review-requested', [DashboardController::class, 'markReviewRequested'])
        ->name('contacts.review-requested');
    Route::post('/contact-leads/{contact}/review-status', [DashboardController::class, 'updateReviewStatus'])
        ->name('contacts.review-status');
    Route::delete('/contact-leads/{contact}', [DashboardController::class, 'destroyContact'])
        ->name('contacts.destroy');

});

Route::middleware(['auth', 'admin.role'])->group(function () {
    Route::get('/admin/google-reviews/connect', [GoogleReviewAdminController::class, 'connect'])->name('google-reviews.connect');
    Route::get('/admin/google-reviews/callback', [GoogleReviewAdminController::class, 'callback'])->name('google-reviews.callback');
    Route::post('/admin/google-reviews/sync', [GoogleReviewAdminController::class, 'sync'])->middleware('throttle:2,1')->name('google-reviews.sync');
    Route::patch('/admin/google-reviews/display', [GoogleReviewAdminController::class, 'updateDisplay'])->name('google-reviews.display');
    Route::patch('/admin/google-reviews/{review}/featured', [GoogleReviewAdminController::class, 'updateFeatured'])->name('google-reviews.featured');

    Route::get('/sections', [SectionController::class, 'index'])->name('sections.index');

    Route::post('/pages/{page}/sections', [SectionController::class, 'store'])->name('pages.sections.store');
    Route::get('/pages/{page}/sections/{section}/edit', [SectionController::class, 'edit'])->name('pages.sections.edit');
    Route::put('/pages/{page}/sections/{section}', [SectionController::class, 'update'])->name('pages.sections.update');
    Route::delete('/pages/{page}/sections/{section}', [SectionController::class, 'destroy'])->name('pages.sections.destroy');
    Route::post('/pages/{page}/sections/reorder', [SectionController::class, 'reorder'])->name('pages.sections.reorder');

    Route::post('/pages/{page}/sections/{section}/items', [SectionController::class, 'storeItem'])->name('pages.section-items.store');
    Route::put('/pages/{page}/sections/{section}/items/{item}', [SectionController::class, 'updateItem'])->name('pages.section-items.update');
    Route::delete('/pages/{page}/sections/{section}/items/{item}', [SectionController::class, 'destroyItem'])->name('pages.section-items.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('categories', CategoryController::class);

Route::resource('solutions', SolutionController::class);
Route::get('/solutions/{solution}', [SolutionController::class, 'show'])
    ->name('solutions.show');

Route::resource('blogs', BlogController::class);
Route::resource('authors', AuthorController::class)->only(['index', 'store', 'update', 'destroy']);
Route::post('/blogs/upload-image', [BlogController::class, 'uploadEditorImage'])->name('blogs.upload-image');

Route::resource('careers', CareerController::class)->except(['index']);
Route::resource('projects', ProjectController::class)->except(['index']);
Route::resource('services', ServiceController::class)->except(['index']);

Route::resource('service-details', ServiceDetailController::class);

Route::resource('pages', PageController::class);
Route::resource('menu-items', MenuItemController::class);
Route::post('office-images/seed-defaults', [OfficeImageController::class, 'seedDefaults'])->name('office-images.seed-defaults');
Route::get('office-images/events/{officeEvent}', [OfficeImageController::class, 'editEvent'])->name('office-images.events.edit');
Route::put('office-images/events/{officeEvent}', [OfficeImageController::class, 'updateEvent'])->name('office-images.events.update');
Route::post('office-images/events/{officeEvent}/images', [OfficeImageController::class, 'addEventImages'])->name('office-images.events.add-images');
Route::delete('office-images/events/{officeEvent}', [OfficeImageController::class, 'destroyEvent'])->name('office-images.events.destroy');
Route::resource('office-images', OfficeImageController::class);
Route::post('office-images/{officeImage}/toggle/{field}', [OfficeImageController::class, 'toggle'])->name('office-images.toggle');

// Route::prefix('banner')->group(function () {

//     Route::get('hero', [HeroController::class, 'index'])->name('hero.index');
//     Route::get('hero/create', [HeroController::class, 'create'])->name('hero.create');
//     Route::post('hero/store', [HeroController::class, 'store'])->name('hero.store');

//     Route::get('hero/{id}/edit', [HeroController::class, 'edit'])->name('hero.edit');
//     Route::put('hero/{id}', [HeroController::class, 'update'])->name('hero.update');

//     Route::delete('hero/{id}', [HeroController::class, 'destroy'])->name('hero.destroy');
// });

});

Route::match(['get', 'post'], '/botman', [BotmanController::class, 'handle'])
    ->name('botman.controller-handle');

Route::get('/csrf-token', function () {
    return response()
        ->json(['token' => csrf_token()])
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate, private');
})->name('csrf.token');

Route::post('/botman/web-chat', [BotmanController::class, 'webChat'])
    ->name('botman.controller-web-chat');

// Failsafe handler for Vite build assets
Route::get('/build/assets/{file}', function (string $file) {
    $path = public_path('build/assets/' . $file);
    if (file_exists($path)) {
        $mime = str_ends_with($file, '.css') ? 'text/css' : (str_ends_with($file, '.js') ? 'application/javascript' : 'text/plain');
        return response()->file($path, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }

    if (str_ends_with($file, '.css')) {
        $fallback = public_path('assets/css/app.css');
        if (file_exists($fallback)) {
            return response()->file($fallback, [
                'Content-Type' => 'text/css',
                'Cache-Control' => 'public, max-age=3600',
            ]);
        }
        $builtCss = glob(public_path('build/assets/*.css'));
        if (!empty($builtCss)) {
            return response()->file($builtCss[0], [
                'Content-Type' => 'text/css',
                'Cache-Control' => 'public, max-age=3600',
            ]);
        }
    }

    if (str_ends_with($file, '.js')) {
        $builtJs = glob(public_path('build/assets/*.js'));
        if (!empty($builtJs)) {
            return response()->file($builtJs[0], [
                'Content-Type' => 'application/javascript',
                'Cache-Control' => 'public, max-age=3600',
            ]);
        }
    }

    abort(404);
})->where('file', '.*');

require __DIR__.'/auth.php';
