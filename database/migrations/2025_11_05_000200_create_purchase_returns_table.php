<?php
// database/migrations/2025_11_05_000200_create_purchase_returns_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_returns', function (Blueprint $t) {
            $t->id();
            $t->string('code', 64)->unique(); // RTN-YYYYMMDD-###
            $t->date('date');

            // relasi dokumen sumber (tanpa FK constraint agar aman di SQLite)
            $t->string('invoice_code', 64); // ref ke purchase_invoices.code
            $t->unsignedBigInteger('invoice_line_id'); // ref ke purchase_invoice_lines.id

            // data barang
            $t->string('item_code', 64);
            $t->string('unit', 16)->default('pcs');
            $t->decimal('qty', 12, 3); // qty retur (positif)
            $t->decimal('unit_cost', 14, 2); // pakai unit_cost dari line invoice (snapshot)

            $t->string('reason', 191); // alasan retur (wajib)
            $t->enum('status', ['draft', 'posted'])->default('draft');
            $t->text('note')->nullable();

            $t->timestamps();
            $t->index(['date', 'status']);
            $t->index(['invoice_code', 'invoice_line_id']);
            $t->index(['item_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_returns');
    }
};
