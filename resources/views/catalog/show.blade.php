@extends('layouts.app')

@section('title', $category->name . ' — PromoTix')

@section('content')
@php
    $isAppPremium = $category->parent?->slug === 'aplikasi-premium' || (isset($ancestors) && collect($ancestors)->contains('slug', 'aplikasi-premium'));
@endphp

<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-8 flex-wrap">
        <a href="{{ route('home') }}" class="hover:text-brand-400 transition-colors">Beranda</a>
        @foreach($ancestors as $ancestor)
            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('catalog.show', $ancestor) }}" class="hover:text-brand-400 transition-colors">{{ $ancestor->name }}</a>
        @endforeach
        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-white font-medium">{{ $category->name }}</span>
    </nav>

    @if($isAppPremium && $category->products->count() > 0)
        {{-- SPECIAL PREMIUM APP UI (LIKE IMAGE 1) --}}
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Left Column: App Info -->
            <div class="w-full lg:w-1/3 space-y-6">
                <!-- Banner & Icon Card -->
                <div class="glass border-t-4 border-t-[#df9f2a] rounded-3xl p-6 relative overflow-hidden bg-gradient-to-b from-[#df9f2a]/10 to-transparent">
                    <!-- Placeholder Banner Image if needed, we'll use a gradient -->
                    <div class="flex items-center gap-4 mb-4 relative z-10">
                        <div class="w-20 h-20 rounded-xl bg-[#00d04c] text-white flex items-center justify-center text-4xl shadow-lg shrink-0 overflow-hidden">
                            @if($category->image)
                                <img src="/storage/{{ $category->image }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                            @else
                                {{ $category->icon ?? '📱' }}
                            @endif
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-white">{{ $category->name }}</h1>
                            <div class="flex items-center gap-2 mt-2">
                                <span class="px-2 py-1 rounded text-xs font-semibold bg-[#00d04c]/20 text-[#00d04c] flex items-center gap-1 border border-[#00d04c]/30">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Secure
                                </span>
                                <span class="px-2 py-1 rounded text-xs font-semibold bg-[#00d04c]/20 text-[#00d04c] flex items-center gap-1 border border-[#00d04c]/30">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    Instant
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Instructions -->
                <div class="px-2">
                    <div class="text-gray-400 text-sm font-medium whitespace-pre-wrap leading-relaxed">{!! e($category->description) !!}</div>
                </div>
            </div>

            <!-- Right Column: Packages Grid -->
            <div class="w-full lg:w-2/3 glass rounded-3xl p-6 sm:p-8 border border-white/5 bg-[#1e1e1e]">
                <div class="flex items-center gap-4 mb-8 pb-4 border-b border-white/10">
                    <div class="w-8 h-8 rounded-full border-2 border-[#df9f2a] text-[#df9f2a] flex items-center justify-center font-bold">1</div>
                    <h2 class="text-xl font-bold text-white">Pilih nominal layanan</h2>
                </div>

                @php
                    $groupedProducts = $category->products->groupBy(function ($product) {
                        $desc = json_decode($product->description, true);
                        return $desc['group'] ?? 'PAKET LAINNYA';
                    });
                @endphp

                <div class="space-y-8">
                    @foreach($groupedProducts as $groupName => $products)
                        <div>
                            <h3 class="text-xs font-bold text-gray-400 tracking-widest uppercase mb-4 pl-1">{{ $groupName }}</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                                @foreach($products as $product)
                                    <a href="{{ route('order.create', $product) }}" class="block p-4 rounded-xl border border-white/10 bg-[#2a2a2a] hover:border-[#df9f2a] hover:bg-[#333] transition-all group relative overflow-hidden">
                                        <div class="absolute top-0 right-0 w-16 h-16 bg-[#df9f2a]/5 rounded-bl-full opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                        <div class="font-semibold text-gray-200 group-hover:text-white mb-1 line-clamp-1 relative z-10">{{ $product->name }}</div>
                                        <div class="text-gray-300 font-medium text-sm relative z-10">{{ $product->formatted_price }}</div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @else
        {{-- ORIGINAL LAYOUT FOR OTHER CATEGORIES --}}
        
        {{-- Category Header --}}
        <div class="glass rounded-3xl p-8 sm:p-12 mb-12 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-brand-500/5 rounded-full blur-[100px]"></div>
            <div class="relative z-10 flex items-center gap-6">
                @if($category->image)
                    <img src="/storage/{{ $category->image }}" alt="{{ $category->name }}" class="w-16 h-16 object-cover rounded-2xl shadow-lg">
                @else
                    <div class="text-6xl">{{ $category->icon ?? '📦' }}</div>
                @endif
                <div>
                    <h1 class="text-3xl sm:text-4xl font-bold mb-2">{{ $category->name }}</h1>
                    @if($category->description)
                        <p class="text-gray-400 max-w-2xl">{{ $category->description }}</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sub-categories --}}
        @if($category->children->count() > 0)
            <div class="mb-12">
                <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    Sub-kategori
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($category->children as $child)
                        <a href="{{ route('catalog.show', $child) }}" class="glass rounded-2xl p-6 card-hover group flex items-center gap-4">
                            @if($child->image)
                                <img src="/storage/{{ $child->image }}" alt="{{ $child->name }}" class="w-12 h-12 object-cover rounded-xl shadow-md group-hover:scale-110 transition-transform">
                            @else
                                <div class="text-3xl group-hover:scale-110 transition-transform">{{ $child->icon ?? '📁' }}</div>
                            @endif
                            <div class="flex-1">
                                <h3 class="font-semibold group-hover:text-brand-300 transition-colors">{{ $child->name }}</h3>
                                <p class="text-xs text-gray-500">{{ $child->products->count() }} produk</p>
                            </div>
                            <svg class="w-5 h-5 text-gray-500 group-hover:text-brand-400 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Products --}}
        @if($category->products->count() > 0)
            <div>
                <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
                    <svg class="w-5 h-5 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    Produk
                </h2>
                @php
                    $isBioskop = $category->slug === 'tiket-bioskop' || (isset($ancestors) && collect($ancestors)->contains('slug', 'tiket-bioskop'));
                    $isFnb = $category->slug === 'food-beverage' || (isset($ancestors) && collect($ancestors)->contains('slug', 'food-beverage'));
                @endphp
                <div @if($isFnb) x-data="{ 
                    cart: {}, 
                    products: {{ $category->products->mapWithKeys(fn($p) => [$p->id => ['name' => $p->name, 'price' => $p->price]])->toJson() }},
                    showCheckout: false,
                    get totalItems() { return Object.values(this.cart).reduce((a, b) => a + b, 0); },
                    get totalPrice() { return Object.entries(this.cart).reduce((total, [id, qty]) => total + (this.products[id].price * qty), 0); },
                    formatRupiah(number) { return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number); },
                    get orderDetails() { return Object.entries(this.cart).filter(([id, qty]) => qty > 0).map(([id, qty]) => qty + 'x ' + this.products[id].name).join('\n'); }
                }" @endif>
                    <div class="grid {{ $isBioskop ? 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6' : 'grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 2xl:grid-cols-7 gap-3 sm:gap-4' }}">
                        @foreach($category->products as $product)
                            <div x-data="{ showDetail: false }" class="glass {{ $isBioskop ? 'rounded-2xl' : 'rounded-xl' }} overflow-hidden card-hover group flex flex-col h-full">
                                {{-- Product Image --}}
                                <div class="{{ $isBioskop ? 'aspect-video' : 'aspect-square' }} bg-gradient-to-br from-brand-900/50 to-accent-900/50 flex items-center justify-center relative overflow-hidden">
                                    @if($product->image)
                                        <img src="/storage/{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    @else
                                        <div class="{{ $isBioskop ? 'text-6xl' : 'text-4xl' }} opacity-50">{{ $category->icon ?? '📦' }}</div>
                                    @endif
                                    @if($isBioskop)
                                        <div class="absolute top-3 right-3">
                                            <span class="px-3 py-1 rounded-full bg-green-500/20 text-green-400 text-xs font-semibold backdrop-blur-sm">Tersedia</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="{{ $isBioskop ? 'p-6' : 'p-3 sm:p-4' }} flex flex-col flex-1">
                                    <h3 class="{{ $isBioskop ? 'text-lg font-bold mb-2' : 'text-xs sm:text-sm font-bold mb-1 line-clamp-2 leading-tight' }} group-hover:text-brand-300 transition-colors">{{ $product->name }}</h3>

                                    @if($isBioskop && $product->description)
                                        <p class="text-sm text-gray-400 mb-4 line-clamp-2">{{ $product->description }}</p>
                                    @endif

                                    <div class="flex items-center justify-between {{ $isBioskop ? 'mt-auto' : 'mt-auto pt-2' }}">
                                        <div class="{{ $isBioskop ? 'text-xl' : 'text-sm sm:text-base' }} font-bold text-brand-400">{{ $product->formatted_price }}</div>
                                        
                                        @if($isBioskop)
                                            <div class="flex items-center gap-2">
                                                <button @click="showDetail = true" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl glass text-white text-sm font-semibold hover:bg-white/10 transition-all">
                                                    Detail
                                                </button>
                                                <a href="{{ route('order.create', $product) }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-brand-500 to-brand-600 text-white text-sm font-semibold hover:shadow-lg hover:shadow-brand-500/25 transition-all hover:scale-105">
                                                    Pesan
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                                </a>
                                            </div>
                                        @else
                                            <button @click="showDetail = true" class="p-1.5 rounded-lg glass text-gray-400 hover:text-white hover:bg-white/10 transition-all" title="Detail">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            </button>
                                        @endif
                                    </div>

                                    @if($isFnb)
                                        <div class="mt-2 w-full flex items-center justify-between bg-white/5 rounded-lg overflow-hidden border border-white/10">
                                            <button @click="cart[{{ $product->id }}] = Math.max(0, (cart[{{ $product->id }}] || 0) - 1)" class="w-10 h-8 sm:h-9 flex items-center justify-center text-gray-400 hover:text-white hover:bg-white/10 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                                            </button>
                                            <span class="text-sm font-semibold" x-text="cart[{{ $product->id }}] || 0">0</span>
                                            <button @click="cart[{{ $product->id }}] = (cart[{{ $product->id }}] || 0) + 1" class="w-10 h-8 sm:h-9 flex items-center justify-center text-brand-400 hover:text-brand-300 hover:bg-brand-500/20 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                            </button>
                                        </div>
                                    @elseif(!$isBioskop)
                                        <a href="{{ route('order.create', $product) }}" class="mt-2 w-full inline-flex items-center justify-center gap-1.5 px-3 py-1.5 sm:py-2 rounded-lg bg-gradient-to-r from-brand-500 to-brand-600 text-white text-xs font-semibold hover:shadow-lg hover:shadow-brand-500/25 transition-all hover:scale-105">
                                            Pesan
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                        </a>
                                    @endif
                                </div>

                                {{-- Modal Detail --}}
                                <template x-teleport="body">
                                    <div x-show="showDetail" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                                        <!-- Background backdrop -->
                                        <div x-show="showDetail" x-transition.opacity class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity" @click="showDetail = false"></div>

                                        <!-- Modal panel -->
                                        <div x-show="showDetail"
                                             x-transition:enter="ease-out duration-300"
                                             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                                             x-transition:leave="ease-in duration-200"
                                             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                                             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                                             class="relative flex flex-col md:flex-row max-h-[90vh] transform overflow-hidden rounded-3xl bg-gray-900 border border-white/10 text-left shadow-2xl transition-all sm:my-8 w-full max-w-5xl">
                                            
                                            <div class="absolute top-0 right-0 pt-4 pr-4 z-20">
                                                <button type="button" @click="showDetail = false" class="rounded-full bg-black/40 p-2 text-gray-300 hover:text-white hover:bg-black/60 focus:outline-none backdrop-blur-md transition-all">
                                                    <span class="sr-only">Close</span>
                                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </div>

                                            <!-- Image Column -->
                                            <div class="w-full md:w-1/2 shrink-0 bg-black/50 relative flex items-center justify-center p-6 min-h-[250px] md:min-h-0">
                                                @if($product->image)
                                                    <img src="/storage/{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-contain max-h-[40vh] md:max-h-[85vh] drop-shadow-2xl">
                                                @else
                                                    <div class="text-7xl opacity-50">{{ $category->icon ?? '📦' }}</div>
                                                @endif
                                            </div>
                                            
                                            <!-- Content Column -->
                                            <div class="w-full md:w-1/2 flex flex-col min-h-0 border-t md:border-t-0 md:border-l border-white/10">
                                                <div class="p-6 sm:p-8 overflow-y-auto flex-1">
                                                    <div class="flex items-start justify-between gap-4 mb-4">
                                                        <h3 class="text-2xl sm:text-3xl font-bold text-white">{{ $product->name }}</h3>
                                                        <span class="px-3 py-1 rounded-full bg-green-500/20 text-green-400 text-sm font-semibold shrink-0">Tersedia</span>
                                                    </div>
                                                        
                                                    <div class="text-2xl font-bold text-brand-400 mb-8">{{ $product->formatted_price }}</div>
                                                        
                                                    <div class="mb-8">
                                                        <h4 class="text-sm font-bold text-gray-300 uppercase tracking-wider mb-3 flex items-center gap-2">
                                                            <svg class="w-4 h-4 text-brand-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                            Detail & Deskripsi
                                                        </h4>
                                                        <div class="text-gray-300 leading-relaxed text-sm bg-white/5 p-4 rounded-xl border border-white/5">
                                                            {!! nl2br(e($product->description ?? 'Tidak ada deskripsi tersedia untuk produk ini.')) !!}
                                                        </div>
                                                    </div>
                                                </div>
                                                    
                                                <!-- Footer Actions -->
                                                <div class="p-6 bg-gray-800/80 backdrop-blur-xl border-t border-white/10 shrink-0">
                                                    <div class="flex flex-col xl:flex-row gap-3">
                                                        <button @click="showDetail = false" class="px-6 py-3.5 rounded-xl glass text-white font-semibold hover:bg-white/10 transition-all text-center flex-1 xl:flex-none">
                                                            Kembali
                                                        </button>
                                                        <a href="{{ route('order.create', $product) }}" class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-gradient-to-r from-brand-500 to-accent-500 text-white font-semibold shadow-lg hover:shadow-brand-500/25 transition-all hover:scale-[1.02]">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                                            Pesan Sekarang
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        @endforeach
                    </div>

                    @if($isFnb)
                        {{-- Sticky Cart Bar --}}
                        <div x-show="totalItems > 0" x-transition x-cloak class="fixed bottom-0 left-0 right-0 z-40 p-4 sm:p-6 pointer-events-none">
                            <div class="max-w-7xl mx-auto flex justify-center sm:justify-end">
                                <div class="pointer-events-auto flex items-center gap-4 sm:gap-6 px-6 py-4 rounded-2xl bg-gray-900/90 backdrop-blur-xl border border-brand-500/30 shadow-2xl shadow-brand-500/20">
                                    <div>
                                        <div class="text-xs text-gray-400 mb-0.5">Total Pesanan</div>
                                        <div class="flex items-baseline gap-2">
                                            <span class="text-lg font-bold text-white" x-text="totalItems + ' Item'"></span>
                                            <span class="text-sm text-brand-400 font-semibold" x-text="formatRupiah(totalPrice)"></span>
                                        </div>
                                    </div>
                                    <button @click="showCheckout = true" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-brand-500 to-accent-500 text-white font-semibold shadow-lg hover:scale-105 transition-transform flex items-center gap-2">
                                        Lanjut Pesan
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Checkout Modal --}}
                        <template x-teleport="body">
                            <div x-show="showCheckout" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6">
                                <div x-show="showCheckout" x-transition.opacity class="absolute inset-0 bg-black/80 backdrop-blur-sm" @click="showCheckout = false"></div>
                                
                                <div x-show="showCheckout" x-transition class="relative w-full max-w-md bg-gray-900 border border-white/10 rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
                                    <div class="p-6 border-b border-white/10 flex items-center justify-between shrink-0">
                                        <h3 class="text-xl font-bold text-white">Selesaikan Pesanan</h3>
                                        <button @click="showCheckout = false" class="text-gray-400 hover:text-white transition-colors">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>
                                    
                                    <div class="p-6 overflow-y-auto flex-1">
                                        <div class="mb-6 bg-white/5 rounded-xl p-4 border border-white/5">
                                            <h4 class="text-sm font-semibold text-gray-300 mb-3 border-b border-white/10 pb-2">Ringkasan Pesanan</h4>
                                            <div class="space-y-2 text-sm text-gray-400 whitespace-pre-wrap" x-text="orderDetails"></div>
                                            <div class="mt-4 pt-3 border-t border-white/10 flex justify-between items-center">
                                                <span class="font-medium text-white">Total</span>
                                                <span class="font-bold text-brand-400" x-text="formatRupiah(totalPrice)"></span>
                                            </div>
                                        </div>

                                        <form action="{{ route('order.store') }}" method="POST" class="space-y-4">
                                            @csrf
                                            <input type="hidden" name="item_type" value="fnb">
                                            <input type="hidden" name="Detail_Pesanan" x-bind:value="orderDetails">
                                            <input type="hidden" name="Total_Harga" x-bind:value="formatRupiah(totalPrice)">
                                            
                                            <div>
                                                <label class="block text-sm font-medium text-gray-300 mb-1.5">Nama Lengkap <span class="text-red-400">*</span></label>
                                                <input type="text" name="customer_name" required placeholder="Masukkan nama Anda"
                                                    class="w-full px-4 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-300 mb-1.5">No. WhatsApp <span class="text-red-400">*</span></label>
                                                <input type="tel" name="customer_phone" required placeholder="08xxxxxxx"
                                                    class="w-full px-4 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all">
                                            </div>

                                            <div>
                                                <label class="block text-sm font-medium text-gray-300 mb-1.5">Outlet Pickup <span class="text-red-400">*</span></label>
                                                <input type="text" name="outlet_pickup" required placeholder="Contoh: KFC Merdeka Walk"
                                                    class="w-full px-4 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white placeholder-gray-500 focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all">
                                            </div>

                                            <div>
                                                <label class="block text-sm font-medium text-gray-300 mb-1.5">Jam Pickup <span class="text-red-400">*</span></label>
                                                <div x-data="{ h: '', m: '' }" class="flex gap-2">
                                                    <input type="hidden" name="jam_pickup" x-bind:value="(h && m) ? h + ':' + m : ''" required>
                                                    <select x-model="h" required class="w-full px-4 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all">
                                                        <option value="" class="bg-gray-900">Jam</option>
                                                        @for($h = 0; $h <= 23; $h++)
                                                            <option value="{{ sprintf('%02d', $h) }}" class="bg-gray-900">{{ sprintf('%02d', $h) }}</option>
                                                        @endfor
                                                    </select>
                                                    <span class="text-gray-400 text-xl flex items-center font-bold">:</span>
                                                    <select x-model="m" required class="w-full px-4 py-2.5 rounded-xl bg-white/5 border border-white/10 text-white focus:border-brand-500 focus:ring-1 focus:ring-brand-500 focus:outline-none transition-all">
                                                        <option value="" class="bg-gray-900">Menit</option>
                                                        @for($m = 0; $m <= 59; $m++)
                                                            <option value="{{ sprintf('%02d', $m) }}" class="bg-gray-900">{{ sprintf('%02d', $m) }}</option>
                                                        @endfor
                                                    </select>
                                                </div>
                                            </div>

                                            <div x-data="{ tipe: '' }">
                                                <label class="block text-sm font-medium text-gray-300 mb-1.5">Tipe Pesanan <span class="text-red-400">*</span></label>
                                                <div class="grid grid-cols-2 gap-3">
                                                    <label @click="tipe = 'Take Away'"
                                                        :class="tipe === 'Take Away' ? 'border-brand-500 bg-brand-500/15 shadow-lg shadow-brand-500/10' : 'border-white/10 bg-white/5 hover:bg-white/10'"
                                                        class="relative flex flex-col items-center gap-2 p-3 rounded-xl border-2 cursor-pointer transition-all duration-200">
                                                        <input type="radio" name="tipe_pesanan" value="Take Away" required class="sr-only" x-model="tipe">
                                                        <div class="text-2xl">🛍️</div>
                                                        <span class="text-xs font-semibold" :class="tipe === 'Take Away' ? 'text-brand-300' : 'text-gray-300'">Take Away</span>
                                                        <div x-show="tipe === 'Take Away'" x-transition class="absolute top-1 right-1 w-4 h-4 rounded-full bg-brand-500 flex items-center justify-center">
                                                            <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                                        </div>
                                                    </label>
                                                    <label @click="tipe = 'Dine In'"
                                                        :class="tipe === 'Dine In' ? 'border-brand-500 bg-brand-500/15 shadow-lg shadow-brand-500/10' : 'border-white/10 bg-white/5 hover:bg-white/10'"
                                                        class="relative flex flex-col items-center gap-2 p-3 rounded-xl border-2 cursor-pointer transition-all duration-200">
                                                        <input type="radio" name="tipe_pesanan" value="Dine In" required class="sr-only" x-model="tipe">
                                                        <div class="text-2xl">🍽️</div>
                                                        <span class="text-xs font-semibold" :class="tipe === 'Dine In' ? 'text-brand-300' : 'text-gray-300'">Dine In</span>
                                                        <div x-show="tipe === 'Dine In'" x-transition class="absolute top-1 right-1 w-4 h-4 rounded-full bg-brand-500 flex items-center justify-center">
                                                            <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                            
                                            <div class="pt-4 mt-2 border-t border-white/10">
                                                <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-brand-500 to-accent-500 text-white font-bold shadow-lg hover:shadow-brand-500/25 transition-all hover:scale-[1.02] flex items-center justify-center gap-2">
                                                    Kirim Pesanan
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </template>
                    @endif
                </div>
            </div>
        @endif

        {{-- Empty state --}}
        @if($category->products->count() === 0 && $category->children->count() === 0)
            <div class="text-center py-16 glass rounded-3xl">
                <div class="text-6xl mb-4">📭</div>
                <h3 class="text-xl font-semibold mb-2">Belum Ada Produk</h3>
                <p class="text-gray-400 mb-6">Produk untuk kategori ini sedang disiapkan</p>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl glass text-brand-400 hover:bg-white/5 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"/></svg>
                    Kembali ke Beranda
                </a>
            </div>
        @endif
    @endif


</div>
@endsection
