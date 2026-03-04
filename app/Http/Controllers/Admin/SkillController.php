<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use App\Http\Requests\StoreSkillRequest;
use App\Http\Requests\UpdateSkillRequest;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class SkillController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }
    public function index()
    {
        $skills = Skill::orderBy('sort_order', 'asc')->paginate(10);
        $stats = [
            'total' => Skill::count(),
            'active' => Skill::where('status', 'active')->count(),
            'expert' => Skill::where('proficiency_level', '>=', 80)->count(),
            'avg_percentage' => Skill::avg('proficiency_level'),
        ];
        return view('admin.skills.index', compact('skills', 'stats'));
    }

    public function create()
    {
        $positionsCount = Skill::count() + 1;
        return view('admin.skills.create', compact('positionsCount'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSkillRequest $request)
    {
        try {
            $data = $request->validated();
            $data['slug'] = Str::slug($data['name']);

            $desiredPosition = (int)($data['position'] ?? (Skill::count() + 1));
            $desiredPosition = max(1, min($desiredPosition, Skill::count() + 1));

            DB::transaction(function () use (&$data, $desiredPosition) {
                Skill::where('sort_order', '>=', $desiredPosition)->increment('sort_order');
                $data['sort_order'] = $desiredPosition;
                unset($data['position']);
                Skill::create($data);
            });

            $this->notificationService->success('تم إنشاء المهارة بنجاح وترتيبها');
            return redirect()->route('admin.skills.index');
        } catch (\Exception $e) {
            $this->notificationService->error('حدث خطأ أثناء إنشاء المهارة: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function show(Skill $skill)
    {
        return view('admin.skills.show', compact('skill'));
    }

    public function edit(Skill $skill)
    {
        $positionsCount = Skill::count();
        return view('admin.skills.edit', compact('skill', 'positionsCount'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSkillRequest $request, Skill $skill)
    {
        try {
            $data = $request->validated();
            if (isset($data['name']) && $data['name'] !== $skill->name) {
                $data['slug'] = Str::slug($data['name']);
            }

            $newPosition = isset($data['position']) ? (int)$data['position'] : $skill->sort_order;
            $newPosition = max(1, min($newPosition, Skill::count()));
            $currentPosition = $skill->sort_order ?? 1;

            DB::transaction(function () use ($skill, &$data, $currentPosition, $newPosition) {
                if ($newPosition < $currentPosition) {
                    Skill::whereBetween('sort_order', [$newPosition, $currentPosition - 1])
                        ->increment('sort_order');
                } elseif ($newPosition > $currentPosition) {
                    Skill::whereBetween('sort_order', [$currentPosition + 1, $newPosition])
                        ->decrement('sort_order');
                }
                $data['sort_order'] = $newPosition;
                unset($data['position']);
                $skill->update($data);
            });

            $this->notificationService->success('تم تحديث المهارة وترتيبها بنجاح');
            return redirect()->route('admin.skills.index');
        } catch (\Exception $e) {
            $this->notificationService->error('حدث خطأ أثناء تحديث المهارة: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function destroy(Skill $skill)
    {
        try {
            DB::transaction(function () use ($skill) {
                $deletedPosition = $skill->sort_order ?? null;
                $skill->delete();
                if ($deletedPosition !== null) {
                    Skill::where('sort_order', '>', $deletedPosition)->decrement('sort_order');
                }
            });

            $this->notificationService->success('تم حذف المهارة وإعادة ترتيب القائمة');
            return redirect()->route('admin.skills.index');
        } catch (\Exception $e) {
            $this->notificationService->error('حدث خطأ أثناء حذف المهارة: ' . $e->getMessage());
            return redirect()->back();
        }
    }
}
