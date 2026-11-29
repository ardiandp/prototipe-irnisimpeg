@props([
  'id',
  'title' => 'Konfirmasi Aksi',
  'message' => 'Apakah Anda yakin ingin melanjutkan aksi ini?',
  'action' => '#',
  'method' => 'POST',
  'confirmText' => 'Ya, Lanjutkan',
  'variant' => 'danger',
])

<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}-label" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="{{ $id }}-label">{{ $title }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p class="mb-0">{{ $message }}</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <form method="POST" action="{{ $action }}" class="d-inline">
          @csrf
          @if (!in_array(strtoupper($method), ['GET', 'POST'], true))
            @method($method)
          @endif
          <button type="submit" class="btn btn-{{ $variant }}">{{ $confirmText }}</button>
        </form>
      </div>
    </div>
  </div>
</div>
