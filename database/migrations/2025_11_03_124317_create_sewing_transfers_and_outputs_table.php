<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sewing_transfers', function (Blueprint $t) {
            $t->id();
            $t->string('code', 64)->unique(); // SJH-EMP-ITEM-YYMMDD-###
            $t->foreignId('cutting_output_id')->constrained('cutting_outputs')->cascadeOnUpdate()->restrictOnDelete();
            $t->foreignId('employee_id')->constrained('employees')->cascadeOnUpdate()->restrictOnDelete();
            $t->date('date');
            $t->decimal('qty', 12, 3);
            $t->string('unit', 16)->default('pcs');
            $t->enum('status', ['sent', 'received', 'done'])->default('sent');
            $t->text('note')->nullable();
            $t->timestamps();

            $t->index(['employee_id', 'date', 'status']);
        });

        Schema::create('sewing_outputs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('sewing_transfer_id')->constrained('sewing_transfers')->cascadeOnUpdate()->cascadeOnDelete();
            $t->foreignId('item_id')->constrained('items')->cascadeOnUpdate()->restrictOnDelete(); // barang hasil jahit (BSJ atau semi final)
            $t->decimal('qty', 12, 3);
            $t->string('unit', 16)->default('pcs');
            $t->date('date')->nullable();
            $t->enum('status', ['in_progress', 'done'])->default('in_progress');
            $t->text('note')->nullable();
            $t->timestamps();

            $t->index(['item_id', 'date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sewing_outputs');
        Schema::dropIfExists('sewing_transfers');
    }
};
