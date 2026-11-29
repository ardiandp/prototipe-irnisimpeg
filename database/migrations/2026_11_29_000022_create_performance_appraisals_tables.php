<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_appraisals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('performance_period_id')->constrained('performance_periods')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('evaluator_employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->string('status', 30)->default('draft'); // draft, self_review, manager_review, completed
            $table->decimal('self_rating', 4, 2)->nullable();
            $table->decimal('manager_rating', 4, 2)->nullable();
            $table->decimal('final_score', 5, 2)->nullable(); // 0.00 - 100.00
            $table->string('final_grade', 10)->nullable(); // A, B, C, D
            $table->text('self_summary')->nullable();
            $table->text('manager_summary')->nullable();
            $table->text('strengths')->nullable();
            $table->text('improvements')->nullable();
            $table->timestamp('self_submitted_at')->nullable();
            $table->timestamp('manager_submitted_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(
                ['performance_period_id', 'employee_id'],
                'perf_appraisal_emp_unique'
            );
        });

        Schema::create('performance_appraisal_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('performance_appraisal_id')->constrained('performance_appraisals')->cascadeOnDelete();
            $table->foreignId('performance_indicator_id')->constrained('performance_indicators')->cascadeOnDelete();
            $table->unsignedSmallInteger('weight_percentage')->default(20);
            $table->string('target_value', 50)->nullable();
            $table->string('actual_value', 50)->nullable();
            $table->decimal('self_score', 4, 2)->nullable(); // 1.00 - 5.00
            $table->text('self_notes')->nullable();
            $table->decimal('manager_score', 4, 2)->nullable(); // 1.00 - 5.00
            $table->text('manager_notes')->nullable();
            $table->decimal('weighted_score', 5, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_appraisal_items');
        Schema::dropIfExists('performance_appraisals');
    }
};
