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
        Schema::create('coupons_features', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('feature_id'); 
            $table->unsignedBigInteger('coupon_id');
            $table->decimal('price', 8, 2)->nullable();
            $table->boolean('charge_daily')->default(0);
            $table->timestamps();

            $table->foreign('feature_id')->references('id')->on('features')->onDelete('cascade');
            $table->foreign('coupon_id')->references('id')->on('coupons')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons_features');
    }
};
