<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\TrainingParticipant;
use App\Models\TrainingSchedule;
use App\Models\User;
use Illuminate\Database\Seeder;

class TrainingParticipantSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@simpeg-irnis.test')->first() ?? User::first();
        $employees = Employee::where('is_active', true)->get();

        if ($employees->isEmpty()) {
            return;
        }

        $schedules = TrainingSchedule::with('course')->get()->keyBy('batch_code');

        if ($schedules->isEmpty()) {
            return;
        }

        // BATCH-2026-01 (K3 Umum - Completed)
        if (isset($schedules['BATCH-2026-01'])) {
            $sch = $schedules['BATCH-2026-01'];
            // Target PRD or WHS or general
            $pool = $employees->filter(fn ($e) => in_array($e->department?->code, ['PRD', 'WHS']))->values();
            if ($pool->count() < 12) {
                $pool = $employees->take(15);
            } else {
                $pool = $pool->take(14);
            }

            $certSeq = 1;
            foreach ($pool as $idx => $emp) {
                $isFailed = ($idx === 13); // 1 orang failed untuk variasi
                $preScore = rand(50, 68);
                $postScore = $isFailed ? rand(52, 58) : rand(75, 96);
                $status = $isFailed ? TrainingParticipant::STATUS_FAILED : TrainingParticipant::STATUS_PASSED;
                $certNumber = $isFailed ? null : sprintf('CERT/K3/2026/%03d', $certSeq++);
                $rating = $isFailed ? 3 : rand(4, 5);

                TrainingParticipant::updateOrCreate(
                    [
                        'training_schedule_id' => $sch->id,
                        'employee_id' => $emp->id,
                    ],
                    [
                        'registration_date' => '2026-02-20',
                        'status' => $status,
                        'attendance_percentage' => $isFailed ? 66.67 : 100.0,
                        'pre_test_score' => $preScore,
                        'post_test_score' => $postScore,
                        'certificate_number' => $certNumber,
                        'feedback_rating' => $rating,
                        'feedback_notes' => $isFailed
                            ? 'Materi cukup padat dan perlu pengulangan di bagian simulasi tanggap darurat.'
                            : 'Pelatihan sangat aplikatif untuk standar keselamatan di lantai pabrik. Instruktur berpengalaman.',
                        'notes' => $isFailed ? 'Perlu remedial modul proteksi kebakaran.' : 'Lulus ujian sertifikasi K3 dengan baik.',
                        'registered_by_user_id' => $admin?->id,
                    ]
                );
            }
        }

        // BATCH-2026-02 (Leadership - Completed)
        if (isset($schedules['BATCH-2026-02'])) {
            $sch = $schedules['BATCH-2026-02'];
            // Supervisors / managers or any employees
            $pool = $employees->skip(3)->take(12)->values();
            $certSeq = 1;
            foreach ($pool as $idx => $emp) {
                $preScore = rand(60, 72);
                $postScore = rand(82, 98);
                $certNumber = sprintf('CERT/LEAD/2026/%03d', $certSeq++);

                TrainingParticipant::updateOrCreate(
                    [
                        'training_schedule_id' => $sch->id,
                        'employee_id' => $emp->id,
                    ],
                    [
                        'registration_date' => '2026-05-25',
                        'status' => TrainingParticipant::STATUS_PASSED,
                        'attendance_percentage' => 100.0,
                        'pre_test_score' => $preScore,
                        'post_test_score' => $postScore,
                        'certificate_number' => $certNumber,
                        'feedback_rating' => rand(4, 5),
                        'feedback_notes' => 'Roleplay coaching tim sangat membuka wawasan cara memberikan umpan balik konstruktif.',
                        'notes' => 'Aktif dalam diskusi studi kasus kepemimpinan tim.',
                        'registered_by_user_id' => $admin?->id,
                    ]
                );
            }
        }

        // BATCH-2026-03 (Cloud & Docker - Completed)
        if (isset($schedules['BATCH-2026-03'])) {
            $sch = $schedules['BATCH-2026-03'];
            $pool = $employees->filter(fn ($e) => $e->department?->code === 'IT')->values();
            if ($pool->count() < 8) {
                $pool = $employees->skip(10)->take(8)->values();
            } else {
                $pool = $pool->take(8);
            }

            $certSeq = 1;
            foreach ($pool as $idx => $emp) {
                $preScore = rand(55, 75);
                $postScore = rand(80, 95);
                $certNumber = sprintf('CERT/CLD/2026/%03d', $certSeq++);

                TrainingParticipant::updateOrCreate(
                    [
                        'training_schedule_id' => $sch->id,
                        'employee_id' => $emp->id,
                    ],
                    [
                        'registration_date' => '2026-09-18',
                        'status' => TrainingParticipant::STATUS_PASSED,
                        'attendance_percentage' => 100.0,
                        'pre_test_score' => $preScore,
                        'post_test_score' => $postScore,
                        'certificate_number' => $certNumber,
                        'feedback_rating' => 5,
                        'feedback_notes' => 'Hands-on lab AWS dan Docker sangat membantu arsitektur sistem baru SIMPEG.',
                        'notes' => 'Menyelesaikan seluruh lab praktikum microservices tepat waktu.',
                        'registered_by_user_id' => $admin?->id,
                    ]
                );
            }
        }

        // BATCH-2026-04 (Professional Communication - Ongoing)
        if (isset($schedules['BATCH-2026-04'])) {
            $sch = $schedules['BATCH-2026-04'];
            $pool = $employees->skip(15)->take(10)->values();
            foreach ($pool as $idx => $emp) {
                $isAttended = ($idx % 2 === 0);
                TrainingParticipant::updateOrCreate(
                    [
                        'training_schedule_id' => $sch->id,
                        'employee_id' => $emp->id,
                    ],
                    [
                        'registration_date' => '2026-11-10',
                        'status' => $isAttended ? TrainingParticipant::STATUS_ATTENDED : TrainingParticipant::STATUS_REGISTERED,
                        'attendance_percentage' => $isAttended ? 85.0 : null,
                        'pre_test_score' => rand(60, 75),
                        'post_test_score' => null, // Sedang berlangsung
                        'certificate_number' => null,
                        'feedback_rating' => null,
                        'feedback_notes' => null,
                        'notes' => 'Sesi hari ke-2 dijadwalkan besok.',
                        'registered_by_user_id' => $admin?->id,
                    ]
                );
            }
        }

        // BATCH-2026-05 (Consultative Selling - Scheduled)
        if (isset($schedules['BATCH-2026-05'])) {
            $sch = $schedules['BATCH-2026-05'];
            $pool = $employees->filter(fn ($e) => $e->department?->code === 'SLS')->values();
            if ($pool->count() < 6) {
                $pool = $employees->skip(20)->take(6)->values();
            } else {
                $pool = $pool->take(6);
            }

            foreach ($pool as $emp) {
                TrainingParticipant::updateOrCreate(
                    [
                        'training_schedule_id' => $sch->id,
                        'employee_id' => $emp->id,
                    ],
                    [
                        'registration_date' => '2026-11-25',
                        'status' => TrainingParticipant::STATUS_REGISTERED,
                        'attendance_percentage' => null,
                        'pre_test_score' => null,
                        'post_test_score' => null,
                        'certificate_number' => null,
                        'feedback_rating' => null,
                        'feedback_notes' => null,
                        'notes' => 'Pendaftaran diajukan oleh Kepala Divisi Sales.',
                        'registered_by_user_id' => $admin?->id,
                    ]
                );
            }
        }

        // BATCH-2026-06 (Corporate Tax Planning - Scheduled)
        if (isset($schedules['BATCH-2026-06'])) {
            $sch = $schedules['BATCH-2026-06'];
            $pool = $employees->filter(fn ($e) => $e->department?->code === 'FIN')->values();
            if ($pool->count() < 5) {
                $pool = $employees->skip(25)->take(5)->values();
            } else {
                $pool = $pool->take(5);
            }

            foreach ($pool as $emp) {
                TrainingParticipant::updateOrCreate(
                    [
                        'training_schedule_id' => $sch->id,
                        'employee_id' => $emp->id,
                    ],
                    [
                        'registration_date' => '2026-11-26',
                        'status' => TrainingParticipant::STATUS_REGISTERED,
                        'attendance_percentage' => null,
                        'pre_test_score' => null,
                        'post_test_score' => null,
                        'certificate_number' => null,
                        'feedback_rating' => null,
                        'feedback_notes' => null,
                        'notes' => 'Pendaftaran program sertifikasi pajak tahunan.',
                        'registered_by_user_id' => $admin?->id,
                    ]
                );
            }
        }
    }
}
