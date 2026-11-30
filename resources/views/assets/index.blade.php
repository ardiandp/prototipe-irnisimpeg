@extends('layouts.app')

@section('title', 'Master Aset & Inventaris — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Master Aset &amp; Inventaris" :items="[['label' => 'Kepatuhan &amp; Aset'], ['label' => 'Aset']]" />
@endsection

@section('content')
  <!-- Metrik Statistik -->
  <div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-primary text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Total Aset Tercatat</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['total_assets'] }}</div>
          </div>
          <i class="bi bi-laptop display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Inventaris barang &amp; sarana kerja</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-info text-dark p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-dark fw-semibold text-uppercase opacity-75">Digunakan Pegawai</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['assigned_assets'] }}</div>
          </div>
          <i class="bi bi-person-check-fill display-5 opacity-50"></i>
        </div>
        <small class="mt-2 text-dark opacity-75">Aset aktif dialokasikan</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-success text-white p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-white-50 fw-semibold text-uppercase">Tersedia di Gudang</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['available_assets'] }}</div>
          </div>
          <i class="bi bi-box-seam display-5 text-white-50"></i>
        </div>
        <small class="mt-2 text-white-50">Siap dialokasikan untuk pegawai</small>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="card border-0 shadow-sm rounded-3 bg-warning text-dark p-3 h-100">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-dark fw-semibold text-uppercase opacity-75">Dalam Perbaikan</div>
            <div class="display-6 fw-bold mt-1">{{ $metrics['maintenance_assets'] }}</div>
          </div>
          <i class="bi bi-tools display-5 opacity-50"></i>
        </div>
        <small class="mt-2 text-dark opacity-75">Servis &amp; perbaikan berkala</small>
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
          <i class="bi bi-boxes me-2 text-primary"></i> Daftar Master Aset Perusahaan
        </h5>
        <div class="d-flex gap-2">
          <a href="{{ route('assets.assignments.index') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-arrow-left-right me-1"></i> Penyerahan &amp; Pengembalian
          </a>
          @if (auth()->user()?->hasPermission('asset.manage'))
            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddCategory">
              <i class="bi bi-folder-plus me-1"></i> Tambah Kategori
            </button>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalAddAsset">
              <i class="bi bi-plus-circle me-1"></i> Registrasi Aset Baru
            </button>
          @endif
        </div>
      </div>

      <!-- Filter Bar -->
      <form method="GET" action="{{ route('assets.index') }}" class="row g-2 align-items-end">
        <div class="col-md-3">
          <label class="form-label small fw-semibold text-muted mb-1">Kategori Aset</label>
          <select name="category_id" class="form-select form-select-sm">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $cat)
              <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }} ({{ $cat->code }})
              </option>
            @endforeach
          </select>
        </div>

        <div class="col-md-2">
          <label class="form-label small fw-semibold text-muted mb-1">Status Alokasi</label>
          <select name="status" class="form-select form-select-sm">
            <option value="">Semua Status</option>
            <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Tersedia di Gudang</option>
            <option value="assigned" {{ request('status') === 'assigned' ? 'selected' : '' }}>Digunakan Pegawai</option>
            <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Dalam Servis</option>
            <option value="disposed" {{ request('status') === 'disposed' ? 'selected' : '' }}>Afkir/Dihapus</option>
            <option value="lost" {{ request('status') === 'lost' ? 'selected' : '' }}>Hilang</option>
          </select>
        </div>

        <div class="col-md-2">
          <label class="form-label small fw-semibold text-muted mb-1">Kondisi Fisik</label>
          <select name="condition" class="form-select form-select-sm">
            <option value="">Semua Kondisi</option>
            <option value="good" {{ request('condition') === 'good' ? 'selected' : '' }}>Baik / Prima</option>
            <option value="fair" {{ request('condition') === 'fair' ? 'selected' : '' }}>Cukup Berfungsi</option>
            <option value="damaged" {{ request('condition') === 'damaged' ? 'selected' : '' }}>Rusak Ringan</option>
            <option value="under_repair" {{ request('condition') === 'under_repair' ? 'selected' : '' }}>Sedang Servis</option>
            <option value="disposed" {{ request('condition') === 'disposed' ? 'selected' : '' }}>Rusak Total / Afkir</option>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label small fw-semibold text-muted mb-1">Pencarian</label>
          <input type="text" name="search" class="form-control form-control-sm" placeholder="Kode / Nama / Serial / Pemegang..." value="{{ request('search') }}">
        </div>

        <div class="col-md-2 d-flex gap-1">
          <button type="submit" class="btn btn-secondary btn-sm w-100">
            <i class="bi bi-filter me-1"></i> Filter
          </button>
          @if (request()->hasAny(['category_id', 'status', 'condition', 'search']))
            <a href="{{ route('assets.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset Filter">
              <i class="bi bi-arrow-counterclockwise"></i>
            </a>
          @endif
        </div>
      </form>
    </div>
  </div>

  <!-- Asset Table -->
  <div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="ps-3">Kode Aset</th>
              <th>Nama &amp; Spesifikasi</th>
              <th>Kategori &amp; Merek</th>
              <th>Kondisi Fisik</th>
              <th>Status Alokasi</th>
              <th>Pemegang Saat Ini</th>
              <th class="text-end pe-3">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($assets as $asset)
              <tr>
                <td class="ps-3 text-nowrap">
                  <span class="fw-bold text-primary">{{ $asset->asset_code }}</span>
                  @if ($asset->serial_number)
                    <div class="small text-muted font-monospace">SN: {{ $asset->serial_number }}</div>
                  @endif
                </td>
                <td>
                  <div class="fw-semibold">{{ $asset->name }}</div>
                  @if ($asset->model_type)
                    <div class="small text-muted">{{ $asset->model_type }}</div>
                  @endif
                </td>
                <td>
                  <div><span class="badge bg-secondary-subtle text-secondary-emphasis">{{ $asset->category?->name }}</span></div>
                  <small class="text-muted">{{ $asset->brand ?? '-' }}</small>
                </td>
                <td>
                  <span class="badge {{ $asset->condition_badge }}">
                    {{ $asset->condition_label }}
                  </span>
                </td>
                <td>
                  <span class="badge {{ $asset->status_badge }}">
                    {{ $asset->status_label }}
                  </span>
                </td>
                <td>
                  @if ($asset->currentEmployee)
                    <div class="fw-semibold">{{ $asset->currentEmployee->full_name }}</div>
                    <small class="text-muted">{{ $asset->currentEmployee->department?->name ?? '-' }} ({{ $asset->currentEmployee->employee_number }})</small>
                  @else
                    <span class="text-muted fst-italic">- Tersimpan di Gudang -</span>
                  @endif
                </td>
                <td class="text-end pe-3 text-nowrap">
                  <button type="button" class="btn btn-outline-info btn-sm" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $asset->id }}" title="Lihat Detail">
                    <i class="bi bi-eye"></i>
                  </button>
                  @if (auth()->user()?->hasPermission('asset.manage'))
                    <button type="button" class="btn btn-outline-primary btn-sm ms-1" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $asset->id }}" title="Ubah Data">
                      <i class="bi bi-pencil"></i>
                    </button>
                  @endif
                </td>
              </tr>

              <!-- Modal Detail -->
              <div class="modal fade" id="modalDetail{{ $asset->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title fw-bold">
                        <i class="bi bi-info-circle me-1"></i> Rincian Aset [{{ $asset->asset_code }}]
                      </h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <table class="table table-sm table-borderless mb-0">
                        <tr><th class="w-40 text-muted">Nama Aset</th><td class="fw-bold">{{ $asset->name }}</td></tr>
                        <tr><th class="text-muted">Kategori</th><td>{{ $asset->category?->name }} ({{ $asset->category?->code }})</td></tr>
                        <tr><th class="text-muted">Merek &amp; Model</th><td>{{ $asset->brand ?? '-' }} / {{ $asset->model_type ?? '-' }}</td></tr>
                        <tr><th class="text-muted">Nomor Seri</th><td class="font-monospace">{{ $asset->serial_number ?? '-' }}</td></tr>
                        <tr><th class="text-muted">Lokasi Cabang</th><td>{{ $asset->branch?->name ?? 'Kantor Pusat' }}</td></tr>
                        <tr><th class="text-muted">Status Alokasi</th><td><span class="badge {{ $asset->status_badge }}">{{ $asset->status_label }}</span></td></tr>
                        <tr><th class="text-muted">Kondisi Fisik</th><td><span class="badge {{ $asset->condition_badge }}">{{ $asset->condition_label }}</span></td></tr>
                        <tr>
                          <th class="text-muted">Pemegang Saat Ini</th>
                          <td>
                            @if ($asset->currentEmployee)
                              <strong>{{ $asset->currentEmployee->full_name }}</strong><br>
                              <span class="small text-muted">{{ $asset->currentEmployee->department?->name }} &bull; {{ $asset->currentEmployee->employee_number }}</span>
                            @else
                              <span class="text-muted fst-italic">Tersimpan di Gudang / Tidak Dipinjamkan</span>
                            @endif
                          </td>
                        </tr>
                        <tr><th class="text-muted">Tanggal Pembelian</th><td>{{ $asset->purchase_date?->format('d M Y') ?? '-' }}</td></tr>
                        <tr><th class="text-muted">Estimasi Biaya</th><td>{{ $asset->purchase_cost ? 'Rp ' . number_format($asset->purchase_cost, 0, ',', '.') : '-' }}</td></tr>
                        <tr><th class="text-muted">Spesifikasi Teknis</th><td><small class="text-secondary">{{ $asset->specifications ?? '-' }}</small></td></tr>
                        <tr><th class="text-muted">Catatan Tambahan</th><td><small class="text-secondary">{{ $asset->notes ?? '-' }}</small></td></tr>
                      </table>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                    </div>
                  </div>
                </div>
              </div>

              @if (auth()->user()?->hasPermission('asset.manage'))
                <!-- Modal Edit Aset -->
                <div class="modal fade" id="modalEdit{{ $asset->id }}" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                      <form action="{{ route('assets.update', $asset) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                          <h5 class="modal-title fw-bold">
                            <i class="bi bi-pencil-square me-1"></i> Edit Data Aset [{{ $asset->asset_code }}]
                          </h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <div class="row g-3">
                            <div class="col-md-6">
                              <label class="form-label small fw-semibold">Nama Perangkat / Aset <span class="text-danger">*</span></label>
                              <input type="text" name="name" class="form-control" value="{{ $asset->name }}" required>
                            </div>
                            <div class="col-md-6">
                              <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                              <select name="asset_category_id" class="form-select" required>
                                @foreach ($categories as $cat)
                                  <option value="{{ $cat->id }}" {{ $asset->asset_category_id == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                  </option>
                                @endforeach
                              </select>
                            </div>

                            <div class="col-md-4">
                              <label class="form-label small fw-semibold">Merek</label>
                              <input type="text" name="brand" class="form-control" value="{{ $asset->brand }}">
                            </div>
                            <div class="col-md-4">
                              <label class="form-label small fw-semibold">Tipe / Model</label>
                              <input type="text" name="model_type" class="form-control" value="{{ $asset->model_type }}">
                            </div>
                            <div class="col-md-4">
                              <label class="form-label small fw-semibold">Nomor Seri (Serial Number)</label>
                              <input type="text" name="serial_number" class="form-control font-monospace" value="{{ $asset->serial_number }}">
                            </div>

                            <div class="col-md-4">
                              <label class="form-label small fw-semibold">Status Alokasi <span class="text-danger">*</span></label>
                              <select name="status" class="form-select" required>
                                <option value="available" {{ $asset->status === 'available' ? 'selected' : '' }}>Tersedia di Gudang</option>
                                <option value="assigned" {{ $asset->status === 'assigned' ? 'selected' : '' }}>Digunakan Pegawai</option>
                                <option value="maintenance" {{ $asset->status === 'maintenance' ? 'selected' : '' }}>Dalam Servis / Perbaikan</option>
                                <option value="disposed" {{ $asset->status === 'disposed' ? 'selected' : '' }}>Afkir / Dihapus</option>
                                <option value="lost" {{ $asset->status === 'lost' ? 'selected' : '' }}>Hilang</option>
                              </select>
                            </div>
                            <div class="col-md-4">
                              <label class="form-label small fw-semibold">Kondisi Fisik <span class="text-danger">*</span></label>
                              <select name="condition" class="form-select" required>
                                <option value="good" {{ $asset->condition === 'good' ? 'selected' : '' }}>Baik / Prima</option>
                                <option value="fair" {{ $asset->condition === 'fair' ? 'selected' : '' }}>Cukup / Berfungsi Normal</option>
                                <option value="damaged" {{ $asset->condition === 'damaged' ? 'selected' : '' }}>Rusak Ringan</option>
                                <option value="under_repair" {{ $asset->condition === 'under_repair' ? 'selected' : '' }}>Sedang Diperbaiki</option>
                                <option value="disposed" {{ $asset->condition === 'disposed' ? 'selected' : '' }}>Rusak Total / Afkir</option>
                              </select>
                            </div>
                            <div class="col-md-4">
                              <label class="form-label small fw-semibold">Pegawai Pemegang</label>
                              <select name="current_employee_id" class="form-select">
                                <option value="">- Tanpa Pemegang (Gudang) -</option>
                                @foreach ($employees as $emp)
                                  <option value="{{ $emp->id }}" {{ $asset->current_employee_id == $emp->id ? 'selected' : '' }}>
                                    {{ $emp->full_name }} ({{ $emp->employee_number }})
                                  </option>
                                @endforeach
                              </select>
                            </div>

                            <div class="col-md-6">
                              <label class="form-label small fw-semibold">Tanggal Pembelian</label>
                              <input type="date" name="purchase_date" class="form-control" value="{{ $asset->purchase_date?->format('Y-m-d') }}">
                            </div>
                            <div class="col-md-6">
                              <label class="form-label small fw-semibold">Nilai Perolehan / Biaya (Rp)</label>
                              <input type="number" step="1000" name="purchase_cost" class="form-control" value="{{ $asset->purchase_cost }}">
                            </div>

                            <div class="col-12">
                              <label class="form-label small fw-semibold">Spesifikasi Teknis</label>
                              <textarea name="specifications" rows="2" class="form-control">{{ $asset->specifications }}</textarea>
                            </div>
                            <div class="col-12">
                              <label class="form-label small fw-semibold">Catatan</label>
                              <textarea name="notes" rows="2" class="form-control">{{ $asset->notes }}</textarea>
                            </div>
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                          <button type="submit" class="btn btn-primary btn-sm">Simpan Perubahan</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              @endif
            @empty
              <tr>
                <td colspan="7" class="text-center text-muted py-4">
                  <i class="bi bi-box-seam fs-2 d-block mb-2 text-secondary"></i>
                  Belum ada aset terdaftar yang cocok dengan kriteria filter.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      @if ($assets->hasPages())
        <div class="p-3 border-top">
          {{ $assets->links() }}
        </div>
      @endif
    </div>
  </div>

  @if (auth()->user()?->hasPermission('asset.manage'))
    <!-- Modal Registrasi Aset Baru -->
    <div class="modal fade" id="modalAddAsset" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <form action="{{ route('assets.store') }}" method="POST">
            @csrf
            <div class="modal-header">
              <h5 class="modal-title fw-bold">
                <i class="bi bi-plus-circle me-1"></i> Registrasi Master Aset Baru
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-4">
                  <label class="form-label small fw-semibold">Kode Aset <span class="text-danger">*</span></label>
                  <input type="text" name="asset_code" class="form-control font-monospace" placeholder="Contoh: AST-IT-2026-0042" required>
                </div>
                <div class="col-md-8">
                  <label class="form-label small fw-semibold">Nama Perangkat / Aset <span class="text-danger">*</span></label>
                  <input type="text" name="name" class="form-control" placeholder="Contoh: Laptop ThinkPad T14 Gen 4" required>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-semibold">Kategori Aset <span class="text-danger">*</span></label>
                  <select name="asset_category_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $cat)
                      <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->code }})</option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-semibold">Lokasi Kantor Cabang</label>
                  <select name="branch_id" class="form-select">
                    <option value="">-- Pilih Cabang (Opsional) --</option>
                    @foreach ($branches as $branch)
                      <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                    @endforeach
                  </select>
                </div>

                <div class="col-md-4">
                  <label class="form-label small fw-semibold">Merek</label>
                  <input type="text" name="brand" class="form-control" placeholder="Contoh: Lenovo / Dell / Apple">
                </div>
                <div class="col-md-4">
                  <label class="form-label small fw-semibold">Model / Tipe</label>
                  <input type="text" name="model_type" class="form-control" placeholder="Contoh: Core i7 16GB 512GB">
                </div>
                <div class="col-md-4">
                  <label class="form-label small fw-semibold">Serial Number</label>
                  <input type="text" name="serial_number" class="form-control font-monospace" placeholder="Contoh: SN-829381023">
                </div>

                <div class="col-md-4">
                  <label class="form-label small fw-semibold">Status Awal <span class="text-danger">*</span></label>
                  <select name="status" class="form-select" required>
                    <option value="available" selected>Tersedia di Gudang</option>
                    <option value="assigned">Langsung Digunakan Pegawai</option>
                    <option value="maintenance">Dalam Servis</option>
                  </select>
                </div>
                <div class="col-md-4">
                  <label class="form-label small fw-semibold">Kondisi Fisik <span class="text-danger">*</span></label>
                  <select name="condition" class="form-select" required>
                    <option value="good" selected>Baik / Prima</option>
                    <option value="fair">Cukup / Berfungsi</option>
                    <option value="damaged">Rusak Ringan</option>
                  </select>
                </div>
                <div class="col-md-4">
                  <label class="form-label small fw-semibold">Pegawai Pemegang (Bila Assigned)</label>
                  <select name="current_employee_id" class="form-select">
                    <option value="">-- Belum Dialokasikan --</option>
                    @foreach ($employees as $emp)
                      <option value="{{ $emp->id }}">{{ $emp->full_name }} ({{ $emp->employee_number }})</option>
                    @endforeach
                  </select>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-semibold">Tanggal Pembelian</label>
                  <input type="date" name="purchase_date" class="form-control" value="{{ date('Y-m-d') }}">
                </div>
                <div class="col-md-6">
                  <label class="form-label small fw-semibold">Nilai Biaya Perolehan (Rp)</label>
                  <input type="number" step="1000" name="purchase_cost" class="form-control" placeholder="Contoh: 15000000">
                </div>

                <div class="col-12">
                  <label class="form-label small fw-semibold">Spesifikasi Detail</label>
                  <textarea name="specifications" rows="2" class="form-control" placeholder="Rincian prosesor, RAM, SSD, aksesoris bawaan.."></textarea>
                </div>
                <div class="col-12">
                  <label class="form-label small fw-semibold">Catatan Pengadaan</label>
                  <textarea name="notes" rows="2" class="form-control" placeholder="Nomor PO pengadaan atau keterangan vendor.."></textarea>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-primary btn-sm">Daftarkan Aset</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Tambah Kategori Aset -->
    <div class="modal fade" id="modalAddCategory" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <form action="{{ route('assets.categories.store') }}" method="POST">
            @csrf
            <div class="modal-header">
              <h5 class="modal-title fw-bold">
                <i class="bi bi-folder-plus me-1"></i> Tambah Kategori Aset
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="mb-3">
                <label class="form-label small fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" placeholder="Contoh: Laptop & Komputer" required>
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Kode Kategori <span class="text-danger">*</span></label>
                <input type="text" name="code" class="form-control font-monospace" placeholder="Contoh: LAPTOP" required>
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Keterangan</label>
                <textarea name="description" rows="2" class="form-control" placeholder="Deskripsi peruntukan kategori aset.."></textarea>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
              <button type="submit" class="btn btn-primary btn-sm">Simpan Kategori</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endif
@endsection
