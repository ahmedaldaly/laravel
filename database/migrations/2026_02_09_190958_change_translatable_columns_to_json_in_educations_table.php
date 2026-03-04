<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Truncate table to avoid data conversion errors
        DB::table('educations')->truncate();

        Schema::table('educations', function (Blueprint $table) {
            // Drop existing columns
            $table->dropColumn([
                'institution_name',
                'degree',
                'field_of_study',
                'grade',
                'description',
                'location'
            ]);
        });

        Schema::table('educations', function (Blueprint $table) {
            // Re-create columns as JSON
            $table->json('institution_name')->after('user_id');
            $table->json('degree')->nullable()->after('institution_name');
            $table->json('field_of_study')->nullable()->after('degree');
            $table->json('grade')->nullable()->after('field_of_study');
            $table->json('description')->nullable()->after('currently_studying');
            $table->json('location')->nullable()->after('achievements');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Truncate table to avoid data conversion errors
        DB::table('educations')->truncate();

        Schema::table('educations', function (Blueprint $table) {
            $table->dropColumn([
                'institution_name',
                'degree',
                'field_of_study',
                'grade',
                'description',
                'location'
            ]);
        });

        Schema::table('educations', function (Blueprint $table) {
            $table->string('institution_name');
            $table->string('degree')->nullable();
            $table->string('field_of_study')->nullable();
            $table->string('grade')->nullable();
            $table->text('description')->nullable();
            $table->string('location')->nullable();
        });
    }
};
