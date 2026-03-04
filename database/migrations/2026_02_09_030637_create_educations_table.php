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
        if (Schema::hasTable('educations')) {
            return;
        }

        Schema::create('educations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('institution_name');
            $table->string('degree')->nullable();
            $table->string('field_of_study')->nullable();
            $table->string('grade')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('currently_studying')->default(false);
            $table->text('description')->nullable();
            $table->json('activities')->nullable();
            $table->json('achievements')->nullable();
            $table->string('location')->nullable();
            $table->string('institution_website')->nullable();
            $table->string('institution_logo')->nullable();
            $table->string('degree_type')->nullable();
            $table->string('certificate_url')->nullable();
            $table->integer('sort_order')->default(0);
            $table->string('status')->default('completed');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('educations');
    }
};
