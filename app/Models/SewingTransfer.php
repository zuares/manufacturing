<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SewingTransfer extends Model
{
    protected $fillable = [
        'code', 'cutting_output_id', 'employee_id', 'date', 'qty', 'unit', 'status', 'note',
    ];

    protected $casts = [
        'date' => 'date',
        'qty' => 'decimal:3',
    ];

    public function cuttingOutput()
    {
        return $this->belongsTo(CuttingOutput::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function outputs()
    {
        return $this->hasMany(SewingOutput::class);
    }
}
