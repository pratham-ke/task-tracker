<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * This migration removes unused columns from the tasks table.
     * Safe to run - only removes columns if they exist.
     */
    public function up(): void
    {
        // Check if start_date column exists and remove it
        if (Schema::hasColumn('tasks', 'start_date')) {
            Schema::table('tasks', function (Blueprint $table) {
                $table->dropColumn('start_date');
            });
        }
        
        // Note: We keep the 'order' column in database for potential future use
        // but removed it from fillable array in the model
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restore start_date column if needed
        if (!Schema::hasColumn('tasks', 'start_date')) {
            Schema::table('tasks', function (Blueprint $table) {
                $table->date('start_date')->nullable()->after('due_date');
            });
        }
    }
};
