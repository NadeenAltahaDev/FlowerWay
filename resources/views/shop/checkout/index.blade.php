<x-app-layout>
    <x-slot name="header">
        <div class="py-6 px-6 rounded-2xl shadow"
             style="background: linear-gradient(90deg, #D6EEFF, #E8D9FF);">
            <h1 class="text-3xl font-extrabold" style="color:#155e75;">💳 Checkout</h1>
            <p class="text-sm mt-1" style="color:#3b2aa3;">Enter your delivery details and complete the simulated payment.</p>
        </div>
    </x-slot>

    <div class="py-10 px-4 max-w-7xl mx-auto" style="background-color:#FFF6BF; min-height:100vh;">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- LEFT: Form --}}
            <div class="lg:col-span-2 rounded-2xl shadow-lg p-6" style="background-color:#E8D9FF;">
                <form method="POST" action="{{ route('shop.checkout.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block font-bold mb-1" style="color:#3b2aa3;">Full name</label>
                        <input name="customer_name" value="{{ old('customer_name') }}"
                               class="w-full rounded-xl border-0 shadow px-4 py-3"
                               style="background-color:#FFF6BF;" required>
                        @error('customer_name') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block font-bold mb-1" style="color:#3b2aa3;">Phone</label>
                        <input name="customer_phone" value="{{ old('customer_phone') }}"
                               class="w-full rounded-xl border-0 shadow px-4 py-3"
                               style="background-color:#FFF6BF;" required>
                        @error('customer_phone') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="block font-bold mb-1" style="color:#3b2aa3;">Street + house number</label>
                        <input name="address_line" value="{{ old('address_line') }}"
                               class="w-full rounded-xl border-0 shadow px-4 py-3"
                               style="background-color:#FFF6BF;" required>
                        @error('address_line') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-bold mb-1" style="color:#3b2aa3;">City</label>
                            <input name="city" value="{{ old('city') }}"
                                   class="w-full rounded-xl border-0 shadow px-4 py-3"
                                   style="background-color:#FFF6BF;" required>
                            @error('city') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block font-bold mb-1" style="color:#3b2aa3;">Postal code</label>
                            <input name="postal_code" value="{{ old('postal_code') }}"
                                   class="w-full rounded-xl border-0 shadow px-4 py-3"
                                   style="background-color:#FFF6BF;" required>
                            @error('postal_code') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold mb-1" style="color:#3b2aa3;">Payment method (simulated)</label>
                        <select name="payment_method"
                                class="w-full rounded-xl border-0 shadow px-4 py-3"
                                style="background-color:#FFF6BF;" required>
                            <option value="simulated_card" @selected(old('payment_method')==='simulated_card')>
                                Simulated card payment
                            </option>
                            <option value="cod_sim" @selected(old('payment_method')==='cod_sim')>
                                Cash on delivery (simulated)
                            </option>
                        </select>
                        @error('payment_method') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit"
                            class="w-full px-5 py-3 rounded-xl text-white font-extrabold"
                            style="background-color:#2E9E7A;">
                        Place order
                    </button>

                    <p class="text-xs mt-2" style="color:#4b3a99;">
                        Note: Payment is simulated. This is a prototype checkout.
                    </p>
                </form>
            </div>

            {{-- RIGHT: Summary --}}
            <div class="lg:col-span-1">
                <div class="rounded-2xl shadow-lg p-6 sticky top-6" style="background-color:#D6EEFF;">
                    <h2 class="text-xl font-extrabold" style="color:#155e75;">Summary</h2>
                    <p class="text-sm mt-1" style="color:#155e75;">Your cart total will be calculated from items.</p>

                    <div class="mt-4 p-4 rounded-2xl shadow" style="background-color:#FFF6BF;">
                        <div class="flex justify-between" style="color:#155e75;">
                            <span class="font-semibold">Delivery</span>
                            <span class="font-bold">0.00 €</span>
                        </div>

                        <div class="mt-2 flex justify-between text-lg" style="color:#155e75;">
                            <span class="font-extrabold">Total</span>
                            <span class="font-extrabold">
                                {{ number_format($total ?? 0, 2, '.', ',') }} €
                            </span>
                        </div>
                    </div>

                    <a href="{{ route('shop.cart.index') }}"
                       class="inline-block mt-5 underline font-semibold"
                       style="color:#155e75;">
                        ← Back to cart
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>