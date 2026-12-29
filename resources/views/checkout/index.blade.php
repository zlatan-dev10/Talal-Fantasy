@extends('layouts.app')

@section('title', 'Checkout — TALAL Fantasy')

@section('content')
    <section class="py-9 px-4 sm:px-6 halftone-soft min-h-[70vh]">
        <div class="max-w-5xl mx-auto">
            <div class="mb-6 anim-slide-up">
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#E53E2E] text-[#FFFDF7] border-[2px] border-[#111111] shadow-[2px_2px_0px_0px_#111111] font-mono text-[10px] font-extrabold uppercase -rotate-1 mb-1.5">
                    FINAL PANEL
                </span>
                <h1 class="font-display text-4xl sm:text-5xl text-[#111111]">
                    Checkout &amp; Shipping
                </h1>
            </div>

            <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                @csrf

                <!-- Customer Info -->
                <div class="lg:col-span-7">
                    <x-comic-card padding="p-6 sm:p-8" class="space-y-5">
                        <h2 class="font-display text-3xl text-[#111111]">Where should we ship?</h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="customer_name" class="block text-sm font-extrabold mb-1">Full Name *</label>
                                <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}" required
                                       placeholder="e.g. Youssef Amrani"
                                       class="w-full px-4 py-2.5 rounded-xl border-[3px] border-[#111111] bg-[#FFFDF7] font-bold focus:outline-none focus:ring-2 focus:ring-[#27B5B0]">
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-extrabold mb-1">Phone Number *</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
                                       placeholder="e.g. 06 12 34 56 78"
                                       class="w-full px-4 py-2.5 rounded-xl border-[3px] border-[#111111] bg-[#FFFDF7] font-mono font-bold focus:outline-none focus:ring-2 focus:ring-[#27B5B0]">
                            </div>
                        </div>

                        <div>
                            <label for="city" class="block text-sm font-extrabold mb-1">City *</label>
                            <input type="text" name="city" id="city" value="{{ old('city') }}" required
                                   placeholder="e.g. Casablanca, Rabat, Marrakech..."
                                   class="w-full px-4 py-2.5 rounded-xl border-[3px] border-[#111111] bg-[#FFFDF7] font-bold focus:outline-none focus:ring-2 focus:ring-[#27B5B0]">
                        </div>

                        <div>
                            <label for="address" class="block text-sm font-extrabold mb-1">Full Delivery Address *</label>
                            <textarea name="address" id="address" rows="3" required
                                      placeholder="Street, building, apartment number..."
                                      class="w-full px-4 py-2.5 rounded-xl border-[3px] border-[#111111] bg-[#FFFDF7] font-bold focus:outline-none focus:ring-2 focus:ring-[#27B5B0]">{{ old('address') }}</textarea>
                        </div>

                        <div>
                            <label for="notes" class="block text-sm font-extrabold mb-1">Order Notes (Optional)</label>
                            <textarea name="notes" id="notes" rows="2"
                                      placeholder="Delivery time preference or special print instructions..."
                                      class="w-full px-4 py-2.5 rounded-xl border-[3px] border-[#111111] bg-[#FFFDF7] font-bold focus:outline-none focus:ring-2 focus:ring-[#27B5B0]">{{ old('notes') }}</textarea>
                        </div>

                        <!-- Payment Method -->
                        <div class="pt-3 border-t-2 border-dashed border-[#111111]/25">
                            <span class="block text-sm font-extrabold mb-3">Payment Method *</span>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <label class="flex items-center gap-3 p-4 rounded-xl border-[3px] border-[#111111] bg-[#FFD166] shadow-[3px_3px_0px_0px_#111111] cursor-pointer">
                                    <input type="radio" name="payment_method" value="cod" {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }} class="w-4 h-4 accent-[#111111]">
                                    <div>
                                        <span class="font-extrabold text-sm block">Cash on Delivery</span>
                                        <span class="text-xs font-bold text-[#111111]/75">Pay in MAD on arrival</span>
                                    </div>
                                </label>
                                <label class="flex items-center gap-3 p-4 rounded-xl border-[3px] border-[#111111] bg-[#FFFDF7] cursor-pointer">
                                    <input type="radio" name="payment_method" value="card" {{ old('payment_method') === 'card' ? 'checked' : '' }} class="w-4 h-4 accent-[#111111]">
                                    <div>
                                        <span class="font-extrabold text-sm block">Card (Demo)</span>
                                        <span class="text-xs font-bold text-[#111111]/75">No real charge in MVP</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </x-comic-card>
                </div>

                <!-- Summary -->
                <div class="lg:col-span-5 lg:sticky lg:top-24">
                    <x-comic-card bg="bg-[#27B5B0]" padding="p-6">
                        <h2 class="font-display text-3xl text-[#111111] mb-4">Your Order</h2>

                        <div class="space-y-3 mb-5">
                            @foreach ($cart as $item)
                                <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-[#FFFDF7] border-[3px] border-[#111111]">
                                    <div class="min-w-0">
                                        <p class="font-extrabold text-sm truncate">{{ $item['title'] }}</p>
                                        <p class="font-mono text-[11px] font-bold text-[#111111]/70">
                                            {{ $item['size'] }} / {{ $item['color'] }} × {{ $item['qty'] }}
                                        </p>
                                    </div>
                                    <span class="font-mono text-sm font-extrabold shrink-0">
                                        {{ number_format((float) $item['line_total'], 0) }} MAD
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex justify-between items-baseline border-t-[3px] border-[#111111] pt-4 mb-5">
                            <span class="font-extrabold text-lg">Total to Pay</span>
                            <span class="font-mono text-3xl font-extrabold text-[#111111]">
                                {{ number_format($subtotal, 2) }} <span class="text-sm">MAD</span>
                            </span>
                        </div>

                        <x-comic-button type="submit" variant="crimson" size="lg" class="w-full">
                            Place Order Now ★
                        </x-comic-button>
                    </x-comic-card>
                </div>
            </form>
        </div>
    </section>
@endsection
