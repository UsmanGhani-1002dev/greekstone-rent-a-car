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
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title_el');
            $table->string('title_en');
            $table->text('summary_el')->nullable();
            $table->text('summary_en')->nullable();
            $table->string('title_it')->nullable();
            $table->text('summary_it')->nullable();
            $table->string('pictures'); 
            $table->enum('status', ['active', 'inactive','not_visible'])->default('active');
            $table->mediumInteger('position')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
