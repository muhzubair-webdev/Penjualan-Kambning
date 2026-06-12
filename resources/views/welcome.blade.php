<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Kambing - Penjualan Kambing Premium</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        .glass-nav {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(16, 185, 129, 0.15);
        }
        .gradient-text {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-bg {
            background: radial-gradient(circle at 80% 20%, rgba(16, 185, 129, 0.1) 0%, rgba(248, 250, 252, 0) 50%);
        }
        .img-overlay {
            background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 100%);
        }
    </style>
</head>
<body class="antialiased selection:bg-emerald-500 selection:text-white">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 glass-nav transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center gap-2 cursor-pointer">
                    <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-emerald-500/30">
                        K
                    </div>
                    <span class="font-bold text-2xl tracking-tight text-slate-800">Mbing<span class="text-emerald-600">Store</span></span>
                </a>
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-emerald-600 font-semibold hover:text-emerald-700 transition-colors">Beranda</a>
                    <a href="#katalog" class="text-slate-600 font-medium hover:text-emerald-600 transition-colors">Katalog</a>
                    <a href="#cara-pesan" class="text-slate-600 font-medium hover:text-emerald-600 transition-colors">Cara Pesan</a>
                    <a href="#tentang-kami" class="text-slate-600 font-medium hover:text-emerald-600 transition-colors">Tentang Kami</a>
                </div>
                <div class="flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-slate-600 font-medium hover:text-emerald-600 transition-colors">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="hidden md:inline-flex text-slate-600 font-medium hover:text-emerald-600 transition-colors">Masuk</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-5 py-2.5 border border-transparent text-sm font-semibold rounded-full text-white bg-slate-900 hover:bg-slate-800 shadow-md hover:shadow-lg transition-all">Daftar</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden hero-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-emerald-50 border border-emerald-100 text-emerald-700 font-medium text-sm mb-6 shadow-sm">
                    <span class="relative flex h-2.5 w-2.5">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                    </span>
                    Tersedia {{ $totalTersedia }} Ekor Kambing Siap Kirim
                </div>
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold tracking-tight mb-8 leading-tight">
                    Temukan Kambing <br class="hidden md:block" />
                    <span class="gradient-text">Kualitas Premium</span>
                </h1>
                <p class="mt-4 text-xl text-slate-600 mb-10 leading-relaxed">
                    Kami menyediakan berbagai jenis kambing sehat, terawat, dan sesuai syariat untuk kebutuhan aqiqah, qurban, maupun ternak.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="#katalog" class="inline-flex items-center justify-center px-8 py-4 text-base font-semibold rounded-full text-white bg-emerald-600 hover:bg-emerald-500 shadow-lg shadow-emerald-500/30 hover:shadow-xl hover:shadow-emerald-500/40 hover:-translate-y-1 transition-all duration-300">
                        Lihat Katalog
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M12.293 5.293a1 1 0 011.414 0l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </a>
                    <a href="#cara-pesan" class="inline-flex items-center justify-center px-8 py-4 text-base font-semibold rounded-full text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 hover:border-slate-300 shadow-sm hover:shadow-md transition-all duration-300">
                        Cara Pemesanan
                    </a>
                </div>
            </div>
        </div>

        <!-- Decorative elements -->
        <div class="absolute top-1/4 left-10 w-64 h-64 bg-emerald-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute top-1/3 right-10 w-72 h-72 bg-teal-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
    </div>

    <!-- Filters & Search Section -->
    <div id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <form action="{{ route('katalog.index') }}" method="GET" class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12 bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex-1 w-full">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <input type="text" name="search" class="block w-full pl-11 pr-4 py-3 bg-slate-50 border-transparent rounded-xl text-slate-900 placeholder-slate-400 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition-all sm:text-sm" placeholder="Cari jenis kambing...">
                </div>
            </div>
            <div class="flex items-center gap-3 overflow-x-auto pb-2 md:pb-0">
                <button type="submit" name="jenis" value="" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-medium text-sm whitespace-nowrap shadow-md shadow-emerald-500/20">Semua</button>
                <button type="submit" name="jenis" value="Etawa" class="px-5 py-2.5 rounded-xl bg-slate-50 text-slate-600 hover:bg-slate-100 font-medium text-sm whitespace-nowrap border border-slate-200 transition-colors">Etawa</button>
                <button type="submit" name="jenis" value="Jawarandu" class="px-5 py-2.5 rounded-xl bg-slate-50 text-slate-600 hover:bg-slate-100 font-medium text-sm whitespace-nowrap border border-slate-200 transition-colors">Jawarandu</button>
                <button type="submit" name="jenis" value="Boer" class="px-5 py-2.5 rounded-xl bg-slate-50 text-slate-600 hover:bg-slate-100 font-medium text-sm whitespace-nowrap border border-slate-200 transition-colors">Boer</button>
                <a href="{{ route('katalog.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-50 text-slate-600 hover:bg-slate-100 font-medium text-sm whitespace-nowrap border border-slate-200 transition-colors flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filter Harga
                </a>
            </div>
        </form>

        <!-- Catalog Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @forelse($kambing as $k)
            <div class="bg-white rounded-2xl overflow-hidden card-hover border border-slate-100 group relative flex flex-col">
                @if($k->status === 'tersedia')
                    <div class="absolute top-4 right-4 z-10 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-emerald-600 shadow-sm">
                        Tersedia
                    </div>
                @else
                    <div class="absolute top-4 right-4 z-10 bg-red-100 px-3 py-1 rounded-full text-xs font-bold text-red-600 shadow-sm">
                        Terjual
                    </div>
                @endif
                <a href="{{ route('katalog.show', $k) }}" class="block relative h-64 overflow-hidden cursor-pointer">
                    @if($k->foto)
                        <img src="{{ asset('storage/' . $k->foto) }}" alt="{{ $k->jenis }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-emerald-100 to-green-50 flex items-center justify-center transition-transform duration-700 group-hover:scale-110">
                            <svg class="w-16 h-16 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    @endif
                    <div class="absolute inset-0 img-overlay opacity-60"></div>
                    <div class="absolute bottom-0 left-0 w-full p-4 text-white">
                        <h3 class="text-xl font-bold mb-1">{{ $k->jenis }}</h3>
                        <p class="text-emerald-300 font-medium text-sm">Kode: KMB-{{ str_pad($k->id, 3, '0', STR_PAD_LEFT) }}</p>
                    </div>
                </a>
                <div class="p-5 flex-1 flex flex-col">
                    <a href="{{ route('katalog.show', $k) }}" class="flex justify-between items-center mb-4 text-sm cursor-pointer block">
                        <div class="flex items-center text-slate-500">
                            <svg class="w-4 h-4 mr-1.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                            <span class="font-medium">{{ $k->berat }} kg</span>
                        </div>
                        <div class="flex items-center text-slate-500">
                            <svg class="w-4 h-4 mr-1.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="font-medium">{{ $k->umur }}</span>
                        </div>
                    </a>
                    <div class="mt-auto">
                        <div class="text-2xl font-bold text-slate-900 mb-4">{{ $k->harga_formatted }}</div>
                        @auth
                            <a href="{{ route('katalog.show', $k) }}" class="w-full py-3 px-4 bg-slate-900 hover:bg-emerald-600 text-white rounded-xl font-semibold transition-colors duration-300 shadow-md flex justify-center items-center gap-2">
                                Pesan Sekarang
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="w-full py-3 px-4 bg-slate-900 hover:bg-emerald-600 text-white rounded-xl font-semibold transition-colors duration-300 shadow-md flex justify-center items-center gap-2">
                                Pesan Sekarang
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <p class="text-slate-500">Belum ada data kambing yang tersedia saat ini.</p>
            </div>
            @endforelse
        </div>

        <!-- Pagination/Load More -->
        <div class="mt-12 flex justify-center">
            <a href="{{ route('katalog.index') }}" class="px-8 py-3 bg-white border border-slate-200 text-slate-700 font-semibold rounded-full hover:bg-slate-50 hover:border-slate-300 hover:shadow-sm transition-all">
                Lihat Semua Katalog
            </a>
        </div>
    </div>

    <!-- How to Order -->
    <div id="cara-pesan" class="bg-slate-900 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4">Cara Pemesanan Mudah</h2>
                <p class="text-slate-400 max-w-2xl mx-auto">Kami menyediakan dua metode pembayaran yang aman dan praktis untuk kenyamanan transaksi Anda.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-slate-800 p-8 rounded-2xl border border-slate-700 text-center">
                    <div class="w-16 h-16 bg-emerald-500/20 text-emerald-400 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">1. Pilih Kambing</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Cari dan pilih kambing yang sesuai dengan kriteria dan budget Anda dari katalog kami.</p>
                </div>

                <div class="bg-slate-800 p-8 rounded-2xl border border-slate-700 text-center relative">
                    <div class="hidden md:block absolute top-1/2 -right-4 w-8 h-0.5 bg-slate-700"></div>
                    <div class="hidden md:block absolute top-1/2 -left-4 w-8 h-0.5 bg-slate-700"></div>
                    <div class="w-16 h-16 bg-emerald-500/20 text-emerald-400 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">2. Masukkan Keranjang</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Buat akun untuk melanjutkan pemesanan dan masuk ke halaman checkout.</p>
                </div>

                <div class="bg-slate-800 p-8 rounded-2xl border border-slate-700 text-center">
                    <div class="w-16 h-16 bg-emerald-500/20 text-emerald-400 rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">3. Bayar (Cash / Transfer)</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">Pilih pembayaran cash di tempat atau transfer manual dengan unggah bukti transfer.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- About Us / Tentang Kami -->
    <div id="tentang-kami" class="bg-white py-20 border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold mb-6 text-slate-900">Tentang MbingStore</h2>
                    <p class="text-slate-600 text-lg leading-relaxed mb-6">
                        MbingStore adalah platform digital terpercaya untuk kebutuhan kambing aqiqah, qurban, dan ternak. Kami berkomitmen untuk menyediakan kambing berkualitas premium yang dirawat dengan baik dan memenuhi syariat.
                    </p>
                    <p class="text-slate-600 text-lg leading-relaxed mb-8">
                        Dengan pengalaman bertahun-tahun di bidang peternakan, kami memastikan setiap kambing yang Anda terima dalam kondisi sehat dan siap untuk berbagai kebutuhan Anda.
                    </p>
                    <div class="flex gap-4">
                        <div class="bg-emerald-50 p-4 rounded-xl">
                            <h4 class="font-bold text-emerald-700 text-xl mb-1">100+</h4>
                            <p class="text-emerald-600 text-sm font-medium">Peternak Mitra</p>
                        </div>
                        <div class="bg-emerald-50 p-4 rounded-xl">
                            <h4 class="font-bold text-emerald-700 text-xl mb-1">5000+</h4>
                            <p class="text-emerald-600 text-sm font-medium">Kambing Terjual</p>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-tr from-emerald-500 to-teal-400 rounded-3xl transform rotate-3 scale-105 opacity-20"></div>
                    <img src="https://images.unsplash.com/photo-1524024973431-2ad916746881?auto=format&fit=crop&w=800&q=80" alt="Peternakan MbingStore" class="rounded-3xl shadow-xl relative z-10 w-full object-cover h-96">
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-slate-50 border-t border-slate-200 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex-shrink-0 flex items-center gap-2 mb-6">
                        <div class="w-8 h-8 bg-gradient-to-br from-emerald-500 to-green-600 rounded-lg flex items-center justify-center text-white font-bold shadow-md">
                            K
                        </div>
                        <span class="font-bold text-xl tracking-tight text-slate-800">Mbing<span class="text-emerald-600">Store</span></span>
                    </div>
                    <p class="text-slate-500 mb-6 max-w-sm leading-relaxed">Platform digital terpercaya untuk kebutuhan kambing aqiqah, qurban, dan ternak dengan kualitas premium.</p>
                </div>
                <div>
                    <h4 class="font-bold text-slate-900 mb-4">Tautan Singkat</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" class="text-slate-500 hover:text-emerald-600 transition-colors">Beranda</a></li>
                        <li><a href="#katalog" class="text-slate-500 hover:text-emerald-600 transition-colors">Katalog Kambing</a></li>
                        <li><a href="#cara-pesan" class="text-slate-500 hover:text-emerald-600 transition-colors">Cara Pemesanan</a></li>
                        @guest
                            <li><a href="{{ route('login') }}" class="text-slate-500 hover:text-emerald-600 transition-colors">Masuk / Daftar</a></li>
                        @else
                            <li><a href="{{ url('/dashboard') }}" class="text-slate-500 hover:text-emerald-600 transition-colors">Dashboard Saya</a></li>
                        @endguest
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-slate-900 mb-4">Kontak</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start text-slate-500">
                            <svg class="w-5 h-5 mr-3 mt-0.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Jl. Poros Pomalla Boipinang, Desa Tandebura, Watubangga, Kabupaten Kolaka, Sulawesi Tenggara
                        </li>
                        <li class="flex items-center text-slate-500">
                            <svg class="w-5 h-5 mr-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            +62 813-5523-4693
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-200 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-sm text-slate-500">
                    &copy; {{ date('Y') }} MbingStore. Hak Cipta Dilindungi.
                </p>
            </div>
        </div>
    </footer>
</body>
</html>
