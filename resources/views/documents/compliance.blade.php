@extends('layouts.app')

@section('title', 'Kelengkapan & Kedaluwarsa Dokumen — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Kelengkapan &amp; Kedaluwarsa Dokumen" :items="[['label' => 'Kepatuhan &amp; Aset'], ['label' => 'Dokumen Pegawai', 'url' => route('documents.index')], ['label' => 'Kelengkapan &amp; Kedaluwarsa']]" />
@endsection

@section('content')
  <!-- Metrik Statistik Kepatuhan -->
  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-primary text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Tingkat Kepatuhan</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['compliance_rate'] }}%</div>
          </div>
          <i class="bi bi-pie-chart-fill display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Rasio pegawai berkas lengkap 100%</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-success text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Dokumen Lengkap</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['fully_compliant'] }} <span class="fs-6 opacity-75">/ {{ $metrics['total_employees'] }}</span></div>
          </div>
          <i class="bi bi-shield-check display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Pegawai memenuhi seluruh berkas wajib</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-danger text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Sudah Kedaluwarsa</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_expired'] }}</div>
          </div>
          <i class="bi bi-exclamation-triangle-fill display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Berkas masa berlakunya telah habis</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-warning text-dark p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-dark fw-semibold text-uppercase opacity-75">Segera Berakhir</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_expiring_soon'] }}</div>
          </div>
          <i class="bi bi-clock-history display-5 opacity-50"></i>
        </div>
        <small class="mt-2 text-dark opacity-75">Perlu perpanjangan dalam &le; 30 hari</small>
      </div>
    </div>
  </div>

  <!-- Nav Pills Tabs -->
  <ul class="nav nav-pills mb-3 gap-2" id="complianceTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link {{ request('tab') !== 'expiry' ? 'active' : '' }} px-4 py-2 fw-semibold" id="matrix-tab" data-bs-toggle="pill" data-bs-target="#tab-matrix" type="button" role="tab" aria-selected="{{ request('tab') !== 'expiry' ? 'true' : 'false' }}">
        <i class="bi bi-grid-3x3-gap me-2"></i> Matriks Kelengkapan Berkas Wajib ({{ $complianceRecords->count() }})
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link {{ request('tab') === 'expiry' ? 'active' : '' }} px-4 py-2 fw-semibold" id="expiry-tab" data-bs-toggle="pill" data-bs-target="#tab-expiry" type="button" role="tab" aria-selected="{{ request('tab') === 'expiry' ? 'true' : 'false' }}">
        <i class="bi bi-calendar-x me-2"></i> Monitoring Masa Berlaku &amp; Kedaluwarsa ({{ $expiringDocuments->total() }})
      </button>
    </li>
  </ul>

  <div class="tab-content" id="complianceTabContent">
    <!-- TAB 1: Matriks Kelengkapan Dokumen Wajib -->
    <div class="tab-pane fade {{ request('tab') !== 'expiry' ? 'show active' : '' }}" id="tab-matrix" role="tabpanel" aria-labelledby="matrix-tab">
      <x-card title="Audit Matriks Kelengkapan Dokumen Pegawai">
        <x-slot:actions>
          <a href="{{ route('documents.index') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-folder2-open me-1"></i> Ke Semua Dokumen
          </a>
        </x-slot:actions>

        <!-- Filter Form -->
        <form action="{{ route('documents.compliance') }}" method="GET" class="mb-4">
          <div class="row g-2">
            <div class="col-md-3">
              <label class="form-label small text-muted mb-1">Departemen</label>
              <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Departemen --</option>
                @foreach ($departments as $dept)
                  <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
                    {{ $dept->name }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-3">
              <label class="form-label small text-muted mb-1">Status Kepatuhan</label>
              <select name="compliance_status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Status --</option>
                <option value="complete" {{ request('compliance_status') === 'complete' ? 'selected' : '' }}>Lengkap 100%</option>
                <option value="incomplete" {{ request('compliance_status') === 'incomplete' ? 'selected' : '' }}>Belum Lengkap (&lt; 100%)</option>
                <option value="has_expired" {{ request('compliance_status') === 'has_expired' ? 'selected' : '' }}>Ada Dokumen Kedaluwarsa</option>
                <option value="has_expiring" {{ request('compliance_status') === 'has_expiring' ? 'selected' : '' }}>Ada Dokumen Segera Berakhir</option>
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label small text-muted mb-1">Cari Pegawai / NIP</label>
              <div class="input-group input-group-sm">
                <input type="text" name="search" class="form-control" placeholder="Nama pegawai, NIP..." value="{{ request('search') }}">
                <button class="btn btn-outline-secondary" type="submit">
                  <i class="bi bi-search"></i>
                </button>
              </div>
            </div>

            <div class="col-md-2 d-flex align-items-end">
              <a href="{{ route('documents.compliance') }}" class="btn btn-sm btn-outline-secondary w-100" title="Reset Filter">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
              </a>
            </div>
          </div>
        </form>

        <!-- Keterangan Legenda Matriks -->
        <div class="d-flex flex-wrap gap-3 p-2 bg-light rounded border mb-3 small align-items-center">
          <strong class="text-muted">Keterangan:</strong>
          <span><i class="bi bi-check-circle-fill text-success me-1"></i> Lengkap &amp; Terverifikasi</span>
          <span><i class="bi bi-clock-history text-warning me-1"></i> Habis dlm &le; 30 Hari</span>
          <span><i class="bi bi-exclamation-triangle-fill text-danger me-1"></i> Kedaluwarsa</span>
          <span><i class="bi bi-x-circle text-muted me-1 opacity-50"></i> Belum Dilengkapi</span>
        </div>

        <!-- Table Matriks -->
        <div class="table-responsive">
          <table class="table table-hover table-bordered align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th class="text-center" style="width: 45px;">#</th>
                <th style="min-width: 220px;">Pegawai</th>
                <th class="text-center" style="min-width: 140px;">Kelengkapan</th>
                @foreach ($requiredCategories as $cat)
                  <th class="text-center" style="min-width: 80px;" title="{{ $cat->name }}">
                    <code>{{ $cat->code }}</code>
                    <small class="d-block text-muted text-truncate" style="max-width: 85px;">{{ $cat->name }}</small>
                  </th>
                @endforeach
                <th class="text-end" style="min-width: 90px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($complianceRecords as $index => $rec)
                @php $emp = $rec['employee']; @endphp
                <tr>
                  <td class="text-center text-muted small">{{ $index + 1 }}</td>
                  <td>
                    <div class="fw-bold">
                      <a href="{{ route('employees.show', $emp) }}" class="text-decoration-none text-dark">
                        {{ $emp->full_name }}
                      </a>
                    </div>
                    <div class="small text-muted">
                      <code>{{ $emp->employee_number }}</code>
                      &bull; {{ $emp->department->name ?? '-' }}
                    </div>
                  </td>

                  <td class="text-center">
                    <div class="d-flex align-items-center justify-content-center gap-2">
                      <div class="progress flex-grow-1" style="height: 7px; max-width: 80px;">
                        <div class="progress-bar {{ $rec['percentage'] === 100 ? 'bg-success' : ($rec['percentage'] >= 60 ? 'bg-primary' : 'bg-warning') }}"
                             role="progressbar"
                             style="width: {{ $rec['percentage'] }}%"></div>
                      </div>
                      <span class="small fw-bold {{ $rec['percentage'] === 100 ? 'text-success' : 'text-dark' }}">
                        {{ $rec['percentage'] }}%
                      </span>
                    </div>
                    <div class="small text-muted mt-1">{{ $rec['fulfilled_count'] }} dari {{ $rec['total_required'] }} Berkas</div>
                  </td>

                  @foreach ($requiredCategories as $cat)
                    @php $cell = $rec['matrix'][$cat->id] ?? null; @endphp
                    <td class="text-center">
                      @if ($cell && $cell['fulfilled'])
                        @if ($cell['is_expired'])
                          <span title="Dokumen {{ $cat->code }} Kedaluwarsa!"><i class="bi bi-exclamation-triangle-fill text-danger fs-5"></i></span>
                        @elseif ($cell['is_expiring_soon'])
                          <span title="Dokumen {{ $cat->code }} Segera Berakhir (&le; 30 Hari)"><i class="bi bi-clock-history text-warning fs-5"></i></span>
                        @else
                          <span title="Dokumen {{ $cat->code }} Lengkap & Terverifikasi"><i class="bi bi-check-circle-fill text-success fs-5"></i></span>
                        @endif
                      @else
                        <span title="Dokumen {{ $cat->code }} Belum Diunggah"><i class="bi bi-x-circle text-muted fs-5 opacity-40"></i></span>
                      @endif
                    </td>
                  @endforeach

                  <td class="text-end">
                    <a href="{{ route('employees.show', [$emp, 'tab' => 'documents']) }}" class="btn btn-sm btn-outline-secondary" title="Buka Profil Dokumen Pegawai">
                      <i class="bi bi-folder2-open"></i> Berkas
                    </a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="{{ 4 + $requiredCategories->count() }}" class="text-center py-4 text-muted">
                    Tidak ada data pegawai yang sesuai dengan filter kepatuhan.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </x-card>
    </div>

    <!-- TAB 2: Monitoring Masa Berlaku & Kedaluwarsa -->
    <div class="tab-pane fade {{ request('tab') === 'expiry' ? 'show active' : '' }}" id="tab-expiry" role="tabpanel" aria-labelledby="expiry-tab">
      <x-card title="Daftar Monitoring Masa Berlaku &amp; Kedaluwarsa Dokumen">
        <!-- Filter Form -->
        <form action="{{ route('documents.compliance') }}" method="GET" class="mb-4">
          <input type="hidden" name="tab" value="expiry">
          <div class="row g-2">
            <div class="col-md-4">
              <label class="form-label small text-muted mb-1">Rentang Kedaluwarsa</label>
              <select name="expiry_timeframe" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Dokumen Bermasa Berlaku --</option>
                <option value="expired" {{ request('expiry_timeframe') === 'expired' ? 'selected' : '' }}>Sudah Kedaluwarsa (Expired)</option>
                <option value="within_30" {{ request('expiry_timeframe') === 'within_30' ? 'selected' : '' }}>Berakhir dalam &le; 30 Hari (Kritis)</option>
                <option value="within_60" {{ request('expiry_timeframe') === 'within_60' ? 'selected' : '' }}>Berakhir dalam &le; 60 Hari</option>
                <option value="within_90" {{ request('expiry_timeframe') === 'within_90' ? 'selected' : '' }}>Berakhir dalam &le; 90 Hari</option>
              </select>
            </div>

            <div class="col-md-2 d-flex align-items-end">
              <a href="{{ route('documents.compliance', ['tab' => 'expiry']) }}" class="btn btn-sm btn-outline-secondary w-100">
                <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
              </a>
            </div>
          </div>
        </form>

        <!-- Table Expiry -->
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th class="text-center" style="width: 45px;">#</th>
                <th>Judul &amp; Nomor Berkas</th>
                <th>Pegawai</th>
                <th>Kategori</th>
                <th>Tanggal Terbit</th>
                <th>Tanggal Kedaluwarsa</th>
                <th class="text-center">Sisa Masa Berlaku</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($expiringDocuments as $index => $doc)
                <tr>
                  <td class="text-center text-muted small">
                    {{ $expiringDocuments->firstItem() + $index }}
                  </td>

                  <td>
                    <div class="fw-bold text-dark">{{ $doc->title }}</div>
                    @if ($doc->document_number)
                      <div class="small text-muted">No: <code>{{ $doc->document_number }}</code></div>
                    @endif
                  </td>

                  <td>
                    <div class="fw-semibold">{{ $doc->employee->full_name }}</div>
                    <div class="small text-muted">
                      <code>{{ $doc->employee->employee_number }}</code> &bull; {{ $doc->employee->department->name ?? '-' }}
                    </div>
                  </td>

                  <td>
                    <span class="badge bg-secondary-subtle text-dark border">{{ $doc->category->name }}</span>
                  </td>

                  <td class="small text-muted">
                    {{ $doc->issue_date ? $doc->issue_date->format('d/m/Y') : '-' }}
                  </td>

                  <td>
                    <div class="fw-semibold {{ $doc->is_expired ? 'text-danger' : ($doc->is_expiring_soon ? 'text-warning' : 'text-dark') }}">
                      <i class="bi bi-calendar-event me-1"></i>{{ $doc->expiry_date->format('d/m/Y') }}
                    </div>
                  </td>

                  <td class="text-center">
                    @if ($doc->is_expired)
                      <span class="badge bg-danger">Sudah Kedaluwarsa</span>
                    @elseif ($doc->is_expiring_soon)
                      @php $days = (int) $doc->expiry_date->diffInDays(now()); @endphp
                      <span class="badge bg-warning text-dark">{{ $days }} Hari Lagi</span>
                    @else
                      @php $days = (int) $doc->expiry_date->diffInDays(now()); @endphp
                      <span class="badge bg-success-subtle text-success border">{{ $days }} Hari Lagi</span>
                    @endif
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
                  <td colspan="8" class="text-center py-4 text-muted">
                    Tidak ada berkas dokumen yang sesuai dengan filter masa berlaku.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        @if ($expiringDocuments->hasPages())
          <div class="mt-4">
            {{ $expiringDocuments->links() }}
          </div>
        @endif
      </x-card>
    </div>
  </div>
@endsection
