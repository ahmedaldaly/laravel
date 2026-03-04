<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    /**
     * Upload and process an image file.
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param array $options
     * @return string|null
     */
    public function uploadImage(UploadedFile $file, string $directory, array $options = []): ?string
    {
        try {
            // Default options
            $defaultOptions = [
                'max_size' => 2048, // KB
                'allowed_types' => ['jpeg', 'png', 'jpg', 'gif', 'webp'],
            ];

            $options = array_merge($defaultOptions, $options);

            // Validate file
            $validation = $this->validateFile($file, $options['allowed_types'], $options['max_size']);
            if (!$validation['valid']) {
                throw new \Exception(implode(', ', $validation['errors']));
            }

            // Generate unique filename
            $filename = $this->generateUniqueFilename($file);
            $path = $directory . '/' . $filename;

            // Store the file
            $storedPath = $file->storeAs($directory, $filename, 'public');

            return $storedPath;

        } catch (\Exception $e) {
            \Log::error('File upload failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Upload and process a generic file.
     *
     * @param UploadedFile $file
     * @param string $directory
     * @param array $options
     * @return string|null
     */
    public function uploadFile(UploadedFile $file, string $directory, array $options = []): ?string
    {
        try {
            // Default options
            $defaultOptions = [
                'max_size' => 5120, // KB
                'allowed_types' => ['pdf', 'doc', 'docx', 'zip'],
            ];

            $options = array_merge($defaultOptions, $options);

            // Validate file (isImage = false)
            $validation = $this->validateFile($file, $options['allowed_types'], $options['max_size'], false);
            if (!$validation['valid']) {
                throw new \Exception(implode(', ', $validation['errors']));
            }

            // Generate unique filename
            $filename = $this->generateUniqueFilename($file);
            $path = $directory . '/' . $filename;

            // Store the file
            $storedPath = $file->storeAs($directory, $filename, 'public');

            return $storedPath;

        } catch (\Exception $e) {
            \Log::error('File upload failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Delete an uploaded file and its thumbnail.
     *
     * @param string|null $filePath
     * @return bool
     */
    public function deleteFile(?string $filePath): bool
    {
        if (!$filePath) {
            return true;
        }

        try {
            // Delete main file
            if (Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }

            // Delete thumbnail if exists
            $thumbnailPath = $this->getThumbnailPath($filePath);
            if (Storage::disk('public')->exists($thumbnailPath)) {
                Storage::disk('public')->delete($thumbnailPath);
            }

            return true;

        } catch (\Exception $e) {
            \Log::error('File deletion failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate a unique filename.
     *
     * @param UploadedFile $file
     * @return string
     */
    private function generateUniqueFilename(UploadedFile $file): string
    {
        $name = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $name = Str::slug($name);
        $extension = $file->getClientOriginalExtension();
        $timestamp = now()->format('Y-m-d-H-i-s');
        $random = Str::random(8);

        return "{$name}-{$timestamp}-{$random}.{$extension}";
    }

    /**
     * Get thumbnail path for a given file path.
     *
     * @param string $filePath
     * @return string
     */
    private function getThumbnailPath(string $filePath): string
    {
        $pathInfo = pathinfo($filePath);
        return $pathInfo['dirname'] . '/thumbnails/' . $pathInfo['basename'];
    }

    /**
     * Get file URL for public access.
     *
     * @param string|null $filePath
     * @return string|null
     */
    public function getFileUrl(?string $filePath): ?string
    {
        if (!$filePath) {
            return null;
        }

        return Storage::disk('public')->url($filePath);
    }

    /**
     * Get thumbnail URL for public access.
     *
     * @param string|null $filePath
     * @return string|null
     */
    public function getThumbnailUrl(?string $filePath): ?string
    {
        // For now, return the original file URL since we don't have thumbnail generation
        return $this->getFileUrl($filePath);
    }

    /**
     * Validate file type and size.
     *
     * @param UploadedFile $file
     * @param array $allowedTypes
     * @param int $maxSize (in KB)
     * @param bool $isImage
     * @return array
     */
    public function validateFile(UploadedFile $file, array $allowedTypes = ['jpeg', 'png', 'jpg', 'gif', 'webp'], int $maxSize = 2048, bool $isImage = true): array
    {
        $errors = [];

        // Check file type
        if (!in_array(strtolower($file->getClientOriginalExtension()), $allowedTypes)) {
            $errors[] = 'نوع الملف غير مدعوم. الأنواع المسموحة: ' . implode(', ', $allowedTypes);
        }

        // Check file size
        if ($file->getSize() > ($maxSize * 1024)) {
            $errors[] = "حجم الملف كبير جداً. الحد الأقصى المسموح: {$maxSize} كيلوبايت";
        }

        // Check if file is actually an image
        if ($isImage) {
            $imageInfo = @getimagesize($file->getPathname());
            if ($imageInfo === false) {
                $errors[] = 'الملف المرفوع ليس صورة صحيحة';
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }
}