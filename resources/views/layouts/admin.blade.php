<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Nike Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
            background-color: #fff;
            color: #111;
        }

        /* Sidebar - Nike Style */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 260px;
            background: #fff;
            color: #111;
            padding: 0;
            z-index: 1000;
            overflow-y: auto;
            border-right: 1px solid #e5e5e5;
        }

        .sidebar-brand {
            padding: 24px 20px;
            border-bottom: 1px solid #e5e5e5;
        }

        .sidebar-brand h4 {
            color: #111;
            font-weight: 700;
            margin: 0;
            font-size: 24px;
            letter-spacing: -0.5px;
        }

        .sidebar-brand small {
            color: #757575;
            font-size: 13px;
            font-weight: 500;
        }

        .sidebar-menu {
            list-style: none;
            padding: 12px 0;
        }

        .sidebar-menu li {
            margin-bottom: 2px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            color: #757575;
            text-decoration: none;
            transition: all 0.2s;
            font-weight: 500;
            font-size: 15px;
            border-left: 3px solid transparent;
        }

        .sidebar-menu a:hover {
            background: #f5f5f5;
            color: #111;
        }

        .sidebar-menu a.active {
            background: #f5f5f5;
            color: #111;
            border-left-color: #111;
        }

        .sidebar-menu a i {
            width: 20px;
            margin-right: 14px;
            font-size: 18px;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            background: #f7f7f7;
        }

        /* Top Navbar - Nike Style */
        .top-navbar {
            background: #fff;
            padding: 20px 40px;
            border-bottom: 1px solid #e5e5e5;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-navbar h2 {
            font-size: 28px;
            font-weight: 700;
            margin: 0;
            color: #111;
            letter-spacing: -0.5px;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 16px;
            background: #f5f5f5;
            border-radius: 24px;
            transition: all 0.2s;
        }

        .user-profile:hover {
            background: #e5e5e5;
        }

        .user-profile span {
            font-weight: 500;
            font-size: 14px;
            color: #111;
        }

        /* Cards - Nike Style */
        .stat-card {
            background: #fff;
            border-radius: 8px;
            padding: 24px;
            border: 1px solid #e5e5e5;
            transition: all 0.2s;
        }

        .stat-card:hover {
            border-color: #111;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .stat-card {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .stat-icon {
            width: 64px;
            height: 64px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
        }

        .stat-icon.bg-primary { background: #111; }
        .stat-icon.bg-success { background: #111; }
        .stat-icon.bg-warning { background: #fa5400; }
        .stat-icon.bg-info { background: #111; }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #111;
            letter-spacing: -1px;
        }

        .stat-label {
            color: #757575;
            font-size: 14px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card {
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            background: #fff;
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #e5e5e5;
            padding: 20px 24px;
            border-radius: 8px 8px 0 0 !important;
        }

        .card-header h5 {
            font-size: 20px;
            font-weight: 700;
            color: #111;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .table {
            font-size: 14px;
        }

        .table thead th {
            background: #f7f7f7;
            border-bottom: 1px solid #e5e5e5;
            font-weight: 600;
            color: #111;
            padding: 16px 12px;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        .table tbody td {
            padding: 16px 12px;
            vertical-align: middle;
            border-bottom: 1px solid #f5f5f5;
        }

        .table tbody tr:hover {
            background: #fafafa;
        }

        /* Buttons - Nike Style */
        .btn-dark {
            background: #111;
            border-color: #111;
            color: white;
            font-weight: 500;
            padding: 10px 20px;
            border-radius: 24px;
            transition: all 0.2s;
        }

        .btn-dark:hover {
            background: #2d2d2d;
            border-color: #2d2d2d;
            color: white;
            transform: scale(1.02);
        }

        .btn-outline-dark {
            background: transparent;
            border: 1.5px solid #111;
            color: #111;
            font-weight: 500;
            padding: 10px 20px;
            border-radius: 24px;
            transition: all 0.2s;
        }

        .btn-outline-dark:hover {
            background: #111;
            color: white;
            transform: scale(1.02);
        }

        .btn-sm {
            padding: 6px 16px;
            font-size: 13px;
        }

        /* Avatar */
        .avatar-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #111;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 16px;
        }

        .fw-500 {
            font-weight: 500;
        }

        /* Search Box */
        .search-box {
            position: relative;
            max-width: 400px;
        }

        .search-box input {
            padding: 12px 16px 12px 44px;
            border-radius: 24px;
            border: 1.5px solid #e5e5e5;
            transition: all 0.2s;
        }

        .search-box input:focus {
            border-color: #111;
            outline: none;
            box-shadow: none;
        }

        .search-box i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #757575;
        }

        .filter-btn {
            border-radius: 24px;
            padding: 10px 20px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s;
        }

        /* Badges - Nike Style */
        .badge {
            padding: 6px 12px;
            font-weight: 600;
            font-size: 11px;
            border-radius: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .bg-warning {
            background: #fa5400 !important;
        }

        .bg-info {
            background: #0d6efd !important;
        }

        .bg-success {
            background: #198754 !important;
        }

        .bg-danger {
            background: #dc3545 !important;
        }

        .bg-primary {
            background: #111 !important;
        }

        /* Alerts */
        .alert {
            border-radius: 8px;
            border: none;
            font-weight: 500;
            padding: 16px 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }

        /* Content Area */
        .content-area {
            background: #f7f7f7;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                box-shadow: none;
            }

            .sidebar.show {
                transform: translateX(0);
                box-shadow: 4px 0 12px rgba(0,0,0,0.1);
            }

            .main-content {
                margin-left: 0;
            }

            .mobile-menu-toggle {
                display: block !important;
            }

            .top-navbar {
                padding: 16px 20px;
            }
        }

        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #111;
        }

        /* Form Controls */
        .form-select,
        .form-control {
            border: 1.5px solid #e5e5e5;
            border-radius: 8px;
            padding: 10px 16px;
            font-size: 14px;
            transition: all 0.2s;
        }

        .form-select:focus,
        .form-control:focus {
            border-color: #111;
            outline: none;
            box-shadow: none;
        }

        .form-label {
            font-weight: 600;
            color: #111;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        /* Pagination */
        .pagination {
            gap: 8px;
        }

        .page-link {
            border: 1.5px solid #e5e5e5;
            color: #111;
            font-weight: 500;
            border-radius: 8px;
            padding: 8px 16px;
            transition: all 0.2s;
        }

        .page-link:hover {
            background: #111;
            border-color: #111;
            color: white;
        }

        .page-item.active .page-link {
            background: #111;
            border-color: #111;
        }
    </style>
    @yield('extra-css')
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h4>NIKE</h4>
            <small>ADMIN PANEL</small>
        </div>
        <ul class="sidebar-menu">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-bag"></i>
                    Orders
                </a>
            </li>
            <li>
                <a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}">
                    <i class="fas fa-box"></i>
                    Products
                </a>
            </li>
            <li>
                <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i>
                    Users
                </a>
            </li>
            <li>
                <a href="{{ route('admin.statistics') }}" class="{{ request()->routeIs('admin.statistics') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i>
                    Statistics
                </a>
            </li>
            <li style="margin-top: 20px; border-top: 1px solid #e5e5e5; padding-top: 20px;">
                <a href="{{ route('home') }}">
                    <i class="fas fa-store"></i>
                    Back to Store
                </a>
            </li>
            <li>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="d-flex align-items-center">
                <button class="mobile-menu-toggle me-3" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="fas fa-bars"></i>
                </button>
                <h2>@yield('page-title', 'Dashboard')</h2>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div class="user-profile">
                    <div class="avatar-circle" style="width: 32px; height: 32px; font-size: 14px;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span>{{ auth()->user()->name }}</span>
                </div>
            </div>
        </div>

        <!-- Page Content -->
        <div class="content-area">
            @if(session('success'))
            <div class="container-fluid py-3">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
            @endif

            @if(session('error'))
            <div class="container-fluid py-3">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @yield('extra-js')
</body>
</html>
