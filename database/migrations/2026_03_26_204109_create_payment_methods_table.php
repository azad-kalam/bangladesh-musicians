<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->id();
            $table->string('payment_method'); // bKash, Nagad, Rocket
            $table->date('payment_month');    // Payment Date
            $table->string('payment_number'); // Sender Number
            $table->decimal('payment_amount', 10, 2)->nullable(); // Amount Fee, optional
            $table->string('organization')->nullable();   // Organization/Band, optional
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_methods');
    }
};
