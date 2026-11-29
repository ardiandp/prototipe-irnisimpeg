@extends('layouts.app')

@section('title', 'Detail Offboarding & Exit Clearance — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Rincian Offboarding & Exit" :items="[
    ['label' => 'Offboarding', 'url' => route('offboarding.index')],
    ['label' => $checklist->employee?->full_name ?? 'Detail']
  ]" />
@endsection

@section('content')
  <div class="row">
    <!-- Kolom Kiri: Profil, Alasan Keluar & Form Final Exit Clearance -->
    <div class="col-lg-4 mb-4">
      <x-card title="Informasi Pegawai &amp; Keluar" variant="danger">
        <div class="text-center mb-3">
          <div class="rounded-circle bg-danger text-white d-inline-flex align-items-center justify-center fs-2" style="width: 64px; height: 64px; line-height: 64px;">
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
            <span class="text-muted">Alasan Berhenti:</span>
            <span class="badge bg-secondary">{{ \App\Models\OffboardingChecklist::REASONS[$checklist->reason] ?? $checklist->reason }}</span>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted">Notice Date:</span>
            <span class="fw-semibold">{{ $checklist->notice_date?->format('d M Y') ?? '-' }}</span>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted">Last Working Date:</span>
            <span class="fw-semibold text-danger">{{ $checklist->last_working_date->format('d M Y') }}</span>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0">
            <span class="text-muted">Status Clearance:</span>
            <span class="badge {{ $checklist->status === 'completed' ? 'bg-success' : 'bg-warning text-dark' }}">
              {{ $checklist->status === 'completed' ? 'Selesai' : 'In Progress' }}
            </span>
          </li>
        </ul>

        @php
          $progress = $checklist->progressPercentage();
          $totalTasks = $checklist->tasks->count();
          $doneTasks = $checklist->tasks->whereIn('status', ['completed', 'waived'])->count();
        @endphp
        <div class="p-3 bg-light rounded border mb-3">
          <div class="d-flex justify-content-between small fw-semibold mb-1">
            <span>Penyelesaian Clearance:</span>
            <span class="{{ $progress === 100 ? 'text-success' : 'text-danger' }}">{{ $progress }}%</span>
          </div>
          <div class="progress mb-2" style="height: 8px;">
            <div class="progress-bar {{ $progress === 100 ? 'bg-success' : 'bg-danger' }}" style="width: {{ $progress }}%"></div>
          </div>
          <div class="small text-muted text-center">{{ $doneTasks }} dari {{ $totalTasks }} item clearance selesai</div>
        </div>

        @if ($checklist->status === 'completed')
          <div class="alert alert-success border small mb-0">
            <div class="fw-bold mb-1"><i class="bi bi-check-circle-fill me-1"></i> Exit Clearance Telah Selesai</div>
            <div>Tanggal Selesai: {{ $checklist->completed_date?->format('d M Y') }}</div>
            @if ($checklist->overall_experience_rating)
              <div>Rating Pengalaman: {{ $checklist->overall_experience_rating }}/5 ★</div>
            @endif
            @if ($checklist->exit_reason_detail)
              <div class="mt-1"><strong>Feedback:</strong> {{ $checklist->exit_reason_detail }}</div>
            @endif
            @if ($checklist->handover_notes)
              <div class="mt-1"><strong>Handover:</strong> {{ $checklist->handover_notes }}</div>
            @endif
            <div class="mt-1">
              Rehire Status:
              <span class="badge {{ $checklist->eligible_for_rehire ? 'bg-success' : 'bg-danger' }}">
                {{ $checklist->eligible_for_rehire ? 'Dapat Direkrut Kembali' : 'Tidak Direkomendasikan Rehire' }}
              </span>
            </div>
          </div>
        @elseif (auth()->user()->hasPermission('onboarding.manage'))
          <!-- Form Final Exit Interview & Signoff -->
          <div class="card border border-warning shadow-sm mt-3">
            <div class="card-header bg-warning-subtle text-dark fw-bold small">
              <i class="bi bi-pencil-square me-1"></i> Form Exit Interview &amp; Final Clearance
            </div>
            <div class="card-body p-3">
              <form method="POST" action="{{ route('offboarding.complete-exit', $checklist) }}">
                @csrf
                @method('PATCH')
                <div class="mb-2">
                  <label class="form-label small fw-semibold mb-1">Catatan Exit Interview / Alasan Detail</label>
                  <textarea name="exit_reason_detail" class="form-control form-control-sm" rows="2" placeholder="Catatan masukan pegawai, alasan utama berhenti...">{{ $checklist->exit_reason_detail }}</textarea>
                </div>
                <div class="mb-2">
                  <label class="form-label small fw-semibold mb-1">Catatan Serah Terima (Handover)</label>
                  <textarea name="handover_notes" class="form-control form-control-sm" rows="2" placeholder="Daftar berkas atau link repositori yang diserahterimakan...">{{ $checklist->handover_notes }}</textarea>
                </div>
                <div class="mb-2">
                  <label class="form-label small fw-semibold mb-1">Rating Kepuasan Kerja Pegawai (1-5)</label>
                  <select name="overall_experience_rating" class="form-select form-select-sm">
                    <option value="">-- Pilih Rating --</option>
                    @for ($i = 5; $i >= 1; $i--)
                      <option value="{{ $i }}" @selected($checklist->overall_experience_rating === $i)>{{ $i }} ★</option>
                    @endfor
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label small fw-semibold mb-1">Kelayakan Rehire (Dapat Direkrut Lagi)</label>
                  <select name="eligible_for_rehire" class="form-select form-select-sm" required>
                    <option value="1" @selected($checklist->eligible_for_rehire)>Ya (Eligible for Rehire)</option>
                    <option value="0" @selected(! $checklist->eligible_for_rehire)>Tidak (Blacklisted / Not Eligible)</option>
                  </select>
                </div>
                <div class="form-check mb-3">
                  <input class="form-check-input" type="checkbox" name="deactivate_employee" value="1" id="deactivateCheck" checked>
                  <label class="form-check-label small" for="deactivateCheck">
                    Nonaktifkan pegawai secara otomatis di master data (histori tetap terjaga)
                  </label>
                </div>
                <button type="submit" class="btn btn-sm btn-danger w-100">
                  <i class="bi bi-check2-circle me-1"></i> Tuntaskan &amp; Kunci Exit Clearance
                </button>
              </form>
            </div>
          </div>
        @endif
      </x-card>
    </div>

    <!-- Kolom Kanan: Checklist Serah Terima Asset & Clearance -->
    <div class="col-lg-8">
      @if ($checklist->status !== 'completed' && auth()->user()->hasPermission('onboarding.manage'))
        <div class="collapse mb-4" id="collapseAddOffboardingTask">
          <x-card title="Tambah Item Serah Terima / Clearance Baru" variant="primary">
            <form method="POST" action="{{ route('offboarding.tasks.store', $checklist) }}">
              @csrf
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Kategori Clearance <span class="text-danger">*</span></label>
                  <select name="category" class="form-select" required>
                    @foreach (\App\Models\OffboardingTask::CATEGORIES as $cat)
                      <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Pemeriksa / PIC</label>
                  <select name="assigned_user_id" class="form-select">
                    <option value="">-- Pilih PIC --</option>
                    @foreach ($users as $u)
                      <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-8">
                  <x-form-field label="Nama Item / Tugas" name="title" required placeholder="misal: Pengembalian kunci filing cabinet..." />
                </div>
                <div class="col-md-4">
                  <x-form-field label="Tenggat Waktu" name="due_date" type="date" :value="$checklist->last_working_date->toDateString()" />
                </div>
                <div class="col-12">
                  <x-form-field label="Keterangan / Kondisi Barang" name="description" type="textarea" placeholder="Kelengkapan, kondisi fisik, nomor seri, dll..." />
                </div>
              </div>
              <div class="text-end mt-3">
                <button type="submit" class="btn btn-primary">
                  <i class="bi bi-save me-1"></i> Simpan Item Clearance
                </button>
              </div>
            </form>
          </x-card>
        </div>
      @endif

      <x-card title="Checklist Asset Return &amp; IT / Payroll Clearance">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <span class="text-muted small">Daftar kewajiban serah terima barang dan pencabutan hak akses sebelum hari terakhir kerja.</span>
          @if ($checklist->status !== 'completed' && auth()->user()->hasPermission('onboarding.manage'))
            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#collapseAddOffboardingTask">
              <i class="bi bi-plus-lg me-1"></i> Tambah Item
            </button>
          @endif
        </div>

        <div class="list-group list-group-flush">
          @forelse ($checklist->tasks as $task)
            <div class="list-group-item px-0 py-3 border-bottom">
              <div class="d-flex justify-content-between align-items-start">
                <div class="me-3">
                  <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge bg-secondary-subtle text-secondary border small">{{ $task->category }}</span>
                    @if ($task->status === 'completed')
                      <span class="badge bg-success"><i class="bi bi-check2 me-1"></i>Selesai / Dikembalikan</span>
                    @elseif ($task->status === 'waived')
                      <span class="badge bg-secondary">Dilewati / Waived</span>
                    @else
                      <span class="badge bg-danger-subtle text-danger border">Menunggu Pengembalian</span>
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
                      <span class="text-success"><i class="bi bi-check-circle me-1"></i>Diverifikasi: {{ $task->completed_at->format('d/m/Y H:i') }}</span>
                    @endif
                  </div>
                </div>

                <!-- Aksi Status -->
                @if ($checklist->status !== 'completed' && auth()->user()->hasPermission('onboarding.manage'))
                  <div class="d-flex gap-1">
                    <form method="POST" action="{{ route('offboarding.tasks.status', $task) }}" class="d-inline">
                      @csrf
                      @method('PATCH')
                      @if ($task->status === 'completed')
                        <input type="hidden" name="status" value="pending" />
                        <button type="submit" class="btn btn-sm btn-outline-secondary" title="Kembalikan ke Pending">
                          <i class="bi bi-arrow-counterclockwise"></i>
                        </button>
                      @else
                        <input type="hidden" name="status" value="completed" />
                        <button type="submit" class="btn btn-sm btn-success" title="Tandai Selesai / Dikembalikan">
                          <i class="bi bi-check-lg me-1"></i> Clear
                        </button>
                      @endif
                    </form>
                  </div>
                @endif
              </div>
            </div>
          @empty
            <div class="text-center text-muted py-4">
              Belum ada item clearance yang didaftarkan.
            </div>
          @endforelse
        </div>
      </x-card>
    </div>
  </div>
@endsection
