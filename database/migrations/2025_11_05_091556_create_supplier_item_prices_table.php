<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier_item_prices', function (Blueprint $t) {
            $t->id();
            $t->string('supplier_code', 32);
            $t->string('item_code', 32);
            $t->decimal('price', 14, 2);
            $t->date('effective_date')->default(now());
            $t->timestamps();

            $t->unique(['supplier_code', 'item_code', 'effective_date']);
            $t->index(['supplier_code', 'item_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_item_prices');
    }
};
