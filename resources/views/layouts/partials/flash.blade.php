@php
  $flashMap = [
    'success' => ['class' => 'alert-success', 'icon' => 'bi-check-circle-fill'],
    'error' => ['class' => 'alert-danger', 'icon' => 'bi-x-circle-fill'],
    'warning' => ['class' => 'alert-warning', 'icon' => 'bi-exclamation-triangle-fill'],
    'info' => ['class' => 'alert-info', 'icon' => 'bi-info-circle-fill'],
  ];
@endphp

@foreach ($flashMap as $key => $meta)
  @if (session()->has($key))
    <div class="alert {{ $meta['class'] }} alert-dismissible fade show" role="alert">
      <i class="bi {{ $meta['icon'] }} me-2"></i>
      {{ session($key) }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif
@endforeach

@if ($errors->any())
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-octagon-fill me-2"></i>
    <strong>Terdapat kesalahan input:</strong>
    <ul class="mb-0 mt-1">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif
