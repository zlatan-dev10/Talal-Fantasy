@props(['product'])

<article class="reveal group rounded-xl border-[2.5px] border-[#111111] bg-[#FFFDF7] shadow-[4px_4px_0px_0px_#111111] hover:-translate-y-1 hover:shadow-[6px_6px_0px_0px_#111111] transition-all duration-200 overflow-hidden flex flex-col">
    <a href="{{ route('product.show', $product) }}" class="relative block border-b-[2.5px] border-[#111111] bg-[#FFFDF7]">
        <x-design-overlay
            :base-image="$product->base_image"
            :print-area="$product->normalized_print_area"
            :alt="$product->name"
            :category="$product->category"
            class="group-hover:scale-[1.03] transition-transform duration-300"
        />

        <!-- Category Badge -->
        <span class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-md bg-[#FFD166] border-[2px] border-[#111111] shadow-[2px_2px_0px_0px_#111111] font-mono text-[10px] font-extrabold uppercase -rotate-2 group-hover:rotate-0 transition-transform">
            {{ $product->category }}
        </span>

        @if ($product->is_featured)
            <span class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded-md bg-[#E53E2E] text-[#FFFDF7] border-[2px] border-[#111111] shadow-[2px_2px_0px_0px_#111111] font-display text-xs tracking-wide rotate-2 group-hover:scale-110 transition-transform">
                HOT!
            </span>
        @endif
    </a>

    <div class="p-3.5 flex-1 flex flex-col justify-between gap-2.5">
        <div>
            <a href="{{ route('product.show', $product) }}" class="block font-extrabold text-sm leading-tight text-[#111111] group-hover:text-[#E53E2E] transition-colors">
                {{ $product->name }}
            </a>
            @if ($product->relationLoaded('availableVariants') && $product->availableVariants->isNotEmpty())
                <div class="mt-1.5 flex items-center gap-1 flex-wrap">
                    @foreach ($product->availableVariants->unique('color_name')->take(5) as $variant)
                        <span
                            title="{{ $variant->color_name }}"
                            class="w-3.5 h-3.5 rounded-full border-[1.5px] border-[#111111] inline-block"
                            style="background-color: {{ $variant->color_hex }};"
                        ></span>
                    @endforeach
                    <span class="text-[11px] font-bold text-[#111111]/60 ml-1">
                        {{ $product->availableVariants->pluck('size')->unique()->implode(' / ') }}
                    </span>
                </div>
            @endif
        </div>

        <div class="flex items-center justify-between gap-2 pt-2 border-t-2 border-dashed border-[#111111]/20">
            <span class="font-mono text-base font-extrabold text-[#111111]">
                {{ number_format((float) $product->base_price, 0) }} <span class="text-[10px]">MAD</span>
            </span>
            <x-comic-button :href="route('product.show', $product)" variant="teal" size="sm">
                Customize →
            </x-comic-button>
        </div>
    </div>
</article>
