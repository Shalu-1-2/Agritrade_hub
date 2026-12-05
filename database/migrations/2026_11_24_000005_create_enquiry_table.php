<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enquiry', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('contact_no');
            $table->string('email');
            $table->string('subject')->nullable();
            $table->string('message', 1000)->nullable();
            $table->dateTime('enquiry_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enquiry');
    }
};
