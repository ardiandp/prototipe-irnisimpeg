@props([
  'title',
  'items' => [],
])

<div class="row align-items-center">
  <div class="col-sm-6">
    <h3 class="mb-0">{{ $title }}</h3>
  </div>
  <div class="col-sm-6">
    <ol class="breadcrumb float-sm-end mb-0">
      <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
      @foreach ($items as $item)
        @if (!empty($item['url']) && !$loop->last)
          <li class="breadcrumb-item"><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
        @else
          <li class="breadcrumb-item active" aria-current="page">{{ $item['label'] }}</li>
        @endif
      @endforeach
    </ol>
  </div>
</div>
