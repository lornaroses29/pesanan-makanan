<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $t) {
            $t->string('menu_id', 10)->primary();
            $t->string('menu_name', 150);
            $t->unsignedInteger('price');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
