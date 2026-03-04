<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Project;
use App\Models\PortfolioViewStat;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index(Request $request)
    {
        // Set locale from header if provided (e.g., 'ar' or 'en')
        if ($request->hasHeader('Accept-Language')) {
            $locale = $request->header('Accept-Language');
            // Basic validation for locale
            if (in_array($locale, ['ar', 'en'])) {
                app()->setLocale($locale);
            }
        }

        // Fetch the first user (assuming single user portfolio)
        $user = User::first();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $user->increment('portfolio_views');

        $year = (int) now()->year;
        $month = (int) now()->month;

        $stat = PortfolioViewStat::firstOrCreate([
            'year' => $year,
            'month' => $month,
        ]);

        $stat->increment('views');

        // Fetch data directly from models instead of through relationship
        // to ensure it always appears in a single-user system regardless of user_id match
        $skills = \App\Models\Skill::where('status', 'active')
            ->orderBy('sort_order', 'asc')
            ->orderBy('proficiency_level', 'desc')
            ->get()
            ->map(function ($skill) {
                return [
                    'id' => $skill->id,
                    'name' => $skill->name,
                    'category' => $skill->category,
                    'proficiency_level' => $skill->proficiency_level,
                    'proficiency_label' => $skill->proficiency_label,
                    'icon' => $skill->icon,
                    'color' => $skill->color,
                    'years_of_experience' => $skill->years_of_experience,
                    'sort_order' => $skill->sort_order,
                    'status' => $skill->status,
                ];
            });

        $projects = \App\Models\Project::where('is_published', true)
            ->where('is_featured', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($project) {
            $imageUrl = $project->image ? asset('storage/' . $project->image) : null;
            $gallery = $project->gallery ?? [];

            if (is_array($gallery)) {
                $galleryUrls = array_map(function ($path) {
                    return $path ? asset('storage/' . $path) : null;
                }, $gallery);
            } else {
                $galleryUrls = [];
            }

            return [
                'id' => $project->id,
                'title' => $project->title,
                'short_description' => $project->short_description,
                'slug' => $project->slug,
                'category' => $project->category,
                'client' => $project->client,
                'project_url' => $project->project_url,
                'github_url' => $project->github_url,
                'demo_url' => $project->demo_url,
                'technologies' => $project->technologies,
                'image' => $project->image,
                'image_url' => $imageUrl,
                'gallery' => $project->gallery,
                'gallery_urls' => $galleryUrls,
                'start_date' => $project->start_date,
                'end_date' => $project->end_date,
                'status' => $project->status,
                'is_published' => (bool) $project->is_published,
                'is_featured' => (bool) $project->is_featured,
                'sort_order' => $project->sort_order,
                'views_count' => $project->views_count,
            ];
        });

        $educations = \App\Models\Education::orderBy('start_date', 'desc')
            ->orderBy('sort_order', 'asc')
            ->get()
            ->map(function ($education) {
                $logoUrl = $education->institution_logo ? asset('storage/' . $education->institution_logo) : null;
                $certificateImageUrl = $education->certificate_image ? asset('storage/' . $education->certificate_image) : null;

                return [
                    'id' => $education->id,
                    'institution_name' => $education->institution_name,
                    'degree' => $education->degree,
                    'field_of_study' => $education->field_of_study,
                    'grade' => $education->grade,
                    'start_date' => $education->start_date,
                    'end_date' => $education->end_date,
                    'currently_studying' => (bool) $education->currently_studying,
                    'description' => $education->description,
                    'activities' => $education->activities,
                    'achievements' => $education->achievements,
                    'location' => $education->location,
                    'institution_website' => $education->institution_website,
                    'institution_logo' => $education->institution_logo,
                    'logo_url' => $logoUrl,
                    'degree_type' => $education->degree_type,
                    'certificate_url' => $education->certificate_url,
                    'certificate_image' => $education->certificate_image,
                    'certificate_image_url' => $certificateImageUrl,
                    'sort_order' => $education->sort_order,
                    'status' => $education->status,
                ];
            });

        return response()->json([
            'status' => 'success',
            'data' => [
                'profile' => [
                    'name' => $user->name,
                    'title' => $user->title,
                    'bio' => $user->bio,
                    'avatar' => $user->avatar ? asset('storage/' . $user->avatar) : null,
                    'cv' => $user->cv ? asset('storage/' . $user->cv) : null,
                    'location' => $user->location,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'is_available' => $user->is_active,
                    'social' => [
                        'website' => $user->website,
                        'linkedin' => $user->linkedin,
                        'github' => $user->github,
                            'facebook' => $user->facebook,
                    ],
                ],
                'skills' => $skills,
                'projects' => $projects,
                'education' => $educations,
            ],
            'meta' => [
                'locale' => app()->getLocale(),
                'portfolio_views' => $user->portfolio_views,
            ]
        ]);
    }

    public function projects(Request $request)
    {
         // Set locale from header if provided
         if ($request->hasHeader('Accept-Language')) {
            $locale = $request->header('Accept-Language');
            if (in_array($locale, ['ar', 'en'])) {
                app()->setLocale($locale);
            }
        }

        // Fetch all published projects
        $projects = \App\Models\Project::where('is_published', true)
            ->orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($project) {
                $project->image_url = $project->image ? asset('storage/' . $project->image) : null;
                return $project;
            });

        return response()->json([
            'status' => 'success',
            'data' => $projects,
            'meta' => [
                'locale' => app()->getLocale(),
                'count' => $projects->count()
            ]
        ]);
    }

    public function showProject(Request $request, Project $project)
    {
        if ($request->hasHeader('Accept-Language')) {
            $locale = $request->header('Accept-Language');
            if (in_array($locale, ['ar', 'en'])) {
                app()->setLocale($locale);
            }
        }

        if (!$project->is_published) {
            return response()->json(['message' => 'Project not found'], 404);
        }

        $project->increment('views_count');
        $project->refresh();

        $imageUrl = $project->image ? asset('storage/' . $project->image) : null;
        $gallery = $project->gallery ?? [];

        if (is_array($gallery)) {
            $galleryUrls = array_map(function ($path) {
                return $path ? asset('storage/' . $path) : null;
            }, $gallery);
        } else {
            $galleryUrls = [];
        }

        $data = [
            'id' => $project->id,
            'title' => $project->title,
            'short_description' => $project->short_description,
            'slug' => $project->slug,
            'category' => $project->category,
            'client' => $project->client,
            'project_url' => $project->project_url,
            'github_url' => $project->github_url,
            'demo_url' => $project->demo_url,
            'technologies' => $project->technologies,
            'image' => $project->image,
            'image_url' => $imageUrl,
            'gallery' => $project->gallery,
            'gallery_urls' => $galleryUrls,
            'start_date' => $project->start_date,
            'end_date' => $project->end_date,
            'status' => $project->status,
            'is_published' => (bool) $project->is_published,
            'is_featured' => (bool) $project->is_featured,
            'sort_order' => $project->sort_order,
            'views_count' => $project->views_count,
        ];

        return response()->json([
            'status' => 'success',
            'data' => $data,
            'meta' => [
                'locale' => app()->getLocale(),
            ]
        ]);
    }

    public function downloadCv()
    {
        $user = User::first();

        if (!$user || !$user->cv) {
            return response()->json(['message' => 'CV not found'], 404);
        }

        // Check if file exists in storage
        if (!\Illuminate\Support\Facades\Storage::disk('public')->exists($user->cv)) {
             return response()->json(['message' => 'CV file not found on server'], 404);
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->download($user->cv);
    }
}
