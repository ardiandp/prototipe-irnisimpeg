@extends('layouts.app')

@section('title', 'Pengangkatan Kandidat Menjadi Pegawai — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Pengangkatan Kandidat" :items="[
    ['label' => 'Rekrutmen', 'url' => route('recruitment.index')],
    ['label' => 'Kandidat', 'url' => route('recruitment.candidates.index')],
    ['label' => 'Formulir Pengangkatan']
  ]" />
@endsection

@section('content')
  <div class="row">
    <div class="col-lg-4 mb-4">
      <x-card title="Ringkasan Data Kandidat" variant="info">
        <div class="text-center mb-3">
          <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-center fs-2" style="width: 72px; height: 72px; line-height: 72px;">
            {{ strtoupper(substr($candidate->name, 0, 1)) }}
          </div>
          <h5 class="fw-bold mt-2 mb-0">{{ $candidate->name }}</h5>
          <div class="text-muted small"><code>{{ $candidate->candidate_number }}</code></div>
        </div>

        <ul class="list-group list-group-flush small">
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted">Lowongan:</span>
            <span class="fw-semibold text-end">{{ $candidate->jobVacancy?->title }}</span>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted">Departemen:</span>
            <span class="fw-semibold">{{ $candidate->jobVacancy?->department?->name }}</span>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted">Email:</span>
            <span class="fw-semibold">{{ $candidate->email }}</span>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted">Telepon:</span>
            <span class="fw-semibold">{{ $candidate->phone ?? '-' }}</span>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted">Rating Pelamar:</span>
            <span class="fw-semibold text-warning">
              @if ($candidate->rating)
                @for ($i = 0; $i < $candidate->rating; $i++) ★ @endfor ({{ $candidate->rating }}/5)
              @else
                <span class="text-muted">-</span>
              @endif
            </span>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted">Tahapan Saat Ini:</span>
            <span class="badge bg-primary text-uppercase">{{ $candidate->stage }}</span>
          </li>
        </ul>

        @if ($candidate->notes)
          <div class="alert alert-light border mt-3 mb-0 small">
            <strong>Catatan:</strong> {{ $candidate->notes }}
          </div>
        @endif
      </x-card>
    </div>

    <div class="col-lg-8">
      <x-card title="Formulir Pembuatan Akun &amp; Master Data Pegawai Baru">
        <form method="POST" action="{{ route('recruitment.candidates.hire', $candidate) }}">
          @csrf

          <input type="hidden" name="company_id" value="{{ $company?->id ?? 1 }}" />

          <div class="row g-3">
            <div class="col-md-6">
              <x-form-field label="Nomor Induk Pegawai (NIP)" name="employee_number" :value="old('employee_number', $suggestedEmployeeNumber)" required />
            </div>
            <div class="col-md-6">
              <x-form-field label="Nama Lengkap Pegawai" name="full_name" :value="old('full_name', $candidate->name)" required />
            </div>

            <div class="col-md-6">
              <x-form-field label="Email Resmi" name="email" type="email" :value="old('email', $candidate->email)" required />
            </div>
            <div class="col-md-6">
              <x-form-field label="Nomor Telepon" name="phone" :value="old('phone', $candidate->phone)" />
            </div>

            <div class="col-md-6">
              <label class="form-label">Departemen <span class="text-danger">*</span></label>
              <select name="department_id" class="form-select" required>
                @foreach ($departments as $id => $name)
                  <option value="{{ $id }}" @selected(old('department_id', $candidate->jobVacancy?->department_id) == $id)>{{ $name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Jabatan (Position) <span class="text-danger">*</span></label>
              <select name="position_id" class="form-select" required>
                @foreach ($positions as $id => $title)
                  <option value="{{ $id }}" @selected(old('position_id', $candidate->jobVacancy?->position_id) == $id)>{{ $title }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Cabang Penempatan</label>
              <select name="branch_id" class="form-select">
                <option value="">-- Pilih Cabang --</option>
                @foreach ($branches as $id => $name)
                  <option value="{{ $id }}" @selected(old('branch_id', $candidate->jobVacancy?->branch_id) == $id)>{{ $name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Grade Jabatan</label>
              <select name="job_grade_id" class="form-select">
                <option value="">-- Pilih Grade --</option>
                @foreach ($grades as $id => $name)
                  <option value="{{ $id }}" @selected(old('job_grade_id') == $id)>{{ $name }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Atasan Langsung (Manager)</label>
              <select name="manager_id" class="form-select">
                <option value="">-- Tidak Ada / Pucuk Pimpinan --</option>
                @foreach ($managers as $id => $name)
                  <option value="{{ $id }}" @selected(old('manager_id') == $id)>{{ $name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Jenis Kontrak / Karyawan <span class="text-danger">*</span></label>
              <select name="employment_type" class="form-select" required>
                <option value="probation" @selected(old('employment_type') === 'probation')>Masa Percobaan (Probation)</option>
                <option value="permanent" @selected(old('employment_type') === 'permanent')>Tetap (Permanent)</option>
                <option value="contract" @selected(old('employment_type') === 'contract')>Kontrak (PKWT)</option>
                <option value="intern" @selected(old('employment_type') === 'intern')>Magang (Intern)</option>
              </select>
            </div>

            <div class="col-md-6">
              <x-form-field label="Tanggal Mulai Bekerja (Join Date)" name="join_date" type="date" :value="old('join_date', now()->toDateString())" required />
            </div>
            <div class="col-md-6">
              <x-form-field label="Tanggal Selesai Kontrak (Opsional)" name="contract_end_date" type="date" :value="old('contract_end_date')" />
            </div>

            <div class="col-md-6">
              <label class="form-label">Jenis Kelamin</label>
              <select name="gender" class="form-select">
                <option value="">-- Pilih Gender --</option>
                <option value="male" @selected(old('gender') === 'male')>Laki-laki</option>
                <option value="female" @selected(old('gender') === 'female')>Perempuan</option>
              </select>
            </div>
            <div class="col-md-6">
              <x-form-field label="NIK / KTP" name="national_id" :value="old('national_id')" placeholder="16 digit NIK" />
            </div>

            <div class="col-12">
              <x-form-field label="Alamat Tempat Tinggal" name="address" type="textarea" :value="old('address')" placeholder="Alamat domisili lengkap..." />
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mt-4">
            <a href="{{ route('recruitment.candidates.index') }}" class="btn btn-outline-secondary">
              <i class="bi bi-arrow-left me-1"></i> Kembali ke Pipeline
            </a>
            <button type="submit" class="btn btn-success">
              <i class="bi bi-person-check me-1"></i> Konfirmasi Pengangkatan Pegawai
            </button>
          </div>
        </form>
      </x-card>
    </div>
  </div>
@endsection
