@extends('layouts.app')

@section('title', 'Dokumen Pegawai — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Dokumen Pegawai" :items="[['label' => 'Kepatuhan &amp; Aset'], ['label' => 'Dokumen Pegawai']]" />
@endsection

@section('content')
  <!-- Metrik Statistik -->
  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-primary text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Total Dokumen</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_documents'] }}</div>
          </div>
          <i class="bi bi-folder2-open display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Arsip berkas pegawai tersimpan</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-success text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Terverifikasi</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_verified'] }}</div>
          </div>
          <i class="bi bi-patch-check-fill display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Berkas valid disetujui HR</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-warning text-dark p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-dark fw-semibold text-uppercase opacity-75">Kedaluwarsa Segera</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['expiring_soon'] }}</div>
          </div>
          <i class="bi bi-exclamation-circle-fill display-5 opacity-50"></i>
        </div>
        <small class="mt-2 text-dark opacity-75">Masa berlaku &le; 30 hari ke depan</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-info text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Kategori Dokumen</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['active_categories'] }}</div>
          </div>
          <i class="bi bi-tags display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Jenis berkas kepatuhan aktif</small>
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

  <!-- Form Upload Dokumen Pegawai (Collapsible) -->
  @if (auth()->user()->hasPermission('document.manage'))
    <div class="collapse mb-4 {{ $errors->has('document_file') || $errors->has('employee_id') ? 'show' : '' }}" id="collapseUploadDoc">
      <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white border-bottom py-3">
          <div class="d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-primary">
              <i class="bi bi-upload me-2"></i> Unggah Dokumen Pegawai Baru
            </h6>
            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseUploadDoc">
              <i class="bi bi-x-lg"></i> Tutup
            </button>
          </div>
        </div>
        <div class="card-body">
          <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold">Pilih Pegawai <span class="text-danger">*</span></label>
                <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                  <option value="">-- Pilih Pegawai --</option>
                  @foreach ($employees as $emp)
                    <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>
                      {{ $emp->employee_number }} - {{ $emp->full_name }} ({{ $emp->department->name ?? '-' }})
                    </option>
                  @endforeach
                </select>
                @error('employee_id')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Kategori Dokumen <span class="text-danger">*</span></label>
                <select name="document_category_id" class="form-select @error('document_category_id') is-invalid @enderror" required>
                  <option value="">-- Pilih Kategori --</option>
                  @foreach ($categories->where('is_active', true) as $cat)
                    <option value="{{ $cat->id }}" {{ old('document_category_id') == $cat->id ? 'selected' : '' }}>
                      [{{ $cat->code }}] {{ $cat->name }} {{ $cat->is_required ? '(Wajib)' : '' }}
                    </option>
                  @endforeach
                </select>
                @error('document_category_id')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Judul / Nama Dokumen <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="Contoh: KTP Asli - Budi Santoso" required>
                @error('title')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Nomor Dokumen (Opsional)</label>
                <input type="text" name="document_number" class="form-control @error('document_number') is-invalid @enderror" value="{{ old('document_number') }}" placeholder="Contoh: 3171012345670001">
                @error('document_number')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">File Berkas Dokumen <span class="text-danger">*</span></label>
                <input type="file" name="document_file" class="form-control @error('document_file') is-invalid @enderror" required>
                <small class="text-muted">Maksimal 10MB (PDF, JPG, PNG, DOC, DOCX). Berkas disimpan aman di penyimpanan privat.</small>
                @error('document_file')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal Terbit</label>
                <input type="date" name="issue_date" class="form-control @error('issue_date') is-invalid @enderror" value="{{ old('issue_date') }}">
                @error('issue_date')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-3">
                <label class="form-label fw-semibold">Tanggal Kedaluwarsa</label>
                <input type="date" name="expiry_date" class="form-control @error('expiry_date') is-invalid @enderror" value="{{ old('expiry_date') }}">
                <small class="text-muted">Kosongkan bila seumur hidup.</small>
                @error('expiry_date')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Status Awal</label>
                <select name="status" class="form-select">
                  <option value="verified" {{ old('status', 'verified') === 'verified' ? 'selected' : '' }}>Langsung Verifikasi (Verified)</option>
                  <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi (Pending)</option>
                </select>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Catatan Verifikasi (Opsional)</label>
                <input type="text" name="verification_notes" class="form-control" value="{{ old('verification_notes') }}" placeholder="Contoh: Telah dicocokkan dengan dokumen fisik asli...">
              </div>

              <div class="col-12 text-end">
                <button type="submit" class="btn btn-primary px-4">
                  <i class="bi bi-cloud-arrow-up me-1"></i> Simpan &amp; Unggah Berkas
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif

  <!-- Nav Tabs -->
  <ul class="nav nav-pills mb-3 gap-2" id="docTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active px-4 py-2 fw-semibold" id="docs-tab" data-bs-toggle="pill" data-bs-target="#tab-docs" type="button" role="tab" aria-selected="true">
        <i class="bi bi-file-earmark-text me-2"></i> Berkas Dokumen Pegawai ({{ $documents->total() }})
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link px-4 py-2 fw-semibold" id="categories-tab" data-bs-toggle="pill" data-bs-target="#tab-categories" type="button" role="tab" aria-selected="false">
        <i class="bi bi-tags me-2"></i> Master Kategori Dokumen ({{ $categories->count() }})
      </button>
    </li>
  </ul>

  <div class="tab-content" id="docTabContent">
    <!-- TAB 1: Berkas Dokumen Pegawai -->
    <div class="tab-pane fade show active" id="tab-docs" role="tabpanel" aria-labelledby="docs-tab">
      <x-card title="Daftar Berkas Dokumen Pegawai">
        <x-slot:actions>
          @if (auth()->user()->hasPermission('document.manage'))
            <button class="btn btn-sm btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#collapseUploadDoc" aria-expanded="false" aria-controls="collapseUploadDoc">
              <i class="bi bi-upload me-1"></i> Unggah Dokumen
            </button>
          @endif
        </x-slot:actions>

        <!-- Filter Form -->
        <form action="{{ route('documents.index') }}" method="GET" class="mb-4">
          <div class="row g-2">
            <div class="col-md-3">
              <label class="form-label small text-muted mb-1">Kategori Dokumen</label>
              <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Kategori --</option>
                @foreach ($categories as $cat)
                  <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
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
              <label class="form-label small text-muted mb-1">Status Verifikasi</label>
              <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Status --</option>
                <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                <option value="expiring_soon" {{ request('status') === 'expiring_soon' ? 'selected' : '' }}>Kedaluwarsa Segera (&le; 30 Hari)</option>
                <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Sudah Kedaluwarsa</option>
              </select>
            </div>

            <div class="col-md-3">
              <label class="form-label small text-muted mb-1">Cari Dokumen / Pegawai</label>
              <div class="input-group input-group-sm">
                <input type="text" name="search" class="form-control" placeholder="Nama, NIP, Nomor Dokumen..." value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" type="submit">
                  <i class="bi bi-search"></i>
                </button>
              </div>
            </div>

            <div class="col-md-1 d-flex align-items-end">
              <a href="{{ route('documents.index') }}" class="btn btn-sm btn-outline-secondary w-100" title="Reset Filter">
                <i class="bi bi-arrow-counterclockwise"></i>
              </a>
            </div>
          </div>
        </form>

        <!-- Table Documents -->
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th class="text-center" style="width: 45px;">#</th>
                <th>Pegawai</th>
                <th>Kategori &amp; Judul Dokumen</th>
                <th>File &amp; Ukuran</th>
                <th>Masa Berlaku</th>
                <th class="text-center">Status</th>
                <th class="text-end" style="min-width: 150px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($documents as $index => $doc)
                <tr>
                  <td class="text-center text-muted small">
                    {{ $documents->firstItem() + $index }}
                  </td>

                  <td>
                    <div class="fw-bold">
                      <a href="{{ route('employees.show', $doc->employee) }}" class="text-decoration-none text-dark">
                        {{ $doc->employee->full_name }}
                      </a>
                    </div>
                    <div class="small text-muted">
                      <code>{{ $doc->employee->employee_number }}</code>
                      &bull; {{ $doc->employee->department->name ?? '-' }}
                    </div>
                  </td>

                  <td>
                    <span class="badge bg-secondary-subtle text-dark border me-1 mb-1">{{ $doc->category->name }}</span>
                    <div class="fw-semibold text-primary">{{ $doc->title }}</div>
                    @if ($doc->document_number)
                      <div class="small text-muted">No: <code>{{ $doc->document_number }}</code></div>
                    @endif
                  </td>

                  <td>
                    <div class="small">
                      <i class="bi bi-file-earmark-pdf text-danger me-1"></i>
                      <span class="text-truncate d-inline-block" style="max-width: 160px;" title="{{ $doc->file_name }}">
                        {{ $doc->file_name }}
                      </span>
                    </div>
                    <div class="small text-muted">{{ $doc->formatted_file_size }}</div>
                  </td>

                  <td>
                    @if ($doc->expiry_date)
                      <div class="small">
                        <i class="bi bi-calendar-event me-1 text-muted"></i>
                        s/d {{ $doc->expiry_date->format('d/m/Y') }}
                      </div>
                      @if ($doc->is_expired)
                        <span class="badge bg-danger mt-1">Kedaluwarsa</span>
                      @elseif ($doc->is_expiring_soon)
                        <span class="badge bg-warning text-dark mt-1">Habis dlm {{ (int) $doc->expiry_date->diffInDays(now()) }} hari</span>
                      @else
                        <span class="badge bg-success-subtle text-success border mt-1">Aktif</span>
                      @endif
                    @else
                      <span class="small text-muted">Seumur Hidup / Tetap</span>
                    @endif
                  </td>

                  <td class="text-center">
                    <span class="badge {{ $doc->status_badge }}">{{ $doc->status_label }}</span>
                    @if ($doc->verifiedBy)
                      <div class="small text-muted mt-1" title="Diverifikasi oleh {{ $doc->verifiedBy->name }}">
                        Oleh: {{ $doc->verifiedBy->name }}
                      </div>
                    @endif
                  </td>

                  <td class="text-end">
                    <div class="btn-group btn-group-sm">
                      <a href="{{ route('documents.preview', $doc) }}" target="_blank" class="btn btn-outline-secondary" title="Buka / Preview Berkas">
                        <i class="bi bi-eye"></i>
                      </a>
                      <a href="{{ route('documents.download', $doc) }}" class="btn btn-outline-primary" title="Unduh Berkas">
                        <i class="bi bi-download"></i>
                      </a>
                      @if (auth()->user()->hasPermission('document.manage'))
                        <button type="button" class="btn btn-outline-info" data-bs-toggle="modal" data-bs-target="#modalVerify{{ $doc->id }}" title="Verifikasi Dokumen">
                          <i class="bi bi-check2-circle"></i>
                        </button>
                      @endif
                    </div>

                    <!-- Modal Verifikasi Dokumen -->
                    @if (auth()->user()->hasPermission('document.manage'))
                      <div class="modal fade text-start" id="modalVerify{{ $doc->id }}" tabindex="-1" aria-labelledby="modalVerifyLabel{{ $doc->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                            <form action="{{ route('documents.verify', $doc) }}" method="POST">
                              @csrf
                              @method('PUT')
                              <div class="modal-header">
                                <h5 class="modal-title fw-bold" id="modalVerifyLabel{{ $doc->id }}">
                                  <i class="bi bi-patch-check me-1"></i> Verifikasi Dokumen Pegawai
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                <div class="alert alert-light border small mb-3">
                                  <strong>Pegawai:</strong> {{ $doc->employee->full_name }} ({{ $doc->employee->employee_number }})<br>
                                  <strong>Dokumen:</strong> {{ $doc->title }}<br>
                                  <strong>Kategori:</strong> {{ $doc->category->name }} &bull; File: {{ $doc->file_name }}
                                </div>

                                <div class="mb-3">
                                  <label class="form-label fw-semibold small">Keputusan Verifikasi <span class="text-danger">*</span></label>
                                  <select name="status" class="form-select" required>
                                    <option value="verified" {{ $doc->status === 'verified' ? 'selected' : '' }}>Setujui &amp; Terverifikasi (Verified)</option>
                                    <option value="pending" {{ $doc->status === 'pending' ? 'selected' : '' }}>Menunggu Kelengkapan (Pending)</option>
                                    <option value="rejected" {{ $doc->status === 'rejected' ? 'selected' : '' }}>Tolak / Berkas Tidak Sah (Rejected)</option>
                                  </select>
                                </div>

                                <div class="mb-3">
                                  <label class="form-label fw-semibold small">Catatan Pemeriksaan HR</label>
                                  <textarea name="verification_notes" rows="3" class="form-control" placeholder="Contoh: Dokumen telah sesuai dengan berkas asli KTP...">{{ old('verification_notes', $doc->verification_notes) }}</textarea>
                                </div>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                                <button type="submit" class="btn btn-primary btn-sm">Simpan Keputusan</button>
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
                  <td colspan="7" class="text-center py-4 text-muted">
                    <i class="bi bi-inbox display-6 d-block mb-2"></i>
                    Belum ada berkas dokumen pegawai yang sesuai dengan filter.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        @if ($documents->hasPages())
          <div class="mt-4">
            {{ $documents->links() }}
          </div>
        @endif
      </x-card>
    </div>

    <!-- TAB 2: Master Kategori Dokumen -->
    <div class="tab-pane fade" id="tab-categories" role="tabpanel" aria-labelledby="categories-tab">
      <div class="row g-3">
        @if (auth()->user()->hasPermission('document.manage'))
          <div class="col-lg-4">
            <x-card title="Tambah Kategori Dokumen">
              <form action="{{ route('documents.categories.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                  <label class="form-label fw-semibold small">Kode Kategori <span class="text-danger">*</span></label>
                  <input type="text" name="code" class="form-control form-control-sm text-uppercase" placeholder="Contoh: BPJS" required>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-semibold small">Nama Kategori <span class="text-danger">*</span></label>
                  <input type="text" name="name" class="form-control form-control-sm" placeholder="Contoh: Kartu BPJS Ketenagakerjaan" required>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-semibold small">Deskripsi</label>
                  <textarea name="description" rows="2" class="form-control form-control-sm" placeholder="Penjelasan berkas..."></textarea>
                </div>

                <div class="form-check mb-2">
                  <input class="form-check-input" type="checkbox" name="is_required" value="1" id="checkRequired">
                  <label class="form-check-label small" for="checkRequired">Wajib Dilengkapi Setiap Pegawai</label>
                </div>

                <div class="form-check mb-3">
                  <input class="form-check-input" type="checkbox" name="has_expiry" value="1" id="checkExpiry">
                  <label class="form-check-label small" for="checkExpiry">Memiliki Tanggal Kedaluwarsa</label>
                </div>

                <button type="submit" class="btn btn-sm btn-primary w-100">
                  <i class="bi bi-plus-circle me-1"></i> Simpan Kategori
                </button>
              </form>
            </x-card>
          </div>
        @endif

        <div class="{{ auth()->user()->hasPermission('document.manage') ? 'col-lg-8' : 'col-12' }}">
          <x-card title="Daftar Master Kategori Dokumen">
            <div class="table-responsive">
              <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th>Kode</th>
                    <th>Nama Kategori</th>
                    <th class="text-center">Wajib?</th>
                    <th class="text-center">Kedaluwarsa?</th>
                    <th class="text-center">Status</th>
                    @if (auth()->user()->hasPermission('document.manage'))
                      <th class="text-end">Aksi</th>
                    @endif
                  </tr>
                </thead>
                <tbody>
                  @forelse ($categories as $cat)
                    <tr>
                      <td><code>{{ $cat->code }}</code></td>
                      <td>
                        <div class="fw-semibold text-dark">{{ $cat->name }}</div>
                        @if ($cat->description)
                          <small class="text-muted">{{ $cat->description }}</small>
                        @endif
                      </td>
                      <td class="text-center">
                        <span class="badge {{ $cat->is_required ? 'bg-danger' : 'bg-light text-muted border' }}">
                          {{ $cat->is_required ? 'Wajib' : 'Opsional' }}
                        </span>
                      </td>
                      <td class="text-center">
                        <span class="badge {{ $cat->has_expiry ? 'bg-warning text-dark' : 'bg-light text-muted border' }}">
                          {{ $cat->has_expiry ? 'Ya' : 'Tidak' }}
                        </span>
                      </td>
                      <td class="text-center">
                        <span class="badge {{ $cat->is_active ? 'bg-success' : 'bg-secondary' }}">
                          {{ $cat->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                      </td>
                      @if (auth()->user()->hasPermission('document.manage'))
                        <td class="text-end">
                          <form action="{{ route('documents.categories.toggle', $cat) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $cat->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}" title="{{ $cat->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                              <i class="bi {{ $cat->is_active ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                            </button>
                          </form>
                        </td>
                      @endif
                    </tr>
                  @empty
                    <tr>
                      <td colspan="6" class="text-center py-3 text-muted">Belum ada kategori dokumen.</td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </x-card>
        </div>
      </div>
    </div>
  </div>
@endsection
