<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disciplinary_actions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->string('action_type', 30); // verbal_warning, written_warning_1, written_warning_2, written_warning_3, suspension, demotion_penalty
            $table->string('letter_number', 100)->nullable();
            $table->date('incident_date');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('violation_category', 30); // attendance, code_of_conduct, performance, safety, financial
            $table->string('severity_level', 20)->default('minor'); // minor, moderate, severe
            $table->text('description');
            $table->text('penalty_details')->nullable();
            $table->string('status', 30)->default('active'); // active, resolved, expired, cancelled
            $table->text('follow_up_notes')->nullable();
            $table->foreignId('authorized_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disciplinary_actions');
    }
};
