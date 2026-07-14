<?php
$updates = [
    49 => 'products/coffe_mocha_frappe_white.png',
    50 => 'products/aren_latte_frappe_white.png',
    51 => 'products/oat_aren_frappe_white.png',
    52 => 'products/coconut_aren_frappe_white.png',
    55 => 'products/cheese_cloud_chocolate_white.png',
    56 => 'products/sea_salt_cloud_caramel_machhiato_white.png',
    58 => 'products/caffe_latte_white.png',
    59 => 'products/cappuccino_white.png'
];
foreach ($updates as $id => $image) {
    App\Models\Product::where('id', $id)->update(['image' => $image]);
}
echo "Updated successfully!\n";
