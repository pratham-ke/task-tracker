<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskAttachment;
use App\Traits\LogsTaskActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TaskAttachmentController extends Controller
{
    use LogsTaskActivity;

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Store a new attachment for a task.
     */
    public function store(Request $request, Task $task)
    {
        // Check if user can view the task
        Gate::authorize('view', $task);

        // Validate the attachment
        $validated = $request->validate([
            'file' => 'required|file|max:204800', // 200MB max
        ]);

        $file = $request->file('file');
        
        // Generate unique filename
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        
        // Store file in storage/app/task-attachments
        $path = $file->storeAs('task-attachments', $filename);

        // Create attachment record
        $attachment = TaskAttachment::create([
            'task_id' => $task->id,
            'uploaded_by' => Auth::id(),
            'filename' => $filename,
            'original_filename' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
        ]);

        // Log activity
        $this->logTaskActivity(
            $task->id,
            'attachment_added',
            Auth::user()->name . ' uploaded ' . $file->getClientOriginalName()
        );

        return back()->with('success', 'File uploaded successfully.');
    }

    /**
     * Download an attachment. hsany  ahshadi jdhi
     */
    public function download(TaskAttachment $attachment)
    {
        // Check if user can view the task
        Gate::authorize('view', $attachment->task);

        // Check if file exists
        if (!Storage::exists($attachment->file_path)) {
            abort(404, 'File not found.');
        }

        return Storage::download($attachment->file_path, $attachment->original_filename);
    }

    /**
     * Delete an attachment.
     */
    public function destroy(Task $task, TaskAttachment $attachment)
    {
        // Only uploader or admin can delete
        if ($attachment->uploaded_by !== Auth::id() && !Auth::user()->hasRole('admin')) {
            abort(403, 'Unauthorized action.');
        }

        // Delete file from storage
        if (Storage::exists($attachment->file_path)) {
            Storage::delete($attachment->file_path);
        }

        // Log activity before deletion
        $this->logTaskActivity(
            $task->id,
            'attachment_deleted',
            Auth::user()->name . ' deleted ' . $attachment->original_filename
        );

        // Delete attachment record
        $attachment->delete();

        return back()->with('success', 'Attachment deleted successfully.');
    }
}
