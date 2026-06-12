<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.kambing.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="font-bold text-xl text-gray-800 leading-tight">Edit Kambing: {{ $kambing->jenis }}</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">
                <form method="POST" action="{{ route('admin.kambing.update', $kambing) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="space-y-5">
                        <div>
                            <x-input-label for="jenis" value="Jenis Kambing" />
                            <x-text-input id="jenis" name="jenis" type="text" class="mt-1 block w-full rounded-xl" :value="old('jenis', $kambing->jenis)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('jenis')" />
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="berat" value="Berat (kg)" />
                                <x-text-input id="berat" name="berat" type="number" step="0.01" class="mt-1 block w-full rounded-xl" :value="old('berat', $kambing->berat)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('berat')" />
                            </div>
                            <div>
                                <x-input-label for="umur" value="Umur" />
                                <x-text-input id="umur" name="umur" type="text" class="mt-1 block w-full rounded-xl" :value="old('umur', $kambing->umur)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('umur')" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="harga" value="Harga (Rp)" />
                            <x-text-input id="harga" name="harga" type="number" class="mt-1 block w-full rounded-xl" :value="old('harga', $kambing->harga)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('harga')" />
                        </div>

                        <div>
                            <x-input-label for="deskripsi" value="Deskripsi" />
                            <textarea id="deskripsi" name="deskripsi" rows="3" class="mt-1 block w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">{{ old('deskripsi', $kambing->deskripsi) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('deskripsi')" />
                        </div>

                        <div>
                            <x-input-label for="foto" value="Foto Kambing" />
                            @if($kambing->foto)
                                <div class="mt-2 mb-3">
                                    <img src="{{ asset('storage/' . $kambing->foto) }}" alt="{{ $kambing->jenis }}" class="w-32 h-32 rounded-xl object-cover">
                                    <p class="text-xs text-gray-500 mt-1">Foto saat ini</p>
                                </div>
                            @endif
                            <input id="foto" name="foto" type="file" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100" />
                            <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah foto.</p>
                            <x-input-error class="mt-2" :messages="$errors->get('foto')" />
                        </div>

                        <div>
                            <x-input-label for="status" value="Status" />
                            <select id="status" name="status" class="mt-1 block w-full rounded-xl border-gray-300 focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="tersedia" {{ old('status', $kambing->status) === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="terjual" {{ old('status', $kambing->status) === 'terjual' ? 'selected' : '' }}>Terjual</option>
                            </select>
                            <x-input-error class="mt-2" :messages="$errors->get('status')" />
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end gap-3">
                        <a href="{{ route('admin.kambing.index') }}" class="px-6 py-2.5 border border-gray-200 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition-colors">Batal</a>
                        <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-semibold rounded-xl shadow-md shadow-emerald-500/20 transition-all">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
