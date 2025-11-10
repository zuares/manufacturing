<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_invoices', function (Blueprint $t) {
            $t->string('code', 64)->primary(); // FKT-BKU-YYYYMMDD-###
            $t->string('supplier_code', 32);
            $t->date('date');
            $t->decimal('subtotal', 14, 2)->default(0);
            $t->decimal('tax', 14, 2)->default(0);
            $t->decimal('grand_total', 14, 2)->default(0);
            $t->enum('status', ['draft', 'received', 'paid', 'posted'])->default('draft');
            $t->text('note')->nullable();
            $t->timestamps();

            $t->foreign('supplier_code')->references('code')->on('suppliers')
                ->cascadeOnUpdate()->restrictOnDelete();
            $t->index(['supplier_code', 'date', 'status']);
        });

        Schema::create('purchase_invoice_lines', function (Blueprint $t) {
            $t->id();
            $t->string('invoice_code', 64);
            $t->string('item_code', 64);
            $t->decimal('qty', 12, 3);
            $t->string('unit', 16);
            $t->decimal('unit_cost', 14, 2);
            $t->decimal('subtotal', 14, 2);
            $t->text('note')->nullable();
            $t->timestamps();

            $t->foreign('invoice_code')->references('code')->on('purchase_invoices')
                ->cascadeOnUpdate()->cascadeOnDelete();
            $t->foreign('item_code')->references('code')->on('items')
                ->cascadeOnUpdate()->restrictOnDelete();

            $t->index(['invoice_code', 'item_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_invoice_lines');
        Schema::dropIfExists('purchase_invoices');
    }
};
