@extends('layouts.app')

@section('title', 'Onboarding Pegawai Baru — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Onboarding Pegawai" :items="[['label' => 'Onboarding & Offboarding'], ['label' => 'Onboarding']]" />
@endsection

@section('content')
  <div class="row mb-4">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-3">
          <form method="GET" action="{{ route('onboarding.index') }}" class="row g-2 align-items-center">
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
              <label class="form-label small text-muted mb-1">Status Program</label>
              <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Status --</option>
                <option value="in_progress" @selected($status === 'in_progress')>Sedang Berjalan (In Progress)</option>
                <option value="completed" @selected($status === 'completed')>Selesai (Completed)</option>
              </select>
            </div>
            <div class="col-md-3 text-md-end mt-md-4">
              <a href="{{ route('onboarding.index') }}" class="btn btn-sm btn-outline-secondary me-1">Reset</a>
              @if (auth()->user()->hasPermission('onboarding.manage'))
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#collapseAddOnboarding">
                  <i class="bi bi-plus-circle me-1"></i> Mulai Onboarding Baru
                </button>
              @endif
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  @if (auth()->user()->hasPermission('onboarding.manage'))
    <div class="collapse mb-4" id="collapseAddOnboarding">
      <x-card title="Mulai Program Onboarding Pegawai Baru" variant="primary">
        <form method="POST" action="{{ route('onboarding.store') }}">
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
              <x-form-field label="Judul Program Onboarding" name="title" value="Program Onboarding Pegawai Baru" required />
            </div>
            <div class="col-md-4">
              <x-form-field label="Tanggal Mulai" name="start_date" type="date" :value="now()->toDateString()" required />
            </div>
            <div class="col-md-4">
              <x-form-field label="Target Selesai" name="target_completion_date" type="date" :value="now()->addDays(14)->toDateString()" />
            </div>
            <div class="col-md-4">
              <label class="form-label">Gunakan Template Standar</label>
              <div class="form-check form-switch mt-2">
                <input class="form-check-input" type="checkbox" name="use_template" value="1" id="useTemplateSwitch" checked>
                <label class="form-check-label small" for="useTemplateSwitch">Generate 6 tugas standar HR/IT/Divisi</label>
              </div>
            </div>
            <div class="col-12">
              <x-form-field label="Catatan Tambahan" name="notes" type="textarea" placeholder="Arahan khusus untuk program orientasi pegawai..." />
            </div>
          </div>
          <div class="text-end mt-3">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-save me-1"></i> Buat Checklist Onboarding
            </button>
          </div>
        </form>
      </x-card>
    </div>
  @endif

  <!-- Checklists Cards -->
  <div class="row g-3">
    @forelse ($checklists as $checklist)
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-2">
              <span class="badge {{ $checklist->status === 'completed' ? 'bg-success' : 'bg-primary' }} text-uppercase">
                {{ $checklist->status === 'completed' ? 'Selesai' : 'In Progress' }}
              </span>
              <small class="text-muted">{{ $checklist->start_date?->format('d M Y') }}</small>
            </div>
            <h6 class="fw-bold mb-1">
              <a href="{{ route('onboarding.show', $checklist) }}" class="text-decoration-none text-dark">
                {{ $checklist->title }}
              </a>
            </h6>
            <div class="text-muted small mb-3">
              <i class="bi bi-person me-1"></i>{{ $checklist->employee?->full_name }} (<code>{{ $checklist->employee?->employee_number }}</code>)
              <br>
              <span class="badge bg-light text-dark border mt-1">{{ $checklist->employee?->department?->name }}</span>
            </div>

            @php
              $progress = $checklist->progressPercentage();
              $totalTasks = $checklist->tasks->count();
              $doneTasks = $checklist->tasks->whereIn('status', ['completed', 'skipped'])->count();
            @endphp
            <div class="mb-2">
              <div class="d-flex justify-content-between small text-muted mb-1">
                <span>Progress Checklist</span>
                <span class="fw-semibold">{{ $doneTasks }}/{{ $totalTasks }} tugas ({{ $progress }}%)</span>
              </div>
              <div class="progress" style="height: 6px;">
                <div class="progress-bar {{ $progress === 100 ? 'bg-success' : 'bg-primary' }}" style="width: {{ $progress }}%"></div>
              </div>
            </div>
          </div>
          <div class="card-footer bg-transparent border-0 pt-0 text-end">
            <a href="{{ route('onboarding.show', $checklist) }}" class="btn btn-sm btn-outline-primary">
              Lihat Rincian Tugas <i class="bi bi-arrow-right ms-1"></i>
            </a>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12">
        <x-card>
          <div class="text-center text-muted py-4">
            <i class="bi bi-clipboard2-check fs-1 text-secondary mb-2 d-block"></i>
            Belum ada program onboarding yang terdaftar.
          </div>
        </x-card>
      </div>
    @endforelse
  </div>

  <div class="mt-4">
    {{ $checklists->links() }}
  </div>
@endsection
