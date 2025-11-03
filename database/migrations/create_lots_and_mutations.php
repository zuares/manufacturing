<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lots', function (Blueprint $t) {
            $t->string('code', 64)->primary(); // LOT-FLC280BLK-YYYYMMDD-###
            $t->string('item_code', 64);
            $t->decimal('qty', 12, 3);
            $t->string('unit', 16);
            $t->date('date');
            $t->string('source', 32)->nullable(); // purchasing/return/adjustment
            $t->string('source_code', 64)->nullable();
            $t->decimal('unit_cost', 14, 2)->nullable();
            $t->decimal('total_cost', 14, 2)->nullable();
            $t->text('note')->nullable();
            $t->timestamps();

            $t->foreign('item_code')->references('code')->on('items')
                ->cascadeOnUpdate()->restrictOnDelete();
            $t->index(['item_code', 'date']);
        });

        Schema::create('inventory_mutations', function (Blueprint $t) {
            $t->id();
            $t->string('item_code', 64);
            $t->string('lot_code', 64);
            $t->decimal('qty', 12, 3); // + masuk, - keluar
            $t->string('unit', 16);
            $t->date('date');
            $t->string('source', 32); // purchasing/cutting/sewing/finishing/adj
            $t->string('source_code', 64);
            $t->text('note')->nullable();
            $t->timestamps();

            $t->foreign('item_code')->references('code')->on('items')
                ->cascadeOnUpdate()->restrictOnDelete();
            $t->foreign('lot_code')->references('code')->on('lots')
                ->cascadeOnUpdate()->restrictOnDelete();

            $t->index(['item_code', 'lot_code', 'date', 'source']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_mutations');
        Schema::dropIfExists('lots');
    }
};
