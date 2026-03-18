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
        Schema::table('banners', function (Blueprint $table) {
            $table->string('subtitle_en')->nullable()->after('summary_en');
            $table->string('subtitle_el')->nullable()->after('subtitle_en');
            $table->string('subtitle_it')->nullable()->after('summary_it');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table) {
             $table->dropColumn(['subtitle_en', 'subtitle_el', 'subtitle_it']);
        });
    }
};
