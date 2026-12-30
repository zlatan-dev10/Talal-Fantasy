<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TALAL Fantasy — Hand-Drawn Anime Print-on-Demand')</title>
<!-- Website Favicon -->
<link rel="icon" type="image/png" href="/images/favicon.png?v=5">
<link rel="shortcut icon" type="image/png" href="/images/favicon.png?v=5">
<link rel="apple-touch-icon" href="/images/favicon.png?v=5">
    <!-- Google Fonts: Bangers, Nunito, JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bangers&family=JetBrains+Mono:wght@500;700;800&family=Nunito:wght@500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: '#111111',
                        paper: '#FFFDF7',
                        teal: '#27B5B0',
                        crimson: '#E53E2E',
                        softgray: '#E5E5E5',
                        warnyellow: '#FFD166',
                    },
                    fontFamily: {
                        display: ['"Bangers"', 'cursive'],
                        sans: ['"Nunito"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    boxShadow: {
                        comic: '5px 5px 0px 0px #111111',
                        'comic-sm': '3px 3px 0px 0px #111111',
                        'comic-lg': '7px 7px 0px 0px #111111',
                    },
                },
            },
        };
    </script>

    <style>
        html {
            scroll-behavior: smooth;
        }
        body {
            background-color: #FFFDF7;
            color: #111111;
            font-family: 'Nunito', system-ui, sans-serif;
            overflow-x: hidden;
        }
        .font-display {
            letter-spacing: 0.04em;
        }
        .halftone-bg {
            background-image: radial-gradient(#111111 1.15px, transparent 1.15px);
            background-size: 14px 14px;
            background-color: #FFFDF7;
        }
        .halftone-soft {
            background-image: radial-gradient(rgba(17, 17, 17, 0.12) 1.25px, transparent 1.25px);
            background-size: 14px 14px;
        }
        .halftone-teal {
            background-color: #27B5B0;
            background-image: radial-gradient(rgba(17, 17, 17, 0.18) 1.2px, transparent 1.2px);
            background-size: 12px 12px;
        }
        .halftone-yellow {
            background-color: #FFD166;
            background-image: radial-gradient(rgba(17, 17, 17, 0.15) 1.2px, transparent 1.2px);
            background-size: 14px 14px;
        }
        .comic-stroke {
            border: 3px solid #111111;
        }
        .comic-btn {
            border: 2.5px solid #111111;
            box-shadow: 4px 4px 0px 0px #111111;
            transition: transform 140ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 140ms cubic-bezier(0.22, 1, 0.36, 1), background-color 140ms ease;
        }
        .comic-btn:hover {
            transform: translate(2px, 2px);
            box-shadow: 2px 2px 0px 0px #111111;
        }
        .comic-btn:active {
            transform: translate(4px, 4px);
            box-shadow: 0px 0px 0px 0px #111111;
        }
        /* Hand-drawn anime/comic animations */
        @keyframes comic-float {
            0%, 100% { transform: translateY(0px) rotate(1deg); }
            50% { transform: translateY(-7px) rotate(1.8deg); }
        }
        @keyframes comic-float-alt {
            0%, 100% { transform: translateY(0px) rotate(-3deg); }
            50% { transform: translateY(-5px) rotate(-1deg); }
        }
        @keyframes comic-pop {
            0% { opacity: 0; transform: scale(0.9) translateY(10px); }
            70% { opacity: 1; transform: scale(1.03) translateY(-2px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        @keyframes comic-slide-up {
            0% { opacity: 0; transform: translateY(18px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @keyframes comic-wiggle {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-2.5deg); }
            75% { transform: rotate(2.5deg); }
        }
        @keyframes comic-pulse-badge {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.08); }
        }
        @keyframes marquee-scroll {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .anim-float { animation: comic-float 4.2s ease-in-out infinite; }
        .anim-float-alt { animation: comic-float-alt 3.4s ease-in-out infinite; }
        .anim-pop { animation: comic-pop 0.45s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .anim-slide-up { animation: comic-slide-up 0.5s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .anim-delay-1 { animation-delay: 80ms; }
        .anim-delay-2 { animation-delay: 160ms; }
        .anim-delay-3 { animation-delay: 240ms; }
        .hover-wiggle:hover { animation: comic-wiggle 0.35s ease-in-out; }
        .anim-badge-pulse { animation: comic-pulse-badge 2.2s ease-in-out infinite; }
        .marquee-track {
            display: inline-flex;
            width: max-content;
            animation: marquee-scroll 26s linear infinite;
        }
        .marquee-track:hover {
            animation-play-state: paused;
        }
        .reveal {
            opacity: 0;
            transform: translateY(20px) scale(0.98);
            transition: opacity 0.45s cubic-bezier(0.22, 1, 0.36, 1), transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        @media (prefers-reduced-motion: reduce) {
            .anim-float, .anim-float-alt, .anim-pop, .anim-slide-up, .anim-badge-pulse, .marquee-track {
                animation: none !important;
            }
            .reveal { opacity: 1 !important; transform: none !important; }
        }
        .speech-tail::after {
            content: '';
            position: absolute;
            bottom: -14px;
            left: 32px;
            width: 0;
            height: 0;
            border-left: 14px solid transparent;
            border-right: 6px solid transparent;
            border-top: 16px solid #111111;
        }
        .speech-tail::before {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 35px;
            width: 0;
            height: 0;
            border-left: 10px solid transparent;
            border-right: 4px solid transparent;
            border-top: 12px solid #FFD166;
            z-index: 1;
        }
        .speech-tail-white::before {
            border-top-color: #FFFDF7;
        }
        .placeholder-pattern {
            background-color: #FFFDF7;
            background-image: radial-gradient(rgba(17, 17, 17, 0.13) 1.2px, transparent 1.2px);
            background-size: 13px 13px;
        }
    </style>

    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-[#FFFDF7] text-[#111111]">
    @php
        $cartCount = collect(session('cart', []))->sum('qty');
    @endphp

    <!-- Top Promo Ribbon (Marquee) -->
    <div class="bg-[#E53E2E] text-[#FFFDF7] border-b-[3px] border-[#111111] py-1 overflow-hidden whitespace-nowrap">
        <div class="marquee-track text-[11px] sm:text-xs font-extrabold tracking-wide uppercase">
            <span class="px-6">★ Cash on Delivery Across Morocco &nbsp;•&nbsp; Hand-Printed Anime Streetwear &nbsp;•&nbsp; Upload Your Own Art! &nbsp;•&nbsp; Live Mockup Preview</span>
            <span class="px-6">★ Cash on Delivery Across Morocco &nbsp;•&nbsp; Hand-Printed Anime Streetwear &nbsp;•&nbsp; Upload Your Own Art! &nbsp;•&nbsp; Live Mockup Preview</span>
            <span class="px-6">★ Cash on Delivery Across Morocco &nbsp;•&nbsp; Hand-Printed Anime Streetwear &nbsp;•&nbsp; Upload Your Own Art! &nbsp;•&nbsp; Live Mockup Preview</span>
            <span class="px-6">★ Cash on Delivery Across Morocco &nbsp;•&nbsp; Hand-Printed Anime Streetwear &nbsp;•&nbsp; Upload Your Own Art! &nbsp;•&nbsp; Live Mockup Preview</span>
        </div>
    </div>

    <!-- Comic Navbar -->
    <header class="sticky top-0 z-40 bg-[#FFFDF7] border-b-[3px] border-[#111111]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 group shrink-0">
                <img
                    src="{{ asset('images/favicon.png') }}"
                    alt="TALAL Fantasy logo"
                    class="w-11 h-11 object-contain mix-blend-multiply -rotate-2 group-hover:rotate-6 group-hover:scale-105 transition-transform"
                />
                <div class="leading-none">
                    <span class="font-display text-2xl sm:text-3xl tracking-wider text-[#111111] block">TALAL <span class="text-[#E53E2E]">Fantasy</span></span>
                    <span class="font-mono text-[9px] font-bold uppercase tracking-widest text-[#111111]/70">Print Studio</span>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center gap-2">
                <a href="{{ route('home') }}"
                   class="px-3.5 py-1 rounded-full border-[2.5px] border-[#111111] font-extrabold text-xs transition-all {{ request()->routeIs('home') ? 'bg-[#FFD166] shadow-[2px_2px_0px_0px_#111111]' : 'bg-[#FFFDF7] hover:bg-[#E5E5E5] hover:-translate-y-0.5' }}">
                    Home
                </a>
                <a href="{{ route('shop.index') }}"
                   class="px-3.5 py-1 rounded-full border-[2.5px] border-[#111111] font-extrabold text-xs transition-all {{ request()->routeIs('shop.*', 'product.*') ? 'bg-[#27B5B0] shadow-[2px_2px_0px_0px_#111111]' : 'bg-[#FFFDF7] hover:bg-[#E5E5E5] hover:-translate-y-0.5' }}">
                    Shop
                </a>
                <a href="{{ route('contact.index') }}"
                   class="px-3.5 py-1 rounded-full border-[2.5px] border-[#111111] font-extrabold text-xs transition-all {{ request()->routeIs('contact.*') ? 'bg-[#E53E2E] text-[#FFFDF7] shadow-[2px_2px_0px_0px_#111111]' : 'bg-[#FFFDF7] hover:bg-[#E5E5E5] hover:-translate-y-0.5' }}">
                    Contact
                </a>
            </nav>

            <!-- Cart & Mobile Actions -->
            <div class="flex items-center gap-2">
                <a href="{{ route('cart.index') }}"
                   class="comic-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#FFD166] font-extrabold text-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span class="hidden sm:inline">Cart</span>
                    <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1 rounded-full bg-[#E53E2E] text-[#FFFDF7] border-[2px] border-[#111111] font-mono text-[10px] font-extrabold {{ $cartCount > 0 ? 'anim-badge-pulse' : '' }}">
                        {{ $cartCount }}
                    </span>
                </a>
            </div>
        </div>

        <!-- Mobile Nav Strip -->
        <div class="md:hidden border-t-[3px] border-[#111111] bg-[#FFFDF7] px-4 py-2 flex items-center justify-center gap-2">
            <a href="{{ route('home') }}" class="px-3 py-1 rounded-full border-[2px] border-[#111111] text-xs font-extrabold {{ request()->routeIs('home') ? 'bg-[#FFD166]' : 'bg-[#FFFDF7]' }}">Home</a>
            <a href="{{ route('shop.index') }}" class="px-3 py-1 rounded-full border-[2px] border-[#111111] text-xs font-extrabold {{ request()->routeIs('shop.*', 'product.*') ? 'bg-[#27B5B0]' : 'bg-[#FFFDF7]' }}">Shop</a>
            <a href="{{ route('contact.index') }}" class="px-3 py-1 rounded-full border-[2px] border-[#111111] text-xs font-extrabold {{ request()->routeIs('contact.*') ? 'bg-[#E53E2E] text-[#FFFDF7]' : 'bg-[#FFFDF7]' }}">Contact</a>
        </div>
    </header>

    <!-- Flash Notifications -->
    @if (session('success') || session('error') || $errors->any())
        <div class="max-w-6xl mx-auto w-full px-4 sm:px-6 mt-5">
            @if (session('success'))
                <div class="flex items-center justify-between gap-4 px-5 py-3 rounded-xl bg-[#27B5B0] border-[3px] border-[#111111] shadow-[5px_5px_0px_0px_#111111] -rotate-[0.3deg]">
                    <p class="font-extrabold text-[#111111]">✦ {{ session('success') }}</p>
                    <button type="button" onclick="this.parentElement.remove()" class="font-mono font-extrabold text-lg leading-none px-2">×</button>
                </div>
            @endif
            @if (session('error'))
                <div class="flex items-center justify-between gap-4 px-5 py-3 rounded-xl bg-[#E53E2E] text-[#FFFDF7] border-[3px] border-[#111111] shadow-[5px_5px_0px_0px_#111111]">
                    <p class="font-extrabold">! {{ session('error') }}</p>
                    <button type="button" onclick="this.parentElement.remove()" class="font-mono font-extrabold text-lg leading-none px-2">×</button>
                </div>
            @endif
            @if ($errors->any())
                <div class="px-5 py-3 rounded-xl bg-[#FFD166] border-[3px] border-[#111111] shadow-[5px_5px_0px_0px_#111111]">
                    <p class="font-extrabold text-[#111111] mb-1">Oops! Please fix these fields:</p>
                    <ul class="list-disc list-inside text-sm font-bold text-[#111111]">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer Divider -->
    <x-wavy-divider color="#111111" bg="#FFFDF7" />

    <!-- Comic Footer -->
    <footer class="bg-[#111111] text-[#FFFDF7] pt-9 pb-7 px-4 sm:px-6">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 pb-6 border-b border-[#FFFDF7]/20">
            <div>
                <div class="flex items-center gap-2.5">
                    <img
                        src="{{ asset('images/favicon.png') }}"
                        alt="TALAL Fantasy logo"
                        class="w-10 h-10 object-contain rounded-lg bg-[#FFFDF7] p-0.5 -rotate-2"
                    />
                    <span class="font-display text-3xl tracking-wider">TALAL <span class="text-[#E53E2E]">Fantasy</span></span>
                </div>
                <p class="mt-2 text-xs text-[#E5E5E5] font-semibold max-w-xs leading-relaxed">
                    Custom hand-drawn anime &amp; webtoon print-on-demand apparel. Upload your art, preview it live, and pay Cash on Delivery.
                </p>
                <div class="mt-3 inline-block px-2.5 py-0.5 rounded-full bg-[#FFD166] text-[#111111] border-2 border-[#FFFDF7] font-mono text-[10px] font-extrabold -rotate-1">
                    EST. 2026 • MOROCCO
                </div>
            </div>

            <div>
                <h3 class="font-display text-xl text-[#27B5B0] mb-2">Quick Links</h3>
                <ul class="space-y-1.5 text-xs font-bold">
                    <li><a href="{{ route('home') }}" class="hover:text-[#FFD166] transition-colors">→ Home</a></li>
                    <li><a href="{{ route('shop.index') }}" class="hover:text-[#FFD166] transition-colors">→ Shop All Blanks</a></li>
                    <li><a href="{{ route('cart.index') }}" class="hover:text-[#FFD166] transition-colors">→ Your Cart</a></li>
                    <li><a href="{{ route('contact.index') }}" class="hover:text-[#FFD166] transition-colors">→ Contact Studio</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-display text-xl text-[#FFD166] mb-2">Need Custom Bulk Drops?</h3>
                <p class="text-xs text-[#E5E5E5] font-semibold mb-3">
                    Artists, streamers, and comic clubs — hit us up for custom batch printing.
                </p>
                <a href="{{ route('contact.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#27B5B0] text-[#111111] border-[2.5px] border-[#FFFDF7] font-extrabold text-xs shadow-[3px_3px_0px_0px_#E53E2E] hover:translate-x-[1.5px] hover:translate-y-[1.5px] hover:shadow-[1.5px_1.5px_0px_0px_#E53E2E] transition-all">
                    Send a Message →
                </a>
            </div>
        </div>

        <div class="max-w-6xl mx-auto pt-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] font-mono text-[#E5E5E5]/80">
            <span>© {{ date('Y') }} TALAL Fantasy. Hand-printed in Morocco.</span>
            <span>Admin Portal: <a href="/admin" class="underline hover:text-[#FFD166]">/admin</a></span>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const items = document.querySelectorAll('.reveal');
            if (!items.length || !('IntersectionObserver' in window)) {
                items.forEach(el => el.classList.add('is-visible'));
                return;
            }
            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });
            items.forEach(el => io.observe(el));
        });
    </script>

    @stack('scripts')
</body>
</html>
