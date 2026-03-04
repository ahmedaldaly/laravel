<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Http\Requests\UpdateContactRequest;
use App\Http\Requests\ReplyContactRequest;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }
    public function index()
    {
        $contacts = Contact::latest()->paginate(10);
        $stats = [
            'total' => Contact::count(),
            'unread' => Contact::where('is_read', false)->count(),
            'replied' => Contact::whereIn('status', ['replied', 'resolved'])->count(),
            'this_month' => Contact::where('created_at', '>=', now()->startOfMonth())->count()
        ];
        return view('admin.contacts.index', compact('contacts', 'stats'));
    }

    public function show(Contact $contact)
    {
        // تحديد الرسالة كمقروءة
        $contact->update(['is_read' => true]);
        
        return view('admin.contacts.show', compact('contact'));
    }

    public function markAsRead(Contact $contact)
    {
        $contact->update(['is_read' => true]);
        
        return redirect()->back()->with('success', 'تم تحديد الرسالة كمقروءة');
    }

    public function markAllAsRead()
    {
        Contact::where('is_read', false)->update(['is_read' => true]);
        
        $this->notificationService->success('تم تحديد جميع الرسائل كمقروءة');
        return redirect()->back();
    }

    public function markAsUnread(Contact $contact)
    {
        $contact->update(['is_read' => false]);
        
        return redirect()->back()->with('success', 'تم تحديد الرسالة كغير مقروءة');
    }

    /**
     * Update the status and priority of a contact message.
     */
    public function updateStatus(UpdateContactRequest $request, Contact $contact)
    {
        try {
            $data = $request->validated();
            $contact->update($data);

            $this->notificationService->success('تم تحديث حالة الرسالة بنجاح');
            return redirect()->route('admin.contacts.index');

        } catch (\Exception $e) {
            $this->notificationService->error('حدث خطأ أثناء تحديث حالة الرسالة: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Reply to a contact message.
     */
    public function reply(ReplyContactRequest $request, Contact $contact)
    {
        try {
            $data = $request->validated();
            $data['replied_at'] = now();
            $data['status'] = 'resolved';

            $contact->update($data);

            // Here you could send an email to the contact person
            // Mail::to($contact->email)->send(new ContactReplyMail($contact));

            $this->notificationService->success('تم إرسال الرد بنجاح');
            return redirect()->route('admin.contacts.index');

        } catch (\Exception $e) {
            $this->notificationService->error('حدث خطأ أثناء إرسال الرد: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function destroy(Contact $contact)
    {
        try {
            $contact->delete();

            $this->notificationService->success('تم حذف الرسالة بنجاح');
            return redirect()->route('admin.contacts.index');

        } catch (\Exception $e) {
            $this->notificationService->error('حدث خطأ أثناء حذف الرسالة: ' . $e->getMessage());
            return redirect()->back();
        }
    }

    public function bulkAction(Request $request)
    {
        try {
            $action = $request->input('action');
            $ids = $request->input('ids', []);

            if (empty($ids)) {
                $this->notificationService->warning('لم يتم تحديد أي رسائل');
                return redirect()->back();
            }

            switch ($action) {
                case 'delete':
                    Contact::whereIn('id', $ids)->delete();
                    $this->notificationService->success('تم حذف الرسائل المحددة بنجاح');
                    break;
                case 'mark_read':
                    Contact::whereIn('id', $ids)->update(['is_read' => true]);
                    $this->notificationService->success('تم تحديد الرسائل المحددة كمقروءة');
                    break;
                default:
                    $this->notificationService->warning('إجراء غير معروف');
            }

            return redirect()->back();

        } catch (\Exception $e) {
            $this->notificationService->error('حدث خطأ أثناء تنفيذ الإجراء: ' . $e->getMessage());
            return redirect()->back();
        }
    }
}
