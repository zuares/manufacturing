<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupplierItemPrice extends Model
{
    protected $fillable = [
        'supplier_code', 'item_code', 'price', 'effective_date',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_code', 'code');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_code', 'code');
    }

    /** Ambil harga terakhir per supplier + item */
    public static function latestPrice(string $supplierCode, string $itemCode): ?float
    {
        return static::query()
            ->where('supplier_code', $supplierCode)
            ->where('item_code', $itemCode)
            ->orderByDesc('effective_date')
            ->value('price');
    }
}
