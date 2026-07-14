@extends('layouts.app')

@section('title', 'Pesan ' . $product->name . ' — PromoTix')

@section('content')
<div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 py-12" x-data="orderForm()">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-8 flex-wrap">
        <a href="{{ route('home') }}" class="hover:text-brand-400 transition-colors">Beranda</a>
        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('catalog.show', $product->category) }}" class="hover:text-brand-400 transition-colors">{{ $product->category->name }}</a>
        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-white font-medium">Pesan</span>
    </nav>

    {{-- Product Info --}}
    <div class="glass rounded-3xl p-8 mb-8 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-48 h-48 bg-brand-500/5 rounded-full blur-[80px]"></div>
        <div class="relative z-10 flex items-center gap-6">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-brand-500/20 to-accent-500/20 flex items-center justify-center text-3xl flex-shrink-0 overflow-hidden">
                @if($product->category->image)
                    <img src="/storage/{{ $product->category->image }}" alt="{{ $product->category->name }}" class="w-full h-full object-cover">
                @else
                    {{ $product->category->icon ?? '📦' }}
                @endif
            </div>
            <div class="flex-1">
                <h1 class="text-2xl font-bold mb-1">{{ $product->name }}</h1>
                <p class="text-sm text-gray-400">{{ $product->category->name }}</p>
            </div>
            <div class="text-2xl font-bold text-brand-400">{{ $product->formatted_price }}</div>
        </div>
    </div>

    {{-- Order Form --}}
    <form action="{{ route('order.store') }}" method="POST" class="glass rounded-3xl p-8 space-y-6">
        @csrf
        <input type="hidden" name="item_type" value="{{ $itemType }}">
        <input type="hidden" name="product_id" value="{{ $product->id }}">

        <h2 class="text-xl font-bold flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-brand-500/20 flex items-center justify-center">
                <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
            </div>
            Formulir Pemesanan
        </h2>

        {{-- Common Fields --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Nama Lengkap <span class="text-red-400">*</span></label>
                <input type="text" name="customer_name" required placeholder="Masukkan nama Anda"
                    class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">No. WhatsApp <span class="text-red-400">*</span></label>
                <input type="tel" name="customer_phone" required placeholder="08xxxxxxx"
                    class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all">
            </div>
        </div>

        <div class="border-t border-white/5 pt-6">
            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4">Detail Pesanan</h3>

            {{-- Dynamic fields based on item_type --}}
            @if($itemType === 'bioskop')
                {{-- Cinema specific fields --}}
                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Kota / Domisili <span class="text-red-400">*</span></label>
                            <input type="text" name="kota" required placeholder="Contoh: Jakarta"
                                class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Nama Bioskop <span class="text-red-400">*</span></label>
                            <input type="text" name="nama_bioskop" required value="{{ $product->category->name }}" readonly
                                class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-gray-400 cursor-not-allowed focus:outline-none transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Judul Film <span class="text-red-400">*</span></label>
                        <input type="text" name="judul_film" required value="{{ $product->name }}" readonly
                            class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-gray-400 cursor-not-allowed focus:outline-none transition-all">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Tanggal <span class="text-red-400">*</span></label>
                            <input type="date" name="tanggal" required
                                class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Jam Tayang <span class="text-red-400">*</span></label>
                            <div x-data="{ h: '', m: '' }" class="flex gap-2">
                                <input type="hidden" name="jam" x-bind:value="(h && m) ? h + ':' + m : ''" required>
                                <select x-model="h" required class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all">
                                    <option value="" class="bg-gray-900">Jam</option>
                                    @for($h = 0; $h <= 23; $h++)
                                        <option value="{{ sprintf('%02d', $h) }}" class="bg-gray-900">{{ sprintf('%02d', $h) }}</option>
                                    @endfor
                                </select>
                                <span class="text-gray-400 text-xl flex items-center font-bold">:</span>
                                <select x-model="m" required class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all">
                                    <option value="" class="bg-gray-900">Menit</option>
                                    @for($m = 0; $m <= 59; $m++)
                                        <option value="{{ sprintf('%02d', $m) }}" class="bg-gray-900">{{ sprintf('%02d', $m) }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Pilihan Kursi <span class="text-red-400">*</span></label>
                            <input type="text" name="pilihan_kursi" required placeholder="Contoh: D5, D6"
                                class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Kursi Cadangan</label>
                            <input type="text" name="kursi_cadangan" placeholder="Contoh: D7, D8"
                                class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Harga Normal 1 Tiket</label>
                        <input type="text" name="harga_normal" placeholder="Contoh: Rp 50.000"
                            class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Jumlah Tiket <span class="text-red-400">*</span></label>
                        <input type="number" name="jumlah_tiket" required min="1" value="1"
                            class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all">
                    </div>
                </div>

            @elseif($itemType === 'fnb')
                {{-- F&B fields --}}
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Menu <span class="text-red-400">*</span></label>
                        <input type="text" name="menu" required value="{{ $product->name }}" readonly
                            class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-gray-400 cursor-not-allowed focus:outline-none transition-all">
                        <p class="text-xs text-gray-500 mt-1">Otomatis terisi dari produk yang dipilih</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Outlet Pickup <span class="text-red-400">*</span></label>
                        <input type="text" name="outlet_pickup" required placeholder="Contoh: KFC Merdeka Walk"
                            class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Jam Pickup <span class="text-red-400">*</span></label>
                        <div x-data="{ h: '', m: '' }" class="flex gap-2">
                            <input type="hidden" name="jam_pickup" x-bind:value="(h && m) ? h + ':' + m : ''" required>
                            <select x-model="h" required class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all">
                                <option value="" class="bg-gray-900">Jam</option>
                                @for($h = 0; $h <= 23; $h++)
                                    <option value="{{ sprintf('%02d', $h) }}" class="bg-gray-900">{{ sprintf('%02d', $h) }}</option>
                                @endfor
                            </select>
                            <span class="text-gray-400 text-xl flex items-center font-bold">:</span>
                            <select x-model="m" required class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all">
                                <option value="" class="bg-gray-900">Menit</option>
                                @for($m = 0; $m <= 59; $m++)
                                    <option value="{{ sprintf('%02d', $m) }}" class="bg-gray-900">{{ sprintf('%02d', $m) }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <div x-data="{ tipe: '' }">
                        <label class="block text-sm font-medium text-gray-300 mb-3">Tipe Pesanan <span class="text-red-400">*</span></label>
                        <div class="grid grid-cols-2 gap-3">
                            <label @click="tipe = 'Take Away'"
                                :class="tipe === 'Take Away' ? 'border-brand-500 bg-brand-500/15 shadow-lg shadow-brand-500/10' : 'border-white/10 bg-white/5 hover:bg-white/10'"
                                class="relative flex flex-col items-center gap-2 p-4 rounded-xl border-2 cursor-pointer transition-all duration-200">
                                <input type="radio" name="tipe_pesanan" value="Take Away" required class="sr-only" x-model="tipe">
                                <div class="text-3xl">🛍️</div>
                                <span class="text-sm font-semibold" :class="tipe === 'Take Away' ? 'text-brand-300' : 'text-gray-300'">Take Away</span>
                                <div x-show="tipe === 'Take Away'" x-transition class="absolute top-2 right-2 w-5 h-5 rounded-full bg-brand-500 flex items-center justify-center">
                                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </div>
                            </label>
                            <label @click="tipe = 'Dine In'"
                                :class="tipe === 'Dine In' ? 'border-brand-500 bg-brand-500/15 shadow-lg shadow-brand-500/10' : 'border-white/10 bg-white/5 hover:bg-white/10'"
                                class="relative flex flex-col items-center gap-2 p-4 rounded-xl border-2 cursor-pointer transition-all duration-200">
                                <input type="radio" name="tipe_pesanan" value="Dine In" required class="sr-only" x-model="tipe">
                                <div class="text-3xl">🍽️</div>
                                <span class="text-sm font-semibold" :class="tipe === 'Dine In' ? 'text-brand-300' : 'text-gray-300'">Dine In</span>
                                <div x-show="tipe === 'Dine In'" x-transition class="absolute top-2 right-2 w-5 h-5 rounded-full bg-brand-500 flex items-center justify-center">
                                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>

            @elseif($itemType === 'app_premium')
                {{-- App Premium fields --}}
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Nama Aplikasi <span class="text-red-400">*</span></label>
                        <input type="text" name="nama_aplikasi" required value="{{ $product->name }}" readonly
                            class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-gray-400 cursor-not-allowed focus:outline-none transition-all">
                        <p class="text-xs text-gray-500 mt-1">Otomatis terisi dari produk yang dipilih</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Catatan</label>
                        <textarea name="catatan" rows="3" placeholder="Ada permintaan khusus?"
                            class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all resize-none"></textarea>
                    </div>
                </div>

            @elseif($itemType === 'karangan_bunga')
                {{-- Flower arrangement fields --}}
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Jenis Bunga / Papan <span class="text-red-400">*</span></label>
                        <input type="text" name="jenis_bunga" required value="{{ $product->name }}" readonly
                            class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-gray-400 cursor-not-allowed focus:outline-none transition-all">
                        <p class="text-xs text-gray-500 mt-1">Otomatis terisi dari produk yang dipilih</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Ucapan <span class="text-red-400">*</span></label>
                        <textarea name="ucapan" rows="3" required placeholder="Tuliskan ucapan yang ingin ditampilkan"
                            class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all resize-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Alamat Pengiriman <span class="text-red-400">*</span></label>
                        <textarea name="alamat_pengiriman" rows="2" required placeholder="Alamat lengkap tujuan pengiriman"
                            class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all resize-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Tanggal Pengiriman <span class="text-red-400">*</span></label>
                        <input type="date" name="tanggal_pengiriman" required
                            class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all">
                    </div>
                </div>

            @else
                {{-- General/default fields --}}
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Detail Pesanan <span class="text-red-400">*</span></label>
                        <textarea name="detail_pesanan" rows="4" required placeholder="Jelaskan detail pesanan Anda"
                            class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all resize-none"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Jumlah <span class="text-red-400">*</span></label>
                        <input type="number" name="jumlah" required min="1" value="1"
                            class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/10 text-white focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all">
                    </div>
                </div>
            @endif
        </div>

        {{-- Submit --}}
        <div class="pt-4">
            <button type="submit"
                class="w-full flex items-center justify-center gap-3 px-8 py-4 rounded-2xl bg-gradient-to-r from-green-500 to-green-600 text-white font-semibold text-lg shadow-lg shadow-green-500/25 hover:shadow-green-500/40 transition-all hover:scale-[1.02] active:scale-[0.98]">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                    <path d="M12 0C5.373 0 0 5.373 0 12c0 2.625.846 5.059 2.284 7.034L.789 23.492a.5.5 0 00.611.611l4.458-1.495A11.945 11.945 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22a9.94 9.94 0 01-5.322-1.534.5.5 0 00-.39-.063l-2.94.986.986-2.94a.5.5 0 00-.063-.39A9.94 9.94 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                </svg>
                Pesan Sekarang via WhatsApp
            </button>

            <p class="text-center text-xs text-gray-500 mt-3">
                Anda akan dialihkan ke WhatsApp untuk mengirim pesanan
            </p>
        </div>
    </form>
</div>

<script>
function orderForm() {
    return {
        // Add any Alpine.js reactive data here if needed
    }
}
</script>
@endsection
