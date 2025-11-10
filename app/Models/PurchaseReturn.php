<?php
// app/Models/PurchaseReturn.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseReturn extends Model
{
    protected $fillable = [
        'code', 'date', 'invoice_code', 'invoice_line_id', 'item_code', 'unit', 'qty', 'unit_cost', 'reason', 'status', 'note',
    ];

    protected $casts = [
        'date' => 'date',
        'qty' => 'decimal:3',
        'unit_cost' => 'decimal:2',
    ];

    public function invoice()
    {
        return $this->belongsTo(PurchaseInvoice::class, 'invoice_code', 'code');
    }

    public function line()
    {
        return $this->belongsTo(PurchaseInvoiceLine::class, 'invoice_line_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_code', 'code');
    }

    public function scopeQ($q, $term)
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $q;
        }

        return $q->where(function ($x) use ($term) {
            $x->where('code', 'like', "%{$term}%")
                ->orWhere('invoice_code', 'like', "%{$term}%")
                ->orWhere('item_code', 'like', "%{$term}%")
                ->orWhere('reason', 'like', "%{$term}%");
        });
    }
}
