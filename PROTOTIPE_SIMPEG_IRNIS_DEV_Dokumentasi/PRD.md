# PRODUCT REQUIREMENTS DOCUMENT
# PROTOTIPE SIMPEG IRNIS DEV

**Versi:** 1.0  
**Status:** Baseline pengembangan prototipe  
**Platform:** Web application  
**Target pengguna:** Perusahaan swasta lintas industri

---

## 1. Ringkasan Produk

Prototipe SIMPEG IRNIS DEV adalah aplikasi web untuk mendemonstrasikan pengelolaan data dan proses kepegawaian perusahaan secara terintegrasi. Sistem dirancang untuk kebutuhan perusahaan swasta, bukan sistem administrasi kepegawaian ASN.

Prototipe menampilkan siklus utama karyawan sejak perencanaan kebutuhan, rekrutmen, penerimaan, pengelolaan data, kehadiran, cuti, kinerja, pelatihan, mutasi/promosi, hingga terminasi.

### 1.1 Tujuan

- Memperlihatkan konsep produk SIMPEG IRNIS DEV kepada calon klien.
- Menunjukkan proses HR yang saling terhubung melalui data dummy.
- Menyediakan antarmuka yang cukup matang untuk presentasi dan uji coba.
- Memvalidasi navigasi, kebutuhan modul, dan alur kerja sebelum pengembangan produk produksi.

### 1.2 Batasan

Ini adalah prototipe. Tidak ditargetkan untuk:
- Penggunaan data pegawai nyata.
- Perhitungan payroll legal/komersial yang siap produksi.
- Integrasi langsung dengan mesin fingerprint/biometrik.
- Integrasi bank, BPJS, pajak, ERP, atau sistem eksternal.
- Infrastruktur high availability, disaster recovery, dan hardening produksi.
- Multi-tenant SaaS. Setiap demo menggunakan satu lingkungan perusahaan contoh.

Fitur yang belum terintegrasi harus diberi label **Simulasi Demo** atau **Belum Terintegrasi**.

## 2. Keputusan Teknologi dan UI

| Area | Keputusan |
|---|---|
| Framework | Laravel 13 |
| Bahasa | PHP 8.3+ (ikuti persyaratan Laravel 13 pada environment) |
| Database | SQLite |
| UI framework/theme | AdminLTE 4 existing |
| Lokasi theme | Folder `public/` pada repository |
| Rendering | Laravel Blade |
| Frontend | Komponen AdminLTE 4, Bootstrap dan JavaScript yang sudah tersedia |
| Grafik | Gunakan library yang sudah tersedia; Chart.js bila tersedia |
| Tabel | Plugin existing; DataTables bila tersedia |
| Dummy data | Faker, factories, seeders |
| Testing | PHPUnit atau Pest sesuai konfigurasi proyek |
| Version control | Git, satu commit logis per task |

**Ketentuan penting:** AI Agent wajib menginspeksi isi `public/` terlebih dahulu untuk memastikan struktur AdminLTE 4, file CSS/JS, plugin, dan asset. Jangan mengganti theme, jangan membuat duplikasi asset tanpa alasan, dan jangan mengasumsikan AdminLTE 3.

## 3. Pengguna dan Role

RBAC dibuat proporsional untuk kebutuhan demo. Implementasikan role-permission yang mudah dipahami dan dapat diuji. Gunakan package yang sudah ada jika memang telah terpasang dan cocok; jangan menambah dependensi besar tanpa alasan.

### 3.1 Role prototipe

| Role | Deskripsi |
|---|---|
| Super Admin | Akses penuh aplikasi, pengaturan, role, permission, dan data demo |
| HR Manager | Mengelola proses HR dan melihat laporan HR |
| HR Staff | Administrasi data pegawai dan proses HR yang ditugaskan |
| Department Manager | Melihat data tim dan menyetujui pengajuan tim |
| Recruiter | Mengelola lowongan, kandidat, dan proses seleksi |
| Payroll Officer | Melihat/mengelola data kompensasi demo dan rekap payroll simulasi |
| Asset Officer | Mengelola aset dan penyerahan aset |
| Employee | Mengakses profil sendiri dan Employee Self Service |

### 3.2 Aturan RBAC

- Menu ditampilkan berdasarkan permission.
- Route, controller/action, dan endpoint harus memeriksa permission di server.
- Menyembunyikan menu saja tidak dianggap sebagai otorisasi.
- Employee hanya dapat melihat/mengubah field profil yang diizinkan untuk dirinya sendiri.
- Department Manager dibatasi pada data tim/departemennya untuk fitur yang relevan.
- HR Manager memiliki akses HR luas, tetapi tidak otomatis memperoleh konfigurasi Super Admin.
- Payroll Officer hanya memperoleh akses kompensasi/payroll demo yang diperlukan.
- Recruiter tidak boleh mengakses data personal pegawai yang tidak relevan dengan rekrutmen.
- Super Admin dapat mengelola role/permission dan akun demo.
- Uji akses positif dan negatif untuk setiap role penting.

## 4. Struktur Organisasi Demo

Sediakan struktur contoh yang dapat dikonfigurasi:
- 1 perusahaan contoh.
- 3 cabang/lokasi.
- 8 departemen.
- 20–30 jabatan.
- Beberapa level jabatan/grade.
- 100–150 pegawai dummy.
- Relasi atasan-bawahan dan penempatan departemen yang konsisten.

Contoh departemen: Human Resources, Finance, IT, Production, Warehouse, Sales, Marketing, dan General Affairs.

Jangan mengunci sistem pada satu industri. Nama departemen, lokasi, jabatan, shift, dan kebijakan demo harus dapat disesuaikan melalui master data.

## 5. Modul Produk (18 Modul)

### M01 — Dashboard & Executive Overview
**Tujuan:** Menyajikan ringkasan kondisi SDM.

Fitur:
- Total pegawai aktif/nonaktif.
- Komposisi pegawai per departemen/cabang.
- Ringkasan kehadiran hari ini.
- Ringkasan cuti dan izin menunggu persetujuan.
- Rekrutmen aktif dan kandidat dalam proses.
- Kontrak yang mendekati berakhir.
- Grafik tren headcount dan absensi.
- Aktivitas terbaru.

Kriteria demo: angka dashboard berasal dari data database dan berubah sesuai filter/perubahan data.

### M02 — Master Data Pegawai
Fitur:
- Nomor induk pegawai/NIK internal.
- Identitas dasar dan kontak.
- Foto profil dummy.
- Status kepegawaian dan status aktif.
- Tanggal masuk, masa kerja, jenis hubungan kerja.
- Departemen, cabang, jabatan, atasan, grade.
- Data keluarga, pendidikan, dan riwayat pekerjaan.
- Riwayat perubahan data.
- Pencarian, filter, pagination, detail, tambah, edit, dan perubahan status.

Kriteria demo: data pegawai terhubung ke organisasi dan memiliki halaman detail bertab.

### M03 — Recruitment Management
Fitur:
- Permintaan tenaga kerja.
- Persetujuan kebutuhan tenaga kerja (simulasi workflow).
- Lowongan.
- Data kandidat dan sumber kandidat.
- Tahapan seleksi: screening, interview, test, offering, hired, rejected.
- Jadwal interview dan catatan evaluator.
- Konversi kandidat diterima menjadi data pegawai demo.

Kriteria demo: kandidat dapat berpindah tahap dan kandidat hired dapat dibuat menjadi pegawai tanpa input ulang berlebihan.

### M04 — Onboarding & Offboarding
Fitur:
- Checklist onboarding.
- Dokumen masuk.
- Penugasan perangkat/aset awal.
- Orientasi dan status penyelesaian.
- Checklist offboarding.
- Pengembalian aset.
- Penutupan akses (simulasi).
- Exit reason dan tanggal efektif.

Kriteria demo: status checklist dan progres terlihat; proses exit tidak menghapus riwayat pegawai.

### M05 — Attendance & Presensi
Fitur:
- Rekap kehadiran harian/bulanan.
- Check-in/check-out demo.
- Status hadir, terlambat, pulang cepat, tidak hadir, izin, cuti.
- Koreksi absensi dan alasan.
- Import file dapat berupa simulasi jika belum dibuat.
- Filter pegawai, departemen, cabang, dan tanggal.

Kriteria demo: data absensi dummy 2–3 bulan dapat ditampilkan dan direkap.

### M06 — Shift & Work Schedule
Fitur:
- Master shift.
- Jam mulai/selesai dan toleransi.
- Penugasan shift per pegawai/tim.
- Kalender jadwal.
- Hari libur demo.
- Deteksi jadwal bentrok sederhana.

Kriteria demo: pegawai dapat ditampilkan dalam kalender/daftar shift.

### M07 — Leave & Permission
Fitur:
- Jenis cuti/izin.
- Saldo cuti demo.
- Pengajuan oleh pegawai.
- Persetujuan/penolakan atasan dan/atau HR.
- Lampiran dummy opsional.
- Riwayat pengajuan dan status.
- Kalender cuti tim.

Kriteria demo: pengajuan Employee dapat diproses oleh approver yang berwenang dan saldo demo diperbarui secara konsisten.

### M08 — Performance Management
Fitur:
- Periode penilaian.
- KPI/indikator dan target demo.
- Penilaian pegawai.
- Self assessment.
- Penilaian atasan.
- Skor dan ringkasan hasil.
- Catatan evaluasi dan tindak lanjut.

Kriteria demo: satu siklus penilaian dapat diperlihatkan dari periode sampai hasil.

### M09 — Training & Development
Fitur:
- Katalog pelatihan.
- Jadwal dan penyelenggara.
- Peserta.
- Kehadiran pelatihan.
- Hasil/evaluasi.
- Sertifikat dummy.
- Riwayat pelatihan per pegawai.

Kriteria demo: pelatihan dapat dibuat, peserta ditambahkan, dan riwayat tercatat.

### M10 — Career & Organization
Fitur:
- Struktur organisasi.
- Riwayat mutasi departemen/lokasi.
- Promosi/demosi.
- Perubahan jabatan/atasan.
- Perubahan status kepegawaian.
- Riwayat efektif dan dokumen keputusan demo.

Kriteria demo: perubahan organisasi menyimpan histori, bukan menimpa seluruh informasi lama.

### M11 — Employee Document Management
Fitur:
- Kategori dokumen.
- Dokumen pegawai (dummy).
- Tanggal terbit/kedaluwarsa.
- Status kelengkapan.
- Unduh/lihat dokumen sesuai hak akses.
- Peringatan dokumen mendekati kedaluwarsa.

Kriteria demo: akses file dibatasi dan file dummy tersimpan pada lokasi yang sesuai konfigurasi aplikasi, bukan direktori publik tanpa kontrol.

### M12 — Disciplinary Management
Fitur:
- Jenis pelanggaran.
- Catatan kejadian.
- Tanggal dan kronologi.
- Tindak lanjut/sanksi demo.
- Dokumen pendukung dummy.
- Status dan riwayat.

Kriteria demo: catatan disiplin hanya terlihat oleh role berwenang dan tersimpan sebagai histori.

### M13 — Overtime Management
Fitur:
- Pengajuan lembur.
- Tanggal, jam, alasan, dan tugas.
- Persetujuan atasan.
- Realisasi lembur demo.
- Rekap per pegawai/departemen/periode.

Kriteria demo: alur pengajuan dan persetujuan dapat ditampilkan. Perhitungan nominal lembur hanya simulasi, bukan dasar pembayaran resmi.

### M14 — Employee Self Service (ESS)
Fitur:
- Dashboard pegawai.
- Lihat profil sendiri.
- Permintaan perubahan data.
- Pengajuan cuti/izin.
- Pengajuan koreksi absensi.
- Pengajuan lembur.
- Lihat jadwal dan ringkasan kehadiran.
- Lihat dokumen yang diizinkan.
- Notifikasi status pengajuan.

Kriteria demo: Employee tidak dapat mengakses data pegawai lain dengan mengganti URL/ID.

### M15 — Asset Management
Fitur:
- Master aset.
- Kategori dan kode aset.
- Status aset.
- Penyerahan aset kepada pegawai.
- Pengembalian aset.
- Riwayat pemegang aset.
- Kondisi aset.

Kriteria demo: aset dapat diberikan dan dikembalikan dengan histori.

### M16 — HR Analytics & Reports
Fitur:
- Nominatif pegawai.
- Headcount per departemen/cabang/status.
- Rekap kehadiran.
- Rekap cuti dan lembur.
- Rekrutmen.
- Masa kerja dan kontrak.
- Pelatihan dan kinerja.
- Filter periode dan ekspor sederhana bila memungkinkan.

Kriteria demo: laporan menggunakan query database, bukan angka statis yang ditulis di template.

### M17 — Workflow & Approval
Fitur:
- Daftar permintaan dan tugas persetujuan.
- Status draft, submitted, approved, rejected, cancelled.
- Catatan approver.
- Riwayat keputusan.
- Alur persetujuan untuk cuti, lembur, koreksi absensi, rekrutmen, dan perubahan data tertentu.
- Notifikasi in-app sederhana.

Kriteria demo: hanya approver yang sesuai dapat mengambil keputusan dan seluruh keputusan tercatat.

### M18 — System Administration
Fitur:
- Manajemen akun demo.
- Manajemen role dan permission.
- Master data organisasi.
- Jenis cuti, shift, status, kategori dokumen.
- Pengaturan dasar aplikasi.
- Audit log aktivitas penting.
- Pengaturan identitas demo.

Kriteria demo: Super Admin dapat mengelola akun dan hak akses tanpa memberikan akses konfigurasi kepada role lain.

## 6. Proses Bisnis Utama

### 6.1 Recruitment to Employee
1. HR membuat permintaan tenaga kerja.
2. Approver menyetujui/menolak (simulasi).
3. Recruiter membuat lowongan.
4. Kandidat masuk dan melewati tahapan seleksi.
5. Kandidat diputuskan hired.
6. Data kandidat dikonversi menjadi pegawai.
7. HR menjalankan checklist onboarding.

### 6.2 Attendance to Review
1. Data kehadiran demo dibuat melalui seeder/check-in.
2. Sistem mencatat check-in/check-out.
3. HR/pegawai mengajukan koreksi jika diperlukan.
4. Approver memproses koreksi.
5. Rekap kehadiran diperbarui.

### 6.3 Leave Request
1. Employee mengajukan cuti.
2. Sistem memeriksa saldo dan tanggal secara sederhana.
3. Department Manager memutuskan.
4. HR melakukan verifikasi bila diperlukan.
5. Saldo dan kalender cuti diperbarui.
6. Employee melihat status pengajuan.

### 6.4 Overtime Request
1. Employee/HR membuat pengajuan lembur.
2. Department Manager menyetujui/menolak.
3. Realisasi dicatat.
4. Rekap lembur diperbarui.
5. Nilai pembayaran, jika ditampilkan, diberi label simulasi.

### 6.5 Career Movement
1. HR membuat usulan mutasi/promosi.
2. Persetujuan demo dilakukan oleh role terkait.
3. Perubahan efektif diterapkan.
4. Riwayat jabatan/departemen lama tetap tersimpan.
5. Struktur organisasi dan laporan diperbarui.

### 6.6 Offboarding
1. HR memulai proses terminasi.
2. Checklist pengembalian aset dan dokumen dijalankan.
3. Status pegawai diperbarui menjadi nonaktif sesuai tanggal efektif.
4. Akun akses demo dinonaktifkan sesuai kebijakan.
5. Riwayat pegawai tetap dapat ditelusuri oleh role berwenang.

## 7. Data Dummy dan Seeder

Target data awal:
- 1 perusahaan.
- 3 cabang/lokasi.
- 8 departemen.
- 20–30 jabatan.
- 100–150 pegawai.
- 30–50 kandidat.
- 2–3 bulan absensi.
- 30–50 pengajuan cuti/izin.
- 30–50 pengajuan lembur.
- 10–15 pelatihan.
- 50–100 catatan penilaian kinerja.
- Dokumen, aset, mutasi, dan catatan lain secukupnya untuk demo.

Aturan:
- Seluruh data harus sintetis.
- Gunakan factory dan seeder terpisah per domain.
- Gunakan relasi foreign key yang valid.
- Buat data dengan variasi status dan tanggal yang masuk akal.
- Hindari semua data berstatus sama.
- Seeder harus idempotent atau memiliki strategi reset yang terdokumentasi.
- Sediakan akun demo yang jelas pada `DEMO_GUIDE.md`.
- Jangan menaruh password produksi atau secret di repository.

## 8. Navigasi Utama

Rekomendasi sidebar:
1. Dashboard
2. Organisasi
3. Data Pegawai
4. Rekrutmen
5. Onboarding & Offboarding
6. Presensi
7. Shift & Jadwal
8. Cuti & Izin
9. Kinerja
10. Pelatihan
11. Karier & Mutasi
12. Dokumen
13. Disiplin
14. Lembur
15. Employee Self Service
16. Aset
17. Laporan & Analitik
18. Persetujuan
19. Pengaturan Sistem

Menu harus dinamis berdasarkan permission role.

## 9. Kebutuhan Non-Fungsional Prototipe

- Layout responsif untuk desktop dan tablet.
- UI konsisten dengan AdminLTE 4 existing.
- Validasi server-side untuk input penting.
- Pesan sukses/gagal yang jelas.
- Pagination dan filter untuk tabel besar.
- Query efisien untuk dataset demo.
- Otorisasi server-side.
- Audit log untuk perubahan penting.
- Tidak menggunakan data nyata.
- Error kritis tidak boleh muncul pada skenario demo utama.

## 10. Kriteria Penerimaan Global

1. Aplikasi dapat dijalankan mengikuti README.
2. AdminLTE 4 existing digunakan tanpa diganti.
3. Seeder menghasilkan data demo yang saling terhubung.
4. Seluruh 18 modul tersedia pada navigasi/akses yang sesuai.
5. Setiap modul memiliki minimal daftar dan detail; modul transaksional memiliki create/update/status workflow sesuai kebutuhan demo.
6. Role membatasi menu, route, aksi, dan data yang relevan.
7. Pengujian akses negatif memastikan pengguna tidak dapat mengakses data di luar kewenangannya.
8. Alur recruitment-to-employee, leave, attendance correction, overtime, career movement, dan offboarding dapat didemonstrasikan.
9. Dashboard dan laporan mengambil data dari database.
10. Tidak ada integrasi simulasi yang diklaim sebagai integrasi nyata.

## 11. Risiko dan Mitigasi

| Risiko | Mitigasi |
|---|---|
| Struktur AdminLTE 4 berbeda dari asumsi | Inspeksi `/public` pada fase pertama |
| Scope 18 modul terlalu besar | Implementasi bertahap; setiap modul dibuat demo-ready, bukan produksi penuh |
| Data dummy tidak konsisten | Factory, seeder domain, urutan seeding, dan test relasi |
| RBAC hanya menyembunyikan menu | Middleware/policy/gate dan test akses server-side |
| Integrasi belum tersedia | Label simulasi demo dan gunakan data sintetis |
| Aturan payroll berbeda tiap perusahaan | Tidak membuat kalkulasi legal; hanya rekap simulasi |
| Riwayat pegawai hilang | Gunakan status dan histori, hindari hard delete data transaksi |

## 12. Di Luar Cakupan

- Payroll production-grade dan kepatuhan regulasi.
- Perhitungan pajak, BPJS, PPh 21, THR, pesangon secara resmi.
- Konektivitas perangkat fingerprint/face recognition.
- Aplikasi mobile native.
- Integrasi ERP/accounting/bank.
- Multi-tenant SaaS.
- Workflow designer visual kompleks.
- SSO enterprise.
- Infrastruktur produksi dan deployment otomatis multi-customer.
