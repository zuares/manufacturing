<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = ['code', 'name', 'role', 'active'];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function cuttings()
    {
        return $this->hasMany(Cutting::class, 'pic_id');
    }

    public function sewingTransfers()
    {
        return $this->hasMany(SewingTransfer::class, 'employee_id');
    }
}
