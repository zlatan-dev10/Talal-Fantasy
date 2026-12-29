@php
    $record = $getRecord();
    $path = $record->base_image ?? '';
    $exists = $path && (
        (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) ||
        file_exists(public_path($path))
    );
    $category = \App\Support\ProductSvg::resolveCategory($record->category, $path);
    $color = \App\Support\ProductSvg::resolveColor($path, $record->name);
@endphp

<div class="w-11 h-11 rounded-lg border border-gray-300 dark:border-white/20 bg-[#FFFDF7] flex items-center justify-center overflow-hidden p-1">
    @if ($exists)
        <img
            src="{{ \Illuminate\Support\Str::startsWith($path, ['http://', 'https://']) ? $path : asset($path) }}"
            alt="{{ $record->name }}"
            class="w-full h-full object-contain"
        />
    @else
        <x-product-svg :category="$category" :color="$color" :stroke-width="10" class="w-full h-full" />
    @endif
</div>
