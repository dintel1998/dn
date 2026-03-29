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
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->longText('content');
            $table->string('video_url')->nullable();
            $table->enum('video_type', ['uploaded', 'youtube', 'vimeo'])->default('youtube');
            $table->string('video_file')->nullable();
            $table->integer('duration')->default(0); // بالدقائق
            $table->string('thumbnail')->nullable();
            $table->json('attachments')->nullable();
            $table->string('3d_model_url')->nullable();
            $table->boolean('is_free')->default(false);
            $table->enum('required_level', ['beginner', 'intermediate', 'advanced'])->default('beginner');
            $table->integer('view_count')->default(0);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
