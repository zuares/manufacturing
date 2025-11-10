<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        // Bahan baku (BHBK)
        $now = now();
        DB::table('items')->upsert([
            [
                'code' => 'FLC280BLK',
                'name' => 'Fleece Hitam Gramasi 280',
                'item_class_code' => 'BKU',
                'product_category_code' => null,
                'uom' => 'kg',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'FLC280NVY',
                'name' => 'Fleece Navy Gramasi 280',
                'item_class_code' => 'BKU',
                'product_category_code' => null,
                'uom' => 'kg',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'FLC280MST',
                'name' => 'Fleece Abu Misty (M71) Gramasi 280',
                'item_class_code' => 'BKU',
                'product_category_code' => null,
                'uom' => 'kg',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'FLC280ABT',
                'name' => 'Fleece Abu Tua (M81) Gramasi 280',
                'item_class_code' => 'BKU',
                'product_category_code' => null,
                'uom' => 'kg',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'FLC280WHT',
                'name' => 'Fleece Putih Gramasi 280',
                'item_class_code' => 'BKU',
                'product_category_code' => null,
                'uom' => 'kg',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'RIBBLK',
                'name' => 'Rib Black',
                'item_class_code' => 'BKU',
                'product_category_code' => null,
                'uom' => 'kg',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'RIBMST',
                'name' => 'Rib Abu Misty (M71)',
                'item_class_code' => 'BKU',
                'product_category_code' => null,
                'uom' => 'kg',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'RIBABT',
                'name' => 'Rib Abutua (M81)',
                'item_class_code' => 'BKU',
                'product_category_code' => null,
                'uom' => 'kg',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'RIBNVY',
                'name' => 'Rib Navy',
                'item_class_code' => 'BKU',
                'product_category_code' => null,
                'uom' => 'kg',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'KARET40',
                'name' => 'Karet 4.0cm',
                'item_class_code' => 'ACC',
                'product_category_code' => null,
                'uom' => 'Kg',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'TALIKUR',
                'name' => 'Tali Kur',
                'item_class_code' => 'ACC',
                'product_category_code' => null,
                'uom' => 'Kg',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],

            // Barang Setengah Jadi (BSJ) – hasil cutting
            [
                'code' => 'BSJ-K7BLK',
                'name' => 'Bundle K7 Black',
                'item_class_code' => 'BSJ',
                'product_category_code' => 'SJR', // Jogger Panjang
                'uom' => 'pcs',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'BSJ-K7NVY',
                'name' => 'Bundle K7 Navy',
                'item_class_code' => 'BSJ',
                'product_category_code' => 'SJR', // Jogger Panjang
                'uom' => 'pcs',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'BSJ-K7MST',
                'name' => 'Bundle K7 Abu Misty (M71)',
                'item_class_code' => 'BSJ',
                'product_category_code' => 'SJR', // Jogger Panjang
                'uom' => 'pcs',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'BSJ-K7ABT',
                'name' => 'Bundle K7 Abu Tua (M81)',
                'item_class_code' => 'BSJ',
                'product_category_code' => 'SJR', // Jogger Panjang
                'uom' => 'pcs',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],

            [
                'code' => 'BSJ-J7ABT',
                'name' => 'Bundle J7 Abu Tua (M81)',
                'item_class_code' => 'BSJ',
                'product_category_code' => 'LJR', // Jogger Panjang
                'uom' => 'pcs',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],

            [
                'code' => 'BSJ-J7MST',
                'name' => 'Bundle J7 Abu Misty (M71)',
                'item_class_code' => 'BSJ',
                'product_category_code' => 'LJR', // Jogger Panjang
                'uom' => 'pcs',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],

            [
                'code' => 'BSJ-J7BLK',
                'name' => 'Bundle J7 Hitam',
                'item_class_code' => 'BSJ',
                'product_category_code' => 'LJR', // Jogger Panjang
                'uom' => 'pcs',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'BSJ-J7NVY',
                'name' => 'Bundle J7 Navy',
                'item_class_code' => 'BSJ',
                'product_category_code' => 'LJR', // Jogger Panjang
                'uom' => 'pcs',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'BSJ-K7WHT',
                'name' => 'Bundle K7 Putih',
                'item_class_code' => 'BSJ',
                'product_category_code' => 'SJR', // Jogger Panjang
                'uom' => 'pcs',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],

            // Barang Jadi (BJ)
            [
                'code' => 'K7BLK',
                'name' => 'Jogger K7 Black',
                'item_class_code' => 'BJD',
                'product_category_code' => 'SJR',
                'uom' => 'pcs',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            [
                'code' => 'K7WHT',
                'name' => 'Jogger K7 White',
                'item_class_code' => 'BJD',
                'product_category_code' => 'SJR',
                'uom' => 'pcs',
                'active' => true,
                'created_at' => $now, 'updated_at' => $now,
            ],
            // [
            //     'code' => 'K7NVY',
            //     'name' => 'Jogger K7 Navy',
            //     'item_class_code' => 'BJ',
            //     'product_category_code' => 'SJR',
            //     'uom' => 'pcs',
            //     'active' => true,
            //     'created_at' => $now, 'updated_at' => $now,
            // ],
        ], ['code'], ['name', 'item_class_code', 'product_category_code', 'uom', 'active', 'updated_at']);
    }
}
