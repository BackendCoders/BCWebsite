@php
    $grData = $googleReviewsData ?? [
        'display_enabled' => true,
        'integration' => null,
        'reviews' => collect(),
        'review_url' => config('services.google_business.review_url'),
        'reviews_url' => config('services.google_business.reviews_url') ?: config('services.google_business.maps_cid_url'),
    ];
    $grIntegration = $grData['integration'] ?? null;
    $grReviews = $grData['reviews'] ?? collect();
    $grDisplayEnabled = (bool) ($grData['display_enabled'] ?? true);
    $grReviewUrl = $grData['review_url'] ?? null;
    $grReviewsUrl = $grData['reviews_url'] ?? null;
@endphp

@if($grDisplayEnabled)
<section id="google-reviews" class="relative overflow-hidden bg-slate-50/80 px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
    <div class="mx-auto max-w-7xl">
        <div class="flex flex-col gap-6 rounded-3xl border border-slate-200/80 bg-white p-6 shadow-[0_16px_45px_rgba(15,23,42,0.06)] sm:p-8 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-slate-700">
                    <img src="{{ asset('assets/icons/google.png') }}" alt="Google" width="16" height="16" loading="lazy" class="h-4 w-4 object-contain">
                    <span>Google Business Profile</span>
                </div>
                <h2 class="mt-4 text-3xl font-bold tracking-tight text-slate-950 sm:text-4xl">
                    Verified Google <span class="text-[#FD5528]">Customer Reviews</span>
                </h2>
                <div class="mt-3 flex flex-wrap items-center gap-3 text-sm text-slate-600">
                    @if($grIntegration?->average_rating !== null)
                        <span class="text-xl font-extrabold text-slate-950">{{ number_format((float) $grIntegration->average_rating, 1) }}</span>
                        <span class="text-lg tracking-wider text-amber-500" aria-label="Google rating {{ number_format((float) $grIntegration->average_rating, 1) }} out of 5">{{ str_repeat('★', (int) round((float) $grIntegration->average_rating)) }}{{ str_repeat('☆', 5 - (int) round((float) $grIntegration->average_rating)) }}</span>
                        <span class="font-medium text-slate-600">
                            Based on {{ number_format((int) ($grIntegration->review_count ?? $grReviews->count())) }} Google {{ ((int) ($grIntegration->review_count ?? $grReviews->count())) === 1 ? 'review' : 'reviews' }}
                        </span>
                    @else
                        <span>Genuine reviews synced from Backend Coders India’s Google Business Profile.</span>
                    @endif
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('frontend.reviews') }}" class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-bold text-slate-800 transition hover:border-[#FD5528] hover:text-[#FD5528]">
                    View All Google Reviews
                </a>
                @if(filled($grReviewUrl))
                    <a href="{{ $grReviewUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center rounded-xl bg-[#FD5528] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-[#FD5528]/20 transition hover:bg-[#e94c20]">
                        Write a Google Review
                    </a>
                @elseif(filled($grReviewsUrl))
                    <a href="{{ $grReviewsUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center rounded-xl bg-[#FD5528] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-[#FD5528]/20 transition hover:bg-[#e94c20]">
                        View on Google Maps
                    </a>
                @endif
            </div>
        </div>

        @if($grReviews->count())
            <div class="mt-8 columns-1 gap-5 space-y-5 md:columns-2 lg:columns-3" id="googleReviewsGrid">
                @foreach($grReviews as $grIndex => $review)
                    <article data-google-review-card class="{{ $grIndex >= 6 ? 'hidden ' : '' }}break-inside-avoid flex flex-col rounded-2xl border border-slate-200/90 bg-white p-6 shadow-[0_10px_30px_rgba(15,23,42,.05)] transition hover:-translate-y-0.5 hover:shadow-[0_18px_40px_rgba(15,23,42,.09)]">
                        <div class="flex items-center gap-3">
                            @if($review->reviewer_profile_photo_url)
                                <img src="{{ $review->reviewer_profile_photo_url }}" alt="" width="44" height="44" loading="lazy" referrerpolicy="no-referrer" class="h-11 w-11 shrink-0 rounded-full bg-slate-100 object-cover">
                            @else
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm0 2c-4.42 0-8 2.24-8 5v1h16v-1c0-2.76-3.58-5-8-5Z"/></svg>
                                </span>
                            @endif
                            <div class="min-w-0">
                                <h3 class="truncate text-sm font-bold text-slate-900">{{ $review->reviewer_name ?: 'Anonymous Google reviewer' }}</h3>
                                <p class="flex items-center gap-1 text-xs text-slate-500">
                                    <img src="{{ asset('assets/icons/google.png') }}" alt="" width="14" height="14" loading="lazy" class="h-3.5 w-3.5 object-contain">
                                    <span>Google review</span>
                                </p>
                            </div>
                        </div>

                        <div class="mt-4 text-base tracking-widest text-amber-500" aria-label="{{ $review->rating }} out of 5 stars">
                            {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                        </div>

                        @if(filled($review->comment))
                            <blockquote class="mt-3 flex-1 text-sm leading-6 text-slate-600">
                                @if(mb_strlen($review->comment) > 220)
                                    <details class="group">
                                        <summary class="cursor-pointer list-none">
                                            <span class="group-open:hidden">“{{ mb_substr($review->comment, 0, 220) }}…” <span class="font-bold text-[#FD5528]">Read more</span></span>
                                            <span class="hidden group-open:inline">“{{ $review->comment }}” <span class="font-bold text-[#FD5528]">Read less</span></span>
                                        </summary>
                                    </details>
                                @else
                                    “{{ $review->comment }}”
                                @endif
                            </blockquote>
                        @else
                            <p class="mt-3 flex-1 text-sm italic leading-6 text-slate-500">This reviewer left a star rating without written comments.</p>
                        @endif

                        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-3 text-xs text-slate-400">
                            <time datetime="{{ $review->review_created_at?->toIso8601String() }}">{{ $review->review_created_at?->format('M j, Y') ?? 'Verified on Google' }}</time>
                            <span class="font-semibold text-slate-500">Google</span>
                        </div>
                    </article>
                @endforeach
            </div>
            @if($grReviews->count() > 6)
                <div class="mt-8 text-center">
                    <button type="button" id="loadMoreGoogleReviewsBtn" class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-bold text-slate-800 shadow-sm transition hover:border-[#FD5528] hover:text-[#FD5528]">
                        Load More Reviews
                    </button>
                </div>
                <script>
                    (function () {
                        const btn = document.getElementById('loadMoreGoogleReviewsBtn');
                        if (!btn) return;
                        btn.addEventListener('click', function () {
                            document.querySelectorAll('[data-google-review-card].hidden').forEach(function (card) {
                                card.classList.remove('hidden');
                            });
                            btn.classList.add('hidden');
                        });
                    })();
                </script>
            @endif
        @else
            <div class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center">
                <p class="text-sm font-semibold text-slate-700">Google Business Profile reviews will appear here automatically once synchronized.</p>
                <p class="mt-1 text-xs text-slate-500">No placeholder or fabricated reviews are displayed.</p>
            </div>
        @endif
    </div>
</section>
@endif
