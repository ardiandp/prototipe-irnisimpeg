<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('candidates', function (Blueprint $table) {
            $table->foreignId('hired_employee_id')->nullable()->after('resume_path')->constrained('employees')->nullOnDelete();
            $table->date('hired_date')->nullable()->after('hired_employee_id');
        });
    }

    public function down(): void
    {
        Schema::table('candidates', function (Blueprint $table) {
            $table->dropForeign(['hired_employee_id']);
            $table->dropColumn(['hired_employee_id', 'hired_date']);
        });
    }
};
