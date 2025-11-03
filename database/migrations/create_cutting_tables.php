<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cuttings', function (Blueprint $t) {
            $t->string('code', 64)->primary(); // CUT-MRF-YYMMDD-###
            $t->string('pic_code', 32)->nullable();
            $t->date('date_start')->nullable();
            $t->date('date_end')->nullable();
            $t->enum('status', ['draft', 'in_progress', 'done'])->default('draft');
            $t->text('note')->nullable();
            $t->timestamps();

            $t->foreign('pic_code')->references('code')->on('employees')
                ->cascadeOnUpdate()->nullOnDelete();
            $t->index(['date_start', 'status']);
        });

        Schema::create('cutting_lines', function (Blueprint $t) {
            $t->id();
            $t->string('cutting_code', 64);
            $t->string('lot_code', 64);
            $t->decimal('qty_used', 12, 3);
            $t->string('unit', 16)->nullable();
            $t->date('date')->nullable();
            $t->text('note')->nullable();
            $t->timestamps();

            $t->foreign('cutting_code')->references('code')->on('cuttings')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $t->foreign('lot_code')->references('code')->on('lots')
                ->cascadeOnUpdate()->restrictOnDelete();

            $t->index(['cutting_code', 'lot_code']);
        });

        Schema::create('cutting_outputs', function (Blueprint $t) {
            $t->id();
            $t->string('cutting_code', 64);
            $t->string('lot_code', 64);
            $t->string('item_code', 64); // hasil BSJ
            $t->string('bundle_code', 64)->nullable(); // BSJ-ITEM-###
            $t->decimal('qty', 12, 3);
            $t->string('unit', 16)->default('pcs');
            $t->date('date')->nullable();
            $t->string('operator_code', 32)->nullable();
            $t->enum('status', ['bundling', 'in_transfer', 'done'])->default('bundling');
            $t->text('note')->nullable();
            $t->timestamps();

            $t->foreign('cutting_code')->references('code')->on('cuttings')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $t->foreign('lot_code')->references('code')->on('lots')
                ->cascadeOnUpdate()->restrictOnDelete();
            $t->foreign('item_code')->references('code')->on('items')
                ->cascadeOnUpdate()->restrictOnDelete();
            $t->foreign('operator_code')->references('code')->on('employees')
                ->cascadeOnUpdate()->nullOnDelete();

            $t->index(['item_code', 'bundle_code', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cutting_outputs');
        Schema::dropIfExists('cutting_lines');
        Schema::dropIfExists('cuttings');
    }
};
