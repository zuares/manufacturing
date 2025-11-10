<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cutting extends Model
{
    protected $primaryKey = 'code';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['code', 'pic_code', 'date_start', 'date_end', 'status', 'note'];
    protected $casts = ['date_start' => 'date', 'date_end' => 'date'];

    public function pic()
    {return $this->belongsTo(Employee::class, 'pic_code', 'code');}
    public function lines()
    {return $this->hasMany(CuttingLine::class, 'cutting_code', 'code');}
    public function outputs()
    {return $this->hasMany(CuttingOutput::class, 'cutting_code', 'code');}

    public function scopeStatus($q, $s)
    {return $s ? $q->where('status', $s) : $q;}

    public function lot()
    {
        return $this->belongsTo(Lot::class, 'lot_code', 'code');
    }

    public function itemOutput()
    {
        return $this->belongsTo(Item::class, 'item_output_code', 'code');
    }

    public function cutting()
    {
        return $this->belongsTo(Cutting::class, 'cutting_code', 'code');
    }

}
