<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('pesanan.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="font-bold text-xl text-gray-800 leading-tight">Detail Pesanan #{{ $pesanan->id }}</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Status Timeline -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Status Pesanan</h3>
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
                <span class="px-4 py-2 rounded-xl text-sm font-bold {{ $statusColors[$pesanan->status_pesanan] ?? 'bg-gray-100 text-gray-700' }}">
                    {{ $pesanan->status_label }}
                </span>
            </div>

            <!-- Order Info -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Pesanan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Tanggal Pesan</p>
                        <p class="font-semibold text-gray-900">{{ $pesanan->tanggal_pesan->format('d F Y, H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Metode Pembayaran</p>
                        <p class="font-semibold text-gray-900">{{ ucfirst($pesanan->metode_pembayaran) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500">Total Harga</p>
                        <p class="text-2xl font-bold text-emerald-600">{{ $pesanan->total_harga_formatted }}</p>
                    </div>
                </div>
                @if($pesanan->catatan)
                    <div class="mt-4 p-3 bg-gray-50 rounded-xl">
                        <p class="text-sm text-gray-500">Catatan:</p>
                        <p class="text-gray-700">{{ $pesanan->catatan }}</p>
                    </div>
                @endif
            </div>

            <!-- Items -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Item Pesanan</h3>
                @foreach($pesanan->detailPesanan as $detail)
                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl">
                    @if($detail->kambing->foto)
                        <img src="{{ asset('storage/' . $detail->kambing->foto) }}" class="w-16 h-16 rounded-xl object-cover">
                    @else
                        <div class="w-16 h-16 rounded-xl bg-gray-200 flex items-center justify-center text-gray-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    @endif
                    <div class="flex-1">
                        <p class="font-semibold text-gray-900">{{ $detail->kambing->jenis }}</p>
                        <p class="text-sm text-gray-500">{{ $detail->kambing->berat }} kg · {{ $detail->kambing->umur }}</p>
                    </div>
                    <p class="font-bold text-gray-900">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</p>
                </div>
                @endforeach
            </div>

            <!-- Transfer Proof -->
            @if($pesanan->pembayaranTransfer)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Bukti Transfer</h3>
                <img src="{{ asset('storage/' . $pesanan->pembayaranTransfer->foto_bukti) }}" alt="Bukti Transfer" class="max-w-sm rounded-xl shadow-md">
                <p class="text-sm text-gray-500 mt-2">Diunggah: {{ $pesanan->pembayaranTransfer->tanggal_upload->format('d F Y, H:i') }}</p>
            </div>
            @endif

            <!-- Actions -->
            <div class="flex gap-3">
                @if($pesanan->metode_pembayaran === 'transfer' && $pesanan->status_pesanan === 'menunggu_pembayaran')
                    <a href="{{ route('pembayaran.create', $pesanan) }}" class="px-6 py-3 bg-emerald-600 hover:bg-emerald-500 text-white font-semibold rounded-xl shadow-lg shadow-emerald-500/20 transition-all">Upload Bukti Transfer</a>
                @endif

                @if(in_array($pesanan->status_pesanan, ['menunggu_pembayaran', 'menunggu_diambil']))
                    <form method="POST" action="{{ route('pesanan.cancel', $pesanan) }}" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="px-6 py-3 bg-red-100 hover:bg-red-200 text-red-700 font-semibold rounded-xl transition-colors">Batalkan Pesanan</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
