@extends('layouts.app')

@section('title', 'Approval Inbox — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Approval Inbox" :items="[['label' => 'Approval Inbox']]" />
@endsection

@section('content')
  <x-card title="Daftar Tugas Approval">
    <x-slot:actions>
      <div class="btn-group btn-group-sm" role="group">
        @foreach (['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'all' => 'Semua'] as $key => $label)
          <a
            href="{{ route('approvals.index', ['status' => $key, 'request_type' => $type]) }}"
            class="btn {{ $status === $key ? 'btn-primary' : 'btn-outline-secondary' }}"
          >
            {{ $label }}
          </a>
        @endforeach
      </div>
    </x-slot:actions>

    <x-table>
      <x-slot:head>
        <tr>
          <th>Tanggal</th>
          <th>Tipe</th>
          <th>Judul Pengajuan</th>
          <th>Pemohon</th>
          <th>Departemen</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </x-slot:head>
      @forelse ($approvals as $item)
        <tr>
          <td class="text-nowrap">{{ $item->submitted_at?->format('d M Y H:i') ?? $item->created_at?->format('d M Y H:i') }}</td>
          <td><span class="badge text-bg-light">{{ $item->request_type }}</span></td>
          <td>
            <div class="fw-semibold">{{ $item->title }}</div>
            @if ($item->description)
              <small class="text-muted">{{ $item->description }}</small>
            @endif
            @if ($item->decision_notes)
              <div class="small text-info mt-1">Catatan: {{ $item->decision_notes }}</div>
            @endif
          </td>
          <td>{{ $item->requesterEmployee?->full_name ?? $item->requester?->name ?? '-' }}</td>
          <td>{{ $item->department?->name ?? '-' }}</td>
          <td><x-status-badge :status="$item->status" /></td>
          <td class="text-end">
            @if ($item->status === 'pending')
              @can('act', $item)
                <button
                  type="button"
                  class="btn btn-sm btn-outline-primary"
                  data-bs-toggle="modal"
                  data-bs-target="#decideModal-{{ $item->id }}"
                >
                  Proses
                </button>

                <div class="modal fade text-start" id="decideModal-{{ $item->id }}" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                      <form method="POST" action="{{ route('approvals.decide', $item) }}">
                        @csrf
                        <div class="modal-header">
                          <h5 class="modal-title">Keputusan Approval</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <p class="mb-2"><strong>{{ $item->title }}</strong></p>
                          <div class="mb-3">
                            <label class="form-label">Keputusan <span class="text-danger">*</span></label>
                            <select name="decision" class="form-select" required>
                              <option value="approved">Setujui (Approve)</option>
                              <option value="rejected">Tolak (Reject)</option>
                            </select>
                          </div>
                          <div class="mb-0">
                            <label class="form-label">Catatan Keputusan (wajib jika ditolak)</label>
                            <textarea name="decision_notes" class="form-control" rows="3" placeholder="Tuliskan alasan atau catatan..."></textarea>
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                          <button type="submit" class="btn btn-primary">Simpan Keputusan</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              @endcan
            @else
              <span class="text-muted small">{{ $item->decided_at?->format('d M Y') ?? '-' }}</span>
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="text-center text-muted py-4">Tidak ada tugas approval pada filter ini.</td>
        </tr>
      @endforelse
      <x-slot:pagination>
        {{ $approvals->links() }}
      </x-slot:pagination>
    </x-table>
  </x-card>
@endsection
