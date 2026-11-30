@extends('layouts.app')

@section('title', 'Disiplin & Surat Peringatan — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Disiplin &amp; Surat Peringatan" :items="[['label' => 'Kepatuhan &amp; Aset'], ['label' => 'Disiplin']]" />
@endsection

@section('content')
  <!-- Metrik Statistik -->
  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-primary text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Total Tindakan Disiplin</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_actions'] }}</div>
          </div>
          <i class="bi bi-file-earmark-ruled display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Akumulasi catatan pelanggaran tata tertib</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-danger text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Sanksi SP Aktif</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['active_sanctions'] }}</div>
          </div>
          <i class="bi bi-shield-exclamation display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Sedang menjalani masa sanksi pembinaan</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-warning text-dark p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-dark fw-semibold text-uppercase opacity-75">Pelanggaran Berat</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['severe_violations'] }}</div>
          </div>
          <i class="bi bi-exclamation-octagon-fill display-5 opacity-50"></i>
        </div>
        <small class="mt-2 text-dark opacity-75">Kategori SP3 / skorsing investigasi</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-success text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Selesai / Terbina</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['resolved_actions'] }}</div>
          </div>
          <i class="bi bi-patch-check-fill display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Masa sanksi habis / evaluasi perbaikan</small>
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

  <!-- Form Penerbitan Tindakan Disiplin & SP (Collapsible) -->
  @if (auth()->user()->hasPermission('discipline.manage'))
    <div class="collapse mb-4 {{ $errors->isNotEmpty() ? 'show' : '' }}" id="collapseDisciplineForm">
      <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white border-bottom py-3">
          <div class="d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-danger">
              <i class="bi bi-exclamation-triangle me-2"></i> Penerbitan Surat Peringatan &amp; Tindakan Disiplin Pegawai
            </h6>
            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDisciplineForm">
              <i class="bi bi-x-lg"></i> Tutup
            </button>
          </div>
        </div>
        <div class="card-body">
          <form action="{{ route('discipline.store') }}" method="POST">
            @csrf
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Pilih Pegawai <span class="text-danger">*</span></label>
                <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                  <option value="">-- Pilih Pegawai --</option>
                  @foreach ($employees as $emp)
                    <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>
                      {{ $emp->employee_number }} - {{ $emp->full_name }} ({{ $emp->department->name ?? '-' }} / {{ $emp->position->name ?? '-' }})
                    </option>
                  @endforeach
                </select>
                @error('employee_id')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-3">
                <label class="form-label fw-semibold">Jenis Tindakan / Sanksi <span class="text-danger">*</span></label>
                <select name="action_type" class="form-select @error('action_type') is-invalid @enderror" required>
                  <option value="verbal_warning" {{ old('action_type') === 'verbal_warning' ? 'selected' : '' }}>Teguran Lisan Resmi</option>
                  <option value="written_warning_1" {{ old('action_type', 'written_warning_1') === 'written_warning_1' ? 'selected' : '' }}>Surat Peringatan I (SP 1)</option>
                  <option value="written_warning_2" {{ old('action_type') === 'written_warning_2' ? 'selected' : '' }}>Surat Peringatan II (SP 2)</option>
                  <option value="written_warning_3" {{ old('action_type') === 'written_warning_3' ? 'selected' : '' }}>Surat Peringatan III (SP 3)</option>
                  <option value="suspension" {{ old('action_type') === 'suspension' ? 'selected' : '' }}>Skorsing Sementara</option>
                  <option value="demotion_penalty" {{ old('action_type') === 'demotion_penalty' ? 'selected' : '' }}>Sanksi Demosi Jabatan</option>
                </select>
                @error('action_type')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-3">
                <label class="form-label fw-semibold">Nomor Surat / SK <span class="text-danger">*</span></label>
                <input type="text" name="letter_number" class="form-control @error('letter_number') is-invalid @enderror" value="{{ old('letter_number') }}" placeholder="Contoh: SP1/HRD/2026/015" required>
                @error('letter_number')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-4">
                <label class="form-label fw-semibold">Kategori Pelanggaran <span class="text-danger">*</span></label>
                <select name="violation_category" class="form-select @error('violation_category') is-invalid @enderror" required>
                  <option value="attendance" {{ old('violation_category') === 'attendance' ? 'selected' : '' }}>Disiplin Waktu &amp; Presensi (Absensi / Keterlambatan)</option>
                  <option value="code_of_conduct" {{ old('violation_category') === 'code_of_conduct' ? 'selected' : '' }}>Kode Etik &amp; Sikap Perilaku</option>
                  <option value="performance" {{ old('violation_category') === 'performance' ? 'selected' : '' }}>Kelalaian Tanggung Jawab Kerja / SOP</option>
                  <option value="safety" {{ old('violation_category') === 'safety' ? 'selected' : '' }}>Pelanggaran Prosedur K3 / Keselamatan Pabrik</option>
                  <option value="financial" {{ old('violation_category') === 'financial' ? 'selected' : '' }}>Penyalahgunaan Fasilitas / Keuangan Perusahaan</option>
                </select>
                @error('violation_category')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-2">
                <label class="form-label fw-semibold">Tingkat Keparahan <span class="text-danger">*</span></label>
                <select name="severity_level" class="form-select @error('severity_level') is-invalid @enderror" required>
                  <option value="minor" {{ old('severity_level') === 'minor' ? 'selected' : '' }}>Ringan</option>
                  <option value="moderate" {{ old('severity_level', 'moderate') === 'moderate' ? 'selected' : '' }}>Sedang</option>
                  <option value="severe" {{ old('severity_level') === 'severe' ? 'selected' : '' }}>Berat</option>
                </select>
                @error('severity_level')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-2">
                <label class="form-label fw-semibold">Tanggal Kejadian <span class="text-danger">*</span></label>
                <input type="date" name="incident_date" class="form-control @error('incident_date') is-invalid @enderror" value="{{ old('incident_date', date('Y-m-d')) }}" required>
                @error('incident_date')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-2">
                <label class="form-label fw-semibold">Mulai Berlaku <span class="text-danger">*</span></label>
                <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', date('Y-m-d')) }}" required>
                @error('start_date')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-2">
                <label class="form-label fw-semibold">Berakhir Berlaku</label>
                <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror" value="{{ old('end_date', date('Y-m-d', strtotime('+6 months'))) }}">
                <small class="text-muted">Standar SP: 6 bulan.</small>
                @error('end_date')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-12">
                <label class="form-label fw-semibold">Kronologi &amp; Uraian Pelanggaran <span class="text-danger">*</span></label>
                <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror" placeholder="Jelaskan secara runtut tanggal, waktu, bukti, saksi, dan dampak kejadian pelanggaran..." required>{{ old('description') }}</textarea>
                @error('description')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Bentuk Sanksi / Tindak Lanjut Pembinaan</label>
                <input type="text" name="penalty_details" class="form-control" value="{{ old('penalty_details') }}" placeholder="Contoh: Masa sanksi 6 bulan, penundaan promosi semester ini, dan kewajiban bimbingan atasan...">
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Catatan Tambahan / Hasil Klarifikasi</label>
                <input type="text" name="follow_up_notes" class="form-control" value="{{ old('follow_up_notes') }}" placeholder="Contoh: Telah dilakukan Berita Acara Pemeriksaan (BAP) bersama atasan langsung...">
              </div>

              <div class="col-12 text-end">
                <button type="submit" class="btn btn-danger px-4">
                  <i class="bi bi-file-earmark-check me-1"></i> Terbitkan Sanksi Disiplin
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif

  <!-- Main Card: Daftar Catatan Disiplin Pegawai -->
  <x-card title="Riwayat Catatan Disiplin &amp; Surat Peringatan">
    <x-slot:actions>
      @if (auth()->user()->hasPermission('discipline.manage'))
        <button class="btn btn-sm btn-danger" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDisciplineForm" aria-expanded="false" aria-controls="collapseDisciplineForm">
          <i class="bi bi-plus-circle me-1"></i> Terbitkan Sanksi / SP
        </button>
      @endif
    </x-slot:actions>

    <!-- Filter Form -->
    <form action="{{ route('discipline.index') }}" method="GET" class="mb-4">
      <div class="row g-2">
        <div class="col-md-2">
          <label class="form-label small text-muted mb-1">Jenis Tindakan</label>
          <select name="action_type" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">-- Semua Sanksi --</option>
            <option value="verbal_warning" {{ request('action_type') === 'verbal_warning' ? 'selected' : '' }}>Teguran Lisan</option>
            <option value="written_warning_1" {{ request('action_type') === 'written_warning_1' ? 'selected' : '' }}>SP 1</option>
            <option value="written_warning_2" {{ request('action_type') === 'written_warning_2' ? 'selected' : '' }}>SP 2</option>
            <option value="written_warning_3" {{ request('action_type') === 'written_warning_3' ? 'selected' : '' }}>SP 3</option>
            <option value="suspension" {{ request('action_type') === 'suspension' ? 'selected' : '' }}>Skorsing</option>
            <option value="demotion_penalty" {{ request('action_type') === 'demotion_penalty' ? 'selected' : '' }}>Demosi</option>
          </select>
        </div>

        <div class="col-md-2">
          <label class="form-label small text-muted mb-1">Kategori Pelanggaran</label>
          <select name="violation_category" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">-- Semua Kategori --</option>
            <option value="attendance" {{ request('violation_category') === 'attendance' ? 'selected' : '' }}>Presensi &amp; Waktu</option>
            <option value="code_of_conduct" {{ request('violation_category') === 'code_of_conduct' ? 'selected' : '' }}>Kode Etik &amp; Sikap</option>
            <option value="performance" {{ request('violation_category') === 'performance' ? 'selected' : '' }}>Kelalaian Kerja / SOP</option>
            <option value="safety" {{ request('violation_category') === 'safety' ? 'selected' : '' }}>Keselamatan / K3</option>
            <option value="financial" {{ request('violation_category') === 'financial' ? 'selected' : '' }}>Keuangan / Fasilitas</option>
          </select>
        </div>

        <div class="col-md-2">
          <label class="form-label small text-muted mb-1">Tingkat Keparahan</label>
          <select name="severity_level" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">-- Semua Level --</option>
            <option value="minor" {{ request('severity_level') === 'minor' ? 'selected' : '' }}>Ringan</option>
            <option value="moderate" {{ request('severity_level') === 'moderate' ? 'selected' : '' }}>Sedang</option>
            <option value="severe" {{ request('severity_level') === 'severe' ? 'selected' : '' }}>Berat</option>
          </select>
        </div>

        <div class="col-md-2">
          <label class="form-label small text-muted mb-1">Status Sanksi</label>
          <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">-- Semua Status --</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Sanksi Aktif</option>
            <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Selesai / Terbina</option>
            <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Kedaluwarsa</option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label small text-muted mb-1">Cari Pegawai / No. SP</label>
          <div class="input-group input-group-sm">
            <input type="text" name="search" class="form-control" placeholder="Nama, NIP, Nomor SP..." value="{{ request('search') }}">
            <button class="btn btn-outline-secondary" type="submit">
              <i class="bi bi-search"></i>
            </button>
          </div>
        </div>

        <div class="col-md-1 d-flex align-items-end">
          <a href="{{ route('discipline.index') }}" class="btn btn-sm btn-outline-secondary w-100" title="Reset Filter">
            <i class="bi bi-arrow-counterclockwise"></i>
          </a>
        </div>
      </div>
    </form>

    <!-- Table Disciplinary Actions -->
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th class="text-center" style="width: 45px;">#</th>
            <th>Pegawai</th>
            <th>Surat Keputusan (SK)</th>
            <th class="text-center">Jenis Sanksi</th>
            <th>Kategori &amp; Keparahan</th>
            <th>Masa Berlaku Sanksi</th>
            <th class="text-center">Status</th>
            <th class="text-end" style="min-width: 140px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($actions as $index => $item)
            <tr>
              <td class="text-center text-muted small">
                {{ $actions->firstItem() + $index }}
              </td>

              <td>
                <div class="fw-bold">
                  <a href="{{ route('employees.show', $item->employee) }}" class="text-decoration-none text-dark">
                    {{ $item->employee->full_name }}
                  </a>
                </div>
                <div class="small text-muted">
                  <code>{{ $item->employee->employee_number }}</code>
                  &bull; {{ $item->employee->department->name ?? '-' }}
                </div>
              </td>

              <td>
                <div class="fw-semibold text-danger">{{ $item->letter_number }}</div>
                <div class="small text-muted"><i class="bi bi-calendar-event me-1"></i>Kejadian: {{ $item->incident_date->format('d/m/Y') }}</div>
              </td>

              <td class="text-center">
                <span class="badge {{ $item->action_type_badge }}">{{ $item->action_type_label }}</span>
              </td>

              <td>
                <div class="small fw-semibold text-capitalize">
                  {{ str_replace('_', ' ', $item->violation_category) }}
                </div>
                <span class="badge {{ $item->severity_badge }} mt-1">Level {{ $item->severity_label }}</span>
              </td>

              <td>
                <div class="small">
                  {{ $item->start_date->format('d/m/Y') }} &mdash;
                  {{ $item->end_date ? $item->end_date->format('d/m/Y') : 'Permanen' }}
                </div>
                @if ($item->end_date)
                  @if ($item->end_date->isPast())
                    <span class="small text-muted"><i class="bi bi-check2 me-1"></i>Masa sanksi usai</span>
                  @else
                    <span class="small text-danger fw-semibold"><i class="bi bi-clock me-1"></i>Sisa {{ (int) $item->end_date->diffInDays(now()) }} hari</span>
                  @endif
                @endif
              </td>

              <td class="text-center">
                <span class="badge {{ $item->status_badge }}">{{ $item->status_label }}</span>
              </td>

              <td class="text-end">
                <div class="btn-group btn-group-sm">
                  <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $item->id }}" title="Lihat Kronologi Lengkap">
                    <i class="bi bi-eye"></i>
                  </button>
                  @if (auth()->user()->hasPermission('discipline.manage'))
                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalStatus{{ $item->id }}" title="Update Status Pembinaan">
                      <i class="bi bi-pencil-square"></i> Status
                    </button>
                  @endif
                </div>

                <!-- Modal Detail Catatan Disiplin -->
                <div class="modal fade text-start" id="modalDetail{{ $item->id }}" tabindex="-1" aria-labelledby="modalDetailLabel{{ $item->id }}" aria-hidden="true">
                  <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="modalDetailLabel{{ $item->id }}">
                          <i class="bi bi-file-earmark-text text-danger me-1"></i> Rincian Catatan Disiplin: {{ $item->letter_number }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <div class="row g-3">
                          <div class="col-md-6">
                            <label class="text-muted small">Nama Pegawai</label>
                            <div class="fw-bold fs-6">{{ $item->employee->full_name }} ({{ $item->employee->employee_number }})</div>
                            <div class="small text-muted">{{ $item->employee->department->name ?? '-' }} &bull; {{ $item->employee->position->name ?? '-' }}</div>
                          </div>

                          <div class="col-md-6 text-md-end">
                            <label class="text-muted small">Status Sanksi</label>
                            <div>
                              <span class="badge {{ $item->action_type_badge }} me-1">{{ $item->action_type_label }}</span>
                              <span class="badge {{ $item->status_badge }}">{{ $item->status_label }}</span>
                            </div>
                          </div>

                          <div class="col-12"><hr class="my-1"></div>

                          <div class="col-md-4">
                            <label class="text-muted small">Tanggal Kejadian</label>
                            <div class="fw-semibold">{{ $item->incident_date->format('d F Y') }}</div>
                          </div>

                          <div class="col-md-4">
                            <label class="text-muted small">Masa Berlaku Sanksi</label>
                            <div class="fw-semibold">{{ $item->start_date->format('d/m/Y') }} s/d {{ $item->end_date ? $item->end_date->format('d/m/Y') : 'Permanen' }}</div>
                          </div>

                          <div class="col-md-4">
                            <label class="text-muted small">Kategori &amp; Keparahan</label>
                            <div class="fw-semibold text-capitalize">
                              {{ str_replace('_', ' ', $item->violation_category) }} ({{ $item->severity_label }})
                            </div>
                          </div>

                          <div class="col-12">
                            <label class="text-muted small">Kronologi &amp; Uraian Pelanggaran</label>
                            <div class="p-3 bg-light rounded border small">
                              {{ $item->description }}
                            </div>
                          </div>

                          @if ($item->penalty_details)
                            <div class="col-12">
                              <label class="text-muted small">Bentuk Sanksi &amp; Tugas Pembinaan</label>
                              <div class="p-2 bg-light rounded border small">
                                {{ $item->penalty_details }}
                              </div>
                            </div>
                          @endif

                          @if ($item->follow_up_notes)
                            <div class="col-12">
                              <label class="text-muted small">Catatan Tindak Lanjut / Evaluasi HR</label>
                              <div class="p-2 bg-light rounded border small text-muted">
                                {{ $item->follow_up_notes }}
                              </div>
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

                <!-- Modal Update Status Sanksi -->
                @if (auth()->user()->hasPermission('discipline.manage'))
                  <div class="modal fade text-start" id="modalStatus{{ $item->id }}" tabindex="-1" aria-labelledby="modalStatusLabel{{ $item->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                      <div class="modal-content">
                        <form action="{{ route('discipline.status', $item) }}" method="POST">
                          @csrf
                          @method('PATCH')
                          <div class="modal-header">
                            <h5 class="modal-title fw-bold" id="modalStatusLabel{{ $item->id }}">
                              <i class="bi bi-pencil-square me-1"></i> Update Status Sanksi Disiplin
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <div class="alert alert-light border small mb-3">
                              <strong>Pegawai:</strong> {{ $item->employee->full_name }}<br>
                              <strong>Sanksi:</strong> {{ $item->action_type_label }} &bull; No: {{ $item->letter_number }}
                            </div>

                            <div class="mb-3">
                              <label class="form-label fw-semibold small">Pilih Status Baru <span class="text-danger">*</span></label>
                              <select name="status" class="form-select" required>
                                <option value="active" {{ $item->status === 'active' ? 'selected' : '' }}>Sanksi Aktif (Sedang Berjalan)</option>
                                <option value="resolved" {{ $item->status === 'resolved' ? 'selected' : '' }}>Selesai / Terbina (Masa Pembinaan Berhasil)</option>
                                <option value="expired" {{ $item->status === 'expired' ? 'selected' : '' }}>Kedaluwarsa (Masa Berlaku Berakhir Normal)</option>
                                <option value="cancelled" {{ $item->status === 'cancelled' ? 'selected' : '' }}>Dibatalkan (Hasil Banding / Rehabilitasi)</option>
                              </select>
                            </div>

                            <div class="mb-3">
                              <label class="form-label fw-semibold small">Catatan Hasil Evaluasi Pembinaan</label>
                              <textarea name="follow_up_notes" rows="3" class="form-control" placeholder="Contoh: Pegawai menunjukkan perbaikan performa dan kepatuhan waktu kerja...">{{ old('follow_up_notes', $item->follow_up_notes) }}</textarea>
                            </div>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary btn-sm">Simpan Pembaruan</button>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center py-4 text-muted">
                <i class="bi bi-inbox display-6 d-block mb-2"></i>
                Tidak ada data tindakan disiplin atau surat peringatan yang sesuai dengan filter.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    @if ($actions->hasPages())
      <div class="mt-4">
        {{ $actions->links() }}
      </div>
    @endif
  </x-card>
@endsection
