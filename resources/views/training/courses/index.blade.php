@extends('layouts.app')

@section('title', 'Katalog & Jadwal Pelatihan — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Katalog &amp; Jadwal Pelatihan" :items="[['label' => 'Pelatihan (Training)'], ['label' => 'Katalog &amp; Jadwal']]" />
@endsection

@section('content')
  <!-- Metrik Statistik -->
  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-primary text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Katalog Kursus</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_courses'] }}</div>
          </div>
          <i class="bi bi-book display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Program materi pelatihan</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-success text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Jadwal Aktif</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['active_schedules'] }}</div>
          </div>
          <i class="bi bi-calendar-check display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Batch dibuka / berlangsung</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-info text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Total Jam Materi</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_hours'] }} Jam</div>
          </div>
          <i class="bi bi-clock-history display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Akumulasi silabus modul</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-warning text-dark p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-dark fw-semibold text-uppercase opacity-75">Batch Selesai</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['completed_schedules'] }}</div>
          </div>
          <i class="bi bi-award display-5 opacity-50"></i>
        </div>
        <small class="mt-2 text-dark opacity-75">Pelatihan telah dituntaskan</small>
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

  <!-- Nav Pills -->
  <ul class="nav nav-pills mb-3 gap-2" id="trainingTabs" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active px-4 py-2 fw-semibold" id="schedules-tab" data-bs-toggle="pill" data-bs-target="#tab-schedules" type="button" role="tab" aria-controls="tab-schedules" aria-selected="true">
        <i class="bi bi-calendar-event me-2"></i> Jadwal &amp; Sesi Pelatihan ({{ $schedules->count() }})
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link px-4 py-2 fw-semibold" id="courses-tab" data-bs-toggle="pill" data-bs-target="#tab-courses" type="button" role="tab" aria-controls="tab-courses" aria-selected="false">
        <i class="bi bi-journal-bookmark me-2"></i> Katalog Kursus Pelatihan ({{ $courses->count() }})
      </button>
    </li>
  </ul>

  <div class="tab-content" id="trainingTabContent">
    <!-- TAB 1: Jadwal & Sesi Pelatihan -->
    <div class="tab-pane fade show active" id="tab-schedules" role="tabpanel" aria-labelledby="schedules-tab">
      <x-card title="Daftar Jadwal &amp; Sesi Pelatihan Kerja (Batches)">
        <x-slot:actions>
          @if (auth()->user()->hasPermission('training.manage'))
            <button type="button" class="btn btn-sm btn-primary fw-semibold" data-bs-toggle="collapse" data-bs-target="#collapseAddSchedule">
              <i class="bi bi-calendar-plus me-1"></i> Buat Jadwal Batch Baru
            </button>
          @endif
        </x-slot:actions>

        <!-- Form Tambah Jadwal Batch (Collapsible) -->
        @if (auth()->user()->hasPermission('training.manage'))
          <div class="collapse mb-4 {{ $errors->has('batch_code') || $errors->has('start_date') ? 'show' : '' }}" id="collapseAddSchedule">
            <div class="card card-body bg-light border border-primary p-3 rounded-3 shadow-sm">
              <h6 class="fw-bold text-primary mb-3"><i class="bi bi-calendar-week me-1"></i> Form Penjadwalan Sesi Pelatihan Baru</h6>
              <form method="POST" action="{{ route('training.schedules.store') }}">
                @csrf
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Pilih Kursus Pelatihan <span class="text-danger">*</span></label>
                    <select name="training_course_id" class="form-select" required>
                      <option value="">-- Pilih Kursus --</option>
                      @foreach ($allActiveCourses as $crs)
                        <option value="{{ $crs->id }}">
                          [{{ $crs->code }}] {{ $crs->title }} ({{ $crs->duration_hours }} Jam)
                        </option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-3">
                    <x-form-field label="Kode Batch / Sesi" name="batch_code" placeholder="misal: BATCH-2026-01" required />
                  </div>
                  <div class="col-md-3">
                    <x-form-field label="Nama Trainer / Instruktur" name="trainer_name" placeholder="Dr. Budi / Trainer Eksternal" required />
                  </div>
                  <div class="col-md-3">
                    <x-form-field label="Tanggal Mulai" name="start_date" type="date" required />
                  </div>
                  <div class="col-md-3">
                    <x-form-field label="Tanggal Selesai" name="end_date" type="date" required />
                  </div>
                  <div class="col-md-3">
                    <x-form-field label="Waktu Mulai" name="start_time" type="time" value="09:00" />
                  </div>
                  <div class="col-md-3">
                    <x-form-field label="Waktu Selesai" name="end_time" type="time" value="17:00" />
                  </div>
                  <div class="col-md-6">
                    <x-form-field label="Lokasi Pelatihan / Link Meeting" name="location" placeholder="Ruang Training Utama Lt. 3 / Zoom Meeting" required />
                  </div>
                  <div class="col-md-3">
                    <x-form-field label="Kapasitas Maksimal (Peserta)" name="max_participants" type="number" value="20" required />
                  </div>
                  <div class="col-md-3">
                    <label class="form-label small fw-semibold">Status Sesi <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                      <option value="scheduled" selected>Terjadwal / Pendaftaran Buka</option>
                      <option value="ongoing">Sedang Berjalan</option>
                      <option value="completed">Selesai</option>
                      <option value="cancelled">Dibatalkan</option>
                    </select>
                  </div>
                  <div class="col-12">
                    <x-form-field label="Catatan Fasilitas &amp; Keterangan" name="notes" placeholder="Termasuk modul materi, sertifikat, makan siang, atau perlengkapan laptop..." />
                  </div>
                </div>
                <div class="text-end mt-3">
                  <button type="button" class="btn btn-sm btn-secondary me-1" data-bs-toggle="collapse" data-bs-target="#collapseAddSchedule">Batal</button>
                  <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-save me-1"></i> Simpan Jadwal</button>
                </div>
              </form>
            </div>
          </div>
        @endif

        <!-- Filter Jadwal -->
        <form method="GET" action="{{ route('training.index') }}" class="row g-2 mb-3 bg-body-tertiary p-2 rounded-2">
          <div class="col-md-4">
            <input type="text" name="sch_search" class="form-control form-control-sm" placeholder="Cari batch, trainer, lokasi, materi..." value="{{ request('sch_search') }}">
          </div>
          <div class="col-md-3">
            <select name="sch_course_id" class="form-select form-select-sm">
              <option value="">Semua Kursus</option>
              @foreach ($allActiveCourses as $c)
                <option value="{{ $c->id }}" {{ request('sch_course_id') == $c->id ? 'selected' : '' }}>{{ $c->title }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <select name="sch_status" class="form-select form-select-sm">
              <option value="">Semua Status Sesi</option>
              <option value="scheduled" {{ request('sch_status') === 'scheduled' ? 'selected' : '' }}>Terjadwal / Dibuka</option>
              <option value="ongoing" {{ request('sch_status') === 'ongoing' ? 'selected' : '' }}>Sedang Berjalan</option>
              <option value="completed" {{ request('sch_status') === 'completed' ? 'selected' : '' }}>Selesai</option>
              <option value="cancelled" {{ request('sch_status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
          </div>
          <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-outline-primary w-100"><i class="bi bi-filter"></i> Filter</button>
            <a href="{{ route('training.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
          </div>
        </form>

        <!-- Tabel Jadwal -->
        <x-table>
          <x-slot:head>
            <tr>
              <th>Batch &amp; Kursus</th>
              <th>Jadwal Pelaksanaan</th>
              <th>Trainer / Instruktur</th>
              <th>Lokasi</th>
              <th class="text-center">Kapasitas</th>
              <th>Status</th>
              @if (auth()->user()->hasPermission('training.manage'))
                <th class="text-end">Aksi Status</th>
              @endif
            </tr>
          </x-slot:head>
          @forelse ($schedules as $sch)
            <tr>
              <td>
                <div class="fw-bold">{{ $sch->course->title }}</div>
                <small class="text-muted">
                  <span class="badge bg-light text-primary border"><code>{{ $sch->batch_code }}</code></span>
                  &bull; {{ $sch->course->duration_hours }} Jam
                  &bull; <span class="badge bg-light text-dark border">{{ \App\Models\TrainingCourse::CATEGORIES[$sch->course->category] ?? $sch->course->category }}</span>
                </small>
              </td>
              <td>
                <div class="small fw-semibold">
                  <i class="bi bi-calendar3 me-1 text-muted"></i>
                  {{ $sch->start_date ? $sch->start_date->format('d/m/Y') : '-' }} s/d {{ $sch->end_date ? $sch->end_date->format('d/m/Y') : '-' }}
                </div>
                @if ($sch->start_time && $sch->end_time)
                  <small class="text-muted">
                    <i class="bi bi-clock me-1"></i>{{ substr($sch->start_time, 0, 5) }} - {{ substr($sch->end_time, 0, 5) }} WIB
                  </small>
                @endif
              </td>
              <td>
                <div class="fw-semibold small">{{ $sch->trainer_name }}</div>
                <small class="text-muted">{{ $sch->course->provider_name ?? 'Internal' }}</small>
              </td>
              <td>
                <div class="small"><i class="bi bi-geo-alt me-1 text-danger"></i> {{ $sch->location }}</div>
              </td>
              <td class="text-center">
                <span class="badge bg-light text-dark border font-monospace">{{ $sch->max_participants }} Peserta</span>
              </td>
              <td>
                @if ($sch->status === 'completed')
                  <span class="badge bg-success"><i class="bi bi-check2-circle me-1"></i> Selesai</span>
                @elseif ($sch->status === 'ongoing')
                  <span class="badge bg-primary"><i class="bi bi-play-circle me-1"></i> Berlangsung</span>
                @elseif ($sch->status === 'scheduled')
                  <span class="badge bg-info text-dark"><i class="bi bi-calendar-check me-1"></i> Terjadwal</span>
                @else
                  <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i> Batal</span>
                @endif
              </td>
              @if (auth()->user()->hasPermission('training.manage'))
                <td class="text-end">
                  <form method="POST" action="{{ route('training.schedules.status', $sch) }}" class="d-inline">
                    @csrf
                    @method('PATCH')
                    @if ($sch->status === 'scheduled')
                      <input type="hidden" name="status" value="ongoing">
                      <button type="submit" class="btn btn-xs btn-outline-primary" title="Mulai Sesi Pelatihan">
                        <i class="bi bi-play"></i> Mulai
                      </button>
                    @elseif ($sch->status === 'ongoing')
                      <input type="hidden" name="status" value="completed">
                      <button type="submit" class="btn btn-xs btn-outline-success" title="Tandai Selesai">
                        <i class="bi bi-check2"></i> Selesai
                      </button>
                    @elseif ($sch->status === 'completed')
                      <span class="text-muted small fst-italic">Arsip</span>
                    @else
                      <input type="hidden" name="status" value="scheduled">
                      <button type="submit" class="btn btn-xs btn-outline-secondary" title="Jadwalkan Kembali">
                        <i class="bi bi-arrow-clockwise"></i> Buka
                      </button>
                    @endif
                  </form>
                </td>
              @endif
            </tr>
          @empty
            <tr>
              <td colspan="{{ auth()->user()->hasPermission('training.manage') ? '7' : '6' }}" class="text-center py-4 text-muted">
                <i class="bi bi-calendar-x display-6 d-block mb-2 opacity-50"></i>
                Belum ada jadwal sesi pelatihan yang sesuai kriteria filter.
              </td>
            </tr>
          @endforelse
        </x-table>
      </x-card>
    </div>

    <!-- TAB 2: Katalog Pelatihan -->
    <div class="tab-pane fade" id="tab-courses" role="tabpanel" aria-labelledby="courses-tab">
      <x-card title="Katalog Program Pelatihan &amp; Pengembangan (Training Catalog)">
        <x-slot:actions>
          @if (auth()->user()->hasPermission('training.manage'))
            <button type="button" class="btn btn-sm btn-primary fw-semibold" data-bs-toggle="collapse" data-bs-target="#collapseAddCourse">
              <i class="bi bi-plus-circle me-1"></i> Tambah Kursus Baru
            </button>
          @endif
        </x-slot:actions>

        <!-- Form Tambah Kursus (Collapsible) -->
        @if (auth()->user()->hasPermission('training.manage'))
          <div class="collapse mb-4 {{ $errors->has('code') || $errors->has('title') ? 'show' : '' }}" id="collapseAddCourse">
            <div class="card card-body bg-light border border-primary p-3 rounded-3 shadow-sm">
              <h6 class="fw-bold text-primary mb-3"><i class="bi bi-journal-plus me-1"></i> Form Pendaftaran Kursus Pelatihan Baru</h6>
              <form method="POST" action="{{ route('training.courses.store') }}">
                @csrf
                <div class="row g-3">
                  <div class="col-md-3">
                    <x-form-field label="Kode Kursus" name="code" placeholder="misal: TRN-IT-01" required />
                  </div>
                  <div class="col-md-6">
                    <x-form-field label="Judul / Nama Pelatihan" name="title" placeholder="Advanced Cloud & Microservices" required />
                  </div>
                  <div class="col-md-3">
                    <label class="form-label small fw-semibold">Kategori Pelatihan <span class="text-danger">*</span></label>
                    <select name="category" class="form-select" required>
                      <option value="technical">Teknis &amp; Fungsional</option>
                      <option value="leadership">Kepemimpinan &amp; Manajemen</option>
                      <option value="soft_skills">Komunikasi &amp; Soft Skills</option>
                      <option value="compliance">Kepatuhan, Regulasi &amp; K3</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-semibold">Departemen Target (Opsional)</label>
                    <select name="department_id" class="form-select">
                      <option value="">Seluruh Departemen (Umum)</option>
                      @foreach ($departments as $d)
                        <option value="{{ $d->id }}">{{ $d->name }} ({{ $d->code }})</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-semibold">Penyelenggara (Provider) <span class="text-danger">*</span></label>
                    <select name="provider_type" class="form-select" required>
                      <option value="internal">Internal In-House IRNIS</option>
                      <option value="external">Lembaga Pelatihan Eksternal</option>
                      <option value="online">Online E-Learning / Platform</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <x-form-field label="Nama Lembaga / Instruktur Provider" name="provider_name" placeholder="misal: Pusdiklat K3 / Tim IT IRNIS" />
                  </div>
                  <div class="col-md-3">
                    <x-form-field label="Durasi Pelatihan (Jam)" name="duration_hours" type="number" value="8" required />
                  </div>
                  <div class="col-md-3">
                    <x-form-field label="Estimasi Biaya / Pax (Rp)" name="cost_per_pax" type="number" value="0" />
                  </div>
                  <div class="col-md-6">
                    <x-form-field label="Prasyarat Peserta (Prerequisites)" name="prerequisites" placeholder="Syarat minimum masa kerja, jabatan, atau kemampuan dasar..." />
                  </div>
                  <div class="col-12">
                    <x-form-field label="Deskripsi &amp; Silabus Ringkas" name="description" placeholder="Uraian kompetensi yang ingin dicapai dan pokok materi..." />
                  </div>
                </div>
                <div class="text-end mt-3">
                  <button type="button" class="btn btn-sm btn-secondary me-1" data-bs-toggle="collapse" data-bs-target="#collapseAddCourse">Batal</button>
                  <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-save me-1"></i> Simpan Kursus</button>
                </div>
              </form>
            </div>
          </div>
        @endif

        <!-- Filter Kursus -->
        <form method="GET" action="{{ route('training.index') }}" class="row g-2 mb-3 bg-body-tertiary p-2 rounded-2">
          <div class="col-md-4">
            <input type="text" name="crs_search" class="form-control form-control-sm" placeholder="Cari kode atau judul kursus..." value="{{ request('crs_search') }}">
          </div>
          <div class="col-md-3">
            <select name="crs_category" class="form-select form-select-sm">
              <option value="">Semua Kategori</option>
              <option value="technical" {{ request('crs_category') === 'technical' ? 'selected' : '' }}>Teknis &amp; Fungsional</option>
              <option value="leadership" {{ request('crs_category') === 'leadership' ? 'selected' : '' }}>Kepemimpinan</option>
              <option value="soft_skills" {{ request('crs_category') === 'soft_skills' ? 'selected' : '' }}>Soft Skills</option>
              <option value="compliance" {{ request('crs_category') === 'compliance' ? 'selected' : '' }}>K3 &amp; Kepatuhan</option>
            </select>
          </div>
          <div class="col-md-3">
            <select name="crs_provider_type" class="form-select form-select-sm">
              <option value="">Semua Provider</option>
              <option value="internal" {{ request('crs_provider_type') === 'internal' ? 'selected' : '' }}>Internal IRNIS</option>
              <option value="external" {{ request('crs_provider_type') === 'external' ? 'selected' : '' }}>Eksternal</option>
              <option value="online" {{ request('crs_provider_type') === 'online' ? 'selected' : '' }}>Online</option>
            </select>
          </div>
          <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-outline-primary w-100"><i class="bi bi-filter"></i> Filter</button>
            <a href="{{ route('training.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
          </div>
        </form>

        <!-- Tabel Kursus -->
        <x-table>
          <x-slot:head>
            <tr>
              <th>Kode &amp; Program Pelatihan</th>
              <th>Kategori</th>
              <th>Departemen / Cakupan</th>
              <th>Penyelenggara &amp; Durasi</th>
              <th class="text-end">Biaya / Pax</th>
              <th class="text-center">Sesi Batch</th>
              <th>Status</th>
              @if (auth()->user()->hasPermission('training.manage'))
                <th class="text-end">Aksi</th>
              @endif
            </tr>
          </x-slot:head>
          @forelse ($courses as $c)
            <tr>
              <td>
                <div class="fw-bold">{{ $c->title }}</div>
                <small class="text-muted"><code>{{ $c->code }}</code></small>
                @if ($c->description)
                  <div class="small text-muted fst-italic mt-1">{{ Str::limit($c->description, 60) }}</div>
                @endif
              </td>
              <td>
                @if ($c->category === 'leadership')
                  <span class="badge bg-warning-subtle text-warning-emphasis border border-warning">Kepemimpinan</span>
                @elseif ($c->category === 'compliance')
                  <span class="badge bg-danger-subtle text-danger-emphasis border border-danger">K3 &amp; Regulasi</span>
                @elseif ($c->category === 'soft_skills')
                  <span class="badge bg-success-subtle text-success-emphasis border border-success">Soft Skills</span>
                @else
                  <span class="badge bg-primary-subtle text-primary border border-primary">Teknis Fungsional</span>
                @endif
              </td>
              <td>
                <span class="badge bg-light text-dark border">{{ $c->department?->name ?? 'Seluruh Perusahaan (Umum)' }}</span>
              </td>
              <td>
                <div class="small fw-semibold">{{ \App\Models\TrainingCourse::PROVIDER_TYPES[$c->provider_type] ?? $c->provider_type }}</div>
                <small class="text-muted"><i class="bi bi-clock me-1"></i>{{ $c->duration_hours }} Jam Pelatihan</small>
              </td>
              <td class="text-end font-monospace small">
                @if ($c->cost_per_pax > 0)
                  Rp {{ number_format($c->cost_per_pax, 0, ',', '.') }}
                @else
                  <span class="badge bg-light text-success border">Gratis / In-House</span>
                @endif
              </td>
              <td class="text-center">
                <span class="badge bg-light text-primary border font-monospace">{{ $c->schedules->count() }} Sesi</span>
              </td>
              <td>
                @if ($c->is_active)
                  <span class="badge bg-success">Aktif</span>
                @else
                  <span class="badge bg-secondary">Non-Aktif</span>
                @endif
              </td>
              @if (auth()->user()->hasPermission('training.manage'))
                <td class="text-end">
                  <form method="POST" action="{{ route('training.courses.toggle', $c) }}" class="d-inline">
                    @csrf
                    @method('PATCH')
                    @if ($c->is_active)
                      <button type="submit" class="btn btn-xs btn-outline-danger" title="Nonaktifkan Kursus">
                        <i class="bi bi-x-circle"></i> Nonaktifkan
                      </button>
                    @else
                      <button type="submit" class="btn btn-xs btn-outline-success" title="Aktifkan Kursus">
                        <i class="bi bi-check-circle"></i> Aktifkan
                      </button>
                    @endif
                  </form>
                </td>
              @endif
            </tr>
          @empty
            <tr>
              <td colspan="{{ auth()->user()->hasPermission('training.manage') ? '8' : '7' }}" class="text-center py-4 text-muted">
                <i class="bi bi-journal-x display-6 d-block mb-2 opacity-50"></i>
                Belum ada program pelatihan yang sesuai kriteria filter.
              </td>
            </tr>
          @endforelse
        </x-table>
      </x-card>
    </div>
  </div>
@endsection
