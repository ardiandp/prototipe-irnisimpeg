@extends('layouts.app')

@section('title', 'Jabatan & Grade — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb
    title="Jabatan & Grade"
    :items="[['label' => 'Organisasi'], ['label' => 'Jabatan & Grade']]"
  />
@endsection

@section('content')
  <div class="row">
    <div class="col-lg-8">
      <x-card title="Daftar Jabatan & Hierarki Atasan">
        <x-slot:actions>
          <form method="GET" action="{{ route('organization.positions.index') }}" class="d-flex gap-2">
            <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
              <option value="">-- Semua Departemen --</option>
              @foreach ($departments as $id => $name)
                <option value="{{ $id }}" @selected((string) $departmentId === (string) $id)>
                  {{ $name }}
                </option>
              @endforeach
            </select>
          </form>
        </x-slot:actions>

        <x-table>
          <x-slot:head>
            <tr>
              <th>Kode</th>
              <th>Jabatan</th>
              <th>Departemen</th>
              <th>Grade</th>
              <th>Melapor Ke</th>
            </tr>
          </x-slot:head>
          @forelse ($positions as $position)
            <tr>
              <td><code>{{ $position->code }}</code></td>
              <td>
                {{ $position->title }}
                @if ($position->is_managerial)
                  <span class="badge text-bg-info ms-1">Managerial</span>
                @endif
              </td>
              <td>{{ $position->department?->name ?? 'Eksekutif' }}</td>
              <td>
                @if ($position->jobGrade)
                  <span class="badge text-bg-secondary">{{ $position->jobGrade->code }}</span>
                @else
                  -
                @endif
              </td>
              <td>{{ $position->reportsTo?->title ?? '-' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-3">Belum ada data jabatan.</td>
            </tr>
          @endforelse
          <x-slot:pagination>
            {{ $positions->links() }}
          </x-slot:pagination>
        </x-table>
      </x-card>
    </div>

    <div class="col-lg-4">
      <x-card title="Tambah Jabatan" variant="secondary" class="mb-4">
        <form method="POST" action="{{ route('organization.positions.store') }}">
          @csrf
          <x-form-field name="code" label="Kode Jabatan" placeholder="IT-QA" required />
          <x-form-field name="title" label="Nama Jabatan" placeholder="QA Engineer" required />
          <x-form-field
            name="department_id"
            type="select"
            label="Departemen"
            placeholder="-- Pilih Departemen --"
            :options="$departments"
          />
          <x-form-field
            name="job_grade_id"
            type="select"
            label="Grade / Level"
            placeholder="-- Pilih Grade --"
            :options="$gradeOptions"
          />
          <x-form-field
            name="reports_to_position_id"
            type="select"
            label="Atasan Langsung (Jabatan)"
            placeholder="-- Tidak ada --"
            :options="$positionOptions"
          />
          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="is_managerial" value="1" id="isMgrCheck" />
            <label class="form-check-label" for="isMgrCheck">Jabatan Managerial</label>
          </div>
          <button type="submit" class="btn btn-primary w-100">Simpan Jabatan</button>
        </form>
      </x-card>

      <x-card title="Master Level / Grade" variant="info">
        <x-table>
          <x-slot:head>
            <tr>
              <th>Kode</th>
              <th>Level</th>
              <th>Nama</th>
            </tr>
          </x-slot:head>
          @foreach ($grades as $grade)
            <tr>
              <td><code>{{ $grade->code }}</code></td>
              <td>{{ $grade->level }}</td>
              <td>{{ $grade->name }}</td>
            </tr>
          @endforeach
        </x-table>
      </x-card>
    </div>
  </div>
@endsection
