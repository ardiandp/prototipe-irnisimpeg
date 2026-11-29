@extends('layouts.app')

@section('title', 'Data Presensi Pegawai — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Presensi &amp; Kehadiran" :items="[['label' => 'Waktu & Kehadiran'], ['label' => 'Presensi']]" />
@endsection

@section('content')
  <!-- Metric Counter Ringkasan Presensi -->
  <div class="row g-3 mb-4">
    <div class="col-md-3">
      <div class="card border-0 shadow-sm text-center py-3">
        <small class="text-muted fw-semibold">TOTAL TERCATAT</small>
        <div class="fs-3 fw-bold text-dark">{{ $stats['total'] }}</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-0 shadow-sm text-center py-3">
        <small class="text-muted fw-semibold">HADIR</small>
        <div class="fs-3 fw-bold text-success">{{ $stats['present'] }}</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-0 shadow-sm text-center py-3">
        <small class="text-muted fw-semibold">TERLAMBAT</small>
        <div class="fs-3 fw-bold text-warning">{{ $stats['late'] }}</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-0 shadow-sm text-center py-3">
        <small class="text-muted fw-semibold">ALPHA / TIDAK HADIR</small>
        <div class="fs-3 fw-bold text-danger">{{ $stats['absent'] }}</div>
      </div>
    </div>
  </div>

  <!-- Filter & Kontrol Demo Check-in -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-3">
          <form method="GET" action="{{ route('attendance.index') }}" class="row g-2 align-items-center">
            <div class="col-md-3">
              <label class="form-label small text-muted mb-1">Tanggal Presensi</label>
              <input type="date" name="date" class="form-control form-control-sm" value="{{ $selectedDate }}" onchange="this.form.submit()">
            </div>
            <div class="col-md-3">
              <label class="form-label small text-muted mb-1">Departemen</label>
              <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Departemen --</option>
                @foreach ($departments as $id => $name)
                  <option value="{{ $id }}" @selected((string)$departmentId === (string)$id)>{{ $name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label small text-muted mb-1">Status Kehadiran</label>
              <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Status --</option>
                @foreach (\App\Models\AttendanceRecord::STATUSES as $stKey => $stLabel)
                  <option value="{{ $stKey }}" @selected($status === $stKey)>{{ $stLabel }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 text-md-end mt-md-4">
              <a href="{{ route('attendance.index') }}" class="btn btn-sm btn-outline-secondary me-1">Hari Ini</a>
              @if (auth()->user()->hasPermission('attendance.manage'))
                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="collapse" data-bs-target="#collapseDemoCheckInOut">
                  <i class="bi bi-fingerprint me-1"></i> Simulasi Demo Presensi
                </button>
              @endif
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  @if (auth()->user()->hasPermission('attendance.manage'))
    <!-- Simulasi Demo Check-In / Check-Out -->
    <div class="collapse mb-4" id="collapseDemoCheckInOut">
      <x-card title="Simulasi Demo Check-In / Check-Out Pegawai" variant="success">
        <form method="POST" action="{{ route('attendance.demo-check') }}">
          @csrf
          <input type="hidden" name="attendance_date" value="{{ $selectedDate }}" />

          <div class="row g-3">
            <div class="col-md-4">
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
            <div class="col-md-3">
              <label class="form-label">Tipe Presensi <span class="text-danger">*</span></label>
              <select name="type" class="form-select" required>
                <option value="check_in">Check-In (Masuk Kerja)</option>
                <option value="check_out">Check-Out (Pulang Kerja)</option>
              </select>
            </div>
            <div class="col-md-2">
              <x-form-field label="Jam Presensi" name="time" type="time" :value="now()->format('H:i')" required />
            </div>
            <div class="col-md-3">
              <x-form-field label="Lokasi Presensi" name="location" value="Kantor Pusat SIMPEG IRNIS (Demo Web)" />
            </div>
            <div class="col-12">
              <x-form-field label="Catatan / Keterangan Presensi" name="notes" placeholder="misal: Presensi mobile demo / tugas dinas luar..." />
            </div>
          </div>
          <div class="text-end mt-3">
            <button type="submit" class="btn btn-success">
              <i class="bi bi-check-circle me-1"></i> Catat Presensi Demo
            </button>
          </div>
        </form>
      </x-card>
    </div>
  @endif

  <!-- Tabel Riwayat Presensi Harian -->
  <x-card title="Daftar Log Kehadiran Pegawai (Tanggal: {{ Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }})">
    <x-table>
      <x-slot:head>
        <tr>
          <th>Pegawai</th>
          <th>Departemen &amp; Jabatan</th>
          <th>Shift Kerja</th>
          <th>Masuk (In)</th>
          <th>Pulang (Out)</th>
          <th>Durasi Kerja</th>
          <th>Status</th>
        </tr>
      </x-slot:head>
      @forelse ($records as $record)
        <tr>
          <td>
            <div class="fw-bold">{{ $record->employee?->full_name }}</div>
            <small class="text-muted"><code>{{ $record->employee?->employee_number }}</code></small>
          </td>
          <td>
            <div>{{ $record->employee?->department?->name ?? '-' }}</div>
            <small class="text-muted">{{ $record->employee?->position?->title ?? '-' }}</small>
          </td>
          <td>
            @if ($record->shift)
              <span class="badge" style="background-color: {{ $record->shift->color }}; color: #fff;">
                {{ $record->shift->code }}
              </span>
              <div class="small text-muted">{{ substr($record->shift->start_time, 0, 5) }} &ndash; {{ substr($record->shift->end_time, 0, 5) }}</div>
            @else
              <span class="text-muted small">Reguler</span>
            @endif
          </td>
          <td>
            @if ($record->check_in_time)
              <div class="fw-semibold text-success">{{ substr($record->check_in_time, 0, 5) }}</div>
              @if ($record->late_minutes > 0)
                <small class="text-danger fw-semibold">Terlambat {{ $record->late_minutes }} mnt</small>
              @endif
            @else
              <span class="text-muted small">&ndash;</span>
            @endif
          </td>
          <td>
            @if ($record->check_out_time)
              <div class="fw-semibold text-primary">{{ substr($record->check_out_time, 0, 5) }}</div>
              @if ($record->early_leave_minutes > 0)
                <small class="text-warning fw-semibold">Pulang cepat {{ $record->early_leave_minutes }} mnt</small>
              @endif
            @else
              <span class="text-muted small">&ndash;</span>
            @endif
          </td>
          <td>
            @if ($record->work_hours_minutes > 0)
              @php
                $hours = intdiv($record->work_hours_minutes, 60);
                $mins = $record->work_hours_minutes % 60;
              @endphp
              <span class="fw-semibold">{{ $hours }} jam {{ $mins }} mnt</span>
            @else
              <span class="text-muted small">&ndash;</span>
            @endif
          </td>
          <td>
            @php
              $badgeClass = match($record->status) {
                'present' => 'bg-success',
                'late' => 'bg-warning text-dark',
                'early_leave' => 'bg-info',
                'on_leave' => 'bg-primary',
                'day_off' => 'bg-secondary',
                default => 'bg-danger',
              };
            @endphp
            <span class="badge {{ $badgeClass }}">
              {{ \App\Models\AttendanceRecord::STATUSES[$record->status] ?? $record->status }}
            </span>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="text-center text-muted py-4">
            Belum ada catatan presensi pada tanggal {{ Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}.
          </td>
        </tr>
      @endforelse
      <x-slot:pagination>{{ $records->links() }}</x-slot:pagination>
    </x-table>
  </x-card>
@endsection
