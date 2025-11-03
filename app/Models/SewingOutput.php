<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SewingOutput extends Model
{
    protected $fillable = [
        'sewing_transfer_id', 'item_id', 'qty', 'unit', 'date', 'status', 'note',
    ];

    protected $casts = [
        'date' => 'date',
        'qty' => 'decimal:3',
    ];

    public function transfer()
    {
        return $this->belongsTo(SewingTransfer::class, 'sewing_transfer_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function finishingOutputs()
    {
        return $this->hasMany(FinishingOutput::class);
    }
}
