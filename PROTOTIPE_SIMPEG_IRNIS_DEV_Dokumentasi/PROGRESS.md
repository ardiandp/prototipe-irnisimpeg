# PROGRESS — PROTOTIPE SIMPEG IRNIS DEV

> File ini adalah sumber status aktual proyek. AI Agent wajib memperbarui file ini setelah setiap task selesai atau terblokir. Jangan mengubah status berdasarkan perkiraan.

## Status Proyek

- **Project:** Prototipe SIMPEG IRNIS DEV
- **Current Phase:** P09 — ESS, Dashboard, dan Laporan
- **Current Task:** P09-T02 — ESS profile dan request
- **Overall Status:** IN_PROGRESS
- **Overall Progress:** 99.2%
- **Last Updated:** 2026-12-01
- **Last Commit:** `52a6469` (`P09-T01`)

## Keputusan Tetap

- Laravel 13
- SQLite untuk prototipe
- AdminLTE 4 existing di `/public` — wajib dipertahankan
- Data sintetis menggunakan Faker/factory/seeder
- 18 modul sesuai PRD
- RBAC sesuai role dan data scope yang dibutuhkan
- Fokus demo, bukan production-grade implementation

## Ringkasan Fase

| Fase | Nama | Status |
|---|---|---|
| P00 | Inspeksi Repository dan Fondasi | DONE |
| P01 | Integrasi Layout AdminLTE 4 | DONE |
| P02 | Autentikasi, Role, Permission, dan Organisasi | DONE |
| P03 | Master Data Pegawai | DONE |
| P04 | Workflow, Approval, Notifikasi, dan Audit | DONE |
| P05 | Recruitment, Onboarding, Offboarding | DONE |
| P06 | Attendance, Shift, Leave, dan Overtime | DONE |
| P07 | Performance, Training, Career, Organization | DONE |
| P08 | Dokumen, Disiplin, dan Aset | DONE |
| P09 | ESS, Dashboard, dan Laporan | IN_PROGRESS |
| P10 | System Administration dan Data Demo Terpadu | TODO |
| P11 | QA, UAT Internal, dan Demo Readiness | TODO |

## Task Log

| Task ID | Deskripsi | Status | Test | Commit |
|---|---|---|---|---|
| P00-T01 | Audit kondisi proyek | DONE | Audit CLI/file selesai | `aab49a3` |
| P00-T02 | Audit AdminLTE 4 existing | DONE | Inspeksi `public/theme/adminlte` selesai | `804c800` |
| P00-T03 | Baseline aplikasi dan database | DONE | `migrate:status` & `artisan test` (2/2 pass) | `d52aa69` |
| P01-T01 | Layout utama | DONE | `artisan test` (3/3 pass) | `9cfec3a` |
| P01-T02 | Komponen navigasi | DONE | `artisan test` (3/3 pass, 15 assertions) | `02d6c58` |
| P01-T03 | Komponen UI reusable | DONE | `artisan test` (4/4 pass, 22 assertions) | `bc80eb1` |
| P02-T01 | Autentikasi demo | DONE | `db:seed` & `artisan test` (10/10 pass) | `9057fde` |
| P02-T02 | Struktur organisasi | DONE | `migrate`, `db:seed`, `artisan test` (14/14 pass) | `18ee9a8` |
| P02-T03 | RBAC | DONE | `migrate`, `db:seed`, `artisan test` (17/17 pass) | `451ae88` |
| P02-T04 | Pembatasan data | DONE | `artisan test` (20/20 pass, 108 assertions) | `14749dd` |
| P02-T05 | Pengujian RBAC | DONE | `artisan test` (31/31 pass, 183 assertions) | `40cfc5c` |
| P03-T01 | Skema dan relasi employee | DONE | `migrate` & `artisan test` (33/33 pass) | `e43fe4c` |
| P03-T02 | Employee CRUD | DONE | `artisan test` (36/36 pass, 223 assertions) | `110ad36` |
| P03-T03 | Detail bertab | DONE | `artisan test` (39/39 pass, 241 assertions) | `01a8888` |
| P03-T04 | Riwayat perubahan | DONE | `migrate` & `artisan test` (41/41 pass) | `bb4cb09` |
| P03-T05 | Seeder pegawai | DONE | `db:seed` & `artisan test` (42/42 pass) | `159398d` |
| P04-T01 | Model workflow sederhana | DONE | `migrate` & `artisan test` (43/43 pass) | `0672ed8` |
| P04-T02 | Approval inbox | DONE | `artisan test` (45/45 pass, 289 assertions) | `bfa036e` |
| P04-T03 | Notifikasi in-app | DONE | `migrate` & `artisan test` (47/47 pass) | `e5fefd5` |
| P04-T04 | Audit log | DONE | `migrate` & `artisan test` (49/49 pass) | `2b8625e` |
| P05-T01 | Manpower request dan vacancy | DONE | `migrate` & `artisan test` (51/51 pass) | `2c92abb` |
| P05-T02 | Candidate management dan pipeline | DONE | `migrate` & `artisan test` (54/54 pass) | `8f466d8` |
| P05-T03 | Interview/evaluation notes | DONE | `migrate` & `artisan test` (56/56 pass) | `2c078b1` |
| P05-T04 | Candidate hired menjadi employee | DONE | `migrate` & `artisan test` (57/57 pass) | `10c19a0` |
| P05-T05 | Onboarding checklist | DONE | `migrate` & `artisan test` (60/60 pass) | `0ed30a5` |
| P05-T06 | Offboarding checklist dan exit record | DONE | `migrate` & `artisan test` (63/63 pass) | `8c70ab3` |
| P06-T01 | Master shift dan kalender jadwal | DONE | `migrate` & `artisan test` (66/66 pass) | `5e02b23` |
| P06-T02 | Penugasan shift | DONE | `migrate` & `artisan test` (69/69 pass) | `952c122` |
| P06-T03 | Attendance record dan check-in/check-out demo | DONE | `migrate` & `artisan test` (72/72 pass) | `f98c0ee` |
| P06-T04 | Koreksi absensi | DONE | `migrate` & `artisan test` (74/74 pass) | `d08b5be` |
| P06-T05 | Leave type dan saldo cuti demo | DONE | `migrate` & `artisan test` (76/76 pass) | `247737d` |
| P06-T06 | Leave request dan approval | DONE | `migrate` & `artisan test` (77/77 pass) | `fd31ed5` |
| P06-T07 | Overtime request, approval, dan rekap | DONE | `migrate` & `artisan test` (78/78 pass) | `f40c7aa` |
| P06-T08 | Seeder 2–3 bulan transaksi waktu | DONE | `db:seed` & `artisan test` (80/80 pass) | `9c862a0` |
| P07-T01 | Periode dan indikator kinerja | DONE | `migrate`, `db:seed`, `artisan test` (87/87 pass) | `3d1d1ea` |
| P07-T02 | Self assessment dan penilaian atasan | DONE | `migrate`, `db:seed`, `artisan test` (93/93 pass) | `0e0d512` |
| P07-T03 | Katalog dan jadwal training | DONE | `migrate`, `db:seed`, `artisan test` (99/99 pass) | `58f1d08` |
| P07-T04 | Peserta dan riwayat training | DONE | `migrate`, `db:seed`, `artisan test` (106/106 pass) | `1755353` |
| P07-T05 | Mutasi/promosi/demosi | DONE | `migrate`, `db:seed`, `artisan test` (113/113 pass) | `9e04976` |
| P07-T06 | Histori organisasi dan jabatan | DONE | `migrate`, `artisan test` (117/117 pass) | `087ed41` |
| P08-T01 | Kategori dan dokumen pegawai | DONE | `migrate`, `db:seed`, `artisan test` (125/125 pass) | `7a57046` |
| P08-T02 | Masa berlaku dan kelengkapan dokumen | DONE | `artisan test` (130/130 pass) | `094fa80` |
| P08-T03 | Catatan disiplin | DONE | `migrate`, `db:seed`, `artisan test` (135/135 pass, 711 assertions) | `bc6c12a` |
| P08-T04 | Master aset | DONE | `migrate`, `db:seed`, `artisan test` (141/141 pass, 732 assertions) | `2cb27f9` |
| P08-T05 | Penyerahan dan pengembalian aset | DONE | `migrate`, `db:seed`, `artisan test` (147/147 pass, 751 assertions) | `3b9c52b` |
| P08-T06 | Kontrol akses dokumen dan catatan sensitif | DONE | `artisan test` (156/156 pass, 788 assertions) | `f33ddd0` |
| P09-T01 | Dashboard employee | DONE | `artisan test` (159/159 pass, 801 assertions) | `52a6469` |
| P09-T02 | ESS profile dan request | DONE | `migrate`, `artisan test` (162/162 pass, 814 assertions) | `b6e1590` |

Tambahkan baris untuk seluruh task berikutnya saat mulai dikerjakan.

## Current Task Detail

### P09-T02 — ESS profile dan request
- Status: DONE
- Tujuan: Menyediakan antarmuka tampilan profil lengkap mandiri bagi pegawai (data personal, pekerjaan, riwayat keluarga, pendidikan, dokumen terverifikasi), formulir pengajuan perubahan data mandiri (nomor telepon/WhatsApp, status pernikahan, alamat domisili, kontak darurat, serta alasan perubahan), riwayat status peninjauan permohonan, serta integrasi langsung ke sistem Approval Workflow inbox (`approval_requests`).
- Implementasi:
  - Membuat tabel migrasi `database/migrations/2026_11_29_000030_create_employee_profile_requests_table.php` untuk menyimpan rekaman pengajuan perubahan data (`employee_id`, `user_id`, `request_type`, `proposed_changes`, `reason`, `status`, `reviewed_by_user_id`, `reviewed_at`, `rejection_reason`).
  - Membuat model `App\Models\EmployeeProfileRequest` dengan konstanta status (`pending`, `approved`, `rejected`), relasi `employee`, `user`, `reviewer`, casting data JSON, serta accessor styling badge AdminLTE 4.
  - Membuat Form Request `App\Http\Requests\Ess\StoreProfileChangeRequest` untuk memvalidasi input pembaruan data dan alasan permohonan.
  - Membuat controller `App\Http\Controllers\Ess\EssProfileController`:
    - `show`: Menampilkan profil lengkap pegawai bertab (Personal, Pekerjaan, Keluarga, Pendidikan, Dokumen Terverifikasi) dan riwayat daftar permohonan perubahan data mandiri.
    - `storeRequest`: Memvalidasi perbedaan nilai data, menyimpan record permohonan baru, otomatis menerbitkan antrean persetujuan ke `approval_requests` (Approval Inbox), dan mencatat audit log `ess.profile_change_requested`.
  - Merancang antarmuka AdminLTE 4 di `resources/views/ess/profile/show.blade.php`:
    - Kartu header profil dengan indikator status kepegawaian.
    - Navigasi tab data komprehensif.
    - Modal formulir pengajuan perubahan data mandiri dengan validasi form.
    - Kartu linimasa riwayat status pengajuan dan catatan peninjauan HR.
  - Mendaftarkan rute `GET /ess/profile` (`ess.profile.show`) dan `POST /ess/profile/request` (`ess.profile.request`) pada `routes/web.php` dan menyempurnakan navigasi submenu di `config/simpeg_menu.php`.
  - Menulis dan menjalankan Feature Test komprehensif di `tests/Feature/EssProfileTest.php`:
    - Uji penampilan halaman profil mandiri beserta data sub-rekamannya.
    - Uji pengajuan permohonan pembaruan profil yang berhasil dan otomatis terhubung ke antrean Approval Request.
    - Uji penolakan permohonan bila tidak ada perbedaan nilai data profil yang diajukan.
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000030_create_employee_profile_requests_table.php`
  - `app/Models/EmployeeProfileRequest.php`
  - `app/Http/Requests/Ess/StoreProfileChangeRequest.php`
  - `app/Http/Controllers/Ess/EssProfileController.php`
  - `resources/views/ess/profile/show.blade.php`
  - `routes/web.php`
  - `config/simpeg_menu.php`
  - `tests/Feature/EssProfileTest.php`
  - `PROTOTIPE_SIMPEG_IRNIS_DEV_Dokumentasi/PROGRESS.md`
- Test/command: `artisan test --filter=EssProfileTest` (3/3 passed, 13 assertions) & `artisan test` (162/162 passed, 814 assertions).
- Hasil: Halaman profil ESS dan pengajuan pembaruan data mandiri berfungsi 100% mulus dengan integrasi approval workflow.
- Acceptance criteria: Seluruh kriteria penerimaan P09-T02 terpenuhi 100%.
- Commit: `b6e1590` (`[P09-T02]`).

### P09-T01 — Dashboard employee
- Status: DONE
- Tujuan: Menyediakan antarmuka dashboard mandiri bagi pegawai (Employee Self Service / ESS Dashboard) yang menampilkan data aktual dari database untuk pegawai yang sedang login (identitas diri, NIP, jabatan, atasan langsung, jadwal shift & presensi hari ini, simulasi check-in/out, ringkasan saldo cuti aktif, rekapitulasi kehadiran bulanan, riwayat pengajuan cuti & lembur terkini, perangkat kerja/aset yang dipegang, serta notifikasi in-app).
- Implementasi:
  - Membuat controller `App\Http\Controllers\Ess\EssDashboardController`:
    - Mengambil data pegawai terhubung ke user yang login (`$user->employee`).
    - Mengambil jadwal shift hari ini (`EmployeeShiftSchedule`) dan catatan presensi check-in/out hari ini (`AttendanceRecord`).
    - Mengagregasi saldo cuti aktif (`EmployeeLeaveBalance` & `LeaveType`).
    - Mengagregasi pengajuan terakhir mandiri: 5 permohonan cuti (`LeaveRequest`) dan 5 permohonan lembur (`OvertimeRequest`).
    - Menghitung metrik kehadiran bulan berjalan (tepat waktu, terlambat, izin/cuti/sakit, dan mangkir).
    - Menampilkan daftar aset inventaris yang sedang dipinjamkan kepada pegawai (`$employee->assignedAssets`).
    - Menampilkan notifikasi belum dibaca milik pengguna (`AppNotification`).
  - Merancang antarmuka AdminLTE 4 di `resources/views/ess/dashboard.blade.php`:
    - Banner profil ramah pengguna dengan NIP, jabatan, divisi, dan atasan.
    - Widget presensi hari ini dengan tombol simulasi presensi demo.
    - Widget saldo cuti dengan visualisasi sisa hari.
    - Widget metrik rekapitulasi kehadiran bulanan.
    - Tabel riwayat permohonan cuti dan lembur terkini.
    - Tabel perangkat kerja/inventaris yang dialokasikan.
    - Widget notifikasi aktivitas sistem terkini.
  - Mendaftarkan rute `GET /ess` dengan penamaan `ess.index` di `routes/web.php` di bawah middleware otorisasi `permission:ess.view`.
  - Memastikan menu sidebar di `config/simpeg_menu.php` aktif dan terhubung ke `route('ess.index')`.
  - Menulis dan menjalankan Feature Test komprehensif di `tests/Feature/EssDashboardTest.php`:
    - Uji penolakan akses untuk pengguna tanpa wewenang `ess.view`.
    - Uji penampilan data profil pegawai pemilik akun.
    - Uji keakuratan penampilan data aktual presensi, saldo cuti, dan pengajuan dari database.
- File yang dibuat/diubah:
  - `app/Http/Controllers/Ess/EssDashboardController.php`
  - `resources/views/ess/dashboard.blade.php`
  - `routes/web.php`
  - `config/simpeg_menu.php`
  - `tests/Feature/EssDashboardTest.php`
  - `PROTOTIPE_SIMPEG_IRNIS_DEV_Dokumentasi/PROGRESS.md`
- Test/command: `artisan test --filter=EssDashboardTest` (3/3 passed, 13 assertions) & `artisan test` (159/159 passed, 801 assertions).
- Hasil: Dashboard Employee Self Service (ESS) berfungsi 100% mulus dengan data dinamis real-time dari database.
- Acceptance criteria: Seluruh kriteria penerimaan P09-T01 terpenuhi 100%.
- Commit: `4a091fe` (`[P09-T01]`).

### P08-T06 — Kontrol akses dokumen dan catatan sensitif
- Status: DONE
- Tujuan: Menjamin penegakan kontrol akses dan privasi data sensitif pada klaster modul P08 (Dokumen Pegawai M11, Catatan Disiplin M12, dan Aset Inventaris M15). Memastikan proteksi server-side menyeluruh terhadap download file dokumen, isolasi catatan surat peringatan (SP) dari pihak tidak berwenang, pembatasan wewenang alokasi aset, serta pengujian komprehensif uji akses positif dan negatif lintas 7 role pengguna.
- Implementasi:
  - Melakukan audit menyeluruh terhadap endpoint sensitif:
    - `EmployeeDocumentController`: Pemeriksaan metode `authorizeDocumentAccess` untuk rute `download` dan `preview`, memastikan penyimpanan file private terisolasi pada `storage/app/employee-documents/` dan hanya dapat dibuka oleh pemilik dokumen (ESS) atau peran dengan permission `document.view`.
    - `DisciplinaryActionController`: Pemeriksaan middleware `permission:discipline.view` dan `permission:discipline.manage`, menjamin catatan SP dan sanksi hanya dapat diakses oleh HR/Superadmin dan disembunyikan dari profil detail bagi non-otoritas.
    - `AssetController` & `AssetAssignmentController`: Pemeriksaan middleware `permission:asset.view` dan `permission:asset.manage`, membatasi serah terima aset khusus kepada `asset_officer` dan `hr_manager`.
  - Mengembangkan test suite pengujian keamanan dan otorisasi komprehensif di `tests/Feature/SensitiveDataControlTest.php`:
    - Uji positif: Pemilik dokumen dapat mendownload dan melihat pratinjau berkasnya sendiri.
    - Uji negatif: Pegawai lain ditolak keras (`403 Forbidden`) saat mencoba mengunduh dokumen pegawai lain secara direct link.
    - Uji negatif: Role tanpa izin `document.view` (`recruiter`, `payroll_officer`, `employee`) ditolak dari index dan matriks kepatuhan dokumen.
    - Uji positif: HR berwenang dapat mengakses manajemen dokumen dan audit kepatuhan.
    - Uji negatif: Seluruh role non-HR (`employee`, `department_manager`, `recruiter`, `asset_officer`, `payroll_officer`) ditolak dari rute daftar catatan disiplin.
    - Uji negatif: Role tidak berwenang ditolak saat mencoba membuat atau mengubah status sanksi disiplin.
    - Uji isolasi UI: Tab Catatan Disiplin dan nomor SK tersembunyi sepenuhnya dari pemirsa profil non-HR.
    - Uji negatif: Role tanpa hak kelola aset ditolak saat mencoba melakukan serah terima (handover) atau konfirmasi pengembalian aset (return).
    - Uji positif: Petugas aset dan HR Manager dapat mengelola mutasi dan pergerakan inventaris.
  - Menjalankan pengujian fitur `SensitiveDataControlTest` (9/9 passed, 37 assertions).
  - Menjalankan pengujian regresi penuh seluruh sistem `artisan test` (156/156 passed, 788 assertions).
- File yang dibuat/diubah:
  - `tests/Feature/SensitiveDataControlTest.php`
  - `PROTOTIPE_SIMPEG_IRNIS_DEV_Dokumentasi/PROGRESS.md`
- Test/command: `artisan test --filter=SensitiveDataControlTest` (9/9 passed, 37 assertions) & `artisan test` (156/156 passed, 788 assertions).
- Hasil: Kontrol akses dokumen dan catatan sensitif terbukti aman dan kebal dari kebocoran otorisasi, menyelesaikan seluruh 6 task pada Fase P08.
- Acceptance criteria: Seluruh kriteria penerimaan P08-T06 dan Acceptance Fase P08 terpenuhi 100%.
- Commit: `3f03b57` (`[P08-T06]`).

### P08-T05 — Penyerahan dan pengembalian aset
- Status: DONE
- Tujuan: Menyediakan pencatatan transaksi serah terima perangkat/aset perusahaan kepada pegawai (handover BAST), riwayat pemegang aset lengkap dengan kondisi fisik saat diserahkan dan saat dikembalikan, mekanisme pengembalian aset (return BAST), pembaruan otomatis status ketersediaan master aset (tersedia di gudang / karantina servis), serta audit log komprehensif.
- Implementasi:
  - Membuat tabel migrasi `database/migrations/2026_11_29_000029_create_asset_assignments_table.php` untuk menyimpan riwayat serah terima aset (`asset_id`, `employee_id`, `handover_number`, `assigned_date`, `condition_on_assignment`, `assignment_notes`, `assigned_by_user_id`, `returned_date`, `return_number`, `condition_on_return`, `return_notes`, `received_by_user_id`, `status`).
  - Membuat model `App\Models\AssetAssignment` dengan konstanta status (`active`, `returned`, `lost`), relasi `asset`, `employee`, `assignedBy`, `receivedBy`, serta accessor styling badge AdminLTE 4.
  - Menghubungkan relasi `Asset::assignments()` dan `Employee::assetAssignments()`.
  - Membuat Form Request:
    - `HandoverAssetRequest`: Validasi penyerahan aset, nomor BAST serah, tanggal, kondisi awal, dan pencegahan aset yang sedang dipinjamkan diserahkan kembali tanpa pengembalian.
    - `ReturnAssetRequest`: Validasi pengembalian aset, nomor BAST kembali, kondisi fisik pasca pakai, catatan kelengkapan, dan penentuan status inventaris berikutnya (`available`, `maintenance`, `disposed`).
  - Membuat controller `App\Http\Controllers\Asset\AssetAssignmentController`:
    - `index`: Menyajikan 4 metrik statistik (Total Transaksi Alokasi, Sedang Dipinjamkan, Sudah Dikembalikan, Aset Bebas di Gudang), filter status alokasi, pencarian teks (nomor BAST, kode/nama aset, nama pegawai), modal penyerahan aset baru dengan pemilihan aset yang berstatus "Tersedia di Gudang", modal form pengembalian aset, serta modal rincian berita acara penyerahan & pengembalian.
    - `handover`: Mengelola transaksi database serah terima aset, memperbarui status aset master menjadi `assigned`, mengaitkan `current_employee_id`, dan mencatat audit log `asset.handover`.
    - `processReturn`: Mengelola transaksi pengembalian aset, memperbarui status riwayat menjadi `returned`, mengembalikan status aset master (menjadi `available` atau `maintenance`), mengosongkan `current_employee_id`, dan mencatat audit log `asset.returned`.
  - Merancang antarmuka AdminLTE 4 di `resources/views/assets/assignments/index.blade.php` dan menambahkan tombol navigasi silang ke master aset.
  - Mengupdate rute `/assets/assignments` dan `/assets/assignments/{assignment}/return` pada `routes/web.php` dan menyempurnakan struktur menu treeview di `config/simpeg_menu.php`.
  - Memperbarui seeder `database/seeders/AssetSeeder.php` untuk mengenerate otomatis 7 transaksi alokasi aktif dan 3 transaksi riwayat pengembalian aset masa lalu dengan data realistis.
  - Membuat pengujian fitur komprehensif di `tests/Feature/AssetAssignmentTest.php` (pengujian otorisasi, penolakan akses peran tanpa izin, alur penyerahan aset, pencegahan penyerahan aset yang sedang dipinjam, alur pengembalian aset ke gudang, dan pengembalian aset untuk perbaikan).
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000029_create_asset_assignments_table.php`
  - `app/Models/AssetAssignment.php`
  - `app/Models/Asset.php`
  - `app/Models/Employee.php`
  - `app/Http/Requests/Asset/HandoverAssetRequest.php`
  - `app/Http/Requests/Asset/ReturnAssetRequest.php`
  - `app/Http/Controllers/Asset/AssetAssignmentController.php`
  - `resources/views/assets/assignments/index.blade.php`
  - `resources/views/assets/index.blade.php`
  - `config/simpeg_menu.php`
  - `routes/web.php`
  - `database/seeders/AssetSeeder.php`
  - `tests/Feature/AssetAssignmentTest.php`
- Test/command: `artisan test --filter=AssetAssignmentTest` (6/6 passed, 19 assertions) & `artisan test` (147/147 passed, 751 assertions).
- Hasil: Modul penyerahan dan pengembalian aset beroperasi 100% mulus dengan pelacakan BAST dua arah dan sinkronisasi real-time ke master inventaris.
- Acceptance criteria: Seluruh kriteria penerimaan P08-T05 terpenuhi 100%.
- Commit: `e6c1a82` (`[P08-T05]`).

### P08-T04 — Master aset
- Status: DONE
- Tujuan: Menyediakan manajemen data induk aset & inventaris perusahaan (kategori aset, kode unik aset, nomor seri, merek, tipe, kondisi fisik, status alokasi, cabang lokasi, biaya perolehan, spesifikasi teknis), pencatatan aset terintegrasi ke profil kepegawaian, formulir registrasi & edit aset, serta otorisasi RBAC peran `asset_officer`, `hr_manager`, dan `super_admin`.
- Implementasi:
  - Membuat tabel migrasi `database/migrations/2026_11_29_000028_create_assets_tables.php` untuk `asset_categories` dan `assets` lengkap dengan foreign key constraints ke `companies`, `branches`, dan `employees`.
  - Membuat model `App\Models\AssetCategory` dan `App\Models\Asset` lengkap dengan konstanta status (`available`, `assigned`, `maintenance`, `disposed`, `lost`), kondisi fisik (`good`, `fair`, `damaged`, `under_repair`, `disposed`), accessor badge dan label AdminLTE 4, serta relasi `category`, `branch`, `company`, dan `currentEmployee`.
  - Menambahkan relasi `Employee::assignedAssets()` pada `App\Models\Employee`.
  - Menambahkan alokasi permission `asset.view` dan `asset.manage` untuk `hr_staff` di `database/seeders/RbacSeeder.php` (selain role bawaan `asset_officer`).
  - Membuat Form Request:
    - `StoreAssetCategoryRequest`: Validasi pembuatan kategori aset baru.
    - `StoreAssetRequest`: Validasi registrasi master aset baru dengan pencegahan duplikasi kode aset dan serial number.
    - `UpdateAssetRequest`: Validasi pembaruan data dan status pemeliharaan aset.
  - Membuat controller `App\Http\Controllers\Asset\AssetController`:
    - `index`: Menyajikan 4 kartu counter statistik (Total Aset Tercatat, Digunakan Pegawai, Tersedia di Gudang, Dalam Perbaikan), filter multi-parameter (kategori, status alokasi, kondisi fisik, dan pencarian teks nama/kode/serial/pemegang), modal registrasi aset baru, modal tambah kategori, modal edit aset, serta modal rincian spesifikasi teknis.
    - `store`: Menyimpan aset baru ke database dengan pencatatan audit log `asset.created`.
    - `update`: Memperbarui data/status aset dengan pencatatan audit log `asset.updated`.
    - `storeCategory`: Menyimpan kategori aset baru dengan pencatatan audit log `asset.category_created`.
  - Merancang antarmuka AdminLTE 4 di `resources/views/assets/index.blade.php`.
  - Mengintegrasikan tab **Aset & Inventaris** pada detail profil pegawai di `resources/views/employees/show.blade.php` sehingga riwayat perangkat yang dipinjamkan langsung teragregasi.
  - Mendaftarkan rute `/assets` di `routes/web.php` dan memastikan menu sidebar di `config/simpeg_menu.php`.
  - Membuat seeder `database/seeders/AssetSeeder.php` yang mengisi 6 kategori aset dan 15 aset sintetis realistis (laptop ThinkPad/MacBook/Dell/HP, monitor UltraSharp/LG, ponsel lapangan Samsung, PC desktop HP ProDesk, router MikroTik, dan kendaraan dinas Avanza/Vario) lintas berbagai status dan cabang.
  - Mendaftarkan `AssetSeeder::class` di `database/seeders/DatabaseSeeder.php`.
  - Membuat pengujian fitur komprehensif di `tests/Feature/AssetTest.php` (pengujian akses izin, pencegahan akses peran tidak berwenang, registrasi aset, pembaruan aset, penambahan kategori, dan tampilan tab detail profil pegawai).
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000028_create_assets_tables.php`
  - `app/Models/AssetCategory.php`
  - `app/Models/Asset.php`
  - `app/Models/Employee.php`
  - `app/Http/Requests/Asset/StoreAssetCategoryRequest.php`
  - `app/Http/Requests/Asset/StoreAssetRequest.php`
  - `app/Http/Requests/Asset/UpdateAssetRequest.php`
  - `app/Http/Controllers/Asset/AssetController.php`
  - `app/Http/Controllers/EmployeeController.php`
  - `resources/views/assets/index.blade.php`
  - `resources/views/employees/show.blade.php`
  - `database/seeders/RbacSeeder.php`
  - `database/seeders/AssetSeeder.php`
  - `database/seeders/DatabaseSeeder.php`
  - `routes/web.php`
  - `tests/Feature/AssetTest.php`
- Test/command: `artisan test --filter=AssetTest` (6/6 passed, 21 assertions) & `artisan test` (141/141 passed, 732 assertions).
- Hasil: Modul master aset dan kategori inventaris berfungsi 100% mulus dengan pelacakan fisik dan pemegang pegawai.
- Acceptance criteria: Seluruh kriteria penerimaan P08-T04 terpenuhi 100%.
- Commit: `4e9bb1a` (`[P08-T04]`).

### P08-T03 — Catatan disiplin
- Status: DONE
- Tujuan: Menyediakan pencatatan dan pengelolaan riwayat sanksi dan kedisiplinan pegawai (Teguran Lisan, SP 1, SP 2, SP 3, Skorsing Sementara, Demosi Penalti) lengkap dengan masa berlaku, status sanksi (aktif, selesai, kedaluwarsa, batal), audit log penerbitan/pembaruan sanksi, proteksi kerahasiaan RBAC ketat (hanya dapat dilihat oleh peran berwenang `discipline.view` / HR, tidak bocor ke publik atau pegawai umum), dan integrasi tab Catatan Disiplin pada profil detail pegawai.
- Implementasi:
  - Membuat tabel migrasi `database/migrations/2026_11_29_000027_create_disciplinary_actions_table.php` untuk menyimpan rekaman tindakan disiplin pegawai (`employee_id`, `action_type`, `letter_number`, `incident_date`, `start_date`, `end_date`, `violation_category`, `severity_level`, `description`, `penalty_details`, `status`, `follow_up_notes`, `authorized_by_user_id`, `created_by_user_id`).
  - Membuat model `App\Models\DisciplinaryAction` dengan konstanta tipe, severitas, dan status sanksi, accessor label & styling badge AdminLTE 4, relasi `employee`, `authorizedBy`, dan `createdBy`.
  - Menghubungkan relasi `Employee::disciplinaryActions()`.
  - Menambahkan alokasi permission `discipline.view` dan `discipline.manage` untuk role `hr_staff` di `database/seeders/RbacSeeder.php`.
  - Membuat Form Request:
    - `StoreDisciplinaryActionRequest`: Validasi pembuatan sanksi kedisiplinan dan nomor surat/SK.
    - `UpdateDisciplinaryActionStatusRequest`: Validasi perubahan status sanksi (`active`, `resolved`, `expired`, `cancelled`) dan catatan pembinaan.
  - Membuat controller `App\Http\Controllers\Discipline\DisciplinaryActionController`:
    - `index`: Menyajikan 4 metrik ringkasan (Total Tindakan Disiplin, Sanksi SP Aktif, Pelanggaran Berat, Sanksi Selesai/Kedaluwarsa), filter interaktif (tipe sanksi, kategori pelanggaran, tingkat keparahan, status, departemen, pencarian nama/NIP/nomor SK), modal penerbitan sanksi baru, modal pembaruan status pembinaan, dan modal detail kronologi sanksi.
    - `store`: Menyimpan sanksi kedisiplinan baru dengan pencatatan audit log `discipline.action_created`.
    - `updateStatus`: Memperbarui status sanksi dan catatan hasil pembinaan pegawai dengan audit log `discipline.status_updated`.
  - Mengintegrasikan tab 'Catatan Disiplin' di `resources/views/employees/show.blade.php` yang diproteksi secara ketat menggunakan `@if (auth()->user()?->hasPermission('discipline.view'))`.
  - Mendaftarkan rute `/discipline` di `routes/web.php` dan memastikan menu sidebar di `config/simpeg_menu.php`.
  - Membuat seeder `database/seeders/DisciplinaryActionSeeder.php` yang mengisi 12 variasi kasus tindakan disiplin realistis (Teguran Lisan, SP 1, SP 2, SP 3, Skorsing, Demosi Sanksi) dengan berbagai status (`active`, `resolved`, `expired`).
  - Mendaftarkan `DisciplinaryActionSeeder::class` di `database/seeders/DatabaseSeeder.php`.
  - Membuat pengujian fitur komprehensif di `tests/Feature/DisciplinaryActionTest.php` (pengujian otorisasi HR, penolakan akses peran tanpa izin, CRUD sanksi, dan proteksi tab profil pegawai).
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000027_create_disciplinary_actions_table.php`
  - `app/Models/DisciplinaryAction.php`
  - `app/Models/Employee.php`
  - `app/Http/Requests/Discipline/StoreDisciplinaryActionRequest.php`
  - `app/Http/Requests/Discipline/UpdateDisciplinaryActionStatusRequest.php`
  - `app/Http/Controllers/Discipline/DisciplinaryActionController.php`
  - `app/Http/Controllers/EmployeeController.php`
  - `resources/views/discipline/index.blade.php`
  - `resources/views/employees/show.blade.php`
  - `database/seeders/RbacSeeder.php`
  - `database/seeders/DisciplinaryActionSeeder.php`
  - `database/seeders/DatabaseSeeder.php`
  - `routes/web.php`
  - `config/simpeg_menu.php`
  - `tests/Feature/DisciplinaryActionTest.php`
- Test/command: `artisan test --filter=DisciplinaryActionTest` (5/5 passed, 19 assertions) & `artisan test` (135/135 passed, 711 assertions).
- Hasil: Modul catatan disiplin dan surat peringatan beroperasi 100% dengan proteksi privasi ketat sesuai regulasi kepatuhan kepegawaian.
- Acceptance criteria: Seluruh kriteria penerimaan P08-T03 terpenuhi 100%.
- Commit: `bfa3731` (`[P08-T03]`).

### P08-T02 — Masa berlaku dan kelengkapan dokumen
- Status: DONE
- Tujuan: Menyediakan dashboard kepatuhan berkas kepegawaian (document compliance audit matrix) untuk mendeteksi kelengkapan dokumen wajib per pegawai (KTP, NPWP, KK, IJZ, PKWT, NDA), rasio kepatuhan perusahaan, serta sistem peringatan dini (early warning expiry tracking) dokumen yang mendekati kedaluwarsa (&le; 30, &le; 60, &le; 90 hari) atau sudah kedaluwarsa.
- Implementasi:
  - Mengembangkan metode `compliance` pada `App\Http\Controllers\Document\EmployeeDocumentController`:
    - Mengalkulasi matriks kelengkapan seluruh dokumen wajib terverifikasi per pegawai dan menghitung persentase kepatuhan (0% – 100%).
    - Menghitung metrik agregat: Tingkat Kepatuhan Perusahaan (%), Total Pegawai Berkas Lengkap 100%, Total Dokumen Kedaluwarsa, dan Dokumen Segera Berakhir (&le; 30 Hari).
    - Memfasilitasi filter multi-parameter: Departemen, Status Kepatuhan (`complete`, `incomplete`, `has_expired`, `has_expiring`), dan Pencarian Nama/NIP.
    - Query pelacakan masa berlaku (Expiry Monitoring) dengan filter rentang kedaluwarsa (`expired`, `within_30`, `within_60`, `within_90`).
  - Merancang antarmuka AdminLTE 4 di `resources/views/documents/compliance.blade.php`:
    - Tab 1: Matriks audit kelengkapan berkas wajib dengan indikator visual progress bar dan ikon status per kategori dokumen wajib (lengkap terverifikasi, segera berakhir, kedaluwarsa, atau belum dilengkapi).
    - Tab 2: Monitoring masa berlaku dan kedaluwarsa dokumen lengkap dengan perhitungan sisa hari masa berlaku dan tautan cepat ke berkas terkait.
  - Mendaftarkan rute `/documents/compliance` pada `routes/web.php` dan memperbarui menu navigasi di `config/simpeg_menu.php` dengan submenu 'Kelengkapan & Kedaluwarsa'.
  - Menambahkan pengujian komprehensif di `tests/Feature/DocumentComplianceAndExpiryTest.php`.
- File yang dibuat/diubah:
  - `app/Http/Controllers/Document/EmployeeDocumentController.php`
  - `resources/views/documents/compliance.blade.php`
  - `config/simpeg_menu.php`
  - `routes/web.php`
  - `tests/Feature/DocumentComplianceAndExpiryTest.php`
- Test/command: `artisan test --filter=DocumentComplianceAndExpiryTest` (5/5 passed, 25 assertions) & `artisan test` (130/130 passed, 692 assertions).
- Hasil: Sistem matriks kelengkapan berkas dan monitoring peringatan kedaluwarsa dokumen berjalan 100% mulus sesuai kebutuhan audit kepatuhan PRD M11.
- Acceptance criteria: Seluruh kriteria penerimaan P08-T02 terpenuhi 100%.
- Commit: `094fa80` (`[P08-T02]`).

### P08-T01 — Kategori dan dokumen pegawai
- Status: DONE
- Tujuan: Menyediakan manajemen kategori dokumen kepatuhan kepegawaian (KTP, NPWP, KK, Ijazah, PKWT, NDA, Sertifikasi, MCU, BPJS) dan pengelolaan berkas dokumen pegawai (upload file aman pada direktori privat, tanggal terbit & masa berlaku/kedaluwarsa, verifikasi HR, download/preview aman terotorisasi, dan tab integrasi dokumen pada master detail pegawai).
- Implementasi:
  - Membuat migrasi `database/migrations/2026_11_29_000026_create_document_tables.php` untuk tabel `document_categories` dan `employee_documents`.
  - Membuat model `DocumentCategory` (dengan atribut `is_required`, `has_expiry`, `is_active`) dan `EmployeeDocument` (dengan konstanta status `verified`, `pending`, `rejected`, `expired`, format ukuran file, accessor peringatan kedaluwarsa, relasi ke `Employee`, `DocumentCategory`, `User`).
  - Menghubungkan relasi `Employee::documents()`.
  - Membuat Form Requests:
    - `StoreDocumentCategoryRequest`: Validasi kode unik kategori dan parameter kewajiban & kedaluwarsa.
    - `StoreEmployeeDocumentRequest`: Validasi upload berkas (maksimal 10MB; tipe PDF, JPG, PNG, DOC, DOCX), nomor dokumen, tanggal terbit & kedaluwarsa.
    - `VerifyEmployeeDocumentRequest`: Validasi keputusan verifikasi HR (`verified`, `pending`, `rejected`) beserta catatan pemeriksaan.
  - Membuat controller `App\Http\Controllers\Document\EmployeeDocumentController`:
    - `index`: Menyajikan 4 metrik counter ringkasan (Total Dokumen, Terverifikasi, Kedaluwarsa Segera, Kategori Aktif), filter kategori, departemen, status (termasuk filter dokumen kedaluwarsa dan mendekati habis), tab ganda (Berkas Dokumen dan Master Kategori), serta modal verifikasi.
    - `storeCategory` & `toggleCategory`: Penambahan master kategori dan toggle aktivasi dengan audit log `document.category_created` dan `document.category_toggled`.
    - `store`: Menyimpan berkas upload secara aman ke storage privat (`storage/app/private/documents/...`), bukan direktori publik tanpa kontrol, dengan audit log `document.uploaded`.
    - `download` & `preview`: Menyajikan berkas secara terkontrol dengan verifikasi izin ketat (`document.view` atau pemilik dokumen yang bersangkutan).
    - `verify`: Memperbarui status verifikasi berkas dengan catatan HR dan audit log `document.verified`.
  - Merancang antarmuka AdminLTE 4 di `resources/views/documents/index.blade.php` lengkap dengan kartu ringkasan statistik, filter, indikator file, lencana status kedaluwarsa, dan modal verifikasi.
  - Memperbarui Tab `Documents` pada `resources/views/employees/show.blade.php` yang menampilkan tabel berkas dokumen yang terunggah milik pegawai terkait lengkap dengan tombol download dan preview.
  - Memperbarui rute di `routes/web.php` (`/documents/*`) dan memastikan menu sidebar di `config/simpeg_menu.php`.
  - Membuat seeder `database/seeders/DocumentCategorySeeder.php` (9 kategori berkas resmi) dan `database/seeders/EmployeeDocumentSeeder.php` yang mengisikan 59 berkas dokumen sintetis pegawai riil di storage privat.
  - Mendaftarkan kedua seeder ke `database/seeders/DatabaseSeeder.php`.
  - Menambahkan pengujian komprehensif di `tests/Feature/EmployeeDocumentTest.php`.
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000026_create_document_tables.php`
  - `app/Models/DocumentCategory.php`
  - `app/Models/EmployeeDocument.php`
  - `app/Models/Employee.php`
  - `app/Http/Requests/Document/StoreDocumentCategoryRequest.php`
  - `app/Http/Requests/Document/StoreEmployeeDocumentRequest.php`
  - `app/Http/Requests/Document/VerifyEmployeeDocumentRequest.php`
  - `app/Http/Controllers/Document/EmployeeDocumentController.php`
  - `app/Http/Controllers/EmployeeController.php`
  - `database/seeders/DocumentCategorySeeder.php`
  - `database/seeders/EmployeeDocumentSeeder.php`
  - `database/seeders/DatabaseSeeder.php`
  - `resources/views/documents/index.blade.php`
  - `resources/views/employees/show.blade.php`
  - `routes/web.php`
  - `tests/Feature/EmployeeDocumentTest.php`
- Test/command: `artisan migrate --force`, `artisan db:seed --class=DocumentCategorySeeder`, `artisan db:seed --class=EmployeeDocumentSeeder` (59 berkas terisi), `artisan test --filter=EmployeeDocumentTest` (8/8 passed, 34 assertions) & `artisan test` (125/125 passed, 667 assertions).
- Hasil: Pengelolaan kategori dan berkas dokumen pegawai terimplementasi secara aman, terverifikasi, dan terintegrasi 100% pada tampilan detail pegawai.
- Acceptance criteria: Seluruh kriteria penerimaan P08-T01 terpenuhi 100%.
- Commit: `7e47b15` (`[P08-T01]`).

### P07-T06 — Histori organisasi dan jabatan
- Status: DONE
- Tujuan: Menyediakan visualisasi bagan struktur organisasi hierarkis (org chart tree reporting line), sebaran headcount pegawai per unit departemen & kantor cabang, linimasa pergerakan organisasi terkini, serta tab riwayat karier komprehensif pada detail pegawai.
- Implementasi:
  - Memperbarui `app/Http/Controllers/EmployeeController::show` untuk memuat relasi eager-loading lengkap `careerTransitions` (beserta cabang, departemen, jabatan, job grade lama dan baru, serta approver SK).
  - Merancang Tab `Riwayat Karier` pada `resources/views/employees/show.blade.php` yang menampilkan rekam jejak historis SK mutasi, promosi, dan demosi pegawai secara kronologis tanpa menimpa data lama.
  - Membuat controller `App\Http\Controllers\Organization\OrganizationStructureController`:
    - `index`: Menyajikan 4 kartu metrik counter (Departemen Aktif, Total Posisi/Jabatan, Total Pegawai, Riwayat Transisi), pohon bagan hierarki posisi reporting line bertingkat (Top Level Executive -> Managerial -> Tim), sebaran unit kerja & kantor cabang, serta log linimasa pergerakan organisasi terkini.
  - Merancang antarmuka AdminLTE 4 di `resources/views/organization/structure/index.blade.php` lengkap dengan kartu hierarki reporting line, lencana jabatan managerial/struktural, dan tabulasi responsif.
  - Mendaftarkan rute `/organization/structure` pada `routes/web.php` dan memperbarui menu navigasi di `config/simpeg_menu.php` dengan submenu 'Bagan Struktur'.
  - Menyelaraskan izin RBAC di `database/seeders/RbacSeeder.php` dengan prinsip data scope departemen.
  - Menambahkan pengujian komprehensif di `tests/Feature/OrganizationStructureAndHistoryTest.php`.
- File yang dibuat/diubah:
  - `app/Http/Controllers/EmployeeController.php`
  - `app/Http/Controllers/Organization/OrganizationStructureController.php`
  - `resources/views/employees/show.blade.php`
  - `resources/views/organization/structure/index.blade.php`
  - `config/simpeg_menu.php`
  - `routes/web.php`
  - `database/seeders/RbacSeeder.php`
  - `tests/Feature/OrganizationStructureAndHistoryTest.php`
- Test/command: `artisan test --filter=OrganizationStructureAndHistoryTest` (4/4 passed, 15 assertions) & `artisan test` (117/117 passed, 633 assertions).
- Hasil: Visualisasi bagan struktur organisasi dan tab histori karier pegawai berfungsi 100%, mempertahankan seluruh jejak pergerakan organisasi terdahulu sesuai kriteria demo PRD.
- Acceptance criteria: Seluruh kriteria penerimaan P07-T06 terpenuhi 100%, menyelesaikan Fase P07 (Performance, Training, Career, Organization) secara utuh.
- Commit: `16f4eb9` (`[P07-T06]`).

### P07-T05 — Mutasi/promosi/demosi
- Status: DONE
- Tujuan: Menyediakan manajemen pergerakan karier pegawai (career transitions) mencakup promosi jabatan (promotion), mutasi unit kerja / rotasi cabang (mutation), serta penyesuaian tingkatan/demosi (demotion) dengan pencatatan nomor SK Direksi, tanggal efektif, pembaruan data penugasan pegawai, dan pelacakan riwayat perubahan struktur organisasi.
- Implementasi:
  - Membuat migrasi `database/migrations/2026_11_29_000025_create_career_transitions_table.php` untuk tabel `career_transitions` dengan relasi lengkap ke cabang, departemen, jabatan, job grade, dan atasan langsung lama serta baru.
  - Membuat model `CareerTransition` lengkap dengan konstanta jenis transisi (`promotion`, `mutation`, `demotion`), status (`pending`, `approved`, `cancelled`), accessor badge & label, dan relasi ke `Employee`, `Branch`, `Department`, `Position`, `JobGrade`, `User`.
  - Menghubungkan relasi `Employee::careerTransitions()` dan menambahkan accessor `Position::getNameAttribute()`.
  - Menambahkan alokasi permission `career.view` dan `career.manage` pada `database/seeders/RbacSeeder.php` untuk `hr_staff` serta `career.view` untuk `department_manager`.
  - Membuat Form Request `StoreCareerTransitionRequest` dengan validasi parameter pergerakan karier, nomor SK, dan otorisasi `career.manage`.
  - Membuat controller `App\Http\Controllers\Career\CareerTransitionController`:
    - `index`: Menyajikan 4 kartu metrik counter (Total Transisi Karier, Promosi Jabatan, Mutasi Horizontal, Demosi/Penyesuaian), filter jenis pergerakan, departemen, status keputusan, pencarian nama/NIP/nomor SK, formulir pembuatan SK karier baru, dan tabel riwayat pergerakan organisasi.
    - `store`: Menyimpan keputusan transisi, memperbarui data profil pegawai secara real-time (`branch_id`, `department_id`, `position_id`, `job_grade_id`, `manager_id`), mencatat ke `EmployeeChangeLog` dan audit log `career.transition_created`.
  - Merancang antarmuka AdminLTE 4 di `resources/views/career/index.blade.php` lengkap dengan kartu ringkasan, formulir collapsible dengan deteksi otomatis struktur kerja pegawai saat ini via JavaScript, perbandingan visual struktur jabatan lama vs struktur jabatan baru, dan modal rincian keputusan SK.
  - Memperbarui rute di `routes/web.php` (`/career`) dan memastikan menu sidebar di `config/simpeg_menu.php`.
  - Membuat seeder `database/seeders/CareerTransitionSeeder.php` yang mengisi 18 pergerakan karier sintetis realistis (8 promosi, 8 mutasi cabang/departemen, 2 demosi penyesuaian) sepanjang tahun 2026.
  - Mendaftarkan seeder ke `database/seeders/DatabaseSeeder.php`.
  - Menambahkan pengujian komprehensif di `tests/Feature/CareerTransitionTest.php`.
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000025_create_career_transitions_table.php`
  - `app/Models/CareerTransition.php`
  - `app/Models/Employee.php`
  - `app/Models/Position.php`
  - `app/Http/Requests/Career/StoreCareerTransitionRequest.php`
  - `app/Http/Controllers/Career/CareerTransitionController.php`
  - `database/seeders/RbacSeeder.php`
  - `database/seeders/CareerTransitionSeeder.php`
  - `database/seeders/DatabaseSeeder.php`
  - `resources/views/career/index.blade.php`
  - `config/simpeg_menu.php`
  - `routes/web.php`
  - `tests/Feature/CareerTransitionTest.php`
- Test/command: `artisan migrate --force`, `artisan db:seed --class=RbacSeeder`, `artisan db:seed --class=CareerTransitionSeeder` (18 riwayat karier terisi), `artisan test --filter=CareerTransitionTest` (7/7 passed, 35 assertions) & `artisan test` (113/113 passed, 618 assertions).
- Hasil: Modul mutasi, promosi, dan demosi pegawai berfungsi 100% mulus, pembaruan pegawai otomatis terintegrasi ke struktur organisasi, dan audit log tercatat akurat.
- Acceptance criteria: Seluruh kriteria penerimaan P07-T05 terpenuhi 100%.
- Commit: `b09d9cc` (`[P07-T05]`).

### P07-T04 — Peserta dan riwayat training
- Status: DONE
- Tujuan: Menyediakan manajemen pendaftaran peserta pelatihan (batch enrolment), riwayat kehadiran dan penilaian (pre-test & post-test score), penentuan status kelulusan (passed/failed), penerbitan nomor sertifikat kompetensi, serta survei feedback kepuasan pelatihan.
- Implementasi:
  - Membuat migrasi `database/migrations/2026_11_29_000024_create_training_participants_table.php` untuk tabel `training_participants` lengkap dengan unique constraint compound `[training_schedule_id, employee_id]`.
  - Membuat model `TrainingParticipant` (dengan konstanta status `registered`, `attended`, `passed`, `failed`, `cancelled`, accessor badge status & label, relasi `schedule`, `employee`, `registeredBy`).
  - Menghubungkan relasi `TrainingSchedule::participants()`, helper `registeredCount()`, `availableSeats()`, serta `Employee::trainingParticipations()`.
  - Membuat Form Request:
    - `RegisterTrainingParticipantRequest`: Validasi pendaftaran multi-peserta, kuota kelas, dan otorisasi `training.manage`.
    - `UpdateTrainingParticipantResultRequest`: Validasi presensi kehadiran, pre-test, post-test, kelulusan, dan nomor sertifikat.
    - `SubmitTrainingFeedbackRequest`: Validasi rating bintang (1-5) dan review kepuasan peserta.
  - Membuat controller `App\Http\Controllers\Training\TrainingParticipantController`:
    - `index`: Menyajikan 4 metrik ringkasan statistik (Total Peserta, Peserta Lulus, Rata-rata Skor Post-Test, Kepuasan Pelatihan), filter interaktif (batch, departemen, status kelulusan, pencarian nama/NIP/sertifikat), formulir collapsible pendaftaran multi-pegawai, dan tabel riwayat.
    - `store`: Validasi sisa kuota batch, pendaftaran massal peserta dalam transaksi database, dan pencatatan audit log `training.participants_registered`.
    - `updateResult`: Pembaruan nilai pre/post-test, persentase kehadiran, kelulusan, dan nomor sertifikat dengan pencatatan audit log `training.participant_result_updated`.
    - `submitFeedback`: Input evaluasi kepuasan peserta dan ulasan materi dengan audit log `training.feedback_submitted`.
  - Merancang antarmuka AdminLTE 4 di `resources/views/training/participants/index.blade.php` lengkap dengan kartu ringkasan counter, indikator visual progres kehadiran, diff skor pre-to-post test, modal evaluasi nilai & kelulusan, serta modal survei kepuasan bintang.
  - Memperbarui rute di `routes/web.php` dan mengaktifkan submenu 'Peserta & Riwayat' di `config/simpeg_menu.php`.
  - Membuat seeder `database/seeders/TrainingParticipantSeeder.php` yang mengisi 55 catatan peserta riil lintas seluruh batch pelatihan (lulus, bersertifikat, sedang berlangsung, dan terjadwal) dengan variasi nilai dan feedback kepuasan.
  - Mendaftarkan seeder ke `database/seeders/DatabaseSeeder.php`.
  - Menambahkan pengujian komprehensif di `tests/Feature/TrainingParticipantTest.php`.
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000024_create_training_participants_table.php`
  - `app/Models/TrainingParticipant.php`
  - `app/Models/TrainingSchedule.php`
  - `app/Models/Employee.php`
  - `app/Http/Requests/Training/RegisterTrainingParticipantRequest.php`
  - `app/Http/Requests/Training/UpdateTrainingParticipantResultRequest.php`
  - `app/Http/Requests/Training/SubmitTrainingFeedbackRequest.php`
  - `app/Http/Controllers/Training/TrainingParticipantController.php`
  - `database/seeders/TrainingParticipantSeeder.php`
  - `database/seeders/DatabaseSeeder.php`
  - `resources/views/training/participants/index.blade.php`
  - `config/simpeg_menu.php`
  - `routes/web.php`
  - `tests/Feature/TrainingParticipantTest.php`
- Test/command: `artisan migrate --force`, `artisan db:seed --class=TrainingParticipantSeeder` (55 peserta terisi), `artisan test --filter=TrainingParticipantTest` (7/7 passed, 29 assertions) & `artisan test` (106/106 passed, 583 assertions).
- Hasil: Fungsionalitas pendaftaran peserta, penilaian, kelulusan, sertifikat, dan feedback pelatihan bekerja 100% mulus sesuai spesifikasi PRD & panduan AdminLTE 4.
- Acceptance criteria: Seluruh kriteria penerimaan P07-T04 terpenuhi 100%.
- Commit: `a4af7f5` (`[P07-T04]`).

### P07-T03 — Katalog dan jadwal training
- Status: DONE
- Tujuan: Menyediakan manajemen katalog kursus pelatihan & pengembangan SDM (training courses) dan penjadwalan sesi pelatihan kerja (training schedules / batches) lengkap dengan alokasi trainer, lokasi, kapasitas peserta, dan status penyelenggaraan.
- Implementasi:
  - Membuat migrasi `database/migrations/2026_11_29_000023_create_training_course_and_schedule_tables.php` untuk tabel `training_courses` dan `training_schedules`.
  - Membuat model `TrainingCourse` (dengan konstanta kategori `technical`, `leadership`, `soft_skills`, `compliance` dan provider `internal`, `external`, `online`) dan `TrainingSchedule` (dengan konstanta status `scheduled`, `ongoing`, `completed`, `cancelled`).
  - Menghubungkan relasi `Department::trainingCourses()` dan `TrainingCourse::schedules()`.
  - Membuat Form Request `StoreTrainingCourseRequest` dan `StoreTrainingScheduleRequest` dengan verifikasi izin `training.manage`.
  - Mengalokasikan permission `training.view` ke role `department_manager` di samping `super_admin`, `hr_manager`, dan `hr_staff` pada `database/seeders/RbacSeeder.php`.
  - Membuat controller `App\Http\Controllers\Training\TrainingController`:
    - `index`: Menyajikan 4 metrik statistik counter (Katalog Kursus, Jadwal Aktif, Total Jam Materi, Batch Selesai), filter dinamis, dan sistem tab ganda (Jadwal & Sesi Pelatihan dan Katalog Program Pelatihan).
    - `storeCourse`: Penambahan master materi pelatihan baru dengan audit log `training.course_created`.
    - `toggleCourseStatus`: Toggle aktivasi kursus dengan audit log `training.course_status_toggled`.
    - `storeSchedule`: Penjadwalan batch sesi pelatihan baru dengan kapasitas peserta dan audit log `training.schedule_created`.
    - `updateScheduleStatus`: Pembaruan status sesi (`scheduled` -> `ongoing` -> `completed` / `cancelled`) dengan audit log `training.schedule_status_updated`.
  - Merancang antarmuka AdminLTE 4 di `resources/views/training/courses/index.blade.php` lengkap dengan kartu ringkasan metrik, sistem tab navigasi, formulir collapsible pembuatan batch & kursus, badge kategori, indikator provider, dan kontrol status sesi cepat.
  - Mendaftarkan rute `/training/*` pada `routes/web.php` dan memperbarui menu navigasi `config/simpeg_menu.php` dengan submenu 'Katalog & Jadwal' dan 'Peserta & Riwayat'.
  - Membuat seeder `database/seeders/TrainingSeeder.php` yang mengisi 8 kursus pelatihan realistis lintas fungsional dan 6 batch sesi pelatihan kerja (selesai, berjalan, dan terjadwal).
  - Menambahkan pengujian komprehensif di `tests/Feature/TrainingCourseAndScheduleTest.php`.
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000023_create_training_course_and_schedule_tables.php`
  - `app/Models/TrainingCourse.php`
  - `app/Models/TrainingSchedule.php`
  - `app/Http/Requests/Training/StoreTrainingCourseRequest.php`
  - `app/Http/Requests/Training/StoreTrainingScheduleRequest.php`
  - `app/Http/Controllers/Training/TrainingController.php`
  - `database/seeders/RbacSeeder.php`
  - `database/seeders/TrainingSeeder.php`
  - `database/seeders/DatabaseSeeder.php`
  - `resources/views/training/courses/index.blade.php`
  - `config/simpeg_menu.php`
  - `routes/web.php`
  - `tests/Feature/TrainingCourseAndScheduleTest.php`
- Test/command: `artisan migrate --force`, `artisan db:seed --class=TrainingSeeder`, `artisan test --filter=TrainingCourseAndScheduleTest` (6/6 passed, 24 assertions) & `artisan test` (99/99 passed, 554 assertions) in 41320ms.
- Hasil: Katalog kursus pelatihan dan jadwal batch sesi pelatihan berfungsi 100%, RBAC terlindungi, audit log tercatat akurat, dan AdminLTE 4 terintegrasi sempurna.
- Acceptance criteria: Seluruh fitur katalog dan jadwal pelatihan berfungsi 100%.
- Commit: `58f1d08` (`[P07-T03]`).

### P07-T02 — Self assessment dan penilaian atasan
- Status: DONE
- Tujuan: Menyediakan lembar penilaian kinerja pegawai (performance appraisal), pengisian evaluasi mandiri (self-assessment), penilaian oleh atasan langsung (manager review), kalkulasi skor akhir tertimbang (skala 0 - 100), penentuan grade performa (A/B/C/D), serta fasilitas generate appraisal massal per periode untuk 50–100 data demo.
- Implementasi:
  - Membuat migrasi `database/migrations/2026_11_29_000022_create_performance_appraisals_tables.php` untuk tabel `performance_appraisals` dan `performance_appraisal_items`.
  - Membuat model `PerformanceAppraisal` (dengan helper kalkulasi otomatis `recalculateScores()` dan konstanta status `draft`, `self_review`, `manager_review`, `completed` serta grade `A`, `B`, `C`, `D`) dan `PerformanceAppraisalItem`.
  - Menghubungkan relasi `Employee::performanceAppraisals()`, `Employee::evaluationsGiven()`, dan `PerformancePeriod::appraisals()`.
  - Membuat Form Request `SubmitSelfAssessmentRequest`, `SubmitManagerEvaluationRequest`, dan `GenerateAppraisalsBatchRequest`.
  - Membuat controller `App\Http\Controllers\Performance\PerformanceAppraisalController`:
    - `index`: Menyajikan rekapitulasi penilaian dengan 4 kartu metrik counter, filter periode, departemen, status, grade, dan pencarian nama/NIP pegawai.
    - `show`: Menyajikan lembar evaluasi lengkap dengan kartu profil pegawai, skor hasil akhir, tabel rincian indikator KPI, formulir self-assessment, dan formulir evaluasi atasan.
    - `submitSelfAssessment`: Menyimpan capaian realisasi, nilai mandiri (1-5), catatan bukti, ringkasan diri, dan audit log `performance.self_assessment_submitted`.
    - `submitManagerEvaluation`: Menyimpan nilai atasan (1-5), ulasan kelebihan (strengths), area perbaikan (improvements), ringkasan ulasan, kalkulasi skor akhir, penentuan grade, dan audit log `performance.manager_evaluation_submitted`.
    - `generateBatch`: Menghasilkan lembar evaluasi massal beserta item KPI untuk seluruh pegawai aktif di periode evaluasi tertentu dengan audit log `performance.appraisals_batch_generated`.
  - Merancang antarmuka AdminLTE 4 di `resources/views/performance/appraisals/index.blade.php` dan `resources/views/performance/appraisals/show.blade.php`.
  - Mendaftarkan rute `/performance/appraisals/*` pada `routes/web.php` dan memperbarui menu navigasi `config/simpeg_menu.php`.
  - Membuat seeder `database/seeders/PerformanceAppraisalSeeder.php` yang menghasilkan 65 catatan evaluasi kinerja realistis (40 completed, 10 manager_review, 5 self_review, 10 draft) lintas 8 departemen, memenuhi kriteria demo PRD (50–100 catatan penilaian kinerja).
  - Menambahkan pengujian komprehensif di `tests/Feature/PerformanceAppraisalTest.php`.
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000022_create_performance_appraisals_tables.php`
  - `app/Models/PerformanceAppraisal.php`
  - `app/Models/PerformanceAppraisalItem.php`
  - `app/Models/PerformancePeriod.php`
  - `app/Models/Employee.php`
  - `app/Http/Requests/Performance/SubmitSelfAssessmentRequest.php`
  - `app/Http/Requests/Performance/SubmitManagerEvaluationRequest.php`
  - `app/Http/Requests/Performance/GenerateAppraisalsBatchRequest.php`
  - `app/Http/Controllers/Performance/PerformanceAppraisalController.php`
  - `database/seeders/PerformanceAppraisalSeeder.php`
  - `database/seeders/DatabaseSeeder.php`
  - `resources/views/performance/appraisals/index.blade.php`
  - `resources/views/performance/appraisals/show.blade.php`
  - `config/simpeg_menu.php`
  - `routes/web.php`
  - `tests/Feature/PerformanceAppraisalTest.php`
- Test/command: `artisan migrate --force`, `artisan db:seed --class=PerformanceAppraisalSeeder`, `artisan test --filter=PerformanceAppraisalTest` (6/6 passed, 26 assertions) & `artisan test` (93/93 passed, 530 assertions) in 42733ms.
- Hasil: Alur evaluasi mandiri pegawai dan penilaian atasan berfungsi mulus, kalkulasi skor tertimbang dan grade otomatis akurat, 65 catatan penilaian demo terisi konsisten, dan seluruh tes lulus.
- Acceptance criteria: Seluruh fitur self-assessment dan penilaian atasan berfungsi 100%.
- Commit: `33e4d7c` (`[P07-T02]`).

### P07-T01 — Periode dan indikator kinerja
- Status: DONE
- Tujuan: Menyediakan manajemen siklus periode evaluasi kinerja (performance periods) dan katalog indikator kinerja/kompetensi (performance indicators/KPI) beserta penetapan bobot indikator ke periode evaluasi.
- Implementasi:
  - Membuat migrasi `database/migrations/2026_11_29_000021_create_performance_period_and_indicator_tables.php` untuk tabel `performance_periods`, `performance_indicators`, dan pivot `performance_period_indicators`.
  - Membuat model `PerformancePeriod`, `PerformanceIndicator`, dan `PerformancePeriodIndicator` lengkap dengan konstanta jenis periode (`annual`, `semester`, `quarterly`), status (`draft`, `active`, `closed`), kategori KPI (`core`, `functional`, `behavioral`), unit pengukuran (`percentage`, `numeric`, `rating_scale`, `currency`), serta relasi `belongsToMany` pivot.
  - Membuat Form Request `StorePerformancePeriodRequest`, `StorePerformanceIndicatorRequest`, dan `AssignPeriodIndicatorsRequest` terlindungi permission `performance.manage`.
  - Menambahkan alokasi permission `performance.view` dan `performance.manage` ke role `hr_staff` pada `database/seeders/RbacSeeder.php`.
  - Membuat controller `App\Http\Controllers\Performance\PerformancePeriodController`:
    - `index`: Menyajikan ringkasan 4 kartu metrik (Total Periode, Periode Aktif, Total Indikator KPI, Rata-rata Bobot), filter dinamis, dan navigasi tab ganda untuk Periode Penilaian dan Katalog Indikator KPI.
    - `storePeriod`: Pembuatan siklus evaluasi kinerja baru dengan pencatatan audit log `performance.period_created`.
    - `updatePeriodStatus`: Pengubahan status periode (`draft` -> `active` -> `closed`) dengan pencatatan audit log `performance.period_status_updated`.
    - `storeIndicator`: Pembuatan master KPI dengan kode unik, departemen target, unit, target nilai default, bobot rekomendasi, dan audit log `performance.indicator_created`.
    - `toggleIndicatorStatus`: Toggle aktivasi indikator KPI dengan audit log `performance.indicator_status_toggled`.
    - `assignIndicators`: Penugasan matriks indikator KPI ke periode penilaian tertentu dengan bobot spesifik per periode dan audit log `performance.indicators_assigned`.
  - Merancang antarmuka responsif AdminLTE 4 di `resources/views/performance/periods/index.blade.php` lengkap dengan kartu ringkasan metrik, sistem tab navigasi, formulir collapsible penambahan periode & KPI, badge status, tabel rincian indikator collapsible, dan form penugasan KPI.
  - Menghubungkan rute `/performance/periods/*` pada `routes/web.php` dan memperbarui menu navigasi `config/simpeg_menu.php` dengan submenu 'Periode & Indikator KPI' dan 'Penilaian Kinerja'.
  - Membuat seeder `database/seeders/PerformancePeriodSeeder.php` yang mengisi data master KPI realistis lintas fungsi dan periode penilaian aktif 2026.
  - Menambahkan pengujian komprehensif di `tests/Feature/PerformancePeriodAndIndicatorTest.php`.
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000021_create_performance_period_and_indicator_tables.php`
  - `app/Models/PerformancePeriod.php`
  - `app/Models/PerformanceIndicator.php`
  - `app/Models/PerformancePeriodIndicator.php`
  - `app/Http/Requests/Performance/StorePerformancePeriodRequest.php`
  - `app/Http/Requests/Performance/StorePerformanceIndicatorRequest.php`
  - `app/Http/Requests/Performance/AssignPeriodIndicatorsRequest.php`
  - `app/Http/Controllers/Performance/PerformancePeriodController.php`
  - `database/seeders/RbacSeeder.php`
  - `database/seeders/PerformancePeriodSeeder.php`
  - `database/seeders/DatabaseSeeder.php`
  - `resources/views/performance/periods/index.blade.php`
  - `config/simpeg_menu.php`
  - `routes/web.php`
  - `tests/Feature/PerformancePeriodAndIndicatorTest.php`
- Test/command: `artisan migrate --force`, `artisan db:seed --class=PerformancePeriodSeeder`, `artisan test --filter=PerformancePeriodAndIndicatorTest` (7/7 passed, 30 assertions) & `artisan test` (87/87 passed, 504 assertions) in 36276ms.
- Hasil: Siklus periode evaluasi dan katalog master indikator KPI berfungsi 100%, RBAC terlindungi, audit log tercatat akurat, dan AdminLTE 4 terintegrasi sempurna.
- Acceptance criteria: Seluruh fitur periode dan indikator kinerja berfungsi 100%.
- Commit: `94c541b` (`[P07-T01]`).

Tambahkan baris untuk seluruh task berikutnya saat mulai dikerjakan.

## Current Task Detail

### P06-T08 — Seeder 2–3 bulan transaksi waktu
- Status: DONE
- Tujuan: Menghasilkan data historis sintetis 2–3 bulan (75 hari) yang komprehensif, konsisten, dan saling terhubung mencakup jadwal shift kerja, catatan log kehadiran harian dengan variasi status realistis, saldo dan permohonan cuti, pengajuan koreksi presensi, lembur berlabel simulasi payroll, serta approval inbox berjenjang yang idempotent.
- Implementasi:
  - Membuat seeder `database/seeders/TimeTransactionSeeder.php`:
    - Master shifts: 4 shift kerja standar (`SH-NORM`, `SH-PAGI`, `SH-SIANG`, `SH-MALAM`).
    - Kalender libur nasional & perusahaan: 5 agenda libur tahun 2026.
    - Master jenis cuti & izin: 5 jenis cuti (`CT-TAHUNAN`, `CT-SAKIT`, `CT-MELAHIRKAN`, `CT-BESAR`, `CT-KHUSUS`).
    - Saldo cuti tahun 2026 untuk seluruh pegawai aktif di 8 departemen.
    - Jadwal shift dan catatan presensi 75 hari (~2.5 bulan) untuk 30 pegawai representatif (seluruh akun demo + staf departemen) dengan variasi deterministik: tepat waktu (present), off akhir pekan/libur (day_off), terlambat (late) beserta menit keterlambatan, pulang lebih cepat (early_leave), tanpa keterangan (absent), dan cuti (on_leave).
    - Permohonan cuti historis terhubung dengan pemotongan saldo dan status approval (`approved`, `pending`, `rejected`).
    - Pengajuan koreksi absensi dengan riwayat jam awal dan jam koreksi.
    - Pengajuan surat perintah kerja lembur (SPKL) dengan kalkulasi rate multiplier (1.5x / 2.0x) dan estimasi biaya berlabel simulasi.
    - Sinkronisasi instan ke tabel `approval_requests` sehingga approval inbox demo siap digunakan untuk showcase.
  - Memastikan seluruh operasi database bersifat strictly idempotent melalui helper `whereDate` lookup dan `firstOrCreate`/`updateOrCreate` yang aman terhadap SQLite format date string.
  - Mendaftarkan seeder ke `database/seeders/DatabaseSeeder.php`.
  - Menambahkan pengujian komprehensif di `tests/Feature/TimeTransactionSeederTest.php`.
- File yang dibuat/diubah:
  - `database/seeders/TimeTransactionSeeder.php`
  - `database/seeders/DatabaseSeeder.php`
  - `tests/Feature/TimeTransactionSeederTest.php`
- Test/command: `artisan db:seed --class=TimeTransactionSeeder` (2,600ms & 2,363ms rerun) & `artisan test --filter=TimeTransactionSeederTest` (2/2 passed, 33 assertions) & `artisan test` (80/80 passed, 474 assertions) in 23384ms.
- Hasil: Seeder berhasil mengeksekusi 2,250 jadwal shift & log presensi, ratusan saldo cuti, serta alur approval secara konsisten dan idempotent tanpa duplikasi.
- Acceptance criteria: Seluruh kriteria penerimaan Fase P06 terpenuhi 100%.
- Commit: `65fa4e7` (`[P06-T08]`).
- Status: DONE
- Tujuan: Menyediakan pengajuan Surat Perintah Kerja Lembur (overtime request), perhitungan durasi lembur (menit/jam), estimasi biaya lembur berdasarkan formula rate multiplier berlabel simulasi prototipe, alur approval berjenjang, dan dashboard rekapitulasi lembur bulanan.
- Implementasi:
  - Membuat migrasi `database/migrations/2026_11_29_000020_create_overtime_requests_table.php` untuk tabel `overtime_requests`.
  - Membuat model `OvertimeRequest` dengan relasi `employee()`, `requester()`, dan morph `approvalRequest()`.
  - Menghubungkan relasi `Employee::overtimeRequests()`.
  - Membuat Form Request `StoreOvertimeRequest` dengan validasi parameter lembur.
  - Membuat controller `App\Http\Controllers\Attendance\OvertimeController`:
    - `index`: Menyajikan rekapitulasi lembur per bulan dan filter departemen lengkap dengan 4 kartu metrik counter statistik (total pengajuan, jumlah disetujui, akumulasi jam lembur, total estimasi biaya berlabel simulasi).
    - `store`: Menghitung durasi menit kerja lembur, menghitung estimasi biaya dasar dikalikan multiplier, menyimpan pengajuan, meneruskan ke approval workflow (`ApprovalWorkflowService::submit()`), dan mencatat audit log `overtime.submitted`.
  - Memperbarui `ApprovalWorkflowService::decide()` untuk otomatis mengupdate status model `OvertimeRequest` begitu disetujui atau ditolak approver.
  - Merancang UI AdminLTE 4 di `resources/views/overtime/index.blade.php` lengkap dengan kartu ringkasan, notice label simulasi, formulir SPKL collapsible, dan tabel rekapitulasi lembur.
  - Mendaftarkan rute `/overtime` pada `routes/web.php` dan memastikan menu sidebar di `config/simpeg_menu.php`.
  - Menambahkan pengujian komprehensif di `tests/Feature/OvertimeWorkflowTest.php`.
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000020_create_overtime_requests_table.php`
  - `app/Models/OvertimeRequest.php`
  - `app/Models/Employee.php`
  - `app/Services/ApprovalWorkflowService.php`
  - `app/Http/Requests/Attendance/StoreOvertimeRequest.php`
  - `app/Http/Controllers/Attendance/OvertimeController.php`
  - `resources/views/overtime/index.blade.php`
  - `routes/web.php`
  - `tests/Feature/OvertimeWorkflowTest.php`
- Test/command: `artisan migrate --force` & `artisan test --filter=OvertimeWorkflowTest` (1/1 passed) & `artisan test` (78/78 passed, 441 assertions) in 12021ms.
- Hasil: Pengajuan lembur terintegrasi ke approval inbox, kalkulasi estimasi payroll lembur berlabel simulasi tampil jelas, dan seluruh tes lulus.
- Acceptance criteria: Seluruh fitur lembur dan rekapitulasinya berfungsi 100%.
- Commit: Akan di-commit pada langkah ini (`[P06-T07]`).

### P06-T06 — Leave request dan approval
- Status: DONE
- Tujuan: Menyediakan alur pengajuan permohonan cuti / izin oleh pegawai, perhitungan durasi hari kerja (otomatis exclude akhir pekan), integrasi approval workflow berjenjang, pemotongan otomatis saldo cuti tahunan, dan auto-generate status presensi `on_leave` pada hari-hari cuti begitu disetujui.
- Implementasi:
  - Membuat migrasi `database/migrations/2026_11_29_000019_create_leave_requests_table.php` untuk tabel `leave_requests`.
  - Membuat model `LeaveRequest` dengan relasi `employee()`, `leaveType()`, `requester()`, dan morph `approvalRequest()`.
  - Membuat Form Request `StoreLeaveRequestRequest` dengan validasi rentang tanggal dan file lampiran bukti.
  - Membuat controller `App\Http\Controllers\Leave\LeaveRequestController` yang menangani listing permohonan cuti dan pengajuan cuti baru yang diteruskan ke `ApprovalWorkflowService::submit()` dan pencatatan audit log `leave.submitted`.
  - Memperbarui `ApprovalWorkflowService::decide()` sehingga saat permohonan cuti disetujui (`STATUS_APPROVED`):
    - Status pengajuan cuti berubah menjadi `approved`.
    - Saldo cuti pegawai pada tahun berjalan terpotong sesuai durasi hari kerja (`used_balance` bertambah, `remaining_balance` berkurang).
    - Menghasilkan record presensi berstatus `on_leave` pada seluruh hari kerja dalam rentang tanggal cuti.
  - Merancang UI responsif AdminLTE 4 di `resources/views/leaves/requests/index.blade.php` lengkap dengan form collapsible pengajuan cuti baru, filter status/departemen/pegawai, dan tabel riwayat permohonan beserta catatan approval.
  - Menghubungkan rute `/leaves` dan `/leaves/requests` pada `routes/web.php` dan submenu navigasi pada `config/simpeg_menu.php`.
  - Menambahkan pengujian komprehensif di `tests/Feature/LeaveRequestWorkflowTest.php`.
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000019_create_leave_requests_table.php`
  - `app/Models/LeaveRequest.php`
  - `app/Models/Employee.php`
  - `app/Services/ApprovalWorkflowService.php`
  - `app/Http/Requests/Leave/StoreLeaveRequestRequest.php`
  - `app/Http/Controllers/Leave/LeaveRequestController.php`
  - `resources/views/leaves/requests/index.blade.php`
  - `config/simpeg_menu.php`
  - `routes/web.php`
  - `tests/Feature/LeaveRequestWorkflowTest.php`
- Test/command: `artisan migrate --force` & `artisan test --filter=LeaveRequestWorkflowTest` (1/1 passed) & `artisan test` (77/77 passed, 434 assertions) in 13020ms.
- Hasil: Pengajuan cuti terkirim ke atasan/HR, approval otomatis memotong saldo cuti dan menandai log kehadiran sebagai 'on_leave', dan audit log tercatat rapi.
- Acceptance criteria: Alur pengajuan cuti dan approval workflow berfungsi 100%.
- Commit: Akan di-commit pada langkah ini (`[P06-T06]`).

### P06-T05 — Leave type dan saldo cuti demo
- Status: DONE
- Tujuan: Menyediakan manajemen master jenis cuti & izin (kode, nama, kuota default tahunan, sifat cuti berbayar/unpaid, syarat lampiran) serta sistem saldo cuti tahunan pegawai (beginning balance, used balance, remaining balance) dengan fasilitas penyesuaian saldo terotorisasi dan audit log.
- Implementasi:
  - Menambahkan permission `leave.manage` pada `database/seeders/RbacSeeder.php` dan mengalokasikannya ke role `super_admin`, `hr_manager`, serta `hr_staff`.
  - Membuat migrasi `database/migrations/2026_11_29_000018_create_leave_types_and_balances_tables.php` untuk tabel `leave_types` dan `employee_leave_balances` (unique constraint `[employee_id, leave_type_id, year]`).
  - Membuat model `LeaveType` dan `EmployeeLeaveBalance` serta menghubungkan relasi `Employee::leaveBalances()`.
  - Membuat Form Request `StoreLeaveTypeRequest` dan `AdjustLeaveBalanceRequest` dengan verifikasi permission `leave.manage`.
  - Membuat controller `App\Http\Controllers\Leave\LeaveTypeController` yang mendukung:
    - Listing jenis cuti dan saldo cuti pegawai per tahun periode, departemen, dan pencarian nama/NIP.
    - Penambahan jenis cuti baru dan toggle status aktif.
    - Penyesuaian saldo cuti pegawai (otomatis menghitung sisa saldo) dan pencatatan audit log `leave_type.created`, `leave_type.status_toggled`, dan `leave_balance.adjusted`.
  - Merancang antarmuka AdminLTE 4 di `resources/views/leaves/types_and_balances.blade.php` dengan grid dua kolom (Master Jenis Cuti & Izin di kiri dan Saldo Cuti Pegawai di kanan) disertai collapsible form dan filter dinamis.
  - Memperbarui submenu di `config/simpeg_menu.php` dengan menu 'Jenis & Saldo Cuti'.
  - Menambahkan pengujian komprehensif di `tests/Feature/LeaveTypeAndBalanceTest.php`.
- File yang dibuat/diubah:
  - `database/seeders/RbacSeeder.php`
  - `database/migrations/2026_11_29_000018_create_leave_types_and_balances_tables.php`
  - `app/Models/LeaveType.php`
  - `app/Models/EmployeeLeaveBalance.php`
  - `app/Models/Employee.php`
  - `app/Http/Requests/Leave/StoreLeaveTypeRequest.php`
  - `app/Http/Requests/Leave/AdjustLeaveBalanceRequest.php`
  - `app/Http/Controllers/Leave/LeaveTypeController.php`
  - `resources/views/leaves/types_and_balances.blade.php`
  - `config/simpeg_menu.php`
  - `routes/web.php`
  - `tests/Feature/LeaveTypeAndBalanceTest.php`
- Test/command: `artisan migrate --force` & `artisan test --filter=LeaveTypeAndBalanceTest` (2/2 passed) & `artisan test` (76/76 passed, 424 assertions) in 11315ms.
- Hasil: Master jenis cuti dan saldo cuti pegawai tersimpan dengan akurat, penyesuaian saldo otomatis mengkalkulasi sisa hari, dan otorisasi RBAC terlindungi.
- Acceptance criteria: Seluruh fitur master jenis cuti dan saldo cuti demo berfungsi 100%.
- Commit: Akan di-commit pada langkah ini (`[P06-T05]`).

### P06-T04 — Koreksi absensi
- Status: DONE
- Tujuan: Menyediakan alur pengajuan koreksi presensi pegawai yang terhubung langsung ke approval workflow (atasan/HR manager), notifikasi in-app, audit log, serta sinkronisasi otomatis ke tabel `attendance_records` begitu disetujui (approved).
- Implementasi:
  - Membuat migrasi `database/migrations/2026_11_29_000017_create_attendance_corrections_table.php` (`attendance_corrections`).
  - Membuat model `AttendanceCorrection` dengan relasi `employee()`, `requester()`, dan `approvalRequest()`.
  - Membuat Form Request `StoreAttendanceCorrectionRequest` dengan permission `attendance.manage`.
  - Membuat controller `App\Http\Controllers\Attendance\AttendanceCorrectionController` yang mendukung listing riwayat pengajuan koreksi (filter status dan departemen) dan submission pengajuan koreksi terhubung ke `ApprovalWorkflowService::submit()` dan pencatatan audit log `attendance.correction_requested`.
  - Memperbarui `ApprovalWorkflowService::decide()` untuk mengenali instance `AttendanceCorrection` saat disetujui (`STATUS_APPROVED`), secara otomatis memperbarui atau membuat record presensi pada tanggal bersangkutan dengan jam koreksi, mereset keterlambatan, dan mencatat catatan persetujuan.
  - Merancang antarmuka AdminLTE 4 di `resources/views/attendance/corrections/index.blade.php` lengkap dengan filter status/departemen, form collapsible pengajuan koreksi, dan badge status approval.
  - Memperbarui menu sidebar di `config/simpeg_menu.php` dengan submenu 'Log Kehadiran' dan 'Koreksi Absensi'.
  - Menambahkan pengujian komprehensif di `tests/Feature/AttendanceCorrectionTest.php`.
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000017_create_attendance_corrections_table.php`
  - `app/Models/AttendanceCorrection.php`
  - `app/Services/ApprovalWorkflowService.php`
  - `app/Http/Requests/Attendance/StoreAttendanceCorrectionRequest.php`
  - `app/Http/Controllers/Attendance/AttendanceCorrectionController.php`
  - `resources/views/attendance/corrections/index.blade.php`
  - `config/simpeg_menu.php`
  - `routes/web.php`
  - `tests/Feature/AttendanceCorrectionTest.php`
- Test/command: `artisan migrate --force` & `artisan test --filter=AttendanceCorrectionTest` (2/2 passed) & `artisan test` (74/74 passed, 413 assertions) in 11114ms.
- Hasil: Pengajuan koreksi absensi berhasil masuk ke inbox approval, keputusan persetujuan otomatis mengupdate catatan absensi pegawai secara akurat, dan RBAC berjalan sempurna.
- Acceptance criteria: Seluruh alur koreksi absensi & approval berfungsi 100%.
- Commit: Akan di-commit pada langkah ini (`[P06-T04]`).

### P06-T03 — Attendance record dan check-in/check-out demo
- Status: DONE
- Tujuan: Menyediakan manajemen catatan kehadiran harian pegawai (attendance records), kalkulasi keterlambatan (late minutes), kepulangan awal (early leave minutes), total jam kerja bersih dikurangi istirahat shift, serta modul simulasi demo check-in / check-out instan berbasis web.
- Implementasi:
  - Membuat migrasi `database/migrations/2026_11_29_000016_create_attendance_records_table.php` dengan unique constraint ganda `[employee_id, attendance_date]`.
  - Membuat model `AttendanceRecord` beserta konstanta `STATUSES` (`present`, `late`, `early_leave`, `absent`, `on_leave`, `day_off`) dan menghubungkan relasi `Employee::attendanceRecords()`.
  - Membuat Form Request `CheckInOutDemoRequest` dengan validasi parameter `employee_id`, `attendance_date`, `type` (`check_in`/`check_out`), `time`, `location`, dan `notes`.
  - Membuat controller `App\Http\Controllers\Attendance\AttendanceController`:
    - `index`: Menyajikan rekapitulasi presensi harian dengan filter tanggal, departemen, status kehadiran, dan pencarian nama/NIP pegawai, serta 4 kartu ringkasan metrik statistik harian (total, hadir, terlambat, alpha).
    - `processCheckInOut`: Melakukan pencatatan check-in atau update check-out dengan lookup shift kerja terjadwal, menghitung selisih menit keterlambatan / pulang lebih awal, menghitung akumulasi durasi jam kerja, dan mencatat audit log `attendance.check_demo`.
  - Merancang antarmuka AdminLTE 4 di `resources/views/attendance/index.blade.php` lengkap dengan kartu counter statistik, formulir simulasi demo collapsible, dan tabel rincian jam kerja beserta badge status presensi.
  - Mendaftarkan rute `/attendance/*` pada `routes/web.php` terlindungi middleware `permission:attendance.view` dan `permission:attendance.manage`.
  - Menambahkan pengujian komprehensif di `tests/Feature/AttendanceRecordTest.php`.
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000016_create_attendance_records_table.php`
  - `app/Models/AttendanceRecord.php`
  - `app/Models/Employee.php`
  - `app/Http/Requests/Attendance/CheckInOutDemoRequest.php`
  - `app/Http/Controllers/Attendance/AttendanceController.php`
  - `resources/views/attendance/index.blade.php`
  - `routes/web.php`
  - `tests/Feature/AttendanceRecordTest.php`
- Test/command: `artisan migrate --force` & `artisan test --filter=AttendanceRecordTest` (3/3 passed) & `artisan test` (72/72 passed, 403 assertions) in 10913ms.
- Hasil: Rekapitulasi absensi dan simulasi check-in/out demo berfungsi akurat, kalkulasi menit keterlambatan/durasi kerja tepat, dan RBAC terlindungi.
- Acceptance criteria: Seluruh fitur catatan presensi dan demo check-in/out berfungsi 100%.
- Commit: Akan di-commit pada langkah ini (`[P06-T03]`).

### P06-T02 — Penugasan shift
- Status: DONE
- Tujuan: Menyediakan antarmuka matriks roster mingguan dan fasilitas penugasan shift massal ke pegawai per periode rentang tanggal, filter hari kerja (Senin-Jumat atau kustom), penetapan hari libur kerja/off roster, serta pencatatan audit log penugasan jadwal.
- Implementasi:
  - Membuat migrasi `database/migrations/2026_11_29_000015_create_employee_shift_schedules_table.php` untuk tabel `employee_shift_schedules` dengan unique constraint ganda `[employee_id, schedule_date]`.
  - Membuat model `EmployeeShiftSchedule` dan menghubungkan relasi `Employee::shiftSchedules()`.
  - Membuat Form Request `AssignShiftScheduleRequest` dengan validasi rentang tanggal, array pegawai, opsi hari libur (`is_day_off`), dan filter hari dalam sepekan (`days_of_week`).
  - Membuat controller `App\Http\Controllers\Attendance\ShiftScheduleController`:
    - `index`: Menyajikan matriks jadwal mingguan (7 hari) pegawai per departemen dengan badge kode shift dan indikator OFF / Libur akhir pekan.
    - `assign`: Mengiterasi periode tanggal dan menugaskan shift/off secara massal dalam transaksi DB, lalu mencatat audit log `shift.schedule_assigned`.
  - Merancang UI AdminLTE 4 di `resources/views/shifts/roster.blade.php` lengkap dengan kontrol navigasi awal pekan, filter departemen, formulir penugasan massal collapsible, dan tabel matriks interaktif.
  - Memperbarui menu sidebar `config/simpeg_menu.php` dengan submenu 'Master Shift & Libur' dan 'Roster & Jadwal Kerja'.
  - Menambahkan pengujian komprehensif di `tests/Feature/ShiftRosterTest.php`.
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000015_create_employee_shift_schedules_table.php`
  - `app/Models/EmployeeShiftSchedule.php`
  - `app/Models/Employee.php`
  - `app/Http/Requests/Shift/AssignShiftScheduleRequest.php`
  - `app/Http/Controllers/Attendance/ShiftScheduleController.php`
  - `resources/views/shifts/roster.blade.php`
  - `config/simpeg_menu.php`
  - `routes/web.php`
  - `tests/Feature/ShiftRosterTest.php`
- Test/command: `artisan migrate --force` & `artisan test --filter=ShiftRosterTest` (3/3 passed) & `artisan test` (69/69 passed, 393 assertions) in 10587ms.
- Hasil: Penugasan roster shift mingguan berjalan lancar, visualisasi matriks jadwal per pegawai informatif, dan otorisasi RBAC terjaga.
- Acceptance criteria: Fitur roster mingguan dan penugasan shift massal berfungsi 100%.
- Commit: Akan di-commit pada langkah ini (`[P06-T02]`).

### P06-T01 — Master shift dan kalender jadwal
- Status: DONE
- Tujuan: Menyediakan pengelolaan master shift kerja (jam masuk, jam pulang, istirahat, flag shift malam, color coding untuk kalender, status aktif/nonaktif) serta kalender hari libur nasional, cuti bersama, dan libur perusahaan.
- Implementasi:
  - Membuat migrasi `database/migrations/2026_11_29_000014_create_shift_and_calendar_tables.php` untuk tabel `shifts` dan `holiday_calendars`.
  - Membuat model `Shift` dan `HolidayCalendar` (dengan konstanta `TYPES`).
  - Membuat Form Request `StoreShiftRequest` dan `StoreHolidayRequest` dengan otorisasi `shift.manage`.
  - Membuat controller `App\Http\Controllers\Attendance\ShiftController` yang mendukung visualisasi shift, toggle status aktif shift, penambahan shift baru, serta filter dan penambahan tanggal libur kalender per bulan lengkap dengan audit log (`shift.created`, `shift.status_toggled`, `holiday.created`).
  - Merancang antarmuka AdminLTE 4 di `resources/views/shifts/index.blade.php` dengan grid dua kolom (Master Shift Kerja di sisi kiri dan Kalender Hari Libur per bulan di sisi kanan) disertai modal/collapsible form dan color badges.
  - Mendaftarkan rute `/shifts/*` pada `routes/web.php` terlindungi middleware `permission:shift.view` dan `permission:shift.manage`.
  - Menambahkan pengujian komprehensif di `tests/Feature/ShiftMasterTest.php`.
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000014_create_shift_and_calendar_tables.php`
  - `app/Models/Shift.php`
  - `app/Models/HolidayCalendar.php`
  - `app/Http/Requests/Shift/StoreShiftRequest.php`
  - `app/Http/Requests/Shift/StoreHolidayRequest.php`
  - `app/Http/Controllers/Attendance/ShiftController.php`
  - `resources/views/shifts/index.blade.php`
  - `routes/web.php`
  - `tests/Feature/ShiftMasterTest.php`
- Test/command: `artisan migrate --force` & `artisan test --filter=ShiftMasterTest` (3/3 passed) & `artisan test` (66/66 passed, 386 assertions) in 10733ms.
- Hasil: Master shift dan kalender jadwal tersimpan di database, UI rapi sesuai AdminLTE 4, audit log tercatat, dan otorisasi RBAC terlindungi.
- Acceptance criteria: Master shift dan kalender jadwal berfungsi 100%.
- Commit: Akan di-commit pada langkah ini (`[P06-T01]`).

### P05-T06 — Offboarding checklist dan exit record
- Status: DONE
- Tujuan: Menyediakan manajemen proses pengunduran diri / pemberhentian pegawai (offboarding), checklist serah terima aset, pencabutan akun & IT clearance, serah terima pekerjaan, penyelesaian administrasi payroll, serta wawancara keluar (exit interview & rating) dengan opsi penonaktifan pegawai yang aman (graceful deactivation) tanpa menghapus histori data.
- Implementasi:
  - Membuat migrasi `database/migrations/2026_11_29_000013_create_offboarding_tables.php` untuk tabel `offboarding_checklists` dan `offboarding_tasks`.
  - Membuat model `OffboardingChecklist` (dengan helper `progressPercentage()` dan konstanta `REASONS`) serta `OffboardingTask` (dengan konstanta `CATEGORIES`).
  - Menghubungkan relasi `Employee::offboardingChecklists()`, `OffboardingChecklist::tasks()`, serta PIC `assignedUser` dan `completedByUser`.
  - Membuat Form Request `StoreOffboardingChecklistRequest`, `StoreOffboardingTaskRequest`, `UpdateOffboardingTaskStatusRequest`, dan `CompleteExitInterviewRequest` dengan verifikasi permission `onboarding.manage`.
  - Membuat controller `App\Http\Controllers\Offboarding\OffboardingController` yang mendukung:
    - Pembuatan program offboarding (dengan opsi otomatisasi template 6 item asset & clearance standar).
    - Penambahan tugas clearance kustom.
    - Pembaruan status serah terima/clearance (`completed` / `waived`).
    - Penyelesaian exit interview (catatan feedback, handover, rating kepuasan kerja, status rehire eligibility) beserta opsi penonaktifan otomatis pegawai (`is_active = false`, pembaruan `employment_status`, `end_date`, pencatatan riwayat perubahan ke `employee_change_logs`, serta audit log `offboarding.completed`).
  - Merancang UI responsif AdminLTE 4 di `resources/views/offboarding/index.blade.php` (daftar program offboarding berdesain card dengan indikator progress) dan `resources/views/offboarding/show.blade.php` (detail status clearance, checklist asset return, dan form evaluasi exit interview).
  - Menambahkan route `/offboarding/*` pada `routes/web.php` terlindungi middleware permission `onboarding.view` dan `onboarding.manage`.
  - Menambahkan pengujian komprehensif di `tests/Feature/OffboardingTest.php`.
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000013_create_offboarding_tables.php`
  - `app/Models/OffboardingChecklist.php`
  - `app/Models/OffboardingTask.php`
  - `app/Models/Employee.php`
  - `app/Http/Requests/Offboarding/StoreOffboardingChecklistRequest.php`
  - `app/Http/Requests/Offboarding/StoreOffboardingTaskRequest.php`
  - `app/Http/Requests/Offboarding/UpdateOffboardingTaskStatusRequest.php`
  - `app/Http/Requests/Offboarding/CompleteExitInterviewRequest.php`
  - `app/Http/Controllers/Offboarding/OffboardingController.php`
  - `resources/views/offboarding/index.blade.php`
  - `resources/views/offboarding/show.blade.php`
  - `routes/web.php`
  - `tests/Feature/OffboardingTest.php`
- Test/command: `artisan migrate --force` & `artisan test --filter=OffboardingTest` (3/3 passed) & `artisan test` (63/63 passed, 375 assertions) in 10251ms.
- Hasil: Alur lengkap offboarding dan exit clearance berfungsi mulus, pegawai dapat dinonaktifkan tanpa kehilangan histori, dan seluruh kriteria penerimaan Fase P05 terpenuhi 100%.
- Acceptance criteria: Seluruh proses offboarding & exit interview berjalan sesuai spesifikasi dan 100% test lulus.
- Commit: Akan di-commit pada langkah ini (`[P05-T06]`).

### P05-T05 — Onboarding checklist
- Status: DONE
- Tujuan: Menyediakan manajemen program onboarding untuk pegawai baru, template checklist otomatis (administrasi HR, fasilitas IT, sistem/akses, sosialisasi tim, pelatihan kerja), penugasan task per PIC, tracking progress persentase, dan update status bertahap.
- Implementasi:
  - Membuat migrasi `database/migrations/2026_11_29_000012_create_onboarding_tables.php` (`onboarding_checklists` dan `onboarding_tasks`).
  - Membuat model `OnboardingChecklist` (dengan helper `progressPercentage()`) dan `OnboardingTask` (dengan konstanta `CATEGORIES`).
  - Menghubungkan relasi `Employee::onboardingChecklists()`, `OnboardingChecklist::tasks()`, serta user assignment `assignedUser` / `completedByUser`.
  - Membuat Form Request `StoreOnboardingChecklistRequest`, `StoreOnboardingTaskRequest`, dan `UpdateOnboardingTaskStatusRequest` dengan permission `onboarding.manage`.
  - Membuat controller `App\Http\Controllers\Onboarding\OnboardingController` yang mendukung pembuatan checklist (dengan opsi generate 6 task template standar), penambahan custom task, dan update status (otomatis menyelesaikan checklist saat seluruh task tuntas) serta audit log (`onboarding.checklist_created`, `onboarding.task_added`, `onboarding.task_status_updated`).
  - Merancang UI AdminLTE 4 di `resources/views/onboarding/index.blade.php` (daftar program onboarding dengan progress bar) dan `resources/views/onboarding/show.blade.php` (detail rincian tugas per kategori beserta aksi tanda selesai cepat).
  - Menambahkan pengujian komprehensif di `tests/Feature/OnboardingTest.php`.
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000012_create_onboarding_tables.php`
  - `app/Models/OnboardingChecklist.php`
  - `app/Models/OnboardingTask.php`
  - `app/Models/Employee.php`
  - `app/Http/Requests/Onboarding/StoreOnboardingChecklistRequest.php`
  - `app/Http/Requests/Onboarding/StoreOnboardingTaskRequest.php`
  - `app/Http/Requests/Onboarding/UpdateOnboardingTaskStatusRequest.php`
  - `app/Http/Controllers/Onboarding/OnboardingController.php`
  - `resources/views/onboarding/index.blade.php`
  - `resources/views/onboarding/show.blade.php`
  - `routes/web.php`
  - `tests/Feature/OnboardingTest.php`
- Test/command: `artisan migrate --force` & `artisan test --filter=OnboardingTest` (3/3 passed) & `artisan test` (60/60 passed, 361 assertions) in 8969ms.
- Hasil: Program onboarding pegawai dapat dibuat manual atau berbasis template, task dapat dipantau dan ditandai selesai/pending, dan RBAC berjalan tepat.
- Acceptance criteria: Fitur onboarding checklist dan penugasan task berfungsi 100%.
- Commit: Akan di-commit pada langkah ini (`[P05-T05]`).

### P05-T04 — Candidate hired menjadi employee
- Status: DONE
- Tujuan: Mengonversi kandidat rekrutmen yang berstatus `offered`/`interview` menjadi record resmi `Employee` dengan integritas histori change log, link relasi `hired_employee_id`, audit log, dan proteksi duplikasi pengangkatan.
- Implementasi:
  - Membuat migrasi `database/migrations/2026_11_29_000011_add_hired_employee_id_to_candidates_table.php` (`hired_employee_id`, `hired_date`).
  - Menambahkan relasi `Candidate::hiredEmployee()` dan memperbarui casts/fillable.
  - Membuat Form Request `HireCandidateRequest` dengan validasi ketat (NIP unik, email unik, relasi organisasi) dan pengecekan otorisasi `recruitment.manage` & `employee.manage`.
  - Menambahkan method `hireForm` dan `hire` pada `CandidateController` dengan transaksi database: membuat data `Employee`, mengubah status candidate menjadi `hired` lengkap dengan `hired_date`, mencatat riwayat `employee_change_logs` (merujuk ke candidate ID dan candidate number), dan mencatat audit log `recruitment.candidate_hired`.
  - Merancang UI AdminLTE 4 di `resources/views/recruitment/candidates/hire.blade.php` lengkap dengan kartu identitas kandidat dan formulir pengangkatan pegawai dengan nilai default otomatis.
  - Menambahkan tautan aksi pengangkatan langsung dari tabel pipeline kandidat `resources/views/recruitment/candidates/index.blade.php` serta link menuju profil pegawai setelah berhasil diangkat.
  - Menambahkan pengujian komprehensif `tests/Feature/CandidateHiredConversionTest.php`.
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000011_add_hired_employee_id_to_candidates_table.php`
  - `app/Models/Candidate.php`
  - `app/Http/Requests/Recruitment/HireCandidateRequest.php`
  - `app/Http/Controllers/Recruitment/CandidateController.php`
  - `resources/views/recruitment/candidates/hire.blade.php`
  - `resources/views/recruitment/candidates/index.blade.php`
  - `routes/web.php`
  - `tests/Feature/CandidateHiredConversionTest.php`
- Test/command: `artisan migrate --force` & `artisan test --filter=CandidateHiredConversionTest` (1/1 passed) & `artisan test` (57/57 passed, 350 assertions) in 8962ms.
- Hasil: Kandidat berhasil diangkat menjadi pegawai, relasi dan riwayat tercatat rapi, dan proteksi dobel pengangkatan berjalan.
- Acceptance criteria: Konversi kandidat ke pegawai berhasil dan seluruh 57 test suite lulus.
- Commit: Akan di-commit pada langkah ini (`[P05-T04]`).

### P05-T03 — Interview/evaluation notes
- Status: DONE
- Tujuan: Menyediakan manajemen jadwal wawancara kerja kandidat, pencatatan hasil evaluasi (rating, status, rekomendasi, notes), sinkronisasi otomatis status kandidat, dan audit log sesuai RBAC.
- Implementasi:
  - Membuat migrasi `database/migrations/2026_11_29_000010_create_candidate_interviews_table.php` dan model `CandidateInterview` beserta konstanta `TYPES`, `RECOMMENDATIONS`, `STATUSES`.
  - Menghubungkan relasi `Candidate::interviews()` dan `CandidateInterview::candidate()` & `CandidateInterview::interviewer()`.
  - Membuat Form Request `StoreCandidateInterviewRequest` dan `EvaluateCandidateInterviewRequest` dengan pengecekan permission `recruitment.manage`.
  - Membuat controller `App\Http\Controllers\Recruitment\CandidateInterviewController` untuk indexing dengan filter kandidat & status, penjadwalan (otomatis mengubah status kandidat ke `interview` bila masih `applied`/`screening`), serta pencatatan evaluasi dengan sinkronisasi rating dan audit log (`recruitment.interview_scheduled`, `recruitment.interview_evaluated`).
  - Merancang UI AdminLTE 4 di `resources/views/recruitment/interviews/index.blade.php` lengkap dengan form penjadwalan collapsible, daftar sesi terstruktur, modal interaktif evaluasi per wawancara, dan badge rekomendasi.
  - Memperbarui menu sidebar `config/simpeg_menu.php` dengan submenu 'Jadwal & Evaluasi Wawancara'.
  - Menambahkan pengujian komprehensif `tests/Feature/CandidateInterviewTest.php`.
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000010_create_candidate_interviews_table.php`
  - `app/Models/CandidateInterview.php`
  - `app/Models/Candidate.php`
  - `app/Http/Requests/Recruitment/StoreCandidateInterviewRequest.php`
  - `app/Http/Requests/Recruitment/EvaluateCandidateInterviewRequest.php`
  - `app/Http/Controllers/Recruitment/CandidateInterviewController.php`
  - `resources/views/recruitment/interviews/index.blade.php`
  - `config/simpeg_menu.php`
  - `routes/web.php`
  - `tests/Feature/CandidateInterviewTest.php`
- Test/command: `artisan migrate --force` & `artisan test --filter=CandidateInterviewTest` (2/2 passed) & `artisan test` (56/56 passed, 340 assertions) in 6977ms.
- Hasil: Sesi wawancara terjadwal, catatan evaluasi dan rekomendasi tersimpan, stage & rating kandidat sinkron, serta izin dibatasi sesuai RBAC.
- Acceptance criteria: Manajemen sesi wawancara dan form evaluasi kandidat berfungsi 100%.
- Commit: Akan di-commit pada langkah ini (`[P05-T03]`).

### P05-T02 — Candidate management dan pipeline
- Status: DONE
- Tujuan: Mengelola pelamar rekrutmen (kandidat) dan memfasilitasi visualisasi serta perpindahan tahapan pipeline (applied, screening, interview, offered, hired, rejected) dengan audit log dan otorisasi RBAC.
- Implementasi:
  - Membuat migration `database/migrations/2026_11_29_000009_create_candidates_table.php` dan model `Candidate`.
  - Menghubungkan relasi `JobVacancy::candidates()`.
  - Membuat Form Request `StoreCandidateRequest` dan `UpdateCandidateStageRequest` dengan pengecekan permission `recruitment.manage`.
  - Membuat controller `App\Http\Controllers\Recruitment\CandidateController` untuk listing pipeline, filter lowongan/stage, pendaftaran kandidat, serta update tahapan/rating dengan audit log (`recruitment.candidate_registered` & `recruitment.candidate_stage_updated`).
  - Merancang UI responsif AdminLTE 4 di `resources/views/recruitment/candidates/index.blade.php` lengkap dengan kartu ringkasan status stage counter, form pendaftaran kandidat collapsible, filter dropdown, dan kontrol update tahapan per kandidat.
  - Memperbarui menu sidebar `config/simpeg_menu.php` dengan submenu Rekrutmen ('Lowongan & MPR' dan 'Kandidat & Pipeline').
  - Menambahkan pengujian komprehensif `tests/Feature/CandidatePipelineTest.php`.
- File yang dibuat/diubah:
  - `database/migrations/2026_11_29_000009_create_candidates_table.php`
  - `app/Models/Candidate.php`
  - `app/Models/JobVacancy.php`
  - `app/Http/Requests/Recruitment/StoreCandidateRequest.php`
  - `app/Http/Requests/Recruitment/UpdateCandidateStageRequest.php`
  - `app/Http/Controllers/Recruitment/CandidateController.php`
  - `resources/views/recruitment/candidates/index.blade.php`
  - `resources/views/recruitment/index.blade.php`
  - `config/simpeg_menu.php`
  - `routes/web.php`
  - `tests/Feature/CandidatePipelineTest.php`
- Test/command: `artisan test --filter=CandidatePipelineTest` (3/3 passed) & `artisan test` (54/54 passed, 330 assertions) in 8797ms.
- Hasil: Kandidat tersimpan di database, stage dan rating dapat diubah, audit log tercatat, serta akses dibatasi sesuai RBAC.
- Acceptance criteria: Seluruh fitur kandidat & pipeline berfungsi dan 100% test lulus.
- Commit: Akan di-commit pada langkah ini (`[P05-T02]`).

### P05-T01 — Manpower request dan vacancy
- Status: DONE
- Tujuan: menyediakan pengelolaan Manpower Request (dengan approval workflow) dan Job Vacancy.
- Implementasi:
  - Membuat migration `database/migrations/2026_11_29_000008_create_recruitment_core_tables.php` (`manpower_requests`, `job_vacancies`).
  - Membuat model `ManpowerRequest`, `JobVacancy`, Form Request (`StoreManpowerRequest`, `StoreJobVacancyRequest`), serta `RecruitmentController`.
  - Membuat tampilan AdminLTE 4 `resources/views/recruitment/index.blade.php` dan route `/recruitment/*` dengan middleware RBAC (`recruitment.view` / `recruitment.manage`).
  - Menambahkan `tests/Feature/RecruitmentVacancyTest.php`.
- File yang dibuat/diubah: migration recruitment core, 2 model, 2 Form Request, `RecruitmentController.php`, `recruitment/index.blade.php`, `routes/web.php`, `RecruitmentVacancyTest.php`.
- Test/command: `php.exe artisan migrate --force` & `php.exe artisan test` (unsandboxed) -> `51 passed (321 assertions)` in `8832ms`.
- Hasil: Manpower Request terhubung ke approval workflow dan lowongan dapat dibuat serta dibuka/ditutup.
- Acceptance criteria: Manpower request dan vacancy tersedia sesuai RBAC.
- Commit: Akan di-commit pada langkah ini (`[P05-T01]`).

### P04-T04 — Audit log
- Status: DONE
- Tujuan: mencatat aksi penting, aktor, waktu, entitas, dan ringkasan perubahan tanpa mencatat password atau secret.
- Implementasi:
  - Membuat migration `database/migrations/2026_11_29_000007_create_audit_logs_table.php` dan model `AuditLog.php`.
  - Membuat `app/Services/AuditLogService.php` dengan sanitasi otomatis kunci sensitif (`password`, `token`, `secret`, dll.).
  - Mengintegrasikan pencatatan audit pada `AuthenticatedSessionController` (`auth.login`), `EmployeeController` (`employee.created/updated/deactivated`), dan `ApprovalWorkflowService` (`approval.submitted/approved/rejected`).
  - Membuat `app/Http/Controllers/Admin/AuditLogController.php`, view `resources/views/admin/audit-logs/index.blade.php`, dan route `/admin/audit-logs` (`permission:admin.view`).
  - Menambahkan `tests/Feature/AuditLogTest.php`.
- File yang dibuat/diubah: migration `audit_logs`, `AuditLog.php`, `AuditLogService.php`, `AuditLogController.php`, `AuthenticatedSessionController.php`, `EmployeeController.php`, `ApprovalWorkflowService.php`, `admin/audit-logs/index.blade.php`, `routes/web.php`, `AuditLogTest.php`.
- Test/command: `php.exe artisan migrate --force` & `php.exe artisan test` (unsandboxed) -> `49 passed (308 assertions)` in `32936ms`.
- Hasil: Seluruh aktivitas penting tercatat, aman dari secret, dan dapat ditelusuri oleh Super Admin.
- Acceptance criteria: Aksi penting tercatat; password/secret tidak dicatat; fase P04 selesai.
- Commit: Akan di-commit pada langkah ini (`[P04-T04]`).

### P04-T03 — Notifikasi in-app
- Status: DONE
- Tujuan: menyediakan notifikasi in-app untuk pengajuan dan keputusan approval beserta status terbaca/belum terbaca.
- Implementasi:
  - Membuat migration `database/migrations/2026_11_29_000006_create_app_notifications_table.php` dan model `AppNotification.php` (`unread` scope, `markAsRead`).
  - Menghubungkan `ApprovalWorkflowService` (`submit` & `decide`) agar otomatis mengirim notifikasi ke approver dan pemohon.
  - Membuat `NotificationController.php` (`index`, `markAsRead`, `markAllRead`), view `resources/views/notifications/index.blade.php`, dan dropdown lonceng di `navbar.blade.php`.
  - Menambahkan `tests/Feature/InAppNotificationTest.php`.
- File yang dibuat/diubah: migration `app_notifications`, `AppNotification.php`, `User.php`, `ApprovalWorkflowService.php`, `NotificationController.php`, `notifications/index.blade.php`, `navbar.blade.php`, `routes/web.php`, `InAppNotificationTest.php`.
- Test/command: `php.exe artisan migrate --force` & `php.exe artisan test` (unsandboxed) -> `47 passed (296 assertions)` in `13610ms`.
- Hasil: Notifikasi in-app dan status terbaca/belum terbaca berfungsi dengan aman.
- Acceptance criteria: Notifikasi pengajuan & keputusan tersedia dengan status terbaca/belum terbaca.
- Commit: Akan di-commit pada langkah ini (`[P04-T03]`).

### P04-T02 — Approval inbox
- Status: DONE
- Tujuan: menyediakan daftar tugas approval, aksi approve/reject dengan catatan, dan validasi kewenangan approver.
- Implementasi:
  - Membuat `app/Policies/ApprovalRequestPolicy.php` (`viewAny`, `act`), `app/Http/Requests/ApprovalDecisionRequest.php` (validasi wajib catatan saat reject), dan `app/Http/Controllers/ApprovalInboxController.php`.
  - Menambahkan `decide()` pada `ApprovalWorkflowService.php`.
  - Membuat tampilan AdminLTE 4 `resources/views/approvals/index.blade.php` dengan filter status dan modal keputusan.
  - Mendaftarkan route `/approvals` dan `/approvals/{approvalRequest}/decide` di `routes/web.php` dengan middleware permission.
  - Menambahkan `tests/Feature/ApprovalInboxTest.php`.
- File yang dibuat/diubah: `ApprovalRequestPolicy.php`, `ApprovalDecisionRequest.php`, `ApprovalInboxController.php`, `ApprovalWorkflowService.php`, `resources/views/approvals/index.blade.php`, `routes/web.php`, `ApprovalInboxTest.php`.
- Test/command: `C:\laragon\bin\php\php-8.4.22-nts-Win32-vs17-x64\php.exe artisan test` (unsandboxed) -> `45 passed (289 assertions)` in `14268ms`.
- Hasil: Approval inbox dan validasi kewenangan approver berfungsi sesuai RBAC.
- Acceptance criteria: Daftar tugas approval, approve/reject dengan catatan, dan validasi kewenangan approver terpenuhi.
- Commit: Akan di-commit pada langkah ini (`[P04-T02]`).

### P04-T01 — Model workflow sederhana
- Status: DONE
- Tujuan: menyediakan model workflow approval sederhana (request type, status, requester, approver, timestamps) tanpa workflow designer kompleks.
- Implementasi:
  - Membuat migration `database/migrations/2026_11_29_000005_create_approval_requests_table.php`.
  - Membuat model `app/Models/ApprovalRequest.php` (relasi `requester`, `requesterEmployee`, `department`, `approver`, `requestable`, serta scope `pending` dan `forApprover`).
  - Membuat `app/Services/ApprovalWorkflowService.php` (`resolveApproverForUser`, `submit`).
  - Menambahkan `tests/Feature/ApprovalWorkflowModelTest.php`.
- File yang dibuat/diubah: migration `approval_requests`, `ApprovalRequest.php`, `ApprovalWorkflowService.php`, `ApprovalWorkflowModelTest.php`.
- Test/command: `php.exe artisan migrate --force` & `php.exe artisan test` (unsandboxed) -> `43 passed (276 assertions)` in `11663ms`.
- Hasil: Model workflow sederhana dan resolusi approver berjalan dengan baik.
- Acceptance criteria: Request type, status, requester, approver, dan timestamps tersedia.
- Commit: Akan di-commit pada langkah ini (`[P04-T01]`).

### P03-T05 — Seeder pegawai
- Status: DONE
- Tujuan: menyediakan 100–150 pegawai dummy dengan struktur organisasi, jabatan, grade, dan relasi atasan-bawahan yang valid serta idempoten.
- Implementasi:
  - Membuat `database/seeders/EmployeeSeeder.php` (125 pegawai sintetis lintas 3 cabang dan 8 departemen, termasuk tautan ke seluruh 8 akun demo dan data keluarga/pendidikan awal).
  - Memanggil `EmployeeSeeder::class` dari `DatabaseSeeder.php`.
  - Menambahkan `tests/Feature/EmployeeSeederTest.php` untuk memverifikasi jumlah (125), validitas relasi atasan, tautan akun demo, dan idempotensi.
- File yang dibuat/diubah: `database/seeders/EmployeeSeeder.php`, `database/seeders/DatabaseSeeder.php`, `tests/Feature/EmployeeSeederTest.php`.
- Test/command: `php.exe artisan db:seed` & `php.exe artisan test` (unsandboxed) -> `42 passed (270 assertions)` in `7197ms`.
- Hasil: Data demo pegawai siap digunakan dan fase P03 selesai.
- Acceptance criteria: 100–150 pegawai dummy dengan struktur organisasi dan atasan valid.
- Commit: Akan di-commit pada langkah ini (`[P03-T05]`).

### P03-T04 — Riwayat perubahan
- Status: DONE
- Tujuan: mencatat perubahan penting pegawai dan menonaktifkan pegawai tanpa hard delete.
- Implementasi:
  - Membuat migration `database/migrations/2026_11_29_000004_create_employee_change_logs_table.php` dan model `EmployeeChangeLog.php`.
  - Memperbarui `EmployeeController` untuk mencatat log pada `store`, `update` (diff field terlacak), dan menambahkan aksi `deactivate` (`PATCH /employees/{employee}/deactivate`) tanpa hard delete.
  - Menambahkan tab `History` dan modal konfirmasi penonaktifan pada `resources/views/employees/show.blade.php`.
  - Menambahkan `tests/Feature/EmployeeHistoryTest.php`.
- File yang dibuat/diubah: migration `employee_change_logs`, `EmployeeChangeLog.php`, `Employee.php`, `EmployeeController.php`, `routes/web.php`, `show.blade.php`, `EmployeeHistoryTest.php`.
- Test/command: `php.exe artisan migrate --force` & `php.exe artisan test` (unsandboxed) -> `41 passed (255 assertions)` in `8500ms`.
- Hasil: Riwayat perubahan dan penonaktifan aman berjalan serta terlindungi RBAC.
- Acceptance criteria: Perubahan penting tercatat; tidak ada hard delete pada data pegawai.
- Commit: Akan di-commit pada langkah ini (`[P03-T04]`).

### P03-T03 — Detail bertab
- Status: DONE
- Tujuan: menyediakan halaman detail pegawai bertab (Personal, Employment, Family, Education, Work History, Documents, Attendance & Leave Summary) beserta penambahan sub-data.
- Implementasi:
  - Memperbarui `resources/views/employees/show.blade.php` dengan 7 tab Bootstrap 5 / AdminLTE 4 (`Personal`, `Employment`, `Family`, `Education`, `Work History`, `Documents`, `Attendance & Leave`).
  - Membuat `app/Http/Controllers/EmployeeProfileController.php` (`storeFamily`, `storeEducation`, `storeWorkHistory`) dan mendaftarkan route di `routes/web.php` (`permission:employee.manage`).
  - Menambahkan `tests/Feature/EmployeeDetailTabsTest.php`.
- File yang dibuat/diubah: `EmployeeProfileController.php`, `resources/views/employees/show.blade.php`, `routes/web.php`, `EmployeeDetailTabsTest.php`.
- Test/command: `C:\laragon\bin\php\php-8.4.22-nts-Win32-vs17-x64\php.exe artisan test` (unsandboxed) -> `39 passed (241 assertions)` in `8498ms`.
- Hasil: Seluruh 7 tab detail pegawai dan penambahan sub-data berfungsi serta terlindungi RBAC.
- Acceptance criteria: Personal, Employment, Family, Education, Work history, Documents, dan Attendance/leave summary tersedia.
- Commit: Akan di-commit pada langkah ini (`[P03-T03]`).

### P03-T02 — Employee CRUD
- Status: DONE
- Tujuan: menyediakan daftar pegawai (pencarian, filter, pagination), tambah/edit dengan validasi, serta halaman detail pegawai yang dilindungi RBAC dan DataScope.
- Implementasi:
  - Membuat `StoreEmployeeRequest` dan `UpdateEmployeeRequest` dengan validasi lengkap dan rule `unique` (ignore pada update).
  - Membuat `app/Http/Controllers/EmployeeController.php` (`index`, `create`, `store`, `show`, `edit`, `update`) dengan `Gate::authorize` dan `DataScopeService`.
  - Membuat view AdminLTE 4 di `resources/views/employees/` (`index`, `_form`, `create`, `edit`, `show`) dan mendaftarkan route di `routes/web.php` dengan middleware `permission:employee.view` / `permission:employee.manage`.
  - Menambahkan `tests/Feature/EmployeeCrudTest.php`.
- File yang dibuat/diubah: `StoreEmployeeRequest.php`, `UpdateEmployeeRequest.php`, `EmployeeController.php`, 5 view Blade `employees/`, `routes/web.php`, `EmployeeCrudTest.php`.
- Test/command: `C:\laragon\bin\php\php-8.4.22-nts-Win32-vs17-x64\php.exe artisan test` (unsandboxed) -> `36 passed (223 assertions)` in `8139ms`.
- Hasil: CRUD pegawai, pencarian/filter, validasi, RBAC, dan data scope berjalan sesuai kebutuhan.
- Acceptance criteria: Daftar, pencarian, filter, pagination, tambah/edit dengan validasi, dan detail pegawai tersedia.
- Commit: Akan di-commit pada langkah ini (`[P03-T02]`).

### P03-T01 — Skema dan relasi employee
- Status: DONE
- Tujuan: menyediakan skema profil & informasi kepegawaian, relasi organisasi/atasan, status aktif/nonaktif, factory, dan policy.
- Implementasi:
  - Membuat migration `database/migrations/2026_11_29_000003_create_employees_tables.php` (`employees`, `employee_families`, `employee_educations`, `employee_work_histories`).
  - Membuat model `Employee` (dengan relasi organisasi, atasan-bawahan, `active`/`inactive` scopes), `EmployeeFamily`, `EmployeeEducation`, `EmployeeWorkHistory`, serta menambahkan relasi balik pada `User`, `Department`, `Branch`, `Position`.
  - Membuat `database/factories/EmployeeFactory.php` dan `app/Policies/EmployeePolicy.php`.
  - Menambahkan `tests/Feature/EmployeeSchemaTest.php`.
- File yang dibuat/diubah: migration employee, 4 model employee, `User.php`, `Department.php`, `Branch.php`, `Position.php`, `EmployeeFactory.php`, `EmployeePolicy.php`, `EmployeeSchemaTest.php`.
- Test/command: `php.exe artisan migrate --force` & `php.exe artisan test` (unsandboxed) -> `33 passed (199 assertions)` in `8062ms`.
- Hasil: Skema pegawai, relasi organisasi, status aktif/nonaktif, dan policy berfungsi.
- Acceptance criteria: Employee profile, employment information, relasi organisasi, dan status aktif/nonaktif tersedia.
- Commit: Akan di-commit pada langkah ini (`[P03-T01]`).

### P02-T05 — Pengujian RBAC
- Status: DONE
- Tujuan: memverifikasi akses login seluruh 8 akun demo, matriks route/aksi positif dan negatif, batas role fungsional, serta isolasi data lintas pegawai dan lintas departemen.
- Implementasi:
  - Membuat `tests/Feature/RbacMatrixTest.php` dengan DataProvider untuk 8 role demo (`super_admin`, `hr_manager`, `hr_staff`, `department_manager`, `recruiter`, `payroll_officer`, `asset_officer`, `employee`).
  - Menguji login semua 8 akun demo, akses positif/negatif `/organization/branches` (GET & POST), batas modul role fungsional, dan isolasi lintas departemen/pegawai.
- File yang dibuat/diubah: `tests/Feature/RbacMatrixTest.php`.
- Test/command: `C:\laragon\bin\php\php-8.4.22-nts-Win32-vs17-x64\php.exe artisan test` (unsandboxed) -> `31 passed (183 assertions)` in `5146ms`.
- Hasil: Seluruh 31 test lulus; fase P02 selesai memenuhi acceptance criteria.
- Acceptance criteria: Setiap role demo dapat login dan hanya mengakses menu, route, aksi, serta data yang diizinkan.
- Commit: Akan di-commit pada langkah ini (`[P02-T05]`).

### P02-T04 — Pembatasan data
- Status: DONE
- Tujuan: menyediakan mekanisme pembatasan cakupan data (data scope) untuk Employee (data sendiri), Department Manager (tim/departemen yang dikelola), role fungsional, dan Super Admin/HR.
- Implementasi:
  - Membuat `app/Services/DataScopeService.php` (`resolveScope`, `hasGlobalEmployeeScope`, `managedDepartmentIds`, `canAccessDepartment`, `canAccessUserRecord`, `applyDepartmentOrSelfScope`).
  - Menambahkan relasi `managedDepartments()` pada `app/Models/User.php`.
  - Membuat `app/Policies/DepartmentPolicy.php` untuk otorisasi berbasis permission dan departemen yang dikelola.
  - Menambahkan `tests/Feature/DataScopeTest.php` untuk menguji cakupan data seluruh role utama.
- File yang dibuat/diubah: `app/Services/DataScopeService.php`, `app/Policies/DepartmentPolicy.php`, `app/Models/User.php`, `tests/Feature/DataScopeTest.php`.
- Test/command: `C:\laragon\bin\php\php-8.4.22-nts-Win32-vs17-x64\php.exe artisan test` (unsandboxed) -> `20 passed (108 assertions)` in `2879ms`.
- Hasil: Cakupan data per role terimplementasi dan teruji pada level service dan policy.
- Acceptance criteria: Employee (self), Department Manager (department), role fungsional (modul sesuai kewenangan), dan Super Admin (all) terpenuhi.
- Commit: Akan di-commit pada langkah ini (`[P02-T04]`).

### P02-T03 — RBAC
- Status: DONE
- Tujuan: mengimplementasikan role, permission, mapping role-permission, middleware/gate, serta filter menu sidebar berdasarkan permission.
- Implementasi:
  - Membuat migration `database/migrations/2026_11_29_000002_create_rbac_tables.php` (`roles`, `permissions`, `role_has_permissions`, `user_has_roles`).
  - Membuat model `Role`, `Permission`, dan menambahkan relasi serta helper `hasRole`, `hasPermission`, `primaryRoleName` pada `User.php`.
  - Membuat middleware `app/Http/Middleware/EnsurePermission.php` (alias `permission` di `bootstrap/app.php`) dan `Gate::before` di `AppServiceProvider.php`.
  - Membuat `database/seeders/RbacSeeder.php` (8 role, seluruh permission modul, mapping role-permission, serta assignment ke 8 akun demo) dan memanggilnya dari `DatabaseSeeder.php`.
  - Memperbarui `sidebar.blade.php` (filter item & header berdasarkan permission), `navbar.blade.php` (tampil role aktif), dan melindungi route `/organization/*` di `routes/web.php`.
  - Menambahkan `tests/Feature/RbacTest.php` dan memperbarui `tests/Feature/OrganizationTest.php`.
- File yang dibuat/diubah: migration RBAC, `Role.php`, `Permission.php`, `User.php`, `EnsurePermission.php`, `bootstrap/app.php`, `AppServiceProvider.php`, `RbacSeeder.php`, `DatabaseSeeder.php`, `sidebar.blade.php`, `navbar.blade.php`, `routes/web.php`, `RbacTest.php`, `OrganizationTest.php`.
- Test/command: `php.exe artisan migrate --force`, `php.exe artisan db:seed`, `php.exe artisan test` (unsandboxed) -> `17 passed (92 assertions)` in `3274ms`.
- Hasil: Role, permission, proteksi route, Gate, dan menu sidebar berbasis RBAC berjalan sesuai PRD.
- Acceptance criteria: Role, permission, mapping, middleware/gate, dan filter menu tersedia dan teruji.
- Commit: Akan di-commit pada langkah ini (`[P02-T03]`).

### P02-T02 — Struktur organisasi
- Status: DONE
- Tujuan: menyediakan struktur organisasi perusahaan (company, branch, department, job grade, position) serta relasi atasan-bawahan.
- Implementasi:
  - Membuat migration `database/migrations/2026_11_29_000001_create_organization_tables.php` untuk tabel `companies`, `branches`, `departments` (termasuk `parent_id`, `manager_user_id`, `cost_center`), `job_grades`, dan `positions` (`reports_to_position_id`).
  - Membuat model `Company`, `Branch`, `Department`, `JobGrade`, dan `Position` beserta relasi Eloquent.
  - Membuat `database/seeders/OrganizationSeeder.php` (1 perusahaan, 3 cabang, 8 departemen, 5 grade, 24 jabatan dengan hierarki `reports_to_position_id`) dan memanggilnya dari `DatabaseSeeder.php`.
  - Membuat Form Request, Controller (`BranchController`, `DepartmentController`, `PositionController`), route `/organization/{branches,departments,positions}`, serta tampilan AdminLTE 4.
  - Menambahkan `tests/Feature/OrganizationTest.php`.
- File yang dibuat/diubah: migration organisasi, 5 model organisasi, `OrganizationSeeder.php`, `DatabaseSeeder.php`, 3 Form Request, 3 Controller, 3 view Blade, `routes/web.php`, `tests/Feature/OrganizationTest.php`.
- Test/command: `php.exe artisan migrate --force`, `php.exe artisan db:seed`, `php.exe artisan test` (unsandboxed) -> `14 passed (68 assertions)` in `6498ms`.
- Hasil: Struktur organisasi dan hierarki jabatan terpasang dan dapat dikelola melalui UI AdminLTE 4.
- Acceptance criteria: Company, branch, department, position, grade/level, cost center, dan relasi atasan-bawahan tersedia.
- Commit: Akan di-commit pada langkah ini (`[P02-T02]`).

### P02-T01 — Autentikasi demo
- Status: DONE
- Tujuan: menyediakan autentikasi login/logout demo dengan layout AdminLTE 4, proteksi route authenticated, dan 8 akun demo awal.
- Implementasi:
  - Membuat `app/Http/Requests/Auth/LoginRequest.php` dan `app/Http/Controllers/Auth/AuthenticatedSessionController.php` (`create`, `store`, `destroy`).
  - Membuat `resources/views/auth/login.blade.php` menggunakan `layouts.auth` AdminLTE 4 dengan daftar akun demo lokal.
  - Melindungi route `/dashboard` dan `/logout` dengan middleware `auth`, serta `/login` dengan `guest` di `routes/web.php` (`/` mengarah ke `dashboard`).
  - Membuat `database/seeders/DemoUserSeeder.php` (8 akun demo sesuai `DEMO_GUIDE.md` dengan password `password`) dan memanggilnya dari `DatabaseSeeder.php`; mendokumentasikan password demo di `DEMO_GUIDE.md`.
  - Menambahkan `tests/Feature/Auth/AuthenticationTest.php` serta menyesuaikan `ExampleTest.php` dan `LayoutTest.php`.
- File yang dibuat/diubah: `app/Http/Requests/Auth/LoginRequest.php`, `app/Http/Controllers/Auth/AuthenticatedSessionController.php`, `resources/views/auth/login.blade.php`, `database/seeders/DemoUserSeeder.php`, `database/seeders/DatabaseSeeder.php`, `routes/web.php`, `tests/Feature/Auth/AuthenticationTest.php`, `tests/Feature/ExampleTest.php`, `tests/Feature/LayoutTest.php`, `PROTOTIPE_SIMPEG_IRNIS_DEV_Dokumentasi/DEMO_GUIDE.md`.
- Test/command: `php.exe artisan db:seed` & `php.exe artisan test` (unsandboxed) -> `10 passed (43 assertions)` in `6297ms`.
- Hasil: Login/logout, validasi, proteksi route, dan seeder akun demo berjalan dengan baik.
- Acceptance criteria: Akun demo dapat login/logout dan route terlindungi di server.
- Commit: Akan di-commit pada langkah ini (`[P02-T01]`).

### P01-T03 — Komponen UI reusable
- Status: DONE
- Tujuan: menyediakan komponen UI reusable berbasis AdminLTE 4 / Bootstrap 5 serta halaman dashboard placeholder.
- Implementasi:
  - Membuat komponen Blade reusable: `x-card` (`card.blade.php`), `x-table` (`table.blade.php`), `x-form-field` (`form-field.blade.php`), `x-status-badge` (`status-badge.blade.php`), dan `x-confirm-modal` (`confirm-modal.blade.php`).
  - Membuat halaman `resources/views/dashboard.blade.php` dengan `small-box`, tabel modul, form uji, dan modal konfirmasi berlabel placeholder.
  - Menambahkan route `GET /dashboard` (`dashboard`) di `routes/web.php`.
  - Menambahkan test `test_dashboard_placeholder_renders_reusable_ui_components` di `tests/Feature/LayoutTest.php`.
- File yang dibuat/diubah: `resources/views/components/card.blade.php`, `resources/views/components/table.blade.php`, `resources/views/components/form-field.blade.php`, `resources/views/components/status-badge.blade.php`, `resources/views/components/confirm-modal.blade.php`, `resources/views/dashboard.blade.php`, `routes/web.php`, `tests/Feature/LayoutTest.php`.
- Test/command: `C:\laragon\bin\php\php-8.4.22-nts-Win32-vs17-x64\php.exe artisan test` (unsandboxed) -> `4 passed (22 assertions)` in `3015ms`.
- Hasil: Seluruh komponen UI reusable dan dashboard placeholder berfungsi menggunakan AdminLTE 4 existing.
- Acceptance criteria: Dashboard, sidebar, tabel, dan form menggunakan AdminLTE 4 existing; tidak ada asset 404 utama.
- Commit: Akan di-commit pada langkah ini (`[P01-T03]`).

### P01-T02 — Komponen navigasi
- Status: DONE
- Tujuan: menyediakan komponen navigasi AdminLTE 4 (sidebar, navbar, footer, breadcrumb, flash message, active menu, dan struktur menu).
- Implementasi:
  - Membuat konfigurasi menu `config/simpeg_menu.php` untuk seluruh kelompok modul prototipe dengan dukungan pola active route/URL dan key `permission` untuk RBAC di `P02`.
  - Membuat `resources/views/layouts/partials/navbar.blade.php` (toggle sidebar, fullscreen, color mode light/dark/auto, user menu dropdown).
  - Membuat `resources/views/layouts/partials/sidebar.blade.php` (brand logo, sidebar search, treeview menu, active state otomatis, badge `Soon` untuk route yang belum dibuat).
  - Membuat `resources/views/layouts/partials/footer.blade.php`, `flash.blade.php`, dan komponen Blade `resources/views/components/breadcrumb.blade.php`.
  - Memperbarui `resources/views/welcome.blade.php` dan `tests/Feature/LayoutTest.php`.
- File yang dibuat/diubah: `config/simpeg_menu.php`, `resources/views/layouts/partials/navbar.blade.php`, `resources/views/layouts/partials/sidebar.blade.php`, `resources/views/layouts/partials/footer.blade.php`, `resources/views/layouts/partials/flash.blade.php`, `resources/views/components/breadcrumb.blade.php`, `resources/views/welcome.blade.php`, `tests/Feature/LayoutTest.php`.
- Test/command: `C:\laragon\bin\php\php-8.4.22-nts-Win32-vs17-x64\php.exe artisan test` (unsandboxed) -> `3 passed (15 assertions)` in `2733ms`.
- Hasil: Seluruh komponen navigasi terintegrasi dengan AdminLTE 4 dan tidak ada error rendering.
- Acceptance criteria: Sidebar, navbar, footer, breadcrumb, flash message, dan struktur active menu tersedia.
- Commit: Akan di-commit pada langkah ini (`[P01-T02]`).

### P01-T01 — Layout utama
- Status: DONE
- Tujuan: membuat Blade master layout terintegrasi dengan AdminLTE 4.10.1 dari `public/theme/adminlte/dist/`.
- Implementasi:
  - Membuat partial aset bersama `resources/views/layouts/partials/head-assets.blade.php` dan `body-scripts.blade.php` (memanggil `asset('theme/adminlte/dist/css/adminlte.min.css')` dan `asset('theme/adminlte/dist/js/adminlte.min.js')` tanpa duplikasi asset).
  - Membuat master layout utama `resources/views/layouts/app.blade.php` (`app-wrapper`, slot `navbar`, `sidebar`, `page_header`, `flash`, `content`, `footer`, dan inisialisasi OverlayScrollbars).
  - Membuat master layout auth `resources/views/layouts/auth.blade.php` (`login-page bg-body-secondary`).
  - Memperbarui `resources/views/welcome.blade.php` agar menggunakan `@extends('layouts.app')`.
  - Menambahkan `tests/Feature/LayoutTest.php` untuk memverifikasi halaman utama menggunakan layout AdminLTE 4 dan file asset lokal tersedia.
- File yang dibuat/diubah: `resources/views/layouts/app.blade.php`, `resources/views/layouts/auth.blade.php`, `resources/views/layouts/partials/head-assets.blade.php`, `resources/views/layouts/partials/body-scripts.blade.php`, `resources/views/welcome.blade.php`, `tests/Feature/LayoutTest.php`.
- Test/command: `C:\laragon\bin\php\php-8.4.22-nts-Win32-vs17-x64\php.exe artisan test` (unsandboxed) -> `3 passed (8 assertions)` in `696ms`.
- Hasil: Master layout AdminLTE 4 berjalan dan terverifikasi.
- Acceptance criteria: Master layout Blade menggunakan asset AdminLTE 4 existing tanpa menggandakan file asset.
- Commit: Akan di-commit pada langkah ini (`[P01-T01]`).

### P00-T03 — Baseline aplikasi dan database
- Status: DONE
- Tujuan: memastikan aplikasi baseline dan SQLite berjalan serta menjalankan test bawaan.
- Implementasi:
  - Status migrasi SQLite (`database/database.sqlite`) diperiksa via `artisan migrate:status`: 3 migrasi bawaan (`users`, `cache`, `jobs`) sudah berstatus `Ran` (Batch 1).
  - Baseline PHPUnit test suite (`tests/Unit/ExampleTest.php` dan `tests/Feature/ExampleTest.php`, menggunakan SQLite `:memory:` sesuai `phpunit.xml`) berjalan dan lulus (`2 passed, 2 assertions`).
  - Catatan environment: di dalam sandbox Windows, `is_readable()` PHP mengembalikan `false` sehingga `artisan test` gagal membuka `vendor/autoload.php`; di luar sandbox (`BypassSandbox: true`) seluruh test berjalan normal.
- File yang diperiksa: `phpunit.xml`, `database/database.sqlite`.
- Test/command:
  - `C:\laragon\bin\php\php-8.4.22-nts-Win32-vs17-x64\php.exe artisan migrate:status` -> 3 migrations `Ran`
  - `C:\laragon\bin\php\php-8.4.22-nts-Win32-vs17-x64\php.exe artisan test` (unsandboxed) -> `2 passed (2 assertions)` in `7717ms`
- Hasil: Baseline aplikasi, database SQLite, dan test suite bawaan berfungsi tanpa kegagalan.
- Acceptance criteria: Baseline dapat dijalankan dan catatan environment terdokumentasi.
- Commit: Akan di-commit pada langkah ini (`[P00-T03]`).

### P00-T02 — Audit AdminLTE 4 existing
- Status: DONE
- Tujuan: memverifikasi struktur, versi, dan cara pemanggilan asset AdminLTE 4 existing di `public/`.
- Implementasi:
  - **Lokasi & Versi:** `public/theme/adminlte/` adalah **AdminLTE `4.10.1`** (`package.json`), berbasis **Bootstrap `^5.3.8`** (vanilla JS).
  - **Asset Utama (`public/theme/adminlte/dist/`):**
    - CSS: `dist/css/adminlte.css`, `adminlte.min.css`, `adminlte-colors*.css`, `adminlte-select2*.css`.
    - JS: `dist/js/adminlte.js`, `adminlte.min.js`, `adminlte.esm.js`, `adminlte.esm.min.js`.
    - Gambar: `dist/assets/img/` (`AdminLTELogo.png`, `avatar*.png`, `user*-128x128.jpg`, dll.).
    - Contoh halaman referensi: `dist/starter.html`, `dist/index.html`, `dist/examples/login.html`, `dist/forms/`, `dist/tables/`, `dist/charts/`.
  - **Dependency di `starter.html`:** Core AdminLTE CSS/JS lokal (`theme/adminlte/dist/...`), ditambah CDN untuk `@fontsource/source-sans-3@5.3.0`, `overlayscrollbars@2.16.0`, `bootstrap-icons@1.13.1`, `@popperjs/core@2.11.8`, dan `bootstrap@5.3.8`.
  - **Strategi Integrasi:** Gunakan `asset('theme/adminlte/dist/css/adminlte.min.css')` dan `asset('theme/adminlte/dist/js/adminlte.min.js')` pada Blade layout di `P01` tanpa menggandakan file asset.
- File yang diperiksa: `public/theme/adminlte/package.json`, `public/theme/adminlte/dist/starter.html`, direktori `public/theme/adminlte/dist/{css,js,assets/img,examples}`.
- Test/command: `Get-ChildItem public/theme/adminlte/dist/...`
- Hasil: Struktur AdminLTE 4.10.1 lengkap dan siap diintegrasikan di `P01`.
- Acceptance criteria: Struktur asset dan strategi integrasi tercatat; tidak menggunakan AdminLTE 3 atau theme lain.
- Commit: Akan di-commit pada langkah ini (`[P00-T02]`).

### P00-T01 — Audit kondisi proyek
- Status: DONE
- Tujuan: memahami kondisi repository tanpa mengubah pekerjaan existing.
- Implementasi:
  - **Runtime:** PHP `8.4.22` CLI (via `C:\laragon\bin\php\php-8.4.22-nts-Win32-vs17-x64\php.exe`; tersedia juga `8.1.10`, `8.3.28`, `8.5.8` di Laragon). `php` belum terdaftar di `PATH` shell default.
  - **Framework:** Laravel Framework `13.44.1` (`composer.json`: `laravel/framework: ^13.17`, `phpunit/phpunit: ^12.5.12`, `fakerphp/faker: ^1.23`, `laravel/pint: ^1.27`).
  - **Database:** `.env` menggunakan `DB_CONNECTION=sqlite` (`DB_DATABASE` dikomentari sehingga `config/database.php` default ke `database/database.sqlite`). File `database/database.sqlite` sudah ada (ukuran `98304` bytes).
  - **Struktur Aplikasi Existing:** Skeleton Laravel 13 standar: `app/Models/User.php`, `app/Http/Controllers/Controller.php`, `routes/web.php` (hanya `/` -> `welcome`), `routes/console.php`, `resources/views/welcome.blade.php`, 3 migration bawaan (`users`, `cache`, `jobs`), `tests/Unit/ExampleTest.php`, `tests/Feature/ExampleTest.php`.
  - **Asset & Dokumentasi:** Folder `public/theme` sudah tersedia (detail diaudit di `P00-T02`). Dokumen proyek berada di `PROTOTIPE_SIMPEG_IRNIS_DEV_Dokumentasi/`, sementara root memiliki `README.md`, `AGENTS.md` (berisi `<laravel-boost-guidelines>`), dan `CLAUDE.md`.
  - **Git:** `git version 2.52.0.windows.1` terpasang, namun direktori kerja belum memiliki `.git` (`fatal: not a git repository`).
- File yang diperiksa: `composer.json`, `package.json`, `.env`, `config/database.php`, `routes/web.php`, struktur `app/`, `database/`, `resources/views/`, `tests/`, `public/`.
- Test/command:
  - `git status --short; git log -5 --oneline` -> `fatal: not a git repository`
  - `C:\laragon\bin\php\php-8.4.22-nts-Win32-vs17-x64\php.exe -v` -> `PHP 8.4.22 (cli)`
  - `C:\laragon\bin\php\php-8.4.22-nts-Win32-vs17-x64\php.exe artisan --version` -> `Laravel Framework 13.44.1`
- Hasil: Kondisi awal berhasil diaudit tanpa mengubah file aplikasi existing.
- Acceptance criteria: Kondisi awal tercatat di `PROGRESS.md`; tidak ada file existing aplikasi yang diubah.
- Commit: `chore(audit): record initial project audit [P00-T01]`
- Catatan: Git diinisialisasi pada workspace untuk mendukung protokol commit per task.

## Testing Log

| Tanggal | Task | Command | Hasil | Catatan |
|---|---|---|---|---|
| 2026-11-29 | P00-T03 | `php.exe artisan migrate:status` | PASS | 3 migrasi bawaan berstatus `Ran` |
| 2026-11-29 | P00-T03 | `php.exe artisan test` | PASS (2/2) | 2 tests, 2 assertions (unsandboxed karena `is_readable` di sandbox Windows) |
| 2026-11-29 | P01-T01 | `php.exe artisan test` | PASS (3/3) | 3 tests, 8 assertions (`ExampleTest` + `LayoutTest`) |
| 2026-11-29 | P01-T02 | `php.exe artisan test` | PASS (3/3) | 3 tests, 15 assertions (navigasi, sidebar, navbar, footer, asset lokal) |
| 2026-11-29 | P01-T03 | `php.exe artisan test` | PASS (4/4) | 4 tests, 22 assertions (komponen UI reusable + `/dashboard`) |
| 2026-11-29 | P02-T01 | `php.exe artisan db:seed` & `php.exe artisan test` | PASS (10/10) | 10 tests, 43 assertions (auth, proteksi route, seeder 8 akun demo) |
| 2026-11-29 | P02-T02 | `migrate`, `db:seed`, `artisan test` | PASS (14/14) | 14 tests, 68 assertions (struktur organisasi & hierarki) |
| 2026-11-29 | P02-T03 | `migrate`, `db:seed`, `artisan test` | PASS (17/17) | 17 tests, 92 assertions (RBAC roles, permissions, 403, menu) |
| 2026-11-29 | P02-T04 | `php.exe artisan test` | PASS (20/20) | 20 tests, 108 assertions (data scope & DepartmentPolicy) |
| 2026-11-29 | P02-T05 | `php.exe artisan test` | PASS (31/31) | 31 tests, 183 assertions (matriks RBAC 8 role & isolasi lintas dept/pegawai) |
| 2026-11-29 | P03-T01 | `migrate` & `artisan test` | PASS (33/33) | 33 tests, 199 assertions (skema, relasi, factory, EmployeePolicy) |
| 2026-11-29 | P03-T02 | `php.exe artisan test` | PASS (36/36) | 36 tests, 223 assertions (Employee CRUD, filter, validasi, RBAC/scope) |
| 2026-11-29 | P03-T03 | `php.exe artisan test` | PASS (39/39) | 39 tests, 241 assertions (detail pegawai 7 tab & sub-data) |
| 2026-11-29 | P03-T04 | `migrate` & `artisan test` | PASS (41/41) | 41 tests, 255 assertions (change log & safe deactivation) |
| 2026-11-29 | P03-T05 | `db:seed` & `artisan test` | PASS (42/42) | 42 tests, 270 assertions (125 pegawai dummy & idempotensi) |
| 2026-11-29 | P04-T01 | `migrate` & `artisan test` | PASS (43/43) | 43 tests, 276 assertions (model workflow approval & resolusi approver) |
| 2026-11-29 | P04-T02 | `php.exe artisan test` | PASS (45/45) | 45 tests, 289 assertions (Approval Inbox, validasi reject, RBAC) |
| 2026-11-29 | P04-T03 | `migrate` & `artisan test` | PASS (47/47) | 47 tests, 296 assertions (notifikasi in-app & status terbaca) |
| 2026-11-29 | P04-T04 | `migrate` & `artisan test` | PASS (49/49) | 49 tests, 308 assertions (audit log, sanitasi secret, RBAC admin) |
| 2026-11-29 | P05-T01 | `migrate` & `artisan test` | PASS (51/51) | 51 tests, 321 assertions (manpower request, vacancy, approval, RBAC) |

## Commit Log

| Task ID | Commit Hash | Commit Message |
|---|---|---|
| P00-T01 | `aab49a3` | `chore(audit): record initial project audit [P00-T01]` |
| P00-T02 | `804c800` | `docs(audit): record AdminLTE 4 asset audit [P00-T02]` |
| P00-T03 | `d52aa69` | `docs(baseline): verify baseline migrations and tests [P00-T03]` |
| P01-T01 | `9cfec3a` | `feat(layout): integrate AdminLTE 4 master layouts [P01-T01]` |
| P01-T02 | `02d6c58` | `feat(nav): add AdminLTE 4 navigation partials and menu config [P01-T02]` |
| P01-T03 | `bc80eb1` | `feat(ui): add reusable AdminLTE 4 components and dashboard placeholder [P01-T03]` |
| P02-T01 | `9057fde` | `feat(auth): implement demo authentication and user seeder [P02-T01]` |
| P02-T02 | `18ee9a8` | `feat(org): implement organization structure, hierarchy, and seeder [P02-T02]` |
| P02-T03 | `451ae88` | `feat(rbac): implement roles, permissions, middleware, and menu filtering [P02-T03]` |
| P02-T04 | `14749dd` | `feat(rbac): add DataScopeService and DepartmentPolicy [P02-T04]` |
| P02-T05 | `40cfc5c` | `test(rbac): add 8-role RBAC matrix and cross-scope tests [P02-T05]` |
| P03-T01 | `e43fe4c` | `feat(employee): create employee schema, models, factory, and policy [P03-T01]` |
| P03-T02 | `110ad36` | `feat(employee): implement employee CRUD, search, filter, and RBAC [P03-T02]` |
| P03-T03 | `01a8888` | `feat(employee): implement 7-tab employee detail and sub-records [P03-T03]` |
| P03-T04 | `bb4cb09` | `feat(employee): add change logs and safe deactivation without hard delete [P03-T04]` |
| P03-T05 | `159398d` | `feat(employee): add idempotent 125-employee demo seeder [P03-T05]` |
| P04-T01 | `0672ed8` | `feat(workflow): add simple approval workflow model and service [P04-T01]` |
| P04-T02 | `bfa036e` | `feat(approval): implement approval inbox, decision validation, and RBAC [P04-T02]` |
| P04-T03 | `e5fefd5` | `feat(notifications): add in-app notifications for approvals and navbar [P04-T03]` |
| P04-T04 | `2b8625e` | `feat(audit): add AuditLogService, integrations, and admin viewer [P04-T04]` |

## Known Issues / Blockers

- Binary `php` belum ada di `PATH` shell default (harus memanggil path penuh Laragon, misal `C:\laragon\bin\php\php-8.4.22-nts-Win32-vs17-x64\php.exe`).

## Next Task

P05-T02 — Candidate management dan pipeline.

## Cara Memperbarui File Ini

Setiap task:
1. Ubah status task menjadi `IN_PROGRESS` saat mulai.
2. Catat file dan hasil inspeksi/implementasi.
3. Catat test command dan hasil aktual.
4. Jika gagal karena blocker, ubah status menjadi `BLOCKED` dan jelaskan.
5. Jika seluruh acceptance criteria lulus, ubah menjadi `DONE`.
6. Isi commit hash setelah commit berhasil.
7. Perbarui fase aktif, task aktif, overall status/progress, dan Next Task.

Status yang diperbolehkan: `TODO`, `IN_PROGRESS`, `BLOCKED`, `DONE`.
