<!DOCTYPE html>
<html lang="en">
bb
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LugaBazar - Fashion for Everyone</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Only necessary custom styles that can't be done with Bootstrap */
        .hero, .about-hero {
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5));
            background-size: cover;
            background-position: center;
            color: white;
        }
        
        .hero {
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                             url('https://files.photosnepal.com/preview/2022/12/happy-nepali-woman-in-nepali-dress-with-shopping-bags-jcvgzyson.jpg?size=large');
            height: 500px;
        }
        
        .about-hero {
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                             url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSYbsotLzD7JGj768ziwb7Zy86AS9QBG03ozw&s');
            height: 400px;
        }
        
        .category-img {
            height: 300px;
            object-fit: cover;
        }
        
        .product-img {
            height: 250px;
            overflow: hidden;
        }
        
        .product-img img {
            transition: transform 0.5s;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-card:hover .product-img img {
            transform: scale(1.1);
        }
        
        .team-member img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #f8f9fa;
        }
        
        .btn-custom {
            background-color: #ff6b6b;
            color: white;
            border: none;
        }
        
        .btn-custom:hover {
            background-color: #ff5252;
            color: white;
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
            font-size: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>

<body class="bg-light">
    <!-- Header & Navigation -->
    <header class="sticky-top">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center fw-bold" href="index.html">
                    <img src="logo.JPG" alt="LugaBazar Logo" class="me-2" style="height: 40px;">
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
                            <a class="nav-link" href="Sales.php">Sale</a>
                        </li>
                    </ul>
                    
                    <div class="d-flex align-items-center">
                        <div class="input-group me-3">
                            <input type="text" class="form-control" placeholder="Search...">
                            <button class="btn btn-outline-secondary" type="button">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                        <a href="login.php" class="btn btn-outline-dark me-3">Login</a>
                        <a href="cart.php" class="position-relative text-dark">
                            <i class="fas fa-shopping-cart fs-5"></i>
                            <span class="cart-count">3</span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Home Page Content -->
    <main id="home-page">
        <!-- Hero Section -->
        <section class="hero d-flex align-items-center justify-content-center">
            <div class="container text-center">
                <h1 class="display-4 fw-bold mb-4">New Collection 2025</h1>
                <p class="fs-4 mb-5">Discover the latest trends in fashion & typical Nepali dresses for every season</p>
                <a href="#" class="btn btn-custom btn-lg px-5">Shop Now</a>
            </div>
        </section>

        <!-- Featured Categories -->
        <section class="container my-5 py-5">
            <h2 class="text-center mb-5 display-5 fw-bold">Shop by Category</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden">
                        <img src="https://i.pinimg.com/736x/45/52/8f/45528f42dae96654c053925c65a4e329.jpg" class="card-img-top category-img" alt="Men's Clothing">
                        <div class="card-img-overlay d-flex flex-column justify-content-end bg-dark bg-opacity-50">
                            <h3 class="card-title text-white">Men's Collection</h3>
                            <a href="mens.php" class="btn btn-custom align-self-start">Explore</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden">
                        <img src="https://queensclosetnepal.com/wp-content/uploads/2024/04/DSC06574-1.jpg" class="card-img-top category-img" alt="Women's Clothing">
                        <div class="card-img-overlay d-flex flex-column justify-content-end bg-dark bg-opacity-50">
                            <h3 class="card-title text-white">Women's Collection</h3>
                            <a href="womens.php" class="btn btn-custom align-self-start">Explore</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm overflow-hidden">
                        <img src="https://boutiquenepal.com.au/cdn/shop/files/boy-dress-for-pasni-dark-red-boutique-nepal.jpg?crop=region&crop_height=960&crop_left=40&crop_top=0&crop_width=639&v=1742896211&width=720" class="card-img-top category-img" alt="Kids' Clothing">
                        <div class="card-img-overlay d-flex flex-column justify-content-end bg-dark bg-opacity-50">
                            <h3 class="card-title text-white">Kids' Collection</h3>
                            <a href="children.php" class="btn btn-custom align-self-start">Explore</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Products -->
        <section class="container my-5 py-5">
            <h2 class="text-center mb-5 display-5 fw-bold">Featured Products</h2>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="product-img">
                            <img src="https://handmadeexpo.com/pics/product/24534.jpg" class="card-img-top" alt="Kal vairav T-shirt">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Kal vairav T-shirt</h5>
                            <p class="card-text text-danger fw-bold">Rs. 2000</p>
                            <button class="btn btn-dark w-100">Add to Cart</button>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="product-img">
                            <img src="https://siwangi-pradhan.com/wp-content/uploads/2020/01/The-Hakupatasi-Lehenga.jpg" class="card-img-top" alt="White Dress">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Newari Lehenga</h5>
                            <p class="card-text text-danger fw-bold">Rs. 3500</p>
                            <button class="btn btn-dark w-100">Add to Cart</button>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="product-img">
                            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR_JKNntGbxiXtKPi7IlGT0Kn8KJ8jzWvMhDA&s" class="card-img-top" alt="Casual T-Shirt">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Men Wedding Dress</h5>
                            <p class="card-text text-danger fw-bold">Rs. 5000</p>
                            <button class="btn btn-dark w-100">Add to Cart</button>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="product-img">
                            <img src="https://static-01.daraz.com.np/p/6ea7b77f14e16bf1679ab44629f3fd7d.jpg" class="card-img-top" alt="Running Shoes">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Cargo Pants</h5>
                            <p class="card-text text-danger fw-bold">Rs. 2500</p>
                            <button class="btn btn-dark w-100">Add to Cart</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    
    </main>

    <!-- About Us Page (hidden by default) -->
    <main id="about-page" class="d-none">
        <section class="about-hero d-flex align-items-center justify-content-center">
            <div class="container text-center">
                <h1 class="display-4 fw-bold">About LugaBazar</h1>
                <p class="fs-4">Our story, mission, and values</p>
            </div>
        </section>

        <section class="container my-5 py-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="text-center mb-4 display-5 fw-bold">Our Story</h2>
                    <p class="mb-4">Founded in 2010, LugaBazar began as a small boutique in downtown Pokhara with a simple mission: to provide high-quality, fashionable clothing at affordable prices. What started as a single store has now grown into a popular online fashion destination serving customers across Nepal.</p>
                    <p class="mb-5">At LugaBazar, we believe that fashion should be accessible to everyone. Our team of designers and buyers work tirelessly to bring you the latest trends while maintaining our commitment to quality and affordability.</p>

                    <h2 class="text-center mb-4 display-5 fw-bold">Our Mission</h2>
                    <p class="mb-5">Our mission is to inspire confidence and individuality through fashion. We strive to create a shopping experience that's enjoyable, convenient, and tailored to your unique style while promoting Nepali traditional attire.</p>

                    <h2 class="text-center mb-4 display-5 fw-bold">Our Values</h2>
                    <p>We are committed to sustainability, ethical manufacturing practices, and giving back to our community. A portion of every purchase goes toward supporting education initiatives in underprivileged communities in Nepal.</p>
                </div>
            </div>
        </section>

        <section class="container my-5 py-5">
            <h2 class="text-center mb-5 display-5 fw-bold">Meet Our Team</h2>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3 text-center">
                    <div class="p-4">
                        <img src="https://randomuser.me/api/portraits/women/43.jpg" alt="Sarah Johnson" class="mb-3">
                        <h3>Sarah Johnson</h3>
                        <p class="text-muted">Founder & CEO</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 text-center">
                    <div class="p-4">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Michael Chen" class="mb-3">
                        <h3>Michael Chen</h3>
                        <p class="text-muted">Creative Director</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 text-center">
                    <div class="p-4">
                        <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="Emma Rodriguez" class="mb-3">
                        <h3>Emma Rodriguez</h3>
                        <p class="text-muted">Head of Design</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 text-center">
                    <div class="p-4">
                        <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="David Kim" class="mb-3">
                        <h3>David Kim</h3>
                        <p class="text-muted">Customer Experience</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Login Page (hidden by default) -->
    <main id="login-page" class="d-none">
        <div class="container my-5 py-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body p-5">
                            <h2 class="text-center mb-4">Login</h2>
                            <form>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" class="form-control" id="password" required>
                                </div>
                                
                                <div class="d-flex justify-content-between mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="remember">
                                        <label class="form-check-label" for="remember">Remember me</label>
                                    </div>
                                    <a href="#" class="text-decoration-none">Forgot password?</a>
                                </div>
                                
                                <button type="submit" class="btn btn-dark w-100 mb-3">Login</button>
                                
                                <div class="text-center">
                                    Don't have an account? <a href="#" class="text-decoration-none">Register here</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white-50 py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <h3 class="text-white mb-4">Shop</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">Men's Clothing</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">Women's Clothing</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">Kids' Clothing</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">Accessories</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">New Arrivals</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3 class="text-white mb-4">Help</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">Customer Service</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">Track Order</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">Returns & Exchanges</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">Shipping Information</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">FAQ</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3 class="text-white mb-4">About</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="about.html" class="text-decoration-none text-reset">Our Story</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">Sustainability</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-reset">Blog</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3 class="text-white mb-4">Contact Us</h3>
                    <address class="mb-4">
                        Subedi Tower<br>
                        Talchowk, Pokhara-27<br>
                        Email: info@lugabazar.com<br>
                        Phone: +977 9826631219
                    </address>
                    
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-pinterest-p"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="text-center pt-4 mt-4 border-top border-secondary">
                <p class="mb-0">&copy; 2025 LugaBazar. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Simple JavaScript to switch between pages -->
    <script>
        // This is a very basic page switching mechanism
        // In a real application, you would use separate HTML files or a framework
        function showPage(pageId) {
            // Hide all pages
            document.getElementById('home-page').classList.add('d-none');
            document.getElementById('about-page').classList.add('d-none');
            document.getElementById('login-page').classList.add('d-none');

            // Show the selected page
            document.getElementById(pageId).classList.remove('d-none');

            // Scroll to top
            window.scrollTo(0, 0);
        }

        // Check URL hash to determine which page to show
        window.onload = function () {
            const hash = window.location.hash;
            if (hash === '#about') {
                showPage('about-page');
            } else if (hash === '#login') {
                showPage('login-page');
            } else {
                showPage('home-page');
            }
        };
    </script>
</body>

</html>