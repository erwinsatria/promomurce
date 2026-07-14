<?php
$categoryId = \App\Models\Category::where('name', 'like', '%Tomoro%')->first()->id;

$products = [
    ['name' => 'Grapefruit Americano', 'price' => 17000],
    ['name' => 'Lemonade Americano', 'price' => 17000],
    ['name' => 'Jasmine Americano', 'price' => 17000],
    ['name' => 'Strawberry Jasmine Tea', 'price' => 16000],
    ['name' => 'Strawberry Jasmine Smoothie', 'price' => 16000],
    ['name' => 'Strawberry Coconut Frappe', 'price' => 17000],
    ['name' => 'Caramel Cheese Latte', 'price' => 20000],
    ['name' => 'Cheese Cloud Latte', 'price' => 20000],
    ['name' => 'Chocolate', 'price' => 18000],
    ['name' => 'Chocolate Frappe', 'price' => 19000],
    ['name' => 'Matcha Latte', 'price' => 22000],
    ['name' => 'Matcha Frappe', 'price' => 22000],
    ['name' => 'Choco Oat Latte', 'price' => 23000],
    ['name' => 'Matcha Oat Latte', 'price' => 23000],
    ['name' => 'Hajicha Oat Latte', 'price' => 24000],
    ['name' => 'Coconut Choco', 'price' => 20000],
    ['name' => 'Caffe Macha', 'price' => 21000],
    ['name' => 'Manuka Oat Latte', 'price' => 23000],
    ['name' => 'Sea Salt Cloud Matcha Latte', 'price' => 23000],
    ['name' => 'Macha Frappe', 'price' => 21000],
    ['name' => 'Coffee Frappe', 'price' => 20000],
    ['name' => 'Coffe Mocha Frappe', 'price' => 21000],
    ['name' => 'Aren Latte Frappe', 'price' => 21000],
    ['name' => 'Oat Aren Frappe', 'price' => 22000],
    ['name' => 'Coconut Aren Frappe', 'price' => 21000],
    ['name' => 'Tomoro Aren Latte', 'price' => 15000],
    ['name' => 'Tomoro Oat Latte', 'price' => 18000],
    ['name' => 'Cheese Cloud Chocolate', 'price' => 21000],
    ['name' => 'Sea Salt Cloud Caramel Machhiato', 'price' => 23000],
    ['name' => 'Tomoro Coconut Latte', 'price' => 18000],
    ['name' => 'Caffe Latte', 'price' => 18000],
    ['name' => 'Cappuccino', 'price' => 18000],
];

foreach ($products as $p) {
    \App\Models\Product::updateOrCreate(
        [
            'name' => $p['name'],
            'category_id' => $categoryId,
        ],
        [
            'item_type' => 'fnb',
            'price' => $p['price'],
            'is_active' => true,
        ]
    );
}
echo 'Done';
