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

            <!-- Print Footer -->
            <div class="hidden print:block mt-8 pt-4 border-t border-gray-300 text-sm text-gray-500">
                <div class="flex justify-between">
                    <span>MbingStore - Sistem Informasi Penjualan Kambing</span>
                    <span id="print-date"></span>
                </div>
            </div>
        </div>
    </div>
    <style>
        @media print {
            /* === Page Setup === */
            @page {
                size: A4 portrait;
                margin: 15mm 15mm 20mm 15mm;
            }

            /* === Reset body and layout === */
            body {
                font-size: 12pt !important;
                line-height: 1.4 !important;
                color: #000 !important;
                background: #fff !important;
                margin: 0 !important;
                padding: 0 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            /* === Hide navigation, flash messages, layout chrome === */
            nav,
            header.bg-white.shadow-sm,
            [role="alert"] {
                display: none !important;
            }

            /* === Remove layout constraints === */
            .min-h-screen {
                min-height: auto !important;
                background: #fff !important;
            }

            .max-w-7xl {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .py-8 {
                padding-top: 0 !important;
                padding-bottom: 0 !important;
            }

            main {
                padding: 0 !important;
                margin: 0 !important;
            }

            /* === Remove decorative styles globally === */
            .shadow-sm,
            .shadow {
                box-shadow: none !important;
            }

            .rounded-2xl,
            .rounded-xl,
            .rounded-lg {
                border-radius: 0 !important;
            }

            /* === White backgrounds everywhere === */
            .bg-white,
            .bg-gray-50,
            .bg-gray-100 {
                background-color: #fff !important;
            }

            /* === Print-only report header === */
            .print\:block {
                display: block !important;
            }

            .print\:hidden {
                display: none !important;
            }

            /* === Heading sizes === */
            h1 {
                font-size: 18pt !important;
                margin-bottom: 4pt !important;
            }

            h2 {
                font-size: 16pt !important;
            }

            /* === Summary Stats Cards === */
            .grid.grid-cols-1.md\:grid-cols-4 {
                display: grid !important;
                grid-template-columns: repeat(4, 1fr) !important;
                gap: 0 !important;
                margin-bottom: 16pt !important;
                border: 1px solid #000 !important;
            }

            .grid.grid-cols-1.md\:grid-cols-4 > div {
                padding: 8pt 10pt !important;
                border: 1px solid #000 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                background: #fff !important;
            }

            .grid.grid-cols-1.md\:grid-cols-4 > div p.text-2xl {
                font-size: 13pt !important;
                color: #000 !important;
                margin-top: 2pt !important;
            }

            .grid.grid-cols-1.md\:grid-cols-4 > div p.text-sm {
                font-size: 9pt !important;
                color: #333 !important;
            }

            /* === Table container === */
            .bg-white.rounded-2xl.shadow-sm.border.border-gray-100.overflow-hidden {
                border: none !important;
                overflow: visible !important;
            }

            .overflow-x-auto {
                overflow: visible !important;
            }

            /* === Table styles === */
            table {
                width: 100% !important;
                border-collapse: collapse !important;
                font-size: 10pt !important;
            }

            thead {
                background-color: #f3f4f6 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            th {
                border: 1px solid #000 !important;
                padding: 6pt 8pt !important;
                font-size: 9pt !important;
                text-align: left !important;
                font-weight: 700 !important;
                color: #000 !important;
                text-transform: uppercase !important;
            }

            td {
                border: 1px solid #000 !important;
                padding: 5pt 8pt !important;
                font-size: 10pt !important;
                color: #000 !important;
            }

            tfoot td {
                border: 1px solid #000 !important;
                font-weight: 700 !important;
                font-size: 11pt !important;
                background-color: #f9fafb !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            /* === Payment method badges: plain text === */
            td span.rounded-lg,
            td span[class*="rounded"] {
                background: transparent !important;
                color: #000 !important;
                padding: 0 !important;
                border-radius: 0 !important;
                font-weight: 600 !important;
                font-size: 10pt !important;
            }

            /* === Page break handling === */
            tr {
                page-break-inside: avoid !important;
            }

            thead {
                display: table-header-group !important;
            }

            tfoot {
                display: table-footer-group !important;
            }

            /* === Print footer === */
            .print\:block.mt-8.pt-4 {
                margin-top: 16pt !important;
                padding-top: 8pt !important;
                border-top: 1px solid #999 !important;
                font-size: 9pt !important;
                color: #666 !important;
            }

            .print\:block.mt-8.pt-4 .flex {
                display: flex !important;
                justify-content: space-between !important;
            }
        }
    </style>

    <script>
        document.getElementById('print-date').textContent = 'Dicetak pada: ' + new Date().toLocaleString('id-ID');
    </script>
</x-app-layout>
