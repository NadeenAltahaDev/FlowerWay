<x-app-layout>
    <x-slot name="header">
        <div class="py-6 px-6 rounded-2xl shadow"
             style="background: linear-gradient(90deg, #D6EEFF, #E8D9FF);">
            <h1 class="text-3xl font-extrabold" style="color:#155e75;">🚚 Delivery</h1>
            <p class="text-sm mt-1" style="color:#3b2aa3;">
                Fresh flowers need gentle handling — we deliver locally only.
            </p>
        </div>
    </x-slot>

    <div class="py-10 px-4 max-w-5xl mx-auto" style="background-color:#FFF6BF; min-height:100vh;">

        <div class="rounded-2xl shadow-lg overflow-hidden" style="background-color:#E8D9FF;">
            <div class="p-6" style="background-color:#D6EEFF;">
                <img
                    src="{{ asset('images/delivery/van.svg') }}"
                    alt="Delivery van illustration"
                    class="w-full max-w-2xl mx-auto h-72 object-contain"
                />
            </div>

            <div class="p-7">
                <h2 class="text-2xl font-extrabold" style="color:#3b2aa3;">
                    Delivery area & rules
                </h2>

                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="rounded-2xl p-5 shadow" style="background-color:#FFF6BF;">
                        <h3 class="font-extrabold" style="color:#155e75;">Where we deliver</h3>
                        <p class="mt-2 text-sm leading-relaxed" style="color:#155e75;">
                            We deliver within approximately <b>50 km</b> around the shop.
                            To keep the prototype simple and reliable, we use a <b>ZIP whitelist</b>.
                        </p>
                    </div>

                    <div class="rounded-2xl p-5 shadow" style="background-color:#FFF6BF;">
                        <h3 class="font-extrabold" style="color:#155e75;">Payment</h3>
                        <p class="mt-2 text-sm leading-relaxed" style="color:#155e75;">
                            Payment is <b>simulated only</b> (prototype). No real payment gateway is connected.
                        </p>
                    </div>

                    <div class="rounded-2xl p-5 shadow" style="background-color:#FFF6BF;">
                        <h3 class="font-extrabold" style="color:#155e75;">Care-friendly packing</h3>
                        <p class="mt-2 text-sm leading-relaxed" style="color:#155e75;">
                            Flowers are packed to avoid bruising and dehydration.
                            For best results: unwrap gently and put stems into fresh water as soon as possible.
                        </p>
                    </div>

                    <div class="rounded-2xl p-5 shadow" style="background-color:#FFF6BF;">
                        <h3 class="font-extrabold" style="color:#155e75;">Support</h3>
                        <p class="mt-2 text-sm leading-relaxed" style="color:#155e75;">
                            Use our <b>Care Assistant</b> for simple tips on how to keep flowers fresh longer.
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex flex-col sm:flex-row gap-3">
                    <a href="{{ route('shop.home') }}"
                       class="px-5 py-3 rounded-xl text-white font-extrabold text-center"
                       style="background-color:#5A4FCF;">
                        Browse flowers
                    </a>

                    <a href="{{ route('shop.care.index') }}"
                       class="px-5 py-3 rounded-xl font-extrabold text-center"
                       style="background-color:#D6EEFF; color:#155e75;">
                        Care Assistant
                    </a>

                    <a href="{{ route('shop.cart.index') }}"
                       class="px-5 py-3 rounded-xl font-extrabold text-center"
                       style="background-color:#FFF6BF; color:#3b2aa3;">
                        Go to cart
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>