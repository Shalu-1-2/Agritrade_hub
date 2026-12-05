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
            $table->string('product_name');
            $table->double('price_per_unit');
            $table->integer('quantity');
            $table->dateTime('order_date')->nullable();
            $table->dateTime('delivery_date')->nullable();
            $table->foreignId('farmer_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('merchant_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('oder_status')->default('CONFIRMED'); // CONFIRMED, DELIVERED, CANCELLED, REFUNDED
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
