<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <title>CirengShop</title>

    <style>
        @keyframes foodGradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .active-menu {
            background: linear-gradient(
                90deg,
                #10b981,
                #f59e0b,
                #ef4444,
                #eab308,
                #10b981
            );
            background-size: 400% 400%;
            animation: foodGradient 5s ease infinite;
            color: white !important;
            box-shadow:
                0 10px 25px -5px rgba(245, 158, 11, 0.5),
                0 0 15px rgba(234, 179, 8, 0.4);
            transform: translateY(-2px);
        }
    </style>
</head>

<body class="bg-gray-100">

<div class="flex h-screen overflow-hidden">

    <!-- SIDEBAR -->
    <div class="w-72 text-white min-h-screen p-8 shadow-2xl relative overflow-hidden flex-shrink-0">

        <div class="absolute inset-0 bg-gradient-to-b from-green-500 via-emerald-400 to-teal-500 opacity-90"></div>

        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(245,158,11,0.4),transparent_50%)]"></div>

        <div class="relative z-10">

            <!-- LOGO -->
            <a href="/products" class="block mb-10 text-center">

                <img
                    src="{{ asset('images/logo-cireng.png') }}"
                    alt="CirengShop"
                    class="w-24 h-24 mx-auto mb-3 object-contain">

                <h1 class="text-4xl font-bold drop-shadow-md">
                    CirengShop
                </h1>

            </a>

            <nav class="space-y-3">

                <a href="/products"
                    class="flex items-center gap-3 block p-4 rounded-2xl hover:bg-white/20 transition-all duration-300
                    {{ request()->is('products') ? 'active-menu' : '' }}">
                    🍢 <span>Produk</span>
                </a>

                <a href="/cart"
                    class="flex items-center gap-3 block p-4 rounded-2xl hover:bg-white/20 transition-all duration-300
                    {{ request()->is('cart') ? 'active-menu' : '' }}">
                    🛒 <span>Keranjang</span>
                </a>

                <a href="/orders"
                    class="flex items-center gap-3 block p-4 rounded-2xl hover:bg-white/20 transition-all duration-300
                    {{ request()->is('orders') ? 'active-menu' : '' }}">
                    📦 <span>Pesanan</span>
                </a>

                <a href="/wishlist"
                    class="flex items-center gap-3 block p-4 rounded-2xl hover:bg-white/20 transition-all duration-300
                    {{ request()->is('wishlist') ? 'active-menu' : '' }}">
                    ❤️ <span>Wishlist</span>
                </a>

                <a href="/customer-profile"
                    class="flex items-center gap-3 block p-4 rounded-2xl hover:bg-white/20 transition-all duration-300
                    {{ request()->is('customer-profile') ? 'active-menu' : '' }}">
                    👤 <span>Profil</span>
                </a>

            </nav>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="flex-1 flex flex-col overflow-hidden">

        <!-- NAVBAR -->
        <div class="bg-white shadow-md p-6 flex justify-between items-center flex-shrink-0">

            <h2 class="font-bold text-2xl">
                CIRENG MANTAP
            </h2>

            <!-- PROFILE DROPDOWN -->
            <div class="relative">

                <button
                    onclick="toggleProfileMenu()"
                    class="flex items-center gap-3 hover:bg-gray-100 px-3 py-2 rounded-xl transition">

                    <div class="text-right">
                        <p class="font-bold">
                            {{ Auth::user()->name }}
                        </p>

                        <p class="text-gray-500 text-sm">
                            Customer
                        </p>
                    </div>

                    @if(Auth::user()->photo)

                        <img
                            src="{{ asset('storage/' . Auth::user()->photo) }}"
                            alt="Foto Profil"
                            class="w-12 h-12 rounded-full object-cover border-2 border-green-500">

                    @else

                        <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-500 to-orange-500 text-white flex items-center justify-center text-xl font-bold">
                            {{ strtoupper(substr(Auth::user()->name,0,1)) }}
                        </div>

                    @endif

                    <span class="text-gray-500">
                        ▼
                    </span>

                </button>

                <!-- MENU -->
                <div
                    id="profileMenu"
                    class="hidden absolute right-0 mt-2 w-60 bg-white rounded-2xl shadow-xl border z-50 overflow-hidden">

                    <a
                        href="/customer-profile"
                        class="block px-5 py-3 hover:bg-gray-100">
                        👤 Profil Saya
                    </a>

                    <a
                        href="{{ route('profile.edit') }}"
                        class="block px-5 py-3 hover:bg-gray-100">
                        ✏️ Edit Profil
                    </a>

                    <hr>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button
                            type="submit"
                            class="w-full text-left px-5 py-3 hover:bg-red-50 text-red-600">

                            🚪 Logout

                        </button>
                    </form>

                </div>

            </div>

        </div>

        <!-- PAGE CONTENT -->
        <div class="flex-1 p-10 overflow-auto bg-gray-50">

            @yield('content')

        </div>

    </div>

</div>

<script>
function toggleProfileMenu() {
    document
        .getElementById('profileMenu')
        .classList
        .toggle('hidden');
}

window.addEventListener('click', function(e){

    const menu = document.getElementById('profileMenu');

    if(
        !e.target.closest('#profileMenu') &&
        !e.target.closest('button')
    ){
        menu.classList.add('hidden');
    }

});
</script>

</body>
</html>