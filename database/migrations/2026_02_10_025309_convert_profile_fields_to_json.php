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
        // First update existing data to be valid JSON
        $columns = ['first_name', 'last_name', 'title', 'bio', 'location'];
        
        foreach ($columns as $column) {
            // Update only non-null values to JSON format
            DB::statement("UPDATE users SET `$column` = JSON_OBJECT('en', `$column`, 'ar', '') WHERE `$column` IS NOT NULL AND NOT JSON_VALID(`$column`)");
            
            // Alter column to JSON type
            // Using raw SQL because change() might have issues with some DB versions/drivers for JSON
            DB::statement("ALTER TABLE users MODIFY `$column` JSON NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columns = ['first_name', 'last_name', 'title', 'bio', 'location'];
        
        foreach ($columns as $column) {
            // We can't easily revert JSON to string without losing data or choosing one language
            // For this down method, we'll just extract the English version
            
            // This is a simplified down migration
            DB::statement("UPDATE users SET `$column` = JSON_UNQUOTE(JSON_EXTRACT(`$column`, '$.en')) WHERE `$column` IS NOT NULL");
            
            DB::statement("ALTER TABLE users MODIFY `$column` VARCHAR(255) NULL");
            // Note: bio was TEXT, others VARCHAR. This simple revert makes them all VARCHAR(255) which might be wrong for bio.
            if ($column === 'bio') {
                 DB::statement("ALTER TABLE users MODIFY `$column` TEXT NULL");
            }
        }
    }
};
