<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeePieceRateSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('employee_piece_rates')->insert([
            // CUTTING
            [
                'employee_code' => 'MRF',
                'process' => 'cutting',
                'product_category_code' => 'LJR', // umum
                'rate' => 1000.00,
                'valid_from' => '2025-01-01',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'employee_code' => 'MRF',
                'process' => 'cutting',
                'product_category_code' => 'SJR', // kategori
                'rate' => 800.00,
                'valid_from' => '2025-01-01',
                'created_at' => now(), 'updated_at' => now(),
            ],

            // SEWING
            [
                'employee_code' => 'MYD',
                'process' => 'sewing',
                'product_category_code' => 'SJR',
                'rate' => 5000.00,
                'valid_from' => '2025-01-01',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'employee_code' => 'BBI',
                'process' => 'sewing',
                'product_category_code' => 'SJR',
                'rate' => 5000.00,
                'valid_from' => '2025-01-01',
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
    }
}
