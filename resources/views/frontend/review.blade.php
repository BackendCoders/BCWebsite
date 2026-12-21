@extends('component.main')

@php
    $reviewsCollectionSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        '@id' => route('frontend.reviews') . '#webpage',
        'url' => route('frontend.reviews'),
        'name' => 'Client Testimonials & Google Reviews | Backend Coders India',
        'description' => 'Read verified client testimonials and Google Business Profile reviews for Backend Coders India.',
        'isPartOf' => [
            '@type' => 'WebSite',
            '@id' => 'https://backendcodersindia.com/#website',
        ],
        'about' => [
            '@type' => 'Organization',
            '@id' => 'https://backendcodersindia.com/#organization',
        ],
    ];

    $reviewsBreadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => url('/'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Reviews',
                'item' => route('frontend.reviews'),
            ],
        ],
    ];
@endphp

@push('head')
<script type="application/ld+json">{!! json_encode($reviewsCollectionSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
<script type="application/ld+json">{!! json_encode($reviewsBreadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
<style>
    #client-reviews .review-masonry {
        column-count: 1;
        column-gap: 20px;
    }

    #client-reviews .review-masonry > article {
        display: inline-flex;
        width: 100%;
        margin: 0 0 20px;
        vertical-align: top;
        break-inside: avoid;
        -webkit-column-break-inside: avoid;
    }

    #client-reviews .review-masonry [data-review-card].hidden,
    #client-reviews .review-masonry [data-static-review-card].hidden {
        display: none !important;
    }

    #client-reviews .google-reviews-cta {
        display: inline-flex;
        min-height: 48px;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border: 1px solid #FD5528;
        border-radius: 12px;
        padding: 12px 20px;
        background: linear-gradient(110deg, #FD5528, #F0441E);
        color: #fff;
        font-size: 14px;
        font-weight: 800;
        text-decoration: none;
        box-shadow: 0 10px 24px rgba(253, 85, 40, .24);
        transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
    }

    #client-reviews .google-reviews-cta:hover {
        transform: translateY(-2px);
        background: linear-gradient(110deg, #E94A22, #D93B17);
        box-shadow: 0 14px 30px rgba(253, 85, 40, .34);
    }

    #client-reviews .google-reviews-cta:focus-visible {
        outline: 3px solid rgba(253, 85, 40, .35);
        outline-offset: 3px;
    }

    #client-reviews .google-reviews-cta__logo {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #fff;
        padding: 2px;
        object-fit: contain;
    }

    #review-filters {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        align-items: end;
        gap: 12px;
        padding: 16px;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        background: #fff;
        box-shadow: 0 12px 35px rgba(15, 23, 42, .05);
    }

    #review-filters > label {
        display: block;
        min-width: 0;
        grid-column: auto !important;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.25;
    }

    #review-filters input,
    #review-filters select {
        display: block;
        box-sizing: border-box;
        width: 100%;
        min-width: 0;
        height: 44px;
        margin-top: 6px;
        padding: 0 12px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        background-color: #fff;
        color: #0f172a;
        font-size: 14px;
    }

    #review-filters input::placeholder { color: #94a3b8; }
    #review-filters input:focus,
    #review-filters select:focus {
        border-color: #FD5528;
        outline: 3px solid rgba(253, 85, 40, .16);
        outline-offset: 1px;
    }

    #review-filters .review-filter-actions {
        display: flex;
        min-width: 0;
        grid-column: auto !important;
        gap: 8px;
    }

    #review-filters .review-filter-actions button,
    #review-filters .review-filter-actions a {
        display: inline-flex;
        min-height: 44px;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        padding: 0 16px;
        font-size: 14px;
        font-weight: 750;
        line-height: 1.2;
        text-align: center;
        text-decoration: none;
        white-space: nowrap;
    }

    #review-filters .review-filter-actions button {
        flex: 1 1 auto;
        border: 1px solid #FD5528;
        background: #FD5528;
        color: #fff;
        cursor: pointer;
    }

    #review-filters .review-filter-actions button:hover { background: #e94a22; }

    #review-filters .review-filter-actions a {
        flex: 0 0 auto;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #334155;
    }

    #review-filters .review-filter-actions a:hover { background: #f8fafc; }

    @media (min-width: 640px) {
        #review-filters { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        #review-filters > label:first-child,
        #review-filters .review-filter-actions { grid-column: 1 / -1 !important; }
    }

    @media (min-width: 1024px) {
        #review-filters { grid-template-columns: minmax(220px, 2fr) repeat(3, minmax(130px, 1fr)) auto; }
        #review-filters > label:first-child,
        #review-filters .review-filter-actions { grid-column: auto !important; }
        #review-filters .review-filter-actions button { flex: 0 0 auto; }
    }

    main > .review-contact-section {
        padding: 56px 20px;
        background: #f8fafc;
    }

    #review-contact-cta {
        box-sizing: border-box;
        display: flex;
        width: min(100%, 1024px);
        flex-direction: column;
        align-items: flex-start;
        justify-content: space-between;
        gap: 24px;
        margin: 0 auto;
        padding: 32px;
        border-radius: 24px;
        background: #111;
        color: #fff;
        box-shadow: 0 24px 60px rgba(15, 23, 42, .14);
    }

    #review-contact-cta .review-contact-eyebrow {
        color: #FD5528;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .18em;
        text-transform: uppercase;
    }

    #review-contact-cta h2 {
        margin-top: 8px;
        color: #fff;
        font-family: 'Space Grotesk', sans-serif;
        font-size: clamp(24px, 3vw, 30px);
        font-weight: 700;
        line-height: 1.2;
    }

    #review-contact-cta p {
        margin-top: 8px;
        color: rgba(255, 255, 255, .72);
        font-size: 14px;
        line-height: 1.6;
    }

    #review-contact-cta .review-contact-button {
        display: inline-flex;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 48px;
        padding: 12px 24px;
        border-radius: 12px;
        background: #FD5528;
        color: #fff;
        font-size: 14px;
        font-weight: 800;
        text-decoration: none;
        transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
    }

    #review-contact-cta .review-contact-button:hover {
        transform: translateY(-2px);
        background: #e94a22;
        box-shadow: 0 10px 24px rgba(253, 85, 40, .28);
    }

    #review-contact-cta .review-contact-button:focus-visible {
        outline: 3px solid rgba(253, 85, 40, .45);
        outline-offset: 3px;
    }

    @media (min-width: 640px) {
        #review-contact-cta {
            flex-direction: row;
            align-items: center;
            padding: 40px;
        }
    }

    @media (min-width: 768px) {
        #client-reviews .review-masonry { column-count: 2; }
    }

    @media (min-width: 1024px) {
        #client-reviews .review-masonry { column-count: 3; }
    }
</style>
@endpush

@section('content')
<main class="bg-white text-slate-900">
    <section class="relative isolate overflow-hidden bg-[#080706] px-5 py-16 text-white sm:px-8 sm:py-20" style="background-color:#080706;color:#ffffff;">
        <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top,rgba(253,85,40,.24),transparent_58%)]"></div>
        <div class="pointer-events-none absolute left-1/2 top-1/2 -z-10 h-[440px] w-[440px] -translate-x-1/2 -translate-y-1/2 rounded-full border border-white/[0.06]"></div>
        <div class="pointer-events-none absolute left-1/2 top-1/2 -z-10 h-[680px] w-[680px] -translate-x-1/2 -translate-y-1/2 rounded-full border border-[#FD5528]/10"></div>
        <div class="mx-auto max-w-6xl text-center">
            <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.07] px-4 py-2 text-sm font-semibold text-white/85 shadow-lg shadow-black/20">
                <img src="{{ asset('assets/icons/google.png') }}" alt="" width="20" height="20" class="h-5 w-5 object-contain">
                <span>Customer reviews from Google</span>
            </div>
            <h1 class="mx-auto max-w-4xl font-[Space_Grotesk] text-4xl font-bold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl">What our clients <span class="text-[#FD5528]">say about us</span></h1>
            <div class="mx-auto mt-5 h-1 w-16 rounded-full bg-[#FD5528]"></div>
            <p class="mx-auto mt-5 max-w-2xl text-base leading-7 text-white/75 sm:text-lg">Read authentic customer feedback about our communication, service, and project delivery.</p>
        </div>
    </section>

    <section id="client-reviews" class="bg-white px-5 py-14 sm:px-8 sm:py-20">
        <div class="mx-auto max-w-6xl">
            <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div><p class="text-xs font-extrabold uppercase tracking-[.22em] text-[#FD5528]">Google Business Profile</p><h2 class="mt-2 font-[Space_Grotesk] text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">Customer reviews</h2><p class="mt-2 text-sm text-slate-600">Customer feedback is shown in its original form.</p></div>
                @if(filled($reviewsUrl))
                    <a href="{{ $reviewsUrl }}" target="_blank" rel="noopener noreferrer" class="google-reviews-cta">
                        <img src="{{ asset('assets/icons/google.png') }}" alt="" width="20" height="20" class="google-reviews-cta__logo">
                        <span>View all reviews on Google</span>
                        <span aria-hidden="true" class="text-base transition-transform group-hover:translate-x-0.5">&#8599;</span>
                    </a>
                @endif
            </div>

            <form id="review-filters" method="GET" action="{{ route('frontend.reviews') }}" class="mb-8 grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-[0_12px_35px_rgba(15,23,42,.05)] sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
                <label class="text-xs font-bold text-slate-700 lg:col-span-4">Search reviews
                    <input type="search" name="q" value="{{ $search }}" placeholder="Reviewer or keyword" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#FD5528] focus:ring-[#FD5528]">
                </label>
                <label class="text-xs font-bold text-slate-700 lg:col-span-2">Platform
                    <select name="platform" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-[#FD5528] focus:ring-[#FD5528]">
                        <option value="all" @selected(($platform ?? 'all') === 'all')>All platforms</option>
                        <option value="Google" @selected(($platform ?? 'all') === 'Google')>Google</option>
                        <option value="Upwork" @selected(($platform ?? 'all') === 'Upwork')>Upwork</option>
                    </select>
                </label>
                <label class="text-xs font-bold text-slate-700 lg:col-span-2">Rating
                    <select name="rating" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-[#FD5528] focus:ring-[#FD5528]">
                        <option value="all" @selected($rating === 'all')>All ratings</option>
                        @foreach([5, 4, 3, 2, 1] as $stars)<option value="{{ $stars }}" @selected($rating === (string) $stars)>{{ $stars }} {{ $stars === 1 ? 'star' : 'stars' }}</option>@endforeach
                    </select>
                </label>
                <label class="text-xs font-bold text-slate-700 lg:col-span-2">Sort by
                    <select name="sort" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-[#FD5528] focus:ring-[#FD5528]">
                        <option value="newest" @selected(($sort ?? 'newest') === 'newest')>Newest first</option>
                        <option value="featured" @selected(($sort ?? 'newest') === 'featured')>Featured first</option>
                        <option value="highest" @selected(($sort ?? 'newest') === 'highest')>Highest rated</option>
                        <option value="lowest" @selected(($sort ?? 'newest') === 'lowest')>Lowest rated</option>
                    </select>
                </label>
                <div class="review-filter-actions flex gap-2 sm:col-span-2 lg:col-span-2"><button type="submit" class="flex-1 rounded-xl bg-[#FD5528] px-4 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-[#FD5528] focus:ring-offset-2">Apply filters</button><a href="{{ route('frontend.reviews') }}" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-400">Reset</a></div>
            </form>

            @if($displayEnabled && ($storedTotalCount ?? 0) > 0)
                <div class="mb-8 rounded-2xl border border-orange-100 bg-gradient-to-r from-orange-50/80 via-white to-white p-5 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="text-sm font-bold text-slate-800">
                            Showing <span id="visibleReviewCount">{{ min(9, $reviews->count()) }}</span> of {{ $reviews->count() }} synchronized Google {{ $reviews->count() === 1 ? 'review' : 'reviews' }}
                        </div>
                        <div class="flex flex-wrap items-center gap-3 text-xs text-slate-600">
                            @foreach([5, 4, 3, 2, 1] as $star)
                                @php
                                    $starCount = $ratingBreakdown[$star] ?? 0;
                                    $pct = $storedTotalCount > 0 ? round(($starCount / $storedTotalCount) * 100) : 0;
                                @endphp
                            <a href="{{ route('frontend.reviews', ['rating' => $star]) }}" class="inline-flex items-center gap-1.5 rounded-lg border px-2.5 py-1.5 font-medium transition focus:outline-none focus:ring-2 focus:ring-[#FD5528] focus:ring-offset-1 {{ $rating === (string) $star ? 'border-[#FD5528] bg-orange-50 text-[#C2410C]' : 'border-slate-200 bg-slate-50 text-slate-600 hover:border-orange-300 hover:bg-orange-50/60' }}">
                                    <span class="font-bold text-slate-800">{{ $star }}★</span>
                                    <span class="text-slate-500">{{ $starCount }} ({{ $pct }}%)</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            @if(! $displayEnabled)
                <div class="rounded-2xl border border-slate-200 bg-slate-50 px-6 py-16 text-center"><h3 class="text-lg font-bold">Reviews are temporarily unavailable</h3><p class="mt-1 text-sm text-slate-500">Please check back later.</p></div>
            @elseif($reviews->count())
                <div class="review-masonry" id="allReviewsGrid">
                    @foreach($reviews as $revIndex => $review)
                        <article data-review-card class="{{ $revIndex >= 9 ? 'hidden ' : '' }}break-inside-avoid flex flex-col rounded-2xl border {{ $review->featured ? 'border-[#FD5528]/40 bg-gradient-to-br from-white to-orange-50/50' : 'border-slate-200 bg-white' }} p-6 shadow-[0_10px_30px_rgba(15,23,42,.05)] transition duration-200 hover:-translate-y-1 hover:border-[#FD5528]/50 hover:shadow-[0_18px_40px_rgba(15,23,42,.09)]">
                            @if($review->featured)<span class="mb-3 self-start rounded-full bg-orange-50 px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-[#FD5528]">Featured review</span>@endif
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 items-center gap-3">
                                    @if($review->reviewer_profile_photo_url)
                                        <img src="{{ $review->reviewer_profile_photo_url }}" alt="" width="48" height="48" loading="lazy" referrerpolicy="no-referrer" class="h-12 w-12 shrink-0 rounded-full bg-slate-100 object-cover">
                                    @else
                                        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor" class="h-6 w-6"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm0 2c-4.42 0-8 2.24-8 5v1h16v-1c0-2.76-3.58-5-8-5Z"/></svg></span>
                                    @endif
                                    <div class="min-w-0"><h3 class="truncate font-bold text-slate-900">{{ $review->reviewer_name ?: 'Anonymous Google reviewer' }}</h3><p class="flex items-center gap-1 text-xs text-slate-500"><img src="{{ asset('assets/icons/google.png') }}" alt="" width="14" height="14" loading="lazy" class="h-3.5 w-3.5 object-contain">Google review</p></div>
                                </div>
                            </div>
                            <div class="mt-5 text-lg tracking-widest text-amber-500" aria-label="{{ $review->rating }} out of 5 stars">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</div>
                            @if(filled($review->comment))
                                <blockquote class="mt-3 flex-1 text-sm leading-7 text-slate-600">
                                    @if(mb_strlen($review->comment) > 260)
                                        <details class="review-copy"><summary class="cursor-pointer list-none"><span class="review-excerpt">“{{ mb_substr($review->comment, 0, 260) }}…”</span><span class="review-full hidden">“{{ $review->comment }}”</span><span class="review-more ml-1 whitespace-nowrap font-bold text-[#FD5528]">Read more</span></summary></details>
                                    @else
                                        “{{ $review->comment }}”
                                    @endif
                                </blockquote>
                            @else
                                <p class="mt-3 flex-1 text-sm italic leading-7 text-slate-500">This reviewer left a star rating without written comments.</p>
                            @endif
                            <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4 text-xs text-slate-400">
                                <time datetime="{{ $review->review_created_at?->toIso8601String() }}">{{ $review->review_created_at?->format('M j, Y') ?? 'Date not provided' }}</time>
                                <span class="inline-flex items-center gap-1 font-semibold text-slate-500"><img src="{{ asset('assets/icons/google.png') }}" alt="" width="14" height="14" loading="lazy" class="h-3.5 w-3.5 object-contain">Google</span>
                            </div>
                        </article>
                    @endforeach
                </div>
                @if($reviews->count() > 9)
                    <div class="mt-9 flex flex-wrap justify-center gap-3">
                        <button type="button" id="loadMoreAllReviewsBtn" class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-bold text-slate-700 shadow-sm transition hover:border-[#FD5528] hover:text-[#FD5528]">
                            Load More Reviews <span class="ml-2" aria-hidden="true">↓</span>
                        </button>
                        <button type="button" id="showAllReviewsBtn" class="inline-flex items-center rounded-xl bg-[#FD5528] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-orange-600">
                            Show All ({{ $reviews->count() }})
                        </button>
                    </div>
                    <script>
                        (function () {
                            const cards = Array.from(document.querySelectorAll('[data-review-card]'));
                            const loadMoreBtn = document.getElementById('loadMoreAllReviewsBtn');
                            const showAllBtn = document.getElementById('showAllReviewsBtn');
                            const counter = document.getElementById('visibleReviewCount');
                            let visible = 9;

                            function updateVisibility() {
                                cards.forEach((c, idx) => c.classList.toggle('hidden', idx >= visible));
                                const shown = Math.min(visible, cards.length);
                                if (counter) counter.textContent = shown;
                                const done = shown >= cards.length;
                                if (loadMoreBtn) loadMoreBtn.classList.toggle('hidden', done);
                                if (showAllBtn) showAllBtn.classList.toggle('hidden', done);
                            }

                            loadMoreBtn?.addEventListener('click', () => {
                                visible += 9;
                                updateVisibility();
                            });

                            showAllBtn?.addEventListener('click', () => {
                                visible = cards.length;
                                updateVisibility();
                            });
                        })();
                    </script>
                @endif
            @else
                @if(($staticTestimonials ?? collect())->isEmpty())
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 px-6 py-12 text-center"><div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-white shadow-sm"><img src="{{ asset('assets/icons/google.png') }}" alt="Google" width="24" height="24" class="h-6 w-6 object-contain"></div><h3 class="mt-4 text-lg font-bold">{{ $integration?->last_sync_status === 'error' ? 'Live Google Business Profile sync pending' : 'Live Google Business Profile reviews will appear here' }}</h3><p class="mx-auto mt-1 max-w-xl text-sm text-slate-500">{{ $integration?->last_sync_status === 'error' ? 'The latest synchronization did not complete. Please try again later.' : 'No reviews match the selected filters.' }}</p>@if($search !== '' || $rating !== 'all' || ($platform ?? 'all') !== 'all')<a href="{{ route('frontend.reviews') }}" class="mt-4 inline-flex rounded-lg bg-white px-4 py-2 text-sm font-bold text-[#FD5528] ring-1 ring-slate-200">Clear filters</a>@endif</div>
                @endif
            @endif

            @if(($staticTestimonials ?? collect())->isNotEmpty())
                <div class="{{ $reviews->count() ? 'mt-14 border-t border-slate-200 pt-12' : '' }}">
                    <div class="mb-7 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[.2em] text-[#FD5528]">Verified Customer Feedback</p>
                            <h2 class="mt-1.5 font-[Space_Grotesk] text-2xl font-bold text-slate-900 sm:text-3xl">Client Reviews & Testimonials ({{ $staticTestimonials->count() }})</h2>
                            <p class="mt-1 text-sm text-slate-500">Showing <span id="visibleStaticCount">{{ min(9, $staticTestimonials->count()) }}</span> of {{ $staticTestimonials->count() }} verified reviews.</p>
                        </div>
                    </div>

                    <div class="review-masonry" id="staticReviewsGrid">
                        @foreach($staticTestimonials as $stIndex => $item)
                            @php
                                $initials = strtoupper(collect(preg_split('/\s+/', trim((string) $item['reviewer_name'])))->filter()->map(fn ($p) => substr($p, 0, 1))->take(2)->implode('')) ?: 'GR';
                            @endphp
                            <article data-static-review-card class="{{ $stIndex >= 9 ? 'hidden ' : '' }}break-inside-avoid flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-[0_10px_30px_rgba(15,23,42,.05)] transition duration-200 hover:-translate-y-1 hover:border-[#FD5528]/50 hover:shadow-[0_18px_40px_rgba(15,23,42,.09)]">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex min-w-0 items-center gap-3">
                                        @if(!empty($item['avatar']))
                                            <img src="{{ asset($item['avatar']) }}" alt="{{ $item['reviewer_name'] }}" width="48" height="48" loading="lazy" decoding="async" class="h-12 w-12 shrink-0 rounded-full bg-slate-100 object-cover">
                                        @else
                                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#FD5528]/10 text-sm font-bold text-[#FD5528]">{{ $initials }}</span>
                                        @endif
                                        <div class="min-w-0">
                                            <h3 class="truncate font-bold text-slate-900">{{ $item['reviewer_name'] }}</h3>
                                            <p class="text-xs text-slate-500">{{ $item['role'] }} • {{ $item['country'] }}</p>
                                        </div>
                                    </div>
                                    @if(!empty($item['platform_url']))
                                        <a href="{{ $item['platform_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $item['platform'] }}">
                                            <img src="{{ asset($item['platform_icon']) }}" alt="{{ $item['platform'] }}" width="24" height="24" loading="lazy" class="h-6 w-6 object-contain opacity-85">
                                        </a>
                                    @else
                                        <img src="{{ asset($item['platform_icon']) }}" alt="{{ $item['platform'] }}" width="24" height="24" loading="lazy" class="h-6 w-6 object-contain opacity-85">
                                    @endif
                                </div>

                                <div class="mt-4 text-lg tracking-widest text-amber-500" aria-label="{{ $item['rating'] }} out of 5 stars">{{ str_repeat('★', $item['rating']) }}</div>

                                @if(filled($item['comment'] ?? null))
                                    <blockquote class="mt-3 flex-1 text-sm leading-7 text-slate-600">
                                        “{{ $item['comment'] }}”
                                    </blockquote>
                                @else
                                    <p class="mt-3 flex-1 text-sm italic leading-7 text-slate-500">Rated {{ $item['rating'] }} stars on {{ $item['platform'] }}.</p>
                                @endif

                                @if(!empty($item['owner_reply']))
                                    <div class="mt-4 rounded-xl border-l-2 border-l-[#FD5528] bg-orange-50/70 px-3.5 py-2.5 text-xs text-slate-600">
                                        <p class="font-bold text-slate-800">Backend Coders India (Owner)</p>
                                        <p class="mt-0.5">{{ $item['owner_reply'] }}</p>
                                    </div>
                                @endif

                                <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4 text-xs text-slate-400">
                                    <span>{{ $item['date_label'] }}</span>
                                    <span class="font-semibold text-[#C2410C]">{{ $item['source_label'] }}</span>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if($staticTestimonials->count() > 9)
                        <div class="mt-9 flex flex-wrap justify-center gap-3">
                            <button type="button" id="loadMoreStaticReviewsBtn" class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-bold text-slate-700 shadow-sm transition hover:border-[#FD5528] hover:text-[#FD5528]">
                                Load More Reviews <span class="ml-2" aria-hidden="true">↓</span>
                            </button>
                            <button type="button" id="showAllStaticReviewsBtn" class="inline-flex items-center rounded-xl bg-[#FD5528] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-orange-600">
                                Show All ({{ $staticTestimonials->count() }})
                            </button>
                        </div>
                        <script>
                            (function () {
                                const cards = Array.from(document.querySelectorAll('[data-static-review-card]'));
                                const loadMoreBtn = document.getElementById('loadMoreStaticReviewsBtn');
                                const showAllBtn = document.getElementById('showAllStaticReviewsBtn');
                                const counter = document.getElementById('visibleStaticCount');
                                let visible = 9;

                                function updateVisibility() {
                                    cards.forEach((c, idx) => c.classList.toggle('hidden', idx >= visible));
                                    const shown = Math.min(visible, cards.length);
                                    if (counter) counter.textContent = shown;
                                    const done = shown >= cards.length;
                                    if (loadMoreBtn) loadMoreBtn.classList.toggle('hidden', done);
                                    if (showAllBtn) showAllBtn.classList.toggle('hidden', done);
                                }

                                loadMoreBtn?.addEventListener('click', () => {
                                    visible += 9;
                                    updateVisibility();
                                });

                                showAllBtn?.addEventListener('click', () => {
                                    visible = cards.length;
                                    updateVisibility();
                                });
                            })();
                        </script>
                    @endif
                </div>
            @endif
        </div>
    </section>

    <section class="review-contact-section bg-slate-50 px-5 py-14 sm:px-8">
        <div id="review-contact-cta" class="mx-auto flex max-w-5xl flex-col items-start justify-between gap-5 rounded-3xl bg-[#111] p-8 text-white sm:flex-row sm:items-center sm:p-10">
            <div class="max-w-2xl"><p class="review-contact-eyebrow text-sm font-bold uppercase tracking-[.18em] text-[#FD5528]">Have a project in mind?</p><h2 class="mt-2 font-[Space_Grotesk] text-2xl font-bold sm:text-3xl">Let’s build something that works.</h2><p class="mt-2 max-w-xl text-sm leading-6 text-white/65">Talk with our team about your goals, scope, and the right next step.</p></div>
            <a href="{{ route('frontend.contact') }}" class="review-contact-button inline-flex shrink-0 rounded-xl bg-[#FD5528] px-6 py-3 text-sm font-bold text-white transition hover:bg-orange-600">Talk to our team <span aria-hidden="true">&#8594;</span></a>
        </div>
    </section>
</main>
<style>
    .review-copy[open] .review-excerpt { display: none; }
    .review-copy[open] .review-full { display: inline !important; }
    .review-copy[open] summary::after { content: 'Read less'; margin-left: .25rem; white-space: nowrap; font-weight: 700; color: #FD5528; }
    .review-copy[open] .review-more { display: none; }
</style>
@endsection
