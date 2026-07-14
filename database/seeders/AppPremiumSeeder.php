<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AppPremiumSeeder extends Seeder
{
    public function run(): void
    {
        $appPremium = Category::where('slug', 'aplikasi-premium')->first();
        if (!$appPremium) return;

        $apps = [
            'iQIYI' => [
                'icon' => '🎬',
                'desc' => "CARA TOP UP\n1. Pilih Produk yang kamu inginkan\n2. Pilih Pembayaran\n3. Masukkan Email iQIYI kamu\n4. Tulis nomor WhatsApp yang benar!\n5. Klik Beli Sekarang & lakukan Pembayaran\n6. Top up masuk otomatis ke akun Kamu\n\nPENTING\n- Hanya untuk Region Indonesia",
                'products' => [
                    // PLAN STANDAR
                    ['name' => 'Standard 1 Day-ID', 'price' => 4318, 'group' => 'STANDARD'],
                    ['name' => 'Standard 3 Days-ID', 'price' => 8635, 'group' => 'STANDARD'],
                    ['name' => 'Standard 7 Days-ID', 'price' => 16406, 'group' => 'STANDARD'],
                    ['name' => 'Standard 14 Days-ID', 'price' => 22451, 'group' => 'STANDARD'],
                    ['name' => 'Standard 1 Month-ID', 'price' => 33677, 'group' => 'STANDARD'],
                    ['name' => 'Standard 3 Months-ID', 'price' => 94123, 'group' => 'STANDARD'],
                    ['name' => 'Standard 6 Months-ID', 'price' => 185656, 'group' => 'STANDARD'],
                    ['name' => 'Standard 12 Months-ID', 'price' => 344541, 'group' => 'STANDARD'],
                    
                    // PLAN PREM
                    ['name' => 'Premium 1 Day-ID', 'price' => 6044, 'group' => 'PREMIUM'],
                    ['name' => 'Premium 3 Days-ID', 'price' => 12954, 'group' => 'PREMIUM'],
                    ['name' => 'Premium 7 Days-ID', 'price' => 25041, 'group' => 'PREMIUM'],
                    ['name' => 'Premium 14 Days-ID', 'price' => 34109, 'group' => 'PREMIUM'],
                    ['name' => 'Premium 1 Month-ID', 'price' => 50947, 'group' => 'PREMIUM'],
                    ['name' => 'Premium 3 Months-ID', 'price' => 145934, 'group' => 'PREMIUM'],
                    ['name' => 'Premium 6 Months-ID', 'price' => 280642, 'group' => 'PREMIUM'],
                    ['name' => 'Premium 12 Months-ID', 'price' => 517245, 'group' => 'PREMIUM'],
                    
                    // Custom from the second image
                    ['name' => 'iQIYI Shar 1 Bulan', 'price' => 14000, 'group' => 'SHARING'],
                    ['name' => 'iQIYI Shar 3 Bulan', 'price' => 20000, 'group' => 'SHARING'],
                    ['name' => 'iQIYI Shar 1 Tahun', 'price' => 25000, 'group' => 'SHARING'],
                    ['name' => 'iQIYI Privat 1 Bulan', 'price' => 31000, 'group' => 'PRIVATE'],
                    ['name' => 'iQIYI Prem Shar 1 Bulan', 'price' => 17000, 'group' => 'SHARING'],
                    ['name' => 'iQIYI Prem Shar 3 Bulan', 'price' => 22000, 'group' => 'SHARING'],
                    ['name' => 'iQIYI Prem Shar 1 Tahun', 'price' => 30000, 'group' => 'SHARING'],
                    ['name' => 'iQIYI Prem Privat 1 Bulan', 'price' => 52000, 'group' => 'PRIVATE'],
                ]
            ],
            'Netflix' => [
                'icon' => '🍿',
                'products' => [
                    ['name' => '1 Profil 1 User 1 Jam', 'price' => 8000, 'group' => '1Profil 1User'],
                    ['name' => '1 Profil 1 User 5 Jam', 'price' => 14000, 'group' => '1Profil 1User'],
                    ['name' => '1 Profil 1 User 7 Jam', 'price' => 16000, 'group' => '1Profil 1User'],
                    ['name' => '1 Profil 1 User 1 Bulan', 'price' => 31000, 'group' => '1Profil 1User'],
                    ['name' => '1 Profil 2 User 1 Jam', 'price' => 7000, 'group' => '1Profil 2User'],
                    ['name' => '1 Profil 2 User 5 Jam', 'price' => 10000, 'group' => '1Profil 2User'],
                    ['name' => '1 Profil 2 User 7 Jam', 'price' => 14000, 'group' => '1Profil 2User'],
                    ['name' => '1 Profil 2 User 1 Bulan', 'price' => 25000, 'group' => '1Profil 2User'],
                    ['name' => 'Semiprivate 1 Jam', 'price' => 12000, 'group' => 'SEMIPRIVATE'],
                    ['name' => 'Semiprivate 7 Jam', 'price' => 21000, 'group' => 'SEMIPRIVATE'],
                    ['name' => 'Semiprivate 1 Bulan', 'price' => 35000, 'group' => 'SEMIPRIVATE'],
                    ['name' => 'Private 7 Jam', 'price' => 35000, 'group' => 'PRIVATE'],
                    ['name' => 'Private 1 Bulan', 'price' => 130000, 'group' => 'PRIVATE'],
                ]
            ],
            'Vidio' => [
                'icon' => '📺',
                'products' => [
                    ['name' => 'Platinum 1 Day Shar (HP & Tab)', 'price' => 11000, 'group' => 'PLATINUM'],
                    ['name' => 'Platinum Shar 2U 1B (HP & Tab)', 'price' => 30000, 'group' => 'PLATINUM'],
                    ['name' => 'Platinum AllDev Shar 2U 1B', 'price' => 35000, 'group' => 'PLATINUM'],
                    ['name' => 'Platinum AllDev Priv 1B', 'price' => 50000, 'group' => 'PLATINUM'],
                    ['name' => 'Platinum Priv 1 Tahun (TV Only)', 'price' => 40000, 'group' => 'PLATINUM'],
                    ['name' => 'Diamond Privat All Dev', 'price' => 220000, 'group' => 'DIAMOND'],
                    ['name' => 'Diamond Privat Mobile Only', 'price' => 115000, 'group' => 'DIAMOND'],
                ]
            ],
            'YouTube Premium' => [
                'icon' => '▶️',
                'products' => [
                    ['name' => 'Famplan 1 Bulan', 'price' => 11000, 'group' => 'FAMPLAN'],
                    ['name' => 'Famplan 2 Bulan', 'price' => 15000, 'group' => 'FAMPLAN'],
                    ['name' => 'Famplan 1 Tahun', 'price' => 25000, 'group' => 'FAMPLAN'],
                    ['name' => 'Indplan 1 Bulan', 'price' => 13000, 'group' => 'INDPLAN'],
                    ['name' => 'Indplan 3 Bulan', 'price' => 30000, 'group' => 'INDPLAN'],
                    ['name' => 'Indplan Nogar 1 Bulan', 'price' => 20000, 'group' => 'INDPLAN NOGAR'],
                    ['name' => 'Indplan Nogar 2 Bulan', 'price' => 28000, 'group' => 'INDPLAN NOGAR'],
                    ['name' => 'Indplan Nogar 3 Bulan', 'price' => 40000, 'group' => 'INDPLAN NOGAR'],
                    ['name' => 'Famplan Fullgar 1 Bulan', 'price' => 22000, 'group' => 'FAMPLAN FULLGAR'],
                    ['name' => 'Famplan Fullgar 2 Bulan', 'price' => 30000, 'group' => 'FAMPLAN FULLGAR'],
                    ['name' => 'Famplan Fullgar 3 Bulan', 'price' => 40000, 'group' => 'FAMPLAN FULLGAR'],
                    ['name' => 'Famplan Fullgar 4 Bulan', 'price' => 48000, 'group' => 'FAMPLAN FULLGAR'],
                    ['name' => 'Famplan Fullgar 5 Bulan', 'price' => 60000, 'group' => 'FAMPLAN FULLGAR'],
                    ['name' => 'Famplan Fullgar 6 Bulan', 'price' => 70000, 'group' => 'FAMPLAN FULLGAR'],
                ]
            ],
            'Viu' => [
                'icon' => '🟡',
                'products' => [
                    ['name' => 'Privat Antilimit 1 Bulan', 'price' => 9000, 'group' => 'PRIVATE'],
                    ['name' => 'Privat Antilimit 3 Bulan', 'price' => 12000, 'group' => 'PRIVATE'],
                    ['name' => 'Privat Antilimit 6 Bulan', 'price' => 18000, 'group' => 'PRIVATE'],
                    ['name' => 'Privat Antilimit 1 Tahun', 'price' => 26000, 'group' => 'PRIVATE'],
                ]
            ],
            'Spotify Premium' => [
                'icon' => '🎧',
                'products' => [
                    ['name' => 'Indplan Fullgar 1 Bulan', 'price' => 28000, 'group' => 'INDPLAN'],
                    ['name' => 'Indplan Fullgar 3 Bulan', 'price' => 43000, 'group' => 'INDPLAN'],
                    ['name' => 'Indplan Fullgar 4 Bulan', 'price' => 60000, 'group' => 'INDPLAN'],
                ]
            ],
            'Disney+' => [
                'icon' => '✨',
                'products' => [
                    ['name' => '1 Hari', 'price' => 12000, 'group' => 'SHARING'],
                    ['name' => '3 Hari', 'price' => 18000, 'group' => 'SHARING'],
                    ['name' => '7 Hari', 'price' => 22000, 'group' => 'SHARING'],
                    ['name' => '1 Bulan 10 User', 'price' => 28000, 'group' => 'SHARING'],
                    ['name' => '1 Bulan 6 User', 'price' => 33000, 'group' => 'SHARING'],
                ]
            ],
            'Bstation' => [
                'icon' => '📺',
                'products' => [
                    ['name' => '1 Bulan', 'price' => 17000, 'group' => 'SHARING'],
                    ['name' => '1 Tahun', 'price' => 30000, 'group' => 'SHARING'],
                    ['name' => '3 Bulan', 'price' => 25000, 'group' => 'SHARING'],
                    ['name' => '1 Bulan Private', 'price' => 53000, 'group' => 'PRIVATE'],
                    ['name' => '3 Bulan Private', 'price' => 100000, 'group' => 'PRIVATE'],
                ]
            ],
            'Wattpad' => [
                'icon' => '📖',
                'products' => [
                    ['name' => 'Shar 1 Bulan', 'price' => 17000, 'group' => 'SHARING'],
                    ['name' => 'Shar 1 Tahun', 'price' => 28000, 'group' => 'SHARING'],
                ]
            ],
            'Get Contact' => [
                'icon' => '📞',
                'products' => [
                    ['name' => 'Private 1 Bulan', 'price' => 19000, 'group' => 'PRIVATE'],
                ]
            ],
            'ChatGPT+' => [
                'icon' => '🤖',
                'products' => [
                    ['name' => 'Sharing 8U 7 Hari', 'price' => 30000, 'group' => 'SHARING'],
                    ['name' => 'Sharing 8U 1 Bulan', 'price' => 47000, 'group' => 'SHARING'],
                    ['name' => 'Via Invite 1 Bulan', 'price' => 30000, 'group' => 'INVITE'],
                    ['name' => 'Private 1 Bulan', 'price' => 260000, 'group' => 'PRIVATE'],
                ]
            ],
            'Remini Sharing' => [
                'icon' => '📷',
                'products' => [
                    ['name' => 'Web 1 Bulan', 'price' => 20000, 'group' => 'SHARING'],
                    ['name' => 'APK 1 Tahun (Andro)', 'price' => 40000, 'group' => 'SHARING'],
                ]
            ],
            'Loklok' => [
                'icon' => '🎥',
                'products' => [
                    ['name' => 'Basic Sharing 20 Hari', 'price' => 22000, 'group' => 'BASIC SHARING'],
                    ['name' => 'Basic Sharing 1 Bulan', 'price' => 28000, 'group' => 'BASIC SHARING'],
                    ['name' => 'Basic Privat 1 Hari', 'price' => 10000, 'group' => 'BASIC PRIVATE'],
                    ['name' => 'Basic Privat 7 Hari', 'price' => 20000, 'group' => 'BASIC PRIVATE'],
                    ['name' => 'Basic Privat 20 Hari', 'price' => 32000, 'group' => 'BASIC PRIVATE'],
                    ['name' => 'Basic Privat 1 Bulan', 'price' => 52000, 'group' => 'BASIC PRIVATE'],
                    ['name' => 'STD 1 Bulan', 'price' => 28000, 'group' => 'STANDARD'],
                ]
            ],
            'Capcut' => [
                'icon' => '✂️',
                'products' => [
                    ['name' => 'Sharing 1 Hari', 'price' => 9000, 'group' => 'SHARING'],
                    ['name' => 'Sharing 1 Bulan', 'price' => 18000, 'group' => 'SHARING'],
                    ['name' => 'Sharing 1 Bulan (Full Garansi)', 'price' => 25000, 'group' => 'SHARING'],
                    ['name' => 'Private 1 Minggu', 'price' => 13000, 'group' => 'PRIVATE'],
                    ['name' => 'Private 1 Bulan', 'price' => 20000, 'group' => 'PRIVATE'],
                    ['name' => 'Private 1 Bulan (Full Garansi)', 'price' => 28000, 'group' => 'PRIVATE'],
                ]
            ],
            'Lainnya' => [
                'icon' => '✨',
                'products' => [
                    ['name' => 'PicsArt Shar 1 Bulan', 'price' => 12000, 'group' => 'SHARING'],
                    ['name' => 'PicsArt Priv 1 Bulan', 'price' => 20000, 'group' => 'PRIVATE'],
                    ['name' => 'EPIK Shar 1 Tahun (Andro)', 'price' => 32000, 'group' => 'SHARING'],
                    ['name' => 'Dazzcam iOS Lifetime', 'price' => 22000, 'group' => 'LIFETIME'],
                    ['name' => 'Ibis Paint X Shar 1 Tahun (Andro)', 'price' => 28000, 'group' => 'SHARING'],
                    ['name' => 'CamScanner Shar 1 Bulan', 'price' => 17000, 'group' => 'SHARING'],
                    ['name' => 'VSCO Plus Shar 1 Tahun (Andro)', 'price' => 22000, 'group' => 'SHARING'],
                    ['name' => 'Oldroll Lifetime (Andro)', 'price' => 20000, 'group' => 'LIFETIME'],
                    ['name' => 'Apple Music 1 Bulan', 'price' => 18000, 'group' => 'MUSIC'],
                    ['name' => 'LofiCam Lifetime (Andro Only)', 'price' => 30000, 'group' => 'LIFETIME'],
                    ['name' => 'BeautyPlus 1 Tahun', 'price' => 30000, 'group' => 'PREMIUM'],
                    ['name' => 'Inshot Lifetime (All Dev)', 'price' => 30000, 'group' => 'LIFETIME'],
                    ['name' => 'Inshot Lifetime (Andro Only)', 'price' => 28000, 'group' => 'LIFETIME'],
                    ['name' => 'iFake Lifetime (All Dev)', 'price' => 31000, 'group' => 'LIFETIME'],
                    ['name' => 'iFake Lifetime (Andro Only)', 'price' => 25000, 'group' => 'LIFETIME'],
                    ['name' => 'Reelshort 1 Bulan', 'price' => 19000, 'group' => 'PREMIUM'],
                    ['name' => 'Sereal 1 Bulan', 'price' => 19000, 'group' => 'PREMIUM'],
                    ['name' => 'Quillbot 1 Bulan', 'price' => 22000, 'group' => 'PREMIUM'],
                    ['name' => 'MangoTV Shar 1 Bulan', 'price' => 18000, 'group' => 'SHARING'],
                    ['name' => 'Fizzo Novel Shar 1 Bulan', 'price' => 16000, 'group' => 'SHARING'],
                    ['name' => 'Polar 12 Bulan', 'price' => 28000, 'group' => 'PREMIUM'],
                    ['name' => 'Brainly+ 1 Tahun', 'price' => 30000, 'group' => 'PREMIUM'],
                    ['name' => 'WPS Office Pro Al 1 Bulan', 'price' => 28000, 'group' => 'PREMIUM'],
                    ['name' => 'Grammarly 1 Bulan', 'price' => 23000, 'group' => 'PREMIUM'],
                    ['name' => 'Grammarly Lifetime', 'price' => 28000, 'group' => 'LIFETIME'],
                    ['name' => 'Zoom 14 Hari', 'price' => 18000, 'group' => 'PREMIUM'],
                    ['name' => 'Vision+ Pay TV Private', 'price' => 18000, 'group' => 'PRIVATE'],
                    ['name' => 'Wibuku 1 Bulan', 'price' => 18000, 'group' => 'PREMIUM'],
                    ['name' => 'Scribd Shar 1 Bulan', 'price' => 20000, 'group' => 'SHARING'],
                    ['name' => 'MS365 1 Bulan', 'price' => 22000, 'group' => 'PREMIUM'],
                    ['name' => 'GDrive Lifetime', 'price' => 35000, 'group' => 'LIFETIME'],
                    ['name' => 'VPN HMA 1 Bulan', 'price' => 22000, 'group' => 'VPN'],
                    ['name' => 'VPN Express 1 Bulan', 'price' => 25000, 'group' => 'VPN'],
                    ['name' => 'PhotoRoom 1 Tahun', 'price' => 25000, 'group' => 'PREMIUM'],
                ]
            ]
        ];

        $defaultDesc = "CARA TOP UP\n1. Pilih Produk yang kamu inginkan\n2. Pilih Pembayaran\n3. Masukkan ID/Email kamu\n4. Tulis nomor WhatsApp yang benar!\n5. Klik Beli Sekarang & lakukan Pembayaran\n6. Top up masuk otomatis ke akun Kamu\n\nPENTING\n- Hubungi admin jika mengalami kendala";

        $order = 1;
        foreach ($apps as $appName => $appData) {
            $cat = Category::create([
                'name' => $appName,
                'slug' => Str::slug($appName),
                'icon' => $appData['icon'],
                'parent_id' => $appPremium->id,
                'description' => $appData['desc'] ?? $defaultDesc,
                'sort_order' => $order++,
            ]);

            $prodOrder = 1;
            foreach ($appData['products'] as $prod) {
                // Determine if we want to store the "group" in the database or just use description
                // We can use description or a new column, but since we don't have a new column, let's prepend group to description for parsing later.
                // Or better, since it's just formatting, we can just save it. Wait, we don't have a `group` column.
                // We'll store it as part of the description or we can use JSON in description or just add a 'group_name' prefix.
                // Let's just save it as JSON in the description field for App Premium products!
                Product::create([
                    'category_id' => $cat->id,
                    'item_type' => 'app_premium',
                    'name' => $prod['name'],
                    'slug' => Str::slug($appName . ' ' . $prod['name'] . '-' . Str::random(4)),
                    'description' => json_encode(['group' => $prod['group']]),
                    'price' => $prod['price'],
                    'sort_order' => $prodOrder++,
                ]);
            }
        }
    }
}
