@extends('layouts.app')

@section('title', 'Master Jenis Cuti & Saldo Cuti Pegawai — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Jenis & Saldo Cuti" :items="[['label' => 'Waktu & Kehadiran'], ['label' => 'Cuti & Izin'], ['label' => 'Jenis & Saldo Cuti']]" />
@endsection

@section('content')
  <div class="row">
    <!-- Kolom Kiri: Master Jenis Cuti -->
    <div class="col-lg-5 mb-4">
      <x-card title="Master Jenis Cuti &amp; Izin" variant="primary">
        <x-slot:actions>
          @if (auth()->user()->hasPermission('leave.manage'))
            <button type="button" class="btn btn-sm btn-light text-primary fw-semibold" data-bs-toggle="collapse" data-bs-target="#collapseAddLeaveType">
              <i class="bi bi-plus-circle me-1"></i> Tambah Jenis
            </button>
          @endif
        </x-slot:actions>

        @if (auth()->user()->hasPermission('leave.manage'))
          <div class="collapse mb-3" id="collapseAddLeaveType">
            <div class="card card-body bg-light border p-3">
              <h6 class="fw-bold mb-2">Tambah Master Jenis Cuti Baru</h6>
              <form method="POST" action="{{ route('leaves.types.store') }}">
                @csrf
                <div class="row g-2">
                  <div class="col-md-5">
                    <x-form-field label="Kode Cuti" name="code" placeholder="misal: CT-TAHUNAN" required />
                  </div>
                  <div class="col-md-7">
                    <x-form-field label="Nama Cuti" name="name" placeholder="Cuti Tahunan" required />
                  </div>
                  <div class="col-md-6">
                    <x-form-field label="Kuota Default (Hari)" name="default_quota" type="number" value="12" required />
                  </div>
                  <div class="col-md-6 pt-md-4">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="is_paid" value="1" id="isPaidCheck" checked>
                      <label class="form-check-label small" for="isPaidCheck">Cuti Berbayar (Paid)</label>
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" name="requires_attachment" value="1" id="requiresAttachmentCheck">
                      <label class="form-check-label small" for="requiresAttachmentCheck">Wajib Melampirkan Bukti (misal: Surat Dokter)</label>
                    </div>
                  </div>
                  <div class="col-12">
                    <x-form-field label="Deskripsi / Aturan Cuti" name="description" placeholder="Keterangan aturan atau batasan pengambilan cuti..." />
                  </div>
                </div>
                <div class="text-end mt-2">
                  <button type="submit" class="btn btn-sm btn-primary">Simpan Master Cuti</button>
                </div>
              </form>
            </div>
          </div>
        @endif

        <x-table>
          <x-slot:head>
            <tr>
              <th>Kode &amp; Nama</th>
              <th>Kuota</th>
              <th>Sifat</th>
              <th>Status</th>
              <th class="text-end">Aksi</th>
            </tr>
          </x-slot:head>
          @forelse ($leaveTypes as $type)
            <tr>
              <td>
                <div class="fw-semibold">{{ $type->name }}</div>
                <small class="text-muted"><code>{{ $type->code }}</code></small>
              </td>
              <td>{{ $type->default_quota }} hr</td>
              <td>
                @if ($type->is_paid)
                  <span class="badge bg-success-subtle text-success border">Paid</span>
                @else
                  <span class="badge bg-secondary-subtle text-secondary border">Unpaid</span>
                @endif
              </td>
              <td>
                <x-status-badge :status="$type->is_active ? 'active' : 'inactive'" :label="$type->is_active ? 'Aktif' : 'Nonaktif'" />
              </td>
              <td class="text-end">
                @if (auth()->user()->hasPermission('leave.manage'))
                  <form method="POST" action="{{ route('leaves.types.toggle', $type) }}" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="{{ $type->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                      <i class="bi {{ $type->is_active ? 'bi-toggle-on text-success' : 'bi-toggle-off text-muted' }}"></i>
                    </button>
                  </form>
                @else
                  <span class="text-muted small">-</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-3">Belum ada jenis cuti.</td>
            </tr>
          @endforelse
        </x-table>
      </x-card>
    </div>

    <!-- Kolom Kanan: Saldo Cuti Pegawai -->
    <div class="col-lg-7 mb-4">
      <x-card title="Saldo Cuti Pegawai (Tahun {{ $selectedYear }})" variant="info">
        <x-slot:actions>
          @if (auth()->user()->hasPermission('leave.manage'))
            <button type="button" class="btn btn-sm btn-light text-info fw-semibold" data-bs-toggle="collapse" data-bs-target="#collapseAdjustBalance">
              <i class="bi bi-pencil me-1"></i> Penyesuaian Saldo
            </button>
          @endif
        </x-slot:actions>

        <!-- Filter Tahun & Departemen -->
        <form method="GET" action="{{ route('leaves.types.index') }}" class="row g-2 mb-3 align-items-center">
          <div class="col-md-3">
            <label class="form-label small text-muted mb-1">Tahun Periode</label>
            <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
              @for ($y = now()->year + 1; $y >= now()->year - 2; $y--)
                <option value="{{ $y }}" @selected($selectedYear === $y)>{{ $y }}</option>
              @endfor
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label small text-muted mb-1">Departemen</label>
            <select name="department_id" class="form-select form-select-sm" onchange="this.form.submit()">
              <option value="">-- Semua Departemen --</option>
              @foreach ($departments as $id => $name)
                <option value="{{ $id }}" @selected((string)$departmentId === (string)$id)>{{ $name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-5">
            <label class="form-label small text-muted mb-1">Cari Pegawai</label>
            <div class="input-group input-group-sm">
              <input type="text" name="q" class="form-control" placeholder="Nama / NIP..." value="{{ $search }}">
              <button class="btn btn-outline-secondary" type="submit"><i class="bi bi-search"></i></button>
            </div>
          </div>
        </form>

        @if (auth()->user()->hasPermission('leave.manage'))
          <div class="collapse mb-3" id="collapseAdjustBalance">
            <div class="card card-body bg-light border p-3">
              <h6 class="fw-bold mb-2">Penyesuaian Saldo Cuti Pegawai</h6>
              <form method="POST" action="{{ route('leaves.balances.adjust') }}">
                @csrf
                <input type="hidden" name="year" value="{{ $selectedYear }}" />
                <div class="row g-2">
                  <div class="col-md-6">
                    <label class="form-label small">Pegawai <span class="text-danger">*</span></label>
                    <select name="employee_id" class="form-select form-select-sm" required>
                      <option value="">-- Pilih Pegawai --</option>
                      @foreach ($employees as $emp)
                        <option value="{{ $emp->id }}">
                          {{ $emp->employee_number }} - {{ $emp->full_name }}
                        </option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small">Jenis Cuti <span class="text-danger">*</span></label>
                    <select name="leave_type_id" class="form-select form-select-sm" required>
                      @foreach ($leaveTypes as $lt)
                        <option value="{{ $lt->id }}">{{ $lt->name }} (Default: {{ $lt->default_quota }} hr)</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-6">
                    <x-form-field label="Saldo Awal / Hak (Hari)" name="beginning_balance" type="number" value="12" required />
                  </div>
                  <div class="col-md-6">
                    <x-form-field label="Saldo Terpakai (Hari)" name="used_balance" type="number" value="0" required />
                  </div>
                </div>
                <div class="text-end mt-2">
                  <button type="submit" class="btn btn-sm btn-info text-white">Simpan Penyesuaian Saldo</button>
                </div>
              </form>
            </div>
          </div>
        @endif

        <x-table>
          <x-slot:head>
            <tr>
              <th>Pegawai</th>
              <th>Jenis Cuti</th>
              <th>Saldo Awal</th>
              <th>Terpakai</th>
              <th>Sisa Saldo</th>
            </tr>
          </x-slot:head>
          @forelse ($balances as $b)
            <tr>
              <td>
                <div class="fw-semibold">{{ $b->employee?->full_name }}</div>
                <small class="text-muted"><code>{{ $b->employee?->employee_number }}</code> &bull; {{ $b->employee?->department?->name }}</small>
              </td>
              <td>
                <span class="badge bg-light text-dark border">{{ $b->leaveType?->name }}</span>
              </td>
              <td>{{ $b->beginning_balance }} hari</td>
              <td class="text-danger fw-semibold">{{ $b->used_balance }} hari</td>
              <td>
                <span class="badge {{ $b->remaining_balance > 0 ? 'bg-success' : 'bg-secondary' }} fs-6">
                  {{ $b->remaining_balance }} hari
                </span>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-4">
                Belum ada data saldo cuti untuk kriteria ini pada tahun {{ $selectedYear }}.
              </td>
            </tr>
          @endforelse
          <x-slot:pagination>{{ $balances->links() }}</x-slot:pagination>
        </x-table>
      </x-card>
    </div>
  </div>
@endsection
