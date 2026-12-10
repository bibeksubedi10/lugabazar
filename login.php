<?php 
require('config/db.php');

// Login functionality
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query to check user credentials
    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);
    
    if(mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Verify password
        if(password_verify($password, $user['password'])) {
            // Start session and redirect
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header("Location: index.php");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Invalid email or password</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Invalid email or password</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LUGA BAZAR</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Navbar specific styles */
        .navbar {
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
        }
        
        .navbar-brand {
            font-size: 1.25rem;
        }
        
        .navbar-brand img {
            height: 30px;
        }
        
        .nav-link {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
        
        .search-box {
            max-width: 200px;
        }
        
        .cart-icon {
            font-size: 1.1rem;
            margin-left: 1rem;
        }
        
        /* Login section styles */
        .login-section {
            padding: 40px 0;
        }
        
        .login-form {
            max-width: 450px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .social-login p {
            position: relative;
            color: #666;
        }
        
        .social-login p::before,
        .social-login p::after {
            content: "";
            display: inline-block;
            width: 30%;
            height: 1px;
            background-color: #ddd;
            position: absolute;
            top: 50%;
        }
        
        .social-login p::before {
            left: 0;
        }
        
        .social-login p::after {
            right: 0;
        }
        
        .social-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }
        
        .social-icon:hover {
            background-color: #ff6b6b !important;
            color: white !important;
        }
        
        .btn-login {
            background-color: #333;
            color: white;
            transition: background-color 0.3s;
        }
        
        .btn-login:hover {
            background-color: #ff6b6b;
            color: white;
        }
        
        .cart-count {
            position: absolute;
            top: -10px;
            right: -10px;
            background-color: #ff6b6b;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 12px;
        }
    </style>
</head>
<body class="bg-light">
    <!-- Header & Navigation -->
    <header class="sticky-top bg-white shadow-sm">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light py-0">
                <div class="container-fluid">
                    <a class="navbar-brand d-flex align-items-center fw-bold" href="index.php">
                        <img src="logo.JPG" alt="LUGA BAZAR Logo" class="me-2" style="height: 30px;">
                        LUGA BAZAR
                    </a>
                    
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav me-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="index.php">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="about.php">About Us</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="shopDropdown" role="button" data-bs-toggle="dropdown">
                                    Shop
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="mens.php">Men's Clothing</a></li>
                                    <li><a class="dropdown-item" href="womens.php">Women's Clothing</a></li>
                                    <li><a class="dropdown-item" href="children.php">Children's Clothing</a></li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="newarrival.php">New Arrivals</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="sales.php">Sale</a>
                            </li>
                        </ul>
                        
                        <div class="d-flex align-items-center">
                            <div class="input-group search-box">
                                <input type="text" class="form-control form-control-sm" placeholder="Search...">
                                <button class="btn btn-outline-secondary btn-sm" type="button">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            <a href="cart.php" class="position-relative text-dark cart-icon">
                                <i class="fas fa-shopping-cart"></i>
                                <span class="cart-count">0</span>
                            </a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <!-- Login Section -->
    <section class="login-section">
        <div class="container">
            <div class="row justify-content-center align-items-center min-vh-60">
                <div class="col-md-8 col-lg-6">
                    <div class="login-form bg-white p-4 p-md-5 rounded-3">
                        <h2 class="text-center mb-4">Welcome Back</h2>
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control form-control-lg" name="email" id="email" placeholder="Enter your email" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control form-control-lg" name="password" id="password" placeholder="Enter your password" required>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                    <label class="form-check-label" for="remember">Remember me</label>
                                </div>
                                <a href="forgot-password.php" class="text-decoration-none">Forgot password?</a>
                            </div>
                            
                            <button type="submit" name="login" class="btn btn-login btn-lg w-100 mb-3">Login</button>
                            
                            <div class="social-login text-center mb-4">
                                <p class="mb-4">Or login with</p>
                                <div class="d-flex justify-content-center gap-3">
                                    <a href="#" class="social-icon rounded-circle bg-light text-dark"><i class="fab fa-google"></i></a>
                                    <a href="#" class="social-icon rounded-circle bg-light text-dark"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#" class="social-icon rounded-circle bg-light text-dark"><i class="fab fa-twitter"></i></a>
                                </div>
                            </div>
                            
                            <div class="text-center">
                                Don't have an account? <a href="register.php" class="text-decoration-none">Register here</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="bg-dark text-white-50 pt-5 pb-3">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-md-6 col-lg-3">
                    <h3 class="text-white mb-3">Shop</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="mens.php" class="text-decoration-none text-reset">Men's Clothing</a></li>
                        <li class="mb-2"><a href="womens.php" class="text-decoration-none text-reset">Women's Clothing</a></li>
                        <li class="mb-2"><a href="children.php" class="text-decoration-none text-reset">Kids' Clothing</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">Accessories</a></li>
                        <li class="mb-2"><a href="newarrival.php" class="text-decoration-none text-reset">New Arrivals</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3 class="text-white mb-3">Help</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">Customer Service</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">Track Order</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">Returns & Exchanges</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">Shipping Information</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">FAQ</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3 class="text-white mb-3">About</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="about.php" class="text-decoration-none text-reset">Our Story</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">Careers</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">Sustainability</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">Blog</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">Press</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3 class="text-white mb-3">Contact Us</h3>
                    <address class="mb-3">
                        123 Fashion Avenue<br>
                        New York, NY 10001<br>
                        Email: info@lugabazar.com<br>
                        Phone: (555) 123-4567
                    </address>
                    
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-pinterest-p"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="text-center pt-3 border-top border-secondary">
                <p class="mb-0">&copy; 2023 LUGA BAZAR. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>