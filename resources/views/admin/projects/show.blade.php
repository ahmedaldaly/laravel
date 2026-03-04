@extends('layouts.admin')

@section('title', 'تفاصيل المشروع')

@section('header', 'تفاصيل المشروع')
@section('subheader', $project->title)

@section('navbar-actions')
    <div class="btn-group">
        <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-right me-2"></i>
            العودة
        </a>
        <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-primary">
            <i class="fas fa-edit me-2"></i>
            تعديل
        </a>
    </div>
@endsection

@section('content')
<div class="content-grid">
    <!-- Main Info -->
    <div class="card mb-4" style="grid-column: span 2;">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">
                <i class="fas fa-info-circle me-2"></i>
                معلومات المشروع
            </h3>
            <div class="d-flex gap-2">
                @if($project->is_published)
                    <span class="status-badge published">منشور</span>
                @else
                    <span class="status-badge draft">مسودة</span>
                @endif
                
                @if($project->is_featured)
                    <span class="status-badge published">مميز</span>
                @endif
            </div>
        </div>
        <div class="card-body">
            <!-- Main Image -->
            @if($project->image)
                <div class="mb-4">
                    <label class="form-label text-muted">الصورة الرئيسية</label>
                    <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" 
                         class="img-fluid rounded shadow-sm w-100" style="max-height: 400px; object-fit: cover;">
                </div>
            @endif

            <!-- Gallery -->
            @if($project->gallery && count($project->gallery) > 0)
                <div class="mb-4">
                    <label class="form-label text-muted">معرض الصور</label>
                    <div class="row g-2">
                        @foreach($project->gallery as $galleryImage)
                            <div class="col-md-3 col-6 mb-2">
                                <a href="{{ asset('storage/' . $galleryImage) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $galleryImage) }}" class="img-fluid rounded shadow-sm w-100" 
                                         style="height: 150px; object-fit: cover;" alt="Gallery Image">
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Multilingual Content Tabs -->
            <div class="mb-4">
                <div class="d-flex border-bottom mb-3">
                    <button class="btn btn-link text-decoration-none border-bottom border-primary border-2 text-primary fw-bold px-3 py-2" id="tab-ar" onclick="switchTab('ar')">
                        العربية
                    </button>
                    <button class="btn btn-link text-decoration-none text-muted px-3 py-2" id="tab-en" onclick="switchTab('en')">
                        English
                    </button>
                </div>

                <!-- Arabic Content -->
                <div id="content-ar">
                    <div class="mb-3">
                        <label class="form-label text-muted">العنوان (بالعربية)</label>
                        <h4 class="fw-bold">{{ $project->getTranslations('title')['ar'] ?? '-' }}</h4>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">الوصف المختصر (بالعربية)</label>
                        <p class="lead">{{ $project->getTranslations('short_description')['ar'] ?? '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">الوصف التفصيلي (بالعربية)</label>
                        <div class="bg-light p-3 rounded border">
                            {!! nl2br(e($project->getTranslations('description')['ar'] ?? '-')) !!}
                        </div>
                    </div>
                </div>

                <!-- English Content -->
                <div id="content-en" style="display: none;">
                    <div class="mb-3">
                        <label class="form-label text-muted">Title (English)</label>
                        <h4 class="fw-bold">{{ $project->getTranslations('title')['en'] ?? '-' }}</h4>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Short Description (English)</label>
                        <p class="lead">{{ $project->getTranslations('short_description')['en'] ?? '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Full Description (English)</label>
                        <div class="bg-light p-3 rounded border" dir="ltr">
                            {!! nl2br(e($project->getTranslations('description')['en'] ?? '-')) !!}
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="grid-2 mb-4">
                <div>
                    <h5 class="text-muted mb-1">الفئة</h5>
                    <p class="fs-5 fw-bold">
                        @switch($project->category)
                            @case('web') تطوير ويب @break
                            @case('mobile') تطبيقات موبايل @break
                            @case('desktop') تطبيقات سطح المكتب @break
                            @case('design') تصميم @break
                            @default {{ $project->category }}
                        @endswitch
                    </p>
                </div>
                @if($project->client)
                    <div>
                        <h5 class="text-muted mb-1">العميل</h5>
                        <p class="fs-5 fw-bold">{{ $project->client }}</p>
                    </div>
                @endif
            </div>

            @if($project->features && (is_array($project->features) || is_object($project->features)))
                <div class="mb-4">
                    <h5 class="text-muted mb-2">المميزات</h5>
                    <ul class="list-group list-group-flush">
                        @foreach($project->features as $feature)
                            <li class="list-group-item bg-transparent px-0">
                                <i class="fas fa-check text-success me-2"></i>
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($project->technologies && (is_array($project->technologies) || is_object($project->technologies)))
                <div class="mb-4">
                    <h5 class="text-muted mb-2">التقنيات المستخدمة</h5>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($project->technologies as $tech)
                            <span class="badge bg-secondary">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Sidebar -->
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-cog me-2"></i>
                تفاصيل إضافية
            </h3>
        </div>
        <div class="card-body">
            <div class="mb-4">
                <h5 class="text-muted mb-2">الحالة</h5>
                <span class="status-badge {{ $project->status }} w-100 justify-content-center text-center d-block py-2">
                    @switch($project->status)
                        @case('planning') تخطيط @break
                        @case('in_progress') قيد التنفيذ @break
                        @case('completed') مكتمل @break
                        @case('on_hold') متوقف @break
                        @default {{ $project->status }}
                    @endswitch
                </span>
            </div>

            <div class="mb-4">
                <h5 class="text-muted mb-2">تواريخ</h5>
                <div class="d-flex flex-column gap-2">
                    <div class="d-flex justify-content-between border-bottom pb-2">
                        <span class="text-muted">البداية:</span>
                        <span class="fw-bold">{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('Y-m-d') : '-' }}</span>
                    </div>
                    <div class="d-flex justify-content-between border-bottom pb-2">
                        <span class="text-muted">الانتهاء:</span>
                        <span class="fw-bold">{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('Y-m-d') : '-' }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">تاريخ الإضافة:</span>
                        <span class="fw-bold">{{ $project->created_at->format('Y-m-d') }}</span>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h5 class="text-muted mb-2">روابط</h5>
                <div class="d-flex flex-column gap-2">
                    @if($project->project_url)
                        <a href="{{ $project->project_url }}" target="_blank" class="btn btn-outline-primary w-100 text-start">
                            <i class="fas fa-external-link-alt me-2"></i>
                            زيارة المشروع
                        </a>
                    @endif
                    @if($project->github_url)
                        <a href="{{ $project->github_url }}" target="_blank" class="btn btn-outline-dark w-100 text-start">
                            <i class="fab fa-github me-2"></i>
                            رابط GitHub
                        </a>
                    @endif
                    @if($project->demo_url)
                        <a href="{{ $project->demo_url }}" target="_blank" class="btn btn-outline-info w-100 text-start">
                            <i class="fas fa-play-circle me-2"></i>
                            عرض توضيحي
                        </a>
                    @endif
                    @if(!$project->project_url && !$project->github_url && !$project->demo_url)
                        <p class="text-muted small text-center">لا توجد روابط مضافة</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function switchTab(lang) {
        // Hide all content
        document.getElementById('content-ar').style.display = 'none';
        document.getElementById('content-en').style.display = 'none';
        
        // Reset tab styles
        document.getElementById('tab-ar').classList.remove('border-primary', 'border-2', 'text-primary', 'fw-bold');
        document.getElementById('tab-ar').classList.add('text-muted');
        
        document.getElementById('tab-en').classList.remove('border-primary', 'border-2', 'text-primary', 'fw-bold');
        document.getElementById('tab-en').classList.add('text-muted');
        
        // Show selected content and highlight tab
        document.getElementById('content-' + lang).style.display = 'block';
        const activeTab = document.getElementById('tab-' + lang);
        activeTab.classList.remove('text-muted');
        activeTab.classList.add('border-primary', 'border-2', 'text-primary', 'fw-bold');
    }
</script>
@endpush
@endsection