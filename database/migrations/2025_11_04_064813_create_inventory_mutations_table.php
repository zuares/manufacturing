<?php
// database/migrations/2025_11_04_000100_create_inventory_mutations_table.php
// database/migrations/2025_11_05_000000_create_inventory_mutations_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_mutations', function (Blueprint $t) {
            $t->id();

            $t->date('date')->index();

            // Referensi transaksi
            $t->string('ref_type', 32)->index(); // 'PURCHASE', 'CUTTING', 'SEWING_OUT', 'SEWING_IN', 'ADJUST', etc.
            $t->string('ref_code', 64)->index(); // kode dokumen sumber (INV-BKU-..., CT-..., dll)

            // Item & UOM
            $t->string('item_code', 64)->index(); // FK by code ke items.code
            $t->string('unit', 16)->default('pcs');

            // Mutasi
            $t->decimal('qty_in', 14, 3)->default(0);
            $t->decimal('qty_out', 14, 3)->default(0);

            // Biaya (opsional untuk HPP rata-rata)
            $t->decimal('unit_cost', 14, 4)->default(0); // biaya per unit untuk transaksi IN
            $t->text('note')->nullable();

            $t->timestamps();

            // Kombinasi penting untuk idempotensi & performa
            $t->index(['item_code', 'date']);
            $t->index(['ref_type', 'ref_code', 'item_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_mutations');
    }
};
