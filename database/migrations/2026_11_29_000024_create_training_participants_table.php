<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_schedule_id')->constrained('training_schedules')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->date('registration_date');
            $table->string('status', 30)->default('registered'); // registered, attended, passed, failed, cancelled
            $table->decimal('pre_test_score', 5, 2)->nullable();
            $table->decimal('post_test_score', 5, 2)->nullable();
            $table->unsignedSmallInteger('attendance_percentage')->nullable();
            $table->string('certificate_number', 100)->nullable();
            $table->string('certificate_path')->nullable();
            $table->unsignedTinyInteger('feedback_rating')->nullable(); // 1 - 5
            $table->text('feedback_notes')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('registered_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(
                ['training_schedule_id', 'employee_id'],
                'training_sch_emp_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_participants');
    }
};
