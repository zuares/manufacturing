<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseInvoiceLine extends Model
{
    protected $fillable = [
        'invoice_code', 'item_code', 'qty', 'unit', 'unit_cost', 'subtotal', 'note',
    ];

    protected $casts = [
        'qty' => 'decimal:3',
        'unit_cost' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function invoice()
    {return $this->belongsTo(PurchaseInvoice::class, 'invoice_code', 'code');}
    public function item()
    {return $this->belongsTo(Item::class, 'item_code', 'code');}
}
