<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemClass extends Model
{
    protected $table = 'item_classes';
    protected $primaryKey = 'code';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['code', 'name'];

    public function items()
    {
        return $this->hasMany(Item::class, 'item_class_code', 'code');
    }
}
