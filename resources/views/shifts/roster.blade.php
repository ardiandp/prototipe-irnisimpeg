@extends('layouts.app')

@section('title', 'Roster & Penugasan Shift Kerja — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Roster & Penugasan Shift" :items="[['label' => 'Shift & Jadwal', 'url' => route('shifts.index')], ['label' => 'Roster Mingguan']]" />
@endsection

@section('content')
  <!-- Filter & Kontrol Periode -->
  <div class="row mb-4">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-3">
          <form method="GET" action="{{ route('shifts.roster.index') }}" class="row g-2 align-items-center">
            <div class="col-md-4">
              <label class="form-label small text-muted mb-1">Mulai Tanggal (Awal Pekan)</label>
              <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate->toDateString() }}" onchange="this.form.submit()">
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
              <a href="{{ route('shifts.roster.index') }}" class="btn btn-sm btn-outline-secondary me-1">Pekan Ini</a>
              @if (auth()->user()->hasPermission('shift.manage'))
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#collapseAssignRoster">
                  <i class="bi bi-calendar2-plus me-1"></i> Tugaskan Shift Massal
                </button>
              @endif
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  @if (auth()->user()->hasPermission('shift.manage'))
    <!-- Form Penugasan Shift Massal -->
    <div class="collapse mb-4" id="collapseAssignRoster">
      <x-card title="Penugasan Shift Kerja Pegawai (Roster Assignment)" variant="primary">
        <form method="POST" action="{{ route('shifts.roster.assign') }}">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Pilih Pegawai <span class="text-danger">*</span></label>
              <select name="employee_ids[]" class="form-select" multiple size="4" required>
                @foreach ($employees as $emp)
                  <option value="{{ $emp->id }}" selected>
                    {{ $emp->employee_number }} - {{ $emp->full_name }} ({{ $emp->department?->name }})
                  </option>
                @endforeach
              </select>
              <small class="text-muted">Tekan Ctrl / Cmd untuk memilih beberapa pegawai sekaligus.</small>
            </div>

            <div class="col-md-6">
              <div class="row g-2">
                <div class="col-6">
                  <x-form-field label="Dari Tanggal" name="start_date" type="date" :value="$startDate->toDateString()" required />
                </div>
                <div class="col-6">
                  <x-form-field label="Sampai Tanggal" name="end_date" type="date" :value="$endDate->toDateString()" required />
                </div>
                <div class="col-12">
                  <label class="form-label">Pilih Shift Kerja</label>
                  <select name="shift_id" class="form-select">
                    <option value="">-- Pilih Shift Kerja --</option>
                    @foreach ($shifts as $s)
                      <option value="{{ $s->id }}">{{ $s->name }} ({{ substr($s->start_time, 0, 5) }} - {{ substr($s->end_time, 0, 5) }})</option>
                    @endforeach
                  </select>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <label class="form-label d-block">Terapkan Pada Hari:</label>
              <div class="d-flex flex-wrap gap-2">
                @php
                  $daysName = [1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab', 0 => 'Min'];
                @endphp
                @foreach ($daysName as $dayNum => $dayLabel)
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="days_of_week[]" value="{{ $dayNum }}" id="day_{{ $dayNum }}" @checked($dayNum >= 1 && $dayNum <= 5)>
                    <label class="form-check-label small" for="day_{{ $dayNum }}">{{ $dayLabel }}</label>
                  </div>
                @endforeach
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-check mt-md-4">
                <input class="form-check-input" type="checkbox" name="is_day_off" value="1" id="isDayOffCheck">
                <label class="form-check-label small fw-semibold text-danger" for="isDayOffCheck">
                  Tandai Sebagai Hari Libur / Off Roster (Shift dikosongkan)
                </label>
              </div>
            </div>

            <div class="col-12">
              <x-form-field label="Catatan Jadwal (Opsional)" name="notes" placeholder="misal: Penyesuaian jadwal shift operasional cabang..." />
            </div>
          </div>

          <div class="text-end mt-3">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-calendar-check me-1"></i> Simpan Penugasan Roster
            </button>
          </div>
        </form>
      </x-card>
    </div>
  @endif

  <!-- Tabel Matrix Roster Mingguan -->
  <x-card title="Matrix Roster Mingguan ({{ $startDate->format('d M') }} &ndash; {{ $endDate->format('d M Y') }})">
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle mb-0 text-center">
        <thead class="table-light">
          <tr>
            <th class="text-start" style="min-width: 200px;">Pegawai</th>
            @foreach ($days as $day)
              <th style="min-width: 120px;" class="{{ $day->isWeekend() ? 'bg-danger-subtle' : '' }}">
                <div>{{ $day->translatedFormat('D') }}</div>
                <small class="fw-normal">{{ $day->format('d/m') }}</small>
              </th>
            @endforeach
          </tr>
        </thead>
        <tbody>
          @forelse ($employees as $emp)
            <tr>
              <td class="text-start">
                <div class="fw-bold">{{ $emp->full_name }}</div>
                <small class="text-muted"><code>{{ $emp->employee_number }}</code> &bull; {{ $emp->department?->name }}</small>
              </td>
              @foreach ($days as $day)
                @php
                  $key = $emp->id . '_' . $day->toDateString();
                  $schedule = $schedules->get($key)?->first();
                @endphp
                <td class="{{ $day->isWeekend() ? 'bg-light' : '' }}">
                  @if ($schedule)
                    @if ($schedule->is_day_off)
                      <span class="badge bg-secondary-subtle text-secondary border">OFF</span>
                    @elseif ($schedule->shift)
                      <span class="badge" style="background-color: {{ $schedule->shift->color }}; color: #fff;">
                        {{ $schedule->shift->code }}
                      </span>
                      <div style="font-size: 0.7rem;" class="text-muted mt-1">
                        {{ substr($schedule->shift->start_time, 0, 5) }}-{{ substr($schedule->shift->end_time, 0, 5) }}
                      </div>
                    @else
                      <span class="badge bg-light text-dark border">-</span>
                    @endif
                  @else
                    @if ($day->isWeekend())
                      <span class="text-muted small">Libur</span>
                    @else
                      <span class="badge bg-light text-muted border">Default</span>
                    @endif
                  @endif
                </td>
              @endforeach
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center text-muted py-4">Belum ada pegawai aktif pada kriteria ini.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="mt-3">
      {{ $employees->links() }}
    </div>
  </x-card>
@endsection
