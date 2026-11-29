@extends('layouts.app')

@section('title', 'Master Shift & Kalender Kerja — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Shift & Kalender Kerja" :items="[['label' => 'Waktu & Kehadiran'], ['label' => 'Shift & Jadwal']]" />
@endsection

@section('content')
  <div class="row">
    <!-- Kolom Kiri: Master Shift Kerja -->
    <div class="col-lg-6 mb-4">
      <x-card title="Master Shift Kerja" variant="primary">
        <x-slot:actions>
          @if (auth()->user()->hasPermission('shift.manage'))
            <button type="button" class="btn btn-sm btn-light text-primary fw-semibold" data-bs-toggle="collapse" data-bs-target="#collapseAddShift">
              <i class="bi bi-plus-circle me-1"></i> Tambah Shift
            </button>
          @endif
        </x-slot:actions>

        @if (auth()->user()->hasPermission('shift.manage'))
          <div class="collapse mb-3" id="collapseAddShift">
            <div class="card card-body bg-light border p-3">
              <h6 class="fw-bold mb-2">Tambah Master Shift Baru</h6>
              <form method="POST" action="{{ route('shifts.store') }}">
                @csrf
                <div class="row g-2">
                  <div class="col-md-4">
                    <x-form-field label="Kode Shift" name="code" placeholder="PAGI-1" required />
                  </div>
                  <div class="col-md-8">
                    <x-form-field label="Nama Shift" name="name" placeholder="Shift Reguler Pagi" required />
                  </div>
                  <div class="col-md-4">
                    <x-form-field label="Jam Masuk" name="start_time" type="time" value="08:00" required />
                  </div>
                  <div class="col-md-4">
                    <x-form-field label="Jam Pulang" name="end_time" type="time" value="17:00" required />
                  </div>
                  <div class="col-md-4">
                    <x-form-field label="Istirahat (Menit)" name="break_minutes" type="number" value="60" required />
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small">Warna Label</label>
                    <input type="color" name="color" class="form-control form-control-color w-100" value="#0d6efd" title="Pilih warna untuk kalender">
                  </div>
                  <div class="col-md-6 d-flex align-items-center mt-4">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="is_night_shift" value="1" id="nightShiftCheck">
                      <label class="form-check-label small" for="nightShiftCheck">
                        Shift Malam (Melewati Tengah Malam)
                      </label>
                    </div>
                  </div>
                  <div class="col-12">
                    <x-form-field label="Deskripsi / Catatan" name="description" placeholder="Keterangan operasional shift..." />
                  </div>
                </div>
                <div class="text-end mt-2">
                  <button type="submit" class="btn btn-sm btn-primary">Simpan Shift</button>
                </div>
              </form>
            </div>
          </div>
        @endif

        <x-table>
          <x-slot:head>
            <tr>
              <th>Kode &amp; Nama</th>
              <th>Jam Kerja</th>
              <th>Istirahat</th>
              <th>Status</th>
              <th class="text-end">Aksi</th>
            </tr>
          </x-slot:head>
          @forelse ($shifts as $shift)
            <tr>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <span class="d-inline-block rounded-circle" style="width: 12px; height: 12px; background-color: {{ $shift->color }};"></span>
                  <div>
                    <span class="fw-semibold">{{ $shift->name }}</span>
                    <br><small class="text-muted"><code>{{ $shift->code }}</code></small>
                  </div>
                </div>
              </td>
              <td>
                <span class="fw-semibold">{{ substr($shift->start_time, 0, 5) }} &ndash; {{ substr($shift->end_time, 0, 5) }}</span>
                @if ($shift->is_night_shift)
                  <br><span class="badge bg-dark-subtle text-dark border" style="font-size: 0.7rem;">Malam</span>
                @endif
              </td>
              <td>{{ $shift->break_minutes }} mnt</td>
              <td>
                <x-status-badge :status="$shift->is_active ? 'active' : 'inactive'" :label="$shift->is_active ? 'Aktif' : 'Nonaktif'" />
              </td>
              <td class="text-end">
                @if (auth()->user()->hasPermission('shift.manage'))
                  <form method="POST" action="{{ route('shifts.toggle', $shift) }}" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="{{ $shift->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                      <i class="bi {{ $shift->is_active ? 'bi-toggle-on text-success' : 'bi-toggle-off text-muted' }}"></i>
                    </button>
                  </form>
                @else
                  <span class="text-muted small">-</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-3">Belum ada master shift kerja.</td>
            </tr>
          @endforelse
        </x-table>
      </x-card>
    </div>

    <!-- Kolom Kanan: Kalender Hari Libur & Agenda Bulan -->
    <div class="col-lg-6 mb-4">
      <x-card title="Kalender Hari Libur Perusahaan &amp; Nasional" variant="info">
        <x-slot:actions>
          @if (auth()->user()->hasPermission('shift.manage'))
            <button type="button" class="btn btn-sm btn-light text-info fw-semibold" data-bs-toggle="collapse" data-bs-target="#collapseAddHoliday">
              <i class="bi bi-calendar-plus me-1"></i> Tambah Libur
            </button>
          @endif
        </x-slot:actions>

        <!-- Filter Bulan Kalender -->
        <div class="d-flex justify-content-between align-items-center mb-3">
          <form method="GET" action="{{ route('shifts.index') }}" class="d-flex align-items-center gap-2">
            <label class="small text-muted mb-0">Pilih Bulan:</label>
            <input type="month" name="month" class="form-control form-control-sm" value="{{ $selectedMonth }}" onchange="this.form.submit()">
          </form>
          <div class="small text-muted">
            Periode: <strong>{{ $startOfMonth->format('M Y') }}</strong>
          </div>
        </div>

        @if (auth()->user()->hasPermission('shift.manage'))
          <div class="collapse mb-3" id="collapseAddHoliday">
            <div class="card card-body bg-light border p-3">
              <h6 class="fw-bold mb-2">Tambah Tanggal Libur / Cuti Bersama</h6>
              <form method="POST" action="{{ route('shifts.holidays.store') }}">
                @csrf
                <div class="row g-2">
                  <div class="col-md-5">
                    <x-form-field label="Tanggal Libur" name="holiday_date" type="date" :value="now()->toDateString()" required />
                  </div>
                  <div class="col-md-7">
                    <label class="form-label small">Kategori Libur <span class="text-danger">*</span></label>
                    <select name="type" class="form-select form-select-sm" required>
                      @foreach (\App\Models\HolidayCalendar::TYPES as $typeKey => $typeLabel)
                        <option value="{{ $typeKey }}">{{ $typeLabel }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-12">
                    <x-form-field label="Keterangan / Nama Libur" name="name" placeholder="misal: Hari Raya Idul Fitri 1448 H" required />
                  </div>
                  <div class="col-12">
                    <x-form-field label="Catatan Tambahan (Opsional)" name="description" placeholder="Pemberitahuan khusus perayaan..." />
                  </div>
                </div>
                <div class="text-end mt-2">
                  <button type="submit" class="btn btn-sm btn-info text-white">Simpan Hari Libur</button>
                </div>
              </form>
            </div>
          </div>
        @endif

        <div class="list-group list-group-flush">
          @forelse ($holidays as $holiday)
            <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-bottom">
              <div>
                <div class="fw-bold">
                  <i class="bi bi-calendar-event text-danger me-1"></i>
                  {{ $holiday->name }}
                </div>
                <small class="text-muted">
                  <span class="badge bg-light text-dark border me-1">{{ \App\Models\HolidayCalendar::TYPES[$holiday->type] ?? $holiday->type }}</span>
                  {{ $holiday->description }}
                </small>
              </div>
              <span class="badge bg-danger-subtle text-danger border fs-6">
                {{ $holiday->holiday_date->format('d M Y') }}
              </span>
            </div>
          @empty
            <div class="text-center text-muted py-4">
              <i class="bi bi-calendar-check fs-2 text-secondary d-block mb-1"></i>
              Tidak ada agenda libur nasional atau cuti bersama pada bulan {{ $startOfMonth->format('F Y') }}.
            </div>
          @endforelse
        </div>
      </x-card>
    </div>
  </div>
@endsection
