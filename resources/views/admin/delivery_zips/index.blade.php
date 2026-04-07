<x-admin-layout title="Delivery Areas">
    <div class="flex items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold" style="color:#3b2aa3;">Delivery Areas</h1>
            <p class="mt-1 text-sm" style="color:#155e75;">ZIP whitelist used for local delivery.</p>
        </div>

        <a href="{{ route('admin.delivery-zips.create') }}"
           class="px-5 py-3 rounded-xl text-white font-extrabold"
           style="background-color:#5A4FCF;">
            + Add ZIP
        </a>
    </div>

    <div class="mt-6 rounded-2xl shadow-lg overflow-hidden" style="background-color:#E8D9FF;">
        <div class="p-4" style="background-color:#D6EEFF;">
            <div class="font-extrabold" style="color:#155e75;">ZIP list</div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead style="background-color:#FFF6BF;">
                    <tr class="text-left">
                        <th class="px-4 py-3 font-extrabold" style="color:#155e75;">ZIP</th>
                        <th class="px-4 py-3 font-extrabold" style="color:#155e75;">Active</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y" style="background-color:#E8D9FF; border-color: rgba(0,0,0,.06);">
                    @forelse($zips as $zip)
                        <tr>
                            <td class="px-4 py-3 font-extrabold" style="color:#3b2aa3;">
                                {{ $zip->postal_code }}
                            </td>
                            <td class="px-4 py-3">
                                @if($zip->is_active)
                                    <span class="px-3 py-1 rounded-xl text-xs font-extrabold"
                                          style="background-color:#2E9E7A; color:white;">
                                        Yes
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-xl text-xs font-extrabold"
                                          style="background-color:#FFF6BF; color:#3b2aa3;">
                                        No
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.delivery-zips.edit', $zip) }}"
                                   class="px-4 py-2 rounded-xl font-extrabold"
                                   style="background-color:#D6EEFF; color:#155e75;">
                                    Edit
                                </a>

                                <form method="POST" action="{{ route('admin.delivery-zips.destroy', $zip) }}"
                                      class="inline-block"
                                      onsubmit="return confirm('Delete this ZIP?')">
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
                            <td colspan="3" class="px-4 py-6" style="color:#155e75;">No ZIPs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4" style="background-color:#D6EEFF;">
            {{ $zips->links() }}
        </div>
    </div>
</x-admin-layout>