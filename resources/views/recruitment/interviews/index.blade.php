@extends('layouts.app')

@section('title', 'Jadwal & Evaluasi Wawancara — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Wawancara & Evaluasi" :items="[['label' => 'Rekrutmen', 'url' => route('recruitment.index')], ['label' => 'Jadwal & Catatan Evaluasi']]" />
@endsection

@section('content')
  <div class="row mb-4">
    <div class="col-12">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-3">
          <form method="GET" action="{{ route('recruitment.interviews.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
              <label class="form-label small text-muted mb-1">Filter Kandidat</label>
              <select name="candidate_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Kandidat --</option>
                @foreach ($candidates as $cand)
                  <option value="{{ $cand->id }}" @selected((string)$selectedCandidateId === (string)$cand->id)>
                    {{ $cand->candidate_number }} - {{ $cand->name }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label small text-muted mb-1">Status Sesi</label>
              <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">-- Semua Status Sesi --</option>
                @foreach (\App\Models\CandidateInterview::STATUSES as $statusKey => $statusLabel)
                  <option value="{{ $statusKey }}" @selected($selectedStatus === $statusKey)>
                    {{ $statusLabel }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 text-md-end mt-md-4">
              <a href="{{ route('recruitment.interviews.index') }}" class="btn btn-sm btn-outline-secondary me-1">Reset</a>
              @if (auth()->user()->hasPermission('recruitment.manage'))
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="collapse" data-bs-target="#collapseScheduleInterview">
                  <i class="bi bi-calendar-plus me-1"></i> Jadwalkan Wawancara
                </button>
              @endif
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  @if (auth()->user()->hasPermission('recruitment.manage'))
    <div class="collapse mb-4" id="collapseScheduleInterview">
      <x-card title="Jadwalkan Sesi Wawancara Kandidat" variant="primary">
        <form method="POST" action="{{ route('recruitment.interviews.store') }}">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Pilih Kandidat <span class="text-danger">*</span></label>
              <select name="candidate_id" class="form-select" required>
                <option value="">-- Pilih Kandidat Pelamar --</option>
                @foreach ($candidates as $cand)
                  <option value="{{ $cand->id }}" @selected((string)$selectedCandidateId === (string)$cand->id)>
                    {{ $cand->candidate_number }} - {{ $cand->name }} ({{ $cand->jobVacancy?->title }})
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Interviewer / Pewawancara</label>
              <select name="interviewer_user_id" class="form-select">
                <option value="">-- Pilih Pewawancara --</option>
                @foreach ($interviewers as $user)
                  <option value="{{ $user->id }}" @selected(auth()->id() === $user->id)>
                    {{ $user->name }} ({{ $user->email }})
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label">Jenis Wawancara <span class="text-danger">*</span></label>
              <select name="interview_type" class="form-select" required>
                @foreach (\App\Models\CandidateInterview::TYPES as $typeKey => $typeLabel)
                  <option value="{{ $typeKey }}">{{ $typeLabel }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <x-form-field label="Waktu & Tanggal" name="scheduled_at" type="datetime-local" required />
            </div>
            <div class="col-md-4">
              <x-form-field label="Lokasi / Link Online" name="location" placeholder="misal: Google Meet / Ruang Meeting B" />
            </div>
            <div class="col-12">
              <x-form-field label="Catatan Persiapan" name="notes" type="textarea" placeholder="Poin penting atau kisi-kisi topik wawancara..." />
            </div>
          </div>
          <div class="text-end mt-3">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-calendar-check me-1"></i> Simpan Jadwal
            </button>
          </div>
        </form>
      </x-card>
    </div>
  @endif

  <!-- Interviews List -->
  <x-card title="Daftar Sesi Wawancara & Evaluasi">
    <x-table>
      <x-slot:head>
        <tr>
          <th>Waktu &amp; Jenis</th>
          <th>Kandidat</th>
          <th>Interviewer &amp; Lokasi</th>
          <th>Status</th>
          <th>Hasil &amp; Rekomendasi</th>
          <th class="text-end">Aksi Evaluasi</th>
        </tr>
      </x-slot:head>
      @forelse ($interviews as $interview)
        <tr>
          <td>
            <div class="fw-semibold">{{ $interview->scheduled_at->format('d/m/Y H:i') }}</div>
            <span class="badge bg-light text-dark border">
              {{ \App\Models\CandidateInterview::TYPES[$interview->interview_type] ?? $interview->interview_type }}
            </span>
          </td>
          <td>
            <div class="fw-semibold">{{ $interview->candidate?->name }}</div>
            <small class="text-muted">{{ $interview->candidate?->candidate_number }} — {{ $interview->candidate?->jobVacancy?->title }}</small>
          </td>
          <td>
            <div><i class="bi bi-person me-1"></i>{{ $interview->interviewer?->name ?? 'Belum ditentukan' }}</div>
            @if ($interview->location)
              <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $interview->location }}</small>
            @endif
          </td>
          <td>
            @php
              $badgeClass = match($interview->status) {
                'completed' => 'bg-success',
                'cancelled' => 'bg-danger',
                default => 'bg-info',
              };
            @endphp
            <span class="badge {{ $badgeClass }}">
              {{ \App\Models\CandidateInterview::STATUSES[$interview->status] ?? $interview->status }}
            </span>
          </td>
          <td>
            @if ($interview->status === 'completed')
              <div>
                @if ($interview->rating)
                  <span class="text-warning">
                    @for ($i = 0; $i < $interview->rating; $i++) ★ @endfor
                  </span>
                  <small class="text-muted fw-semibold">({{ $interview->rating }}/5)</small>
                @endif
              </div>
              @if ($interview->recommendation)
                @php
                  $recClass = match($interview->recommendation) {
                    'recommended' => 'text-success fw-semibold',
                    'consider' => 'text-warning fw-semibold',
                    default => 'text-danger fw-semibold',
                  };
                @endphp
                <div class="small {{ $recClass }}">
                  {{ \App\Models\CandidateInterview::RECOMMENDATIONS[$interview->recommendation] ?? $interview->recommendation }}
                </div>
              @endif
              @if ($interview->notes)
                <div class="small text-muted text-truncate" style="max-width: 220px;" title="{{ $interview->notes }}">
                  <i class="bi bi-chat-quote me-1"></i>{{ $interview->notes }}
                </div>
              @endif
            @else
              <span class="text-muted small">Menunggu pelaksanaan</span>
            @endif
          </td>
          <td class="text-end">
            @if (auth()->user()->hasPermission('recruitment.manage'))
              <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#evalModal{{ $interview->id }}">
                <i class="bi bi-pencil-square me-1"></i> Evaluasi
              </button>

              <!-- Modal Form Evaluasi -->
              <div class="modal fade text-start" id="evalModal{{ $interview->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <form method="POST" action="{{ route('recruitment.interviews.evaluate', $interview) }}">
                      @csrf
                      @method('PATCH')
                      <div class="modal-header">
                        <h5 class="modal-title fs-6">Evaluasi Sesi Wawancara — {{ $interview->candidate?->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <div class="mb-3">
                          <label class="form-label">Status Wawancara</label>
                          <select name="status" class="form-select" required>
                            <option value="completed" @selected($interview->status === 'completed')>Selesai Dievaluasi</option>
                            <option value="scheduled" @selected($interview->status === 'scheduled')>Dijadwalkan Ulang</option>
                            <option value="cancelled" @selected($interview->status === 'cancelled')>Dibatalkan</option>
                          </select>
                        </div>
                        <div class="mb-3">
                          <label class="form-label">Skor / Rating Kompetensi (1 - 5)</label>
                          <select name="rating" class="form-select">
                            <option value="">-- Pilih Rating --</option>
                            <option value="5" @selected($interview->rating === 5)>⭐⭐⭐⭐⭐ (5 - Luar Biasa / Recommended)</option>
                            <option value="4" @selected($interview->rating === 4)>⭐⭐⭐⭐ (4 - Kompeten & Sesuai Kriteria)</option>
                            <option value="3" @selected($interview->rating === 3)>⭐⭐⭐ (3 - Cukup Memadai)</option>
                            <option value="2" @selected($interview->rating === 2)>⭐⭐ (2 - Kurang Memenuhi Standar)</option>
                            <option value="1" @selected($interview->rating === 1)>⭐ (1 - Tidak Memenuhi Standar)</option>
                          </select>
                        </div>
                        <div class="mb-3">
                          <label class="form-label">Rekomendasi Keputusan</label>
                          <select name="recommendation" class="form-select">
                            <option value="">-- Pilih Rekomendasi --</option>
                            @foreach (\App\Models\CandidateInterview::RECOMMENDATIONS as $recKey => $recLabel)
                              <option value="{{ $recKey }}" @selected($interview->recommendation === $recKey)>{{ $recLabel }}</option>
                            @endforeach
                          </select>
                        </div>
                        <div class="mb-3">
                          <label class="form-label">Catatan Evaluasi / Interview Notes</label>
                          <textarea name="notes" class="form-control" rows="3" placeholder="Uraikan kelebihan, kekurangan, dan kecocokan kandidat...">{{ $interview->notes }}</textarea>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan Catatan Evaluasi</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            @else
              <span class="text-muted small">Hanya Baca</span>
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="6" class="text-center text-muted py-4">
            Belum ada jadwal sesi wawancara yang terdaftar.
          </td>
        </tr>
      @endforelse
      <x-slot:pagination>{{ $interviews->links() }}</x-slot:pagination>
    </x-table>
  </x-card>
@endsection
