<?php
// database/migrations/2025_11_05_000100_create_inventory_adjustments_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_adjustments', function (Blueprint $t) {
            $t->id();
            $t->string('code', 64)->unique(); // ADJ-YYYYMMDD-###
            $t->date('date');
            $t->string('reason', 191); // alasan wajib
            $t->enum('type', ['IN', 'OUT']); // tipe koreksi
            $t->string('item_code', 64); // FK by code (tanpa constraint agar fleksibel SQLite)
            $t->string('unit', 16)->default('pcs');
            $t->decimal('qty', 12, 3); // qty positif
            $t->decimal('unit_cost', 14, 2)->default(0); // wajib untuk IN; OUT boleh 0
            $t->enum('status', ['draft', 'posted'])->default('draft');
            $t->text('note')->nullable();
            $t->timestamps();

            $t->index(['date', 'type', 'status']);
            $t->index(['item_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_adjustments');
    }
};
