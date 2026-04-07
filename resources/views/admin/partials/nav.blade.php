<nav class="border-b shadow-sm" style="background-color:#D6EEFF; border-color: rgba(0,0,0,.06);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.products.index') }}" class="flex items-center gap-2 font-extrabold"
               style="color:#155e75;">
                <img src="{{ asset('images/logo.svg') }}" alt="FlowerWay" class="h-9 w-9">
                <span>FlowerWay Admin</span>
            </a>

            
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.products.index') }}"
               class="px-4 py-2 rounded-xl font-bold"
               style="background-color:#E8D9FF; color:#3b2aa3;">
                Products
            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="px-4 py-2 rounded-xl font-bold"
               style="background-color:#E8D9FF; color:#3b2aa3;">
                Orders
            </a>

            <a href="{{ route('admin.delivery-zips.index') }}"
               class="px-4 py-2 rounded-xl font-bold"
               style="background-color:#E8D9FF; color:#3b2aa3;">
                Delivery Areas
            </a>

            <a href="{{ route('shop.home') }}"
               class="px-4 py-2 rounded-xl font-bold"
               style="background-color:#FFF6BF; color:#155e75;">
                Shop
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="px-4 py-2 rounded-xl font-extrabold text-white"
                        style="background-color:#5A4FCF;">
                    Log out
                </button>
            </form>
        </div>
    </div>
</nav>