<?php

namespace App\Http\Controllers;

use App\Models\BaseProduct;
use App\Models\Design;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(Request $request, BaseProduct $baseProduct): View
    {
        abort_unless($baseProduct->is_active, 404);

        $baseProduct->load('availableVariants');

        $designs = Design::query()
            ->where('is_public', true)
            ->where('approved', true)
            ->latest()
            ->get();

        $variantsPayload = $baseProduct->availableVariants->map(function ($variant) use ($baseProduct) {
            $imagePath = $baseProduct->imagePathForColor($variant->color_name);

            return [
                'id' => $variant->id,
                'size' => $variant->size,
                'color_name' => $variant->color_name,
                'color_hex' => $variant->color_hex,
                'price_adjustment' => (float) $variant->price_adjustment,
                'unit_price' => (float) $baseProduct->base_price + (float) $variant->price_adjustment,
                'image_path' => $imagePath,
                'image_url' => asset($imagePath),
            ];
        })->values();

        $designsPayload = $designs->map(function (Design $design) {
            return [
                'id' => $design->id,
                'title' => $design->title,
                'artist_name' => $design->artist_name,
                'image_path' => $design->image_path,
                'image_url' => $design->image_url,
            ];
        })->values();

        $selectedDesignId = $request->integer('design') ?: null;

        $relatedProducts = BaseProduct::query()
            ->where('is_active', true)
            ->where('id', '!=', $baseProduct->id)
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('product.show', compact(
            'baseProduct',
            'designs',
            'variantsPayload',
            'designsPayload',
            'selectedDesignId',
            'relatedProducts'
        ));
    }
}
