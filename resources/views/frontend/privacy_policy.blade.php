@extends('component.main')

@php
    $privacyBreadcrumb = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => 'https://backendcodersindia.com/',
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'Privacy Policy',
                'item' => 'https://backendcodersindia.com/privacy-policy',
            ],
        ],
    ];
@endphp

@push('head')
    <script type="application/ld+json">{!! json_encode($privacyBreadcrumb, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
@endpush

@section('content')

<!-- hero section  -->
 <section class="relative h-[30vh] flex items-center justify-center text-center text-white overflow-hidden">

  <!-- BACKGROUND IMAGE -->
  <img 
    src="{{asset('assets/images/banner.png')}}" alt="banner"
    class="absolute inset-0 w-full h-full object-cover"
  />

  <!-- DARK OVERLAY -->
  <div class="absolute inset-0 bg-black/60"></div>

  <!-- CONTENT -->
  <div class="relative z-10 max-w-4xl px-6">

  

    <!-- HEADING -->
    <h1 class="mt-6 text-4xl sm:text-5xl md:text-6xl font-bold leading-tight">
        Privacy & <span class="text-orange-600">Policy</span><span class="text-[#FC5124] font-semibold"> 
    </h1>

    <!-- SUBTEXT -->
    <p class="mt-6 text-gray-300 text-sm sm:text-base md:text-lg max-w-2xl mx-auto">
        Backend Coders India explains below what information this website handles and the choices available to you.
    </p>

 

  </div>

</section>
<!-- end hero section  -->



<main class="min-h-screen bg-gradient-to-b from-gray-50 via-white to-white py-16">
  <section class="max-w-6xl mx-auto px-4 md:px-8 lg:px-10">
    <div class="text-center space-y-3 mb-10">
        <!-- BADGE -->
      <span 
    
      data-aos="fade-up"
      class="inline-block text-xs sm:text-sm font-semibold uppercase tracking-[0.35em] 
         text-[#FD5528] relative px-5 py-2 rounded-full 
         bg-white/60 backdrop-blur-md 
         shadow-[0_8px_20px_rgba(0,0,0,0.08)] 
         border border-white/40
         before:absolute before:inset-0 before:rounded-full 
         before:bg-gradient-to-r before:from-[#FD5528]/20 before:to-orange-200/30 
         before:-z-10">

      Terms of Use
    </span>
      <!-- <p class="text-xs uppercase tracking-[0.6em] text-[#FD5528]">Terms of Use</p> -->
      <h2 class="text-3xl sm:text-4xl font-bold text-gray-900">Privacy Policy</h2>
      <p class="text-gray-600 max-w-3xl mx-auto">
        Backend Coders India is committed to handling personal information carefully. This policy describes what we collect, why we use it, and the choices available to you.
      </p>
    </div>

    <div class="grid gap-8">
      <article class="rounded-3xl border border-[#F1F5F9] bg-white/80 shadow-lg shadow-[#FD5528]/10 p-6 space-y-4">
        <div class="flex items-center gap-3">
          <img src="https://img.icons8.com/?size=100&id=P7N90lIvNYPd&format=png&color=fd5528" alt="Introduction" class="w-11 h-11">
          <h2 class="text-xl font-semibold text-gray-900">Introduction</h2>
        </div>
        <p class="text-gray-600 leading-relaxed">Backend Coders India, 11/42 Krishna Nagar, Kanpur, Uttar Pradesh 208007, India, operates this website. For privacy requests, contact Ravindra Verma, Founder and CEO, at <a class="text-[#FD5528]" href="mailto:info@backendcodersindia.com">info@backendcodersindia.com</a>.</p>
        <div class="h-px bg-gradient-to-r from-[#FD5528] via-[#FD5528]/60 to-transparent"></div>
      </article>

      <article class="rounded-3xl border border-[#F1F5F9] bg-white/80 shadow-lg shadow-[#FD5528]/10 p-6 space-y-4">
        <div class="flex items-center gap-3">
          <img src="https://img.icons8.com/?size=100&id=8305&format=png&color=fd5528" alt="Eligibility" class="w-11 h-11">
          <h2 class="text-xl font-semibold text-gray-900">Information We Collect</h2>
        </div>
        <p class="text-gray-600 leading-relaxed">
         <span><strong class="text-[#FD5528]">Contact details:</strong> Information you provide in contact forms, such as your name, email, phone number and message. Forms may also record the submission page and connection IP address for processing and security.</span>
            <br>
        <span><strong class="text-[#FD5528]">Usage Data:</strong> Optional analytics and page-visit data are collected only if you accept optional tracking.</span>
            <br>
         <span><strong class="text-[#FD5528]">Other contact and usage:</strong> Messages you send through WhatsApp or the site chat, and optional analytics/visitor data (including browser, referrer and page visits) only after you accept optional tracking. A first-party cookie remembers your choice for six months.</span>
       
        </p>
        <button type="button" data-open-tracking-consent class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:border-[#FD5528] hover:text-[#FD5528]">
          Privacy settings
        </button>
        <div class="h-px bg-gradient-to-r from-[#FD5528] via-[#FD5528]/60 to-transparent"></div>
      </article>

      <article class="rounded-3xl border border-[#F1F5F9] bg-white/80 shadow-lg shadow-[#FD5528]/10 p-6 space-y-4">
        <div class="flex items-center gap-3">
          <img src="https://img.icons8.com/?size=100&id=bFE7OXFMzqMr&format=png&color=fd5528" alt="Acceptable Use" class="w-11 h-11">
          <h2 class="text-xl font-semibold text-gray-900"> How We Use Your Information</h2>
        </div>
        <ul class="text-gray-600 leading-relaxed list-disc list-inside space-y-2">
            <li>To reply to enquiries and communicate about requested services.</li>
            <li>To deliver and support projects you engage us for.</li>
            <li>To understand site usage through optional analytics only when you consent.</li>
            <li>To protect the site and handle technical or security issues.</li>
        </ul>
        
        <div class="h-px bg-gradient-to-r from-[#FD5528] via-[#FD5528]/60 to-transparent"></div>
      </article>

      <article class="rounded-3xl border border-[#F1F5F9] bg-white/80 shadow-lg shadow-[#FD5528]/10 p-6 space-y-4">
        <div class="flex items-center gap-3">
          <img src="https://img.icons8.com/?size=100&id=QU8owwFRYCkP&format=png&color=fd5528" alt="Modifications" class="w-11 h-11">
          <h2 class="text-xl font-semibold text-gray-900">Data Security</h2>
        </div>
        <p class="text-gray-600 leading-relaxed">
         We implement various security measures to ensure the protection of your personal information, including encryption and secure server environments. However, no method of transmission over the internet is 100% secure, and we cannot guarantee absolute security.
        </p>
        <div class="h-px bg-gradient-to-r from-[#FD5528] via-[#FD5528]/60 to-transparent"></div>
      </article>

      <article class="rounded-3xl border border-[#F1F5F9] bg-white/80 shadow-lg shadow-[#FD5528]/10 p-6 space-y-4">
        <div class="flex items-center gap-3">
          <img src="https://img.icons8.com/?size=100&id=31340&format=png&color=fd5528" alt="Intellectual Property" class="w-11 h-11">
          <h2 class="text-xl font-semibold text-gray-900">Sharing Your Information</h2>
        </div>
        <p class="text-gray-600 leading-relaxed">
         Google Analytics/Google Tag Manager may receive usage data after you accept optional tracking. Our website hosting and email delivery providers process data needed to operate the site and respond to enquiries. If you contact us through WhatsApp, Meta/WhatsApp processes that conversation under its own terms and privacy notice. We may disclose information where required by law.
        </p>
        <div class="h-px bg-gradient-to-r from-[#FD5528] via-[#FD5528]/60 to-transparent"></div>
      </article>

      <article class="rounded-3xl border border-[#F1F5F9] bg-white/80 shadow-lg shadow-[#FD5528]/10 p-6 space-y-4">
        <h2 class="text-xl font-semibold text-gray-900">Retention</h2>
        <p class="text-gray-600 leading-relaxed">We keep enquiry details for up to 12 months after the last communication, unless they become part of an active project or must be retained longer for contractual, accounting, security or legal reasons. Project records are retained for the period needed to deliver the project and meet those obligations. Analytics data is retained according to the Google Analytics property retention settings. You can ask us to delete information, subject to records we are required to keep.</p>
      </article>

      <article id="your-rights" class="rounded-3xl border border-[#F1F5F9] bg-white/80 shadow-lg shadow-[#FD5528]/10 p-6 space-y-4">
        <h2 class="text-xl font-semibold text-gray-900">Your rights</h2>
        <p class="text-gray-600 leading-relaxed">You can ask us to:</p>
        <ul class="text-gray-600 leading-relaxed list-disc list-inside space-y-2">
          <li>Tell you what personal data we hold about you and how we use it.</li>
          <li>Correct or update inaccurate data.</li>
          <li>Delete your data, where we no longer need it or where you withdraw consent, subject to applicable legal obligations and exceptions.</li>
          <li>Stop optional analytics at any time using the <strong>Privacy settings</strong> link at the bottom of every page.</li>
        </ul>
        <p class="text-gray-600 leading-relaxed">Requests will be handled in accordance with applicable data protection laws. Some requests may require identity verification or may be subject to legal retention requirements.</p>
        <button type="button" data-open-tracking-consent class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:border-[#FD5528] hover:text-[#FD5528] cursor-pointer">Privacy settings</button>
      </article>

   
      <article id="privacy-contact" class="rounded-3xl border border-[#F1F5F9] bg-white/80 shadow-lg shadow-[#FD5528]/10 p-6 space-y-4">
        <div class="flex items-center gap-3">
          <img src="https://img.icons8.com/?size=100&id=9730&format=png&color=fd5528" alt="Contact" class="w-11 h-11">
          <h2 class="text-xl font-semibold text-gray-900">How to contact us about your data</h2>
        </div>
        <p class="text-gray-600 leading-relaxed">
          To make a privacy-related request, email us at
          <a class="font-semibold text-[#FD5528] hover:underline" href="mailto:info@backendcodersindia.com?subject=Privacy%20request">info@backendcodersindia.com</a>
          with the subject line <strong>&ldquo;Privacy request&rdquo;</strong>.
        </p>
        <div class="text-gray-600 leading-relaxed">
          <p class="font-medium text-gray-800 mb-1">You can also write to:</p>
          <address class="not-italic">
            Backend Coders India<br>
            11/42 Krishna Nagar<br>
            Kanpur, Uttar Pradesh 208007<br>
            India
          </address>
        </div>
        <p class="text-gray-600 leading-relaxed">
          <strong>Privacy contact:</strong> Ravindra Verma, Founder and CEO
        </p>
        <p class="text-gray-600 leading-relaxed">
          We aim to respond promptly in accordance with applicable legal requirements (specific response timelines are subject to legal review under India&rsquo;s Digital Personal Data Protection Act, 2023).
        </p>
        <div class="h-px bg-gradient-to-r from-[#FD5528] via-[#FD5528]/60 to-transparent"></div>
      </article>
    </div>
    <p class="mt-8 text-center text-sm text-gray-500">Last updated: 22 December 2026</p>
    <p class="mt-2 text-center text-xs text-gray-500">This policy is general information, not legal advice, and should be reviewed by your legal adviser, including for compliance with India's Digital Personal Data Protection Act, 2023.</p>
  </section>
</main>

@endsection
