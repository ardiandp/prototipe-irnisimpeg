<?php

return [
    [
        'header' => 'UTAMA',
    ],
    [
        'label' => 'Dashboard',
        'icon' => 'bi bi-speedometer2',
        'route' => 'dashboard',
        'fallback_url' => '/',
        'active' => ['/', 'dashboard*'],
        'permission' => null,
    ],
    [
        'label' => 'Approval Inbox',
        'icon' => 'bi bi-check2-square',
        'route' => 'approvals.index',
        'active' => ['approvals*'],
        'permission' => 'approval.view',
    ],
    [
        'label' => 'Employee Self Service',
        'icon' => 'bi bi-person-badge',
        'active' => ['ess*'],
        'permission' => 'ess.view',
        'children' => [
            ['label' => 'Dashboard ESS', 'route' => 'ess.index', 'active' => ['ess']],
            ['label' => 'Profil & Permohonan Data', 'route' => 'ess.profile.show', 'active' => ['ess/profile*']],
        ],
    ],
    [
        'header' => 'ORGANISASI & PEGAWAI',
    ],
    [
        'label' => 'Organisasi',
        'icon' => 'bi bi-diagram-3',
        'active' => ['organization*'],
        'permission' => 'organization.view',
        'children' => [
            ['label' => 'Bagan Struktur', 'route' => 'organization.structure.index', 'active' => ['organization/structure*']],
            ['label' => 'Perusahaan & Cabang', 'route' => 'organization.branches.index', 'active' => ['organization/branches*']],
            ['label' => 'Departemen', 'route' => 'organization.departments.index', 'active' => ['organization/departments*']],
            ['label' => 'Jabatan & Grade', 'route' => 'organization.positions.index', 'active' => ['organization/positions*']],
        ],
    ],
    [
        'label' => 'Master Pegawai',
        'icon' => 'bi bi-people',
        'route' => 'employees.index',
        'active' => ['employees*'],
        'permission' => 'employee.view',
    ],
    [
        'header' => 'TALENTA & SIKLUS KERJA',
    ],
    [
        'label' => 'Rekrutmen',
        'icon' => 'bi bi-briefcase',
        'active' => ['recruitment*'],
        'permission' => 'recruitment.view',
        'children' => [
            ['label' => 'Lowongan & MPR', 'route' => 'recruitment.index', 'active' => ['recruitment']],
            ['label' => 'Kandidat & Pipeline', 'route' => 'recruitment.candidates.index', 'active' => ['recruitment/candidates*']],
            ['label' => 'Jadwal & Evaluasi Wawancara', 'route' => 'recruitment.interviews.index', 'active' => ['recruitment/interviews*']],
        ],
    ],
    [
        'label' => 'Onboarding & Offboarding',
        'icon' => 'bi bi-door-open',
        'active' => ['onboarding*', 'offboarding*'],
        'permission' => 'onboarding.view',
        'children' => [
            ['label' => 'Onboarding', 'route' => 'onboarding.index', 'active' => ['onboarding*']],
            ['label' => 'Offboarding', 'route' => 'offboarding.index', 'active' => ['offboarding*']],
        ],
    ],
    [
        'header' => 'WAKTU & KEHADIRAN',
    ],
    [
        'label' => 'Shift & Jadwal',
        'icon' => 'bi bi-calendar-week',
        'active' => ['shifts*'],
        'permission' => 'shift.view',
        'children' => [
            ['label' => 'Master Shift & Libur', 'route' => 'shifts.index', 'active' => ['shifts']],
            ['label' => 'Roster & Jadwal Kerja', 'route' => 'shifts.roster.index', 'active' => ['shifts/roster*']],
        ],
    ],
    [
        'label' => 'Presensi',
        'icon' => 'bi bi-clock-history',
        'active' => ['attendance*'],
        'permission' => 'attendance.view',
        'children' => [
            ['label' => 'Log Kehadiran', 'route' => 'attendance.index', 'active' => ['attendance']],
            ['label' => 'Koreksi Absensi', 'route' => 'attendance.corrections.index', 'active' => ['attendance/corrections*']],
        ],
    ],
    [
        'label' => 'Cuti & Izin',
        'icon' => 'bi bi-calendar-check',
        'active' => ['leaves*'],
        'permission' => 'leave.view',
        'children' => [
            ['label' => 'Permohonan Cuti', 'route' => 'leaves.requests.index', 'active' => ['leaves', 'leaves/requests*']],
            ['label' => 'Jenis & Saldo Cuti', 'route' => 'leaves.types.index', 'active' => ['leaves/types*']],
        ],
    ],
    [
        'label' => 'Lembur',
        'icon' => 'bi bi-hourglass-split',
        'route' => 'overtime.index',
        'active' => ['overtime*'],
        'permission' => 'overtime.view',
    ],
    [
        'header' => 'PENGEMBANGAN & KARIER',
    ],
    [
        'label' => 'Kinerja (Performance)',
        'icon' => 'bi bi-graph-up-arrow',
        'active' => ['performance*'],
        'permission' => 'performance.view',
        'children' => [
            ['label' => 'Periode & Indikator KPI', 'route' => 'performance.periods.index', 'active' => ['performance/periods*', 'performance']],
            ['label' => 'Penilaian Kinerja', 'route' => 'performance.appraisals.index', 'active' => ['performance/appraisals*']],
        ],
    ],
    [
        'label' => 'Pelatihan (Training)',
        'icon' => 'bi bi-mortarboard',
        'active' => ['training*'],
        'permission' => 'training.view',
        'children' => [
            ['label' => 'Katalog & Jadwal', 'route' => 'training.index', 'active' => ['training', 'training/courses*', 'training/schedules*']],
            ['label' => 'Peserta & Riwayat', 'route' => 'training.participants.index', 'active' => ['training/participants*']],
        ],
    ],
    [
        'label' => 'Mutasi & Karier',
        'icon' => 'bi bi-arrow-left-right',
        'route' => 'career.index',
        'active' => ['career*'],
        'permission' => 'career.view',
    ],
    [
        'header' => 'KEPATUHAN & ASET',
    ],
    [
        'label' => 'Dokumen Pegawai',
        'icon' => 'bi bi-folder2-open',
        'active' => ['documents*'],
        'permission' => 'document.view',
        'children' => [
            ['label' => 'Semua Dokumen', 'route' => 'documents.index', 'active' => ['documents']],
            ['label' => 'Kelengkapan & Kedaluwarsa', 'route' => 'documents.compliance', 'active' => ['documents/compliance*']],
        ],
    ],
    [
        'label' => 'Disiplin',
        'icon' => 'bi bi-exclamation-triangle',
        'route' => 'discipline.index',
        'active' => ['discipline*'],
        'permission' => 'discipline.view',
    ],
    [
        'label' => 'Aset Perusahaan',
        'icon' => 'bi bi-laptop',
        'active' => ['assets*'],
        'permission' => 'asset.view',
        'children' => [
            ['label' => 'Master Aset & Inventaris', 'route' => 'assets.index', 'active' => ['assets']],
            ['label' => 'Penyerahan & Pengembalian', 'route' => 'assets.assignments.index', 'active' => ['assets/assignments*']],
        ],
    ],
    [
        'header' => 'LAPORAN & SISTEM',
    ],
    [
        'label' => 'Laporan',
        'icon' => 'bi bi-file-earmark-bar-graph',
        'route' => 'reports.index',
        'active' => ['reports*'],
        'permission' => 'report.view',
    ],
    [
        'label' => 'Administrasi Sistem',
        'icon' => 'bi bi-gear',
        'active' => ['admin*'],
        'permission' => 'admin.view',
        'children' => [
            ['label' => 'Pengguna & Role', 'route' => 'admin.users.index', 'active' => ['admin/users*', 'admin/roles*']],
            ['label' => 'Audit Log', 'route' => 'admin.audit-logs.index', 'active' => ['admin/audit-logs*']],
            ['label' => 'Pengaturan Demo', 'route' => 'admin.settings.index', 'active' => ['admin/settings*']],
        ],
    ],
];
