@extends('layouts.app')

@section('title', $baseProduct->name . ' — Customizer | TALAL Fantasy')

@section('content')
    @php
        $printArea = $baseProduct->normalized_print_area;
        $initialVariant = $variantsPayload->first();
        $initialDesign = $selectedDesignId
            ? $designsPayload->firstWhere('id', $selectedDesignId)
            : null;
        $category = $baseProduct->category ?: 'tshirt';
        $initialColorHex = $initialVariant['color_hex'] ?? '#27B5B0';
        $initialSize = $initialVariant['size'] ?? 'M';
        $hasRealMockup = file_exists(public_path($baseProduct->base_image));

        // Exact garment SVG path (viewBox 0 0 400 400) used for BOTH silhouette fill and strict <clipPath>
        $category = \App\Support\ProductSvg::resolveCategory($baseProduct->category, $baseProduct->base_image);
        $garmentPath = \App\Support\ProductSvg::bodyPath($category);
    @endphp

    <section class="py-8 px-4 sm:px-6 halftone-soft">
        <div class="max-w-6xl mx-auto">
            <!-- Breadcrumb -->
            <div class="mb-4 flex items-center gap-2 text-xs font-extrabold">
                <a href="{{ route('home') }}" class="hover:text-[#E53E2E]">Home</a>
                <span>/</span>
                <a href="{{ route('shop.index') }}" class="hover:text-[#E53E2E]">Shop</a>
                <span>/</span>
                <span class="text-[#111111]/60">{{ $baseProduct->name }}</span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- LEFT: INTERACTIVE LIVE PRINT PREVIEW -->
                <div class="lg:col-span-6 lg:sticky lg:top-20 anim-pop">
                    <div class="rounded-2xl border-[2.5px] border-[#111111] bg-[#FFFDF7] shadow-[5px_5px_0px_0px_#111111] overflow-hidden">
                        <!-- Top Preview Toolbar -->
                        <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-2.5 bg-[#FFD166] border-b-[2.5px] border-[#111111]">
                            <span class="font-mono text-xs font-extrabold uppercase">● Live Print Preview</span>
                            <div class="flex items-center gap-2">
                                <span id="stageSizeBadge" class="px-2 py-0.5 rounded bg-[#FFFDF7] border-[2px] border-[#111111] font-mono text-[10px] font-extrabold">
                                    SIZE: {{ $initialSize }}
                                </span>
                                <label class="inline-flex items-center gap-1 cursor-pointer text-[11px] font-extrabold">
                                    <input type="checkbox" id="toggleGuide" class="accent-[#E53E2E] w-3.5 h-3.5">
                                    <span>Guide</span>
                                </label>
                            </div>
                        </div>

                        <!-- Interactive Dotted Stage (Mouse wheel zoom + Drag design anywhere inside product) -->
                        <div
                            id="previewStage"
                            class="relative aspect-square w-full placeholder-pattern flex items-center justify-center overflow-hidden select-none touch-none cursor-grab active:cursor-grabbing"
                            title="Drag to move artwork • Scroll wheel to zoom"
                        >
                            <!-- Real Mockup Image Layer (shown only when PNG exists) -->
                            <img
                                id="realMockupImg"
                                src="{{ asset($baseProduct->base_image) }}"
                                alt="{{ $baseProduct->name }}"
                                class="{{ $hasRealMockup ? '' : 'hidden' }} w-full h-full object-contain pointer-events-none select-none"
                                onerror="this.classList.add('hidden'); document.getElementById('svgGarmentStage').classList.remove('hidden');"
                            />

                            <!-- Clipped Hand-Drawn SVG Garment Stage (scales with Size, recolors with Color, clips design strictly to product silhouette!) -->
                            <div
                                id="svgGarmentWrapper"
                                class="w-full h-full flex items-center justify-center transition-transform duration-300 ease-out"
                                style="transform: scale(1);"
                            >
                                <svg
                                    id="svgGarmentStage"
                                    viewBox="0 0 400 400"
                                    class="w-[92%] h-[92%] drop-shadow-[5px_5px_0px_rgba(17,17,17,0.16)]"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <defs>
                                        <!-- Strict garment silhouette clip path: anything outside the product is hidden! -->
                                        <clipPath id="garmentClip">
                                            <path d="{{ $garmentPath }}" />
                                        </clipPath>

                                        <!-- All-over repeating pattern definition -->
                                        <pattern
                                            id="designTilePattern"
                                            patternUnits="userSpaceOnUse"
                                            x="0"
                                            y="0"
                                            width="96"
                                            height="96"
                                        >
                                            <image
                                                id="patternDesignImage"
                                                href=""
                                                x="8"
                                                y="8"
                                                width="80"
                                                height="80"
                                                preserveAspectRatio="xMidYMid meet"
                                            />
                                        </pattern>
                                    </defs>

                                    <!-- Extra Back Parts (outside main clip) -->
                                    @if ($category === 'tote')
                                        <path d="M140 140 V92 C140 58 168 44 200 44 C232 44 260 58 260 92 V140" fill="none" stroke="#111111" stroke-width="10" stroke-linecap="round"/>
                                    @elseif ($category === 'mug')
                                        <path d="M276 146 H316 C338 146 352 166 352 194 C352 222 338 242 316 242 H276" fill="none" stroke="#111111" stroke-width="14" stroke-linecap="round"/>
                                    @elseif ($category === 'cap')
                                        <path d="M52 226 C52 226 180 212 356 240 C362 243 360 266 334 272 C254 292 72 274 52 246 Z" fill="{{ $initialColorHex }}" id="capBrimFill" stroke="#111111" stroke-width="8" stroke-linejoin="round"/>
                                    @elseif ($category === 'hat')
                                        <path d="M58 196 H342 L366 254 C286 276 114 276 34 254 Z" fill="{{ $initialColorHex }}" id="capBrimFill" stroke="#111111" stroke-width="8" stroke-linejoin="round"/>
                                    @elseif ($category === 'mask')
                                        <path d="M84 152 C38 152 38 246 96 248" fill="none" stroke="#111111" stroke-width="9" stroke-linecap="round"/>
                                        <path d="M316 152 C362 152 362 246 304 248" fill="none" stroke="#111111" stroke-width="9" stroke-linecap="round"/>
                                    @elseif ($category === 'apron')
                                        <path d="M150 94 C150 42 250 42 250 94" fill="none" stroke="#111111" stroke-width="8" stroke-linecap="round"/>
                                        <path d="M84 198 H42 M316 198 H358" stroke="#111111" stroke-width="8" stroke-linecap="round"/>
                                    @elseif ($category === 'bottle')
                                        <rect x="160" y="48" width="80" height="46" rx="10" fill="#111111" stroke="#111111" stroke-width="8"/>
                                        <path d="M174 48 C174 28 226 28 226 48" fill="none" stroke="#111111" stroke-width="8" stroke-linecap="round"/>
                                    @elseif ($category === 'backpack')
                                        <path d="M162 60 C162 34 238 34 238 60" fill="none" stroke="#111111" stroke-width="10" stroke-linecap="round"/>
                                    @elseif ($category === 'beanie')
                                        <circle cx="200" cy="64" r="24" fill="{{ $initialColorHex }}" id="capBrimFill" stroke="#111111" stroke-width="8"/>
                                    @elseif ($category === 'keychain')
                                        <circle cx="200" cy="80" r="34" fill="none" stroke="#111111" stroke-width="10"/>
                                        <path d="M200 114 V146" stroke="#111111" stroke-width="9" stroke-linecap="round"/>
                                    @endif

                                    <!-- 1. Base Garment Fill (changes with selected Color!) -->
                                    <path
                                        id="garmentBodyFill"
                                        d="{{ $garmentPath }}"
                                        fill="{{ $initialColorHex }}"
                                        class="transition-colors duration-200"
                                    />

                                    <!-- 2. Clipped Artwork Layer (Single OR Pattern) — STRICTLY inside product! -->
                                    <g clip-path="url(#garmentClip)">
                                        <!-- Single Print Mode -->
                                        <image
                                            id="singleDesignImage"
                                            href=""
                                            x="130"
                                            y="120"
                                            width="140"
                                            height="140"
                                            preserveAspectRatio="xMidYMid meet"
                                            class="hidden"
                                            style="pointer-events: none;"
                                        />

                                        <!-- All-Over Pattern Mode -->
                                        <rect
                                            id="patternOverlayRect"
                                            x="0"
                                            y="0"
                                            width="400"
                                            height="400"
                                            fill="url(#designTilePattern)"
                                            class="hidden"
                                            style="pointer-events: none;"
                                        />

                                        <!-- Optional Print Zone Guide -->
                                        <rect
                                            id="printGuideRect"
                                            x="{{ $printArea['left'] * 4 }}"
                                            y="{{ $printArea['top'] * 4 }}"
                                            width="{{ $printArea['width'] * 4 }}"
                                            height="{{ $printArea['height'] * 4 }}"
                                            fill="rgba(255, 209, 102, 0.14)"
                                            stroke="#E53E2E"
                                            stroke-width="2.5"
                                            stroke-dasharray="7 5"
                                            class="hidden"
                                        />
                                    </g>

                                    <!-- Subtle fabric shading overlay -->
                                    <path
                                        d="{{ $garmentPath }}"
                                        fill="rgba(17, 17, 17, 0.04)"
                                        pointer-events="none"
                                    />

                                    <!-- 3. Crisp Hand-Drawn Garment Ink Outline & Details on Top -->
                                    <path
                                        d="{{ $garmentPath }}"
                                        fill="none"
                                        stroke="#111111"
                                        stroke-width="8"
                                        stroke-linejoin="round"
                                        pointer-events="none"
                                    />

                                    @if ($category === 'hoodie')
                                        <path d="M148 88 C162 114 238 114 252 88" fill="none" stroke="#111111" stroke-width="6" stroke-linecap="round" pointer-events="none"/>
                                        <path d="M140 246 H260 L252 308 H148 Z" fill="rgba(17,17,17,0.08)" stroke="#111111" stroke-width="6" stroke-linejoin="round" pointer-events="none"/>
                                        <path d="M176 114 V166 M224 114 V166" stroke="#111111" stroke-width="5.5" stroke-linecap="round" pointer-events="none"/>
                                    @elseif ($category === 'tote')
                                        <path d="M96 174 H304" stroke="#111111" stroke-width="4.5" stroke-dasharray="10 8" pointer-events="none"/>
                                    @elseif ($category === 'mug')
                                        <ellipse cx="176" cy="112" rx="100" ry="22" fill="#E5E5E5" stroke="#111111" stroke-width="7" pointer-events="none"/>
                                    @elseif ($category === 'poster')
                                        <rect x="108" y="66" width="184" height="268" fill="none" stroke="#111111" stroke-width="3" stroke-dasharray="9 6" opacity="0.4" pointer-events="none"/>
                                    @elseif ($category === 'cap')
                                        <circle cx="200" cy="92" r="10" fill="#111111" pointer-events="none"/>
                                        <path d="M200 92 V226" stroke="#111111" stroke-width="3" opacity="0.3" pointer-events="none"/>
                                    @elseif ($category === 'hat')
                                        <path d="M108 176 Q200 186 292 176" stroke="#111111" stroke-width="5" stroke-linecap="round" pointer-events="none"/>
                                        <path d="M76 232 Q200 250 324 232" stroke="#111111" stroke-width="4" stroke-dasharray="8 6" pointer-events="none"/>
                                    @elseif ($category === 'socks')
                                        <path d="M138 98 H226" stroke="#111111" stroke-width="7" pointer-events="none"/>
                                        <path d="M138 118 H226" stroke="#111111" stroke-width="4" stroke-dasharray="8 6" pointer-events="none"/>
                                        <path d="M254 248 C230 264 216 292 224 328" fill="none" stroke="#111111" stroke-width="6" stroke-linecap="round" pointer-events="none"/>
                                        <path d="M138 232 C164 232 182 248 182 276" fill="none" stroke="#111111" stroke-width="5" stroke-linecap="round" pointer-events="none"/>
                                    @elseif ($category === 'shoes')
                                        <path d="M58 282 H350 V308 C350 318 342 326 332 326 H76 C66 326 58 318 58 308 Z" fill="#FFFDF7" stroke="#111111" stroke-width="8" stroke-linejoin="round" pointer-events="none"/>
                                        <path d="M168 182 L192 168 M188 202 L212 188 M212 216 L236 204" stroke="#111111" stroke-width="6" stroke-linecap="round" pointer-events="none"/>
                                        <path d="M286 226 C272 248 278 274 294 282" fill="none" stroke="#111111" stroke-width="5" pointer-events="none"/>
                                    @elseif ($category === 'mask')
                                        <path d="M98 176 Q200 164 302 176" stroke="#111111" stroke-width="4" stroke-linecap="round" opacity="0.55" pointer-events="none"/>
                                        <path d="M98 208 Q200 198 302 208" stroke="#111111" stroke-width="4" stroke-linecap="round" opacity="0.55" pointer-events="none"/>
                                        <path d="M104 238 Q200 228 296 238" stroke="#111111" stroke-width="4" stroke-linecap="round" opacity="0.55" pointer-events="none"/>
                                        <path d="M166 132 H234" stroke="#111111" stroke-width="6" stroke-linecap="round" pointer-events="none"/>
                                    @elseif ($category === 'phone-case')
                                        <rect x="118" y="68" width="68" height="84" rx="14" fill="#111111" opacity="0.9" pointer-events="none"/>
                                        <circle cx="138" cy="92" r="11" fill="#E5E5E5" stroke="#111111" stroke-width="3" pointer-events="none"/>
                                        <circle cx="164" cy="126" r="11" fill="#E5E5E5" stroke="#111111" stroke-width="3" pointer-events="none"/>
                                        <circle cx="166" cy="92" r="5" fill="#FFD166" pointer-events="none"/>
                                    @elseif ($category === 'pillow')
                                        <path d="M96 96 Q200 112 304 96 Q288 200 304 304 Q200 288 96 304 Q112 200 96 96 Z" fill="none" stroke="#111111" stroke-width="3.5" stroke-dasharray="10 8" pointer-events="none"/>
                                    @elseif ($category === 'laptop-sleeve')
                                        <path d="M44 134 H356" stroke="#111111" stroke-width="6" pointer-events="none"/>
                                        <rect x="310" y="124" width="28" height="20" rx="4" fill="#FFD166" stroke="#111111" stroke-width="4" pointer-events="none"/>
                                    @elseif ($category === 'sticker')
                                        <path d="M200 68 L236 112 L292 98 L288 156 L332 198 L288 240 L292 298 L236 284 L200 328 L164 284 L108 298 L112 240 L68 198 L112 156 L108 98 L164 112 Z" fill="none" stroke="#FFFDF7" stroke-width="8" pointer-events="none"/>
                                    @elseif ($category === 'bottle')
                                        <path d="M142 150 H258" stroke="#111111" stroke-width="5" pointer-events="none"/>
                                        <path d="M164 172 V320" stroke="#FFFDF7" stroke-width="7" stroke-linecap="round" opacity="0.45" pointer-events="none"/>
                                    @elseif ($category === 'apron')
                                        <rect x="144" y="232" width="112" height="72" rx="6" fill="rgba(17,17,17,0.08)" stroke="#111111" stroke-width="6" pointer-events="none"/>
                                        <path d="M138 178 H262" stroke="#111111" stroke-width="4.5" stroke-dasharray="9 6" pointer-events="none"/>
                                    @elseif ($category === 'sweatshirt')
                                        <path d="M140 76 C154 96 174 106 200 106 C226 106 246 96 260 76" fill="none" stroke="#111111" stroke-width="6.5" stroke-linecap="round" pointer-events="none"/>
                                        <path d="M108 310 H292" stroke="#111111" stroke-width="5" pointer-events="none"/>
                                    @elseif ($category === 'jacket')
                                        <path d="M200 94 V338" stroke="#111111" stroke-width="6" pointer-events="none"/>
                                        <path d="M142 74 L178 124 L200 94 L222 124 L258 74" fill="rgba(17,17,17,0.08)" stroke="#111111" stroke-width="6" stroke-linejoin="round" pointer-events="none"/>
                                    @elseif ($category === 'backpack')
                                        <rect x="132" y="232" width="136" height="92" rx="18" fill="rgba(17,17,17,0.08)" stroke="#111111" stroke-width="6" pointer-events="none"/>
                                    @elseif ($category === 'coaster')
                                        <circle cx="200" cy="200" r="108" fill="none" stroke="#111111" stroke-width="4" stroke-dasharray="10 8" pointer-events="none"/>
                                    @elseif ($category === 'notebook')
                                        @foreach ([92, 130, 168, 206, 244, 282, 320] as $ry)
                                            <rect x="88" y="{{ $ry - 8 }}" width="36" height="16" rx="8" fill="#FFFDF7" stroke="#111111" stroke-width="6" pointer-events="none"/>
                                        @endforeach
                                    @elseif ($category === 'beanie')
                                        <rect x="84" y="236" width="232" height="58" rx="16" fill="rgba(17,17,17,0.08)" stroke="#111111" stroke-width="8" pointer-events="none"/>
                                        <path d="M132 236 V294 M168 236 V294 M200 236 V294 M232 236 V294 M268 236 V294" stroke="#111111" stroke-width="4" opacity="0.5" pointer-events="none"/>
                                    @elseif ($category === 'mousepad')
                                        <rect x="34" y="138" width="332" height="136" rx="12" fill="none" stroke="#111111" stroke-width="3.5" stroke-dasharray="10 8" pointer-events="none"/>
                                    @elseif ($category === 'keychain')
                                        <circle cx="200" cy="176" r="10" fill="#FFFDF7" stroke="#111111" stroke-width="5" pointer-events="none"/>
                                    @else
                                        <path d="M140 72 C154 92 174 104 200 104 C226 104 246 92 260 72" fill="none" stroke="#111111" stroke-width="6.5" stroke-linecap="round" pointer-events="none"/>
                                    @endif
                                </svg>
                            </div>

                            <!-- Drag hint pill (top-left of stage) -->
                            <div class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-[#FFFDF7]/95 border-[2px] border-[#111111] font-mono text-[10px] font-bold pointer-events-none shadow-[2px_2px_0px_0px_#111111]">
                                ✋ Drag art • Scroll to zoom
                            </div>

                            <!-- Floating Zoom Buttons (bottom-right of stage) -->
                            <div class="absolute bottom-3 right-3 flex items-center gap-1 rounded-xl border-[2.5px] border-[#111111] bg-[#FFFDF7] p-1 shadow-[3px_3px_0px_0px_#111111]">
                                <button type="button" id="zoomOutBtn" title="Zoom Out" class="w-7 h-7 rounded-lg font-mono font-extrabold text-sm hover:bg-[#FFD166] cursor-pointer">−</button>
                                <span id="zoomReadout" class="min-w-[44px] text-center font-mono text-[11px] font-extrabold">100%</span>
                                <button type="button" id="zoomInBtn" title="Zoom In" class="w-7 h-7 rounded-lg font-mono font-extrabold text-sm hover:bg-[#FFD166] cursor-pointer">+</button>
                                <button type="button" id="resetTransformBtn" title="Reset Position & Zoom" class="px-2 h-7 rounded-lg font-mono text-[10px] font-extrabold bg-[#E5E5E5] hover:bg-[#27B5B0] border border-[#111111] cursor-pointer">Reset</button>
                            </div>
                        </div>

                        <!-- Bottom Status Strip -->
                        <div class="px-4 py-2.5 bg-[#FFFDF7] border-t-[2.5px] border-[#111111] flex items-center justify-between text-xs font-mono font-bold">
                            <span id="designModeReadout">MODE: SINGLE PRINT</span>
                            <span id="selectedDesignLabel" class="text-[#E53E2E] truncate max-w-[180px]">
                                {{ $initialDesign ? $initialDesign['title'] : 'No Design' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- RIGHT: CUSTOMIZER FORM -->
                <div class="lg:col-span-6 anim-slide-up anim-delay-1">
                    <form action="{{ route('cart.add') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <input type="hidden" name="base_product_id" value="{{ $baseProduct->id }}">
                        <input type="hidden" name="variant_id" id="variantIdInput" value="{{ $initialVariant['id'] ?? '' }}">
                        <input type="hidden" name="design_id" id="designIdInput" value="{{ $initialDesign['id'] ?? '' }}">
                        <input type="hidden" name="design_mode" id="designModeInput" value="single">
                        <input type="hidden" name="design_scale" id="designScaleInput" value="1">
                        <input type="hidden" name="design_offset_x" id="designOffsetXInput" value="0">
                        <input type="hidden" name="design_offset_y" id="designOffsetYInput" value="0">

                        <x-comic-card padding="p-5">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <span class="inline-block px-2 py-0.5 rounded-md bg-[#27B5B0] border-[2px] border-[#111111] font-mono text-[10px] font-extrabold uppercase mb-1.5">
                                        {{ $baseProduct->category }}
                                    </span>
                                    <h1 class="font-display text-3xl sm:text-4xl leading-none text-[#111111]">
                                        {{ $baseProduct->name }}
                                    </h1>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="font-mono text-2xl font-extrabold text-[#E53E2E] block leading-none" id="unitPriceDisplay">
                                        {{ number_format((float) ($initialVariant['unit_price'] ?? $baseProduct->base_price), 0) }}
                                    </span>
                                    <span class="font-mono text-[10px] font-extrabold text-[#111111]">MAD / unit</span>
                                </div>
                            </div>

                            <!-- 1. Variant Color Selector -->
                            @if ($variantsPayload->isNotEmpty())
                                @php
                                    $colors = $variantsPayload->unique('color_name')->values();
                                    $sizes = $variantsPayload->pluck('size')->unique()->values();
                                @endphp
                                <div class="mt-5 pt-4 border-t-2 border-dashed border-[#111111]/25">
                                    <label class="block font-extrabold text-xs uppercase tracking-wide mb-2">
                                        1. Choose Color: <span id="selectedColorName" class="text-[#E53E2E]">{{ $initialVariant['color_name'] ?? '' }}</span>
                                    </label>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($colors as $color)
                                            <button
                                                type="button"
                                                data-color-btn="{{ $color['color_name'] }}"
                                                data-color-hex="{{ $color['color_hex'] }}"
                                                class="color-pill flex items-center gap-2 px-3 py-1.5 rounded-xl border-[2.5px] border-[#111111] font-extrabold text-xs transition-all cursor-pointer {{ ($initialVariant['color_name'] ?? '') === $color['color_name'] ? 'bg-[#FFD166] shadow-[3px_3px_0px_0px_#111111]' : 'bg-[#FFFDF7] hover:bg-[#E5E5E5]' }}"
                                            >
                                                <span class="w-4 h-4 rounded-full border-[2px] border-[#111111]" style="background-color: {{ $color['color_hex'] }};"></span>
                                                <span>{{ $color['color_name'] }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- 2. Size Selector -->
                                <div class="mt-4">
                                    <label class="block font-extrabold text-xs uppercase tracking-wide mb-2">
                                        2. Choose Size: <span id="selectedSizeName" class="text-[#E53E2E]">{{ $initialVariant['size'] ?? '' }}</span>
                                    </label>
                                    <div class="flex flex-wrap gap-2" id="sizePillsContainer">
                                        @foreach ($sizes as $size)
                                            <button
                                                type="button"
                                                data-size-btn="{{ $size }}"
                                                class="size-pill min-w-[50px] px-3.5 py-1.5 rounded-xl border-[2.5px] border-[#111111] font-mono font-extrabold text-xs transition-all cursor-pointer {{ ($initialVariant['size'] ?? '') === $size ? 'bg-[#27B5B0] shadow-[3px_3px_0px_0px_#111111]' : 'bg-[#FFFDF7] hover:bg-[#E5E5E5]' }}"
                                            >
                                                {{ $size }}
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- 3. Artwork Upload & Gallery -->
                            <div class="mt-5 pt-4 border-t-2 border-dashed border-[#111111]/25">
                                <label class="block font-extrabold text-xs uppercase tracking-wide mb-2">
                                    3. Upload Your Art OR Pick from Gallery
                                </label>

                                <label class="block rounded-xl border-[2.5px] border-dashed border-[#111111] bg-[#FFD166]/25 hover:bg-[#FFD166]/45 p-3.5 text-center cursor-pointer transition-colors">
                                    <input
                                        type="file"
                                        name="custom_design"
                                        id="customDesignInput"
                                        accept="image/png,image/jpeg,image/webp"
                                        class="sr-only"
                                    />
                                    <span class="font-extrabold text-xs text-[#111111] block">
                                        ↑ Upload PNG / JPG / WEBP (max 5MB)
                                    </span>
                                    <span id="uploadFileName" class="font-mono text-[10px] font-bold text-[#111111]/65 block mt-0.5">
                                        Transparent PNG looks cleanest on fabric!
                                    </span>
                                </label>

                                @if ($designsPayload->isNotEmpty())
                                    <div class="mt-3">
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-[11px] font-extrabold uppercase text-[#111111]/70">Or pick a sample artwork:</span>
                                            <button type="button" id="clearDesignBtn" class="text-[11px] font-mono font-extrabold text-[#E53E2E] hover:underline cursor-pointer">
                                                Clear Design
                                            </button>
                                        </div>
                                        <div class="grid grid-cols-3 sm:grid-cols-4 gap-2">
                                            @foreach ($designsPayload as $index => $design)
                                                @php
                                                    $fallbackAccent = ['#E53E2E', '#27B5B0', '#111111'][$index % 3];
                                                    $fallbackJp = ['侍', '波', '音'][$index % 3];
                                                @endphp
                                                <button
                                                    type="button"
                                                    data-design-btn="{{ $design['id'] }}"
                                                    data-design-url="{{ $design['image_url'] }}"
                                                    data-design-title="{{ $design['title'] }}"
                                                    class="design-pill group rounded-xl border-[2.5px] border-[#111111] p-1.5 bg-[#FFFDF7] text-center transition-all cursor-pointer {{ ($initialDesign['id'] ?? null) === $design['id'] ? 'ring-2 ring-[#E53E2E] bg-[#FFD166] shadow-[3px_3px_0px_0px_#111111]' : 'hover:bg-[#E5E5E5]' }}"
                                                >
                                                    <div class="aspect-square bg-[#FFFDF7] rounded-lg border border-[#111111]/20 flex items-center justify-center overflow-hidden p-1">
                                                        <img
                                                            src="{{ $design['image_url'] }}"
                                                            alt="{{ $design['title'] }}"
                                                            class="w-full h-full object-contain"
                                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                                        />
                                                        <div style="display:none; background-color: {{ $fallbackAccent }};" class="w-9 h-9 rounded-full border-2 border-[#111111] items-center justify-center">
                                                            <span class="text-sm font-black text-[#FFFDF7]">{{ $fallbackJp }}</span>
                                                        </div>
                                                    </div>
                                                    <span class="block text-[10px] font-extrabold truncate mt-1">{{ $design['title'] }}</span>
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- 4. Print Style Options (Single vs Pattern + Scale Slider) -->
                            <div class="mt-5 pt-4 border-t-2 border-dashed border-[#111111]/25 space-y-3">
                                <label class="block font-extrabold text-xs uppercase tracking-wide">
                                    4. Print Style &amp; Size
                                </label>
                                <div class="grid grid-cols-2 gap-2.5">
                                    <button
                                        type="button"
                                        id="modeSingleBtn"
                                        class="mode-btn px-3 py-2 rounded-xl border-[2.5px] border-[#111111] font-extrabold text-xs bg-[#FFD166] shadow-[3px_3px_0px_0px_#111111] cursor-pointer"
                                    >
                                        Single Print
                                    </button>
                                    <button
                                        type="button"
                                        id="modePatternBtn"
                                        class="mode-btn px-3 py-2 rounded-xl border-[2.5px] border-[#111111] font-extrabold text-xs bg-[#FFFDF7] hover:bg-[#E5E5E5] cursor-pointer"
                                    >
                                        All-Over Pattern
                                    </button>
                                </div>

                                <div>
                                    <div class="flex items-center justify-between text-[11px] font-bold mb-1">
                                        <span>Design Scale / Zoom</span>
                                        <span id="sliderZoomLabel" class="font-mono font-extrabold text-[#E53E2E]">100%</span>
                                    </div>
                                    <input
                                        type="range"
                                        id="scaleSlider"
                                        min="0.25"
                                        max="3"
                                        step="0.05"
                                        value="1"
                                        class="w-full accent-[#E53E2E] cursor-pointer"
                                    />
                                </div>
                            </div>

                            <!-- 5. Quantity & Total -->
                            <div class="mt-5 pt-4 border-t-2 border-dashed border-[#111111]/25 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div>
                                    <label for="qtyInput" class="block font-extrabold text-[11px] uppercase mb-1">Quantity</label>
                                    <div class="inline-flex items-center rounded-xl border-[2.5px] border-[#111111] bg-[#FFFDF7] overflow-hidden shadow-[3px_3px_0px_0px_#111111]">
                                        <button type="button" id="qtyMinus" class="px-3 py-1.5 font-mono font-extrabold hover:bg-[#E5E5E5] cursor-pointer">−</button>
                                        <input type="number" name="qty" id="qtyInput" value="1" min="1" max="50" class="w-11 text-center font-mono font-extrabold text-sm focus:outline-none bg-transparent">
                                        <button type="button" id="qtyPlus" class="px-3 py-1.5 font-mono font-extrabold hover:bg-[#E5E5E5] cursor-pointer">+</button>
                                    </div>
                                </div>

                                <div class="sm:text-right">
                                    <span class="block text-[11px] font-extrabold uppercase text-[#111111]/70">Line Total</span>
                                    <span class="font-mono text-2xl sm:text-3xl font-extrabold text-[#111111]">
                                        <span id="lineTotalDisplay">{{ number_format((float) ($initialVariant['unit_price'] ?? $baseProduct->base_price), 0) }}</span>
                                        <span class="text-sm">MAD</span>
                                    </span>
                                </div>
                            </div>

                            <div class="mt-5">
                                <x-comic-button type="submit" variant="crimson" size="lg" class="w-full">
                                    Add Custom Piece to Cart →
                                </x-comic-button>
                                <p class="text-center font-mono text-[11px] font-bold text-[#111111]/65 mt-2.5">
                                    Cash on Delivery • Free size exchange if unworn
                                </p>
                            </div>
                        </x-comic-card>
                    </form>
                </div>
            </div>

            <!-- Related Products -->
            @if ($relatedProducts->isNotEmpty())
                <div class="mt-14">
                    <h2 class="font-display text-4xl text-[#111111] mb-5">More Canvases to Ink</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach ($relatedProducts as $related)
                            <x-product-card :product="$related" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const variants = @json($variantsPayload);
        const defaultPrice = {{ (float) $baseProduct->base_price }};
        const hasRealMockup = @json($hasRealMockup);

        let selectedColor = variants.length ? variants[0].color_name : '';
        let selectedColorHex = variants.length ? variants[0].color_hex : '#27B5B0';
        let selectedSize = variants.length ? variants[0].size : 'M';
        let currentUnitPrice = variants.length ? variants[0].unit_price : defaultPrice;

        // Design transform state
        let designMode = 'single'; // 'single' | 'pattern'
        let designScale = 1;
        let offsetX = 0; // SVG viewBox units (400x400)
        let offsetY = 0;
        // Only auto-show a design if the user explicitly picked one (?design=ID) or uploads their own
        let currentDesignHref = '';
        const initialDesignUrl = @json($initialDesign['image_url'] ?? '');
        const initialDesignTitle = @json($initialDesign['title'] ?? '');

        const sizeScaleMap = {
            'S': 0.90,
            'M': 0.96,
            'L': 1.02,
            'XL': 1.08,
            'One Size': 1.00,
        };

        // DOM refs
        const variantIdInput = document.getElementById('variantIdInput');
        const designIdInput = document.getElementById('designIdInput');
        const designModeInput = document.getElementById('designModeInput');
        const designScaleInput = document.getElementById('designScaleInput');
        const designOffsetXInput = document.getElementById('designOffsetXInput');
        const designOffsetYInput = document.getElementById('designOffsetYInput');

        const selectedColorName = document.getElementById('selectedColorName');
        const selectedSizeName = document.getElementById('selectedSizeName');
        const stageSizeBadge = document.getElementById('stageSizeBadge');
        const unitPriceDisplay = document.getElementById('unitPriceDisplay');
        const lineTotalDisplay = document.getElementById('lineTotalDisplay');
        const qtyInput = document.getElementById('qtyInput');

        const garmentBodyFill = document.getElementById('garmentBodyFill');
        const capBrimFill = document.getElementById('capBrimFill');
        const svgGarmentWrapper = document.getElementById('svgGarmentWrapper');
        const realMockupImg = document.getElementById('realMockupImg');
        const svgGarmentStage = document.getElementById('svgGarmentStage');

        const singleDesignImage = document.getElementById('singleDesignImage');
        const patternOverlayRect = document.getElementById('patternOverlayRect');
        const patternDesignImage = document.getElementById('patternDesignImage');
        const designTilePattern = document.getElementById('designTilePattern');
        const printGuideRect = document.getElementById('printGuideRect');
        const toggleGuide = document.getElementById('toggleGuide');

        const zoomReadout = document.getElementById('zoomReadout');
        const sliderZoomLabel = document.getElementById('sliderZoomLabel');
        const scaleSlider = document.getElementById('scaleSlider');
        const designModeReadout = document.getElementById('designModeReadout');
        const selectedDesignLabel = document.getElementById('selectedDesignLabel');
        const customDesignInput = document.getElementById('customDesignInput');
        const uploadFileName = document.getElementById('uploadFileName');
        const previewStage = document.getElementById('previewStage');

        function updateTotals() {
            const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));
            qtyInput.value = qty;
            unitPriceDisplay.textContent = Math.round(currentUnitPrice).toLocaleString();
            lineTotalDisplay.textContent = Math.round(currentUnitPrice * qty).toLocaleString();
        }

        function applyDesignTransform() {
            const hasDesign = Boolean(currentDesignHref);
            const pct = Math.round(designScale * 100) + '%';

            zoomReadout.textContent = pct;
            sliderZoomLabel.textContent = pct;
            scaleSlider.value = designScale;

            designModeInput.value = designMode;
            designScaleInput.value = designScale.toFixed(2);
            designOffsetXInput.value = offsetX.toFixed(1);
            designOffsetYInput.value = offsetY.toFixed(1);

            if (!hasDesign) {
                singleDesignImage.classList.add('hidden');
                patternOverlayRect.classList.add('hidden');
                return;
            }

            singleDesignImage.setAttribute('href', currentDesignHref);
            patternDesignImage.setAttribute('href', currentDesignHref);

            if (designMode === 'pattern') {
                singleDesignImage.classList.add('hidden');
                patternOverlayRect.classList.remove('hidden');

                const tile = Math.max(28, Math.min(200, 88 * designScale));
                const pad = tile * 0.08;
                designTilePattern.setAttribute('width', tile);
                designTilePattern.setAttribute('height', tile);
                designTilePattern.setAttribute('x', offsetX % tile);
                designTilePattern.setAttribute('y', offsetY % tile);
                patternDesignImage.setAttribute('x', pad);
                patternDesignImage.setAttribute('y', pad);
                patternDesignImage.setAttribute('width', tile - pad * 2);
                patternDesignImage.setAttribute('height', tile - pad * 2);
                designModeReadout.textContent = 'MODE: ALL-OVER PATTERN';
            } else {
                patternOverlayRect.classList.add('hidden');
                singleDesignImage.classList.remove('hidden');

                const size = 140 * designScale;
                const x = 200 - size / 2 + offsetX;
                const y = 190 - size / 2 + offsetY;
                singleDesignImage.setAttribute('width', size);
                singleDesignImage.setAttribute('height', size);
                singleDesignImage.setAttribute('x', x);
                singleDesignImage.setAttribute('y', y);
                designModeReadout.textContent = 'MODE: SINGLE PRINT';
            }
        }

        function setMode(mode) {
            designMode = mode;
            const singleBtn = document.getElementById('modeSingleBtn');
            const patternBtn = document.getElementById('modePatternBtn');

            const isSingle = mode === 'single';
            singleBtn.classList.toggle('bg-[#FFD166]', isSingle);
            singleBtn.classList.toggle('shadow-[3px_3px_0px_0px_#111111]', isSingle);
            singleBtn.classList.toggle('bg-[#FFFDF7]', !isSingle);

            patternBtn.classList.toggle('bg-[#27B5B0]', !isSingle);
            patternBtn.classList.toggle('shadow-[3px_3px_0px_0px_#111111]', !isSingle);
            patternBtn.classList.toggle('bg-[#FFFDF7]', isSingle);

            applyDesignTransform();
        }

        function resolveVariant() {
            if (!variants.length) return;
            let match = variants.find(v => v.color_name === selectedColor && v.size === selectedSize);
            if (!match) {
                match = variants.find(v => v.color_name === selectedColor) || variants[0];
                selectedSize = match.size;
            }
            variantIdInput.value = match.id;
            currentUnitPrice = match.unit_price;
            selectedColorHex = match.color_hex || selectedColorHex;

            if (selectedColorName) selectedColorName.textContent = match.color_name;
            if (selectedSizeName) selectedSizeName.textContent = match.size;
            if (stageSizeBadge) stageSizeBadge.textContent = 'SIZE: ' + match.size;

            // Change SVG garment color immediately!
            if (garmentBodyFill) garmentBodyFill.setAttribute('fill', selectedColorHex);
            if (capBrimFill) capBrimFill.setAttribute('fill', selectedColorHex);

            // Change garment preview size visibly!
            const sScale = sizeScaleMap[match.size] ?? 1;
            if (svgGarmentWrapper) {
                svgGarmentWrapper.style.transform = `scale(${sScale})`;
            }

            // If real PNG mockup exists, update it too
            if (hasRealMockup && realMockupImg && !realMockupImg.classList.contains('hidden')) {
                realMockupImg.src = match.image_url;
            }

            // Style pills
            document.querySelectorAll('.color-pill').forEach(btn => {
                const active = btn.dataset.colorBtn === match.color_name;
                btn.classList.toggle('bg-[#FFD166]', active);
                btn.classList.toggle('shadow-[3px_3px_0px_0px_#111111]', active);
                btn.classList.toggle('bg-[#FFFDF7]', !active);
            });
            document.querySelectorAll('.size-pill').forEach(btn => {
                const active = btn.dataset.sizeBtn === match.size;
                btn.classList.toggle('bg-[#27B5B0]', active);
                btn.classList.toggle('shadow-[3px_3px_0px_0px_#111111]', active);
                btn.classList.toggle('bg-[#FFFDF7]', !active);
            });

            updateTotals();
        }

        // Color & Size listeners
        document.querySelectorAll('.color-pill').forEach(btn => {
            btn.addEventListener('click', () => {
                selectedColor = btn.dataset.colorBtn;
                selectedColorHex = btn.dataset.colorHex;
                resolveVariant();
            });
        });

        document.querySelectorAll('.size-pill').forEach(btn => {
            btn.addEventListener('click', () => {
                selectedSize = btn.dataset.sizeBtn;
                resolveVariant();
            });
        });

        // Mode buttons
        document.getElementById('modeSingleBtn')?.addEventListener('click', () => setMode('single'));
        document.getElementById('modePatternBtn')?.addEventListener('click', () => setMode('pattern'));

        // Zoom buttons + slider
        function setZoom(next) {
            designScale = Math.max(0.25, Math.min(3, Math.round(next * 100) / 100));
            applyDesignTransform();
        }
        document.getElementById('zoomInBtn')?.addEventListener('click', () => setZoom(designScale + 0.15));
        document.getElementById('zoomOutBtn')?.addEventListener('click', () => setZoom(designScale - 0.15));
        document.getElementById('resetTransformBtn')?.addEventListener('click', () => {
            offsetX = 0;
            offsetY = 0;
            setZoom(1);
        });
        scaleSlider?.addEventListener('input', (e) => setZoom(parseFloat(e.target.value)));

        // Mouse wheel zoom directly on preview stage
        previewStage?.addEventListener('wheel', (e) => {
            if (!currentDesignHref) return;
            e.preventDefault();
            const delta = e.deltaY < 0 ? 0.1 : -0.1;
            setZoom(designScale + delta);
        }, { passive: false });

        // Drag artwork anywhere inside the product (clipped strictly by garmentClip)
        let isDragging = false;
        let dragStartX = 0;
        let dragStartY = 0;
        let startOffsetX = 0;
        let startOffsetY = 0;

        previewStage?.addEventListener('pointerdown', (e) => {
            if (e.target.closest('button') || !currentDesignHref) return;
            isDragging = true;
            dragStartX = e.clientX;
            dragStartY = e.clientY;
            startOffsetX = offsetX;
            startOffsetY = offsetY;
            previewStage.setPointerCapture(e.pointerId);
        });

        previewStage?.addEventListener('pointermove', (e) => {
            if (!isDragging) return;
            const rect = svgGarmentStage.getBoundingClientRect();
            const ratio = rect.width ? (400 / rect.width) : 1;
            offsetX = Math.max(-180, Math.min(180, startOffsetX + (e.clientX - dragStartX) * ratio));
            offsetY = Math.max(-180, Math.min(180, startOffsetY + (e.clientY - dragStartY) * ratio));
            applyDesignTransform();
        });

        ['pointerup', 'pointercancel'].forEach(ev => {
            previewStage?.addEventListener(ev, () => {
                isDragging = false;
            });
        });

        // Qty buttons
        document.getElementById('qtyMinus')?.addEventListener('click', () => {
            qtyInput.value = Math.max(1, parseInt(qtyInput.value || '1', 10) - 1);
            updateTotals();
        });
        document.getElementById('qtyPlus')?.addEventListener('click', () => {
            qtyInput.value = Math.min(50, parseInt(qtyInput.value || '1', 10) + 1);
            updateTotals();
        });
        qtyInput?.addEventListener('change', updateTotals);

        // Print guide toggle
        toggleGuide?.addEventListener('change', () => {
            printGuideRect?.classList.toggle('hidden', !toggleGuide.checked);
        });

        // Gallery selection
        function highlightDesignBtn(id) {
            document.querySelectorAll('.design-pill').forEach(btn => {
                const active = String(btn.dataset.designBtn) === String(id);
                btn.classList.toggle('ring-2', active);
                btn.classList.toggle('ring-[#E53E2E]', active);
                btn.classList.toggle('bg-[#FFD166]', active);
                btn.classList.toggle('shadow-[3px_3px_0px_0px_#111111]', active);
                btn.classList.toggle('bg-[#FFFDF7]', !active);
            });
        }

        // Build a crisp inline SVG data URI emblem when a sample artwork PNG isn't uploaded yet
        function makeEmblemDataUri(char, bg) {
            const svg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 120"><circle cx="60" cy="60" r="52" fill="${bg}" stroke="#111111" stroke-width="6"/><text x="60" y="76" font-size="54" font-weight="900" font-family="sans-serif" fill="#FFFDF7" text-anchor="middle">${char}</text></svg>`;
            return 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
        }

        function setDesignSource(url, title, fallbackChar, fallbackColor) {
            if (!url) {
                currentDesignHref = '';
                selectedDesignLabel.textContent = 'No Design';
                applyDesignTransform();
                return;
            }
            const probe = new Image();
            probe.onload = () => {
                currentDesignHref = url;
                selectedDesignLabel.textContent = title || 'Custom Design';
                applyDesignTransform();
            };
            probe.onerror = () => {
                if (fallbackChar) {
                    currentDesignHref = makeEmblemDataUri(fallbackChar, fallbackColor || '#E53E2E');
                    selectedDesignLabel.textContent = title || 'Sample Emblem';
                } else {
                    currentDesignHref = '';
                    selectedDesignLabel.textContent = 'No Design';
                }
                applyDesignTransform();
            };
            probe.src = url;
        }

        document.querySelectorAll('.design-pill').forEach((btn, idx) => {
            const chars = ['侍', '波', '音'];
            const colors = ['#E53E2E', '#27B5B0', '#111111'];
            btn.addEventListener('click', () => {
                designIdInput.value = btn.dataset.designBtn;
                if (customDesignInput) customDesignInput.value = '';
                uploadFileName.textContent = 'Transparent PNG looks cleanest on fabric!';
                highlightDesignBtn(btn.dataset.designBtn);
                setDesignSource(btn.dataset.designUrl, btn.dataset.designTitle, chars[idx % 3], colors[idx % 3]);
            });
        });

        document.getElementById('clearDesignBtn')?.addEventListener('click', () => {
            designIdInput.value = '';
            if (customDesignInput) customDesignInput.value = '';
            uploadFileName.textContent = 'Transparent PNG looks cleanest on fabric!';
            currentDesignHref = '';
            selectedDesignLabel.textContent = 'No Design';
            highlightDesignBtn('');
            applyDesignTransform();
        });

        // Custom file upload preview (immediately usable for drag, zoom, and pattern!)
        customDesignInput?.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (!file) return;
            designIdInput.value = '';
            highlightDesignBtn('');
            uploadFileName.textContent = 'Selected: ' + file.name;
            selectedDesignLabel.textContent = file.name;

            const reader = new FileReader();
            reader.onload = (ev) => {
                currentDesignHref = ev.target.result;
                offsetX = 0;
                offsetY = 0;
                applyDesignTransform();
            };
            reader.readAsDataURL(file);
        });

        // Hide real mockup wrapper if no image exists so SVG stage is full size
        if (hasRealMockup) {
            svgGarmentWrapper.classList.add('hidden');
        }

        resolveVariant();
        if (initialDesignUrl) {
            setDesignSource(initialDesignUrl, initialDesignTitle, '侍', '#E53E2E');
        } else {
            applyDesignTransform();
        }
        updateTotals();
    })();
</script>
@endpush
