<x-app-layout>

<div class="min-h-screen bg-gradient-to-br from-green-50 to-blue-50">

    <!-- HEADER SIMPLE (NO SIDEBAR / NO DASHBOARD MENU) -->
    <div class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">

            <h1 class="text-2xl font-bold text-green-600">
                🍢 CirengShop
            </h1>

            <div class="flex gap-3 items-center">

                <span class="text-gray-600 text-sm">
                    Kelompok 2
                </span>

                <a href="{{ route('profile.edit') }}"
                   class="px-4 py-2 rounded-xl bg-gradient-to-r from-green-500 to-blue-500 text-white text-sm">
                    Profil
                </a>

            </div>

        </div>
    </div>

    <!-- HERO SIMPLE -->
    <div class="max-w-7xl mx-auto px-4 mt-6">
        <div class="bg-white p-6 rounded-2xl shadow">

            <h2 class="text-xl font-bold text-gray-800">
                🍢 Selamat Datang di CirengShop!
            </h2>

            <p class="text-gray-500 mt-1">
                Pilih cireng favoritmu dan nikmati sekarang juga 🔥
            </p>

        </div>
    </div>

    <!-- PRODUK GRID (FOCUS UTAMA) -->
    <div class="max-w-7xl mx-auto px-4 mt-6 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">

        @forelse($products as $product)

        <div class="bg-white rounded-2xl shadow hover:shadow-lg transition">

            <img src="{{ asset('storage/'.$product->image) }}"
                 class="h-32 w-full object-cover rounded-t-2xl">

            <div class="p-3">

                <h2 class="font-semibold text-gray-800">
                    {{ $product->name }}
                </h2>

                <p class="text-green-600 font-bold mt-1">
                    Rp {{ number_format($product->price) }}
                </p>

                <button class="mt-3 w-full bg-gradient-to-r from-green-500 to-blue-500 text-white py-2 rounded-xl">
                    + Keranjang
                </button>

            </div>

        </div>

        @empty
        <p class="col-span-full text-center text-gray-500">
            Tidak ada produk
        </p>
        @endforelse

    </div>

</div>

</x-app-layout>