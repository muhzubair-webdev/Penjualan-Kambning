<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'MbingStore') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Outfit', sans-serif; }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-50">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow-sm border-b border-gray-100">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl flex items-center gap-3" role="alert">
                        <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl flex items-center gap-3" role="alert">
                        <svg class="w-5 h-5 text-red-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        @auth
        @if(!auth()->user()->isAdmin())
        <!-- Floating Cart Widget -->
        <div x-data="cartWidget()" x-init="init()" id="cart-widget-root">
            <!-- Floating Cart Button -->
            <button @click="openCart()" class="fixed bottom-6 right-6 z-40 w-14 h-14 bg-emerald-600 hover:bg-emerald-500 text-white rounded-full shadow-lg shadow-emerald-500/30 flex items-center justify-center transition-all duration-300 hover:scale-110 print:hidden" title="Keranjang">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                <!-- Badge -->
                <span x-show="count > 0" x-text="count" x-transition class="absolute -top-1 -right-1 w-6 h-6 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center shadow-md"></span>
            </button>

            <!-- Cart Slide-out Panel -->
            <div x-show="isOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-50 print:hidden" style="display: none;">
                <!-- Backdrop -->
                <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="closeCart()"></div>

                <!-- Panel -->
                <div x-show="isOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="absolute top-0 right-0 h-full w-full max-w-md bg-white shadow-2xl flex flex-col">
                    <!-- Header -->
                    <div class="flex items-center justify-between p-5 border-b border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                            Keranjang
                            <span x-show="count > 0" class="text-sm font-normal text-gray-500">(<span x-text="count"></span> item)</span>
                        </h3>
                        <button @click="closeCart()" class="p-2 hover:bg-gray-100 rounded-xl transition-colors">
                            <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Cart Items -->
                    <div class="flex-1 overflow-y-auto p-5 space-y-3">
                        <!-- Loading -->
                        <div x-show="loading" class="flex justify-center py-12">
                            <svg class="animate-spin h-8 w-8 text-emerald-500" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        </div>

                        <!-- Empty State -->
                        <div x-show="!loading && items.length === 0" class="text-center py-12">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                            <p class="text-gray-500 font-medium">Keranjang kosong</p>
                            <p class="text-gray-400 text-sm mt-1">Tambahkan kambing dari katalog</p>
                        </div>

                        <!-- Items List -->
                        <template x-for="item in items" :key="item.id">
                            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl group hover:bg-gray-100 transition-colors">
                                <!-- Image -->
                                <div class="w-14 h-14 rounded-lg overflow-hidden flex-shrink-0">
                                    <template x-if="item.foto">
                                        <img :src="item.foto" :alt="item.jenis" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!item.foto">
                                        <div class="w-full h-full bg-gradient-to-br from-emerald-100 to-green-50 flex items-center justify-center">
                                            <svg class="w-5 h-5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                    </template>
                                </div>
                                <!-- Info -->
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-gray-900 text-sm truncate" x-text="item.jenis"></p>
                                    <p class="text-xs text-gray-500" x-text="item.berat + ' kg · ' + item.umur"></p>
                                    <p class="text-sm font-bold text-emerald-600 mt-0.5" x-text="item.harga_formatted"></p>
                                </div>
                                <!-- Remove -->
                                <button @click="removeItem(item.id)" class="p-1.5 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors opacity-0 group-hover:opacity-100" :disabled="removing === item.id">
                                    <svg x-show="removing !== item.id" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    <svg x-show="removing === item.id" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                </button>
                            </div>
                        </template>

                        <!-- Unavailable warning -->
                        <template x-if="hasUnavailable">
                            <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 px-3 py-2 rounded-xl text-sm flex items-center gap-2">
                                <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                <span>Beberapa kambing sudah tidak tersedia dan akan dihapus saat checkout.</span>
                            </div>
                        </template>
                    </div>

                    <!-- Checkout Footer -->
                    <div x-show="items.length > 0" class="border-t border-gray-100 p-5 space-y-4 bg-gray-50/50">
                        <!-- Total -->
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-gray-500">Total</span>
                            <span class="text-xl font-bold text-emerald-600" x-text="totalFormatted"></span>
                        </div>

                        <!-- Payment Method -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700 mb-2 block">Metode Pembayaran</label>
                            <div class="grid grid-cols-2 gap-2">
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="cart_metode_pembayaran" value="cash" x-model="paymentMethod" class="peer sr-only">
                                    <div class="p-2.5 border-2 border-gray-200 rounded-xl text-center peer-checked:border-emerald-500 peer-checked:bg-emerald-50 transition-all">
                                        <p class="font-semibold text-sm">Cash / COD</p>
                                        <p class="text-xs text-gray-500">Bayar di tempat</p>
                                    </div>
                                </label>
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="cart_metode_pembayaran" value="transfer" x-model="paymentMethod" class="peer sr-only">
                                    <div class="p-2.5 border-2 border-gray-200 rounded-xl text-center peer-checked:border-emerald-500 peer-checked:bg-emerald-50 transition-all">
                                        <p class="font-semibold text-sm">Transfer</p>
                                        <p class="text-xs text-gray-500">Upload bukti</p>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div>
                            <label class="text-sm font-semibold text-gray-700 mb-1 block">Catatan (opsional)</label>
                            <textarea x-model="notes" rows="2" class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 text-sm" placeholder="Tambahkan catatan..."></textarea>
                        </div>

                        <!-- Checkout Button -->
                        <form method="POST" action="{{ route('pesanan.store') }}" @submit="onCheckout($event)">
                            @csrf
                            <template x-for="item in availableItems" :key="item.kambing_id">
                                <input type="hidden" name="kambing_id[]" :value="item.kambing_id">
                            </template>
                            <input type="hidden" name="metode_pembayaran" :value="paymentMethod">
                            <input type="hidden" name="catatan" :value="notes">
                            <button type="submit" :disabled="submitting || availableItems.length === 0" class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-500 disabled:bg-gray-300 disabled:cursor-not-allowed text-white rounded-xl font-semibold shadow-lg shadow-emerald-500/20 transition-all text-center flex items-center justify-center gap-2">
                                <svg x-show="submitting" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                <span x-text="submitting ? 'Memproses...' : 'Checkout (' + availableItems.length + ' item)'"></span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Toast Notification -->
            <div x-show="toast.show" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2" class="fixed bottom-24 right-6 z-50 px-4 py-3 rounded-xl shadow-lg text-sm font-medium print:hidden" :class="toast.type === 'success' ? 'bg-emerald-600 text-white' : 'bg-red-600 text-white'" style="display: none;">
                <span x-text="toast.message"></span>
            </div>
        </div>

        <script>
            function cartWidget() {
                return {
                    isOpen: false,
                    loading: false,
                    submitting: false,
                    removing: null,
                    count: {{ \App\Models\Keranjang::where('user_id', auth()->id())->count() }},
                    items: [],
                    totalFormatted: 'Rp 0',
                    paymentMethod: 'cash',
                    notes: '',
                    toast: { show: false, message: '', type: 'success' },

                    init() {
                        // Listen for add-to-cart events from catalog pages
                        window.addEventListener('add-to-cart', (e) => {
                            this.addToCart(e.detail.kambingId);
                        });
                    },

                    get availableItems() {
                        return this.items.filter(item => item.status === 'tersedia');
                    },

                    get hasUnavailable() {
                        return this.items.some(item => item.status !== 'tersedia');
                    },

                    async fetchCart() {
                        this.loading = true;
                        try {
                            const res = await fetch('{{ route("keranjang.index") }}');
                            const data = await res.json();
                            this.items = data.items;
                            this.count = data.count;
                            this.totalFormatted = data.total_formatted;
                        } catch (e) {
                            console.error('Failed to fetch cart:', e);
                        } finally {
                            this.loading = false;
                        }
                    },

                    openCart() {
                        this.isOpen = true;
                        this.fetchCart();
                        document.body.classList.add('overflow-hidden');
                    },

                    closeCart() {
                        this.isOpen = false;
                        document.body.classList.remove('overflow-hidden');
                    },

                    async addToCart(kambingId) {
                        try {
                            const res = await fetch('{{ route("keranjang.store") }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                    'Accept': 'application/json',
                                },
                                body: JSON.stringify({ kambing_id: kambingId }),
                            });
                            const data = await res.json();
                            if (res.ok) {
                                this.count = data.count;
                                this.showToast(data.message, 'success');
                            } else {
                                this.showToast(data.message || 'Gagal menambahkan ke keranjang.', 'error');
                            }
                        } catch (e) {
                            this.showToast('Terjadi kesalahan.', 'error');
                        }
                    },

                    async removeItem(id) {
                        this.removing = id;
                        try {
                            const res = await fetch('/keranjang/' + id, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                    'Accept': 'application/json',
                                },
                            });
                            const data = await res.json();
                            if (res.ok) {
                                this.items = this.items.filter(item => item.id !== id);
                                this.count = data.count;
                                this.recalcTotal();
                                this.showToast(data.message, 'success');
                            }
                        } catch (e) {
                            this.showToast('Gagal menghapus item.', 'error');
                        } finally {
                            this.removing = null;
                        }
                    },

                    recalcTotal() {
                        const total = this.items.reduce((sum, item) => sum + Number(item.harga), 0);
                        this.totalFormatted = 'Rp ' + total.toLocaleString('id-ID');
                    },

                    onCheckout(e) {
                        if (this.availableItems.length === 0) {
                            e.preventDefault();
                            return;
                        }
                        if (!confirm('Konfirmasi checkout ' + this.availableItems.length + ' kambing?')) {
                            e.preventDefault();
                            return;
                        }
                        this.submitting = true;
                    },

                    showToast(message, type = 'success') {
                        this.toast = { show: true, message, type };
                        setTimeout(() => { this.toast.show = false; }, 3000);
                    },
                };
            }
        </script>
        @endif
        @endauth
    </body>
</html>
