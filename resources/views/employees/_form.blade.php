@php
  $emp = $employee ?? null;
@endphp

<input type="hidden" name="company_id" value="{{ old('company_id', $emp?->company_id ?? $company?->id) }}" />

<div class="row">
  <div class="col-md-6">
    <h6 class="text-uppercase text-muted mb-3">Data Personal</h6>
    <x-form-field
      name="employee_number"
      label="NIK Internal"
      :value="$emp?->employee_number"
      placeholder="EMP-20260001"
      required
    />
    <x-form-field
      name="full_name"
      label="Nama Lengkap"
      :value="$emp?->full_name"
      required
    />
    <x-form-field
      name="email"
      type="email"
      label="Email"
      :value="$emp?->email"
      required
    />
    <x-form-field name="phone" label="No. Telepon" :value="$emp?->phone" />
    <div class="row">
      <div class="col-md-6">
        <x-form-field
          name="gender"
          type="select"
          label="Jenis Kelamin"
          placeholder="-- Pilih --"
          :value="$emp?->gender"
          :options="['male' => 'Laki-laki', 'female' => 'Perempuan']"
        />
      </div>
      <div class="col-md-6">
        <x-form-field
          name="marital_status"
          type="select"
          label="Status Pernikahan"
          placeholder="-- Pilih --"
          :value="$emp?->marital_status"
          :options="['single' => 'Belum Menikah', 'married' => 'Menikah', 'divorced' => 'Cerai', 'widowed' => 'Duda/Janda']"
        />
      </div>
    </div>
    <div class="row">
      <div class="col-md-6">
        <x-form-field name="birth_place" label="Tempat Lahir" :value="$emp?->birth_place" />
      </div>
      <div class="col-md-6">
        <x-form-field
          name="birth_date"
          type="date"
          label="Tanggal Lahir"
          :value="$emp?->birth_date?->format('Y-m-d')"
        />
      </div>
    </div>
    <x-form-field name="national_id" label="No. KTP (Sintetis)" :value="$emp?->national_id" />
    <x-form-field name="address" type="textarea" label="Alamat" :value="$emp?->address" />
  </div>

  <div class="col-md-6">
    <h6 class="text-uppercase text-muted mb-3">Data Kepegawaian & Organisasi</h6>
    <x-form-field
      name="branch_id"
      type="select"
      label="Cabang / Lokasi"
      placeholder="-- Pilih Cabang --"
      :value="$emp?->branch_id"
      :options="$branches"
    />
    <x-form-field
      name="department_id"
      type="select"
      label="Departemen"
      placeholder="-- Pilih Departemen --"
      :value="$emp?->department_id"
      :options="$departments"
    />
    <x-form-field
      name="position_id"
      type="select"
      label="Jabatan"
      placeholder="-- Pilih Jabatan --"
      :value="$emp?->position_id"
      :options="$positions"
    />
    <x-form-field
      name="job_grade_id"
      type="select"
      label="Grade / Level"
      placeholder="-- Pilih Grade --"
      :value="$emp?->job_grade_id"
      :options="$grades"
    />
    <x-form-field
      name="manager_id"
      type="select"
      label="Atasan Langsung"
      placeholder="-- Tidak ada --"
      :value="$emp?->manager_id"
      :options="$managers"
    />
    <div class="row">
      <div class="col-md-6">
        <x-form-field
          name="employment_type"
          type="select"
          label="Tipe Kerja"
          :value="$emp?->employment_type ?? 'permanent'"
          :options="['permanent' => 'Tetap (PKWTT)', 'contract' => 'Kontrak (PKWT)', 'probation' => 'Probation', 'intern' => 'Magang']"
          required
        />
      </div>
      <div class="col-md-6">
        <x-form-field
          name="employment_status"
          type="select"
          label="Status Kepegawaian"
          :value="$emp?->employment_status ?? 'active'"
          :options="['active' => 'Aktif', 'inactive' => 'Nonaktif', 'resigned' => 'Resign', 'terminated' => 'Terminasi']"
          required
        />
      </div>
    </div>
    <div class="row">
      <div class="col-md-6">
        <x-form-field
          name="join_date"
          type="date"
          label="Tanggal Bergabung"
          :value="$emp?->join_date?->format('Y-m-d') ?? now()->format('Y-m-d')"
          required
        />
      </div>
      <div class="col-md-6">
        <x-form-field
          name="contract_end_date"
          type="date"
          label="Akhir Kontrak"
          :value="$emp?->contract_end_date?->format('Y-m-d')"
        />
      </div>
    </div>
    <x-form-field name="emergency_contact_name" label="Kontak Darurat" :value="$emp?->emergency_contact_name" />
    <x-form-field name="emergency_contact_phone" label="Telepon Darurat" :value="$emp?->emergency_contact_phone" />
  </div>
</div>
