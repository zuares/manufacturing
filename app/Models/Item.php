<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'code', 'name', 'item_class_id', 'product_category_id', 'uom', 'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function itemClass()
    {
        return $this->belongsTo(ItemClass::class);
    }

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function lots()
    {
        return $this->hasMany(Lot::class);
    }

    public function mutations()
    {
        return $this->hasMany(InventoryMutation::class);
    }
}
