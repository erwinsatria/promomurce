<?php
for($i=1; $i<=5; $i++){ 
    \App\Models\Testimonial::create([
        'image' => 'testimonials/testi_1.png', 
        'sort_order' => $i
    ]); 
} 
echo "Seeded 5 testimonials\n";
