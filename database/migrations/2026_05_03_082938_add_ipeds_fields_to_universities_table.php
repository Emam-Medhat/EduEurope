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
        Schema::table('universities', function (Blueprint $table) {
            // IPEDS specific fields - only add if they don't exist
            if (!Schema::hasColumn('universities', 'ipeds_id')) {
                $table->string('ipeds_id')->nullable()->unique()->after('id');
            }
            if (!Schema::hasColumn('universities', 'state')) {
                $table->string('state')->nullable()->after('country_id');
            }
            if (!Schema::hasColumn('universities', 'zip_code')) {
                $table->string('zip_code')->nullable()->after('city');
            }
            if (!Schema::hasColumn('universities', 'phone')) {
                $table->string('phone')->nullable()->after('website_url');
            }
            if (!Schema::hasColumn('universities', 'tuition_in_state')) {
                $table->decimal('tuition_in_state', 10, 2)->nullable()->after('student_count');
            }
            if (!Schema::hasColumn('universities', 'tuition_out_state')) {
                $table->decimal('tuition_out_state', 10, 2)->nullable()->after('tuition_in_state');
            }
            if (!Schema::hasColumn('universities', 'tuition_international')) {
                $table->decimal('tuition_international', 10, 2)->nullable()->after('tuition_out_state');
            }
            if (!Schema::hasColumn('universities', 'acceptance_rate')) {
                $table->decimal('acceptance_rate', 5, 2)->nullable()->after('tuition_international');
            }
            if (!Schema::hasColumn('universities', 'graduation_rate')) {
                $table->decimal('graduation_rate', 5, 2)->nullable()->after('acceptance_rate');
            }
            if (!Schema::hasColumn('universities', 'ipeds_data_updated_at')) {
                $table->timestamp('ipeds_data_updated_at')->nullable()->after('updated_at');
            }
            
            // Indexes for performance - only add if they don't exist
            $table->index(['ipeds_id']);
            $table->index(['state']);
            $table->index(['acceptance_rate']);
            $table->index(['graduation_rate']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('universities', function (Blueprint $table) {
            $table->dropIndex(['ipeds_id']);
            $table->dropIndex(['state']);
            $table->dropIndex(['acceptance_rate']);
            $table->dropIndex(['graduation_rate']);
            
            $table->dropColumn([
                'ipeds_id',
                'state',
                'zip_code',
                'phone',
                'email',
                'tuition_in_state',
                'tuition_out_state',
                'tuition_international',
                'acceptance_rate',
                'graduation_rate',
                'ipeds_data_updated_at'
            ]);
        });
    }
};
