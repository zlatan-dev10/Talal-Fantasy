@extends('layouts.app')

@section('title', 'Order ' . $order->order_number . ' — TALAL Fantasy')

@section('content')
    <section class="py-12 px-4 sm:px-6 lg:px-8 halftone-soft min-h-[75vh]">
        <div class="max-w-4xl mx-auto">
            <!-- Hand-drawn Confirmed Badge -->
            <div class="text-center mb-6 anim-pop">
                <div class="anim-badge-pulse inline-block px-5 py-2 rounded-xl bg-[#27B5B0] border-[2.5px] border-[#111111] shadow-[4px_4px_0px_0px_#111111] -rotate-2 mb-3">
                    <span class="font-display text-2xl sm:text-3xl text-[#111111] tracking-wider">★ ORDER CONFIRMED! ★</span>
                </div>
                <p class="font-bold text-base text-[#111111]/85">
                    Thank you, <span class="text-[#E53E2E] font-extrabold">{{ $order->customer_name }}</span>! Your custom pieces are queued for printing.
                </p>
            </div>

            <!-- Comic Receipt -->
            <x-comic-card padding="p-6 sm:p-8" class="relative">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b-[3px] border-dashed border-[#111111]">
                    <div>
                        <span class="block text-xs font-extrabold uppercase text-[#111111]/65">Order Number</span>
                        <span class="font-mono text-2xl sm:text-3xl font-extrabold text-[#111111]">{{ $order->order_number }}</span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 rounded-full bg-[#FFD166] border-[3px] border-[#111111] font-mono text-xs font-extrabold uppercase">
                            STATUS: {{ $order->status }}
                        </span>
                        <span class="px-3 py-1 rounded-full bg-[#E53E2E] text-[#FFFDF7] border-[3px] border-[#111111] font-mono text-xs font-extrabold uppercase">
                            {{ strtoupper($order->payment_method) }}
                        </span>
                    </div>
                </div>

                <!-- Shipping Details -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-6 border-b-[3px] border-dashed border-[#111111] text-sm font-bold">
                    <div>
                        <span class="block text-xs uppercase text-[#111111]/60 mb-1">Customer</span>
                        <p class="text-base font-extrabold">{{ $order->customer_name }}</p>
                        <p class="font-mono">{{ $order->phone }}</p>
                    </div>
                    <div>
                        <span class="block text-xs uppercase text-[#111111]/60 mb-1">Delivery Address</span>
                        <p class="font-extrabold">{{ $order->city }}</p>
                        <p>{{ $order->address }}</p>
                    </div>
                    @if ($order->notes)
                        <div class="sm:col-span-2 p-3 rounded-xl bg-[#FFD166]/35 border-2 border-[#111111]">
                            <span class="block text-xs uppercase text-[#111111]/70 mb-0.5">Notes</span>
                            <p>{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>

                <!-- Items -->
                <div class="py-6 space-y-4">
                    <h2 class="font-display text-3xl text-[#111111]">Receipt Items</h2>
                    @foreach ($order->items as $item)
                        <div class="flex items-center gap-4 p-3 rounded-xl border-[3px] border-[#111111] bg-[#FFFDF7]">
                            <div class="w-20 h-20 shrink-0 rounded-lg border-[2px] border-[#111111] overflow-hidden bg-[#FFFDF7]">
                                <x-design-overlay
                                    :base-image="$item->baseProduct?->imagePathForColor($item->color_name) ?? 'images/products/tshirt-teal.png'"
                                    :design-image="$item->design_image_path ?: $item->design?->image_path"
                                    :print-area="$item->baseProduct?->normalized_print_area ?? ['top' => 28, 'left' => 34, 'width' => 32, 'height' => 34]"
                                    :alt="$item->product_name"
                                />
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-extrabold text-base text-[#111111]">{{ $item->product_name }}</p>
                                <p class="font-mono text-xs font-bold text-[#111111]/70">
                                    {{ $item->size }} / {{ $item->color_name }} • Qty: {{ $item->quantity }} × {{ number_format((float) $item->unit_price, 0) }} MAD
                                </p>
                            </div>
                            <div class="font-mono font-extrabold text-lg text-[#111111] shrink-0">
                                {{ number_format((float) $item->line_total, 2) }} MAD
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Total -->
                <div class="pt-5 border-t-[3px] border-[#111111] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="px-4 py-2 rounded-xl bg-[#FFD166] border-[3px] border-[#111111] text-sm font-extrabold">
                        @if ($order->payment_method === 'cod')
                            Cash on Delivery: Please prepare exact cash upon arrival.
                        @else
                            Payment Method: Card (Demo Mode).
                        @endif
                    </div>
                    <div class="sm:text-right">
                        <span class="block text-xs font-extrabold uppercase text-[#111111]/65">Grand Total</span>
                        <span class="font-mono text-4xl font-extrabold text-[#E53E2E]">
                            {{ number_format((float) $order->total, 2) }} <span class="text-base text-[#111111]">MAD</span>
                        </span>
                    </div>
                </div>
            </x-comic-card>

            <div class="mt-8 text-center">
                <x-comic-button :href="route('shop.index')" variant="teal" size="lg">
                    ← Keep Exploring Blanks
                </x-comic-button>
            </div>
        </div>
    </section>
@endsection
