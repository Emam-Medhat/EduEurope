<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');                      // Free, Pro, Elite
            $table->string('slug')->unique();            // free, pro, elite
            $table->text('description')->nullable();
            $table->decimal('price_monthly', 8, 2)->default(0);
            $table->decimal('price_yearly', 8, 2)->default(0);
            $table->string('currency', 3)->default('USD');
            $table->string('stripe_monthly_price_id')->nullable();
            $table->string('stripe_yearly_price_id')->nullable();
            $table->integer('max_saved_scholarships')->default(5);  // -1 = unlimited
            $table->integer('max_applications')->default(3);        // -1 = unlimited
            $table->integer('max_comparisons')->default(2);
            $table->boolean('has_ai_matcher')->default(false);
            $table->boolean('has_essay_review')->default(false);
            $table->boolean('has_deadline_alerts')->default(false);
            $table->boolean('has_api_access')->default(false);
            $table->boolean('has_priority_support')->default(false);
            $table->integer('api_requests_per_day')->default(0);
            $table->json('features')->nullable();        // Extra features list for display
            $table->string('badge_color')->default('#6B7280'); // Color for UI badge
            $table->string('icon')->default('🆓');
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
