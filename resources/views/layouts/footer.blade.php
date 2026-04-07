<footer class="mt-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-2xl shadow-lg overflow-hidden" style="background-color:#E8D9FF;">
            <div class="px-6 py-6" style="background-color:#D6EEFF;">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo.svg') }}" alt="FlowerWay" class="h-10 w-10">
                        <div>
                            <div class="font-extrabold text-lg" style="color:#155e75;">FlowerWay</div>
                            <div class="text-sm" style="color:#3b2aa3;">Local flowers • Care tips • 50km delivery</div>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('shop.home') }}"
                           class="px-4 py-2 rounded-xl font-extrabold"
                           style="background-color:#FFF6BF; color:#3b2aa3;">
                            Shop
                        </a>

                        <a href="{{ route('shop.about') }}"
                           class="px-4 py-2 rounded-xl font-extrabold"
                           style="background-color:#FFF6BF; color:#3b2aa3;">
                            About
                        </a>

                        <a href="{{ route('shop.delivery') }}"
                           class="px-4 py-2 rounded-xl font-extrabold"
                           style="background-color:#FFF6BF; color:#3b2aa3;">
                            Delivery
                        </a>

                        <a href="{{ route('shop.care.index') }}"
                           class="px-4 py-2 rounded-xl font-extrabold"
                           style="background-color:#FFF6BF; color:#3b2aa3;">
                            Care Assistant
                        </a>

                        @auth
                            <a href="{{ route('admin.products.index') }}"
                               class="px-4 py-2 rounded-xl font-extrabold text-white"
                               style="background-color:#5A4FCF;">
                                Admin
                            </a>
                        @endauth
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 text-sm" style="background-color:#E8D9FF; color:#155e75;">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                    <div>
                        © {{ date('Y') }} <span class="font-extrabold">FlowerWay</span> e-commerce (simulated payments).
                    </div>

                    <div class="opacity-90">
                        Built with Laravel • Designed in pastel theme
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>