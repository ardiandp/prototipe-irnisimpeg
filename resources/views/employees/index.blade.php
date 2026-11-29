@extends('layouts.app')

@section('title', 'Master Pegawai — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Master Pegawai" :items="[['label' => 'Master Pegawai']]" />
@endsection

@section('content')
  <x-card title="Daftar Pegawai">
    <x-slot:actions>
      @can('create', App\Models\Employee::class)
        <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm">
          <i class="bi bi-person-plus me-1"></i> Tambah Pegawai
        </a>
      @endcan
    </x-slot:actions>

    <form method="GET" action="{{ route('employees.index') }}" class="row g-2 mb-3">
      <div class="col-md-4">
        <input
          type="search"
          name="q"
          value="{{ $search }}"
          class="form-control form-control-sm"
          placeholder="Cari nama, NIK internal, atau email..."
        />
      </div>
      <div class="col-md-3">
        <select name="branch_id" class="form-select form-select-sm">
          <option value="">-- Semua Cabang --</option>
          @foreach ($branches as $id => $name)
            <option value="{{ $id }}" @selected((string) $branchId === (string) $id)>{{ $name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <select name="department_id" class="form-select form-select-sm">
          <option value="">-- Semua Departemen --</option>
          @foreach ($departments as $id => $name)
            <option value="{{ $id }}" @selected((string) $departmentId === (string) $id)>{{ $name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2 d-flex gap-1">
        <select name="status" class="form-select form-select-sm">
          <option value="">Semua Status</option>
          <option value="active" @selected($status === 'active')>Aktif</option>
          <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
        </select>
        <button type="submit" class="btn btn-sm btn-outline-primary">Filter</button>
      </div>
    </form>

    <x-table>
      <x-slot:head>
        <tr>
          <th>NIK Internal</th>
          <th>Nama Lengkap</th>
          <th>Departemen</th>
          <th>Jabatan</th>
          <th>Cabang</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </x-slot:head>
      @forelse ($employees as $employee)
        <tr>
          <td><code>{{ $employee->employee_number }}</code></td>
          <td>
            <a href="{{ route('employees.show', $employee) }}" class="fw-semibold text-decoration-none">
              {{ $employee->full_name }}
            </a>
            <div class="small text-muted">{{ $employee->email }}</div>
          </td>
          <td>{{ $employee->department?->name ?? '-' }}</td>
          <td>
            {{ $employee->position?->title ?? '-' }}
            @if ($employee->jobGrade)
              <span class="badge text-bg-light">{{ $employee->jobGrade->code }}</span>
            @endif
          </td>
          <td>{{ $employee->branch?->name ?? '-' }}</td>
          <td>
            <x-status-badge :status="$employee->is_active ? 'active' : 'inactive'" />
          </td>
          <td class="text-end">
            <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-outline-info">
              <i class="bi bi-eye"></i>
            </a>
            @can('update', $employee)
              <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-pencil"></i>
              </a>
            @endcan
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="text-center text-muted py-4">Tidak ada data pegawai yang sesuai.</td>
        </tr>
      @endforelse
      <x-slot:pagination>
        {{ $employees->links() }}
      </x-slot:pagination>
    </x-table>
  </x-card>
@endsection
