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
        Schema::create('cms_uploads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('class');
            $table->integer('foreign_id')->nullable();
            $table->string('filename');
            $table->string('fullpath');
            $table->boolean('safe')->default(1);
            $table->string('mimetype');
            $table->integer('filesize');
            $table->integer('height')->nullable();
            $table->integer('width')->nullable();
            $table->integer('position')->default(0);
            $table->string('text_el')->nullable();
            $table->string('text_en')->nullable();
            $table->string('text_it')->nullable();
            $table->string('field')->nullable();
            $table->string('status')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cms_uploads');
    }
};
