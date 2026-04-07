<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium">Name</label>
        <input name="name" class="w-full border rounded p-2"
               value="{{ old('name', $product?->name) }}" required>
        @error('name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium">Preis (€)</label>
        <input name="price" type="number" step="0.01" class="w-full border rounded p-2"
               value="{{ old('price', $product?->price) }}" required>
        @error('price') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium">Beschreibung</label>
        <textarea name="description" rows="4" class="w-full border rounded p-2" required>{{ old('description', $product?->description) }}</textarea>
        @error('description') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium">Pflegehinweise</label>
        <textarea name="care_info" rows="4" class="w-full border rounded p-2">{{ old('care_info', $product?->care_info) }}</textarea>
        @error('care_info') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
    </div>

    <div class="flex items-center gap-2">
        <input id="is_active" name="is_active" type="checkbox" value="1"
               @checked(old('is_active', $product?->is_active ?? true))>
        <label for="is_active">Aktiv</label>
    </div>

    <div class="flex gap-2">
        <button class="px-4 py-2 bg-black text-white rounded" type="submit">Speichern</button>
        <a class="px-4 py-2 border rounded" href="{{ route('admin.products.index') }}">Abbrechen</a>
    </div>
</div>