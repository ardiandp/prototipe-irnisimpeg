@props([
  'striped' => true,
  'hover' => true,
])

<div class="table-responsive">
  <table {{ $attributes->merge(['class' => 'table align-middle mb-0' . ($striped ? ' table-striped' : '') . ($hover ? ' table-hover' : '')]) }}>
    @isset($head)
      <thead class="table-light">
        {{ $head }}
      </thead>
    @endisset
    <tbody>
      {{ $slot }}
    </tbody>
  </table>
</div>

@isset($pagination)
  <div class="mt-3">
    {{ $pagination }}
  </div>
@endisset
