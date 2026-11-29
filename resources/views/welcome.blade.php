@extends('layouts.app')

@section('title', 'SIMPEG IRNIS DEV — Prototipe')

@section('page_header')
  <x-breadcrumb title="SIMPEG IRNIS DEV" :items="[['label' => 'Dashboard']]" />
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
