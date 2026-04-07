<x-admin-layout title="Products">
    <div class="flex items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold" style="color:#3b2aa3;">Products</h1>
            <p class="mt-1 text-sm" style="color:#155e75;">Manage your catalog.</p>
        </div>

        <a href="{{ route('admin.products.create') }}"
           class="px-5 py-3 rounded-xl text-white font-extrabold"
           style="background-color:#5A4FCF;">
            + Add product
        </a>
    </div>

    <div class="mt-6 rounded-2xl shadow-lg overflow-hidden" style="background-color:#E8D9FF;">
        <div class="p-4" style="background-color:#D6EEFF;">
            <div class="font-extrabold" style="color:#155e75;">Product list</div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead style="background-color:#FFF6BF;">
                    <tr class="text-left">
                        <th class="px-4 py-3 font-extrabold" style="color:#155e75;">Image</th>
                        <th class="px-4 py-3 font-extrabold" style="color:#155e75;">Name</th>
                        <th class="px-4 py-3 font-extrabold" style="color:#155e75;">Price</th>
                        <th class="px-4 py-3 font-extrabold" style="color:#155e75;">Active</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>

                <tbody class="divide-y" style="background-color:#E8D9FF; border-color: rgba(0,0,0,.06);">
                    @forelse($products as $product)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="w-16 h-12 rounded-xl shadow p-2"
                                     style="background-color:#D6EEFF;">
                                    <img class="w-full h-full object-contain"
                                         src="{{ asset($product->image_path ?? 'images/logo.svg') }}"
                                         alt="{{ $product->name }}">
                                </div>
                            </td>

                            <td class="px-4 py-3">
                                <div class="font-extrabold" style="color:#3b2aa3;">
                                    {{ $product->name }}
                                </div>
                                <div class="text-xs opacity-80" style="color:#155e75;">
                                    {{ $product->slug }}
                                </div>
                            </td>

                            <td class="px-4 py-3 font-extrabold" style="color:#155e75;">
                                {{ number_format($product->price, 2, '.', ',') }} €
                            </td>

                            <td class="px-4 py-3">
                                @if($product->is_active)
                                    <span class="px-3 py-1 rounded-xl text-xs font-extrabold"
                                          style="background-color:#2E9E7A; color:white;">Yes</span>
                                @else
                                    <span class="px-3 py-1 rounded-xl text-xs font-extrabold"
                                          style="background-color:#FFF6BF; color:#3b2aa3;">No</span>
                                @endif
                            </td>

                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="px-4 py-2 rounded-xl font-extrabold"
                                   style="background-color:#D6EEFF; color:#155e75;">
                                    Edit
                                </a>

                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                      class="inline-block"
                                      onsubmit="return confirm('Delete this product?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-4 py-2 rounded-xl font-extrabold text-white"
                                            style="background-color:#EF4444;">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6" style="color:#155e75;">
                                No products found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4" style="background-color:#D6EEFF;">
            {{ $products->links() }}
        </div>
    </div>
</x-admin-layout>