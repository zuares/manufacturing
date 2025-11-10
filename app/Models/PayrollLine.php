<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollLine extends Model
{
    protected $fillable = ['payroll_run_id', 'employee_code', 'item_code', 'qty', 'rate', 'amount', 'source_refs'];
    protected $casts = ['source_refs' => 'array'];
    public function run()
    {return $this->belongsTo(PayrollRun::class, 'payroll_run_id');}
}
