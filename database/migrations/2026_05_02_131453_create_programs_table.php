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
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('university_id')->nullable();
            $table->string('faculty_en')->nullable();
            $table->string('faculty_ar')->nullable();
            $table->string('name_en');
            $table->string('name_ar')->nullable();
            $table->enum('level', ['BSc', 'MSc', 'PhD', 'Diploma']);
            $table->string('language');
            $table->string('duration');
            $table->decimal('tuition', 10, 2)->nullable();
            $table->string('application_url')->nullable();
            $table->timestamps();

            // Indexes
            $table->index(['university_id', 'level']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
