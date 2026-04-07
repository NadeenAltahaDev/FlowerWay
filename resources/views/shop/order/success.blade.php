<x-app-layout>
    <x-slot name="header">
        <div class="py-6 px-6 rounded-2xl shadow"
             style="background: linear-gradient(90deg, #E8D9FF, #D6EEFF);">
            <h1 class="text-3xl font-extrabold" style="color:#3b2aa3;">🎉 Order Confirmed</h1>
            <p class="text-sm mt-1" style="color:#155e75;">
                Your order was placed successfully. Payment is simulated (prototype).
            </p>
        </div>
    </x-slot>

    <div class="py-10 px-4 max-w-7xl mx-auto" style="background-color:#FFF6BF; min-height:100vh;">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- LEFT: Order details --}}
            <div class="lg:col-span-2 rounded-2xl shadow-lg p-6" style="background-color:#E8D9FF;">
                <div class="rounded-2xl p-5 shadow" style="background-color:#D6EEFF;">
                    <p class="text-lg font-semibold" style="color:#155e75;">
                        Thank you, <span class="font-extrabold">{{ $order->customer_name }}</span>!
                    </p>
                    <p class="mt-1" style="color:#155e75;">
                        We received your order and will process it shortly.
                    </p>

                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm" style="color:#155e75;">
                        <div>
                            <div class="font-bold">Order number</div>
                            <div class="text-lg font-extrabold" style="color:#3b2aa3;">{{ $order->order_number }}</div>
                        </div>
                        <div>
                            <div class="font-bold">Status</div>
                            <div class="text-lg font-extrabold" style="color:#3b2aa3;">{{ ucfirst($order->status) }}</div>
                        </div>
                        <div>
                            <div class="font-bold">Payment</div>
                            <div class="font-semibold">{{ $order->payment_method }} ({{ $order->payment_status }})</div>
                        </div>
                        <div>
                            <div class="font-bold">Delivery to</div>
                            <div class="font-semibold">
                                {{ $order->address_line }}, {{ $order->city }} {{ $order->postal_code }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 rounded-2xl shadow overflow-hidden" style="background-color:#FFF6BF;">
                    <div class="p-4 font-extrabold" style="color:#3b2aa3;">
                        Items
                    </div>

                    <div class="divide-y" style="border-color: rgba(0,0,0,.06);">
                        @foreach($order->items as $item)
                            <div class="p-4 flex items-center justify-between">
                                <div>
                                    <div class="font-bold" style="color:#3b2aa3;">
                                        {{ $item->product_name_snapshot }}
                                    </div>
                                    <div class="text-sm" style="color:#155e75;">
                                        {{ number_format($item->unit_price_snapshot, 2, '.', ',') }} € × {{ $item->quantity }}
                                    </div>
                                </div>

                                <div class="text-lg font-extrabold" style="color:#155e75;">
                                    {{ number_format($item->line_total, 2, '.', ',') }} €
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('shop.home') }}"
                       class="px-5 py-3 rounded-xl text-white font-extrabold text-center"
                       style="background-color:#5A4FCF;">
                        Back to Shop
                    </a>

                    <a href="{{ route('shop.cart.index') }}"
                       class="px-5 py-3 rounded-xl font-extrabold text-center"
                       style="background-color:#D6EEFF; color:#155e75;">
                        View Cart
                    </a>
                </div>
            </div>

            {{-- RIGHT: Summary --}}
            <div class="lg:col-span-1">
                <div class="rounded-2xl shadow-lg p-6 sticky top-6" style="background-color:#D6EEFF;">
                    <h2 class="text-xl font-extrabold" style="color:#155e75;">Summary</h2>

                    <div class="mt-4 space-y-2" style="color:#155e75;">
                        <div class="flex justify-between">
                            <span class="font-semibold">Subtotal</span>
                            <span class="font-bold">{{ number_format($order->subtotal, 2, '.', ',') }} €</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-semibold">Delivery</span>
                            <span class="font-bold">{{ number_format($order->delivery_fee, 2, '.', ',') }} €</span>
                        </div>
                        <hr style="border-color:#155e75; opacity:.2;">
                        <div class="flex justify-between text-lg">
                            <span class="font-extrabold">Total</span>
                            <span class="font-extrabold">{{ number_format($order->total, 2, '.', ',') }} €</span>
                        </div>
                    </div>

                    <div class="mt-4 p-4 rounded-2xl shadow" style="background-color:#FFF6BF;">
                        <div class="text-sm font-semibold" style="color:#3b2aa3;">
                            What happens next?
                        </div>
                        <ul class="mt-2 text-sm list-disc pl-5" style="color:#155e75;">
                            <li>We prepare your bouquet fresh.</li>
                            <li>We confirm the order in the admin panel.</li>
                            <li>Local delivery (ZIP whitelist) applies.</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>