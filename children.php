<!DOCTYPE html>
<html lang="en">
    bb
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Children's Collection - LugaBazar</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f9f5f0;
            font-family: 'Poppins', sans-serif;
            color: #333;
            line-height: 1.8;
        }
        
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #d14031;
            text-decoration: none;
        }
        
        .nav-link.active {
            color: #d14031 !important;
        }
        
        .page-header {
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1604917621956-10dfa7cce2e7?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 300px;
            display: flex;
            align-items: center;
            text-align: center;
            color: white;
            margin-bottom: 40px;
        }
        
        .product-card {
            transition: transform 0.3s;
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
        }
        
        .product-image {
            height: 320px;
            overflow: hidden;
            position: relative;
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
        
        .age-group-icon {
            font-size: 50px;
            color: #d14031;
            margin-bottom: 20px;
        }
        
        footer {
            background-color: #222;
            color: #ddd;
        }
        
        .footer-column h3 {
            color: white;
            margin-bottom: 20px;
            font-size: 18px;
        }
        
        .footer-column ul li {
            margin-bottom: 10px;
        }
        
        .footer-column ul li a {
            color: #ddd;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-column ul li a:hover {
            color: #d14031;
        }
        
        .social-links a {
            color: white;
            font-size: 20px;
            transition: color 0.3s;
            margin-right: 15px;
        }
        
        .social-links a:hover {
            color: #d14031;
        }
        
        .copyright {
            border-top: 1px solid #444;
        }
        
        .add-to-cart {
            background-color: #333;
            color: white;
            flex-grow: 1;
            margin-right: 10px;
        }
        
        .add-to-cart:hover {
            background-color: #d14031;
            color: white;
        }
        
        .view-details {
            background-color: #f0f0f0;
            color: #333;
        }
        
        .view-details:hover {
            background-color: #ddd;
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header class="bg-white shadow-sm sticky-top">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <div class="container-fluid">
                    <a class="navbar-brand logo" href="index.php">
                        <img src="logo.JPG" alt="LugaBazar Logo" class="me-2">
                        LugaBazar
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
                                <a class="nav-link active dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                    Shop
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="mens.php">Men's Collection</a></li>
                                    <li><a class="dropdown-item" href="womens.php">Women's Collection</a></li>
                                    <li><a class="dropdown-item" href="children.php">Children's Collection</a></li>
                                    <li><a class="dropdown-item" href="#">Accessories</a></li>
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
                            <div class="input-group me-3">
                                <input type="text" class="form-control rounded-pill" placeholder="Search...">
                                <button class="btn btn-outline-secondary rounded-pill position-absolute end-0" type="button">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            <a href="login.php" class="btn btn-outline-secondary me-3">Login</a>
                            <a href="#" class="position-relative">
                                <i class="fas fa-shopping-cart fs-5"></i>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
                            </a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3">Children's Traditional Collection</h1>
            <p class="lead">Authentic Nepali clothing for the little ones, crafted with love and tradition</p>
        </div>
    </section>
    
    <!-- Collection Intro -->
    <section class="py-5">
        <div class="container text-center">
            <h2 class="display-5 fw-bold mb-4" style="color: #d14031;">Cherish Tradition From Childhood</h2>
            <p class="mx-auto mb-5" style="max-width: 800px; color: #555;">
                Our children's collection brings the beauty of Nepali heritage to the youngest members of your family. Each piece is carefully designed to be comfortable for active kids while maintaining authentic traditional details. From first birthday celebrations to cultural festivals, dress your children in garments that connect them to their roots.
            </p>
        </div>
    </section>
    
    <!-- Product Categories -->
    <section class="container mb-5">
        <div class="d-flex flex-wrap justify-content-center mb-4">
            <button class="category-tab active">All Items</button>
            <button class="category-tab">Boys</button>
            <button class="category-tab">Girls</button>
            <button class="category-tab">Infants</button>
            <button class="category-tab">Festive Wear</button>
            <button class="category-tab">Accessories</button>
        </div>
        
        <!-- Products Grid -->
        <div class="row g-4 mb-5">
            <!-- Product 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="card product-card h-100">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1604917621956-10dfa7cce2e7?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Kids Daura Suruwal Set">
                        <span class="product-badge">Bestseller</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Mini Daura Suruwal Set</h5>
                        <div class="d-flex align-items-center mb-3">
                            <span class="current-price">Rs. 2,499</span>
                            <span class="original-price">Rs. 3,200</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn add-to-cart">Add to Cart</button>
                            <button class="btn view-details">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="card product-card h-100">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1594824476967-48c8b964273f?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Kids Gunyu Cholo">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Children's Gunyu Cholo</h5>
                        <div class="d-flex align-items-center mb-3">
                            <span class="current-price">Rs. 2,199</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn add-to-cart">Add to Cart</button>
                            <button class="btn view-details">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="card product-card h-100">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1581573724702-2b9aed0e81a5?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Kids Patuka and Topi">
                        <span class="product-badge">New</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Patuka & Topi Set</h5>
                        <div class="d-flex align-items-center mb-3">
                            <span class="current-price">Rs. 1,499</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn add-to-cart">Add to Cart</button>
                            <button class="btn view-details">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 4 -->
            <div class="col-md-6 col-lg-4">
                <div class="card product-card h-100">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Baby Daura Suruwal">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Infant Daura Suruwal</h5>
                        <div class="d-flex align-items-center mb-3">
                            <span class="current-price">Rs. 1,799</span>
                            <span class="original-price">Rs. 2,100</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn add-to-cart">Add to Cart</button>
                            <button class="btn view-details">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 5 -->
            <div class="col-md-6 col-lg-4">
                <div class="card product-card h-100">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1566895733044-d8f960d1a0c5?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Kids Dhaka Topi">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Dhaka Topi for Kids</h5>
                        <div class="d-flex align-items-center mb-3">
                            <span class="current-price">Rs. 899</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn add-to-cart">Add to Cart</button>
                            <button class="btn view-details">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 6 -->
            <div class="col-md-6 col-lg-4">
                <div class="card product-card h-100">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1604911199146-3d9c4d23aae4?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Festive Dress Set">
                        <span class="product-badge">Limited</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Festive Dress Set</h5>
                        <div class="d-flex align-items-center mb-3">
                            <span class="current-price">Rs. 3,299</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn add-to-cart">Add to Cart</button>
                            <button class="btn view-details">View</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Age Groups Section -->
    <section class="py-5 bg-white my-5 shadow-sm">
        <div class="container">
            <h2 class="text-center mb-5" style="color: #d14031;">Perfect Fit For Every Age</h2>
            
            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <div class="age-group-icon">
                        <i class="fas fa-baby"></i>
                    </div>
                    <h3>0-2 Years</h3>
                    <p>Soft, comfortable fabrics perfect for infants and toddlers. Easy to wear and care for.</p>
                </div>
                
                <div class="col-md-4 text-center">
                    <div class="age-group-icon">
                        <i class="fas fa-child"></i>
                    </div>
                    <h3>3-6 Years</h3>
                    <p>Durable yet traditional designs for active preschoolers. Adjustable features for growth.</p>
                </div>
                
                <div class="col-md-4 text-center">
                    <div class="age-group-icon">
                        <i class="fas fa-user-friends"></i>
                    </div>
                    <h3>7-12 Years</h3>
                    <p>Authentic designs scaled for older children. Perfect for cultural events and celebrations.</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="bg-dark text-white pt-5 pb-3">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <h3>Shop</h3>
                    <ul class="list-unstyled">
                        <li><a href="mens.php">Men's Collection</a></li>
                        <li><a href="womens.php">Women's Collection</a></li>
                        <li><a href="children.php">Children's Collection</a></li>
                        <li><a href="#">Wedding Attire</a></li>
                        <li><a href="#">Accessories</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3">
                    <h3>Help</h3>
                    <ul class="list-unstyled">
                        <li><a href="#">Size Guide</a></li>
                        <li><a href="#">Care Instructions</a></li>
                        <li><a href="#">Shipping & Returns</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Contact Us</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3">
                    <h3>About</h3>
                    <ul class="list-unstyled">
                        <li><a href="about.php">Our Story</a></li>
                        <li><a href="#">Artisans</a></li>
                        <li><a href="#">Sustainability</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Press</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3">
                    <h3>Contact</h3>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-map-marker-alt me-2"></i> Ason Marg, Kathmandu</li>
                        <li><i class="fas fa-phone me-2"></i> +977 1 4223344</li>
                        <li><i class="fas fa-envelope me-2"></i> info@lugabazar.com</li>
                    </ul>
                    
                    <div class="social-links mt-3">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-pinterest-p"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="copyright pt-3 text-center">
                <p>&copy; 2023 LugaBazar. Preserving Nepali Heritage Through Fashion.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>