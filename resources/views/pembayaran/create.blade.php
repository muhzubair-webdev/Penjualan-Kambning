<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('pesanan.show', $pesanan) }}" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="font-bold text-xl text-gray-800 leading-tight">Upload Bukti Transfer</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <!-- Payment Info -->
            <div class="bg-gradient-to-br from-emerald-500 to-green-600 rounded-2xl p-6 text-white mb-6 shadow-lg shadow-emerald-500/20">
                <h3 class="font-bold text-lg mb-3">Informasi Pembayaran</h3>
                <div class="space-y-2 text-emerald-50">
                    <p>Pesanan <span class="font-bold text-white">#{{ $pesanan->id }}</span></p>
                    <p>Total: <span class="text-2xl font-bold text-white">{{ $pesanan->total_harga_formatted }}</span></p>
                </div>
                <div class="mt-4 p-4 bg-white/10 rounded-xl">
                    <p class="text-sm text-emerald-100">Transfer ke rekening:</p>
                    <p class="font-bold text-lg">Bank BCA - 1234567890</p>
                    <p class="text-sm">a.n. MbingStore</p>
                </div>
            </div>

            <!-- Upload Form -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <form method="POST" action="{{ route('pembayaran.store', $pesanan) }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-6">
                        <label class="text-sm font-semibold text-gray-700 mb-2 block">Foto Bukti Transfer</label>
                        <div class="border-2 border-dashed border-gray-200 rounded-xl p-8 text-center hover:border-emerald-400 transition-colors">
                            <svg class="w-10 h-10 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            <p class="text-sm text-gray-500 mb-2">Klik atau seret file ke sini</p>
                            <input type="file" name="foto_bukti" accept="image/*" required class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                        </div>
                        <x-input-error :messages="$errors->get('foto_bukti')" class="mt-2" />
                        <p class="text-xs text-gray-500 mt-2">Format: JPG, PNG. Maksimal 2MB.</p>
                    </div>

                    <button type="submit" class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-500 text-white font-semibold rounded-xl shadow-lg shadow-emerald-500/20 transition-all">
                        Kirim Bukti Transfer
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
