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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->dateTime('date_start');
            $table->dateTime('date_stop'); 
            $table->unsignedBigInteger('location_pickup');
            $table->unsignedBigInteger('location_return');
            $table->string('flight_number')->nullable();
            $table->string('flight_number_return')->nullable();
            $table->foreignId('car_id')->nullable()->constrained('cars')->onDelete('set null');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone1');
            $table->string('phone2')->nullable();
            $table->string('fax')->nullable();
            $table->string('address_street');
            $table->string('address_city');
            $table->string('address_code');
            $table->string('address_country');
            $table->text('notes')->nullable();
            $table->text('notes_start')->nullable();
            $table->text('notes_stop')->nullable();
            $table->decimal('car_price', 10, 2);
            $table->decimal('car_price_cc', 10, 2);
            $table->decimal('car_price_cash', 10, 2);
            $table->decimal('car_discount_cc', 10, 2)->default(0);
            $table->decimal('car_discount_cash', 10, 2)->default(0);
            $table->decimal('extras_price', 10, 2)->default(0);
            $table->decimal('date_start_price', 10, 2)->default(0);
            $table->decimal('date_stop_price', 10, 2)->default(0);
            $table->decimal('location_start_price', 10, 2)->default(0);
            $table->decimal('location_stop_price', 10, 2)->default(0);
            $table->string('accommodation_start')->nullable();
            $table->string('accommodation_stop')->nullable();
            $table->text('range_prices')->nullable();
            $table->integer('days');
            $table->decimal('amount', 10, 2);
            $table->decimal('advance', 10, 2)->default(0);
            $table->string('token');
            $table->string('language', 10);
            $table->timestamp('created')->nullable();
            $table->ipAddress('created_ip');
            $table->integer('status');
            $table->boolean('terms');
            $table->unsignedBigInteger('coupon_id')->nullable();
            $table->foreign('coupon_id')->references('id')->on('coupons')->onDelete('set null');
            $table->string('coupon_type')->nullable();
            $table->decimal('coupon_car_price', 10, 2)->default(0);
            $table->decimal('coupon_daily_price', 10, 2)->default(0);
            $table->decimal('coupon_discount', 10, 2)->default(0);
            $table->timestamp('coupon_expires')->nullable();
            $table->string('session_id')->nullable();
            $table->string('payment_method');
            $table->string('discount_code')->nullable();
            $table->decimal('discount_percent', 10, 2)->default(0);
            $table->decimal('amount_final', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
