<!DOCTYPE html>
<html lang="en" data-bs-theme="light" data-menu-color="brand" data-topbar-color="light">
<head>
    <meta charset="utf-8" />
    <title>@yield('title', 'BPH. MIGAS')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="BPH MIGAS." name="description" />
    <meta content="BPH MIGAS" name="author" />

    <link rel="shortcut icon" href="{{ asset('images/favicon.ico') }}">
    <link href="{{ asset('libs/morris.js/morris.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('css/style.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/icons.min.css') }}" rel="stylesheet" type="text/css">

    <!-- Toastr -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <script src="{{ asset('js/config.js') }}"></script>
</head>
<body>

    <div class="layout-wrapper">

        @include('backend.partials.sidebar')

        <div class="page-content">

            @include('backend.partials.topbar')

            <div class="px-3">
                <div class="container-fluid">
                    @yield('content') <!-- isi konten -->
                </div>
            </div>

            @include('backend.partials.footer')

        </div>

    </div>

    <script src="{{ asset('js/vendor.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('libs/jquery-knob/jquery.knob.min.js') }}"></script>
    <script src="{{ asset('libs/jquery-sparkline/jquery.sparkline.min.js') }}"></script>
    <script src="{{ asset('libs/morris.js/morris.min.js') }}"></script>
    <script src="{{ asset('libs/raphael/raphael.min.js') }}"></script>
    <script src="{{ asset('js/pages/dashboard.js') }}"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

     <script>
      toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "timeOut": "3000"
      };

      @if(session('success'))
        toastr.success("{{ session('success') }}");
      @endif

      @if(session('error'))
        toastr.error("{{ session('error') }}");
      @endif
    </script>


</body>
</html>
