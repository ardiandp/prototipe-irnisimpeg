<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('career_transitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->string('transition_type', 30); // promotion, mutation, demotion
            $table->string('letter_number', 100)->nullable(); // Nomor SK Keputusan Direksi / HRD
            $table->date('effective_date');

            // Asal (Old)
            $table->foreignId('old_branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('old_department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('old_position_id')->nullable()->constrained('positions')->nullOnDelete();
            $table->foreignId('old_job_grade_id')->nullable()->constrained('job_grades')->nullOnDelete();
            $table->foreignId('old_manager_id')->nullable()->constrained('employees')->nullOnDelete();

            // Tujuan / Baru (New)
            $table->foreignId('new_branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->foreignId('new_department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->foreignId('new_position_id')->nullable()->constrained('positions')->nullOnDelete();
            $table->foreignId('new_job_grade_id')->nullable()->constrained('job_grades')->nullOnDelete();
            $table->foreignId('new_manager_id')->nullable()->constrained('employees')->nullOnDelete();

            $table->text('reason')->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 30)->default('approved'); // pending, approved, cancelled

            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('career_transitions');
    }
};
