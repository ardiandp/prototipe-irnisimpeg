<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 100);
            $table->time('start_time'); // e.g. 08:00
            $table->time('end_time'); // e.g. 17:00
            $table->unsignedSmallInteger('break_minutes')->default(60);
            $table->boolean('is_night_shift')->default(false);
            $table->string('color', 20)->default('#0d6efd'); // Hex color for calendar
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('holiday_calendars', function (Blueprint $table) {
            $table->id();
            $table->date('holiday_date')->unique();
            $table->string('name', 150);
            $table->string('type', 30)->default('national_holiday'); // national_holiday, collective_leave, company_holiday
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('holiday_calendars');
        Schema::dropIfExists('shifts');
    }
};
