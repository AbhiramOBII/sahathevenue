@include('partials.header')

<main>

    {{-- ═══════════════════════════════════════════════════════
         HERO — 1920 × 800
    ════════════════════════════════════════════════════════ --}}
    <section id="hero"
             style="position:relative;width:100%;height:800px;overflow:hidden;display:flex;align-items:flex-end;">

        {{-- Background image
             Replace the gradient below with your image:
             background-image: url('{{ asset('images/hero.jpg') }}')
        --}}
        <div style="position:absolute;inset:0;
                    background-image: url('{{ asset('images/hero-image.jpg') }}'),
                                      linear-gradient(135deg,#1a1208 0%,#2d200f 40%,#111111 100%);
                    background-size:cover;
                    background-position:center;
                    background-repeat:no-repeat;">
        </div>

        {{-- Cinematic overlay layers --}}
        <div style="position:absolute;inset:0;
                    background:linear-gradient(to right,rgba(17,17,17,.75) 0%,rgba(17,17,17,.2) 60%,transparent 100%);"></div>
        <div style="position:absolute;inset:0;
                    background:linear-gradient(to top,rgba(17,17,17,.95) 0%,transparent 50%);"></div>

        {{-- Vertical architectural accent lines --}}
        <div style="position:absolute;top:0;right:16%;width:1px;height:100%;
                    background:linear-gradient(to bottom,transparent,rgba(201,166,107,.2),transparent);"></div>
        <div style="position:absolute;top:0;right:28%;width:1px;height:100%;
                    background:linear-gradient(to bottom,transparent,rgba(201,166,107,.08),transparent);"></div>

        {{-- Content --}}
        <div style="position:relative;z-index:10;width:100%;max-width:1280px;
                    margin:0 auto;padding:0 4rem 5rem;">

            {{-- Eyebrow --}}
            <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1.5rem;
                        opacity:0;animation:fadeInUp .8s .3s cubic-bezier(.16,1,.3,1) forwards;">
                <div style="width:48px;height:1px;
                            background:linear-gradient(90deg,transparent,#C9A66B,transparent);"></div>
                <span style="font-size:.65rem;letter-spacing:.45em;text-transform:uppercase;color:#C9A66B;">
                    A Premier Event Destination
                </span>
            </div>

            {{-- Headline --}}
            <h1 class="font-serif"
                style="font-size:clamp(3rem,6vw,5.5rem);line-height:1.05;letter-spacing:-.01em;
                       color:#D6C6B8;margin-bottom:1.5rem;
                       opacity:0;animation:fadeInUp .9s .5s cubic-bezier(.16,1,.3,1) forwards;">
                Saha — Where Celebrations<br>Become Memories.
            </h1>

            {{-- Subheadline --}}
            <p style="font-size:clamp(.95rem,1.5vw,1.15rem);
                      color:rgba(255,255,255,.55);margin-bottom:2.5rem;
                      max-width:560px;line-height:1.75;
                      opacity:0;animation:fadeInUp .9s .75s cubic-bezier(.16,1,.3,1) forwards;">
                An elegant destination for weddings, corporate gatherings,
                cultural events, and unforgettable experiences.
            </p>

            {{-- CTAs --}}
            <div style="display:flex;gap:1rem;flex-wrap:wrap;
                        opacity:0;animation:fadeInUp .9s 1s cubic-bezier(.16,1,.3,1) forwards;">
                <a href="#contact" class="btn-primary">
                    <span>Schedule a Venue Tour</span>
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
                <a href="#experiences" class="btn-outline">Explore Events</a>
            </div>
        </div>

        {{-- Scroll indicator --}}
        <div style="position:absolute;bottom:2.5rem;left:50%;transform:translateX(-50%);
                    display:flex;flex-direction:column;align-items:center;gap:.5rem;
                    opacity:0;animation:fadeIn 1s 1.4s ease forwards;">
            <span style="font-size:.55rem;letter-spacing:.35em;text-transform:uppercase;
                         color:rgba(255,255,255,.3);">Scroll</span>
            <div style="width:1px;height:48px;
                        background:linear-gradient(to bottom,rgba(201,166,107,.6),transparent);
                        animation:pulseGold 2.5s ease-in-out infinite;"></div>
        </div>

    </section>

    {{-- ═══════════════════════════════════════════════════════
         ABOUT SAHA
    ════════════════════════════════════════════════════════ --}}
    <section id="about" style="background:#111111;padding:7rem 2rem;">
        <div id="about-grid" style="max-width:1280px;margin:0 auto;display:grid;grid-template-columns:1fr 1fr;gap:6rem;align-items:center;">

            {{-- Left — Section label + headline --}}
            <div class="reveal-left">

                <div style="display:flex;align-items:center;gap:1rem;margin-bottom:2rem;">
                    <div style="width:48px;height:1px;background:linear-gradient(90deg,transparent,#C9A66B,transparent);flex-shrink:0;"></div>
                    <span style="font-size:.65rem;letter-spacing:.45em;text-transform:uppercase;color:#C9A66B;">
                        About Saha
                    </span>
                </div>

                <h2 class="font-serif"
                    style="font-size:clamp(2.5rem,4.5vw,3.75rem);line-height:1.1;
                           color:#D6C6B8;margin-bottom:2rem;">
                    A Destination<br>Crafted for <em>Meaning</em>.
                </h2>

                {{-- Gold accent bar --}}
                <div style="width:64px;height:2px;
                            background:linear-gradient(90deg,#C9A66B,transparent);
                            margin-bottom:2.5rem;"></div>

                {{-- Paragraph 1 --}}
                <p style="font-size:1rem;line-height:1.85;color:rgba(255,255,255,.55);margin-bottom:1.75rem;">
                    Saha is more than a venue — it is an experience carefully composed from the ground up.
                    Designed by architects who understand the language of luxury and hospitality, every
                    corridor, hall, and open space at Saha has been shaped to inspire awe while remaining
                    effortlessly intimate. From the soaring ceilings of the Grand Ballroom to the warmth
                    of candlelit private salons, our spaces adapt to the spirit of every occasion, ensuring
                    that the architecture itself becomes part of your story.
                </p>

                {{-- Paragraph 2 --}}
                <p style="font-size:1rem;line-height:1.85;color:rgba(255,255,255,.38);">
                    At the heart of Saha is an unwavering commitment to hospitality — a culture of care
                    that anticipates every need before it is expressed. Our team of dedicated event
                    specialists, culinary artisans, and service professionals work in quiet harmony to
                    deliver an experience where no detail is too small and no expectation too great.
                    Whether you are hosting an intimate gathering of twenty or a grand celebration of
                    two thousand, Saha brings the same precision, elegance, and warmth to every moment.
                </p>

            </div>

            {{-- Right — Visual accent block --}}
            <div class="reveal-right" style="position:relative;">

                {{-- Large decorative number --}}
                <span class="font-serif"
                      style="position:absolute;top:-2rem;left:-1rem;
                             font-size:14rem;line-height:1;
                             color:rgba(201,166,107,.04);
                             user-select:none;pointer-events:none;z-index:0;">01</span>

                {{-- Stat cards grid --}}
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1px;
                            background:rgba(201,166,107,.1);position:relative;z-index:1;">

                    @php
                        $stats = [
                            ['value' => '12+',  'label' => 'Unique Spaces'],
                            ['value' => '2,000','label' => 'Guest Capacity'],
                            ['value' => '500+', 'label' => 'Events Hosted'],
                            ['value' => '5 ★',  'label' => 'Hospitality Rating'],
                        ];
                    @endphp

                    @foreach($stats as $stat)
                        <div style="background:#111111;padding:2.75rem 2.25rem;
                                    transition:background .35s ease;"
                             onmouseover="this.style.background='rgba(201,166,107,.05)'"
                             onmouseout="this.style.background='#111111'">
                            <div class="font-serif"
                                 style="font-size:3rem;color:#C9A66B;line-height:1;margin-bottom:.5rem;">
                                {{ $stat['value'] }}
                            </div>
                            <div style="font-size:.6rem;letter-spacing:.25em;text-transform:uppercase;
                                        color:rgba(255,255,255,.35);">
                                {{ $stat['label'] }}
                            </div>
                        </div>
                    @endforeach

                </div>

                {{-- Bottom quote strip --}}
                <div style="margin-top:1px;background:rgba(201,166,107,.06);
                            border:1px solid rgba(201,166,107,.15);
                            padding:2rem 2.25rem;">
                    <p class="font-serif"
                       style="font-size:1.1rem;font-style:italic;
                              color:rgba(214,198,184,.7);line-height:1.6;">
                        "Every space at Saha is a promise — that your celebration will be remembered long after the last guest has gone home."
                    </p>
                </div>

            </div>

        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════
         EXPERIENCES
    ════════════════════════════════════════════════════════ --}}
    <section id="experiences" style="background:#F7F4F0;padding:7rem 2rem;">
        <div style="max-width:1280px;margin:0 auto;">

            {{-- Section Header --}}
            <div class="reveal" style="text-align:center;margin-bottom:5rem;">
                <div style="display:flex;align-items:center;justify-content:center;gap:1rem;margin-bottom:1.5rem;">
                    <div style="width:48px;height:1px;background:linear-gradient(90deg,transparent,#C9A66B);"></div>
                    <span style="font-size:.65rem;letter-spacing:.45em;text-transform:uppercase;color:#C9A66B;">
                        What We Offer
                    </span>
                    <div style="width:48px;height:1px;background:linear-gradient(90deg,#C9A66B,transparent);"></div>
                </div>
                <h2 class="font-serif"
                    style="font-size:clamp(2.5rem,4.5vw,3.75rem);line-height:1.1;
                           color:#1a1208;margin-bottom:1.25rem;">
                    Every Occasion,<br><em>Perfected</em>
                </h2>
                <p style="font-size:1rem;color:rgba(26,18,8,.5);max-width:480px;
                          margin:0 auto;line-height:1.75;">
                    From intimate ceremonies to grand galas — Saha is designed to hold your most meaningful moments with grace.
                </p>
            </div>

            {{-- Cards --}}
            @php
                $experiences = [
                    [
                        'icon'  => '<path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z" fill="#C9A66B"/>',
                        'num'   => '01',
                        'title' => 'Weddings',
                        'sub'   => 'Love, Celebrated in Full',
                        'desc'  => 'From the first petal to the final toast, your wedding at Saha is an orchestration of beauty, emotion, and flawless detail — a day designed entirely around you.',
                        'tags'  => ['Ceremonies', 'Receptions', 'Bridal Suites', 'Floral Design'],
                    ],
                    [
                        'icon'  => '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/>',
                        'num'   => '02',
                        'title' => 'Corporate Events',
                        'sub'   => 'Presence, Elevated',
                        'desc'  => 'Host conferences, product launches, award ceremonies, and leadership retreats in spaces that command respect and reflect the calibre of your brand.',
                        'tags'  => ['Conferences', 'Launches', 'Award Nights', 'Board Dinners'],
                    ],
                    [
                        'icon'  => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
                        'num'   => '03',
                        'title' => 'Private Celebrations',
                        'sub'   => 'Intimacy, Amplified',
                        'desc'  => 'Mark life\'s milestones — birthdays, anniversaries, graduations — with the warmth of a private setting and the refinement of a world-class venue.',
                        'tags'  => ['Birthdays', 'Anniversaries', 'Engagements', 'Graduations'],
                    ],
                    [
                        'icon'  => '<circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/>',
                        'num'   => '04',
                        'title' => 'Cultural Gatherings',
                        'sub'   => 'Heritage, Honoured',
                        'desc'  => 'Saha embraces the richness of cultural tradition. Our spaces adapt to your customs, rituals, and celebrations — holding your heritage with care and reverence.',
                        'tags'  => ['Festivals', 'Rituals', 'Heritage Events', 'Community Galas'],
                    ],
                    [
                        'icon'  => '<path d="M18 8h1a4 4 0 010 8h-1"/><path d="M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/>',
                        'num'   => '05',
                        'title' => 'Luxury Dining Experiences',
                        'sub'   => 'Taste, Refined',
                        'desc'  => 'Private chef\'s tables, curated tasting menus, and candlelit suppers. Our culinary team crafts dining experiences as memorable as the company you share them with.',
                        'tags'  => ['Private Dining', 'Chef\'s Table', 'Wine Pairings', 'Themed Suppers'],
                    ],
                ];
            @endphp

            <div id="exp-grid" style="display:grid;grid-template-columns:repeat(6,1fr);gap:1.5rem;">

                @foreach($experiences as $i => $exp)
                @php
                    if ($i < 3)         { $col = 'grid-column:span 2;'; }
                    elseif ($i === 3)   { $col = 'grid-column:2 / 4;'; }
                    else               { $col = 'grid-column:4 / 6;'; }
                @endphp
                <div class="reveal stagger-{{ $i + 1 }}"
                     style="background:#fff;border:1px solid rgba(201,166,107,.15);
                            padding:2.75rem 2.25rem;
                            transition:border-color .4s ease,transform .5s cubic-bezier(.16,1,.3,1),box-shadow .4s ease;
                            {{ $col }}"
                     onmouseover="this.style.borderColor='rgba(201,166,107,.5)';this.style.transform='translateY(-6px)';this.style.boxShadow='0 20px 48px rgba(201,166,107,.12)'"
                     onmouseout="this.style.borderColor='rgba(201,166,107,.15)';this.style.transform='translateY(0)';this.style.boxShadow='none'">

                    {{-- Number + Icon row --}}
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:2rem;">
                        <span class="font-serif"
                              style="font-size:3.5rem;line-height:1;color:rgba(201,166,107,.18);">
                            {{ $exp['num'] }}
                        </span>
                        <div style="width:2.5rem;height:2.5rem;border:1px solid rgba(201,166,107,.3);
                                    display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                 stroke="#C9A66B" stroke-width="1.5">
                                {!! $exp['icon'] !!}
                            </svg>
                        </div>
                    </div>

                    {{-- Title --}}
                    <p style="font-size:.6rem;letter-spacing:.3em;text-transform:uppercase;
                               color:#C9A66B;margin-bottom:.5rem;">
                        {{ $exp['sub'] }}
                    </p>
                    <h3 class="font-serif"
                        style="font-size:1.75rem;color:#1a1208;margin-bottom:1rem;line-height:1.15;">
                        {{ $exp['title'] }}
                    </h3>

                    {{-- Divider --}}
                    <div style="width:40px;height:1px;background:linear-gradient(90deg,#C9A66B,transparent);margin-bottom:1.25rem;"></div>

                    {{-- Description --}}
                    <p style="font-size:.9rem;line-height:1.8;color:rgba(26,18,8,.55);margin-bottom:1.5rem;">
                        {{ $exp['desc'] }}
                    </p>

                    {{-- Tags --}}
                    <div style="display:flex;flex-wrap:wrap;gap:.5rem;">
                        @foreach($exp['tags'] as $tag)
                            <span style="font-size:.58rem;letter-spacing:.18em;text-transform:uppercase;
                                          padding:.3rem .85rem;
                                          border:1px solid rgba(139,90,43,.35);
                                          color:#6B4A1E;background:rgba(201,166,107,.08);">
                                {{ $tag }}
                            </span>
                        @endforeach
                    </div>

                </div>
                @endforeach

            </div>

            {{-- Bottom CTA --}}
            <div class="reveal" style="text-align:center;margin-top:4rem;">
                <a href="#contact" class="btn-primary">
                    <span>Plan Your Event</span>
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════
         CURATED BY SHRIDEVI PATIL
    ════════════════════════════════════════════════════════ --}}
    <section id="curator" style="background:#FDFBF8;padding:7rem 2rem;">
        <div id="curator-grid" style="max-width:1280px;margin:0 auto;
                    display:grid;grid-template-columns:1fr 1fr;gap:8rem;align-items:center;">

            {{-- Left — Image --}}
            <div class="reveal-left" style="position:relative;">

                {{-- Gold border frame offset --}}
                <div style="position:absolute;top:1.5rem;left:1.5rem;right:-1.5rem;bottom:-1.5rem;
                            border:1px solid rgba(201,166,107,.3);z-index:0;"></div>

                {{-- Photo --}}
                <div style="position:relative;z-index:1;overflow:hidden;">
                    <img src="https://www.simpleegood.com/images/Sridevi-owner.webp"
                         alt="Shridevi Patil — Founder, Saha"
                         style="width:100%;height:580px;object-fit:cover;object-position:top;display:block;">

                    {{-- Bottom overlay with name --}}
                    <div style="position:absolute;bottom:0;left:0;right:0;
                                padding:2rem 2rem 1.75rem;
                                background:linear-gradient(to top,rgba(26,18,8,.85) 0%,transparent 100%);">
                        <p class="font-serif"
                           style="font-size:1.5rem;color:#D6C6B8;margin-bottom:.2rem;">
                            Shridevi Patil
                        </p>
                        <p style="font-size:.6rem;letter-spacing:.35em;text-transform:uppercase;
                                   color:rgba(201,166,107,.8);">
                            Founder &amp; Curator, Saha
                        </p>
                    </div>
                </div>

                {{-- Gold accent dot --}}
                <div style="position:absolute;top:-1rem;right:-1rem;
                            width:3.5rem;height:3.5rem;
                            background:rgba(201,166,107,.12);border-radius:50%;z-index:2;"></div>
            </div>

            {{-- Right — Content --}}
            <div class="reveal-right">

                <div style="display:flex;align-items:center;gap:1rem;margin-bottom:2rem;">
                    <div style="width:48px;height:1px;
                                background:linear-gradient(90deg,transparent,#C9A66B);
                                flex-shrink:0;"></div>
                    <span style="font-size:.65rem;letter-spacing:.45em;
                                  text-transform:uppercase;color:#C9A66B;">
                        The Visionary Behind Saha
                    </span>
                </div>

                <h2 class="font-serif"
                    style="font-size:clamp(2.25rem,4vw,3.25rem);line-height:1.1;
                           color:#1a1208;margin-bottom:.75rem;">
                    Curated by<br><em>Shridevi Patil</em>
                </h2>

                <div style="width:56px;height:2px;
                            background:linear-gradient(90deg,#C9A66B,transparent);
                            margin-bottom:2.25rem;"></div>

                <p style="font-size:1rem;line-height:1.85;color:rgba(26,18,8,.6);
                           margin-bottom:1.75rem;">
                    A visionary leader with over 15 years of experience in luxury event management,
                    Shridevi has revolutionized the industry with her innovative approach and
                    meticulous attention to detail. Her passion for creating extraordinary experiences
                    has established SimpleeGood as a pioneer in the event management landscape.
                </p>

                <p style="font-size:.9375rem;line-height:1.85;color:rgba(26,18,8,.4);
                           margin-bottom:2.75rem;">
                    At Saha, her philosophy is simple yet profound — that every celebration deserves
                    to be as unique as the people at its centre. Under her curation, no two events
                    are ever alike, and every detail is a deliberate expression of elegance.
                </p>

                {{-- Credentials --}}
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;
                            margin-bottom:2.75rem;padding-top:2rem;
                            border-top:1px solid rgba(201,166,107,.18);">
                    @foreach([
                        ['value' => '15+',     'label' => 'Years of Experience'],
                        ['value' => '1,000+',  'label' => 'Events Curated'],
                        ['value' => 'Award',   'label' => 'Industry Recognition'],
                        ['value' => 'Pioneer', 'label' => 'Luxury Event Management'],
                    ] as $cred)
                        <div>
                            <div class="font-serif"
                                 style="font-size:1.75rem;color:#C9A66B;line-height:1;margin-bottom:.3rem;">
                                {{ $cred['value'] }}
                            </div>
                            <div style="font-size:.6rem;letter-spacing:.2em;text-transform:uppercase;
                                         color:rgba(26,18,8,.4);">
                                {{ $cred['label'] }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <a href="#contact" class="btn-primary">
                    <span>Get in Touch</span>
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>

            </div>

        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════
         GALLERY
    ════════════════════════════════════════════════════════ --}}
    <section id="gallery" style="background:#0d0d0d;padding:7rem 0;overflow:hidden;">

        {{-- Section Header --}}
        <div class="reveal" style="text-align:center;margin-bottom:4rem;padding:0 2rem;">
            <div style="display:flex;align-items:center;justify-content:center;gap:1rem;margin-bottom:1.5rem;">
                <div style="width:48px;height:1px;background:linear-gradient(90deg,transparent,#C9A66B);"></div>
                <span style="font-size:.65rem;letter-spacing:.45em;text-transform:uppercase;color:#C9A66B;">
                    The Space
                </span>
                <div style="width:48px;height:1px;background:linear-gradient(90deg,#C9A66B,transparent);"></div>
            </div>
            <h2 class="font-serif"
                style="font-size:clamp(2.5rem,4.5vw,3.75rem);line-height:1.1;color:#D6C6B8;">
                A Glimpse Into<br><em>Saha</em>
            </h2>
        </div>

        @php
            $galleryImages = [
                ['src' => asset('images/gallery-01-saha.jpg'), 'alt' => 'Saha Venue — Gallery 01'],
                ['src' => asset('images/gallery-02-saha.jpg'), 'alt' => 'Saha Venue — Gallery 02'],
                ['src' => asset('images/gallery-03-saha.jpg'), 'alt' => 'Saha Venue — Gallery 03'],
                ['src' => asset('images/gallery-04-saha.jpg'), 'alt' => 'Saha Venue — Gallery 04'],
                ['src' => asset('images/gallery-05-saha.jpg'), 'alt' => 'Saha Venue — Gallery 05'],
                ['src' => asset('images/gallery-06-saha.jpg'), 'alt' => 'Saha Venue — Gallery 06'],
            ];
        @endphp

        {{-- Carousel Wrapper --}}
        <div id="saha-gallery" style="position:relative;">

            {{-- Track --}}
            <div id="gallery-track"
                 style="display:flex;transition:transform .7s cubic-bezier(.16,1,.3,1);will-change:transform;">
                @foreach($galleryImages as $img)
                    <div style="flex:0 0 60%;max-width:60%;padding:0 .75rem;box-sizing:border-box;">
                        <div style="overflow:hidden;position:relative;">
                            <img src="{{ $img['src'] }}"
                                 alt="{{ $img['alt'] }}"
                                 loading="lazy"
                                 style="width:100%;height:520px;object-fit:cover;display:block;
                                        transition:transform .8s cubic-bezier(.16,1,.3,1);"
                                 onmouseover="this.style.transform='scale(1.04)'"
                                 onmouseout="this.style.transform='scale(1)'">
                            {{-- Gold bottom line on hover --}}
                            <div style="position:absolute;bottom:0;left:0;right:0;height:2px;
                                         background:linear-gradient(90deg,transparent,#C9A66B,transparent);
                                         opacity:0;transition:opacity .4s ease;"
                                 class="gallery-line"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Prev Arrow --}}
            <button id="gallery-prev"
                    onclick="galleryMove(-1)"
                    aria-label="Previous"
                    style="position:absolute;top:50%;left:2rem;transform:translateY(-50%);
                           width:3.25rem;height:3.25rem;z-index:10;cursor:pointer;
                           background:rgba(17,17,17,.8);border:1px solid rgba(201,166,107,.35);
                           display:flex;align-items:center;justify-content:center;
                           transition:border-color .3s,background .3s;"
                    onmouseover="this.style.borderColor='#C9A66B';this.style.background='rgba(201,166,107,.12)'"
                    onmouseout="this.style.borderColor='rgba(201,166,107,.35)';this.style.background='rgba(17,17,17,.8)'">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                     stroke="#C9A66B" stroke-width="1.5">
                    <path d="M19 12H5M12 5l-7 7 7 7"/>
                </svg>
            </button>

            {{-- Next Arrow --}}
            <button id="gallery-next"
                    onclick="galleryMove(1)"
                    aria-label="Next"
                    style="position:absolute;top:50%;right:2rem;transform:translateY(-50%);
                           width:3.25rem;height:3.25rem;z-index:10;cursor:pointer;
                           background:rgba(17,17,17,.8);border:1px solid rgba(201,166,107,.35);
                           display:flex;align-items:center;justify-content:center;
                           transition:border-color .3s,background .3s;"
                    onmouseover="this.style.borderColor='#C9A66B';this.style.background='rgba(201,166,107,.12)'"
                    onmouseout="this.style.borderColor='rgba(201,166,107,.35)';this.style.background='rgba(17,17,17,.8)'">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                     stroke="#C9A66B" stroke-width="1.5">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </button>

        </div>

        {{-- Dot Indicators --}}
        <div id="gallery-dots"
             style="display:flex;align-items:center;justify-content:center;
                    gap:.6rem;margin-top:2.5rem;">
            @foreach($galleryImages as $i => $img)
                <button onclick="galleryGoTo({{ $i }})"
                        data-dot="{{ $i }}"
                        aria-label="Slide {{ $i + 1 }}"
                        style="width:{{ $i === 0 ? '2rem' : '.5rem' }};height:2px;
                               background:{{ $i === 0 ? '#C9A66B' : 'rgba(201,166,107,.25)' }};
                               border:none;cursor:pointer;padding:0;
                               transition:width .4s cubic-bezier(.16,1,.3,1),background .3s;">
                </button>
            @endforeach
        </div>

        {{-- Counter --}}
        <p style="text-align:center;margin-top:1.25rem;
                   font-size:.6rem;letter-spacing:.3em;color:rgba(255,255,255,.2);">
            <span id="gallery-current">01</span>
            <span style="margin:0 .5rem;color:rgba(201,166,107,.25);">/</span>
            <span>0{{ count($galleryImages) }}</span>
        </p>

    </section>

    {{-- Gallery JS --}}
    @push('scripts')
    <script>
    (function () {
        const track   = document.getElementById('gallery-track');
        const dots    = document.querySelectorAll('[data-dot]');
        const counter = document.getElementById('gallery-current');
        const total   = {{ count($galleryImages) }};
        let   current = 0;
        let   timer;

        function getSlideWidth() {
            const slide = track.children[0];
            return slide ? slide.offsetWidth : 0;
        }

        function updateDots() {
            dots.forEach((d, i) => {
                d.style.width      = i === current ? '2rem'                    : '.5rem';
                d.style.background = i === current ? '#C9A66B' : 'rgba(201,166,107,.25)';
            });
            counter.textContent = String(current + 1).padStart(2, '0');
        }

        function goTo(index) {
            current = (index + total) % total;
            const offset = -(current * getSlideWidth());
            track.style.transform = `translateX(${offset}px)`;
            updateDots();
        }

        window.galleryMove = (dir) => { clearInterval(timer); goTo(current + dir); startAuto(); };
        window.galleryGoTo = (i)   => { clearInterval(timer); goTo(i);             startAuto(); };

        function startAuto() {
            timer = setInterval(() => goTo(current + 1), 5000);
        }

        // Pause on hover
        document.getElementById('saha-gallery').addEventListener('mouseenter', () => clearInterval(timer));
        document.getElementById('saha-gallery').addEventListener('mouseleave', startAuto);

        // Touch / swipe
        let startX = 0;
        track.addEventListener('touchstart', e => { startX = e.touches[0].clientX; }, { passive: true });
        track.addEventListener('touchend',   e => {
            const diff = startX - e.changedTouches[0].clientX;
            if (Math.abs(diff) > 40) { clearInterval(timer); goTo(current + (diff > 0 ? 1 : -1)); startAuto(); }
        });

        // Keyboard
        document.addEventListener('keydown', e => {
            if (e.key === 'ArrowLeft')  { clearInterval(timer); goTo(current - 1); startAuto(); }
            if (e.key === 'ArrowRight') { clearInterval(timer); goTo(current + 1); startAuto(); }
        });

        // Recalculate on resize
        window.addEventListener('resize', () => goTo(current));

        startAuto();
    })();
    </script>
    @endpush

    {{-- ═══════════════════════════════════════════════════════
         CONTACT & ENQUIRY
    ════════════════════════════════════════════════════════ --}}
    <section id="contact" style="background:#111111;padding:7rem 2rem;position:relative;overflow:hidden;">

        {{-- Background accent lines --}}
        <div style="position:absolute;top:0;right:18%;width:1px;height:100%;
                    background:linear-gradient(to bottom,transparent,rgba(201,166,107,.08),transparent);
                    pointer-events:none;"></div>
        <div style="position:absolute;top:0;left:18%;width:1px;height:100%;
                    background:linear-gradient(to bottom,transparent,rgba(201,166,107,.05),transparent);
                    pointer-events:none;"></div>

        <div style="max-width:1280px;margin:0 auto;">

            {{-- Section Header --}}
            <div class="reveal" style="text-align:center;margin-bottom:5rem;">
                <div style="display:flex;align-items:center;justify-content:center;gap:1rem;margin-bottom:1.5rem;">
                    <div style="width:48px;height:1px;background:linear-gradient(90deg,transparent,#C9A66B);"></div>
                    <span style="font-size:.65rem;letter-spacing:.45em;text-transform:uppercase;color:#C9A66B;">
                        Get In Touch
                    </span>
                    <div style="width:48px;height:1px;background:linear-gradient(90deg,#C9A66B,transparent);"></div>
                </div>
                <h2 class="font-serif"
                    style="font-size:clamp(2.5rem,4.5vw,3.75rem);line-height:1.1;
                           color:#D6C6B8;margin-bottom:1.25rem;">
                    Let's Begin<br><em>Your Story</em>
                </h2>
                <p style="font-size:1rem;color:rgba(255,255,255,.4);max-width:440px;
                          margin:0 auto;line-height:1.75;">
                    Reach out to discuss your vision and let us craft an experience worthy of the occasion.
                </p>
            </div>

            {{-- Two-column layout --}}
            <div id="contact-grid" style="display:grid;grid-template-columns:1fr 1.6fr;gap:6rem;align-items:start;">

                {{-- Left — Contact Details --}}
                <div class="reveal-left">

                    <h3 class="font-serif"
                        style="font-size:1.5rem;color:#D6C6B8;margin-bottom:2.5rem;">
                        Contact Details
                    </h3>

                    {{-- Phone --}}
                    <a href="tel:+919916285055"
                       style="display:flex;align-items:flex-start;gap:1.25rem;
                              margin-bottom:2.25rem;text-decoration:none;group:true;"
                       onmouseover="this.querySelector('.ci').style.borderColor='#C9A66B'"
                       onmouseout="this.querySelector('.ci').style.borderColor='rgba(201,166,107,.25)'">
                        <div class="ci" style="width:2.75rem;height:2.75rem;flex-shrink:0;
                                    border:1px solid rgba(201,166,107,.25);
                                    display:flex;align-items:center;justify-content:center;
                                    transition:border-color .3s ease;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                 stroke="#C9A66B" stroke-width="1.5">
                                <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81a19.79 19.79 0 01-3.07-8.67A2 2 0 012 1h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 8.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/>
                            </svg>
                        </div>
                        <div>
                            <p style="font-size:.6rem;letter-spacing:.3em;text-transform:uppercase;
                                       color:rgba(201,166,107,.6);margin-bottom:.35rem;">Phone</p>
                            <p style="font-size:1.1rem;color:#D6C6B8;letter-spacing:.05em;">+91 99162 85055</p>
                        </div>
                    </a>

                    {{-- Email --}}
                    <a href="mailto:shridevipatil.mg@gmail.com"
                       style="display:flex;align-items:flex-start;gap:1.25rem;
                              margin-bottom:3rem;text-decoration:none;"
                       onmouseover="this.querySelector('.ci').style.borderColor='#C9A66B'"
                       onmouseout="this.querySelector('.ci').style.borderColor='rgba(201,166,107,.25)'">
                        <div class="ci" style="width:2.75rem;height:2.75rem;flex-shrink:0;
                                    border:1px solid rgba(201,166,107,.25);
                                    display:flex;align-items:center;justify-content:center;
                                    transition:border-color .3s ease;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                 stroke="#C9A66B" stroke-width="1.5">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                        </div>
                        <div>
                            <p style="font-size:.6rem;letter-spacing:.3em;text-transform:uppercase;
                                       color:rgba(201,166,107,.6);margin-bottom:.35rem;">Email</p>
                            <p style="font-size:.975rem;color:#D6C6B8;letter-spacing:.03em;word-break:break-all;">
                                shridevipatil.mg@gmail.com
                            </p>
                        </div>
                    </a>

                    {{-- Gold divider --}}
                    <div style="width:100%;height:1px;
                                background:linear-gradient(90deg,rgba(201,166,107,.3),transparent);
                                margin-bottom:2.5rem;"></div>

                    {{-- Availability note --}}
                    <div style="display:flex;align-items:center;gap:.75rem;">
                        <div style="width:8px;height:8px;border-radius:50%;background:#C9A66B;
                                    animation:pulseGold 2s ease-in-out infinite;flex-shrink:0;"></div>
                        <p style="font-size:.75rem;color:rgba(255,255,255,.35);line-height:1.6;">
                            Available for consultations Monday – Saturday,<br>10 AM – 7 PM IST
                        </p>
                    </div>

                </div>

                {{-- Right — Enquiry Form --}}
                <div class="reveal-right">

                    {{-- Error flash (inline) --}}
                    @if(session('error'))
                    <div style="padding:1rem 1.25rem;background:rgba(220,50,50,.08);
                                border:1px solid rgba(220,50,50,.3);margin-bottom:.5rem;">
                        <p style="margin:0;font-size:.85rem;color:#ff6b6b;">{{ session('error') }}</p>
                    </div>
                    @endif

                    <form action="{{ route('enquiry.send') }}" method="POST"
                          style="display:flex;flex-direction:column;gap:1.25rem;">
                        @csrf

                        {{-- Name + Event Type row --}}
                        <div class="form-row" style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">
                            <div>
                                <label style="display:block;font-size:.6rem;letter-spacing:.3em;
                                              text-transform:uppercase;color:rgba(201,166,107,.7);
                                              margin-bottom:.6rem;">Your Name</label>
                                <input type="text" name="name" placeholder="Full name" required
                                       style="width:100%;background:rgba(255,255,255,.04);
                                              border:1px solid rgba(201,166,107,.2);
                                              color:#fff;font-size:.9rem;padding:.875rem 1.1rem;
                                              outline:none;transition:border-color .3s ease;
                                              font-family:'Inter',sans-serif;"
                                       onfocus="this.style.borderColor='rgba(201,166,107,.6)'"
                                       onblur="this.style.borderColor='rgba(201,166,107,.2)'">
                            </div>
                            <div>
                                <label style="display:block;font-size:.6rem;letter-spacing:.3em;
                                              text-transform:uppercase;color:rgba(201,166,107,.7);
                                              margin-bottom:.6rem;">Event Type</label>
                                <select name="event_type" required
                                        style="width:100%;background:#1a1208;
                                               border:1px solid rgba(201,166,107,.2);
                                               color:rgba(255,255,255,.7);font-size:.9rem;
                                               padding:.875rem 1.1rem;outline:none;
                                               transition:border-color .3s ease;
                                               font-family:'Inter',sans-serif;cursor:pointer;"
                                        onfocus="this.style.borderColor='rgba(201,166,107,.6)'"
                                        onblur="this.style.borderColor='rgba(201,166,107,.2)'">
                                    <option value="" disabled selected>Select event type</option>
                                    <option>Wedding</option>
                                    <option>Corporate Event</option>
                                    <option>Private Celebration</option>
                                    <option>Cultural Gathering</option>
                                    <option>Luxury Dining Experience</option>
                                    <option>Other</option>
                                </select>
                            </div>
                        </div>

                        {{-- Email + Phone row --}}
                        <div class="form-row" style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">
                            <div>
                                <label style="display:block;font-size:.6rem;letter-spacing:.3em;
                                              text-transform:uppercase;color:rgba(201,166,107,.7);
                                              margin-bottom:.6rem;">Email Address</label>
                                <input type="email" name="email" placeholder="your@email.com" required
                                       style="width:100%;background:rgba(255,255,255,.04);
                                              border:1px solid rgba(201,166,107,.2);
                                              color:#fff;font-size:.9rem;padding:.875rem 1.1rem;
                                              outline:none;transition:border-color .3s ease;
                                              font-family:'Inter',sans-serif;"
                                       onfocus="this.style.borderColor='rgba(201,166,107,.6)'"
                                       onblur="this.style.borderColor='rgba(201,166,107,.2)'">
                            </div>
                            <div>
                                <label style="display:block;font-size:.6rem;letter-spacing:.3em;
                                              text-transform:uppercase;color:rgba(201,166,107,.7);
                                              margin-bottom:.6rem;">Phone Number</label>
                                <input type="tel" name="phone" placeholder="+91 00000 00000"
                                       style="width:100%;background:rgba(255,255,255,.04);
                                              border:1px solid rgba(201,166,107,.2);
                                              color:#fff;font-size:.9rem;padding:.875rem 1.1rem;
                                              outline:none;transition:border-color .3s ease;
                                              font-family:'Inter',sans-serif;"
                                       onfocus="this.style.borderColor='rgba(201,166,107,.6)'"
                                       onblur="this.style.borderColor='rgba(201,166,107,.2)'">
                            </div>
                        </div>

                        {{-- Preferred Date --}}
                        <div>
                            <label style="display:block;font-size:.6rem;letter-spacing:.3em;
                                          text-transform:uppercase;color:rgba(201,166,107,.7);
                                          margin-bottom:.6rem;">Preferred Event Date</label>
                            <input type="date" name="event_date"
                                   style="width:100%;background:rgba(255,255,255,.04);
                                          border:1px solid rgba(201,166,107,.2);
                                          color:rgba(255,255,255,.6);font-size:.9rem;
                                          padding:.875rem 1.1rem;outline:none;
                                          transition:border-color .3s ease;
                                          font-family:'Inter',sans-serif;"
                                   onfocus="this.style.borderColor='rgba(201,166,107,.6)'"
                                   onblur="this.style.borderColor='rgba(201,166,107,.2)'">
                        </div>

                        {{-- Message --}}
                        <div>
                            <label style="display:block;font-size:.6rem;letter-spacing:.3em;
                                          text-transform:uppercase;color:rgba(201,166,107,.7);
                                          margin-bottom:.6rem;">Tell Us About Your Vision</label>
                            <textarea name="message" rows="5"
                                      placeholder="Describe your event, guest count, any special requirements..."
                                      style="width:100%;background:rgba(255,255,255,.04);
                                             border:1px solid rgba(201,166,107,.2);
                                             color:#fff;font-size:.9rem;padding:.875rem 1.1rem;
                                             outline:none;transition:border-color .3s ease;
                                             resize:vertical;font-family:'Inter',sans-serif;
                                             line-height:1.7;"
                                      onfocus="this.style.borderColor='rgba(201,166,107,.6)'"
                                      onblur="this.style.borderColor='rgba(201,166,107,.2)'"></textarea>
                        </div>

                        {{-- Submit --}}
                        <div style="display:flex;align-items:center;justify-content:space-between;
                                    flex-wrap:wrap;gap:1rem;padding-top:.5rem;">
                            <p style="font-size:.7rem;color:rgba(255,255,255,.25);max-width:280px;line-height:1.6;">
                                We typically respond within 24 hours and will reach out to schedule a personal consultation.
                            </p>
                            <button type="submit" class="btn-primary">
                                <span>Send Enquiry</span>
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor" stroke-width="2">
                                    <path d="M5 12h14M12 5l7 7-7 7"/>
                                </svg>
                            </button>
                        </div>

                    </form>

                </div>

            </div>

        </div>
    </section>

</main>

@if(session('success'))
{{-- ── Enquiry Success Modal ── --}}
<div id="enquiry-modal"
     style="position:fixed;inset:0;z-index:99999;
            display:flex;align-items:center;justify-content:center;
            padding:1.5rem;
            background:rgba(10,10,10,0.85);
            backdrop-filter:blur(12px);
            opacity:0;transition:opacity .45s ease;">

    <div style="position:relative;max-width:520px;width:100%;
                background:#111111;
                border:1px solid rgba(201,166,107,.25);
                padding:3.5rem 3rem;text-align:center;
                transform:translateY(24px);transition:transform .5s cubic-bezier(.16,1,.3,1);"
         id="enquiry-modal-box">

        {{-- Gold top line --}}
        <div style="position:absolute;top:0;left:10%;right:10%;height:1px;
                    background:linear-gradient(90deg,transparent,#C9A66B,transparent);"></div>

        {{-- Animated checkmark --}}
        <div style="width:5rem;height:5rem;border-radius:50%;
                    background:rgba(201,166,107,.08);border:1px solid rgba(201,166,107,.3);
                    display:flex;align-items:center;justify-content:center;
                    margin:0 auto 2rem;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none"
                 stroke="#C9A66B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
        </div>

        {{-- Eyebrow --}}
        <p style="font-size:.6rem;letter-spacing:.45em;text-transform:uppercase;
                  color:#C9A66B;margin-bottom:1rem;">Enquiry Received</p>

        {{-- Headline --}}
        <h2 class="font-serif"
            style="font-size:clamp(1.75rem,4vw,2.5rem);color:#D6C6B8;
                   font-weight:400;line-height:1.2;margin-bottom:1.25rem;">
            Thank You,<br><em>We'll Be In Touch</em>
        </h2>

        {{-- Assurance message --}}
        <p style="font-size:.9rem;color:rgba(255,255,255,.45);line-height:1.8;
                  max-width:360px;margin:0 auto 2rem;">
            Your enquiry has been received by our team. We personally review every request
            and will reach out within <strong style="color:rgba(201,166,107,.8);">24 hours</strong>
            to discuss your vision and begin crafting your experience.
        </p>

        {{-- Divider --}}
        <div style="width:48px;height:1px;background:rgba(201,166,107,.3);margin:0 auto 2rem;"></div>

        {{-- Contact nudge --}}
        <p style="font-size:.75rem;color:rgba(255,255,255,.25);margin-bottom:2rem;line-height:1.7;">
            Need immediate assistance? Call us at
            <a href="tel:+919916285055"
               style="color:rgba(201,166,107,.6);text-decoration:none;">+91 99162 85055</a>
        </p>

        {{-- Close button --}}
        <button onclick="closeEnquiryModal()"
                class="btn-primary"
                style="margin:0 auto;">
            <span>Close</span>
        </button>

        {{-- Corner X --}}
        <button onclick="closeEnquiryModal()"
                aria-label="Close"
                style="position:absolute;top:1.25rem;right:1.25rem;
                       background:none;border:none;cursor:pointer;
                       color:rgba(201,166,107,.4);transition:color .25s;"
                onmouseover="this.style.color='#C9A66B'"
                onmouseout="this.style.color='rgba(201,166,107,.4)'">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.5">
                <path d="M18 6L6 18M6 6l12 12"/>
            </svg>
        </button>

        {{-- Gold bottom line --}}
        <div style="position:absolute;bottom:0;left:10%;right:10%;height:1px;
                    background:linear-gradient(90deg,transparent,rgba(201,166,107,.15),transparent);"></div>
    </div>
</div>

@push('scripts')
<script>
(function () {
    const modal   = document.getElementById('enquiry-modal');
    const modalBox = document.getElementById('enquiry-modal-box');

    // Animate in on load
    requestAnimationFrame(() => {
        modal.style.opacity = '1';
        modalBox.style.transform = 'translateY(0)';
    });

    // Scroll to contact section in background
    const contact = document.getElementById('contact');
    if (contact) contact.scrollIntoView({ behavior: 'instant', block: 'start' });

    // Close on backdrop click
    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeEnquiryModal();
    });

    // Close on Escape
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeEnquiryModal();
    });
})();

function closeEnquiryModal() {
    const modal    = document.getElementById('enquiry-modal');
    const modalBox = document.getElementById('enquiry-modal-box');
    modal.style.opacity       = '0';
    modalBox.style.transform  = 'translateY(24px)';
    setTimeout(() => modal.remove(), 450);
}
</script>
@endpush
@endif

@include('partials.footer')
