<?php
// app/Services/LotStockService.php
namespace App\Services;

use App\Models\InventoryMutation;
use App\Models\Lot;
use App\Support\LotCode;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LotStockService
{
    /**
     * Buat LOT + mutasi IN dari 1 baris pembelian.
     * WAJIB dipanggil di dalam transaksi DB.
     */
    public function createFromPurchaseLine(array $line, string $invoiceCode, $contextDate): string
    {
        $itemCode = $line['item_code'];
        $qty = (float) $line['qty'];
        $unit = (string) $line['unit'];
        $unitCost = (float) $line['unit_cost'];

        if ($qty <= 0) {
            throw new \RuntimeException("Qty item {$itemCode} harus > 0.");
        }

        // 1) Generate LOT unik (berdasar tanggal dokumen)
        $lotCode = LotCode::next($itemCode, Carbon::parse($contextDate));
        // 2) Simpan LOT (retry sekali kalau tabrakan)
        try {
            Lot::create([
                'code' => $lotCode,
                'item_code' => $itemCode,
                'qty' => $qty,
                'unit' => $unit,
                'date' => $contextDate,
                'source' => 'purchasing',
                'source_code' => $invoiceCode,
                'unit_cost' => $unitCost,
                'total_cost' => $qty * $unitCost,
                'note' => 'LOT dari invoice pembelian',
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            if (str_contains(strtolower($e->getMessage()), 'unique')) {
                $lotCode = LotCode::next($itemCode, Carbon::parse($contextDate));
                Lot::create([
                    'code' => $lotCode,
                    'item_code' => $itemCode,
                    'qty' => $qty,
                    'unit' => $unit,
                    'date' => $contextDate,
                    'source' => 'purchasing',
                    'source_code' => $invoiceCode,
                    'unit_cost' => $unitCost,
                    'total_cost' => $qty * $unitCost,
                    'note' => 'LOT dari invoice pembelian (retry)',
                ]);
            } else {
                throw $e;
            }
        }

        // 3) Mutasi IN per LOT (PASTIKAN lot_code DIISI)
        InventoryMutation::create([
            'date' => now(), // timestamp real-time (jam ikut)
            'ref_type' => 'PURCHASE',
            'ref_code' => $invoiceCode,
            'item_code' => $itemCode,
            'lot_code' => $lotCode, // << kunci stok per-LOT
            'unit' => $unit,
            'qty_in' => $qty,
            'qty_out' => 0,
            'unit_cost' => $unitCost,
            'note' => 'Posting invoice pembelian',
        ]);

        return $lotCode;
    }

    public function out(string $refType, string $refCode, string $itemCode, string $lotCode, float $qty, string $unit, ?string $note = null, $at = null): void
    {
        if ($qty <= 0) {
            return;
        }

        InventoryMutation::create([
            'date' => $at ? Carbon::parse($at) : now(),
            'ref_type' => $refType, // contoh: 'CUTTING_PROGRESS'
            'ref_code' => $refCode, // kode dokumen (mis. CUT-xxx)
            'item_code' => $itemCode,
            'lot_code' => $lotCode,
            'unit' => $unit,
            'qty_in' => 0,
            'qty_out' => $qty,
            'unit_cost' => 0, // bisa diisi avg/lot_cost bila mau valuasi
            'note' => $note ?? 'OUT per LOT saat in-progress',
        ]);
    }
}
