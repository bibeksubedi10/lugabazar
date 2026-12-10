<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Arrivals - LugaBazar</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Custom Styles */
        :root {
            --primary-color: #d14031;
            --secondary-color: #333;
            --light-color: #f9f5f0;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-color);
            color: var(--secondary-color);
        }
        
        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: var(--primary-color);
        }
        
        .nav-link.active {
            color: var(--primary-color) !important;
        }
        
        .nav-link:hover {
            color: var(--primary-color) !important;
        }
        
        .page-header {
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1469334031218-e382a71b716b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 300px;
            color: white;
        }
        
        .new-arrivals-banner {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
        }
        
        .collection-tab {
            border: none;
            border-bottom: 3px solid transparent;
            font-weight: 600;
            color: #555;
            transition: all 0.3s;
        }
        
        .collection-tab.active, .collection-tab:hover {
            color: var(--primary-color);
            border-bottom: 3px solid var(--primary-color);
            background: none;
        }
        
        .product-card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
        }
        
        .new-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background-color: var(--primary-color);
            color: white;
            border-radius: 20px;
            font-weight: bold;
            z-index: 2;
        }
        
        .product-image {
            height: 320px;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .product-card:hover .product-image img {
            transform: scale(1.05);
        }
        
        .current-price {
            color: var(--primary-color);
            font-weight: bold;
        }
        
        .original-price {
            text-decoration: line-through;
            color: #999;
        }
        
        .btn-add-to-cart {
            background-color: var(--secondary-color);
            color: white;
        }
        
        .btn-add-to-cart:hover {
            background-color: var(--primary-color);
            color: white;
        }
        
        .seasonal-collection {
            background-color: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .seasonal-image img {
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .newsletter {
            background-color: var(--secondary-color);
            color: white;
        }
        
        .newsletter .btn {
            background-color: var(--primary-color);
        }
        
        .newsletter .btn:hover {
            background-color: #b33629;
        }
        
        footer {
            background-color: #222;
            color: #ddd;
        }
        
        .footer-link:hover {
            color: var(--primary-color) !important;
        }
        
        .social-icon:hover {
            color: var(--primary-color) !important;
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header class="sticky-top">
        <nav class="navbar navbar-expand-lg navbar-light bg-white">
            <div class="container">
                <a class="navbar-brand logo" href="index.html">
                    <img src="logo.JPG" alt="LugaBazar Logo" class="me-2">
                    LugaBazar
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="index.html">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="about.html">About Us</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="shopDropdown" role="button" data-bs-toggle="dropdown">
                                Shop
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="mens.html">Men's Collection</a></li>
                                <li><a class="dropdown-item" href="womens.html">Women's Collection</a></li>
                                <li><a class="dropdown-item" href="children.html">Children's Collection</a></li>
                                <li><a class="dropdown-item" href="#">Accessories</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="new-arrivals.html">New Arrivals</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Sale</a>
                        </li>
                    </ul>
                    
                    <div class="d-flex align-items-center">
                        <div class="input-group me-3 d-none d-lg-flex" style="width: 200px;">
                            <input type="text" class="form-control rounded-pill" placeholder="Search...">
                            <button class="btn btn-outline-secondary rounded-pill" type="button">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                        
                        <a href="login.html" class="btn btn-outline-secondary me-3">Login</a>
                        
                        <a href="#" class="position-relative">
                            <i class="fas fa-shopping-cart fs-5"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                3
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Page Header -->
    <section class="page-header d-flex align-items-center mb-5">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3">New Arrivals</h1>
            <p class="lead">Discover our latest traditional Nepali clothing collections</p>
        </div>
    </section>
    
    <!-- New Arrivals Banner -->
    <div class="new-arrivals-banner py-3 text-center mb-5">
        Fresh designs added this week! Limited stock available.
    </div>
    
    <!-- Collection Tabs -->
    <section class="container mb-5">
        <div class="d-flex flex-wrap justify-content-center mb-4">
            <button class="collection-tab btn active mx-2 mb-2">All New Arrivals</button>
            <button class="collection-tab btn mx-2 mb-2">Men's</button>
            <button class="collection-tab btn mx-2 mb-2">Women's</button>
            <button class="collection-tab btn mx-2 mb-2">Children's</button>
            <button class="collection-tab btn mx-2 mb-2">Accessories</button>
        </div>
        
        <!-- Products Grid -->
        <div class="row g-4">
            <!-- Product 1 -->
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="product-card card h-100">
                    <span class="new-badge px-3 py-1">New</span>
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1591047139829-d91aecb6caea?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Modern Daura Suruwal">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Modern Daura Suruwal</h5>
                        <div class="mb-3">
                            <span class="current-price fs-5">Rs. 6,999</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn btn-add-to-cart flex-grow-1 me-2">Add to Cart</button>
                            <button class="btn btn-outline-secondary">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 2 -->
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="product-card card h-100">
                    <span class="new-badge px-3 py-1">New</span>
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1525507119028-ed4c629a60a3?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Contemporary Gunyu Cholo">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Contemporary Gunyu Cholo</h5>
                        <div class="mb-3">
                            <span class="current-price fs-5">Rs. 8,499</span>
                            <span class="original-price text-muted ms-2"><del>Rs. 9,500</del></span>
                        </div>
                        <div class="d-flex">
                            <button class="btn btn-add-to-cart flex-grow-1 me-2">Add to Cart</button>
                            <button class="btn btn-outline-secondary">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 3 -->
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="product-card card h-100">
                    <span class="new-badge px-3 py-1">New</span>
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1604911199146-3d9c4d23aae4?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Kids Festive Set">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Kids Festive Set</h5>
                        <div class="mb-3">
                            <span class="current-price fs-5">Rs. 3,299</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn btn-add-to-cart flex-grow-1 me-2">Add to Cart</button>
                            <button class="btn btn-outline-secondary">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 4 -->
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="product-card card h-100">
                    <span class="new-badge px-3 py-1">New</span>
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1566895733044-d8f960d1a0c5?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Embroidered Dhaka Topi">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Embroidered Dhaka Topi</h5>
                        <div class="mb-3">
                            <span class="current-price fs-5">Rs. 1,599</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn btn-add-to-cart flex-grow-1 me-2">Add to Cart</button>
                            <button class="btn btn-outline-secondary">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 5 -->
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="product-card card h-100">
                    <span class="new-badge px-3 py-1">New</span>
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1543076447-215ad9ba6923?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Silk Dhaka Saree">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Silk Dhaka Saree</h5>
                        <div class="mb-3">
                            <span class="current-price fs-5">Rs. 11,999</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn btn-add-to-cart flex-grow-1 me-2">Add to Cart</button>
                            <button class="btn btn-outline-secondary">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 6 -->
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="product-card card h-100">
                    <span class="new-badge px-3 py-1">New</span>
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1585011650347-c59dbef5a823?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Traditional Jewelry Set">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Traditional Jewelry Set</h5>
                        <div class="mb-3">
                            <span class="current-price fs-5">Rs. 7,899</span>
                            <span class="original-price text-muted ms-2"><del>Rs. 9,200</del></span>
                        </div>
                        <div class="d-flex">
                            <button class="btn btn-add-to-cart flex-grow-1 me-2">Add to Cart</button>
                            <button class="btn btn-outline-secondary">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 7 -->
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="product-card card h-100">
                    <span class="new-badge px-3 py-1">New</span>
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1596464716127-f2a82984de30?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Linen Kurta Suruwal">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Linen Kurta Suruwal</h5>
                        <div class="mb-3">
                            <span class="current-price fs-5">Rs. 5,499</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn btn-add-to-cart flex-grow-1 me-2">Add to Cart</button>
                            <button class="btn btn-outline-secondary">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 8 -->
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="product-card card h-100">
                    <span class="new-badge px-3 py-1">New</span>
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1600189261867-30c5a9b4b833?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Kids Mini Topi Set">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Kids Mini Topi Set</h5>
                        <div class="mb-3">
                            <span class="current-price fs-5">Rs. 1,299</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn btn-add-to-cart flex-grow-1 me-2">Add to Cart</button>
                            <button class="btn btn-outline-secondary">View</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Seasonal Collection -->
    <section class="seasonal-collection py-5 my-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="fw-bold mb-4">Festival Season Collection</h2>
                    <p class="mb-3">Celebrate Dashain and Tihar with our special festival collection, featuring vibrant colors and intricate designs perfect for the season's celebrations.</p>
                    <p class="mb-4">Each piece in this limited edition collection incorporates traditional motifs and symbols of good fortune, crafted by our most skilled artisans.</p>
                    <a href="#" class="btn btn-danger px-4 py-2 rounded-pill">View Festival Collection</a>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1600189261867-30c5a9b4b833?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" alt="Festival Collection" class="img-fluid">
                </div>
            </div>
        </div>
    </section>
    
    <!-- Newsletter -->
    <section class="newsletter py-5">
        <div class="container text-center">
            <h2 class="fw-bold mb-3">Stay Updated</h2>
            <p class="mb-4 mx-auto" style="max-width: 600px;">Be the first to know about our newest arrivals and exclusive offers</p>
            <form class="row g-2 justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="input-group">
                        <input type="email" class="form-control rounded-start-pill" placeholder="Your email address">
                        <button class="btn btn-danger rounded-end-pill px-4" type="submit">Subscribe</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="pt-5 pb-3">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-md-6 col-lg-3">
                    <h3 class="text-white mb-3">Shop</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="mens.html" class="text-decoration-none text-secondary footer-link">Men's Collection</a></li>
                        <li class="mb-2"><a href="womens.html" class="text-decoration-none text-secondary footer-link">Women's Collection</a></li>
                        <li class="mb-2"><a href="children.html" class="text-decoration-none text-secondary footer-link">Children's Collection</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary footer-link">Wedding Attire</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary footer-link">Accessories</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3 class="text-white mb-3">Help</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary footer-link">Size Guide</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary footer-link">Care Instructions</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary footer-link">Shipping & Returns</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary footer-link">FAQ</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary footer-link">Contact Us</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3 class="text-white mb-3">About</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="about.html" class="text-decoration-none text-secondary footer-link">Our Story</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary footer-link">Artisans</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary footer-link">Sustainability</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary footer-link">Blog</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary footer-link">Press</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3 class="text-white mb-3">Contact</h3>
                    <ul class="list-unstyled text-secondary">
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> Ason Marg, Kathmandu</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i> +977 1 4223344</li>
                        <li class="mb-3"><i class="fas fa-envelope me-2"></i> info@lugabazar.com</li>
                    </ul>
                    
                    <div class="social-links d-flex gap-3">
                        <a href="#" class="text-white social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white social-icon"><i class="fab fa-pinterest-p"></i></a>
                        <a href="#" class="text-white social-icon"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="text-center pt-3 border-top border-secondary">
                <p class="text-secondary mb-0">&copy; 2023 LugaBazar. Preserving Nepali Heritage Through Fashion.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>