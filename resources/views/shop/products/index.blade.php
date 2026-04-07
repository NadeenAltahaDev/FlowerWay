<x-app-layout>
    <x-slot name="header">
        <div class="py-6 px-6 rounded-2xl shadow"
             style="background: linear-gradient(90deg, #E8D9FF, #D6EEFF);">
            <div class="flex flex-col gap-3">
                <h1 class="text-3xl font-extrabold" style="color:#3b2aa3;">FlowerWay</h1>
                <p class="text-sm" style="color:#155e75;">
                    Fresh flowers, local delivery, and simple care tips — handcrafted for your moments.
                </p>

                <form method="GET" action="{{ route('shop.home') }}" class="mt-2">
                    <input
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Search flowers..."
                        class="w-full rounded-xl border-0 shadow px-4 py-3"
                        style="background-color:#FFF6BF;"
                    />
                </form>
            </div>
        </div>
    </x-slot>

    <div class="py-10 px-4 max-w-7xl mx-auto"
         style="background-color:#FFF6BF; min-height:100vh;">

        @if (session('success'))
            <div class="mb-6 p-4 rounded-2xl shadow" style="background-color:#D6EEFF;">
                <span style="color:#155e75;">{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($products as $product)
                <div class="rounded-2xl shadow-lg overflow-hidden"
                     style="background-color:#E8D9FF;">

                    <div class="p-4" style="background-color:#D6EEFF;">
                        <img
                            src="{{ asset($product->image_path ?? 'images/logo.svg') }}"
                            alt="{{ $product->name }}"
                            class="w-full h-40 object-contain"
                        />
                    </div>

                    <div class="p-5">
                        <h3 class="text-xl font-bold" style="color:#3b2aa3;">
                            {{ $product->name }}
                        </h3>

                        <p class="mt-2 text-sm" style="color:#4b3a99;">
                            {{ $product->description }}
                        </p>

                        <div class="mt-4 flex items-center justify-between">
                            <div class="text-lg font-extrabold" style="color:#155e75;">
                                {{ number_format($product->price, 2, '.', ',') }} €
                            </div>

                            <a href="{{ route('shop.products.show', $product) }}"
                               class="px-4 py-2 rounded-xl text-white font-semibold"
                               style="background-color:#5A4FCF;">
                                More details
                            </a>
                        </div>

                        <form method="POST" action="{{ route('shop.cart.add', $product) }}" class="mt-4">
                            @csrf
                            <button type="submit"
                                    class="w-full px-4 py-3 rounded-xl font-bold"
                                    style="background-color:#2E9E7A; color:white;">
                                Add to cart
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $products->withQueryString()->links() }}
        </div>

    </div>
</x-app-layout>