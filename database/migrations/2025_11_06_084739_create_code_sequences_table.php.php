<?php
// database/migrations/2025_11_06_000900_create_code_sequences_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('code_sequences', function (Blueprint $t) {
            $t->string('prefix', 64)->primary();
            $t->unsignedBigInteger('last_number')->default(0);
            $t->timestamps();
        });
    }
    public function down(): void
    {Schema::dropIfExists('code_sequences');}
};
