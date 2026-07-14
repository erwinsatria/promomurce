@php
    $storeName = $storeName ?? \App\Models\Setting::get('store_name', 'PromoTix');
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $storeName }} - Pesan tiket bioskop, F&B, aplikasi premium, dan karangan bunga dengan mudah tanpa ribet!">
    <title>@yield('title', $storeName . ' — Promo Tiket & Produk Digital')</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Tailwind CSS via CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0f7ff',
                            100: '#e0effe',
                            200: '#b9dffd',
                            300: '#7cc5fb',
                            400: '#36a8f6',
                            500: '#0c8de7',
                            600: '#006fc5',
                            700: '#0159a0',
                            800: '#064c84',
                            900: '#0b406e',
                            950: '#072849',
                        },
                        accent: {
                            50: '#fdf4ff',
                            100: '#fae8ff',
                            200: '#f5d0fe',
                            300: '#f0abfc',
                            400: '#e879f9',
                            500: '#d946ef',
                            600: '#c026d3',
                            700: '#a21caf',
                            800: '#86198f',
                            900: '#701a75',
                        },
                    },
                },
            },
        }
    </script>

    {{-- Swiper.js --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        
        /* Swiper Testimonial Custom Styles */
        .swiper-testimonial .swiper-slide {
            transition: all 0.3s ease;
            opacity: 0.4;
            filter: blur(2px) brightness(0.7);
            transform: scale(0.85);
        }
        .swiper-testimonial .swiper-slide-active {
            opacity: 1;
            filter: blur(0) brightness(1);
            transform: scale(1);
            z-index: 10;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #1a1a2e; }
        ::-webkit-scrollbar-thumb { background: #4a4a6a; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #6a6a8a; }

        /* Glass morphism */
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .glass-light {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #36a8f6 0%, #d946ef 50%, #f97316 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Glow effect */
        .glow {
            box-shadow: 0 0 40px rgba(12, 141, 231, 0.15), 0 0 80px rgba(217, 70, 239, 0.1);
        }

        .glow-sm {
            box-shadow: 0 0 20px rgba(12, 141, 231, 0.1);
        }

        /* Animated background gradient */
        .animated-bg {
            background: linear-gradient(-45deg, #072849, #0b406e, #1a0a2e, #0c0c1e);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
        }

        @@keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* Float animation */
        .float {
            animation: float 6s ease-in-out infinite;
        }

        @@keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        /* Pulse glow */
        .pulse-glow {
            animation: pulseGlow 2s ease-in-out infinite;
        }

        @@keyframes pulseGlow {
            0%, 100% { box-shadow: 0 0 20px rgba(12, 141, 231, 0.2); }
            50% { box-shadow: 0 0 40px rgba(12, 141, 231, 0.4), 0 0 60px rgba(217, 70, 239, 0.2); }
        }

        /* Card hover effect */
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 60px rgba(12, 141, 231, 0.2), 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        /* Shimmer */
        .shimmer {
            position: relative;
            overflow: hidden;
        }

        .shimmer::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.05), transparent);
            animation: shimmer 3s infinite;
        }

        @@keyframes shimmer {
            100% { left: 100%; }
        }
    </style>

    @stack('styles')
</head>
<body class="animated-bg min-h-screen font-sans text-gray-100 antialiased">

    {{-- Navbar --}}
    <nav class="sticky top-0 z-50 glass border-b border-white/5" x-data="{ mobileOpen: false }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-accent-500 transition-transform group-hover:scale-110">
                        <span class="text-lg font-bold text-white">P</span>
                    </div>
                    <span class="text-xl font-bold gradient-text">{{ $storeName }}</span>
                </a>

                {{-- Desktop Nav --}}
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-300 hover:text-white hover:bg-white/5 transition-all">Beranda</a>
                    <a href="{{ route('home') }}#katalog" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-300 hover:text-white hover:bg-white/5 transition-all">Katalog</a>
                    <a href="{{ route('home') }}#ulasan" class="px-4 py-2 rounded-lg text-sm font-medium text-gray-300 hover:text-white hover:bg-white/5 transition-all">Ulasan</a>
                </div>

                {{-- Mobile toggle --}}
                <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-lg text-gray-400 hover:text-white hover:bg-white/5">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Mobile menu --}}
            <div x-show="mobileOpen" x-cloak x-transition class="md:hidden pb-4 space-y-1">
                <a href="{{ route('home') }}" class="block px-4 py-2 rounded-lg text-sm text-gray-300 hover:text-white hover:bg-white/5">Beranda</a>
                <a href="{{ route('home') }}#katalog" class="block px-4 py-2 rounded-lg text-sm text-gray-300 hover:text-white hover:bg-white/5">Katalog</a>
                <a href="{{ route('home') }}#ulasan" class="block px-4 py-2 rounded-lg text-sm text-gray-300 hover:text-white hover:bg-white/5">Ulasan</a>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="border-t border-white/5 mt-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-accent-500">
                            <span class="text-lg font-bold text-white">P</span>
                        </div>
                        <span class="text-xl font-bold gradient-text">{{ $storeName }}</span>
                    </div>
                    <p class="text-sm text-gray-400 leading-relaxed">Pesan tiket bioskop, F&B, aplikasi premium, dan karangan bunga dengan mudah. Tanpa login, langsung pesan via WhatsApp!</p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Layanan</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-brand-400 transition-colors">🎬 Tiket Bioskop</a></li>
                        <li><a href="#" class="hover:text-brand-400 transition-colors">🍔 Food & Beverage</a></li>
                        <li><a href="#" class="hover:text-brand-400 transition-colors">📱 Aplikasi Premium</a></li>
                        <li><a href="#" class="hover:text-brand-400 transition-colors">💐 Karangan Bunga</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Kontak</h3>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li class="flex items-center gap-2">
                            <span>💬</span>
                            <span>WhatsApp Admin</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span>📧</span>
                            <a href="http://127.0.0.1:8000/admin/login">Login Admin</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-white/5 mt-8 pt-8 text-center">
                <p class="text-xs text-gray-500">&copy; {{ date('Y') }} {{ $storeName }}. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
