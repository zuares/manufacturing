<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lot extends Model
{
    protected $fillable = [
        'code', 'item_id', 'qty', 'unit', 'date',
        'source', 'source_id', 'unit_cost', 'purchase_total', 'note',
    ];

    protected $casts = [
        'date' => 'date',
        'qty' => 'decimal:3',
        'unit_cost' => 'decimal:2',
        'purchase_total' => 'decimal:2',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function mutations()
    {
        return $this->hasMany(InventoryMutation::class);
    }

    public function cuttingLines()
    {
        return $this->hasMany(CuttingLine::class);
    }

    public function cuttingOutputs()
    {
        return $this->hasMany(CuttingOutput::class);
    }
}
