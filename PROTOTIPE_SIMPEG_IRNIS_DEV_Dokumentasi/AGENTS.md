# AGENTS.md — PROTOTIPE SIMPEG IRNIS DEV

Dokumen ini adalah instruksi wajib bagi AI coding agent yang bekerja pada repository.

## A. Sebelum Bekerja

1. Baca `README.md`, `PRD.md`, `IMPLEMENTATION_PLAN.md`, `AGENTS.md`, `PROGRESS.md`, dan `DEMO_GUIDE.md`.
2. Periksa status Git. Jangan menimpa perubahan user.
3. Periksa struktur aplikasi dan implementasi existing sebelum mengubah file.
4. Kerjakan task `TODO` paling awal pada `IMPLEMENTATION_PLAN.md`, kecuali user secara eksplisit mengubah prioritas.
5. Jika requirement bertentangan atau informasi penting tidak tersedia, berhenti dan minta klarifikasi; jangan mengarang kebijakan perusahaan.

## B. Aturan Theme — Mutlak

1. **WAJIB menggunakan AdminLTE 4 existing di folder `public/`.**
2. Jangan mengganti dengan AdminLTE 3, template lain, Tailwind UI, atau theme baru.
3. Jangan mengunduh ulang AdminLTE jika asset existing sudah tersedia.
4. Inspeksi nama file, struktur direktori, versi, plugin, dan dependency yang benar-benar tersedia.
5. Gunakan asset melalui path yang sesuai dengan struktur repository.
6. Hindari duplikasi CSS/JS dan jangan mengubah file vendor tanpa alasan kuat.
7. Jika asset tertentu tidak ditemukan, dokumentasikan dan gunakan komponen yang tersedia; jangan diam-diam mengganti theme.

## C. Batasan Produk

1. Ini prototipe demo, bukan sistem produksi.
2. Prioritaskan alur demo yang berfungsi, data konsisten, UI rapi, dan RBAC yang benar.
3. Tidak perlu membangun infrastruktur enterprise atau abstraksi berlebihan.
4. Jangan menyatakan integrasi eksternal berjalan jika masih simulasi.
5. Beri label pada data/fitur simulasi.
6. Jangan membuat aturan payroll, pajak, BPJS, THR, pesangon, atau kebijakan cuti legal berdasarkan asumsi.

## D. Teknologi dan Data

1. Ikuti Laravel 13 dan struktur proyek existing.
2. Gunakan SQLite untuk prototipe.
3. Buat schema yang sebisa mungkin portable ke MySQL.
4. Gunakan migrations, models, factories, seeders, Form Requests, policies/gates, dan service class secara proporsional.
5. Gunakan Faker untuk data sintetis.
6. Jangan gunakan data pegawai nyata.
7. Pastikan foreign key dan relasi dummy valid.
8. Seeder harus dapat dijalankan ulang dengan strategi yang jelas dan terdokumentasi.
9. Simpan file sensitif di storage yang dikontrol aplikasi; jangan expose dokumen privat melalui public URL tanpa authorization.
10. Jangan commit `.env`, credential, token, password produksi, atau data sensitif.

## E. RBAC

1. Implementasikan role dan permission sesuai PRD.
2. Menu harus mengikuti permission.
3. Route/controller/action wajib dilindungi di server.
4. Jangan menganggap menyembunyikan tombol/menu sebagai security.
5. Terapkan data scope untuk Employee dan Department Manager pada fitur relevan.
6. HR Manager, HR Staff, Recruiter, Payroll Officer, Asset Officer, Employee, dan Super Admin memiliki batas yang jelas.
7. Tambahkan test akses yang diizinkan dan ditolak.
8. Jangan memberi akses Super Admin kepada seluruh akun demo.

## F. Kualitas Implementasi

1. Ikuti konvensi Laravel.
2. Controller tetap tipis; gunakan Form Request untuk validasi.
3. Gunakan policy/gate/middleware untuk authorization.
4. Pertahankan histori kepegawaian dan transaksi; hindari hard delete pada data historis.
5. Form harus memiliki validasi dan feedback.
6. Tabel harus memiliki pagination/filter yang sesuai.
7. Dashboard dan laporan mengambil data dari database, bukan angka statis.
8. Semua tombol utama harus berfungsi atau diberi label keterbatasan demo.
9. Gunakan komponen Blade reusable bila mengurangi duplikasi.
10. Hindari refactor besar yang tidak dibutuhkan task.

## G. Protokol Task dan Git — Wajib

Untuk setiap task:
1. Baca scope dan acceptance criteria.
2. Inspeksi file terkait.
3. Implementasikan hanya task tersebut.
4. Jalankan test relevan.
5. Perbaiki kegagalan akibat perubahan.
6. Review `git diff`.
7. Update `PROGRESS.md` dengan status dan hasil aktual.
8. Buat satu commit logis.
9. Verifikasi commit dan `git status`.
10. Baru lanjut ke task berikutnya.

Dilarang:
- Menandai task DONE jika acceptance criteria belum terpenuhi.
- Melanjutkan ke fase berikutnya ketika task aktif masih gagal.
- Menghapus perubahan user yang tidak terkait.
- Membuat commit yang mencampur banyak task tanpa alasan.
- Mengklaim test lulus tanpa menjalankannya.

Jika ada blocker:
- Tandai `BLOCKED` di `PROGRESS.md`.
- Jelaskan penyebab dan dampaknya.
- Jangan membuat asumsi untuk melewati blocker.

## H. Testing Minimum

- Jalankan test terkait task.
- Jalankan migration dan seeder pada SQLite untuk perubahan schema/data.
- Test validasi input.
- Test authorization positif dan negatif.
- Smoke test halaman dan aksi utama.
- Untuk perubahan UI, periksa console/browser bila tooling tersedia dan periksa asset path.
- Catat command dan hasil aktual pada `PROGRESS.md`.

## I. Definition of Done

Task hanya boleh berstatus DONE apabila:
- Implementasi sesuai scope.
- Acceptance criteria terpenuhi.
- Validasi dan authorization relevan tersedia.
- Test relevan berhasil.
- Tidak ada regresi yang diketahui pada area terkait.
- `PROGRESS.md` diperbarui.
- Git commit dibuat dan diverifikasi.

## J. Komunikasi

Pada akhir task, laporkan:
- Task ID dan ringkasan.
- File penting yang dibuat/diubah.
- Test yang benar-benar dijalankan dan hasilnya.
- Commit hash.
- Status working tree.
- Task berikutnya.
- Blocker/risiko jika ada.
