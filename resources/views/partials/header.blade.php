{{-- ═══════════════════════════════════════════════════════════
     SAHA — Header / Navigation Partial
     Include with: @include('partials.header')
     Expects: $activePage (optional) — e.g. 'about', 'gallery'
     Owns: <!DOCTYPE html> … <body> opening tag
═══════════════════════════════════════════════════════════ --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @php
        $seoTitle       = $pageTitle       ?? 'SAHA — The Art of Extraordinary Events | Luxury Event Venue, Bengaluru';
        $seoDescription = $metaDescription ?? 'SAHA is a premier luxury event venue in Bengaluru for weddings, corporate events, private celebrations, cultural gatherings, and exclusive dining experiences. Curated by Shridevi Patil.';
        $seoUrl         = url()->current();
        $seoImage       = asset('images/hero-image.jpg');
    @endphp

    <title>{{ $seoTitle }}</title>
    <meta name="description"        content="{{ $seoDescription }}">
    <meta name="keywords"           content="luxury event venue Bengaluru, wedding venue Bangalore, corporate event space, private celebration venue, cultural gathering hall, luxury dining Bengaluru, SAHA venue, Shridevi Patil events, premium banquet hall, event management Bangalore">
    <meta name="robots"             content="index, follow">
    <meta name="author"             content="SAHA — The Art of Extraordinary Events">
    <meta name="theme-color"        content="#111111">

    {{-- ── Canonical ── --}}
    <link rel="canonical" href="{{ $seoUrl }}">

    {{-- ── Geo / Local SEO ── --}}
    <meta name="geo.region"         content="IN-KA">
    <meta name="geo.placename"      content="Bengaluru, Karnataka, India">
    <meta name="geo.position"       content="12.9716;77.5946">
    <meta name="ICBM"               content="12.9716, 77.5946">

    {{-- ── Open Graph ── --}}
    <meta property="og:type"        content="business.business">
    <meta property="og:site_name"   content="SAHA">
    <meta property="og:url"         content="{{ $seoUrl }}">
    <meta property="og:title"       content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:image"       content="{{ $seoImage }}">
    <meta property="og:image:width" content="1920">
    <meta property="og:image:height"content="800">
    <meta property="og:image:alt"   content="SAHA Luxury Event Venue — Bengaluru">
    <meta property="og:locale"      content="en_IN">

    {{-- ── Twitter Card ── --}}
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image"       content="{{ $seoImage }}">
    <meta name="twitter:image:alt"   content="SAHA Luxury Event Venue — Bengaluru">

    {{-- ── JSON-LD Structured Data (built in PHP to avoid Blade parsing @ symbols) ── --}}
    @php
        $jsonLd = [
            '@context' => 'https://schema.org',
            '@graph'   => [
                [
                    '@type'         => ['LocalBusiness', 'EventVenue'],
                    '@id'           => url('/') . '/#venue',
                    'name'          => 'SAHA',
                    'alternateName' => 'SAHA — The Art of Extraordinary Events',
                    'description'   => $seoDescription,
                    'url'           => url('/'),
                    'telephone'     => '+919916285055',
                    'email'         => 'shridevipatil.mg@gmail.com',
                    'image'         => $seoImage,
                    'logo'          => asset('images/saha-logo.png'),
                    'priceRange'    => '₹₹₹₹',
                    'address'       => [
                        '@type'          => 'PostalAddress',
                        'streetAddress'  => '4th Floor, Trinity Circle, Trinity Pothraj, #154, Old Madras Rd',
                        'addressLocality'=> 'Bengaluru',
                        'addressRegion'  => 'Karnataka',
                        'postalCode'     => '560008',
                        'addressCountry' => 'IN',
                    ],
                    'geo' => [
                        '@type'    => 'GeoCoordinates',
                        'latitude' => 12.9716,
                        'longitude'=> 77.5946,
                    ],
                    'openingHoursSpecification' => [
                        '@type'     => 'OpeningHoursSpecification',
                        'dayOfWeek' => ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'],
                        'opens'     => '10:00',
                        'closes'    => '19:00',
                    ],
                    'hasMap' => 'https://maps.google.com/?q=Trinity+Circle,+Old+Madras+Rd,+Bengaluru',
                    'sameAs' => [],
                ],
                [
                    '@type'       => 'WebSite',
                    '@id'         => url('/') . '/#website',
                    'url'         => url('/'),
                    'name'        => 'SAHA',
                    'description' => $seoDescription,
                    'publisher'   => ['@id' => url('/') . '/#venue'],
                ],
                [
                    '@type'       => 'WebPage',
                    '@id'         => $seoUrl . '/#webpage',
                    'url'         => $seoUrl,
                    'name'        => $seoTitle,
                    'description' => $seoDescription,
                    'isPartOf'    => ['@id' => url('/') . '/#website'],
                    'about'       => ['@id' => url('/') . '/#venue'],
                    'breadcrumb'  => [
                        '@type'           => 'BreadcrumbList',
                        'itemListElement' => [[
                            '@type'  => 'ListItem',
                            'position' => 1,
                            'name'   => 'Home',
                            'item'   => url('/'),
                        ]],
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    {{-- ── Favicon ── --}}
    <link rel="icon"             type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="shortcut icon"    type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="apple-touch-icon"                  href="{{ asset('images/favicon.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Critical inline styles — always applied, even without compiled Vite assets -->
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html  { scroll-behavior: smooth; }
        body  { background: #111111; color: #fff; overflow-x: hidden; font-family: 'Inter', sans-serif; }

        .font-serif { font-family: 'Cormorant Garamond', Georgia, serif !important; }

        /* ── Keyframes ───────────────────────────────────── */
        @keyframes fadeInUp  { from { opacity:0; transform:translateY(32px); } to { opacity:1; transform:translateY(0); } }
        @keyframes fadeIn    { from { opacity:0; } to { opacity:1; } }
        @keyframes pulseGold { 0%,100% { opacity:.35; } 50% { opacity:1; } }
        @keyframes marquee   { from { transform:translateX(0); } to { transform:translateX(-50%); } }

        .animate-fade-in-up { animation: fadeInUp  0.9s cubic-bezier(.16,1,.3,1) forwards; }
        .animate-fade-in    { animation: fadeIn    1s   ease forwards; }
        .animate-marquee    { display:flex; animation: marquee 35s linear infinite; white-space:nowrap; }

        /* ── Scroll Reveal ───────────────────────────────── */
        .reveal, .reveal-left, .reveal-right {
            opacity: 0;
            transition: opacity .85s cubic-bezier(.16,1,.3,1), transform .85s cubic-bezier(.16,1,.3,1);
        }
        .reveal       { transform: translateY(28px); }
        .reveal-left  { transform: translateX(-28px); }
        .reveal-right { transform: translateX(28px);  }
        .reveal.visible, .reveal-left.visible, .reveal-right.visible {
            opacity: 1; transform: translate(0);
        }

        /* ── Navigation ─────────────────────────────────── */
        .nav-scrolled {
            background: rgba(17,17,17,.96) !important;
            backdrop-filter: blur(24px);
            border-bottom: 1px solid rgba(201,166,107,.12);
        }

        /* ── Buttons ─────────────────────────────────────── */
        .btn-primary {
            position:relative; overflow:hidden;
            display:inline-flex; align-items:center; gap:.5rem;
            padding:.875rem 2.25rem;
            background:linear-gradient(135deg,#C9A66B 0%,#B8924D 100%);
            color:#111111; font-size:.7rem; font-weight:600;
            letter-spacing:.12em; text-transform:uppercase;
            transition:all .35s ease; cursor:pointer; border:none; text-decoration:none;
        }
        .btn-primary::after {
            content:''; position:absolute; inset:0;
            background:linear-gradient(135deg,#DEC08A 0%,#C9A66B 100%);
            opacity:0; transition:opacity .35s ease;
        }
        .btn-primary:hover::after { opacity:1; }
        .btn-primary > * { position:relative; z-index:1; }

        .btn-outline {
            display:inline-flex; align-items:center; justify-content:center; gap:.5rem;
            padding:.875rem 2.25rem;
            border:1px solid #C9A66B; color:#C9A66B;
            font-size:.7rem; font-weight:500; letter-spacing:.12em; text-transform:uppercase;
            transition:all .3s ease; cursor:pointer; background:transparent; text-decoration:none;
        }
        .btn-outline:hover { background:#C9A66B; color:#111111; }

        /* ── Nav responsive (no Tailwind needed) ─────────── */
        #saha-desktop-nav  { display:none; }
        #saha-desktop-cta  { display:none !important; }
        #saha-menu-btn     { display:flex; }
        @media (min-width:1024px) {
            #saha-desktop-nav { display:flex !important; }
            #saha-desktop-cta { display:inline-flex !important; }
            #saha-menu-btn    { display:none !important; }
        }

        /* ── Stagger delays ──────────────────────────────── */
        .stagger-1{transition-delay:.08s} .stagger-2{transition-delay:.16s}
        .stagger-3{transition-delay:.24s} .stagger-4{transition-delay:.32s}

        /* ══════════════════════════════════════════════════
           TABLET  ≤ 1024px
        ══════════════════════════════════════════════════ */
        @media (max-width:1024px) {
            #saha-navbar img                  { height:80px !important; }
            #about-grid                       { gap:3.5rem !important; }
            #curator-grid                     { gap:4rem !important; }
            #contact-grid                     { grid-template-columns:1fr !important; gap:3rem !important; }
            .form-row                         { grid-template-columns:1fr !important; }
        }

        /* ══════════════════════════════════════════════════
           MOBILE  ≤ 767px
        ══════════════════════════════════════════════════ */
        @media (max-width:767px) {

            /* ── Nav logo ─────────────────────────────── */
            #saha-navbar                      { padding-top:1rem !important; padding-bottom:1rem !important;
                                                padding-left:1.25rem !important; padding-right:1.25rem !important; }
            #saha-navbar img                  { height:64px !important; }

            /* ── Hero ────────────────────────────────── */
            #hero                             { height:auto !important; min-height:100svh !important; }
            #hero > div:nth-child(4)          { padding:0 1.5rem 3.5rem !important; max-width:100% !important; }
            #hero h1                          { font-size:clamp(2.75rem,12vw,4rem) !important; }
            #hero > div:nth-child(4) > div:last-child { flex-direction:column !important; }
            #hero .btn-primary,
            #hero .btn-outline                { width:100% !important; justify-content:center !important; }

            /* ── Section padding ─────────────────────── */
            #about, #experiences, #curator,
            #gallery, #contact               { padding-top:4.5rem !important; padding-bottom:4.5rem !important; }

            /* ── About ───────────────────────────────── */
            #about-grid                       { grid-template-columns:1fr !important; gap:3rem !important; }
            #about-grid .reveal-right         { padding-top:0 !important; }
            #about-grid .reveal-right span    { display:none !important; }

            /* ── Experiences ─────────────────────────── */
            #exp-grid                         { grid-template-columns:1fr !important; }
            #exp-grid > div                   { grid-column:1 / -1 !important; }

            /* ── Curator ─────────────────────────────── */
            #curator-grid                     { grid-template-columns:1fr !important; gap:2.5rem !important; }
            #curator-grid .reveal-left img    { height:360px !important; }
            #curator-grid .reveal-left > div:first-child { display:none !important; }
            #curator-grid > div:last-child > div[style*="grid-template-columns:1fr 1fr"] {
                                                grid-template-columns:1fr 1fr !important; }

            /* ── Gallery ─────────────────────────────── */
            #gallery-track > div              { flex:0 0 88% !important; max-width:88% !important; }
            #gallery-track img                { height:280px !important; }
            #gallery-prev                     { left:.75rem !important; width:2.5rem !important; height:2.5rem !important; }
            #gallery-next                     { right:.75rem !important; width:2.5rem !important; height:2.5rem !important; }

            /* ── Contact ─────────────────────────────── */
            #contact-grid                     { grid-template-columns:1fr !important; gap:3rem !important; }
            .form-row                         { grid-template-columns:1fr !important; }
            #contact-grid > div:first-child > div[style*="justify-content:space-between"] {
                                                flex-direction:column !important; align-items:flex-start !important; }

            /* ── Buttons full-width on contact ──────── */
            #contact .btn-primary             { width:100% !important; justify-content:center !important; }

            /* ── Footer ──────────────────────────────── */
            footer .lg\:col-span-4,
            footer .lg\:col-span-3            { padding-right:0 !important; padding-left:0 !important; }
        }

        /* ══════════════════════════════════════════════════
           SMALL MOBILE  ≤ 480px
        ══════════════════════════════════════════════════ */
        @media (max-width:480px) {
            #saha-navbar img                  { height:52px !important; }
            #about-grid .reveal-right
              > div[style*="grid-template-columns:1fr 1fr"] { grid-template-columns:1fr 1fr !important; }
            #curator-grid > div:last-child
              > div[style*="grid-template-columns:1fr 1fr"] { grid-template-columns:1fr 1fr !important; }
            .btn-primary, .btn-outline        { padding:.75rem 1.5rem !important; font-size:.65rem !important; }
        }
    </style>

    @stack('styles')
</head>
<body style="background:#111111;color:#fff;overflow-x:hidden;font-family:'Inter',sans-serif;">

{{-- Fixed Navigation --}}
<nav id="saha-navbar"
     class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 py-6 px-8 lg:px-16">

    <div class="max-w-screen-xl mx-auto flex items-center justify-between">

        {{-- ── Logo ── --}}
        <a href="{{ url('/') }}"
           style="display:inline-flex;align-items:center;transition:opacity 0.3s;"
           onmouseover="this.style.opacity='0.8'"
           onmouseout="this.style.opacity='1'">
            <img src="{{ asset('images/saha-logo.png') }}"
                 alt="SAHA"
                 style="height:120px;width:auto;display:block;object-fit:contain;">
        </a>

        {{-- ── Desktop Nav Links ── --}}
        @php
            $navLinks = [
                ['label' => 'About',       'href' => '/#about'],
                ['label' => 'Experiences', 'href' => '/#experiences'],
                ['label' => 'Our Curator', 'href' => '/#curator'],
                ['label' => 'Gallery',     'href' => '/#gallery'],
                ['label' => 'Contact',     'href' => '/#contact'],
            ];
        @endphp

        <div id="saha-desktop-nav" style="display:none;align-items:center;gap:2.5rem;">
            @foreach($navLinks as $link)
                @php
                    $slug   = strtolower(str_replace([' ', '/'], '', $link['label']));
                    $active = isset($activePage) && $activePage === $slug;
                @endphp
                <a href="{{ $link['href'] }}"
                   style="font-size:0.7rem;letter-spacing:0.2em;text-transform:uppercase;
                          color:{{ $active ? '#C9A66B' : 'rgba(255,255,255,0.6)' }};
                          text-decoration:none;transition:color 0.3s;position:relative;"
                   onmouseover="this.style.color='#C9A66B'"
                   onmouseout="this.style.color='{{ $active ? '#C9A66B' : 'rgba(255,255,255,0.6)' }}'">
                    {{ $link['label'] }}
                    @if($active)
                        <span style="position:absolute;bottom:-4px;left:0;right:0;height:1px;background:#C9A66B;"></span>
                    @endif
                </a>
            @endforeach
        </div>

        {{-- ── CTA + Hamburger ── --}}
        <div class="flex items-center gap-5">
            <a href="/#contact" id="saha-desktop-cta" class="btn-primary" style="display:none;">
                <span>Book an Enquiry</span>
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>

            {{-- Hamburger --}}
            <button id="saha-menu-btn"
                    aria-label="Open menu"
                    aria-expanded="false"
                    style="display:flex;flex-direction:column;gap:6px;width:24px;cursor:pointer;background:none;border:none;padding:0;">
                <span id="ham-1" style="display:block;width:100%;height:1px;background:#C9A66B;transition:transform .3s,opacity .3s,width .3s;"></span>
                <span id="ham-2" style="display:block;width:75%;height:1px;background:#C9A66B;transition:transform .3s,opacity .3s,width .3s;"></span>
                <span id="ham-3" style="display:block;width:100%;height:1px;background:#C9A66B;transition:transform .3s,opacity .3s,width .3s;"></span>
            </button>
        </div>

    </div>
</nav>

{{-- ── Mobile Menu Overlay ── --}}
<div id="saha-mobile-menu"
     role="dialog"
     aria-label="Navigation menu"
     class="fixed inset-0 z-40 flex flex-col items-center justify-center gap-10"
     style="background:rgba(17,17,17,0.98);
            transform:translateX(100%);
            transition:transform 0.5s cubic-bezier(0.16,1,0.3,1);">

    {{-- Close button --}}
    <button id="saha-menu-close"
            aria-label="Close menu"
            class="absolute top-7 right-8 cursor-pointer"
            style="color:rgba(201,166,107,0.6);">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="1.5">
            <path d="M18 6L6 18M6 6l12 12"/>
        </svg>
    </button>

    @foreach($navLinks as $link)
        <a href="{{ $link['href'] }}"
           class="saha-mobile-link font-serif tracking-widest"
           style="font-size:1.75rem;color:#D6C6B8;text-decoration:none;transition:color 0.3s;"
           onmouseover="this.style.color='#C9A66B'"
           onmouseout="this.style.color='#D6C6B8'">
            {{ $link['label'] }}
        </a>
    @endforeach

    <a href="/#contact" class="saha-mobile-link btn-primary mt-4">
        Book an Enquiry
    </a>

    {{-- Decorative gold line --}}
    <div style="position:absolute;bottom:3rem;left:50%;transform:translateX(-50%);
                width:40px;height:1px;
                background:linear-gradient(90deg,transparent,#C9A66B,transparent);"></div>
</div>

{{-- ── Navbar Scroll + Mobile Menu Script ── --}}
<script>
(function () {
    const navbar   = document.getElementById('saha-navbar');
    const menuBtn  = document.getElementById('saha-menu-btn');
    const closeBtn = document.getElementById('saha-menu-close');
    const menu     = document.getElementById('saha-mobile-menu');
    const ham1     = document.getElementById('ham-1');
    const ham2     = document.getElementById('ham-2');
    let   open     = false;

    // Scroll → frosted glass nav
    window.addEventListener('scroll', () => {
        navbar.classList.toggle('nav-scrolled', window.scrollY > 70);
    }, { passive: true });

    // Open / close helpers
    function openMenu() {
        open = true;
        menu.style.transform = 'translateX(0)';
        document.body.style.overflow = 'hidden';
        menuBtn.setAttribute('aria-expanded', 'true');
        ham1.style.transform = 'translateY(8px) rotate(45deg)';
        ham2.style.opacity   = '0';
        ham1.style.width     = '100%';
    }
    function closeMenu() {
        open = false;
        menu.style.transform = 'translateX(100%)';
        document.body.style.overflow = '';
        menuBtn.setAttribute('aria-expanded', 'false');
        ham1.style.transform = '';
        ham2.style.opacity   = '1';
        ham1.style.width     = '100%';
    }

    menuBtn.addEventListener('click', () => open ? closeMenu() : openMenu());
    closeBtn.addEventListener('click', closeMenu);

    // Close on any mobile link click
    document.querySelectorAll('.saha-mobile-link').forEach(l =>
        l.addEventListener('click', closeMenu)
    );

    // Close on Escape key
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && open) closeMenu();
    });
})();
</script>
