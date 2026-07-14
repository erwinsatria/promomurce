<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rating;
use App\Models\Order;
use App\Models\RatingToken;
use Illuminate\Support\Str;

class RatingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = [
            'Budi Santoso', 'Siti Aminah', 'Agus Setiawan', 'Dewi Lestari', 'Hendra Wijaya',
            'Rina Marlina', 'Rizky Pratama', 'Ayu Wandira', 'Dian Sastrowardoyo', 'Reza Rahadian',
            'Iwan Fals', 'Tulus', 'Raisa Andriana', 'Ariel Noah', 'Isyana Sarasvati'
        ];

        $productIds = \App\Models\Product::pluck('id')->toArray();

        for ($i = 0; $i < 15; $i++) {
            $randomDate = now()->subDays(rand(0, 90))->subHours(rand(0, 23))->subMinutes(rand(0, 59));
            $randomProductId = !empty($productIds) ? $productIds[array_rand($productIds)] : null;
            
            // Create a fake order
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'customer_name' => $names[$i] ?? 'Pelanggan ' . ($i + 1),
                'customer_phone' => '0812345678' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'item_type' => 'app_premium',
                'product_id' => $randomProductId,
                'form_data' => [],
                'status' => 'completed',
                'created_at' => $randomDate,
                'updated_at' => $randomDate,
            ]);

            // Create a rating token
            $token = RatingToken::create([
                'order_id' => $order->id,
                'token' => Str::random(32),
                'is_used' => true,
                'used_at' => $randomDate->copy()->addMinutes(rand(30, 120)),
                'expires_at' => $randomDate->copy()->addDays(7),
                'created_at' => $randomDate,
                'updated_at' => $randomDate->copy()->addMinutes(rand(30, 120)),
            ]);

            // Create a rating
            $reviews = [
                'Pelayanan cepat dan ramah.',
                'Aplikasi berjalan dengan lancar tanpa kendala.',
                'Sangat memuaskan, harganya juga terjangkau.',
                'Proses cepat banget, admin responsif.',
                'Mantap, langganan terus di sini.',
            ];

            Rating::create([
                'order_id' => $order->id,
                'rating_token_id' => $token->id,
                'stars' => rand(4, 5), // generate positive reviews mostly
                'review' => $reviews[array_rand($reviews)],
                'created_at' => $token->used_at,
                'updated_at' => $token->used_at,
            ]);
        }
    }
}
