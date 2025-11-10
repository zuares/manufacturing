<?php

// database/migrations/2025_11_05_000002_create_payroll_tables.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_runs', function (Blueprint $t) {
            $t->id();
            $t->string('code', 64)->unique(); // PAY-YYYYMMDD-###
            $t->date('date_start');
            $t->date('date_end');
            $t->enum('process', ['cutting', 'sewing']); // run khusus per proses
            $t->enum('status', ['draft', 'posted'])->default('draft');
            $t->text('note')->nullable();
            $t->timestamps();
            $t->index(['process', 'date_start', 'date_end', 'status']);
        });

        Schema::create('payroll_lines', function (Blueprint $t) {
            $t->id();
            $t->foreignId('payroll_run_id')->constrained('payroll_runs')->cascadeOnDelete();
            $t->string('employee_code', 64);
            $t->string('item_code', 64)->nullable();
            $t->decimal('qty', 14, 3); // total pcs
            $t->decimal('rate', 14, 2); // rate yang dipakai
            $t->decimal('amount', 14, 2); // qty * rate
            $t->json('source_refs')->nullable(); // array kode (bundle_code / transfer code)
            $t->timestamps();
            $t->index(['payroll_run_id', 'employee_code']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('payroll_lines');
        Schema::dropIfExists('payroll_runs');
    }
};
