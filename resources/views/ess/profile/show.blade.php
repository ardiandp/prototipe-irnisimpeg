@extends('layouts.app')

@section('title', 'Profil Saya & Pengajuan Data — ESS SIMPEG')

@section('page_header')
  <x-breadcrumb title="Profil Pegawai" :items="[['label' => 'ESS', 'url' => route('ess.index')], ['label' => 'Profil & Permohonan Data']]" />
@endsection

@section('content')
  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if (session('error'))
    <div class="alert alert-warning alert-dismissible fade show shadow-sm" role="alert">
      <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <!-- Header Ringkas Profil -->
  <div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-4">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
          <div class="rounded-circle bg-primary-subtle text-primary p-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 75px; height: 75px;">
            <i class="bi bi-person-bounding-box fs-1"></i>
          </div>
          <div>
            <h4 class="fw-bold mb-1">{{ $employee->full_name }}</h4>
            <div class="text-muted small">
              <span class="font-monospace fw-semibold">{{ $employee->employee_number }}</span> &bull;
              <span>{{ $employee->position?->title ?? '-' }}</span> &bull;
              <span>{{ $employee->department?->name ?? '-' }}</span>
            </div>
            <div class="mt-1">
              <span class="badge bg-success-subtle text-success border border-success-subtle">
                <i class="bi bi-check-circle me-1"></i> Pegawai Aktif
              </span>
              <span class="badge bg-secondary-subtle text-secondary border ms-1">
                {{ ucfirst($employee->employment_type) }}
              </span>
            </div>
          </div>
        </div>

        <div>
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalRequestChange">
            <i class="bi bi-pencil-square me-1"></i> Ajukan Perubahan Data Mandiri
          </button>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <!-- Kolom Kiri: Tab Data Profil -->
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white border-0 pt-3 pb-0">
          <ul class="nav nav-tabs card-header-tabs" id="essProfileTab" role="tablist">
            <li class="nav-item">
              <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#tab-personal" type="button" role="tab">
                <i class="bi bi-person me-1"></i> Data Personal
              </button>
            </li>
            <li class="nav-item">
              <button class="nav-link" id="employment-tab" data-bs-toggle="tab" data-bs-target="#tab-employment" type="button" role="tab">
                <i class="bi bi-briefcase me-1"></i> Pekerjaan
              </button>
            </li>
            <li class="nav-item">
              <button class="nav-link" id="family-tab" data-bs-toggle="tab" data-bs-target="#tab-family" type="button" role="tab">
                <i class="bi bi-people me-1"></i> Keluarga ({{ $employee->families->count() }})
              </button>
            </li>
            <li class="nav-item">
              <button class="nav-link" id="education-tab" data-bs-toggle="tab" data-bs-target="#tab-education" type="button" role="tab">
                <i class="bi bi-mortarboard me-1"></i> Pendidikan ({{ $employee->educations->count() }})
              </button>
            </li>
            <li class="nav-item">
              <button class="nav-link" id="documents-tab" data-bs-toggle="tab" data-bs-target="#tab-documents" type="button" role="tab">
                <i class="bi bi-file-earmark-text me-1"></i> Dokumen ({{ $employee->documents->count() }})
              </button>
            </li>
          </ul>
        </div>
        <div class="card-body p-4">
          <div class="tab-content" id="essProfileTabContent">
            <!-- Tab Personal -->
            <div class="tab-pane fade show active" id="tab-personal" role="tabpanel">
              <table class="table table-borderless table-sm mb-0">
                <tr><th class="w-35 text-muted">Nama Lengkap</th><td class="fw-bold">{{ $employee->full_name }}</td></tr>
                <tr><th class="text-muted">Nomor KTP (NIK)</th><td>{{ $employee->national_id ?? '-' }}</td></tr>
                <tr><th class="text-muted">Tempat, Tanggal Lahir</th><td>{{ $employee->birth_place ?? '-' }}, {{ $employee->birth_date?->format('d M Y') ?? '-' }}</td></tr>
                <tr><th class="text-muted">Jenis Kelamin</th><td>{{ $employee->gender === 'male' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
                <tr><th class="text-muted">Status Pernikahan</th><td>{{ ucfirst($employee->marital_status ?? 'single') }}</td></tr>
                <tr><th class="text-muted">Email Kantor</th><td>{{ $employee->email }}</td></tr>
                <tr><th class="text-muted">No. Telepon / WhatsApp</th><td>{{ $employee->phone ?? '-' }}</td></tr>
                <tr><th class="text-muted">Alamat Domisili</th><td>{{ $employee->address ?? '-' }}</td></tr>
                <tr><th class="text-muted">Kontak Darurat</th><td>{{ $employee->emergency_contact_name ?? '-' }} ({{ $employee->emergency_contact_phone ?? '-' }})</td></tr>
              </table>
            </div>

            <!-- Tab Employment -->
            <div class="tab-pane fade" id="tab-employment" role="tabpanel">
              <table class="table table-borderless table-sm mb-0">
                <tr><th class="w-35 text-muted">Perusahaan</th><td class="fw-bold">{{ $employee->company?->name ?? 'SIMPEG Group' }}</td></tr>
                <tr><th class="text-muted">Cabang / Unit Kerja</th><td>{{ $employee->branch?->name ?? 'Kantor Pusat' }}</td></tr>
                <tr><th class="text-muted">Departemen</th><td>{{ $employee->department?->name ?? '-' }}</td></tr>
                <tr><th class="text-muted">Posisi / Jabatan</th><td>{{ $employee->position?->title ?? '-' }}</td></tr>
                <tr><th class="text-muted">Grade / Golongan</th><td><span class="badge bg-secondary">{{ $employee->jobGrade?->code ?? '-' }}</span></td></tr>
                <tr><th class="text-muted">Atasan Langsung</th><td>{{ $employee->manager?->full_name ?? '-' }}</td></tr>
                <tr><th class="text-muted">Tanggal Bergabung</th><td>{{ $employee->join_date?->format('d M Y') ?? '-' }}</td></tr>
                <tr><th class="text-muted">Status Kontrak</th><td>{{ ucfirst($employee->employment_status) }}</td></tr>
              </table>
            </div>

            <!-- Tab Family -->
            <div class="tab-pane fade" id="tab-family" role="tabpanel">
              <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>Nama</th>
                      <th>Hubungan</th>
                      <th>Tgl Lahir</th>
                      <th>No. Telepon</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse ($employee->families as $family)
                      <tr>
                        <td class="fw-semibold">{{ $family->name }}</td>
                        <td>{{ ucfirst($family->relationship) }}</td>
                        <td class="small">{{ $family->birth_date ? \Carbon\Carbon::parse($family->birth_date)->format('d M Y') : '-' }}</td>
                        <td class="small text-muted">{{ $family->phone ?? '-' }}</td>
                      </tr>
                    @empty
                      <tr><td colspan="4" class="text-center py-3 text-muted">Belum ada data keluarga tercatat.</td></tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Tab Education -->
            <div class="tab-pane fade" id="tab-education" role="tabpanel">
              <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>Jenjang</th>
                      <th>Institusi / Universitas</th>
                      <th>Jurusan</th>
                      <th>Tahun Lulus</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse ($employee->educations as $edu)
                      <tr>
                        <td><span class="badge text-bg-primary">{{ $edu->level }}</span></td>
                        <td class="fw-semibold">{{ $edu->institution }}</td>
                        <td>{{ $edu->major ?? '-' }}</td>
                        <td class="small">{{ $edu->graduation_year ?? '-' }}</td>
                      </tr>
                    @empty
                      <tr><td colspan="4" class="text-center py-3 text-muted">Belum ada riwayat pendidikan tercatat.</td></tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Tab Documents -->
            <div class="tab-pane fade" id="tab-documents" role="tabpanel">
              <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>Judul Berkas</th>
                      <th>Kategori</th>
                      <th>Status Verifikasi</th>
                      <th class="text-end">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse ($employee->documents as $doc)
                      <tr>
                        <td class="fw-semibold">{{ $doc->title }}</td>
                        <td><span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $doc->category?->name }}</span></td>
                        <td><span class="badge {{ $doc->status_badge }}">{{ $doc->status_label }}</span></td>
                        <td class="text-end">
                          <a href="{{ route('documents.preview', $doc) }}" target="_blank" class="btn btn-outline-info btn-sm" title="Pratinjau">
                            <i class="bi bi-eye"></i>
                          </a>
                          <a href="{{ route('documents.download', $doc) }}" class="btn btn-outline-primary btn-sm ms-1" title="Unduh">
                            <i class="bi bi-download"></i>
                          </a>
                        </td>
                      </tr>
                    @empty
                      <tr><td colspan="4" class="text-center py-3 text-muted">Belum ada dokumen terverifikasi yang tersedia.</td></tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Kolom Kanan: Riwayat Status Pengajuan Perubahan Data Mandiri -->
    <div class="col-lg-4">
      <div class="card border-0 shadow-sm rounded-3">
        <div class="card-header bg-white py-3 border-0">
          <h6 class="card-title fw-bold mb-0">
            <i class="bi bi-clock-history text-primary me-2"></i> Riwayat Pengajuan Perubahan Data
          </h6>
        </div>
        <div class="card-body p-3">
          @forelse ($profileRequests as $req)
            <div class="border rounded-3 p-3 mb-3 bg-light">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge {{ $req->status_badge }}">{{ $req->status_label }}</span>
                <small class="text-muted">{{ $req->created_at->format('d M Y') }}</small>
              </div>

              <div class="small fw-semibold text-dark mb-1">Perubahan yang diajukan:</div>
              <ul class="small text-muted ps-3 mb-2">
                @foreach ($req->proposed_changes as $key => $val)
                  <li><strong>{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong> {{ $val['old'] ?? '-' }} &rarr; <span class="text-primary fw-semibold">{{ $val['new'] ?? '-' }}</span></li>
                @endforeach
              </ul>

              <div class="small text-secondary fst-italic">"{{ $req->reason }}"</div>

              @if ($req->reviewed_at)
                <div class="mt-2 pt-2 border-top small text-muted">
                  Ditinjau oleh: <strong>{{ $req->reviewer?->name ?? 'HRD' }}</strong> pada {{ $req->reviewed_at->format('d M Y H:i') }}
                  @if ($req->rejection_reason)
                    <div class="text-danger mt-1">Alasan Penolakan: {{ $req->rejection_reason }}</div>
                  @endif
                </div>
              @endif
            </div>
          @empty
            <div class="text-center py-4 text-muted">
              <i class="bi bi-check2-all fs-2 d-block mb-1 text-secondary"></i>
              Belum ada riwayat permohonan pembaruan data mandiri.
            </div>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Permohonan Perubahan Data Mandiri -->
  <div class="modal fade" id="modalRequestChange" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <form action="{{ route('ess.profile.request') }}" method="POST">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title fw-bold">
              <i class="bi bi-pencil-square me-1"></i> Form Pengajuan Perubahan Data Mandiri
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="alert alert-info small mb-3">
              <i class="bi bi-info-circle me-1"></i> Perubahan data kontak dan alamat domisili akan dikirimkan ke HRD melalui Approval Workflow sebelum diterapkan resmi pada data induk kepegawaian.
            </div>

            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">No. Telepon / WhatsApp Baru</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $employee->phone) }}" placeholder="Contoh: 081234567890">
              </div>

              <div class="col-md-6">
                <label class="form-label small fw-semibold">Status Pernikahan</label>
                <select name="marital_status" class="form-select">
                  <option value="single" {{ $employee->marital_status === 'single' ? 'selected' : '' }}>Single / Belum Menikah</option>
                  <option value="married" {{ $employee->marital_status === 'married' ? 'selected' : '' }}>Menikah</option>
                  <option value="divorced" {{ $employee->marital_status === 'divorced' ? 'selected' : '' }}>Cerai Hidup</option>
                  <option value="widowed" {{ $employee->marital_status === 'widowed' ? 'selected' : '' }}>Cerai Mati</option>
                </select>
              </div>

              <div class="col-12">
                <label class="form-label small fw-semibold">Alamat Domisili Baru</label>
                <textarea name="address" rows="2" class="form-control" placeholder="Tuliskan alamat lengkap tempat tinggal terbaru..">{{ old('address', $employee->address) }}</textarea>
              </div>

              <div class="col-md-6">
                <label class="form-label small fw-semibold">Nama Kontak Darurat</label>
                <input type="text" name="emergency_contact_name" class="form-control" value="{{ old('emergency_contact_name', $employee->emergency_contact_name) }}">
              </div>

              <div class="col-md-6">
                <label class="form-label small fw-semibold">No. Telepon Kontak Darurat</label>
                <input type="text" name="emergency_contact_phone" class="form-control" value="{{ old('emergency_contact_phone', $employee->emergency_contact_phone) }}">
              </div>

              <div class="col-12">
                <label class="form-label small fw-semibold">Alasan Pembaruan Data <span class="text-danger">*</span></label>
                <textarea name="reason" rows="2" class="form-control" placeholder="Contoh: Pindah domisili rumah baru per awal bulan.." required>{{ old('reason') }}</textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary btn-sm">Kirim Permohonan ke HR</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection
