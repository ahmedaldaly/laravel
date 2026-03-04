<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\FileUploadService;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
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
        $profile = Auth::user();
        return view('admin.profile.index', compact('profile'));
    }

    public function edit()
    {
        $profile = Auth::user();
        return view('admin.profile.edit', compact('profile'));
    }

    /**
     * Update the user's profile.
     */
    public function update(UpdateProfileRequest $request)
    {
        try {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $data = $request->validated();

            // Update name based on first_name and last_name (using English by default for main name)
            if (isset($data['first_name']) && isset($data['last_name'])) {
                $firstName = is_array($data['first_name']) ? ($data['first_name']['en'] ?? $data['first_name']['ar'] ?? '') : $data['first_name'];
                $lastName = is_array($data['last_name']) ? ($data['last_name']['en'] ?? $data['last_name']['ar'] ?? '') : $data['last_name'];
                $data['name'] = trim($firstName . ' ' . $lastName);
            }

            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                if ($user->avatar) {
                    $this->fileUploadService->deleteFile($user->avatar);
                }

                $avatarPath = $this->fileUploadService->uploadImage(
                    $request->file('avatar'),
                    'avatars',
                    ['max_size' => 2048, 'allowed_types' => ['jpeg', 'png', 'jpg', 'gif', 'webp']]
                );
                
                if ($avatarPath) {
                    $data['avatar'] = $avatarPath;
                } else {
                    $this->notificationService->error('فشل في رفع الصورة الشخصية');
                    return redirect()->back()->withInput();
                }
            }

            if ($request->hasFile('favicon')) {
                if ($user->favicon) {
                    $this->fileUploadService->deleteFile($user->favicon);
                }

                $faviconPath = $this->fileUploadService->uploadImage(
                    $request->file('favicon'),
                    'favicons',
                    ['max_size' => 1024, 'allowed_types' => ['jpeg', 'png', 'jpg', 'gif', 'webp', 'ico']]
                );

                if ($faviconPath) {
                    $data['favicon'] = $faviconPath;
                } else {
                    $this->notificationService->error('فشل في رفع أيقونة الموقع');
                    return redirect()->back()->withInput();
                }
            }

            // Handle CV upload
            if ($request->hasFile('cv')) {
                // Delete old CV if exists
                if ($user->cv) {
                    $this->fileUploadService->deleteFile($user->cv);
                }

                $cvPath = $this->fileUploadService->uploadFile(
                    $request->file('cv'),
                    'cvs',
                    ['max_size' => 5120, 'allowed_types' => ['pdf', 'doc', 'docx']]
                );
                
                if ($cvPath) {
                    $data['cv'] = $cvPath;
                } else {
                    $this->notificationService->error('فشل في رفع السيرة الذاتية');
                    return redirect()->back()->withInput();
                }
            }

            $user->update($data);

            $this->notificationService->success('تم تحديث الملف الشخصي بنجاح');
            return redirect()->route('admin.profile.index');

        } catch (\Exception $e) {
            $this->notificationService->error('حدث خطأ أثناء تحديث الملف الشخصي: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }
}
