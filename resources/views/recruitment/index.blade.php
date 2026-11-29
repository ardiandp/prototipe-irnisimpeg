@extends('layouts.app')

@section('title', 'Rekrutmen — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Rekrutmen" :items="[['label' => 'Rekrutmen']]" />
@endsection

@section('content')
  <div class="row">
    <div class="col-lg-8">
      <x-card title="Daftar Lowongan Pekerjaan (Vacancy)" class="mb-4">
        <x-table>
          <x-slot:head>
            <tr>
              <th>Kode</th>
              <th>Judul Lowongan</th>
              <th>Departemen / Cabang</th>
              <th>Kuota</th>
              <th>Status</th>
              <th class="text-end">Aksi</th>
            </tr>
          </x-slot:head>
          @forelse ($vacancies as $vacancy)
            <tr>
              <td><code>{{ $vacancy->code }}</code></td>
              <td>
                <div class="fw-semibold">{{ $vacancy->title }}</div>
                <small class="text-muted">{{ $vacancy->position?->title }}</small>
              </td>
              <td>{{ $vacancy->department?->name }} / {{ $vacancy->branch?->name ?? 'Semua' }}</td>
              <td>{{ $vacancy->quota }}</td>
              <td><x-status-badge :status="$vacancy->status === 'open' ? 'active' : ($vacancy->status === 'closed' ? 'inactive' : 'draft')" :label="ucfirst($vacancy->status)" /></td>
              <td class="text-end">
                <a href="{{ route('recruitment.candidates.index', ['vacancy_id' => $vacancy->id]) }}" class="btn btn-sm btn-outline-info me-1" title="Lihat Pelamar">
                  <i class="bi bi-people"></i>
                </a>
                @if (auth()->user()->hasPermission('recruitment.manage'))
                  <form method="POST" action="{{ route('recruitment.vacancies.status', $vacancy) }}" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $vacancy->status === 'open' ? 'closed' : 'open' }}" />
                    <button type="submit" class="btn btn-sm btn-outline-secondary">
                      {{ $vacancy->status === 'open' ? 'Tutup' : 'Buka' }}
                    </button>
                  </form>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted py-3">Belum ada lowongan.</td></tr>
          @endforelse
          <x-slot:pagination>{{ $vacancies->links() }}</x-slot:pagination>
        </x-table>
      </x-card>

      <x-card title="Manpower Request (Permintaan Tenaga Kerja)" variant="info">
        <x-table>
          <x-slot:head>
            <tr>
              <th>No. Request</th>
              <th>Departemen &amp; Jabatan</th>
              <th>Kebutuhan</th>
              <th>Pemohon</th>
              <th>Status</th>
            </tr>
          </x-slot:head>
          @forelse ($manpowerRequests as $mpr)
            <tr>
              <td><code>{{ $mpr->request_number }}</code></td>
              <td>{{ $mpr->department?->name }} &mdash; {{ $mpr->position?->title }}</td>
              <td>{{ $mpr->headcount_requested }} orang ({{ $mpr->employment_type }})</td>
              <td>{{ $mpr->requester?->name }}</td>
              <td><x-status-badge :status="$mpr->status" /></td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-3">Belum ada manpower request.</td></tr>
          @endforelse
          <x-slot:pagination>{{ $manpowerRequests->links() }}</x-slot:pagination>
        </x-table>
      </x-card>
    </div>

    @if (auth()->user()->hasPermission('recruitment.manage'))
      <div class="col-lg-4">
        <x-card title="Buka Lowongan Baru" variant="primary" class="mb-4">
          <form method="POST" action="{{ route('recruitment.vacancies.store') }}">
            @csrf
            <x-form-field name="title" label="Judul Lowongan" placeholder="Full Stack Developer" required />
            <x-form-field name="department_id" type="select" label="Departemen" placeholder="-- Pilih --" :options="$departments" required />
            <x-form-field name="position_id" type="select" label="Jabatan" placeholder="-- Pilih --" :options="$positions" required />
            <x-form-field name="branch_id" type="select" label="Cabang" placeholder="-- Semua Cabang --" :options="$branches" />
            <x-form-field name="manpower_request_id" type="select" label="Ref. Manpower Request" placeholder="-- Opsional --" :options="$manpowerOptions" />
            <div class="row">
              <div class="col-6">
                <x-form-field name="quota" type="number" label="Kuota" value="1" required />
              </div>
              <div class="col-6">
                <x-form-field name="status" type="select" label="Status" value="open" :options="['open' => 'Open', 'draft' => 'Draft', 'closed' => 'Closed']" required />
              </div>
            </div>
            <x-form-field name="closing_date" type="date" label="Tanggal Tutup" />
            <x-form-field name="description" type="textarea" label="Deskripsi" />
            <button type="submit" class="btn btn-primary w-100">Simpan Lowongan</button>
          </form>
        </x-card>

        <x-card title="Ajukan Manpower Request" variant="secondary">
          <form method="POST" action="{{ route('recruitment.manpower.store') }}">
            @csrf
            <x-form-field name="department_id" type="select" label="Departemen" placeholder="-- Pilih --" :options="$departments" required />
            <x-form-field name="position_id" type="select" label="Jabatan" placeholder="-- Pilih --" :options="$positions" required />
            <x-form-field name="branch_id" type="select" label="Cabang" placeholder="-- Opsional --" :options="$branches" />
            <div class="row">
              <div class="col-6">
                <x-form-field name="headcount_requested" type="number" label="Jumlah" value="1" required />
              </div>
              <div class="col-6">
                <x-form-field name="employment_type" type="select" label="Tipe" value="permanent" :options="['permanent' => 'Tetap', 'contract' => 'Kontrak', 'intern' => 'Magang']" required />
              </div>
            </div>
            <x-form-field name="target_start_date" type="date" label="Target Mulai" />
            <x-form-field name="justification" type="textarea" label="Justifikasi Kebutuhan" required />
            <button type="submit" class="btn btn-secondary w-100">Ajukan Manpower</button>
          </form>
        </x-card>
      </div>
    @endif
  </div>
@endsection
