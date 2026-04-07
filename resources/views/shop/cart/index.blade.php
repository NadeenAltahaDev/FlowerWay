<x-app-layout>
    <x-slot name="header">
        <div class="py-6 px-6 rounded-2xl shadow"
             style="background: linear-gradient(90deg, #E8D9FF, #D6EEFF);">
            <h1 class="text-3xl font-extrabold" style="color:#3b2aa3;">🛒 Cart</h1>
            <p class="text-sm mt-1" style="color:#155e75;">Review your items and continue to checkout.</p>
        </div>
    </x-slot>

    <div class="py-10 px-4 max-w-7xl mx-auto" style="background-color:#FFF6BF; min-height:100vh;">

        @if (session('success'))
            <div class="mb-6 p-4 rounded-2xl shadow" style="background-color:#D6EEFF;">
                <span style="color:#155e75;">{{ session('success') }}</span>
            </div>
        @endif

        @if (count($items) === 0)
            <div class="p-6 rounded-2xl shadow" style="background-color:#E8D9FF;">
                <p class="text-lg font-semibold" style="color:#3b2aa3;">Your cart is empty.</p>
                <p class="mt-1" style="color:#4b3a99;">Add products from the shop to continue.</p>

                <a href="{{ route('shop.home') }}"
                   class="inline-block mt-4 px-5 py-3 rounded-xl text-white font-bold"
                   style="background-color:#5A4FCF;">
                    Back to Shop
                </a>
            </div>
        @else

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- LEFT: Items --}}
                <div class="lg:col-span-2 space-y-4">
                    <form method="POST" action="{{ route('shop.cart.update') }}">
                        @csrf

                        @foreach($items as $item)
                            <div class="rounded-2xl shadow-lg overflow-hidden"
                                 style="background-color:#E8D9FF;">

                                <div class="p-4 flex flex-col sm:flex-row sm:items-center gap-4">

                                    <div class="w-full sm:w-40 flex-shrink-0 p-3 rounded-2xl"
                                         style="background-color:#D6EEFF;">
                                        <img
                                            src="{{ asset($item['image_path'] ?? 'images/logo.svg') }}"
                                            alt="{{ $item['name'] }}"
                                            class="w-full h-24 object-contain"
                                        />
                                    </div>

                                    <div class="flex-1">
                                        <div class="text-lg font-bold" style="color:#3b2aa3;">
                                            {{ $item['name'] }}
                                        </div>
                                        <div class="text-sm mt-1" style="color:#4b3a99;">
                                            {{ number_format($item['price'], 2, '.', ',') }} € each
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-3">
                                        <div>
                                            <div class="text-xs font-semibold" style="color:#4b3a99;">Qty</div>
                                            <input type="number"
                                                   min="0"
                                                   name="qty[{{ $item['id'] }}]"
                                                   value="{{ $item['qty'] }}"
                                                   class="w-24 rounded-xl border-0 shadow px-3 py-2"
                                                   style="background-color:#FFF6BF;">
                                        </div>

                                        <div class="text-right w-28">
                                            <div class="text-xs font-semibold" style="color:#4b3a99;">Line total</div>
                                            <div class="text-lg font-extrabold" style="color:#155e75;">
                                                {{ number_format($item['line_total'], 2, '.', ',') }} €
                                            </div>
                                        </div>

                                        <button type="button"
                                                class="underline text-red-600 font-semibold"
                                                onclick="document.getElementById('remove-{{ $item['id'] }}').submit()">
                                            Remove
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div class="mt-5 flex flex-col sm:flex-row gap-3">
                            <button type="submit"
                                    class="px-5 py-3 rounded-xl text-white font-bold"
                                    style="background-color:#5A4FCF;">
                                Update cart
                            </button>

                            <button type="button"
                                    class="px-5 py-3 rounded-xl font-bold"
                                    style="background-color:#E8D9FF; color:#3b2aa3;"
                                    onclick="document.getElementById('clear-cart').submit()">
                                Clear cart
                            </button>

                            <a href="{{ route('shop.home') }}"
                               class="px-5 py-3 rounded-xl font-bold text-center"
                               style="background-color:#D6EEFF; color:#155e75;">
                                Continue shopping
                            </a>
                        </div>
                    </form>

                    {{-- Hidden remove forms --}}
                    @foreach($items as $item)
                        <form id="remove-{{ $item['id'] }}" method="POST"
                              action="{{ route('shop.cart.remove', $item['id']) }}" class="hidden">
                            @csrf
                        </form>
                    @endforeach

                    <form id="clear-cart" method="POST" action="{{ route('shop.cart.clear') }}" class="hidden">
                        @csrf
                    </form>
                </div>

                {{-- RIGHT: Summary --}}
                <div class="lg:col-span-1">
                    <div class="rounded-2xl shadow-lg p-6 sticky top-6"
                         style="background-color:#D6EEFF;">
                        <h2 class="text-xl font-extrabold" style="color:#155e75;">Order Summary</h2>

                        <div class="mt-4 flex justify-between" style="color:#155e75;">
                            <span class="font-semibold">Subtotal</span>
                            <span class="font-bold">{{ number_format($subtotal, 2, '.', ',') }} €</span>
                        </div>

                        <div class="mt-2 flex justify-between" style="color:#155e75;">
                            <span class="font-semibold">Delivery</span>
                            <span class="font-bold">0.00 €</span>
                        </div>

                        <hr class="my-4" style="border-color:#155e75; opacity:.2;">

                        <div class="flex justify-between text-lg" style="color:#155e75;">
                            <span class="font-extrabold">Total</span>
                            <span class="font-extrabold">{{ number_format($subtotal, 2, '.', ',') }} €</span>
                        </div>

                        <a href="{{ route('shop.checkout.index') }}"
                           class="block mt-5 w-full px-5 py-3 rounded-xl text-white font-extrabold text-center"
                           style="background-color:#2E9E7A;">
                            Go to checkout
                        </a>

                        <p class="text-xs mt-3" style="color:#155e75;">
                            Payment is simulated (prototype).
                        </p>
                    </div>
                </div>

            </div>
        @endif
    </div>
</x-app-layout>