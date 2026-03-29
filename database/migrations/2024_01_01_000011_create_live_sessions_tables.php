<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('live_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('instructor_id')->constrained('users')->onDelete('cascade');
            $table->dateTime('session_date');
            $table->integer('duration')->default(60); // بالدقائق
            $table->string('meeting_url')->nullable();
            $table->string('recording_url')->nullable();
            $table->integer('max_attendees')->default(50);
            $table->integer('current_attendees')->default(0);
            $table->enum('required_level', ['beginner', 'intermediate', 'advanced'])->default('intermediate');
            $table->boolean('is_free')->default(false);
            $table->boolean('is_recorded')->default(false);
            $table->enum('status', ['scheduled', 'live', 'completed', 'cancelled'])->default('scheduled');
            $table->timestamps();
        });

        Schema::create('session_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('session_id')->constrained('live_sessions')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamp('registered_at');
            $table->boolean('attended')->default(false);
            $table->timestamp('attended_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('session_registrations');
        Schema::dropIfExists('live_sessions');
    }
};
