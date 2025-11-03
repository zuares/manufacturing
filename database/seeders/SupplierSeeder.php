<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('suppliers')->insert([
            ['name' => 'ORIGAMI TEXTILE', 'contact' => '0812-8888-8888', 'address' => 'Bandung', 'note' => 'Supplier kain fleece'],
            ['name' => 'TOPLIS JAYA', 'contact' => '0813-9999-9999', 'address' => 'Jakarta', 'note' => 'Supplier karet & rib'],
        ]);
    }
}
