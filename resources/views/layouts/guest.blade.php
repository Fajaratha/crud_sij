<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
  <title>@yield('title', 'Masuk') — SIJ</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
  <link id="pagestyle" href="{{ asset('assets/css/argon-dashboard.css?v=2.0.4') }}" rel="stylesheet" />
  <link href="{{ asset('css/tniau-theme.css') }}?v=2" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.15.10/dist/sweetalert2.min.css" crossorigin="anonymous">
</head>

<body class="login-page d-flex align-items-center py-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-10 col-md-8 col-lg-5 col-xl-4">
        @yield('content')
      </div>
    </div>
  </div>
  <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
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
</body>

</html>
