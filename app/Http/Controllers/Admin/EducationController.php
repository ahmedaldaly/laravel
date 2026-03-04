<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use App\Http\Requests\StoreEducationRequest;
use App\Http\Requests\UpdateEducationRequest;
use App\Services\FileUploadService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
class EducationController extends Controller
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
        $educations = Education::orderBy('sort_order', 'asc')
            ->orderBy('start_date', 'desc')
            ->paginate(10);
        $totalEducation = Education::count();
        $totalDegrees = Education::where('degree_type', 'degree')->count();
        $totalCourses = Education::where('degree_type', 'course')->count();
        $totalCertifications = Education::where('degree_type', 'certification')->count();

        return view('admin.education.index', compact(
            'educations',
            'totalEducation',
            'totalDegrees',
            'totalCourses',
            'totalCertifications'
        ));
    }

    public function create()
    {
        $positionsCount = Education::count() + 1;
        return view('admin.education.create', compact('positionsCount'));
    }

    public function store(StoreEducationRequest $request)
    {
        try {
            $data = $request->validated();

            // Handle institution logo upload
            if ($request->hasFile('institution_logo')) {
                $logoPath = $this->fileUploadService->uploadImage(
                    $request->file('institution_logo'),
                    'education/logos',
                    ['max_size' => 1024, 'allowed_types' => ['jpeg', 'png', 'jpg', 'gif', 'webp']]
                );
                
                if ($logoPath) {
                    $data['institution_logo'] = $logoPath;
                } else {
                    $this->notificationService->error('فشل في رفع شعار المؤسسة');
                    return redirect()->back()->withInput();
                }
            }
            if ($request->hasFile('certificate_image')) {
                $certPath = $this->fileUploadService->uploadImage(
                    $request->file('certificate_image'),
                    'education/certificates',
                    ['max_size' => 2048, 'allowed_types' => ['jpeg', 'png', 'jpg', 'gif', 'webp']]
                );
                
                if ($certPath) {
                    $data['certificate_image'] = $certPath;
                } else {
                    $this->notificationService->error('فشل في رفع صورة الشهادة');
                    return redirect()->back()->withInput();
                }
            }

            DB::transaction(function () use (&$data) {
                $count = Education::count();
                $desiredPosition = isset($data['position']) ? (int)$data['position'] : ($count + 1);
                $desiredPosition = max(1, min($desiredPosition, $count + 1));

                Education::where('sort_order', '>=', $desiredPosition)->increment('sort_order');
                $data['sort_order'] = $desiredPosition;
                unset($data['position']);

                Education::create($data);
            });

            $this->notificationService->success('تم إضافة التعليم بنجاح');
            return redirect()->route('admin.education.index');

        } catch (\Exception $e) {
            $this->notificationService->error('حدث خطأ أثناء إضافة التعليم: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function show(Education $education)
    {
        return view('admin.education.show', compact('education'));
    }

    public function edit(Education $education)
    {
        $positionsCount = Education::count();
        return view('admin.education.edit', compact('education', 'positionsCount'));
    }

    public function update(UpdateEducationRequest $request, Education $education)
    {
        try {
            $data = $request->validated();

            // Handle institution logo upload
            if ($request->hasFile('institution_logo')) {
                // Delete old logo if exists
                if ($education->institution_logo) {
                    $this->fileUploadService->deleteFile($education->institution_logo);
                }

                $logoPath = $this->fileUploadService->uploadImage(
                    $request->file('institution_logo'),
                    'education/logos',
                    ['max_size' => 1024, 'allowed_types' => ['jpeg', 'png', 'jpg', 'gif', 'webp']]
                );
                
                if ($logoPath) {
                    $data['institution_logo'] = $logoPath;
                } else {
                    $this->notificationService->error('فشل في رفع شعار المؤسسة');
                    return redirect()->back()->withInput();
                }
            }
            if ($request->hasFile('certificate_image')) {
                if ($education->certificate_image) {
                    $this->fileUploadService->deleteFile($education->certificate_image);
                }

                $certPath = $this->fileUploadService->uploadImage(
                    $request->file('certificate_image'),
                    'education/certificates',
                    ['max_size' => 2048, 'allowed_types' => ['jpeg', 'png', 'jpg', 'gif', 'webp']]
                );
                
                if ($certPath) {
                    $data['certificate_image'] = $certPath;
                } else {
                    $this->notificationService->error('فشل في رفع صورة الشهادة');
                    return redirect()->back()->withInput();
                }
            }

            $currentPosition = $education->sort_order ?? 1;
            $total = Education::count();
            $newPosition = isset($data['position']) ? (int)$data['position'] : $currentPosition;
            $newPosition = max(1, min($newPosition, $total));

            DB::transaction(function () use ($education, &$data, $currentPosition, $newPosition) {
                if ($newPosition < $currentPosition) {
                    Education::whereBetween('sort_order', [$newPosition, $currentPosition - 1])
                        ->increment('sort_order');
                } elseif ($newPosition > $currentPosition) {
                    Education::whereBetween('sort_order', [$currentPosition + 1, $newPosition])
                        ->decrement('sort_order');
                }

                $data['sort_order'] = $newPosition;
                unset($data['position']);

                $education->update($data);
            });

            $this->notificationService->success('تم تحديث التعليم بنجاح');
            return redirect()->route('admin.education.index');

        } catch (\Exception $e) {
            $this->notificationService->error('حدث خطأ أثناء تحديث التعليم: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function destroy(Education $education)
    {
        try {
            // Delete associated logo
            if ($education->institution_logo) {
                $this->fileUploadService->deleteFile($education->institution_logo);
            }
            if ($education->certificate_image) {
                $this->fileUploadService->deleteFile($education->certificate_image);
            }

            $education->delete();

            $this->notificationService->success('تم حذف التعليم بنجاح');
            return redirect()->route('admin.education.index');

        } catch (\Exception $e) {
            $this->notificationService->error('حدث خطأ أثناء حذف التعليم: ' . $e->getMessage());
            return redirect()->back();
        }
    }
}
