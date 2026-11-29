@extends('layouts.auth')

@section('title', 'Login — SIMPEG IRNIS DEV')

@section('content')
  <div class="card card-outline card-primary">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Masuk untuk memulai sesi prototipe</p>

      @if (session('info'))
        <div class="alert alert-info alert-dismissible fade show py-2" role="alert">
          {{ session('info') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <label class="visually-hidden" for="loginEmail">Email</label>
        <div class="input-group mb-3">
          <input
            id="loginEmail"
            type="email"
            name="email"
            value="{{ old('email') }}"
            class="form-control @error('email') is-invalid @enderror"
            placeholder="Email"
            required
            autofocus
          />
          <div class="input-group-text">
            <span class="bi bi-envelope"></span>
          </div>
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <label class="visually-hidden" for="loginPassword">Password</label>
        <div class="input-group mb-3">
          <input
            id="loginPassword"
            type="password"
            name="password"
            class="form-control @error('password') is-invalid @enderror"
            placeholder="Password"
            required
          />
          <div class="input-group-text">
            <span class="bi bi-lock-fill"></span>
          </div>
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="row align-items-center mb-3">
          <div class="col-7">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="remember" id="rememberCheck" />
              <label class="form-check-label" for="rememberCheck">Ingat saya</label>
            </div>
          </div>
          <div class="col-5">
            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-primary">Masuk</button>
            </div>
          </div>
        </div>
      </form>

      <div class="border-top pt-3 mt-2">
        <p class="text-muted small mb-2">
          <strong>Akun Demo Lokal</strong> (Password: <code>password</code>):
        </p>
        <div class="small text-muted" style="max-height: 150px; overflow-y: auto;">
          <div><code>admin@simpeg-irnis.test</code> &mdash; Super Admin</div>
          <div><code>hr.manager@simpeg-irnis.test</code> &mdash; HR Manager</div>
          <div><code>hr.staff@simpeg-irnis.test</code> &mdash; HR Staff</div>
          <div><code>manager@simpeg-irnis.test</code> &mdash; Dept. Manager</div>
          <div><code>recruiter@simpeg-irnis.test</code> &mdash; Recruiter</div>
          <div><code>payroll@simpeg-irnis.test</code> &mdash; Payroll Officer</div>
          <div><code>asset@simpeg-irnis.test</code> &mdash; Asset Officer</div>
          <div><code>employee@simpeg-irnis.test</code> &mdash; Employee</div>
        </div>
      </div>
    </div>
  </div>
@endsection
