@extends('layouts.admin')

@section('title', 'الرسائل')

@section('header', 'الرسائل')
@section('subheader', 'إدارة رسائل التواصل والاستفسارات')

@section('content')
<div class="stats-grid animate-fade-in">
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">إجمالي الرسائل</div>
                <div class="stat-value">{{ $stats['total'] }}</div>
            </div>
            <div class="stat-icon primary">
                <i class="fas fa-envelope"></i>
            </div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">غير مقروءة</div>
                <div class="stat-value">{{ $stats['unread'] }}</div>
            </div>
            <div class="stat-icon warning">
                <i class="fas fa-envelope-open"></i>
            </div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">تم الرد</div>
                <div class="stat-value">{{ $stats['replied'] }}</div>
            </div>
            <div class="stat-icon success">
                <i class="fas fa-reply"></i>
            </div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-header">
            <div>
                <div class="stat-label">هذا الشهر</div>
                <div class="stat-value">{{ $stats['this_month'] }}</div>
            </div>
            <div class="stat-icon info">
                <i class="fas fa-calendar"></i>
            </div>
        </div>
    </div>
</div>

<div class="card animate-fade-in">
    <div class="card-header">
        <h3 class="card-title">قائمة الرسائل</h3>
    </div>
    <div class="card-body">
        @if($contacts->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>الحالة</th>
                            <th>المرسل</th>
                            <th>الموضوع</th>
                            <th>التاريخ</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contacts as $contact)
                            <tr style="{{ !$contact->is_read ? 'background-color: rgba(79, 70, 229, 0.02);' : '' }}">
                                <td>
                                    @if(!$contact->is_read)
                                        <span class="status-badge" style="background: rgba(245, 158, 11, 0.1); color: var(--warning);">غير مقروءة</span>
                                    @else
                                        @if(in_array($contact->status, ['replied', 'resolved']))
                                            <span class="status-badge" style="background: rgba(22, 163, 74, 0.1); color: var(--success);">تم الرد</span>
                                        @else
                                            <span class="status-badge" style="background: rgba(107, 114, 128, 0.1); color: var(--text-muted);">مقروءة</span>
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    <div style="font-weight: 600;">{{ $contact->name }}</div>
                                    <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $contact->email }}</div>
                                </td>
                                <td>
                                    <div style="font-weight: 600;">{{ Str::limit($contact->subject, 30) }}</div>
                                    <div style="font-size: 0.8rem; color: var(--text-muted);">{{ Str::limit($contact->message, 50) }}</div>
                                </td>
                                <td>
                                    <div style="font-size: 0.875rem;">{{ $contact->created_at->format('Y-m-d') }}</div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $contact->created_at->format('H:i') }}</div>
                                </td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem;">
                                        @if(!$contact->is_read)
                                            <form action="{{ route('admin.contacts.mark-read', $contact) }}"
                                                  method="POST" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-secondary" style="padding: 0.5rem; color: var(--warning); border-color: var(--warning);" title="تحديد كمقروء">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('admin.contacts.destroy', $contact) }}"
                                              method="POST"
                                              onsubmit="return confirm('هل أنت متأكد من حذف هذه الرسالة؟')"
                                              style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-secondary" style="padding: 0.5rem; color: var(--danger); border-color: var(--danger);" title="حذف">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 2rem; display: flex; justify-content: center;">
                {{ $contacts->onEachSide(1)->links('vendor.pagination.admin') }}
            </div>
        @else
            <div style="text-align: center; padding: 4rem 2rem;">
                <div style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;">
                    <i class="fas fa-inbox"></i>
                </div>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-primary);">لا توجد رسائل</h3>
                <p style="color: var(--text-muted); margin-bottom: 2rem;">صندوق الوارد فارغ.</p>
            </div>
        @endif
    </div>
</div>
@endsection
