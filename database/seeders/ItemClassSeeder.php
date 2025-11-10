<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItemClassSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('item_classes')->upsert([
            ['code' => 'BKU', 'name' => 'Bahan Baku', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'ACC', 'name' => 'Aksesoris', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'BSJ', 'name' => 'Barang Setengah Jadi', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'BJD', 'name' => 'Barang Jadi', 'created_at' => now(), 'updated_at' => now()],
        ], ['code'], ['name', 'updated_at']);
    }
}
