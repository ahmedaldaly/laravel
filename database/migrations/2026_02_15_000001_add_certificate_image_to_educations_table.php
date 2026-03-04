<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('educations', 'certificate_image')) {
            Schema::table('educations', function (Blueprint $table) {
                $table->string('certificate_image')->nullable()->after('certificate_url');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('educations', 'certificate_image')) {
            Schema::table('educations', function (Blueprint $table) {
                $table->dropColumn('certificate_image');
            });
        }
    }
};
