@extends('layouts.app')

@section('title', 'Audit Log — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb
    title="Audit Log"
    :items="[['label' => 'Administrasi Sistem'], ['label' => 'Audit Log']]"
  />
@endsection

@section('content')
  <x-card title="Jejak Audit Aktivitas Sistem">
    <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="row g-2 mb-3">
      <div class="col-md-5">
        <input
          type="search"
          name="q"
          value="{{ $search }}"
          class="form-control form-control-sm"
          placeholder="Cari ringkasan aktivitas..."
        />
      </div>
      <div class="col-md-4">
        <select name="action" class="form-select form-select-sm">
          <option value="">-- Semua Aksi --</option>
          @foreach ($actions as $act)
            <option value="{{ $act }}" @selected($action === $act)>{{ $act }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <button type="submit" class="btn btn-sm btn-outline-primary">Filter</button>
      </div>
    </form>

    <x-table>
      <x-slot:head>
        <tr>
          <th>Waktu</th>
          <th>Aktor</th>
          <th>Aksi</th>
          <th>Entitas</th>
          <th>Ringkasan</th>
        </tr>
      </x-slot:head>
      @forelse ($logs as $log)
        <tr>
          <td class="text-nowrap">{{ $log->created_at?->format('d M Y H:i:s') }}</td>
          <td>{{ $log->actor?->name ?? 'System' }}</td>
          <td><code>{{ $log->action }}</code></td>
          <td class="small text-muted">
            {{ $log->entity_type ? class_basename($log->entity_type) . ' #' . $log->entity_id : '-' }}
          </td>
          <td>{{ $log->summary }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="5" class="text-center text-muted py-4">Belum ada catatan audit.</td>
        </tr>
      @endforelse
      <x-slot:pagination>
        {{ $logs->links() }}
      </x-slot:pagination>
    </x-table>
  </x-card>
@endsection
