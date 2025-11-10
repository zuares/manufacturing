<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductCategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('product_categories')->upsert([
            ['code' => 'SJR', 'name' => 'Jogger Pendek', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'LJR', 'name' => 'Jogger Panjang', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'SHT', 'name' => 'Kids Sweatshirt', 'created_at' => now(), 'updated_at' => now()],
        ], ['code'], ['name', 'updated_at']);
    }
}
