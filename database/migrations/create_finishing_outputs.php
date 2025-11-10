<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {

        Schema::create('finishing_outputs', function (Blueprint $t) {
            $t->id();
            $t->string('sewing_output_code', 64); // FK → sewing_outputs.transfer_code (unique)
            $t->string('item_code', 64); // KODE BJD final (tanpa BSJ/SJH)
            $t->decimal('qty', 12, 3);
            $t->string('unit', 16)->default('pcs');
            $t->date('date')->nullable();
            $t->enum('status', ['process', 'done'])->default('process');
            $t->text('note')->nullable();
            $t->timestamps();

            $t->foreign('sewing_output_code')->references('transfer_code')->on('sewing_outputs')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $t->foreign('item_code')->references('code')->on('items')
                ->cascadeOnUpdate()->restrictOnDelete();

            $t->index(['item_code', 'date', 'status']);
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('finishing_outputs');
    }
};
