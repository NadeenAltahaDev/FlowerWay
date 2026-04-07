<x-admin-layout title="Edit Product">
    <h1 class="text-3xl font-extrabold" style="color:#3b2aa3;">Edit Product</h1>

    <div class="mt-6 rounded-2xl shadow-lg p-6" style="background-color:#E8D9FF;">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-bold mb-1" style="color:#3b2aa3;">Name</label>
                <input name="name" value="{{ old('name', $product->name) }}"
                       class="w-full rounded-xl border-0 shadow px-4 py-3"
                       style="background-color:#FFF6BF;" required>
                @error('name') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="block font-bold mb-1" style="color:#3b2aa3;">Description</label>
                <textarea name="description" rows="3"
                          class="w-full rounded-xl border-0 shadow px-4 py-3"
                          style="background-color:#FFF6BF;" required>{{ old('description', $product->description) }}</textarea>
                @error('description') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="block font-bold mb-1" style="color:#3b2aa3;">Care info</label>
                <textarea name="care_info" rows="3"
                          class="w-full rounded-xl border-0 shadow px-4 py-3"
                          style="background-color:#FFF6BF;" required>{{ old('care_info', $product->care_info) }}</textarea>
                @error('care_info') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold mb-1" style="color:#3b2aa3;">Price (€)</label>
                    <input name="price" value="{{ old('price', $product->price) }}"
                           class="w-full rounded-xl border-0 shadow px-4 py-3"
                           style="background-color:#FFF6BF;" required>
                    @error('price') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="block font-bold mb-1" style="color:#3b2aa3;">Image path</label>
                    <input name="image_path" value="{{ old('image_path', $product->image_path) }}"
                           class="w-full rounded-xl border-0 shadow px-4 py-3"
                           style="background-color:#FFF6BF;">
                    @error('image_path') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))>
                <span class="font-bold" style="color:#155e75;">Active</span>
            </label>

            <div class="flex gap-3">
                <button type="submit"
                        class="px-5 py-3 rounded-xl text-white font-extrabold"
                        style="background-color:#5A4FCF;">
                    Save
                </button>

                <a href="{{ route('admin.products.index') }}"
                   class="px-5 py-3 rounded-xl font-extrabold"
                   style="background-color:#D6EEFF; color:#155e75;">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>