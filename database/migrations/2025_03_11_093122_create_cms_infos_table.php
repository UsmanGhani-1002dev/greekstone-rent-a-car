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
        Schema::create('cms_infos', function (Blueprint $table) {
            $table->id();
            $table->string('key');
            $table->string('title_el');
            $table->string('title_en')->nullable();
            $table->string('subtitle_el')->nullable();
            $table->string('subtitle_en')->nullable();
            $table->text('text_el')->nullable();
            $table->text('text_en')->nullable();
            $table->string('title_it')->nullable();
            $table->string('subtitle_it')->nullable();
            $table->text('text_it')->nullable();
            $table->string('icon')->nullable();       
            $table->string('background')->nullable();  
            $table->string('picture')->nullable();  
            $table->text('meta')->nullable();
            $table->integer('position')->nullable();
            $table->enum('status', ['inactive', 'not_visible', 'active', 'active_menu'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cms_infos');
    }
};
