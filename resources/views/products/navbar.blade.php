<nav class="bg-white shadow-sm rounded-xl mb-6">
    <div class="w-full px-6 py-3 flex justify-between items-center">
        <div class="flex items-center gap-8">
            <span class="font-bold text-lg text-pink-700 tracking-wide">Flower of Life</span>
            <div class="flex gap-5 text-sm font-medium">
                {{-- Menu Product --}}
                <a href="{{ route('products.index') }}"
                   class="{{ request()->routeIs('products.index') ? 'text-pink-700 border-b-2 border-pink-700 pb-1' : 'text-gray-500 hover:text-pink-700' }} flex items-center gap-1 transition">
                    <span class="material-icons text-base">inventory_2</span>
                    Item
                </a>

                {{-- Menu Transaksi --}}
                <a href="#" class="text-gray-500 hover:text-pink-700 flex items-center gap-1 transition">
                    <span class="material-icons text-base">receipt_long</span>
                    Transaksi
                </a>
            </div>
        </div>

        {{-- Logout --}}
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="text-gray-500 hover:text-red-500 font-medium flex items-center gap-1 transition cursor-pointer">
                <span class="material-icons text-base">logout</span>
                Keluar
            </button>
        </form>
    </div>
</nav>