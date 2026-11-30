@extends('layouts.app')

@section('title', 'Peserta & Riwayat Pelatihan — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Peserta &amp; Riwayat Pelatihan" :items="[['label' => 'Pelatihan (Training)'], ['label' => 'Peserta &amp; Riwayat']]" />
@endsection

@section('content')
  <!-- Metrik Statistik -->
  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-primary text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Total Peserta</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_participants'] }}</div>
          </div>
          <i class="bi bi-people display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Total partisipasi karyawan</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-success text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Peserta Lulus</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_passed'] }}</div>
          </div>
          <i class="bi bi-patch-check-fill display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Telah lulus &amp; bersertifikat</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-info text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Rata-rata Post-Test</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['avg_post_test'] }}</div>
          </div>
          <i class="bi bi-graph-up-arrow display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Skala pemahaman 0 - 100</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-warning text-dark p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-dark fw-semibold text-uppercase opacity-75">Kepuasan Pelatihan</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['avg_rating'] }} <span class="fs-6 opacity-75">/ 5.0</span></div>
          </div>
          <i class="bi bi-star-fill display-5 opacity-50"></i>
        </div>
        <small class="mt-2 text-dark opacity-75">Rata-rata feedback peserta</small>
      </div>
    </div>
  </div>

  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
      <i class="bi bi-exclamation-triangle-fill me-2"></i> <strong>Perhatian:</strong>
      <ul class="mb-0 mt-1">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <!-- Registrasi Peserta Form Collapsible (HR/Admin) -->
  @if (auth()->user()->hasPermission('training.manage'))
    <div class="collapse mb-4 {{ $errors->has('training_schedule_id') || $errors->has('employee_ids') ? 'show' : '' }}" id="collapseRegisterParticipant">
      <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white border-bottom py-3">
          <div class="d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-primary">
              <i class="bi bi-person-plus me-2"></i> Pendaftaran Peserta Pelatihan (Batch Enrolment)
            </h6>
            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRegisterParticipant">
              <i class="bi bi-x-lg"></i> Tutup
            </button>
          </div>
        </div>
        <div class="card-body">
          <form action="{{ route('training.participants.store') }}" method="POST">
            @csrf
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Jadwal / Batch Pelatihan <span class="text-danger">*</span></label>
                <select name="training_schedule_id" class="form-select @error('training_schedule_id') is-invalid @enderror" required>
                  <option value="">-- Pilih Batch Pelatihan --</option>
                  @foreach ($schedules as $sch)
                    <option value="{{ $sch->id }}" {{ old('training_schedule_id', request('schedule_id')) == $sch->id ? 'selected' : '' }} {{ $sch->is_full ? 'disabled' : '' }}>
                      [{{ $sch->batch_code }}] {{ $sch->course->title }} &mdash; {{ $sch->start_date->format('d M Y') }} (Sisa: {{ $sch->availableSeats() }} / {{ $sch->max_participants }} kursi) {{ $sch->is_full ? '(PENUH)' : '' }}
                    </option>
                  @endforeach
                </select>
                @error('training_schedule_id')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Tanggal Pendaftaran <span class="text-danger">*</span></label>
                <input type="date" name="registration_date" class="form-control @error('registration_date') is-invalid @enderror" value="{{ old('registration_date', date('Y-m-d')) }}" required>
                @error('registration_date')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-12">
                <label class="form-label fw-semibold">Pilih Pegawai (Dapat memilih lebih dari 1 peserta) <span class="text-danger">*</span></label>
                <select name="employee_ids[]" class="form-select @error('employee_ids') is-invalid @enderror" multiple size="7" required>
                  @foreach ($activeEmployees as $emp)
                    <option value="{{ $emp->id }}" {{ in_array($emp->id, old('employee_ids', [])) ? 'selected' : '' }}>
                      {{ $emp->employee_number }} - {{ $emp->full_name }} ({{ $emp->department->name ?? '-' }} / {{ $emp->position->name ?? '-' }})
                    </option>
                  @endforeach
                </select>
                <small class="text-muted d-block mt-1">Gunakan tombol <kbd>Ctrl</kbd> (Windows) atau <kbd>Cmd</kbd> (Mac) untuk memilih beberapa pegawai sekaligus.</small>
                @error('employee_ids')
                  <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-12">
                <label class="form-label fw-semibold">Catatan Pendaftaran / Penugasan (Opsional)</label>
                <input type="text" name="notes" class="form-control @error('notes') is-invalid @enderror" value="{{ old('notes') }}" placeholder="Contoh: Penugasan wajib untuk onboarding staff IT baru...">
                @error('notes')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-12 text-end">
                <button type="submit" class="btn btn-primary px-4">
                  <i class="bi bi-check2-circle me-1"></i> Daftarkan Peserta Terpilih
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif

  <!-- Main Card: Filter & Table Peserta & Riwayat -->
  <x-card title="Daftar Peserta &amp; Riwayat Partisipasi Pelatihan">
    <x-slot:actions>
      @if (auth()->user()->hasPermission('training.manage'))
        <button class="btn btn-sm btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRegisterParticipant" aria-expanded="false" aria-controls="collapseRegisterParticipant">
          <i class="bi bi-person-plus me-1"></i> Daftarkan Peserta
        </button>
      @endif
    </x-slot:actions>

    <!-- Filter Form -->
    <form action="{{ route('training.participants.index') }}" method="GET" class="mb-4">
      <div class="row g-2">
        <div class="col-md-3">
          <label class="form-label small text-muted mb-1">Batch / Jadwal</label>
          <select name="schedule_id" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">-- Semua Batch Jadwal --</option>
            @foreach ($schedules as $sch)
              <option value="{{ $sch->id }}" {{ request('schedule_id') == $sch->id ? 'selected' : '' }}>
                [{{ $sch->batch_code }}] {{ $sch->course->title }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label small text-muted mb-1">Departemen Pegawai</label>
          <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">-- Semua Departemen --</option>
            @foreach ($departments as $dept)
              <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                {{ $dept->name }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="col-md-2">
          <label class="form-label small text-muted mb-1">Status Partisipasi</label>
          <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">-- Semua Status --</option>
            <option value="registered" {{ request('status') === 'registered' ? 'selected' : '' }}>Terdaftar (Registered)</option>
            <option value="attended" {{ request('status') === 'attended' ? 'selected' : '' }}>Hadir (Attended)</option>
            <option value="passed" {{ request('status') === 'passed' ? 'selected' : '' }}>Lulus (Passed)</option>
            <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Tidak Lulus (Failed)</option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan (Cancelled)</option>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label small text-muted mb-1">Cari Pegawai / No. Sertifikat</label>
          <div class="input-group input-group-sm">
            <input type="text" name="search" class="form-control" placeholder="Nama, NIP, Sertifikat..." value="{{ request('search') }}">
            <button class="btn btn-outline-secondary" type="submit">
              <i class="bi bi-search"></i>
            </button>
          </div>
        </div>

        <div class="col-md-1 d-flex align-items-end">
          <a href="{{ route('training.participants.index') }}" class="btn btn-sm btn-outline-secondary w-100" title="Reset Filter">
            <i class="bi bi-arrow-counterclockwise"></i>
          </a>
        </div>
      </div>
    </form>

    <!-- Table Peserta -->
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th class="text-center" style="width: 45px;">#</th>
            <th>Pegawai / Peserta</th>
            <th>Jadwal &amp; Program Pelatihan</th>
            <th>Tanggal &amp; Hadir</th>
            <th class="text-center">Nilai Pre / Post</th>
            <th class="text-center">Status &amp; Sertifikat</th>
            <th class="text-center">Feedback</th>
            <th class="text-end" style="min-width: 140px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($participants as $index => $participant)
            <tr>
              <td class="text-center text-muted small">
                {{ $participants->firstItem() + $index }}
              </td>

              <td>
                <div class="fw-bold">{{ $participant->employee->full_name }}</div>
                <div class="small text-muted">
                  <code>{{ $participant->employee->employee_number }}</code>
                  &bull; {{ $participant->employee->department->name ?? '-' }}
                </div>
                <div class="small text-muted">{{ $participant->employee->position->name ?? '-' }}</div>
              </td>

              <td>
                <div class="fw-semibold text-primary">
                  <span class="badge bg-secondary-subtle text-dark border me-1">{{ $participant->schedule->batch_code }}</span>
                  {{ $participant->schedule->course->title }}
                </div>
                <div class="small text-muted mt-1">
                  <i class="bi bi-geo-alt me-1"></i>{{ $participant->schedule->location }}
                  &bull; Trainer: {{ $participant->schedule->trainer_name }}
                </div>
              </td>

              <td>
                <div class="small">
                  <i class="bi bi-calendar3 me-1 text-muted"></i>{{ $participant->schedule->start_date->format('d/m/Y') }} - {{ $participant->schedule->end_date->format('d/m/Y') }}
                </div>
                <div class="small text-muted">Daftar: {{ $participant->registration_date->format('d/m/Y') }}</div>
                <div class="mt-1">
                  @if ($participant->attendance_percentage !== null)
                    <div class="progress" style="height: 6px; width: 100px;">
                      <div class="progress-bar {{ $participant->attendance_percentage >= 80 ? 'bg-success' : ($participant->attendance_percentage >= 60 ? 'bg-warning' : 'bg-danger') }}"
                           role="progressbar"
                           style="width: {{ $participant->attendance_percentage }}%"></div>
                    </div>
                    <span class="small fw-semibold">{{ $participant->attendance_percentage }}% Hadir</span>
                  @else
                    <span class="text-muted small">&mdash;</span>
                  @endif
                </div>
              </td>

              <td class="text-center">
                @if ($participant->pre_test_score !== null || $participant->post_test_score !== null)
                  <div class="small">
                    <span class="text-muted">Pre:</span> <strong>{{ $participant->pre_test_score ?? '-' }}</strong>
                    <span class="mx-1">&rarr;</span>
                    <span class="text-muted">Post:</span> <strong class="text-primary">{{ $participant->post_test_score ?? '-' }}</strong>
                  </div>
                  @if ($participant->pre_test_score !== null && $participant->post_test_score !== null)
                    @php $diff = $participant->post_test_score - $participant->pre_test_score; @endphp
                    <div class="small {{ $diff >= 0 ? 'text-success' : 'text-danger' }}">
                      {{ $diff >= 0 ? '+' . $diff : $diff }} poin
                    </div>
                  @endif
                @else
                  <span class="text-muted small">&mdash;</span>
                @endif
              </td>

              <td class="text-center">
                <span class="badge {{ $participant->status_badge }}">{{ $participant->status_label }}</span>
                @if ($participant->certificate_number)
                  <div class="small mt-1 text-success fw-semibold">
                    <i class="bi bi-award me-1"></i>{{ $participant->certificate_number }}
                  </div>
                @endif
              </td>

              <td class="text-center">
                @if ($participant->feedback_rating)
                  <div class="text-warning small">
                    @for ($i = 1; $i <= 5; $i++)
                      <i class="bi {{ $i <= $participant->feedback_rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                    @endfor
                  </div>
                  <div class="small text-muted">{{ $participant->feedback_rating }}/5</div>
                  @if ($participant->feedback_notes)
                    <small class="text-muted d-block text-truncate" style="max-width: 140px;" title="{{ $participant->feedback_notes }}">
                      "{{ $participant->feedback_notes }}"
                    </small>
                  @endif
                @else
                  <span class="text-muted small">&mdash;</span>
                @endif
              </td>

              <td class="text-end">
                <div class="btn-group btn-group-sm">
                  @if (auth()->user()->hasPermission('training.manage'))
                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalResult{{ $participant->id }}" title="Input Nilai &amp; Kelulusan">
                      <i class="bi bi-pencil-square me-1"></i> Nilai
                    </button>
                  @endif
                  <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalFeedback{{ $participant->id }}" title="Evaluasi Kepuasan">
                    <i class="bi bi-star me-1"></i> Feedback
                  </button>
                </div>

                <!-- Modal Input Nilai & Kelulusan (HR / Manage) -->
                @if (auth()->user()->hasPermission('training.manage'))
                  <div class="modal fade text-start" id="modalResult{{ $participant->id }}" tabindex="-1" aria-labelledby="modalResultLabel{{ $participant->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <form action="{{ route('training.participants.result', $participant->id) }}" method="POST">
                          @csrf
                          @method('PUT')
                          <div class="modal-header">
                            <h5 class="modal-title fw-bold" id="modalResultLabel{{ $participant->id }}">
                              <i class="bi bi-award me-1"></i> Hasil Pelatihan: {{ $participant->employee->full_name }}
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <div class="alert alert-light border small mb-3">
                              <strong>Program:</strong> {{ $participant->schedule->course->title }}<br>
                              <strong>Batch:</strong> {{ $participant->schedule->batch_code }} &bull; Tanggal: {{ $participant->schedule->start_date->format('d/m/Y') }}
                            </div>

                            <div class="row g-3">
                              <div class="col-md-6">
                                <label class="form-label fw-semibold small">Kehadiran (%)</label>
                                <input type="number" step="0.01" min="0" max="100" name="attendance_percentage" class="form-control" value="{{ old('attendance_percentage', $participant->attendance_percentage) }}" placeholder="Contoh: 100">
                              </div>

                              <div class="col-md-6">
                                <label class="form-label fw-semibold small">Status Kelulusan <span class="text-danger">*</span></label>
                                <select name="status" class="form-select" required>
                                  <option value="registered" {{ old('status', $participant->status) === 'registered' ? 'selected' : '' }}>Terdaftar</option>
                                  <option value="attended" {{ old('status', $participant->status) === 'attended' ? 'selected' : '' }}>Hadir</option>
                                  <option value="passed" {{ old('status', $participant->status) === 'passed' ? 'selected' : '' }}>Lulus (Passed)</option>
                                  <option value="failed" {{ old('status', $participant->status) === 'failed' ? 'selected' : '' }}>Tidak Lulus (Failed)</option>
                                  <option value="cancelled" {{ old('status', $participant->status) === 'cancelled' ? 'selected' : '' }}>Dibatalkan (Cancelled)</option>
                                </select>
                              </div>

                              <div class="col-md-6">
                                <label class="form-label fw-semibold small">Nilai Pre-Test (0 - 100)</label>
                                <input type="number" step="0.01" min="0" max="100" name="pre_test_score" class="form-control" value="{{ old('pre_test_score', $participant->pre_test_score) }}" placeholder="Contoh: 65">
                              </div>

                              <div class="col-md-6">
                                <label class="form-label fw-semibold small">Nilai Post-Test (0 - 100)</label>
                                <input type="number" step="0.01" min="0" max="100" name="post_test_score" class="form-control" value="{{ old('post_test_score', $participant->post_test_score) }}" placeholder="Contoh: 88">
                              </div>

                              <div class="col-12">
                                <label class="form-label fw-semibold small">Nomor Sertifikat (Jika Lulus)</label>
                                <input type="text" name="certificate_number" class="form-control" value="{{ old('certificate_number', $participant->certificate_number) }}" placeholder="Contoh: CERT/TRN/2026/012">
                              </div>

                              <div class="col-12">
                                <label class="form-label fw-semibold small">Catatan Instruktur / Evaluator</label>
                                <textarea name="notes" rows="2" class="form-control" placeholder="Catatan keaktifan, pemahaman materi, dll...">{{ old('notes', $participant->notes) }}</textarea>
                              </div>
                            </div>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary btn-sm">Simpan Hasil Evaluasi</button>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>
                @endif

                <!-- Modal Beri Feedback Kepuasan -->
                <div class="modal fade text-start" id="modalFeedback{{ $participant->id }}" tabindex="-1" aria-labelledby="modalFeedbackLabel{{ $participant->id }}" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                      <form action="{{ route('training.participants.feedback', $participant->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                          <h5 class="modal-title fw-bold" id="modalFeedbackLabel{{ $participant->id }}">
                            <i class="bi bi-star me-1"></i> Evaluasi &amp; Kepuasan Pelatihan
                          </h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <div class="alert alert-light border small mb-3">
                            <strong>Peserta:</strong> {{ $participant->employee->full_name }}<br>
                            <strong>Pelatihan:</strong> {{ $participant->schedule->course->title }} &bull; Batch: {{ $participant->schedule->batch_code }}
                          </div>

                          <div class="mb-3">
                            <label class="form-label fw-semibold small">Rating Kepuasan Materi &amp; Trainer (1 - 5) <span class="text-danger">*</span></label>
                            <select name="feedback_rating" class="form-select" required>
                              <option value="5" {{ old('feedback_rating', $participant->feedback_rating) == 5 ? 'selected' : '' }}>⭐⭐⭐⭐⭐ (5 - Sangat Puas / Relevan)</option>
                              <option value="4" {{ old('feedback_rating', $participant->feedback_rating) == 4 ? 'selected' : '' }}>⭐⭐⭐⭐ (4 - Puas)</option>
                              <option value="3" {{ old('feedback_rating', $participant->feedback_rating) == 3 ? 'selected' : '' }}>⭐⭐⭐ (3 - Cukup)</option>
                              <option value="2" {{ old('feedback_rating', $participant->feedback_rating) == 2 ? 'selected' : '' }}>⭐⭐ (2 - Kurang Puas)</option>
                              <option value="1" {{ old('feedback_rating', $participant->feedback_rating) == 1 ? 'selected' : '' }}>⭐ (1 - Sangat Tidak Puas)</option>
                            </select>
                          </div>

                          <div class="mb-3">
                            <label class="form-label fw-semibold small">Ulasan &amp; Saran Pengembangan</label>
                            <textarea name="feedback_notes" rows="3" class="form-control" placeholder="Contoh: Materinya sangat aplikatif untuk pekerjaan sehari-hari...">{{ old('feedback_notes', $participant->feedback_notes) }}</textarea>
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                          <button type="submit" class="btn btn-primary btn-sm">Kirim Evaluasi</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center py-4 text-muted">
                <i class="bi bi-inbox display-6 d-block mb-2"></i>
                Belum ada data partisipasi atau riwayat pelatihan yang sesuai dengan filter.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    @if ($participants->hasPages())
      <div class="mt-4">
        {{ $participants->links() }}
      </div>
    @endif
  </x-card>
@endsection
