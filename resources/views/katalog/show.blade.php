<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('katalog.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="font-bold text-xl text-gray-800 leading-tight">{{ $kambing->jenis }}</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="grid grid-cols-1 md:grid-cols-2">
                    <!-- Image -->
                    <div class="h-80 md:h-auto">
                        @if($kambing->foto)
                            <img src="{{ asset('storage/' . $kambing->foto) }}" alt="{{ $kambing->jenis }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-emerald-100 to-green-50 flex items-center justify-center min-h-[320px]">
                                <svg class="w-24 h-24 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                    </div>

                    <!-- Details -->
                    <div class="p-6 sm:p-8 flex flex-col">
                        <div class="mb-2">
                            @if($kambing->status === 'tersedia')
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Tersedia</span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">Terjual</span>
                            @endif
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">{{ $kambing->jenis }}</h1>
                        <p class="text-3xl font-bold text-emerald-600 mb-6">{{ $kambing->harga_formatted }}</p>

                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="bg-gray-50 rounded-xl p-4 text-center">
                                <p class="text-sm text-gray-500">Berat</p>
                                <p class="text-lg font-bold text-gray-900">{{ $kambing->berat }} kg</p>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-4 text-center">
                                <p class="text-sm text-gray-500">Umur</p>
                                <p class="text-lg font-bold text-gray-900">{{ $kambing->umur }}</p>
                            </div>
                        </div>

                        @if($kambing->deskripsi)
                            <p class="text-gray-600 mb-6 leading-relaxed">{{ $kambing->deskripsi }}</p>
                        @endif

                        <div class="mt-auto">
                            @auth
                                @if($kambing->status === 'tersedia')
                                <!-- Add to Cart Button -->
                                <div class="mb-3">
                                    <button onclick="window.dispatchEvent(new CustomEvent('add-to-cart', { detail: { kambingId: {{ $kambing->id }} } }))" class="w-full py-3 px-4 bg-slate-900 hover:bg-slate-800 text-white rounded-xl font-semibold shadow-md transition-all text-center flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                                        Tambah ke Keranjang
                                    </button>
                                </div>

                                <div class="relative flex items-center mb-3">
                                    <div class="flex-grow border-t border-gray-200"></div>
                                    <span class="flex-shrink mx-3 text-xs text-gray-400 font-medium">atau beli langsung</span>
                                    <div class="flex-grow border-t border-gray-200"></div>
                                </div>

                                <!-- Direct Purchase Form -->
                                <form method="POST" action="{{ route('pesanan.store') }}" id="orderForm">
                                    @csrf
                                    <input type="hidden" name="kambing_id" value="{{ $kambing->id }}">

                                    <div class="mb-4">
                                        <label class="text-sm font-semibold text-gray-700 mb-2 block">Metode Pembayaran</label>
                                        <div class="grid grid-cols-2 gap-3">
                                            <label class="relative cursor-pointer">
                                                <input type="radio" name="metode_pembayaran" value="cash" class="peer sr-only" checked>
                                                <div class="p-3 border-2 border-gray-200 rounded-xl text-center peer-checked:border-emerald-500 peer-checked:bg-emerald-50 transition-all">
                                                    <p class="font-semibold text-sm">Cash / COD</p>
                                                    <p class="text-xs text-gray-500">Bayar di tempat</p>
                                                </div>
                                            </label>
                                            <label class="relative cursor-pointer">
                                                <input type="radio" name="metode_pembayaran" value="transfer" class="peer sr-only">
                                                <div class="p-3 border-2 border-gray-200 rounded-xl text-center peer-checked:border-emerald-500 peer-checked:bg-emerald-50 transition-all">
                                                    <p class="font-semibold text-sm">Transfer</p>
                                                    <p class="text-xs text-gray-500">Upload bukti</p>
                                                </div>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="text-sm font-semibold text-gray-700 mb-1 block">Catatan (opsional)</label>
                                        <textarea name="catatan" rows="2" class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm" placeholder="Tambahkan catatan..."></textarea>
                                    </div>

                                    <button type="submit" onclick="return confirm('Konfirmasi pesanan kambing ini?')" class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl font-semibold shadow-lg shadow-emerald-500/20 transition-all text-center">
                                        Pesan Sekarang
                                    </button>
                                </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="block w-full py-3 px-4 bg-slate-900 hover:bg-slate-800 text-white rounded-xl font-semibold shadow-md transition-all text-center">
                                    Login untuk Memesan
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related -->
            @if($kambingLainnya->count())
            <div class="mt-12">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Kambing Lainnya</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($kambingLainnya as $k)
                    <a href="{{ route('katalog.show', $k) }}" class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <div class="h-40 overflow-hidden">
                            @if($k->foto)
                                <img src="{{ asset('storage/' . $k->foto) }}" alt="{{ $k->jenis }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-emerald-100 to-green-50 flex items-center justify-center">
                                    <svg class="w-10 h-10 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif
                        </div>
                        <div class="p-4">
                            <h4 class="font-bold text-gray-900">{{ $k->jenis }}</h4>
                            <p class="text-emerald-600 font-bold mt-1">{{ $k->harga_formatted }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
