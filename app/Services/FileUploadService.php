<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    /**
     * Allowed file types for upload.
     */
    private const ALLOWED_MIME_TYPES = [
        // Documents
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-powerpoint',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'text/plain',
        'text/csv',
        // Images
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp',
        'image/svg+xml',
        // Archives
        'application/zip',
        'application/x-rar-compressed',
        'application/x-7z-compressed',
        // Other
        'application/json',
        'application/xml',
        'text/xml',
    ];

    /**
     * Maximum file size in kilobytes (200MB).
     */
    private const MAX_FILE_SIZE = 204800; // 200MB in KB

    /**
     * Upload a file and return file information.
     *
     * @param UploadedFile $file
     * @param string $directory
     * @return array
     * @throws \Exception
     */
    public function upload(UploadedFile $file, string $directory = 'task-attachments'): array
    {
        // Validate file
        $this->validateFile($file);

        // Generate unique filename
        $filename = $this->generateUniqueFilename($file);

        // Store file
        $path = $file->storeAs($directory, $filename, 'local');

        if (!$path) {
            throw new \Exception('Failed to store file');
        }

        return [
            'filename' => $filename,
            'original_filename' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
        ];
    }

    /**
     * Delete a file from storage.
     *
     * @param string $path
     * @return bool
     */
    public function delete(string $path): bool
    {
        if (Storage::disk('local')->exists($path)) {
            return Storage::disk('local')->delete($path);
        }

        return false;
    }

    /**
     * Check if file exists.
     *
     * @param string $path
     * @return bool
     */
    public function exists(string $path): bool
    {
        return Storage::disk('local')->exists($path);
    }

    /**
     * Get file download response.
     *
     * @param string $path
     * @param string $filename
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function download(string $path, string $filename)
    {
        if (!$this->exists($path)) {
            abort(404, 'File not found');
        }

        return Storage::disk('local')->download($path, $filename);
    }

    /**
     * Validate uploaded file.
     *
     * @param UploadedFile $file
     * @throws \Exception
     */
    private function validateFile(UploadedFile $file): void
    {
        // Check file size
        if ($file->getSize() > (self::MAX_FILE_SIZE * 1024)) {
            throw new \Exception('File size exceeds maximum allowed size of 200MB');
        }

        // Check mime type
        if (!in_array($file->getClientMimeType(), self::ALLOWED_MIME_TYPES)) {
            throw new \Exception('File type not allowed. Please upload a valid document, image, or archive file.');
        }

        // Check if file is valid
        if (!$file->isValid()) {
            throw new \Exception('Invalid file upload');
        }
    }

    /**
     * Generate unique filename.
     *
     * @param UploadedFile $file
     * @return string
     */
    private function generateUniqueFilename(UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension();
        $timestamp = now()->format('YmdHis');
        $random = Str::random(8);
        
        return "{$timestamp}_{$random}.{$extension}";
    }

    /**
     * Format file size to human-readable format.
     *
     * @param int $bytes
     * @return string
     */
    public static function formatFileSize(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, 2) . ' ' . $units[$pow];
    }

    /**
     * Get allowed file extensions.
     *
     * @return array
     */
    public static function getAllowedExtensions(): array
    {
        return [
            'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx',
            'txt', 'csv', 'jpg', 'jpeg', 'png', 'gif', 'webp',
            'svg', 'zip', 'rar', '7z', 'json', 'xml'
        ];
    }
}
