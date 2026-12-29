<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('shop.index')
                ->with('error', 'Your bag is empty! Pick a piece to customize first.');
        }

        $subtotal = collect($cart)->sum(fn (array $item) => (float) $item['line_total']);

        return view('checkout.index', compact('cart', 'subtotal'));
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('shop.index')
                ->with('error', 'Your bag is empty!');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', 'in:cod,card'],
        ]);

        $order = DB::transaction(function () use ($validated, $cart): Order {
            $total = collect($cart)->sum(fn (array $item) => (float) $item['line_total']);

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'customer_name' => $validated['customer_name'],
                'phone' => $validated['phone'],
                'city' => $validated['city'],
                'address' => $validated['address'],
                'notes' => $validated['notes'] ?? null,
                'payment_method' => $validated['payment_method'],
                'total' => round($total, 2),
                'status' => 'pending',
            ]);

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'base_product_id' => $item['base_product_id'],
                    'product_variant_id' => $item['variant_id'] ?? null,
                    'design_id' => $item['design_id'] ?? null,
                    'design_image_path' => $item['design_path'] ?? null,
                    'product_name' => $item['title'],
                    'size' => $item['size'],
                    'color_name' => $item['color'],
                    'quantity' => $item['qty'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['line_total'],
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()
            ->route('order.show', $order)
            ->with('success', "Order {$order->order_number} confirmed!");
    }
}
