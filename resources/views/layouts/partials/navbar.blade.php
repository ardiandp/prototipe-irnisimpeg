<nav class="app-header navbar navbar-expand bg-body">
  <div class="container-fluid">
    <ul class="navbar-nav align-items-center">
      <li class="nav-item">
        <a
          class="nav-link"
          data-lte-toggle="sidebar"
          href="#"
          role="button"
          aria-label="Toggle sidebar"
        >
          <i class="bi bi-list"></i>
        </a>
      </li>
      <li class="nav-item d-none d-md-block">
        <a href="{{ url('/') }}" class="nav-link">Home</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block ms-2">
        <span class="badge text-bg-warning">Prototipe Demo</span>
      </li>
    </ul>

    <ul class="navbar-nav ms-auto">
      @auth
        @php
          $navUnreadCount = auth()->user()->appNotifications()->unread()->count();
          $navRecentNotifications = auth()->user()->appNotifications()->limit(5)->get();
        @endphp
        <!--begin::Notifications Dropdown Menu-->
        <li class="nav-item dropdown">
          <a class="nav-link" data-bs-toggle="dropdown" href="#" aria-label="Notifikasi">
            <i class="bi bi-bell"></i>
            @if ($navUnreadCount > 0)
              <span class="navbar-badge badge text-bg-warning">{{ $navUnreadCount }}</span>
            @endif
          </a>
          <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
            <span class="dropdown-item dropdown-header">{{ $navUnreadCount }} Notifikasi Belum Dibaca</span>
            <div class="dropdown-divider"></div>
            @forelse ($navRecentNotifications as $notif)
              <a href="{{ route('notifications.index') }}" class="dropdown-item {{ $notif->isRead() ? 'text-muted' : 'fw-semibold' }}">
                <i class="bi bi-info-circle me-2"></i>
                <span class="text-truncate d-inline-block" style="max-width: 190px; vertical-align: bottom;">
                  {{ $notif->title }}
                </span>
              </a>
              <div class="dropdown-divider"></div>
            @empty
              <span class="dropdown-item text-muted small">Tidak ada notifikasi.</span>
              <div class="dropdown-divider"></div>
            @endforelse
            <a href="{{ route('notifications.index') }}" class="dropdown-item dropdown-footer">Lihat Semua Notifikasi</a>
          </div>
        </li>
        <!--end::Notifications Dropdown Menu-->
      @endauth

      <!--begin::Fullscreen Toggle-->
      <li class="nav-item">
        <a class="nav-link" href="#" data-lte-toggle="fullscreen" aria-label="Toggle fullscreen">
          <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
          <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
        </a>
      </li>
      <!--end::Fullscreen Toggle-->

      <!--begin::Color Mode Toggle-->
      <li class="nav-item dropdown">
        <button
          class="btn btn-link nav-link py-2 px-0 px-lg-2 dropdown-toggle d-flex align-items-center"
          id="bd-theme"
          type="button"
          aria-expanded="false"
          data-bs-toggle="dropdown"
          data-bs-display="static"
          aria-label="Toggle theme"
        >
          <span class="theme-icon-active">
            <i class="bi bi-circle-half my-1"></i>
          </span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bd-theme">
          <li>
            <button
              type="button"
              class="dropdown-item d-flex align-items-center"
              data-bs-theme-value="light"
              aria-pressed="false"
            >
              <i class="bi bi-sun-fill me-2"></i>
              Light
              <i class="bi bi-check-lg ms-auto d-none"></i>
            </button>
          </li>
          <li>
            <button
              type="button"
              class="dropdown-item d-flex align-items-center"
              data-bs-theme-value="dark"
              aria-pressed="false"
            >
              <i class="bi bi-moon-fill me-2"></i>
              Dark
              <i class="bi bi-check-lg ms-auto d-none"></i>
            </button>
          </li>
          <li>
            <button
              type="button"
              class="dropdown-item d-flex align-items-center"
              data-bs-theme-value="auto"
              aria-pressed="false"
            >
              <i class="bi bi-circle-half me-2"></i>
              Auto
              <i class="bi bi-check-lg ms-auto d-none"></i>
            </button>
          </li>
        </ul>
      </li>
      <!--end::Color Mode Toggle-->

      <!--begin::User Menu Dropdown-->
      <li class="nav-item dropdown user-menu">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
          <img
            src="{{ asset('theme/adminlte/dist/assets/img/avatar5.png') }}"
            class="user-image rounded-circle shadow"
            alt="User Avatar"
          />
          <span class="d-none d-md-inline">
            {{ auth()->check() ? auth()->user()->name : 'Guest (Demo)' }}
          </span>
        </a>
        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
          <li class="user-header text-bg-primary">
            <img
              src="{{ asset('theme/adminlte/dist/assets/img/avatar5.png') }}"
              class="rounded-circle shadow"
              alt="User Avatar"
            />
            <p>
              {{ auth()->check() ? auth()->user()->name : 'Guest Mode' }}
              <small>
                {{ auth()->check() ? auth()->user()->primaryRoleName() . ' · ' . auth()->user()->email : 'Belum login' }}
              </small>
            </p>
          </li>
          <li class="user-footer">
            @auth
              @if (Route::has('ess.index'))
                <a href="{{ route('ess.index') }}" class="btn btn-outline-secondary">Profil Saya</a>
              @endif
              @if (Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}" class="d-inline float-end">
                  @csrf
                  <button type="submit" class="btn btn-outline-danger">Logout</button>
                </form>
              @endif
            @else
              @if (Route::has('login'))
                <a href="{{ route('login') }}" class="btn btn-primary w-100">Login</a>
              @else
                <span class="text-muted small d-block text-center">Autentikasi disiapkan di P02</span>
              @endif
            @endauth
          </li>
        </ul>
      </li>
      <!--end::User Menu Dropdown-->
    </ul>
  </div>
</nav>
