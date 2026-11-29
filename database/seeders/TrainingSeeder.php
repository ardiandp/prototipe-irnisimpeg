<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\TrainingCourse;
use App\Models\TrainingSchedule;
use App\Models\User;
use Illuminate\Database\Seeder;

class TrainingSeeder extends Seeder
{
    public function run(): void
    {
        $adminUser = User::where('email', 'admin@simpeg-irnis.test')->first() ?? User::first();
        $departments = Department::all()->keyBy('code');

        // 1. Courses
        $coursesData = [
            [
                'code' => 'TRN-LEAD-01',
                'title' => 'Effective Leadership, Coaching & Performance Management',
                'category' => 'leadership',
                'department_id' => null,
                'provider_type' => 'internal',
                'provider_name' => 'Tim HR Talent Development IRNIS',
                'duration_hours' => 16,
                'cost_per_pax' => 0,
                'description' => 'Program penguatan kapabilitas kepemimpinan manajerial, teknik feedback efektif, dan coaching performa anggota tim.',
                'prerequisites' => 'Staf tingkat supervisor, team lead, dan manajer.',
            ],
            [
                'code' => 'TRN-SAFE-01',
                'title' => 'Sertifikasi K3 Umum & Keselamatan Pabrik Manufaktur',
                'category' => 'compliance',
                'department_id' => $departments['PRD']->id ?? null,
                'provider_type' => 'external',
                'provider_name' => 'Balai K3 & Higiene Industri Nasional',
                'duration_hours' => 24,
                'cost_per_pax' => 1500000,
                'description' => 'Pelatihan standar operasional K3 industri, pencegahan kecelakaan kerja pabrik, dan penanganan tanggap darurat.',
                'prerequisites' => 'Staf operasional produksi, maintenance, dan GA fasilitas.',
            ],
            [
                'code' => 'TRN-IT-01',
                'title' => 'Cloud Architecture, Microservices & Docker Container',
                'category' => 'technical',
                'department_id' => $departments['IT']->id ?? null,
                'provider_type' => 'online',
                'provider_name' => 'Coursera Enterprise & AWS Training Partner',
                'duration_hours' => 40,
                'cost_per_pax' => 750000,
                'description' => 'Pengembangan arsitektur backend modern, orkestrasi container dengan Kubernetes, dan CI/CD pipeline.',
                'prerequisites' => 'Software developer dan DevOps engineer.',
            ],
            [
                'code' => 'TRN-HR-01',
                'title' => 'Strategic HR Business Partner & People Analytics',
                'category' => 'technical',
                'department_id' => $departments['HR']->id ?? null,
                'provider_type' => 'external',
                'provider_name' => 'Indonesia HR Academy',
                'duration_hours' => 16,
                'cost_per_pax' => 1200000,
                'description' => 'Pemanfaatan metrik analitik SDM (turnover, eNPS, flight risk) untuk perumusan kebijakan strategis perusahaan.',
                'prerequisites' => 'Staf HR dan recruiter berpengalaman minimal 1 tahun.',
            ],
            [
                'code' => 'TRN-SOFT-01',
                'title' => 'Professional Communication & Cross-Functional Collaboration',
                'category' => 'soft_skills',
                'department_id' => null,
                'provider_type' => 'internal',
                'provider_name' => 'Internal In-House IRNIS',
                'duration_hours' => 8,
                'cost_per_pax' => 0,
                'description' => 'Keterampilan komunikasi asertif, presentasi bisnis berbobot, dan penyelesaian konflik antar-unit kerja.',
                'prerequisites' => 'Terbuka untuk seluruh staf pegawai.',
            ],
            [
                'code' => 'TRN-SLS-01',
                'title' => 'Consultative Selling & B2B Negotiation Mastery',
                'category' => 'technical',
                'department_id' => $departments['SLS']->id ?? null,
                'provider_type' => 'external',
                'provider_name' => 'Sales Executive Institute',
                'duration_hours' => 16,
                'cost_per_pax' => 1000000,
                'description' => 'Strategi pendekatan solusi ke klien korporat, pemetaan kebutuhan pelanggan B2B, dan negosiasi kontrak.',
                'prerequisites' => 'Account executive dan staf pemasaran/sales.',
            ],
            [
                'code' => 'TRN-FIN-01',
                'title' => 'Corporate Tax Planning & Financial Reporting Update',
                'category' => 'technical',
                'department_id' => $departments['FIN']->id ?? null,
                'provider_type' => 'external',
                'provider_name' => 'Ikatan Akuntan Indonesia (IAI)',
                'duration_hours' => 16,
                'cost_per_pax' => 850000,
                'description' => 'Pembaruan regulasi perpajakan terkini (PPh, PPN) dan standar pelaporan keuangan PSAK.',
                'prerequisites' => 'Staf akuntansi, keuangan, dan payroll.',
            ],
            [
                'code' => 'TRN-WHS-01',
                'title' => 'Warehouse Operations & Inventory Management 4.0',
                'category' => 'technical',
                'department_id' => $departments['WHS']->id ?? null,
                'provider_type' => 'internal',
                'provider_name' => 'Internal Supply Chain Lead IRNIS',
                'duration_hours' => 12,
                'cost_per_pax' => 0,
                'description' => 'Optimalisasi tata letak gudang, sistem barcode/RFID, dan prosedur stock opname tanpa selisih.',
                'prerequisites' => 'Operator dan staf logistik warehouse.',
            ],
        ];

        $courses = [];
        foreach ($coursesData as $c) {
            $courses[$c['code']] = TrainingCourse::updateOrCreate(
                ['code' => $c['code']],
                array_merge($c, ['is_active' => true])
            );
        }

        // 2. Schedules (Batches)
        $schedulesData = [
            [
                'course_code' => 'TRN-SAFE-01',
                'batch_code' => 'BATCH-2026-01',
                'trainer_name' => 'Ir. Agus Wijaya, M.Sc (K3 Spesialis)',
                'start_date' => '2026-03-10',
                'end_date' => '2026-03-12',
                'start_time' => '08:30:00',
                'end_time' => '16:30:00',
                'location' => 'Pusat Workshop K3 Pabrik Surabaya',
                'max_participants' => 25,
                'status' => 'completed',
                'notes' => 'Termasuk sertifikat K3 resmi, rompi safety, dan modul keselamatan.',
            ],
            [
                'course_code' => 'TRN-LEAD-01',
                'batch_code' => 'BATCH-2026-02',
                'trainer_name' => 'Rina Kusuma, S.Psi., MM (HR Manager)',
                'start_date' => '2026-06-15',
                'end_date' => '2026-06-16',
                'start_time' => '09:00:00',
                'end_time' => '17:00:00',
                'location' => 'Ruang Training Utama Gedung Pusat Lt. 3',
                'max_participants' => 20,
                'status' => 'completed',
                'notes' => 'Fasilitas modul kepemimpinan, makan siang, dan sertifikat in-house.',
            ],
            [
                'course_code' => 'TRN-IT-01',
                'batch_code' => 'BATCH-2026-03',
                'trainer_name' => 'Budi Hartono (Senior Tech Lead)',
                'start_date' => '2026-10-01',
                'end_date' => '2026-10-15',
                'start_time' => '13:00:00',
                'end_time' => '17:00:00',
                'location' => 'Lab Komputer IRNIS & Online Zoom Room 1',
                'max_participants' => 15,
                'status' => 'completed',
                'notes' => 'Akses lab cloud AWS dan repositori materi GitHub.',
            ],
            [
                'course_code' => 'TRN-SOFT-01',
                'batch_code' => 'BATCH-2026-04',
                'trainer_name' => 'Dewi Lestari (Internal People Trainer)',
                'start_date' => '2026-11-20',
                'end_date' => '2026-11-21',
                'start_time' => '09:00:00',
                'end_time' => '15:00:00',
                'location' => 'Auditorium Graha IRNIS Jakarta',
                'max_participants' => 30,
                'status' => 'ongoing',
                'notes' => 'Sesi roleplay komunikasi interaktif dan studi kasus tim.',
            ],
            [
                'course_code' => 'TRN-HR-01',
                'batch_code' => 'BATCH-2026-05',
                'trainer_name' => 'Dr. Faisal Rahman (HR Analytics Specialist)',
                'start_date' => '2026-12-05',
                'end_date' => '2026-12-06',
                'start_time' => '09:00:00',
                'end_time' => '17:00:00',
                'location' => 'Ruang Meeting Eksekutif Lt. 2',
                'max_participants' => 20,
                'status' => 'scheduled',
                'notes' => 'Peserta diharapkan membawa laptop untuk praktek dashboard analitik.',
            ],
            [
                'course_code' => 'TRN-SLS-01',
                'batch_code' => 'BATCH-2026-06',
                'trainer_name' => 'Nadia Permata (Sales Manager)',
                'start_date' => '2026-12-15',
                'end_date' => '2026-12-16',
                'start_time' => '09:00:00',
                'end_time' => '17:00:00',
                'location' => 'Ruang Training Kantor Cabang Bandung',
                'max_participants' => 25,
                'status' => 'scheduled',
                'notes' => 'Simulasi presentasi pitch penawaran ke klien korporat.',
            ],
        ];

        foreach ($schedulesData as $s) {
            $course = $courses[$s['course_code']] ?? null;
            if ($course) {
                TrainingSchedule::updateOrCreate(
                    ['batch_code' => $s['batch_code']],
                    [
                        'training_course_id' => $course->id,
                        'trainer_name' => $s['trainer_name'],
                        'start_date' => $s['start_date'],
                        'end_date' => $s['end_date'],
                        'start_time' => $s['start_time'],
                        'end_time' => $s['end_time'],
                        'location' => $s['location'],
                        'max_participants' => $s['max_participants'],
                        'status' => $s['status'],
                        'notes' => $s['notes'],
                        'created_by_user_id' => $adminUser->id,
                    ]
                );
            }
        }
    }
}
