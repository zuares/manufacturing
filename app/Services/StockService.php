<?php

// app/Services/StockService.php
namespace App\Services;

use App\Models\InventoryMutation;
use Illuminate\Support\Facades\DB;

class StockService
{
    /**
     * Tulis batch mutasi atomik.
     * $rows: array of [
     *   'date', 'ref_type','ref_code','item_code','unit',
     *   'qty_in','qty_out','unit_cost','note'
     * ]
     */
    public static function write(array $rows): void
    {
        DB::transaction(function () use ($rows) {
            foreach ($rows as $r) {
                InventoryMutation::create($r);
            }
        });
    }

    /** Hapus mutasi berdasar referensi dokumen */
    public static function deleteByRef(string $refType, string $refCode): void
    {
        InventoryMutation::where('ref_type', $refType)
            ->where('ref_code', $refCode)
            ->delete();
    }
}
