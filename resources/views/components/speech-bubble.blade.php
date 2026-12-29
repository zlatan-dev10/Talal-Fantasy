@props([
    'color' => 'yellow',
    'rotate' => '-rotate-1',
])

@php
    $bgClass = $color === 'white' ? 'bg-[#FFFDF7] speech-tail-white' : 'bg-[#FFD166]';
@endphp

<div {{ $attributes->merge(['class' => "relative inline-block px-4 py-2 rounded-xl border-[2.5px] border-[#111111] shadow-[4px_4px_0px_0px_#111111] speech-tail anim-pop {$bgClass} {$rotate}"]) }}>
    <div class="font-extrabold text-xs sm:text-sm leading-snug text-[#111111]">
        {{ $slot }}
    </div>
</div>
