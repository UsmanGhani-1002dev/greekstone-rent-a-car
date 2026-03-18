<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('surname');
            $table->string('company')->nullable();
            $table->string('sender_email');
            $table->string('recipient_email')->default('info@greekstones-rentacar.com');
            $table->string('phone');
            $table->string('fax')->nullable();
            $table->string('address')->nullable();
            $table->string('town')->nullable();
            $table->string('country')->nullable();
            $table->string('zip')->nullable();
            $table->string('subject')->default('communication');
            $table->text('message');
            $table->string('created_ip');  
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
