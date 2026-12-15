<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('restaurants', function (Blueprint $t) {
            $t->id('restaurant_id');
            $t->string('restaurant_name', 100);
            $t->string('subzone', 100);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurants');
    }
};
