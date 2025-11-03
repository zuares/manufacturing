<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $t) {
            $t->id();
            $t->string('code', 32)->unique(); // MRF/MYD/RDN
            $t->string('name', 128);
            $t->enum('role', ['cutting', 'sewing', 'packing', 'admin'])->default('cutting');
            $t->boolean('active')->default(true);
            $t->timestamps();
            $t->index(['role', 'active']);
        });

        Schema::create('suppliers', function (Blueprint $t) {
            $t->id();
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
    }
};
