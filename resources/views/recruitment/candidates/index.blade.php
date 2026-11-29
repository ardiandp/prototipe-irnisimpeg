@extends('layouts.app')

@section('title', 'Kandidat & Pipeline Rekrutmen — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Pipeline Rekrutmen" :items="[['label' => 'Rekrutmen', 'url' => route('recruitment.index')], ['label' => 'Kandidat & Pipeline']]" />
@endsection

@section('content')
  <div class="row mb-4">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-3">
          <form method="GET" action="{{ route('recruitment.candidates.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
              <label class="form-label small text-muted mb-1">Filter Lowongan</label>
              <select name="vacancy_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Lowongan Pekerjaan --</option>
                @foreach ($vacancies as $vac)
                  <option value="{{ $vac->id }}" @selected((string)$selectedVacancyId === (string)$vac->id)>
                    {{ $vac->code }} - {{ $vac->title }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label small text-muted mb-1">Filter Tahapan (Stage)</label>
              <select name="stage" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Tahapan --</option>
                @foreach (\App\Models\Candidate::STAGES as $stageKey => $stageLabel)
                  <option value="{{ $stageKey }}" @selected($selectedStage === $stageKey)>
                    {{ $stageLabel }} ({{ $stageCounts[$stageKey] ?? 0 }})
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 text-md-end mt-md-4">
              <a href="{{ route('recruitment.candidates.index') }}" class="btn btn-sm btn-outline-secondary me-1">Reset</a>
              @if (auth()->user()->hasPermission('recruitment.manage'))
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#collapseAddCandidate">
                  <i class="bi bi-person-plus me-1"></i> Tambah Kandidat
                </button>
              @endif
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  @if (auth()->user()->hasPermission('recruitment.manage'))
    <div class="collapse mb-4" id="collapseAddCandidate">
      <x-card title="Pendaftaran Pelamar / Kandidat Baru" variant="primary">
        <form method="POST" action="{{ route('recruitment.candidates.store') }}">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Pilih Lowongan <span class="text-danger">*</span></label>
              <select name="job_vacancy_id" class="form-select" required>
                <option value="">-- Pilih Lowongan --</option>
                @foreach ($vacancies as $vac)
                  <option value="{{ $vac->id }}" @selected((string)$selectedVacancyId === (string)$vac->id)>
                    {{ $vac->code }} - {{ $vac->title }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <x-form-field label="Nama Lengkap Pelamar" name="name" required placeholder="misal: Rian Pratama" />
            </div>
            <div class="col-md-4">
              <x-form-field label="Email" name="email" type="email" required placeholder="rian@example.com" />
            </div>
            <div class="col-md-4">
              <x-form-field label="No. Telepon / WhatsApp" name="phone" placeholder="081234567890" />
            </div>
            <div class="col-md-4">
              <label class="form-label">Sumber Pelamar (Source)</label>
              <select name="source" class="form-select">
                <option value="Career Site">Career Site</option>
                <option value="LinkedIn">LinkedIn</option>
                <option value="JobStreet">JobStreet</option>
                <option value="Referral Internal">Referral Internal</option>
                <option value="Headhunter">Headhunter</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Tahapan Awal (Stage)</label>
              <select name="stage" class="form-select">
                @foreach (\App\Models\Candidate::STAGES as $stageKey => $stageLabel)
                  <option value="{{ $stageKey }}" @selected($stageKey === 'applied')>{{ $stageLabel }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <x-form-field label="Ekspektasi Gaji" name="expected_salary" placeholder="Rp 8.000.000" />
            </div>
            <div class="col-md-4">
              <label class="form-label">Rating Awal (1 - 5 Bintang)</label>
              <select name="rating" class="form-select">
                <option value="">Belum dinilai</option>
                <option value="5">⭐⭐⭐⭐⭐ (5 - Sangat Direkomendasikan)</option>
                <option value="4">⭐⭐⭐⭐ (4 - Kompeten)</option>
                <option value="3">⭐⭐⭐ (3 - Cukup Memenuhi)</option>
                <option value="2">⭐⭐ (2 - Kurang Sesuai)</option>
                <option value="1">⭐ (1 - Tidak Memenuhi)</option>
              </select>
            </div>
            <div class="col-12">
              <x-form-field label="Catatan / Ringkasan Kualifikasi" name="notes" type="textarea" placeholder="Catatan pengalaman, portofolio, atau keahlian utama pelamar..." />
            </div>
          </div>
          <div class="text-end mt-3">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-save me-1"></i> Simpan Kandidat
            </button>
          </div>
        </form>
      </x-card>
    </div>
  @endif

  <!-- Stage Pipeline Counters -->
  <div class="row g-2 mb-4">
    @php
      $badgeThemes = [
        'applied' => 'bg-secondary',
        'screening' => 'bg-info',
        'interview' => 'bg-primary',
        'offered' => 'bg-warning text-dark',
        'hired' => 'bg-success',
        'rejected' => 'bg-danger',
      ];
    @endphp
    @foreach (\App\Models\Candidate::STAGES as $stageKey => $stageLabel)
      <div class="col-6 col-md-4 col-lg-2">
        <a href="{{ route('recruitment.candidates.index', array_merge(request()->query(), ['stage' => $stageKey])) }}" class="text-decoration-none">
          <div class="card text-center border-0 shadow-sm py-2 px-1 {{ $selectedStage === $stageKey ? 'ring ring-primary' : '' }}">
            <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.75rem;">{{ $stageLabel }}</small>
            <div class="fs-4 fw-bold mt-1">
              <span class="badge {{ $badgeThemes[$stageKey] ?? 'bg-secondary' }} rounded-pill">
                {{ $stageCounts[$stageKey] ?? 0 }}
              </span>
            </div>
          </div>
        </a>
      </div>
    @endforeach
  </div>

  <!-- Candidates Table / List -->
  <x-card title="Daftar Pelamar di Pipeline Rekrutmen">
    <x-table>
      <x-slot:head>
        <tr>
          <th>No. Kandidat</th>
          <th>Nama Pelamar</th>
          <th>Lowongan &amp; Departemen</th>
          <th>Sumber &amp; Gaji</th>
          <th>Rating</th>
          <th>Tahapan (Stage)</th>
          <th class="text-end">Aksi Update Tahapan</th>
        </tr>
      </x-slot:head>
      @forelse ($candidates as $candidate)
        <tr>
          <td>
            <code>{{ $candidate->candidate_number }}</code>
            <div class="text-muted small">{{ $candidate->applied_date?->format('d/m/Y') }}</div>
          </td>
          <td>
            <div class="fw-semibold">{{ $candidate->name }}</div>
            <small class="text-muted">{{ $candidate->email }}</small>
            @if ($candidate->phone)
              <div class="small text-muted"><i class="bi bi-telephone me-1"></i>{{ $candidate->phone }}</div>
            @endif
          </td>
          <td>
            <div class="fw-semibold">{{ $candidate->jobVacancy?->title }}</div>
            <small class="text-muted">{{ $candidate->jobVacancy?->department?->name }}</small>
          </td>
          <td>
            <div><span class="badge bg-light text-dark border">{{ $candidate->source }}</span></div>
            @if ($candidate->expected_salary)
              <small class="text-muted">Gaji: {{ $candidate->expected_salary }}</small>
            @endif
          </td>
          <td>
            @if ($candidate->rating)
              <span class="text-warning">
                @for ($i = 0; $i < $candidate->rating; $i++)
                  ★
                @endfor
              </span>
              <small class="text-muted">({{ $candidate->rating }}/5)</small>
            @else
              <span class="text-muted small">-</span>
            @endif
          </td>
          <td>
            @php
              $statusMap = [
                'applied' => 'secondary',
                'screening' => 'info',
                'interview' => 'primary',
                'offered' => 'warning',
                'hired' => 'success',
                'rejected' => 'danger',
              ];
            @endphp
            <span class="badge bg-{{ $statusMap[$candidate->stage] ?? 'secondary' }} text-uppercase">
              {{ \App\Models\Candidate::STAGES[$candidate->stage] ?? $candidate->stage }}
            </span>
            @if ($candidate->notes)
              <div class="small text-muted mt-1 text-truncate" style="max-width: 180px;" title="{{ $candidate->notes }}">
                <i class="bi bi-chat-left-text me-1"></i>{{ $candidate->notes }}
              </div>
            @endif
          </td>
          <td class="text-end">
            @if ($candidate->hired_employee_id)
              <a href="{{ route('employees.show', $candidate->hired_employee_id) }}" class="btn btn-sm btn-outline-success me-1" title="Lihat Profil Pegawai">
                <i class="bi bi-person-badge me-1"></i> Pegawai
              </a>
            @elseif (auth()->user()->hasPermission('recruitment.manage') && auth()->user()->hasPermission('employee.manage'))
              <a href="{{ route('recruitment.candidates.hire-form', $candidate) }}" class="btn btn-sm btn-success me-1" title="Angkat Menjadi Pegawai">
                <i class="bi bi-person-check"></i>
              </a>
            @endif

            @if (! $candidate->hired_employee_id && auth()->user()->hasPermission('recruitment.manage'))
              <form method="POST" action="{{ route('recruitment.candidates.stage', $candidate) }}" class="d-inline-flex gap-1 align-items-center">
                @csrf
                @method('PATCH')
                <select name="stage" class="form-select form-select-sm" style="width: auto;">
                  @foreach (\App\Models\Candidate::STAGES as $stageKey => $stageLabel)
                    <option value="{{ $stageKey }}" @selected($candidate->stage === $stageKey)>{{ $stageLabel }}</option>
                  @endforeach
                </select>
                <select name="rating" class="form-select form-select-sm" style="width: auto;">
                  <option value="">Rating</option>
                  @for ($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" @selected($candidate->rating === $i)>{{ $i }} ★</option>
                  @endfor
                </select>
                <button type="submit" class="btn btn-sm btn-outline-primary" title="Update status">
                  <i class="bi bi-check2"></i>
                </button>
              </form>
            @elseif (! $candidate->hired_employee_id)
              <span class="text-muted small">Hanya Baca</span>
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="text-center text-muted py-4">
            Belum ada kandidat pelamar yang terdaftar pada filter ini.
          </td>
        </tr>
      @endforelse
      <x-slot:pagination>{{ $candidates->links() }}</x-slot:pagination>
    </x-table>
  </x-card>
@endsection
