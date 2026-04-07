<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium">PLZ</label>
        <input name="postal_code" class="w-full border rounded p-2"
               value="{{ old('postal_code', $zip?->postal_code) }}" required>
        @error('postal_code') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
    </div>

    <div class="flex items-center gap-2">
        <input id="is_active" name="is_active" type="checkbox" value="1"
               @checked(old('is_active', $zip?->is_active ?? true))>
        <label for="is_active">Aktiv</label>
    </div>

    <div class="flex gap-2">
        <button class="px-4 py-2 bg-black text-white rounded" type="submit">Speichern</button>
        <a class="px-4 py-2 border rounded" href="{{ route('admin.delivery-zips.index') }}">Abbrechen</a>
    </div>
</div>