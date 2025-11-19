<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nike Store</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css">
    <style>
        body {
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
            background-color: #f8f9fa;
            color: #111;
        }

        /* Product Card Styles */
        .product-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .product-card .product-img {
            width: 100%;
            height: 240px;
            object-fit: cover;
            border-radius: 12px 12px 0 0;
            transition: transform 0.3s ease;
        }

        .product-card:hover .product-img {
            transform: scale(1.05);
        }

        .product-card .card-body {
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .product-card .product-title {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #1a1a1a;
        }

        .product-card .product-category {
            font-size: 0.875rem;
            color: #6c757d;
            margin-bottom: 0.5rem;
        }

        .product-card .product-price {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 1rem;
            margin-top: auto;
        }

        .product-card .btn {
            border-radius: 25px;
            text-transform: uppercase;
            font-size: 0.875rem;
            font-weight: 500;
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
        }

        .product-card .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        /* Section Styles */
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            font-size: 2rem;
            font-weight: 600;
            position: relative;
            padding-bottom: 1rem;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: #111;
        }

        /* Navbar Styles */
        .navbar {
            background-color: #fff;
            padding: 0.5rem 2rem;
            border-bottom: 1px solid #f5f5f5;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
        }

        .navbar-brand:hover img {
            opacity: 0.7;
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

        /* Hero Slider */
        .hero-slider {
            height: 650px;
            background: #f5f5f5;
        }

        .hero-slide {
            position: relative;
            height: 650px;
            background-size: cover;
            background-position: center;
            color: #fff;
        }

        .hero-content {
            position: absolute;
            bottom: 10%;
            left: 10%;
            max-width: 500px;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }

        /* Category Cards */
        .category-card {
            position: relative;
            height: 500px;
            overflow: hidden;
            border-radius: 4px;
            margin-bottom: 2rem;
        }

        .category-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .category-card:hover img {
            transform: scale(1.05);
        }

        .category-content {
            position: absolute;
            bottom: 2rem;
            left: 2rem;
            color: #fff;
        }

        /* Featured Section */
        .featured-section {
            padding: 4rem 0;
            background: #fff;
        }

        .featured-title {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 2rem;
        }

        .product-card {
            margin-bottom: 2rem;
        }

        .product-img {
            width: 100%;
            height: auto;
            border-radius: 4px;
        }

        .product-title {
            font-size: 1rem;
            font-weight: 500;
            margin: 1rem 0 0.5rem;
        }

        .product-price {
            color: #757575;
        }

        /* Bottom Navigation */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            width: 100%;
            background: #fff;
            padding: 1rem;
            border-top: 1px solid #f5f5f5;
            z-index: 1000;
        }

        .bottom-nav-item {
            text-align: center;
            color: #111;
            text-decoration: none;
        }

        .bottom-nav-item i {
            font-size: 1.5rem;
            margin-bottom: 0.25rem;
        }

        /* Custom Button */
        .btn-nike {
            background: #111;
            color: #fff;
            border-radius: 30px;
            padding: 0.75rem 2rem;
            font-weight: 500;
        }

        .btn-nike:hover {
            background: #2d2d2d;
            color: #fff;
        }

        /* Swiper Navigation */
        .swiper-button-next,
        .swiper-button-prev {
            color: #fff;
            background: rgba(0,0,0,0.3);
            width: 50px;
            height: 50px;
            border-radius: 25px;
        }

        .swiper-button-next:after,
        .swiper-button-prev:after {
            font-size: 1.5rem;
        }
        
        /* Cart Icon */
        .cart-icon {
            position: relative;
        }

        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #111;
            color: #fff;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* User Icon Dropdown */
        .nav-icon {
            position: relative;
            display: inline-block;
            text-decoration: none;
            color: #111;
            font-size: 1.25rem;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .nav-icon:hover {
            color: #757575;
        }

        .nav-icon i {
            font-size: 1.25rem;
            pointer-events: none;
        }

        .dropdown {
            position: relative;
            z-index: 1050;
        }

        .dropdown-menu {
            min-width: 200px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border: 1px solid #f5f5f5;
            padding: 0.5rem 0;
            margin-top: 0.5rem;
            z-index: 1060;
        }

        .account-header {
            padding: 0.75rem 1rem;
            font-weight: 600;
            font-size: 0.875rem;
            color: #757575;
            border-bottom: 1px solid #f5f5f5;
        }

        .dropdown-item {
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
            color: #111;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
        }

        .dropdown-item:hover {
            background-color: #f5f5f5;
            color: #111;
        }

        .dropdown-item i {
            width: 16px;
            text-align: center;
        }

        .dropdown-item button {
            background: none;
            border: none;
            width: 100%;
            text-align: left;
        }
            height: auto;
        }

        .shoe-card h3 {
            margin: 15px 0;
            font-size: 20px;
        }

        .shoe-card p {
            color: #888;
            margin-bottom: 15px;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 60px;
            }

            .shoes-showcase {
                gap: 20px;
            }

            .shoe-card {
                width: 100%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="{{ route('home') }}" title="Home">
                <img src="{{ asset('images/categories/Logo_NIKE.svg') }}" alt="Nike" style="width: 60px; height: auto; transition: opacity 0.3s;">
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
                    <a href="#" class="text-dark" data-bs-toggle="modal" data-bs-target="#searchModal">
                        <i class="fas fa-search"></i>
                    </a>
                    <a href="{{ route('cart') }}" class="text-dark cart-icon">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-count">0</span>
                    </a>
                    <div class="dropdown">
                        <a href="#" class="nav-icon" data-bs-toggle="dropdown" aria-expanded="false" title="Account">
                            <i class="fas fa-user"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <div class="account-header">Account</div>
                            @auth
                                <a class="dropdown-item" href="{{ route('profile') }}">
                                    <i class="fas fa-user-circle"></i>Profile
                                </a>
                                <a class="dropdown-item" href="{{ route('orders') }}">
                                    <i class="fas fa-box"></i>Orders
                                </a>
                                <a class="dropdown-item" href="{{ route('settings') }}">
                                    <i class="fas fa-cog"></i>Settings
                                </a>
                                <hr class="dropdown-divider">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt"></i>Logout
                                    </button>
                                </form>
                            @else
                                <a class="dropdown-item" href="{{ route('login') }}">
                                    <i class="fas fa-sign-in-alt"></i>Login
                                </a>
                                <a class="dropdown-item" href="{{ route('register') }}">
                                    <i class="fas fa-user-plus"></i>Register
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Slider -->
    <div class="swiper hero-slider">
        <div class="swiper-wrapper">
            <div class="swiper-slide hero-slide" style="background-image: url('{{ asset('images/categories/0.jpeg') }}')">
                <div class="hero-content">
                    <h2 class="hero-title">Nike Air Max</h2>
                    <p class="mb-4">Experience revolutionary comfort with visible Air cushioning</p>
                    <a href="#" class="btn btn-nike">Shop Now</a>
                </div>
            </div>
            <div class="swiper-slide hero-slide" style="background-image: url('{{ asset('images/categories/1.png') }}')">
                <div class="hero-content">
                    <h2 class="hero-title">Nike Club Jaket</h2>
                    <p class="mb-4">Stay warm in style with our latest collection</p>
                    <a href="#" class="btn btn-nike">Explore</a>
                </div>
            </div>
            <div class="swiper-slide hero-slide" style="background-image: url('{{ asset('images/categories/2.jpeg') }}')">
                <div class="hero-content">
                    <h2 class="hero-title">Phoenix Fleece</h2>
                    <p class="mb-4">Stay warm in style with our latest collection</p>
                    <a href="#" class="btn btn-nike">Explore</a>
                </div>
            </div>
        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>

    <!-- Categories Section -->
    <section class="py-5">
        <div class="container-fluid px-4">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="category-card">
                        <img src="https://static.nike.com/a/images/f_auto/dpr_1.3,cs_srgb/w_1423,c_limit/dc62b322-5c3f-4508-b21c-950683ed460f/nike-just-do-it.jpg" alt="Men's">
                        <div class="category-content">
                            <h3 class="h2 mb-3">Men's</h3>
                            <a href="#" class="btn btn-nike">Shop</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="category-card">
                        <img src="{{ asset('images/categories/baju.jpeg') }}" alt="Women's">
                        <div class="category-content">
                            <h3 class="h2 mb-3">Women's</h3>
                            <a href="#" class="btn btn-nike">Shop</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-section">
        <div class="container-fluid px-4">
            <h2 class="featured-title">Trending Now</h2>
            <div class="row g-4">
                <div class="col-6 col-md-3">
                    <div class="product-card">
                        <img src="https://static.nike.com/a/images/c_limit,w_592,f_auto/t_product_v1/e6da41fa-1be4-4ce5-b89c-22be4f1f02d4/air-force-1-07-shoes-WrLlWX.png" alt="Nike Air Force 1" class="product-img">
                        <h3 class="product-title">Nike Air Force 1 '07</h3>
                        <p class="product-price">Rp 1,549,000</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="product-card">
                        <img src="https://static.nike.com/a/images/c_limit,w_592,f_auto/t_product_v1/7c5678f4-c28d-4862-a8d9-56750f839f12/zegama-trail-running-shoes-9nZmKx.png" alt="Nike Zegama" class="product-img">
                        <h3 class="product-title">Nike Zegama</h3>
                        <p class="product-price">Rp 2,099,000</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="product-card">
                        <img src="https://static.nike.com/a/images/c_limit,w_592,f_auto/t_product_v1/fd17b420-b388-4c8a-aaaa-e0a98ddf175f/dunk-high-retro-shoe-DdRmMZ.png" alt="Nike Dunk High Retro" class="product-img">
                        <h3 class="product-title">Nike Dunk High Retro</h3>
                        <p class="product-price">Rp 1,799,000</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="product-card">
                        <img src="{{ asset('images/categories/sepatu_04.png') }}" alt="Nike Air Max 90" class="product-img">
                        <h3 class="product-title">Nike Air Max 90</h3>
                        <p class="product-price">Rp 1,999,000</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- New Arrivals Section -->
    <section class="product-section my-5">
        <div class="container">
            <h2 class="section-title">New Arrivals</h2>
            
            <!-- Products Grid -->
            <div class="row g-4">
                <!-- Product 1 -->
                <div class="col-6 col-md-3">
                    <div class="product-card animate-fadeInUp">
                        <img src="{{ asset('images/categories/sepatu_05.png') }}" class="product-img" alt="Nike ZoomX Vaporfly">
                        <div class="card-body">
                            <h5 class="product-title">KD18 "Slim Reaper"</h5>
                            <p class="product-category">Running</p>
                            <p class="product-price">1,999,000</p>
                            <a href="#" class="btn btn-dark w-100 mt-2">Add to Cart</a>
                        </div>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="col-6 col-md-3">
                    <div class="product-card animate-fadeInUp" style="animation-delay: 0.1s;">
                        <img src="{{ asset('images/categories/kids_6.avif') }}" class="product-img" alt="Nike Dunk Low">
                        <div class="card-body">
                            <h5 class="product-title">Jordan Spizike Low SE</h5>
                            <p class="product-category">Lifestyle</p>
                            <p class="product-price">Rp 2.085.000</p>
                            <a href="#" class="btn btn-dark w-100 mt-2">Add to Cart</a>
                        </div>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="col-6 col-md-3">
                    <div class="product-card animate-fadeInUp" style="animation-delay: 0.2s;">
                        <img src="{{ asset('images/products/tiempo-legend-9.jpg') }}" class="product-img" alt="Nike Tiempo Legend 9">
                        <div class="card-body">
                            <h5 class="product-title">Nike Tiempo Legend 9</h5>
                            <p class="product-category">Football</p>
                            <p class="product-price">Rp 2.799.000</p>
                            <a href="#" class="btn btn-dark w-100 mt-2">Add to Cart</a>
                        </div>
                    </div>
                </div>

                <!-- Product 4 -->
                <div class="col-6 col-md-3">
                    <div class="product-card animate-fadeInUp" style="animation-delay: 0.3s;">
                        <img src="{{ asset('images/products/blazer-mid.jpg') }}" class="product-img" alt="Nike Blazer Mid '77">
                        <div class="card-body">
                            <h5 class="product-title">Nike Blazer Mid '77</h5>
                            <p class="product-category">Lifestyle</p>
                            <p class="product-price">Rp 1.649.000</p>
                            <a href="#" class="btn btn-dark w-100 mt-2">Add to Cart</a>
                        </div>
                    </div>
                </div>

                <!-- Product 5 -->
                <div class="col-6 col-md-3">
                    <div class="product-card animate-fadeInUp" style="animation-delay: 0.4s;">
                        <img src="{{ asset('images/products/pg-6.jpg') }}" class="product-img" alt="PG 6">
                        <div class="card-body">
                            <h5 class="product-title">Nike PG 6</h5>
                            <p class="product-category">Basketball</p>
                            <p class="product-price">Rp 1.799.000</p>
                            <a href="#" class="btn btn-dark w-100 mt-2">Add to Cart</a>
                        </div>
                    </div>
                </div>

                <!-- Product 6 -->
                <div class="col-6 col-md-3">
                    <div class="product-card animate-fadeInUp" style="animation-delay: 0.5s;">
                        <img src="{{ asset('images/products/react-infinity.jpg') }}" class="product-img" alt="Nike React Infinity">
                        <div class="card-body">
                            <h5 class="product-title">Nike React Infinity</h5>
                            <p class="product-category">Running</p>
                            <p class="product-price">Rp 2.299.000</p>
                            <a href="#" class="btn btn-dark w-100 mt-2">Add to Cart</a>
                        </div>
                    </div>
                </div>

                <!-- Product 7 -->
                <div class="col-6 col-md-3">
                    <div class="product-card animate-fadeInUp" style="animation-delay: 0.6s;">
                        <img src="{{ asset('images/products/kyrie-8.jpg') }}" class="product-img" alt="Kyrie 8">
                        <div class="card-body">
                            <h5 class="product-title">Kyrie 8</h5>
                            <p class="product-category">Basketball</p>
                            <p class="product-price">Rp 2.199.000</p>
                            <a href="#" class="btn btn-dark w-100 mt-2">Add to Cart</a>
                        </div>
                    </div>
                </div>

                <!-- Product 8 -->
                <div class="col-6 col-md-3">
                    <div class="product-card animate-fadeInUp" style="animation-delay: 0.7s;">
                        <img src="{{ asset('images/products/mercurial-vapor.jpg') }}" class="product-img" alt="Nike Mercurial Vapor">
                        <div class="card-body">
                            <h5 class="product-title">Nike Mercurial Vapor</h5>
                            <p class="product-category">Football</p>
                            <p class="product-price">Rp 2.899.000</p>
                            <a href="#" class="btn btn-dark w-100 mt-2">Add to Cart</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- View More Button -->
            <div class="text-center mt-5">
                <a href="#" class="btn btn-outline-dark btn-lg px-5">View All Products</a>
            </div>
        </div>
    </section>

    <!-- Bottom Navigation -->
    <div class="d-md-none bottom-nav">
        <div class="container">
            <div class="row g-0">
                <div class="col">
                    <a href="#" class="bottom-nav-item d-flex flex-column align-items-center">
                        <i class="fas fa-home"></i>
                        <span>Home</span>
                    </a>
                </div>
                <div class="col">
                    <a href="#" class="bottom-nav-item d-flex flex-column align-items-center">
                        <i class="fas fa-search"></i>
                        <span>Search</span>
                    </a>
                </div>
                <div class="col">
                    <a href="#" class="bottom-nav-item d-flex flex-column align-items-center">
                        <i class="far fa-heart"></i>
                        <span>Wishlist</span>
                    </a>
                </div>
                <div class="col">
                    <a href="#" class="bottom-nav-item d-flex flex-column align-items-center">
                        <i class="fas fa-shopping-bag"></i>
                        <span>Cart</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
    <script>
        // Initialize Swiper
        const swiper = new Swiper('.hero-slider', {
            loop: true,
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            autoplay: {
                delay: 5000,
            },
        });

        // Ensure dropdown works properly
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Bootstrap dropdowns
            var dropdownElementList = [].slice.call(document.querySelectorAll('[data-bs-toggle="dropdown"]'));
            var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
                return new bootstrap.Dropdown(dropdownToggleEl);
            });

            // Debug: Check if dropdown icon is clickable
            const userIcon = document.querySelector('.nav-icon[data-bs-toggle="dropdown"]');
            if (userIcon) {
                console.log('User icon found and initialized');
                
                // Add click event listener for debugging
                userIcon.addEventListener('click', function(e) {
                    e.preventDefault();
                    console.log('User icon clicked');
                });
            } else {
                console.log('User icon not found');
            }
        });
    </script>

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

    <script>
        // Live search functionality
        const searchInput = document.getElementById('searchInput');
        const searchResults = document.getElementById('searchResults');
        let searchTimeout;

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            
            if (query.length > 2) {
                searchTimeout = setTimeout(() => {
                    fetch(`/search?q=${encodeURIComponent(query)}`)
                        .then(response => response.json())
                        .then(data => {
                            searchResults.innerHTML = '';
                            if (data.length > 0) {
                                data.forEach(product => {
                                    searchResults.innerHTML += `
                                        <div class="search-item border-bottom py-2">
                                            <a href="/product/${product.id}" class="text-decoration-none text-dark">
                                                <div class="d-flex align-items-center">
                                                    <img src="${product.image}" alt="${product.name}" 
                                                         class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover;">
                                                    <div class="ms-3">
                                                        <div>${product.name}</div>
                                                        <div class="text-muted">${product.price}</div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    `;
                                });
                            } else {
                                searchResults.innerHTML = '<div class="text-center text-muted">No products found</div>';
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            searchResults.innerHTML = '<div class="text-center text-danger">Error searching products</div>';
                        });
                }, 300);
            } else {
                searchResults.innerHTML = '';
            }
        });
    </script>
</body>
</html>