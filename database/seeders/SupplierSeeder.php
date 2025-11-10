<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('suppliers')->upsert([
            ['code' => 'TPL', 'name' => 'TOPLIS JAYA', 'contact' => '0812-xxx-xxx', 'address' => 'Bandung', 'note' => null, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'ORG', 'name' => 'ORIGAMI TEXTILE', 'contact' => '0821-xxx-xxx', 'address' => 'Tangerang', 'note' => null, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'JFM', 'name' => 'JHONY F MAN', 'contact' => '0821-xxx-xxx', 'address' => 'Tangerang', 'note' => null, 'created_at' => now(), 'updated_at' => now()],
        ], ['code'], ['name', 'contact', 'address', 'note', 'updated_at']);
    }
}
