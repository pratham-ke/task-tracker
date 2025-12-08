<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'type',
        'description',
        'priority',
        'status',
        'estimated_time',
        'actual_time',
        'progress_percentage',
        'due_date',
        'project_id',
        'assigned_to',
        'created_by',
        'reporter_id',
    ];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
        ];
    }

    /**
     * Get the project that owns the task.
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Get the user assigned to the task.
     */
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Get the user who created the task.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the reporter of the task.
     */
    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    /**
     * Get the comments for the task.
     */
    public function comments()
    {
        return $this->hasMany(TaskComment::class);
    }

    /**
     * Get the attachments for the task.
     */
    public function attachments()
    {
        return $this->hasMany(TaskAttachment::class);
    }

    /**
     * Get the time logs for the task.
     */
    public function timeLogs()
    {
        return $this->hasMany(TimeLog::class);
    }

    /**
     * Get the activities for the task.
     */
    public function activities()
    {
        return $this->hasMany(TaskActivity::class)->latest();
    }

    /**
     * Get the priority color.
     */
    public function getPriorityColorAttribute()
    {
        return match($this->priority) {
            'blocker' => 'bg-red-600 text-white',
            'critical' => 'bg-red-100 text-red-800',
            'major' => 'bg-orange-100 text-orange-800',
            'minor' => 'bg-yellow-100 text-yellow-800',
            'trivial' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Get the status color.
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'to_do' => 'bg-gray-100 text-gray-800',
            'in_progress' => 'bg-blue-100 text-blue-800',
            'qa_review' => 'bg-purple-100 text-purple-800',
            'pass' => 'bg-green-100 text-green-800',
            'client_review' => 'bg-indigo-100 text-indigo-800',
            'on_hold' => 'bg-yellow-100 text-yellow-800',
            'on_staging' => 'bg-cyan-100 text-cyan-800',
            'ready_for_live' => 'bg-teal-100 text-teal-800',
            'on_live' => 'bg-emerald-100 text-emerald-800',
            'done' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
            'discussion' => 'bg-orange-100 text-orange-800',
            'deferred' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Get formatted estimated time.
     */
    public function getFormattedEstimatedTimeAttribute()
    {
        if (!$this->estimated_time) {
            return 'Not set';
        }
        
        $hours = floor($this->estimated_time / 60);
        $minutes = $this->estimated_time % 60;
        
        if ($hours > 0) {
            return $hours . 'h ' . ($minutes > 0 ? $minutes . 'm' : '');
        }
        
        return $minutes . 'm';
    }

    /**
     * Get formatted actual time.
     */
    public function getFormattedActualTimeAttribute()
    {
        if (!$this->actual_time) {
            return '0m';
        }
        
        $hours = floor($this->actual_time / 60);
        $minutes = $this->actual_time % 60;
        
        if ($hours > 0) {
            return $hours . 'h ' . ($minutes > 0 ? $minutes . 'm' : '');
        }
        
        return $minutes . 'm';
    }

    /**
     * Scope a query to only include tasks with a specific status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include tasks with a specific priority.
     */
    public function scopeWithPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    /**
     * Scope a query to only include overdue tasks.
     */
    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())
                    ->whereNotIn('status', ['done']);
    }

    /**
     * Get comments count attribute.
     */
    public function getCommentsCountAttribute()
    {
        return $this->comments()->count();
    }
}