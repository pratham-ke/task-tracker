<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id',
        'user_id',
        'start_time',
        'end_time',
        'duration',
        'description',
        'is_running',
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
            'is_running' => 'boolean',
        ];
    }

    /**
     * Get the task that owns the time log.
     */
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * Get the user that owns the time log.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get formatted duration.
     */
    public function getFormattedDurationAttribute()
    {
        $hours = floor($this->duration / 60);
        $minutes = $this->duration % 60;
        
        if ($hours > 0) {
            return $hours . 'h ' . ($minutes > 0 ? $minutes . 'm' : '');
        }
        
        return $minutes . 'm';
    }

    /**
     * Stop the running time log.
     */
    public function stop()
    {
        if ($this->is_running) {
            $this->end_time = now();
            $this->duration = $this->start_time->diffInMinutes($this->end_time);
            $this->is_running = false;
            $this->save();

            // Update task actual time
            $this->task->increment('actual_time', $this->duration);
        }
    }

    /**
     * Scope a query to only include running time logs.
     */
    public function scopeRunning($query)
    {
        return $query->where('is_running', true);
    }
}