<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">Katalog Kambing</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Search & Filter -->
            <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100 mb-8">
                <form method="GET" class="space-y-4">
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="flex-1">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari jenis kambing..." class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        </div>
                        <select name="jenis" class="rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                            <option value="">Semua Jenis</option>
                            @foreach($jenisList as $jenis)
                                <option value="{{ $jenis }}" {{ request('jenis') === $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-xl text-sm font-semibold hover:bg-emerald-500 shadow-md shadow-emerald-500/20 transition-all">Cari</button>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <input type="number" name="harga_min" value="{{ request('harga_min') }}" placeholder="Harga minimum" class="rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        <input type="number" name="harga_max" value="{{ request('harga_max') }}" placeholder="Harga maksimum" class="rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        <input type="number" name="berat_min" value="{{ request('berat_min') }}" placeholder="Berat min (kg)" class="rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        <input type="number" name="berat_max" value="{{ request('berat_max') }}" placeholder="Berat max (kg)" class="rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                    </div>
                </form>
            </div>

            <!-- Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($kambing as $k)
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 group hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col">
                    <a href="{{ route('katalog.show', $k) }}" class="block relative h-56 overflow-hidden cursor-pointer">
                        @if($k->status === 'tersedia')
                            <div class="absolute top-3 right-3 z-10 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-emerald-600 shadow-sm">Tersedia</div>
                        @else
                            <div class="absolute top-3 right-3 z-10 bg-red-100 px-3 py-1 rounded-full text-xs font-bold text-red-600 shadow-sm">Terjual</div>
                        @endif
                        @if($k->foto)
                            <img src="{{ asset('storage/' . $k->foto) }}" alt="{{ $k->jenis }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-emerald-100 to-green-50 flex items-center justify-center transition-transform duration-500 group-hover:scale-110">
                                <svg class="w-16 h-16 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-60"></div>
                        <div class="absolute bottom-0 left-0 w-full p-4 text-white">
                            <p class="text-emerald-300 font-medium text-xs">Kode: KMB-{{ str_pad($k->id, 3, '0', STR_PAD_LEFT) }}</p>
                        </div>
                    </a>
                    <div class="p-5 flex-1 flex flex-col">
                        <a href="{{ route('katalog.show', $k) }}" class="block cursor-pointer">
                            <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $k->jenis }}</h3>
                            <div class="flex justify-between items-center mb-4 text-sm text-gray-500">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                                    <span>{{ $k->berat }} kg</span>
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-1.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span>{{ $k->umur }}</span>
                                </div>
                            </div>
                        </a>
                        <div class="mt-auto">
                            <div class="text-xl font-bold text-emerald-600 mb-4">{{ $k->harga_formatted }}</div>
                            @auth
                                @if($k->status === 'tersedia')
                                <div class="flex gap-2">
                                    <button onclick="window.dispatchEvent(new CustomEvent('add-to-cart', { detail: { kambingId: {{ $k->id }} } }))" class="flex-1 py-2.5 px-3 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl font-semibold transition-colors duration-300 shadow-md shadow-emerald-500/20 flex justify-center items-center gap-1.5 text-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                                        Keranjang
                                    </button>
                                    <a href="{{ route('katalog.show', $k) }}" class="py-2.5 px-3 bg-slate-900 hover:bg-slate-800 text-white rounded-xl font-semibold transition-colors duration-300 shadow-md flex justify-center items-center gap-1.5 text-sm" title="Beli langsung">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                    </a>
                                </div>
                                @else
                                <span class="block w-full py-2.5 px-4 bg-gray-300 text-gray-500 rounded-xl font-semibold text-center text-sm cursor-not-allowed">Terjual</span>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl font-semibold transition-colors duration-300 shadow-md shadow-emerald-500/20 flex justify-center items-center gap-2 text-sm">
                                    Pesan Sekarang
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-16">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-gray-500 text-lg">Kambing tidak ditemukan.</p>
                    <a href="{{ route('katalog.index') }}" class="text-emerald-600 font-semibold mt-2 inline-block">Reset Filter</a>
                </div>
                @endforelse
            </div>

            @if($kambing->hasPages())
            <div class="mt-8">
                {{ $kambing->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
