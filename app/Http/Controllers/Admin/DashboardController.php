<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Project;
use App\Models\PortfolioViewStat;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = \App\Models\User::first();

        $stats = [
            'projects' => Project::count(),
            'contacts' => Contact::count(),
            'unread_contacts' => Contact::where('is_read', false)->count(),
            'total_views' => Project::sum('views_count'),
            'portfolio_views' => $user ? $user->portfolio_views : 0,
        ];

        $currentYear = (int) now()->year;

        $monthlyStats = PortfolioViewStat::where('year', $currentYear)->get()->keyBy('month');

        $months = range(1, 12);

        $portfolioViewsChartData = [];

        foreach ($months as $month) {
            $portfolioViewsChartData[] = isset($monthlyStats[$month]) ? $monthlyStats[$month]->views : 0;
        }

        $top_projects = Project::orderByDesc('views_count')->take(10)->get();

        $recent_activities = $top_projects->take(5)->map(function ($project) {
            return [
                'type' => 'project_view',
                'title' => 'مشاهدات مشروع',
                'description' => $project->title . ' - ' . number_format($project->views_count) . ' مشاهدة',
                'time' => $project->updated_at ?? $project->created_at,
                'icon' => 'fas fa-eye',
                'color' => 'primary',
            ];
        });

        return view('admin.dashboard', compact('stats', 'top_projects', 'recent_activities', 'portfolioViewsChartData'));
    }
}
