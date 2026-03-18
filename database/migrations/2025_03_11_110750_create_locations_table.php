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
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            $table->string('title_el');
            $table->string('title_en');
            $table->string('summary_el')->nullable();
            $table->string('summary_en')->nullable();
            $table->string('title_it')->nullable();
            $table->string('summary_it')->nullable();
            $table->decimal('price', 10, 2)->default(0.00);
            $table->boolean('hide_accommodation')->default(false);
            $table->boolean('is_airport')->default(false);
            $table->tinyInteger('status')->default(0);
            $table->integer('position')->nullable();
            $table->timestamp('created')->useCurrent();
            $table->timestamp('modified')->nullable()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
