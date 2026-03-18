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
        Schema::create('car_category_stop_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_category_id')->constrained()->onDelete('cascade');
            $table->date('stop_sales_from');
            $table->date('stop_sales_to');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_category_stop_sales');
    }
};
