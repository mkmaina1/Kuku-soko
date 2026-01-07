<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Kuku Soko | Poultry Farm Platform</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    @stack('styles')

    <!-- AdminLTE + Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        .brand-link {
            background: linear-gradient(135deg, #2e7d32, #66bb6a);
        }
        .brand-text {
            font-weight: 600;
            letter-spacing: .5px;
        }
        .sidebar-dark-success {
            background-color: #1b5e20;
        }
        .nav-sidebar .nav-link.active {
            background-color: #66bb6a;
            color: #1b5e20;
        }
        .navbar {
            background-color: #f8fdf9;
        }
        .content-wrapper {
            background: #f4f7f5;
        }
        .farm-badge {
            background: #e8f5e9;
            color: #2e7d32;
            font-size: .75rem;
        }
    </style>

    <!-- jQuery & Toastr -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-light shadow-sm">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('dashboard') }}" class="nav-link fw-semibold">Dashboard</a>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item dropdown">
                <a class="nav-link" href="#" data-bs-toggle="dropdown">
                    <i class="far fa-bell"></i>
                    <span class="badge bg-success">3</span>
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    <span class="dropdown-header">Farm Alerts</span>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item">New farmer onboarded</a>
                    <a href="#" class="dropdown-item">Fresh poultry order placed</a>
                </div>
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                    <i class="fas fa-tractor"></i> {{ Auth::user()->name }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="fas fa-user me-2"></i> Profile
                        </a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger" type="submit">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-success elevation-4">
        <a href="#" class="brand-link text-center">
            <i class="fas fa-egg me-2"></i>
            <span class="brand-text">Kuku Soko</span>
            <div class="farm-badge rounded-pill mt-1">Poultry Marketplace</div>
        </a>

        <div class="sidebar">
            <nav class="mt-3">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">

                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link">
                            <i class="nav-icon fas fa-seedling"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('farmers.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-egg"></i>
                            <p>Farmers</p>
                        </a>
                    </li>
                    <li class="nav-item">
<a href="{{ route('veterinaries.index') }}" class="nav-link">
    <i class="nav-icon fas fa-stethoscope"></i>
    <p>Veterinaries</p>
</a>
</li>


                    <li class="nav-item">
                        <a href="{{ route('agents.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-user-shield"></i>
                            <p>Agents</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('clients.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Clients</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('orders.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-drumstick-bite"></i>
                            <p>Orders</p>
                        </a>
                    </li>

                    <li class="nav-item mt-4">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link bg-transparent border-0 text-start text-white w-100">
                                <i class="nav-icon fas fa-sign-out-alt text-danger"></i>
                                <p>Logout</p>
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="content-wrapper p-4">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" id="flash-alert">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="main-footer text-center">
        <strong>&copy; {{ date('Y') }} Kuku Soko</strong> — Empowering Poultry Farmers & Markets
    </footer>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
    setTimeout(() => {
        const alert = document.getElementById('flash-alert');
        if (alert) alert.remove();
    }, 3000);
</script>

@stack('scripts')
</body>
</html>
