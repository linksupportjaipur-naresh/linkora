{{--
    Animated 3D side scene for the log-in and sign-up pages (decorative only, hidden from screen readers by the layout).
    Pure HTML + CSS 3D (no image files): it stays sharp at any size, weighs a few KB and only animates
    transform/opacity, so it runs on the GPU. Styles: assets/css/auth-3d.css · pointer tilt: assets/js/auth-3d.js

    @include('auth.partials.scene-3d', ['variant' => 'login'])     phone + live analytics, text bottom-left
    @include('auth.partials.scene-3d', ['variant' => 'register'])  claim-your-link bar + theme carousel, text on top
--}}
@php
    $variant = $variant ?? 'login';
    $socials = [
        ['fa-brands fa-instagram', '#E1306C'], ['fa-brands fa-youtube', '#FF0033'], ['fa-brands fa-whatsapp', '#25D366'],
        ['fa-brands fa-spotify', '#1DB954'], ['fa-brands fa-x-twitter', '#111111'], ['fa-solid fa-indian-rupee-sign', '#2BB673'],
    ];
@endphp
<div class="a3 a3-{{ $variant }}" data-a3>
    <div class="a3-light"><i></i><i></i><i></i></div>
    <div class="a3-stars"></div>
    <div class="a3-floor"><i></i></div>

    <div class="a3-world" data-a3-world>

        {{-- Spinning 3D cube with a social icon on every face --}}
        <div class="a3-cube-wrap">
            <div class="a3-cube">
                @foreach ($socials as $i => [$icon, $color])
                    <span class="a3-face a3-face-{{ $i }}" style="--c: {{ $color }}"><i class="{{ $icon }}"></i></span>
                @endforeach
            </div>
        </div>

        {{-- Glossy spheres --}}
        <span class="a3-sphere a3-sphere-1"></span>
        <span class="a3-sphere a3-sphere-2"></span>
        <span class="a3-sphere a3-sphere-3"></span>

        @if ($variant === 'login')
            {{-- Orbit ring with a moon travelling around the phone --}}
            <div class="a3-orbit"><div class="a3-orbit-spin"><b></b></div></div>

            {{-- Analytics card floating behind the phone --}}
            <div class="a3-card a3-stats">
                <div class="a3-stats-top"><span>Taps this week</span><em>+18%</em></div>
                <strong>3,482</strong>
                <div class="a3-bars">@foreach ([38, 56, 44, 72, 60, 88, 100] as $i => $h)<i style="--h: {{ $h }}%; --i: {{ $i }}"></i>@endforeach</div>
            </div>

            {{-- 3D phone: a front screen plus a side slab for thickness --}}
            <div class="a3-phone">
                <div class="a3-phone-side"></div>
                <div class="a3-phone-front">
                    <div class="a3-ph-head"></div>
                    <div class="a3-ph-avatar">AS</div>
                    <div class="a3-ph-name">Aanya Sharma</div>
                    <div class="a3-ph-bio">Designer &amp; creator · Jaipur</div>
                    <div class="a3-ph-links">
                        <span class="hot"><i class="fa-solid fa-play"></i>Watch my latest video</span>
                        <span><i class="fa-solid fa-bag-shopping"></i>Shop my presets</span>
                        <span><i class="fa-regular fa-calendar"></i>Book a 1:1 call</span>
                        <span><i class="fa-brands fa-whatsapp"></i>Chat on WhatsApp</span>
                    </div>
                </div>
            </div>

            {{-- "Tap" notifications sliding towards the phone --}}
            <div class="a3-chip a3-chip-1"><i class="fa-brands fa-instagram" style="--c:#E1306C"></i><span><b>+1 tap</b> from Instagram</span></div>
            <div class="a3-chip a3-chip-2"><i class="fa-solid fa-indian-rupee-sign" style="--c:#2BB673"></i><span><b>₹499</b> received</span></div>
        @else
            {{-- Claim bar: usernames type themselves in, then turn "available" --}}
            <div class="a3-claim">
                <span class="a3-claim-domain"><i class="fa-solid fa-link"></i>{{ config('linkora.domain') }}/</span>
                <span class="a3-claim-names" aria-hidden="true"><b>aanya</b><b>rahul.creates</b><b>yourname</b></span>
                <span class="a3-claim-ok"><i class="fa-solid fa-circle-check"></i>Available</span>
            </div>

            {{-- 3D carousel of themed pages --}}
            <div class="a3-carousel-wrap">
                <div class="a3-carousel">
                    @foreach ([
                        ['Aanya', 'linear-gradient(160deg,#8B6CF0,#5B3BC4)', '#fff', 'rgba(255,255,255,.22)'],
                        ['Rahul', 'linear-gradient(160deg,#FF9A8B,#FF6A88)', '#fff', 'rgba(255,255,255,.25)'],
                        ['Meera', 'linear-gradient(160deg,#5EE7DF,#2BB6A3)', '#063B36', 'rgba(255,255,255,.4)'],
                        ['Kabir', 'linear-gradient(160deg,#2A2346,#0C0A18)', '#fff', 'rgba(255,255,255,.12)'],
                    ] as $i => [$name, $bg, $fg, $pill])
                        <div class="a3-theme" style="--i: {{ $i }}; --bg: {{ $bg }}; --fg: {{ $fg }}; --pill: {{ $pill }}">
                            <span class="a3-theme-av">{{ $name[0] }}</span>
                            <span class="a3-theme-name">{{ $name }}</span>
                            <span class="a3-theme-pill"></span><span class="a3-theme-pill"></span><span class="a3-theme-pill"></span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="a3-chip a3-chip-1"><i class="fa-solid fa-heart" style="--c:#FF4D8D"></i><span><b>No card</b> needed</span></div>
            <div class="a3-chip a3-chip-2"><i class="fa-solid fa-circle-check" style="--c:#7955E8"></i><span>Ready in <b>2 min</b></span></div>
        @endif
    </div>
</div>
