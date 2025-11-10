<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_piece_rates', function (Blueprint $t) {
            $t->id();
            $t->string('employee_code', 64); // employees.code
            $t->enum('process', ['cutting', 'sewing']);
            $t->string('product_category_code', 32)->nullable(); // nullable = tarif umum
            $t->decimal('rate', 14, 2); // rupiah per pcs
            $t->date('valid_from')->default('2000-01-01');
            $t->date('valid_to')->nullable();
            $t->timestamps();

            $t->foreign('employee_code')->references('code')->on('employees')
                ->cascadeOnUpdate()->restrictOnDelete();

            $t->foreign('product_category_code')->references('code')->on('product_categories')
                ->cascadeOnUpdate()->nullOnDelete();

            $t->index(['employee_code', 'process', 'product_category_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_piece_rates');
    }
};
