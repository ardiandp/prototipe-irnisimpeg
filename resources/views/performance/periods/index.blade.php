@extends('layouts.app')

@section('title', 'Periode & Indikator Kinerja (KPI) — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Periode &amp; Indikator Kinerja" :items="[['label' => 'Kinerja (Performance)'], ['label' => 'Periode &amp; Indikator KPI']]" />
@endsection

@section('content')
  <!-- Metrik Statistik Ringkasan -->
  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-primary text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Total Periode</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_periods'] }}</div>
          </div>
          <i class="bi bi-calendar3 display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Siklus evaluasi terdaftar</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-success text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Periode Aktif</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['active_periods'] }}</div>
          </div>
          <i class="bi bi-play-circle display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Sedang berjalan / dibuka</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-info text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Katalog KPI</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_indicators'] }}</div>
          </div>
          <i class="bi bi-card-checklist display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Indikator &amp; kompetensi</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-warning text-dark p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-dark fw-semibold text-uppercase opacity-75">Rata-rata Bobot</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['avg_weight'] }}%</div>
          </div>
          <i class="bi bi-percent display-5 opacity-50"></i>
        </div>
        <small class="mt-2 text-dark opacity-75">Bobot indikator rekomendasi</small>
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
      <i class="bi bi-exclamation-triangle-fill me-2"></i> <strong>Terdapat kesalahan pengisian:</strong>
      <ul class="mb-0 mt-1">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <!-- Nav Tabs -->
  <ul class="nav nav-pills mb-3 gap-2" id="performanceTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active px-4 py-2 fw-semibold" id="periods-tab" data-bs-toggle="pill" data-bs-target="#tab-periods" type="button" role="tab" aria-controls="tab-periods" aria-selected="true">
        <i class="bi bi-calendar-event me-2"></i> Periode Penilaian ({{ $periods->count() }})
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link px-4 py-2 fw-semibold" id="indicators-tab" data-bs-toggle="pill" data-bs-target="#tab-indicators" type="button" role="tab" aria-controls="tab-indicators" aria-selected="false">
        <i class="bi bi-list-check me-2"></i> Katalog Indikator KPI ({{ $indicators->count() }})
      </button>
    </li>
  </ul>

  <div class="tab-content" id="performanceTabContent">
    <!-- TAB 1: Periode Penilaian -->
    <div class="tab-pane fade show active" id="tab-periods" role="tabpanel" aria-labelledby="periods-tab">
      <x-card title="Daftar Siklus Periode Penilaian Kinerja">
        <x-slot:actions>
          @if (auth()->user()->hasPermission('performance.manage'))
            <button type="button" class="btn btn-sm btn-primary fw-semibold" data-bs-toggle="collapse" data-bs-target="#collapseAddPeriod">
              <i class="bi bi-plus-circle me-1"></i> Buat Periode Baru
            </button>
          @endif
        </x-slot:actions>

        <!-- Form Tambah Periode (Collapsible) -->
        @if (auth()->user()->hasPermission('performance.manage'))
          <div class="collapse mb-4 {{ $errors->has('name') || $errors->has('start_date') ? 'show' : '' }}" id="collapseAddPeriod">
            <div class="card card-body bg-light border border-primary p-3 rounded-3 shadow-sm">
              <h6 class="fw-bold text-primary mb-3"><i class="bi bi-calendar-plus me-1"></i> Form Pembuatan Periode Penilaian Kinerja</h6>
              <form method="POST" action="{{ route('performance.periods.store') }}">
                @csrf
                <div class="row g-3">
                  <div class="col-md-6">
                    <x-form-field label="Nama Periode" name="name" placeholder="misal: Penilaian Kinerja Semester II 2026" required />
                  </div>
                  <div class="col-md-3">
                    <label class="form-label small fw-semibold">Jenis Periode <span class="text-danger">*</span></label>
                    <select name="period_type" class="form-select" required>
                      <option value="semester">Semesteran (6 Bulan)</option>
                      <option value="annual">Tahunan (1 Tahun)</option>
                      <option value="quarterly">Triwulanan (3 Bulan)</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <x-form-field label="Tahun Periode" name="year" type="number" value="{{ date('Y') }}" required />
                  </div>
                  <div class="col-md-4">
                    <x-form-field label="Tanggal Mulai Periode" name="start_date" type="date" required />
                  </div>
                  <div class="col-md-4">
                    <x-form-field label="Tanggal Selesai Periode" name="end_date" type="date" required />
                  </div>
                  <div class="col-md-4">
                    <x-form-field label="Batas Akhir Penilaian (Due Date)" name="appraisal_due_date" type="date" required />
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-semibold">Status Awal <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                      <option value="draft">Draft / Perencanaan</option>
                      <option value="active">Aktif / Berjalan</option>
                      <option value="closed">Ditutup / Selesai</option>
                    </select>
                  </div>
                  <div class="col-md-8">
                    <x-form-field label="Keterangan / Panduan Evaluasi" name="description" placeholder="Catatan panduan sasaran kerja atau arahan penilaian..." />
                  </div>
                </div>
                <div class="text-end mt-3">
                  <button type="button" class="btn btn-sm btn-secondary me-1" data-bs-toggle="collapse" data-bs-target="#collapseAddPeriod">Batal</button>
                  <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-save me-1"></i> Simpan Periode</button>
                </div>
              </form>
            </div>
          </div>
        @endif

        <!-- Filter Periode -->
        <form method="GET" action="{{ route('performance.periods.index') }}" class="row g-2 mb-3 bg-body-tertiary p-2 rounded-2">
          <div class="col-md-4">
            <input type="text" name="period_search" class="form-control form-control-sm" placeholder="Cari nama periode..." value="{{ request('period_search') }}">
          </div>
          <div class="col-md-3">
            <select name="period_status" class="form-select form-select-sm">
              <option value="">Semua Status</option>
              <option value="active" {{ request('period_status') === 'active' ? 'selected' : '' }}>Aktif / Berjalan</option>
              <option value="draft" {{ request('period_status') === 'draft' ? 'selected' : '' }}>Draft / Perencanaan</option>
              <option value="closed" {{ request('period_status') === 'closed' ? 'selected' : '' }}>Ditutup / Selesai</option>
            </select>
          </div>
          <div class="col-md-3">
            <input type="number" name="period_year" class="form-control form-control-sm" placeholder="Tahun (e.g. 2026)" value="{{ request('period_year') }}">
          </div>
          <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-outline-primary w-100"><i class="bi bi-filter"></i> Filter</button>
            <a href="{{ route('performance.periods.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
          </div>
        </form>

        <!-- Tabel Periode -->
        <x-table>
          <x-slot:head>
            <tr>
              <th>Periode &amp; Siklus</th>
              <th>Rentang Evaluasi</th>
              <th>Batas Penilaian</th>
              <th>Indikator Ditugaskan</th>
              <th>Status</th>
              @if (auth()->user()->hasPermission('performance.manage'))
                <th class="text-end">Aksi &amp; Konfigurasi</th>
              @endif
            </tr>
          </x-slot:head>
          @forelse ($periods as $period)
            <tr>
              <td>
                <div class="fw-bold">{{ $period->name }}</div>
                <small class="text-muted">
                  <span class="badge bg-light text-dark border">{{ \App\Models\PerformancePeriod::PERIOD_TYPES[$period->period_type] ?? $period->period_type }}</span>
                  Tahun {{ $period->year }}
                </small>
              </td>
              <td>
                <div class="small">
                  <i class="bi bi-calendar-range text-muted me-1"></i>
                  {{ $period->start_date ? $period->start_date->format('d/m/Y') : '-' }} s/d {{ $period->end_date ? $period->end_date->format('d/m/Y') : '-' }}
                </div>
              </td>
              <td>
                <span class="badge bg-light text-danger border">
                  <i class="bi bi-clock-history me-1"></i>{{ $period->appraisal_due_date ? $period->appraisal_due_date->format('d/m/Y') : '-' }}
                </span>
              </td>
              <td>
                <button type="button" class="btn btn-xs btn-outline-info rounded-pill py-0 px-2" data-bs-toggle="collapse" data-bs-target="#collapseIndicators_{{ $period->id }}">
                  <i class="bi bi-tags me-1"></i> {{ $period->indicators->count() }} Indikator
                </button>
              </td>
              <td>
                @if ($period->status === 'active')
                  <span class="badge bg-success"><i class="bi bi-play-fill me-1"></i> Aktif</span>
                @elseif ($period->status === 'draft')
                  <span class="badge bg-secondary"><i class="bi bi-pencil me-1"></i> Draft</span>
                @else
                  <span class="badge bg-dark"><i class="bi bi-lock me-1"></i> Ditutup</span>
                @endif
              </td>
              @if (auth()->user()->hasPermission('performance.manage'))
                <td class="text-end">
                  <div class="d-inline-flex gap-1">
                    <!-- Update status form -->
                    <form method="POST" action="{{ route('performance.periods.status', $period) }}" class="d-inline">
                      @csrf
                      @method('PATCH')
                      @if ($period->status === 'draft')
                        <input type="hidden" name="status" value="active">
                        <button type="submit" class="btn btn-xs btn-outline-success" title="Buka Periode / Aktifkan">
                          <i class="bi bi-play"></i> Buka
                        </button>
                      @elseif ($period->status === 'active')
                        <input type="hidden" name="status" value="closed">
                        <button type="submit" class="btn btn-xs btn-outline-dark" title="Tutup Periode">
                          <i class="bi bi-lock"></i> Tutup
                        </button>
                      @else
                        <input type="hidden" name="status" value="active">
                        <button type="submit" class="btn btn-xs btn-outline-secondary" title="Buka Kembali">
                          <i class="bi bi-arrow-clockwise"></i> Buka
                        </button>
                      @endif
                    </form>

                    <!-- Kelola Indikator Periode -->
                    <button type="button" class="btn btn-xs btn-outline-primary" data-bs-toggle="collapse" data-bs-target="#collapseAssign_{{ $period->id }}" title="Tugaskan KPI ke Periode Ini">
                      <i class="bi bi-gear"></i> Set KPI
                    </button>
                  </div>
                </td>
              @endif
            </tr>

            <!-- Baris Collapsible: Rincian Indikator Periode -->
            <tr class="collapse bg-light" id="collapseIndicators_{{ $period->id }}">
              <td colspan="{{ auth()->user()->hasPermission('performance.manage') ? '6' : '5' }}" class="p-3">
                <div class="card card-body p-2 border-0 bg-transparent">
                  <h6 class="fw-bold mb-2 small text-uppercase text-muted"><i class="bi bi-info-circle me-1"></i> Daftar Indikator KPI pada Periode {{ $period->name }}:</h6>
                  @if ($period->indicators->isEmpty())
                    <p class="text-muted small mb-0 fst-italic">Belum ada indikator KPI yang ditugaskan ke periode ini.</p>
                  @else
                    <div class="table-responsive">
                      <table class="table table-sm table-bordered bg-white mb-0 small">
                        <thead class="table-light">
                          <tr>
                            <th>Kode</th>
                            <th>Nama Indikator</th>
                            <th>Kategori</th>
                            <th>Target</th>
                            <th>Bobot Periode</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach ($period->indicators as $ind)
                            <tr>
                              <td><code>{{ $ind->code }}</code></td>
                              <td class="fw-semibold">{{ $ind->name }}</td>
                              <td><span class="badge bg-light text-dark border">{{ \App\Models\PerformanceIndicator::CATEGORIES[$ind->category] ?? $ind->category }}</span></td>
                              <td>{{ $ind->pivot->target_value ?? $ind->target_value }}</td>
                              <td class="fw-bold text-primary">{{ $ind->pivot->weight_percentage }}%</td>
                            </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                  @endif
                </div>
              </td>
            </tr>

            <!-- Baris Collapsible: Form Penugasan KPI ke Periode -->
            @if (auth()->user()->hasPermission('performance.manage'))
              <tr class="collapse bg-light border-top border-primary" id="collapseAssign_{{ $period->id }}">
                <td colspan="6" class="p-3">
                  <div class="card card-body p-3 border border-primary rounded-3 shadow-sm">
                    <h6 class="fw-bold text-primary mb-2"><i class="bi bi-sliders me-1"></i> Konfigurasi Indikator KPI untuk: {{ $period->name }}</h6>
                    <p class="small text-muted mb-3">Pilih indikator yang akan digunakan pada evaluasi kinerja periode ini beserta bobot persentase masing-masing.</p>
                    
                    <form method="POST" action="{{ route('performance.periods.assign_indicators', $period) }}">
                      @csrf
                      <div class="table-responsive mb-3">
                        <table class="table table-sm table-hover align-middle mb-0 small">
                          <thead class="table-light">
                            <tr>
                              <th style="width: 40px;">Pilih</th>
                              <th>Kode &amp; Nama Indikator</th>
                              <th>Kategori</th>
                              <th>Target Default</th>
                              <th style="width: 140px;">Bobot (%)</th>
                              <th style="width: 180px;">Target Spesifik</th>
                            </tr>
                          </thead>
                          <tbody>
                            @php
                              $attachedMap = $period->indicators->keyBy('id');
                            @endphp
                            @foreach ($allActiveIndicators as $idx => $ind)
                              @php
                                $isAttached = $attachedMap->has($ind->id);
                                $weightVal = $isAttached ? $attachedMap[$ind->id]->pivot->weight_percentage : $ind->default_weight;
                                $targetVal = $isAttached ? $attachedMap[$ind->id]->pivot->target_value : $ind->target_value;
                              @endphp
                              <tr>
                                <td>
                                  <input type="checkbox" class="form-check-input kpi-check" name="indicators[{{ $idx }}][indicator_id]" value="{{ $ind->id }}" {{ $isAttached ? 'checked' : '' }} id="chk_{{ $period->id }}_{{ $ind->id }}">
                                </td>
                                <td>
                                  <label class="form-check-label fw-semibold" for="chk_{{ $period->id }}_{{ $ind->id }}">
                                    {{ $ind->name }}
                                  </label>
                                  <div><small class="text-muted"><code>{{ $ind->code }}</code> &bull; {{ $ind->department?->name ?? 'Seluruh Departemen' }}</small></div>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ \App\Models\PerformanceIndicator::CATEGORIES[$ind->category] ?? $ind->category }}</span></td>
                                <td>{{ $ind->target_value }} ({{ $ind->measurement_unit }})</td>
                                <td>
                                  <div class="input-group input-group-sm">
                                    <input type="number" name="indicators[{{ $idx }}][weight_percentage]" class="form-control form-control-sm" value="{{ $weightVal }}" min="1" max="100">
                                    <span class="input-group-text">%</span>
                                  </div>
                                </td>
                                <td>
                                  <input type="text" name="indicators[{{ $idx }}][target_value]" class="form-control form-control-sm" value="{{ $targetVal }}" placeholder="Opsional">
                                </td>
                              </tr>
                            @endforeach
                          </tbody>
                        </table>
                      </div>
                      <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Disarankan total bobot indikator mencapai 100%.</small>
                        <div>
                          <button type="button" class="btn btn-sm btn-secondary me-1" data-bs-toggle="collapse" data-bs-target="#collapseAssign_{{ $period->id }}">Batal</button>
                          <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-check2-circle me-1"></i> Simpan Penugasan KPI</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </td>
              </tr>
            @endif
          @empty
            <tr>
              <td colspan="{{ auth()->user()->hasPermission('performance.manage') ? '6' : '5' }}" class="text-center py-4 text-muted">
                <i class="bi bi-calendar-x display-6 d-block mb-2 opacity-50"></i>
                Belum ada data periode evaluasi kinerja.
              </td>
            </tr>
          @endforelse
        </x-table>
      </x-card>
    </div>

    <!-- TAB 2: Katalog Indikator KPI -->
    <div class="tab-pane fade" id="tab-indicators" role="tabpanel" aria-labelledby="indicators-tab">
      <x-card title="Katalog Master Indikator Kinerja &amp; Kompetensi (KPI)">
        <x-slot:actions>
          @if (auth()->user()->hasPermission('performance.manage'))
            <button type="button" class="btn btn-sm btn-primary fw-semibold" data-bs-toggle="collapse" data-bs-target="#collapseAddIndicator">
              <i class="bi bi-plus-circle me-1"></i> Tambah Indikator Baru
            </button>
          @endif
        </x-slot:actions>

        <!-- Form Tambah Indikator (Collapsible) -->
        @if (auth()->user()->hasPermission('performance.manage'))
          <div class="collapse mb-4 {{ $errors->has('code') || $errors->has('default_weight') ? 'show' : '' }}" id="collapseAddIndicator">
            <div class="card card-body bg-light border border-primary p-3 rounded-3 shadow-sm">
              <h6 class="fw-bold text-primary mb-3"><i class="bi bi-plus-square me-1"></i> Form Penambahan Master Indikator KPI</h6>
              <form method="POST" action="{{ route('performance.indicators.store') }}">
                @csrf
                <div class="row g-3">
                  <div class="col-md-3">
                    <x-form-field label="Kode Indikator" name="code" placeholder="misal: KPI-IT-01" required />
                  </div>
                  <div class="col-md-5">
                    <x-form-field label="Nama Indikator Kinerja" name="name" placeholder="Pencapaian SLA Resolusi Masalah" required />
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-semibold">Kategori Indikator <span class="text-danger">*</span></label>
                    <select name="category" class="form-select" required>
                      <option value="functional">Teknis / Fungsional Departemen</option>
                      <option value="core">Kompetensi Inti Perusahaan</option>
                      <option value="behavioral">Perilaku Kerja &amp; Integritas</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-semibold">Departemen Target (Opsional)</label>
                    <select name="department_id" class="form-select">
                      <option value="">Semua Departemen (Umum)</option>
                      @foreach ($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }} ({{ $dept->code }})</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label small fw-semibold">Unit Pengukuran <span class="text-danger">*</span></label>
                    <select name="measurement_unit" class="form-select" required>
                      <option value="percentage">Persentase (%)</option>
                      <option value="numeric">Angka Numerik</option>
                      <option value="rating_scale">Skala Nilai 1 - 5</option>
                      <option value="currency">Nilai Finansial (IDR)</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <x-form-field label="Target Nilai Default" name="target_value" placeholder="misal: 95% atau 4.0" required />
                  </div>
                  <div class="col-md-2">
                    <x-form-field label="Bobot Default (%)" name="default_weight" type="number" value="20" required />
                  </div>
                  <div class="col-12">
                    <x-form-field label="Deskripsi / Definisi Pengukuran" name="description" placeholder="Penjelasan cara pengukuran atau kriteria pemenuhan target..." />
                  </div>
                </div>
                <div class="text-end mt-3">
                  <button type="button" class="btn btn-sm btn-secondary me-1" data-bs-toggle="collapse" data-bs-target="#collapseAddIndicator">Batal</button>
                  <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-save me-1"></i> Simpan Indikator</button>
                </div>
              </form>
            </div>
          </div>
        @endif

        <!-- Filter Indikator -->
        <form method="GET" action="{{ route('performance.periods.index') }}" class="row g-2 mb-3 bg-body-tertiary p-2 rounded-2">
          <div class="col-md-4">
            <input type="text" name="ind_search" class="form-control form-control-sm" placeholder="Cari kode atau nama indikator..." value="{{ request('ind_search') }}">
          </div>
          <div class="col-md-3">
            <select name="ind_category" class="form-select form-select-sm">
              <option value="">Semua Kategori</option>
              <option value="functional" {{ request('ind_category') === 'functional' ? 'selected' : '' }}>Fungsional Departemen</option>
              <option value="core" {{ request('ind_category') === 'core' ? 'selected' : '' }}>Kompetensi Inti</option>
              <option value="behavioral" {{ request('ind_category') === 'behavioral' ? 'selected' : '' }}>Perilaku &amp; Integritas</option>
            </select>
          </div>
          <div class="col-md-3">
            <select name="ind_department_id" class="form-select form-select-sm">
              <option value="">Semua Departemen</option>
              @foreach ($departments as $dept)
                <option value="{{ $dept->id }}" {{ request('ind_department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-outline-primary w-100"><i class="bi bi-filter"></i> Filter</button>
            <a href="{{ route('performance.periods.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
          </div>
        </form>

        <!-- Tabel Indikator -->
        <x-table>
          <x-slot:head>
            <tr>
              <th>Kode &amp; Indikator</th>
              <th>Kategori</th>
              <th>Departemen / Lingkup</th>
              <th>Target &amp; Unit</th>
              <th>Bobot Default</th>
              <th>Status</th>
              @if (auth()->user()->hasPermission('performance.manage'))
                <th class="text-end">Aksi</th>
              @endif
            </tr>
          </x-slot:head>
          @forelse ($indicators as $ind)
            <tr>
              <td>
                <div class="fw-semibold">{{ $ind->name }}</div>
                <small class="text-muted"><code>{{ $ind->code }}</code></small>
                @if ($ind->description)
                  <div class="small text-muted fst-italic mt-1">{{ Str::limit($ind->description, 60) }}</div>
                @endif
              </td>
              <td>
                @if ($ind->category === 'core')
                  <span class="badge bg-primary-subtle text-primary border border-primary">Kompetensi Inti</span>
                @elseif ($ind->category === 'behavioral')
                  <span class="badge bg-warning-subtle text-warning-emphasis border border-warning">Perilaku &amp; Integritas</span>
                @else
                  <span class="badge bg-info-subtle text-info-emphasis border border-info">Teknis Fungsional</span>
                @endif
              </td>
              <td>
                <span class="badge bg-light text-dark border">
                  {{ $ind->department?->name ?? 'Seluruh Perusahaan (Umum)' }}
                </span>
              </td>
              <td>
                <span class="fw-bold">{{ $ind->target_value }}</span>
                <small class="text-muted d-block">{{ \App\Models\PerformanceIndicator::UNITS[$ind->measurement_unit] ?? $ind->measurement_unit }}</small>
              </td>
              <td>
                <span class="fw-bold text-primary">{{ $ind->default_weight }}%</span>
              </td>
              <td>
                @if ($ind->is_active)
                  <span class="badge bg-success">Aktif</span>
                @else
                  <span class="badge bg-secondary">Non-Aktif</span>
                @endif
              </td>
              @if (auth()->user()->hasPermission('performance.manage'))
                <td class="text-end">
                  <form method="POST" action="{{ route('performance.indicators.toggle', $ind) }}" class="d-inline">
                    @csrf
                    @method('PATCH')
                    @if ($ind->is_active)
                      <button type="submit" class="btn btn-xs btn-outline-danger" title="Nonaktifkan Indikator">
                        <i class="bi bi-x-circle"></i> Nonaktifkan
                      </button>
                    @else
                      <button type="submit" class="btn btn-xs btn-outline-success" title="Aktifkan Indikator">
                        <i class="bi bi-check-circle"></i> Aktifkan
                      </button>
                    @endif
                  </form>
                </td>
              @endif
            </tr>
          @empty
            <tr>
              <td colspan="{{ auth()->user()->hasPermission('performance.manage') ? '7' : '6' }}" class="text-center py-4 text-muted">
                <i class="bi bi-card-checklist display-6 d-block mb-2 opacity-50"></i>
                Belum ada data indikator KPI.
              </td>
            </tr>
          @endforelse
        </x-table>
      </x-card>
    </div>
  </div>
@endsection
