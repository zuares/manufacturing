<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuttingLine extends Model
{
    protected $fillable = ['cutting_code', 'lot_code', 'qty_used', 'unit', 'date', 'note'];
    protected $casts = ['qty_used' => 'decimal:3', 'date' => 'date'];

    public function cutting()
    {return $this->belongsTo(Cutting::class, 'cutting_code', 'code');}
    public function lot()
    {return $this->belongsTo(Lot::class, 'lot_code', 'code');}
}
