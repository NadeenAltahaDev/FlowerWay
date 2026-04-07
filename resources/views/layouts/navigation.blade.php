<nav x-data="{ open: false }" class="bg-white border-b border-gray-200">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            {{-- Logo --}}
            <div class="flex items-center space-x-6">

                <a href="{{ route('shop.home') }}" class="flex items-center space-x-2">
                    <img src="{{ asset('images/logo.svg') }}" class="h-10 w-auto">
                    <span class="text-xl font-bold text-purple-800">FlowerWay</span>
                </a>

                {{-- Desktop Navigation --}}
                <div class="hidden sm:flex space-x-6">

                    <a href="{{ route('shop.home') }}"
                       class="font-medium {{ request()->routeIs('shop.home') ? 'text-purple-800' : 'text-gray-600' }}">
                        {{ __('shop.shop') }}
                    </a>

                    <a href="{{ route('shop.cart.index') }}"
                       class="font-medium {{ request()->routeIs('shop.cart.*') ? 'text-purple-800' : 'text-gray-600' }}">
                        {{ __('shop.cart') }}
                    </a>

                    <a href="{{ route('shop.about') }}"
                       class="font-medium {{ request()->routeIs('shop.about') ? 'text-purple-800' : 'text-gray-600' }}">
                        {{ __('shop.about') }}
                    </a>

                    <a href="{{ route('shop.delivery') }}"
                       class="font-medium {{ request()->routeIs('shop.delivery') ? 'text-purple-800' : 'text-gray-600' }}">
                        {{ __('shop.delivery') }}
                    </a>

                    <a href="{{ route('shop.care.index') }}"
                       class="font-medium {{ request()->routeIs('shop.care.*') ? 'text-purple-800' : 'text-gray-600' }}">
                        {{ __('shop.care') }}
                    </a>

                </div>
            </div>

            {{-- Right Side --}}
            <div class="hidden sm:flex items-center space-x-6">

                {{-- Language Switch --}}
                <div class="space-x-2 text-sm">
                    <a href="{{ route('lang.switch', 'en') }}" class="underline text-gray-600">EN</a>
                    <a href="{{ route('lang.switch', 'de') }}" class="underline text-gray-600">DE</a>
                </div>

                {{-- Admin Dropdown --}}
                @auth
                    <div class="relative">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="px-3 py-2 rounded-md text-gray-600 hover:text-purple-800">
                                    {{ Auth::user()->name }}
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('admin.products.index')">
                                    Products
                                </x-dropdown-link>

                                <x-dropdown-link :href="route('admin.orders.index')">
                                    Orders
                                </x-dropdown-link>

                                <x-dropdown-link :href="route('admin.delivery-zips.index')">
                                    Delivery Areas
                                </x-dropdown-link>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                                     onclick="event.preventDefault(); this.closest('form').submit();">
                                        Log out
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                @endauth

            </div>

            {{-- Mobile Hamburger --}}
            <div class="sm:hidden">
                <button @click="open = ! open">
                    ☰
                </button>
            </div>

        </div>
    </div>

    {{-- Mobile Menu --}}
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden p-4 space-y-3">

        <a href="{{ route('shop.home') }}">{{ __('shop.shop') }}</a>
        <a href="{{ route('shop.cart.index') }}">{{ __('shop.cart') }}</a>
        <a href="{{ route('shop.about') }}">{{ __('shop.about') }}</a>
        <a href="{{ route('shop.delivery') }}">{{ __('shop.delivery') }}</a>
        <a href="{{ route('shop.care.index') }}">{{ __('shop.care') }}</a>

        <div class="pt-3 border-t">
            <a href="{{ route('lang.switch', 'en') }}">EN</a> |
            <a href="{{ route('lang.switch', 'de') }}">DE</a>
        </div>

    </div>

</nav>