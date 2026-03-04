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
        // Using raw SQL to avoid doctrine/dbal dependency issues
        DB::statement("ALTER TABLE projects MODIFY COLUMN status VARCHAR(50) DEFAULT 'completed'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to default string length (255) if needed, or keep as is.
        DB::statement("ALTER TABLE projects MODIFY COLUMN status VARCHAR(255) DEFAULT 'completed'");
    }
};
