<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinishingOutput extends Model
{
    protected $fillable = ['sewing_output_code', 'item_code', 'qty', 'unit', 'date', 'status', 'note'];
    protected $casts = ['qty' => 'decimal:3', 'date' => 'date'];

    public function sewingOutput()
    {
        // sewing_output_code → SewingOutput.transfer_code
        return $this->belongsTo(SewingOutput::class, 'sewing_output_code', 'transfer_code');
    }

    public function item()
    {return $this->belongsTo(Item::class, 'item_code', 'code');}

}
