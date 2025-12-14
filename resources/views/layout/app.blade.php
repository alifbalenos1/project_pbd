<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Inventaris')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* ====== Theme: Ungu Modern (inline overrides) ====== */

        :root{
          --tm-primary: #7c3aed;
          --tm-primary-600: #6d28d9;
          --tm-bg: #f6f5fb;
          --tm-surface: #ffffff;
          --tm-sidebar: #1f1147;
          --tm-text: #0f172a;
          --tm-muted: #6b7280;
          --tm-table-hover: #f3edff;
        }

        html, body {
            height: 100%;
        }

        body {
            font-size: .875rem;
            font-family: Inter, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: linear-gradient(180deg, rgba(31,17,71,0.95), rgba(43,21,88,0.95)) !important;
            color: var(--tm-text);
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(90deg, var(--tm-primary), var(--tm-primary-600)) !important;
            color: #fff !important;
            border-bottom: none;
        }
        .navbar .navbar-brand img { background-color: white; border-radius: 4px; }

        /* Make navbar links / user dropdown match theme */
        .navbar .nav-item .nav-link {
            color: rgba(255,255,255,0.9);
        }
        .navbar .nav-item .nav-link:hover {
            color: rgba(255,255,255,1);
        }
        .dropdown-menu.dropdown-menu-dark {
            background: linear-gradient(180deg, rgba(31,17,71,0.95), rgba(43,21,88,0.95));
            border: 0;
        }
        .dropdown-menu.dropdown-menu-dark .dropdown-item {
            color: #f3eaff;
        }
        .dropdown-menu.dropdown-menu-dark .dropdown-item:hover {
            background: rgba(255,255,255,0.04);
            color: #fff;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 60px 0 0;
            box-shadow: inset -1px 0 0 rgba(0,0,0,.06);
            overflow-y: auto;
            transition: margin 0.3s ease-in-out;
            background: linear-gradient(180deg, var(--tm-sidebar), #2b1558) !important;
            color: #e9dfff;
        }

        .sidebar .nav-link {
            font-weight: 500;
            color: #e9dfff !important;
            padding: .6rem 1rem;
        }
        .sidebar .nav-link .bi {
            margin-right: 8px;
            font-size: 1.05rem;
        }
        .sidebar .nav-link.active {
            color: #fff !important;
            background: rgba(255,255,255,0.06);
            border-radius: 8px;
        }

        /* Sidebar collapse behavior */
        @media (min-width: 768px) {
            .navbar-toggler-desktop { display: block; margin-left: 10px; color: rgba(255,255,255,0.85); border: none; }
            .navbar-toggler-mobile { display: none; }
        }
        .navbar-toggler-desktop { display: none; }

        #main-wrapper.sidebar-collapsed #sidebarMenu {
            margin-left: -100%;
        }
        #main-wrapper.sidebar-collapsed main {
            width: 100%;
            margin-left: 0;
        }

        /* Main content styling (card-like) */
        main {
            transition: all 0.3s ease-in-out;
            background: var(--tm-surface);
            border-radius: 12px;
            padding: 20px;
            margin-top: 20px;
            box-shadow: 0 6px 20px rgba(16,24,40,0.06);
            min-height: calc(100vh - 90px);
        }

        /* Table and badges */
        .table thead {
            background-color: rgba(124,58,237,0.06);
            border-bottom: none;
        }
        .table tbody tr:hover {
            background-color: var(--tm-table-hover);
        }
        .badge {
            font-weight: 600;
            border-radius: 999px;
            padding: .25rem .55rem;
        }

        /* Alerts: keep contrast on theme */
        .alert-success { background-color: rgba(16,185,129,0.12); color: #0f5132; border: none; }
        .alert-danger { background-color: rgba(239,68,68,0.08); color: #7a1f1f; border: none; }

        /* Inputs focus */
        .form-control:focus {
            border-color: var(--tm-primary) !important;
            box-shadow: 0 0 0 0.12rem rgba(167,139,250,0.12);
        }

        /* Small visuals */
        .text-muted { color: var(--tm-muted) !important; }

        /* Keep default bootstrap responsive container spacing */
        .container-fluid#main-wrapper { padding-left: 0; padding-right: 0; }

        /* Ensure main gets left margin equal to sidebar width on larger screens */
        @media (min-width: 768px) {
            main { margin-left: 250px; }
            .sidebar { width: 250px; }
        }

        /* Compact action buttons */
        .btn-group .btn {
            border-radius: 8px;
            padding: .35rem .45rem;
            font-size: .9rem;
        }

        /* Prevent bootstrap's .bg-dark from overriding our navbar gradient */
        .bg-dark { background: none !important; }

        /* End theme */
    </style>
</head>

<body>

    <nav class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
        <button class="navbar-toggler-desktop" type="button" id="sidebarToggle" title="Toggle sidebar">
            <i class="bi bi-list fs-4"></i>
        </button>

        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="{{ route('dashboard') }}">
            PROJECT PBD 007
        </a>

        <button class="navbar-toggler navbar-toggler-mobile position-absolute d-md-none collapsed" type="button"
            data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="navbar-nav ms-auto pe-3">
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarUserDropdown" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle me-1"></i>
                    <span class="d-none d-md-inline">
                        @auth {{ Auth::user()->username }} @endauth
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end" aria-labelledby="navbarUserDropdown">
                    <li>
                        <a class="dropdown-item" href="#"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </nav>

    <div class="container-fluid" id="main-wrapper">
        <div class="row">
            @include('layout.sidebar')
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">@yield('page_title', 'Dashboard')</h1>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        @foreach ($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // JS untuk Toggle Sidebar
        document.addEventListener("DOMContentLoaded", function () {
            // restore state
            if (localStorage.getItem('sidebar-collapsed') === 'true') {
                document.getElementById('main-wrapper').classList.add('sidebar-collapsed');
            }
            // toggle button
            var toggleBtn = document.getElementById('sidebarToggle');
            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    let wrapper = document.getElementById('main-wrapper');
                    wrapper.classList.toggle('sidebar-collapsed');
                    localStorage.setItem('sidebar-collapsed', wrapper.classList.contains('sidebar-collapsed'));
                });
            }
        });
    </script>
</body>

</html>
