@extends('layouts.app')

@section('title', $employee->full_name . ' — Master Pegawai')

@section('page_header')
  <x-breadcrumb
    title="Detail Pegawai"
    :items="[['label' => 'Master Pegawai', 'url' => route('employees.index')], ['label' => $employee->full_name]]"
  />
@endsection

@section('content')
  <x-card title="{{ $employee->full_name }} ({{ $employee->employee_number }})">
    <x-slot:actions>
      <x-status-badge :status="$employee->is_active ? 'active' : 'inactive'" class="me-2" />
      @can('update', $employee)
        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-outline-primary">
          <i class="bi bi-pencil me-1"></i> Edit
        </a>
      @endcan
    </x-slot:actions>

    <div class="row">
      <div class="col-md-6">
        <h6>Informasi Personal</h6>
        <table class="table table-sm table-borderless">
          <tr><th class="w-40 text-muted">Email</th><td>{{ $employee->email }}</td></tr>
          <tr><th class="text-muted">Telepon</th><td>{{ $employee->phone ?? '-' }}</td></tr>
          <tr><th class="text-muted">Tempat, Tgl Lahir</th><td>{{ $employee->birth_place ?? '-' }}, {{ $employee->birth_date?->format('d M Y') ?? '-' }}</td></tr>
          <tr><th class="text-muted">Jenis Kelamin</th><td>{{ $employee->gender === 'male' ? 'Laki-laki' : ($employee->gender === 'female' ? 'Perempuan' : '-') }}</td></tr>
          <tr><th class="text-muted">Alamat</th><td>{{ $employee->address ?? '-' }}</td></tr>
        </table>
      </div>
      <div class="col-md-6">
        <h6>Informasi Kepegawaian</h6>
        <table class="table table-sm table-borderless">
          <tr><th class="w-40 text-muted">Cabang</th><td>{{ $employee->branch?->name ?? '-' }}</td></tr>
          <tr><th class="text-muted">Departemen</th><td>{{ $employee->department?->name ?? '-' }}</td></tr>
          <tr><th class="text-muted">Jabatan</th><td>{{ $employee->position?->title ?? '-' }}</td></tr>
          <tr><th class="text-muted">Grade</th><td>{{ $employee->jobGrade?->code ?? '-' }} {{ $employee->jobGrade?->name ? '- ' . $employee->jobGrade->name : '' }}</td></tr>
          <tr><th class="text-muted">Atasan Langsung</th><td>{{ $employee->manager?->full_name ?? '-' }}</td></tr>
          <tr><th class="text-muted">Tipe / Status</th><td>{{ ucfirst($employee->employment_type) }} / {{ ucfirst($employee->employment_status) }}</td></tr>
          <tr><th class="text-muted">Tanggal Masuk</th><td>{{ $employee->join_date?->format('d M Y') ?? '-' }}</td></tr>
        </table>
      </div>
    </div>
  </x-card>
@endsection
