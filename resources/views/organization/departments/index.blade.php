@extends('layouts.app')

@section('title', 'Departemen — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb
    title="Departemen"
    :items="[['label' => 'Organisasi'], ['label' => 'Departemen']]"
  />
@endsection

@section('content')
  <div class="row">
    <div class="col-lg-8">
      <x-card title="Daftar Departemen">
        <x-slot:actions>
          <form method="GET" action="{{ route('organization.departments.index') }}" class="d-flex gap-2">
            <input
              type="search"
              name="q"
              value="{{ $search }}"
              class="form-control form-control-sm"
              placeholder="Cari kode/nama..."
            />
            <button type="submit" class="btn btn-sm btn-outline-primary">Cari</button>
          </form>
        </x-slot:actions>

        <x-table>
          <x-slot:head>
            <tr>
              <th>Kode</th>
              <th>Departemen</th>
              <th>Cost Center</th>
              <th>Manager</th>
              <th>Jabatan</th>
              <th>Status</th>
            </tr>
          </x-slot:head>
          @forelse ($departments as $department)
            <tr>
              <td><code>{{ $department->code }}</code></td>
              <td>
                <div class="fw-semibold">{{ $department->name }}</div>
                @if ($department->parent)
                  <small class="text-muted">Induk: {{ $department->parent->name }}</small>
                @endif
              </td>
              <td>{{ $department->cost_center ?? '-' }}</td>
              <td>{{ $department->manager?->name ?? '-' }}</td>
              <td><span class="badge text-bg-light">{{ $department->positions_count }}</span></td>
              <td>
                <x-status-badge :status="$department->is_active ? 'active' : 'inactive'" />
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center text-muted py-3">Belum ada data departemen.</td>
            </tr>
          @endforelse
          <x-slot:pagination>
            {{ $departments->links() }}
          </x-slot:pagination>
        </x-table>
      </x-card>
    </div>

    <div class="col-lg-4">
      <x-card title="Tambah Departemen" variant="secondary">
        <form method="POST" action="{{ route('organization.departments.store') }}">
          @csrf
          <input type="hidden" name="company_id" value="{{ $company?->id }}" />
          <x-form-field name="code" label="Kode Departemen" placeholder="OPS" required />
          <x-form-field name="name" label="Nama Departemen" placeholder="Operations" required />
          <x-form-field name="cost_center" label="Cost Center" placeholder="CC-900" />
          <x-form-field
            name="parent_id"
            type="select"
            label="Departemen Induk"
            placeholder="-- Tidak ada --"
            :options="$parentOptions"
          />
          <x-form-field
            name="manager_user_id"
            type="select"
            label="Department Manager"
            placeholder="-- Belum ditentukan --"
            :options="$managerOptions"
          />
          <button type="submit" class="btn btn-primary w-100">Simpan Departemen</button>
        </form>
      </x-card>
    </div>
  </div>
@endsection
