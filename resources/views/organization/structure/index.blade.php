@extends('layouts.app')

@section('title', 'Bagan Struktur & Histori Organisasi — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Bagan Struktur &amp; Histori Organisasi" :items="[['label' => 'Organisasi'], ['label' => 'Bagan Struktur &amp; Histori']]" />
@endsection

@section('content')
  <!-- Metrik Ringkasan Organisasi -->
  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-primary text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Departemen Aktif</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_departments'] }}</div>
          </div>
          <i class="bi bi-building display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Unit kerja operasional &amp; pendukung</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-success text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Posisi / Jabatan</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_positions'] }}</div>
          </div>
          <i class="bi bi-diagram-3 display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Tingkatan struktural &amp; fungsional</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-info text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Total Pegawai</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_employees'] }}</div>
          </div>
          <i class="bi bi-people display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Headcount aktif terdistribusi</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-warning text-dark p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-dark fw-semibold text-uppercase opacity-75">Riwayat Transisi</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_transitions'] }}</div>
          </div>
          <i class="bi bi-arrow-left-right display-5 opacity-50"></i>
        </div>
        <small class="mt-2 text-dark opacity-75">Mutasi, promosi &amp; demosi</small>
      </div>
    </div>
  </div>

  <!-- Nav Tabs -->
  <ul class="nav nav-pills mb-3 gap-2" id="orgTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active px-4 py-2 fw-semibold" id="chart-tab" data-bs-toggle="pill" data-bs-target="#tab-chart" type="button" role="tab" aria-selected="true">
        <i class="bi bi-diagram-3 me-2"></i> Bagan Hierarki Jabatan
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link px-4 py-2 fw-semibold" id="departments-tab" data-bs-toggle="pill" data-bs-target="#tab-departments" type="button" role="tab" aria-selected="false">
        <i class="bi bi-building me-2"></i> Unit Departemen &amp; Cabang ({{ $departments->count() }})
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link px-4 py-2 fw-semibold" id="history-tab" data-bs-toggle="pill" data-bs-target="#tab-history" type="button" role="tab" aria-selected="false">
        <i class="bi bi-clock-history me-2"></i> Log Pergerakan Organisasi Terkini ({{ $recentTransitions->count() }})
      </button>
    </li>
  </ul>

  <div class="tab-content" id="orgTabContent">
    <!-- TAB 1: Bagan Hierarki Jabatan -->
    <div class="tab-pane fade show active" id="tab-chart" role="tabpanel" aria-labelledby="chart-tab">
      <x-card title="Bagan Hierarki Struktur Jabatan Perusahaan">
        <x-slot:actions>
          <a href="{{ route('career.index') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-arrow-left-right me-1"></i> Kelola Mutasi &amp; Karier
          </a>
        </x-slot:actions>

        <p class="text-muted small mb-4">
          Visualisasi hierarki pelaporan jabatan (reporting line) mulai dari jajaran Direksi, Kepala Divisi/Departemen, Supervisor, hingga Staf Operasional.
        </p>

        <div class="org-tree-container">
          @forelse ($rootPositions as $root)
            <!-- Level 1: Root / Board Level -->
            <div class="card border border-primary border-2 shadow-sm rounded-3 mb-4 bg-light">
              <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <span class="badge bg-primary mb-1">Top Level Executive</span>
                    <h5 class="fw-bold mb-0 text-dark">
                      <i class="bi bi-person-badge me-2 text-primary"></i>{{ $root->title }}
                    </h5>
                    <div class="small text-muted mt-1">
                      <code>{{ $root->code }}</code>
                      &bull; {{ $root->department->name ?? 'Dewan Direksi' }}
                      @if ($root->jobGrade)
                        &bull; <span class="badge bg-secondary-subtle text-dark border">{{ $root->jobGrade->code }}</span>
                      @endif
                    </div>
                  </div>
                  <div class="text-end">
                    <span class="badge bg-primary-subtle text-primary border fs-6 px-3 py-2">
                      <i class="bi bi-people me-1"></i> {{ $root->employees->count() }} Pegawai
                    </span>
                  </div>
                </div>

                @if ($root->employees->isNotEmpty())
                  <div class="mt-2 pt-2 border-top small">
                    <strong class="text-muted">Pejabat Saat Ini:</strong>
                    @foreach ($root->employees as $emp)
                      <a href="{{ route('employees.show', $emp) }}" class="badge bg-white text-dark border me-1 text-decoration-none">
                        {{ $emp->full_name }} ({{ $emp->employee_number }})
                      </a>
                    @endforeach
                  </div>
                @endif
              </div>
            </div>

            <!-- Level 2: Direct Subordinates (Managers / Directors) -->
            @if ($root->subordinates->isNotEmpty())
              <div class="ms-md-4 ps-md-3 border-start border-2 border-primary-subtle mb-4">
                <div class="row g-3">
                  @foreach ($root->subordinates as $sub1)
                    <div class="col-md-6 col-xl-4">
                      <div class="card border shadow-sm rounded-3 h-100 bg-white">
                        <div class="card-body p-3">
                          <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                              <span class="badge {{ $sub1->is_managerial ? 'bg-info text-dark' : 'bg-secondary' }} mb-1">
                                {{ $sub1->is_managerial ? 'Managerial' : 'Struktural' }}
                              </span>
                              <h6 class="fw-bold mb-0 text-primary">{{ $sub1->title }}</h6>
                            </div>
                            <span class="badge bg-light text-dark border">
                              <i class="bi bi-person me-1"></i>{{ $sub1->employees->count() }}
                            </span>
                          </div>

                          <div class="small text-muted mb-2">
                            <code>{{ $sub1->code }}</code> &bull; {{ $sub1->department->name ?? '-' }}
                          </div>

                          @if ($sub1->employees->isNotEmpty())
                            <div class="small border-top pt-2">
                              <span class="text-muted">Pejabat:</span>
                              @foreach ($sub1->employees->take(2) as $emp)
                                <a href="{{ route('employees.show', $emp) }}" class="text-decoration-none d-block text-truncate fw-semibold text-dark">
                                  &bull; {{ $emp->full_name }}
                                </a>
                              @endforeach
                              @if ($sub1->employees->count() > 2)
                                <span class="text-muted small">+{{ $sub1->employees->count() - 2 }} lainnya</span>
                              @endif
                            </div>
                          @endif

                          <!-- Level 3: Sub-subordinates count -->
                          @if ($sub1->subordinates->isNotEmpty())
                            <div class="mt-2 pt-2 border-top small text-muted">
                              <i class="bi bi-diagram-2 me-1"></i> Membawahi {{ $sub1->subordinates->count() }} posisi tim
                            </div>
                          @endif
                        </div>
                      </div>
                    </div>
                  @endforeach
                </div>
              </div>
            @endif
          @empty
            <div class="text-center py-5 text-muted">
              <i class="bi bi-diagram-3 display-4 d-block mb-2"></i>
              Belum ada data hierarki struktur jabatan yang terdefinisi.
            </div>
          @endforelse
        </div>
      </x-card>
    </div>

    <!-- TAB 2: Sebaran Unit Departemen & Cabang -->
    <div class="tab-pane fade" id="tab-departments" role="tabpanel" aria-labelledby="departments-tab">
      <div class="row g-3">
        <!-- Departemen Cards -->
        @foreach ($departments as $dept)
          <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-3 h-100">
              <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <div>
                  <span class="badge bg-primary-subtle text-primary border me-1">{{ $dept->code }}</span>
                  <strong class="text-dark">{{ $dept->name }}</strong>
                </div>
                <span class="badge bg-secondary-subtle text-dark border">
                  {{ $dept->employees_count }} Pegawai
                </span>
              </div>
              <div class="card-body p-3">
                <div class="small text-muted mb-2">
                  <i class="bi bi-briefcase me-1"></i> Posisi &amp; Jabatan di Unit:
                </div>
                <div class="list-group list-group-flush small">
                  @forelse ($dept->positions as $pos)
                    <div class="list-group-item px-0 py-1 d-flex justify-content-between align-items-center">
                      <div>
                        <span class="fw-semibold text-dark">{{ $pos->title }}</span>
                        @if ($pos->jobGrade)
                          <span class="badge bg-light text-muted border ms-1">{{ $pos->jobGrade->code }}</span>
                        @endif
                      </div>
                      <span class="badge bg-light text-dark border">{{ $pos->employees->count() }}</span>
                    </div>
                  @empty
                    <div class="text-muted fst-italic py-1">Belum ada posisi terdaftar.</div>
                  @endforelse
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <!-- Cabang / Kantor Perusahaan -->
      <h6 class="fw-bold mt-4 mb-3 text-dark"><i class="bi bi-geo-alt me-1 text-primary"></i> Sebaran Kantor &amp; Fasilitas Cabang</h6>
      <div class="row g-3">
        @foreach ($branches as $br)
          <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3 p-3">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <span class="badge bg-dark mb-1">{{ $br->code }}</span>
                  <h6 class="fw-bold mb-0 text-dark">{{ $br->name }}</h6>
                  <small class="text-muted">{{ $br->city ?? 'Indonesia' }}</small>
                </div>
                <div class="text-end">
                  <span class="fs-4 fw-bold text-primary">{{ $br->employees_count }}</span>
                  <div class="small text-muted">Pegawai</div>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>

    <!-- TAB 3: Log Pergerakan Organisasi Terkini -->
    <div class="tab-pane fade" id="tab-history" role="tabpanel" aria-labelledby="history-tab">
      <x-card title="Linimasa Pergerakan & Perubahan Organisasi Terkini">
        <x-slot:actions>
          <a href="{{ route('career.index') }}" class="btn btn-sm btn-outline-primary">
            Lihat Semua Riwayat Karier &rarr;
          </a>
        </x-slot:actions>

        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Surat Keputusan (SK)</th>
                <th>Pegawai</th>
                <th class="text-center">Pergerakan</th>
                <th>Jabatan / Unit Asal</th>
                <th>Jabatan / Unit Baru</th>
                <th>Alasan &amp; Pertimbangan</th>
                <th>Ditetapkan Oleh</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($recentTransitions as $t)
                <tr>
                  <td>
                    <div class="fw-semibold text-primary">{{ $t->letter_number }}</div>
                    <div class="small text-muted"><i class="bi bi-calendar3 me-1"></i>{{ $t->effective_date->format('d/m/Y') }}</div>
                  </td>

                  <td>
                    <div class="fw-bold">{{ $t->employee->full_name }}</div>
                    <div class="small text-muted"><code>{{ $t->employee->employee_number }}</code></div>
                  </td>

                  <td class="text-center">
                    <span class="badge {{ $t->type_badge }}">{{ $t->type_label }}</span>
                  </td>

                  <td>
                    <div class="small fw-semibold">{{ $t->oldPosition->name ?? '-' }}</div>
                    <div class="small text-muted">{{ $t->oldDepartment->name ?? '-' }} &bull; {{ $t->oldBranch->name ?? '-' }}</div>
                  </td>

                  <td>
                    <div class="small fw-semibold text-primary">{{ $t->newPosition->name ?? '-' }}</div>
                    <div class="small text-muted">{{ $t->newDepartment->name ?? '-' }} &bull; {{ $t->newBranch->name ?? '-' }}</div>
                  </td>

                  <td>
                    <div class="small text-truncate" style="max-width: 220px;" title="{{ $t->reason }}">
                      {{ $t->reason }}
                    </div>
                  </td>

                  <td class="small">{{ $t->approvedBy?->name ?? 'Direksi / HRD' }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="7" class="text-center py-4 text-muted">Belum ada riwayat pergerakan organisasi tercatat.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </x-card>
    </div>
  </div>
@endsection
