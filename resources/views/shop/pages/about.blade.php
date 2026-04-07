<x-app-layout>
    <x-slot name="header">
        <div class="py-6 px-6 rounded-2xl shadow"
             style="background: linear-gradient(90deg, #E8D9FF, #D6EEFF);">
            <h1 class="text-3xl font-extrabold" style="color:#3b2aa3;">About FlowerWay</h1>
            <p class="text-sm mt-1" style="color:#155e75;">
                Local flowers, expert care tips, and delivery in your area.
            </p>
        </div>
    </x-slot>

    <div class="py-10 px-4 max-w-5xl mx-auto" style="background-color:#FFF6BF; min-height:100vh;">

        <div class="rounded-2xl shadow-lg overflow-hidden" style="background-color:#E8D9FF;">
            <div class="p-6" style="background-color:#D6EEFF;">
                <img
                    src="{{ asset('images/about/owner.svg') }}"
                    alt="Flower shop owner illustration"
                    class="w-full max-w-2xl mx-auto h-72 object-contain"
                />
            </div>

            <div class="p-7">
                <h2 class="text-2xl font-extrabold" style="color:#3b2aa3;">
                    A flower shop built on experience 🌸
                </h2>

                <p class="mt-3 text-base leading-relaxed" style="color:#4b3a99;">
                    FlowerWay is a local flower shop run by a florist with <b>over 20 years of experience</b>.
                    Until now, the business has sold only in-store — but with FlowerWay, customers can browse flowers online,
                    read care tips, and place local orders from home.
                </p>

                <p class="mt-3 text-base leading-relaxed" style="color:#4b3a99;">
                    Because flowers are delicate, delivery is limited to our local area (about <b>50 km</b>, via ZIP whitelist).
                    Payment is simulated — this is a prototype project focused on a smooth, professional user experience.
                </p>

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

                    <a href="{{ route('shop.delivery') }}"
                       class="px-5 py-3 rounded-xl font-extrabold text-center"
                       style="background-color:#FFF6BF; color:#3b2aa3;">
                        Delivery info
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>