<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 2025_11_07_000002_create_sewing_transfers_table.php
        Schema::create('sewing_transfers', function (Blueprint $t) {
            $t->string('code', 64)->primary(); // SJH-EMP-ITEM-YYMMDD-###
            $t->string('cutting_output_code', 64); // FK → cutting_outputs.bundle_code (unik)
            $t->string('employee_code', 32);
            $t->date('date');
            $t->decimal('qty', 12, 3);
            $t->string('unit', 16)->default('pcs');
            $t->enum('status', ['sent', 'received', 'done'])->default('sent');
            $t->text('note')->nullable();
            $t->timestamps();

            $t->foreign('cutting_output_code')->references('bundle_code')->on('cutting_outputs')
                ->cascadeOnUpdate()->restrictOnDelete(); // aman krn bundle_code unique
            $t->foreign('employee_code')->references('code')->on('employees')
                ->cascadeOnUpdate()->restrictOnDelete();

            $t->index(['employee_code', 'date', 'status']);
        });

        Schema::create('sewing_outputs', function (Blueprint $t) {
            $t->id();
            $t->string('transfer_code', 64)->unique(); // FK target finishing_outputs
            $t->string('item_code', 64); // item BSJ sumber
            $t->decimal('qty', 12, 3);
            $t->string('unit', 16)->default('pcs');
            $t->date('date')->nullable();
            $t->enum('status', ['in_sewing', 'done'])->default('in_sewing');
            $t->text('note')->nullable();
            $t->timestamps();

            $t->foreign('transfer_code')->references('code')->on('sewing_transfers')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $t->foreign('item_code')->references('code')->on('items')
                ->cascadeOnUpdate()->restrictOnDelete();

            $t->index(['item_code', 'date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sewing_outputs');
        Schema::dropIfExists('sewing_transfers');
    }
};
