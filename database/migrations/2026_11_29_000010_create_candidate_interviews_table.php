<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidate_interviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('candidates')->cascadeOnDelete();
            $table->foreignId('interviewer_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('interview_type', 50)->default('user'); // hr, user, technical, board
            $table->dateTime('scheduled_at');
            $table->string('location', 150)->nullable(); // e.g. Google Meet, Ruang Rapat Lt 2
            $table->string('status', 30)->default('scheduled'); // scheduled, completed, cancelled
            $table->tinyInteger('rating')->nullable(); // 1 - 5
            $table->string('recommendation', 50)->nullable(); // recommended, consider, not_recommended
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidate_interviews');
    }
};
