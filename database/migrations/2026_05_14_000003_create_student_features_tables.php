<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Student academic profile
        if (!Schema::hasTable('student_profiles')) {
            Schema::create('student_profiles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('phone')->nullable();
                $table->date('date_of_birth')->nullable();
                $table->string('gender')->nullable();
                $table->string('nationality')->nullable();
                $table->string('country_of_residence')->nullable();
                $table->string('city')->nullable();
                $table->string('education_level')->nullable();
                $table->string('current_university')->nullable();
                $table->string('field_of_study')->nullable();
                $table->decimal('gpa', 4, 2)->nullable();
                $table->string('gpa_scale')->default('4.0');
                $table->year('graduation_year')->nullable();
                $table->json('languages')->nullable();
                $table->json('test_scores')->nullable();
                $table->text('statement_of_purpose')->nullable();
                $table->string('linkedin_url')->nullable();
                $table->string('portfolio_url')->nullable();
                $table->json('preferred_countries')->nullable();
                $table->json('preferred_fields')->nullable();
                $table->integer('profile_completion')->default(0);
                $table->timestamps();
            });
        }

        // Saved Universities (skip if already exists)
        if (!Schema::hasTable('saved_universities')) {
            Schema::create('saved_universities', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('university_id')->constrained()->onDelete('cascade');
                $table->text('notes')->nullable();
                $table->timestamps();
                $table->unique(['user_id', 'university_id']);
            });
        }

        // Deadline Tracker
        if (!Schema::hasTable('deadline_reminders')) {
            Schema::create('deadline_reminders', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->nullableMorphs('trackable');
                $table->string('title');
                $table->date('deadline_date');
                $table->string('type')->default('scholarship');
                $table->boolean('is_completed')->default(false);
                $table->boolean('notify_1_week')->default(true);
                $table->boolean('notify_3_days')->default(true);
                $table->boolean('notify_1_day')->default(true);
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        // Notifications
        if (!Schema::hasTable('user_notifications')) {
            Schema::create('user_notifications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('type');
                $table->string('title');
                $table->text('body');
                $table->string('icon')->nullable();
                $table->string('action_url')->nullable();
                $table->timestamp('read_at')->nullable();
                $table->json('data')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('user_notifications');
        Schema::dropIfExists('deadline_reminders');
        Schema::dropIfExists('saved_universities');
        Schema::dropIfExists('student_profiles');
    }
};
