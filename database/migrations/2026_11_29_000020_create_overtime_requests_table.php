<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('overtime_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->date('overtime_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->unsignedSmallInteger('duration_minutes')->default(60);
            $table->decimal('simulated_rate_multiplier', 4, 2)->default(1.50); // e.g. 1.5x / 2.0x
            $table->decimal('simulated_amount', 12, 2)->default(0); // Simulasi kalkulasi payroll lembur
            $table->text('task_description');
            $table->string('status', 30)->default('pending'); // pending, approved, rejected, cancelled
            $table->foreignId('requested_by_user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('overtime_requests');
    }
};
