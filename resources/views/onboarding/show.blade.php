@extends('layouts.app')

@section('title', 'Detail Checklist Onboarding — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Rincian Onboarding" :items="[
    ['label' => 'Onboarding', 'url' => route('onboarding.index')],
    ['label' => $checklist->employee?->full_name ?? 'Detail']
  ]" />
@endsection

@section('content')
  <div class="row">
    <!-- Kolom Kiri: Profil & Ringkasan Checklist -->
    <div class="col-lg-4 mb-4">
      <x-card title="Informasi Pegawai" variant="info">
        <div class="text-center mb-3">
          <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-center fs-2" style="width: 64px; height: 64px; line-height: 64px;">
            {{ strtoupper(substr($checklist->employee?->full_name ?? 'P', 0, 1)) }}
          </div>
          <h5 class="fw-bold mt-2 mb-0">{{ $checklist->employee?->full_name }}</h5>
          <div class="text-muted small"><code>{{ $checklist->employee?->employee_number }}</code></div>
        </div>

        <ul class="list-group list-group-flush small mb-3">
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted">Jabatan:</span>
            <span class="fw-semibold">{{ $checklist->employee?->position?->title ?? '-' }}</span>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted">Departemen:</span>
            <span class="fw-semibold">{{ $checklist->employee?->department?->name ?? '-' }}</span>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted">Tanggal Masuk:</span>
            <span class="fw-semibold">{{ $checklist->employee?->join_date?->format('d M Y') ?? '-' }}</span>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted">Target Selesai:</span>
            <span class="fw-semibold">{{ $checklist->target_completion_date?->format('d M Y') ?? 'Fleksibel' }}</span>
          </li>
        </ul>

        @php
          $progress = $checklist->progressPercentage();
          $totalTasks = $checklist->tasks->count();
          $doneTasks = $checklist->tasks->whereIn('status', ['completed', 'skipped'])->count();
        @endphp
        <div class="p-3 bg-light rounded border">
          <div class="d-flex justify-content-between small fw-semibold mb-1">
            <span>Kemajuan Checklist:</span>
            <span class="{{ $progress === 100 ? 'text-success' : 'text-primary' }}">{{ $progress }}%</span>
          </div>
          <div class="progress mb-2" style="height: 8px;">
            <div class="progress-bar {{ $progress === 100 ? 'bg-success' : 'bg-primary' }}" style="width: {{ $progress }}%"></div>
          </div>
          <div class="small text-muted text-center">{{ $doneTasks }} dari {{ $totalTasks }} tugas selesai</div>
        </div>

        @if (auth()->user()->hasPermission('onboarding.manage'))
          <div class="mt-3 text-center">
            <button type="button" class="btn btn-sm btn-outline-primary w-100" data-bs-toggle="collapse" data-bs-target="#collapseAddTask">
              <i class="bi bi-plus-lg me-1"></i> Tambah Tugas Khusus
            </button>
          </div>
        @endif
      </x-card>
    </div>

    <!-- Kolom Kanan: Daftar Tugas Onboarding -->
    <div class="col-lg-8">
      @if (auth()->user()->hasPermission('onboarding.manage'))
        <div class="collapse mb-4" id="collapseAddTask">
          <x-card title="Tambah Tugas Onboarding Baru" variant="primary">
            <form method="POST" action="{{ route('onboarding.tasks.store', $checklist) }}">
              @csrf
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Kategori Tugas <span class="text-danger">*</span></label>
                  <select name="category" class="form-select" required>
                    @foreach (\App\Models\OnboardingTask::CATEGORIES as $cat)
                      <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Penanggung Jawab (PIC)</label>
                  <select name="assigned_user_id" class="form-select">
                    <option value="">-- Pilih Penanggung Jawab --</option>
                    @foreach ($users as $u)
                      <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-8">
                  <x-form-field label="Nama Tugas" name="title" required placeholder="misal: Konfigurasi email outlook dan VPN..." />
                </div>
                <div class="col-md-4">
                  <x-form-field label="Tenggat Waktu (Due Date)" name="due_date" type="date" />
                </div>
                <div class="col-12">
                  <x-form-field label="Petunjuk / Deskripsi Tugas" name="description" type="textarea" placeholder="Instruksi detail mengenai tugas ini..." />
                </div>
              </div>
              <div class="text-end mt-3">
                <button type="submit" class="btn btn-primary">
                  <i class="bi bi-save me-1"></i> Simpan Tugas
                </button>
              </div>
            </form>
          </x-card>
        </div>
      @endif

      <x-card title="Daftar Tugas Orientasi &amp; Onboarding">
        <div class="list-group list-group-flush">
          @forelse ($checklist->tasks as $task)
            <div class="list-group-item px-0 py-3 border-bottom">
              <div class="d-flex justify-content-between align-items-start">
                <div class="me-3">
                  <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge bg-secondary-subtle text-secondary border small">{{ $task->category }}</span>
                    @if ($task->status === 'completed')
                      <span class="badge bg-success"><i class="bi bi-check2 me-1"></i>Selesai</span>
                    @elseif ($task->status === 'skipped')
                      <span class="badge bg-warning text-dark">Dilewati</span>
                    @else
                      <span class="badge bg-light text-dark border">Pending</span>
                    @endif
                  </div>
                  <h6 class="mb-1 fw-bold {{ $task->status === 'completed' ? 'text-decoration-line-through text-muted' : '' }}">
                    {{ $task->title }}
                  </h6>
                  @if ($task->description)
                    <p class="small text-muted mb-1">{{ $task->description }}</p>
                  @endif
                  <div class="small text-muted">
                    @if ($task->assignedUser)
                      <span class="me-2"><i class="bi bi-person me-1"></i>PIC: {{ $task->assignedUser->name }}</span>
                    @endif
                    @if ($task->due_date)
                      <span class="me-2"><i class="bi bi-calendar me-1"></i>Tenggat: {{ $task->due_date->format('d/m/Y') }}</span>
                    @endif
                    @if ($task->completed_at)
                      <span class="text-success"><i class="bi bi-check-circle me-1"></i>Selesai: {{ $task->completed_at->format('d/m/Y H:i') }}</span>
                    @endif
                  </div>
                </div>

                <!-- Aksi Status -->
                @if (auth()->user()->hasPermission('onboarding.manage'))
                  <div class="d-flex gap-1">
                    <form method="POST" action="{{ route('onboarding.tasks.status', $task) }}" class="d-inline">
                      @csrf
                      @method('PATCH')
                      @if ($task->status === 'completed')
                        <input type="hidden" name="status" value="pending" />
                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="Kembalikan ke Pending">
                          <i class="bi bi-arrow-counterclockwise"></i>
                        </button>
                      @else
                        <input type="hidden" name="status" value="completed" />
                        <button type="submit" class="btn btn-sm btn-success" title="Tandai Selesai">
                          <i class="bi bi-check-lg me-1"></i> Selesai
                        </button>
                      @endif
                    </form>
                  </div>
                @endif
              </div>
            </div>
          @empty
            <div class="text-center text-muted py-4">
              Belum ada tugas onboarding yang ditambahkan.
            </div>
          @endforelse
        </div>
      </x-card>
    </div>
  </div>
@endsection
