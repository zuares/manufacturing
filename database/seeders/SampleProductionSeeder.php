<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SampleProductionSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today()->toDateString();

        // === Purchase Invoice
        $invoiceId = DB::table('purchase_invoices')->insertGetId([
            'code' => 'FKT-BKU-' . date('Ymd') . '-001',
            'supplier_id' => 1,
            'date' => $today,
            'subtotal' => 1417000,
            'tax' => 0,
            'grand_total' => 1417000,
            'status' => 'posted',
            'note' => 'Pembelian kain Fleece 280 Black',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('purchase_invoice_lines')->insert([
            [
                'purchase_invoice_id' => $invoiceId,
                'item_id' => 1, // FLC280BLK
                'qty' => 26,
                'unit' => 'kg',
                'unit_cost' => 54500,
                'subtotal' => 1417000,
                'note' => 'Batch awal',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // === LOT
        $lotId = DB::table('lots')->insertGetId([
            'code' => 'LOT-FLC280BLK-' . date('Ymd') . '-001',
            'item_id' => 1,
            'qty' => 26,
            'unit' => 'kg',
            'date' => $today,
            'source' => 'purchasing',
            'source_id' => $invoiceId,
            'unit_cost' => 54500,
            'purchase_total' => 1417000,
            'note' => 'Stok awal Fleece 280 Black',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // === Cutting
        $cuttingId = DB::table('cuttings')->insertGetId([
            'code' => 'CUT-MRF-' . date('ymd') . '-001',
            'date_start' => $today,
            'date_end' => $today,
            'pic_id' => 1, // MRF
            'status' => 'done',
            'note' => 'Cutting untuk BSJ-K7BLK',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $cutLineId = DB::table('cutting_lines')->insertGetId([
            'cutting_id' => $cuttingId,
            'lot_id' => $lotId,
            'qty_used' => 25,
            'unit' => 'kg',
            'date' => $today,
            'note' => 'Pemakaian kain untuk BSJ',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('cutting_outputs')->insert([
            'cutting_id' => $cuttingId,
            'cutting_line_id' => $cutLineId,
            'lot_id' => $lotId,
            'item_id' => 4, // BSJ-K7BLK
            'bundle_code' => 'BSJ-K7BLK-' . date('ymd') . '-001',
            'qty' => 200,
            'unit' => 'pcs',
            'date' => $today,
            'operator_name' => 'MRF',
            'status' => 'bundling',
            'note' => 'Output bundle untuk jahit',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
