<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollRun extends Model
{
    protected $fillable = ['code', 'date_start', 'date_end', 'process', 'status', 'note'];
    protected $casts = ['date_start' => 'date', 'date_end' => 'date'];
    public function lines()
    {return $this->hasMany(PayrollLine::class);}
}
