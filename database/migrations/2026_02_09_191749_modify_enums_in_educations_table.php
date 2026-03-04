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
        // Using raw SQL to avoid Doctrine DBAL requirement and issues with ENUM modification
        DB::statement("ALTER TABLE educations MODIFY COLUMN degree_type VARCHAR(100) NULL DEFAULT NULL");
        DB::statement("ALTER TABLE educations MODIFY COLUMN status VARCHAR(50) NOT NULL DEFAULT 'active'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverting to ENUMs (approximate previous state, though specific values might differ slightly depending on original migration)
        DB::statement("ALTER TABLE educations MODIFY COLUMN degree_type ENUM('undergraduate','graduate','postgraduate','certification','diploma','associate','doctorate') NULL DEFAULT NULL");
        DB::statement("ALTER TABLE educations MODIFY COLUMN status ENUM('completed','in_progress','discontinued') NOT NULL DEFAULT 'completed'");
    }
};
