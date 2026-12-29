@props([
    'bg' => 'bg-[#FFFDF7]',
    'padding' => 'p-4',
])

<div {{ $attributes->merge(['class' => "rounded-xl border-[2.5px] border-[#111111] shadow-[4px_4px_0px_0px_#111111] {$bg} {$padding}"]) }}>
    {{ $slot }}
</div>
