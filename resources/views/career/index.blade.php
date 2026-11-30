@extends('layouts.app')

@section('title', 'Mutasi & Karier Pegawai — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Mutasi &amp; Karier Pegawai" :items="[['label' => 'Pengembangan &amp; Karier'], ['label' => 'Mutasi &amp; Karier']]" />
@endsection

@section('content')
  <!-- Metrik Statistik -->
  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-primary text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Total Transisi Karier</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_transitions'] }}</div>
          </div>
          <i class="bi bi-arrow-left-right display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Akumulasi pergerakan organisasi</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-success text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Promosi Jabatan</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_promotions'] }}</div>
          </div>
          <i class="bi bi-graph-up-arrow display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Kenaikan level &amp; tanggung jawab</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-info text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Mutasi Horizontal</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_mutations'] }}</div>
          </div>
          <i class="bi bi-building-up display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Rotasi cabang atau departemen</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-warning text-dark p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-dark fw-semibold text-uppercase opacity-75">Demosi / Penyesuaian</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_demotions'] }}</div>
          </div>
          <i class="bi bi-arrow-down-right display-5 opacity-50"></i>
        </div>
        <small class="mt-2 text-dark opacity-75">Penyesuaian tingkatan kerja</small>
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

  <!-- Form Transisi Karier (Collapsible) -->
  @if (auth()->user()->hasPermission('career.manage'))
    <div class="collapse mb-4 {{ $errors->isNotEmpty() ? 'show' : '' }}" id="collapseCareerForm">
      <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white border-bottom py-3">
          <div class="d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-primary">
              <i class="bi bi-file-earmark-diff me-2"></i> Surat Keputusan Mutasi, Promosi, atau Demosi Pegawai
            </h6>
            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCareerForm">
              <i class="bi bi-x-lg"></i> Tutup
            </button>
          </div>
        </div>
        <div class="card-body">
          <form action="{{ route('career.store') }}" method="POST">
            @csrf
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Pilih Pegawai <span class="text-danger">*</span></label>
                <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required id="selectEmployee">
                  <option value="">-- Pilih Pegawai --</option>
                  @foreach ($employees as $emp)
                    <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}
                            data-branch="{{ $emp->branch->name ?? '-' }}"
                            data-department="{{ $emp->department->name ?? '-' }}"
                            data-position="{{ $emp->position->name ?? '-' }}"
                            data-grade="{{ $emp->jobGrade->name ?? '-' }}"
                            data-manager="{{ $emp->manager->full_name ?? '-' }}">
                      {{ $emp->employee_number }} - {{ $emp->full_name }} ({{ $emp->position->name ?? '-' }})
                    </option>
                  @endforeach
                </select>
                @error('employee_id')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-3">
                <label class="form-label fw-semibold">Jenis Pergerakan <span class="text-danger">*</span></label>
                <select name="transition_type" class="form-select @error('transition_type') is-invalid @enderror" required>
                  <option value="promotion" {{ old('transition_type') === 'promotion' ? 'selected' : '' }}>Promosi Jabatan (Promotion)</option>
                  <option value="mutation" {{ old('transition_type', 'mutation') === 'mutation' ? 'selected' : '' }}>Mutasi Unit / Cabang (Mutation)</option>
                  <option value="demotion" {{ old('transition_type') === 'demotion' ? 'selected' : '' }}>Demosi (Demotion)</option>
                </select>
                @error('transition_type')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal Efektif <span class="text-danger">*</span></label>
                <input type="date" name="effective_date" class="form-control @error('effective_date') is-invalid @enderror" value="{{ old('effective_date', date('Y-m-d')) }}" required>
                @error('effective_date')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Nomor Surat Keputusan (SK) <span class="text-danger">*</span></label>
                <input type="text" name="letter_number" class="form-control @error('letter_number') is-invalid @enderror" value="{{ old('letter_number') }}" placeholder="Contoh: SK/DIR/MUT/2026/021" required>
                @error('letter_number')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <div class="alert alert-light border small mb-0 py-2" id="employeeCurrentInfo">
                  <div class="fw-semibold text-muted mb-1"><i class="bi bi-info-circle me-1"></i> Posisi &amp; Unit Kerja Saat Ini:</div>
                  <span id="currentDetailsText" class="text-dark">Silakan pilih pegawai terlebih dahulu untuk melihat struktur saat ini.</span>
                </div>
              </div>

              <!-- Form Tujuan / Struktur Baru -->
              <div class="col-12"><hr class="my-2"></div>
              <div class="col-12">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-arrow-right-circle me-1 text-primary"></i> Penugasan / Struktur Organisasi Baru</h6>
                <small class="text-muted">Biarkan kosong bila tidak ada perubahan pada kolom terkait.</small>
              </div>

              <div class="col-md-4">
                <label class="form-label fw-semibold small">Cabang Baru</label>
                <select name="new_branch_id" class="form-select form-select-sm">
                  <option value="">-- Tetap / Tidak Berubah --</option>
                  @foreach ($branches as $b)
                    <option value="{{ $b->id }}" {{ old('new_branch_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                  @endforeach
                </select>
              </div>

              <div class="col-md-4">
                <label class="form-label fw-semibold small">Departemen Baru</label>
                <select name="new_department_id" class="form-select form-select-sm">
                  <option value="">-- Tetap / Tidak Berubah --</option>
                  @foreach ($departments as $d)
                    <option value="{{ $d->id }}" {{ old('new_department_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                  @endforeach
                </select>
              </div>

              <div class="col-md-4">
                <label class="form-label fw-semibold small">Jabatan Baru</label>
                <select name="new_position_id" class="form-select form-select-sm">
                  <option value="">-- Tetap / Tidak Berubah --</option>
                  @foreach ($positions as $p)
                    <option value="{{ $p->id }}" {{ old('new_position_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                  @endforeach
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold small">Job Grade Baru</label>
                <select name="new_job_grade_id" class="form-select form-select-sm">
                  <option value="">-- Tetap / Tidak Berubah --</option>
                  @foreach ($jobGrades as $g)
                    <option value="{{ $g->id }}" {{ old('new_job_grade_id') == $g->id ? 'selected' : '' }}>{{ $g->code }} - {{ $g->name }} (Level {{ $g->level }})</option>
                  @endforeach
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold small">Atasan Langsung Baru</label>
                <select name="new_manager_id" class="form-select form-select-sm">
                  <option value="">-- Tetap / Tidak Berubah --</option>
                  @foreach ($employees as $mgr)
                    <option value="{{ $mgr->id }}" {{ old('new_manager_id') == $mgr->id ? 'selected' : '' }}>{{ $mgr->employee_number }} - {{ $mgr->full_name }} ({{ $mgr->position->name ?? '-' }})</option>
                  @endforeach
                </select>
              </div>

              <div class="col-md-12">
                <label class="form-label fw-semibold">Alasan / Pertimbangan Pergerakan <span class="text-danger">*</span></label>
                <textarea name="reason" rows="2" class="form-control @error('reason') is-invalid @enderror" placeholder="Contoh: Kebutuhan penguatan tim cabang Surabaya &amp; apresiasi capaian kinerja tahun 2026..." required>{{ old('reason') }}</textarea>
                @error('reason')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-12">
                <label class="form-label fw-semibold">Catatan Tambahan (Opsional)</label>
                <input type="text" name="notes" class="form-control" value="{{ old('notes') }}" placeholder="Contoh: Berlaku masa penyesuaian 3 bulan...">
              </div>

              <div class="col-12 text-end">
                <button type="submit" class="btn btn-primary px-4">
                  <i class="bi bi-check2-circle me-1"></i> Simpan &amp; Terapkan Keputusan Karier
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif

  <!-- Main Card: Daftar Riwayat Transisi Karier -->
  <x-card title="Riwayat Mutasi, Promosi &amp; Demosi Pegawai">
    <x-slot:actions>
      @if (auth()->user()->hasPermission('career.manage'))
        <button class="btn btn-sm btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCareerForm" aria-expanded="false" aria-controls="collapseCareerForm">
          <i class="bi bi-plus-circle me-1"></i> Buat Keputusan Karier
        </button>
      @endif
    </x-slot:actions>

    <!-- Filter Form -->
    <form action="{{ route('career.index') }}" method="GET" class="mb-4">
      <div class="row g-2">
        <div class="col-md-3">
          <label class="form-label small text-muted mb-1">Jenis Pergerakan</label>
          <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">-- Semua Jenis --</option>
            <option value="promotion" {{ request('type') === 'promotion' ? 'selected' : '' }}>Promosi Jabatan</option>
            <option value="mutation" {{ request('type') === 'mutation' ? 'selected' : '' }}>Mutasi Unit / Cabang</option>
            <option value="demotion" {{ request('type') === 'demotion' ? 'selected' : '' }}>Demosi</option>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label small text-muted mb-1">Departemen Terkait</label>
          <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">-- Semua Departemen --</option>
            @foreach ($departments as $dept)
              <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="col-md-2">
          <label class="form-label small text-muted mb-1">Status Keputusan</label>
          <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">-- Semua Status --</option>
            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui / Efektif</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Keputusan</option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label small text-muted mb-1">Cari Pegawai / Nomor SK</label>
          <div class="input-group input-group-sm">
            <input type="text" name="search" class="form-control" placeholder="Nama, NIP, Nomor SK..." value="{{ request('search') }}">
            <button class="btn btn-outline-secondary" type="submit">
              <i class="bi bi-search"></i>
            </button>
          </div>
        </div>

        <div class="col-md-1 d-flex align-items-end">
          <a href="{{ route('career.index') }}" class="btn btn-sm btn-outline-secondary w-100" title="Reset Filter">
            <i class="bi bi-arrow-counterclockwise"></i>
          </a>
        </div>
      </div>
    </form>

    <!-- Table Career Transitions -->
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th class="text-center" style="width: 45px;">#</th>
            <th>Pegawai</th>
            <th>Surat Keputusan (SK)</th>
            <th class="text-center">Jenis</th>
            <th>Struktur Asal (Lama)</th>
            <th>Struktur Tujuan (Baru)</th>
            <th>Alasan / Efektif</th>
            <th class="text-center">Status</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($transitions as $index => $t)
            <tr>
              <td class="text-center text-muted small">
                {{ $transitions->firstItem() + $index }}
              </td>

              <td>
                <div class="fw-bold">{{ $t->employee->full_name }}</div>
                <div class="small text-muted"><code>{{ $t->employee->employee_number }}</code></div>
              </td>

              <td>
                <div class="fw-semibold text-primary">{{ $t->letter_number }}</div>
                <div class="small text-muted"><i class="bi bi-calendar-event me-1"></i>Efektif: {{ $t->effective_date->format('d/m/Y') }}</div>
              </td>

              <td class="text-center">
                <span class="badge {{ $t->type_badge }}">{{ $t->type_label }}</span>
              </td>

              <td>
                <div class="small">
                  <strong>{{ $t->oldPosition->name ?? '-' }}</strong>
                </div>
                <div class="small text-muted">
                  {{ $t->oldDepartment->name ?? '-' }} &bull; {{ $t->oldBranch->name ?? '-' }}
                </div>
                @if ($t->oldJobGrade)
                  <div class="small text-muted">Grade: {{ $t->oldJobGrade->code }}</div>
                @endif
              </td>

              <td>
                <div class="small text-primary fw-semibold">
                  <strong>{{ $t->newPosition->name ?? '-' }}</strong>
                </div>
                <div class="small text-muted">
                  {{ $t->newDepartment->name ?? '-' }} &bull; {{ $t->newBranch->name ?? '-' }}
                </div>
                @if ($t->newJobGrade)
                  <div class="small text-muted">Grade: {{ $t->newJobGrade->code }}</div>
                @endif
              </td>

              <td>
                <div class="small text-truncate" style="max-width: 200px;" title="{{ $t->reason }}">
                  {{ $t->reason }}
                </div>
                @if ($t->notes)
                  <div class="small text-muted text-truncate" style="max-width: 200px;" title="{{ $t->notes }}">
                    <em>"{{ $t->notes }}"</em>
                  </div>
                @endif
              </td>

              <td class="text-center">
                <span class="badge {{ $t->status_badge }}">{{ $t->status_label }}</span>
              </td>

              <td class="text-end">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $t->id }}" title="Lihat Rincian Keputusan">
                  <i class="bi bi-eye"></i>
                </button>

                <!-- Modal Detail Transisi Karier -->
                <div class="modal fade text-start" id="modalDetail{{ $t->id }}" tabindex="-1" aria-labelledby="modalDetailLabel{{ $t->id }}" aria-hidden="true">
                  <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="modalDetailLabel{{ $t->id }}">
                          <i class="bi bi-file-earmark-text me-1"></i> Rincian Perjalanan Karier &amp; SK
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <div class="row g-3">
                          <div class="col-md-6">
                            <label class="text-muted small">Nama Pegawai</label>
                            <div class="fw-bold fs-6">{{ $t->employee->full_name }} ({{ $t->employee->employee_number }})</div>
                          </div>
                          <div class="col-md-6">
                            <label class="text-muted small">Jenis Transisi &amp; Status</label>
                            <div>
                              <span class="badge {{ $t->type_badge }} me-1">{{ $t->type_label }}</span>
                              <span class="badge {{ $t->status_badge }}">{{ $t->status_label }}</span>
                            </div>
                          </div>
                          <div class="col-md-6">
                            <label class="text-muted small">Nomor Surat Keputusan</label>
                            <div class="fw-semibold text-primary">{{ $t->letter_number }}</div>
                          </div>
                          <div class="col-md-6">
                            <label class="text-muted small">Tanggal Efektif Berlaku</label>
                            <div class="fw-semibold">{{ $t->effective_date->format('d F Y') }}</div>
                          </div>

                          <div class="col-12"><hr class="my-1"></div>

                          <!-- Perbandingan Struktur Asal vs Baru -->
                          <div class="col-md-6">
                            <div class="card bg-light border-0 p-3 h-100">
                              <h6 class="fw-bold text-muted mb-2"><i class="bi bi-box-arrow-left me-1"></i> Struktur Jabatan Lama</h6>
                              <ul class="list-unstyled small mb-0">
                                <li><strong>Cabang:</strong> {{ $t->oldBranch->name ?? '-' }}</li>
                                <li><strong>Departemen:</strong> {{ $t->oldDepartment->name ?? '-' }}</li>
                                <li><strong>Jabatan:</strong> {{ $t->oldPosition->name ?? '-' }}</li>
                                <li><strong>Job Grade:</strong> {{ $t->oldJobGrade ? $t->oldJobGrade->code . ' - ' . $t->oldJobGrade->name : '-' }}</li>
                                <li><strong>Atasan:</strong> {{ $t->oldManager ? $t->oldManager->full_name : '-' }}</li>
                              </ul>
                            </div>
                          </div>

                          <div class="col-md-6">
                            <div class="card bg-primary-subtle border-0 p-3 h-100">
                              <h6 class="fw-bold text-primary mb-2"><i class="bi bi-box-arrow-in-right me-1"></i> Struktur Jabatan Baru</h6>
                              <ul class="list-unstyled small mb-0">
                                <li><strong>Cabang:</strong> {{ $t->newBranch->name ?? '-' }}</li>
                                <li><strong>Departemen:</strong> {{ $t->newDepartment->name ?? '-' }}</li>
                                <li><strong>Jabatan:</strong> {{ $t->newPosition->name ?? '-' }}</li>
                                <li><strong>Job Grade:</strong> {{ $t->newJobGrade ? $t->newJobGrade->code . ' - ' . $t->newJobGrade->name : '-' }}</li>
                                <li><strong>Atasan:</strong> {{ $t->newManager ? $t->newManager->full_name : '-' }}</li>
                              </ul>
                            </div>
                          </div>

                          <div class="col-12">
                            <label class="text-muted small">Alasan &amp; Pertimbangan Direksi / HRD</label>
                            <div class="p-2 rounded bg-light border small">{{ $t->reason }}</div>
                          </div>

                          @if ($t->notes)
                            <div class="col-12">
                              <label class="text-muted small">Catatan Tambahan</label>
                              <div class="p-2 rounded bg-light border small">{{ $t->notes }}</div>
                            </div>
                          @endif
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                      </div>
                    </div>
                  </div>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="9" class="text-center py-4 text-muted">
                <i class="bi bi-inbox display-6 d-block mb-2"></i>
                Belum ada data pergerakan karier yang sesuai dengan filter.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    @if ($transitions->hasPages())
      <div class="mt-4">
        {{ $transitions->links() }}
      </div>
    @endif
  </x-card>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const selectEmp = document.getElementById('selectEmployee');
    const detailsText = document.getElementById('currentDetailsText');

    if (selectEmp && detailsText) {
      selectEmp.addEventListener('change', function () {
        const opt = selectEmp.options[selectEmp.selectedIndex];
        if (opt && opt.value) {
          const branch = opt.getAttribute('data-branch') || '-';
          const dept = opt.getAttribute('data-department') || '-';
          const pos = opt.getAttribute('data-position') || '-';
          const grade = opt.getAttribute('data-grade') || '-';
          const mgr = opt.getAttribute('data-manager') || '-';
          detailsText.innerHTML = `<strong>Cabang:</strong> ${branch} &bull; <strong>Dept:</strong> ${dept} &bull; <strong>Jabatan:</strong> ${pos} &bull; <strong>Grade:</strong> ${grade} &bull; <strong>Atasan:</strong> ${mgr}`;
        } else {
          detailsText.textContent = 'Silakan pilih pegawai terlebih dahulu untuk melihat struktur saat ini.';
        }
      });
    }
  });
</script>
@endpush
