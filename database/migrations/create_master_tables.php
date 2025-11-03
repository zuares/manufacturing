<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_classes', function (Blueprint $t) {
            $t->string('code', 16)->primary(); // BHBK/ACC/BSJ/BJ
            $t->string('name', 64);
            $t->timestamps();
        });

        Schema::create('product_categories', function (Blueprint $t) {
            $t->string('code', 32)->primary();
            $t->string('name', 100);
            $t->timestamps();
        });

        Schema::create('items', function (Blueprint $t) {
            $t->string('code', 64)->primary(); // FLC280BLK / BSJ-K7BLK / K7BLK
            $t->string('name', 150)->nullable();
            $t->string('item_class_code', 16);
            $t->string('product_category_code', 32)->nullable();
            $t->string('uom', 16); // kg/m/pcs
            $t->boolean('active')->default(true);
            $t->timestamps();

            $t->foreign('item_class_code')->references('code')->on('item_classes')
                ->cascadeOnUpdate()->restrictOnDelete();
            $t->foreign('product_category_code')->references('code')->on('product_categories')
                ->cascadeOnUpdate()->nullOnDelete();

            $t->index(['item_class_code', 'product_category_code']);
        });

        Schema::create('employees', function (Blueprint $t) {
            $t->string('code', 32)->primary(); // MRF/MYD/BBI
            $t->string('name', 100);
            $t->enum('role', ['cutting', 'sewing', 'packing', 'admin']);
            $t->boolean('active')->default(true);
            $t->timestamps();
            $t->index(['role', 'active']);
        });

        Schema::create('suppliers', function (Blueprint $t) {
            $t->string('code', 32)->primary(); // SUP-001
            $t->string('name', 150);
            $t->string('contact', 150)->nullable();
            $t->text('address')->nullable();
            $t->text('note')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('items');
        Schema::dropIfExists('product_categories');
        Schema::dropIfExists('item_classes');
    }
};
