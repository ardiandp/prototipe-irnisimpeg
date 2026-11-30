@extends('layouts.app')

@section('title', $employee->full_name . ' — Master Pegawai')

@section('page_header')
  <x-breadcrumb
    title="Detail Pegawai"
    :items="[['label' => 'Master Pegawai', 'url' => route('employees.index')], ['label' => $employee->full_name]]"
  />
@endsection

@php
  $activeTab = request()->query('tab', 'personal');
@endphp

@section('content')
  <div class="card card-primary card-outline mb-3">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <h4 class="mb-1">{{ $employee->full_name }}</h4>
        <div class="text-muted small">
          <code>{{ $employee->employee_number }}</code>
          &middot; {{ $employee->position?->title ?? '-' }}
          &middot; {{ $employee->department?->name ?? '-' }}
          &middot; {{ $employee->branch?->name ?? '-' }}
        </div>
      </div>
      <div class="d-flex align-items-center gap-2">
        <x-status-badge :status="$employee->is_active ? 'active' : 'inactive'" />
        @can('update', $employee)
          <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-pencil me-1"></i> Edit Pegawai
          </a>
        @endcan
        @if ($employee->is_active)
          @can('deactivate', $employee)
            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deactivateEmployeeModal">
              <i class="bi bi-person-slash me-1"></i> Nonaktifkan
            </button>
          @endcan
        @endif
      </div>
    </div>
  </div>

  <div class="card card-primary card-outline card-outline-tabs">
    <div class="card-header p-0 border-bottom-0">
      <ul class="nav nav-tabs" id="employee-detail-tabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link {{ $activeTab === 'personal' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-personal" type="button" role="tab">
            Personal
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link {{ $activeTab === 'employment' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-employment" type="button" role="tab">
            Employment
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link {{ $activeTab === 'family' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-family" type="button" role="tab">
            Family ({{ $employee->families->count() }})
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link {{ $activeTab === 'education' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-education" type="button" role="tab">
            Education ({{ $employee->educations->count() }})
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link {{ $activeTab === 'work-history' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-work-history" type="button" role="tab">
            Work History ({{ $employee->workHistories->count() }})
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link {{ $activeTab === 'documents' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-documents" type="button" role="tab">
            Documents ({{ $employee->documents->count() }})
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link {{ $activeTab === 'attendance' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-attendance" type="button" role="tab">
            Attendance &amp; Leave
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link {{ $activeTab === 'career-history' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-career-history" type="button" role="tab">
            Riwayat Karier ({{ $employee->careerTransitions->count() }})
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link {{ $activeTab === 'assets' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-assets" type="button" role="tab">
            Aset &amp; Inventaris ({{ $employee->assignedAssets->count() }})
          </button>
        </li>
        @if (auth()->user()?->hasPermission('discipline.view'))
          <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab === 'discipline' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-discipline" type="button" role="tab">
              Catatan Disiplin ({{ $employee->disciplinaryActions->count() }})
            </button>
          </li>
        @endif
        <li class="nav-item" role="presentation">
          <button class="nav-link {{ $activeTab === 'history' ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#tab-history" type="button" role="tab">
            History ({{ $employee->changeLogs->count() }})
          </button>
        </li>
      </ul>
    </div>

    <div class="card-body">
      <div class="tab-content" id="employee-detail-tabs-content">
        {{-- Tab 1: Personal --}}
        <div class="tab-pane fade {{ $activeTab === 'personal' ? 'show active' : '' }}" id="tab-personal" role="tabpanel">
          <div class="row">
            <div class="col-md-6">
              <table class="table table-sm table-borderless">
                <tr><th class="w-40 text-muted">Email</th><td>{{ $employee->email }}</td></tr>
                <tr><th class="text-muted">Telepon</th><td>{{ $employee->phone ?? '-' }}</td></tr>
                <tr><th class="text-muted">Tempat, Tgl Lahir</th><td>{{ $employee->birth_place ?? '-' }}, {{ $employee->birth_date?->format('d M Y') ?? '-' }}</td></tr>
                <tr><th class="text-muted">Jenis Kelamin</th><td>{{ $employee->gender === 'male' ? 'Laki-laki' : ($employee->gender === 'female' ? 'Perempuan' : '-') }}</td></tr>
              </table>
            </div>
            <div class="col-md-6">
              <table class="table table-sm table-borderless">
                <tr><th class="w-40 text-muted">Status Pernikahan</th><td>{{ $employee->marital_status ? ucfirst($employee->marital_status) : '-' }}</td></tr>
                <tr><th class="text-muted">No. KTP (Sintetis)</th><td>{{ $employee->national_id ?? '-' }}</td></tr>
                <tr><th class="text-muted">Alamat</th><td>{{ $employee->address ?? '-' }}</td></tr>
                <tr><th class="text-muted">Kontak Darurat</th><td>{{ $employee->emergency_contact_name ?? '-' }} ({{ $employee->emergency_contact_phone ?? '-' }})</td></tr>
              </table>
            </div>
          </div>
        </div>

        {{-- Tab 2: Employment --}}
        <div class="tab-pane fade {{ $activeTab === 'employment' ? 'show active' : '' }}" id="tab-employment" role="tabpanel">
          <div class="row">
            <div class="col-md-6">
              <table class="table table-sm table-borderless">
                <tr><th class="w-40 text-muted">Perusahaan</th><td>{{ $employee->company?->name ?? '-' }}</td></tr>
                <tr><th class="text-muted">Cabang / Lokasi</th><td>{{ $employee->branch?->name ?? '-' }}</td></tr>
                <tr><th class="text-muted">Departemen</th><td>{{ $employee->department?->name ?? '-' }}</td></tr>
                <tr><th class="text-muted">Jabatan</th><td>{{ $employee->position?->title ?? '-' }}</td></tr>
                <tr><th class="text-muted">Grade / Level</th><td>{{ $employee->jobGrade?->code ?? '-' }} {{ $employee->jobGrade?->name ? '- ' . $employee->jobGrade->name : '' }}</td></tr>
              </table>
            </div>
            <div class="col-md-6">
              <table class="table table-sm table-borderless">
                <tr><th class="w-40 text-muted">Atasan Langsung</th><td>{{ $employee->manager?->full_name ?? '-' }}</td></tr>
                <tr><th class="text-muted">Tipe Kerja</th><td>{{ ucfirst($employee->employment_type) }}</td></tr>
                <tr><th class="text-muted">Status Kepegawaian</th><td>{{ ucfirst($employee->employment_status) }}</td></tr>
                <tr><th class="text-muted">Tanggal Bergabung</th><td>{{ $employee->join_date?->format('d M Y') ?? '-' }}</td></tr>
                <tr><th class="text-muted">Akhir Kontrak / Berhenti</th><td>{{ $employee->contract_end_date?->format('d M Y') ?? ($employee->end_date?->format('d M Y') ?? '-') }}</td></tr>
              </table>
            </div>
          </div>
        </div>

        {{-- Tab 3: Family --}}
        <div class="tab-pane fade {{ $activeTab === 'family' ? 'show active' : '' }}" id="tab-family" role="tabpanel">
          <x-table>
            <x-slot:head>
              <tr>
                <th>Nama</th>
                <th>Hubungan</th>
                <th>Tanggal Lahir</th>
                <th>Telepon</th>
                <th>Tanggungan</th>
              </tr>
            </x-slot:head>
            @forelse ($employee->families as $family)
              <tr>
                <td>{{ $family->name }}</td>
                <td>{{ ucfirst($family->relationship) }}</td>
                <td>{{ $family->birth_date?->format('d M Y') ?? '-' }}</td>
                <td>{{ $family->phone ?? '-' }}</td>
                <td><x-status-badge :status="$family->is_dependent ? 'active' : 'inactive'" :label="$family->is_dependent ? 'Ya' : 'Tidak'" /></td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center text-muted py-3">Belum ada data keluarga.</td></tr>
            @endforelse
          </x-table>

          @can('update', $employee)
            <form method="POST" action="{{ route('employees.families.store', $employee) }}" class="row g-2 mt-3 border-top pt-3">
              @csrf
              <div class="col-md-3"><input type="text" name="name" class="form-control form-control-sm" placeholder="Nama anggota keluarga" required /></div>
              <div class="col-md-2">
                <select name="relationship" class="form-select form-select-sm" required>
                  <option value="spouse">Pasangan</option>
                  <option value="child">Anak</option>
                  <option value="parent">Orang Tua</option>
                </select>
              </div>
              <div class="col-md-2"><input type="date" name="birth_date" class="form-control form-control-sm" /></div>
              <div class="col-md-2"><input type="text" name="phone" class="form-control form-control-sm" placeholder="Telepon" /></div>
              <div class="col-md-3 d-flex align-items-center gap-2">
                <div class="form-check mb-0">
                  <input class="form-check-input" type="checkbox" name="is_dependent" value="1" id="famDepCheck" />
                  <label class="form-check-label small" for="famDepCheck">Tanggungan</label>
                </div>
                <button type="submit" class="btn btn-sm btn-primary ms-auto">Tambah</button>
              </div>
            </form>
          @endcan
        </div>

        {{-- Tab 4: Education --}}
        <div class="tab-pane fade {{ $activeTab === 'education' ? 'show active' : '' }}" id="tab-education" role="tabpanel">
          <x-table>
            <x-slot:head>
              <tr>
                <th>Jenjang</th>
                <th>Institusi</th>
                <th>Jurusan</th>
                <th>Tahun Lulus</th>
              </tr>
            </x-slot:head>
            @forelse ($employee->educations as $education)
              <tr>
                <td><span class="badge text-bg-info">{{ $education->level }}</span></td>
                <td>{{ $education->institution }}</td>
                <td>{{ $education->major ?? '-' }}</td>
                <td>{{ $education->graduation_year ?? '-' }}</td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data pendidikan.</td></tr>
            @endforelse
          </x-table>

          @can('update', $employee)
            <form method="POST" action="{{ route('employees.educations.store', $employee) }}" class="row g-2 mt-3 border-top pt-3">
              @csrf
              <div class="col-md-2">
                <select name="level" class="form-select form-select-sm" required>
                  <option value="SMA/SMK">SMA/SMK</option>
                  <option value="D3">D3</option>
                  <option value="S1" selected>S1</option>
                  <option value="S2">S2</option>
                  <option value="S3">S3</option>
                </select>
              </div>
              <div class="col-md-4"><input type="text" name="institution" class="form-control form-control-sm" placeholder="Nama institusi" required /></div>
              <div class="col-md-3"><input type="text" name="major" class="form-control form-control-sm" placeholder="Jurusan" /></div>
              <div class="col-md-3 d-flex gap-2">
                <input type="number" name="graduation_year" class="form-control form-control-sm" placeholder="Tahun lulus" min="1950" max="2100" />
                <button type="submit" class="btn btn-sm btn-primary">Tambah</button>
              </div>
            </form>
          @endcan
        </div>

        {{-- Tab 5: Work History --}}
        <div class="tab-pane fade {{ $activeTab === 'work-history' ? 'show active' : '' }}" id="tab-work-history" role="tabpanel">
          <x-table>
            <x-slot:head>
              <tr>
                <th>Perusahaan</th>
                <th>Jabatan</th>
                <th>Periode</th>
                <th>Catatan</th>
              </tr>
            </x-slot:head>
            @forelse ($employee->workHistories as $history)
              <tr>
                <td>{{ $history->company_name }}</td>
                <td>{{ $history->position_title }}</td>
                <td>{{ $history->start_date?->format('M Y') ?? '-' }} &ndash; {{ $history->end_date?->format('M Y') ?? 'Sekarang' }}</td>
                <td>{{ $history->notes ?? '-' }}</td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center text-muted py-3">Belum ada riwayat pekerjaan.</td></tr>
            @endforelse
          </x-table>

          @can('update', $employee)
            <form method="POST" action="{{ route('employees.work-histories.store', $employee) }}" class="row g-2 mt-3 border-top pt-3">
              @csrf
              <div class="col-md-3"><input type="text" name="company_name" class="form-control form-control-sm" placeholder="Nama perusahaan" required /></div>
              <div class="col-md-3"><input type="text" name="position_title" class="form-control form-control-sm" placeholder="Jabatan" required /></div>
              <div class="col-md-2"><input type="date" name="start_date" class="form-control form-control-sm" /></div>
              <div class="col-md-2"><input type="date" name="end_date" class="form-control form-control-sm" /></div>
              <div class="col-md-2 d-flex gap-2">
                <input type="text" name="notes" class="form-control form-control-sm" placeholder="Catatan" />
                <button type="submit" class="btn btn-sm btn-primary">Tambah</button>
              </div>
            </form>
          @endcan
        </div>

        {{-- Tab 6: Documents --}}
        <div class="tab-pane fade {{ $activeTab === 'documents' ? 'show active' : '' }}" id="tab-documents" role="tabpanel">
          <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Kategori &amp; Judul Berkas</th>
                  <th>Nomor Dokumen</th>
                  <th>Ukuran</th>
                  <th>Masa Berlaku</th>
                  <th class="text-center">Status</th>
                  <th class="text-end">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($employee->documents as $doc)
                  <tr>
                    <td>
                      <span class="badge bg-secondary-subtle text-dark border me-1">{{ $doc->category->name }}</span>
                      <strong>{{ $doc->title }}</strong>
                      <div class="small text-muted">{{ $doc->file_name }}</div>
                    </td>
                    <td><code>{{ $doc->document_number ?? '-' }}</code></td>
                    <td class="small">{{ $doc->formatted_file_size }}</td>
                    <td>
                      @if ($doc->expiry_date)
                        <div class="small">s/d {{ $doc->expiry_date->format('d/m/Y') }}</div>
                        @if ($doc->is_expired)
                          <span class="badge bg-danger">Kedaluwarsa</span>
                        @elseif ($doc->is_expiring_soon)
                          <span class="badge bg-warning text-dark">Habis dlm {{ (int) $doc->expiry_date->diffInDays(now()) }} hari</span>
                        @endif
                      @else
                        <span class="small text-muted">Seumur Hidup</span>
                      @endif
                    </td>
                    <td class="text-center">
                      <span class="badge {{ $doc->status_badge }}">{{ $doc->status_label }}</span>
                    </td>
                    <td class="text-end">
                      <div class="btn-group btn-group-sm">
                        <a href="{{ route('documents.preview', $doc) }}" target="_blank" class="btn btn-outline-secondary" title="Preview">
                          <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('documents.download', $doc) }}" class="btn btn-outline-primary" title="Download">
                          <i class="bi bi-download"></i>
                        </a>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6" class="text-center text-muted py-3">Belum ada berkas dokumen yang terunggah untuk pegawai ini.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        {{-- Tab 7: Attendance & Leave Summary --}}
        <div class="tab-pane fade {{ $activeTab === 'attendance' ? 'show active' : '' }}" id="tab-attendance" role="tabpanel">
          <div class="alert alert-light border mb-0">
            <i class="bi bi-clock-history me-2"></i>
            Ringkasan presensi, keterlambatan, lembur, dan saldo cuti demo pegawai akan ditampilkan setelah modul <strong>Waktu &amp; Kehadiran (Fase P06)</strong> diaktifkan.
          </div>
        </div>

        {{-- Tab 8: Career & Organization History --}}
        <div class="tab-pane fade {{ $activeTab === 'career-history' ? 'show active' : '' }}" id="tab-career-history" role="tabpanel">
          <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Tanggal Efektif &amp; SK</th>
                  <th class="text-center">Jenis</th>
                  <th>Struktur Asal (Lama)</th>
                  <th>Struktur Tujuan (Baru)</th>
                  <th>Alasan &amp; Pertimbangan</th>
                  <th>Ditetapkan Oleh</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($employee->careerTransitions as $t)
                  <tr>
                    <td>
                      <div class="fw-semibold text-primary">{{ $t->letter_number }}</div>
                      <div class="small text-muted">{{ $t->effective_date->format('d M Y') }}</div>
                    </td>
                    <td class="text-center">
                      <span class="badge {{ $t->type_badge }}">{{ $t->type_label }}</span>
                    </td>
                    <td>
                      <div class="small fw-semibold">{{ $t->oldPosition->name ?? '-' }}</div>
                      <div class="small text-muted">{{ $t->oldDepartment->name ?? '-' }} &bull; {{ $t->oldBranch->name ?? '-' }}</div>
                      @if ($t->oldJobGrade)
                        <div class="small text-muted">Grade: {{ $t->oldJobGrade->code }}</div>
                      @endif
                    </td>
                    <td>
                      <div class="small fw-semibold text-primary">{{ $t->newPosition->name ?? '-' }}</div>
                      <div class="small text-muted">{{ $t->newDepartment->name ?? '-' }} &bull; {{ $t->newBranch->name ?? '-' }}</div>
                      @if ($t->newJobGrade)
                        <div class="small text-muted">Grade: {{ $t->newJobGrade->code }}</div>
                      @endif
                    </td>
                    <td>
                      <div class="small">{{ $t->reason }}</div>
                      @if ($t->notes)
                        <div class="small text-muted fst-italic">"{{ $t->notes }}"</div>
                      @endif
                    </td>
                    <td class="small">{{ $t->approvedBy?->name ?? 'Direksi / HRD' }}</td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6" class="text-center text-muted py-3">Belum ada riwayat mutasi, promosi, atau demosi untuk pegawai ini.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        @if (auth()->user()?->hasPermission('discipline.view'))
          {{-- Tab Disiplin (Restricted HR/Admin) --}}
          <div class="tab-pane fade {{ $activeTab === 'discipline' ? 'show active' : '' }}" id="tab-discipline" role="tabpanel">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h6 class="mb-0 fw-semibold text-danger"><i class="bi bi-shield-slash me-1"></i> Riwayat Tindakan Disiplin &amp; Surat Peringatan</h6>
              @if (auth()->user()?->hasPermission('discipline.manage'))
                <a href="{{ route('discipline.index') }}" class="btn btn-sm btn-outline-danger">
                  <i class="bi bi-plus-circle me-1"></i> Kelola / Tambah Sanksi
                </a>
              @endif
            </div>
            <div class="table-responsive">
              <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light">
                  <tr>
                    <th>No. Surat / SK</th>
                    <th>Tipe Sanksi</th>
                    <th>Kategori &amp; Kronologi</th>
                    <th>Masa Berlaku</th>
                    <th>Status</th>
                    <th>Otorisator</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse ($employee->disciplinaryActions as $action)
                    <tr>
                      <td class="fw-semibold text-nowrap">{{ $action->letter_number ?? '-' }}</td>
                      <td>
                        <span class="badge {{ $action->action_type_badge }}">
                          {{ $action->action_type_label }}
                        </span>
                      </td>
                      <td>
                        <div class="fw-semibold">{{ ucfirst(str_replace('_', ' ', $action->violation_category)) }}</div>
                        <div class="small text-muted">{{ Str::limit($action->description, 100) }}</div>
                      </td>
                      <td class="small text-nowrap">
                        <div>{{ $action->start_date?->format('d M Y') }} s/d</div>
                        <div class="text-muted">{{ $action->end_date ? $action->end_date->format('d M Y') : 'Tidak ditentukan' }}</div>
                      </td>
                      <td>
                        <span class="badge {{ $action->status_badge }}">
                          {{ $action->status_label }}
                        </span>
                      </td>
                      <td class="small">{{ $action->authorizedBy?->name ?? 'HRD' }}</td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="6" class="text-center text-muted py-3">Tidak ada catatan pelanggaran disiplin untuk pegawai ini.</td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        @endif

        {{-- Tab Aset & Inventaris Pegawai --}}
        <div class="tab-pane fade {{ $activeTab === 'assets' ? 'show active' : '' }}" id="tab-assets" role="tabpanel">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0 fw-semibold text-primary"><i class="bi bi-laptop me-1"></i> Daftar Perangkat &amp; Aset yang Dialokasikan</h6>
            @if (auth()->user()?->hasPermission('asset.manage'))
              <a href="{{ route('assets.index') }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-box-arrow-up-right me-1"></i> Kelola Master Aset
              </a>
            @endif
          </div>
          <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Kode Aset</th>
                  <th>Nama Perangkat</th>
                  <th>Kategori &amp; Merek</th>
                  <th>Nomor Seri</th>
                  <th>Kondisi Fisik</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($employee->assignedAssets as $asset)
                  <tr>
                    <td class="fw-bold font-monospace text-primary">{{ $asset->asset_code }}</td>
                    <td>
                      <div class="fw-semibold">{{ $asset->name }}</div>
                      @if ($asset->model_type)
                        <div class="small text-muted">{{ $asset->model_type }}</div>
                      @endif
                    </td>
                    <td>
                      <div><span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $asset->category?->name }}</span></div>
                      <small class="text-muted">{{ $asset->brand ?? '-' }}</small>
                    </td>
                    <td class="font-monospace small">{{ $asset->serial_number ?? '-' }}</td>
                    <td>
                      <span class="badge {{ $asset->condition_badge }}">
                        {{ $asset->condition_label }}
                      </span>
                    </td>
                    <td>
                      <span class="badge {{ $asset->status_badge }}">
                        {{ $asset->status_label }}
                      </span>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6" class="text-center text-muted py-3">Tidak ada aset atau perangkat perusahaan yang sedang dipinjamkan kepada pegawai ini.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        {{-- Tab 9: Change History --}}
        <div class="tab-pane fade {{ $activeTab === 'history' ? 'show active' : '' }}" id="tab-history" role="tabpanel">
          <x-table>
            <x-slot:head>
              <tr>
                <th>Waktu</th>
                <th>Aktor</th>
                <th>Event</th>
                <th>Ringkasan</th>
              </tr>
            </x-slot:head>
            @forelse ($employee->changeLogs as $log)
              <tr>
                <td class="text-nowrap">{{ $log->created_at?->format('d M Y H:i') }}</td>
                <td>{{ $log->changedBy?->name ?? 'System' }}</td>
                <td><span class="badge text-bg-secondary">{{ $log->event_type }}</span></td>
                <td>{{ $log->summary }}</td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center text-muted py-3">Belum ada riwayat perubahan tercatat.</td></tr>
            @endforelse
          </x-table>
        </div>
      </div>
    </div>
  </div>

  @if ($employee->is_active)
    @can('deactivate', $employee)
      <x-confirm-modal
        id="deactivateEmployeeModal"
        title="Nonaktifkan Pegawai"
        message="Pegawai akan ditandai nonaktif tanpa menghapus riwayat kepegawaian. Lanjutkan?"
        :action="route('employees.deactivate', $employee)"
        method="PATCH"
        confirmText="Ya, Nonaktifkan"
        variant="danger"
      />
    @endcan
  @endif
@endsection
