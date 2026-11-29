@props([
  'title' => null,
  'variant' => 'primary',
  'outline' => true,
  'bodyClass' => '',
])

<div {{ $attributes->merge(['class' => 'card card-' . $variant . ($outline ? ' card-outline' : '')]) }}>
  @if ($title || isset($actions))
    <div class="card-header d-flex justify-content-between align-items-center">
      @if ($title)
        <h3 class="card-title mb-0">{{ $title }}</h3>
      @endif
      @isset($actions)
        <div class="card-tools ms-auto">
          {{ $actions }}
        </div>
      @endisset
    </div>
  @endif

  <div class="card-body {{ $bodyClass }}">
    {{ $slot }}
  </div>

  @isset($footer)
    <div class="card-footer">
      {{ $footer }}
    </div>
  @endisset
</div>
