@extends('layouts.app')

@section('title', 'TALAL Fantasy — Hand-Drawn Anime Print-on-Demand')

@section('content')
    <!-- HERO SECTION -->
    <section class="relative halftone-soft bg-[#FFFDF7] pt-8 pb-10 sm:pt-10 sm:pb-14 px-4 sm:px-6 overflow-hidden">
        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <!-- Left Copy -->
            <div class="lg:col-span-7 space-y-4">
                <x-speech-bubble color="yellow" rotate="-rotate-1">
                    ★ NEW DROP: Wear your own manga panel in 3 clicks!
                </x-speech-bubble>

                <h1 class="anim-slide-up anim-delay-1 font-display text-5xl sm:text-6xl leading-[0.95] text-[#111111] tracking-wide">
                    INK YOUR
                    <span class="hover-wiggle inline-block px-2.5 py-0.5 bg-[#27B5B0] border-[2.5px] border-[#111111] shadow-[4px_4px_0px_0px_#111111] -rotate-1 my-1">STYLE.</span>
                    <br>
                    WEAR THE
                    <span class="text-[#E53E2E]">STORY!</span>
                </h1>

                <p class="anim-slide-up anim-delay-2 text-sm sm:text-base font-bold text-[#111111]/85 max-w-lg leading-relaxed">
                    Pick a blank tee, hoodie, tote, or mug. Upload your PNG/JPG artwork or choose a community anime emblem. Preview it live and pay Cash on Delivery.
                </p>

                <div class="anim-slide-up anim-delay-3 flex flex-wrap items-center gap-3 pt-1">
                    <x-comic-button :href="route('product.show', $featuredProducts->first()?->slug ?? 'tshirt-teal')" variant="crimson" size="md">
                        Start Customizing →
                    </x-comic-button>
                    <x-comic-button :href="route('shop.index')" variant="paper" size="md">
                        Browse Designs
                    </x-comic-button>
                </div>

                <!-- Mini Trust Badges -->
                <div class="anim-slide-up anim-delay-3 flex flex-wrap items-center gap-2 pt-2">
                    <span class="hover-wiggle px-2.5 py-1 rounded-md bg-[#FFFDF7] border-[2px] border-[#111111] shadow-[2px_2px_0px_0px_#111111] font-mono text-[10px] font-extrabold -rotate-1">
                        ✓ COD ACROSS MOROCCO
                    </span>
                    <span class="hover-wiggle px-2.5 py-1 rounded-md bg-[#FFD166] border-[2px] border-[#111111] shadow-[2px_2px_0px_0px_#111111] font-mono text-[10px] font-extrabold rotate-1">
                        ✓ LIVE MOCKUP PREVIEW
                    </span>
                    <span class="hover-wiggle px-2.5 py-1 rounded-md bg-[#27B5B0] border-[2px] border-[#111111] shadow-[2px_2px_0px_0px_#111111] font-mono text-[10px] font-extrabold -rotate-1">
                        ✓ CRISP DTG PRINT
                    </span>
                </div>
            </div>

            <!-- Right Hero Illustration Frame (1:1) -->
            <div class="lg:col-span-5 relative w-full max-w-[390px] mx-auto lg:ml-auto lg:mr-0">
                <div class="anim-float relative rounded-2xl border-[3px] border-[#111111] bg-[#27B5B0] shadow-[6px_6px_0px_0px_#111111] p-2">
                    <div class="rounded-xl border-[2.5px] border-[#111111] bg-[#FFFDF7] overflow-hidden aspect-square relative flex items-center justify-center">
                        <img
                            src="{{ asset('images/hero.png') }}?v={{ filemtime(public_path('images/hero.png')) }}"
                            alt="TALAL Fantasy hand-drawn anime hero illustration"
                            class="w-full h-full object-cover"
                        />
                    </div>

                    <!-- Floating Comic Sticker -->
                    <div class="anim-float-alt absolute -bottom-4 -left-3 px-3 py-1.5 rounded-lg bg-[#FFD166] border-[2.5px] border-[#111111] shadow-[3px_3px_0px_0px_#111111]">
                        <span class="font-display text-xl text-[#111111] leading-none block">POW!</span>
                        <span class="font-mono text-[9px] font-extrabold uppercase">Custom Print Studio</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-wavy-divider color="#27B5B0" bg="#FFFDF7" />

    <!-- 3-STEP COMIC PANELS -->
    <section class="halftone-teal py-10 px-4 sm:px-6">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-7 reveal">
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#FFD166] border-[2px] border-[#111111] shadow-[2px_2px_0px_0px_#111111] font-mono text-[10px] font-extrabold uppercase -rotate-1 mb-2">
                    HOW IT WORKS
                </span>
                <h2 class="font-display text-4xl sm:text-5xl text-[#FFFDF7] drop-shadow-[2px_2px_0px_#111111]">
                    3 Panels. Zero Hassle.
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-comic-card bg="bg-[#FFFDF7]" padding="p-4" class="reveal hover:-translate-y-1 transition-transform relative -rotate-1 hover:rotate-0">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-[#E53E2E] text-[#FFFDF7] border-[2.5px] border-[#111111] shadow-[2px_2px_0px_0px_#111111] font-display text-xl mb-3">
                        01
                    </span>
                    <h3 class="font-display text-2xl text-[#111111] mb-1">Upload Your Art</h3>
                    <p class="font-bold text-xs text-[#111111]/80 leading-relaxed">
                        Upload any PNG or JPG (up to 5MB) or pick from our curated anime &amp; comic sticker gallery.
                    </p>
                </x-comic-card>

                <x-comic-card bg="bg-[#FFD166]" padding="p-4" class="reveal hover:-translate-y-1 transition-transform relative rotate-1 hover:rotate-0">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-[#111111] text-[#FFFDF7] border-[2.5px] border-[#111111] shadow-[2px_2px_0px_0px_#E53E2E] font-display text-xl mb-3">
                        02
                    </span>
                    <h3 class="font-display text-2xl text-[#111111] mb-1">Preview on Clothes</h3>
                    <p class="font-bold text-xs text-[#111111]/85 leading-relaxed">
                        See your design live inside the exact print zone on tees, hoodies, totes, mugs, posters &amp; caps.
                    </p>
                </x-comic-card>

                <x-comic-card bg="bg-[#FFFDF7]" padding="p-4" class="reveal hover:-translate-y-1 transition-transform relative -rotate-1 hover:rotate-0">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-[#27B5B0] text-[#111111] border-[2.5px] border-[#111111] shadow-[2px_2px_0px_0px_#111111] font-display text-xl mb-3">
                        03
                    </span>
                    <h3 class="font-display text-2xl text-[#111111] mb-1">Cash on Delivery</h3>
                    <p class="font-bold text-xs text-[#111111]/80 leading-relaxed">
                        We print, pack, and ship to your door. Pay safely in MAD when your package arrives!
                    </p>
                </x-comic-card>
            </div>
        </div>
    </section>

    <x-wavy-divider color="#FFFDF7" bg="#27B5B0" />

    <!-- FEATURED PRODUCTS -->
    <section class="py-12 px-4 sm:px-6 bg-[#FFFDF7]">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-7 reveal">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#E53E2E] text-[#FFFDF7] border-[2px] border-[#111111] shadow-[2px_2px_0px_0px_#111111] font-mono text-[10px] font-extrabold uppercase rotate-1 mb-1.5">
                        FEATURED BLANKS
                    </span>
                    <h2 class="font-display text-4xl sm:text-5xl text-[#111111]">
                        Ready to Ink
                    </h2>
                </div>
                <x-comic-button :href="route('shop.index')" variant="yellow" size="sm">
                    View All Products →
                </x-comic-button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($featuredProducts as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>

    <!-- SAMPLE PUBLIC DESIGNS -->
    <section class="py-12 px-4 sm:px-6 halftone-yellow border-t-[3px] border-[#111111]">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-7 reveal">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#FFFDF7] border-[2px] border-[#111111] shadow-[2px_2px_0px_0px_#111111] font-mono text-[10px] font-extrabold uppercase -rotate-1 mb-1.5">
                        COMMUNITY GALLERY
                    </span>
                    <h2 class="font-display text-4xl sm:text-5xl text-[#111111]">
                        Sample Artworks
                    </h2>
                </div>
                <p class="font-bold text-xs text-[#111111]/80 max-w-xs">
                    Don't have a PNG handy? Tap any artwork below to load it directly into the live customizer!
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                @foreach ($sampleDesigns as $index => $design)
                    @php
                        $fallbackAccent = ['#E53E2E', '#27B5B0', '#111111'][$index % 3];
                        $fallbackJp = ['侍', '波', '音'][$index % 3];
                    @endphp
                    <a href="{{ route('product.show', ['baseProduct' => $featuredProducts->first()?->slug ?? 'tshirt-teal', 'design' => $design->id]) }}"
                       class="reveal group block rounded-xl border-[2.5px] border-[#111111] bg-[#FFFDF7] shadow-[4px_4px_0px_0px_#111111] hover:-translate-y-1 hover:shadow-[6px_6px_0px_0px_#111111] transition-all overflow-hidden">
                        <div class="aspect-square border-b-[2.5px] border-[#111111] bg-[#FFFDF7] placeholder-pattern relative flex items-center justify-center p-5">
                            <img
                                src="{{ $design->image_url }}"
                                alt="{{ $design->title }}"
                                class="w-full h-full object-contain group-hover:scale-105 group-hover:-rotate-2 transition-transform duration-300"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                            />
                            <div style="display:none;" class="absolute inset-0 flex-col items-center justify-center text-center p-4">
                                <div class="w-24 h-24 rounded-full border-[3px] border-[#111111] flex items-center justify-center shadow-[4px_4px_0px_0px_#111111]" style="background-color: {{ $fallbackAccent }};">
                                    <span class="text-4xl font-black text-[#FFFDF7] leading-none">{{ $fallbackJp }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="p-3.5 flex items-center justify-between gap-2">
                            <div>
                                <h3 class="font-extrabold text-sm text-[#111111]">{{ $design->title }}</h3>
                                <p class="text-[11px] font-bold text-[#111111]/65">by {{ $design->artist_name }}</p>
                            </div>
                            <span class="px-2 py-0.5 rounded-md bg-[#27B5B0] border-[2px] border-[#111111] font-mono text-[10px] font-extrabold group-hover:bg-[#FFD166] transition-colors">
                                TRY →
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
