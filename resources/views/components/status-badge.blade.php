@props([
  'status' => 'default',
  'label' => null,
])

@php
  $normalized = strtolower(trim((string) $status));
  $map = [
    'active' => ['class' => 'text-bg-success', 'label' => 'Aktif'],
    'approved' => ['class' => 'text-bg-success', 'label' => 'Disetujui'],
    'completed' => ['class' => 'text-bg-success', 'label' => 'Selesai'],
    'hired' => ['class' => 'text-bg-success', 'label' => 'Diterima'],
    'present' => ['class' => 'text-bg-success', 'label' => 'Hadir'],
    'pending' => ['class' => 'text-bg-warning', 'label' => 'Menunggu'],
    'in_progress' => ['class' => 'text-bg-info', 'label' => 'Proses'],
    'late' => ['class' => 'text-bg-warning', 'label' => 'Terlambat'],
    'simulasi' => ['class' => 'text-bg-warning', 'label' => 'Simulasi Demo'],
    'rejected' => ['class' => 'text-bg-danger', 'label' => 'Ditolak'],
    'inactive' => ['class' => 'text-bg-secondary', 'label' => 'Nonaktif'],
    'terminated' => ['class' => 'text-bg-danger', 'label' => 'Berhenti'],
    'draft' => ['class' => 'text-bg-secondary', 'label' => 'Draft'],
  ];

  $meta = $map[$normalized] ?? ['class' => 'text-bg-secondary', 'label' => ucfirst($normalized ?: 'N/A')];
@endphp

<span {{ $attributes->merge(['class' => 'badge ' . $meta['class']]) }}>
  {{ $label ?? $meta['label'] }}
</span>
