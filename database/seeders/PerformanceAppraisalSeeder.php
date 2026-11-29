<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\PerformanceAppraisal;
use App\Models\PerformanceAppraisalItem;
use App\Models\PerformancePeriod;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PerformanceAppraisalSeeder extends Seeder
{
    public function run(): void
    {
        $periodS1 = PerformancePeriod::where('name', 'like', '%Semester I 2026%')->with('indicators')->first();
        $periodS2 = PerformancePeriod::where('name', 'like', '%Semester II 2026%')->with('indicators')->first();

        if (! $periodS1 || ! $periodS2) {
            return;
        }

        $activeEmployees = Employee::where('is_active', true)->with('manager')->get();
        if ($activeEmployees->isEmpty()) {
            return;
        }

        // 1. Seed 35 completed appraisals for Semester I 2026
        $s1Employees = $activeEmployees->take(35);
        $s1Indicators = $periodS1->indicators;

        DB::transaction(function () use ($periodS1, $s1Employees, $s1Indicators) {
            foreach ($s1Employees as $idx => $emp) {
                // Deterministic variation based on emp id
                $scoreSeed = ($emp->id * 17 + $idx * 31) % 100;

                if ($scoreSeed < 25) {
                    $baseScore = 4.7;
                    $grade = 'A';
                    $strengths = 'Menunjukkan kepemimpinan tinggi, inisiatif mandiri, dan output kerja melampaui target.';
                    $improvements = 'Dapat dipersiapkan untuk pelatihan leadership dan mentoring anggota tim baru.';
                } elseif ($scoreSeed < 80) {
                    $baseScore = 4.1;
                    $grade = 'B';
                    $strengths = 'Kinerja solid, konsisten mencapai target bulanan, dan koordinasi tim terjalin baik.';
                    $improvements = 'Meningkatkan proaktivitas dalam penyelesaian kendala teknis.';
                } elseif ($scoreSeed < 95) {
                    $baseScore = 3.2;
                    $grade = 'C';
                    $strengths = 'Disiplin hadir baik dan mematuhi SOP kerja.';
                    $improvements = 'Perlu pendampingan untuk peningkatan kecepatan dan ketepatan penyelesaian proyek.';
                } else {
                    $baseScore = 2.6;
                    $grade = 'D';
                    $strengths = 'Memiliki dedikasi kerja yang dapat dikembangkan.';
                    $improvements = 'Dibutuhkan program coaching intensif dan peninjauan kembali beban kerja.';
                }

                $appraisal = PerformanceAppraisal::updateOrCreate(
                    [
                        'performance_period_id' => $periodS1->id,
                        'employee_id' => $emp->id,
                    ],
                    [
                        'evaluator_employee_id' => $emp->manager_id,
                        'status' => PerformanceAppraisal::STATUS_COMPLETED,
                        'self_summary' => "Telah menyelesaikan tugas dan sasaran kerja Semester I 2026 dengan pencapaian optimal.",
                        'manager_summary' => "Evaluasi kinerja berkala telah diverifikasi dan disetujui atasan langsung.",
                        'strengths' => $strengths,
                        'improvements' => $improvements,
                        'self_submitted_at' => Carbon::parse($periodS1->end_date)->subDays(10),
                        'manager_submitted_at' => Carbon::parse($periodS1->end_date)->subDays(3),
                        'completed_at' => Carbon::parse($periodS1->end_date)->subDays(2),
                    ]
                );

                foreach ($s1Indicators as $ind) {
                    $itemSelf = min(5.0, max(1.0, round($baseScore + (sin($ind->id) * 0.3), 1)));
                    $itemMgr = min(5.0, max(1.0, round($baseScore + (cos($ind->id) * 0.2), 1)));

                    PerformanceAppraisalItem::updateOrCreate(
                        [
                            'performance_appraisal_id' => $appraisal->id,
                            'performance_indicator_id' => $ind->id,
                        ],
                        [
                            'weight_percentage' => $ind->pivot->weight_percentage ?? $ind->default_weight,
                            'target_value' => $ind->pivot->target_value ?? $ind->target_value,
                            'actual_value' => ($itemMgr >= 4.0) ? '100%' : '88%',
                            'self_score' => $itemSelf,
                            'self_notes' => 'Tercapai sesuai indikator kerja',
                            'manager_score' => $itemMgr,
                            'manager_notes' => 'Diverifikasi hasil realisasinya',
                        ]
                    );
                }

                $appraisal->recalculateScores();
            }
        });

        // 2. Seed 30 appraisals for Semester II 2026 (Active period)
        // Group: 10 completed, 10 manager_review, 5 self_review, 5 draft
        $s2Employees = $activeEmployees->skip(5)->take(30);
        $s2Indicators = $periodS2->indicators;

        DB::transaction(function () use ($periodS2, $s2Employees, $s2Indicators) {
            foreach ($s2Employees as $i => $emp) {
                if ($i < 10) {
                    $status = PerformanceAppraisal::STATUS_COMPLETED;
                    $selfDone = true;
                    $mgrDone = true;
                } elseif ($i < 20) {
                    $status = PerformanceAppraisal::STATUS_MANAGER_REVIEW;
                    $selfDone = true;
                    $mgrDone = true;
                } elseif ($i < 25) {
                    $status = PerformanceAppraisal::STATUS_SELF_REVIEW;
                    $selfDone = true;
                    $mgrDone = false;
                } else {
                    $status = PerformanceAppraisal::STATUS_DRAFT;
                    $selfDone = false;
                    $mgrDone = false;
                }

                $appraisal = PerformanceAppraisal::updateOrCreate(
                    [
                        'performance_period_id' => $periodS2->id,
                        'employee_id' => $emp->id,
                    ],
                    [
                        'evaluator_employee_id' => $emp->manager_id,
                        'status' => $status,
                        'self_summary' => $selfDone ? 'Evaluasi pencapaian sasaran kerja semester kedua' : null,
                        'manager_summary' => $mgrDone ? 'Review dan evaluasi atasan terhadap KPI yang dicapai' : null,
                        'strengths' => $mgrDone ? 'Komunikasi baik dan tanggap terhadap instruksi atasan' : null,
                        'improvements' => $mgrDone ? 'Tingkatkan manajemen waktu proyek' : null,
                        'self_submitted_at' => $selfDone ? now()->subDays(15) : null,
                        'manager_submitted_at' => $mgrDone ? now()->subDays(5) : null,
                        'completed_at' => ($status === PerformanceAppraisal::STATUS_COMPLETED) ? now()->subDays(2) : null,
                    ]
                );

                foreach ($s2Indicators as $ind) {
                    $itemSelf = $selfDone ? 4.2 : null;
                    $itemMgr = $mgrDone ? 4.0 : null;

                    PerformanceAppraisalItem::updateOrCreate(
                        [
                            'performance_appraisal_id' => $appraisal->id,
                            'performance_indicator_id' => $ind->id,
                        ],
                        [
                            'weight_percentage' => $ind->pivot->weight_percentage ?? $ind->default_weight,
                            'target_value' => $ind->pivot->target_value ?? $ind->target_value,
                            'actual_value' => $selfDone ? '95%' : null,
                            'self_score' => $itemSelf,
                            'self_notes' => $selfDone ? 'Pencapaian sesuai target' : null,
                            'manager_score' => $itemMgr,
                            'manager_notes' => $mgrDone ? 'Kinerja telah ditinjau atasan' : null,
                        ]
                    );
                }

                $appraisal->recalculateScores();
            }
        });
    }
}
