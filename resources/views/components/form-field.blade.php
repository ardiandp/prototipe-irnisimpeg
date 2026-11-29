@props([
  'name',
  'label' => null,
  'type' => 'text',
  'value' => null,
  'placeholder' => '',
  'required' => false,
  'options' => [],
  'help' => null,
  'id' => null,
])

@php
  $fieldId = $id ?? 'field-' . str_replace(['[', ']', '.'], '-', $name);
  $resolvedValue = old($name, $value);
  $hasError = $errors->has($name);
  $controlClass = 'form-control' . ($hasError ? ' is-invalid' : '');
@endphp

<div class="mb-3">
  @if ($label)
    <label for="{{ $fieldId }}" class="form-label">
      {{ $label }}
      @if ($required)
        <span class="text-danger">*</span>
      @endif
    </label>
  @endif

  @if ($type === 'select')
    <select
      id="{{ $fieldId }}"
      name="{{ $name }}"
      {{ $required ? 'required' : '' }}
      {{ $attributes->merge(['class' => 'form-select' . ($hasError ? ' is-invalid' : '')]) }}
    >
      @if ($placeholder !== '')
        <option value="">{{ $placeholder }}</option>
      @endif
      @foreach ($options as $optionValue => $optionLabel)
        <option value="{{ $optionValue }}" @selected((string) $resolvedValue === (string) $optionValue)>
          {{ $optionLabel }}
        </option>
      @endforeach
    </select>
  @elseif ($type === 'textarea')
    <textarea
      id="{{ $fieldId }}"
      name="{{ $name }}"
      placeholder="{{ $placeholder }}"
      {{ $required ? 'required' : '' }}
      {{ $attributes->merge(['class' => $controlClass, 'rows' => 3]) }}
    >{{ $resolvedValue }}</textarea>
  @else
    <input
      id="{{ $fieldId }}"
      type="{{ $type }}"
      name="{{ $name }}"
      value="{{ $resolvedValue }}"
      placeholder="{{ $placeholder }}"
      {{ $required ? 'required' : '' }}
      {{ $attributes->merge(['class' => $controlClass]) }}
    />
  @endif

  @if ($help)
    <div class="form-text">{{ $help }}</div>
  @endif

  @error($name)
    <div class="invalid-feedback">{{ $message }}</div>
  @enderror
</div>
