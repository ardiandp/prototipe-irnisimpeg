@extends('layouts.app')

@section('title', 'SIMPEG IRNIS DEV — Prototipe')

@section('page_header')
  <div class="row">
    <div class="col-sm-6">
      <h3 class="mb-0">SIMPEG IRNIS DEV</h3>
    </div>
    <div class="col-sm-6">
      <ol class="breadcrumb float-sm-end">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Starter</li>
      </ol>
    </div>
  </div>
@endsection

@section('content')
  <div class="row">
    <div class="col-12">
      <div class="card card-primary card-outline">
        <div class="card-header">
          <h3 class="card-title">Prototipe Sistem Informasi Manajemen Kepegawaian</h3>
        </div>
        <div class="card-body">
          <p class="mb-0">
            Layout utama AdminLTE 4 berhasil terintegrasi dengan aset lokal di
            <code>public/theme/adminlte/dist/</code>.
          </p>
        </div>
      </div>
    </div>
  </div>
@endsection
