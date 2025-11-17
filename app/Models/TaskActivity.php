<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id',
        'user_id',
        'activity_type',
        'description',
        'changes',
    ];

    protected function casts(): array
    {
        return [
            'changes' => 'array',
        ];
    }

    /**
     * Get the task that owns the activity.
     */
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * Get the user that performed the activity.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the icon for the activity type.
     */
    public function getIconAttribute()
    {
        return match($this->activity_type) {
            'created' => 'fa-plus-circle',
            'updated' => 'fa-edit',
            'commented' => 'fa-comment',
            'attachment_added' => 'fa-paperclip',
            'timecard_added' => 'fa-clock',
            'status_changed' => 'fa-exchange-alt',
            'assigned' => 'fa-user',
            default => 'fa-info-circle',
        };
    }

    /**
     * Get the color for the activity type.
     */
    public function getColorAttribute()
    {
        return match($this->activity_type) {
            'created' => 'text-green-600',
            'updated' => 'text-blue-600',
            'commented' => 'text-purple-600',
            'attachment_added' => 'text-yellow-600',
            'timecard_added' => 'text-indigo-600',
            'status_changed' => 'text-orange-600',
            'assigned' => 'text-pink-600',
            default => 'text-gray-600',
        };
    }
}
