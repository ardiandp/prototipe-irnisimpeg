# IMPLEMENTATION PLAN
# PROTOTIPE SIMPEG IRNIS DEV

**Aturan:** Kerjakan berurutan. Satu task aktif pada satu waktu. Jangan mulai task berikutnya sebelum acceptance criteria task aktif terpenuhi, test relevan lulus, `PROGRESS.md` diperbarui, dan Git commit dibuat.

## Protokol wajib setiap task

1. Baca task dan acceptance criteria.
2. Inspeksi kode/file yang akan disentuh.
3. Implementasikan hanya satu task.
4. Jalankan test dan smoke test relevan.
5. Perbaiki kegagalan akibat perubahan.
6. Review `git diff`.
7. Update `PROGRESS.md`.
8. Commit satu task.
9. Verifikasi commit dan working tree.
10. Lanjutkan task berikutnya.

## P00 — Inspeksi Repository dan Fondasi

### P00-T01 — Audit kondisi proyek
- Periksa versi Laravel/PHP dan struktur folder.
- Periksa konfigurasi database.
- Periksa status Git dan file yang sudah dimodifikasi.
- Jangan menghapus atau menimpa pekerjaan existing.

**Acceptance:** kondisi awal dicatat di `PROGRESS.md`; tidak ada file existing yang diubah tanpa alasan.

### P00-T02 — Audit AdminLTE 4 existing
- Inspeksi `public/` dan subfoldernya.
- Identifikasi CSS, JS, plugin, gambar, font, dan versi theme jika dapat diverifikasi.
- Buat catatan cara pemanggilan asset dan layout.
- Pastikan tidak menggunakan AdminLTE 3 atau theme lain.

**Acceptance:** struktur asset dan strategi integrasi tercatat; halaman aplikasi dapat memakai asset existing.

### P00-T03 — Baseline aplikasi dan database
- Pastikan aplikasi berjalan.
- Siapkan SQLite sesuai struktur Laravel existing.
- Jalankan test bawaan yang tersedia.
- Catat kegagalan baseline sebelum perubahan.

**Acceptance:** baseline dapat dijalankan atau blocker terdokumentasi secara jelas.

## P01 — Integrasi Layout AdminLTE 4

### P01-T01 — Layout utama
- Buat/rapikan Blade master layout.
- Integrasikan CSS/JS AdminLTE 4 dari `/public`.
- Jangan menggandakan file asset tanpa kebutuhan.

### P01-T02 — Komponen navigasi
- Sidebar, navbar, footer, breadcrumb, flash message.
- Siapkan active menu dan struktur menu.

### P01-T03 — Komponen UI reusable
- Form field, card, table wrapper, badge status, modal/confirmation bila sesuai.
- Buat halaman dashboard placeholder.

**Acceptance fase:** halaman login (jika tersedia), dashboard, sidebar, tabel, dan form menggunakan AdminLTE 4 existing; tidak ada asset 404 utama.

## P02 — Autentikasi, Role, Permission, dan Organisasi

### P02-T01 — Autentikasi demo
- Login/logout.
- Proteksi route authenticated.
- Akun demo awal.

### P02-T02 — Struktur organisasi
- Company, branch/location, department, position, grade/level, cost center opsional.
- Relasi atasan-bawahan.

### P02-T03 — RBAC
- Role dan permission.
- Mapping role-permission.
- Middleware/policy/gate.
- Menu berdasarkan permission.

### P02-T04 — Pembatasan data
- Employee: data sendiri.
- Department Manager: tim/departemen terkait.
- Role fungsional: modul sesuai kewenangan.
- Super Admin: seluruh akses.

### P02-T05 — Pengujian RBAC
- Test akses route dan aksi positif/negatif.
- Test akses lintas employee/departemen.

**Acceptance fase:** setiap role demo dapat login dan hanya mengakses menu, route, aksi, serta data yang diizinkan.

## P03 — Master Data Pegawai

### P03-T01 — Skema dan relasi employee
- Employee profile dan employment information.
- Relasi organisasi.
- Status aktif/nonaktif.

### P03-T02 — Employee CRUD
- Daftar, pencarian, filter, pagination.
- Tambah dan edit dengan validasi.
- Detail pegawai.

### P03-T03 — Detail bertab
- Personal.
- Employment.
- Family.
- Education.
- Work history.
- Documents.
- Attendance/leave summary.

### P03-T04 — Riwayat perubahan
- Catat perubahan penting.
- Hindari hard delete data pegawai yang memiliki transaksi.

### P03-T05 — Seeder pegawai
- 100–150 pegawai dummy.
- Struktur organisasi dan atasan valid.

**Acceptance fase:** data pegawai dapat dikelola dan ditampilkan dengan relasi yang benar; data dummy cukup untuk demonstrasi.

## P04 — Workflow, Approval, Notifikasi, dan Audit

### P04-T01 — Model workflow sederhana
- Request type, status, requester, approver, timestamps.
- Hindari workflow designer kompleks.

### P04-T02 — Approval inbox
- Daftar tugas approval.
- Approve/reject dengan catatan.
- Validasi kewenangan approver.

### P04-T03 — Notifikasi in-app
- Notifikasi pengajuan dan keputusan.
- Status terbaca/belum terbaca bila sederhana.

### P04-T04 — Audit log
- Catat aksi penting, aktor, waktu, entitas, dan ringkasan perubahan.
- Hindari mencatat password/secret.

**Acceptance fase:** alur approval dapat digunakan oleh modul transaksi dan semua keputusan penting dapat ditelusuri.

## P05 — Recruitment, Onboarding, Offboarding

### P05-T01 — Manpower request dan vacancy
### P05-T02 — Candidate management dan pipeline
### P05-T03 — Interview/evaluation notes
### P05-T04 — Candidate hired menjadi employee
### P05-T05 — Onboarding checklist
### P05-T06 — Offboarding checklist dan exit record

**Acceptance fase:** kandidat dapat melalui pipeline hingga menjadi pegawai; proses onboarding/offboarding dapat diperagakan tanpa menghapus histori.

## P06 — Attendance, Shift, Leave, dan Overtime

### P06-T01 — Master shift dan kalender jadwal
### P06-T02 — Penugasan shift
### P06-T03 — Attendance record dan check-in/check-out demo
### P06-T04 — Koreksi absensi
### P06-T05 — Leave type dan saldo cuti demo
### P06-T06 — Leave request dan approval
### P06-T07 — Overtime request, approval, dan rekap
### P06-T08 — Seeder 2–3 bulan transaksi waktu

**Acceptance fase:** rekap presensi, shift, cuti, dan lembur saling konsisten dan dapat didemonstrasikan. Kalkulasi lembur/payroll diberi label simulasi.

## P07 — Performance, Training, Career, Organization

### P07-T01 — Periode dan indikator kinerja
### P07-T02 — Self assessment dan penilaian atasan
### P07-T03 — Katalog dan jadwal training
### P07-T04 — Peserta dan riwayat training
### P07-T05 — Mutasi/promosi/demosi
### P07-T06 — Histori organisasi dan jabatan

**Acceptance fase:** penilaian, pelatihan, dan pergerakan karier memiliki data dan riwayat yang dapat dilihat.

## P08 — Dokumen, Disiplin, dan Aset

### P08-T01 — Kategori dan dokumen pegawai
### P08-T02 — Masa berlaku dan kelengkapan dokumen
### P08-T03 — Catatan disiplin
### P08-T04 — Master aset
### P08-T05 — Penyerahan dan pengembalian aset
### P08-T06 — Kontrol akses dokumen dan catatan sensitif

**Acceptance fase:** dokumen, catatan disiplin, dan aset dapat dikelola; akses dibatasi sesuai role.

## P09 — ESS, Dashboard, dan Laporan

### P09-T01 — Dashboard employee
### P09-T02 — ESS profile dan request
### P09-T03 — ESS leave, attendance correction, overtime
### P09-T04 — Dashboard HR dan executive
### P09-T05 — Laporan nominatif dan headcount
### P09-T06 — Laporan attendance, leave, overtime
### P09-T07 — Laporan recruitment, training, performance
### P09-T08 — Filter dan export sederhana bila layak

**Acceptance fase:** ESS membatasi data ke pemiliknya; dashboard dan laporan menggunakan data aktual dari database.

## P10 — System Administration dan Data Demo Terpadu

### P10-T01 — Master data konfigurasi
### P10-T02 — Akun dan role demo
### P10-T03 — Seeder final terurut dan repeatable
### P10-T04 — Dataset demo lintas modul
### P10-T05 — Perbaikan konsistensi menu/permission

**Acceptance fase:** satu perintah seeding menyiapkan dataset demo yang konsisten dan akun demo dapat digunakan.

## P11 — QA, UAT Internal, dan Demo Readiness

### P11-T01 — Regression test
### P11-T02 — RBAC negative testing
### P11-T03 — Smoke test seluruh 18 modul
### P11-T04 — Responsive/UI review
### P11-T05 — Perbaikan bug prioritas demo
### P11-T06 — Dokumentasi akun dan skenario demo
### P11-T07 — Final Git review dan release tag prototipe

**Acceptance fase:** seluruh skenario utama pada `DEMO_GUIDE.md` berhasil dijalankan; tidak ada blocker kritis.

---

## Template catatan task

```markdown
### [ID TASK] Nama Task
- Status: TODO / IN_PROGRESS / BLOCKED / DONE
- Implementasi:
- File utama:
- Test dijalankan:
- Hasil test:
- Acceptance criteria:
- Commit:
- Catatan/blocker:
```

## Aturan commit

Satu commit untuk setiap task yang selesai. Contoh:

```bash
git add .
git commit -m "feat(ui): integrate AdminLTE 4 layout [P01-T01]"
git commit -m "feat(rbac): implement role permissions [P02-T03]"
git commit -m "feat(employee): implement employee CRUD [P03-T02]"
```

Jangan membuat commit jika test task gagal, kecuali commit khusus checkpoint yang secara eksplisit diminta user dan diberi keterangan belum selesai.
