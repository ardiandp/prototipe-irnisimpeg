@extends('layouts.app')

@section('title', 'Dashboard — SIMPEG IRNIS DEV')

@section('page_header')
  <x-breadcrumb title="Dashboard" :items="[['label' => 'Dashboard']]" />
@endsection

@section('content')
  <div class="alert alert-info d-flex align-items-center" role="alert">
    <i class="bi bi-info-circle-fill me-2"></i>
    <div>
      <strong>Placeholder Dashboard (Fase P01):</strong> Angka di bawah adalah placeholder tata letak AdminLTE 4 sebelum data aktual database diimplementasikan pada fase P02–P09.
    </div>
  </div>

  <div class="row">
    <div class="col-lg-3 col-6">
      <div class="small-box text-bg-primary">
        <div class="inner">
          <h3>0</h3>
          <p>Total Pegawai (Placeholder)</p>
        </div>
        <i class="small-box-icon bi bi-people-fill"></i>
        <a href="#" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
          Detail Modul <i class="bi bi-arrow-right-circle"></i>
        </a>
      </div>
    </div>

    <div class="col-lg-3 col-6">
      <div class="small-box text-bg-success">
        <div class="inner">
          <h3>0</h3>
          <p>Hadir Hari Ini (Placeholder)</p>
        </div>
        <i class="small-box-icon bi bi-clock-history"></i>
        <a href="#" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
          Detail Modul <i class="bi bi-arrow-right-circle"></i>
        </a>
      </div>
    </div>

    <div class="col-lg-3 col-6">
      <div class="small-box text-bg-warning">
        <div class="inner">
          <h3>0</h3>
          <p>Menunggu Approval (Placeholder)</p>
        </div>
        <i class="small-box-icon bi bi-check2-square"></i>
        <a href="#" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
          Detail Modul <i class="bi bi-arrow-right-circle"></i>
        </a>
      </div>
    </div>

    <div class="col-lg-3 col-6">
      <div class="small-box text-bg-danger">
        <div class="inner">
          <h3>0</h3>
          <p>Lowongan Aktif (Placeholder)</p>
        </div>
        <i class="small-box-icon bi bi-briefcase-fill"></i>
        <a href="#" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
          Detail Modul <i class="bi bi-arrow-right-circle"></i>
        </a>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-7">
      <x-card title="Status Kesiapan Modul Prototipe" variant="primary">
        <x-table>
          <x-slot:head>
            <tr>
              <th>Fase</th>
              <th>Kelompok Modul</th>
              <th>Status</th>
            </tr>
          </x-slot:head>
          <tr>
            <td>P01</td>
            <td>Layout & Komponen AdminLTE 4</td>
            <td><x-status-badge status="active" label="Siap" /></td>
          </tr>
          <tr>
            <td>P02</td>
            <td>Autentikasi, RBAC & Organisasi</td>
            <td><x-status-badge status="pending" label="Berikutnya" /></td>
          </tr>
          <tr>
            <td>P03–P09</td>
            <td>Modul Inti Kepegawaian & ESS</td>
            <td><x-status-badge status="draft" label="Terjadwal" /></td>
          </tr>
        </x-table>
      </x-card>
    </div>

    <div class="col-lg-5">
      <x-card title="Uji Komponen Form (Placeholder)" variant="secondary">
        <form onsubmit="return false;">
          <x-form-field
            name="demo_search"
            label="Pencarian Cepat"
            placeholder="Contoh: NIK atau Nama Pegawai..."
          />
          <x-form-field
            name="demo_department"
            type="select"
            label="Departemen"
            placeholder="-- Pilih Departemen --"
            :options="['hr' => 'Human Resources', 'it' => 'IT', 'fin' => 'Finance']"
          />
          <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#demoConfirmModal">
            <i class="bi bi-check-circle me-1"></i> Uji Modal Konfirmasi
          </button>
        </form>
      </x-card>
    </div>
  </div>

  <x-confirm-modal
    id="demoConfirmModal"
    title="Konfirmasi Demo"
    message="Komponen modal konfirmasi AdminLTE 4 / Bootstrap 5 berfungsi dengan baik."
    action="#"
    method="POST"
    confirmText="Tutup"
    variant="primary"
  />
@endsection
