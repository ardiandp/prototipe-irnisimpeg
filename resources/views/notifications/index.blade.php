@extends('layouts.app')

@section('title', 'Notifikasi — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Notifikasi" :items="[['label' => 'Notifikasi']]" />
@endsection

@section('content')
  <x-card title="Kotak Notifikasi">
    <x-slot:actions>
      <form method="POST" action="{{ route('notifications.read-all') }}">
        @csrf
        <button type="submit" class="btn btn-sm btn-outline-primary">
          <i class="bi bi-check-all me-1"></i> Tandai Semua Terbaca
        </button>
      </form>
    </x-slot:actions>

    <div class="list-group list-group-flush">
      @forelse ($notifications as $notification)
        <div class="list-group-item d-flex justify-content-between align-items-start gap-3 {{ $notification->isRead() ? '' : 'bg-body-tertiary' }}">
          <div>
            <div class="d-flex align-items-center gap-2">
              @unless ($notification->isRead())
                <span class="badge text-bg-primary">Baru</span>
              @endunless
              <strong>{{ $notification->title }}</strong>
            </div>
            @if ($notification->message)
              <p class="mb-1 small text-muted">{{ $notification->message }}</p>
            @endif
            <small class="text-secondary">{{ $notification->created_at?->format('d M Y H:i') }}</small>
          </div>
          <div class="text-nowrap">
            @if (! $notification->isRead())
              <form method="POST" action="{{ route('notifications.read', $notification) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-sm btn-outline-secondary">Tandai Terbaca</button>
              </form>
            @elseif ($notification->url)
              <a href="{{ $notification->url }}" class="btn btn-sm btn-outline-info">Buka</a>
            @endif
          </div>
        </div>
      @empty
        <div class="text-center text-muted py-4">Belum ada notifikasi.</div>
      @endforelse
    </div>

    @if ($notifications->hasPages())
      <div class="mt-3">
        {{ $notifications->links() }}
      </div>
    @endif
  </x-card>
@endsection
