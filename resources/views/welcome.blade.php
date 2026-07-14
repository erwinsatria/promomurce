@extends('layouts.app')

@section('title', ($storeName ?? 'PromoTix') . ' — Promo Tiket & Produk Digital Terpercaya')

@section('content')

{{-- Hero Section --}}
<section class="relative overflow-hidden">
    {{-- Decorative elements --}}
    <div class="absolute top-20 left-10 w-72 h-72 bg-brand-500/10 rounded-full blur-[120px] float"></div>
    <div class="absolute bottom-10 right-10 w-96 h-96 bg-accent-500/10 rounded-full blur-[150px] float" style="animation-delay: -3s;"></div>
    <div class="absolute top-40 right-1/4 w-48 h-48 bg-orange-500/10 rounded-full blur-[100px] float" style="animation-delay: -5s;"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-20 sm:py-32">
        <div class="text-center max-w-4xl mx-auto">
            {{-- Badge --}}
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full glass border border-brand-500/20 text-sm text-brand-300 mb-8">
                <span class="flex h-2 w-2 rounded-full bg-green-400 animate-pulse"></span>
                Pesan Langsung via WhatsApp
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-7xl font-extrabold tracking-tight leading-tight mb-6">
                {!! strip_tags($heroTitle, '<b><strong><i><em><u><br><span>') !!}
            </h1>

            <p class="text-lg sm:text-xl text-gray-400 max-w-2xl mx-auto mb-10 leading-relaxed">
                {{ $heroSubtitle }}
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="#katalog" class="inline-flex items-center justify-center gap-2 px-8 py-4 rounded-2xl bg-gradient-to-r from-brand-500 to-brand-600 text-white font-semibold text-lg shadow-lg shadow-brand-500/25 hover:shadow-brand-500/40 transition-all hover:scale-105">
                    Lihat Katalog
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </a>
                <a href="#cara-pesan" class="inline-flex items-center justify-center gap-2 px-8 py-4 rounded-2xl glass text-white font-semibold text-lg hover:bg-white/10 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Cara Pesan
                </a>
            </div>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-20 max-w-3xl mx-auto">
            <div class="text-center glass rounded-2xl p-4 card-hover">
                <div class="text-2xl sm:text-3xl font-bold gradient-text">500+</div>
                <div class="text-xs sm:text-sm text-gray-400 mt-1">Pesanan Selesai</div>
            </div>
            <div class="text-center glass rounded-2xl p-4 card-hover">
                <div class="text-2xl sm:text-3xl font-bold gradient-text">4.9</div>
                <div class="text-xs sm:text-sm text-gray-400 mt-1">Rating ⭐</div>
            </div>
            <div class="text-center glass rounded-2xl p-4 card-hover">
                <div class="text-2xl sm:text-3xl font-bold gradient-text">4</div>
                <div class="text-xs sm:text-sm text-gray-400 mt-1">Kategori Layanan</div>
            </div>
            <div class="text-center glass rounded-2xl p-4 card-hover">
                <div class="text-2xl sm:text-3xl font-bold gradient-text">24/7</div>
                <div class="text-xs sm:text-sm text-gray-400 mt-1">Layanan Online</div>
            </div>
        </div>
    </div>
</section>

{{-- How to Order --}}
<section id="cara-pesan" class="py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold mb-4">Cara Pesan <span class="gradient-text">Mudah & Cepat</span></h2>
            <p class="text-gray-400 max-w-xl mx-auto">Hanya 3 langkah sederhana, tanpa perlu registrasi atau login!</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <div class="relative glass rounded-3xl p-8 text-center card-hover group">
                <div class="absolute -top-4 left-1/2 -translate-x-1/2 w-8 h-8 rounded-full bg-gradient-to-r from-brand-500 to-accent-500 flex items-center justify-center text-sm font-bold">1</div>
                <div class="text-5xl mb-6 group-hover:scale-110 transition-transform">🛒</div>
                <h3 class="text-lg font-semibold mb-3">Pilih Produk</h3>
                <p class="text-sm text-gray-400">Buka katalog dan pilih produk promo yang Anda inginkan</p>
            </div>

            <div class="relative glass rounded-3xl p-8 text-center card-hover group">
                <div class="absolute -top-4 left-1/2 -translate-x-1/2 w-8 h-8 rounded-full bg-gradient-to-r from-brand-500 to-accent-500 flex items-center justify-center text-sm font-bold">2</div>
                <div class="text-5xl mb-6 group-hover:scale-110 transition-transform">📝</div>
                <h3 class="text-lg font-semibold mb-3">Isi Form</h3>
                <p class="text-sm text-gray-400">Lengkapi formulir pemesanan sesuai kebutuhan produk</p>
            </div>

            <div class="relative glass rounded-3xl p-8 text-center card-hover group">
                <div class="absolute -top-4 left-1/2 -translate-x-1/2 w-8 h-8 rounded-full bg-gradient-to-r from-brand-500 to-accent-500 flex items-center justify-center text-sm font-bold">3</div>
                <div class="text-5xl mb-6 group-hover:scale-110 transition-transform">💬</div>
                <h3 class="text-lg font-semibold mb-3">Kirim Pesanan</h3>
                <p class="text-sm text-gray-400">Otomatis diarahkan ke WhatsApp admin untuk diproses</p>
            </div>
        </div>
    </div>
</section>

{{-- Catalog Section --}}
<section id="katalog" class="py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold mb-4">Katalog <span class="gradient-text">Layanan</span></h2>
            <p class="text-gray-400 max-w-xl mx-auto">Pilih dari berbagai kategori produk promo terbaik kami</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($categories as $category)
                <a href="{{ route('catalog.show', $category) }}" class="group glass rounded-3xl p-8 card-hover shimmer relative overflow-hidden">
                    {{-- Gradient overlay on hover --}}
                    <div class="absolute inset-0 bg-gradient-to-br from-brand-500/10 to-accent-500/10 opacity-0 group-hover:opacity-100 transition-opacity rounded-3xl"></div>

                    <div class="relative z-10">
                        <div class="mb-6 group-hover:scale-110 transition-transform duration-300">
                            @if($category->image)
                                <img src="/storage/{{ $category->image }}" alt="{{ $category->name }}" class="w-16 h-16 object-cover rounded-xl shadow-md glow-sm">
                            @else
                                <div class="text-5xl">{{ $category->icon ?? '📦' }}</div>
                            @endif
                        </div>

                        <h3 class="text-xl font-bold mb-2 group-hover:text-brand-300 transition-colors">{{ $category->name }}</h3>

                        @if($category->description)
                            <p class="text-sm text-gray-400 mb-4 line-clamp-2">{{ $category->description }}</p>
                        @endif

                        <div class="flex items-center justify-between">
                            <!-- <span class="text-xs text-gray-500">
                                {{ $category->products->count() }} produk
                            </span> -->
                            <span class="flex items-center gap-1 text-sm text-brand-400 group-hover:translate-x-1 transition-transform bg-brand-500/20 rounded-full px-2 py-1">
                                Lihat
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full text-center py-16">
                    <div class="text-6xl mb-4">📭</div>
                    <h3 class="text-xl font-semibold mb-2">Belum Ada Produk</h3>
                    <p class="text-gray-400">Katalog produk sedang disiapkan. Nantikan ya!</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- Reviews Section --}}
@if($latestRatings->count() > 0)
<section id="ulasan" class="py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl sm:text-4xl font-bold mb-4">Apa Kata <span class="gradient-text">Pelanggan?</span></h2>
            <p class="text-gray-400 max-w-xl mx-auto">Ulasan asli dari pelanggan yang sudah memesan melalui Website</p>
        </div>

        <style>
            @keyframes marquee {
                0% { transform: translateX(0%); }
                100% { transform: translateX(calc(-50% - 0.75rem)); } /* 0.75rem is half of gap-6 (1.5rem) to ensure perfect looping */
            }
            .animate-marquee {
                animation: marquee 40s linear infinite;
            }
            .animate-marquee:hover {
                animation-play-state: paused;
            }
        </style>

        <div class="overflow-hidden relative w-full">
            <div class="absolute left-0 top-0 bottom-0 w-12 sm:w-20 bg-gradient-to-r from-gray-900 to-transparent z-10 pointer-events-none"></div>
            <div class="absolute right-0 top-0 bottom-0 w-12 sm:w-20 bg-gradient-to-l from-gray-900 to-transparent z-10 pointer-events-none"></div>
            
            <div class="flex items-stretch gap-6 w-max animate-marquee">
                @for($i = 0; $i < 2; $i++)
                    @foreach($latestRatings as $rating)
                        @php
                            $phone = $rating->order->customer_phone ?? '';
                            if (strlen($phone) > 6) {
                                $maskedPhone = substr($phone, 0, 4) . str_repeat('*', strlen($phone) - 6) . substr($phone, -2);
                            } else {
                                $maskedPhone = $phone ?: 'Pelanggan';
                            }
                            $customerName = $rating->order->customer_name ?? 'Pelanggan';
                            $productName = $rating->order->product->name ?? $rating->order->item_type_label;
                        @endphp
                        <div class="glass rounded-2xl p-6 card-hover w-[300px] sm:w-[350px] shrink-0 flex flex-col">
                            <div class="flex items-center gap-1 mb-3">
                                @for($j = 1; $j <= 5; $j++)
                                    <svg class="w-5 h-5 {{ $j <= $rating->stars ? 'text-yellow-400' : 'text-gray-600' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>

                            @if($rating->review)
                                <p class="text-sm text-gray-300 mb-4 leading-relaxed italic whitespace-normal">"{{ $rating->review }}"</p>
                            @endif

                            <div class="flex items-center gap-3 pt-3 border-t border-white/5 mt-auto">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-brand-500 to-accent-500 flex items-center justify-center text-xs font-bold shrink-0">
                                    {{ strtoupper(substr($customerName, 0, 1)) }}
                                </div>
                                <div class="overflow-hidden">
                                    <div class="text-sm font-medium truncate">{{ $maskedPhone }}</div>
                                    <div class="text-xs text-brand-400 truncate">{{ $productName }}</div>
                                    <div class="text-xs text-gray-500">{{ $rating->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endfor
            </div>
        </div>

        <div class="mt-12 text-center relative z-10">
            <a href="{{ route('rating.index') }}" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full bg-white/5 border border-white/10 hover:bg-white/10 hover:border-brand-500/30 text-white font-semibold transition-all group">
                Ulasan Lainnya
                <svg class="w-5 h-5 text-gray-400 group-hover:text-brand-400 transition-colors group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>
@endif
{{-- WA Testimonials Carousel --}}
@if(isset($testimonials) && $testimonials->count() > 0)
<section class="py-10 overflow-hidden">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 mb-12">
        <div class="text-center">
            <h2 class="text-3xl sm:text-4xl font-bold mb-4">Bukti <span class="gradient-text">Chat Testimoni</span></h2>
            <p class="text-gray-400 max-w-xl mx-auto">Kepuasan pelanggan adalah prioritas kami</p>
        </div>
    </div>
    
    <div class="swiper swiper-testimonial max-w-5xl mx-auto pb-16 px-4">
        <div class="swiper-wrapper">
            @foreach($testimonials as $testi)
                <div class="swiper-slide rounded-3xl overflow-hidden shadow-2xl border-4 border-white/10">
                    <img src="{{ asset('storage/' . $testi->image) }}" alt="Testimoni" class="w-full h-auto object-cover">
                </div>
            @endforeach
        </div>
        <div class="swiper-pagination !bottom-0"></div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        new Swiper('.swiper-testimonial', {
            grabCursor: true,
            centeredSlides: true,
            slidesPerView: 2,
            spaceBetween: 15,
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            breakpoints: {
                640: { slidesPerView: 3, spaceBetween: 20 },
                1024: { slidesPerView: 3, spaceBetween: 30 },
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        });
    });
</script>
@endif


{{-- CTA Section --}}
<section class="py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="relative glass rounded-3xl p-12 sm:p-16 text-center overflow-hidden glow">
            <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-br from-brand-500/10 to-accent-500/10"></div>
            <div class="relative z-10">
                <h2 class="text-3xl sm:text-4xl font-bold mb-4">Siap Memesan?</h2>
                <p class="text-gray-400 max-w-xl mx-auto mb-8">Tanpa ribet, tanpa daftar akun. Langsung pilih produk dan pesan via WhatsApp sekarang!</p>
                <a href="#katalog" class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-gradient-to-r from-brand-500 to-accent-500 text-white font-semibold text-lg shadow-lg hover:shadow-xl transition-all hover:scale-105 pulse-glow">
                    Mulai Pesan Sekarang
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
