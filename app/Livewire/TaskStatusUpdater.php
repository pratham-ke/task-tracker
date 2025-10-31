<?php

namespace App\Livewire;

use App\Models\Task;
use Livewire\Component;
use Illuminate\Support\Facades\Gate;

class TaskStatusUpdater extends Component
{
    public Task $task;
    public $status;

    public function mount(Task $task)
    {
        $this->task = $task;
        $this->status = $task->status;
    }

    public function updateStatus()
    {
        // Check authorization
        if (!Gate::allows('update', $this->task)) {
            $this->dispatch('error', 'You are not authorized to update this task.');
            return;
        }

        // Validate status
        $this->validate([
            'status' => 'required|in:backlog,in_progress,review,done'
        ]);

        // Update task status
        $this->task->update(['status' => $this->status]);

        // Dispatch success event
        $this->dispatch('success', 'Task status updated successfully!');
        
        // Refresh the task
        $this->task->refresh();
    }

    public function render()
    {
        return view('livewire.task-status-updater');
    }
}