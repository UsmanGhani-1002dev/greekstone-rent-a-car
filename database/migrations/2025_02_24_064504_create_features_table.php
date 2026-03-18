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
        Schema::create('features', function (Blueprint $table) {
            $table->id();
            $table->string('title_el');
            $table->text('summary_el')->nullable(); 
            $table->string('title_en'); 
            $table->text('summary_en')->nullable(); 
            $table->string('title_it')->nullable();
            $table->text('summary_it')->nullable();
            $table->decimal('price', 8, 2)->nullable(); 
            $table->boolean('charge_per_day')->default(false);
            $table->string('icon')->nullable(); 
            $table->enum('situation', ['active', 'inactive','not-visible'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('car_features');
    }
};
