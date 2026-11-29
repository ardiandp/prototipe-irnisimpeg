@extends('layouts.app')

@section('title', 'Offboarding & Exit Clearance — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Offboarding Pegawai" :items="[['label' => 'Onboarding & Offboarding'], ['label' => 'Offboarding']]" />
@endsection

@section('content')
  <div class="row mb-4">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-3">
          <form method="GET" action="{{ route('offboarding.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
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
            <div class="col-md-4">
              <label class="form-label small text-muted mb-1">Status Clearance</label>
              <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Status --</option>
                <option value="in_progress" @selected($status === 'in_progress')>Sedang Proses (In Progress)</option>
                <option value="completed" @selected($status === 'completed')>Selesai (Completed)</option>
              </select>
            </div>
            <div class="col-md-3 text-md-end mt-md-4">
              <a href="{{ route('offboarding.index') }}" class="btn btn-sm btn-outline-secondary me-1">Reset</a>
              @if (auth()->user()->hasPermission('onboarding.manage'))
                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="collapse" data-bs-target="#collapseAddOffboarding">
                  <i class="bi bi-box-arrow-right me-1"></i> Mulai Offboarding
                </button>
              @endif
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  @if (auth()->user()->hasPermission('onboarding.manage'))
    <div class="collapse mb-4" id="collapseAddOffboarding">
      <x-card title="Mulai Program Offboarding / Exit Clearance" variant="danger">
        <form method="POST" action="{{ route('offboarding.store') }}">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Pilih Pegawai <span class="text-danger">*</span></label>
              <select name="employee_id" class="form-select" required>
                <option value="">-- Pilih Pegawai --</option>
                @foreach ($employees as $emp)
                  <option value="{{ $emp->id }}" @selected((string)$employeeId === (string)$emp->id)>
                    {{ $emp->employee_number }} - {{ $emp->full_name }} ({{ $emp->department?->name }})
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Alasan Berhenti / Keluar <span class="text-danger">*</span></label>
              <select name="reason" class="form-select" required>
                @foreach (\App\Models\OffboardingChecklist::REASONS as $reasonKey => $reasonLabel)
                  <option value="{{ $reasonKey }}">{{ $reasonLabel }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <x-form-field label="Tanggal Pemberitahuan (Notice Date)" name="notice_date" type="date" :value="now()->toDateString()" />
            </div>
            <div class="col-md-4">
              <x-form-field label="Hari Kerja Terakhir (Last Working Date)" name="last_working_date" type="date" :value="now()->addDays(30)->toDateString()" required />
            </div>
            <div class="col-md-4">
              <label class="form-label">Gunakan Template Standar</label>
              <div class="form-check form-switch mt-2">
                <input class="form-check-input" type="checkbox" name="use_template" value="1" id="useOffboardingTemplateSwitch" checked>
                <label class="form-check-label small" for="useOffboardingTemplateSwitch">Generate 6 checklist standar exit clearance</label>
              </div>
            </div>
            <div class="col-12">
              <x-form-field label="Catatan Tambahan" name="notes" type="textarea" placeholder="Catatan awal mengenai proses serah terima dan alasan keluar..." />
            </div>
          </div>
          <div class="text-end mt-3">
            <button type="submit" class="btn btn-danger">
              <i class="bi bi-save me-1"></i> Buat Program Offboarding
            </button>
          </div>
        </form>
      </x-card>
    </div>
  @endif

  <!-- Offboarding Cards -->
  <div class="row g-3">
    @forelse ($checklists as $checklist)
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <span class="badge {{ $checklist->status === 'completed' ? 'bg-success' : 'bg-warning text-dark' }} text-uppercase">
                {{ $checklist->status === 'completed' ? 'Exit Selesai' : 'Sedang Clearance' }}
              </span>
              <small class="text-muted">Last Day: {{ $checklist->last_working_date->format('d M Y') }}</small>
            </div>
            <h6 class="fw-bold mb-1">
              <a href="{{ route('offboarding.show', $checklist) }}" class="text-decoration-none text-dark">
                {{ $checklist->employee?->full_name }}
              </a>
            </h6>
            <div class="text-muted small mb-2">
              <code>{{ $checklist->employee?->employee_number }}</code> &bull; {{ $checklist->employee?->department?->name }}
            </div>
            <div class="mb-3">
              <span class="badge bg-light text-dark border">
                {{ \App\Models\OffboardingChecklist::REASONS[$checklist->reason] ?? $checklist->reason }}
              </span>
              @if ($checklist->eligible_for_rehire && $checklist->status === 'completed')
                <span class="badge bg-success-subtle text-success border">Eligible Rehire</span>
              @endif
            </div>

            @php
              $progress = $checklist->progressPercentage();
              $totalTasks = $checklist->tasks->count();
              $doneTasks = $checklist->tasks->whereIn('status', ['completed', 'waived'])->count();
            @endphp
            <div class="mb-2">
              <div class="d-flex justify-content-between small text-muted mb-1">
                <span>Asset &amp; Clearance</span>
                <span class="fw-semibold">{{ $doneTasks }}/{{ $totalTasks }} item ({{ $progress }}%)</span>
              </div>
              <div class="progress" style="height: 6px;">
                <div class="progress-bar {{ $progress === 100 ? 'bg-success' : 'bg-warning' }}" style="width: {{ $progress }}%"></div>
              </div>
            </div>
          </div>
          <div class="card-footer bg-transparent border-0 pt-0 text-end">
            <a href="{{ route('offboarding.show', $checklist) }}" class="btn btn-sm btn-outline-danger">
              Lihat Exit Clearance <i class="bi bi-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12">
        <x-card>
          <div class="text-center text-muted py-4">
            <i class="bi bi-person-x fs-1 text-secondary mb-2 d-block"></i>
            Belum ada record offboarding yang terdaftar.
          </div>
        </x-card>
      </div>
    @endforelse
  </div>

  <div class="mt-4">
    {{ $checklists->links() }}
  </div>
@endsection
