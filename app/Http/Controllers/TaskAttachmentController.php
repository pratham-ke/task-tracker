<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskAttachment;
use App\Services\FileUploadService;
use App\Traits\LogsTaskActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class TaskAttachmentController extends Controller
{
    use LogsTaskActivity;

    public function __construct(
        private FileUploadService $fileUploadService
    ) {
        $this->middleware('auth');
    }

    /**
     * Store a new attachment for a task.
     */
    public function store(Request $request, Task $task)
    {
        Gate::authorize('view', $task);

        // Validate the attachment
        $request->validate([
            'file' => 'required|file|max:204800', // 200MB max
        ]);

        try {
            $file = $request->file('file');

            // Upload file using service
            $fileData = $this->fileUploadService->upload($file);

            // Create attachment record
            $attachment = TaskAttachment::create([
                'task_id' => $task->id,
                'uploaded_by' => Auth::id(),
                'filename' => $fileData['filename'],
                'original_filename' => $fileData['original_filename'],
                'file_path' => $fileData['file_path'],
                'file_type' => $fileData['file_type'],
                'file_size' => $fileData['file_size'],
            ]);

            // Log activity
            $this->logTaskActivity(
                $task->id,
                'attachment_added',
                Auth::user()->name . ' uploaded ' . $fileData['original_filename']
            );

            return redirect()->route('tasks.show', $task)
                ->with('success', 'File uploaded successfully.')
                ->withFragment('documents');

        } catch (\Exception $e) {
            Log::error('File upload failed', [
                'task_id' => $task->id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);

            return redirect()->route('tasks.show', $task)
                ->withErrors(['file' => $e->getMessage()])
                ->withFragment('documents');
        }
    }

    /**
     * Download an attachment.
     */
    public function download(TaskAttachment $attachment)
    {
        Gate::authorize('view', $attachment->task);

        try {
            return $this->fileUploadService->download(
                $attachment->file_path,
                $attachment->original_filename
            );
        } catch (\Exception $e) {
            Log::error('File download failed', [
                'attachment_id' => $attachment->id,
                'error' => $e->getMessage()
            ]);

            abort(404, 'File not found');
        }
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

        try {
            // Delete file from storage
            $this->fileUploadService->delete($attachment->file_path);

            // Log activity before deletion
            $this->logTaskActivity(
                $task->id,
                'attachment_deleted',
                Auth::user()->name . ' deleted ' . $attachment->original_filename
            );

            // Delete attachment record
            $attachment->delete();

            return redirect()->route('tasks.show', $task)
                ->with('success', 'Attachment deleted successfully.')
                ->withFragment('documents');

        } catch (\Exception $e) {
            Log::error('File deletion failed', [
                'attachment_id' => $attachment->id,
                'error' => $e->getMessage()
            ]);

            return redirect()->route('tasks.show', $task)
                ->withErrors(['file' => 'Failed to delete file'])
                ->withFragment('documents');
        }
    }
}
