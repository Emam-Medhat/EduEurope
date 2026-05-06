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
        Schema::create('scholarships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->constrained()->onDelete('cascade');
            $table->foreignId('university_id')->nullable()->constrained()->onDelete('cascade'); // null = country-wide scholarship
            $table->foreignId('degree_id')->constrained()->onDelete('cascade');
            $table->foreignId('program_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('title', 250);
            $table->string('title_ar', 250)->nullable();
            $table->string('slug')->unique();
            $table->string('provider_name', 200); // DAAD, Chevening, Fulbright...
            $table->enum('provider_type', ['government', 'university', 'private', 'ngo', 'international']);
            $table->enum('funding_type', ['full', 'partial', 'tuition_only', 'living_only']);
            $table->boolean('covers_tuition')->default(false);
            $table->boolean('covers_living')->default(false);
            $table->boolean('covers_airfare')->default(false);
            $table->boolean('covers_health_insurance')->default(false);
            $table->boolean('covers_books')->default(false);
            $table->integer('monthly_stipend')->nullable(); // USD
            $table->integer('total_value')->nullable(); // USD total
            $table->json('eligible_nationalities')->nullable(); // ['EG','SA','MA'] or null = all
            $table->enum('gender_requirement', ['any', 'male', 'female'])->default('any');
            $table->tinyInteger('age_min')->nullable();
            $table->tinyInteger('age_max')->nullable();
            $table->decimal('gpa_minimum', 3, 2)->nullable(); // on 4.0 scale
            $table->enum('gpa_scale', ['4.0', '5.0', 'percentage'])->default('4.0');
            $table->boolean('english_required')->default(false);
            $table->decimal('ielts_minimum', 3, 1)->nullable();
            $table->smallInteger('toefl_minimum')->nullable();
            $table->smallInteger('duolingo_minimum')->nullable();
            $table->text('language_waiver_conditions')->nullable();
            $table->text('description')->nullable();
            $table->text('description_ar')->nullable();
            $table->text('requirements_text')->nullable();
            $table->json('documents_required')->nullable();
            $table->date('application_open_date')->nullable();
            $table->date('application_deadline')->nullable();
            $table->boolean('is_rolling_deadline')->default(false);
            $table->smallInteger('duration_months')->nullable();
            $table->boolean('renewable')->default(false);
            $table->text('renewal_conditions')->nullable();
            $table->boolean('interview_required')->default(false);
            $table->tinyInteger('reference_letters_count')->default(0);
            $table->string('application_link'); // REQUIRED, official link
            $table->enum('status', ['draft', 'published', 'expired', 'archived'])->default('draft');
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->tinyInteger('difficulty_level')->nullable(); // 1-5
            $table->string('source_url')->nullable();
            $table->integer('views_count')->default(0);
            $table->integer('saves_count')->default(0);
            $table->timestamp('last_verified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['country_id', 'degree_id', 'status']);
            $table->index(['status', 'funding_type']);
            $table->index(['status', 'application_deadline']);
            $table->index(['is_featured', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholarships');
    }
};
