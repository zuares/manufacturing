<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseInvoice extends Model
{
    protected $primaryKey = 'code';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'code', 'supplier_code', 'date', 'subtotal', 'tax', 'grand_total', 'status', 'note',
    ];

    protected $casts = [
        'date' => 'date',
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    public function supplier()
    {return $this->belongsTo(Supplier::class, 'supplier_code', 'code');}
    public function lines()
    {return $this->hasMany(PurchaseInvoiceLine::class, 'invoice_code', 'code');}

    public function scopeStatus($q, $status)
    {return $status ? $q->where('status', $status) : $q;}
    public function scopeDateRange($q, $from, $to)
    {
        return $q->when($from, fn($x) => $x->where('date', '>=', $from))
            ->when($to, fn($x) => $x->where('date', '<=', $to));
    }
}
