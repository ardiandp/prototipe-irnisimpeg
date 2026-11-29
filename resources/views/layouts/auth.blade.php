<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    @include('layouts.partials.head-assets')
  </head>
  <body class="login-page bg-body-secondary">
    <main class="login-box">
      <h1 class="login-logo">
        <a href="{{ url('/') }}"><b>SIMPEG</b> IRNIS DEV</a>
      </h1>

      @yield('content')
    </main>

    @include('layouts.partials.body-scripts')
  </body>
</html>
