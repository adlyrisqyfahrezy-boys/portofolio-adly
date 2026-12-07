<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('majors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('short_name', 16);
            $table->string('study_duration', 32)->default('3 tahun');
            $table->string('tagline')->nullable();
            $table->text('summary');
            $table->longText('description');
            $table->json('competencies')->nullable();
            $table->json('supporting_facilities')->nullable();
            $table->json('career_prospects')->nullable();
            $table->text('learning_focus')->nullable();
            $table->text('graduate_output')->nullable();
            $table->unsignedSmallInteger('class_count')->default(0);
            $table->unsignedSmallInteger('total_capacity')->default(0);
            $table->json('class_distribution')->nullable();
            $table->json('special_subjects')->nullable();
            $table->json('general_subjects')->nullable();
            $table->string('portal_url')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('cover_image_path')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('majors');
    }
};
