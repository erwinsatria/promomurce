<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Rating;
use App\Models\Setting;

class CatalogController extends Controller
{
    public function index()
    {
        $categories = Category::roots()
            ->active()
            ->with(['children' => fn ($q) => $q->active(), 'products' => fn ($q) => $q->active()])
            ->orderBy('sort_order')
            ->get();

        $latestRatings = Rating::with('order.product')
            ->where('stars', '>=', 4)
            ->latest()
            ->limit(6)
            ->get();

        $testimonials = \App\Models\Testimonial::active()
            ->orderBy('sort_order')
            ->get();

        $storeName = Setting::get('store_name', 'PromoTix');
        $heroTitle = Setting::get('hero_title', 'Promo Terbaik, <span class="gradient-text">Satu Klik</span> Langsung Pesan');
        $heroSubtitle = Setting::get('hero_subtitle', 'Pesan tiket bioskop, makanan & minuman, aplikasi premium, dan karangan bunga tanpa perlu daftar akun. Langsung terhubung ke WhatsApp admin!');

        return view('welcome', compact('categories', 'latestRatings', 'testimonials', 'storeName', 'heroTitle', 'heroSubtitle'));
    }

    public function category(Category $category)
    {
        $category->load([
            'children' => fn ($q) => $q->active()->with('products'),
            'products' => fn ($q) => $q->active()->orderBy('sort_order'),
            'parent',
        ]);

        $ancestors = $category->getAncestors();

        return view('catalog.show', compact('category', 'ancestors'));
    }

    public function product(Category $category, Product $product)
    {
        return view('catalog.product', compact('category', 'product'));
    }
}
