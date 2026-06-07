@extends('layouts.customer')

@section('content')

@php
    $totalOrder = $totalOrder ?? 0;
    $totalWishlist = $totalWishlist ?? 0;
    $diproses = $diproses ?? 0;
    $voucher = $voucher ?? 0;
    $latestOrder = $latestOrder ?? null;
@endphp

<div class="bg-white rounded-3xl shadow-xl p-10">

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- PROFIL HEADER -->
    <div class="flex items-center gap-8">
        @if(Auth::user()->photo)
            <img
                src="{{ asset('storage/'.Auth::user()->photo) }}"
                class="w-28 h-28 rounded-full object-cover border-4 border-blue-400"
            >
        @else
            <div class="w-28 h-28 rounded-full bg-gradient-to-r from-green-500 to-blue-500 text-white
                        flex items-center justify-center text-5xl">
                {{ substr(Auth::user()->name,0,1) }}
            </div>
        @endif

        <div>
            <h1 class="text-4xl font-bold">{{ Auth::user()->name }}</h1>
            <p class="text-gray-500 mt-3">{{ Auth::user()->email }}</p>
            <p class="text-blue-700 mt-2 font-semibold">Customer CirengShop 🍢</p>
        </div>
    </div>

    <div class="flex flex-wrap gap-4 mt-8">
        <a
            href="{{ route('profile.edit') }}"
            class="bg-gradient-to-r from-green-500 to-blue-500 text-white px-8 py-4 rounded-2xl hover:from-green-600 hover:to-blue-600"
        >
            Edit Profil
        </a>
    </div>

    <hr class="my-10">

    <!-- STATISTIK (DARI DASHBOARD) -->
    <div class="grid md:grid-cols-4 gap-6 mb-10">
        <div class="bg-white rounded-2xl shadow p-6 border border-gray-100">
            <h2 class="font-semibold text-gray-700">Total Pesanan</h2>
            <p class="text-4xl font-bold text-green-700 mt-3">{{ $totalOrder }}</p>
        </div>

        <div class="bg-white rounded-2xl shadow p-6 border border-gray-100">
            <h2 class="font-semibold text-gray-700">Wishlist</h2>
            <p class="text-4xl font-bold text-blue-700 mt-3">{{ $totalWishlist }}</p>
        </div>

        <div class="bg-white rounded-2xl shadow p-6 border border-gray-100">
            <h2 class="font-semibold text-gray-700">Diproses</h2>
            <p class="text-4xl font-bold text-emerald-700 mt-3">{{ $diproses }}</p>
        </div>

        <div class="bg-white rounded-2xl shadow p-6 border border-gray-100">
            <h2 class="font-semibold text-gray-700">Voucher</h2>
            <p class="text-4xl font-bold text-sky-700 mt-3">{{ $voucher }}</p>
        </div>
    </div>

    <!-- PESANAN TERAKHIR (DARI DASHBOARD) -->
    @if($latestOrder)
        <div class="bg-gradient-to-r from-green-50 to-blue-50 rounded-3xl shadow p-8 border border-blue-100">
            <h2 class="text-2xl font-bold mb-6">📦 Riwayat - Pesanan Terakhir</h2>

            <div class="flex items-center justify-between gap-8 flex-wrap">
                <div class="flex items-center gap-6">
                    <img
                        src="{{ asset($latestOrder->image) }}"
                        alt="{{ $latestOrder->product_name }}"
                        class="w-28 h-28 rounded-2xl object-cover shadow-sm"
                    >

                    <div>
                        <h3 class="text-xl font-bold">{{ $latestOrder->product_name }}</h3>
                        <p class="text-gray-500 mt-2">Qty : {{ $latestOrder->qty }}</p>
                        <p class="text-green-700 font-bold text-xl mt-2">
                            Rp {{ number_format($latestOrder->price,0,',','.') }}
                        </p>

                        <span class="inline-block mt-3 bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-semibold">
                            {{ $latestOrder->status }}
                        </span>
                    </div>
                </div>

                <div class="flex gap-3">
                    @if($latestOrder->status == 'Diproses')
                        <form action="/orders/cancel/{{ $latestOrder->id }}" method="POST">
                            @csrf
                            <button class="bg-red-500 hover:bg-red-600 text-white px-5 py-3 rounded-xl">
                                ❌ Batalkan Pesanan
                            </button>
                        </form>
                    @endif

                    <a href="/orders" class="bg-gradient-to-r from-green-500 to-blue-500 hover:from-green-600 hover:to-blue-600 text-white px-5 py-3 rounded-xl">
                        Lihat Semua Pesanan
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white p-10 rounded-3xl shadow-xl text-center">
            <h2 class="text-2xl font-bold text-gray-600">Belum ada pesanan</h2>
        </div>
    @endif

    <!-- QUICK LINKS -->
    <div class="mt-10 grid md:grid-cols-2 gap-4">
        <a href="/orders" class="bg-white rounded-2xl shadow p-6 border border-gray-100 hover:shadow-lg transition">
            <div class="font-bold">📦 Riwayat Pesanan</div>
            <div class="text-gray-500 mt-1">Lihat semua status pesananmu</div>
        </a>

        <a href="/wishlist" class="bg-white rounded-2xl shadow p-6 border border-gray-100 hover:shadow-lg transition">
            <div class="font-bold">❤️ Wishlist</div>
            <div class="text-gray-500 mt-1">Produk yang kamu simpan</div>
        </a>
    </div>

</div>

@endsection

