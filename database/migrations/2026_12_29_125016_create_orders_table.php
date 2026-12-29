<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->string('customer_name');
            $table->string('phone');
            $table->string('city');
            $table->text('address');
            $table->text('notes')->nullable();
            $table->string('payment_method')->default('cod'); // cod|card
            $table->decimal('total', 10, 2);
            $table->string('status')->default('pending'); // pending|processing|shipped|delivered
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
