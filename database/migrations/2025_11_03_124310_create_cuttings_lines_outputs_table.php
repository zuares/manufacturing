<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cuttings', function (Blueprint $t) {
            $t->id();
            $t->string('code', 64)->unique(); // CUT-EMP-YYMMDD-###
            $t->date('date_start')->nullable();
            $t->date('date_end')->nullable();
            $t->foreignId('pic_id')->nullable()->constrained('employees')->cascadeOnUpdate()->nullOnDelete();
            $t->enum('status', ['draft', 'in_progress', 'done'])->default('draft');
            $t->text('note')->nullable();
            $t->timestamps();

            $t->index(['date_start', 'status']);
        });

        Schema::create('cutting_lines', function (Blueprint $t) {
            $t->id();
            $t->foreignId('cutting_id')->nullable()->constrained('cuttings')->cascadeOnUpdate()->cascadeOnDelete();
            $t->foreignId('lot_id')->constrained('lots')->cascadeOnUpdate()->restrictOnDelete();
            $t->decimal('qty_used', 12, 3)->default(0);
            $t->string('unit', 16)->nullable(); // mengikuti lot
            $t->date('date')->nullable(); // tanggal pemakaian
            $t->text('note')->nullable();
            $t->timestamps();

            $t->index(['cutting_id', 'lot_id']);
        });

        Schema::create('cutting_outputs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('cutting_id')->nullable()->constrained('cuttings')->cascadeOnUpdate()->nullOnDelete();
            $t->foreignId('cutting_line_id')->nullable()->constrained('cutting_lines')->cascadeOnUpdate()->nullOnDelete();
            $t->foreignId('lot_id')->constrained('lots')->cascadeOnUpdate()->restrictOnDelete();
            $t->foreignId('item_id')->constrained('items')->cascadeOnUpdate()->restrictOnDelete(); // hasil BSJ
            $t->string('bundle_code', 64)->nullable(); // BSJ-ITEM-###
            $t->decimal('qty', 12, 3);
            $t->string('unit', 16)->default('pcs');
            $t->date('date')->nullable();
            $t->string('operator_name', 64)->nullable();
            $t->enum('status', ['bundling', 'in_transfer', 'done'])->default('bundling');
            $t->text('note')->nullable();
            $t->timestamps();

            $t->index(['item_id', 'bundle_code', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cutting_outputs');
        Schema::dropIfExists('cutting_lines');
        Schema::dropIfExists('cuttings');
    }
};
