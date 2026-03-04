<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'first_name')) $table->string('first_name')->nullable();
            if (!Schema::hasColumn('users', 'last_name')) $table->string('last_name')->nullable();
            if (!Schema::hasColumn('users', 'title')) $table->string('title')->nullable();
            if (!Schema::hasColumn('users', 'bio')) $table->text('bio')->nullable();
            if (!Schema::hasColumn('users', 'avatar')) $table->string('avatar')->nullable();
            if (!Schema::hasColumn('users', 'location')) $table->string('location')->nullable();
            if (!Schema::hasColumn('users', 'website')) $table->string('website')->nullable();
            if (!Schema::hasColumn('users', 'linkedin')) $table->string('linkedin')->nullable();
            if (!Schema::hasColumn('users', 'github')) $table->string('github')->nullable();
            if (!Schema::hasColumn('users', 'twitter')) $table->string('twitter')->nullable();
            if (!Schema::hasColumn('users', 'phone')) $table->string('phone')->nullable();
            if (!Schema::hasColumn('users', 'date_of_birth')) $table->date('date_of_birth')->nullable();
            if (!Schema::hasColumn('users', 'is_active')) $table->boolean('is_active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [
                'first_name',
                'last_name',
                'title',
                'bio',
                'avatar',
                'location',
                'website',
                'linkedin',
                'github',
                'twitter',
                'phone',
                'date_of_birth',
                'is_active',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
