@props([
    'color' => '#27B5B0',
    'bg' => '#FFFDF7',
])

<div class="w-full overflow-hidden leading-none select-none" style="background-color: {{ $bg }};">
    <svg viewBox="0 0 1440 60" preserveAspectRatio="none" class="w-full h-10 sm:h-14 block">
        <path
            d="M0,32 C120,58 240,6 360,30 C480,54 600,8 720,32 C840,56 960,10 1080,30 C1200,50 1320,8 1440,28 L1440,60 L0,60 Z"
            fill="{{ $color }}"
            stroke="#111111"
            stroke-width="3"
        />
    </svg>
</div>
