@php
  $rawMenu = config('simpeg_menu', []);
  $user = auth()->user();

  $canSeeItem = static function (array $item) use ($user): bool {
      $permission = $item['permission'] ?? null;
      if ($permission === null) {
          return true;
      }

      return $user !== null && $user->hasPermission($permission);
  };

  // Filter items and drop section headers that have no visible items after them.
  $visibleMenu = [];
  $pendingHeader = null;
  foreach ($rawMenu as $entry) {
      if (isset($entry['header'])) {
          $pendingHeader = $entry;
          continue;
      }

      if (! $canSeeItem($entry)) {
          continue;
      }

      if ($pendingHeader !== null) {
          $visibleMenu[] = $pendingHeader;
          $pendingHeader = null;
      }
      $visibleMenu[] = $entry;
  }
@endphp

<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <div class="sidebar-brand">
    <a href="{{ url('/') }}" class="brand-link">
      <img
        src="{{ asset('theme/adminlte/dist/assets/img/AdminLTELogo.png') }}"
        alt="SIMPEG Logo"
        class="brand-image opacity-75 shadow"
      />
      <span class="brand-text fw-light">SIMPEG IRNIS</span>
    </a>
  </div>

  <div class="sidebar-search" role="search">
    <label for="sidebar-search-input" class="visually-hidden">Cari menu</label>
    <input
      type="search"
      id="sidebar-search-input"
      class="form-control form-control-sm"
      placeholder="Cari menu…"
      autocomplete="off"
      data-lte-toggle="sidebar-search"
      data-lte-target="#navigation"
    />
    <p class="fs-7 text-secondary mt-2 mb-0" data-lte-search-empty role="status" hidden>
      Menu tidak ditemukan.
    </p>
  </div>

  <div class="sidebar-wrapper">
    <nav class="mt-2" aria-label="Main navigation">
      <ul
        class="nav sidebar-menu flex-column"
        data-lte-toggle="treeview"
        data-accordion="false"
        id="navigation"
      >
        @foreach ($visibleMenu as $item)
          @if (isset($item['header']))
            <li class="nav-header">{{ $item['header'] }}</li>
            @continue
          @endif

          @php
            $hasChildren = !empty($item['children']);
            $activePatterns = $item['active'] ?? [];
            $isActive = !empty($activePatterns) && request()->is(...$activePatterns);

            $href = '#';
            $isAvailable = $hasChildren;
            if (!$hasChildren && !empty($item['route']) && Route::has($item['route'])) {
                $href = route($item['route']);
                $isAvailable = true;
            } elseif (!$hasChildren && !empty($item['fallback_url'])) {
                $href = url($item['fallback_url']);
                $isAvailable = true;
            }
          @endphp

          <li class="nav-item {{ $hasChildren && $isActive ? 'menu-open' : '' }}">
            <a href="{{ $href }}" class="nav-link {{ $isActive ? 'active' : '' }}">
              <i class="nav-icon {{ $item['icon'] ?? 'bi bi-circle' }}"></i>
              <p>
                {{ $item['label'] }}
                @if ($hasChildren)
                  <i class="nav-arrow bi bi-chevron-right"></i>
                @elseif (!$isAvailable)
                  <span class="badge text-bg-secondary float-end">Soon</span>
                @endif
              </p>
            </a>

            @if ($hasChildren)
              <ul class="nav nav-treeview">
                @foreach ($item['children'] as $child)
                  @php
                    $childPatterns = $child['active'] ?? [];
                    $childActive = !empty($childPatterns) && request()->is(...$childPatterns);
                    $childRouteExists = !empty($child['route']) && Route::has($child['route']);
                    $childHref = $childRouteExists ? route($child['route']) : '#';
                  @endphp
                  <li class="nav-item">
                    <a href="{{ $childHref }}" class="nav-link {{ $childActive ? 'active' : '' }}">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>
                        {{ $child['label'] }}
                        @unless ($childRouteExists)
                          <span class="badge text-bg-secondary float-end">Soon</span>
                        @endunless
                      </p>
                    </a>
                  </li>
                @endforeach
              </ul>
            @endif
          </li>
        @endforeach
      </ul>
    </nav>
  </div>
</aside>
