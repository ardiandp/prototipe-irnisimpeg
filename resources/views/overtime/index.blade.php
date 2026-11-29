@extends('layouts.app')

@section('title', 'Lembur Pegawai & Rekapitulasi — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Lembur (Overtime)" :items="[['label' => 'Waktu & Kehadiran'], ['label' => 'Lembur & Rekap']]" />
@endsection

@section('content')
  <!-- Metric Counter Ringkasan Lembur -->
  <div class="row g-3 mb-4">
    <div class="col-md-3">
      <div class="card border-0 shadow-sm text-center py-3">
        <small class="text-muted fw-semibold">TOTAL PENGAJUAN</small>
        <div class="fs-3 fw-bold text-dark">{{ $recap['total_requests'] }}</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-0 shadow-sm text-center py-3">
        <small class="text-muted fw-semibold">LEMBUR DISETUJUI</small>
        <div class="fs-3 fw-bold text-success">{{ $recap['approved_count'] }}</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-0 shadow-sm text-center py-3">
        <small class="text-muted fw-semibold">TOTAL JAM LEMBUR</small>
        <div class="fs-3 fw-bold text-primary">{{ $recap['total_hours'] }} Jam</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-0 shadow-sm text-center py-3">
        <small class="text-muted fw-semibold">ESTIMASI BIAYA (SIMULASI)</small>
        <div class="fs-3 fw-bold text-warning">Rp {{ number_format($recap['total_simulated_amount'], 0, ',', '.') }}</div>
      </div>
    </div>
  </div>

  <!-- Filter & Tombol Ajukan Lembur -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-3">
          <form method="GET" action="{{ route('overtime.index') }}" class="row g-2 align-items-center">
            <div class="col-md-4">
              <label class="form-label small text-muted mb-1">Periode Bulan</label>
              <input type="month" name="month" class="form-control form-control-sm" value="{{ $selectedMonth }}" onchange="this.form.submit()">
            </div>
            <div class="col-md-4">
              <label class="form-label small text-muted mb-1">Filter Departemen</label>
              <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Departemen --</option>
                @foreach ($departments as $id => $name)
                  <option value="{{ $id }}" @selected((string)$departmentId === (string)$id)>{{ $name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4 text-md-end mt-md-4">
              <a href="{{ route('overtime.index') }}" class="btn btn-sm btn-outline-secondary me-1">Bulan Ini</a>
              <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#collapseAddOvertime">
                <i class="bi bi-clock-history me-1"></i> Ajukan Lembur Baru
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Form Pengajuan Lembur -->
  <div class="collapse mb-4" id="collapseAddOvertime">
    <x-card title="Formulir Pengajuan Surat Perintah Kerja Lembur (SPKL)" variant="primary">
      <form method="POST" action="{{ route('overtime.store') }}">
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
            <x-form-field label="Tanggal Lembur" name="overtime_date" type="date" :value="now()->toDateString()" required />
          </div>

          <div class="col-md-4">
            <x-form-field label="Jam Mulai" name="start_time" type="time" value="17:30" required />
          </div>
          <div class="col-md-4">
            <x-form-field label="Jam Selesai" name="end_time" type="time" value="20:30" required />
          </div>
          <div class="col-md-4">
            <label class="form-label">Multiplier Tarif (Simulasi)</label>
            <select name="simulated_rate_multiplier" class="form-select">
              <option value="1.50">1.5x (Hari Kerja Biasa)</option>
              <option value="2.00">2.0x (Akhir Pekan / Hari Libur Resmi)</option>
              <option value="3.00">3.0x (Hari Raya Besar)</option>
            </select>
          </div>

          <div class="col-12">
            <x-form-field label="Uraian Tugas / Rencana Kerja Lembur" name="task_description" type="textarea" placeholder="Jelaskan deliverable target atau urgensi penugasan lembur..." required />
          </div>
        </div>
        <div class="text-end mt-3">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-send me-1"></i> Ajukan Lembur ke Atasan
          </button>
        </div>
      </form>
    </x-card>
  </div>

  <!-- Tabel Riwayat & Rekapitulasi Lembur -->
  <x-card title="Rekapitulasi Lembur Pegawai">
    <div class="alert alert-info py-2 small mb-3">
      <i class="bi bi-info-circle-fill me-1"></i> <strong>Label Simulasi:</strong> Nilai biaya lembur dihitung berdasarkan rumus simulasi estimasi per jam untuk keperluan demonstrasi prototipe.
    </div>

    <x-table>
      <x-slot:head>
        <tr>
          <th>Pegawai</th>
          <th>Tanggal &amp; Uraian Tugas</th>
          <th>Waktu Lembur</th>
          <th>Durasi</th>
          <th>Estimasi Biaya (Simulasi)</th>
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
            <div class="fw-semibold">{{ $item->overtime_date->format('d/m/Y') }}</div>
            <small class="text-muted text-truncate d-inline-block" style="max-width: 250px;" title="{{ $item->task_description }}">
              {{ $item->task_description }}
            </small>
          </td>
          <td>
            <span class="fw-semibold text-dark">{{ substr($item->start_time, 0, 5) }} &ndash; {{ substr($item->end_time, 0, 5) }}</span>
            <br><small class="text-muted">{{ $item->simulated_rate_multiplier }}x tarif</small>
          </td>
          <td>
            @php
              $hours = intdiv($item->duration_minutes, 60);
              $mins = $item->duration_minutes % 60;
            @endphp
            <span class="badge bg-secondary-subtle text-secondary border">
              {{ $hours }} jam {{ $mins > 0 ? $mins . ' mnt' : '' }}
            </span>
          </td>
          <td>
            <div class="fw-bold text-success">Rp {{ number_format($item->simulated_amount, 0, ',', '.') }}</div>
            <small class="badge bg-light text-muted border">Simulasi</small>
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
            Belum ada permohonan lembur pada periode bulan ini.
          </td>
        </tr>
      @endforelse
      <x-slot:pagination>{{ $requests->links() }}</x-slot:pagination>
    </x-table>
  </x-card>
@endsection
