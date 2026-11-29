@extends('layouts.app')

@section('title', 'Perusahaan & Cabang — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb
    title="Perusahaan & Cabang"
    :items="[['label' => 'Organisasi'], ['label' => 'Perusahaan & Cabang']]"
  />
@endsection

@section('content')
  @if ($company)
    <x-card title="Profil Perusahaan" variant="info" class="mb-4">
      <div class="row">
        <div class="col-md-4">
          <div class="text-muted small">Kode / Nama Perusahaan</div>
          <div class="fw-semibold">{{ $company->code }} &mdash; {{ $company->name }}</div>
        </div>
        <div class="col-md-4">
          <div class="text-muted small">Industri</div>
          <div>{{ $company->industry ?? '-' }}</div>
        </div>
        <div class="col-md-4">
          <div class="text-muted small">Kontak</div>
          <div>{{ $company->email ?? '-' }} | {{ $company->phone ?? '-' }}</div>
        </div>
      </div>
    </x-card>
  @endif

  <div class="row">
    <div class="col-lg-8">
      <x-card title="Daftar Cabang / Lokasi">
        <x-table>
          <x-slot:head>
            <tr>
              <th>Kode</th>
              <th>Nama Cabang</th>
              <th>Kota</th>
              <th>Telepon</th>
              <th>Status</th>
            </tr>
          </x-slot:head>
          @forelse ($branches as $branch)
            <tr>
              <td><code>{{ $branch->code }}</code></td>
              <td>
                {{ $branch->name }}
                @if ($branch->is_headquarters)
                  <span class="badge text-bg-primary ms-1">HQ</span>
                @endif
              </td>
              <td>{{ $branch->city ?? '-' }}</td>
              <td>{{ $branch->phone ?? '-' }}</td>
              <td>
                <x-status-badge :status="$branch->is_active ? 'active' : 'inactive'" />
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-3">Belum ada data cabang.</td>
            </tr>
          @endforelse
          <x-slot:pagination>
            {{ $branches->links() }}
          </x-slot:pagination>
        </x-table>
      </x-card>
    </div>

    <div class="col-lg-4">
      <x-card title="Tambah Cabang" variant="secondary">
        <form method="POST" action="{{ route('organization.branches.store') }}">
          @csrf
          <input type="hidden" name="company_id" value="{{ $company?->id }}" />
          <x-form-field name="code" label="Kode Cabang" placeholder="BR-SMG" required />
          <x-form-field name="name" label="Nama Cabang" placeholder="Cabang Semarang" required />
          <x-form-field name="city" label="Kota" placeholder="Semarang" />
          <x-form-field name="phone" label="Telepon" placeholder="024-5550400" />
          <x-form-field name="address" type="textarea" label="Alamat" />
          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="is_headquarters" value="1" id="isHqCheck" />
            <label class="form-check-label" for="isHqCheck">Kantor Pusat (HQ)</label>
          </div>
          <button type="submit" class="btn btn-primary w-100">Simpan Cabang</button>
        </form>
      </x-card>
    </div>
  </div>
@endsection
