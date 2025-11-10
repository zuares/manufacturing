<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('employees')->upsert([
            ['code' => 'MRF', 'name' => 'Mang Arif', 'role' => 'cutting', 'active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'MYD', 'name' => 'Mang Yadi', 'role' => 'sewing', 'active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'BBI', 'name' => 'Bibi Rini', 'role' => 'sewing', 'active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'RDN', 'name' => 'Jang Ridwan', 'role' => 'packing', 'active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'ANG', 'name' => 'Angga', 'role' => 'admin', 'active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'NTA', 'name' => 'Nita', 'role' => 'admin', 'active' => true, 'created_at' => now(), 'updated_at' => now()],
        ], ['code'], ['name', 'role', 'active', 'updated_at']);
    }
}
