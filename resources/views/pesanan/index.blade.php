<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">Pesanan Saya</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @forelse($pesanan as $p)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 mb-4 overflow-hidden">
                <div class="p-5 sm:p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                        <div>
                            <h3 class="font-bold text-gray-900">Pesanan #{{ $p->id }}</h3>
                            <p class="text-sm text-gray-500">{{ $p->tanggal_pesan->format('d F Y, H:i') }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            @php
                                $statusColors = [
                                    'menunggu_pembayaran' => 'bg-yellow-100 text-yellow-700',
                                    'menunggu_validasi' => 'bg-orange-100 text-orange-700',
                                    'menunggu_diambil' => 'bg-blue-100 text-blue-700',
                                    'diproses' => 'bg-indigo-100 text-indigo-700',
                                    'selesai' => 'bg-emerald-100 text-emerald-700',
                                    'dibatalkan' => 'bg-red-100 text-red-700',
                                ];
                            @endphp
                            <span class="px-3 py-1 rounded-lg text-xs font-semibold {{ $statusColors[$p->status_pesanan] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ $p->status_label }}
                            </span>
                            <span class="px-3 py-1 rounded-lg text-xs font-semibold {{ $p->metode_pembayaran === 'cash' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                                {{ ucfirst($p->metode_pembayaran) }}
                            </span>
                        </div>
                    </div>

                    @foreach($p->detailPesanan as $detail)
                    <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-xl mb-2">
                        @if($detail->kambing->foto)
                            <img src="{{ asset('storage/' . $detail->kambing->foto) }}" class="w-14 h-14 rounded-xl object-cover">
                        @else
                            <div class="w-14 h-14 rounded-xl bg-gray-200 flex items-center justify-center text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                        <div class="flex-1">
                            <p class="font-semibold text-gray-900">{{ $detail->kambing->jenis }}</p>
                            <p class="text-sm text-gray-500">{{ $detail->kambing->berat }} kg</p>
                        </div>
                        <p class="font-bold text-gray-900">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</p>
                    </div>
                    @endforeach

                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mt-4 pt-4 border-t border-gray-100 gap-3">
                        <p class="text-lg font-bold text-gray-900">Total: <span class="text-emerald-600">{{ $p->total_harga_formatted }}</span></p>
                        <div class="flex gap-2">
                            <a href="{{ route('pesanan.show', $p) }}" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl transition-colors">Detail</a>

                            @if($p->metode_pembayaran === 'transfer' && $p->status_pesanan === 'menunggu_pembayaran')
                                <a href="{{ route('pembayaran.create', $p) }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold rounded-xl shadow-md shadow-emerald-500/20 transition-all">Upload Bukti</a>
                            @endif

                            @if(in_array($p->status_pesanan, ['menunggu_pembayaran', 'menunggu_diambil']))
                                <form method="POST" action="{{ route('pesanan.cancel', $p) }}" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="px-4 py-2 bg-red-100 hover:bg-red-200 text-red-700 text-sm font-semibold rounded-xl transition-colors">Batalkan</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <p class="text-gray-500 text-lg mb-2">Belum ada pesanan</p>
                <a href="{{ route('katalog.index') }}" class="text-emerald-600 font-semibold hover:underline">Lihat Katalog Kambing →</a>
            </div>
            @endforelse

            @if($pesanan->hasPages())
            <div class="mt-6">
                {{ $pesanan->links() }}
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
