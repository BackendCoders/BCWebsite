<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Page;
use App\Models\Project;
use App\Services\GoogleBusinessReviewsService;
use Illuminate\Support\Collection;

class OutcomesController extends Controller
{
    public function __invoke(GoogleBusinessReviewsService $googleReviews)
    {
        $projects = Project::query()
            ->orderByDesc('is_featured')
            ->orderByDesc('completed_at')
            ->orderByDesc('id')
            ->get();

        $projectCategories = $projects
            ->pluck('category')
            ->filter()
            ->map(fn ($cat) => trim((string) $cat))
            ->unique()
            ->values();

        $serviceDefinitions = [
            [
                'slug' => 'custom-web-applications',
                'group' => 'Web & SaaS',
                'title' => 'Custom Web Applications',
                'summary' => 'Tailored portals, SaaS platforms, and workflow automation built on Laravel and modern APIs.',
                'tags' => ['Laravel', 'REST API', 'Scalable Architecture'],
                'url' => url('/page/custom-web-applications'),
            ],
            [
                'slug' => 'website-design-development',
                'group' => 'Web & SaaS',
                'title' => 'Website Design & Development',
                'summary' => 'Fast, mobile-first business websites engineered for conversion, accessibility, and Google Core Web Vitals.',
                'tags' => ['Responsive UI', 'Core Web Vitals', 'CMS'],
                'url' => url('/page/website-design-development'),
            ],
            [
                'slug' => 'erp-pos-software',
                'group' => 'Software & ERP',
                'title' => 'CRM, ERP & POS Software',
                'summary' => 'Unified inventory, GST billing, reporting, and multi-branch operations software tailored to your workflow.',
                'tags' => ['ERP', 'POS', 'GST Billing'],
                'url' => url('/page/erp-pos-software'),
            ],
            [
                'slug' => 'mobile-app-development',
                'group' => 'Software & ERP',
                'title' => 'Mobile App Development',
                'summary' => 'Cross-platform and native Android/iOS applications integrated cleanly with your backend systems.',
                'tags' => ['Android', 'iOS', 'API Sync'],
                'url' => url('/page/mobile-app-development'),
            ],
            [
                'slug' => 'ecommerce-development',
                'group' => 'Web & SaaS',
                'title' => 'Ecommerce Development',
                'summary' => 'High-converting online storefronts with secure payments, inventory sync, and streamlined checkout.',
                'tags' => ['Storefront', 'Payments', 'Inventory'],
                'url' => url('/page/ecommerce-development'),
            ],
            [
                'slug' => 'seo-services',
                'group' => 'Growth & SEO',
                'title' => 'SEO & Local Search Growth',
                'summary' => 'Technical SEO, structured data, and local search optimization to turn organic impressions into enquiries.',
                'tags' => ['Technical SEO', 'Schema.org', 'Local SEO'],
                'url' => url('/page/seo-services'),
            ],
        ];

        $cmsPages = Page::query()
            ->whereIn('slug', array_column($serviceDefinitions, 'slug'))
            ->get()
            ->keyBy('slug');

        $services = collect($serviceDefinitions)->map(function (array $item) use ($cmsPages) {
            $cmsPage = $cmsPages->get($item['slug']);
            if ($cmsPage && filled($cmsPage->meta_description)) {
                $item['summary'] = $cmsPage->meta_description;
            }
            if ($cmsPage && filled($cmsPage->title)) {
                $item['title'] = $cmsPage->title;
            }

            return $item;
        });

        $serviceGroups = $services->pluck('group')->unique()->values();

        $cmsOutcomesPage = Page::with('sections.items')
            ->where('slug', 'outcomes')
            ->first();

        $heroSection = $cmsOutcomesPage?->sections?->firstWhere('key', 'hero');
        $faqSection = $cmsOutcomesPage?->sections?->firstWhere('key', 'faqs');

        $googleReviewsData = $googleReviews->cachedHomepageData(12);
        $publishedBlogsCount = Blog::query()->where('is_published', true)->count();

        $captchaNum1 = random_int(2, 9);
        $captchaNum2 = random_int(1, 9);
        session(['contact_captcha' => [
            'answer' => (string) ($captchaNum1 + $captchaNum2),
            'expires_at' => now()->addMinutes(15)->timestamp,
        ]]);

        $cmsFaqs = $faqSection?->items?->map(fn ($item) => [
            'question' => trim((string) ($item->title ?? '')),
            'answer' => trim((string) ($item->description ?? '')),
        ])->filter(fn ($item) => $item['question'] !== '' && $item['answer'] !== '')->values()->all() ?? [];

        $faqs = ! empty($cmsFaqs) ? $cmsFaqs : [
            [
                'question' => 'What types of software and websites does Backend Coders India build?',
                'answer' => 'We design and engineer custom web applications, business websites, CRM/ERP and POS software, ecommerce stores, mobile apps, and technical SEO implementations tailored to each client’s workflow.',
            ],
            [
                'question' => 'How do you manage project communication and delivery milestones?',
                'answer' => 'Every project follows defined scope milestones, regular progress demonstrations, transparent quotations, and post-launch technical support.',
            ],
            [
                'question' => 'Are the Google reviews on this page genuine?',
                'answer' => 'Yes. Reviews are synchronized from Backend Coders India’s verified Google Business Profile using the official API and stored without altering customer ratings or comments.',
            ],
            [
                'question' => 'Do you provide ongoing maintenance and support after launch?',
                'answer' => 'Yes. We offer post-launch bug fixes, security updates, performance monitoring, and feature enhancements based on your business growth.',
            ],
            [
                'question' => 'How can we start a consultation or request a quotation?',
                'answer' => 'Use the consultation form on this page or visit our Contact page to share your requirements. Our team reviews your scope and responds within one business day.',
            ],
        ];

        $page = (object) [
            'title' => $cmsOutcomesPage?->meta_title ?: 'Client Outcomes, Projects & Verified Reviews | Backend Coders India',
            'meta_title' => $cmsOutcomesPage?->meta_title ?: 'Client Outcomes, Projects & Verified Reviews | Backend Coders India',
            'meta_description' => $cmsOutcomesPage?->meta_description ?: 'Explore real software projects, custom web applications, ERP solutions, and verified Google customer reviews from Backend Coders India.',
            'canonical_url' => route('frontend.outcomes'),
            'is_index' => true,
        ];

        return view('frontend.outcomes', [
            'page' => $page,
            'heroTitle' => $heroSection?->title ?: 'Real Teams. Real Software. Real Outcomes.',
            'heroSubtitle' => $heroSection?->subtitle ?: 'Custom web applications, CRM/ERP platforms, mobile apps, and technical SEO engineered for measurable operational clarity and long-term business growth.',
            'projects' => $projects,
            'projectCategories' => $projectCategories,
            'services' => $services,
            'serviceGroups' => $serviceGroups,
            'googleReviewsData' => $googleReviewsData,
            'publishedBlogsCount' => $publishedBlogsCount,
            'captchaNum1' => $captchaNum1,
            'captchaNum2' => $captchaNum2,
            'faqs' => $faqs,
        ]);
    }
}
