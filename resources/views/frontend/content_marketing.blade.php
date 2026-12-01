@extends('component.main')
@section('content')

@php
    $contentBreadcrumb = [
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
                'name' => 'Content Marketing Services in Kanpur',
                'item' => 'https://backendcodersindia.com/page/content-marketing',
            ],
        ],
    ];

    $contentService = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        '@id' => 'https://backendcodersindia.com/page/content-marketing#service',
        'name' => 'Content Marketing Services in Kanpur',
        'serviceType' => 'Content Marketing & SEO Copywriting',
        'description' => 'Website content writing, SEO blog writing, landing page copy, and structured content strategy services in Kanpur by Backend Coders India.',
        'url' => 'https://backendcodersindia.com/page/content-marketing',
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

    $contentFaqs = [
        [
            'question' => 'What are content marketing services?',
            'answer' => 'Content marketing services involve planning, writing, optimizing, and publishing helpful website pages, service guides, and blog articles that answer customer questions, build brand credibility, and support organic search discovery.',
        ],
        [
            'question' => 'How much do content marketing services cost in Kanpur?',
            'answer' => 'Pricing depends on whether you need one-time website copywriting, individual SEO blog articles, or an ongoing monthly content calendar. Because scope varies by word count and research depth, we provide transparent project or monthly quotes—request a custom quote to discuss your requirements.',
        ],
        [
            'question' => 'How does content marketing help SEO?',
            'answer' => 'Well-structured content helps search engines understand what your business offers, targets informational and commercial customer queries naturally, strengthens internal linking to core service pages, and improves user engagement without keyword stuffing.',
        ],
        [
            'question' => 'How often should a business publish blog content?',
            'answer' => 'Consistency and usefulness matter more than publishing volume. For most Kanpur SMEs and service businesses, publishing 2 to 4 well-researched, accurate articles per month alongside updated service pages builds steady topical depth.',
        ],
        [
            'question' => 'Can content marketing help small businesses in Kanpur attract customers?',
            'answer' => 'Yes. When local businesses publish clear service explanations, pricing guides, and answers to common customer questions, prospective buyers in Kanpur find trustworthy information before calling or submitting an enquiry.',
        ],
    ];

    $contentFaqSchema = [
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
        }, $contentFaqs),
    ];
@endphp

@push('head')
    <script type="application/ld+json">{!! json_encode($contentBreadcrumb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
    <script type="application/ld+json">{!! json_encode($contentService, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
    <script type="application/ld+json">{!! json_encode($contentFaqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
@endpush

<!-- SECTION 1: HERO -->
<section class="bg-white py-16 border-b border-slate-100">
  <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-12 items-center">

    <div>
      <span class="inline-flex items-center gap-2 rounded-full bg-orange-50 border border-orange-200 px-3.5 py-1 text-xs font-semibold uppercase tracking-wider text-[#FD5528] mb-4">
        SEO Content &amp; Business Copywriting
      </span>

      <h1 class="text-4xl font-bold leading-tight text-gray-900 sm:text-5xl">
        Content Marketing Services <span class="text-[#FD5528]">in Kanpur</span>
      </h1>

      <p class="mt-6 text-gray-600 leading-relaxed">
        Clear, well-researched website content helps prospective customers understand your services, trust your expertise, and take the next step toward an enquiry. Backend Coders India delivers practical content marketing services in Kanpur—combining SEO topic research, structured website copywriting, and informative blog guides.
      </p>

      <p class="mt-4 text-gray-600 leading-relaxed">
        Whether you are launching new service pages or building long-term organic search authority, we write for real readers first and structure every page cleanly for search engines.
      </p>

      <div class="mt-6 inline-flex flex-wrap items-center gap-3 rounded-2xl border border-orange-200 bg-orange-50/70 px-4 py-2.5 shadow-sm">
        <span class="text-sm font-bold text-slate-900">Per-Project &amp; Monthly Plans</span>
        <span class="text-slate-300" aria-hidden="true">|</span>
        <a href="#pricing" class="text-xs sm:text-sm font-semibold text-[#FD5528] hover:underline">
          Request a Custom Quote &rarr;
        </a>
      </div>

      <div class="mt-8 flex flex-wrap items-center gap-4">
        <a href="{{ route('frontend.contact') }}"
          class="inline-block bg-[#FD5528] text-white px-6 py-3.5 rounded-xl font-semibold shadow hover:bg-orange-600 transition">
          Get a Content Strategy
        </a>
        <a href="#contact"
          class="inline-block border border-slate-300 bg-white text-slate-800 px-6 py-3.5 rounded-xl font-semibold hover:border-[#FD5528] hover:text-[#FD5528] transition">
          Discuss Your Requirements
        </a>
      </div>
    </div>

    <div>
      <img
        src="https://images.unsplash.com/photo-1455390582262-044cdead277a"
        alt="Content Marketing Services in Kanpur for Website Copywriting and SEO Blogs"
        width="1200"
        height="800"
        loading="eager"
        class="rounded-2xl shadow-lg w-full object-cover"
      >
    </div>

  </div>
</section>

<!-- SECTION 2: CONTENT MARKETING SERVICES -->
<section class="py-16 bg-gray-50">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center max-w-3xl mx-auto mb-12">
      <span class="text-xs font-bold uppercase tracking-[0.3em] text-[#FD5528]">Core Capabilities</span>
      <h2 class="text-3xl font-bold text-gray-900 mt-2 sm:text-4xl">
        Content Writing &amp; Strategy Services We Offer
      </h2>
      <p class="mt-4 text-gray-600">
        Purpose-built content assets designed to clarify what your business does, answer buyer questions, and strengthen your website architecture.
      </p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
      <article class="rounded-[1.5rem] border border-[#FD5528]/25 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <span class="text-[0.65rem] font-semibold uppercase tracking-[0.25em] text-[#FD5528]">Core Pages</span>
        <h3 class="mt-2 text-lg font-bold text-gray-900">Website Content Writing</h3>
        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
          Clear, customer-focused copy for homepages, about pages, and company profiles that communicates your strengths accurately.
        </p>
      </article>

      <article class="rounded-[1.5rem] border border-[#FD5528]/25 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <span class="text-[0.65rem] font-semibold uppercase tracking-[0.25em] text-[#FD5528]">Organic Discovery</span>
        <h3 class="mt-2 text-lg font-bold text-gray-900">SEO Blog Writing</h3>
        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
          Informative articles mapped to real user questions with clean heading hierarchy and natural internal links to your service pages.
        </p>
      </article>

      <article class="rounded-[1.5rem] border border-[#FD5528]/25 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <span class="text-[0.65rem] font-semibold uppercase tracking-[0.25em] text-[#FD5528]">Roadmapping</span>
        <h3 class="mt-2 text-lg font-bold text-gray-900">Content Strategy &amp; Planning</h3>
        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
          Topic clustering, keyword-to-page mapping, and search-intent alignment to prevent duplicate or competing articles.
        </p>
      </article>

      <article class="rounded-[1.5rem] border border-[#FD5528]/25 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <span class="text-[0.65rem] font-semibold uppercase tracking-[0.25em] text-[#FD5528]">Conversion</span>
        <h3 class="mt-2 text-lg font-bold text-gray-900">Landing Page Content</h3>
        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
          Focused messaging, benefit breakdowns, FAQs, and calls to action tailored for organic search and paid ad traffic.
        </p>
      </article>

      <article class="rounded-[1.5rem] border border-[#FD5528]/25 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <span class="text-[0.65rem] font-semibold uppercase tracking-[0.25em] text-[#FD5528]">Brand Voice</span>
        <h3 class="mt-2 text-lg font-bold text-gray-900">Website Copywriting</h3>
        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
          Concise, scannable headlines, value propositions, and microcopy crafted for Indian business audiences.
        </p>
      </article>

      <article class="rounded-[1.5rem] border border-[#FD5528]/25 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <span class="text-[0.65rem] font-semibold uppercase tracking-[0.25em] text-[#FD5528]">Commercial Intent</span>
        <h3 class="mt-2 text-lg font-bold text-gray-900">Service Page Content</h3>
        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
          Detailed breakdowns of your offerings, workflow, deliverables, and local Kanpur relevance to convert visitors into leads.
        </p>
      </article>

      <article class="rounded-[1.5rem] border border-[#FD5528]/25 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <span class="text-[0.65rem] font-semibold uppercase tracking-[0.25em] text-[#FD5528]">Refresh &amp; Audit</span>
        <h3 class="mt-2 text-lg font-bold text-gray-900">Content Optimization</h3>
        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
          Updating thin or outdated pages, resolving keyword cannibalization, and improving meta titles, descriptions, and readability.
        </p>
      </article>

      <article class="rounded-[1.5rem] border border-[#FD5528]/25 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <span class="text-[0.65rem] font-semibold uppercase tracking-[0.25em] text-[#FD5528]">Consistency</span>
        <h3 class="mt-2 text-lg font-bold text-gray-900">Content Calendar Planning</h3>
        <p class="mt-2 text-sm text-slate-600 leading-relaxed">
          Structured monthly publishing schedules aligned with seasonal campaigns, product launches, and regional buyer demand.
        </p>
      </article>
    </div>
  </div>
</section>

<!-- SECTION 3: CONTENT MARKETING FOR KANPUR BUSINESSES -->
<section class="py-16 bg-white">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center max-w-3xl mx-auto mb-12">
      <span class="text-xs font-bold uppercase tracking-[0.3em] text-[#FD5528]">Industry Applications</span>
      <h2 class="text-3xl font-bold text-gray-900 mt-2 sm:text-4xl">
        Content Marketing for Kanpur Businesses
      </h2>
      <p class="mt-4 text-gray-600">
        Practical ways organizations across Kanpur can use informative content to educate prospects and earn organic enquiries.
      </p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div class="p-6 rounded-2xl border border-slate-200 bg-orange-50/30 shadow-sm">
        <h3 class="text-base font-bold text-slate-900">Educational Institutions</h3>
        <p class="mt-1 text-xs text-[#FD5528] font-semibold">Coaching Centers, Schools &amp; Colleges</p>
        <p class="mt-3 text-xs text-slate-600 leading-relaxed">
          Publish admission guides, exam preparation checklists, and syllabus breakdowns that help students and parents evaluate your programs.
        </p>
      </div>

      <div class="p-6 rounded-2xl border border-slate-200 bg-orange-50/30 shadow-sm">
        <h3 class="text-base font-bold text-slate-900">Real Estate Businesses</h3>
        <p class="mt-1 text-xs text-[#FD5528] font-semibold">Developers &amp; Property Consultants</p>
        <p class="mt-3 text-xs text-slate-600 leading-relaxed">
          Create neighborhood guides, RERA documentation checklists, and property buying FAQs for Kanpur corridors to build buyer confidence.
        </p>
      </div>

      <div class="p-6 rounded-2xl border border-slate-200 bg-orange-50/30 shadow-sm">
        <h3 class="text-base font-bold text-slate-900">Retail &amp; Wholesale Businesses</h3>
        <p class="mt-1 text-xs text-[#FD5528] font-semibold">Showrooms &amp; B2B Suppliers</p>
        <p class="mt-3 text-xs text-slate-600 leading-relaxed">
          Publish product comparison articles, material buying guides, and maintenance tips that answer pre-purchase questions clearly.
        </p>
      </div>

      <div class="p-6 rounded-2xl border border-slate-200 bg-orange-50/30 shadow-sm">
        <h3 class="text-base font-bold text-slate-900">Healthcare Clinics &amp; Diagnostics</h3>
        <p class="mt-1 text-xs text-[#FD5528] font-semibold">Clinics, Labs &amp; Dental Practices</p>
        <p class="mt-3 text-xs text-slate-600 leading-relaxed">
          Share accurate, patient-friendly educational resources explaining diagnostic procedures, preventive care, and appointment preparation.
        </p>
      </div>

      <div class="p-6 rounded-2xl border border-slate-200 bg-orange-50/30 shadow-sm">
        <h3 class="text-base font-bold text-slate-900">Local Service Businesses</h3>
        <p class="mt-1 text-xs text-[#FD5528] font-semibold">Interiors, Legal, Accounting &amp; IT</p>
        <p class="mt-3 text-xs text-slate-600 leading-relaxed">
          Explain your service process, timelines, and common mistakes to avoid so prospects arrive ready for a productive consultation.
        </p>
      </div>

      <div class="p-6 rounded-2xl border border-slate-200 bg-orange-50/30 shadow-sm">
        <h3 class="text-base font-bold text-slate-900">Ecommerce Brands</h3>
        <p class="mt-1 text-xs text-[#FD5528] font-semibold">D2C &amp; Online Catalogs</p>
        <p class="mt-3 text-xs text-slate-600 leading-relaxed">
          Pair unique category descriptions and product-care guides with our <a href="{{ route('frontend.seo') }}" class="font-semibold text-[#FD5528] hover:underline">SEO services in Kanpur</a> for sustained organic discovery.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 4: OUR CONTENT MARKETING PROCESS -->
<section class="py-16 bg-gray-50 border-y border-slate-200/70">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center max-w-3xl mx-auto mb-12">
      <span class="text-xs font-bold uppercase tracking-[0.3em] text-[#FD5528]">Editorial Workflow</span>
      <h2 class="text-3xl font-bold text-gray-900 mt-2 sm:text-4xl">
        Our 7-Step Content Marketing Process
      </h2>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
      <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <span class="text-xs font-bold text-[#FD5528]">Step 01</span>
        <h3 class="mt-2 font-bold text-slate-900">Business &amp; Audience Research</h3>
        <p class="mt-2 text-xs text-slate-600 leading-relaxed">Understand your services, customer questions, tone of voice, and commercial priorities.</p>
      </div>
      <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <span class="text-xs font-bold text-[#FD5528]">Step 02</span>
        <h3 class="mt-2 font-bold text-slate-900">Keyword &amp; Topic Research</h3>
        <p class="mt-2 text-xs text-slate-600 leading-relaxed">Identify genuine informational and commercial queries your Kanpur and Indian buyers actually search.</p>
      </div>
      <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <span class="text-xs font-bold text-[#FD5528]">Step 03</span>
        <h3 class="mt-2 font-bold text-slate-900">Content Strategy Development</h3>
        <p class="mt-2 text-xs text-slate-600 leading-relaxed">Assign clear search intent per URL so blog posts support—never compete with—your service pages.</p>
      </div>
      <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <span class="text-xs font-bold text-[#FD5528]">Step 04</span>
        <h3 class="mt-2 font-bold text-slate-900">Content Creation</h3>
        <p class="mt-2 text-xs text-slate-600 leading-relaxed">Draft original, accurate, easy-to-scan copy without generic filler or fabricated statistics.</p>
      </div>
      <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <span class="text-xs font-bold text-[#FD5528]">Step 05</span>
        <h3 class="mt-2 font-bold text-slate-900">On-Page SEO Optimization</h3>
        <p class="mt-2 text-xs text-slate-600 leading-relaxed">Structure H1/H2/H3 headings, meta titles, meta descriptions, and descriptive image alt text.</p>
      </div>
      <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <span class="text-xs font-bold text-[#FD5528]">Step 06</span>
        <h3 class="mt-2 font-bold text-slate-900">Publishing &amp; Internal Linking</h3>
        <p class="mt-2 text-xs text-slate-600 leading-relaxed">Connect educational guides contextually to relevant service pages and enquiry forms.</p>
      </div>
      <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm sm:col-span-2 lg:col-span-2">
        <span class="text-xs font-bold text-[#FD5528]">Step 07</span>
        <h3 class="mt-2 font-bold text-slate-900">Content Performance Monitoring</h3>
        <p class="mt-2 text-xs text-slate-600 leading-relaxed">Review Google Search Console impressions, click-through rates, and user engagement in GA4 to refine topics over time.</p>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 5: WHY QUALITY CONTENT MATTERS -->
<section class="py-16 bg-white">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center max-w-3xl mx-auto mb-12">
      <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">
        Why Quality Content Matters for Your Business
      </h2>
      <p class="mt-4 text-gray-600">
        Helpful, well-organized content improves how both visitors and search engines evaluate your website.
      </p>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
      <div class="p-6 rounded-2xl border border-slate-200 bg-slate-50/70">
        <h3 class="font-bold text-slate-900">Better User Understanding</h3>
        <p class="mt-2 text-sm text-slate-600">Clear explanations of deliverables, processes, and timelines reduce hesitation before prospects reach out.</p>
      </div>
      <div class="p-6 rounded-2xl border border-slate-200 bg-slate-50/70">
        <h3 class="font-bold text-slate-900">Stronger Topical Relevance</h3>
        <p class="mt-2 text-sm text-slate-600">Structured guides and internal links help Google connect your expertise with relevant local and industry searches.</p>
      </div>
      <div class="p-6 rounded-2xl border border-slate-200 bg-slate-50/70">
        <h3 class="font-bold text-slate-900">Long-Term Brand Credibility</h3>
        <p class="mt-2 text-sm text-slate-600">Accurate, transparent information builds trust with buyers comparing multiple service providers.</p>
      </div>
    </div>
  </div>
</section>

<!-- SECTION 6: PRICING -->
<section id="pricing" class="py-20 bg-slate-900 text-white">
  <div class="max-w-5xl mx-auto px-6">
    <div class="text-center max-w-3xl mx-auto mb-12">
      <span class="text-xs font-bold uppercase tracking-[0.3em] text-orange-400">Flexible Scoping</span>
      <h2 class="text-3xl font-bold mt-3 sm:text-4xl text-white">
        Content Marketing Pricing
      </h2>
      <p class="mt-4 text-slate-300 leading-relaxed">
        Content deliverables vary widely based on research complexity, article length, and publishing frequency—so we quote clearly around your exact scope.
      </p>
    </div>

    <div class="grid md:grid-cols-2 gap-8">
      <div class="rounded-3xl border border-slate-700 bg-slate-950 p-8 flex flex-col justify-between">
        <div>
          <span class="text-xs font-bold uppercase tracking-wider text-orange-400">Custom Scope</span>
          <h3 class="mt-3 text-2xl font-bold text-white">Request a Custom Quote</h3>
          <p class="mt-3 text-sm text-slate-300 leading-relaxed">
            Choose per-article writing, a one-time website copywriting project, or a monthly SEO content calendar tailored to your business goals.
          </p>
          <ul class="mt-6 space-y-2.5 text-xs text-slate-300">
            <li>✓ Per-article or per-page fixed quotes</li>
            <li>✓ Full website &amp; landing page copywriting</li>
            <li>✓ Monthly SEO blog &amp; optimization retainers</li>
            <li>✓ Clean HTML formatting &amp; metadata included</li>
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
          <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Integrated SEO</span>
          <h3 class="mt-3 text-2xl font-bold text-white">Pair Content with Technical SEO</h3>
          <p class="mt-3 text-sm text-slate-300 leading-relaxed">
            Looking for full-funnel search growth combining content optimization, technical site audits, and local Google Business Profile management?
          </p>
          <ul class="mt-6 space-y-2.5 text-xs text-slate-300">
            <li>✓ Explore <a href="{{ route('frontend.seo') }}" class="text-orange-400 underline">SEO Services in Kanpur</a></li>
            <li>✓ View monthly plans on <a href="{{ route('frontend.packages') }}" class="text-orange-400 underline">our packages page</a></li>
            <li>✓ Read published guides on <a href="{{ route('frontend.blog') }}" class="text-orange-400 underline">our blog</a></li>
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
        Content Marketing FAQs
      </h2>
    </div>

    <div class="space-y-4">
      @foreach($contentFaqs as $faq)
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
        Start Your Strategy
      </span>
      <h2 class="text-3xl sm:text-4xl font-bold text-slate-900 mt-4">
        Discuss Your Content Marketing Requirements
      </h2>
      <p class="mt-3 text-slate-600 text-sm sm:text-base">
        Tell us about your website pages, target audience, or blog goals to receive a practical content roadmap.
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
      Ready to Strengthen Your Website Content?
    </h2>
    <p class="mt-4 text-white/90">
      Partner with Backend Coders India for clear, SEO-structured website copy and informative articles built for your audience.
    </p>
    <a href="{{ route('frontend.contact') }}"
      class="inline-block mt-6 bg-white text-[#FD5528] px-6 py-3.5 rounded-xl font-semibold hover:bg-gray-100 transition shadow-lg">
      Build a Content Strategy for Your Business
    </a>
  </div>
</section>

@endsection
