<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('users'); 

        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Foreign keys
            $table->foreignId('payment_method_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('upazila_id')->nullable()->constrained()->nullOnDelete();

            // Personal Info
            $table->string('full_name');
            $table->string('fathers_name');
            $table->string('mothers_name');
            $table->date('date_of_birth');
            $table->string('phone')->nullable();
            $table->string('email')->unique();

            // Addresses
            $table->string('present_address');
            $table->string('permanent_address');

            // Files
            $table->string('user_photo')->nullable();
            $table->string('nid_file')->nullable();
                $table->string('birth_certificate')->nullable();

            // Instruments
            $table->json('instruments')->nullable();
            $table->string('instrument_other')->nullable();

            // Email verify
            $table->boolean('email_verified')->default(false);
            $table->string('email_verify_token')->nullable();

            // Auth
            $table->string('password');
            $table->enum('status', ['active', 'inactive'])->default('inactive');

            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}