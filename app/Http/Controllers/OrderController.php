<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function create(Product $product)
    {
        $product->load('category');

        // Determine item_type directly from product
        $itemType = $product->item_type ?? 'general';

        return view('order.create', compact('product', 'itemType'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'item_type' => 'required|string',
            'product_id' => 'nullable|exists:products,id',
        ]);

        // Collect all form_data fields dynamically
        $formData = [];
        $formFields = $request->except(['_token', 'customer_name', 'customer_phone', 'item_type', 'product_id']);
        foreach ($formFields as $key => $value) {
            if (!empty($value)) {
                $formData[$key] = $value;
            }
        }

        $order = Order::create([
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'item_type' => $validated['item_type'],
            'product_id' => $validated['product_id'] ?? null,
            'form_data' => $formData,
            'status' => 'pending',
        ]);

        // Format WhatsApp message and redirect
        $message = $order->formatWhatsAppMessage();
        $adminUser = \App\Models\User::first();
        $adminPhone = $adminUser?->admin_whatsapp ?: config('services.fonnte.admin_whatsapp', '6281234567890');

        // Clean phone number
        $adminPhone = preg_replace('/[^0-9]/', '', $adminPhone);

        $waUrl = 'https://wa.me/' . $adminPhone . '?text=' . urlencode($message);

        return redirect()->away($waUrl);
    }
}
