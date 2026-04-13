<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DummyMenuSeeder extends Seeder
{
    public function run(): void
    {
        $m = DB::table('categories')->where('slug','makanan')->first()->id;
        $mi = DB::table('categories')->where('slug','minuman')->first()->id;
        $s = DB::table('categories')->where('slug','snack')->first()->id;

        DB::table('menus')->insert([
            ['category_id'=>$m, 'name'=>'Ayam Geprek', 'slug'=>'ayam-geprek', 'description'=>'Ayam goreng tepung diulek dengan sambal', 'price'=>25000, 'is_available'=>true],
            ['category_id'=>$m, 'name'=>'Soto Medan', 'slug'=>'soto-medan', 'description'=>'Soto khas medan dengan kuah kental', 'price'=>30000, 'is_available'=>true],
            ['category_id'=>$mi, 'name'=>'Teh Obeng', 'slug'=>'teh-obeng', 'description'=>'Es teh manis khas Batam', 'price'=>8000, 'is_available'=>true],
            ['category_id'=>$mi, 'name'=>'Kopi O', 'slug'=>'kopi-o', 'description'=>'Kopi hitam tanpa susu', 'price'=>12000, 'is_available'=>true],
            ['category_id'=>$s, 'name'=>'Keripik Pisang', 'slug'=>'keripik-pisang', 'description'=>'Keripik pisang manis gurih', 'price'=>15000, 'is_available'=>true]
        ]);
    }
}
