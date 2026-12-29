<?php

namespace App\Support;

use Illuminate\Support\Str;

class ProductSvg
{
    /**
     * Resolve normalized product category key.
     */
    public static function resolveCategory(?string $category, ?string $imagePath = null): string
    {
        $known = [
            'tshirt', 'hoodie', 'sweatshirt', 'jacket', 'tote', 'backpack',
            'mug', 'bottle', 'coaster', 'poster', 'sticker', 'notebook',
            'cap', 'hat', 'beanie', 'socks', 'shoes', 'mask',
            'phone-case', 'laptop-sleeve', 'mousepad', 'pillow', 'apron', 'keychain',
        ];

        $cat = strtolower((string) $category);
        if (in_array($cat, $known, true)) {
            return $cat;
        }

        $haystack = strtolower((string) $imagePath);
        foreach ($known as $key) {
            if (Str::contains($haystack, $key)) {
                return $key;
            }
        }

        return 'tshirt';
    }

    /**
     * Pick a garment fill color matching the product's filename or name.
     */
    public static function resolveColor(?string $imagePath = null, ?string $name = null): string
    {
        $haystack = strtolower((string) $imagePath . ' ' . (string) $name);

        if (Str::contains($haystack, ['teal', 'aqua', 'cyan'])) {
            return '#27B5B0';
        }
        if (Str::contains($haystack, ['navy', 'midnight', 'cobalt'])) {
            return '#1D3557';
        }
        if (Str::contains($haystack, ['sky', 'ice', 'blue'])) {
            return '#4EA8DE';
        }
        if (Str::contains($haystack, ['mint', 'sage', 'green', 'matcha'])) {
            return '#52B788';
        }
        if (Str::contains($haystack, ['red', 'crimson', 'scarlet'])) {
            return '#E53E2E';
        }
        if (Str::contains($haystack, ['coral', 'salmon', 'peach'])) {
            return '#FF7B7B';
        }
        if (Str::contains($haystack, ['pink', 'rose', 'sakura'])) {
            return '#F48FB1';
        }
        if (Str::contains($haystack, ['orange', 'tangerine', 'sunset'])) {
            return '#F77F00';
        }
        if (Str::contains($haystack, ['yellow', 'mustard', 'gold'])) {
            return '#FFD166';
        }
        if (Str::contains($haystack, ['lavender', 'lilac'])) {
            return '#B8A1D9';
        }
        if (Str::contains($haystack, ['black', 'shadow', 'ink', 'dark', 'charcoal'])) {
            return '#222222';
        }
        if (Str::contains($haystack, ['gray', 'grey', 'slate'])) {
            return '#D4D4D4';
        }

        return '#FFFDF7';
    }

    /**
     * SVG clipPath / silhouette body path in a 400x400 viewBox.
     */
    public static function bodyPath(string $category): string
    {
        return match ($category) {
            'hoodie' => 'M133 78 C133 50 163 36 200 36 C237 36 267 50 267 78 L328 118 L362 240 L308 260 L287 180 L287 344 L113 344 L113 180 L92 260 L38 240 L72 118 Z',
            'sweatshirt' => 'M140 76 L72 112 L34 246 L86 264 L108 178 L108 334 L292 334 L292 178 L314 264 L366 246 L328 112 L260 76 C246 96 226 106 200 106 C174 106 154 96 140 76 Z',
            'jacket' => 'M142 74 L74 106 L34 248 L88 266 L112 176 L112 338 L288 338 L288 176 L312 266 L366 248 L326 106 L258 74 L200 94 Z',
            'tote' => 'M86 140 L314 140 L297 348 L103 348 Z',
            'backpack' => 'M106 140 C106 86 148 56 200 56 C252 56 294 86 294 140 V320 C294 338 280 352 262 352 H138 C120 352 106 338 106 320 Z',
            'mug' => 'M76 112 L276 112 L276 286 C276 300 264 312 250 312 L102 312 C88 312 76 300 76 286 Z',
            'bottle' => 'M152 94 H248 L264 138 V328 C264 342 252 354 238 354 H162 C148 354 136 342 136 328 V138 Z',
            'coaster' => 'M200 66 A134 134 0 1 0 200 334 A134 134 0 1 0 200 66 Z',
            'poster' => 'M86 44 L314 44 L314 356 L86 356 Z',
            'notebook' => 'M108 56 H298 C312 56 322 66 322 80 V326 C322 340 312 350 298 350 H108 Z',
            'sticker' => 'M200 46 L246 98 L314 82 L308 152 L362 198 L308 244 L314 314 L246 298 L200 350 L154 298 L86 314 L92 244 L38 198 L92 152 L86 82 L154 98 Z',
            'cap' => 'M72 226 C72 140 126 92 200 92 C274 92 328 140 328 226 Z',
            'hat' => 'M106 196 C112 108 150 76 200 76 C250 76 288 108 294 196 Z',
            'beanie' => 'M94 256 C94 136 140 76 200 76 C260 76 306 136 306 256 Z',
            'socks' => 'M138 56 H226 V228 L296 278 C314 292 318 320 302 338 C286 354 258 354 238 340 L146 274 C138 266 138 256 138 244 Z',
            'shoes' => 'M62 264 L78 152 L148 152 L192 206 L312 232 C338 238 354 258 350 282 L58 282 C54 276 56 268 62 264 Z',
            'mask' => 'M82 144 C138 112 262 112 318 144 L306 258 C246 296 154 296 94 258 Z',
            'phone-case' => 'M122 44 H278 C294 44 306 56 306 72 V328 C306 344 294 356 278 356 H122 C106 356 94 344 94 328 V72 C94 56 106 44 122 44 Z',
            'laptop-sleeve' => 'M48 102 H352 C362 102 370 110 370 120 V296 C370 306 362 314 352 314 H48 C38 314 30 306 30 296 V120 C30 110 38 102 48 102 Z',
            'mousepad' => 'M38 122 H362 C376 122 384 130 384 144 V268 C384 282 376 290 362 290 H38 C24 290 16 282 16 268 V144 C16 130 24 122 38 122 Z',
            'pillow' => 'M74 74 Q200 92 326 74 Q308 200 326 326 Q200 308 74 326 Q92 200 74 74 Z',
            'apron' => 'M144 94 H256 L262 178 L310 198 L320 350 H80 L90 198 L138 178 Z',
            'keychain' => 'M132 146 H268 C286 146 300 160 300 178 V308 C300 326 286 340 268 340 H132 C114 340 100 326 100 308 V178 C100 160 114 146 132 146 Z',
            default => 'M140 72 L66 112 L38 186 L92 210 L110 162 L110 330 L290 330 L290 162 L308 210 L362 186 L334 112 L260 72 C246 92 226 104 200 104 C174 104 154 92 140 72 Z',
        };
    }

    /**
     * All Redbubble-style categories supported in shop, admin, and customizer.
     *
     * @return array<string, string>
     */
    public static function categories(): array
    {
        return [
            'tshirt' => 'T-Shirt',
            'hoodie' => 'Hoodie',
            'sweatshirt' => 'Sweatshirt',
            'jacket' => 'Jacket',
            'tote' => 'Tote Bag',
            'backpack' => 'Backpack',
            'mug' => 'Mug',
            'bottle' => 'Water Bottle',
            'coaster' => 'Coaster',
            'poster' => 'Poster',
            'notebook' => 'Notebook',
            'sticker' => 'Die-Cut Sticker',
            'cap' => 'Cap',
            'hat' => 'Bucket Hat',
            'beanie' => 'Knit Beanie',
            'socks' => 'Socks',
            'shoes' => 'Sneakers',
            'mask' => 'Bavette Médicale',
            'phone-case' => 'Phone Case',
            'laptop-sleeve' => 'Laptop Sleeve',
            'mousepad' => 'Desk Mat',
            'pillow' => 'Throw Pillow',
            'apron' => 'Studio Apron',
            'keychain' => 'Keychain',
        ];
    }
}
