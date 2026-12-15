<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $t) {
            $t->string('discount_id', 10)->default('D004')->after('price');
            $t->foreign('discount_id')->references('discount_id')->on('discounts')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $t) {
            $t->dropForeign(['discount_id']);
            $t->dropColumn('discount_id');
        });
    }
};
