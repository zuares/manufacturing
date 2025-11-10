<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // migration add_lot_code_to_inventory_mutations.php
        Schema::table('inventory_mutations', function (Blueprint $t) {
            $t->string('lot_code', 64)->nullable()->after('item_code');
            $t->foreign('lot_code')->references('code')->on('lots')
                ->cascadeOnUpdate()->restrictOnDelete();
            $t->index(['lot_code']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventory_mutations', function (Blueprint $table) {
            //
        });
    }
};
