@extends('layouts.app')

@section('title', 'Your Cart — TALAL Fantasy')

@section('content')
    <section class="py-9 px-4 sm:px-6 halftone-soft min-h-[70vh]">
        <div class="max-w-5xl mx-auto">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-6 anim-slide-up">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#FFD166] border-[2px] border-[#111111] shadow-[2px_2px_0px_0px_#111111] font-mono text-[10px] font-extrabold uppercase -rotate-1 mb-1.5">
                        YOUR BAG
                    </span>
                    <h1 class="font-display text-4xl sm:text-5xl text-[#111111]">
                        Ready to Print
                    </h1>
                </div>
                <x-comic-button :href="route('shop.index')" variant="paper" size="sm">
                    ← Continue Shopping
                </x-comic-button>
            </div>

            @if (empty($cart))
                <x-comic-card class="text-center py-16">
                    <span class="font-display text-6xl text-[#E53E2E] block mb-3">EMPTY!</span>
                    <p class="font-bold text-lg text-[#111111]/75 mb-6">
                        No custom pieces in your bag yet. Pick a canvas and add your artwork!
                    </p>
                    <x-comic-button :href="route('shop.index')" variant="teal" size="lg">
                        Browse Blanks →
                    </x-comic-button>
                </x-comic-card>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <!-- Cart Items -->
                    <div class="lg:col-span-8 space-y-5">
                        @foreach ($cart as $id => $item)
                            <x-comic-card padding="p-4 sm:p-5" class="flex flex-col sm:flex-row gap-4 sm:gap-5 items-center sm:items-start">
                                <!-- Overlay Thumbnail -->
                                <div class="w-32 h-32 shrink-0 rounded-xl border-[3px] border-[#111111] overflow-hidden bg-[#FFFDF7]">
                                    <x-design-overlay
                                        :base-image="$item['base_image'] ?? 'images/products/tshirt-teal.png'"
                                        :design-image="$item['design_path'] ?? null"
                                        :print-area="$item['print_area'] ?? ['top' => 28, 'left' => 34, 'width' => 32, 'height' => 34]"
                                        :alt="$item['title']"
                                    />
                                </div>

                                <!-- Info -->
                                <div class="flex-1 w-full">
                                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                                        <div>
                                            <h3 class="font-extrabold text-xl text-[#111111]">{{ $item['title'] }}</h3>
                                            <div class="mt-1 flex flex-wrap gap-2 text-xs font-mono font-bold">
                                                <span class="px-2 py-0.5 rounded bg-[#FFD166] border-2 border-[#111111]">SIZE: {{ $item['size'] }}</span>
                                                <span class="px-2 py-0.5 rounded bg-[#27B5B0] border-2 border-[#111111]">COLOR: {{ $item['color'] }}</span>
                                                @if (!empty($item['design_path']))
                                                    <span class="px-2 py-0.5 rounded bg-[#E5E5E5] border-2 border-[#111111]">CUSTOM ART ✓</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="font-mono text-xl font-extrabold text-[#E53E2E]">
                                            {{ number_format((float) $item['line_total'], 0) }} <span class="text-xs">MAD</span>
                                        </div>
                                    </div>

                                    <!-- Actions -->
                                    <div class="mt-4 pt-3 border-t-2 border-dashed border-[#111111]/20 flex flex-wrap items-center justify-between gap-3">
                                        <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <label class="text-xs font-extrabold uppercase">Qty:</label>
                                            <input
                                                type="number"
                                                name="qty"
                                                value="{{ $item['qty'] }}"
                                                min="1"
                                                max="50"
                                                class="w-16 px-2 py-1 rounded-lg border-[3px] border-[#111111] font-mono font-extrabold text-center bg-[#FFFDF7]"
                                            />
                                            <button type="submit" class="px-3 py-1 rounded-lg bg-[#27B5B0] border-[2px] border-[#111111] font-extrabold text-xs cursor-pointer hover:bg-[#FFD166]">
                                                Update
                                            </button>
                                        </form>

                                        <form action="{{ route('cart.destroy', $id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-mono font-extrabold text-[#E53E2E] hover:underline cursor-pointer">
                                                × Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </x-comic-card>
                        @endforeach
                    </div>

                    <!-- Summary Box -->
                    <div class="lg:col-span-4 lg:sticky lg:top-24">
                        <x-comic-card bg="bg-[#FFD166]" padding="p-6">
                            <h2 class="font-display text-3xl text-[#111111] mb-4">Order Summary</h2>

                            <div class="space-y-2.5 text-sm font-bold border-b-2 border-dashed border-[#111111]/30 pb-4">
                                <div class="flex justify-between">
                                    <span>Items ({{ collect($cart)->sum('qty') }})</span>
                                    <span class="font-mono font-extrabold">{{ number_format($subtotal, 2) }} MAD</span>
                                </div>
                                <div class="flex justify-between">
                                    <span>Delivery</span>
                                    <span class="font-mono font-extrabold text-[#111111]">FREE</span>
                                </div>
                            </div>

                            <div class="flex justify-between items-baseline py-4">
                                <span class="font-extrabold text-lg">Total</span>
                                <span class="font-mono text-3xl font-extrabold text-[#111111]">
                                    {{ number_format($subtotal, 2) }} <span class="text-sm">MAD</span>
                                </span>
                            </div>

                            <x-comic-button :href="route('checkout.index')" variant="crimson" size="lg" class="w-full">
                                Proceed to Checkout →
                            </x-comic-button>
                            <p class="mt-3 text-center font-mono text-xs font-bold text-[#111111]/75">
                                Pay Cash on Delivery when it arrives!
                            </p>
                        </x-comic-card>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
