<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $t) {
            $t->unsignedBigInteger('order_id');
            $t->string('menu_id', 10);
            $t->unsignedInteger('quantity');
            $t->primary(['order_id', 'menu_id']);
            $t->foreign('order_id')->references('order_id')->on('orders')->cascadeOnDelete();
            $t->foreign('menu_id')->references('menu_id')->on('menus')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
