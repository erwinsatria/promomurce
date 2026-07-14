<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use App\Models\RatingToken;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function index()
    {
        $ratings = Rating::with('order.product.category')
            ->latest()
            ->paginate(12);

        $storeName = \App\Models\Setting::get('store_name', 'PromoTix');

        return view('rating.index', compact('ratings', 'storeName'));
    }

    public function show(string $token)
    {
        $ratingToken = RatingToken::where('token', $token)->first();

        if (!$ratingToken) {
            return view('rating.invalid', ['message' => 'Link rating tidak ditemukan atau tidak valid.']);
        }

        if (!$ratingToken->isValid()) {
            $message = $ratingToken->is_used
                ? 'Link rating ini sudah pernah digunakan. Terima kasih atas ulasan Anda sebelumnya!'
                : 'Link rating ini sudah kedaluwarsa.';

            return view('rating.invalid', ['message' => $message]);
        }

        $order = $ratingToken->order;

        return view('rating.show', compact('ratingToken', 'order'));
    }

    public function store(Request $request, string $token)
    {
        $ratingToken = RatingToken::where('token', $token)->first();

        if (!$ratingToken || !$ratingToken->isValid()) {
            return view('rating.invalid', ['message' => 'Link rating tidak valid atau sudah digunakan.']);
        }

        $validated = $request->validate([
            'stars' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        Rating::create([
            'order_id' => $ratingToken->order_id,
            'rating_token_id' => $ratingToken->id,
            'stars' => $validated['stars'],
            'review' => $validated['review'],
        ]);

        $ratingToken->markAsUsed();

        return view('rating.success');
    }
}
