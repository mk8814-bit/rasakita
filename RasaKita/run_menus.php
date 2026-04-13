<?php
require 'vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$makanan = ['Ayam Cabe Ijo' => 20000, 'Ayam Penyet' => 18000, '3T Tahu Tempe Telor' => 12000, 'Nasi Goreng biasa' => 15000, 'Kwe Tiau goreng biasa' => 15000, 'Bihun goreng biasa' => 15000, 'Mie kuning goreng biasa' => 15000, 'Indomie goreng biasa' => 10000, 'Lele penyet' => 18000];
$minuman = ['Teh O' => 5000, 'Kopi Susu' => 8000, 'Milo panas/dingin' => 10000, 'Jeruk peras panas/dingin' => 10000, 'Lemon tea' => 8000, 'Milkshake' => 15000, 'Air putih hangat' => 2000, 'Minuman kaleng' => 8000, 'Jus buah' => 12000];
$snack = ['Keripik ubi' => 8000, 'Kentang goreng' => 12000, 'Nugget goreng' => 12000, 'Bakwan goreng' => 5000];

foreach ($makanan as $name => $price) {
    \App\Models\Menu::firstOrCreate(
        ['name' => $name],
        ['slug' => \Illuminate\Support\Str::slug($name), 'category_id' => 9, 'description' => 'Menu masakan lezat', 'price' => $price, 'image' => null, 'is_available' => true]
    );
}
foreach ($minuman as $name => $price) {
    \App\Models\Menu::firstOrCreate(
        ['name' => $name],
        ['slug' => \Illuminate\Support\Str::slug($name), 'category_id' => 10, 'description' => 'Minuman segar pelengkap hidangan', 'price' => $price, 'image' => null, 'is_available' => true]
    );
}
foreach ($snack as $name => $price) {
    \App\Models\Menu::firstOrCreate(
        ['name' => $name],
        ['slug' => \Illuminate\Support\Str::slug($name), 'category_id' => 11, 'description' => 'Cemilan mantap', 'price' => $price, 'image' => null, 'is_available' => true]
    );
}

echo "Seeded menus successfully.";
