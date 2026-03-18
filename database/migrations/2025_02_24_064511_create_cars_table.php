<?php

use App\Models\CarCategory;
use App\Models\Features;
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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('title_el'); 
            $table->string('title'); 
            $table->string('summary_el')->nullable();
            $table->string('summary_en')->nullable();
            $table->string('text_el')->nullable();
            $table->string('text_en')->nullable();
            $table->string('title_it')->nullable();
            $table->string('summary_it')->nullable();
            $table->string('text_it')->nullable();
            $table->foreignIdFor(CarCategory::class, 'car_category_id')->nullable()->constrained()->onDelete('set null');
            $table->integer('vacancy')->nullable(); 
            $table->integer('persons')->nullable(); 
            $table->string('motor')->nullable(); 
            $table->integer('doors');
            $table->integer('positions'); 
            $table->string('air_conditioning'); 
            $table->string('type');     
            $table->string('pictures')->nullable(); 
            $table->boolean('offering')->default(false); 
            $table->boolean('hot_deal')->default(false); 
            $table->string('situation'); 
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
