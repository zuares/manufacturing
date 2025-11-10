<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryMutation extends Model
{
    protected $fillable = [
        'date', 'ref_type', 'ref_code', 'item_code', 'unit', 'lot_code',
        'qty_in', 'qty_out', 'unit_cost', 'note',
    ];

    protected $casts = [
        'date' => 'date',
        'qty_in' => 'decimal:3',
        'qty_out' => 'decimal:3',
        'unit_cost' => 'decimal:4',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_code', 'code');
    }

    public function lot()
    {return $this->belongsTo(Lot::class, 'lot_code', 'code');}

    // saldo per lot (sum qty)
    public function scopeForLot($q, $lotCode)
    {return $q->where('lot_code', $lotCode);}
}
