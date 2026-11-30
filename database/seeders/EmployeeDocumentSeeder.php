<?php

namespace Database\Seeders;

use App\Models\DocumentCategory;
use App\Models\Employee;
use App\Models\EmployeeDocument;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class EmployeeDocumentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@simpeg-irnis.test')->first() ?? User::first();
        $employees = Employee::where('is_active', true)->get();
        $categories = DocumentCategory::all()->keyBy('code');

        if ($employees->isEmpty() || $categories->isEmpty()) {
            return;
        }

        $dummyPdfContent = "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n3 0 obj<</Type/Page/MediaBox[0 0 595 842]/Parent 2 0 R/Resources<<>>>>endobj\nxref\n0 4\n0000000000 65535 f \n0000000009 00000 n \n0000000052 00000 n \n0000000101 00000 n \ntrailer<</Size 4/Root 1 0 R>>\nstartxref\n178\n%%EOF";

        // Seed documents for first 15 employees + demo users
        foreach ($employees->take(15) as $idx => $emp) {
            $empDir = "documents/{$emp->employee_number}";

            // 1. KTP (Identitas)
            $ktpCat = $categories['KTP'] ?? null;
            if ($ktpCat) {
                $fileName = "KTP_{$emp->employee_number}.pdf";
                $filePath = "{$empDir}/{$fileName}";
                Storage::disk('local')->put($filePath, $dummyPdfContent);

                EmployeeDocument::updateOrCreate(
                    [
                        'employee_id' => $emp->id,
                        'document_category_id' => $ktpCat->id,
                    ],
                    [
                        'document_number' => $emp->national_id ?? sprintf('3171%012d', $emp->id * 1000 + 123),
                        'title' => "Kartu Tanda Penduduk - {$emp->full_name}",
                        'file_path' => $filePath,
                        'file_name' => $fileName,
                        'file_size' => strlen($dummyPdfContent),
                        'mime_type' => 'application/pdf',
                        'issue_date' => '2020-01-15',
                        'expiry_date' => null, // Seumur hidup
                        'status' => EmployeeDocument::STATUS_VERIFIED,
                        'verification_notes' => 'Telah diverifikasi sesuai NIK e-KTP fisik.',
                        'verified_by_user_id' => $admin?->id,
                        'verified_at' => Carbon::now()->subMonths(6),
                        'uploaded_by_user_id' => $admin?->id,
                    ]
                );
            }

            // 2. NPWP
            $npwpCat = $categories['NPWP'] ?? null;
            if ($npwpCat) {
                $fileName = "NPWP_{$emp->employee_number}.pdf";
                $filePath = "{$empDir}/{$fileName}";
                Storage::disk('local')->put($filePath, $dummyPdfContent);

                EmployeeDocument::updateOrCreate(
                    [
                        'employee_id' => $emp->id,
                        'document_category_id' => $npwpCat->id,
                    ],
                    [
                        'document_number' => sprintf('%02d.%03d.%03d.%1d-%03d.000', rand(10, 99), rand(100, 999), rand(100, 999), rand(1, 9), rand(100, 999)),
                        'title' => "NPWP Pribadi - {$emp->full_name}",
                        'file_path' => $filePath,
                        'file_name' => $fileName,
                        'file_size' => strlen($dummyPdfContent),
                        'mime_type' => 'application/pdf',
                        'issue_date' => '2021-03-10',
                        'expiry_date' => null,
                        'status' => EmployeeDocument::STATUS_VERIFIED,
                        'verification_notes' => 'Nomor NPWP aktif terdaftar di DJP Online.',
                        'verified_by_user_id' => $admin?->id,
                        'verified_at' => Carbon::now()->subMonths(6),
                        'uploaded_by_user_id' => $admin?->id,
                    ]
                );
            }

            // 3. PKWT (Perjanjian Kerja) - Sebagian expiring soon / expired untuk variasi testing
            $pkwtCat = $categories['PKWT'] ?? null;
            if ($pkwtCat) {
                $fileName = "PKWT_{$emp->employee_number}.pdf";
                $filePath = "{$empDir}/{$fileName}";
                Storage::disk('local')->put($filePath, $dummyPdfContent);

                // Set variasi: pegawai ke-1 expiring in 15 days, pegawai ke-2 expired 1 month ago, sisanya masih 1 tahun
                if ($idx === 1) {
                    $expiry = Carbon::now()->addDays(15);
                    $status = EmployeeDocument::STATUS_VERIFIED;
                } elseif ($idx === 2) {
                    $expiry = Carbon::now()->subMonths(1);
                    $status = EmployeeDocument::STATUS_EXPIRED;
                } else {
                    $expiry = Carbon::now()->addMonths(12);
                    $status = EmployeeDocument::STATUS_VERIFIED;
                }

                EmployeeDocument::updateOrCreate(
                    [
                        'employee_id' => $emp->id,
                        'document_category_id' => $pkwtCat->id,
                    ],
                    [
                        'document_number' => sprintf('PKWT/IRNIS/2026/%03d', $emp->id),
                        'title' => "Surat Perjanjian Kerja - {$emp->full_name}",
                        'file_path' => $filePath,
                        'file_name' => $fileName,
                        'file_size' => strlen($dummyPdfContent),
                        'mime_type' => 'application/pdf',
                        'issue_date' => Carbon::now()->subMonths(11)->format('Y-m-d'),
                        'expiry_date' => $expiry->format('Y-m-d'),
                        'status' => $status,
                        'verification_notes' => 'Ditandatangani kedua belah pihak di atas materai.',
                        'verified_by_user_id' => $admin?->id,
                        'verified_at' => Carbon::now()->subMonths(6),
                        'uploaded_by_user_id' => $admin?->id,
                    ]
                );
            }

            // 4. Ijazah (Pendidikan)
            $ijzCat = $categories['IJZ'] ?? null;
            if ($ijzCat && $idx % 2 === 0) {
                $fileName = "IJAZAH_{$emp->employee_number}.pdf";
                $filePath = "{$empDir}/{$fileName}";
                Storage::disk('local')->put($filePath, $dummyPdfContent);

                EmployeeDocument::updateOrCreate(
                    [
                        'employee_id' => $emp->id,
                        'document_category_id' => $ijzCat->id,
                    ],
                    [
                        'document_number' => sprintf('IJZ-PTN-%05d', rand(10000, 99999)),
                        'title' => "Ijazah & Transkrip Sarjana - {$emp->full_name}",
                        'file_path' => $filePath,
                        'file_name' => $fileName,
                        'file_size' => strlen($dummyPdfContent),
                        'mime_type' => 'application/pdf',
                        'issue_date' => '2019-08-25',
                        'expiry_date' => null,
                        'status' => EmployeeDocument::STATUS_VERIFIED,
                        'verification_notes' => 'Terverifikasi pddikti Kemendikbud.',
                        'verified_by_user_id' => $admin?->id,
                        'verified_at' => Carbon::now()->subMonths(5),
                        'uploaded_by_user_id' => $admin?->id,
                    ]
                );
            }

            // 5. Sertifikat Kompetensi
            $sertifCat = $categories['SERTIF'] ?? null;
            if ($sertifCat && $idx % 3 === 0) {
                $fileName = "SERTIF_{$emp->employee_number}.pdf";
                $filePath = "{$empDir}/{$fileName}";
                Storage::disk('local')->put($filePath, $dummyPdfContent);

                EmployeeDocument::updateOrCreate(
                    [
                        'employee_id' => $emp->id,
                        'document_category_id' => $sertifCat->id,
                    ],
                    [
                        'document_number' => sprintf('CERT-BNSP-2026-%04d', rand(1000, 9999)),
                        'title' => "Sertifikasi Profesi Teknis - {$emp->full_name}",
                        'file_path' => $filePath,
                        'file_name' => $fileName,
                        'file_size' => strlen($dummyPdfContent),
                        'mime_type' => 'application/pdf',
                        'issue_date' => '2026-02-10',
                        'expiry_date' => Carbon::now()->addYears(2)->format('Y-m-d'),
                        'status' => EmployeeDocument::STATUS_VERIFIED,
                        'verification_notes' => 'Lisensi sertifikasi terakreditasi Badan Nasional Sertifikasi Profesi.',
                        'verified_by_user_id' => $admin?->id,
                        'verified_at' => Carbon::now()->subMonths(3),
                        'uploaded_by_user_id' => $admin?->id,
                    ]
                );
            }

            // 6. Medical Check Up (Pegawai tertentu status pending/rejected untuk demo)
            $medCat = $categories['MED'] ?? null;
            if ($medCat && $idx === 4) {
                $fileName = "MCU_{$emp->employee_number}.pdf";
                $filePath = "{$empDir}/{$fileName}";
                Storage::disk('local')->put($filePath, $dummyPdfContent);

                EmployeeDocument::updateOrCreate(
                    [
                        'employee_id' => $emp->id,
                        'document_category_id' => $medCat->id,
                    ],
                    [
                        'document_number' => sprintf('MCU-LAB-%04d', rand(1000, 9999)),
                        'title' => "Laporan Hasil MCU Tahunan - {$emp->full_name}",
                        'file_path' => $filePath,
                        'file_name' => $fileName,
                        'file_size' => strlen($dummyPdfContent),
                        'mime_type' => 'application/pdf',
                        'issue_date' => '2026-11-20',
                        'expiry_date' => Carbon::now()->addDays(20)->format('Y-m-d'), // Expiring in 20 days
                        'status' => EmployeeDocument::STATUS_PENDING,
                        'verification_notes' => 'Menunggu review dokter perusahaan.',
                        'verified_by_user_id' => null,
                        'verified_at' => null,
                        'uploaded_by_user_id' => $admin?->id,
                    ]
                );
            }
        }
    }
}
