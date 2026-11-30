@extends('layouts.app')

@section('title', 'Employee Self Service (ESS) — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Employee Self Service" :items="[['label' => 'ESS', 'url' => route('ess.index')], ['label' => 'Dashboard Pegawai']]" />
@endsection

@section('content')
  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <!-- Banner Selamat Datang & Profil Singkat Pegawai -->
  <div class="card border-0 shadow-sm rounded-3 mb-4 bg-primary text-white">
    <div class="card-body p-4">
      <div class="row align-items-center">
        <div class="col-md-8">
          <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-white text-primary p-3 d-flex align-items-center justify-content-center shadow" style="width: 70px; height: 70px;">
              <i class="bi bi-person-fill fs-1"></i>
            </div>
            <div>
              <h4 class="fw-bold mb-1">Halo, {{ $employee?->full_name ?? auth()->user()->name }}!</h4>
              <p class="mb-0 text-white-50">
                <span><i class="bi bi-badge-ad me-1"></i> NIP: <strong>{{ $employee?->employee_number ?? '-' }}</strong></span>
                <span class="mx-2">&bull;</span>
                <span><i class="bi bi-briefcase me-1"></i> {{ $employee?->position?->title ?? '-' }} ({{ $employee?->department?->name ?? '-' }})</span>
              </p>
              <small class="text-white-50">
                <i class="bi bi-geo-alt me-1"></i> {{ $employee?->branch?->name ?? 'Kantor Pusat' }}
                @if ($employee?->manager)
                  &bull; Atasan: {{ $employee->manager->full_name }}
                @endif
              </small>
            </div>
          </div>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
          <span class="badge bg-white text-primary px-3 py-2 fs-7 fw-semibold shadow-sm">
            <i class="bi bi-calendar-event me-1"></i> {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
          </span>
        </div>
      </div>
    </div>
  </div>

  <!-- Row 1: Widget Status Presensi & Quick Actions -->
  <div class="row g-3 mb-4">
    <!-- Presensi & Jadwal Hari Ini -->
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm rounded-3 h-100">
        <div class="card-header bg-white py-3 border-0">
          <h6 class="card-title fw-bold mb-0 text-dark">
            <i class="bi bi-clock-history text-primary me-2"></i> Presensi Hari Ini
          </h6>
        </div>
        <div class="card-body pt-0">
          <div class="p-3 rounded-3 bg-light border mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="small text-muted">Jadwal Shift:</span>
              <span class="fw-bold text-dark">{{ $todaySchedule?->shift?->name ?? 'Reguler Pagi' }}</span>
            </div>
            <div class="d-flex justify-content-between align-items-center">
              <span class="small text-muted">Jam Kerja:</span>
              <span class="small font-monospace">{{ $todaySchedule?->shift?->start_time ?? '08:00' }} - {{ $todaySchedule?->shift?->end_time ?? '17:00' }} WIB</span>
            </div>
          </div>

          <div class="row g-2 text-center mb-3">
            <div class="col-6">
              <div class="border rounded-2 p-2">
                <small class="text-muted d-block mb-1">Check-in</small>
                <span class="fw-bold text-success fs-6 font-monospace">
                  {{ $todayAttendance?->check_in_time ?? '--:--' }}
                </span>
              </div>
            </div>
            <div class="col-6">
              <div class="border rounded-2 p-2">
                <small class="text-muted d-block mb-1">Check-out</small>
                <span class="fw-bold text-primary fs-6 font-monospace">
                  {{ $todayAttendance?->check_out_time ?? '--:--' }}
                </span>
              </div>
            </div>
          </div>

          <div class="d-grid gap-2">
            <form action="{{ route('attendance.demo-check') }}" method="POST">
              @csrf
              <input type="hidden" name="employee_id" value="{{ $employee?->id }}">
              <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                <i class="bi bi-geo-alt-fill me-1"></i> Simulasi Check-in / Out Demo
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Saldo Cuti Pegawai -->
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm rounded-3 h-100">
        <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
          <h6 class="card-title fw-bold mb-0 text-dark">
            <i class="bi bi-calendar-check text-success me-2"></i> Saldo Cuti Anda
          </h6>
          <a href="{{ route('leaves.requests.index') }}" class="btn btn-sm btn-link text-decoration-none p-0">Ajukan Cuti &rarr;</a>
        </div>
        <div class="card-body pt-0">
          @forelse ($leaveBalances as $balance)
            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
              <div>
                <div class="fw-semibold text-dark">{{ $balance->leaveType?->name }}</div>
                <small class="text-muted">Total: {{ $balance->beginning_balance }} hari &bull; Terpakai: {{ $balance->used_balance }} hari</small>
              </div>
              <div class="text-end">
                <span class="badge bg-success-subtle text-success fs-6 fw-bold px-3 py-1">
                  {{ $balance->remaining_balance }} Hari
                </span>
                <small class="d-block text-muted">Sisa</small>
              </div>
            </div>
          @empty
            <div class="text-center py-4 text-muted">
              <i class="bi bi-calendar-x fs-2 d-block mb-1"></i>
              Data saldo cuti belum dialokasikan untuk periode ini.
            </div>
          @endforelse
        </div>
      </div>
    </div>

    <!-- Rekap Kehadiran Bulan Ini -->
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm rounded-3 h-100">
        <div class="card-header bg-white py-3 border-0">
          <h6 class="card-title fw-bold mb-0 text-dark">
            <i class="bi bi-pie-chart text-warning me-2"></i> Rekap Bulan Ini ({{ \Carbon\Carbon::now()->format('F Y') }})
          </h6>
        </div>
        <div class="card-body pt-0">
          <div class="row g-2 text-center">
            <div class="col-6">
              <div class="card bg-light border-0 p-3 rounded-3">
                <span class="display-6 fw-bold text-success">{{ $monthlyAttendanceStats['present'] }}</span>
                <small class="text-muted fw-semibold">Hadir Tepat Waktu</small>
              </div>
            </div>
            <div class="col-6">
              <div class="card bg-light border-0 p-3 rounded-3">
                <span class="display-6 fw-bold text-warning">{{ $monthlyAttendanceStats['late'] }}</span>
                <small class="text-muted fw-semibold">Terlambat</small>
              </div>
            </div>
            <div class="col-6">
              <div class="card bg-light border-0 p-3 rounded-3">
                <span class="display-6 fw-bold text-info">{{ $monthlyAttendanceStats['leave'] }}</span>
                <small class="text-muted fw-semibold">Cuti / Izin / Sakit</small>
              </div>
            </div>
            <div class="col-6">
              <div class="card bg-light border-0 p-3 rounded-3">
                <span class="display-6 fw-bold text-danger">{{ $monthlyAttendanceStats['absent'] }}</span>
                <small class="text-muted fw-semibold">Mangkir / Absen</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Row 2: Tabel Riwayat Pengajuan Mandiri (Cuti & Lembur) -->
  <div class="row g-3 mb-4">
    <!-- Pengajuan Cuti Terakhir -->
    <div class="col-lg-6">
      <div class="card border-0 shadow-sm rounded-3 h-100">
        <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
          <h6 class="card-title fw-bold mb-0">
            <i class="bi bi-calendar2-range text-primary me-2"></i> Pengajuan Cuti Terakhir Anda
          </h6>
          <a href="{{ route('leaves.requests.index') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-plus-circle me-1"></i> Buat Permohonan
          </a>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th class="ps-3">Jenis Cuti</th>
                  <th>Tanggal</th>
                  <th>Hari</th>
                  <th class="text-end pe-3">Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($recentLeaveRequests as $req)
                  <tr>
                    <td class="ps-3 fw-semibold">{{ $req->leaveType?->name }}</td>
                    <td class="small text-nowrap">{{ $req->start_date?->format('d M') }} - {{ $req->end_date?->format('d M Y') }}</td>
                    <td class="small">{{ $req->total_days }} Hari</td>
                    <td class="text-end pe-3">
                      <span class="badge {{ $req->status_badge }}">{{ $req->status_label }}</span>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="4" class="text-center py-3 text-muted">Belum ada riwayat permohonan cuti.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Pengajuan Lembur Terakhir -->
    <div class="col-lg-6">
      <div class="card border-0 shadow-sm rounded-3 h-100">
        <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
          <h6 class="card-title fw-bold mb-0">
            <i class="bi bi-hourglass-split text-info me-2"></i> Pengajuan Lembur Terakhir Anda
          </h6>
          <a href="{{ route('overtime.index') }}" class="btn btn-sm btn-outline-info">
            <i class="bi bi-plus-circle me-1"></i> Form Lembur
          </a>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th class="ps-3">Tanggal</th>
                  <th>Durasi Jam</th>
                  <th>Uraian Tugas</th>
                  <th class="text-end pe-3">Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($recentOvertimeRequests as $ot)
                  <tr>
                    <td class="ps-3 small text-nowrap fw-semibold">{{ $ot->date?->format('d M Y') }}</td>
                    <td class="small">{{ $ot->duration_hours }} Jam ({{ $ot->start_time }} - {{ $ot->end_time }})</td>
                    <td class="small text-muted">{{ Str::limit($ot->reason, 30) }}</td>
                    <td class="text-end pe-3">
                      <span class="badge {{ $ot->status_badge }}">{{ $ot->status_label }}</span>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="4" class="text-center py-3 text-muted">Belum ada pengajuan lembur tercatat.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Row 3: Aset Inventaris Pegawai & Notifikasi Aktivitas -->
  <div class="row g-3">
    <!-- Inventaris Aset yang Dipegang -->
    <div class="col-lg-7">
      <div class="card border-0 shadow-sm rounded-3 h-100">
        <div class="card-header bg-white py-3 border-0">
          <h6 class="card-title fw-bold mb-0 text-dark">
            <i class="bi bi-laptop text-primary me-2"></i> Sarana &amp; Perangkat Kerja yang Anda Pegang
          </h6>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th class="ps-3">Kode Aset</th>
                  <th>Perangkat &amp; Merek</th>
                  <th>Nomor Seri</th>
                  <th class="text-end pe-3">Kondisi Fisik</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($assignedAssets as $asset)
                  <tr>
                    <td class="ps-3 font-monospace fw-bold text-primary">{{ $asset->asset_code }}</td>
                    <td>
                      <div class="fw-semibold">{{ $asset->name }}</div>
                      <small class="text-muted">{{ $asset->category?->name }} &bull; {{ $asset->brand ?? '-' }}</small>
                    </td>
                    <td class="font-monospace small text-muted">{{ $asset->serial_number ?? '-' }}</td>
                    <td class="text-end pe-3">
                      <span class="badge {{ $asset->condition_badge }}">{{ $asset->condition_label }}</span>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="4" class="text-center py-3 text-muted">Tidak ada aset atau inventaris yang dialokasikan saat ini.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Notifikasi Mandiri & Tautan Profil -->
    <div class="col-lg-5">
      <div class="card border-0 shadow-sm rounded-3 h-100">
        <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
          <h6 class="card-title fw-bold mb-0 text-dark">
            <i class="bi bi-bell text-warning me-2"></i> Notifikasi Terkini
          </h6>
          <a href="{{ route('notifications.index') }}" class="small text-decoration-none">Semua Notifikasi &rarr;</a>
        </div>
        <div class="card-body pt-0">
          @forelse ($unreadNotifications as $notif)
            <div class="p-2 mb-2 rounded-2 bg-light border-start border-3 border-primary">
              <div class="fw-semibold small text-dark">{{ $notif->title }}</div>
              <div class="small text-muted">{{ Str::limit($notif->message, 80) }}</div>
              <div class="text-end"><small class="text-secondary font-monospace">{{ $notif->created_at?->diffForHumans() }}</small></div>
            </div>
          @empty
            <div class="text-center py-4 text-muted">
              <i class="bi bi-bell-slash fs-2 d-block mb-1"></i>
              Tidak ada notifikasi baru untuk Anda.
            </div>
          @endforelse
        </div>
      </div>
    </div>
  </div>
@endsection
