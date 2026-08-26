<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add new university portal columns (skip any that already exist)
        Schema::table('universities', function (Blueprint $table) {
            $columns = Schema::getColumnListing('universities');

            if (!in_array('portal_email', $columns)) {
                $table->string('portal_email')->nullable()->after('is_verified');
            }
            if (!in_array('portal_password', $columns)) {
                $table->string('portal_password')->nullable()->after('portal_email');
            }
            if (!in_array('subscription_tier', $columns)) {
                $table->string('subscription_tier')->default('free')->after('portal_password');
            }
            if (!in_array('profile_views', $columns)) {
                $table->integer('profile_views')->default(0);
            }
            if (!in_array('leads_count', $columns)) {
                $table->integer('leads_count')->default(0);
            }
            if (!in_array('badge_color', $columns)) {
                $table->string('badge_color')->nullable();
            }
            if (!in_array('verification_badge', $columns)) {
                $table->string('verification_badge')->nullable();
            }
        });

        // University leads (interested students)
        if (!Schema::hasTable('university_leads')) {
            Schema::create('university_leads', function (Blueprint $table) {
                $table->id();
                $table->foreignId('university_id')->constrained()->onDelete('cascade');
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('type')->default('view');
                $table->text('message')->nullable();
                $table->string('status')->default('new');
                $table->timestamp('contacted_at')->nullable();
                $table->timestamps();
            });
        }

        // API Keys for institutional access
        if (!Schema::hasTable('api_keys')) {
            Schema::create('api_keys', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->string('name');
                $table->string('key', 64)->unique();
                $table->string('secret', 128);
                $table->string('plan')->default('basic');
                $table->integer('requests_per_day')->default(100);
                $table->integer('requests_today')->default(0);
                $table->date('requests_reset_date')->nullable();
                $table->timestamp('last_used_at')->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->boolean('is_active')->default(true);
                $table->json('allowed_ips')->nullable();
                $table->json('scopes')->nullable();
                $table->timestamps();
            });
        }

        // AI Match Scores
        if (!Schema::hasTable('ai_match_scores')) {
            Schema::create('ai_match_scores', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('scholarship_id')->constrained()->onDelete('cascade');
                $table->integer('score')->default(0);
                $table->string('grade')->nullable();
                $table->json('matched_criteria')->nullable();
                $table->json('missing_criteria')->nullable();
                $table->text('ai_recommendation')->nullable();
                $table->timestamp('calculated_at');
                $table->timestamps();
                $table->unique(['user_id', 'scholarship_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_match_scores');
        Schema::dropIfExists('api_keys');
        Schema::dropIfExists('university_leads');
        Schema::table('universities', function (Blueprint $table) {
            $columns = Schema::getColumnListing('universities');
            $toDrop = array_intersect(
                ['portal_email', 'portal_password', 'subscription_tier', 'profile_views', 'leads_count', 'badge_color', 'verification_badge'],
                $columns
            );
            if (!empty($toDrop)) {
                $table->dropColumn($toDrop);
            }
        });
    }
};
