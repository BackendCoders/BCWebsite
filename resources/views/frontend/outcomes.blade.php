@extends('component.main')

@section('content')
@php
    $grIntegration = $googleReviewsData['integration'] ?? null;
    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($faqs)->map(fn (array $item) => [
            '@type' => 'Question',
            'name' => $item['question'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $item['answer'],
            ],
        ])->values()->all(),
    ];
@endphp

@push('head')
<script type="application/ld+json">
{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush

<main class="overflow-x-hidden bg-white text-slate-900">
    {{-- 1. HERO SECTION – PREMIUM DARK DESIGN --}}
    <section class="relative isolate overflow-hidden bg-[#050507] px-4 py-16 text-white sm:px-6 sm:py-24 lg:px-8" style="background-color:#050507;color:#ffffff;">
        <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_top,rgba(253,85,40,0.22),transparent_55%),radial-gradient(circle_at_bottom_right,rgba(56,189,248,0.10),transparent_45%)]"></div>
        <div class="pointer-events-none absolute left-1/2 top-1/2 -z-10 h-[540px] w-[540px] -translate-x-1/2 -translate-y-1/2 rounded-full border border-white/[0.06]"></div>
        <div class="pointer-events-none absolute left-1/2 top-1/2 -z-10 h-[780px] w-[780px] -translate-x-1/2 -translate-y-1/2 rounded-full border border-[#FD5528]/10"></div>

        <div class="mx-auto max-w-6xl text-center">
            <div class="inline-flex flex-wrap items-center justify-center gap-3 rounded-full border border-white/15 bg-white/[0.05] px-4 py-2 text-xs font-semibold text-white/85 backdrop-blur-md">
                <img src="{{ asset('assets/icons/google.png') }}" alt="Google" width="16" height="16" class="h-4 w-4 object-contain">
                @if($grIntegration?->average_rating !== null)
                    <span>Google Rating {{ number_format((float) $grIntegration->average_rating, 1) }}/5 ({{ number_format((int) ($grIntegration->review_count ?? 0)) }} reviews)</span>
                @else
                    <span>Backend Coders India • Kanpur, Uttar Pradesh</span>
                @endif
            </div>

            <h1 class="mx-auto mt-7 max-w-4xl text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl leading-[1.12]">
                {{ $heroTitle ?? 'Real Teams. Real Software. Real Outcomes.' }}
            </h1>

            <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg">
                {{ $heroSubtitle ?? 'Custom web applications, CRM/ERP platforms, mobile apps, and technical SEO engineered for measurable operational clarity and long-term business growth.' }}
            </p>

            {{-- Floating Stat Cards --}}
            <div class="mx-auto mt-10 grid max-w-4xl grid-cols-2 gap-3 rounded-3xl border border-white/10 bg-white/[0.04] p-4 backdrop-blur-md sm:grid-cols-4 sm:gap-4 sm:p-5">
                <div class="rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-4 text-left">
                    <p class="text-2xl font-extrabold text-white sm:text-3xl" data-countup="{{ max(1, $projects->count()) }}">{{ $projects->count() }}</p>
                    <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-slate-400">Showcased Projects</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-4 text-left">
                    <p class="text-2xl font-extrabold text-white sm:text-3xl" data-countup="{{ $services->count() }}">{{ $services->count() }}</p>
                    <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-slate-400">Core Solutions</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-4 text-left">
                    <p class="text-2xl font-extrabold text-white sm:text-3xl" data-countup="{{ max(1, $publishedBlogsCount) }}">{{ $publishedBlogsCount }}</p>
                    <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-slate-400">Published Guides</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-4 text-left">
                    <p class="text-2xl font-extrabold text-[#FD5528] sm:text-3xl">Feb 2024</p>
                    <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-slate-400">Established</p>
                </div>
            </div>

            <div class="mt-9 flex flex-wrap items-center justify-center gap-3">
                <a href="#enquiry-form" class="inline-flex items-center rounded-xl bg-[#FD5528] px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#FD5528]/30 transition hover:bg-[#e94c20]">
                    Start Your Project
                    <span class="ml-2" aria-hidden="true">→</span>
                </a>
                <a href="{{ route('frontend.project') }}" class="inline-flex items-center rounded-xl border border-white/20 bg-white/5 px-6 py-3.5 text-sm font-bold text-white transition hover:bg-white/10">
                    Explore Portfolio
                </a>
            </div>
        </div>
    </section>

    {{-- 2. COMPANY CAPABILITIES & VERIFIED METRICS (WHITE BACKGROUND) --}}
    <section class="border-b border-slate-100 bg-white px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <div class="mx-auto grid max-w-6xl items-center gap-10 lg:grid-cols-[1fr_1.45fr]">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-[#FD5528]">Core Engineering</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">
                    Built around your business workflows
                </h2>
                <p class="mt-4 text-base leading-relaxed text-slate-600">
                    From Kanpur to clients across India, we deliver maintainable software, high-speed business websites, and search-ready digital architecture.
                </p>
                <div class="mt-6 flex items-baseline gap-3">
                    <span class="text-4xl font-black text-slate-950">{{ $services->count() }}</span>
                    <span class="text-sm font-semibold text-slate-500">specialized service tracks ready for deployment</span>
                </div>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                @foreach($services as $svc)
                    <a href="{{ $svc['url'] }}" class="group flex items-start justify-between gap-3 rounded-2xl border border-slate-200 bg-slate-50/70 p-4 transition hover:-translate-y-0.5 hover:border-[#FD5528] hover:bg-white hover:shadow-md">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-[#FD5528]">{{ $svc['group'] }}</p>
                            <h3 class="mt-1 text-base font-bold text-slate-900 group-hover:text-[#FD5528]">{{ $svc['title'] }}</h3>
                            <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-slate-600">{{ $svc['summary'] }}</p>
                        </div>
                        <span class="mt-1 text-slate-400 transition group-hover:translate-x-0.5 group-hover:text-[#FD5528]" aria-hidden="true">→</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. CLIENT OUTCOMES / PROJECT SHOWCASE SECTION --}}
    <section id="outcomes-projects" class="bg-[radial-gradient(ellipse_at_top,rgba(253,85,40,0.08),transparent_55%),linear-gradient(to_bottom,#ffffff,#f8fafc)] px-4 py-14 sm:px-6 lg:px-8 lg:py-20">
        <div class="mx-auto max-w-6xl">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.25em] text-[#FD5528]">Verified Work</p>
                    <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">
                        Delivered Projects & Outcomes
                    </h2>
                    <p class="mt-2 max-w-2xl text-sm text-slate-600">
                        Real software platforms and client deployments managed through our Laravel CMS.
                    </p>
                </div>

                @if($projectCategories->isNotEmpty())
                    <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter projects by category">
                        <button type="button" data-project-filter="all" class="is-active rounded-full border border-slate-300 bg-slate-950 px-4 py-2 text-xs font-bold text-white transition">
                            All
                        </button>
                        @foreach($projectCategories as $cat)
                            <button type="button" data-project-filter="{{ \Illuminate\Support\Str::slug($cat) }}" class="rounded-full border border-slate-300 bg-white px-4 py-2 text-xs font-bold text-slate-700 transition hover:border-[#FD5528] hover:text-[#FD5528]">
                                {{ $cat }}
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            @if($projects->isNotEmpty())
                <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3" id="outcomes-project-grid">
                    @foreach($projects as $idx => $project)
                        @php
                            $catSlug = \Illuminate\Support\Str::slug((string) ($project->category ?: 'general'));
                            $summaryText = trim(strip_tags((string) ($project->description ?: '')));
                        @endphp
                        <article
                            data-project-card
                            data-category="{{ $catSlug }}"
                            class="{{ $idx >= 6 ? 'hidden ' : '' }}flex h-full flex-col overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-[0_14px_38px_rgba(15,23,42,0.06)] transition hover:-translate-y-1 hover:shadow-[0_20px_50px_rgba(15,23,42,0.1)]"
                        >
                            @if($project->image)
                                <img
                                    src="{{ str_starts_with($project->image, 'http') ? $project->image : asset('storage/' . ltrim($project->image, '/')) }}"
                                    alt="{{ $project->title }}"
                                    width="640"
                                    height="360"
                                    loading="lazy"
                                    decoding="async"
                                    class="h-44 w-full object-cover"
                                >
                            @endif

                            <div class="flex flex-1 flex-col p-6">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="rounded-full bg-[#FD5528]/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#FD5528]">
                                        {{ $project->category ?: 'Software Project' }}
                                    </span>
                                    @if($project->status)
                                        <span class="text-xs font-semibold text-slate-500">{{ $project->status }}</span>
                                    @endif
                                </div>

                                <h3 class="mt-3 text-lg font-extrabold text-slate-950">{{ $project->title }}</h3>
                                @if($project->client_name)
                                    <p class="mt-1 text-xs font-semibold text-slate-500">Client: {{ $project->client_name }}</p>
                                @endif

                                @if($summaryText !== '')
                                    <div class="mt-3 flex-1 text-sm leading-relaxed text-slate-600">
                                        @if(mb_strlen($summaryText) > 160)
                                            <details class="group">
                                                <summary class="cursor-pointer list-none">
                                                    <span class="group-open:hidden">{{ mb_substr($summaryText, 0, 160) }}… <span class="font-bold text-[#FD5528]">Read more</span></span>
                                                    <span class="hidden group-open:inline">{{ $summaryText }} <span class="font-bold text-[#FD5528]">Read less</span></span>
                                                </summary>
                                            </details>
                                        @else
                                            {{ $summaryText }}
                                        @endif
                                    </div>
                                @endif

                                @if(!empty($project->technologies_array))
                                    <div class="mt-4 flex flex-wrap gap-1.5">
                                        @foreach(array_slice($project->technologies_array, 0, 4) as $tech)
                                            <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-700">{{ $tech }}</span>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4 text-xs font-bold">
                                    <a href="{{ route('frontend.project-detail', $project->slug) }}" class="text-[#FD5528] hover:underline">
                                        View Case Study →
                                    </a>
                                    @if($project->live_url)
                                        <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer" class="text-slate-500 hover:text-slate-900">
                                            Live Site ↗
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if($projects->count() > 6)
                    <div class="mt-8 text-center">
                        <button type="button" id="loadMoreProjectsBtn" class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-bold text-slate-800 shadow-sm transition hover:border-[#FD5528] hover:text-[#FD5528]">
                            Load More Projects
                        </button>
                    </div>
                @endif
            @else
                <div class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center text-sm text-slate-600">
                    Projects added in the CMS dashboard will appear here automatically.
                </div>
            @endif
        </div>
    </section>

    {{-- 4. VERIFIED GOOGLE CUSTOMER REVIEWS --}}
    @include('partials.google-reviews-section')

    {{-- 5. LEAD GENERATION SECTION (DARK BACKGROUND) --}}
    <section id="enquiry-form" class="relative overflow-hidden bg-[#0b0d13] px-4 py-16 text-white sm:px-6 lg:px-8 lg:py-24" style="background-color:#0b0d13;color:#ffffff;">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(253,85,40,0.20),transparent_45%)]"></div>

        <div class="relative mx-auto grid max-w-6xl items-start gap-10 lg:grid-cols-[1fr_1.15fr]">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-[#FD5528]">Free Consultation</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                    Your next project could be our next success story.
                </h2>
                <p class="mt-4 text-base leading-relaxed text-slate-300">
                    Tell us what you are building. Our engineering team will review your requirements and respond with practical architecture and timeline options.
                </p>

                <ul class="mt-7 space-y-3 text-sm text-slate-200">
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#FD5528]/20 text-xs font-bold text-[#FD5528]">✓</span>
                        <span>Direct technical scoping without sales fluff</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#FD5528]/20 text-xs font-bold text-[#FD5528]">✓</span>
                        <span>Clear milestone-based quotations and timelines</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#FD5528]/20 text-xs font-bold text-[#FD5528]">✓</span>
                        <span>Dedicated post-launch support and maintenance</span>
                    </li>
                </ul>
            </div>

            <div class="rounded-3xl border border-white/10 bg-slate-900/90 p-6 shadow-2xl sm:p-8">
                <h3 class="text-xl font-bold text-white">Request a Callback</h3>
                <p class="mt-1 text-xs text-slate-400">All enquiries are stored securely in our CRM and reviewed promptly.</p>

                <div id="outcomes-form-feedback" class="mt-4">
                    @if(session('success'))
                        <div class="rounded-xl border border-emerald-500/40 bg-emerald-500/10 p-4 text-sm font-semibold text-emerald-200" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="rounded-xl border border-rose-500/40 bg-rose-500/10 p-4 text-sm font-semibold text-rose-200" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="rounded-xl border border-rose-500/40 bg-rose-500/10 p-4 text-sm text-rose-200" role="alert">
                            <ul class="list-disc pl-4 space-y-1">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <form id="outcomesEnquiryForm" method="POST" action="{{ route('contact.send') }}" class="mt-5 space-y-4">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="out_first_name" class="block text-xs font-semibold text-slate-300">Full Name *</label>
                            <input id="out_first_name" name="first_name" type="text" required value="{{ old('first_name') }}" placeholder="Your name" class="mt-1.5 w-full rounded-xl border border-white/15 bg-slate-950 px-4 py-2.5 text-sm text-white placeholder-slate-500 outline-none focus:border-[#FD5528]">
                        </div>
                        <div>
                            <label for="out_phone" class="block text-xs font-semibold text-slate-300">Phone Number *</label>
                            <input id="out_phone" name="phone" type="tel" required value="{{ old('phone') }}" placeholder="+91 98765 43210" class="mt-1.5 w-full rounded-xl border border-white/15 bg-slate-950 px-4 py-2.5 text-sm text-white placeholder-slate-500 outline-none focus:border-[#FD5528]">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="out_email" class="block text-xs font-semibold text-slate-300">Email Address *</label>
                            <input id="out_email" name="email" type="email" required value="{{ old('email') }}" placeholder="you@company.com" class="mt-1.5 w-full rounded-xl border border-white/15 bg-slate-950 px-4 py-2.5 text-sm text-white placeholder-slate-500 outline-none focus:border-[#FD5528]">
                        </div>
                        <div>
                            <label for="out_service" class="block text-xs font-semibold text-slate-300">Service / Requirement</label>
                            <select id="out_service" name="selected_plan" class="mt-1.5 w-full rounded-xl border border-white/15 bg-slate-950 px-4 py-2.5 text-sm text-white outline-none focus:border-[#FD5528]">
                                <option value="">Select a service</option>
                                @foreach($services as $svc)
                                    <option value="{{ $svc['title'] }}" @selected(old('selected_plan') === $svc['title'])>{{ $svc['title'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="out_message" class="block text-xs font-semibold text-slate-300">Project Details</label>
                        <textarea id="out_message" name="message" rows="3" placeholder="Briefly describe your goals, features, or timeline..." class="mt-1.5 w-full rounded-xl border border-white/15 bg-slate-950 px-4 py-2.5 text-sm text-white placeholder-slate-500 outline-none focus:border-[#FD5528]">{{ old('message') }}</textarea>
                    </div>

                    <div>
                        <label for="out_captcha" id="out_captcha_label" class="block text-xs font-semibold text-slate-300">
                            Verification: What is {{ $captchaNum1 }} + {{ $captchaNum2 }}? *
                        </label>
                        <input id="out_captcha" name="captcha" type="text" inputmode="numeric" required placeholder="Enter sum" class="mt-1.5 w-full rounded-xl border border-white/15 bg-slate-950 px-4 py-2.5 text-sm text-white placeholder-slate-500 outline-none focus:border-[#FD5528]">
                    </div>

                    <button type="submit" id="outcomesSubmitBtn" class="w-full rounded-xl bg-[#FD5528] px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-[#FD5528]/25 transition hover:bg-[#e94c20] disabled:opacity-60">
                        Request Callback
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- 6. SERVICES / SOLUTIONS CARDS WITH CATEGORY FILTERS (DARK SECTION) --}}
    <section class="border-t border-white/10 bg-[#070709] px-4 py-16 text-white sm:px-6 lg:px-8 lg:py-20" style="background-color:#070709;color:#ffffff;">
        <div class="mx-auto max-w-6xl">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.25em] text-[#FD5528]">Solutions</p>
                    <h2 class="mt-2 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                        Services Open for Consultation
                    </h2>
                </div>

                <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter services by category">
                    <button type="button" data-service-filter="all" class="is-active rounded-full border border-[#FD5528] bg-[#FD5528] px-4 py-2 text-xs font-bold text-white transition">
                        All
                    </button>
                    @foreach($serviceGroups as $grp)
                        <button type="button" data-service-filter="{{ \Illuminate\Support\Str::slug($grp) }}" class="rounded-full border border-white/15 bg-white/5 px-4 py-2 text-xs font-bold text-slate-300 transition hover:border-[#FD5528] hover:text-white">
                            {{ $grp }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3" id="outcomes-service-grid">
                @foreach($services as $svc)
                    <article data-service-card data-group="{{ \Illuminate\Support\Str::slug($svc['group']) }}" class="flex h-full flex-col rounded-3xl border border-white/10 bg-slate-900/80 p-6 transition hover:-translate-y-1 hover:border-[#FD5528]/60">
                        <span class="self-start rounded-full bg-[#FD5528]/15 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#FD5528]">
                            {{ $svc['group'] }}
                        </span>
                        <h3 class="mt-4 text-xl font-bold text-white">{{ $svc['title'] }}</h3>
                        <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-300">{{ $svc['summary'] }}</p>

                        <div class="mt-4 flex flex-wrap gap-1.5">
                            @foreach($svc['tags'] as $tag)
                                <span class="rounded-lg border border-white/10 bg-white/5 px-2.5 py-1 text-[11px] font-semibold text-slate-300">{{ $tag }}</span>
                            @endforeach
                        </div>

                        <div class="mt-6 flex items-center justify-between border-t border-white/10 pt-4 text-xs font-bold">
                            <a href="{{ $svc['url'] }}" class="text-[#FD5528] hover:underline">Explore Service →</a>
                            <a href="#enquiry-form" class="text-slate-300 hover:text-white">Enquire</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. FAQ ACCORDION (DARK SECTION) --}}
    <section class="border-t border-white/10 bg-[#0b0d13] px-4 py-16 text-white sm:px-6 lg:px-8 lg:py-20" style="background-color:#0b0d13;color:#ffffff;">
        <div class="mx-auto max-w-4xl">
            <h2 class="text-center text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                Frequently Asked Questions
            </h2>

            <div class="mt-10 divide-y divide-white/10 rounded-3xl border border-white/10 bg-slate-900/60 px-6">
                @foreach($faqs as $i => $faq)
                    <div class="py-5">
                        <button
                            type="button"
                            class="flex w-full items-center justify-between gap-4 text-left text-base font-bold text-white transition hover:text-[#FD5528]"
                            aria-expanded="{{ $i === 0 ? 'true' : 'false' }}"
                            aria-controls="outcomes-faq-panel-{{ $i }}"
                            data-faq-toggle
                        >
                            <span>{{ $faq['question'] }}</span>
                            <span class="shrink-0 text-xl font-normal text-[#FD5528]" data-faq-icon>{{ $i === 0 ? '−' : '+' }}</span>
                        </button>
                        <div id="outcomes-faq-panel-{{ $i }}" class="{{ $i === 0 ? '' : 'hidden ' }}mt-3 text-sm leading-relaxed text-slate-300">
                            {{ $faq['answer'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</main>

<script>
(function () {
    // 1. Project category filter + Load More
    const projectFilterBtns = document.querySelectorAll('[data-project-filter]');
    const projectCards = Array.from(document.querySelectorAll('[data-project-card]'));
    const loadMoreBtn = document.getElementById('loadMoreProjectsBtn');
    let visibleLimit = 6;
    let activeProjectFilter = 'all';

    function renderProjects() {
        let shown = 0;
        let totalMatching = 0;
        projectCards.forEach((card) => {
            const matches = activeProjectFilter === 'all' || card.dataset.category === activeProjectFilter;
            if (!matches) {
                card.classList.add('hidden');
                return;
            }
            totalMatching++;
            if (shown < visibleLimit) {
                card.classList.remove('hidden');
                shown++;
            } else {
                card.classList.add('hidden');
            }
        });
        if (loadMoreBtn) {
            loadMoreBtn.classList.toggle('hidden', shown >= totalMatching);
        }
    }

    projectFilterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeProjectFilter = btn.dataset.projectFilter;
            visibleLimit = 6;
            projectFilterBtns.forEach((b) => {
                b.classList.remove('bg-slate-950', 'text-white');
                b.classList.add('bg-white', 'text-slate-700');
            });
            btn.classList.add('bg-slate-950', 'text-white');
            btn.classList.remove('bg-white', 'text-slate-700');
            renderProjects();
        });
    });

    loadMoreBtn?.addEventListener('click', () => {
        visibleLimit += 6;
        renderProjects();
    });

    // 2. Service category filter
    const serviceFilterBtns = document.querySelectorAll('[data-service-filter]');
    const serviceCards = document.querySelectorAll('[data-service-card]');
    serviceFilterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.serviceFilter;
            serviceFilterBtns.forEach((b) => {
                b.classList.remove('bg-[#FD5528]', 'border-[#FD5528]', 'text-white');
                b.classList.add('bg-white/5', 'border-white/15', 'text-slate-300');
            });
            btn.classList.add('bg-[#FD5528]', 'border-[#FD5528]', 'text-white');
            btn.classList.remove('bg-white/5', 'border-white/15', 'text-slate-300');

            serviceCards.forEach((card) => {
                const show = target === 'all' || card.dataset.group === target;
                card.classList.toggle('hidden', !show);
            });
        });
    });

    // 3. FAQ Accordion
    document.querySelectorAll('[data-faq-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            const panel = document.getElementById(btn.getAttribute('aria-controls'));
            const icon = btn.querySelector('[data-faq-icon]');
            btn.setAttribute('aria-expanded', expanded ? 'false' : 'true');
            if (panel) panel.classList.toggle('hidden', expanded);
            if (icon) icon.textContent = expanded ? '+' : '−';
        });
    });

    // 4. Enquiry form AJAX submission with duplicate-submit protection
    const form = document.getElementById('outcomesEnquiryForm');
    const submitBtn = document.getElementById('outcomesSubmitBtn');
    const feedback = document.getElementById('outcomes-form-feedback');
    const captchaLabel = document.getElementById('out_captcha_label');

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (submitBtn.disabled) return;
        submitBtn.disabled = true;
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Submitting...';

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: new FormData(form),
            });
            const data = await res.json().catch(() => ({}));

            if (res.ok && data.success) {
                feedback.innerHTML = `<div class="rounded-xl border border-emerald-500/40 bg-emerald-500/10 p-4 text-sm font-semibold text-emerald-200" role="alert">${data.message || 'Thank you! Your enquiry has been received.'}</div>`;
                form.reset();
            } else {
                const msg = data.message || 'Please check the form fields and try again.';
                feedback.innerHTML = `<div class="rounded-xl border border-rose-500/40 bg-rose-500/10 p-4 text-sm font-semibold text-rose-200" role="alert">${msg}</div>`;
                if (data.new_question && captchaLabel) {
                    captchaLabel.textContent = `Verification: ${data.new_question} *`;
                }
            }
        } catch (_err) {
            feedback.innerHTML = `<div class="rounded-xl border border-rose-500/40 bg-rose-500/10 p-4 text-sm font-semibold text-rose-200" role="alert">Network error. Please try again or call +91 9140092133.</div>`;
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    });
    // 5. Subtle count-up animation for metric cards
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = parseInt(el.dataset.countup || '0', 10);
                if (!target || el.dataset.counted === '1') return;
                el.dataset.counted = '1';
                const start = performance.now();
                const duration = 600;
                const step = (now) => {
                    const progress = Math.min(1, (now - start) / duration);
                    el.textContent = Math.max(1, Math.round(target * progress));
                    if (progress < 1) requestAnimationFrame(step);
                    else el.textContent = target;
                };
                requestAnimationFrame(step);
                observer.unobserve(el);
            });
        }, { threshold: 0.3 });
        document.querySelectorAll('[data-countup]').forEach((el) => observer.observe(el));
    }
})();
</script>
@endsection
