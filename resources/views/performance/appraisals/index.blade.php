@extends('layouts.app')

@section('title', 'Penilaian Kinerja Pegawai — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Penilaian Kinerja Pegawai" :items="[['label' => 'Kinerja (Performance)'], ['label' => 'Penilaian Kinerja']]" />
@endsection

@section('content')
  <!-- Metrik Statistik -->
  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-primary text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Total Evaluasi</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_appraisals'] }}</div>
          </div>
          <i class="bi bi-file-earmark-person display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Lembar penilaian terdaftar</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-info text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Self Review</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['self_completed'] }}</div>
          </div>
          <i class="bi bi-person-check display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Telah mengisi evaluasi mandiri</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-success text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Final Selesai</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['final_completed'] }}</div>
          </div>
          <i class="bi bi-check2-circle display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Penilaian terkunci &amp; selesai</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-warning text-dark p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-dark fw-semibold text-uppercase opacity-75">Rata-rata Skor Final</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['avg_score'] }}</div>
          </div>
          <i class="bi bi-trophy display-5 opacity-50"></i>
        </div>
        <small class="mt-2 text-dark opacity-75">Skala 0 - 100 poin</small>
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

  <x-card title="Daftar Evaluasi Kinerja Pegawai">
    <x-slot:actions>
      @if (auth()->user()->hasPermission('performance.manage'))
        <button type="button" class="btn btn-sm btn-primary fw-semibold" data-bs-toggle="collapse" data-bs-target="#collapseGenerateBatch">
          <i class="bi bi-magic me-1"></i> Generate Penilaian Massal
        </button>
      @endif
    </x-slot:actions>

    <!-- Collapsible Form: Generate Penilaian Massal -->
    @if (auth()->user()->hasPermission('performance.manage'))
      <div class="collapse mb-4 {{ $errors->has('performance_period_id') ? 'show' : '' }}" id="collapseGenerateBatch">
        <div class="card card-body bg-light border border-primary p-3 rounded-3 shadow-sm">
          <h6 class="fw-bold text-primary mb-2"><i class="bi bi-people me-1"></i> Generate Lembar Penilaian Kinerja Otomatis</h6>
          <p class="small text-muted mb-3">Sistem akan membuat lembar evaluasi (appraisal) bagi pegawai aktif yang belum terdaftar pada periode terpilih, beserta salinan indikator KPI yang telah dikonfigurasi.</p>
          <form method="POST" action="{{ route('performance.appraisals.generate_batch') }}">
            @csrf
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Pilih Periode Penilaian <span class="text-danger">*</span></label>
                <select name="performance_period_id" class="form-select" required>
                  <option value="">-- Pilih Periode --</option>
                  @foreach ($periods as $p)
                    <option value="{{ $p->id }}" {{ $selectedPeriodId == $p->id ? 'selected' : '' }}>
                      {{ $p->name }} ({{ \App\Models\PerformancePeriod::STATUSES[$p->status] ?? $p->status }})
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Departemen Target (Opsional)</label>
                <select name="department_id" class="form-select">
                  <option value="">Seluruh Departemen (Semua Pegawai)</option>
                  @foreach ($departments as $d)
                    <option value="{{ $d->id }}">{{ $d->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-lightning-charge me-1"></i> Generate</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    @endif

    <!-- Form Filter Pencarian -->
    <form method="GET" action="{{ route('performance.appraisals.index') }}" class="row g-2 mb-3 bg-body-tertiary p-2 rounded-2">
      <div class="col-md-3">
        <select name="period_id" class="form-select form-select-sm">
          <option value="">Semua Periode</option>
          @foreach ($periods as $p)
            <option value="{{ $p->id }}" {{ $selectedPeriodId == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <select name="department_id" class="form-select form-select-sm">
          <option value="">Semua Departemen</option>
          @foreach ($departments as $d)
            <option value="{{ $d->id }}" {{ request('department_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <select name="status" class="form-select form-select-sm">
          <option value="">Semua Status</option>
          <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft / Belum Diisi</option>
          <option value="self_review" {{ request('status') === 'self_review' ? 'selected' : '' }}>Self Review Selesai</option>
          <option value="manager_review" {{ request('status') === 'manager_review' ? 'selected' : '' }}>Review Atasan Selesai</option>
          <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Final / Selesai</option>
        </select>
      </div>
      <div class="col-md-2">
        <select name="grade" class="form-select form-select-sm">
          <option value="">Semua Grade</option>
          <option value="A" {{ request('grade') === 'A' ? 'selected' : '' }}>Grade A (Sangat Baik)</option>
          <option value="B" {{ request('grade') === 'B' ? 'selected' : '' }}>Grade B (Baik)</option>
          <option value="C" {{ request('grade') === 'C' ? 'selected' : '' }}>Grade C (Cukup)</option>
          <option value="D" {{ request('grade') === 'D' ? 'selected' : '' }}>Grade D (Kurang)</option>
        </select>
      </div>
      <div class="col-md-2">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Nama / NIP pegawai..." value="{{ request('search') }}">
      </div>
      <div class="col-md-1 d-flex gap-1">
        <button type="submit" class="btn btn-sm btn-outline-primary w-100" title="Terapkan Filter"><i class="bi bi-filter"></i></button>
        <a href="{{ route('performance.appraisals.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filter"><i class="bi bi-arrow-counterclockwise"></i></a>
      </div>
    </form>

    <!-- Tabel Penilaian -->
    <x-table>
      <x-slot:head>
        <tr>
          <th>Pegawai &amp; NIP</th>
          <th>Departemen &amp; Jabatan</th>
          <th>Periode Evaluasi</th>
          <th>Atasan / Evaluator</th>
          <th class="text-center">Self Score</th>
          <th class="text-center">Skor Akhir &amp; Grade</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </x-slot:head>
      @forelse ($appraisals as $appraisal)
        <tr>
          <td>
            <div class="fw-bold">{{ $appraisal->employee->full_name }}</div>
            <small class="text-muted"><code>{{ $appraisal->employee->employee_number }}</code></small>
          </td>
          <td>
            <div class="small fw-semibold">{{ $appraisal->employee->department?->name ?? '-' }}</div>
            <small class="text-muted">{{ $appraisal->employee->position?->name ?? '-' }}</small>
          </td>
          <td>
            <div class="small fw-semibold">{{ $appraisal->period->name }}</div>
            <small class="text-muted">Tahun {{ $appraisal->period->year }}</small>
          </td>
          <td>
            @if ($appraisal->evaluator)
              <div class="small">{{ $appraisal->evaluator->full_name }}</div>
              <small class="text-muted">{{ $appraisal->evaluator->position?->name ?? 'Atasan Langsung' }}</small>
            @else
              <span class="text-muted small fst-italic">Belum ditentukan</span>
            @endif
          </td>
          <td class="text-center">
            @if ($appraisal->self_rating)
              <span class="badge bg-light text-dark border font-monospace">{{ number_format($appraisal->self_rating, 2) }} / 5.0</span>
            @else
              <span class="text-muted small">-</span>
            @endif
          </td>
          <td class="text-center">
            @if ($appraisal->final_score !== null)
              <div class="fw-bold fs-6 font-monospace">{{ number_format($appraisal->final_score, 1) }}</div>
              @php
                $gradeBadge = \App\Models\PerformanceAppraisal::GRADES[$appraisal->final_grade]['badge'] ?? 'secondary';
              @endphp
              <span class="badge bg-{{ $gradeBadge }} px-2 py-0">Grade {{ $appraisal->final_grade }}</span>
            @else
              <span class="text-muted small fst-italic">Belum final</span>
            @endif
          </td>
          <td>
            @if ($appraisal->status === 'completed')
              <span class="badge bg-success"><i class="bi bi-check2 me-1"></i> Selesai</span>
            @elseif ($appraisal->status === 'manager_review')
              <span class="badge bg-primary"><i class="bi bi-clock me-1"></i> Review Atasan</span>
            @elseif ($appraisal->status === 'self_review')
              <span class="badge bg-info text-dark"><i class="bi bi-pencil me-1"></i> Self Review</span>
            @else
              <span class="badge bg-secondary"><i class="bi bi-dash me-1"></i> Draft</span>
            @endif
          </td>
          <td class="text-end">
            <a href="{{ route('performance.appraisals.show', $appraisal) }}" class="btn btn-sm btn-outline-primary px-3">
              <i class="bi bi-eye me-1"></i> Buka Evaluasi
            </a>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="8" class="text-center py-4 text-muted">
            <i class="bi bi-file-earmark-x display-6 d-block mb-2 opacity-50"></i>
            Tidak ada lembar penilaian kinerja yang sesuai filter.
          </td>
        </tr>
      @endforelse
    </x-table>

    <!-- Pagination -->
    <div class="mt-3">
      {{ $appraisals->links() }}
    </div>
  </x-card>
@endsection
