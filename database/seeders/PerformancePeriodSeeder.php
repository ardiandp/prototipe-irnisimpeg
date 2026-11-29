<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\PerformanceIndicator;
use App\Models\PerformancePeriod;
use App\Models\User;
use Illuminate\Database\Seeder;

class PerformancePeriodSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('email', 'admin@simpeg-irnis.test')->first() ?? User::first();
        $departments = Department::all()->keyBy('code');

        // 1. Master KPI Indicators
        $indicatorsData = [
            [
                'code' => 'KPI-CORE-01',
                'name' => 'Pencapaian Nilai Core Values IRNIS & Integritas Kerja',
                'category' => 'core',
                'department_id' => null,
                'measurement_unit' => 'rating_scale',
                'target_value' => '>= 4.0',
                'default_weight' => 15,
                'description' => 'Evaluasi penerapan tata nilai perusahaan dan etika kerja profesional.',
            ],
            [
                'code' => 'KPI-CORE-02',
                'name' => 'Tingkat Kedisiplinan & Kepatuhan SOP Perusahaan',
                'category' => 'core',
                'department_id' => null,
                'measurement_unit' => 'percentage',
                'target_value' => '>= 95%',
                'default_weight' => 15,
                'description' => 'Tingkat kehadiran, ketepatan waktu kerja, dan ketaatan terhadap SOP.',
            ],
            [
                'code' => 'KPI-BEH-01',
                'name' => 'Kerjasama Tim, Komunikasi & Kepemimpinan',
                'category' => 'behavioral',
                'department_id' => null,
                'measurement_unit' => 'rating_scale',
                'target_value' => '>= 4.0',
                'default_weight' => 15,
                'description' => 'Kemampuan berkoordinasi lintas divisi dan membangun iklim kerja kolaboratif.',
            ],
            [
                'code' => 'KPI-BEH-02',
                'name' => 'Inisiatif, Problem Solving & Continuous Improvement',
                'category' => 'behavioral',
                'department_id' => null,
                'measurement_unit' => 'rating_scale',
                'target_value' => '>= 4.0',
                'default_weight' => 15,
                'description' => 'Proaktif mencari solusi efisiensi dan perbaikan mutu berkelanjutan.',
            ],
            [
                'code' => 'KPI-IT-01',
                'name' => 'Pencapaian SLA Resolusi Tiket Helpdesk & Bugfix',
                'category' => 'functional',
                'department_id' => $departments['IT']->id ?? null,
                'measurement_unit' => 'percentage',
                'target_value' => '>= 95%',
                'default_weight' => 20,
                'description' => 'Ketepatan penyelesaian gangguan teknis dan tiket dukungan pengguna.',
            ],
            [
                'code' => 'KPI-IT-02',
                'name' => 'Ketersediaan Uptime Infrastruktur Server & Cloud IRNIS',
                'category' => 'functional',
                'department_id' => $departments['IT']->id ?? null,
                'measurement_unit' => 'percentage',
                'target_value' => '>= 99.5%',
                'default_weight' => 20,
                'description' => 'Keandalan operasional sistem produksi dan server database utama.',
            ],
            [
                'code' => 'KPI-HR-01',
                'name' => 'Ketepatan Waktu Pemenuhan Rekrutmen Karyawan Baru',
                'category' => 'functional',
                'department_id' => $departments['HR']->id ?? null,
                'measurement_unit' => 'numeric',
                'target_value' => '<= 30 Hari',
                'default_weight' => 20,
                'description' => 'Time to hire dari persetujuan manpower request hingga onboarding.',
            ],
            [
                'code' => 'KPI-PRD-01',
                'name' => 'Pencapaian Target Output Volume Produksi',
                'category' => 'functional',
                'department_id' => $departments['PRD']->id ?? null,
                'measurement_unit' => 'percentage',
                'target_value' => '>= 98%',
                'default_weight' => 25,
                'description' => 'Realisasi output manufaktur harian terhadap target rencana kerja.',
            ],
            [
                'code' => 'KPI-SLS-01',
                'name' => 'Pencapaian Target Realisasi Revenue & Sales',
                'category' => 'functional',
                'department_id' => $departments['SLS']->id ?? null,
                'measurement_unit' => 'percentage',
                'target_value' => '>= 100%',
                'default_weight' => 30,
                'description' => 'Realisasi omzet penjualan terhadap target kuota triwulanan.',
            ],
        ];

        $indicators = [];
        foreach ($indicatorsData as $ind) {
            $indicators[$ind['code']] = PerformanceIndicator::updateOrCreate(
                ['code' => $ind['code']],
                array_merge($ind, ['is_active' => true])
            );
        }

        // 2. Performance Periods
        $periodsData = [
            [
                'name' => 'Penilaian Kinerja Tahunan 2025',
                'period_type' => 'annual',
                'year' => 2025,
                'start_date' => '2025-01-01',
                'end_date' => '2025-12-31',
                'appraisal_due_date' => '2026-01-15',
                'status' => 'closed',
                'description' => 'Siklus evaluasi performa tahunan seluruh staf dan jajaran manajemen 2025.',
            ],
            [
                'name' => 'Penilaian Kinerja Semester I 2026',
                'period_type' => 'semester',
                'year' => 2026,
                'start_date' => '2026-01-01',
                'end_date' => '2026-06-30',
                'appraisal_due_date' => '2026-07-15',
                'status' => 'closed',
                'description' => 'Evaluasi pencapaian sasaran kerja semester pertama tahun 2026.',
            ],
            [
                'name' => 'Penilaian Kinerja Semester II 2026',
                'period_type' => 'semester',
                'year' => 2026,
                'start_date' => '2026-07-01',
                'end_date' => '2026-12-31',
                'appraisal_due_date' => '2027-01-15',
                'status' => 'active',
                'description' => 'Siklus penilaian kinerja aktif semester kedua 2026 yang sedang berlangsung.',
            ],
            [
                'name' => 'Perencanaan Sasaran Kerja Q1 2027',
                'period_type' => 'quarterly',
                'year' => 2027,
                'start_date' => '2027-01-01',
                'end_date' => '2027-03-31',
                'appraisal_due_date' => '2027-04-15',
                'status' => 'draft',
                'description' => 'Draft perencanaan target kinerja triwulan pertama tahun 2027.',
            ],
        ];

        foreach ($periodsData as $p) {
            $period = PerformancePeriod::updateOrCreate(
                ['name' => $p['name']],
                array_merge($p, ['created_by_user_id' => $adminUser->id])
            );

            // Assign indicators to active & recent periods
            if (in_array($p['status'], ['active', 'closed'], true)) {
                $syncMap = [];
                foreach ($indicators as $ind) {
                    $syncMap[$ind->id] = [
                        'weight_percentage' => $ind->default_weight,
                        'target_value' => $ind->target_value,
                    ];
                }
                $period->indicators()->sync($syncMap);
            }
        }
    }
}
