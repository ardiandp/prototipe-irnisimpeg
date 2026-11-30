<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asset_id')->constrained('assets')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->string('handover_number', 100)->nullable(); // No. BAST Penyerahan
            $table->date('assigned_date'); // Tanggal penyerahan
            $table->string('condition_on_assignment', 30)->default('good'); // Kondisi saat diserahkan
            $table->text('assignment_notes')->nullable(); // Catatan kelengkapan saat penyerahan
            $table->foreignId('assigned_by_user_id')->nullable()->constrained('users')->nullOnDelete();

            // Pengembalian aset
            $table->date('returned_date')->nullable(); // Tanggal pengembalian
            $table->string('return_number', 100)->nullable(); // No. BAST Pengembalian
            $table->string('condition_on_return', 30)->nullable(); // Kondisi saat dikembalikan
            $table->text('return_notes')->nullable(); // Catatan kondisi pengembalian
            $table->foreignId('received_by_user_id')->nullable()->constrained('users')->nullOnDelete();

            $table->string('status', 30)->default('active'); // active (masih dipegang), returned (sudah dikembalikan), lost
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_assignments');
    }
};
