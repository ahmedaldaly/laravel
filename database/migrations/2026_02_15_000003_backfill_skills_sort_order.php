<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $skills = DB::table('skills')
            ->select('id', 'sort_order', 'created_at')
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $position = 1;
        foreach ($skills as $skill) {
            DB::table('skills')
                ->where('id', $skill->id)
                ->update(['sort_order' => $position]);
            $position++;
        }
    }

    public function down(): void
    {
        // لا حاجة لإرجاع الحالة السابقة؛ نُبقي الترتيب المتسلسل
    }
};
