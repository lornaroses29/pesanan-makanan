<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $t) {
            $t->string('customer_id', 10)->primary();
            $t->string('customer_name', 100);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
