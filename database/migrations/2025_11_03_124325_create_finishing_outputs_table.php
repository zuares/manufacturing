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
            $t->foreignId('sewing_output_id')->constrained('sewing_outputs')->cascadeOnUpdate()->restrictOnDelete();
            $t->foreignId('item_id')->constrained('items')->cascadeOnUpdate()->restrictOnDelete(); // barang jadi (BJ)
            $t->decimal('qty', 12, 3);
            $t->string('unit', 16)->default('pcs');
            $t->date('date')->nullable();
            $t->enum('status', ['process', 'done'])->default('process');
            $t->text('note')->nullable();
            $t->timestamps();

            $t->index(['item_id', 'date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finishing_outputs');
    }
};
