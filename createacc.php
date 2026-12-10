<!DOCTYPE html>
<html lang="en">
    bb
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - LUGA BAZAR</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Custom styles that override or complement Bootstrap */
        .register-hero {
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 300px;
            display: flex;
            align-items: center;
            text-align: center;
            color: white;
            margin-bottom: 50px;
        }
        
        .register-form {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .register-btn {
            background-color: #333;
            color: white;
            transition: background-color 0.3s;
        }
        
        .register-btn:hover {
            background-color: #ff6b6b;
            color: white;
        }
        
        .login-link a {
            color: #ff6b6b;
            text-decoration: none;
            font-weight: 500;
        }
        
        .logo img {
            height: 40px;
            margin-right: 10px;
        }
        
        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .cart-count {
            position: absolute;
            top: -5px;
            right: -5px;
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
        
        footer {
            background-color: #222;
            color: #ddd;
        }
        
        .social-links a {
            color: white;
            font-size: 20px;
            transition: color 0.3s;
            margin-right: 15px;
        }
        
        .social-links a:hover {
            color: #ff6b6b;
        }
        
        .copyright {
            border-top: 1px solid #444;
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <!-- Header & Navigation -->
<header>
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="logo.JPG" alt="LUGA BAZAR Logo" class="logo-img" style="height: 30px;">
                <span class="fw-bold ms-2">LUGA BAZAR</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link px-2" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-2" href="about.php">About Us</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle px-2" href="#" id="shopDropdown" role="button" data-bs-toggle="dropdown">
                            Shop
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="mens.php">Men's Clothing</a></li>
                            <li><a class="dropdown-item" href="womens.php">Women's Clothing</a></li>
                            <li><a class="dropdown-item" href="children.php">Children's Clothing</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-2" href="newarrival.php">New Arrivals</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-2" href="Sales.php">Sale</a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center">
                    <form class="d-flex me-3">
                        <div class="input-group" style="width: 180px;">
                            <input class="form-control form-control-sm rounded-pill" type="search" placeholder="Search...">
                            <button class="btn btn-outline-secondary btn-sm rounded-pill" type="submit">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </form>
                    
                    <a href="login.php" class="btn btn-outline-dark btn-sm me-2">Login</a>
                    
                    <a href="#" class="position-relative me-2">
                        <i class="fas fa-shopping-cart fa-sm"></i>
                        <span class="cart-count">3</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>

    <!-- Registration Hero Section -->
    <section class="register-hero">
        <div class="container text-center">
            <h1 class="display-4">Create Your Account</h1>
            <p class="lead">Join LUGA BAZAR to enjoy exclusive benefits and faster checkout</p>
        </div>
    </section>

    <!-- Registration Form -->
    <section class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="register-form card p-4 p-md-5">
                    <h2 class="text-center mb-4">Register</h2>
                    <form id="registrationForm">
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="firstName" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="firstName" name="firstName" required>
                            </div>
                            <div class="col-md-6">
                                <label for="lastName" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="lastName" name="lastName" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required minlength="8">
                        </div>
                        
                        <div class="mb-4">
                            <label for="confirmPassword" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" required>
                        </div>
                        
                        <button type="submit" class="btn register-btn w-100 py-2 mb-3">Create Account</button>
                        
                        <div class="text-center login-link mb-3">
                            Already have an account? <a href="login.php">Login here</a>
                        </div>
                        
                        <div class="text-center text-muted small terms">
                            By creating an account, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <h3 class="text-white h5 mb-3">Shop</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="mens.php" class="text-decoration-none text-secondary">Men's Clothing</a></li>
                        <li class="mb-2"><a href="womens.php" class="text-decoration-none text-secondary">Women's Clothing</a></li>
                        <li class="mb-2"><a href="children.php" class="text-decoration-none text-secondary">Kids' Clothing</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Accessories</a></li>
                        <li class="mb-2"><a href="newarrival.php" class="text-decoration-none text-secondary">New Arrivals</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3 class="text-white h5 mb-3">Help</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Customer Service</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Track Order</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Returns & Exchanges</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Shipping Information</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">FAQ</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3 class="text-white h5 mb-3">About</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="about.php" class="text-decoration-none text-secondary">Our Story</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Careers</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Sustainability</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Blog</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Press</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3 class="text-white h5 mb-3">Contact Us</h3>
                    <address class="text-secondary mb-3">
                        123 Fashion Avenue<br>
                        New York, NY 10001<br>
                        Email: info@lugabazar.com<br>
                        Phone: (555) 123-4567
                    </address>
                    
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-pinterest-p"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="text-center text-secondary pt-4 mt-4 copyright">
                <p class="mb-0">&copy; 2023 LUGA BAZAR. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Registration Form Validation -->
    <script>
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form values
            const firstName = document.getElementById('firstName').value;
            const lastName = document.getElementById('lastName').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            // Simple validation
            if (password !== confirmPassword) {
                alert("Passwords don't match!");
                return;
            }
            
            if (password.length < 8) {
                alert("Password must be at least 8 characters long!");
                return;
            }
            
            // In a real application, you would send this data to your server
            console.log('Registration submitted:', {
                firstName,
                lastName,
                email,
                password
            });
            
            // Show success message and redirect
            alert('Account created successfully! You will now be redirected to your account page.');
            window.location.href = 'account.html'; // Redirect to account page
        });
    </script>
</body>
</html>