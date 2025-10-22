<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}{{ isset($title) ? ' | ' . $title : '' }}</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="/adminlte/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="/adminlte/dist/css/adminlte.min.css?v=3.2.0">

    @stack('styles')

    <style>
    body {
        margin: 0;
        overflow: hidden; /* hanya content-wrapper yang bisa scroll */
    }

    /* Sidebar tetap di kiri */
    .main-sidebar {
        position: fixed !important;
        top: 0;
        left: 0;
        height: 100vh !important;
        overflow-y: auto;
    }

    /* Navbar selalu di atas, full width, tidak ikut geser */
    .main-header {
        position: fixed !important;
        top: 0;
        left: 0; /* selalu mulai dari paling kiri */
        right: 0;
        z-index: 1030;
    }

    /* Konten geser sejajar sidebar + ada space untuk navbar */
    .content-wrapper {
        margin-left: 250px; /* sejajar dengan sidebar */
        margin-top: 70px; /* biar tidak ketimpa navbar */
        height: calc(100vh - 70px);
        overflow-y: auto; /* scroll hanya di area ini */
        background: #f4f6f9;
        padding: 15px;
    }
</style>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        @include('layouts.navbar')
        @include('layouts.sidebar')

        <div class="content-wrapper">
            @hasSection('title-content')
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>@yield('title-content')</h1>
                        </div>
                    </div>
                </div>
            </section>
            @endif

            <section class="content">
                @yield('content')
            </section>
        </div>

        @include('layouts.footer')
    </div>

    @stack('modals')

    <script src="/adminlte/plugins/jquery/jquery.min.js"></script>
    <script src="/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/adminlte/plugins/chart.js/Chart.min.js"></script>
    <script src="/adminlte/dist/js/adminlte.min.js?v=3.2.0"></script>


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>

</html>