<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('holidays', function (Blueprint $table) {
            // Rename 'name' to 'title' if it exists
            if (Schema::hasColumn('holidays', 'name')) {
                $table->renameColumn('name', 'title');
            }
            
            // Drop columns we don't need
            if (Schema::hasColumn('holidays', 'type')) {
                $table->dropColumn('type');
            }
            if (Schema::hasColumn('holidays', 'is_recurring')) {
                $table->dropColumn('is_recurring');
            }
            
            // Add new columns
            if (!Schema::hasColumn('holidays', 'year')) {
                $table->integer('year')->after('description');
            }
            if (!Schema::hasColumn('holidays', 'created_by')) {
                $table->foreignId('created_by')->after('year')->constrained('users')->onDelete('cascade');
            }
        });
    }

    public function down(): void
    {
        Schema::table('holidays', function (Blueprint $table) {
            if (Schema::hasColumn('holidays', 'title')) {
                $table->renameColumn('title', 'name');
            }
            if (!Schema::hasColumn('holidays', 'type')) {
                $table->enum('type', ['public', 'company'])->default('company');
            }
            if (!Schema::hasColumn('holidays', 'is_recurring')) {
                $table->boolean('is_recurring')->default(false);
            }
            if (Schema::hasColumn('holidays', 'year')) {
                $table->dropColumn('year');
            }
            if (Schema::hasColumn('holidays', 'created_by')) {
                $table->dropForeign(['created_by']);
                $table->dropColumn('created_by');
            }
        });
    }
};
