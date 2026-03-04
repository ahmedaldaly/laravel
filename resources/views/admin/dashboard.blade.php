@extends('layouts.admin')

@section('title', 'لوحة التحكم')

@section('header', 'نظرة عامة على لوحة التحكم')
@section('subheader', 'مرحباً بك، إليك ما يحدث في ملفك الشخصي')

@section('content')
    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card animate-fade-in">
            <div class="stat-header">
                <div>
                    <div class="stat-label">إجمالي المشاريع</div>
                    <div class="stat-value" id="projects-count">0</div>
                    <div class="stat-change positive">
                        <i class="fas fa-folder"></i>
                        <span>{{ $stats['projects'] }} مشروع</span>
                    </div>
                </div>
                <div class="stat-icon primary">
                    <i class="fas fa-folder"></i>
                </div>
            </div>
        </div>

        <div class="stat-card animate-fade-in">
            <div class="stat-header">
                <div>
                    <div class="stat-label">إجمالي مشاهدات المشاريع</div>
                    <div class="stat-value" id="project-views-count">0</div>
                    <div class="stat-change positive">
                        <i class="fas fa-eye"></i>
                        <span>{{ number_format($stats['total_views']) }} مشاهدة</span>
                    </div>
                </div>
                <div class="stat-icon success">
                    <i class="fas fa-eye"></i>
                </div>
            </div>
        </div>

        <div class="stat-card animate-fade-in">
            <div class="stat-header">
                <div>
                    <div class="stat-label">مشاهدات واجهة To Digital</div>
                    <div class="stat-value" id="portfolio-views-count">0</div>
                    <div class="stat-change positive">
                        <i class="fas fa-globe"></i>
                        <span>{{ number_format($stats['portfolio_views'] ?? 0) }} زيارة</span>
                    </div>
                </div>
                <div class="stat-icon secondary">
                    <i class="fas fa-globe"></i>
                </div>
            </div>
        </div>

        <div class="stat-card animate-fade-in">
            <div class="stat-header">
                <div>
                    <div class="stat-label">رسائل غير مقروءة</div>
                    <div class="stat-value" id="messages-count">0</div>
                    <div class="stat-change {{ $stats['unread_contacts'] > 0 ? 'negative' : 'positive' }}">
                        <i class="fas fa-envelope"></i>
                        <span>{{ $stats['unread_contacts'] }} في الانتظار</span>
                    </div>
                </div>
                <div class="stat-icon secondary">
                    <i class="fas fa-envelope"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="content-grid">
        <!-- Top Viewed Projects -->
        <div class="card">
            <div class="card-header">
                <div>
                    <h3 class="card-title">المشاريع الأكثر مشاهدة</h3>
                    <div class="text-sm text-gray-500">
                        إجمالي مشاهدات جميع المشاريع:
                        <span id="views-count">0</span>
                    </div>
                </div>
                <a href="{{ route('admin.projects.index') }}" class="card-action">عرض الكل ←</a>
            </div>
            <div class="card-body" style="padding: 0;">
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>المشروع</th>
                        <th>التقنية</th>
                        <th>الحالة</th>
                        <th>عدد المشاهدات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($top_projects as $project)
                    <tr>
                        <td>
                            <div class="project-name">{{ $project->title }}</div>
                        </td>
                        <td>
                            <div class="project-tech">
                                {{ implode(', ', array_slice($project->technologies ?? [], 0, 3)) }}
                                {{ count($project->technologies ?? []) > 3 ? '...' : '' }}
                            </div>
                        </td>
                        <td>
                            @if($project->is_published)
                                <span class="status-badge published">منشور</span>
                            @elseif($project->status === 'archived')
                                <span class="status-badge archived">مؤرشف</span>
                            @else
                                <span class="status-badge draft">مسودة</span>
                            @endif
                        </td>
                        <td>{{ number_format($project->views_count) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">لا توجد مشاريع</td>
                    </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">النشاط الأخير</h3>
                <a href="#" class="card-action">عرض الكل ←</a>
            </div>
            <div class="card-body">
                <div class="activity-list">
                    @forelse($recent_activities as $activity)
                    <div class="activity-item">
                        <div class="activity-icon {{ $activity['color'] }}">
                            <i class="{{ $activity['icon'] }}"></i>
                        </div>
                        <div class="activity-content">
                            <div class="activity-title">{{ $activity['title'] }}</div>
                            <div class="activity-desc text-sm text-gray-400">{{ Str::limit($activity['description'], 30) }}</div>
                            <div class="activity-time">{{ $activity['time']->diffForHumans() }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-gray-400">لا يوجد نشاط أخير</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="content-grid">
        <div class="card card-full-width">
            <div class="card-header">
                <h3 class="card-title">المشاهدات الشهرية</h3>
                <a href="#" class="card-action">تفاصيل ←</a>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="viewsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // ============================================
    // ANIMATED COUNTERS
    // ============================================
    function animateCounter(element, target, duration = 2000) {
        let start = 0;
        const increment = target / (duration / 16);

        const timer = setInterval(() => {
            start += increment;
            if (start >= target) {
                element.textContent = target.toLocaleString();
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(start).toLocaleString();
            }
        }, 16);
    }

    // Initialize counters
    setTimeout(() => {
        const projectsCount = document.getElementById('projects-count');
        const projectViewsCount = document.getElementById('project-views-count');
        const viewsCount = document.getElementById('views-count');
        const portfolioViewsCount = document.getElementById('portfolio-views-count');
        const messagesCount = document.getElementById('messages-count');

        if(projectsCount) animateCounter(projectsCount, {{ $stats['projects'] }});
        if(projectViewsCount) animateCounter(projectViewsCount, {{ $stats['total_views'] }});
        if(viewsCount) animateCounter(viewsCount, {{ $stats['total_views'] }});
        if(portfolioViewsCount) animateCounter(portfolioViewsCount, {{ $stats['portfolio_views'] ?? 0 }});
        if(messagesCount) animateCounter(messagesCount, {{ $stats['unread_contacts'] }});
    }, 300);

    // ============================================
    // CHART.JS CONFIGURATIONS
    // ============================================

    const portfolioViewsData = @json($portfolioViewsChartData);

    const viewsCanvas = document.getElementById('viewsChart');
    if (viewsCanvas) {
        const viewsCtx = viewsCanvas.getContext('2d');
        new Chart(viewsCtx, {
            type: 'line',
            data: {
                labels: ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'],
                datasets: [{
                    label: 'مشاهدات واجهة To Digital',
                    data: portfolioViewsData,
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 6,
                    pointBackgroundColor: '#4f46e5',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#111827',
                        padding: 12,
                        borderRadius: 8,
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 13
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#e5e7eb',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                weight: '600'
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#6b7280',
                            font: {
                                weight: '600'
                            }
                        }
                    }
                },
                animation: {
                    duration: 1500,
                    easing: 'easeInOutQuart'
                }
            }
        });
    }

</script>
@endpush
