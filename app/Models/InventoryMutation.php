<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryMutation extends Model
{
    protected $fillable = [
        'item_id', 'lot_id', 'qty', 'unit', 'date', 'source', 'source_id', 'note',
    ];

    protected $casts = [
        'date' => 'date',
        'qty' => 'decimal:3',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function lot()
    {
        return $this->belongsTo(Lot::class);
    }
}
