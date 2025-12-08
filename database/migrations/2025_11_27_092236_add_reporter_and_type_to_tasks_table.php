<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, add new columns if they don't exist
        Schema::table('tasks', function (Blueprint $table) {
            if (!Schema::hasColumn('tasks', 'reporter_id')) {
                $table->foreignId('reporter_id')->nullable()->after('created_by')->constrained('users')->onDelete('set null');
            }
            if (!Schema::hasColumn('tasks', 'type')) {
                $table->enum('type', ['task', 'bug', 'user_story'])->default('task')->after('title');
            }
        });

        // Change enum columns to varchar temporarily
        DB::statement("ALTER TABLE tasks MODIFY COLUMN status VARCHAR(50)");
        DB::statement("ALTER TABLE tasks MODIFY COLUMN priority VARCHAR(50)");

        // Update existing data to match new enum values
        DB::statement("UPDATE tasks SET status = 'to_do' WHERE status = 'backlog'");
        DB::statement("UPDATE tasks SET status = 'qa_review' WHERE status = 'review'");
        DB::statement("UPDATE tasks SET priority = 'minor' WHERE priority = 'low'");
        DB::statement("UPDATE tasks SET priority = 'major' WHERE priority = 'medium'");

        // Now modify to new enum columns
        DB::statement("ALTER TABLE tasks MODIFY COLUMN priority ENUM('blocker', 'critical', 'major', 'minor', 'trivial') DEFAULT 'major'");
        DB::statement("ALTER TABLE tasks MODIFY COLUMN status ENUM('to_do', 'in_progress', 'qa_review', 'pass', 'client_review', 'on_hold', 'on_staging', 'ready_for_live', 'on_live', 'done', 'cancelled', 'discussion', 'deferred') DEFAULT 'to_do'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Change enum columns to varchar temporarily
        DB::statement("ALTER TABLE tasks MODIFY COLUMN status VARCHAR(50)");
        DB::statement("ALTER TABLE tasks MODIFY COLUMN priority VARCHAR(50)");

        // Revert data changes
        DB::statement("UPDATE tasks SET status = 'backlog' WHERE status = 'to_do'");
        DB::statement("UPDATE tasks SET status = 'review' WHERE status = 'qa_review'");
        DB::statement("UPDATE tasks SET priority = 'low' WHERE priority = 'minor'");
        DB::statement("UPDATE tasks SET priority = 'medium' WHERE priority = 'major'");

        // Revert enum columns
        DB::statement("ALTER TABLE tasks MODIFY COLUMN priority ENUM('low', 'medium', 'major', 'critical') DEFAULT 'medium'");
        DB::statement("ALTER TABLE tasks MODIFY COLUMN status ENUM('backlog', 'in_progress', 'review', 'done') DEFAULT 'backlog'");

        // Drop new columns
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['reporter_id']);
            $table->dropColumn('reporter_id');
            $table->dropColumn('type');
        });
    }
};
