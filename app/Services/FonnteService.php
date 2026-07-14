<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    protected string $apiKey;
    protected string $senderNumber;

    public function __construct()
    {
        $this->apiKey = config('services.fonnte.api_key', '');
        $this->senderNumber = config('services.fonnte.sender', '');
    }

    /**
     * Send a WhatsApp message via Fonnte API
     */
    public function sendMessage(string $phone, string $message): bool
    {
        if (empty($this->apiKey)) {
            Log::warning('Fonnte API key not configured. Message not sent.', [
                'phone' => $phone,
                'message' => substr($message, 0, 100) . '...',
            ]);
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $this->apiKey,
            ])->post('https://api.fonnte.com/send', [
                'target' => $phone,
                'message' => $message,
            ]);

            if ($response->successful()) {
                Log::info('Fonnte message sent successfully', ['phone' => $phone]);
                return true;
            }

            Log::error('Fonnte API error', [
                'phone' => $phone,
                'response' => $response->body(),
            ]);
            return false;
        } catch (\Exception $e) {
            Log::error('Fonnte service error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Format order data into a structured WhatsApp message
     */
    public function formatOrderMessage(Order $order): string
    {
        return $order->formatWhatsAppMessage();
    }

    /**
     * Send a rating link to customer via WhatsApp
     */
    public function sendRatingLink(string $phone, string $ratingUrl, string $orderNumber): bool
    {
        $message = implode("\n", [
            '⭐ *PromoTix - Berikan Rating Anda*',
            '━━━━━━━━━━━━━━━━━━',
            '',
            "Terima kasih telah memesan di PromoTix! (No. Pesanan: *{$orderNumber}*)",
            '',
            'Kami sangat menghargai pendapat Anda. Silakan berikan rating dan ulasan melalui link berikut:',
            '',
            "🔗 {$ratingUrl}",
            '',
            '⚠️ Link ini hanya dapat digunakan *satu kali*.',
            '',
            '━━━━━━━━━━━━━━━━━━',
            'Terima kasih! 🙏',
        ]);

        return $this->sendMessage($phone, $message);
    }
}
