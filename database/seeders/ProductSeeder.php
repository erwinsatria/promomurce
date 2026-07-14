<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // --- Tiket Bioskop Products ---
        $cgv = Category::where('slug', 'cgv')->first();
        if ($cgv) {
            Product::create([
                'category_id' => $cgv->id,
                'item_type' => 'bioskop',
                'name' => 'Tiket CGV Regular 2D',
                'slug' => 'tiket-cgv-regular-2d',
                'description' => 'Tiket bioskop CGV untuk film regular 2D. Berlaku untuk semua cabang CGV di Indonesia.',
                'price' => 35000,
                'sort_order' => 1,
            ]);

            Product::create([
                'category_id' => $cgv->id,
                'item_type' => 'bioskop',
                'name' => 'Tiket CGV Gold Class',
                'slug' => 'tiket-cgv-gold-class',
                'description' => 'Pengalaman nonton premium di CGV Gold Class dengan kursi mewah dan layanan eksklusif.',
                'price' => 85000,
                'sort_order' => 2,
            ]);
        }

        $xxi = Category::where('slug', 'xxi')->first();
        if ($xxi) {
            Product::create([
                'category_id' => $xxi->id,
                'item_type' => 'bioskop',
                'name' => 'Tiket XXI Regular',
                'slug' => 'tiket-xxi-regular',
                'description' => 'Tiket bioskop XXI regular. Berlaku di seluruh jaringan Cinema XXI.',
                'price' => 30000,
                'sort_order' => 1,
            ]);

            Product::create([
                'category_id' => $xxi->id,
                'item_type' => 'bioskop',
                'name' => 'Tiket XXI The Premiere',
                'slug' => 'tiket-xxi-the-premiere',
                'description' => 'Nikmati film di The Premiere XXI dengan fasilitas premium.',
                'price' => 75000,
                'sort_order' => 2,
            ]);
        }

        // --- F&B Products ---
        $fastFood = Category::where('slug', 'fast-food')->first();
        if ($fastFood) {
            Product::create([
                'category_id' => $fastFood->id,
                'item_type' => 'fnb',
                'name' => 'Voucher McD Rp50K',
                'slug' => 'voucher-mcd-50k',
                'description' => 'Voucher McDonalds senilai Rp 50.000. Bisa digunakan untuk semua menu.',
                'price' => 42000,
                'sort_order' => 1,
            ]);

            Product::create([
                'category_id' => $fastFood->id,
                'item_type' => 'fnb',
                'name' => 'Voucher KFC Rp50K',
                'slug' => 'voucher-kfc-50k',
                'description' => 'Voucher KFC senilai Rp 50.000 untuk paket-paket favorit.',
                'price' => 43000,
                'sort_order' => 2,
            ]);
        }

        $coffee = Category::where('slug', 'coffee-drinks')->first();
        if ($coffee) {
            Product::create([
                'category_id' => $coffee->id,
                'item_type' => 'fnb',
                'name' => 'Voucher Starbucks Rp50K',
                'slug' => 'voucher-starbucks-50k',
                'description' => 'Voucher Starbucks senilai Rp 50.000 untuk minuman apapun.',
                'price' => 44000,
                'sort_order' => 1,
            ]);
        }

        // --- App Premium Products ---
        $videoStreaming = Category::where('slug', 'video-streaming')->first();
        if ($videoStreaming) {
            Product::create([
                'category_id' => $videoStreaming->id,
                'item_type' => 'app_premium',
                'name' => 'Netflix Premium 1 Bulan',
                'slug' => 'netflix-premium-1-bulan',
                'description' => 'Akun Netflix Premium (4K UHD) untuk 1 bulan. Sharing slot tersedia.',
                'price' => 45000,
                'sort_order' => 1,
            ]);

            Product::create([
                'category_id' => $videoStreaming->id,
                'item_type' => 'app_premium',
                'name' => 'Disney+ Hotstar 1 Bulan',
                'slug' => 'disney-hotstar-1-bulan',
                'description' => 'Akun Disney+ Hotstar Premium untuk 1 bulan.',
                'price' => 25000,
                'sort_order' => 2,
            ]);
        }

        $musikStreaming = Category::where('slug', 'musik-streaming')->first();
        if ($musikStreaming) {
            Product::create([
                'category_id' => $musikStreaming->id,
                'item_type' => 'app_premium',
                'name' => 'Spotify Premium 1 Bulan',
                'slug' => 'spotify-premium-1-bulan',
                'description' => 'Spotify Premium Individual untuk 1 bulan. Musik tanpa iklan!',
                'price' => 20000,
                'sort_order' => 1,
            ]);
        }

        $vpn = Category::where('slug', 'vpn-security')->first();
        if ($vpn) {
            Product::create([
                'category_id' => $vpn->id,
                'item_type' => 'app_premium',
                'name' => 'NordVPN 1 Bulan',
                'slug' => 'nordvpn-1-bulan',
                'description' => 'NordVPN Premium akun untuk 1 bulan. Keamanan internet terjamin.',
                'price' => 30000,
                'sort_order' => 1,
            ]);
        }

        // --- Karangan Bunga Products ---
        $bunga = Category::where('slug', 'karangan-bunga')->first();
        if ($bunga) {
            Product::create([
                'category_id' => $bunga->id,
                'item_type' => 'karangan_bunga',
                'name' => 'Papan Bunga Ucapan Selamat',
                'slug' => 'papan-bunga-ucapan-selamat',
                'description' => 'Papan karangan bunga untuk ucapan selamat: grand opening, wisuda, pernikahan, dll.',
                'price' => 350000,
                'sort_order' => 1,
            ]);

            Product::create([
                'category_id' => $bunga->id,
                'item_type' => 'karangan_bunga',
                'name' => 'Papan Bunga Duka Cita',
                'slug' => 'papan-bunga-duka-cita',
                'description' => 'Papan karangan bunga untuk ucapan turut berduka cita.',
                'price' => 300000,
                'sort_order' => 2,
            ]);

            Product::create([
                'category_id' => $bunga->id,
                'item_type' => 'karangan_bunga',
                'name' => 'Buket Bunga Premium',
                'slug' => 'buket-bunga-premium',
                'description' => 'Buket bunga segar premium untuk hadiah spesial.',
                'price' => 250000,
                'sort_order' => 3,
            ]);
        }
    }
}
