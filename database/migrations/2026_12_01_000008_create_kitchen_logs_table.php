<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kitchen_logs', function (Blueprint $t) {
            $t->unsignedBigInteger('order_id')->primary();
            $t->string('order_ready_marked', 20)->nullable();
            $t->decimal('customer_wait_time_minutes', 6, 2)->nullable();
            $t->foreign('order_id')->references('order_id')->on('orders')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kitchen_logs');
    }
};
