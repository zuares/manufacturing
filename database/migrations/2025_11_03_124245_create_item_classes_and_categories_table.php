<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_classes', function (Blueprint $t) {
            $t->id();
            $t->string('code', 16)->unique(); // BHBK/ACC/BSJ/BJ
            $t->string('name', 64);
            $t->timestamps();
        });

        Schema::create('product_categories', function (Blueprint $t) {
            $t->id();
            $t->string('code', 32)->unique();
            $t->string('name', 100);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_categories');
        Schema::dropIfExists('item_classes');
    }
};
