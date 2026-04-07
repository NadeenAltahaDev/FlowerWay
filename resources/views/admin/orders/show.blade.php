<x-admin-layout :title="'Order ' . $order->order_number">
    <div class="flex flex-col lg:flex-row gap-6">
        <div class="flex-1">
            <h1 class="text-3xl font-extrabold" style="color:#3b2aa3;">
                Order {{ $order->order_number }}
            </h1>
            <p class="mt-1 text-sm" style="color:#155e75;">
                Created: {{ $order->created_at->format('Y-m-d H:i') }}
            </p>

            <div class="mt-6 rounded-2xl shadow-lg overflow-hidden" style="background-color:#E8D9FF;">
                <div class="p-4" style="background-color:#D6EEFF;">
                    <div class="font-extrabold" style="color:#155e75;">Customer</div>
                </div>

                <div class="p-5 space-y-2" style="color:#155e75;">
                    <div><span class="font-bold">Name:</span> {{ $order->customer_name }}</div>
                    <div><span class="font-bold">Phone:</span> {{ $order->customer_phone }}</div>
                    <div><span class="font-bold">Address:</span> {{ $order->address_line }}, {{ $order->postal_code }} {{ $order->city }}</div>
                    <div><span class="font-bold">Payment:</span> {{ $order->payment_method }} ({{ $order->payment_status }})</div>
                </div>
            </div>

            <div class="mt-6 rounded-2xl shadow-lg overflow-hidden" style="background-color:#E8D9FF;">
                <div class="p-4" style="background-color:#D6EEFF;">
                    <div class="font-extrabold" style="color:#155e75;">Items</div>
                </div>

                <div class="divide-y" style="background-color:#E8D9FF; border-color: rgba(0,0,0,.06);">
                    @foreach($order->items as $item)
                        <div class="p-5 flex items-center justify-between">
                            <div>
                                <div class="font-extrabold" style="color:#3b2aa3;">{{ $item->product_name_snapshot }}</div>
                                <div class="text-sm" style="color:#155e75;">
                                    {{ number_format($item->unit_price_snapshot, 2, '.', ',') }} € × {{ $item->quantity }}
                                </div>
                            </div>
                            <div class="text-lg font-extrabold" style="color:#155e75;">
                                {{ number_format($item->line_total, 2, '.', ',') }} €
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="p-5" style="background-color:#D6EEFF;">
                    <div class="flex justify-between text-sm font-bold" style="color:#155e75;">
                        <span>Subtotal</span><span>{{ number_format($order->subtotal, 2, '.', ',') }} €</span>
                    </div>
                    <div class="flex justify-between text-sm font-bold mt-2" style="color:#155e75;">
                        <span>Delivery</span><span>{{ number_format($order->delivery_fee, 2, '.', ',') }} €</span>
                    </div>
                    <div class="flex justify-between text-lg font-extrabold mt-3" style="color:#155e75;">
                        <span>Total</span><span>{{ number_format($order->total, 2, '.', ',') }} €</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-96">
            <div class="rounded-2xl shadow-lg p-6 sticky top-6" style="background-color:#D6EEFF;">
                <h2 class="text-xl font-extrabold" style="color:#155e75;">Update status</h2>

                <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="mt-4 space-y-3">
                    @csrf
                    @method('PATCH')

                    <label class="block text-sm font-bold" style="color:#155e75;">Status</label>
                    <select name="status"
                            class="w-full rounded-xl border-0 shadow px-4 py-3"
                            style="background-color:#FFF6BF;">
                        @foreach($statusOptions as $value => $label)
                            <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>

                    @error('status')
                        <div class="text-red-600 text-sm">{{ $message }}</div>
                    @enderror

                    <button type="submit"
                            class="w-full px-5 py-3 rounded-xl text-white font-extrabold"
                            style="background-color:#5A4FCF;">
                        Save
                    </button>
                </form>

                <a href="{{ route('admin.orders.index') }}"
                   class="inline-block mt-4 underline font-semibold"
                   style="color:#155e75;">
                    ← Back to orders
                </a>
            </div>
        </div>
    </div>
</x-admin-layout>