@extends('layouts.app')

@section('title', 'Permohonan Cuti & Izin Kerja — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Permohonan Cuti & Izin" :items="[['label' => 'Waktu & Kehadiran'], ['label' => 'Cuti & Izin', 'url' => route('leaves.requests.index')], ['label' => 'Daftar Pengajuan']]" />
@endsection

@section('content')
  <!-- Filter & Tombol Ajukan Cuti -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-3">
          <form method="GET" action="{{ route('leaves.requests.index') }}" class="row g-2 align-items-center">
            <div class="col-md-3">
              <label class="form-label small text-muted mb-1">Filter Departemen</label>
              <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Departemen --</option>
                @foreach ($departments as $id => $name)
                  <option value="{{ $id }}" @selected((string)$departmentId === (string)$id)>{{ $name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label small text-muted mb-1">Status Pengajuan</label>
              <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Status --</option>
                <option value="pending" @selected($status === 'pending')>Menunggu Approval</option>
                <option value="approved" @selected($status === 'approved')>Disetujui (Approved)</option>
                <option value="rejected" @selected($status === 'rejected')>Ditolak (Rejected)</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label small text-muted mb-1">Filter Pegawai</label>
              <select name="employee_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Pegawai --</option>
                @foreach ($employees as $emp)
                  <option value="{{ $emp->id }}" @selected((string)$employeeId === (string)$emp->id)>
                    {{ $emp->employee_number }} - {{ $emp->full_name }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 text-md-end mt-md-4">
              <a href="{{ route('leaves.requests.index') }}" class="btn btn-sm btn-outline-secondary me-1">Reset</a>
              <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#collapseAddLeaveRequest">
                <i class="bi bi-calendar2-plus me-1"></i> Ajukan Cuti Baru
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Form Pengajuan Cuti Baru -->
  <div class="collapse mb-4" id="collapseAddLeaveRequest">
    <x-card title="Formulir Pengajuan Permohonan Cuti / Izin" variant="primary">
      <form method="POST" action="{{ route('leaves.requests.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Pilih Pegawai <span class="text-danger">*</span></label>
            <select name="employee_id" class="form-select" required>
              <option value="">-- Pilih Pegawai Pemohon --</option>
              @foreach ($employees as $emp)
                <option value="{{ $emp->id }}">
                  {{ $emp->employee_number }} - {{ $emp->full_name }} ({{ $emp->department?->name }})
                </option>
              @endforeach
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Jenis Cuti / Izin <span class="text-danger">*</span></label>
            <select name="leave_type_id" class="form-select" required>
              <option value="">-- Pilih Jenis Cuti --</option>
              @foreach ($leaveTypes as $lt)
                <option value="{{ $lt->id }}">{{ $lt->name }} (Kuota default: {{ $lt->default_quota }} hari)</option>
              @endforeach
            </select>
          </div>

          <div class="col-md-4">
            <x-form-field label="Mulai Tanggal" name="start_date" type="date" :value="now()->addDays(1)->toDateString()" required />
          </div>
          <div class="col-md-4">
            <x-form-field label="Sampai Tanggal" name="end_date" type="date" :value="now()->addDays(2)->toDateString()" required />
          </div>
          <div class="col-md-4">
            <label class="form-label">Lampiran Bukti (Opsional)</label>
            <input type="file" name="attachment" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
            <small class="text-muted">Format: PDF/JPG/PNG maks 2MB (Surat dokter, dsb)</small>
          </div>

          <div class="col-12">
            <x-form-field label="Alasan / Keperluan Cuti" name="reason" type="textarea" placeholder="Jelaskan keperluan cuti..." required />
          </div>
        </div>
        <div class="text-end mt-3">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-send me-1"></i> Kirim Permohonan Cuti
          </button>
        </div>
      </form>
    </x-card>
  </div>

  <!-- Tabel Permohonan Cuti -->
  <x-card title="Daftar Pengajuan Cuti &amp; Izin">
    <x-table>
      <x-slot:head>
        <tr>
          <th>Pegawai</th>
          <th>Jenis Cuti</th>
          <th>Periode Cuti</th>
          <th>Durasi</th>
          <th>Alasan</th>
          <th>Status Approval</th>
        </tr>
      </x-slot:head>
      @forelse ($requests as $item)
        <tr>
          <td>
            <div class="fw-bold">{{ $item->employee?->full_name }}</div>
            <small class="text-muted"><code>{{ $item->employee?->employee_number }}</code> &bull; {{ $item->employee?->department?->name }}</small>
          </td>
          <td>
            <span class="badge bg-light text-dark border">{{ $item->leaveType?->name }}</span>
            @if ($item->attachment_path)
              <br><small class="text-primary"><i class="bi bi-paperclip me-1"></i>Lampiran ada</small>
            @endif
          </td>
          <td>
            <div class="fw-semibold">{{ $item->start_date->format('d/m/Y') }} &ndash; {{ $item->end_date->format('d/m/Y') }}</div>
            <small class="text-muted">Diajukan: {{ $item->created_at->format('d/m/Y H:i') }}</small>
          </td>
          <td>
            <span class="badge bg-secondary-subtle text-secondary border">{{ $item->duration_days }} hari kerja</span>
          </td>
          <td>
            <div class="text-truncate" style="max-width: 250px;" title="{{ $item->reason }}">
              {{ $item->reason }}
            </div>
          </td>
          <td>
            @php
              $badgeClass = match($item->status) {
                'approved' => 'bg-success',
                'rejected' => 'bg-danger',
                default => 'bg-warning text-dark',
              };
            @endphp
            <span class="badge {{ $badgeClass }} text-uppercase">
              {{ $item->status === 'pending' ? 'Menunggu Approval' : ($item->status === 'approved' ? 'Disetujui' : 'Ditolak') }}
            </span>
            @if ($item->approvalRequest && $item->approvalRequest->decision_notes)
              <div class="small text-muted mt-1">
                Catatan: {{ $item->approvalRequest->decision_notes }}
              </div>
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="6" class="text-center text-muted py-4">
            Belum ada permohonan cuti yang terdaftar pada filter ini.
          </td>
        </tr>
      @endforelse
      <x-slot:pagination>{{ $requests->links() }}</x-slot:pagination>
    </x-table>
  </x-card>
@endsection
