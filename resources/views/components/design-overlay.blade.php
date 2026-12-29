@props([
    'baseImage',
    'designImage' => null,
    'printArea' => ['top' => 28, 'left' => 34, 'width' => 32, 'height' => 34],
    'alt' => 'Product mockup',
    'designAlt' => 'Selected artwork',
    'showGuide' => false,
    'category' => null,
])

@php
    $top = $printArea['top'] ?? 28;
    $left = $printArea['left'] ?? 34;
    $width = $printArea['width'] ?? 32;
    $height = $printArea['height'] ?? 34;

    $baseUrl = \Illuminate\Support\Str::startsWith($baseImage, ['http://', 'https://'])
        ? $baseImage
        : asset($baseImage);

    $designUrl = null;
    if ($designImage) {
        $designUrl = \Illuminate\Support\Str::startsWith($designImage, ['http://', 'https://', 'data:'])
            ? $designImage
            : asset($designImage);
    }

    $resolvedCategory = \App\Support\ProductSvg::resolveCategory($category, $baseImage);
    $garmentFill = \App\Support\ProductSvg::resolveColor($baseImage, $alt);
@endphp

<div {{ $attributes->merge(['class' => 'relative aspect-square w-full overflow-hidden placeholder-pattern flex items-center justify-center']) }}>
    <!-- Base Product Mockup -->
    <img
        src="{{ $baseUrl }}"
        alt="{{ $alt }}"
        class="w-full h-full object-contain select-none p-2"
        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
    />
    <!-- Clean Hand-Drawn Product Silhouette Fallback -->
    <div style="display:none;" class="absolute inset-0 flex-col items-center justify-center text-center p-4 placeholder-pattern">
        <x-product-svg :category="$resolvedCategory" :color="$garmentFill" class="w-[82%] h-[82%] drop-shadow-[3px_3px_0px_rgba(17,17,17,0.14)]" />
    </div>

    <!-- Print Area Overlay -->
    @if ($designUrl || $showGuide)
        <div
            style="position: absolute; top: {{ $top }}%; left: {{ $left }}%; width: {{ $width }}%; height: {{ $height }}%;"
            class="flex items-center justify-center pointer-events-none {{ $showGuide ? 'border border-dashed border-[#E53E2E]/80 bg-[#FFD166]/15' : '' }}"
        >
            @if ($designUrl)
                <img
                    src="{{ $designUrl }}"
                    alt="{{ $designAlt }}"
                    class="w-full h-full object-contain"
                    style="mix-blend-mode: multiply;"
                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                />
                <div style="display:none;" class="w-full h-full items-center justify-center text-center bg-[#FFD166]/90 border border-[#111111] rounded p-1">
                    <span class="font-display text-xs tracking-wide text-[#111111] leading-none">PRINT</span>
                </div>
            @endif
        </div>
    @endif
</div>
