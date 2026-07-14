<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

#[Fillable(['order_number', 'customer_name', 'customer_phone', 'item_type', 'product_id', 'form_data', 'status'])]
class Order extends Model
{
    protected function casts(): array
    {
        return [
            'form_data' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->order_number)) {
                $order->order_number = 'PTX-' . strtoupper(Str::random(8));
            }
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function ratingToken(): HasOne
    {
        return $this->hasOne(RatingToken::class);
    }

    public function rating(): HasOne
    {
        return $this->hasOne(Rating::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu',
            'processing' => 'Diproses',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => $this->status,
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'warning',
            'processing' => 'info',
            'completed' => 'success',
            'cancelled' => 'danger',
            default => 'gray',
        };
    }

    public function getItemTypeLabelAttribute(): string
    {
        return match ($this->item_type) {
            'bioskop' => 'Tiket Bioskop',
            'fnb' => 'Food & Beverage',
            'app_premium' => 'Aplikasi Premium',
            'karangan_bunga' => 'Karangan Bunga',
            default => $this->item_type,
        };
    }

    public function formatWhatsAppMessage(): string
    {
        $lines = [
            '==============================',
            '       *Pesanan PromoMurce*        ',
            '==============================',
            "No. Pesanan : *{$this->order_number}*",
            "Tanggal     : " . $this->created_at->format('d/m/Y H:i'),
            '------------------------------',
            "Nama Pemesan: *{$this->customer_name}*",
            "No. WhatsApp: {$this->customer_phone}",
            "Kategori    : {$this->item_type_label}",
            '------------------------------',
        ];

        if ($this->product) {
            $lines[] = "Produk      : *{$this->product->name}*";
            $lines[] = "Total Harga : *{$this->product->formatted_price}*";
            $lines[] = '------------------------------';
        }

        if ($this->form_data) {
            $lines[] = '*Detail Tambahan:*';
            foreach ($this->form_data as $key => $value) {
                $label = ucwords(str_replace('_', ' ', $key));
                $lines[] = "- {$label}: {$value}";
            }
            $lines[] = '------------------------------';
        }

        $lines[] = 'Terima kasih';
        $lines[] = '==============================';

        return implode("\n", $lines);
    }
}
