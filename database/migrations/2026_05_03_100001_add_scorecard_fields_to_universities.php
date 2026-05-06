<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('universities', function (Blueprint $table) {
            $table->unsignedBigInteger('scorecard_id')->nullable()->after('id');
            $table->string('state_province', 50)->nullable()->after('city');
            $table->index('scorecard_id');
        });
    }

    public function down(): void
    {
        Schema::table('universities', function (Blueprint $table) {
            $table->dropIndex(['scorecard_id']);
            $table->dropColumn(['scorecard_id', 'state_province']);
        });
    }
};
