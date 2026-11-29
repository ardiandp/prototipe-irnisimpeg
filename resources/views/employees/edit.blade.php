@extends('layouts.app')

@section('title', 'Edit Pegawai — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb
    title="Edit Pegawai: {{ $employee->full_name }}"
    :items="[
      ['label' => 'Master Pegawai', 'url' => route('employees.index')],
      ['label' => $employee->full_name, 'url' => route('employees.show', $employee)],
      ['label' => 'Edit'],
    ]"
  />
@endsection

@section('content')
  <x-card title="Form Edit Pegawai">
    <form method="POST" action="{{ route('employees.update', $employee) }}">
      @csrf
      @method('PUT')
      @include('employees._form', ['employee' => $employee])
      <div class="d-flex justify-content-end gap-2 mt-3">
        <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
      </div>
    </form>
  </x-card>
@endsection
