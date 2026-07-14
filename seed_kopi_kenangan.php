<?php
use Illuminate\Support\Str;

$parent = \App\Models\Category::where('slug', 'food-beverage')->first();
$category = \App\Models\Category::firstOrCreate(
    ['slug' => 'kopi-kenangan'],
    ['name' => 'Kopi Kenangan', 'parent_id' => $parent->id ?? 5, 'description' => 'Promo Kopi Kenangan', 'is_active' => true]
);

$products = [
    ['name' => 'Dubai Pistachio latte', 'price' => 20000],
    ['name' => 'Pandan Aren latte', 'price' => 19000],
    ['name' => 'Sparks americano', 'price' => 16000],
    ['name' => 'Butterscotch Sea', 'price' => 19500],
    ['name' => 'honey latte', 'price' => 18000],
    ['name' => 'cappuccino', 'price' => 18000],
    ['name' => 'Hazelnut dutch choco', 'price' => 22000],
    ['name' => 'kenangan milk tea', 'price' => 18000],
    ['name' => 'oreo shake', 'price' => 21000],
    ['name' => 'pistachio latte', 'price' => 18000],
    ['name' => 'cafe malt latte', 'price' => 19000],
    ['name' => 'kopi kenangan mantan', 'price' => 17000],
    ['name' => 'honey americano', 'price' => 17000],
    ['name' => 'americano', 'price' => 15500],
    ['name' => 'latte', 'price' => 18000],
    ['name' => 'lemon black tea', 'price' => 15000],
    ['name' => 'milo dinosaurus', 'price' => 19000],
    ['name' => 'raspberry hibiscus', 'price' => 17000],
    ['name' => 'caramel latte', 'price' => 21000],
    ['name' => 'dua shot iced shaken', 'price' => 22000],
    ['name' => 'caramel macchiato', 'price' => 22000],
    ['name' => 'hazelnut latte', 'price' => 21000],
    ['name' => 'kopi susu black aren', 'price' => 17500],
    ['name' => 'matcha espresso', 'price' => 21000],
    ['name' => 'dubai pistachio chocolate', 'price' => 22000],
    ['name' => 'pandan aren thai tea', 'price' => 17500],
    ['name' => 'butterscotch sea salt', 'price' => 18000],
    ['name' => 'milk oreo crumble', 'price' => 20000],
    ['name' => 'babyccino', 'price' => 16500],
    ['name' => 'honey lemonade', 'price' => 17000],
    ['name' => 'susu grass jelly', 'price' => 20000],
    ['name' => 'thai tea', 'price' => 18000],
    ['name' => 'matcha latte', 'price' => 21000],
    ['name' => 'oatside matccha latte', 'price' => 21000],
    ['name' => 'oatside latte', 'price' => 21000],
    ['name' => 'mocha latte', 'price' => 21000],
    ['name' => 'vanilla latte', 'price' => 20000],
    ['name' => 'avocado coffee', 'price' => 22000],
    ['name' => 'Spanish latte', 'price' => 17000],
    ['name' => 'creamy aren latte', 'price' => 18000],
    ['name' => 'butterscotch aren latte', 'price' => 17500],
    ['name' => 'fresh lemonade', 'price' => 15000],
    ['name' => 'hazelnut choco milk tea', 'price' => 18000],
    ['name' => 'avocado caramel', 'price' => 22000],
    ['name' => 'avocado milk', 'price' => 19500],
    ['name' => 'caramel dutch choco', 'price' => 22000],
    ['name' => 'dutch Chocolate', 'price' => 20500],
    ['name' => 'Pistachio Frappe', 'price' => 24000],
    ['name' => 'butterscotch kenangan', 'price' => 23000],
    ['name' => 'matcha kenangan frappe', 'price' => 24000],
    ['name' => 'vanilla kenangan frappe', 'price' => 20000],
    ['name' => 'dutch choco kenangan', 'price' => 22000],
];

foreach ($products as $p) {
    $name = ucwords($p['name']);
    $slugBase = Str::slug($name);
    
    // Check if slug exists in another category
    $existing = \App\Models\Product::where('slug', $slugBase)->where('category_id', '!=', $category->id)->first();
    $slug = $existing ? $slugBase . '-kenangan' : $slugBase;
    
    // Fallback if still exists (rare but possible)
    if (\App\Models\Product::where('slug', $slug)->where('category_id', '!=', $category->id)->exists()) {
        $slug = $slug . '-' . uniqid();
    }

    \App\Models\Product::updateOrCreate(
        [
            'name' => $name,
            'category_id' => $category->id,
        ],
        [
            'slug' => $slug,
            'item_type' => 'fnb',
            'price' => $p['price'],
            'is_active' => true,
        ]
    );
}

echo "Created Category: " . $category->name . "\n";
echo "Seeded " . count($products) . " products.\n";
