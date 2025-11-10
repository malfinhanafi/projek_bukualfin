<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ asset('template/assets/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link href="{{ asset('template/assets/vendor/fonts/circular-std/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('template/assets/libs/css/style.css') }}">
    <link href="{{ asset('template/assets/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('template/assets/vendor/fonts/fontawesome/css/fontawesome-all.css') }}">
    <link rel="stylesheet" href="{{ asset('template/assets/vendor/fonts/material-design-iconic-font/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <title>Kasir Buku</title>

    <style>
        .navbar {
            background: linear-gradient(90deg, #0052cc, #007bff);
            color: #fff !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .navbar .navbar-brand {
            font-weight: 700;
            font-size: 22px;
            color: #fff !important;
            letter-spacing: 0.5px;
        }

        .navbar .form-control {
            border-radius: 30px;
            border: none;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        .nav-left-sidebar {
            background: linear-gradient(180deg, #001a33, #003366);
        }

        .nav-left-sidebar .nav-link {
            color: #d1e0ff;
            transition: 0.3s;
        }

        .nav-left-sidebar .nav-link:hover,
        .nav-left-sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
        }

        .dashboard-wrapper {
            background: #f6f9ff;
            min-height: 100vh;
            padding-top: 100px;
            padding-left: 20px;
            padding-right: 20px;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .card-header {
            border-top-left-radius: 15px !important;
            border-top-right-radius: 15px !important;
        }

        .table thead th {
            background-color: #f1f4ff;
            color: #333;
            font-weight: 600;
        }

        .table tbody tr:hover {
            background-color: #f8fbff;
        }

        .nav-user-dropdown .dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .swal2-title {
            font-size: 22px !important;
        }

        .swal2-confirm {
            background: #007bff !important;
        }

        .logout-link {
            color: #ff4d4d !important;
            font-weight: bold;
            transition: 0.3s;
        }

        .logout-link:hover {
            color: #ff1a1a !important;
            text-decoration: none;
            transform: scale(1.05);
        }
    </style>
</head>

<body>
    <div class="dashboard-main-wrapper">
        <!-- Navbar -->
        <div class="dashboard-header">
            <nav class="navbar navbar-expand-lg fixed-top">
                <a class="navbar-brand" href="#">Kasir Buku</a>
                <button class="navbar-toggler" type="button" data-toggle="collapse"
                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse " id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto navbar-right-top">
                        <li class="nav-item">
                            <div id="custom-search" class="top-search-bar">
                                <input class="form-control" type="text" placeholder="Cari...">
                            </div>
                        </li>
                        <li class="nav-item dropdown nav-user">
                            <a class="nav-link nav-user-img" href="#" id="navbarDropdownMenuLink2"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img src="{{ asset('template/assets/images/avatar-1.jpg') }}" alt=""
                                    class="user-avatar-md rounded-circle">
                            </a>
                            <div class="dropdown-menu dropdown-menu-right nav-user-dropdown"
                                aria-labelledby="navbarDropdownMenuLink2">
                                <div class="nav-user-info text-center">
                                    <h5 class="mb-0 text-white nav-user-name">KASIR ALFIN</h5>
                                    <span class="status"></span><span class="ml-2">Kasir</span>
                                </div>
                                <a class="dropdown-item logout-link" href="{{ route('actionLogout') }}"><i
                                        class="fas fa-power-off mr-2"></i>Logout</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>

        <!-- Sidebar -->
        @include('layouts.sidemenu')

        <!-- Content -->
        <div class="dashboard-wrapper">
            @yield('content')
        </div>
    </div>

    <!-- JS -->
    <script src="{{ asset('template/assets/js/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('template/assets/vendor/bootstrap/js/bootstrap.bundle.js') }}"></script>
    <script src="{{ asset('template/assets/vendor/slimscroll/jquery.slimscroll.js') }}"></script>
    <script src="{{ asset('template/assets/libs/js/main-js.js') }}"></script>
    <script src="{{ asset('template/assets/vendor/charts/chartist-bundle/chartist.min.js') }}"></script>
    <script src="{{ asset('template/assets/vendor/charts/sparkline/jquery.sparkline.js') }}"></script>
    <script src="{{ asset('template/assets/vendor/charts/morris-bundle/raphael.min.js') }}"></script>
    <script src="{{ asset('template/assets/vendor/charts/morris-bundle/morris.js') }}"></script>
    <script src="{{ asset('template/assets/libs/js/dashboard-ecommerce.js') }}"></script>
    <script src="{{ asset('template/assets/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('template/assets/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('template/assets/js/demo/datatables-demo.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')   
</body>

</html>
