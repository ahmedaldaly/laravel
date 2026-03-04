@extends('layouts.admin')

@section('title', 'إضافة مشروع جديد')

@section('header', 'إضافة مشروع جديد')
@section('subheader', 'إضافة عمل جديد لمعرض الأعمال')

@section('navbar-actions')
    <div class="btn-group">
        <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-right me-2"></i>
            العودة
        </a>
        <button type="submit" form="project-form" class="btn btn-primary">
            <i class="fas fa-save me-2"></i>
            حفظ المشروع
        </button>
    </div>
@endsection

@section('content')
<form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" id="project-form">
    @csrf
    
    <div class="content-grid">
        <div class="card mb-4" style="grid-column: span 2;">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-info-circle me-2"></i>
                    بيانات المشروع
                </h3>
            </div>
            <div class="card-body">
                <!-- Title -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="title_ar" class="form-label">عنوان المشروع (بالعربية) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title.ar') is-invalid @enderror" 
                                   id="title_ar" name="title[ar]" value="{{ old('title.ar') }}" required dir="rtl">
                            @error('title.ar')
                                <div class="invalid-feedback text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="title_en" class="form-label">Project Title (English) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title.en') is-invalid @enderror" 
                                   id="title_en" name="title[en]" value="{{ old('title.en') }}" required dir="ltr">
                            @error('title.en')
                                <div class="invalid-feedback text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Category & Client -->
                <div class="grid-2 mb-3">
                    <div class="form-group">
                        <label for="category" class="form-label">الفئة <span class="text-danger">*</span></label>
                        <select class="form-select form-control @error('category') is-invalid @enderror" id="category" name="category" required>
                            <option value="">اختر الفئة</option>
                            <option value="web" {{ old('category') == 'web' ? 'selected' : '' }}>تطوير ويب</option>
                            <option value="mobile" {{ old('category') == 'mobile' ? 'selected' : '' }}>تطبيقات موبايل</option>
                            <option value="desktop" {{ old('category') == 'desktop' ? 'selected' : '' }}>تطبيقات سطح المكتب</option>
                            <option value="design" {{ old('category') == 'design' ? 'selected' : '' }}>تصميم</option>
                            <option value="other" {{ old('category') == 'other' ? 'selected' : '' }}>أخرى</option>
                        </select>
                        @error('category')
                            <div class="invalid-feedback text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="client" class="form-label">العميل</label>
                        <input type="text" class="form-control @error('client') is-invalid @enderror" 
                               id="client" name="client" value="{{ old('client') }}">
                        @error('client')
                            <div class="invalid-feedback text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Short Description -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="short_description_ar" class="form-label">الوصف المختصر (بالعربية) <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('short_description.ar') is-invalid @enderror" 
                                      id="short_description_ar" name="short_description[ar]" rows="3" required dir="rtl">{{ old('short_description.ar') }}</textarea>
                            @error('short_description.ar')
                                <div class="invalid-feedback text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="short_description_en" class="form-label">Short Description (English) <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('short_description.en') is-invalid @enderror" 
                                      id="short_description_en" name="short_description[en]" rows="3" required dir="ltr">{{ old('short_description.en') }}</textarea>
                            @error('short_description.en')
                                <div class="invalid-feedback text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Full Description -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="description_ar" class="form-label">الوصف التفصيلي (بالعربية) <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('description.ar') is-invalid @enderror" 
                                      id="description_ar" name="description[ar]" rows="6" required dir="rtl">{{ old('description.ar') }}</textarea>
                            @error('description.ar')
                                <div class="invalid-feedback text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="description_en" class="form-label">Full Description (English) <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('description.en') is-invalid @enderror" 
                                      id="description_en" name="description[en]" rows="6" required dir="ltr">{{ old('description.en') }}</textarea>
                            @error('description.en')
                                <div class="invalid-feedback text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Technologies & Features -->
                <div class="grid-2 mb-3">
                    <div class="form-group">
                        <label for="technologies" class="form-label">التقنيات المستخدمة</label>
                        <input type="text" class="form-control @error('technologies') is-invalid @enderror" 
                               id="technologies" name="technologies" 
                               placeholder="أدخل التقنيات مفصولة بفاصلة (مثال: PHP, Laravel)"
                               value="{{ is_array(old('technologies')) ? implode(', ', old('technologies')) : old('technologies') }}">
                        @error('technologies')
                            <div class="invalid-feedback text-danger mt-1">{{ $message }}</div>
                        @enderror
                        <div class="form-text text-muted">افصل بين التقنيات بفاصلة</div>
                    </div>

                    <div class="form-group">
                        <label for="features" class="form-label">المميزات</label>
                        <textarea class="form-control @error('features') is-invalid @enderror" 
                                  id="features" name="features" rows="1" 
                                  placeholder="أدخل كل ميزة في سطر منفصل">{{ is_array(old('features')) ? implode("\n", old('features')) : old('features') }}</textarea>
                        @error('features')
                            <div class="invalid-feedback text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-image me-2"></i>
                    الوسائط والإعدادات
                </h3>
            </div>
            <div class="card-body">
                <!-- Image -->
                <div class="form-group mb-3">
                    <label for="image" class="form-label">صورة المشروع الرئيسية</label>
                    <input type="file" class="form-control @error('image') is-invalid @enderror" 
                           id="image" name="image" accept="image/*">
                    @error('image')
                        <div class="invalid-feedback text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Gallery -->
                <div class="form-group mb-3">
                    <label for="gallery" class="form-label">صور المعرض (يمكن اختيار أكثر من صورة)</label>
                    <input type="file" class="form-control @error('gallery') is-invalid @enderror" 
                           id="gallery" name="gallery[]" accept="image/*" multiple>
                    @error('gallery')
                        <div class="invalid-feedback text-danger mt-1">{{ $message }}</div>
                    @enderror
                    @error('gallery.*')
                        <div class="invalid-feedback text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Links -->
                <div class="form-group mb-3">
                    <label for="project_url" class="form-label">رابط المشروع</label>
                    <input type="url" class="form-control @error('project_url') is-invalid @enderror" 
                           id="project_url" name="project_url" value="{{ old('project_url') }}" placeholder="https://example.com">
                    @error('project_url')
                        <div class="invalid-feedback text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="github_url" class="form-label">رابط GitHub</label>
                    <input type="url" class="form-control @error('github_url') is-invalid @enderror" 
                           id="github_url" name="github_url" value="{{ old('github_url') }}" placeholder="https://github.com/...">
                    @error('github_url')
                        <div class="invalid-feedback text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="demo_url" class="form-label">رابط العرض التوضيحي</label>
                    <input type="url" class="form-control @error('demo_url') is-invalid @enderror" 
                           id="demo_url" name="demo_url" value="{{ old('demo_url') }}" placeholder="https://demo.example.com">
                    @error('demo_url')
                        <div class="invalid-feedback text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Dates -->
                <div class="form-group mb-3">
                    <label for="start_date" class="form-label">تاريخ البداية</label>
                    <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                           id="start_date" name="start_date" value="{{ old('start_date') }}">
                    @error('start_date')
                        <div class="invalid-feedback text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group mb-3">
                    <label for="end_date" class="form-label">تاريخ الانتهاء</label>
                    <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                           id="end_date" name="end_date" value="{{ old('end_date') }}">
                    @error('end_date')
                        <div class="invalid-feedback text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status & Flags -->
                <div class="form-group mb-3">
                    <label for="status" class="form-label">حالة المشروع <span class="text-danger">*</span></label>
                    <select class="form-select form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="planning" {{ old('status') == 'planning' ? 'selected' : '' }}>تخطيط</option>
                        <option value="in_progress" {{ old('status') == 'in_progress' ? 'selected' : '' }}>قيد التنفيذ</option>
                        <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>مكتمل</option>
                        <option value="on_hold" {{ old('status') == 'on_hold' ? 'selected' : '' }}>متوقف</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="position" class="form-label">المركز في قائمة المشاريع</label>
                    @php $maxPosition = isset($positionsCount) ? $positionsCount : (\App\Models\Project::count() + 1); @endphp
                    <select class="form-select form-control @error('position') is-invalid @enderror" id="position" name="position">
                        @for($i = 1; $i <= $maxPosition; $i++)
                            <option value="{{ $i }}" {{ old('position', $maxPosition) == $i ? 'selected' : '' }}>
                                {{ $i }}
                            </option>
                        @endfor
                    </select>
                    @error('position')
                        <div class="invalid-feedback text-danger mt-1">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">المشروع الجديد يوضع في آخر مركز بشكل افتراضي.</small>
                </div>

                <div class="card mb-3 border-0 bg-light">
                    <div class="card-body p-3">
                        <div class="form-check form-switch custom-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="is_published" 
                                   name="is_published" value="1" {{ old('is_published') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_published">
                                نشر المشروع
                            </label>
                        </div>
                        <div class="form-check form-switch custom-switch">
                            <input class="form-check-input" type="checkbox" id="is_featured" 
                                   name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_featured">
                                مشروع مميز
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
