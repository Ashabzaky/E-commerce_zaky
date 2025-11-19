<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Nike Store</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
            background-color: #f5f5f5;
            min-height: 100vh;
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

        .login-container {
            background: #fff;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            margin-top: 2rem;
        }

        .form-control {
            border: 1px solid #e5e5e5;
            border-radius: 4px;
            padding: 0.75rem 1rem;
            margin-bottom: 1rem;
        }

        .form-control:focus {
            border-color: #111;
            box-shadow: none;
        }

        .btn-nike {
            background: #111;
            color: #fff;
            border-radius: 30px;
            padding: 0.75rem 2rem;
            font-weight: 500;
            transition: all 0.3s;
            width: 100%;
        }

        .btn-nike:hover {
            background: #2d2d2d;
            color: #fff;
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
            background: none;
            border: none;
            color: #6c757d;
        }

        .social-btn {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #dee2e6;
            transition: all 0.3s;
        }

        .social-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .btn-login {
            background-color: #000;
            border-color: #000;
            padding: 0.75rem;
        }

        .btn-login:hover {
            background-color: #333;
            border-color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row min-vh-100 align-items-center justify-content-center">
            <div class="col-12 col-sm-8 col-md-6 col-lg-5">
                <div class="text-center mb-5">
                    <h1 class="brand-name mb-0">NIKE</h1>
                    <div class="brand-tagline">PREMIUM STORE</div>
                </div>

                <div class="login-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h2 class="h4 mb-2">Selamat Datang</h2>
                        <p class="text-muted">Silakan masuk ke akun Anda</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-4 position-relative">
                            <span class="input-group-text">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input type="email" name="email" class="form-control" placeholder="Email address" required>
                        </div>

                        <div class="mb-4 position-relative">
                            <span class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>

                        <button type="submit" class="btn btn-login btn-lg w-100 text-white mb-4">Sign In</button>

                        <p class="text-center text-muted small">
                            By logging in, you agree to our <a href="#" class="text-dark">Privacy Policy</a> and 
                            <a href="#" class="text-dark">Terms of Service</a>.
                        </p>
                    </form>

                    <div class="position-relative my-4">
                        <hr>
                        <p class="text-center position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted">OR</p>
                    </div>

                    <div class="d-flex justify-content-center gap-3 mb-4">
                        <a href="#" class="social-btn">
                            <i class="fab fa-google"></i>
                        </a>
                        <a href="#" class="social-btn">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-btn">
                            <i class="fab fa-apple"></i>
                        </a>
                    </div>

                    <p class="text-center mb-0">
                        Didn't have an account? <a href="{{ route('register') }}" class="text-dark fw-bold">Create an account</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
