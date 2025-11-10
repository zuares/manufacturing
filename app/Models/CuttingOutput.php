<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuttingOutput extends Model
{
    protected $fillable = [
        'cutting_code', 'lot_code', 'item_code', 'bundle_code', 'qty', 'unit', 'date', 'operator_code', 'status', 'note',
    ];

    protected $casts = ['qty' => 'decimal:3', 'date' => 'date'];

    public function cutting()
    {return $this->belongsTo(Cutting::class, 'cutting_code', 'code');}
    public function lot()
    {return $this->belongsTo(Lot::class, 'lot_code', 'code');}
    public function item()
    {return $this->belongsTo(Item::class, 'item_code', 'code');}
    public function operator()
    {return $this->belongsTo(Employee::class, 'operator_code', 'code');}

    // Untuk relasi ke SewingTransfer yang pakai cutting_output_code= bundle_code

    public function sewingTransfers()
    {
        return $this->hasMany(\App\Models\SewingTransfer::class, 'cutting_output_code', 'bundle_code');
    }

}
