<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cutting extends Model
{
    protected $fillable = [
        'code', 'date_start', 'date_end', 'pic_id', 'status', 'note',
    ];

    protected $casts = [
        'date_start' => 'date',
        'date_end' => 'date',
    ];

    public function pic()
    {
        return $this->belongsTo(Employee::class, 'pic_id');
    }

    public function lines()
    {
        return $this->hasMany(CuttingLine::class);
    }

    public function outputs()
    {
        return $this->hasMany(CuttingOutput::class);
    }
}
