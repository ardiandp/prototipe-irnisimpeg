<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_periods', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('period_type', 30)->default('semester'); // annual, semester, quarterly
            $table->unsignedSmallInteger('year');
            $table->date('start_date');
            $table->date('end_date');
            $table->date('appraisal_due_date');
            $table->string('status', 30)->default('draft'); // draft, active, closed
            $table->text('description')->nullable();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('performance_indicators', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 150);
            $table->string('category', 30)->default('functional'); // core, functional, behavioral
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('measurement_unit', 30)->default('percentage'); // percentage, numeric, rating_scale, currency
            $table->string('target_value', 50)->default('100%');
            $table->unsignedSmallInteger('default_weight')->default(20);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('performance_period_indicators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('performance_period_id')->constrained('performance_periods')->cascadeOnDelete();
            $table->foreignId('performance_indicator_id')->constrained('performance_indicators')->cascadeOnDelete();
            $table->unsignedSmallInteger('weight_percentage')->default(20);
            $table->string('target_value', 50)->nullable();
            $table->timestamps();

            $table->unique(
                ['performance_period_id', 'performance_indicator_id'],
                'perf_period_ind_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_period_indicators');
        Schema::dropIfExists('performance_indicators');
        Schema::dropIfExists('performance_periods');
    }
};
