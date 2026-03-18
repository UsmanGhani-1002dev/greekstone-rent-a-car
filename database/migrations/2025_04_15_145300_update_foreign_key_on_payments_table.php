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
        Schema::table('payments', function (Blueprint $table) {
            // Drop the old foreign key constraint
            $table->dropForeign(['booking_id']);
    
            // Add the new foreign key constraint with 'cascade' on delete
            $table->foreign('booking_id')
                  ->references('id')
                  ->on('bookings')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('payments', function (Blueprint $table) {
            // Drop the foreign key if rolling back
            $table->dropForeign(['booking_id']);
    
            // Optionally, revert to the previous behavior
            $table->foreign('booking_id')
                  ->references('id')
                  ->on('bookings')
                  ->onDelete('set null');
        });
    }
};
