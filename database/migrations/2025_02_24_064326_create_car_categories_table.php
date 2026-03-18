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
        Schema::create('car_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Name of the car category
            $table->decimal('credit_card_discount', 5, 2)->nullable(); // Credit Card % Discount
            $table->decimal('cash_discount', 5, 2)->nullable(); // Discount % Cash
            $table->date('stop_sales_from')->nullable(); // Stop Sales From Date
            $table->date('stop_sales_up_to')->nullable(); // Stop Sales Up To Date
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_categories');
    }
};
