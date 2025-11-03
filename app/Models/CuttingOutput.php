<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuttingOutput extends Model
{
    protected $fillable = [
        'cutting_id', 'cutting_line_id', 'lot_id', 'item_id',
        'bundle_code', 'qty', 'unit', 'date', 'operator_name', 'status', 'note',
    ];

    protected $casts = [
        'date' => 'date',
        'qty' => 'decimal:3',
    ];

    public function cutting()
    {
        return $this->belongsTo(Cutting::class);
    }

    public function line()
    {
        return $this->belongsTo(CuttingLine::class, 'cutting_line_id');
    }

    public function lot()
    {
        return $this->belongsTo(Lot::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function sewingTransfers()
    {
        return $this->hasMany(SewingTransfer::class);
    }
}
