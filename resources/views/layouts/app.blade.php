<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Nike Store</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css">
    <style>
        body {
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
            background-color: #fff;
            color: #111;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background-color: #fff;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f5f5f5;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .navbar-brand {
            padding: 0;
        }

        .navbar-brand img {
            width: 60px;
            height: auto;
        }

        .nav-link {
            color: #111 !important;
            font-weight: 500;
            padding: 0.75rem 1.25rem !important;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            color: #757575 !important;
        }

        .nav-link.active {
            color: #000 !important;
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 24px;
            height: 2px;
            background-color: #000;
            border-radius: 2px;
        }

        @media (max-width: 991.98px) {
            .nav-link.active::after {
                left: 0;
                transform: none;
                width: 32px;
            }
        }

        .cart-icon {
            position: relative;
            font-size: 1.2rem;
            padding: 0.5rem;
            color: #111;
            transition: all 0.3s ease;
        }

        .cart-icon:hover {
            color: #757575;
            transform: translateY(-2px);
        }

        .order-icon {
            position: relative;
            font-size: 1.2rem;
            padding: 0.5rem;
            color: #111;
            transition: all 0.3s ease;
        }

        .order-icon:hover {
            color: #757575;
            transform: translateY(-2px);
        }

        .profile-menu {
            position: relative;
            display: inline-block;
        }

        .profile-toggle {
            background: none;
            border: none;
            padding: 0.5rem;
            font-size: 1.2rem;
            color: #111;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .profile-toggle:hover {
            color: #757575;
        }

        .profile-dropdown {
            position: absolute;
            right: 0;
            top: 100%;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 200px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .profile-dropdown.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .profile-dropdown .user-info {
            padding: 1rem;
            border-bottom: 1px solid #eee;
        }

        .profile-dropdown .user-info .email {
            font-size: 0.9rem;
            color: #666;
            word-break: break-all;
        }

        .profile-dropdown .dropdown-items {
            padding: 0.5rem 0;
        }

        .profile-dropdown .dropdown-item {
            padding: 0.5rem 1rem;
            color: #111;
            text-decoration: none;
            display: flex;
            align-items: center;
            transition: background-color 0.3s;
        }

        .profile-dropdown .dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .profile-dropdown .dropdown-item i {
            width: 20px;
            margin-right: 10px;
        }

        .profile-dropdown .dropdown-divider {
            margin: 0.5rem 0;
            border-top: 1px solid #eee;
        }

        .profile-dropdown .dropdown-item.text-danger {
            color: #dc3545 !important;
        }

        .cart-count {
            position: absolute;
            top: 0;
            right: 0;
            background: #e5383b;
            color: #fff;
            border-radius: 50%;
            min-width: 18px;
            height: 18px;
            font-size: 11px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
            transform: translate(25%, -25%);
            animation: cartBounce 0.5s ease;
        }

        @keyframes cartBounce {
            0% {
                transform: translate(25%, -25%) scale(0);
            }
            50% {
                transform: translate(25%, -25%) scale(1.2);
            }
            100% {
                transform: translate(25%, -25%) scale(1);
            }
        }

        /* Search Modal Styles */
        .search-form .form-control {
            border-radius: 20px 0 0 20px;
            border: 1px solid #ddd;
        }

        .search-form .btn {
            border-radius: 0 20px 20px 0;
        }

        .search-item {
            transition: background-color 0.3s;
        }

        .search-item:hover {
            background-color: #f8f9fa;
        }

        /* Profile Dropdown Styles */
        .dropdown-menu {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .dropdown-item {
            padding: 8px 20px;
            color: #333;
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #000;
        }

        .dropdown-item.text-danger {
            color: #dc3545 !important;
        }

        .dropdown-item.text-danger:hover {
            background-color: #dc35451a;
        }

        .dropdown-divider {
            margin: 0.5rem 0;
            border-color: #eee;
        }

        /* Mobile Menu Styles */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: #fff;
                padding: 1rem;
                border-top: 1px solid #eee;
                margin: 1rem -1rem -0.75rem;
            }

            .navbar-nav {
                margin-bottom: 1rem !important;
            }

            .nav-item {
                border-bottom: 1px solid #f5f5f5;
            }

            .nav-item:last-child {
                border-bottom: none;
            }

            .nav-link {
                padding: 1rem 0 !important;
            }

            .list-group-item-action {
                padding: 1rem;
                border: none;
                transition: all 0.3s ease;
            }

            .list-group-item-action:hover {
                background-color: #f8f9fa;
            }

            .list-group-item-action.text-danger:hover {
                background-color: #dc35451a;
            }
        }

        /* Dropdown Menu Styles */
        .dropdown-toggle::after {
            display: none;
        }

        .dropdown-menu {
            margin-top: 0.5rem;
            padding: 0.5rem 0;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            border-radius: 8px;
            min-width: 240px;
        }

        .dropdown-menu .border-bottom {
            border-bottom-color: #f5f5f5 !important;
        }

        .dropdown-item {
            padding: 0.75rem 1.25rem;
            color: #111;
            font-weight: 500;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: #000;
        }

        .dropdown-item.text-danger {
            color: #dc3545 !important;
        }

        .dropdown-item.text-danger:hover {
            background-color: #dc35451a;
        }

        .dropdown-item i {
            width: 20px;
            margin-right: 10px;
            font-size: 1rem;
        }

        /* Logout button styles */
        .dropdown-item[type="submit"] {
            width: 100%;
            background: none;
            border: none;
            text-align: left;
            cursor: pointer;
            font-weight: 500;
            padding: 0.75rem 1.25rem;
        }

        .dropdown-divider {
            margin: 0.5rem 0;
            border-color: #f5f5f5;
        }
    </style>

    @yield('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container-fluid px-4">
            <!-- Brand -->
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/categories/Logo_NIKE.svg') }}" alt="Nike">
            </a>

            <!-- Mobile Icons -->
            <div class="d-flex align-items-center d-lg-none">
                <a href="#" class="nav-link me-3" data-bs-toggle="modal" data-bs-target="#searchModal">
                    <i class="fas fa-search"></i>
                </a>
                @auth
                <a href="{{ route('orders') }}" class="nav-link order-icon me-3">
                    <i class="fas fa-receipt"></i>
                </a>
                @endauth
                <a href="{{ route('cart') }}" class="nav-link cart-icon me-3">
                    <i class="fas fa-shopping-bag"></i>
                    @if($cartCount > 0)
                        <span class="cart-count">{{ $cartCount }}</span>
                    @endif
                </a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <!-- Navigation Items -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Main Menu -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('men') ? 'active fw-bold' : '' }}" href="{{ route('men') }}">
                            Men
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('women') ? 'active fw-bold' : '' }}" href="{{ route('women') }}">
                            Women
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('kids') ? 'active fw-bold' : '' }}" href="{{ route('kids') }}">
                            Kids
                        </a>
                    </li>
                </ul>

                <!-- Desktop Icons -->
                <div class="d-none d-lg-flex align-items-center gap-4">
                    <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#searchModal">
                        <i class="fas fa-search"></i>
                    </a>
                    @auth
                    <a href="{{ route('orders') }}" class="nav-link order-icon" title="My Orders">
                        <i class="fas fa-receipt"></i>
                    </a>
                    @endauth
                    <a href="{{ route('cart') }}" class="nav-link cart-icon">
                        <i class="fas fa-shopping-bag"></i>
                        @if($cartCount > 0)
                            <span class="cart-count">{{ $cartCount }}</span>
                        @endif
                    </a>

                    <!-- User Menu -->
                    <div class="dropdown">
                        <a href="#" class="nav-link d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle fs-4"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end shadow border-0" style="min-width: 200px;">
                            @auth
                                <div class="px-3 py-2 border-bottom">
                                    <div class="fw-semibold">{{ Auth::user()->name }}</div>
                                    <div class="small text-muted text-truncate">{{ Auth::user()->email }}</div>
                                </div>
                                <a class="dropdown-item py-2" href="{{ route('profile') }}">
                                    <i class="fas fa-user me-2"></i>
                                    My Profile
                                </a>
                                <a class="dropdown-item py-2" href="{{ route('settings') }}">
                                    <i class="fas fa-cog me-2"></i>
                                    Settings
                                </a>
                                <div class="dropdown-divider"></div>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger w-100 text-start">
                                        <i class="fas fa-sign-out-alt me-2"></i>
                                        Sign Out
                                    </button>
                                </form>
                            @else
                                <a class="dropdown-item py-2" href="{{ route('login') }}">
                                    <i class="fas fa-sign-in-alt me-2"></i>
                                    Log In
                                </a>
                                <a class="dropdown-item py-2" href="{{ route('register') }}">
                                    <i class="fas fa-user-plus me-2"></i>
                                    Register
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>

                <!-- Mobile Menu -->
                <div class="d-lg-none mt-3">
                    @auth
                        <div class="list-group list-group-flush">
                            <a href="{{ route('profile') }}" class="list-group-item list-group-item-action">
                                <i class="fas fa-user me-2"></i>
                                My Profile
                            </a>
                            <a href="{{ route('settings') }}" class="list-group-item list-group-item-action">
                                <i class="fas fa-cog me-2"></i>
                                Settings
                            </a>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="list-group-item list-group-item-action text-danger w-100 text-start">
                                    <i class="fas fa-sign-out-alt me-2"></i>
                                    Sign Out
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="list-group list-group-flush">
                            <a href="{{ route('login') }}" class="list-group-item list-group-item-action">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Log In
                            </a>
                            <a href="{{ route('register') }}" class="list-group-item list-group-item-action">
                                <i class="fas fa-user-plus me-2"></i>
                                Register
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @yield('content')

    <!-- Search Modal -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title" id="searchModalLabel">Search Products</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('search') }}" method="GET" class="search-form">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="q" placeholder="Search for products..." 
                                   aria-label="Search" required autocomplete="off" id="searchInput">
                            <button class="btn btn-dark" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                    <div id="searchResults" class="mt-3">
                        <!-- Search results will appear here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
    <script src="{{ asset('js/search.js') }}"></script>
    
    @yield('scripts')
</body>
</html>
    @yield('scripts')
</body>
</html>