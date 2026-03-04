<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Services\FileUploadService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
class ProjectController extends Controller
{
    protected $fileUploadService;
    protected $notificationService;

    public function __construct(FileUploadService $fileUploadService, NotificationService $notificationService)
    {
        $this->fileUploadService = $fileUploadService;
        $this->notificationService = $notificationService;
    }
    public function index()
    {
        $projects = Project::orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        $stats = [
            'total' => Project::count(),
            'completed' => Project::where('status', 'completed')->count(),
            'in_progress' => Project::where('status', 'in_progress')->count(),
            'published' => Project::where('is_published', true)->count(),
        ];
        return view('admin.projects.index', compact('projects', 'stats'));
    }

    public function create()
    {
        $positionsCount = Project::count() + 1;
        return view('admin.projects.create', compact('positionsCount'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request)
    {
        try {
            $data = $request->validated();
            $data['user_id'] = auth()->id();

            // Encode translatable fields to JSON (if not already handled by cast/request)
            // But since we are using array inputs like title[ar], $data['title'] is already an array.
            // Eloquent casts will handle the JSON serialization.

            // Handle image upload (Main Image)
            if ($request->hasFile('image')) {
                $imagePath = $this->fileUploadService->uploadImage(
                    $request->file('image'),
                    'projects',
                    ['max_size' => 2048, 'allowed_types' => ['jpeg', 'png', 'jpg', 'gif', 'webp']]
                );
                
                if ($imagePath) {
                    $data['image'] = $imagePath;
                } else {
                    $this->notificationService->error('فشل في رفع الصورة الرئيسية');
                    return redirect()->back()->withInput();
                }
            }

            // Handle Gallery Upload (Multiple Images)
            if ($request->hasFile('gallery')) {
                $galleryPaths = [];
                foreach ($request->file('gallery') as $file) {
                    $path = $this->fileUploadService->uploadImage(
                        $file,
                        'projects/gallery',
                        ['max_size' => 2048, 'allowed_types' => ['jpeg', 'png', 'jpg', 'gif', 'webp']]
                    );
                    if ($path) {
                        $galleryPaths[] = $path;
                    }
                }
                $data['gallery'] = $galleryPaths;
            }

            // Generate slug from English title if available, otherwise Arabic
            $titleForSlug = $data['title']['en'] ?? $data['title']['ar'] ?? 'project';
            $data['slug'] = Str::slug($titleForSlug);
            
            // Ensure unique slug
            $originalSlug = $data['slug'];
            $count = 1;
            while (Project::where('slug', $data['slug'])->exists()) {
                $data['slug'] = $originalSlug . '-' . $count++;
            }

            DB::transaction(function () use (&$data) {
                $count = Project::count();
                $desiredPosition = isset($data['position']) ? (int)$data['position'] : ($count + 1);
                $desiredPosition = max(1, min($desiredPosition, $count + 1));

                Project::where('sort_order', '>=', $desiredPosition)->increment('sort_order');
                $data['sort_order'] = $desiredPosition;
                unset($data['position']);

                Project::create($data);
            });

            $this->notificationService->success('تم إنشاء المشروع بنجاح');
            return redirect()->route('admin.projects.index');

        } catch (\Exception $e) {
            $this->notificationService->error('حدث خطأ أثناء إنشاء المشروع: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function show(Project $project)
    {
        return view('admin.projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $positionsCount = Project::count();
        return view('admin.projects.edit', compact('project', 'positionsCount'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project)
    {
        try {
            $data = $request->validated();

            // Handle image upload (Main Image)
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($project->image) {
                    $this->fileUploadService->deleteFile($project->image);
                }

                $imagePath = $this->fileUploadService->uploadImage(
                    $request->file('image'),
                    'projects',
                    ['max_size' => 2048, 'allowed_types' => ['jpeg', 'png', 'jpg', 'gif', 'webp']]
                );
                
                if ($imagePath) {
                    $data['image'] = $imagePath;
                } else {
                    $this->notificationService->error('فشل في رفع الصورة الرئيسية');
                    return redirect()->back()->withInput();
                }
            }

            // Handle Gallery Upload (Append new images to existing ones)
            if ($request->hasFile('gallery')) {
                $currentGallery = $project->gallery ?? [];
                // Ensure currentGallery is an array
                if (is_string($currentGallery)) {
                    $currentGallery = json_decode($currentGallery, true) ?? [];
                }
                
                foreach ($request->file('gallery') as $file) {
                    $path = $this->fileUploadService->uploadImage(
                        $file,
                        'projects/gallery',
                        ['max_size' => 2048, 'allowed_types' => ['jpeg', 'png', 'jpg', 'gif', 'webp']]
                    );
                    if ($path) {
                        $currentGallery[] = $path;
                    }
                }
                $data['gallery'] = $currentGallery;
            }

            // Update slug if title changed (check both AR and EN)
            $newTitleEn = $data['title']['en'] ?? '';
            $oldTitleEn = $project->getTranslations('title')['en'] ?? '';
            
            if ($newTitleEn && $newTitleEn !== $oldTitleEn) {
                $data['slug'] = Str::slug($newTitleEn);
                
                // Ensure unique slug
                $originalSlug = $data['slug'];
                $count = 1;
                while (Project::where('slug', $data['slug'])->where('id', '!=', $project->id)->exists()) {
                    $data['slug'] = $originalSlug . '-' . $count++;
                }
            } elseif (!isset($data['slug']) && isset($data['title']['ar'])) {
                 // Fallback if no English title, but title changed
                 // Ideally slug shouldn't change often, but let's keep it simple.
            }

            $currentPosition = $project->sort_order ?? 1;
            $total = Project::count();
            $newPosition = isset($data['position']) ? (int)$data['position'] : $currentPosition;
            $newPosition = max(1, min($newPosition, $total));

            DB::transaction(function () use ($project, &$data, $currentPosition, $newPosition) {
                if ($newPosition < $currentPosition) {
                    Project::whereBetween('sort_order', [$newPosition, $currentPosition - 1])
                        ->increment('sort_order');
                } elseif ($newPosition > $currentPosition) {
                    Project::whereBetween('sort_order', [$currentPosition + 1, $newPosition])
                        ->decrement('sort_order');
                }

                $data['sort_order'] = $newPosition;
                unset($data['position']);

                $project->update($data);
            });

            $this->notificationService->success('تم تحديث المشروع بنجاح');
            return redirect()->route('admin.projects.index');

        } catch (\Exception $e) {
            $this->notificationService->error('حدث خطأ أثناء تحديث المشروع: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function destroy(Project $project)
    {
        try {
            // Delete associated image
            if ($project->image) {
                $this->fileUploadService->deleteFile($project->image);
            }

            $project->delete();

            $this->notificationService->success('تم حذف المشروع بنجاح');
            return redirect()->route('admin.projects.index');

        } catch (\Exception $e) {
            $this->notificationService->error('حدث خطأ أثناء حذف المشروع: ' . $e->getMessage());
            return redirect()->back();
        }
    }
}
