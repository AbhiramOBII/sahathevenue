{{-- ═══════════════════════════════════════════════════════════
     SAHA — Footer Partial
     Include with: @include('partials.footer')
═══════════════════════════════════════════════════════════ --}}

<footer style="border-top:1px solid rgba(201,166,107,0.1);background:#111111;">

    {{-- ── Main Footer Body ── --}}
    <div class="max-w-screen-xl mx-auto px-8 lg:px-16 pt-20 pb-8">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-10 gap-12 mb-16">

            {{-- ── Brand Column ── --}}
            <div class="lg:col-span-4" style="padding-right:1rem;">
                <a href="{{ url('/') }}"
                   style="display:inline-block;margin-bottom:1.5rem;text-decoration:none;
                          transition:opacity .3s;"
                   onmouseover="this.style.opacity='.75'"
                   onmouseout="this.style.opacity='1'">
                    <img src="{{ asset('images/saha-logo.png') }}"
                         alt="SAHA"
                         style="height:90px;width:auto;display:block;object-fit:contain;">
                </a>
                <p style="font-size:0.875rem;color:rgba(255,255,255,0.28);line-height:1.8;max-width:270px;">
                    A premier luxury event venue where vision meets legacy,
                    and every gathering becomes a masterpiece.
                </p>

                {{-- Social Icons --}}
                @php
                    $socials = [
                        [
                            'label' => 'Instagram',
                            'href'  => '#',
                            'path'  => '<rect x="2" y="2" width="20" height="20" rx="5"/>
                                        <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/>
                                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>',
                        ],
                        [
                            'label' => 'Facebook',
                            'href'  => '#',
                            'path'  => '<path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>',
                        ],
                        [
                            'label' => 'LinkedIn',
                            'href'  => '#',
                            'path'  => '<path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6z"/>
                                        <rect x="2" y="9" width="4" height="12"/>
                                        <circle cx="4" cy="4" r="2"/>',
                        ],
                        [
                            'label' => 'YouTube',
                            'href'  => '#',
                            'path'  => '<path d="M22.54 6.42a2.78 2.78 0 00-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 00-1.95 1.96A29 29 0 001 12a29 29 0 00.46 5.58A2.78 2.78 0 003.41 19.6C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 001.95-1.95A29 29 0 0023 12a29 29 0 00-.46-5.58z"/>
                                        <polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02"/>',
                        ],
                    ];
                @endphp

                <div style="display:flex;align-items:center;gap:0.65rem;margin-top:2rem;">
                    @foreach($socials as $social)
                        <a href="{{ $social['href'] }}"
                           aria-label="{{ $social['label'] }}"
                           style="width:2.25rem;height:2.25rem;
                                  border:1px solid rgba(201,166,107,0.18);
                                  display:flex;align-items:center;justify-content:center;
                                  text-decoration:none;transition:border-color 0.3s,background 0.3s;"
                           onmouseover="this.style.borderColor='#C9A66B';this.style.background='rgba(201,166,107,0.08)'"
                           onmouseout="this.style.borderColor='rgba(201,166,107,0.18)';this.style.background='transparent'">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                 stroke="rgba(201,166,107,0.55)" stroke-width="1.5">
                                {!! $social['path'] !!}
                            </svg>
                        </a>
                    @endforeach
                </div>
            </div>


            {{-- ── Experiences Column ── --}}
            <div class="lg:col-span-3" style="padding-left:.5rem;">
                <h4 style="font-size:0.6rem;letter-spacing:0.4em;text-transform:uppercase;
                            color:#C9A66B;margin-bottom:1.5rem;">
                    Experiences
                </h4>
                <nav style="display:flex;flex-direction:column;gap:0.8rem;">
                    @foreach([
                        'Weddings',
                        'Corporate Events',
                        'Private Celebrations',
                        'Cultural Gatherings',
                        'Exclusive Experiences',
                        'Gala Dinners',
                    ] as $exp)
                        <a href="/#experiences"
                           style="font-size:0.875rem;color:rgba(255,255,255,0.35);
                                  text-decoration:none;transition:color 0.25s;"
                           onmouseover="this.style.color='#D6C6B8'"
                           onmouseout="this.style.color='rgba(255,255,255,0.35)'">
                            {{ $exp }}
                        </a>
                    @endforeach
                </nav>
            </div>

            {{-- ── Contact Column ── --}}
            <div class="lg:col-span-3" style="padding-left:.5rem;">
                <h4 style="font-size:0.6rem;letter-spacing:0.4em;text-transform:uppercase;
                            color:#C9A66B;margin-bottom:1.5rem;">
                    Get In Touch
                </h4>

                <div style="display:flex;flex-direction:column;gap:1.5rem;">

                    {{-- Phone --}}
                    <div style="display:flex;align-items:flex-start;gap:0.75rem;">
                        <div style="width:2rem;height:2rem;border:1px solid rgba(201,166,107,0.2);
                                    display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:0.1rem;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                 stroke="#C9A66B" stroke-width="1.5">
                                <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.7 10.8 19.79 19.79 0 01.67 2.22 2 2 0 012.64 0h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 7.6a16 16 0 006.29 6.29l.98-.98a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/>
                            </svg>
                        </div>
                        <div>
                            <p style="font-size:0.65rem;color:rgba(255,255,255,0.25);margin-bottom:0.2rem;letter-spacing:0.1em;text-transform:uppercase;">Phone</p>
                            <a href="tel:+919916285055"
                               style="font-size:0.875rem;color:rgba(255,255,255,0.5);text-decoration:none;transition:color 0.25s;"
                               onmouseover="this.style.color='#C9A66B'"
                               onmouseout="this.style.color='rgba(255,255,255,0.5)'">
                                +91 99162 85055
                            </a>
                        </div>
                    </div>

                    {{-- Email --}}
                    <div style="display:flex;align-items:flex-start;gap:0.75rem;">
                        <div style="width:2rem;height:2rem;border:1px solid rgba(201,166,107,0.2);
                                    display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:0.1rem;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                 stroke="#C9A66B" stroke-width="1.5">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                <polyline points="22,6 12,13 2,6"/>
                            </svg>
                        </div>
                        <div>
                            <p style="font-size:0.65rem;color:rgba(255,255,255,0.25);margin-bottom:0.2rem;letter-spacing:0.1em;text-transform:uppercase;">Email</p>
                            <a href="mailto:shridevipatil.mg@gmail.com"
                               style="font-size:0.875rem;color:rgba(255,255,255,0.5);text-decoration:none;transition:color 0.25s;word-break:break-all;"
                               onmouseover="this.style.color='#C9A66B'"
                               onmouseout="this.style.color='rgba(255,255,255,0.5)'">
                                shridevipatil.mg@gmail.com
                            </a>
                        </div>
                    </div>

                    {{-- Address --}}
                    <div style="display:flex;align-items:flex-start;gap:0.75rem;">
                        <div style="width:2rem;height:2rem;border:1px solid rgba(201,166,107,0.2);
                                    display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:0.1rem;">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                 stroke="#C9A66B" stroke-width="1.5">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                        </div>
                        <div>
                            <p style="font-size:0.65rem;color:rgba(255,255,255,0.25);margin-bottom:0.2rem;letter-spacing:0.1em;text-transform:uppercase;">Address</p>
                            <p style="font-size:0.875rem;color:rgba(255,255,255,0.5);line-height:1.65;">
                                4th floor, Trinity Circle, Trinity Pothraj,<br>
                                #154, Old Madras Rd,<br>
                                Bengaluru, Karnataka 560008
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- ── Gold Divider ── --}}
        <div style="width:100%;height:1px;
                    background:linear-gradient(90deg,transparent,rgba(201,166,107,0.2),transparent);
                    margin-bottom:2rem;"></div>

        {{-- ── Footer Bottom Bar ── --}}
        <div style="display:flex;flex-direction:column;gap:1rem;align-items:center;justify-content:space-between;"
             class="sm:flex-row">

            <div style="text-align:center;">
                <p style="font-size:0.7rem;color:rgba(255,255,255,0.2);margin-bottom:.4rem;">
                    © 2026 SAHA. All rights reserved.
                </p>
                <p style="font-size:0.65rem;color:rgba(255,255,255,0.15);">
                    Powered with love by
                    <a href="https://www.obiikriationz.com" target="_blank" rel="noopener"
                       style="color:rgba(201,166,107,0.5);text-decoration:none;transition:color .25s;"
                       onmouseover="this.style.color='#C9A66B'"
                       onmouseout="this.style.color='rgba(201,166,107,0.5)'">Obii Kriationz Web LLP</a>
                </p>
            </div>

            <div style="display:flex;align-items:center;gap:1.5rem;">
                <a href="#"
                   style="font-size:0.7rem;color:rgba(255,255,255,0.2);text-decoration:none;transition:color 0.25s;"
                   onmouseover="this.style.color='#C9A66B'"
                   onmouseout="this.style.color='rgba(255,255,255,0.2)'">
                    Privacy Policy
                </a>
                <span style="width:1px;height:12px;background:rgba(201,166,107,0.15);"></span>
                <a href="#"
                   style="font-size:0.7rem;color:rgba(255,255,255,0.2);text-decoration:none;transition:color 0.25s;"
                   onmouseover="this.style.color='#C9A66B'"
                   onmouseout="this.style.color='rgba(255,255,255,0.2)'">
                    Terms of Service
                </a>
                <span style="width:1px;height:12px;background:rgba(201,166,107,0.15);"></span>
                <a href="#"
                   style="font-size:0.7rem;color:rgba(255,255,255,0.2);text-decoration:none;transition:color 0.25s;"
                   onmouseover="this.style.color='#C9A66B'"
                   onmouseout="this.style.color='rgba(255,255,255,0.2)'">
                    Cookie Policy
                </a>
            </div>

        </div>

    </div>
</footer>

{{-- ── WhatsApp Floater ── --}}
<style>
    @keyframes waPulse {
        0%,100% { box-shadow: 0 0 0 0 rgba(37,211,102,.4); }
        50%      { box-shadow: 0 0 0 14px rgba(37,211,102,0); }
    }
    #wa-floater { animation: waPulse 2.5s ease-in-out infinite; }
    #wa-floater:hover { transform:scale(1.12) !important; box-shadow:0 8px 32px rgba(37,211,102,.45) !important; }
    #wa-tooltip { opacity:0; transform:translateX(8px); transition:opacity .25s,transform .25s; pointer-events:none; }
    #wa-floater:hover #wa-tooltip { opacity:1; transform:translateX(0); }
</style>

<a id="wa-floater"
   href="https://wa.me/919916285055?text=Hi%2C%20I%20would%20like%20to%20know%20more%20about%20your%20services."
   target="_blank"
   rel="noopener"
   aria-label="Chat on WhatsApp"
   style="position:fixed;bottom:2rem;right:2rem;z-index:9999;
          width:3.5rem;height:3.5rem;border-radius:50%;
          background:#25D366;
          display:flex;align-items:center;justify-content:center;
          text-decoration:none;
          transition:transform .3s cubic-bezier(.16,1,.3,1),box-shadow .3s ease;
          box-shadow:0 4px 20px rgba(37,211,102,.35);">

    {{-- WhatsApp SVG icon --}}
    <svg width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path fill="#fff"
              d="M16.002 3C9.374 3 4 8.373 4 15.001c0 2.125.556 4.118 1.528 5.849L4 29l8.393-1.508A11.94 11.94 0 0016.002 28C22.628 28 28 22.627 28 16S22.628 3 16.002 3zm5.98 17.094c-.247.694-1.458 1.338-2.003 1.387-.51.046-1.003.243-3.38-.705-2.847-1.132-4.68-4.065-4.82-4.252-.14-.188-1.15-1.527-1.15-2.913 0-1.386.726-2.066.984-2.345.258-.28.563-.35.75-.35.188 0 .376.002.54.01.173.008.406-.066.635.483.247.58.838 2.012.912 2.16.073.148.121.32.024.51-.097.188-.146.304-.29.468-.146.164-.306.367-.437.494-.146.14-.298.292-.128.574.17.28.754 1.242 1.618 2.01 1.11.99 2.046 1.296 2.327 1.443.282.146.446.123.61-.073.164-.197.703-.82.89-1.1.186-.28.374-.234.632-.14.258.093 1.638.773 1.92.913.28.14.467.21.535.327.068.117.068.674-.178 1.369z"/>
    </svg>

    {{-- Tooltip --}}
    <span id="wa-tooltip"
          style="position:absolute;right:calc(100% + .75rem);
                 background:rgba(17,17,17,.92);backdrop-filter:blur(8px);
                 color:#fff;font-size:.65rem;letter-spacing:.08em;
                 white-space:nowrap;padding:.45rem .9rem;border-radius:2px;
                 border:1px solid rgba(37,211,102,.25);">
        Chat on WhatsApp
    </span>
</a>

<!-- Scroll Reveal + Smooth Scroll -->
<script>
(function () {
    // Scroll reveal
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

    document.querySelectorAll('.reveal, .reveal-left, .reveal-right')
            .forEach(el => observer.observe(el));

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            const target = document.querySelector(a.getAttribute('href'));
            if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
        });
    });
})();
</script>

@stack('scripts')

</body>
</html>
