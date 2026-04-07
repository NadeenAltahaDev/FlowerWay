<x-app-layout>
    <x-slot name="header">
        <div class="py-4 px-6 rounded-xl"
             style="background-color:#D6EEFF">
            <h2 class="text-2xl font-bold text-blue-800">
                {{ $product->name }}
            </h2>
        </div>
    </x-slot>

    <div class="py-10 px-6 max-w-3xl mx-auto rounded-2xl shadow-lg"
         style="background-color:#FFF6BF">

        <a href="{{ route('shop.home') }}"
           class="text-sm underline text-purple-700">
            ← Zurück zur Übersicht
        </a>
        <img
    src="{{ asset($product->image_path ?? 'images/logo.svg') }}"
    alt="{{ $product->name }}"
    class="w-full max-w-md mx-auto h-64 object-contain"
/>

        <div class="text-2xl font-bold mt-4 mb-6 text-purple-900">
            {{ number_format($product->price, 2, ',', '.') }} €
        </div>

        <form method="POST" action="{{ route('shop.cart.add', $product->slug) }}" class="mb-6">
    @csrf
    <button type="submit"
            class="px-4 py-2 rounded-xl text-white font-semibold"
            style="background-color:#2E9E7A">
        In den Warenkorb
    </button>
</form>

        <div class="mb-6 p-4 rounded-xl"
             style="background-color:#E8D9FF">
            <h3 class="font-semibold mb-2 text-purple-800">Beschreibung</h3>
            <p>{{ $product->description }}</p>
        </div>

        <div class="mb-6 p-4 rounded-xl"
             style="background-color:#D6EEFF">
            <h3 class="font-semibold mb-2 text-blue-800">Pflegehinweise</h3>
            <p>{{ $product->care_info }}</p>
        </div>

    </div>
</x-app-layout>