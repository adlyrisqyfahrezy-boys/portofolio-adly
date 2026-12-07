<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('major_id')->nullable()->constrained('majors')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category', 80);
            $table->string('summary')->nullable();
            $table->text('description')->nullable();
            $table->string('function_note')->nullable();
            $table->string('image_path');
            $table->string('image_alt');
            $table->json('gallery')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};
