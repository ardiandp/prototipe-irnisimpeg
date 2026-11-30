<?php

namespace Database\Seeders;

use App\Models\DisciplinaryAction;
use App\Models\Employee;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DisciplinaryActionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = Employee::where('employment_status', 'active')
            ->orderBy('id')
            ->take(20)
            ->get();

        if ($employees->isEmpty()) {
            return;
        }

        $hrUser = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['hr_manager', 'hr_staff', 'superadmin']);
        })->first() ?? User::first();

        $sampleCases = [
            [
                'action_type' => DisciplinaryAction::TYPE_VERBAL_WARNING,
                'violation_category' => 'attendance',
                'severity_level' => DisciplinaryAction::SEVERITY_MINOR,
                'description' => 'Terlambat hadir lebih dari 5 kali berturut-turut pada bulan berjalan tanpa keterangan izin sah.',
                'penalty_details' => 'Teguran lisan tercatat dan penandatanganan komitmen kehadiran tepat waktu.',
                'incident_date' => Carbon::now()->subMonths(4)->subDays(3)->format('Y-m-d'),
                'start_date' => Carbon::now()->subMonths(4)->format('Y-m-d'),
                'end_date' => Carbon::now()->subMonths(1)->format('Y-m-d'),
                'status' => DisciplinaryAction::STATUS_EXPIRED,
                'follow_up_notes' => 'Pegawai telah menunjukkan perbaikan kedisiplinan jam datang.',
            ],
            [
                'action_type' => DisciplinaryAction::TYPE_WRITTEN_WARNING_1,
                'violation_category' => 'safety',
                'severity_level' => DisciplinaryAction::SEVERITY_MODERATE,
                'description' => 'Tidak mengenakan atribut kerja dan APD lengkap saat berada di area operasional lapangan.',
                'penalty_details' => 'Surat Peringatan I (SP-1) dengan masa berlaku 6 bulan dan kewajiban mentoring K3.',
                'incident_date' => Carbon::now()->subMonths(2)->subDays(2)->format('Y-m-d'),
                'start_date' => Carbon::now()->subMonths(2)->format('Y-m-d'),
                'end_date' => Carbon::now()->addMonths(4)->format('Y-m-d'),
                'status' => DisciplinaryAction::STATUS_ACTIVE,
                'follow_up_notes' => 'Dalam pemantauan tim kepatuhan K3 cabang.',
            ],
            [
                'action_type' => DisciplinaryAction::TYPE_WRITTEN_WARNING_2,
                'violation_category' => 'attendance',
                'severity_level' => DisciplinaryAction::SEVERITY_SEVERE,
                'description' => 'Tidak hadir bekerja selama 3 hari kerja berturut-turut tanpa pemberitahuan resmi kepada atasan langsung.',
                'penalty_details' => 'Surat Peringatan II (SP-2) diterbitkan beserta pemotongan uang kehadiran sesuai regulasi internal.',
                'incident_date' => Carbon::now()->subMonths(1)->subDays(5)->format('Y-m-d'),
                'start_date' => Carbon::now()->subMonths(1)->format('Y-m-d'),
                'end_date' => Carbon::now()->addMonths(5)->format('Y-m-d'),
                'status' => DisciplinaryAction::STATUS_ACTIVE,
                'follow_up_notes' => 'Konseling SDM pertama telah dilakukan.',
            ],
            [
                'action_type' => DisciplinaryAction::TYPE_WRITTEN_WARNING_1,
                'violation_category' => 'performance',
                'severity_level' => DisciplinaryAction::SEVERITY_MODERATE,
                'description' => 'Gagal menyelesaikan deliverable utama sprint sebanyak 2 kali siklus berturut-turut tanpa eskalasi kendala.',
                'penalty_details' => 'SP-1 dan penyesuaian target performa KPI bulanan.',
                'incident_date' => Carbon::now()->subMonths(5)->subDays(4)->format('Y-m-d'),
                'start_date' => Carbon::now()->subMonths(5)->format('Y-m-d'),
                'end_date' => Carbon::now()->addMonths(1)->format('Y-m-d'),
                'status' => DisciplinaryAction::STATUS_ACTIVE,
                'follow_up_notes' => 'Evaluasi mingguan bersama Project Manager.',
            ],
            [
                'action_type' => DisciplinaryAction::TYPE_SUSPENSION,
                'violation_category' => 'code_of_conduct',
                'severity_level' => DisciplinaryAction::SEVERITY_SEVERE,
                'description' => 'Terlibat perselisihan fisik/perdebatan keras di area kantor cabang yang mengganggu operasional layanan publik.',
                'penalty_details' => 'Skorsing kerja sementara selama 5 hari kalender dan mediasi bipartit.',
                'incident_date' => Carbon::now()->subMonths(3)->subDays(2)->format('Y-m-d'),
                'start_date' => Carbon::now()->subMonths(3)->format('Y-m-d'),
                'end_date' => Carbon::now()->subMonths(2)->format('Y-m-d'),
                'status' => DisciplinaryAction::STATUS_RESOLVED,
                'follow_up_notes' => 'Mediasi bipartit selesai damai dengan surat kesepakatan etika bersama.',
            ],
            [
                'action_type' => DisciplinaryAction::TYPE_WRITTEN_WARNING_3,
                'violation_category' => 'financial',
                'severity_level' => DisciplinaryAction::SEVERITY_SEVERE,
                'description' => 'Menggunakan inventaris kasbon dan sarana perusahaan untuk aktivitas komersial pihak ketiga.',
                'penalty_details' => 'Surat Peringatan III (SP-3) terakhir dan pengawasan intensif kepatuhan serta pengembalian kerugian.',
                'incident_date' => Carbon::now()->subDays(20)->format('Y-m-d'),
                'start_date' => Carbon::now()->subDays(15)->format('Y-m-d'),
                'end_date' => Carbon::now()->addMonths(6)->subDays(15)->format('Y-m-d'),
                'status' => DisciplinaryAction::STATUS_ACTIVE,
                'follow_up_notes' => 'Cicilan pemulihan dana operasional sedang berjalan lancar.',
            ],
            [
                'action_type' => DisciplinaryAction::TYPE_WRITTEN_WARNING_1,
                'violation_category' => 'performance',
                'severity_level' => DisciplinaryAction::SEVERITY_MINOR,
                'description' => 'Terlambat menyerahkan berkas laporan pertanggungjawaban kas kecil departemen selama dua periode pelaporan berturut-turut.',
                'penalty_details' => 'SP-1 dan wajib menyelesaikan seluruh rekonsiliasi.',
                'incident_date' => Carbon::now()->subMonths(3)->subDays(3)->format('Y-m-d'),
                'start_date' => Carbon::now()->subMonths(3)->format('Y-m-d'),
                'end_date' => Carbon::now()->addMonths(3)->format('Y-m-d'),
                'status' => DisciplinaryAction::STATUS_RESOLVED,
                'follow_up_notes' => 'Rekonsiliasi berkas telah lengkap dan diverifikasi finance.',
            ],
            [
                'action_type' => DisciplinaryAction::TYPE_VERBAL_WARNING,
                'violation_category' => 'code_of_conduct',
                'severity_level' => DisciplinaryAction::SEVERITY_MINOR,
                'description' => 'Meninggalkan meja kerja lebih dari 2 jam saat jam sibuk tanpa izin tertulis dari atasan langsung.',
                'penalty_details' => 'Teguran lisan oleh manajer departemen dan HRD.',
                'incident_date' => Carbon::now()->subMonths(7)->subDays(2)->format('Y-m-d'),
                'start_date' => Carbon::now()->subMonths(7)->format('Y-m-d'),
                'end_date' => Carbon::now()->subMonths(1)->format('Y-m-d'),
                'status' => DisciplinaryAction::STATUS_EXPIRED,
                'follow_up_notes' => 'Masa berlaku teguran telah berakhir.',
            ],
            [
                'action_type' => DisciplinaryAction::TYPE_WRITTEN_WARNING_1,
                'violation_category' => 'attendance',
                'severity_level' => DisciplinaryAction::SEVERITY_MINOR,
                'description' => 'Tidak melakukan check-in / check-out mandiri pada sistem selama 4 hari dalam sepekan tanpa justifikasi.',
                'penalty_details' => 'SP-1 dan peringatan administratif kepatuhan presensi.',
                'incident_date' => Carbon::now()->subMonths(1)->subDays(3)->format('Y-m-d'),
                'start_date' => Carbon::now()->subMonths(1)->format('Y-m-d'),
                'end_date' => Carbon::now()->addMonths(5)->format('Y-m-d'),
                'status' => DisciplinaryAction::STATUS_ACTIVE,
                'follow_up_notes' => 'Edukasi penggunaan mobile attendance telah diberikan.',
            ],
            [
                'action_type' => DisciplinaryAction::TYPE_DEMOTION_PENALTY,
                'violation_category' => 'code_of_conduct',
                'severity_level' => DisciplinaryAction::SEVERITY_SEVERE,
                'description' => 'Gagal mengawasi protokol kepatuhan operasional tim cabang sehingga menimbulkan kerugian audit regulasi.',
                'penalty_details' => 'Sanksi demosi jabatan struktural dari supervisor ke staf senior dengan evaluasi per 6 bulan.',
                'incident_date' => Carbon::now()->subMonths(2)->subDays(5)->format('Y-m-d'),
                'start_date' => Carbon::now()->subMonths(2)->format('Y-m-d'),
                'end_date' => Carbon::now()->addMonths(10)->format('Y-m-d'),
                'status' => DisciplinaryAction::STATUS_ACTIVE,
                'follow_up_notes' => 'Dalam periode transisi tugas operasional baru.',
            ],
            [
                'action_type' => DisciplinaryAction::TYPE_WRITTEN_WARNING_2,
                'violation_category' => 'code_of_conduct',
                'severity_level' => DisciplinaryAction::SEVERITY_MODERATE,
                'description' => 'Menolak melaksanakan penugasan supervisi lapangan yang telah dijadwalkan secara resmi oleh kepala cabang.',
                'penalty_details' => 'Penerbitan SP-2 dan konseling kedisiplinan SDM.',
                'incident_date' => Carbon::now()->subDays(28)->format('Y-m-d'),
                'start_date' => Carbon::now()->subDays(25)->format('Y-m-d'),
                'end_date' => Carbon::now()->addMonths(5)->addDays(5)->format('Y-m-d'),
                'status' => DisciplinaryAction::STATUS_ACTIVE,
                'follow_up_notes' => 'Telah menyetujui jadwal penugasan pengganti.',
            ],
            [
                'action_type' => DisciplinaryAction::TYPE_VERBAL_WARNING,
                'violation_category' => 'code_of_conduct',
                'severity_level' => DisciplinaryAction::SEVERITY_MINOR,
                'description' => 'Tidak mengenakan seragam kerja resmi pada hari operasional pelayanan pelanggan.',
                'penalty_details' => 'Teguran lisan dan pengingat tata tertib seragam korporat.',
                'incident_date' => Carbon::now()->subMonths(8)->subDays(1)->format('Y-m-d'),
                'start_date' => Carbon::now()->subMonths(8)->format('Y-m-d'),
                'end_date' => Carbon::now()->subMonths(2)->format('Y-m-d'),
                'status' => DisciplinaryAction::STATUS_EXPIRED,
                'follow_up_notes' => 'Pegawai konsisten mengenakan seragam sesuai regulasi.',
            ],
        ];

        foreach ($sampleCases as $idx => $case) {
            $employee = $employees[$idx % $employees->count()];
            $letterNum = sprintf('SP/%s/%s/%04d', Carbon::parse($case['start_date'])->format('Ym'), strtoupper(substr($case['action_type'], 0, 3)), $idx + 1);

            DisciplinaryAction::create([
                'employee_id' => $employee->id,
                'action_type' => $case['action_type'],
                'letter_number' => $letterNum,
                'incident_date' => $case['incident_date'],
                'start_date' => $case['start_date'],
                'end_date' => $case['end_date'],
                'violation_category' => $case['violation_category'],
                'severity_level' => $case['severity_level'],
                'description' => $case['description'],
                'penalty_details' => $case['penalty_details'],
                'status' => $case['status'],
                'follow_up_notes' => $case['follow_up_notes'],
                'authorized_by_user_id' => $hrUser?->id,
                'created_by_user_id' => $hrUser?->id,
            ]);
        }
    }
}
