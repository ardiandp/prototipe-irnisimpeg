# DEMO GUIDE — PROTOTIPE SIMPEG IRNIS DEV

## 1. Tujuan Demo

Panduan ini digunakan untuk menunjukkan kemampuan prototipe kepada calon klien. Seluruh akun dan data yang digunakan adalah data sintetis.

## 2. Akun Demo

AI Agent harus membuat akun berikut melalui seeder dan mengisi password demo yang sama untuk seluruh akun non-produksi. Password hanya untuk lingkungan demo lokal dan harus ditampilkan di dokumentasi demo, bukan dianggap aman untuk produksi.

| Role | Email contoh |
|---|---|
| Super Admin | `admin@simpeg-irnis.test` |
| HR Manager | `hr.manager@simpeg-irnis.test` |
| HR Staff | `hr.staff@simpeg-irnis.test` |
| Department Manager | `manager@simpeg-irnis.test` |
| Recruiter | `recruiter@simpeg-irnis.test` |
| Payroll Officer | `payroll@simpeg-irnis.test` |
| Asset Officer | `asset@simpeg-irnis.test` |
| Employee | `employee@simpeg-irnis.test` |

**Password demo:** `password` (didefinisikan di `Database\Seeders\DemoUserSeeder::DEMO_PASSWORD` untuk seluruh 8 akun demo lokal). Jangan digunakan di lingkungan produksi.

## 3. Skenario Demonstrasi

### Skenario A — Dashboard HR
1. Login sebagai HR Manager.
2. Tampilkan ringkasan headcount.
3. Tampilkan distribusi departemen/cabang.
4. Tampilkan ringkasan kehadiran, cuti, rekrutmen, dan kontrak.
5. Buka laporan dari widget dashboard.

### Skenario B — Data Pegawai
1. Buka daftar pegawai.
2. Cari pegawai berdasarkan nama/NIK internal.
3. Filter berdasarkan cabang/departemen/status.
4. Buka detail pegawai.
5. Tunjukkan data personal, pekerjaan, pendidikan, keluarga, dokumen, dan histori.

### Skenario C — Recruitment hingga Onboarding
1. Login sebagai Recruiter.
2. Buka lowongan dan kandidat.
3. Pindahkan kandidat melalui tahapan seleksi.
4. Tandai kandidat sebagai hired.
5. Login sebagai HR Staff.
6. Tunjukkan data pegawai hasil konversi dan checklist onboarding.

### Skenario D — Presensi dan Shift
1. Login sebagai HR Staff.
2. Buka kalender shift.
3. Tampilkan absensi 2–3 bulan.
4. Filter berdasarkan departemen dan periode.
5. Tunjukkan keterlambatan dan rekap.

### Skenario E — Pengajuan Cuti
1. Login sebagai Employee.
2. Ajukan cuti.
3. Login sebagai Department Manager.
4. Proses persetujuan atau penolakan.
5. Login kembali sebagai Employee.
6. Tunjukkan status pengajuan dan saldo demo.

### Skenario F — Lembur
1. Login sebagai Employee.
2. Buat pengajuan lembur.
3. Login sebagai Department Manager.
4. Setujui/ tolak pengajuan.
5. Login sebagai HR Staff atau Payroll Officer.
6. Tampilkan rekap lembur dengan label simulasi.

### Skenario G — Kinerja dan Pelatihan
1. Login sebagai HR Manager.
2. Tampilkan periode dan indikator kinerja.
3. Tampilkan penilaian pegawai.
4. Buka katalog pelatihan dan peserta.
5. Tunjukkan riwayat per pegawai.

### Skenario H — Mutasi/Promosi
1. Login sebagai HR Manager.
2. Buat perubahan jabatan/departemen.
3. Jalankan approval demo bila diaktifkan.
4. Tunjukkan histori sebelum dan sesudah perubahan.

### Skenario I — Dokumen, Disiplin, dan Aset
1. Login sebagai HR Staff untuk dokumen.
2. Tampilkan status kelengkapan dan kedaluwarsa.
3. Login sebagai role berwenang untuk catatan disiplin.
4. Login sebagai Asset Officer.
5. Tunjukkan penyerahan dan pengembalian aset.

### Skenario J — RBAC
1. Login dengan Employee.
2. Pastikan hanya data sendiri yang terlihat.
3. Coba akses URL data pegawai lain; sistem harus menolak.
4. Login Department Manager dan periksa pembatasan data tim.
5. Login Recruiter dan pastikan menu payroll tidak tersedia.
6. Login Super Admin dan tampilkan pengaturan role/permission.

## 4. Checklist Sebelum Demo

- [ ] `php artisan migrate:fresh --seed` berhasil pada database demo (gunakan hanya pada database demo yang aman).
- [ ] Semua akun demo dapat login.
- [ ] Dashboard menampilkan data.
- [ ] Data pegawai dan relasi organisasi tersedia.
- [ ] Data absensi, cuti, lembur, kandidat, training, dan aset tersedia.
- [ ] Alur approval dapat dijalankan.
- [ ] RBAC sudah diuji untuk akses yang diizinkan dan ditolak.
- [ ] Semua 18 modul dapat dibuka sesuai role.
- [ ] Tidak ada error kritis pada skenario utama.
- [ ] Semua fitur simulasi diberi label yang jelas.
- [ ] Backup database demo tersedia sebelum presentasi jika diperlukan.

## 5. Catatan

Skenario dan akun di atas adalah target implementasi. Tandai hanya yang sudah benar-benar diuji sebagai siap demo.
