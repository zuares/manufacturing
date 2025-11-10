<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SewingOutput extends Model
{
    protected $fillable = ['transfer_code', 'item_code', 'qty', 'unit', 'date', 'status', 'note'];
    protected $casts = ['qty' => 'decimal:3', 'date' => 'date'];

    public function transfer()
    {return $this->belongsTo(SewingTransfer::class, 'transfer_code', 'code');}
    public function item()
    {return $this->belongsTo(Item::class, 'item_code', 'code');}
    public function finishingOutputs()
    {return $this->hasMany(FinishingOutput::class, 'sewing_output_code', 'transfer_code');}

}
