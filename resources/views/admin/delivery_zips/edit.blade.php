<x-admin-layout title="Edit ZIP">
    <h1 class="text-3xl font-extrabold" style="color:#3b2aa3;">Edit ZIP</h1>
    <p class="mt-1 text-sm" style="color:#155e75;">Update a postal code in the whitelist.</p>

    <div class="mt-6 rounded-2xl shadow-lg p-6" style="background-color:#E8D9FF;">
        <form method="POST" action="{{ route('admin.delivery-zips.update', $zip) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-bold mb-1" style="color:#3b2aa3;">Postal code</label>
                <input name="postal_code" value="{{ old('postal_code', $zip->postal_code) }}"
                       class="w-full rounded-xl border-0 shadow px-4 py-3"
                       style="background-color:#FFF6BF;" required>
                @error('postal_code') <div class="text-red-600 text-sm mt-1">{{ $message }}</div> @enderror
            </div>

            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $zip->is_active))>
                <span class="font-bold" style="color:#155e75;">Active</span>
            </label>

            <div class="flex gap-3">
                <button type="submit"
                        class="px-5 py-3 rounded-xl text-white font-extrabold"
                        style="background-color:#5A4FCF;">
                    Save
                </button>

                <a href="{{ route('admin.delivery-zips.index') }}"
                   class="px-5 py-3 rounded-xl font-extrabold"
                   style="background-color:#D6EEFF; color:#155e75;">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-admin-layout>