<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_invoices', function (Blueprint $t) {
            $t->id();
            $t->string('code', 64)->unique(); // FKT-BKU-YYYYMMDD-###
            $t->foreignId('supplier_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $t->date('date');
            $t->decimal('subtotal', 14, 2)->default(0);
            $t->decimal('tax', 14, 2)->default(0);
            $t->decimal('grand_total', 14, 2)->default(0);
            $t->enum('status', ['draft', 'posted', 'paid'])->default('draft');
            $t->text('note')->nullable();
            $t->timestamps();

            $t->index(['supplier_id', 'date', 'status']);
        });

        Schema::create('purchase_invoice_lines', function (Blueprint $t) {
            $t->id();
            $t->foreignId('purchase_invoice_id')->constrained()->cascadeOnUpdate()->cascadeOnDelete();
            $t->foreignId('item_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $t->decimal('qty', 12, 3);
            $t->string('unit', 16);
            $t->decimal('unit_cost', 14, 2);
            $t->decimal('subtotal', 14, 2);
            $t->text('note')->nullable();
            $t->timestamps();

            $t->index(['purchase_invoice_id', 'item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_invoice_lines');
        Schema::dropIfExists('purchase_invoices');
    }
};
