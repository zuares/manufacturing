<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinishingOutput extends Model
{
    protected $fillable = [
        'sewing_output_id', 'item_id', 'qty', 'unit', 'date', 'status', 'note',
    ];

    protected $casts = [
        'date' => 'date',
        'qty' => 'decimal:3',
    ];

    public function sewingOutput()
    {
        return $this->belongsTo(SewingOutput::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
