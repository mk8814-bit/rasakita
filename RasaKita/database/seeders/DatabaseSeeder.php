<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Setting;
use App\Models\Table;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default users
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@rasakita.com',
            'phone' => '081234567890',
            'password' => Hash::make('12345678'),
            'role' => 'superadmin',
        ]);

        User::create([
            'name' => 'Admin Keuangan',
            'email' => 'admin@rasakita.com',
            'phone' => '081234567891',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Karyawan Satu',
            'email' => 'karyawan@rasakita.com',
            'phone' => '081234567892',
            'password' => Hash::make('12345678'),
            'role' => 'karyawan',
        ]);

        User::create([
            'name' => 'Pelanggan Demo',
            'email' => 'pelanggan@rasakita.com',
            'phone' => '081234567893',
            'password' => Hash::make('12345678'),
            'role' => 'pelanggan',
        ]);

        $admins = ['Rudi', 'Budi', 'Andi', 'Siti'];
        foreach ($admins as $index => $adminName) {
            User::create([
                'name' => $adminName,
                'email' => strtolower($adminName) . '@gmail.com',
                'phone' => '08220000100' . $index,
                'password' => Hash::make('12345678'),
                'role' => 'admin',
            ]);
        }

        $karyawans = ['Joko', 'Tono', 'Ani', 'Ina'];
        foreach ($karyawans as $index => $karyawanName) {
            User::create([
                'name' => $karyawanName,
                'email' => strtolower($karyawanName) . '@gmail.com',
                'phone' => '08330000100' . $index,
                'password' => Hash::make('12345678'),
                'role' => 'karyawan',
            ]);
        }

        // Create categories
        $categories = [
            ['name' => 'Nasi & Lauk', 'slug' => 'nasi-lauk', 'type' => 'makanan', 'icon' => '🍚', 'sort_order' => 1],
            ['name' => 'Mie & Pasta', 'slug' => 'mie-pasta', 'type' => 'makanan', 'icon' => '🍜', 'sort_order' => 2],
            ['name' => 'Ayam & Daging', 'slug' => 'ayam-daging', 'type' => 'makanan', 'icon' => '🍗', 'sort_order' => 3],
            ['name' => 'Seafood', 'slug' => 'seafood', 'type' => 'makanan', 'icon' => '🦐', 'sort_order' => 4],
            ['name' => 'Snack & Appetizer', 'slug' => 'snack-appetizer', 'type' => 'makanan', 'icon' => '🍟', 'sort_order' => 5],
            ['name' => 'Minuman Dingin', 'slug' => 'minuman-dingin', 'type' => 'minuman', 'icon' => '🧊', 'sort_order' => 6],
            ['name' => 'Minuman Panas', 'slug' => 'minuman-panas', 'type' => 'minuman', 'icon' => '☕', 'sort_order' => 7],
            ['name' => 'Dessert', 'slug' => 'dessert', 'type' => 'makanan', 'icon' => '🍰', 'sort_order' => 8],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Create menus
        $menus = [
            ['category_id' => 1, 'name' => 'Nasi Goreng Spesial', 'slug' => 'nasi-goreng-spesial', 'description' => 'Nasi goreng dengan bumbu rahasia khas RasaKita, dilengkapi telur mata sapi, ayam suwir, dan kerupuk.', 'price' => 35000, 'is_available' => true, 'is_featured' => true, 'avg_rating' => 4.8, 'total_reviews' => 120],
            ['category_id' => 1, 'name' => 'Nasi Rendang Padang', 'slug' => 'nasi-rendang-padang', 'description' => 'Rendang daging sapi empuk dengan bumbu rempah autentik Minangkabau.', 'price' => 45000, 'is_available' => true, 'is_featured' => true, 'avg_rating' => 4.9, 'total_reviews' => 85],
            ['category_id' => 1, 'name' => 'Nasi Ayam Geprek', 'slug' => 'nasi-ayam-geprek', 'description' => 'Ayam crispy digeprek dengan sambal bawang pedas, disajikan dengan nasi hangat.', 'price' => 28000, 'is_available' => true, 'is_featured' => false, 'avg_rating' => 4.5, 'total_reviews' => 95],
            ['category_id' => 2, 'name' => 'Mie Goreng Seafood', 'slug' => 'mie-goreng-seafood', 'description' => 'Mie goreng dengan udang, cumi, dan sayuran segar.', 'price' => 38000, 'is_available' => true, 'is_featured' => true, 'avg_rating' => 4.6, 'total_reviews' => 67],
            ['category_id' => 2, 'name' => 'Kwetiau Siram', 'slug' => 'kwetiau-siram', 'description' => 'Kwetiau lembut dengan kuah kental berisi daging dan sayuran.', 'price' => 32000, 'is_available' => true, 'is_featured' => false, 'avg_rating' => 4.3, 'total_reviews' => 45],
            ['category_id' => 3, 'name' => 'Ayam Bakar Madu', 'slug' => 'ayam-bakar-madu', 'description' => 'Ayam kampung bakar dengan olesan madu dan bumbu kecap spesial.', 'price' => 42000, 'is_available' => true, 'is_featured' => true, 'avg_rating' => 4.7, 'total_reviews' => 110],
            ['category_id' => 3, 'name' => 'Sate Ayam Madura', 'slug' => 'sate-ayam-madura', 'description' => '10 tusuk sate ayam dengan bumbu kacang khas Madura.', 'price' => 35000, 'is_available' => true, 'is_featured' => false, 'avg_rating' => 4.6, 'total_reviews' => 78],
            ['category_id' => 4, 'name' => 'Udang Saus Tiram', 'slug' => 'udang-saus-tiram', 'description' => 'Udang segar dimasak dengan saus tiram dan sayuran.', 'price' => 55000, 'is_available' => true, 'is_featured' => true, 'avg_rating' => 4.8, 'total_reviews' => 52],
            ['category_id' => 4, 'name' => 'Cumi Goreng Tepung', 'slug' => 'cumi-goreng-tepung', 'description' => 'Cumi goreng tepung crispy dengan saus sambal.', 'price' => 40000, 'is_available' => true, 'is_featured' => false, 'avg_rating' => 4.4, 'total_reviews' => 38],
            ['category_id' => 5, 'name' => 'Tahu Crispy', 'slug' => 'tahu-crispy', 'description' => 'Tahu goreng crispy dengan saus kacang pedas.', 'price' => 18000, 'is_available' => true, 'is_featured' => false, 'avg_rating' => 4.2, 'total_reviews' => 62],
            ['category_id' => 5, 'name' => 'Lumpia Semarang', 'slug' => 'lumpia-semarang', 'description' => 'Lumpia goreng isi rebung dan udang khas Semarang.', 'price' => 22000, 'is_available' => true, 'is_featured' => false, 'avg_rating' => 4.5, 'total_reviews' => 40],
            ['category_id' => 6, 'name' => 'Es Teh Manis', 'slug' => 'es-teh-manis', 'description' => 'Teh manis dingin segar.', 'price' => 8000, 'is_available' => true, 'is_featured' => false, 'avg_rating' => 4.0, 'total_reviews' => 200],
            ['category_id' => 6, 'name' => 'Es Jeruk Segar', 'slug' => 'es-jeruk-segar', 'description' => 'Jus jeruk segar peras dengan es batu.', 'price' => 12000, 'is_available' => true, 'is_featured' => false, 'avg_rating' => 4.3, 'total_reviews' => 150],
            ['category_id' => 6, 'name' => 'Thai Tea', 'slug' => 'thai-tea', 'description' => 'Teh Thailand dengan susu creamy.', 'price' => 18000, 'is_available' => true, 'is_featured' => true, 'avg_rating' => 4.7, 'total_reviews' => 88],
            ['category_id' => 7, 'name' => 'Kopi Susu Gula Aren', 'slug' => 'kopi-susu-gula-aren', 'description' => 'Kopi robusta dengan susu dan gula aren asli.', 'price' => 22000, 'is_available' => true, 'is_featured' => true, 'avg_rating' => 4.8, 'total_reviews' => 130],
            ['category_id' => 7, 'name' => 'Coklat Panas', 'slug' => 'coklat-panas', 'description' => 'Coklat panas creamy dari biji kakao pilihan.', 'price' => 20000, 'is_available' => true, 'is_featured' => false, 'avg_rating' => 4.5, 'total_reviews' => 55],
            ['category_id' => 8, 'name' => 'Es Krim Kelapa', 'slug' => 'es-krim-kelapa', 'description' => 'Es krim homemade rasa kelapa muda.', 'price' => 25000, 'is_available' => true, 'is_featured' => false, 'avg_rating' => 4.6, 'total_reviews' => 42],
            ['category_id' => 8, 'name' => 'Pisang Goreng Keju', 'slug' => 'pisang-goreng-keju', 'description' => 'Pisang goreng crispy dengan topping keju dan susu kental manis.', 'price' => 20000, 'is_available' => true, 'is_featured' => false, 'avg_rating' => 4.4, 'total_reviews' => 35],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }

        // Create tables
        for ($i = 1; $i <= 12; $i++) {
            Table::create([
                'number' => 'T' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'capacity' => $i <= 6 ? 4 : 6,
                'qr_code' => 'qr_table_' . $i . '_' . uniqid(),
                'status' => 'available',
            ]);
        }

        // Default settings
        Setting::setValue('restaurant_name', 'RasaKita');
        Setting::setValue('restaurant_tagline', 'Cita Rasa Nusantara Terbaik');
        Setting::setValue('restaurant_address', 'Jl. Kuliner No. 123, Jakarta Selatan');
        Setting::setValue('restaurant_phone', '021-12345678');
        Setting::setValue('tax_percentage', '10');
    }
}
