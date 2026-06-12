<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl text-gray-800 leading-tight">Laporan Penjualan</h2>
            <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold rounded-xl transition-all gap-2 print:hidden">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Cetak Laporan
            </button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Date Filter -->
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mb-6 print:hidden">
                <form method="GET" class="flex flex-col sm:flex-row gap-3 items-end">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Dari Tanggal</label>
                        <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}" class="mt-1 block w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-700">Sampai Tanggal</label>
                        <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}" class="mt-1 block w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                    </div>
                    <button type="submit" class="px-6 py-2.5 bg-slate-900 text-white rounded-xl text-sm font-semibold hover:bg-slate-800 transition-colors">Tampilkan</button>
                </form>
            </div>

            <!-- Summary Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <p class="text-sm font-medium text-gray-500">Total Pendapatan</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <p class="text-sm font-medium text-gray-500">Total Transaksi</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalTransaksi }}</p>
                </div>
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <p class="text-sm font-medium text-gray-500">Pembayaran Cash</p>
                    <p class="text-2xl font-bold text-blue-600 mt-1">Rp {{ number_format($pendapatanCash, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <p class="text-sm font-medium text-gray-500">Pembayaran Transfer</p>
                    <p class="text-2xl font-bold text-purple-600 mt-1">Rp {{ number_format($pendapatanTransfer, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Report Header (print only) -->
            <div class="hidden print:block mb-6">
                <h1 class="text-2xl font-bold text-center">Laporan Penjualan - MbingStore</h1>
                <p class="text-center text-gray-600">Periode: {{ $tanggalMulai }} s/d {{ $tanggalSelesai }}</p>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">No</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Pembeli</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Item</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Metode</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($pesanan as $i => $p)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $i + 1 }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $p->tanggal_pesan->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $p->user->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    @foreach($p->detailPesanan as $detail)
                                        {{ $detail->kambing->jenis }}@if(!$loop->last), @endif
                                    @endforeach
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ $p->metode_pembayaran === 'cash' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                                        {{ ucfirst($p->metode_pembayaran) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $p->total_harga_formatted }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">Tidak ada transaksi pada periode ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                        @if($pesanan->count() > 0)
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-sm font-bold text-gray-900 text-right">Grand Total:</td>
                                <td class="px-6 py-4 text-sm font-bold text-emerald-600">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
