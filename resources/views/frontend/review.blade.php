@extends('component.main')

@section('content')
<main class="bg-white text-slate-900">
    <section class="relative isolate overflow-hidden bg-[#050507] px-5 py-20 text-white sm:px-8 sm:py-28" style="background-color:#050507;color:#ffffff;">
        <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top,rgba(253,85,40,.22),transparent_56%)]"></div>
        <div class="pointer-events-none absolute left-1/2 top-1/2 -z-10 h-[520px] w-[520px] -translate-x-1/2 -translate-y-1/2 rounded-full border border-white/[0.06]"></div>
        <div class="pointer-events-none absolute left-1/2 top-1/2 -z-10 h-[760px] w-[760px] -translate-x-1/2 -translate-y-1/2 rounded-full border border-[#FD5528]/10"></div>
        <div class="mx-auto max-w-6xl text-center">
            <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-4 py-2 text-sm text-white/80">
                <img src="{{ asset('assets/icons/google.png') }}" alt="Google" width="20" height="20" class="h-5 w-5 object-contain">
                <span>Customer reviews from Google</span>
            </div>
            <h1 class="font-[Space_Grotesk] text-4xl font-bold tracking-tight sm:text-6xl">What Our <span class="text-[#FD5528]">Clients Say</span></h1>
            <p class="mx-auto mt-5 max-w-2xl text-base leading-7 text-white/70 sm:text-lg">Verified customer reviews synchronized from Backend Coders India’s Google Business Profile and stored in our database.</p>
            <div class="mx-auto mt-10 grid max-w-3xl grid-cols-1 gap-3 rounded-2xl border border-white/10 bg-white/[.06] p-4 sm:grid-cols-3 sm:p-5">
                <div class="rounded-xl px-3 py-2"><p class="text-3xl font-bold text-white">{{ $integration?->review_count !== null ? number_format($integration->review_count) : '—' }}</p><p class="mt-1 text-xs uppercase tracking-wider text-white/55">Total Google reviews</p></div>
                <div class="rounded-xl border-white/10 px-3 py-2 sm:border-x">
                    @if($integration?->average_rating !== null)
                        <p class="text-3xl font-bold text-white">{{ number_format((float) $integration->average_rating, 1) }} <span class="text-base font-medium text-white/60">/ 5</span></p>
                        <p class="mt-1 text-lg tracking-widest text-amber-400" aria-label="Google average rating {{ number_format((float) $integration->average_rating, 1) }} out of 5">{{ str_repeat('★', (int) round((float) $integration->average_rating)) }}{{ str_repeat('☆', 5 - (int) round((float) $integration->average_rating)) }}</p>
                    @else
                        <p class="text-3xl font-bold text-white">—</p>
                    @endif
                    <p class="mt-1 text-xs uppercase tracking-wider text-white/55">Google's overall rating</p>
                </div>
                <div class="rounded-xl px-3 py-2"><p class="text-base font-bold text-white">{{ $integration?->last_synced_at?->diffForHumans() ?? 'Awaiting first sync' }}</p><p class="mt-1 text-xs uppercase tracking-wider text-white/55">Last successful sync</p></div>
            </div>
            <div class="mt-9 flex flex-wrap justify-center gap-3">
                <a href="#client-reviews" class="inline-flex items-center rounded-lg bg-[#FD5528] px-6 py-3 text-sm font-bold text-white shadow-lg shadow-orange-950/30 transition hover:bg-orange-600">Read customer reviews <span class="ml-2" aria-hidden="true">↓</span></a>
                @if(filled($reviewUrl))<a href="{{ $reviewUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center rounded-lg border border-white/20 px-6 py-3 text-sm font-bold text-white transition hover:bg-white/10">Write a Google Review <span class="ml-2" aria-hidden="true">↗</span></a>@endif
                @if(filled($reviewsUrl))<a href="{{ $reviewsUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center rounded-lg border border-white/20 px-6 py-3 text-sm font-bold text-white transition hover:bg-white/10">View All Google Reviews <span class="ml-2" aria-hidden="true">↗</span></a>@endif
            </div>
        </div>
    </section>

    <section id="client-reviews" class="px-5 py-16 sm:px-8 sm:py-20">
        <div class="mx-auto max-w-6xl">
            <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div><p class="text-sm font-bold uppercase tracking-[.2em] text-[#FD5528]">Google Business Profile</p><h2 class="mt-2 font-[Space_Grotesk] text-3xl font-bold sm:text-4xl">Customer reviews</h2><p class="mt-2 text-sm text-slate-500">Ratings and review text are presented in their original form.</p></div>
                @if(filled($reviewsUrl))<a href="{{ $reviewsUrl }}" target="_blank" rel="noopener noreferrer" class="text-sm font-bold text-[#FD5528] hover:text-orange-700">View all reviews on Google ↗</a>@endif
            </div>

            <form method="GET" action="{{ route('frontend.reviews') }}" class="mb-8 grid gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 md:grid-cols-12 md:items-end">
                <label class="text-xs font-semibold text-slate-600 md:col-span-4">Search reviews
                    <input type="search" name="q" value="{{ $search }}" placeholder="Reviewer or keyword" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#FD5528] focus:ring-[#FD5528]">
                </label>
                <label class="text-xs font-semibold text-slate-600 md:col-span-2">Platform
                    <select name="platform" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-[#FD5528] focus:ring-[#FD5528]">
                        <option value="all" @selected(($platform ?? 'all') === 'all')>All platforms</option>
                        <option value="Google" @selected(($platform ?? 'all') === 'Google')>Google</option>
                        <option value="Upwork" @selected(($platform ?? 'all') === 'Upwork')>Upwork</option>
                    </select>
                </label>
                <label class="text-xs font-semibold text-slate-600 md:col-span-2">Rating
                    <select name="rating" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-[#FD5528] focus:ring-[#FD5528]">
                        <option value="all" @selected($rating === 'all')>All ratings</option>
                        @foreach([5, 4, 3, 2, 1] as $stars)<option value="{{ $stars }}" @selected($rating === (string) $stars)>{{ $stars }} {{ $stars === 1 ? 'star' : 'stars' }}</option>@endforeach
                    </select>
                </label>
                <label class="text-xs font-semibold text-slate-600 md:col-span-2">Sort by
                    <select name="sort" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm focus:border-[#FD5528] focus:ring-[#FD5528]">
                        <option value="newest" @selected(($sort ?? 'newest') === 'newest')>Newest first</option>
                        <option value="featured" @selected(($sort ?? 'newest') === 'featured')>Featured first</option>
                        <option value="highest" @selected(($sort ?? 'newest') === 'highest')>Highest rated</option>
                        <option value="lowest" @selected(($sort ?? 'newest') === 'lowest')>Lowest rated</option>
                    </select>
                </label>
                <div class="flex gap-2 md:col-span-2"><button class="flex-1 rounded-xl bg-[#FD5528] px-4 py-2.5 text-sm font-bold text-white hover:bg-orange-600">Apply</button><a href="{{ route('frontend.reviews') }}" class="rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100">Reset</a></div>
            </form>

            @if($displayEnabled && ($storedTotalCount ?? 0) > 0)
                <div class="mb-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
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
                                <a href="{{ route('frontend.reviews', ['rating' => $star]) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1 hover:border-[#FD5528]">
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
                <div class="columns-1 gap-5 space-y-5 md:columns-2 lg:columns-3" id="allReviewsGrid">
                    @foreach($reviews as $revIndex => $review)
                        <article data-review-card class="{{ $revIndex >= 9 ? 'hidden ' : '' }}break-inside-avoid flex flex-col rounded-2xl border border-slate-200/90 bg-white p-6 shadow-[0_10px_30px_rgba(15,23,42,.05)] transition hover:-translate-y-0.5 hover:shadow-[0_18px_40px_rgba(15,23,42,.09)]">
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

                    <div class="columns-1 gap-5 space-y-5 md:columns-2 lg:columns-3" id="staticReviewsGrid">
                        @foreach($staticTestimonials as $stIndex => $item)
                            @php
                                $initials = strtoupper(collect(preg_split('/\s+/', trim((string) $item['reviewer_name'])))->filter()->map(fn ($p) => substr($p, 0, 1))->take(2)->implode('')) ?: 'GR';
                            @endphp
                            <article data-static-review-card class="{{ $stIndex >= 9 ? 'hidden ' : '' }}break-inside-avoid flex flex-col rounded-2xl border border-slate-200/90 bg-white p-6 shadow-[0_10px_30px_rgba(15,23,42,.05)] transition hover:-translate-y-0.5 hover:shadow-[0_18px_40px_rgba(15,23,42,.09)]">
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
                                    <div class="mt-4 rounded-xl border border-slate-100 bg-slate-50 px-3.5 py-2.5 text-xs text-slate-600">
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

    <section class="bg-slate-50 px-5 py-14 sm:px-8">
        <div class="mx-auto flex max-w-5xl flex-col items-start justify-between gap-5 rounded-3xl bg-[#111] p-8 text-white sm:flex-row sm:items-center sm:p-10">
            <div><p class="text-sm font-bold uppercase tracking-[.18em] text-[#FD5528]">Have a project in mind?</p><h2 class="mt-2 font-[Space_Grotesk] text-2xl font-bold sm:text-3xl">Let’s build something that works.</h2><p class="mt-2 max-w-xl text-sm leading-6 text-white/65">Talk with our team about your goals, scope, and the right next step.</p></div>
            <a href="{{ route('frontend.contact') }}" class="inline-flex shrink-0 rounded-xl bg-[#FD5528] px-6 py-3 text-sm font-bold text-white transition hover:bg-orange-600">Talk to our team <span class="ml-2" aria-hidden="true">→</span></a>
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
