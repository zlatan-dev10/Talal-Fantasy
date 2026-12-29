@extends('layouts.app')

@section('title', 'Shop — TALAL Fantasy')

@section('content')
    <section class="py-9 px-4 sm:px-6 halftone-soft min-h-[70vh]">
        <div class="max-w-6xl mx-auto">
            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6 anim-slide-up">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#FFD166] border-[2px] border-[#111111] shadow-[2px_2px_0px_0px_#111111] font-mono text-[10px] font-extrabold uppercase -rotate-1 mb-1.5">
                        ALL BLANKS
                    </span>
                    <h1 class="font-display text-4xl sm:text-5xl text-[#111111]">
                        Pick Your Canvas
                    </h1>
                </div>

                <x-speech-bubble color="white" rotate="rotate-1" class="max-w-xs">
                    Click any item to upload your art &amp; preview it live!
                </x-speech-bubble>
            </div>

            <!-- Category Filter Pills -->
            <div class="flex flex-wrap items-center gap-2 mb-7 anim-slide-up anim-delay-1">
                @foreach ($categories as $key => $label)
                    <a href="{{ route('shop.index', $key === 'all' ? [] : ['category' => $key]) }}"
                       class="comic-btn px-3.5 py-1.5 rounded-full font-extrabold text-xs {{ $activeCategory === $key ? 'bg-[#E53E2E] text-[#FFFDF7]' : 'bg-[#FFFDF7] text-[#111111]' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <!-- Products Grid -->
            @if ($products->isEmpty())
                <x-comic-card class="text-center py-12 anim-pop">
                    <span class="font-display text-4xl text-[#E53E2E] block mb-2">EMPTY SHELF!</span>
                    <p class="font-bold text-sm text-[#111111]/75 mb-5">No active products found in this category yet.</p>
                    <x-comic-button :href="route('shop.index')" variant="teal" size="sm">
                        Show All Products
                    </x-comic-button>
                </x-comic-card>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
