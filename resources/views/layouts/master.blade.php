<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets/img/apple-icon.png') }}">
  <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
  <title>@yield('title', 'Beranda') — SIJ</title>

  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link id="pagestyle" href="{{ asset('assets/css/argon-dashboard.css?v=2.0.4') }}" rel="stylesheet" />
  <link href="{{ asset('css/tniau-theme.css') }}?v=2" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.15.10/dist/sweetalert2.min.css" crossorigin="anonymous">
  <style>
    .app-page {
      max-width: 1400px;
      margin-left: auto;
      margin-right: auto;
    }
    .app-page .card {
      border-radius: 0.75rem;
      box-shadow: 0 0.25rem 0.375rem rgba(0, 0, 0, 0.05);
    }
    .app-page .table thead th {
      font-size: 0.7rem;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      border-bottom-width: 1px;
    }
    .app-page .table td {
      vertical-align: middle;
      font-size: 0.875rem;
    }
    .app-page .table-actions-toolbar {
      display: inline-flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: flex-end;
      gap: 0.35rem;
      max-width: 22rem;
    }
    .app-page .table-actions-toolbar .btn {
      margin: 0 !important;
    }
    .app-page .table-actions-toolbar .btn-sm {
      padding: 0.28rem 0.55rem;
      font-size: 0.72rem;
      line-height: 1.35;
    }
    .app-page .table-actions-toolbar .dropdown-toggle::after {
      margin-left: 0.35em;
    }
    .app-page .table-actions-toolbar form {
      margin: 0;
      display: inline;
    }
    .app-page .table-actions-toolbar .dropdown-menu .dropdown-item {
      font-size: 0.8rem;
      padding: 0.4rem 0.85rem;
    }
  </style>
  @stack('styles')
</head>

<body class="g-sidenav-show bg-gray-100">
  <div class="min-height-300 bg-primary position-absolute w-100"></div>

  @auth
  @include('layouts.sidebar')
  @endauth

  <main class="main-content position-relative border-radius-lg">
    @auth
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur">
      <div class="container-fluid py-1 px-3">
        <div class="collapse navbar-collapse">
          <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item d-flex align-items-center">
              <span class="text-white text-sm font-weight-bold">@yield('page_title', 'Beranda')</span>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    @endauth

    <div class="container-fluid py-4 px-3 px-sm-4 app-page">
      @yield('content')
    </div>
  </main>

  <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), { damping: '0.5' });
    }
  </script>
  <script src="{{ asset('assets/js/argon-dashboard.min.js?v=2.0.4') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.15.10/dist/sweetalert2.all.min.js" crossorigin="anonymous"></script>
  @php
    $__sijFlash = array_filter([
      'success' => session('success'),
      'error' => session('error'),
      'warning' => session('warning'),
    ], function ($v) {
      return $v !== null && $v !== '';
    });
  @endphp
  <script>
    window.__SijFlash = @json($__sijFlash);
  </script>
  <script src="{{ asset('js/swal-sij.js') }}?v=1"></script>
  @stack('scripts')
</body>

</html>
