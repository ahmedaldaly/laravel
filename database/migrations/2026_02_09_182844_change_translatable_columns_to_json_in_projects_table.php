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
        // TRUNCATE DATA to avoid JSON conversion errors on existing invalid JSON data
        DB::table('projects')->truncate();

        // Using raw SQL to avoid doctrine/dbal dependency issues
        DB::statement("ALTER TABLE projects MODIFY COLUMN title JSON");
        DB::statement("ALTER TABLE projects MODIFY COLUMN short_description JSON");
        DB::statement("ALTER TABLE projects MODIFY COLUMN description JSON");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverting to string/text.
        DB::statement("ALTER TABLE projects MODIFY COLUMN title VARCHAR(255)");
        DB::statement("ALTER TABLE projects MODIFY COLUMN short_description TEXT");
        DB::statement("ALTER TABLE projects MODIFY COLUMN description LONGTEXT");
    }
};
