<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">Kelola Pesanan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filters -->
            <div class="bg-white rounded-2xl p-4 shadow-sm border border-gray-100 mb-6">
                <form method="GET" class="flex flex-col sm:flex-row gap-3">
                    <select name="status" class="rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        <option value="">Semua Status</option>
                        @foreach(App\Models\Pesanan::STATUS_LABELS as $key => $label)
                            <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <select name="metode" class="rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm">
                        <option value="">Semua Metode</option>
                        <option value="cash" {{ request('metode') === 'cash' ? 'selected' : '' }}>Cash</option>
                        <option value="transfer" {{ request('metode') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                    </select>
                    <button type="submit" class="px-6 py-2 bg-slate-900 text-white rounded-xl text-sm font-semibold hover:bg-slate-800 transition-colors">Filter</button>
                </form>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Pembeli</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Total</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Metode</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($pesanan as $p)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">#{{ $p->id }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $p->user->name }}</td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $p->total_harga_formatted }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ $p->metode_pembayaran === 'cash' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                                        {{ ucfirst($p->metode_pembayaran) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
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
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ $statusColors[$p->status_pesanan] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ $p->status_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $p->tanggal_pesan->format('d M Y') }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.pesanan.show', $p) }}" class="text-emerald-600 hover:text-emerald-700 font-semibold text-sm">Detail</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">Belum ada pesanan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($pesanan->hasPages())
                <div class="p-4 border-t border-gray-100">
                    {{ $pesanan->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
