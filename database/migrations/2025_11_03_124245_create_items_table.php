<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $t) {
            $t->id();
            $t->string('code', 64)->unique(); // FLC280BLK / BSJ-K7BLK / K7BLK
            $t->string('name', 150)->nullable();
            $t->foreignId('item_class_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $t->foreignId('product_category_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
            $t->string('uom', 16); // kg / m / pcs
            $t->boolean('active')->default(true);
            $t->timestamps();

            $t->index(['item_class_id', 'product_category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
