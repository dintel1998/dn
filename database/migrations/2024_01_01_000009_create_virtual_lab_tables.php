<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('virtual_lab', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('tooth_type')->nullable();
            $table->string('procedure_type');
            $table->enum('difficulty', ['beginner', 'intermediate', 'advanced'])->default('intermediate');
            $table->string('simulation_file'); // WebGL/Unity WebGL
            $table->text('instructions')->nullable();
            $table->integer('estimated_time')->default(30); // بالدقائق
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('simulation_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('simulation_id')->constrained('virtual_lab')->onDelete('cascade');
            $table->integer('score')->default(0);
            $table->integer('completion_time')->default(0); // بالثواني
            $table->json('steps_completed')->nullable();
            $table->boolean('is_completed')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simulation_progress');
        Schema::dropIfExists('virtual_lab');
    }
};
