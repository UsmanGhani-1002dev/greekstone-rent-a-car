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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('type')->nullable();
            $table->uuid('reference')->nullable();
             $table->foreignId('booking_id')->nullable()->constrained('bookings')->onDelete('cascade');
            $table->string('first_name')->nullable(); // Make this nullable
            $table->string('method')->nullable();
            $table->string('transaction')->nullable();
            $table->string('session_id')->nullable();
            $table->decimal('amount', 10, 2)->default(0.00);
            $table->string('currency_code')->nullable();
            $table->string('currency_symbol')->nullable();
            $table->ipAddress('created_ip')->nullable();
            $table->dateTime('validated')->nullable();
            $table->dateTime('confirmed')->nullable();
            $table->string('result')->nullable();
            $table->string('status')->nullable();
            $table->string('proxypay_id')->nullable();
            $table->text('message')->nullable();
            $table->decimal('paymentTotal', 10, 2)->nullable();
            $table->string('payMethod')->nullable();
            $table->string('txld')->nullable();
            $table->string('paymentRef')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
