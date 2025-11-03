<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lots', function (Blueprint $t) {
            $t->id();
            $t->string('code', 64)->unique(); // LOT-ITEM-YYYYMMDD-###
            $t->foreignId('item_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $t->decimal('qty', 12, 3); // qty awal masuk
            $t->string('unit', 16);
            $t->date('date'); // tanggal penerimaan
            $t->string('source', 32)->nullable(); // purchasing/return/adjustment
            $t->unsignedBigInteger('source_id')->nullable();
            $t->decimal('unit_cost', 14, 2)->nullable();
            $t->decimal('purchase_total', 14, 2)->nullable();
            $t->text('note')->nullable();
            $t->timestamps();

            $t->index(['item_id', 'date']);
        });

        Schema::create('inventory_mutations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('item_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $t->foreignId('lot_id')->constrained('lots')->cascadeOnUpdate()->restrictOnDelete();
            $t->decimal('qty', 12, 3); // + masuk, - keluar
            $t->string('unit', 16);
            $t->date('date');
            $t->string('source', 32); // purchasing/cutting/sewing/finishing/adjustment
            $t->unsignedBigInteger('source_id'); // id dokumen sumber
            $t->text('note')->nullable();
            $t->timestamps();

            $t->index(['item_id', 'lot_id', 'date', 'source']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_mutations');
        Schema::dropIfExists('lots');
    }
};
