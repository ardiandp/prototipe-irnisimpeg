<?php

namespace Database\Seeders;

use App\Models\DocumentCategory;
use Illuminate\Database\Seeder;

class DocumentCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'code' => 'KTP',
                'name' => 'Identitas Diri (KTP / Paspor)',
                'description' => 'Salinan kartu identitas kependudukan resmi pegawai yang masih berlaku.',
                'is_required' => true,
                'has_expiry' => false,
            ],
            [
                'code' => 'NPWP',
                'name' => 'Nomor Pokok Wajib Pajak (NPWP)',
                'description' => 'Bukti nomor pokok wajib pajak untuk administrasi perpajakan PPh 21.',
                'is_required' => true,
                'has_expiry' => false,
            ],
            [
                'code' => 'KK',
                'name' => 'Kartu Keluarga (KK)',
                'description' => 'Salinan kartu keluarga untuk verifikasi status tanggungan dan tunjangan keluarga.',
                'is_required' => true,
                'has_expiry' => false,
            ],
            [
                'code' => 'IJZ',
                'name' => 'Ijazah & Transkrip Pendidikan',
                'description' => 'Ijazah dan transkrip nilai pendidikan formal terakhir yang dilegalisir.',
                'is_required' => true,
                'has_expiry' => false,
            ],
            [
                'code' => 'PKWT',
                'name' => 'Perjanjian Kerja (PKWT / PKWTT)',
                'description' => 'Surat kontrak kerja resmi antara perusahaan dan pegawai dengan masa berlaku.',
                'is_required' => true,
                'has_expiry' => true,
            ],
            [
                'code' => 'NDA',
                'name' => 'Pakta Kerahasiaan (NDA)',
                'description' => 'Perjanjian perlindungan kerahasiaan data dan hak kekayaan intelektual perusahaan.',
                'is_required' => true,
                'has_expiry' => false,
            ],
            [
                'code' => 'SERTIF',
                'name' => 'Sertifikat Profesi & Keahlian',
                'description' => 'Sertifikat lisensi keahlian teknis profesional dari lembaga terakreditasi.',
                'is_required' => false,
                'has_expiry' => true,
            ],
            [
                'code' => 'MED',
                'name' => 'Surat Keterangan Sehat & MCU',
                'description' => 'Hasil pemeriksaan kesehatan berkala dan surat bebas zat adiktif / narkoba.',
                'is_required' => false,
                'has_expiry' => true,
            ],
            [
                'code' => 'BPJS',
                'name' => 'Kartu Kepesertaan BPJS',
                'description' => 'Kartu BPJS Ketenagakerjaan dan BPJS Kesehatan pegawai.',
                'is_required' => false,
                'has_expiry' => false,
            ],
        ];

        foreach ($categories as $cat) {
            DocumentCategory::updateOrCreate(
                ['code' => $cat['code']],
                array_merge($cat, ['is_active' => true])
            );
        }
    }
}
