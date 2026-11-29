<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    @include('layouts.partials.head-assets')
  </head>
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
      @includeIf('layouts.partials.navbar')

      @includeIf('layouts.partials.sidebar')

      <main class="app-main">
        @hasSection('page_header')
          <div class="app-content-header">
            <div class="container-fluid">
              @yield('page_header')
            </div>
          </div>
        @endif

        <div class="app-content">
          <div class="container-fluid">
            @includeIf('layouts.partials.flash')
            @yield('content')
          </div>
        </div>
      </main>

      @includeIf('layouts.partials.footer')
    </div>

    @include('layouts.partials.body-scripts')

    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector('.sidebar-wrapper');
        const isMobile = window.innerWidth <= 992;

        if (
          sidebarWrapper &&
          globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: 'os-theme-light',
              autoHide: 'leave',
              clickScroll: true,
            },
          });
        }
      });
    </script>
  </body>
</html>
