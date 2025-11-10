<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $primaryKey = 'code';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['code', 'name', 'role', 'active'];
    protected $casts = ['active' => 'boolean'];

    public function cuttings()
    {return $this->hasMany(Cutting::class, 'pic_code', 'code');}
    public function sewingTransfers()
    {return $this->hasMany(SewingTransfer::class, 'employee_code', 'code');}
}
