@extends('layouts.app')

@section('title', 'Lembar Penilaian Kinerja — ' . $appraisal->employee->full_name)

@section('page_header')
  <x-breadcrumb title="Lembar Evaluasi Kinerja" :items="[['label' => 'Kinerja (Performance)'], ['label' => 'Penilaian Kinerja', 'url' => route('performance.appraisals.index')], ['label' => $appraisal->employee->full_name]]" />
@endsection

@section('content')
  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
      <i class="bi bi-exclamation-triangle-fill me-2"></i> <strong>Perhatian:</strong>
      <ul class="mb-0 mt-1">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <!-- Kartu Profil & Ringkasan Skor -->
  <div class="row g-3 mb-4">
    <!-- Kolom Kiri: Data Pegawai & Periode -->
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm rounded-3 p-3 h-100 bg-white">
        <div class="d-flex align-items-center mb-3">
          <div class="rounded-circle bg-primary-subtle text-primary p-3 me-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
            <i class="bi bi-person-badge fs-2"></i>
          </div>
          <div>
            <h4 class="fw-bold mb-1">{{ $appraisal->employee->full_name }}</h4>
            <div class="text-muted small">
              <code>{{ $appraisal->employee->employee_number }}</code> &bull; 
              {{ $appraisal->employee->position?->name ?? 'Staf' }} &bull; 
              <span class="badge bg-light text-dark border">{{ $appraisal->employee->department?->name ?? '-' }}</span>
            </div>
          </div>
        </div>
        <hr class="my-2">
        <div class="row g-2 small pt-2">
          <div class="col-sm-6">
            <span class="text-muted">Periode Evaluasi:</span>
            <div class="fw-semibold">{{ $appraisal->period->name }} (Tahun {{ $appraisal->period->year }})</div>
          </div>
          <div class="col-sm-6">
            <span class="text-muted">Batas Akhir (Due Date):</span>
            <div class="fw-semibold text-danger">
              <i class="bi bi-calendar-check me-1"></i>{{ $appraisal->period->appraisal_due_date ? $appraisal->period->appraisal_due_date->format('d F Y') : '-' }}
            </div>
          </div>
          <div class="col-sm-6">
            <span class="text-muted">Atasan Langsung / Evaluator:</span>
            <div class="fw-semibold">{{ $appraisal->evaluator?->full_name ?? 'Belum ditentukan' }}</div>
          </div>
          <div class="col-sm-6">
            <span class="text-muted">Status Lembar Evaluasi:</span>
            <div>
              @if ($appraisal->status === 'completed')
                <span class="badge bg-success"><i class="bi bi-check2-circle me-1"></i> Final / Selesai</span>
              @elseif ($appraisal->status === 'manager_review')
                <span class="badge bg-primary"><i class="bi bi-clock me-1"></i> Review Atasan Selesai</span>
              @elseif ($appraisal->status === 'self_review')
                <span class="badge bg-info text-dark"><i class="bi bi-person-check me-1"></i> Self Review Selesai</span>
              @else
                <span class="badge bg-secondary"><i class="bi bi-pencil me-1"></i> Draft / Belum Diisi</span>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Kolom Kanan: Kartu Hasil Akhir -->
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm rounded-3 p-3 h-100 bg-light text-center d-flex flex-column justify-content-center">
        <div class="text-muted small fw-semibold text-uppercase">Hasil Penilaian Kinerja</div>
        @if ($appraisal->final_score !== null)
          <div class="display-4 fw-bold text-primary my-2">{{ number_format($appraisal->final_score, 1) }}</div>
          @php
            $gradeInfo = \App\Models\PerformanceAppraisal::GRADES[$appraisal->final_grade] ?? ['label' => 'Grade ' . $appraisal->final_grade, 'badge' => 'secondary', 'desc' => ''];
          @endphp
          <div>
            <span class="badge bg-{{ $gradeInfo['badge'] }} fs-6 px-3 py-1">{{ $gradeInfo['label'] }}</span>
          </div>
          <small class="text-muted mt-2">{{ $gradeInfo['desc'] }}</small>
        @else
          <div class="text-muted py-3">
            <i class="bi bi-hourglass-split display-5 d-block mb-2 opacity-50"></i>
            <span class="small">Penilaian belum difinalisasi oleh atasan</span>
          </div>
        @endif
        <div class="d-flex justify-content-around mt-3 pt-2 border-top small">
          <div>
            <span class="text-muted d-block">Self Rating</span>
            <span class="fw-bold">{{ $appraisal->self_rating ? number_format($appraisal->self_rating, 2) . ' / 5' : '-' }}</span>
          </div>
          <div>
            <span class="text-muted d-block">Manager Rating</span>
            <span class="fw-bold">{{ $appraisal->manager_rating ? number_format($appraisal->manager_rating, 2) . ' / 5' : '-' }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Rincian Indikator KPI & Skor -->
  <x-card title="Rincian Indikator KPI & Bobot Penilaian" class="mb-4">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0 small">
        <thead class="table-light">
          <tr>
            <th>Kode</th>
            <th>Indikator Kinerja &amp; Kompetensi</th>
            <th>Kategori</th>
            <th>Target</th>
            <th class="text-center">Bobot</th>
            <th>Realisasi (Actual)</th>
            <th class="text-center">Nilai Mandiri (1-5)</th>
            <th class="text-center">Nilai Atasan (1-5)</th>
            <th class="text-center">Skor Tertimbang</th>
          </tr>
        </thead>
        <tbody>
          @php
            $totalWeight = 0;
            $totalWeightedScore = 0;
          @endphp
          @foreach ($appraisal->items as $item)
            @php
              $totalWeight += $item->weight_percentage;
              $totalWeightedScore += $item->weighted_score ?? 0;
            @endphp
            <tr>
              <td><code>{{ $item->indicator->code }}</code></td>
              <td>
                <div class="fw-bold">{{ $item->indicator->name }}</div>
                @if ($item->self_notes)
                  <small class="text-muted d-block mt-1">
                    <strong>Catatan Pegawai:</strong> {{ $item->self_notes }}
                  </small>
                @endif
                @if ($item->manager_notes)
                  <small class="text-primary d-block mt-1">
                    <strong>Catatan Atasan:</strong> {{ $item->manager_notes }}
                  </small>
                @endif
              </td>
              <td>
                <span class="badge bg-light text-dark border">
                  {{ \App\Models\PerformanceIndicator::CATEGORIES[$item->indicator->category] ?? $item->indicator->category }}
                </span>
              </td>
              <td><span class="badge bg-info-subtle text-info-emphasis border border-info">{{ $item->target_value ?? $item->indicator->target_value }}</span></td>
              <td class="text-center fw-bold">{{ $item->weight_percentage }}%</td>
              <td>
                @if ($item->actual_value)
                  <span class="fw-semibold text-success">{{ $item->actual_value }}</span>
                @else
                  <span class="text-muted fst-italic">-</span>
                @endif
              </td>
              <td class="text-center">
                @if ($item->self_score !== null)
                  <span class="badge bg-light text-dark border font-monospace">{{ number_format($item->self_score, 1) }}</span>
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>
              <td class="text-center">
                @if ($item->manager_score !== null)
                  <span class="badge bg-primary font-monospace">{{ number_format($item->manager_score, 1) }}</span>
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>
              <td class="text-center fw-bold text-primary">
                {{ $item->weighted_score !== null ? number_format($item->weighted_score, 2) : '-' }}
              </td>
            </tr>
          @endforeach
        </tbody>
        <tfoot class="table-light fw-bold">
          <tr>
            <td colspan="4" class="text-end">Total Akumulasi:</td>
            <td class="text-center">{{ $totalWeight }}%</td>
            <td colspan="3" class="text-end">Total Skor Tertimbang:</td>
            <td class="text-center text-primary fs-6">{{ $totalWeightedScore > 0 ? number_format($totalWeightedScore, 2) : '-' }}</td>
          </tr>
        </tfoot>
      </table>
    </div>
  </x-card>

  <!-- Bagian Formulir: Self Assessment & Penilaian Atasan -->
  <div class="row g-4">
    <!-- Formulir Self-Assessment Pegawai -->
    @php
      $canFillSelf = (auth()->user()->employee?->id === $appraisal->employee_id || auth()->user()->hasPermission('performance.manage')) && $appraisal->status !== 'completed';
    @endphp
    <div class="col-lg-6">
      <x-card title="1. Evaluasi Mandiri (Self-Assessment)">
        @if ($appraisal->self_summary)
          <div class="mb-3 bg-light p-3 rounded-2 border">
            <h6 class="fw-bold small text-muted text-uppercase mb-1"><i class="bi bi-chat-left-quote me-1"></i> Ringkasan Pencapaian Diri:</h6>
            <p class="small mb-0">{{ $appraisal->self_summary }}</p>
            @if ($appraisal->self_submitted_at)
              <small class="text-muted d-block mt-2 fst-italic">Diserahkan pada: {{ $appraisal->self_submitted_at->format('d/m/Y H:i') }}</small>
            @endif
          </div>
        @endif

        @if ($canFillSelf)
          <form method="POST" action="{{ route('performance.appraisals.self_assessment', $appraisal) }}">
            @csrf
            <h6 class="fw-bold text-primary mb-2 small text-uppercase">Input Realisasi &amp; Nilai Mandiri:</h6>
            <div class="table-responsive mb-3">
              <table class="table table-sm table-bordered align-middle small bg-white mb-0">
                <thead class="table-light">
                  <tr>
                    <th>Indikator</th>
                    <th style="width: 120px;">Realisasi</th>
                    <th style="width: 100px;">Nilai (1-5)</th>
                    <th>Catatan Pembuktian</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($appraisal->items as $idx => $item)
                    <tr>
                      <td>
                        <input type="hidden" name="items[{{ $idx }}][id]" value="{{ $item->id }}">
                        <div class="fw-semibold">{{ $item->indicator->name }}</div>
                        <small class="text-muted">Target: {{ $item->target_value ?? $item->indicator->target_value }} ({{ $item->weight_percentage }}%)</small>
                      </td>
                      <td>
                        <input type="text" name="items[{{ $idx }}][actual_value]" class="form-control form-control-sm" value="{{ old("items.{$idx}.actual_value", $item->actual_value) }}" placeholder="e.g. 98%">
                      </td>
                      <td>
                        <input type="number" step="0.1" min="1" max="5" name="items[{{ $idx }}][self_score]" class="form-control form-control-sm text-center" value="{{ old("items.{$idx}.self_score", $item->self_score ?? 4.0) }}" required>
                      </td>
                      <td>
                        <input type="text" name="items[{{ $idx }}][self_notes]" class="form-control form-control-sm" value="{{ old("items.{$idx}.self_notes", $item->self_notes) }}" placeholder="Catatan bukti kerja...">
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>

            <div class="mb-3">
              <label class="form-label small fw-semibold">Ringkasan Pencapaian &amp; Kendala Selama Periode:</label>
              <textarea name="self_summary" class="form-control form-control-sm" rows="3" placeholder="Tuliskan ulasan ringkas mengenai pencapaian utama dan hambatan yang dihadapi...">{{ old('self_summary', $appraisal->self_summary) }}</textarea>
            </div>

            <div class="text-end">
              <button type="submit" class="btn btn-sm btn-primary">
                <i class="bi bi-send me-1"></i> Simpan &amp; Kirim Self-Assessment
              </button>
            </div>
          </form>
        @else
          <p class="small text-muted mb-0 fst-italic">
            <i class="bi bi-lock me-1"></i> Formulir self-assessment terkunci / hanya dapat diisi oleh pegawai yang bersangkutan sebelum evaluasi difinalkan.
          </p>
        @endif
      </x-card>
    </div>

    <!-- Formulir Penilaian Atasan / Evaluator -->
    @php
      $canFillManager = (auth()->user()->employee?->id === $appraisal->evaluator_employee_id || auth()->user()->hasPermission('performance.manage')) && $appraisal->status !== 'completed';
    @endphp
    <div class="col-lg-6">
      <x-card title="2. Evaluasi Atasan Langsung (Manager Review)">
        @if ($appraisal->manager_summary || $appraisal->strengths || $appraisal->improvements)
          <div class="mb-3 bg-light p-3 rounded-2 border">
            @if ($appraisal->manager_summary)
              <h6 class="fw-bold small text-primary text-uppercase mb-1"><i class="bi bi-chat-square-text me-1"></i> Kesimpulan Ulasan Atasan:</h6>
              <p class="small mb-2">{{ $appraisal->manager_summary }}</p>
            @endif
            @if ($appraisal->strengths)
              <h6 class="fw-bold small text-success text-uppercase mb-1"><i class="bi bi-hand-thumbs-up me-1"></i> Kelebihan &amp; Poin Unggul:</h6>
              <p class="small mb-2">{{ $appraisal->strengths }}</p>
            @endif
            @if ($appraisal->improvements)
              <h6 class="fw-bold small text-warning-emphasis text-uppercase mb-1"><i class="bi bi-lightning me-1"></i> Area Peningkatan &amp; Training:</h6>
              <p class="small mb-2">{{ $appraisal->improvements }}</p>
            @endif
            @if ($appraisal->completed_at)
              <small class="text-muted d-block mt-2 fst-italic">Difinalisasi pada: {{ $appraisal->completed_at->format('d/m/Y H:i') }}</small>
            @endif
          </div>
        @endif

        @if ($canFillManager)
          <form method="POST" action="{{ route('performance.appraisals.manager_evaluation', $appraisal) }}">
            @csrf
            <h6 class="fw-bold text-primary mb-2 small text-uppercase">Input Nilai &amp; Catatan Evaluator:</h6>
            <div class="table-responsive mb-3">
              <table class="table table-sm table-bordered align-middle small bg-white mb-0">
                <thead class="table-light">
                  <tr>
                    <th>Indikator</th>
                    <th style="width: 100px;">Nilai (1-5)</th>
                    <th>Catatan Review Atasan</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($appraisal->items as $idx => $item)
                    <tr>
                      <td>
                        <input type="hidden" name="items[{{ $idx }}][id]" value="{{ $item->id }}">
                        <div class="fw-semibold">{{ $item->indicator->name }}</div>
                        <small class="text-muted">Target: {{ $item->target_value ?? $item->indicator->target_value }} &bull; Nilai Diri: {{ $item->self_score ? number_format($item->self_score, 1) : '-' }}</small>
                      </td>
                      <td>
                        <input type="number" step="0.1" min="1" max="5" name="items[{{ $idx }}][manager_score]" class="form-control form-control-sm text-center" value="{{ old("items.{$idx}.manager_score", $item->manager_score ?? 4.0) }}" required>
                      </td>
                      <td>
                        <input type="text" name="items[{{ $idx }}][manager_notes]" class="form-control form-control-sm" value="{{ old("items.{$idx}.manager_notes", $item->manager_notes) }}" placeholder="Catatan atasan...">
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>

            <div class="row g-2 mb-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Kelebihan / Poin Positif (Strengths):</label>
                <textarea name="strengths" class="form-control form-control-sm" rows="2" placeholder="Sikap kerja, inisiatif, atau kontribusi menonjol...">{{ old('strengths', $appraisal->strengths) }}</textarea>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Area Perbaikan &amp; Training (Improvements):</label>
                <textarea name="improvements" class="form-control form-control-sm" rows="2" placeholder="Kompetensi yang perlu ditingkatkan...">{{ old('improvements', $appraisal->improvements) }}</textarea>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Kesimpulan &amp; Ulasan Atasan (Summary):</label>
                <textarea name="manager_summary" class="form-control form-control-sm" rows="2" placeholder="Ringkasan pertimbangan skor dan evaluasi umum...">{{ old('manager_summary', $appraisal->manager_summary) }}</textarea>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Status Aksi Penilaian:</label>
                <select name="status" class="form-select form-select-sm">
                  <option value="completed" selected>Selesaikan &amp; Kunci Penilaian (Final / Completed)</option>
                  <option value="manager_review">Simpan Sementara (Review Atasan Sedang Berjalan)</option>
                </select>
              </div>
            </div>

            <div class="text-end">
              <button type="submit" class="btn btn-sm btn-success">
                <i class="bi bi-check2-circle me-1"></i> Simpan Evaluasi Atasan
              </button>
            </div>
          </form>
        @else
          <p class="small text-muted mb-0 fst-italic">
            <i class="bi bi-lock me-1"></i> Penilaian atasan telah difinalkan atau hanya dapat diakses oleh atasan langsung / HR Manager.
          </p>
        @endif
      </x-card>
    </div>
  </div>
@endsection
