<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('manpower_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number', 30)->unique();
            $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
            $table->foreignId('position_id')->constrained('positions')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('requested_by_user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedSmallInteger('headcount_requested')->default(1);
            $table->string('employment_type', 30)->default('permanent');
            $table->text('justification')->nullable();
            $table->string('status', 30)->default('pending');
            $table->date('target_start_date')->nullable();
            $table->timestamps();
        });

        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('manpower_request_id')->nullable()->constrained('manpower_requests')->nullOnDelete();
            $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
            $table->foreignId('position_id')->constrained('positions')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('code', 30)->unique();
            $table->string('title', 150);
            $table->unsignedSmallInteger('quota')->default(1);
            $table->string('status', 30)->default('open');
            $table->date('published_at')->nullable();
            $table->date('closing_date')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_vacancies');
        Schema::dropIfExists('manpower_requests');
    }
};
