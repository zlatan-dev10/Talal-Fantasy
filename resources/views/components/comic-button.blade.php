@props([
    'variant' => 'teal',
    'href' => null,
    'type' => 'button',
    'size' => 'md',
])

@php
    $variants = [
        'teal' => 'bg-[#27B5B0] text-[#111111]',
        'crimson' => 'bg-[#E53E2E] text-[#FFFDF7]',
        'yellow' => 'bg-[#FFD166] text-[#111111]',
        'paper' => 'bg-[#FFFDF7] text-[#111111]',
        'ink' => 'bg-[#111111] text-[#FFFDF7]',
    ];

    $sizes = [
        'sm' => 'px-3 py-1.5 text-xs rounded-lg',
        'md' => 'px-4 py-2 text-sm rounded-xl',
        'lg' => 'px-6 py-2.5 text-sm sm:text-base rounded-xl',
    ];

    $classes = 'comic-btn inline-flex items-center justify-center gap-1.5 font-extrabold tracking-wide cursor-pointer '
        . ($variants[$variant] ?? $variants['teal']) . ' '
        . ($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
