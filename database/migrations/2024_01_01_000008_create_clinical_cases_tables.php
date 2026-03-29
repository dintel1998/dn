<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinical_cases', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->integer('patient_age')->nullable();
            $table->enum('patient_gender', ['male', 'female', 'other'])->nullable();
            $table->text('chief_complaint');
            $table->text('medical_history')->nullable();
            $table->text('dental_history')->nullable();
            $table->json('clinical_images')->nullable();
            $table->json('radiographic_images')->nullable();
            $table->text('diagnosis')->nullable();
            $table->json('treatment_options')->nullable();
            $table->text('recommended_treatment')->nullable();
            $table->text('discussion')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->enum('difficulty_level', ['beginner', 'intermediate', 'advanced'])->default('intermediate');
            $table->boolean('is_published')->default(false);
            $table->integer('view_count')->default(0);
            $table->timestamps();
        });

        Schema::create('case_discussions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_id')->constrained('clinical_cases')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('comment');
            $table->string('attachment')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('case_discussions')->onDelete('cascade');
            $table->boolean('is_approved')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_discussions');
        Schema::dropIfExists('clinical_cases');
    }
};
