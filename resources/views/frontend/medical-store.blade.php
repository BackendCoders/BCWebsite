@extends('component.main')

@php
    $medicalStoreSchema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Service',
                '@id' => 'https://backendcodersindia.com/medical-store-website-up#service',
                'name' => 'Medical store website development in Uttar Pradesh',
                'serviceType' => 'Pharmacy website development',
                'url' => 'https://backendcodersindia.com/medical-store-website-up',
                'description' => 'Get a medical store website in Uttar Pradesh with licence, pharmacist, weekly stock and counter QR code. From ₹4,999. See a free demo first.',
                'image' => 'https://backendcodersindia.com/assets/images/medical-store-qr-code-medicine-stock-check-kanpur.webp',
                'areaServed' => [
                    '@type' => 'State',
                    'name' => 'Uttar Pradesh',
                ],
                'provider' => [
                    '@type' => 'ProfessionalService',
                    'name' => 'Backend Coders India',
                    'url' => 'https://backendcodersindia.com',
                    'telephone' => '+91-9140092133',
                    'email' => 'info@backendcodersindia.com',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => '11/42, Krishna Nagar',
                        'addressLocality' => 'Kanpur',
                        'addressRegion' => 'Uttar Pradesh',
                        'postalCode' => '208007',
                        'addressCountry' => 'IN',
                    ],
                ],
                'offers' => [
                    ['@type' => 'Offer', 'name' => 'Dukaan Start', 'price' => '4999', 'priceCurrency' => 'INR'],
                    ['@type' => 'Offer', 'name' => 'Dukaan Grow', 'price' => '9999', 'priceCurrency' => 'INR'],
                    ['@type' => 'Offer', 'name' => 'Hospital Pharmacy', 'price' => '17999', 'priceCurrency' => 'INR'],
                ],
            ],
            [
                '@type' => 'FAQPage',
                'mainEntity' => [
                    [
                        '@type' => 'Question',
                        'name' => 'Is a website compulsory for medical stores in Uttar Pradesh?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Yes. The UP FSDA order dated 1 October 2026 says every retail pharmacy must set up a public website. News reports say the rule is in force from 1 November 2026. Your district drug inspector can confirm what applies to your shop.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'What details must the website show?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'It must show your pharmacy name, drug licence number, licence holder’s name, shop address, pharmacist’s name, registration number and photo, and weekly stock details. You must also display the website address at your counter and give customers access by app, QR code or a similar way.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Do I have to show my purchase price?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Ordinary medical stores do not have to. The order asks for purchase and patient prices only from pharmacies inside hospitals or those serving admitted patients.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Does the rule apply to medicine wholesalers?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'The website point in the order is written for retail pharmacies. If you hold a wholesale licence, or both types, ask your drug inspector before you decide.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'How much does a medical store website cost?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Our packages start at ₹4,999 for the first year. This includes a .in domain, hosting, all the required details and a printed QR standee.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'How long does it take?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'We aim to make your website live within 3 working days after you send all your details.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Who will update the stock every week?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'You can update it yourself, or send your stock list to us on WhatsApp and we will update it for ₹799 a month.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Can I sell medicines online from this website?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'This website is for information and enquiries. Customers can check stock and contact your shop. We do not add online ordering for prescription medicines.',
                        ],
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Is your website approved by FSDA?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'No agency should claim that. We are a private company. We build your website to cover each point in the order, and you can show it to your drug inspector.',
                        ],
                    ],
                ],
            ],
            [
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://backendcodersindia.com'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Medical store website in UP', 'item' => 'https://backendcodersindia.com/medical-store-website-up'],
                ],
            ],
        ],
    ];
    $fallbackImg = asset('assets/images/banner.png');
@endphp

@push('head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Mukta:wght@400;600;700&family=Space+Grotesk:wght@400;500;700&display=swap">
    <script type="application/ld+json">{!! json_encode($medicalStoreSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
    <style>
        .med-store-page {
            --or: #ff5722;
            --dk: #0d0e12;
            --pe: #ffe6db;
            --rust: #b93a0c;
            background: #fff;
            color: var(--dk);
            font: 17px/1.6 'Space Grotesk', Mukta, system-ui, sans-serif;
            overflow-x: clip;
        }
        .med-store-page h1,
        .med-store-page h2,
        .med-store-page h3 {
            line-height: 1.12;
            margin: 0;
            font-weight: 700;
            text-wrap: balance;
        }
        .med-store-page h1 { font-size: clamp(33px, 4.4vw, 52px); }
        .med-store-page h2 { font-size: clamp(28px, 3.4vw, 40px); margin-bottom: 18px; }
        .med-store-page h3 { font-size: 21px; }
        .med-store-page p { margin: 0 0 16px; max-width: 66ch; }
        .med-store-page a { color: var(--rust); text-decoration: underline; }
        .med-store-page img { display: block; width: 100%; height: auto; border-radius: 14px; }
        .med-store-page section { padding: clamp(48px, 7vw, 88px) max(18px, calc((100vw - 1200px)/2)); }
        .med-store-page .two { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: clamp(26px, 4vw, 60px); align-items: center; }
        .med-store-page .two:not(:has(img)) { align-items: start; }
        .med-store-page .btn { display: inline-flex; align-items: center; justify-content: center; min-height: 50px; padding: 10px 22px; border-radius: 12px; background: var(--rust); color: #fff; font-weight: 700; text-decoration: none; }
        .med-store-page .btn.w { background: #0f7a37; }
        .med-store-page .btn:hover { filter: brightness(1.12); }
        .med-store-page :focus-visible { outline: 3px solid #2f6fdb; outline-offset: 3px; }
        .med-store-page .row { display: flex; flex-wrap: wrap; gap: 12px; }
        .med-store-page .pe { background: var(--pe); }
        .med-store-page .dk { background: var(--dk); color: #fff; }
        .med-store-page .dk a:not(.btn) { color: #ffb59a; }
        .med-store-page .or { background: var(--or); }
        .med-store-page .or a:not(.btn) { color: var(--dk); }
        .med-store-page ul,
        .med-store-page ol { padding-left: 22px; margin: 0 0 18px; }
        .med-store-page ul { list-style: disc; }
        .med-store-page ol { list-style: decimal; }
        .med-store-page li { margin-bottom: 9px; }
        .med-store-page .hi { font-family: Mukta, 'Space Grotesk', sans-serif; font-size: 19px; }
        .med-store-page .hero { padding-block: clamp(28px, 4vw, 56px); }
        .med-store-page .hero p { margin-top: 18px; font-size: 19px; }
        .med-store-page .hero .hi { font-weight: 600; font-size: 21px; }
        .med-store-page .packs { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; margin: 26px 0; }
        .med-store-page .packs article { display: flex; flex-direction: column; border: 2px solid #d9dbe1; border-radius: 18px; padding: 26px; background: #fff; color: var(--dk); }
        .med-store-page .packs .hot { background: var(--dk); color: #fff; border-color: var(--dk); }
        .med-store-page .packs p { margin: 6px 0; }
        .med-store-page .price { font-size: 42px; font-weight: 700; line-height: 1.1; }
        .med-store-page .packs ul { margin: 14px 0 22px; flex: 1; }
        .med-store-page .faq { padding-top: clamp(48px, 6vw, 72px); }
        .med-store-page details { border-top: 2px solid var(--dk); padding: 8px 0; }
        .med-store-page details:last-child { border-bottom: 2px solid var(--dk); }
        .med-store-page details p { margin-top: 8px; }
        .med-store-page summary { display: flex; gap: 16px; justify-content: space-between; align-items: center; min-height: 56px; cursor: pointer; list-style: none; }
        .med-store-page summary::-webkit-details-marker { display: none; }
        .med-store-page summary::after { content: "+"; font-size: 30px; line-height: 1; color: var(--rust); }
        .med-store-page [open] summary::after { content: "–"; }
        .med-store-page .med-disclaimer { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 20px max(18px, calc((100vw - 1200px)/2)); font-size: 15px; color: #334155; }
        @media (max-width: 900px) {
            .med-store-page .packs { grid-template-columns: minmax(0, 1fr); }
        }
        @media (max-width: 820px) {
            .med-store-page .two { grid-template-columns: minmax(0, 1fr); }
        }
    </style>
@endpush

@section('content')
<main class="med-store-page">
    <section class="hero pe two">
        <div>
            <h1>Medical store website in Uttar Pradesh with counter QR code</h1>
            <p class="hi" lang="hi">लाइसेंस, फार्मासिस्ट और साप्ताहिक स्टॉक, सब एक वेबसाइट पर।</p>
            <p>UP now asks every retail pharmacy to have a public website. We make it for you, add your details, and give you a printed QR standee for your counter. Packages start at ₹4,999.</p>
            <div class="row">
                <a class="btn w" href="https://wa.me/919140092133?text=I%20want%20a%20demo%20website%20for%20my%20medical%20store" target="_blank" rel="noopener noreferrer">Get a free demo on WhatsApp</a>
                <a class="btn" href="#packages">See packages</a>
            </div>
        </div>
       <img
  src="{{ asset('assets/images/medical-store-qr-code-medicine-stock-check-kanpur.webp') }}"
  onerror="this.onerror=null;this.src='{{ $fallbackImg }}';"
  alt="Pharmacist demonstrating QR code-based medicine stock checking system at a medical store in Kanpur"
  width="1200"
  height="900"
  fetchpriority="high"
  decoding="async"
/>
    </section>

    <section class="two">
        <div>
            <h2>What is the UP FSDA website rule?</h2>
            <p>On 1 October 2026, the Food Safety and Drug Administration (FSDA) of Uttar Pradesh issued an order for pharmacies. It says every retail pharmacy must have its own public website.</p>
            <p>The aim is simple. Customers should be able to check who runs the shop, who the pharmacist is, and what stock is available.</p>
        </div>
        <div>
            <h3>What is happening now?</h3><br>
            <ul>
                <li>News reports say the rule is <a href="https://www.amarujala.com/uttar-pradesh/siddharthnagar/siddharthnagar-news-medical-stores-will-be-required-to-display-a-qr-code-via-a-website-siddharthnagar-news-c-227-1-sdn1035-168865-2026-11-28" target="_blank" rel="noopener noreferrer">in force from 1 November 2026</a>.</li>
                <li>Drug inspectors have checked hospital pharmacies in many districts.</li>
                <li>In November 2026, <a href="https://www.amarujala.com/lucknow/up-major-action-taken-for-concealing-medicine-prices-licenses-of-pharmacies-in-nine-hospitals-suspended-kno-2026-11-28" target="_blank" rel="noopener noreferrer">nine hospital pharmacies in Lucknow</a> had their licences suspended for not publishing prices.</li>
            </ul>
            <p>Rules can change. Please confirm the latest position with your district drug inspector.</p>
        </div>
    </section>

    <section class="pe">
        <h2>What must your pharmacy website show?</h2>
        <p>Use this checklist before you pay anyone for a website.</p>
        <div class="two" style="align-items:start">
            <img
  src="{{ asset('assets/images/medical-store-website-6-essential-details.webp') }}"
  onerror="this.onerror=null;this.src='{{ $fallbackImg }}';"
  alt="Six essential details every medical store website should display, including licence details, shop address, pharmacist information and weekly stock"
  title="6 Essential Things Every Medical Store Website Must Show"
  width="1200"
  height="675"
  loading="lazy"
  decoding="async"
/>
            <ol>
                <li><strong>Licence details:</strong> pharmacy name, licence number and licence holder’s name.</li>
                <li><strong>Shop address:</strong> the address on your drug licence.</li>
                <li><strong>Pharmacist:</strong> name, registration number and photo.</li>
                <li><strong>Stock:</strong> details updated every week.</li>
                <li><strong>Website address:</strong> shown clearly at your counter.</li>
                <li><strong>QR code or app:</strong> an easy way for customers to open the website.</li>
            </ol>
        </div>
    </section>

    <section class="or two">
       <img
  src="{{ asset('assets/images/hospital pharmacy price.webp')}}"
  onerror="this.onerror=null;this.src='{{ $fallbackImg }}';"
  alt="Hospital pharmacy price list showing medicine manufacturers, brands, generic names, PTR and PTC prices"
  title="Hospital Pharmacy Medicine Price List – PTR and PTC"
  width="1200"
  height="675"
  loading="lazy"
  decoding="async"
/>
        <div>
            <h2>Hospital pharmacies need a price list too</h2>
            <p>Is your pharmacy inside a hospital or nursing home? Then your website must also show a price list. For each item it needs the manufacturer, brand name, generic name, PTR and PTC.</p>
            <p><strong>PTR</strong> is the price the hospital pays. <strong>PTC</strong> is the price the patient pays.</p>
            <p>Send us your price list. We will upload it in the right format.</p>
        </div>
    </section>

    <section id="packages">
        <h2>Medical store website packages and price</h2>
        <p>Every package includes a .in domain, hosting, a Hindi and English page, and a printed QR standee.</p>
        <div class="packs">
            <article>
                <h3>Dukaan Start</h3>
                <p>For one medical store</p>
                <p class="price">₹4,999</p>
                <p>for the first year. Renewal ₹3,499</p>
                <ul>
                    <li>All licence and pharmacist details</li>
                    <li>Weekly stock page</li>
                    <li>Call and map buttons</li>
                    <li>Printed counter QR standee</li>
                </ul>
                <a class="btn" href="https://wa.me/919140092133?text=I%20want%20a%20demo%20website%20for%20my%20medical%20store" target="_blank" rel="noopener noreferrer">Ask on WhatsApp</a>
            </article>
            <article class="hot">
                <h3>Dukaan Grow</h3>
                <p>For a busy store or 2 to 3 branches</p>
                <p class="price">₹9,999</p>
                <p>for the first year. Renewal ₹6,999</p>
                <ul>
                    <li>Everything in Dukaan Start</li>
                    <li>Medicine search for customers</li>
                    <li>Stock import from billing software</li>
                    <li>WhatsApp enquiry button</li>
                    <li>Google Business Profile setup</li>
                </ul>
                <a class="btn" href="https://wa.me/919140092133?text=I%20want%20a%20demo%20website%20for%20my%20medical%20store" target="_blank" rel="noopener noreferrer">Ask on WhatsApp</a>
            </article>
            <article>
                <h3>Hospital Pharmacy</h3>
                <p>For hospitals and nursing homes</p>
                <p class="price">₹17,999</p>
                <p>for the first year. Renewal ₹11,999</p>
                <ul>
                    <li>Everything in Dukaan Grow</li>
                    <li>PTR and PTC price list</li>
                    <li>Bulk price upload</li>
                    <li>Record of every update</li>
                    <li>Priority support</li>
                </ul>
                <a class="btn" href="https://wa.me/919140092133?text=I%20want%20a%20demo%20website%20for%20my%20medical%20store" target="_blank" rel="noopener noreferrer">Ask on WhatsApp</a>
            </article>
        </div>
        <p><strong>No time to update stock?</strong> Send us your stock list on WhatsApp each week. We will update your website for ₹799 a month.</p>
    </section>

    <section class="dk two">
        <div>
            <h2>How does it work?</h2>
            <ol>
                <li><strong>Send your details.</strong> Share your drug licence copy and shop address on WhatsApp.</li>
                <li><strong>See your demo.</strong> We show you a sample page with your shop name. You pay only if you like it.</li>
                <li><strong>We build your website.</strong> Pay 50% to start. We add your pharmacist details and stock.</li>
                <li><strong>Put up the QR code.</strong> Pay the rest when your website is live. Place the standee on your counter.</li>
            </ol>
            <p>We aim to finish within 3 working days after we get all your details.</p>
            <a class="btn w" href="https://wa.me/919140092133?text=I%20want%20a%20demo%20website%20for%20my%20medical%20store" target="_blank" rel="noopener noreferrer">Start with a free demo</a>
        </div>
        <img src="{{ asset('assets/images/whatsapp-message-to-live-medical-store-website-process.webp') }}" onerror="this.onerror=null;this.src='{{ $fallbackImg }}';" width="1200" height="675" loading="lazy" decoding="async" alt="Four steps to get a pharmacy website: send details, see your demo, we build it, put up the QR code">
    </section>

    <section class="two">
        <div>
            <h2>More than a rule: get more customers</h2>
            <p>A good website also helps your shop grow.</p>
            <ul>
                <li>People can find your shop on Google.</li>
                <li>Customers can check a medicine before they visit.</li>
                <li>They can call or WhatsApp you in one tap.</li>
                <li>Your licence and pharmacist details build trust.</li>
            </ul>
        </div>
        <div>
            <h2>Why choose Backend Coders India?</h2>
            <ul>
                <li>Our office is in Krishna Nagar, Kanpur. You can visit us.</li>
                <li>We do the full work, from domain to QR standee.</li>
                <li>We talk to you in simple Hindi or English.</li>
                <li>We can also help with <a href="https://backendcodersindia.com/page/local-seo">local SEO</a> and <a href="https://backendcodersindia.com/page/erp-pos-software">billing and stock software</a>.</li>
            </ul>
        </div>
    </section>

    <section class="pe" lang="hi">
        <h2 class="hi" style="font-size:clamp(30px,3.6vw,42px)">मेडिकल स्टोर की वेबसाइट: हिंदी में समझें</h2>
        <div class="two hi" style="align-items:start">
            <div>
                <p>उत्तर प्रदेश में FSDA ने 1 अक्टूबर 2026 को आदेश जारी किया है। इसके अनुसार हर रिटेल फार्मेसी को अपनी पब्लिक वेबसाइट बनानी है।</p>
                <p>वेबसाइट पर दुकान का नाम, लाइसेंस नंबर, लाइसेंस धारक का नाम, पता, फार्मासिस्ट की जानकारी और हर हफ्ते का स्टॉक दिखाना है।</p>
            </div>
            <div>
                <p>वेबसाइट का पता काउंटर पर साफ दिखना चाहिए। ग्राहक उसे ऐप या QR कोड जैसे तरीके से खोल सकें।</p>
                <p>हम पूरी वेबसाइट बनाकर देते हैं। पैकेज ₹4,999 से शुरू है। पहले मुफ्त डेमो देखें, फिर फैसला करें।</p>
                <a class="btn w" href="https://wa.me/919140092133?text=I%20want%20a%20demo%20website%20for%20my%20medical%20store" target="_blank" rel="noopener noreferrer">WhatsApp पर डेमो पाएँ</a>
            </div>
        </div>
    </section>

    <section>
        <h2>Areas we serve in Uttar Pradesh</h2>
        <p>We are based in Kanpur and can serve medical stores across UP by phone and WhatsApp, including Kanpur, Lucknow, Hardoi, Unnao, Agra, Prayagraj, Varanasi, Gorakhpur, Bareilly, Meerut, Ghaziabad and Noida.</p>
        <p>Need a different kind of site? See our <a href="https://backendcodersindia.com/page/website-design-development">website design and development services</a>.</p>
    </section>

    <section class="faq">
        <h2>Common questions</h2>
        <details open><summary><h3>Is a website compulsory for medical stores in Uttar Pradesh?</h3></summary><p>Yes. The UP FSDA order dated 1 October 2026 says every retail pharmacy must set up a public website. News reports say the rule is in force from 1 November 2026. Your district drug inspector can confirm what applies to your shop.</p></details>
        <details><summary><h3>What details must the website show?</h3></summary><p>It must show your pharmacy name, drug licence number, licence holder’s name, shop address, pharmacist’s name, registration number and photo, and weekly stock details. You must also display the website address at your counter and give customers access by app, QR code or a similar way.</p></details>
        <details><summary><h3>Do I have to show my purchase price?</h3></summary><p>Ordinary medical stores do not have to. The order asks for purchase and patient prices only from pharmacies inside hospitals or those serving admitted patients.</p></details>
        <details><summary><h3>Does the rule apply to medicine wholesalers?</h3></summary><p>The website point in the order is written for retail pharmacies. If you hold a wholesale licence, or both types, ask your drug inspector before you decide.</p></details>
        <details><summary><h3>How much does a medical store website cost?</h3></summary><p>Our packages start at ₹4,999 for the first year. This includes a .in domain, hosting, all the required details and a printed QR standee.</p></details>
        <details><summary><h3>How long does it take?</h3></summary><p>We aim to make your website live within 3 working days after you send all your details.</p></details>
        <details><summary><h3>Who will update the stock every week?</h3></summary><p>You can update it yourself, or send your stock list to us on WhatsApp and we will update it for ₹799 a month.</p></details>
        <details><summary><h3>Can I sell medicines online from this website?</h3></summary><p>This website is for information and enquiries. Customers can check stock and contact your shop. We do not add online ordering for prescription medicines.</p></details>
        <details><summary><h3>Is your website approved by FSDA?</h3></summary><p>No agency should claim that. We are a private company. We build your website to cover each point in the order, and you can show it to your drug inspector.</p></details>
    </section>

    <section class="or">
        <h2>Get your medical store website started today</h2>
        <p>Send your shop name and city on WhatsApp. We will send you a free demo.</p>
        <div class="row">
            <a class="btn" style="background:var(--dk)" href="https://wa.me/919140092133?text=I%20want%20a%20demo%20website%20for%20my%20medical%20store" target="_blank" rel="noopener noreferrer">WhatsApp 9140092133</a>
            <a class="btn" style="background:#fff;color:var(--dk)" href="{{ route('frontend.contact') }}">Contact form</a>
        </div>
    </section>

    <div class="med-disclaimer">
        <p class="mb-0">We are a private company. We are not part of FSDA or any government department. Pictures show sample data.</p>
    </div>
</main>
@endsection
