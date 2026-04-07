<x-admin-layout title="Orders">
    <div class="flex items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-extrabold" style="color:#3b2aa3;">Orders</h1>
            <p class="mt-1 text-sm" style="color:#155e75;">View and manage customer orders.</p>
        </div>
    </div>

    <div class="mt-6 rounded-2xl shadow-lg overflow-hidden" style="background-color:#E8D9FF;">
        <div class="p-4" style="background-color:#D6EEFF;">
            <div class="font-extrabold" style="color:#155e75;">Latest orders</div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead style="background-color:#FFF6BF;">
                    <tr class="text-left">
                        <th class="px-4 py-3 font-extrabold" style="color:#155e75;">Order</th>
                        <th class="px-4 py-3 font-extrabold" style="color:#155e75;">Customer</th>
                        <th class="px-4 py-3 font-extrabold" style="color:#155e75;">Items</th>
                        <th class="px-4 py-3 font-extrabold" style="color:#155e75;">Total</th>
                        <th class="px-4 py-3 font-extrabold" style="color:#155e75;">Status</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y" style="background-color:#E8D9FF; border-color: rgba(0,0,0,.06);">
                    @forelse($orders as $order)
                        <tr>
                            <td class="px-4 py-3 font-bold" style="color:#3b2aa3;">{{ $order->order_number }}</td>
                            <td class="px-4 py-3" style="color:#155e75;">
                                {{ $order->customer_name }}<br>
                                <span class="text-xs opacity-80">{{ $order->postal_code }} • {{ $order->city }}</span>
                            </td>
                            <td class="px-4 py-3 font-bold" style="color:#155e75;">{{ $order->items_count }}</td>
                            <td class="px-4 py-3 font-extrabold" style="color:#155e75;">
                                {{ number_format($order->total, 2, '.', ',') }} €
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-3 py-1 rounded-xl text-xs font-extrabold"
                                      style="background-color:#FFF6BF; color:#3b2aa3;">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="px-4 py-2 rounded-xl font-extrabold text-white"
                                   style="background-color:#5A4FCF;">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6" style="color:#155e75;">
                                No orders yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4" style="background-color:#D6EEFF;">
            {{ $orders->links() }}
        </div>
    </div>
</x-admin-layout>