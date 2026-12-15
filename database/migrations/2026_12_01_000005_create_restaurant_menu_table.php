<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    // Tabel penghubung: menu apa saja yang ditawarkan tiap restoran (outlet)
    public function up(): void
    {
        Schema::create('restaurant_menu', function (Blueprint $t) {
            $t->unsignedBigInteger('restaurant_id');
            $t->string('menu_id', 10);
            $t->primary(['restaurant_id', 'menu_id']);
            $t->foreign('restaurant_id')->references('restaurant_id')->on('restaurants')->cascadeOnDelete();
            $t->foreign('menu_id')->references('menu_id')->on('menus')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_menu');
    }
};
