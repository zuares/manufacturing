<?php
// app/Models/InventoryAdjustment.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryAdjustment extends Model
{
    protected $fillable = [
        'code', 'date', 'reason', 'type', 'item_code', 'unit', 'qty', 'unit_cost', 'status', 'note',
    ];

    protected $casts = [
        'date' => 'date',
        'qty' => 'decimal:3',
        'unit_cost' => 'decimal:2',
    ];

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
                ->orWhere('item_code', 'like', "%{$term}%")
                ->orWhere('reason', 'like', "%{$term}%");
        });
    }
}
