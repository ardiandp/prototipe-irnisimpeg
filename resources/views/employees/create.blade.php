@extends('layouts.app')

@section('title', 'Tambah Pegawai — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb
    title="Tambah Pegawai"
    :items="[['label' => 'Master Pegawai', 'url' => route('employees.index')], ['label' => 'Tambah']]"
  />
@endsection

@section('content')
  <x-card title="Form Tambah Pegawai">
    <form method="POST" action="{{ route('employees.store') }}">
      @csrf
      @include('employees._form')
      <div class="d-flex justify-content-end gap-2 mt-3">
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan Pegawai</button>
      </div>
    </form>
  </x-card>
@endsection
