<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tiket Bioskop
        $bioskop = Category::create([
            'name' => 'Tiket Bioskop',
            'slug' => 'tiket-bioskop',
            'icon' => '🎬',
            'description' => 'Pesan tiket bioskop dengan harga promo spesial. Tersedia untuk berbagai jaringan bioskop di seluruh Indonesia.',
            'sort_order' => 1,
        ]);

        Category::create([
            'name' => 'CGV',
            'slug' => 'cgv',
            'icon' => '🎥',
            'parent_id' => $bioskop->id,
            'description' => 'Tiket promo untuk bioskop CGV',
            'sort_order' => 1,
        ]);

        Category::create([
            'name' => 'XXI',
            'slug' => 'xxi',
            'icon' => '🎞️',
            'parent_id' => $bioskop->id,
            'description' => 'Tiket promo untuk bioskop XXI',
            'sort_order' => 2,
        ]);

        Category::create([
            'name' => 'Cinépolis',
            'slug' => 'cinepolis',
            'icon' => '🍿',
            'parent_id' => $bioskop->id,
            'description' => 'Tiket promo untuk bioskop Cinépolis',
            'sort_order' => 3,
        ]);

        // 2. Food & Beverage
        $fnb = Category::create([
            'name' => 'Food & Beverage',
            'slug' => 'food-beverage',
            'icon' => '🍔',
            'description' => 'Voucher promo makanan dan minuman dari berbagai restoran dan cafe populer.',
            'sort_order' => 2,
        ]);

        Category::create([
            'name' => 'Fast Food',
            'slug' => 'fast-food',
            'icon' => '🍟',
            'parent_id' => $fnb->id,
            'description' => 'Promo fast food favorit',
            'sort_order' => 1,
        ]);

        Category::create([
            'name' => 'Coffee & Drinks',
            'slug' => 'coffee-drinks',
            'icon' => '☕',
            'parent_id' => $fnb->id,
            'description' => 'Promo minuman kopi dan non-kopi',
            'sort_order' => 2,
        ]);

        Category::create([
            'name' => 'Restoran',
            'slug' => 'restoran',
            'icon' => '🍽️',
            'parent_id' => $fnb->id,
            'description' => 'Promo restoran pilihan',
            'sort_order' => 3,
        ]);

        // 3. Aplikasi Premium
        $app = Category::create([
            'name' => 'Aplikasi Premium',
            'slug' => 'aplikasi-premium',
            'icon' => '📱',
            'description' => 'Langganan aplikasi premium dengan harga lebih murah. Streaming, produktivitas, dan lainnya.',
            'sort_order' => 3,
        ]);

        $streaming = Category::create([
            'name' => 'Streaming',
            'slug' => 'streaming',
            'icon' => '📺',
            'parent_id' => $app->id,
            'description' => 'Layanan streaming video dan musik',
            'sort_order' => 1,
        ]);

        Category::create([
            'name' => 'Video Streaming',
            'slug' => 'video-streaming',
            'icon' => '🎬',
            'parent_id' => $streaming->id,
            'description' => 'Netflix, Disney+, HBO GO, dll',
            'sort_order' => 1,
        ]);

        Category::create([
            'name' => 'Musik Streaming',
            'slug' => 'musik-streaming',
            'icon' => '🎵',
            'parent_id' => $streaming->id,
            'description' => 'Spotify, Apple Music, dll',
            'sort_order' => 2,
        ]);

        $productivity = Category::create([
            'name' => 'Produktivitas',
            'slug' => 'produktivitas',
            'icon' => '💼',
            'parent_id' => $app->id,
            'description' => 'Aplikasi untuk kerja dan belajar',
            'sort_order' => 2,
        ]);

        Category::create([
            'name' => 'VPN & Security',
            'slug' => 'vpn-security',
            'icon' => '🔒',
            'parent_id' => $app->id,
            'description' => 'Layanan VPN dan keamanan',
            'sort_order' => 3,
        ]);

        // 4. Karangan Bunga
        Category::create([
            'name' => 'Karangan Bunga',
            'slug' => 'karangan-bunga',
            'icon' => '💐',
            'description' => 'Papan karangan bunga untuk berbagai acara: ucapan selamat, duka cita, pernikahan, dan lainnya.',
            'sort_order' => 4,
        ]);
    }
}
