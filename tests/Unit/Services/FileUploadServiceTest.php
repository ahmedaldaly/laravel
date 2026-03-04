<?php

namespace Tests\Unit\Services;

use App\Services\FileUploadService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileUploadServiceTest extends TestCase
{
    protected $fileUploadService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->fileUploadService = new FileUploadService();
        Storage::fake('public');
    }

    public function test_can_validate_file_correctly()
    {
        // Test valid file
        $validFile = UploadedFile::fake()->image('test.jpg', 100, 100)->size(500);
        $validation = $this->fileUploadService->validateFile($validFile, ['jpeg', 'jpg'], 1024);
        
        $this->assertTrue($validation['valid']);
        $this->assertEmpty($validation['errors']);
    }

    public function test_rejects_invalid_file_type()
    {
        // Test invalid file type
        $invalidFile = UploadedFile::fake()->create('test.txt', 100);
        $validation = $this->fileUploadService->validateFile($invalidFile, ['jpeg', 'jpg'], 1024);
        
        $this->assertFalse($validation['valid']);
        $this->assertNotEmpty($validation['errors']);
    }

    public function test_rejects_oversized_file()
    {
        // Test oversized file
        $oversizedFile = UploadedFile::fake()->image('test.jpg', 100, 100)->size(2048);
        $validation = $this->fileUploadService->validateFile($oversizedFile, ['jpeg', 'jpg'], 1024);
        
        $this->assertFalse($validation['valid']);
        $this->assertNotEmpty($validation['errors']);
    }

    public function test_can_upload_image()
    {
        $file = UploadedFile::fake()->image('test.jpg', 100, 100)->size(500);
        
        $result = $this->fileUploadService->uploadImage($file, 'test-directory');

        $this->assertNotNull($result);
        $this->assertStringContainsString('test-directory', $result);
        Storage::disk('public')->assertExists($result);
    }

    public function test_can_get_file_url()
    {
        $filePath = 'test/image.jpg';
        $url = $this->fileUploadService->getFileUrl($filePath);

        $this->assertNotNull($url);
        $this->assertStringContainsString($filePath, $url);
    }

    public function test_returns_null_for_empty_file_path()
    {
        $url = $this->fileUploadService->getFileUrl(null);
        $this->assertNull($url);
        
        $url = $this->fileUploadService->getFileUrl('');
        $this->assertNull($url);
    }
}