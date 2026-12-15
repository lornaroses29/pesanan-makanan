<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $t) {
            $t->id('order_id');
            $t->string('customer_id', 10);
            $t->unsignedBigInteger('restaurant_id');
            $t->string('discount_id', 10);
            $t->dateTime('order_placed_at');
            $t->string('order_type', 10); 
            $t->unsignedInteger('bill_subtotal');
            $t->decimal('packaging_charges', 10, 2);
            $t->decimal('discount_amount', 10, 2);
            $t->decimal('total', 10, 2);
            $t->foreign('customer_id')->references('customer_id')->on('customers')->restrictOnDelete();
            $t->foreign('restaurant_id')->references('restaurant_id')->on('restaurants')->restrictOnDelete();
            $t->foreign('discount_id')->references('discount_id')->on('discounts')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
