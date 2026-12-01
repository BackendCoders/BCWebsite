@extends('component.main')
@section('content')

@php
    $metaAdsBreadcrumb = [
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
                'name' => 'Services',
                'item' => route('frontend.service'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => 'Meta Ads Management Services in Kanpur',
                'item' => 'https://backendcodersindia.com/page/meta-ads',
            ],
        ],
    ];

    $metaAdsService = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        '@id' => 'https://backendcodersindia.com/page/meta-ads#service',
        'name' => 'Meta Ads Management Services in Kanpur',
        'serviceType' => 'Facebook & Instagram Paid Advertising',
        'description' => 'Structured Facebook and Instagram advertising services in Kanpur including lead generation campaigns, audience targeting, retargeting, creative copywriting, and transparent performance reporting.',
        'url' => 'https://backendcodersindia.com/page/meta-ads',
        'provider' => [
            '@type' => 'Organization',
            '@id' => 'https://backendcodersindia.com/#organization',
            'name' => 'Backend Coders India',
            'url' => 'https://backendcodersindia.com',
        ],
        'areaServed' => [
            ['@type' => 'City', 'name' => 'Kanpur'],
            ['@type' => 'State', 'name' => 'Uttar Pradesh'],
            ['@type' => 'Country', 'name' => 'India'],
        ],
    ];

    $metaAdsFaqs = [
        [
            'question' => 'What are Meta Ads and how do they work?',
            'answer' => 'Meta Ads are paid advertising campaigns run across Facebook, Instagram, Messenger, and the Audience Network through Meta Ads Manager. Campaigns are structured around specific objectives—such as lead forms, website traffic, or WhatsApp messages—and delivered to audiences defined by location, age, interests, and custom retargeting lists.',
        ],
        [
            'question' => 'How much do Meta Ads management services cost in Kanpur?',
            'answer' => 'Management pricing depends on campaign complexity, number of active ad sets, creative requirements, and reporting cadence. We provide tailored monthly retainers after reviewing your business goals—request a custom quote for a transparent scope breakdown.',
        ],
        [
            'question' => 'Can Meta Ads help local businesses generate enquiries?',
            'answer' => 'Yes. Location-radius targeting around Kanpur neighborhoods combined with Instant Lead Forms or Click-to-WhatsApp ads allows coaching institutes, real estate developers, retail stores, clinics, and service providers to reach nearby prospective customers directly in their social feeds.',
        ],
        [
            'question' => 'Is Facebook and Instagram advertising budget included in management fees?',
            'answer' => 'No. Your Meta advertising spend is separate from our management fee and is billed directly to your own Meta Ads Manager payment method. This gives you full ownership of your ad account, billing receipts, pixel data, and audience insights.',
        ],
        [
            'question' => 'How long does it take to evaluate Meta Ads campaign performance?',
            'answer' => 'Meta’s delivery system typically requires an initial learning phase of 7 to 14 days to gather impression and click data across creatives and audience segments. Meaningful cost-per-lead evaluation and creative optimization usually happen over the first 30 days of active delivery.',
        ],
    ];

    $metaAdsFaqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => array_map(function ($faq) {
            return [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer'],
                ],
            ];
        }, $metaAdsFaqs),
    ];
@endphp

@push('head')
    <script type="application/ld+json">{!! json_encode($metaAdsBreadcrumb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
    <script type="application/ld+json">{!! json_encode($metaAdsService, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
    <script type="application/ld+json">{!! json_encode($metaAdsFaqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
@endpush

<!-- SECTION 1: HERO -->
<section class="bg-white py-16 border-b border-slate-100">
  <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-12 items-center">

    <div>
      <span class="inline-flex items-center gap-2 rounded-full bg-orange-50 border border-orange-200 px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-[#FD5528] mb-4">
        Facebook &amp; Instagram Advertising
      </span>

      <h1 class="text-4xl font-bold leading-tight text-gray-900 sm:text-5xl">
        Meta Ads Management Services <span class="text-[#FD5528]">in Kanpur</span>
      </h1>

      <p class="mt-6 text-gray-600 leading-relaxed">
        Reach local customers across Facebook and Instagram with structured, audience-focused advertising campaigns. As a dedicated Meta Ads agency in Kanpur, Backend Coders India plans, launches, and optimizes paid social campaigns built around genuine lead generation, website traffic, and brand visibility.
      </p>

      <p class="mt-4 text-gray-600 leading-relaxed">
        From local radius targeting and ad copywriting to Meta Pixel event tracking and retargeting, we manage your campaigns transparently while you retain 100% ownership of your ad account and spend.
      </p>

      <div class="mt-6 inline-flex flex-wrap items-center gap-3 rounded-2xl border border-orange-200 bg-orange-50/70 px-4 py-2.5 shadow-sm">
        <span class="text-sm font-bold text-slate-900">Custom Campaign Pricing</span>
        <span class="text-slate-300" aria-hidden="true">|</span>
        <a href="#pricing" class="text-xs sm:text-sm font-semibold text-[#FD5528] hover:underline">
          Request a Custom Quote &rarr;
        </a>
      </div>

      <div class="mt-8 flex flex-wrap items-center gap-4">
        <a href="{{ route('frontend.contact') }}"
          class="inline-block bg-[#FD5528] text-white px-6 py-3.5 rounded-xl font-semibold shadow hover:bg-orange-600 transition">
          Get a Free Consultation
        </a>
        <a href="#contact"
          class="inline-block border border-slate-300 bg-white text-slate-800 px-6 py-3.5 rounded-xl font-semibold hover:border-[#FD5528] hover:text-[#FD5528] transition">
          Discuss Your Campaign
        </a>
      </div>
    </div>

    <div>
      <img
        src="https://images.unsplash.com/photo-1611162617213-7d7a39e9b1d7"
        alt="Meta Ads Management Services in Kanpur for Facebook and Instagram Advertising"
        width="1200"
        height="800"
        loading="eager"
        class="rounded-2xl shadow-lg w-full object-cover"
      >
    </div>

  </div>
</section>

<!-- SECTION 2: META ADS SERVICES -->
<section class="py-16 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center max-w-3xl mx-auto mb-12">
      <span class="text-xs font-bold uppercase tracking-[0.3em] text-[#FD5528]">Core Capabilities</span>
      <h2 class="text-3xl font-bold text-gray-900 mt-2 sm:text-4xl">
        Facebook &amp; Instagram Advertising Services We Provide
      </h2>
      <p class="mt-4 text-gray-600">
        Every campaign is tailored to your business objective, target geography, and creative assets without relying on generic templates.
      </p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
      <article class="rounded-[1.5rem] border border-[#FD5528]/25 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <span class="text-[0.65rem] font-semibold uppercase tracking-[0.25em] text-[#FD5528]">Campaign Setup</span>
        <h3 class="mt-2 text-lg font-bold text-gray-900">Facebook Ads Campaign Management</h3>
        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
          Structured campaign setup across Feeds, Stories, and Marketplace with clear objective selection, budget pacing, and placement controls.
        </p>
      </article>

      <article class="rounded-[1.5rem] border border-[#FD5528]/25 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <span class="text-[0.65rem] font-semibold uppercase tracking-[0.25em] text-[#FD5528]">Visual Discovery</span>
        <h3 class="mt-2 text-lg font-bold text-gray-900">Instagram Ads Campaign Management</h3>
        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
          Reels, Stories, and Feed placements formatted for mobile-first engagement to showcase products, offers, and local services.
        </p>
      </article>

      <article class="rounded-[1.5rem] border border-[#FD5528]/25 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <span class="text-[0.65rem] font-semibold uppercase tracking-[0.25em] text-[#FD5528]">Enquiry Capture</span>
        <h3 class="mt-2 text-lg font-bold text-gray-900">Lead Generation Campaigns</h3>
        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
          Instant Lead Forms, Click-to-WhatsApp ads, and landing page conversion campaigns designed to capture qualified prospect details.
        </p>
      </article>

      <article class="rounded-[1.5rem] border border-[#FD5528]/25 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <span class="text-[0.65rem] font-semibold uppercase tracking-[0.25em] text-[#FD5528]">Qualified Clicks</span>
        <h3 class="mt-2 text-lg font-bold text-gray-900">Website Traffic Campaigns</h3>
        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
          Targeted traffic campaigns directing prospective buyers to your service pages, product catalogs, or appointment booking pages.
        </p>
      </article>

      <article class="rounded-[1.5rem] border border-[#FD5528]/25 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <span class="text-[0.65rem] font-semibold uppercase tracking-[0.25em] text-[#FD5528]">Follow-Up Reach</span>
        <h3 class="mt-2 text-lg font-bold text-gray-900">Retargeting &amp; Remarketing</h3>
        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
          Custom audience segments that re-engage previous website visitors, video viewers, and Instagram engagers who did not enquire initially.
        </p>
      </article>

      <article class="rounded-[1.5rem] border border-[#FD5528]/25 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <span class="text-[0.65rem] font-semibold uppercase tracking-[0.25em] text-[#FD5528]">Messaging</span>
        <h3 class="mt-2 text-lg font-bold text-gray-900">Creative &amp; Ad Copy Development</h3>
        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
          Clear headlines, persuasive primary copy, and call-to-action variations written for your target audience without misleading claims.
        </p>
      </article>

      <article class="rounded-[1.5rem] border border-[#FD5528]/25 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <span class="text-[0.65rem] font-semibold uppercase tracking-[0.25em] text-[#FD5528]">Segmentation</span>
        <h3 class="mt-2 text-lg font-bold text-gray-900">Audience Research &amp; Targeting</h3>
        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
          Pin-code and radius targeting across Kanpur alongside interest, demographic, and lookalike audience testing.
        </p>
      </article>

      <article class="rounded-[1.5rem] border border-[#FD5528]/25 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <span class="text-[0.65rem] font-semibold uppercase tracking-[0.25em] text-[#FD5528]">Transparency</span>
        <h3 class="mt-2 text-lg font-bold text-gray-900">Campaign Optimization &amp; Reporting</h3>
        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
          Ongoing monitoring of CTR, CPC, frequency, and cost-per-lead with clear monthly summaries and next-step recommendations.
        </p>
      </article>
    </div>
  </div>
</section>

<!-- SECTION 3: HOW META ADS HELP KANPUR BUSINESSES -->
<section class="py-16 bg-white">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center max-w-3xl mx-auto mb-12">
      <span class="text-xs font-bold uppercase tracking-[0.3em] text-[#FD5528]">Local Business Applications</span>
      <h2 class="text-3xl font-bold text-gray-900 mt-2 sm:text-4xl">
        How Meta Ads Help Kanpur Businesses Reach Local Customers
      </h2>
      <p class="mt-4 text-gray-600">
        Paid social campaigns can be structured around specific Kanpur neighborhoods, demographics, and seasonal buying cycles.
      </p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div class="p-6 rounded-2xl border border-slate-200 bg-orange-50/30 shadow-sm">
        <h3 class="text-base font-bold text-slate-900">Coaching Institutes &amp; Academies</h3>
        <p class="mt-1 text-xs text-[#FD5528] font-semibold">Kakadeo, Swaroop Nagar &amp; Kalyanpur</p>
        <p class="mt-3 text-xs text-slate-600 leading-relaxed">
          Promote batch admissions, scholarship tests, and counseling sessions to students and parents within targeted Kanpur pin codes using Instant Lead Forms.
        </p>
      </div>

      <div class="p-6 rounded-2xl border border-slate-200 bg-orange-50/30 shadow-sm">
        <h3 class="text-base font-bold text-slate-900">Retail Stores &amp; Showrooms</h3>
        <p class="mt-1 text-xs text-[#FD5528] font-semibold">Naveen Market, Gumti No. 5 &amp; Govind Nagar</p>
        <p class="mt-3 text-xs text-slate-600 leading-relaxed">
          Advertise festive collections, seasonal offers, and new store arrivals through Instagram Reels and carousel ads tailored to nearby shoppers.
        </p>
      </div>

      <div class="p-6 rounded-2xl border border-slate-200 bg-orange-50/30 shadow-sm">
        <h3 class="text-base font-bold text-slate-900">Real Estate &amp; Property Projects</h3>
        <p class="mt-1 text-xs text-[#FD5528] font-semibold">Civil Lines, Bithoor Road &amp; Kanpur-Lucknow Highway</p>
        <p class="mt-3 text-xs text-slate-600 leading-relaxed">
          Capture site-visit enquiries for residential plots, flats, and commercial spaces with qualifying questions inside Meta Lead Forms.
        </p>
      </div>

      <div class="p-6 rounded-2xl border border-slate-200 bg-orange-50/30 shadow-sm">
        <h3 class="text-base font-bold text-slate-900">Restaurants, Cafes &amp; Hospitality</h3>
        <p class="mt-1 text-xs text-[#FD5528] font-semibold">Swaroop Nagar, Tilak Nagar &amp; Mall Road</p>
        <p class="mt-3 text-xs text-slate-600 leading-relaxed">
          Promote new menus, weekend dining combos, and banquet bookings to audiences living or commuting within a 5–10 km radius.
        </p>
      </div>

      <div class="p-6 rounded-2xl border border-slate-200 bg-orange-50/30 shadow-sm">
        <h3 class="text-base font-bold text-slate-900">Local Service Providers &amp; Clinics</h3>
        <p class="mt-1 text-xs text-[#FD5528] font-semibold">Kidwai Nagar, Saket Nagar &amp; Ashok Nagar</p>
        <p class="mt-3 text-xs text-slate-600 leading-relaxed">
          Generate direct phone calls and WhatsApp appointment enquiries for dental clinics, interior designers, salons, and home service businesses.
        </p>
      </div>

      <div class="p-6 rounded-2xl border border-slate-200 bg-orange-50/30 shadow-sm">
        <h3 class="text-base font-bold text-slate-900">Ecommerce &amp; D2C Brands</h3>
        <p class="mt-1 text-xs text-[#FD5528] font-semibold">Kanpur &amp; Pan-India Delivery</p>
        <p class="mt-3 text-xs text-slate-600 leading-relaxed">
          Showcase product catalogs, run dynamic retargeting for cart abandoners, and pair paid social with our
          <a href="{{ route('frontend.page', ['slug' => 'ecommerce-development']) }}" class="font-semibold text-[#FD5528] hover:underline">ecommerce development solutions</a>.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 4: OUR META ADS PROCESS -->
<section class="py-16 bg-gray-50 border-y border-slate-200/70">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center max-w-3xl mx-auto mb-12">
      <span class="text-xs font-bold uppercase tracking-[0.3em] text-[#FD5528]">Structured Workflow</span>
      <h2 class="text-3xl font-bold text-gray-900 mt-2 sm:text-4xl">
        Our 7-Step Meta Ads Management Process
      </h2>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <span class="text-xs font-bold text-[#FD5528]">Step 01</span>
        <h3 class="mt-2 font-bold text-slate-900">Business &amp; Competitor Research</h3>
        <p class="mt-2 text-xs text-slate-600 leading-relaxed">Review your services, margins, target geography, and active competitor messaging in the Meta Ad Library.</p>
      </div>
      <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <span class="text-xs font-bold text-[#FD5528]">Step 02</span>
        <h3 class="mt-2 font-bold text-slate-900">Campaign Objective Selection</h3>
        <p class="mt-2 text-xs text-slate-600 leading-relaxed">Choose the right Meta objective—Leads, Traffic, Messages, or Sales—aligned with your enquiry workflow.</p>
      </div>
      <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <span class="text-xs font-bold text-[#FD5528]">Step 03</span>
        <h3 class="mt-2 font-bold text-slate-900">Audience &amp; Location Targeting</h3>
        <p class="mt-2 text-xs text-slate-600 leading-relaxed">Configure Kanpur geo-fencing, demographic filters, interest layers, and custom retargeting segments.</p>
      </div>
      <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <span class="text-xs font-bold text-[#FD5528]">Step 04</span>
        <h3 class="mt-2 font-bold text-slate-900">Ad Creative &amp; Copy Preparation</h3>
        <p class="mt-2 text-xs text-slate-600 leading-relaxed">Prepare clear visual formats, headlines, primary text variations, and lead-form qualifying questions.</p>
      </div>
      <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <span class="text-xs font-bold text-[#FD5528]">Step 05</span>
        <h3 class="mt-2 font-bold text-slate-900">Campaign Setup &amp; Launch</h3>
        <p class="mt-2 text-xs text-slate-600 leading-relaxed">Verify Meta Pixel / Conversions API events, UTM tracking parameters, and daily budget caps before launch.</p>
      </div>
      <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <span class="text-xs font-bold text-[#FD5528]">Step 06</span>
        <h3 class="mt-2 font-bold text-slate-900">Monitoring &amp; Optimization</h3>
        <p class="mt-2 text-xs text-slate-600 leading-relaxed">Pause underperforming placements, refresh fatigued creatives, and reallocate budget toward stronger ad sets.</p>
      </div>
      <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm sm:col-span-2 lg:col-span-2">
        <span class="text-xs font-bold text-[#FD5528]">Step 07</span>
        <h3 class="mt-2 font-bold text-slate-900">Reporting &amp; Continuous Improvement</h3>
        <p class="mt-2 text-xs text-slate-600 leading-relaxed">Share transparent metrics—impressions, reach, link clicks, cost per enquiry, and creative learnings—so you can pair paid social with <a href="{{ route('frontend.page', ['slug' => 'ppc-ads-google-ads']) }}" class="font-semibold text-[#FD5528] hover:underline">Google Ads</a> and <a href="{{ route('frontend.seo') }}" class="font-semibold text-[#FD5528] hover:underline">SEO services in Kanpur</a>.</p>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 5: WHY CHOOSE BACKEND CODERS INDIA -->
<section class="py-16 bg-white">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center max-w-3xl mx-auto mb-12">
      <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">
        Why Choose Backend Coders India for Meta Ads?
      </h2>
      <p class="mt-4 text-gray-600">
        We focus on accountable, transparent campaign execution rather than inflated promises.
      </p>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
      <div class="p-6 rounded-2xl border border-slate-200 bg-slate-50/70">
        <h3 class="font-bold text-slate-900">Structured Campaign Management</h3>
        <p class="mt-2 text-sm text-slate-600">Organized campaign naming, UTM tagging, and separated cold vs. retargeting budgets for clear attribution.</p>
      </div>
      <div class="p-6 rounded-2xl border border-slate-200 bg-slate-50/70">
        <h3 class="font-bold text-slate-900">Transparent Communication</h3>
        <p class="mt-2 text-sm text-slate-600">You retain full admin access to your Meta Business Manager and ad billing—no hidden markups on ad spend.</p>
      </div>
      <div class="p-6 rounded-2xl border border-slate-200 bg-slate-50/70">
        <h3 class="font-bold text-slate-900">Local Kanpur Market Understanding</h3>
        <p class="mt-2 text-sm text-slate-600">Practical familiarity with Kanpur’s neighborhoods, seasonal demand cycles, and regional buyer preferences.</p>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 6: PRICING -->
<section id="pricing" class="py-20 bg-slate-900 text-white">
  <div class="max-w-5xl mx-auto px-6">
    <div class="text-center max-w-3xl mx-auto mb-12">
      <span class="text-xs font-bold uppercase tracking-[0.3em] text-orange-400">Transparent Billing Structure</span>
      <h2 class="text-3xl font-bold mt-3 sm:text-4xl text-white">
        Meta Ads Management Pricing
      </h2>
      <p class="mt-4 text-slate-300 leading-relaxed">
        We keep management fees and Meta advertising spend completely separate so you always know how much goes toward clicks and impressions.
      </p>
    </div>

    <div class="grid md:grid-cols-2 gap-8">
      <div class="rounded-3xl border border-slate-700 bg-slate-950 p-8 flex flex-col justify-between">
        <div>
          <span class="text-xs font-bold uppercase tracking-wider text-orange-400">Management Fee</span>
          <h3 class="mt-3 text-2xl font-bold text-white">Request a Custom Quote</h3>
          <p class="mt-3 text-sm text-slate-300 leading-relaxed">
            Meta Ads management retainers are scoped based on the number of active campaigns, creative volume, landing page needs, and reporting frequency.
          </p>
          <ul class="mt-6 space-y-2.5 text-xs text-slate-300">
            <li>✓ Campaign architecture &amp; audience setup</li>
            <li>✓ Ad copywriting &amp; placement optimization</li>
            <li>✓ Pixel &amp; conversion tracking verification</li>
            <li>✓ Regular performance reporting</li>
          </ul>
        </div>
        <div class="mt-8 pt-6 border-t border-slate-800">
          <a href="#contact" class="block w-full py-3 rounded-xl text-center text-sm font-bold text-white bg-[#FD5528] hover:bg-[#e94c20] transition">
            Request a Custom Quote
          </a>
        </div>
      </div>

      <div class="rounded-3xl border border-slate-800 bg-slate-950 p-8 flex flex-col justify-between">
        <div>
          <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Direct Ad Spend</span>
          <h3 class="mt-3 text-2xl font-bold text-white">Paid Directly to Meta</h3>
          <p class="mt-3 text-sm text-slate-300 leading-relaxed">
            Your Facebook and Instagram advertising budget is not included in management fees. You pay Meta directly from your own card or UPI billing inside your ad account.
          </p>
          <ul class="mt-6 space-y-2.5 text-xs text-slate-300">
            <li>✓ 100% ad account &amp; pixel data ownership</li>
            <li>✓ Direct GST billing invoices from Meta</li>
            <li>✓ Pause or adjust daily ad spend anytime</li>
            <li>✓ Compare full marketing plans on <a href="{{ route('frontend.packages') }}" class="text-orange-400 underline">our packages page</a></li>
          </ul>
        </div>
        <div class="mt-8 pt-6 border-t border-slate-800">
          <a href="{{ route('frontend.digital_marketing_kanpur') }}" class="block w-full py-3 rounded-xl text-center text-sm font-bold text-white bg-slate-800 hover:bg-slate-700 transition">
            Explore Digital Marketing Agency Kanpur
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 7: FAQs -->
<section class="py-20 bg-white">
  <div class="max-w-4xl mx-auto px-6">
    <div class="text-center mb-12">
      <span class="text-xs font-bold uppercase tracking-[0.3em] text-[#FD5528]">Frequently Asked Questions</span>
      <h2 class="text-3xl font-bold text-gray-900 mt-3 sm:text-4xl">
        Meta Ads Management FAQs
      </h2>
    </div>

    <div class="space-y-4">
      @foreach($metaAdsFaqs as $faq)
        <details class="group rounded-2xl border border-slate-200 bg-slate-50/60 p-6 shadow-sm">
          <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-base font-bold text-slate-900">
            <span>{{ $faq['question'] }}</span>
            <span class="text-xl text-[#FD5528] transition-transform group-open:rotate-45" aria-hidden="true">+</span>
          </summary>
          <p class="mt-3 text-sm text-slate-600 leading-relaxed">
            {{ $faq['answer'] }}
          </p>
        </details>
      @endforeach
    </div>
  </div>
</section>

<!-- CONTACT ENQUIRY FORM -->
<section id="contact" class="bg-[#F9FAFB] py-20 px-6">
  <div class="max-w-4xl mx-auto">
    <div class="text-center max-w-2xl mx-auto mb-12">
      <span class="inline-block text-xs sm:text-sm font-semibold uppercase tracking-[0.35em] text-[#FD5528] px-5 py-2 rounded-full bg-white/80 border border-orange-200/50 shadow-sm">
        Start Your Campaign
      </span>
      <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mt-4">
        Discuss Your Meta Ads Requirements
      </h2>
      <p class="mt-3 text-slate-600 text-sm sm:text-base">
        Share your business goals and target audience in Kanpur to receive a tailored Meta Ads strategy.
      </p>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xl p-4 sm:p-8">
      @include('frontend.form')
    </div>
  </div>
</section>

<!-- SECTION 8: FINAL CTA -->
<section class="bg-[#FD5528] py-16 text-center text-white">
  <div class="max-w-3xl mx-auto px-6">
    <h2 class="text-3xl font-bold">
      Ready to Reach More Local Customers on Facebook &amp; Instagram?
    </h2>
    <p class="mt-4 text-white/90">
      Work with Backend Coders India for structured, transparent Meta Ads management tailored to your Kanpur business.
    </p>
    <a href="{{ route('frontend.contact') }}"
      class="inline-block mt-6 bg-white text-[#FD5528] px-6 py-3.5 rounded-xl font-semibold hover:bg-gray-100 transition shadow-lg">
      Get a Meta Ads Strategy for Your Business
    </a>
  </div>
</section>

@endsection
