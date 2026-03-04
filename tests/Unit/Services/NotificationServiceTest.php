<?php

namespace Tests\Unit\Services;

use App\Services\NotificationService;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

class NotificationServiceTest extends TestCase
{
    protected $notificationService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->notificationService = new NotificationService();
        Session::start();
    }

    public function test_can_add_success_notification()
    {
        $message = 'تم الحفظ بنجاح';
        $this->notificationService->success($message);
        
        $notifications = Session::get('notifications', []);
        
        $this->assertCount(1, $notifications);
        $this->assertEquals('success', $notifications[0]['type']);
        $this->assertEquals($message, $notifications[0]['message']);
    }

    public function test_can_add_error_notification()
    {
        $message = 'حدث خطأ';
        $this->notificationService->error($message);
        
        $notifications = Session::get('notifications', []);
        
        $this->assertCount(1, $notifications);
        $this->assertEquals('error', $notifications[0]['type']);
        $this->assertEquals($message, $notifications[0]['message']);
    }

    public function test_can_add_warning_notification()
    {
        $message = 'تحذير';
        $this->notificationService->warning($message);
        
        $notifications = Session::get('notifications', []);
        
        $this->assertCount(1, $notifications);
        $this->assertEquals('warning', $notifications[0]['type']);
        $this->assertEquals($message, $notifications[0]['message']);
    }

    public function test_can_add_info_notification()
    {
        $message = 'معلومات';
        $this->notificationService->info($message);
        
        $notifications = Session::get('notifications', []);
        
        $this->assertCount(1, $notifications);
        $this->assertEquals('info', $notifications[0]['type']);
        $this->assertEquals($message, $notifications[0]['message']);
    }

    public function test_can_get_all_notifications()
    {
        $this->notificationService->success('رسالة نجاح');
        $this->notificationService->error('رسالة خطأ');
        
        $notifications = $this->notificationService->getNotifications();
        
        $this->assertCount(2, $notifications);
    }

    public function test_can_clear_notifications()
    {
        $this->notificationService->success('رسالة نجاح');
        $this->notificationService->error('رسالة خطأ');
        
        $this->assertCount(2, $this->notificationService->getNotifications());
        
        $this->notificationService->clearNotifications();
        
        $this->assertCount(0, $this->notificationService->getNotifications());
    }

    public function test_can_validate_notification_data()
    {
        $validData = ['type' => 'success', 'message' => 'Test message'];
        $this->assertTrue($this->notificationService->validateNotificationData($validData));
        
        $invalidData = ['type' => 'invalid', 'message' => 'Test message'];
        $this->assertFalse($this->notificationService->validateNotificationData($invalidData));
        
        $incompleteData = ['type' => 'success'];
        $this->assertFalse($this->notificationService->validateNotificationData($incompleteData));
    }
}