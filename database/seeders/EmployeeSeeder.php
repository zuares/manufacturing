<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('employees')->insert([
            ['code' => 'MRF', 'name' => 'Mang Arif', 'role' => 'cutting', 'active' => 1],
            ['code' => 'MYD', 'name' => 'Mang Yadi', 'role' => 'sewing', 'active' => 1],
            ['code' => 'BBI', 'name' => 'Bibi', 'role' => 'sewing', 'active' => 1],
            ['code' => 'RDN', 'name' => 'Jang Ridwan', 'role' => 'packing', 'active' => 1],
            ['code' => 'ADM', 'name' => 'Angga', 'role' => 'admin', 'active' => 1],
            ['code' => 'NTA', 'name' => 'Nita', 'role' => 'admin', 'active' => 1],
        ]);
    }
}
