# PROTOTIPE SIMPEG IRNIS DEV

**Dokumentasi proyek dan panduan eksekusi AI Coding Agent**

## 1. Identitas Proyek

- **Nama:** Prototipe SIMPEG IRNIS DEV
- **Jenis:** Prototipe Sistem Informasi Manajemen Kepegawaian untuk perusahaan swasta
- **Tujuan:** Demonstrasi alur bisnis, antarmuka, modul, dan kontrol akses sistem kepegawaian.
- **Backend:** Laravel 13
- **Database prototipe:** SQLite
- **UI:** AdminLTE 4 yang sudah tersedia di direktori `public/`
- **Data demo:** Faker, factory, dan seeder
- **Autentikasi dan otorisasi:** RBAC sesuai kebutuhan prototipe

## 2. Prinsip yang Tidak Boleh Dilanggar

1. Gunakan **AdminLTE 4 existing** di `public/`. Jangan mengganti atau mengunduh theme admin lain.
2. Sebelum mengubah UI, periksa struktur proyek, aset, plugin, layout, dan komponen AdminLTE 4 yang tersedia.
3. Proyek ini adalah **prototipe demo**, bukan implementasi produksi penuh.
4. Gunakan SQLite untuk lingkungan prototipe dan pastikan rancangan skema tidak sengaja bergantung pada fitur khusus SQLite yang sulit dipindahkan.
5. Gunakan data sintetis/Faker. Dilarang memakai data pribadi pegawai sungguhan.
6. Seluruh 18 modul harus memiliki representasi UI dan alur demo yang memadai. Prioritaskan alur utama yang dapat diperagakan.
7. RBAC harus benar-benar diterapkan pada menu, route, halaman, aksi, dan cakupan data yang relevan.
8. Jangan mengklaim integrasi eksternal, payroll, mesin absensi, email, WhatsApp, atau tanda tangan digital telah berjalan jika hanya simulasi.
9. Selesaikan satu task pada satu waktu. Jangan melompat ke fase berikutnya sebelum acceptance criteria fase berjalan terpenuhi.
10. Setiap task yang selesai harus diuji, dicatat di `PROGRESS.md`, lalu dibuat satu Git commit logis.

## 3. Cara Memulai

### Langkah awal untuk AI Agent

1. Baca `README.md`, `PRD.md`, `IMPLEMENTATION_PLAN.md`, `AGENTS.md`, `PROGRESS.md`, dan `DEMO_GUIDE.md`.
2. Periksa repository dan status Git:
   ```bash
   pwd
   git status --short
   git log -5 --oneline
   ```
3. Periksa versi runtime dan dependensi:
   ```bash
   php -v
   php artisan --version
   composer show laravel/framework
   ```
4. Periksa isi `public/` dan identifikasi AdminLTE 4 existing. Jangan mengasumsikan nama file sebelum memeriksanya.
5. Catat kondisi awal proyek dan temuan penting pada `PROGRESS.md`.
6. Kerjakan hanya task pertama yang berstatus `TODO` pada `IMPLEMENTATION_PLAN.md`.

### Menjalankan aplikasi (sesuaikan dengan kondisi repository)

```bash
composer install
cp .env.example .env
php artisan key:generate
# Pastikan DB_CONNECTION=sqlite dan DB_DATABASE menunjuk ke database/database.sqlite
mkdir -p database
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Jika proyek sudah memiliki konfigurasi SQLite atau struktur database sendiri, pertahankan konfigurasi yang benar dan jangan menimpa file secara membabi buta.

## 4. Dokumen Proyek

| Dokumen | Fungsi |
|---|---|
| `PRD.md` | Ruang lingkup, kebutuhan produk, modul, proses bisnis, dan acceptance criteria |
| `IMPLEMENTATION_PLAN.md` | Fase dan task teknis yang harus dikerjakan berurutan |
| `AGENTS.md` | Aturan wajib untuk AI coding agent |
| `PROGRESS.md` | Status aktual pekerjaan, pengujian, commit, blocker, dan task berikutnya |
| `DEMO_GUIDE.md` | Akun demo, skenario demonstrasi, dan checklist demo |

## 5. Aturan Eksekusi Task

Untuk setiap task:

1. Baca deskripsi dan acceptance criteria task.
2. Periksa file terkait dan implementasi yang sudah ada.
3. Implementasikan task tersebut saja.
4. Jalankan migration, seeder, test, dan/atau smoke test yang relevan.
5. Perbaiki seluruh kegagalan yang disebabkan perubahan.
6. Tinjau `git diff` dan pastikan tidak ada file rahasia atau data nyata.
7. Perbarui `PROGRESS.md` dengan hasil aktual, bukan asumsi.
8. Buat satu commit untuk satu task yang selesai.
9. Verifikasi commit dan status working tree.
10. Baru lanjut ke task berikutnya.

Contoh commit:

```bash
git add .
git commit -m "feat(auth): implement demo authentication [P02-T01]"
```

## 6. Definisi Selesai

Prototipe dianggap siap demo jika:
- Seluruh 18 modul dapat diakses sesuai role.
- Alur utama setiap modul dapat diperagakan dengan data dummy.
- Form penting memiliki validasi dan feedback.
- Tabel, filter, pencarian, dashboard, dan laporan menampilkan data yang konsisten.
- RBAC menolak akses yang tidak berwenang di sisi server.
- Seeder dapat dijalankan ulang secara terkendali.
- Tidak ada error kritis pada skenario demo.
- `PROGRESS.md` dan Git history mencerminkan kondisi sebenarnya.
