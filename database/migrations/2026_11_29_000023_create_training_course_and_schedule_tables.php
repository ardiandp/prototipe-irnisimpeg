<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_courses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('title', 150);
            $table->string('category', 30)->default('technical'); // technical, leadership, soft_skills, compliance
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('provider_type', 30)->default('internal'); // internal, external, online
            $table->string('provider_name', 150)->nullable();
            $table->unsignedSmallInteger('duration_hours')->default(8);
            $table->decimal('cost_per_pax', 12, 2)->default(0);
            $table->text('description')->nullable();
            $table->text('prerequisites')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('training_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_course_id')->constrained('training_courses')->cascadeOnDelete();
            $table->string('batch_code', 30);
            $table->string('trainer_name', 150);
            $table->date('start_date');
            $table->date('end_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->string('location', 150);
            $table->unsignedSmallInteger('max_participants')->default(20);
            $table->string('status', 30)->default('scheduled'); // scheduled, ongoing, completed, cancelled
            $table->text('notes')->nullable();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_schedules');
        Schema::dropIfExists('training_courses');
    }
};
