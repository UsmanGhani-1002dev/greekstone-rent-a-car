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
            Schema::create('cars_seasons', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('car_id');
                $table->unsignedBigInteger('season_id');
                $table->integer('days')->nullable();
                $table->decimal('price', 8, 2)->nullable();
                $table->timestamps();

                // Foreign Keys
                $table->foreign('car_id')->references('id')->on('cars')->onDelete('cascade');
                $table->foreign('season_id')->references('id')->on('seasons')->onDelete('cascade');
            });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars_seasons');
    }
};
