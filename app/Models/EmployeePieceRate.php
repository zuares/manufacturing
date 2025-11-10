<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeePieceRate extends Model
{
    protected $fillable = [
        'employee_code', 'process', 'product_category_code',
        'rate', 'valid_from', 'valid_to',
    ];

    protected $casts = [
        'valid_from' => 'date',
        'valid_to' => 'date',
        'rate' => 'decimal:2',
    ];

    public function scopeActiveAt($q, $date = null)
    {
        $date = $date ?: now()->toDateString();
        return $q->where('valid_from', '<=', $date)
            ->where(function ($x) use ($date) {
                $x->whereNull('valid_to')->orWhere('valid_to', '>=', $date);
            });
    }

    /**
     * Ambil tarif berdasarkan:
     * 1) kategori produk item (product_category_code)
     * 2) tarif umum (tanpa kategori)
     */
    public static function for(string $employeeCode, string $process, ?string $itemCode, $atDate = null): ?self
    {
        $atDate = $atDate ?: now()->toDateString();
        $category = null;

        if ($itemCode) {
            $category = \App\Models\Item::where('code', $itemCode)
                ->value('product_category_code');
        }

        return static::query()
            ->where('employee_code', $employeeCode)
            ->where('process', $process)
            ->activeAt($atDate)
            ->where(function ($w) use ($category) {
                if ($category) {
                    $w->where('product_category_code', $category)
                        ->orWhereNull('product_category_code');
                } else {
                    $w->whereNull('product_category_code');
                }
            })
            ->orderByRaw("CASE WHEN product_category_code = ? THEN 2 ELSE 1 END DESC", [$category])
            ->orderByDesc('valid_from')
            ->first();
    }
}
