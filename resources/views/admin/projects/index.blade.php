@extends('layouts.admin')

@section('header', 'المشاريع')
@section('subheader', 'إدارة معرض مشاريعك')

@section('navbar-actions')
    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>
        إضافة مشروع جديد
    </a>
@endsection

@section('content')
<div class="card animate-fade-in">
    <div class="card-header">
        <h3 class="card-title">قائمة المشاريع</h3>
    </div>
    <div class="card-body">
        @if($projects->count() > 0)
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>الترتيب</th>
                            <th>المشروع</th>
                            <th>التصنيف</th>
                            <th>الحالة</th>
                            <th>الظهور</th>
                            <th>مميز</th>
                            <th>التاريخ</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($projects as $project)
                            <tr>
                                <td>
                                    <span class="status-badge" style="background: rgba(0,0,0,0.05); color: var(--text-primary); min-width: 36px; display:inline-block; text-align:center;">
                                        {{ $project->sort_order }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 1rem;">
                                        @if($project->image)
                                            <img src="{{ asset('storage/' . $project->image) }}" 
                                                 alt="{{ $project->title }}" 
                                                 style="width: 48px; height: 48px; border-radius: 8px; object-fit: cover;">
                                        @else
                                            <div style="width: 48px; height: 48px; border-radius: 8px; background: #f3f4f6; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="project-name">{{ $project->title }}</div>
                                            <div class="project-tech">{{ Str::limit($project->short_description, 50) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-badge" style="background: rgba(79, 70, 229, 0.1); color: var(--primary);">{{ $project->category }}</span>
                                </td>
                                <td>
                                    <span class="status-badge {{ $project->status }}">
                                        {{ $project->status == 'completed' ? 'مكتمل' : ($project->status == 'in_progress' ? 'قيد التنفيذ' : 'مؤرشف') }}
                                    </span>
                                </td>
                                <td>
                                    @if($project->is_published)
                                        <span class="status-badge published">منشور</span>
                                    @else
                                        <span class="status-badge draft">مسودة</span>
                                    @endif
                                </td>
                                <td>
                                    @if($project->is_featured)
                                        <i class="fas fa-star" style="color: var(--warning);"></i>
                                    @else
                                        <i class="far fa-star" style="color: var(--text-muted);"></i>
                                    @endif
                                </td>
                                <td>{{ $project->created_at->format('Y/m/d') }}</td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem;">
                                        <a href="{{ route('admin.projects.show', $project) }}" 
                                           class="btn btn-secondary" style="padding: 0.5rem;" title="عرض">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.projects.edit', $project) }}" 
                                           class="btn btn-secondary" style="padding: 0.5rem;" title="تعديل">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.projects.destroy', $project) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('هل أنت متأكد من حذف هذا المشروع؟')"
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
                {{ $projects->onEachSide(1)->links('vendor.pagination.admin') }}
            </div>
        @else
            <div style="text-align: center; padding: 4rem 2rem;">
                <div style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;">
                    <i class="fas fa-folder-open"></i>
                </div>
                <h3 style="margin-bottom: 0.5rem; color: var(--text-primary);">لا توجد مشاريع</h3>
                <p style="color: var(--text-muted); margin-bottom: 2rem;">ابدأ بإضافة مشروعك الأول.</p>
                <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    <span>إضافة مشروع جديد</span>
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
