<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('3d_models', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('lesson_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('model_file'); // GLB/GLTF
            $table->text('description')->nullable();
            $table->string('thumbnail')->nullable();
            $table->boolean('is_interactive')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('3d_models');
    }
};
