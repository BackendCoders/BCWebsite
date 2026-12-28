@extends('component.main')

@php
    $publishedAt = $blog->published_at ?? $blog->created_at;
    $updatedAt = $blog->content_updated_at;
    $showUpdatedAt = $updatedAt !== null
        && $publishedAt !== null
        && $updatedAt->gt($publishedAt->copy()->addDay());
    $schemaModifiedAt = $showUpdatedAt ? $updatedAt : null;

    $tocItems = $blog->table_of_contents_items;
    $contentHtml = $blog->processed_content;
    $faqItems = $blog->faq_items;

    $articleUrl = route('frontend.blog-detail', ['slug' => $blog->slug]);
    $featuredImageUrl = $blog->getImageUrl();
    $fallbackFeaturedImageUrl = asset('assets/images/banner.png');
    $bannerShortDescription = trim((string) ($blog->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($blog->content ?: ''), 160)));

    $blogPostingSchema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        '@id' => $articleUrl . '#article',
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => $articleUrl,
        ],
        'headline' => $blog->title,
        'description' => $blog->meta_description ?: ($blog->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($blog->content ?: ''), 158)),
        'image' => [
            '@type' => 'ImageObject',
            'url' => $featuredImageUrl,
        ],
        'datePublished' => optional($publishedAt)->toIso8601String(),
        'dateModified' => optional($schemaModifiedAt)->toIso8601String(),
        'author' => [
            '@type' => 'Organization',
            '@id' => 'https://backendcodersindia.com/#editorial-team',
            'name' => 'Backend Coders India Editorial Team',
            'url' => url('/team'),
            'parentOrganization' => [
                '@id' => 'https://backendcodersindia.com/#organization',
            ],
        ],
        'publisher' => [
            '@type' => 'Organization',
            '@id' => 'https://backendcodersindia.com/#organization',
            'name' => 'Backend Coders India',
            'url' => 'https://backendcodersindia.com',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => 'https://backendcodersindia.com/assets/images/bci-logo-512.png',
                'width' => 512,
                'height' => 512,
            ],
        ],
        'inLanguage' => 'en-IN',
    ], static fn ($value) => $value !== null);

    $blogBreadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://backendcodersindia.com/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => 'https://backendcodersindia.com/blog'],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $blog->title, 'item' => $articleUrl],
        ],
    ];
@endphp

@push('head')
    @if($featuredImageUrl)
        <link rel="preload" as="image" href="{{ $featuredImageUrl }}" fetchpriority="high">
    @endif
    <style>
        .editorial-article-page {
            font-family: 'Lato', system-ui, -apple-system, sans-serif;
            background: #ffffff;
            color: #171717;
        }
        .editorial-article-page .editorial-prose {
            font-size: 17px;
            line-height: 1.78;
            color: #171717;
        }
        .editorial-article-page .editorial-prose h2 {
            font-size: clamp(25px, 2.5vw, 30px);
            line-height: 1.28;
            font-weight: 800;
            color: #171717;
            margin-top: 2.25rem;
            margin-bottom: 0.85rem;
            letter-spacing: -0.015em;
        }
        .editorial-article-page .editorial-prose h3 {
            font-size: clamp(20px, 2vw, 23px);
            line-height: 1.35;
            font-weight: 700;
            color: #171717;
            margin-top: 1.75rem;
            margin-bottom: 0.65rem;
        }
        .editorial-article-page .editorial-prose p {
            margin-top: 0;
            margin-bottom: 1.15rem;
            color: #262626;
        }
        .editorial-article-page .editorial-prose ul,
        .editorial-article-page .editorial-prose ol {
            margin-top: 0.5rem;
            margin-bottom: 1.25rem;
            padding-left: 1.35rem;
            color: #262626;
        }
        .editorial-article-page .editorial-prose li {
            margin-bottom: 0.45rem;
        }
        .editorial-article-page .editorial-prose a {
            color: #FD5528;
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 3px;
        }
        .editorial-article-page .editorial-prose a:hover {
            color: #d94118;
        }
        .editorial-article-page .editorial-prose blockquote,
        .editorial-article-page .editorial-prose .info-box {
            border-left: 4px solid #FD5528;
            background: #fff8f5;
            padding: 1rem 1.25rem;
            border-radius: 0 0.75rem 0.75rem 0;
            margin: 1.5rem 0;
            color: #171717;
        }
        .editorial-article-page .editorial-prose img {
            max-width: 100%;
            height: auto;
            border-radius: 0.85rem;
            margin: 1.5rem 0;
            border: 1px solid #e5e7eb;
        }
        .editorial-article-page .editorial-prose figcaption {
            font-size: 13.5px;
            color: #525252;
            margin-top: -0.75rem;
            margin-bottom: 1.25rem;
        }
        .toc-link-item.is-active {
            background: #fff5f2;
            color: #FD5528;
            font-weight: 700;
        }
    </style>
@endpush

@section('content')
{{-- Reading Progress Bar --}}
<div id="readingProgressBar" class="fixed top-0 left-0 z-50 h-1 w-0 bg-[#FD5528] transition-[width] duration-75" aria-hidden="true"></div>

<main class="editorial-article-page bg-white text-[#171717]">
    {{-- Editorial Article Header --}}
    <header class="border-b border-neutral-200 bg-white pt-8 pb-8 sm:pt-10 sm:pb-10">
        <div class="mx-auto max-w-[1160px] px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb --}}
            <nav aria-label="Breadcrumb" class="mb-5 flex flex-wrap items-center gap-2 text-xs sm:text-sm text-neutral-500">
                <a href="{{ route('frontend.index') }}" class="hover:text-[#FD5528] transition">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('frontend.blog') }}" class="hover:text-[#FD5528] transition">Blog</a>
                @if($blog->category)
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('frontend.blog-category', $blog->category->slug) }}" class="hover:text-[#FD5528] transition">{{ $blog->category->name }}</a>
                @endif
                <span aria-hidden="true">/</span>
                <span class="text-neutral-800 font-medium truncate max-w-[220px] sm:max-w-md" title="{{ $blog->title }}">{{ $blog->title }}</span>
            </nav>

            {{-- Category & Admin Edit --}}
            <div class="mb-4 flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center rounded-full bg-[#FD5528]/10 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-[#FD5528]">
                    {{ $blog->category?->name ?? 'Guide' }}
                </span>
                @if($blog->is_featured)
                    <span class="inline-flex items-center rounded-full border border-neutral-200 bg-neutral-50 px-3 py-1 text-xs font-semibold text-neutral-700">
                        Featured
                    </span>
                @endif
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('blogs.edit', $blog) }}" class="inline-flex items-center rounded-full bg-sky-600 px-3 py-1 text-xs font-semibold text-white hover:bg-sky-700 transition">
                            Edit Post
                        </a>
                    @endif
                @endauth
            </div>

            {{-- Article H1 --}}
            <h1 class="max-w-4xl text-[29px] sm:text-[36px] lg:text-[42px] font-bold leading-[1.18] tracking-tight text-[#171717]">
                {{ $blog->title }}
            </h1>

            {{-- Short Description --}}
            @if(!empty($bannerShortDescription))
                <p class="mt-4 max-w-3xl text-base sm:text-lg leading-relaxed text-neutral-600">
                    {{ \Illuminate\Support\Str::limit(strip_tags($bannerShortDescription), 185) }}
                </p>
            @endif

            {{-- Author, Dates, Reading Time --}}
            <div class="post-meta mt-5 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs sm:text-sm text-neutral-600">
                <span class="post-byline">
                    Written by
                    <a href="{{ url('/team') }}" class="font-semibold text-[#171717] hover:text-[#FD5528] underline decoration-neutral-300 underline-offset-2">
                        Backend Coders India Editorial Team
                    </a>
                </span>
                <span aria-hidden="true" class="text-neutral-300">•</span>
                <span>
                    Published <time datetime="{{ $publishedAt?->toDateString() }}">{{ optional($publishedAt)->format('F d, Y') }}</time>
                </span>
                @if($showUpdatedAt)
                    <span aria-hidden="true" class="text-neutral-300">•</span>
                    <span>
                        Updated <time datetime="{{ $updatedAt->toDateString() }}">{{ $updatedAt->format('F d, Y') }}</time>
                    </span>
                @endif
                <span aria-hidden="true" class="text-neutral-300">•</span>
                <span>{{ $blog->reading_time }} min read</span>
            </div>

            {{-- Featured Image --}}
            <figure class="mt-7 overflow-hidden rounded-2xl border border-neutral-200 bg-neutral-100">
                <img
                    src="{{ $featuredImageUrl }}"
                    onerror="this.onerror=null;this.src='{{ $fallbackFeaturedImageUrl }}';"
                    alt="{{ $blog->title }}"
                    width="1200"
                    height="675"
                    loading="eager"
                    fetchpriority="high"
                    decoding="async"
                    class="w-full aspect-[16/9] max-h-[460px] object-cover object-center"
                >
            </figure>
        </div>
    </header>

    {{-- Main Editorial Layout: 760px Article + 280px Sticky Sidebar --}}
    <div class="mx-auto max-w-[1160px] px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-[minmax(0,760px)_280px] lg:justify-between">
            {{-- Main Content Column --}}
            <article class="min-w-0">
                {{-- Mobile Collapsible Table of Contents --}}
                @if(!empty($tocItems))
                    <details class="mb-7 rounded-xl border border-neutral-200 bg-neutral-50 lg:hidden">
                        <summary class="flex cursor-pointer items-center justify-between px-4 py-3 text-sm font-bold text-[#171717]">
                            <span>Table of Contents ({{ count($tocItems) }})</span>
                            <span class="text-[#FD5528] text-lg leading-none">+</span>
                        </summary>
                        <nav aria-label="Mobile table of contents" class="border-t border-neutral-200 px-3 py-2 space-y-1">
                            @foreach($tocItems as $index => $item)
                                <a href="#{{ $item['anchor'] }}" class="block rounded-lg px-3 py-2 text-sm text-neutral-700 hover:bg-white hover:text-[#FD5528]">
                                    <span class="mr-2 text-xs font-bold text-[#FD5528]">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                    {{ $item['title'] }}
                                </a>
                            @endforeach
                        </nav>
                    </details>
                @endif

                {{-- Article Body --}}
                <div id="content" class="blog-content-body editorial-prose max-w-none">
                    @if($contentHtml)
                        {!! $contentHtml !!}
                    @else
                        <p>This blog post does not have content yet.</p>
                    @endif
                </div>

                {{-- Social Share --}}
                <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-b border-neutral-200 py-4">
                    <span class="text-sm font-semibold text-neutral-700">Share this guide:</span>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($articleUrl) }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-neutral-200 px-3 py-1.5 text-xs font-semibold text-neutral-700 hover:border-[#FD5528] hover:text-[#FD5528] transition">LinkedIn</a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode($articleUrl) }}&text={{ urlencode($blog->title) }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-neutral-200 px-3 py-1.5 text-xs font-semibold text-neutral-700 hover:border-[#FD5528] hover:text-[#FD5528] transition">X / Twitter</a>
                        <a href="https://wa.me/?text={{ urlencode($blog->title . ' ' . $articleUrl) }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-neutral-200 px-3 py-1.5 text-xs font-semibold text-neutral-700 hover:border-[#FD5528] hover:text-[#FD5528] transition">WhatsApp</a>
                    </div>
                </div>

                {{-- Author Bio Box --}}
                <div class="mt-8 rounded-2xl border border-neutral-200 bg-neutral-50 p-6 flex flex-col sm:flex-row items-center sm:items-start gap-5">
                    <img
                        src="{{ asset('assets/images/bci-logo-512.png') }}"
                        onerror="this.onerror=null;this.src='{{ asset('assets/images/bci_icon.png') }}';"
                        alt="Backend Coders India Editorial Team"
                        width="64"
                        height="64"
                        loading="lazy"
                        decoding="async"
                        class="h-16 w-16 rounded-2xl object-contain bg-white p-1.5 border border-neutral-200 flex-shrink-0"
                    >
                    <div class="text-center sm:text-left">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#FD5528] block">About the Author</span>
                        <h4 class="text-base font-bold text-[#171717] mt-0.5">
                            <span>Backend Coders India Editorial Team</span>
                        </h4>
                        <p class="text-xs text-neutral-500 font-medium">
                            Technical Research &amp; Engineering Team &bull; Backend Coders India
                        </p>
                        <p class="mt-2 text-sm text-neutral-600 leading-relaxed">
                            Written and reviewed by the Backend Coders India team in Kanpur, who design and build websites and custom software and run SEO and Google Ads campaigns for businesses. Questions about this article?
                            <a href="{{ route('frontend.contact') }}" class="font-semibold text-[#FD5528] hover:underline">Contact us.</a>
                        </p>
                        <div class="mt-3 flex flex-wrap items-center justify-center sm:justify-start gap-3">
                            <a href="{{ url('/team') }}" class="text-xs font-bold text-[#FD5528] hover:underline">Meet the team &rarr;</a>
                        </div>
                    </div>
                </div>

                {{-- Previous / Next Article Navigation --}}
                @if(($previousBlog ?? null) || ($nextBlog ?? null))
                    <nav aria-label="Article navigation" class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        @if($previousBlog ?? null)
                            <a href="{{ route('frontend.blog-detail', $previousBlog->slug) }}" class="group rounded-xl border border-neutral-200 p-4 hover:border-[#FD5528] transition">
                                <span class="text-xs font-semibold uppercase tracking-wider text-neutral-500">&larr; Previous Article</span>
                                <p class="mt-1 text-sm font-bold text-[#171717] group-hover:text-[#FD5528] line-clamp-2">{{ $previousBlog->title }}</p>
                            </a>
                        @else
                            <div></div>
                        @endif

                        @if($nextBlog ?? null)
                            <a href="{{ route('frontend.blog-detail', $nextBlog->slug) }}" class="group rounded-xl border border-neutral-200 p-4 text-left sm:text-right hover:border-[#FD5528] transition">
                                <span class="text-xs font-semibold uppercase tracking-wider text-neutral-500">Next Article &rarr;</span>
                                <p class="mt-1 text-sm font-bold text-[#171717] group-hover:text-[#FD5528] line-clamp-2">{{ $nextBlog->title }}</p>
                            </a>
                        @endif
                    </nav>
                @endif

                {{-- Related Articles --}}
                @if($relatedBlogs->isNotEmpty())
                    <section class="mt-10 border-t border-neutral-200 pt-8">
                        <h2 class="text-xl font-bold text-[#171717] mb-5">Related Articles</h2>
                        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach($relatedBlogs as $related)
                                <a href="{{ route('frontend.blog-detail', $related->slug) }}" class="group flex flex-col overflow-hidden rounded-xl border border-neutral-200 bg-white hover:border-[#FD5528] transition">
                                    <img
                                        src="{{ $related->getImageUrl() }}"
                                        onerror="this.onerror=null;this.src='{{ $fallbackFeaturedImageUrl }}';"
                                        alt="{{ $related->title }}"
                                        width="400"
                                        height="225"
                                        loading="lazy"
                                        decoding="async"
                                        class="h-36 w-full object-cover bg-neutral-100"
                                    >
                                    <div class="p-4 flex-1 flex flex-col">
                                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#FD5528]">{{ $related->category?->name ?? 'Article' }}</span>
                                        <h3 class="mt-1 text-sm font-bold text-[#171717] group-hover:text-[#FD5528] line-clamp-2">{{ $related->title }}</h3>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            </article>

            {{-- Right Editorial Sidebar (280px) --}}
            <aside class="space-y-6">
                {{-- Sticky Table of Contents (Desktop) --}}
                <div class="hidden lg:block sticky top-24 space-y-6">
                    @if(!empty($tocItems))
                        <div class="rounded-2xl border border-neutral-200 bg-white p-4">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#FD5528]">On this page</p>
                            <h2 class="mt-1 text-base font-bold text-[#171717]">Table of Contents</h2>
                            <nav aria-label="Table of contents" class="mt-3 space-y-1 max-h-[55vh] overflow-y-auto pr-1" id="desktopTocNav">
                                @foreach($tocItems as $index => $item)
                                    <a href="#{{ $item['anchor'] }}" data-toc-target="{{ $item['anchor'] }}" class="toc-link-item flex items-start gap-2.5 rounded-lg px-2.5 py-2 text-xs font-medium text-neutral-700 hover:bg-neutral-50 hover:text-[#FD5528] transition">
                                        <span class="mt-0.5 text-[11px] font-bold text-neutral-400">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                        <span class="leading-snug">{{ $item['title'] }}</span>
                                    </a>
                                @endforeach
                            </nav>
                        </div>
                    @endif

                    {{-- Article Info Card --}}
                    <div class="rounded-2xl border border-neutral-200 bg-neutral-50 p-4 space-y-3">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-neutral-500">Published</p>
                            <p class="mt-0.5 text-sm font-semibold text-[#171717]">
                                {{ optional($publishedAt)->format('F d, Y') }}
                            </p>
                        </div>

                        @if($showUpdatedAt)
                            <div class="post-updated-date rounded-xl border border-orange-200 bg-orange-50 p-3">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-[#FD5528]">Last updated</p>
                                <p class="mt-0.5 text-sm font-semibold text-[#171717]">
                                    {{ $updatedAt->format('F d, Y') }}
                                </p>
                            </div>
                        @endif

                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-neutral-500">Reading time</p>
                            <p class="mt-0.5 text-sm font-semibold text-[#171717]">{{ $blog->reading_time }} min read</p>
                        </div>
                    </div>

                    {{-- Contextual Service CTA --}}
                    <div class="rounded-2xl border border-[#FD5528]/25 bg-[#fff8f5] p-5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#FD5528]">Need expert help?</p>
                        <h3 class="mt-1 text-base font-bold text-[#171717]">Talk to our Kanpur team</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-neutral-600">Get practical advice on websites, custom software, SEO, or Google Ads.</p>
                        <a href="{{ route('frontend.contact') }}" class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-[#FD5528] px-4 py-2.5 text-xs font-bold text-white hover:bg-[#e5491e] transition">
                            Get Free Consultation &rarr;
                        </a>
                    </div>
                </div>

                {{-- Recent Articles (visible on mobile & desktop below sticky area) --}}
                @if($recentBlogs->isNotEmpty())
                    <div class="rounded-2xl border border-neutral-200 bg-white p-4">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#FD5528]">More guides</p>
                        <h3 class="mt-1 text-base font-bold text-[#171717]">Recent Articles</h3>
                        <div class="mt-3 space-y-3">
                            @foreach($recentBlogs as $recent)
                                <a href="{{ route('frontend.blog-detail', $recent->slug) }}" class="group block border-b border-neutral-100 pb-3 last:border-b-0 last:pb-0">
                                    <p class="text-xs font-bold text-[#171717] group-hover:text-[#FD5528] line-clamp-2">{{ $recent->title }}</p>
                                    <span class="mt-1 block text-[11px] text-neutral-500">{{ optional($recent->published_at ?? $recent->created_at)->format('M d, Y') }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    </div>

    {{-- FAQ Section --}}
    @if(!empty($faqItems))
        <section id="faq" class="border-t border-neutral-200 bg-neutral-50 py-12 sm:py-16">
            <div class="mx-auto max-w-[820px] px-4 sm:px-6">
                <div class="mb-8">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#FD5528]">FAQ</p>
                    <h2 class="mt-1 text-2xl sm:text-3xl font-bold text-[#171717]">Frequently Asked Questions</h2>
                </div>

                <div class="space-y-3">
                    @foreach($faqItems as $index => $faq)
                        <details class="group rounded-xl border border-neutral-200 bg-white p-4 sm:p-5">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-4">
                                <span class="text-sm sm:text-base font-bold text-[#171717]">{{ $faq['question'] }}</span>
                                <span class="text-xl font-bold text-[#FD5528] transition-transform group-open:rotate-45">+</span>
                            </summary>
                            <div class="mt-3 border-t border-neutral-100 pt-3 text-sm sm:text-base leading-relaxed text-neutral-600">
                                {!! $faq['answer'] !!}
                            </div>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</main>

{{-- Back to Top Button --}}
<button type="button" id="backToTopBtn" aria-label="Back to top" class="fixed bottom-6 right-6 z-40 hidden h-11 w-11 items-center justify-center rounded-full border border-neutral-200 bg-white text-[#171717] shadow-lg hover:border-[#FD5528] hover:text-[#FD5528] transition cursor-pointer">
    &uarr;
</button>

{{-- Image Preview Modal --}}
<div id="blogImageModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-neutral-950/80 px-4 py-6 backdrop-blur-sm">
    <button type="button" data-close-blog-image-modal class="absolute inset-0 h-full w-full cursor-default" aria-label="Close image preview"></button>
    <div class="relative z-[101] w-full max-w-5xl overflow-hidden rounded-2xl border border-white/10 bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-neutral-200 px-4 py-3 sm:px-6">
            <p class="text-sm font-semibold text-[#171717]">Image preview</p>
            <button type="button" data-close-blog-image-modal class="rounded-full bg-neutral-100 px-4 py-1.5 text-sm font-semibold text-neutral-700 hover:bg-neutral-200 transition">
                Close
            </button>
        </div>
        <div class="max-h-[80vh] overflow-auto bg-neutral-950 p-4 sm:p-6">
            <img id="blogImageModalImg" src="" alt="Blog image preview" width="1200" height="675" loading="lazy" decoding="async" class="mx-auto max-h-[72vh] w-auto rounded-xl object-contain">
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const content = document.getElementById('content');
    const progressBar = document.getElementById('readingProgressBar');
    const backToTopBtn = document.getElementById('backToTopBtn');
    const modal = document.getElementById('blogImageModal');
    const modalImg = document.getElementById('blogImageModalImg');
    const closeButtons = document.querySelectorAll('[data-close-blog-image-modal]');

    // Reading progress & back-to-top
    const updateScrollUi = () => {
        const scrollTop = window.scrollY || document.documentElement.scrollTop;
        if (progressBar && content) {
            const rect = content.getBoundingClientRect();
            const contentTop = rect.top + scrollTop;
            const total = Math.max(1, content.offsetHeight - window.innerHeight * 0.5);
            const pct = Math.min(100, Math.max(0, ((scrollTop - contentTop + 120) / total) * 100));
            progressBar.style.width = pct + '%';
        }
        if (backToTopBtn) {
            if (scrollTop > 400) {
                backToTopBtn.classList.remove('hidden');
                backToTopBtn.classList.add('flex');
            } else {
                backToTopBtn.classList.add('hidden');
                backToTopBtn.classList.remove('flex');
            }
        }
    };
    window.addEventListener('scroll', updateScrollUi, { passive: true });
    updateScrollUi();

    backToTopBtn?.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Active TOC section highlighting
    const tocLinks = document.querySelectorAll('[data-toc-target]');
    if (content && tocLinks.length && 'IntersectionObserver' in window) {
        const headings = content.querySelectorAll('h2[id], h3[id]');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const id = entry.target.getAttribute('id');
                    tocLinks.forEach((link) => {
                        link.classList.toggle('is-active', link.getAttribute('data-toc-target') === id);
                    });
                }
            });
        }, { rootMargin: '-96px 0px -70% 0px', threshold: 0 });
        headings.forEach((h) => observer.observe(h));
    }

    // Image zoom modal
    if (content && modal && modalImg) {
        const openModal = (src, alt) => {
            if (!src) return;
            modalImg.src = src;
            modalImg.alt = alt || 'Blog image preview';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        };
        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            modalImg.src = '';
            document.body.style.overflow = '';
        };
        content.querySelectorAll('img').forEach((img) => {
            img.style.cursor = 'zoom-in';
            img.addEventListener('click', () => openModal(img.src, img.alt));
        });
        closeButtons.forEach((btn) => btn.addEventListener('click', closeModal));
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
        });
    }
});
</script>

<script type="application/ld+json">
{!! json_encode($blogPostingSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>

<script type="application/ld+json">
{!! json_encode($blogBreadcrumbSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endsection
