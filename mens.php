<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Men's Collection - LugaBazar</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9f5f0;
            color: #333;
        }
        
        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #d14031;
            text-decoration: none;
        }
        
        .logo img {
            height: 40px;
            margin-right: 10px;
        }
        
        .nav-link:hover, .nav-link.active {
            color: #d14031 !important;
        }
        
        .search-bar {
            position: relative;
            margin-right: 20px;
        }
        
        .search-bar input {
            padding: 8px 15px;
            border-radius: 20px;
            width: 200px;
        }
        
        .search-bar button {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #666;
        }
        
        .cart-icon {
            font-size: 20px;
            color: #333;
            position: relative;
        }
        
        .cart-count {
            position: absolute;
            top: -10px;
            right: -10px;
            background-color: #d14031;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 12px;
        }
        
        .page-header {
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1551232864-3f0890e580d9?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 300px;
            display: flex;
            align-items: center;
            text-align: center;
            color: white;
            margin-bottom: 40px;
        }
        
        .section-title {
            color: #d14031;
            margin-bottom: 40px;
            text-align: center;
        }
        
        .style-image, .product-image {
            height: 300px;
            overflow: hidden;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .style-image img, .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .product-card:hover img {
            transform: scale(1.05);
        }
        
        .product-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: #d14031;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .current-price {
            font-weight: bold;
            color: #d14031;
            font-size: 20px;
            margin-right: 10px;
        }
        
        .original-price {
            text-decoration: line-through;
            color: #999;
            font-size: 16px;
        }
        
        .btn-add-to-cart {
            background-color: #333;
            color: white;
            flex-grow: 1;
            margin-right: 10px;
        }
        
        .btn-add-to-cart:hover {
            background-color: #d14031;
            color: white;
        }
        
        .traditional-styles {
            background-color: white;
            padding: 60px 0;
            margin: 60px 0;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        footer {
            background-color: #222;
            color: #ddd;
            padding: 50px 0 20px;
        }
        
        .social-links a {
            color: white;
            font-size: 20px;
            transition: color 0.3s;
        }
        
        .social-links a:hover {
            color: #d14031;
        }
        
        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #444;
            font-size: 14px;
        }
        
        .nav-item.dropdown:hover .dropdown-menu {
            display: block;
        }
        
        .category-tab {
            padding: 10px 25px;
            margin: 0 10px 10px;
            background: none;
            border: none;
            border-bottom: 3px solid transparent;
            font-size: 16px;
            font-weight: 600;
            color: #555;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .category-tab.active, .category-tab:hover {
            color: #d14031;
            border-bottom: 3px solid #d14031;
        }
        
        .product-card {
            transition: transform 0.3s;
            margin-bottom: 30px;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
            <div class="container">
                <a class="navbar-brand logo" href="index.html">
                    <img src="logo.JPG" alt="LugaBazar Logo">
                    LugaBazar
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="index.html">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="about.html">About Us</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link active dropdown-toggle" href="#" id="navbarDropdown">Shop</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="mens.html">Men's Collection</a></li>
                                <li><a class="dropdown-item" href="womens.html">Women's Collection</a></li>
                                <li><a class="dropdown-item" href="children.html">Children's Collection</a></li>
                                <li><a class="dropdown-item" href="#">Accessories</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">New Arrivals</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Sale</a>
                        </li>
                    </ul>
                    
                    <div class="d-flex align-items-center">
                        <div class="search-bar me-3">
                            <input class="form-control" type="text" placeholder="Search...">
                            <button><i class="fas fa-search"></i></button>
                        </div>
                        <a href="login.html" class="btn btn-outline-secondary me-3">Login</a>
                        <a href="#" class="cart-icon position-relative">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count position-absolute top-0 start-100 translate-middle">3</span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container text-center">
            <h1 class="display-4">Men's Traditional Collection</h1>
            <p class="lead">Authentic Nepali attire that honors heritage with modern comfort</p>
        </div>
    </section>
    
    <!-- Collection Intro -->
    <section class="py-5">
        <div class="container text-center">
            <h2 class="mb-4">Elegance Rooted in Tradition</h2>
            <p class="mx-auto" style="max-width: 800px;">
                Our men's collection features meticulously crafted traditional garments that blend authentic Nepali designs with contemporary comfort. From the iconic Daura Suruwal to formal Dhaka topis, each piece is made by skilled artisans using time-honored techniques with premium fabrics.
            </p>
        </div>
    </section>
    
    <!-- Product Categories -->
    <section class="container py-4">
        <div class="d-flex flex-wrap justify-content-center mb-4">
            <button class="category-tab active">All Items</button>
            <button class="category-tab">Daura Suruwal</button>
            <button class="category-tab">Dhaka Topi</button>
            <button class="category-tab">Formal Wear</button>
            <button class="category-tab">Festive Collection</button>
            <button class="category-tab">Accessories</button>
        </div>
        
        <!-- Products Grid -->
        <div class="row">
            <!-- Product 1 -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card product-card h-100">
                    <div class="product-image position-relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1551232864-3f0890e580d9?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Premium Daura Suruwal">
                        <span class="product-badge">Bestseller</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Premium Daura Suruwal</h5>
                        <div class="d-flex align-items-center mb-3">
                            <span class="current-price">Rs. 6,499</span>
                            <span class="original-price">Rs. 7,800</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn btn-add-to-cart flex-grow-1 me-2">Add to Cart</button>
                            <button class="btn btn-outline-secondary">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 2 -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card product-card h-100">
                    <div class="product-image position-relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1529374255404-311a2a4f1fd9?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Dhaka Topi">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Authentic Dhaka Topi</h5>
                        <div class="d-flex align-items-center mb-3">
                            <span class="current-price">Rs. 1,299</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn btn-add-to-cart flex-grow-1 me-2">Add to Cart</button>
                            <button class="btn btn-outline-secondary">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 3 -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card product-card h-100">
                    <div class="product-image position-relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1591047139829-d91aecb6caea?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Formal Suruwal Set">
                        <span class="product-badge">New</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Formal Suruwal Set</h5>
                        <div class="d-flex align-items-center mb-3">
                            <span class="current-price">Rs. 7,999</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn btn-add-to-cart flex-grow-1 me-2">Add to Cart</button>
                            <button class="btn btn-outline-secondary">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 4 -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card product-card h-100">
                    <div class="product-image position-relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1527719327859-c6ce80353573?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Cotton Daura">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Cotton Daura (Summer)</h5>
                        <div class="d-flex align-items-center mb-3">
                            <span class="current-price">Rs. 4,799</span>
                            <span class="original-price">Rs. 5,500</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn btn-add-to-cart flex-grow-1 me-2">Add to Cart</button>
                            <button class="btn btn-outline-secondary">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 5 -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card product-card h-100">
                    <div class="product-image position-relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Patuka Belt">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Handwoven Patuka Belt</h5>
                        <div class="d-flex align-items-center mb-3">
                            <span class="current-price">Rs. 1,899</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn btn-add-to-cart flex-grow-1 me-2">Add to Cart</button>
                            <button class="btn btn-outline-secondary">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 6 -->
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card product-card h-100">
                    <div class="product-image position-relative overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1543076447-215ad9ba6923?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Wedding Set">
                        <span class="product-badge">Limited</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Wedding Daura Suruwal Set</h5>
                        <div class="d-flex align-items-center mb-3">
                            <span class="current-price">Rs. 12,999</span>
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
    
    <!-- Traditional Styles Section -->
    <section class="traditional-styles">
        <div class="container">
            <h2 class="section-title">Traditional Styles</h2>
            
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div class="style-image">
                            <img src="https://images.unsplash.com/photo-1551232864-3f0890e580d9?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" alt="Classic Daura Suruwal">
                        </div>
                        <h3>Classic Daura Suruwal</h3>
                        <p>The national dress of Nepal, featuring eight strings representing the eight mother goddesses and a closed neck symbolizing the snake around Lord Shiva's neck.</p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div class="style-image">
                            <img src="https://images.unsplash.com/photo-1529374255404-311a2a4f1fd9?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" alt="Dhaka Topi">
                        </div>
                        <h3>Dhaka Topi</h3>
                        <p>The iconic Nepali cap made from Dhaka fabric, traditionally worn by Nepali men during festivals and formal occasions as a symbol of national pride.</p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="text-center">
                        <div class="style-image">
                            <img src="https://images.unsplash.com/photo-1591047139829-d91aecb6caea?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" alt="Formal Suruwal">
                        </div>
                        <h3>Formal Suruwal</h3>
                        <p>A sophisticated version of traditional attire with finer fabrics and detailed stitching, perfect for weddings and official ceremonies.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-sm-6 mb-4">
                    <h3>Shop</h3>
                    <ul class="list-unstyled">
                        <li><a href="mens.html" class="text-decoration-none text-light">Men's Collection</a></li>
                        <li><a href="womens.html" class="text-decoration-none text-light">Women's Collection</a></li>
                        <li><a href="children.html" class="text-decoration-none text-light">Children's Collection</a></li>
                        <li><a href="#" class="text-decoration-none text-light">Wedding Attire</a></li>
                        <li><a href="#" class="text-decoration-none text-light">Accessories</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3 col-sm-6 mb-4">
                    <h3>Help</h3>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-decoration-none text-light">Size Guide</a></li>
                        <li><a href="#" class="text-decoration-none text-light">Care Instructions</a></li>
                        <li><a href="#" class="text-decoration-none text-light">Shipping & Returns</a></li>
                        <li><a href="#" class="text-decoration-none text-light">FAQ</a></li>
                        <li><a href="#" class="text-decoration-none text-light">Contact Us</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3 col-sm-6 mb-4">
                    <h3>About</h3>
                    <ul class="list-unstyled">
                        <li><a href="about.html" class="text-decoration-none text-light">Our Story</a></li>
                        <li><a href="#" class="text-decoration-none text-light">Artisans</a></li>
                        <li><a href="#" class="text-decoration-none text-light">Sustainability</a></li>
                        <li><a href="#" class="text-decoration-none text-light">Blog</a></li>
                        <li><a href="#" class="text-decoration-none text-light">Press</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3 col-sm-6 mb-4">
                    <h3>Contact</h3>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-map-marker-alt me-2"></i> Ason Marg, Kathmandu</li>
                        <li><i class="fas fa-phone me-2"></i> +977 1 4223344</li>
                        <li><i class="fas fa-envelope me-2"></i> info@lugabazar.com</li>
                    </ul>
                    
                    <div class="social-links mt-3">
                        <a href="#" class="me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-pinterest-p"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="copyright">
                <p class="text-center">&copy; 2023 LugaBazar. Preserving Nepali Heritage Through Fashion.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>