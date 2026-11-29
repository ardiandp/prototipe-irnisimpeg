<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offboarding_checklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->string('reason', 50)->default('resigned'); // resigned, contract_end, terminated, retired, other
            $table->date('notice_date')->nullable();
            $table->date('last_working_date');
            $table->string('status', 30)->default('in_progress'); // in_progress, completed, cancelled
            $table->date('completed_date')->nullable();
            $table->text('notes')->nullable();

            // Exit interview notes
            $table->text('exit_reason_detail')->nullable();
            $table->text('handover_notes')->nullable();
            $table->tinyInteger('overall_experience_rating')->nullable(); // 1 - 5
            $table->boolean('eligible_for_rehire')->default(true);
            $table->timestamps();
        });

        Schema::create('offboarding_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offboarding_checklist_id')->constrained('offboarding_checklists')->cascadeOnDelete();
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('category', 50)->default('Asset & Fasilitas'); // Asset & Fasilitas, Akses Akun & IT, Administrasi & Payroll, Handover Tugas
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->date('due_date')->nullable();
            $table->string('status', 30)->default('pending'); // pending, completed, waived
            $table->timestamp('completed_at')->nullable();
            $table->foreignId('completed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offboarding_tasks');
        Schema::dropIfExists('offboarding_checklists');
    }
};
