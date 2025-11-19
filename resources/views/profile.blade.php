<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Nike Store</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
            background-color: #f5f5f5;
            color: #111;
        }

        .navbar {
            background-color: #fff;
            padding: 0.5rem 2rem;
            border-bottom: 1px solid #f5f5f5;
        }

        .navbar-brand img {
            width: 60px;
            height: auto;
        }

        .nav-link {
            color: #111;
            font-weight: 500;
            padding: 1rem 1.5rem !important;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: #757575;
        }

        .profile-container {
            background: #fff;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-top: 2rem;
        }

        .profile-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .profile-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin-bottom: 1rem;
        }

        .btn-nike {
            background: #111;
            color: #fff;
            border-radius: 30px;
            padding: 0.75rem 2rem;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-nike:hover {
            background: #2d2d2d;
            color: #fff;
        }
    </style>
</head>
<body>
    <!-- Navbar (sama seperti halaman lain) -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/categories/Logo_NIKE.svg') }}" alt="Nike">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('men') }}">Men</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('women') }}">Women</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('kids') }}">Kids</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-4">
                    <a href="#" class="text-dark">
                        <i class="fas fa-search"></i>
                    </a>
                    <a href="{{ route('cart') }}" class="text-dark cart-icon">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-count">0</span>
                    </a>
                    <div class="dropdown">
                        <a href="#" class="text-dark" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile') }}">
                                <i class="fas fa-user-circle me-2"></i>Profile
                            </a></li>
                            <li><a class="dropdown-item" href="{{ route('settings') }}">
                                <i class="fas fa-cog me-2"></i>Settings
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="profile-container">
                    <div class="profile-header">
                        <img src="{{ asset('images/default-avatar.png') }}" alt="Profile Picture" class="profile-avatar">
                        <h2>{{ auth()->user()->name }}</h2>
                        <p class="text-muted">{{ auth()->user()->email }}</p>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h4>Personal Information</h4>
                            <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
                            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                            <p><strong>Member Since:</strong> {{ auth()->user()->created_at->format('F Y') }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h4>Shopping Information</h4>
                            <p><strong>Orders:</strong> 0</p>
                            <p><strong>Wishlist Items:</strong> 0</p>
                            <p><strong>Reviews:</strong> 0</p>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <a href="{{ route('settings') }}" class="btn btn-nike">Edit Profile</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>