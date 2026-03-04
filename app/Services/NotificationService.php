<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Flash notification types
     */
    const SUCCESS = 'success';
    const ERROR = 'error';
    const WARNING = 'warning';
    const INFO = 'info';

    /**
     * Add a success notification.
     *
     * @param string $message
     * @param string|null $title
     * @return void
     */
    public function success(string $message, ?string $title = null): void
    {
        $this->addNotification(self::SUCCESS, $message, $title);
    }

    /**
     * Add an error notification.
     *
     * @param string $message
     * @param string|null $title
     * @return void
     */
    public function error(string $message, ?string $title = null): void
    {
        $this->addNotification(self::ERROR, $message, $title);
    }

    /**
     * Add a warning notification.
     *
     * @param string $message
     * @param string|null $title
     * @return void
     */
    public function warning(string $message, ?string $title = null): void
    {
        $this->addNotification(self::WARNING, $message, $title);
    }

    /**
     * Add an info notification.
     *
     * @param string $message
     * @param string|null $title
     * @return void
     */
    public function info(string $message, ?string $title = null): void
    {
        $this->addNotification(self::INFO, $message, $title);
    }

    /**
     * Add a notification to the session.
     *
     * @param string $type
     * @param string $message
     * @param string|null $title
     * @return void
     */
    private function addNotification(string $type, string $message, ?string $title = null): void
    {
        $notification = [
            'type' => $type,
            'message' => $message,
            'title' => $title,
            'timestamp' => now()->toISOString(),
        ];

        Session::flash('notification', $notification);
        
        // Also add to notifications array for multiple notifications
        $notifications = Session::get('notifications', []);
        $notifications[] = $notification;
        Session::flash('notifications', $notifications);
    }

    /**
     * Get all notifications from session.
     *
     * @return array
     */
    public function getNotifications(): array
    {
        return Session::get('notifications', []);
    }

    /**
     * Clear all notifications from session.
     *
     * @return void
     */
    public function clearNotifications(): void
    {
        Session::forget('notification');
        Session::forget('notifications');
    }

    /**
     * Log and notify about an operation result.
     *
     * @param bool $success
     * @param string $operation
     * @param string $entity
     * @param \Exception|null $exception
     * @return void
     */
    public function logAndNotify(bool $success, string $operation, string $entity, ?\Exception $exception = null): void
    {
        if ($success) {
            $message = $this->getSuccessMessage($operation, $entity);
            $this->success($message);
            Log::info("$operation $entity successfully");
        } else {
            $message = $this->getErrorMessage($operation, $entity);
            $this->error($message);
            
            if ($exception) {
                Log::error("Failed to $operation $entity: " . $exception->getMessage(), [
                    'exception' => $exception,
                    'operation' => $operation,
                    'entity' => $entity,
                ]);
            }
        }
    }

    /**
     * Get success message for operation.
     *
     * @param string $operation
     * @param string $entity
     * @return string
     */
    private function getSuccessMessage(string $operation, string $entity): string
    {
        $messages = [
            'create' => [
                'project' => 'تم إنشاء المشروع بنجاح',
                'skill' => 'تم إضافة المهارة بنجاح',
                'education' => 'تم إضافة السجل التعليمي بنجاح',
                'contact' => 'تم حفظ رسالة التواصل بنجاح',
                'profile' => 'تم إنشاء الملف الشخصي بنجاح',
            ],
            'update' => [
                'project' => 'تم تحديث المشروع بنجاح',
                'skill' => 'تم تحديث المهارة بنجاح',
                'education' => 'تم تحديث السجل التعليمي بنجاح',
                'contact' => 'تم تحديث رسالة التواصل بنجاح',
                'profile' => 'تم تحديث الملف الشخصي بنجاح',
            ],
            'delete' => [
                'project' => 'تم حذف المشروع بنجاح',
                'skill' => 'تم حذف المهارة بنجاح',
                'education' => 'تم حذف السجل التعليمي بنجاح',
                'contact' => 'تم حذف رسالة التواصل بنجاح',
                'profile' => 'تم حذف الملف الشخصي بنجاح',
            ],
            'reply' => [
                'contact' => 'تم إرسال الرد بنجاح',
            ],
            'upload' => [
                'file' => 'تم رفع الملف بنجاح',
                'image' => 'تم رفع الصورة بنجاح',
            ],
        ];

        return $messages[$operation][$entity] ?? "تم تنفيذ العملية بنجاح";
    }

    /**
     * Get error message for operation.
     *
     * @param string $operation
     * @param string $entity
     * @return string
     */
    private function getErrorMessage(string $operation, string $entity): string
    {
        $messages = [
            'create' => [
                'project' => 'فشل في إنشاء المشروع',
                'skill' => 'فشل في إضافة المهارة',
                'education' => 'فشل في إضافة السجل التعليمي',
                'contact' => 'فشل في حفظ رسالة التواصل',
                'profile' => 'فشل في إنشاء الملف الشخصي',
            ],
            'update' => [
                'project' => 'فشل في تحديث المشروع',
                'skill' => 'فشل في تحديث المهارة',
                'education' => 'فشل في تحديث السجل التعليمي',
                'contact' => 'فشل في تحديث رسالة التواصل',
                'profile' => 'فشل في تحديث الملف الشخصي',
            ],
            'delete' => [
                'project' => 'فشل في حذف المشروع',
                'skill' => 'فشل في حذف المهارة',
                'education' => 'فشل في حذف السجل التعليمي',
                'contact' => 'فشل في حذف رسالة التواصل',
                'profile' => 'فشل في حذف الملف الشخصي',
            ],
            'reply' => [
                'contact' => 'فشل في إرسال الرد',
            ],
            'upload' => [
                'file' => 'فشل في رفع الملف',
                'image' => 'فشل في رفع الصورة',
            ],
        ];

        return $messages[$operation][$entity] ?? "حدث خطأ أثناء تنفيذ العملية";
    }

    /**
     * Create a toast notification for JavaScript.
     *
     * @param string $type
     * @param string $message
     * @param string|null $title
     * @param int $duration
     * @return array
     */
    public function createToast(string $type, string $message, ?string $title = null, int $duration = 5000): array
    {
        return [
            'type' => $type,
            'message' => $message,
            'title' => $title,
            'duration' => $duration,
            'timestamp' => now()->toISOString(),
        ];
    }

    /**
     * Validate notification data.
     *
     * @param array $data
     * @return bool
     */
    public function validateNotificationData(array $data): bool
    {
        $requiredFields = ['type', 'message'];
        $validTypes = [self::SUCCESS, self::ERROR, self::WARNING, self::INFO];

        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || empty($data[$field])) {
                return false;
            }
        }

        return in_array($data['type'], $validTypes);
    }

    /**
     * Format notification for display.
     *
     * @param array $notification
     * @return array
     */
    public function formatNotification(array $notification): array
    {
        $icons = [
            self::SUCCESS => 'fas fa-check-circle',
            self::ERROR => 'fas fa-exclamation-circle',
            self::WARNING => 'fas fa-exclamation-triangle',
            self::INFO => 'fas fa-info-circle',
        ];

        $colors = [
            self::SUCCESS => 'green',
            self::ERROR => 'red',
            self::WARNING => 'yellow',
            self::INFO => 'blue',
        ];

        return array_merge($notification, [
            'icon' => $icons[$notification['type']] ?? 'fas fa-bell',
            'color' => $colors[$notification['type']] ?? 'gray',
            'formatted_time' => \Carbon\Carbon::parse($notification['timestamp'])->diffForHumans(),
        ]);
    }
}