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
        Schema::table('countries', function (Blueprint $table) {
            $table->integer('universities_count')->default(0)->after('region');
            $table->integer('scholarships_count')->default(0)->after('universities_count');
            $table->decimal('avg_tuition_fee', 10, 2)->nullable()->after('scholarships_count');
            $table->json('living_cost_estimate')->nullable()->after('avg_tuition_fee');
            $table->text('study_opportunities_summary')->nullable()->after('living_cost_estimate');
        });

        Schema::table('universities', function (Blueprint $table) {
            $table->string('source_url')->nullable()->after('website_url');
            $table->timestamp('last_verified_at')->nullable()->after('source_url');
            $table->json('admission_requirements')->nullable()->after('tuition_max');
        });

        Schema::create('program_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name_en');
            $table->string('name_ar')->nullable();
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->timestamps();
        });

        Schema::table('programs', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('university_id')->constrained('program_categories')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
        });

        Schema::dropIfExists('program_categories');

        Schema::table('universities', function (Blueprint $table) {
            $table->dropColumn(['source_url', 'last_verified_at', 'admission_requirements']);
        });

        Schema::table('countries', function (Blueprint $table) {
            $table->dropColumn(['universities_count', 'scholarships_count', 'avg_tuition_fee', 'living_cost_estimate', 'study_opportunities_summary']);
        });
    }
};
