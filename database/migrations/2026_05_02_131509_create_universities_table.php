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
        Schema::create('universities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('country_id')->constrained()->onDelete('cascade');
            $table->string('name_en', 200);
            $table->string('name_ar', 200)->nullable();
            $table->string('slug')->unique();
            $table->string('city', 100);
            $table->string('type'); // public, private, etc.
            $table->integer('qs_ranking')->nullable();
            $table->integer('the_ranking')->nullable();
            $table->integer('founded_year')->nullable();
            $table->integer('student_count')->nullable();
            $table->decimal('acceptance_rate', 5, 2)->nullable();
            $table->string('tuition_range')->nullable(); // e.g. "€500 - €2,000"
            $table->integer('tuition_min')->nullable();
            $table->integer('tuition_max')->nullable();
            $table->string('website_url'); // renamed from website
            $table->string('email')->nullable();
            $table->string('logo_url')->nullable();
            $table->string('cover_image')->nullable();
            $table->text('description')->nullable();
            $table->text('description_ar')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->enum('status', ['draft', 'published', 'rejected'])->default('draft');
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->integer('views_count')->default(0);
            $table->integer('saves_count')->default(0);
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['country_id', 'status']);
            $table->index(['status', 'is_featured']);
            $table->index(['qs_ranking']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('universities');
    }
};
