<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // Seed default settings
        $now = now();
        \Illuminate\Support\Facades\DB::table('settings')->insert([
            [
                'key' => 'store_name',
                'value' => 'PromoTix',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'hero_title',
                'value' => 'Promo Terbaik, <span class="gradient-text">Satu Klik</span> Langsung Pesan',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'hero_subtitle',
                'value' => 'Pesan tiket bioskop, makanan & minuman, aplikasi premium, dan karangan bunga tanpa perlu daftar akun. Langsung terhubung ke WhatsApp admin!',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
