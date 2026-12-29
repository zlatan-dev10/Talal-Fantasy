<?php

namespace App\Http\Controllers;

use App\Models\BaseProduct;
use App\Models\Design;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = session('cart', []);
        $subtotal = collect($cart)->sum(fn (array $item) => (float) $item['line_total']);

        return view('cart.index', compact('cart', 'subtotal'));
    }

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'base_product_id' => ['required', 'exists:base_products,id'],
            'variant_id' => ['nullable', 'exists:product_variants,id'],
            'design_id' => ['nullable', 'exists:designs,id'],
            'custom_design' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120'],
            'qty' => ['required', 'integer', 'min:1', 'max:50'],
            'design_mode' => ['nullable', 'in:single,pattern'],
            'design_scale' => ['nullable', 'numeric', 'min:0.2', 'max:4'],
            'design_offset_x' => ['nullable', 'numeric', 'min:-200', 'max:200'],
            'design_offset_y' => ['nullable', 'numeric', 'min:-200', 'max:200'],
        ]);

        $product = BaseProduct::findOrFail($validated['base_product_id']);
        $variant = ! empty($validated['variant_id'])
            ? ProductVariant::where('base_product_id', $product->id)->find($validated['variant_id'])
            : null;

        $designId = null;
        $designPath = null;
        $baseImage = $product->imagePathForColor($variant?->color_name);

        if ($request->hasFile('custom_design')) {
            $file = $request->file('custom_design');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/designs');

            if (! is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $file->move($destination, $filename);
            $designPath = 'uploads/designs/' . $filename;
        } elseif (! empty($validated['design_id'])) {
            $design = Design::where('is_public', true)
                ->where('approved', true)
                ->find($validated['design_id']);

            if ($design) {
                $designId = $design->id;
                $designPath = $design->image_path;
            }
        }

        $unitPrice = (float) $product->base_price + (float) ($variant?->price_adjustment ?? 0);
        $qty = (int) $validated['qty'];
        $size = $variant?->size ?? 'One Size';
        $color = $variant?->color_name ?? 'Default';

        $cart = session('cart', []);

        $designMode = $validated['design_mode'] ?? 'single';
        $designScale = (float) ($validated['design_scale'] ?? 1);
        $designOffsetX = (float) ($validated['design_offset_x'] ?? 0);
        $designOffsetY = (float) ($validated['design_offset_y'] ?? 0);

        // Group identical configurations
        $itemKey = md5(implode('|', [
            $product->id,
            $variant?->id ?? 0,
            $designId ?? 0,
            $designPath ?? '',
            $designMode,
            $designScale,
            $designOffsetX,
            $designOffsetY,
        ]));

        if (isset($cart[$itemKey])) {
            $cart[$itemKey]['qty'] = min(50, $cart[$itemKey]['qty'] + $qty);
            $cart[$itemKey]['line_total'] = round($cart[$itemKey]['qty'] * $cart[$itemKey]['unit_price'], 2);
        } else {
            $cart[$itemKey] = [
                'id' => $itemKey,
                'base_product_id' => $product->id,
                'variant_id' => $variant?->id,
                'design_id' => $designId,
                'design_path' => $designPath,
                'design_mode' => $designMode,
                'design_scale' => $designScale,
                'design_offset_x' => $designOffsetX,
                'design_offset_y' => $designOffsetY,
                'title' => $product->name,
                'slug' => $product->slug,
                'base_image' => $baseImage,
                'print_area' => $product->normalized_print_area,
                'size' => $size,
                'color' => $color,
                'qty' => $qty,
                'unit_price' => round($unitPrice, 2),
                'line_total' => round($unitPrice * $qty, 2),
            ];
        }

        session(['cart' => $cart]);

        return redirect()
            ->route('cart.index')
            ->with('success', "BOOM! Added {$product->name} ({$size} / {$color}) to your bag!");
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'qty' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        $cart = session('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty'] = (int) $validated['qty'];
            $cart[$id]['line_total'] = round($cart[$id]['qty'] * $cart[$id]['unit_price'], 2);
            session(['cart' => $cart]);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Cart quantity updated!');
    }

    public function destroy(string $id): RedirectResponse
    {
        $cart = session('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session(['cart' => $cart]);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Item removed from cart.');
    }
}
