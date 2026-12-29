<x-filament-panels::page>
    @php
        $order = $this->record->loadMissing(['items.baseProduct', 'items.design']);
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Customer & Order Meta -->
        <div class="lg:col-span-1 space-y-4">
            <div class="rounded-xl border border-gray-200 dark:border-white/10 bg-white dark:bg-gray-900 p-5 shadow-sm">
                <h3 class="text-base font-bold mb-3">Order Details</h3>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between gap-2">
                        <dt class="text-gray-500">Order #</dt>
                        <dd class="font-mono font-bold">{{ $order->order_number }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-gray-500">Status</dt>
                        <dd class="font-semibold uppercase">{{ $order->status }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-gray-500">Payment</dt>
                        <dd class="font-semibold uppercase">{{ $order->payment_method }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-gray-500">Total</dt>
                        <dd class="font-mono font-bold text-primary-600">{{ number_format((float) $order->total, 2) }} MAD</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-gray-500">Placed</dt>
                        <dd>{{ $order->created_at?->format('Y-m-d H:i') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-xl border border-gray-200 dark:border-white/10 bg-white dark:bg-gray-900 p-5 shadow-sm">
                <h3 class="text-base font-bold mb-3">Customer Info</h3>
                <dl class="space-y-2 text-sm">
                    <div>
                        <dt class="text-gray-500 text-xs uppercase">Name</dt>
                        <dd class="font-semibold">{{ $order->customer_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500 text-xs uppercase">Phone</dt>
                        <dd class="font-mono">{{ $order->phone }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500 text-xs uppercase">City</dt>
                        <dd>{{ $order->city }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500 text-xs uppercase">Address</dt>
                        <dd>{{ $order->address }}</dd>
                    </div>
                    @if ($order->notes)
                        <div>
                            <dt class="text-gray-500 text-xs uppercase">Notes</dt>
                            <dd class="mt-1 p-2 rounded bg-amber-50 dark:bg-amber-900/20 text-xs">{{ $order->notes }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
        </div>

        <!-- Line Items with Overlay Previews -->
        <div class="lg:col-span-2 rounded-xl border border-gray-200 dark:border-white/10 bg-white dark:bg-gray-900 p-5 shadow-sm">
            <h3 class="text-base font-bold mb-4">Order Items ({{ $order->items->count() }})</h3>

            <div class="space-y-4">
                @foreach ($order->items as $item)
                    @php
                        $baseImg = $item->baseProduct?->imagePathForColor($item->color_name) ?? 'images/products/tshirt-teal.png';
                        $designImg = $item->design_image_path ?: $item->design?->image_path;
                        $area = $item->baseProduct?->normalized_print_area ?? ['top' => 28, 'left' => 34, 'width' => 32, 'height' => 34];
                    @endphp
                    <div class="flex flex-col sm:flex-row gap-4 p-4 rounded-xl border border-gray-200 dark:border-white/10 bg-gray-50 dark:bg-white/5">
                        <!-- Reusable Overlay Component -->
                        <div class="w-28 h-28 shrink-0 rounded-lg border-2 border-gray-900 overflow-hidden bg-[#FFFDF7]">
                            <x-design-overlay
                                :base-image="$baseImg"
                                :design-image="$designImg"
                                :print-area="$area"
                                :alt="$item->product_name"
                            />
                        </div>

                        <div class="flex-1 text-sm space-y-1">
                            <p class="font-bold text-base">{{ $item->product_name }}</p>
                            <p class="text-gray-600 dark:text-gray-300">
                                Size: <strong>{{ $item->size }}</strong> • Color: <strong>{{ $item->color_name }}</strong>
                            </p>
                            <p class="font-mono text-xs text-gray-500">
                                Qty: {{ $item->quantity }} × {{ number_format((float) $item->unit_price, 2) }} MAD =
                                <strong class="text-gray-900 dark:text-white">{{ number_format((float) $item->line_total, 2) }} MAD</strong>
                            </p>
                            @if ($item->design_image_url)
                                <a href="{{ $item->design_image_url }}" target="_blank" class="inline-block mt-2 text-xs font-semibold text-primary-600 hover:underline">
                                    Open Design Artwork ↗
                                </a>
                            @else
                                <span class="inline-block mt-2 text-xs text-gray-400">No design attached</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-filament-panels::page>
