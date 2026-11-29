<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>@yield('title', config('app.name', 'SIMPEG IRNIS DEV'))</title>

<!--begin::Theme Init (prevents flash of incorrect theme on load)-->
<script>
  (() => {
    'use strict';
    const root = document.documentElement;
    if (root.getAttribute('data-lte-color-mode') === 'off') {
      return;
    }
    const STORAGE_KEY = 'lte-theme';
    let stored = null;
    try {
      stored = localStorage.getItem(STORAGE_KEY);
    } catch {
      // localStorage may be unavailable.
    }
    const authored = root.getAttribute('data-bs-theme');
    let resolved = 'light';
    if (stored === 'dark' || stored === 'light') {
      resolved = stored;
    } else if (authored === 'dark' || authored === 'light') {
      resolved = authored;
    } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
      resolved = 'dark';
    }
    root.setAttribute('data-bs-theme', resolved);
    root.style.colorScheme = resolved;
    if (resolved !== authored) {
      root.setAttribute('data-lte-theme-resolved', '');
    }
  })();
</script>
<!--end::Theme Init-->

<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
<meta name="csrf-token" content="{{ csrf_token() }}" />
<meta name="color-scheme" content="light dark" />
<meta name="supported-color-schemes" content="light dark" />
<link rel="preload" href="{{ asset('theme/adminlte/dist/css/adminlte.min.css') }}" as="style" />

<!--begin::Fonts-->
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
  crossorigin="anonymous"
  media="print"
  onload="this.media = 'all'"
/>
<!--end::Fonts-->

<!--begin::Third Party Plugin(OverlayScrollbars)-->
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
  crossorigin="anonymous"
/>
<!--end::Third Party Plugin(OverlayScrollbars)-->

<!--begin::Third Party Plugin(Bootstrap Icons)-->
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
  crossorigin="anonymous"
/>
<!--end::Third Party Plugin(Bootstrap Icons)-->

<!--begin::Required Plugin(AdminLTE)-->
<link rel="stylesheet" href="{{ asset('theme/adminlte/dist/css/adminlte.min.css') }}" />
<!--end::Required Plugin(AdminLTE)-->

@stack('styles')
