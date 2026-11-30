<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\CareerTransition;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeChangeLog;
use App\Models\JobGrade;
use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Seeder;

class CareerTransitionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@simpeg-irnis.test')->first() ?? User::first();
        $employees = Employee::where('is_active', true)->with(['branch', 'department', 'position', 'jobGrade', 'manager'])->get();

        if ($employees->count() < 10) {
            return;
        }

        $branches = Branch::all()->keyBy('code');
        $departments = Department::all()->keyBy('code');
        $positions = Position::all()->keyBy('code');
        $grades = JobGrade::all()->keyBy('code');

        $transitionsData = [
            // 1. PROMOSI
            [
                'emp_idx' => 1,
                'type' => CareerTransition::TYPE_PROMOTION,
                'letter' => 'SK/DIR/PRO/2026/001',
                'effective' => '2026-01-15',
                'reason' => 'Promosi kenaikan jenjang atas capaian KPI A dan kepemimpinan proyek digitalisasi SIMPEG.',
                'target_branch' => 'HQ-JKT',
                'target_dept' => 'IT',
                'target_pos' => 'POS-IT-LEAD',
                'target_grade' => 'G4',
            ],
            [
                'emp_idx' => 3,
                'type' => CareerTransition::TYPE_PROMOTION,
                'letter' => 'SK/DIR/PRO/2026/002',
                'effective' => '2026-03-01',
                'reason' => 'Apresiasi performa optimal dalam restrukturisasi talent acquisition dan program retensi pegawai.',
                'target_branch' => 'HQ-JKT',
                'target_dept' => 'HR',
                'target_pos' => 'POS-HR-SPV',
                'target_grade' => 'G3',
            ],
            [
                'emp_idx' => 5,
                'type' => CareerTransition::TYPE_PROMOTION,
                'letter' => 'SK/DIR/PRO/2026/003',
                'effective' => '2026-04-10',
                'reason' => 'Pencapaian melampaui target revenue 130% area Jawa Timur dan akuisisi 12 akun korporat B2B.',
                'target_branch' => 'BR-SBY',
                'target_dept' => 'SLS',
                'target_pos' => 'POS-SLS-MGR',
                'target_grade' => 'G4',
            ],
            [
                'emp_idx' => 7,
                'type' => CareerTransition::TYPE_PROMOTION,
                'letter' => 'SK/DIR/PRO/2026/004',
                'effective' => '2026-06-01',
                'reason' => 'Penguatan kepemimpinan lini produksi pabrik dan pencapaian zero accident selama 365 hari.',
                'target_branch' => 'BR-SBY',
                'target_dept' => 'PRD',
                'target_pos' => 'POS-PRD-SPV',
                'target_grade' => 'G3',
            ],
            [
                'emp_idx' => 9,
                'type' => CareerTransition::TYPE_PROMOTION,
                'letter' => 'SK/DIR/PRO/2026/005',
                'effective' => '2026-07-15',
                'reason' => 'Keberhasilan implementasi otomatisasi sistem pergudangan barcode 4.0 tanpa selisih stok.',
                'target_branch' => 'BR-BDG',
                'target_dept' => 'WHS',
                'target_pos' => 'POS-WHS-SPV',
                'target_grade' => 'G3',
            ],
            [
                'emp_idx' => 11,
                'type' => CareerTransition::TYPE_PROMOTION,
                'letter' => 'SK/DIR/PRO/2026/006',
                'effective' => '2026-08-20',
                'reason' => 'Keunggulan akurasi laporan keuangan konsolidasi dan efisiensi manajemen pajak perusahaan.',
                'target_branch' => 'HQ-JKT',
                'target_dept' => 'FIN',
                'target_pos' => 'POS-FIN-SPV',
                'target_grade' => 'G3',
            ],
            [
                'emp_idx' => 13,
                'type' => CareerTransition::TYPE_PROMOTION,
                'letter' => 'SK/DIR/PRO/2026/007',
                'effective' => '2026-09-01',
                'reason' => 'Promosi dari Senior Software Engineer menjadi Tech Lead Arsitektur Cloud Microservices.',
                'target_branch' => 'HQ-JKT',
                'target_dept' => 'IT',
                'target_pos' => 'POS-IT-LEAD',
                'target_grade' => 'G4',
            ],
            [
                'emp_idx' => 15,
                'type' => CareerTransition::TYPE_PROMOTION,
                'letter' => 'SK/DIR/PRO/2026/008',
                'effective' => '2026-10-15',
                'reason' => 'Kinerja luar biasa dalam negosiasi vendor pengadaan material utama menghemat belanja 15%.',
                'target_branch' => 'HQ-JKT',
                'target_dept' => 'PRD',
                'target_pos' => 'POS-PRD-SPV',
                'target_grade' => 'G3',
            ],

            // 2. MUTASI (HORIZONTAL ROTATION / CABANG)
            [
                'emp_idx' => 2,
                'type' => CareerTransition::TYPE_MUTATION,
                'letter' => 'SK/DIR/MUT/2026/001',
                'effective' => '2026-02-01',
                'reason' => 'Penugasan rotasi ke cabang Surabaya guna pendampingan standardisasi SOP logistik pabrik baru.',
                'target_branch' => 'BR-SBY',
                'target_dept' => 'WHS',
                'target_pos' => null, // Tetap pada posisi setara
                'target_grade' => null,
            ],
            [
                'emp_idx' => 4,
                'type' => CareerTransition::TYPE_MUTATION,
                'letter' => 'SK/DIR/MUT/2026/002',
                'effective' => '2026-03-15',
                'reason' => 'Rotasi lintas cabang dari Bandung ke Kantor Pusat Jakarta untuk integrasi operasional sales regional.',
                'target_branch' => 'HQ-JKT',
                'target_dept' => 'SLS',
                'target_pos' => null,
                'target_grade' => null,
            ],
            [
                'emp_idx' => 6,
                'type' => CareerTransition::TYPE_MUTATION,
                'letter' => 'SK/DIR/MUT/2026/003',
                'effective' => '2026-05-01',
                'reason' => 'Mutasi cabang ke Bandung Barat dalam rangka akselerasi penetrasi pasar ritel Jawa Barat.',
                'target_branch' => 'BR-BDG',
                'target_dept' => 'SLS',
                'target_pos' => null,
                'target_grade' => null,
            ],
            [
                'emp_idx' => 8,
                'type' => CareerTransition::TYPE_MUTATION,
                'letter' => 'SK/DIR/MUT/2026/004',
                'effective' => '2026-06-15',
                'reason' => 'Rotasi fungsional dari administrasi umum ke unit HR Operasional & Hubungan Industrial.',
                'target_branch' => 'HQ-JKT',
                'target_dept' => 'HR',
                'target_pos' => null,
                'target_grade' => null,
            ],
            [
                'emp_idx' => 10,
                'type' => CareerTransition::TYPE_MUTATION,
                'letter' => 'SK/DIR/MUT/2026/005',
                'effective' => '2026-07-01',
                'reason' => 'Pengalihan penugasan teknisi pemeliharaan ke fasilitas cabang Surabaya.',
                'target_branch' => 'BR-SBY',
                'target_dept' => 'PRD',
                'target_pos' => null,
                'target_grade' => null,
            ],
            [
                'emp_idx' => 12,
                'type' => CareerTransition::TYPE_MUTATION,
                'letter' => 'SK/DIR/MUT/2026/006',
                'effective' => '2026-08-01',
                'reason' => 'Penyegaran organisasi dan penguatan fungsi audit internal keuangan di cabang Bandung.',
                'target_branch' => 'BR-BDG',
                'target_dept' => 'FIN',
                'target_pos' => null,
                'target_grade' => null,
            ],
            [
                'emp_idx' => 14,
                'type' => CareerTransition::TYPE_MUTATION,
                'letter' => 'SK/DIR/MUT/2026/007',
                'effective' => '2026-09-15',
                'reason' => 'Mutasi spesialis infrastruktur IT ke data center cadangan Surabaya.',
                'target_branch' => 'BR-SBY',
                'target_dept' => 'IT',
                'target_pos' => null,
                'target_grade' => null,
            ],
            [
                'emp_idx' => 16,
                'type' => CareerTransition::TYPE_MUTATION,
                'letter' => 'SK/DIR/MUT/2026/008',
                'effective' => '2026-10-01',
                'reason' => 'Rotasi divisi operasional gudang pusat ke divisi supply chain planning.',
                'target_branch' => 'HQ-JKT',
                'target_dept' => 'WHS',
                'target_pos' => null,
                'target_grade' => null,
            ],

            // 3. DEMOSI / PENYESUAIAN JENJANG (REALISTIS)
            [
                'emp_idx' => 18,
                'type' => CareerTransition::TYPE_DEMOTION,
                'letter' => 'SK/DIR/DEM/2026/001',
                'effective' => '2026-05-15',
                'reason' => 'Penyesuaian jabatan manajerial menjadi staf fungsional senior atas permohonan pribadi terkait kesehatan keluarga.',
                'target_branch' => 'HQ-JKT',
                'target_dept' => 'PRD',
                'target_pos' => null,
                'target_grade' => 'G2',
            ],
            [
                'emp_idx' => 20,
                'type' => CareerTransition::TYPE_DEMOTION,
                'letter' => 'SK/DIR/DEM/2026/002',
                'effective' => '2026-09-01',
                'reason' => 'Penyesuaian tingkatan kerja setelah hasil evaluasi berkala dan pembinaan performa 2 semester.',
                'target_branch' => 'BR-BDG',
                'target_dept' => 'SLS',
                'target_pos' => null,
                'target_grade' => 'G1',
            ],
        ];

        foreach ($transitionsData as $item) {
            $emp = $employees->get($item['emp_idx']) ?? $employees->first();

            $oldBranchId = $emp->branch_id;
            $oldDeptId = $emp->department_id;
            $oldPosId = $emp->position_id;
            $oldGradeId = $emp->job_grade_id;
            $oldMgrId = $emp->manager_id;

            $newBranchId = isset($item['target_branch']) && isset($branches[$item['target_branch']])
                ? $branches[$item['target_branch']]->id
                : $oldBranchId;

            $newDeptId = isset($item['target_dept']) && isset($departments[$item['target_dept']])
                ? $departments[$item['target_dept']]->id
                : $oldDeptId;

            $newPosId = isset($item['target_pos']) && isset($positions[$item['target_pos']])
                ? $positions[$item['target_pos']]->id
                : $oldPosId;

            $newGradeId = isset($item['target_grade']) && isset($grades[$item['target_grade']])
                ? $grades[$item['target_grade']]->id
                : $oldGradeId;

            $newMgrId = $oldMgrId;

            $transition = CareerTransition::updateOrCreate(
                [
                    'letter_number' => $item['letter'],
                ],
                [
                    'employee_id' => $emp->id,
                    'transition_type' => $item['type'],
                    'effective_date' => $item['effective'],
                    'old_branch_id' => $oldBranchId,
                    'old_department_id' => $oldDeptId,
                    'old_position_id' => $oldPosId,
                    'old_job_grade_id' => $oldGradeId,
                    'old_manager_id' => $oldMgrId,
                    'new_branch_id' => $newBranchId,
                    'new_department_id' => $newDeptId,
                    'new_position_id' => $newPosId,
                    'new_job_grade_id' => $newGradeId,
                    'new_manager_id' => $newMgrId,
                    'reason' => $item['reason'],
                    'notes' => 'Telah melalui verifikasi komite karier HRD dan persetujuan direktur.',
                    'status' => CareerTransition::STATUS_APPROVED,
                    'created_by_user_id' => $admin?->id,
                    'approved_by_user_id' => $admin?->id,
                ]
            );

            // Update pegawai
            $emp->update([
                'branch_id' => $newBranchId,
                'department_id' => $newDeptId,
                'position_id' => $newPosId,
                'job_grade_id' => $newGradeId,
                'manager_id' => $newMgrId,
            ]);

            // Catat log
            EmployeeChangeLog::firstOrCreate(
                [
                    'employee_id' => $emp->id,
                    'event_type' => 'career_' . $item['type'],
                    'summary' => "Keputusan {$transition->type_label} SK: {$transition->letter_number}",
                ],
                [
                    'changed_by_user_id' => $admin?->id,
                    'changes' => [
                        'transition_id' => $transition->id,
                        'transition_type' => $transition->transition_type,
                        'letter_number' => $transition->letter_number,
                        'effective_date' => $transition->effective_date->format('Y-m-d'),
                        'old' => [
                            'branch_id' => $oldBranchId,
                            'department_id' => $oldDeptId,
                            'position_id' => $oldPosId,
                            'job_grade_id' => $oldGradeId,
                        ],
                        'new' => [
                            'branch_id' => $newBranchId,
                            'department_id' => $newDeptId,
                            'position_id' => $newPosId,
                            'job_grade_id' => $newGradeId,
                        ],
                    ],
                    'created_at' => now(),
                ]
            );
        }
    }
}
