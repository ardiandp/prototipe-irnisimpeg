@extends('layouts.app')

@section('title', 'Koreksi Absensi & Approval — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Koreksi Absensi" :items="[['label' => 'Waktu & Kehadiran'], ['label' => 'Presensi', 'url' => route('attendance.index')], ['label' => 'Koreksi Absensi']]" />
@endsection

@section('content')
  <!-- Filter & Tombol Pengajuan -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-3">
          <form method="GET" action="{{ route('attendance.corrections.index') }}" class="row g-2 align-items-center">
            <div class="col-md-4">
              <label class="form-label small text-muted mb-1">Filter Departemen</label>
              <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Departemen --</option>
                @foreach ($departments as $id => $name)
                  <option value="{{ $id }}" @selected((string)$departmentId === (string)$id)>{{ $name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label small text-muted mb-1">Status Pengajuan</label>
              <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Status Approval --</option>
                <option value="pending" @selected($status === 'pending')>Menunggu Approval (Pending)</option>
                <option value="approved" @selected($status === 'approved')>Disetujui (Approved)</option>
                <option value="rejected" @selected($status === 'rejected')>Ditolak (Rejected)</option>
              </select>
            </div>
            <div class="col-md-4 text-md-end mt-md-4">
              <a href="{{ route('attendance.corrections.index') }}" class="btn btn-sm btn-outline-secondary me-1">Reset</a>
              @if (auth()->user()->hasPermission('attendance.manage'))
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#collapseAddCorrection">
                  <i class="bi bi-pencil-square me-1"></i> Ajukan Koreksi Baru
                </button>
              @endif
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  @if (auth()->user()->hasPermission('attendance.manage'))
    <!-- Formulir Pengajuan Koreksi Absensi -->
    <div class="collapse mb-4" id="collapseAddCorrection">
      <x-card title="Formulir Pengajuan Koreksi Jam Presensi" variant="primary">
        <form method="POST" action="{{ route('attendance.corrections.store') }}">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Pilih Pegawai <span class="text-danger">*</span></label>
              <select name="employee_id" class="form-select" required>
                <option value="">-- Pilih Pegawai --</option>
                @foreach ($employees as $emp)
                  <option value="{{ $emp->id }}">
                    {{ $emp->employee_number }} - {{ $emp->full_name }} ({{ $emp->department?->name }})
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <x-form-field label="Tanggal Presensi Yang Dikoreksi" name="attendance_date" type="date" :value="now()->toDateString()" required />
            </div>

            <div class="col-md-6">
              <x-form-field label="Jam Masuk Koreksi (Check-In Sebenarnya)" name="corrected_check_in" type="time" value="08:00" />
            </div>
            <div class="col-md-6">
              <x-form-field label="Jam Pulang Koreksi (Check-Out Sebenarnya)" name="corrected_check_out" type="time" value="17:00" />
            </div>

            <div class="col-12">
              <x-form-field label="Alasan / Justifikasi Koreksi" name="reason" type="textarea" placeholder="misal: Lupa check-in karena fingerprint error / penugasan luar kantor mendadak..." required />
            </div>
          </div>
          <div class="text-end mt-3">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-send me-1"></i> Kirim Pengajuan ke Approval
            </button>
          </div>
        </form>
      </x-card>
    </div>
  @endif

  <!-- Tabel Riwayat Pengajuan Koreksi -->
  <x-card title="Daftar Pengajuan Koreksi Absensi">
    <x-table>
      <x-slot:head>
        <tr>
          <th>Pegawai</th>
          <th>Tanggal &amp; Alasan</th>
          <th>Jam Asli (Log)</th>
          <th>Jam Koreksi</th>
          <th>Diajukan Oleh</th>
          <th>Status Approval</th>
        </tr>
      </x-slot:head>
      @forelse ($corrections as $item)
        <tr>
          <td>
            <div class="fw-bold">{{ $item->employee?->full_name }}</div>
            <small class="text-muted"><code>{{ $item->employee?->employee_number }}</code> &bull; {{ $item->employee?->department?->name }}</small>
          </td>
          <td>
            <div class="fw-semibold">{{ $item->attendance_date->format('d/m/Y') }}</div>
            <small class="text-muted text-truncate d-inline-block" style="max-width: 250px;" title="{{ $item->reason }}">
              <i class="bi bi-chat-quote me-1"></i>{{ $item->reason }}
            </small>
          </td>
          <td>
            <div class="small">In: {{ $item->original_check_in ? substr($item->original_check_in, 0, 5) : 'Kosong' }}</div>
            <div class="small">Out: {{ $item->original_check_out ? substr($item->original_check_out, 0, 5) : 'Kosong' }}</div>
          </td>
          <td>
            <div class="fw-semibold text-success">In: {{ $item->corrected_check_in ? substr($item->corrected_check_in, 0, 5) : '-' }}</div>
            <div class="fw-semibold text-primary">Out: {{ $item->corrected_check_out ? substr($item->corrected_check_out, 0, 5) : '-' }}</div>
          </td>
          <td>
            <div>{{ $item->requester?->name }}</div>
            <small class="text-muted">{{ $item->created_at->format('d/m/Y H:i') }}</small>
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
            Belum ada pengajuan koreksi presensi yang terdaftar.
          </td>
        </tr>
      @endforelse
      <x-slot:pagination>{{ $corrections->links() }}</x-slot:pagination>
    </x-table>
  </x-card>
@endsection
