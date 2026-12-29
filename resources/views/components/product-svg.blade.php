@props([
    'category' => 'tshirt',
    'color' => '#FFFDF7',
    'class' => 'w-full h-full',
    'strokeWidth' => 8,
])

@php
    $bodyPath = \App\Support\ProductSvg::bodyPath($category);
@endphp

<svg viewBox="0 0 400 400" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes->merge(['class' => $class]) }} aria-hidden="true">
    {{-- Back/Outer details --}}
    @if ($category === 'tote')
        <path d="M140 140 V92 C140 58 168 44 200 44 C232 44 260 58 260 92 V140" fill="none" stroke="#111111" stroke-width="{{ $strokeWidth + 2 }}" stroke-linecap="round"/>
    @elseif ($category === 'backpack')
        <path d="M162 60 C162 34 238 34 238 60" fill="none" stroke="#111111" stroke-width="{{ $strokeWidth + 2 }}" stroke-linecap="round"/>
    @elseif ($category === 'mug')
        <path d="M276 146 H316 C338 146 352 166 352 194 C352 222 338 242 316 242 H276" fill="none" stroke="#111111" stroke-width="{{ $strokeWidth + 6 }}" stroke-linecap="round"/>
    @elseif ($category === 'cap')
        <path d="M52 226 C52 226 180 212 356 240 C362 243 360 266 334 272 C254 292 72 274 52 246 Z" fill="{{ $color }}" stroke="#111111" stroke-width="{{ $strokeWidth }}" stroke-linejoin="round"/>
    @elseif ($category === 'hat')
        <path d="M58 196 H342 L366 254 C286 276 114 276 34 254 Z" fill="{{ $color }}" stroke="#111111" stroke-width="{{ $strokeWidth }}" stroke-linejoin="round"/>
    @elseif ($category === 'beanie')
        <circle cx="200" cy="64" r="24" fill="{{ $color }}" stroke="#111111" stroke-width="{{ $strokeWidth }}"/>
    @elseif ($category === 'mask')
        <path d="M84 152 C38 152 38 246 96 248" fill="none" stroke="#111111" stroke-width="{{ $strokeWidth + 1 }}" stroke-linecap="round"/>
        <path d="M316 152 C362 152 362 246 304 248" fill="none" stroke="#111111" stroke-width="{{ $strokeWidth + 1 }}" stroke-linecap="round"/>
    @elseif ($category === 'apron')
        <path d="M150 94 C150 42 250 42 250 94" fill="none" stroke="#111111" stroke-width="{{ $strokeWidth }}" stroke-linecap="round"/>
        <path d="M84 198 H42 M316 198 H358" stroke="#111111" stroke-width="{{ $strokeWidth }}" stroke-linecap="round"/>
    @elseif ($category === 'bottle')
        <rect x="160" y="48" width="80" height="46" rx="10" fill="#111111" stroke="#111111" stroke-width="{{ $strokeWidth }}"/>
        <path d="M174 48 C174 28 226 28 226 48" fill="none" stroke="#111111" stroke-width="{{ $strokeWidth }}" stroke-linecap="round"/>
    @elseif ($category === 'keychain')
        <circle cx="200" cy="80" r="34" fill="none" stroke="#111111" stroke-width="{{ $strokeWidth + 2 }}"/>
        <path d="M200 114 V146" stroke="#111111" stroke-width="{{ $strokeWidth + 1 }}" stroke-linecap="round"/>
    @endif

    {{-- Main Body Fill + Outline --}}
    <path d="{{ $bodyPath }}" fill="{{ $color }}" stroke="#111111" stroke-width="{{ $strokeWidth }}" stroke-linejoin="round"/>

    {{-- Foreground Details --}}
    @if ($category === 'hoodie')
        <path d="M148 88 C162 114 238 114 252 88" fill="none" stroke="#111111" stroke-width="6" stroke-linecap="round"/>
        <path d="M140 246 H260 L252 308 H148 Z" fill="rgba(17,17,17,0.08)" stroke="#111111" stroke-width="6" stroke-linejoin="round"/>
        <path d="M176 114 V166 M224 114 V166" stroke="#111111" stroke-width="5.5" stroke-linecap="round"/>
    @elseif ($category === 'sweatshirt')
        <path d="M140 76 C154 96 174 106 200 106 C226 106 246 96 260 76" fill="none" stroke="#111111" stroke-width="6.5" stroke-linecap="round"/>
        <path d="M108 310 H292" stroke="#111111" stroke-width="5"/>
        <path d="M40 226 L90 244 M360 226 L310 244" stroke="#111111" stroke-width="5"/>
    @elseif ($category === 'jacket')
        <path d="M200 94 V338" stroke="#111111" stroke-width="6"/>
        <path d="M142 74 L178 124 L200 94 L222 124 L258 74" fill="rgba(17,17,17,0.08)" stroke="#111111" stroke-width="6" stroke-linejoin="round"/>
        <circle cx="184" cy="160" r="5" fill="#111111"/><circle cx="184" cy="204" r="5" fill="#111111"/><circle cx="184" cy="248" r="5" fill="#111111"/>
    @elseif ($category === 'tote')
        <path d="M96 174 H304" stroke="#111111" stroke-width="4.5" stroke-dasharray="10 8"/>
    @elseif ($category === 'backpack')
        <rect x="132" y="232" width="136" height="92" rx="18" fill="rgba(17,17,17,0.08)" stroke="#111111" stroke-width="6"/>
        <path d="M148 258 H252" stroke="#111111" stroke-width="5" stroke-linecap="round"/>
    @elseif ($category === 'mug')
        <ellipse cx="176" cy="112" rx="100" ry="22" fill="#E5E5E5" stroke="#111111" stroke-width="7"/>
    @elseif ($category === 'coaster')
        <circle cx="200" cy="200" r="108" fill="none" stroke="#111111" stroke-width="4" stroke-dasharray="10 8"/>
    @elseif ($category === 'poster')
        <rect x="108" y="66" width="184" height="268" fill="rgba(17,17,17,0.04)" stroke="#111111" stroke-width="3.5" stroke-dasharray="9 6"/>
        <path d="M142 268 L184 206 L216 244 L244 218 L266 268 Z" fill="#27B5B0" opacity="0.6" stroke="#111111" stroke-width="4" stroke-linejoin="round"/>
        <circle cx="168" cy="138" r="20" fill="#FFD166" stroke="#111111" stroke-width="4"/>
    @elseif ($category === 'notebook')
        @foreach ([92, 130, 168, 206, 244, 282, 320] as $ry)
            <rect x="88" y="{{ $ry - 8 }}" width="36" height="16" rx="8" fill="#FFFDF7" stroke="#111111" stroke-width="6"/>
        @endforeach
        <path d="M278 56 V350" stroke="#111111" stroke-width="4" opacity="0.35"/>
    @elseif ($category === 'cap')
        <circle cx="200" cy="92" r="10" fill="#111111"/>
        <path d="M200 92 V226" stroke="#111111" stroke-width="3.5" opacity="0.35"/>
    @elseif ($category === 'hat')
        <path d="M108 176 Q200 186 292 176" stroke="#111111" stroke-width="5" stroke-linecap="round"/>
        <path d="M76 232 Q200 250 324 232" stroke="#111111" stroke-width="4" stroke-dasharray="8 6"/>
    @elseif ($category === 'beanie')
        <rect x="84" y="236" width="232" height="58" rx="16" fill="{{ $color }}" stroke="#111111" stroke-width="{{ $strokeWidth }}"/>
        <path d="M132 236 V294 M168 236 V294 M200 236 V294 M232 236 V294 M268 236 V294" stroke="#111111" stroke-width="4" opacity="0.5"/>
    @elseif ($category === 'socks')
        <path d="M138 98 H226" stroke="#111111" stroke-width="7"/>
        <path d="M138 118 H226" stroke="#111111" stroke-width="4" stroke-dasharray="8 6"/>
        <path d="M254 248 C230 264 216 292 224 328" fill="none" stroke="#111111" stroke-width="6" stroke-linecap="round"/>
        <path d="M138 232 C164 232 182 248 182 276" fill="none" stroke="#111111" stroke-width="5" stroke-linecap="round"/>
    @elseif ($category === 'shoes')
        <path d="M58 282 H350 V308 C350 318 342 326 332 326 H76 C66 326 58 318 58 308 Z" fill="#FFFDF7" stroke="#111111" stroke-width="8" stroke-linejoin="round"/>
        <path d="M168 182 L192 168 M188 202 L212 188 M212 216 L236 204" stroke="#111111" stroke-width="6" stroke-linecap="round"/>
        <path d="M286 226 C272 248 278 274 294 282" fill="none" stroke="#111111" stroke-width="5"/>
    @elseif ($category === 'mask')
        <path d="M98 176 Q200 164 302 176" stroke="#111111" stroke-width="4" stroke-linecap="round" opacity="0.55"/>
        <path d="M98 208 Q200 198 302 208" stroke="#111111" stroke-width="4" stroke-linecap="round" opacity="0.55"/>
        <path d="M104 238 Q200 228 296 238" stroke="#111111" stroke-width="4" stroke-linecap="round" opacity="0.55"/>
        <path d="M166 132 H234" stroke="#111111" stroke-width="6" stroke-linecap="round"/>
    @elseif ($category === 'phone-case')
        <rect x="118" y="68" width="68" height="84" rx="14" fill="#111111" opacity="0.9"/>
        <circle cx="138" cy="92" r="11" fill="#E5E5E5" stroke="#111111" stroke-width="3"/>
        <circle cx="164" cy="126" r="11" fill="#E5E5E5" stroke="#111111" stroke-width="3"/>
        <circle cx="166" cy="92" r="5" fill="#FFD166"/>
    @elseif ($category === 'pillow')
        <path d="M96 96 Q200 112 304 96 Q288 200 304 304 Q200 288 96 304 Q112 200 96 96 Z" fill="rgba(17,17,17,0.04)" stroke="#111111" stroke-width="3.5" stroke-dasharray="10 8"/>
    @elseif ($category === 'laptop-sleeve')
        <path d="M44 134 H356" stroke="#111111" stroke-width="6"/>
        <rect x="310" y="124" width="28" height="20" rx="4" fill="#FFD166" stroke="#111111" stroke-width="4"/>
    @elseif ($category === 'mousepad')
        <rect x="34" y="138" width="332" height="136" rx="12" fill="none" stroke="#111111" stroke-width="3.5" stroke-dasharray="10 8"/>
    @elseif ($category === 'sticker')
        <path d="M200 68 L236 112 L292 98 L288 156 L332 198 L288 240 L292 298 L236 284 L200 328 L164 284 L108 298 L112 240 L68 198 L112 156 L108 98 L164 112 Z" fill="none" stroke="#FFFDF7" stroke-width="8"/>
        <path d="M168 182 L200 218 L244 166" fill="none" stroke="#111111" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/>
    @elseif ($category === 'bottle')
        <path d="M142 150 H258" stroke="#111111" stroke-width="5"/>
        <path d="M164 172 V320" stroke="#FFFDF7" stroke-width="7" stroke-linecap="round" opacity="0.45"/>
    @elseif ($category === 'apron')
        <rect x="144" y="232" width="112" height="72" rx="6" fill="rgba(17,17,17,0.08)" stroke="#111111" stroke-width="6"/>
        <path d="M138 178 H262" stroke="#111111" stroke-width="4.5" stroke-dasharray="9 6"/>
    @elseif ($category === 'keychain')
        <circle cx="200" cy="176" r="10" fill="#FFFDF7" stroke="#111111" stroke-width="5"/>
    @else
        <path d="M140 72 C154 92 174 104 200 104 C226 104 246 92 260 72" fill="none" stroke="#111111" stroke-width="6.5" stroke-linecap="round"/>
    @endif
</svg>
