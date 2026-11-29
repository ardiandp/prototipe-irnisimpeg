<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_vacancy_id')->constrained('job_vacancies')->cascadeOnDelete();
            $table->string('candidate_number', 30)->unique();
            $table->string('name', 150);
            $table->string('email', 150);
            $table->string('phone', 30)->nullable();
            $table->string('source', 50)->default('Career Site'); // LinkedIn, Referral, Job Fair, dll.
            $table->string('stage', 30)->default('applied'); // applied, screening, interview, offered, hired, rejected
            $table->tinyInteger('rating')->nullable()->default(null); // 1 - 5
            $table->string('expected_salary', 50)->nullable();
            $table->text('notes')->nullable();
            $table->string('resume_path')->nullable();
            $table->date('applied_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
