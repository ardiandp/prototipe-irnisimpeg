@extends('layouts.app')

@section('title', 'Penyerahan & Pengembalian Aset — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Penyerahan &amp; Pengembalian Aset" :items="[['label' => 'Kepatuhan &amp; Aset'], ['label' => 'Aset', 'url' => route('assets.index')], ['label' => 'Penyerahan &amp; Pengembalian']]" />
@endsection

@section('content')
  <!-- Metrik Statistik Riwayat Alokasi Aset -->
  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-primary text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Total Transaksi Alokasi</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_assignments'] }}</div>
          </div>
          <i class="bi bi-clock-history display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Semua riwayat serah terima aset</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-info text-dark p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-dark fw-semibold text-uppercase opacity-75">Sedang Dipinjamkan</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['active_assignments'] }}</div>
          </div>
          <i class="bi bi-person-badge-fill display-5 opacity-50"></i>
        </div>
        <small class="mt-2 text-dark opacity-75">Aset aktif berada di tangan pegawai</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-success text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Sudah Dikembalikan</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['returned_assignments'] }}</div>
          </div>
          <i class="bi bi-box-arrow-in-down display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Tuntas serah terima kembali</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-secondary text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Aset Bebas di Gudang</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['available_assets_count'] }}</div>
          </div>
          <i class="bi bi-boxes display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Siap untuk penyerahan baru</small>
      </div>
    </div>
  </div>

  @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
      <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
      <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
      <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Terdapat kesalahan pada formulir:</div>
      <ul class="mb-0 ps-3">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <!-- Action Bar & Filter -->
  <div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body">
      <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <h5 class="card-title mb-0 fw-bold">
          <i class="bi bi-arrow-left-right me-2 text-primary"></i> Log Serah Terima &amp; Pengembalian Aset
        </h5>
        <div class="d-flex gap-2">
          <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-laptop me-1"></i> Master Aset
          </a>
          @if (auth()->user()?->hasPermission('asset.manage'))
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalHandoverAsset">
              <i class="bi bi-box-arrow-up-right me-1"></i> Form Penyerahan Aset
            </button>
          @endif
        </div>
      </div>

      <!-- Filter Bar -->
      <form method="GET" action="{{ route('assets.assignments.index') }}" class="row g-2 align-items-end">
        <div class="col-md-3">
          <label class="form-label small fw-semibold text-muted mb-1">Status Alokasi</label>
          <select name="status" class="form-select form-select-sm">
            <option value="">Semua Status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Sedang Dipinjamkan</option>
            <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>Sudah Dikembalikan</option>
          </select>
        </div>

        <div class="col-md-7">
          <label class="form-label small fw-semibold text-muted mb-1">Pencarian</label>
          <input type="text" name="search" class="form-control form-control-sm" placeholder="No. BAST / Kode Aset / Nama Perangkat / Nama Pegawai..." value="{{ request('search') }}">
        </div>

        <div class="col-md-2 d-flex gap-1">
          <button type="submit" class="btn btn-secondary btn-sm w-100">
            <i class="bi bi-filter me-1"></i> Filter
          </button>
          @if (request()->hasAny(['status', 'search']))
            <a href="{{ route('assets.assignments.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset Filter">
              <i class="bi bi-arrow-counterclockwise"></i>
            </a>
          @endif
        </div>
      </form>
    </div>
  </div>

  <!-- Table Assignments -->
  <div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="ps-3">No. BAST Penyerahan</th>
              <th>Perangkat &amp; Kode Aset</th>
              <th>Pegawai Pemegang</th>
              <th>Tanggal Serah</th>
              <th>Status Alokasi</th>
              <th>Tanggal Kembali</th>
              <th class="text-end pe-3">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($assignments as $assignment)
              <tr>
                <td class="ps-3 text-nowrap">
                  <span class="fw-bold font-monospace text-primary">{{ $assignment->handover_number ?? 'BAST-MANUAL' }}</span>
                  <div class="small text-muted">Petugas: {{ $assignment->assignedBy?->name ?? 'Asset Officer' }}</div>
                </td>
                <td>
                  <div class="fw-semibold">{{ $assignment->asset?->name }}</div>
                  <div class="small text-muted font-monospace">{{ $assignment->asset?->asset_code }} &bull; {{ $assignment->asset?->category?->name }}</div>
                </td>
                <td>
                  @if ($assignment->employee)
                    <div class="fw-semibold">{{ $assignment->employee->full_name }}</div>
                    <small class="text-muted">{{ $assignment->employee->department?->name ?? '-' }} ({{ $assignment->employee->employee_number }})</small>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
                <td class="small text-nowrap">
                  <div>{{ $assignment->assigned_date?->format('d M Y') }}</div>
                  <div class="text-muted">Kondisi: <span class="badge text-bg-light border">{{ ucfirst($assignment->condition_on_assignment) }}</span></div>
                </td>
                <td>
                  <span class="badge {{ $assignment->status_badge }}">
                    {{ $assignment->status_label }}
                  </span>
                </td>
                <td class="small text-nowrap">
                  @if ($assignment->returned_date)
                    <div class="fw-semibold text-success">{{ $assignment->returned_date->format('d M Y') }}</div>
                    <div class="text-muted font-monospace">BAST: {{ $assignment->return_number }}</div>
                    <div class="text-muted">Kondisi: <span class="badge text-bg-light border">{{ ucfirst($assignment->condition_on_return) }}</span></div>
                  @else
                    <span class="text-muted fst-italic">Masih aktif digunakan</span>
                  @endif
                </td>
                <td class="text-end pe-3 text-nowrap">
                  <button type="button" class="btn btn-outline-info btn-sm" data-bs-toggle="modal" data-bs-target="#modalDetailAssignment{{ $assignment->id }}" title="Lihat BAST & Catatan">
                    <i class="bi bi-file-earmark-text"></i>
                  </button>

                  @if (auth()->user()?->hasPermission('asset.manage') && $assignment->status === \App\Models\AssetAssignment::STATUS_ACTIVE)
                    <button type="button" class="btn btn-outline-success btn-sm ms-1" data-bs-toggle="modal" data-bs-target="#modalReturnAsset{{ $assignment->id }}" title="Form Pengembalian Aset">
                      <i class="bi bi-box-arrow-in-down me-1"></i> Kembalikan
                    </button>
                  @endif
                </td>
              </tr>

              <!-- Modal Detail Assignment -->
              <div class="modal fade" id="modalDetailAssignment{{ $assignment->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title fw-bold">
                        <i class="bi bi-file-text me-1"></i> Rincian Berita Acara [{{ $assignment->handover_number }}]
                      </h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <h6 class="fw-bold text-primary mb-2">Informasi Aset</h6>
                      <table class="table table-sm table-borderless mb-3">
                        <tr><th class="w-40 text-muted">Nama Aset</th><td class="fw-bold">{{ $assignment->asset?->name }}</td></tr>
                        <tr><th class="text-muted">Kode Aset</th><td class="font-monospace">{{ $assignment->asset?->asset_code }}</td></tr>
                        <tr><th class="text-muted">Nomor Seri</th><td class="font-monospace">{{ $assignment->asset?->serial_number ?? '-' }}</td></tr>
                        <tr><th class="text-muted">Pegawai Pemegang</th><td>{{ $assignment->employee?->full_name }} ({{ $assignment->employee?->employee_number }})</td></tr>
                        <tr><th class="text-muted">Status Alokasi</th><td><span class="badge {{ $assignment->status_badge }}">{{ $assignment->status_label }}</span></td></tr>
                      </table>

                      <h6 class="fw-bold text-primary mb-2">Penyerahan (Handover)</h6>
                      <table class="table table-sm table-borderless mb-3">
                        <tr><th class="w-40 text-muted">No. BAST Penyerahan</th><td class="fw-bold">{{ $assignment->handover_number }}</td></tr>
                        <tr><th class="text-muted">Tanggal Serah</th><td>{{ $assignment->assigned_date?->format('d M Y') }}</td></tr>
                        <tr><th class="text-muted">Kondisi Awal</th><td><span class="badge text-bg-light border">{{ ucfirst($assignment->condition_on_assignment) }}</span></td></tr>
                        <tr><th class="text-muted">Petugas Penyerah</th><td>{{ $assignment->assignedBy?->name ?? 'Asset Officer' }}</td></tr>
                        <tr><th class="text-muted">Catatan Serah</th><td><small class="text-secondary">{{ $assignment->assignment_notes ?? '-' }}</small></td></tr>
                      </table>

                      @if ($assignment->status === \App\Models\AssetAssignment::STATUS_RETURNED)
                        <h6 class="fw-bold text-success mb-2">Pengembalian (Return)</h6>
                        <table class="table table-sm table-borderless mb-0">
                          <tr><th class="w-40 text-muted">No. BAST Kembali</th><td class="fw-bold">{{ $assignment->return_number }}</td></tr>
                          <tr><th class="text-muted">Tanggal Kembali</th><td>{{ $assignment->returned_date?->format('d M Y') }}</td></tr>
                          <tr><th class="text-muted">Kondisi Saat Kembali</th><td><span class="badge text-bg-light border">{{ ucfirst($assignment->condition_on_return) }}</span></td></tr>
                          <tr><th class="text-muted">Penerima Logistik</th><td>{{ $assignment->receivedBy?->name ?? 'Asset Officer' }}</td></tr>
                          <tr><th class="text-muted">Catatan Pengembalian</th><td><small class="text-secondary">{{ $assignment->return_notes ?? '-' }}</small></td></tr>
                        </table>
                      @endif
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                    </div>
                  </div>
                </div>
              </div>

              @if (auth()->user()?->hasPermission('asset.manage') && $assignment->status === \App\Models\AssetAssignment::STATUS_ACTIVE)
                <!-- Modal Return Asset -->
                <div class="modal fade" id="modalReturnAsset{{ $assignment->id }}" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                      <form action="{{ route('assets.assignments.return', $assignment) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                          <h5 class="modal-title fw-bold">
                            <i class="bi bi-box-arrow-in-down me-1"></i> Form Pengembalian Aset
                          </h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <div class="alert alert-light border small mb-3">
                            <strong>Aset:</strong> {{ $assignment->asset?->name }} ({{ $assignment->asset?->asset_code }})<br>
                            <strong>Pemegang:</strong> {{ $assignment->employee?->full_name }} &bull; BAST Serah: {{ $assignment->handover_number }}
                          </div>

                          <div class="mb-3">
                            <label class="form-label small fw-semibold">No. BAST Pengembalian <span class="text-danger">*</span></label>
                            <input type="text" name="return_number" class="form-control font-monospace" value="BAST-RET-{{ date('Ym') }}-{{ str_pad($assignment->id, 4, '0', STR_PAD_LEFT) }}" required>
                          </div>

                          <div class="mb-3">
                            <label class="form-label small fw-semibold">Tanggal Pengembalian Fisik <span class="text-danger">*</span></label>
                            <input type="date" name="returned_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                          </div>

                          <div class="mb-3">
                            <label class="form-label small fw-semibold">Kondisi Fisik Saat Dikembalikan <span class="text-danger">*</span></label>
                            <select name="condition_on_return" class="form-select" required>
                              <option value="good" selected>Baik / Prima (Berfungsi Penuh)</option>
                              <option value="fair">Cukup (Terdapat Baret Pemakaian Normal)</option>
                              <option value="damaged">Rusak Ringan (Perlu Servis Komponen)</option>
                              <option value="under_repair">Sedang Rusak / Tidak Menyala</option>
                              <option value="disposed">Rusak Berat / Afkir</option>
                            </select>
                          </div>

                          <div class="mb-3">
                            <label class="form-label small fw-semibold">Status Aset Berikutnya di Sistem <span class="text-danger">*</span></label>
                            <select name="next_asset_status" class="form-select" required>
                              <option value="available" selected>Tersedia di Gudang (Siap Alokasi Pegawai Lain)</option>
                              <option value="maintenance">Karantina Servis / Maintenance</option>
                              <option value="disposed">Afkir / Dihapuskan dari Inventaris</option>
                            </select>
                          </div>

                          <div class="mb-3">
                            <label class="form-label small fw-semibold">Catatan Pemeriksaan Kelengkapan</label>
                            <textarea name="return_notes" rows="3" class="form-control" placeholder="Contoh: Charger lengkap, box bawaan ada, layar mulus tanpa dead pixel.."></textarea>
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                          <button type="submit" class="btn btn-success btn-sm">Konfirmasi Pengembalian</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              @endif
            @empty
              <tr>
                <td colspan="7" class="text-center text-muted py-4">
                  <i class="bi bi-clock-history fs-2 d-block mb-2 text-secondary"></i>
                  Belum ada catatan riwayat serah terima aset.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      @if ($assignments->hasPages())
        <div class="p-3 border-top">
          {{ $assignments->links() }}
        </div>
      @endif
    </div>
  </div>

  @if (auth()->user()?->hasPermission('asset.manage'))
    <!-- Modal Penyerahan Aset Baru -->
    <div class="modal fade" id="modalHandoverAsset" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <form action="{{ route('assets.assignments.handover') }}" method="POST">
            @csrf
            <div class="modal-header">
              <h5 class="modal-title fw-bold">
                <i class="bi bi-box-arrow-up-right me-1"></i> Form Penyerahan Aset ke Pegawai
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <label class="form-label small fw-semibold">Pilih Aset Tersedia di Gudang <span class="text-danger">*</span></label>
                <select name="asset_id" class="form-select" required>
                  <option value="">-- Pilih Perangkat Tersedia --</option>
                  @foreach ($availableAssets as $avAsset)
                    <option value="{{ $avAsset->id }}">
                      {{ $avAsset->name }} [{{ $avAsset->asset_code }}] - {{ $avAsset->category?->name }}
                    </option>
                  @endforeach
                </select>
                @if ($availableAssets->isEmpty())
                  <small class="text-danger d-block mt-1">Tidak ada aset berstatus "Tersedia di Gudang". Tambahkan master aset terlebih dahulu.</small>
                @endif
              </div>

              <div class="mb-3">
                <label class="form-label small fw-semibold">Pilih Pegawai Penerima <span class="text-danger">*</span></label>
                <select name="employee_id" class="form-select" required>
                  <option value="">-- Pilih Pegawai --</option>
                  @foreach ($employees as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->full_name }} ({{ $emp->employee_number }}) - {{ $emp->department?->name }}</option>
                  @endforeach
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label small fw-semibold">Nomor BAST Penyerahan <span class="text-danger">*</span></label>
                <input type="text" name="handover_number" class="form-control font-monospace" value="BAST-HO-{{ date('Ym') }}-{{ rand(1000, 9999) }}" required>
              </div>

              <div class="mb-3">
                <label class="form-label small fw-semibold">Tanggal Penyerahan <span class="text-danger">*</span></label>
                <input type="date" name="assigned_date" class="form-control" value="{{ date('Y-m-d') }}" required>
              </div>

              <div class="mb-3">
                <label class="form-label small fw-semibold">Kondisi Fisik Saat Diserahkan <span class="text-danger">*</span></label>
                <select name="condition_on_assignment" class="form-select" required>
                  <option value="good" selected>Baik / Prima (Siap Pakai)</option>
                  <option value="fair">Cukup (Kondisi Berfungsi)</option>
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label small fw-semibold">Catatan Kelengkapan &amp; Aksesoris</label>
                <textarea name="assignment_notes" rows="3" class="form-control" placeholder="Contoh: Unit laptop, kabel charger, tas laptop original, mouse nirkabel.."></textarea>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-primary btn-sm" {{ $availableAssets->isEmpty() ? 'disabled' : '' }}>
                Konfirmasi Penyerahan
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif
@endsection
