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
        Schema::create('permission_audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Who was affected
            $table->foreignId('changed_by')->constrained('users')->onDelete('cascade'); // Who made the change
            $table->string('action'); // 'role_assigned', 'role_removed', 'permission_granted', 'permission_revoked', 'user_created', 'user_updated', 'user_deleted'
            $table->string('role_or_permission')->nullable(); // Name of role/permission
            $table->text('description')->nullable(); // Human-readable description
            $table->timestamps();
            
            $table->index(['user_id', 'created_at']);
            $table->index('changed_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permission_audits');
    }
};
