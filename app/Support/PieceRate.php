<?php

namespace App\Support;

use App\Models\EmployeePieceRate;
use Illuminate\Support\Facades\DB;

class PieceRate
{
    /**
     * Resolve tarif per pcs berdasarkan:
     * 1) kategori produk dari item_code (product_category_code)
     * 2) tarif umum (tanpa kategori)
     */
    public static function resolve(string $employeeCode, string $process, ?string $itemCode, $atDate = null): float
    {
        $atDate = $atDate ? date('Y-m-d', strtotime($atDate)) : now()->toDateString();

        // Dapatkan kategori dari item (sekali query)
        $category = null;
        if ($itemCode) {
            $category = DB::table('items')
                ->where('code', $itemCode)
                ->value('product_category_code');
        }

        $q = EmployeePieceRate::query()
            ->where('employee_code', $employeeCode)
            ->where('process', $process)
            ->where('valid_from', '<=', $atDate)
            ->where(function ($w) use ($atDate) {
                $w->whereNull('valid_to')->orWhere('valid_to', '>=', $atDate);
            })
            ->where(function ($w) use ($category) {
                if ($category) {
                    $w->where('product_category_code', $category)
                        ->orWhereNull('product_category_code');
                } else {
                    $w->whereNull('product_category_code');
                }
            })
            ->select('rate')
            ->orderByRaw("CASE WHEN product_category_code = ? THEN 2 ELSE 1 END DESC", [$category])
            ->orderByDesc('valid_from');

        return round((float) optional($q->first())->rate, 2);
    }
}
