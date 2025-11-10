<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $primaryKey = 'code';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['code', 'name', 'contact', 'address', 'note'];

    public function invoices()
    {
        return $this->hasMany(PurchaseInvoice::class, 'supplier_code', 'code');
    }
}
