<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        $permissionsSpec = [
            // Dashboard & ESS
            ['name' => 'ess.view', 'module' => 'ess', 'display_name' => 'Akses Employee Self Service'],

            // Organization
            ['name' => 'organization.view', 'module' => 'organization', 'display_name' => 'Lihat Struktur Organisasi'],
            ['name' => 'organization.manage', 'module' => 'organization', 'display_name' => 'Kelola Struktur Organisasi'],

            // Employee
            ['name' => 'employee.view', 'module' => 'employee', 'display_name' => 'Lihat Data Pegawai'],
            ['name' => 'employee.manage', 'module' => 'employee', 'display_name' => 'Kelola Data Pegawai'],

            // Workflow & Approval
            ['name' => 'approval.view', 'module' => 'approval', 'display_name' => 'Lihat Approval Inbox'],
            ['name' => 'approval.act', 'module' => 'approval', 'display_name' => 'Proses Approval'],

            // Recruitment & Onboarding/Offboarding
            ['name' => 'recruitment.view', 'module' => 'recruitment', 'display_name' => 'Lihat Rekrutmen'],
            ['name' => 'recruitment.manage', 'module' => 'recruitment', 'display_name' => 'Kelola Rekrutmen'],
            ['name' => 'onboarding.view', 'module' => 'onboarding', 'display_name' => 'Lihat Onboarding & Offboarding'],
            ['name' => 'onboarding.manage', 'module' => 'onboarding', 'display_name' => 'Kelola Onboarding & Offboarding'],

            // Time & Attendance
            ['name' => 'shift.view', 'module' => 'shift', 'display_name' => 'Lihat Shift & Jadwal'],
            ['name' => 'shift.manage', 'module' => 'shift', 'display_name' => 'Kelola Shift & Jadwal'],
            ['name' => 'attendance.view', 'module' => 'attendance', 'display_name' => 'Lihat Presensi'],
            ['name' => 'attendance.manage', 'module' => 'attendance', 'display_name' => 'Kelola Presensi'],
            ['name' => 'leave.view', 'module' => 'leave', 'display_name' => 'Lihat Cuti & Izin'],
            ['name' => 'leave.manage', 'module' => 'leave', 'display_name' => 'Kelola Master Cuti & Saldo'],
            ['name' => 'leave.approve', 'module' => 'leave', 'display_name' => 'Setujui Cuti & Izin'],
            ['name' => 'overtime.view', 'module' => 'overtime', 'display_name' => 'Lihat Lembur'],
            ['name' => 'overtime.approve', 'module' => 'overtime', 'display_name' => 'Setujui Lembur'],

            // Performance, Training, Career
            ['name' => 'performance.view', 'module' => 'performance', 'display_name' => 'Lihat Kinerja'],
            ['name' => 'performance.manage', 'module' => 'performance', 'display_name' => 'Kelola Kinerja'],
            ['name' => 'training.view', 'module' => 'training', 'display_name' => 'Lihat Pelatihan'],
            ['name' => 'training.manage', 'module' => 'training', 'display_name' => 'Kelola Pelatihan'],
            ['name' => 'career.view', 'module' => 'career', 'display_name' => 'Lihat Mutasi & Karier'],
            ['name' => 'career.manage', 'module' => 'career', 'display_name' => 'Kelola Mutasi & Karier'],

            // Documents, Discipline, Assets
            ['name' => 'document.view', 'module' => 'document', 'display_name' => 'Lihat Dokumen Pegawai'],
            ['name' => 'document.manage', 'module' => 'document', 'display_name' => 'Kelola Dokumen Pegawai'],
            ['name' => 'discipline.view', 'module' => 'discipline', 'display_name' => 'Lihat Catatan Disiplin'],
            ['name' => 'discipline.manage', 'module' => 'discipline', 'display_name' => 'Kelola Catatan Disiplin'],
            ['name' => 'asset.view', 'module' => 'asset', 'display_name' => 'Lihat Aset Perusahaan'],
            ['name' => 'asset.manage', 'module' => 'asset', 'display_name' => 'Kelola Aset Perusahaan'],

            // Compensation / Payroll Simulasi & Reports & Admin
            ['name' => 'payroll.view', 'module' => 'payroll', 'display_name' => 'Lihat Kompensasi & Simulasi Payroll'],
            ['name' => 'report.view', 'module' => 'report', 'display_name' => 'Lihat Laporan'],
            ['name' => 'admin.view', 'module' => 'admin', 'display_name' => 'Lihat Administrasi Sistem'],
            ['name' => 'admin.manage', 'module' => 'admin', 'display_name' => 'Kelola Role, Permission & Sistem'],
        ];

        $permissionMap = [];
        foreach ($permissionsSpec as $perm) {
            $permissionMap[$perm['name']] = Permission::updateOrCreate(
                ['name' => $perm['name']],
                ['module' => $perm['module'], 'display_name' => $perm['display_name']]
            );
        }

        $allPermissionNames = array_keys($permissionMap);

        $rolesSpec = [
            'super_admin' => [
                'display_name' => 'Super Admin',
                'description' => 'Akses penuh aplikasi, pengaturan, role, permission, dan data demo',
                'permissions' => $allPermissionNames,
            ],
            'hr_manager' => [
                'display_name' => 'HR Manager',
                'description' => 'Mengelola proses HR dan melihat laporan HR',
                'permissions' => array_values(array_diff($allPermissionNames, ['admin.view', 'admin.manage'])),
            ],
            'hr_staff' => [
                'display_name' => 'HR Staff',
                'description' => 'Administrasi data pegawai dan proses HR yang ditugaskan',
                'permissions' => [
                    'ess.view', 'organization.view', 'employee.view', 'employee.manage',
                    'approval.view', 'onboarding.view', 'onboarding.manage',
                    'shift.view', 'shift.manage', 'attendance.view', 'attendance.manage',
                    'leave.view', 'leave.manage', 'overtime.view', 'performance.view', 'performance.manage',
                    'training.view', 'training.manage',
                    'career.view', 'career.manage',
                    'document.view', 'document.manage',
                    'discipline.view', 'discipline.manage',
                    'asset.view', 'asset.manage',
                    'report.view',
                ],
            ],
            'department_manager' => [
                'display_name' => 'Department Manager',
                'description' => 'Melihat data tim dan menyetujui pengajuan tim',
                'permissions' => [
                    'ess.view', 'employee.view', 'approval.view', 'approval.act',
                    'shift.view', 'attendance.view', 'leave.view', 'leave.approve',
                    'overtime.view', 'overtime.approve', 'performance.view', 'performance.manage',
                    'training.view', 'career.view',
                    'report.view',
                ],
            ],
            'recruiter' => [
                'display_name' => 'Recruiter',
                'description' => 'Mengelola lowongan, kandidat, dan proses seleksi',
                'permissions' => [
                    'ess.view', 'recruitment.view', 'recruitment.manage', 'onboarding.view',
                ],
            ],
            'payroll_officer' => [
                'display_name' => 'Payroll Officer',
                'description' => 'Melihat dan mengelola data kompensasi demo dan rekap lembur simulasi',
                'permissions' => [
                    'ess.view', 'payroll.view', 'attendance.view', 'overtime.view', 'report.view',
                ],
            ],
            'asset_officer' => [
                'display_name' => 'Asset Officer',
                'description' => 'Mengelola aset dan penyerahan aset',
                'permissions' => [
                    'ess.view', 'asset.view', 'asset.manage',
                ],
            ],
            'employee' => [
                'display_name' => 'Employee',
                'description' => 'Mengakses profil sendiri dan Employee Self Service',
                'permissions' => [
                    'ess.view', 'attendance.view', 'leave.view', 'overtime.view',
                ],
            ],
        ];

        $roleMap = [];
        foreach ($rolesSpec as $name => $spec) {
            $role = Role::updateOrCreate(
                ['name' => $name],
                ['display_name' => $spec['display_name'], 'description' => $spec['description']]
            );
            $permIds = collect($spec['permissions'])
                ->map(fn (string $permName) => $permissionMap[$permName]->id)
                ->all();
            $role->permissions()->sync($permIds);
            $roleMap[$name] = $role;
        }

        $userRoleMapping = [
            'admin@simpeg-irnis.test' => 'super_admin',
            'hr.manager@simpeg-irnis.test' => 'hr_manager',
            'hr.staff@simpeg-irnis.test' => 'hr_staff',
            'manager@simpeg-irnis.test' => 'department_manager',
            'recruiter@simpeg-irnis.test' => 'recruiter',
            'payroll@simpeg-irnis.test' => 'payroll_officer',
            'asset@simpeg-irnis.test' => 'asset_officer',
            'employee@simpeg-irnis.test' => 'employee',
        ];

        foreach ($userRoleMapping as $email => $roleName) {
            $user = User::where('email', $email)->first();
            if ($user && isset($roleMap[$roleName])) {
                $user->roles()->sync([$roleMap[$roleName]->id]);
            }
        }
    }
}
