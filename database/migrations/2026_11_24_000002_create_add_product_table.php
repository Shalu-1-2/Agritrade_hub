<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('add_product', function (Blueprint $table) {
            $table->id();
            $table->string('product_name');
            $table->double('price_per_unit');
            $table->integer('quantity');
            $table->foreignId('farmer_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->double('offer_price')->default(0);
            $table->string('category');
            $table->string('product_image', 1000)->nullable();
            $table->string('status')->default('AVAILABLE'); // AVAILABLE, OUT_OF_STOCK
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('add_product');
    }
};
