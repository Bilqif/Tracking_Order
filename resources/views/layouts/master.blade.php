<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tracking Order')</title>
    <link rel="icon" href="{{ asset('argon/favicon.png') }}" type="image/png">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link href="{{ asset('argon/css/nucleo-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('argon/css/nucleo-svg.css') }}" rel="stylesheet">
    <link href="{{ asset('argon/css/argon-dashboard.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-gray-100">
<div id="app" class="g-sidenav-show">
    <div class="min-height-300 position-absolute w-100 bg-success"></div>

    @include('layouts.sidebar')

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <nav class="navbar navbar-main navbar-expand-lg px-0 py-2 mx-4 mt-4 mb-3 shadow-none border-radius-xl bg-white" id="navbarBlur" data-scroll="true">
            <div class="container-fluid py-1 px-3">
                <nav aria-label="breadcrumb">
                    <ol class="px-0 pt-1 pb-0 mb-0 bg-transparent breadcrumb">
                        <li class="breadcrumb-item text-sm">
                            <a class="opacity-8 text-dark" href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item text-sm text-dark active" aria-current="page">@yield('page_title', 'Halaman')</li>
                    </ol>
                    <h6 class="mb-0 font-weight-bolder text-dark">@yield('page_heading', 'Tracking Order')</h6>
                </nav>

                <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
                    <ul class="navbar-nav ms-md-auto justify-content-end">
                        <li class="nav-item d-flex align-items-center d-xl-none ps-3">
                            <a href="#" class="p-0 nav-link text-body" id="iconNavbarSidenav" aria-label="Toggle sidebar">
                                <div class="sidenav-toggler-inner">
                                    <i class="sidenav-toggler-line bg-dark"></i>
                                    <i class="sidenav-toggler-line bg-dark"></i>
                                    <i class="sidenav-toggler-line bg-dark"></i>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item dropdown d-flex align-items-center pe-2">
                            <a href="#" class="nav-link text-body font-weight-bold px-0" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa fa-user me-sm-1"></i>
                                <span class="d-sm-inline d-none">{{ Auth::user()->name ?? 'Operator' }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end px-2 py-3" aria-labelledby="dropdownUser">
                                <li>
                                    <a class="dropdown-item border-radius-md" href="{{ route('operator.profil') }}">Profil</a>
                                </li>
                                <li>
                                    <form action="{{ route('actionLogout') }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="dropdown-item border-radius-md border-0 bg-transparent w-100 text-start">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid py-4">
            @yield('content')
        </div>
    </main>
</div>

<script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="{{ asset('assets/extra-libs/DataTables/datatables.min.js') }}"></script>
<script src="{{ asset('assets/dist/js/pages/datatable/datatable-advanced.init.js') }}"></script>
<script>
(function () {
    var app = document.getElementById('app');
    var toggler = document.getElementById('iconNavbarSidenav');
    if (toggler && app) {
        toggler.addEventListener('click', function (e) {
            e.preventDefault();
            app.classList.toggle('g-sidenav-hidden');
        });
    }
})();
</script>
@include('layouts.partials.flash-swal')
@stack('scripts')
</body>
</html>
