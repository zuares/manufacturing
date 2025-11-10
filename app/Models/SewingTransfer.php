<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SewingTransfer extends Model
{
    protected $primaryKey = 'code';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'code', 'cutting_output_code', 'employee_code', 'date', 'qty', 'unit', 'status', 'note',
    ];

    protected $casts = ['qty' => 'decimal:3', 'date' => 'date'];

    public function employee()
    {return $this->belongsTo(Employee::class, 'employee_code', 'code');}

    public function outputs()
    {return $this->hasMany(SewingOutput::class, 'transfer_code', 'code');}
    // App\Models\SewingTransfer
    public function cuttingOutput()
    {
        return $this->belongsTo(\App\Models\CuttingOutput::class, 'cutting_output_code', 'bundle_code');
    }

}
