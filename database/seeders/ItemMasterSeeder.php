<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItemMasterSeeder extends Seeder
{
    public function run(): void
    {
        // === Item Classes ===
        DB::table('item_classes')->insert([
            ['code' => 'BKU', 'name' => 'Bahan Baku'],
            ['code' => 'ACC', 'name' => 'Aksesoris'],
            ['code' => 'BSJ', 'name' => 'Barang Setengah Jadi'],
            ['code' => 'BJD', 'name' => 'Barang Jadi'],
        ]);

        // === Product Categories ===
        DB::table('product_categories')->insert([
            ['code' => 'SJR', 'name' => 'JOGGER PENDEK BASIC'],
            ['code' => 'LJR', 'name' => 'JOGGER PANJANG BASIC'],
            ['code' => 'SHT', 'name' => 'BOXER BRIEF'],
        ]);

        // === Items ===
        DB::table('items')->insert([
            // Bahan baku
            ['code' => 'FLC280BLK', 'name' => 'Fleece 280 Black', 'item_class_id' => 1, 'product_category_id' => null, 'uom' => 'kg', 'active' => 1],
            ['code' => 'RIBBLK', 'name' => 'Rib Black', 'item_class_id' => 1, 'product_category_id' => null, 'uom' => 'kg', 'active' => 1],
            ['code' => 'KARET25', 'name' => 'Karet 2.5cm', 'item_class_id' => 2, 'product_category_id' => null, 'uom' => 'Kg', 'active' => 1],

            // Barang setengah jadi
            ['code' => 'BSJ-K7BLK', 'name' => 'Body Jogger K7 Black (Setengah Jadi)', 'item_class_id' => 3, 'product_category_id' => 1, 'uom' => 'pcs', 'active' => 1],

            // Barang jadi
            ['code' => 'K7BLK', 'name' => 'Jogger Pendek K7 Black', 'item_class_id' => 4, 'product_category_id' => 1, 'uom' => 'pcs', 'active' => 1],
            ['code' => 'K7NVY', 'name' => 'Jogger Pendek K7 Navy', 'item_class_id' => 4, 'product_category_id' => 1, 'uom' => 'pcs', 'active' => 1],
        ]);
    }
}
