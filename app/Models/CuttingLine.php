<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuttingLine extends Model
{
    protected $fillable = [
        'cutting_id', 'lot_id', 'qty_used', 'unit', 'date', 'note',
    ];

    protected $casts = [
        'date' => 'date',
        'qty_used' => 'decimal:3',
    ];

    public function cutting()
    {
        return $this->belongsTo(Cutting::class);
    }

    public function lot()
    {
        return $this->belongsTo(Lot::class);
    }

    public function outputs()
    {
        return $this->hasMany(CuttingOutput::class);
    }
}
