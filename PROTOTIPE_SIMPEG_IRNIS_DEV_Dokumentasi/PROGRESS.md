# PROGRESS — PROTOTIPE SIMPEG IRNIS DEV

> File ini adalah sumber status aktual proyek. AI Agent wajib memperbarui file ini setelah setiap task selesai atau terblokir. Jangan mengubah status berdasarkan perkiraan.

## Status Proyek

- **Project:** Prototipe SIMPEG IRNIS DEV
- **Current Phase:** P00 — Inspeksi Repository dan Fondasi
- **Current Task:** P00-T02 — Audit AdminLTE 4 existing
- **Overall Status:** IN_PROGRESS
- **Overall Progress:** 5%
- **Last Updated:** 2026-11-29
- **Last Commit:** Initialized Git and recorded P00-T01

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
| P00 | Inspeksi Repository dan Fondasi | IN_PROGRESS |
| P01 | Integrasi Layout AdminLTE 4 | TODO |
| P02 | Autentikasi, Role, Permission, dan Organisasi | TODO |
| P03 | Master Data Pegawai | TODO |
| P04 | Workflow, Approval, Notifikasi, dan Audit | TODO |
| P05 | Recruitment, Onboarding, Offboarding | TODO |
| P06 | Attendance, Shift, Leave, dan Overtime | TODO |
| P07 | Performance, Training, Career, Organization | TODO |
| P08 | Dokumen, Disiplin, dan Aset | TODO |
| P09 | ESS, Dashboard, dan Laporan | TODO |
| P10 | System Administration dan Data Demo Terpadu | TODO |
| P11 | QA, UAT Internal, dan Demo Readiness | TODO |

## Task Log

| Task ID | Deskripsi | Status | Test | Commit |
|---|---|---|---|---|
| P00-T01 | Audit kondisi proyek | DONE | Audit CLI/file selesai | Baseline commit |
| P00-T02 | Audit AdminLTE 4 existing | IN_PROGRESS | Belum dijalankan | — |
| P00-T03 | Baseline aplikasi dan database | TODO | Belum dijalankan | — |

Tambahkan baris untuk seluruh task berikutnya saat mulai dikerjakan.

## Current Task Detail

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
| — | — | — | Belum ada test | — |

## Commit Log

| Task ID | Commit Hash | Commit Message |
|---|---|---|
| — | — | Belum ada commit |

## Known Issues / Blockers

- Binary `php` belum ada di `PATH` shell default (harus memanggil path penuh Laragon, misal `C:\laragon\bin\php\php-8.4.22-nts-Win32-vs17-x64\php.exe`).

## Next Task

P00-T02 — Audit AdminLTE 4 existing.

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
