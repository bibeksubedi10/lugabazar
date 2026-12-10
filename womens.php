<!DOCTYPE html>
bb
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Women's Collection - LugaBazar</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #d14031;
            --secondary-color: #f9f5f0;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--secondary-color);
            color: #333;
        }
        
        .navbar-brand img {
            height: 40px;
        }
        
        .nav-link.active {
            color: var(--primary-color) !important;
            font-weight: 500;
        }
        
        .dropdown-item.active {
            background-color: var(--primary-color);
        }
        
        .page-header {
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 300px;
            display: flex;
            align-items: center;
        }
        
        .product-card {
            transition: transform 0.3s;
            margin-bottom: 20px;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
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
        
        .product-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: var(--primary-color);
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
            background-color: #333;
            color: white;
        }
        
        .btn-add-to-cart:hover {
            background-color: var(--primary-color);
            color: white;
        }
        
        .fabric-icon, .age-group-icon {
            font-size: 50px;
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        
        .category-tab {
            border: none;
            border-bottom: 3px solid transparent;
            background: none;
            padding: 10px 25px;
            font-weight: 600;
            color: #555;
        }
        
        .category-tab.active, .category-tab:hover {
            color: var(--primary-color);
            border-bottom: 3px solid var(--primary-color);
        }
        
        footer {
            background-color: #222;
            color: #ddd;
        }
        
        .social-links a {
            color: white;
            font-size: 20px;
            transition: color 0.3s;
        }
        
        .social-links a:hover {
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header class="sticky-top bg-white shadow-sm">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <a class="navbar-brand d-flex align-items-center" href="index.php">
                    <img src="logo.JPG" alt="LugaBazar Logo" class="me-2">
                    <span class="fw-bold" style="color: var(--primary-color);">LugaBazar</span>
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
                            <a class="nav-link active dropdown-toggle" href="#" id="shopDropdown" role="button" data-bs-toggle="dropdown">
                                Shop
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="mens.php">Men's Collection</a></li>
                                <li><a class="dropdown-item active" href="womens.php">Women's Collection</a></li>
                                <li><a class="dropdown-item" href="children.php">Children's Collection</a></li>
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
                        <div class="input-group me-3 d-none d-lg-flex">
                            <input type="text" class="form-control rounded-pill" placeholder="Search...">
                            <button class="btn btn-outline-secondary rounded-pill" type="button">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                        
                        <a href="login.php" class="btn btn-outline-secondary me-2">Login</a>
                        
                        <a href="#" class="position-relative">
                            <i class="fas fa-shopping-cart fs-5"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                3
                            </span>
                        </a>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    <!-- Page Header -->
    <section class="page-header text-white">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">Women's Traditional Collection</h1>
            <p class="lead">Celebrating Nepali femininity through authentic craftsmanship</p>
        </div>
    </section>
    
    <!-- Collection Intro -->
    <section class="py-5">
        <div class="container text-center">
            <h2 class="mb-4" style="color: var(--primary-color);">Timeless Elegance, Woven with Tradition</h2>
            <p class="mx-auto" style="max-width: 800px;">
                Our women's collection showcases the rich diversity of Nepali traditional wear, from the vibrant Gunyu Cholo to sophisticated sarees. Each garment is crafted by skilled artisans using traditional techniques passed down through generations, while incorporating modern touches for comfort and versatility.
            </p>
        </div>
    </section>
    
    <!-- Product Categories -->
    <section class="container py-4">
        <div class="d-flex flex-wrap justify-content-center mb-4">
            <button class="category-tab active">All Items</button>
            <button class="category-tab">Gunyu Cholo</button>
            <button class="category-tab">Sarees</button>
            <button class="category-tab">Kurta Suruwal</button>
            <button class="category-tab">Wedding Wear</button>
            <button class="category-tab">Accessories</button>
        </div>
        
        <!-- Products Grid -->
        <div class="row g-4">
            <!-- Product 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="card product-card h-100">
                    <div class="product-image position-relative">
                        <img src="https://images.unsplash.com/photo-1489987707025-afc232f7ea0f?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Traditional Gunyu Cholo">
                        <span class="badge product-badge">Bestseller</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Traditional Gunyu Cholo</h5>
                        <div class="mb-3">
                            <span class="current-price fs-5">Rs. 7,499</span>
                            <span class="original-price">Rs. 8,800</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn btn-add-to-cart flex-grow-1 me-2">Add to Cart</button>
                            <button class="btn btn-outline-secondary">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="card product-card h-100">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1543076447-215ad9ba6923?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Dhaka Saree">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Handwoven Dhaka Saree</h5>
                        <div class="mb-3">
                            <span class="current-price fs-5">Rs. 9,999</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn btn-add-to-cart flex-grow-1 me-2">Add to Cart</button>
                            <button class="btn btn-outline-secondary">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 3 -->
            <div class="col-md-6 col-lg-4">
                <div class="card product-card h-100">
                    <div class="product-image position-relative">
                        <img src="https://images.unsplash.com/photo-1525507119028-ed4c629a60a3?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Modern Kurta Suruwal">
                        <span class="badge product-badge">New</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Modern Kurta Suruwal</h5>
                        <div class="mb-3">
                            <span class="current-price fs-5">Rs. 5,799</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn btn-add-to-cart flex-grow-1 me-2">Add to Cart</button>
                            <button class="btn btn-outline-secondary">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 4 -->
            <div class="col-md-6 col-lg-4">
                <div class="card product-card h-100">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Cotton Gunyu Cholo">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Cotton Gunyu Cholo</h5>
                        <div class="mb-3">
                            <span class="current-price fs-5">Rs. 4,299</span>
                            <span class="original-price">Rs. 5,100</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn btn-add-to-cart flex-grow-1 me-2">Add to Cart</button>
                            <button class="btn btn-outline-secondary">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 5 -->
            <div class="col-md-6 col-lg-4">
                <div class="card product-card h-100">
                    <div class="product-image">
                        <img src="https://images.unsplash.com/photo-1566895733044-d8f960d1a0c5?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Pashmina Shawl">
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Pashmina Shawl</h5>
                        <div class="mb-3">
                            <span class="current-price fs-5">Rs. 8,899</span>
                        </div>
                        <div class="d-flex">
                            <button class="btn btn-add-to-cart flex-grow-1 me-2">Add to Cart</button>
                            <button class="btn btn-outline-secondary">View</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Product 6 -->
            <div class="col-md-6 col-lg-4">
                <div class="card product-card h-100">
                    <div class="product-image position-relative">
                        <img src="https://images.unsplash.com/photo-1604911199146-3d9c4d23aae4?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="card-img-top" alt="Wedding Gunyu Cholo">
                        <span class="badge product-badge">Limited</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Wedding Gunyu Cholo Set</h5>
                        <div class="mb-3">
                            <span class="current-price fs-5">Rs. 15,999</span>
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
    
    <!-- Fabric Types Section -->
    <section class="py-5 my-5 bg-white shadow-sm">
        <div class="container">
            <h2 class="text-center mb-5" style="color: var(--primary-color);">Premium Fabrics</h2>
            
            <div class="row g-4">
                <div class="col-md-6 col-lg-3 text-center">
                    <div class="fabric-icon">
                        <i class="fas fa-th-large"></i>
                    </div>
                    <h3>Dhaka Fabric</h3>
                    <p>Handwoven geometric patterns created on traditional looms, each piece requiring weeks of meticulous work by skilled artisans.</p>
                </div>
                
                <div class="col-md-6 col-lg-3 text-center">
                    <div class="fabric-icon">
                        <i class="fas fa-cloud"></i>
                    </div>
                    <h3>Pashmina</h3>
                    <p>Luxurious wool from Himalayan goats, known for its softness and warmth, traditionally used for shawls and scarves.</p>
                </div>
                
                <div class="col-md-6 col-lg-3 text-center">
                    <div class="fabric-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Organic Cotton</h3>
                    <p>Locally grown and naturally dyed cotton, perfect for everyday wear with its breathability and comfort.</p>
                </div>
                
                <div class="col-md-6 col-lg-3 text-center">
                    <div class="fabric-icon">
                        <i class="fas fa-spa"></i>
                    </div>
                    <h3>Silk Blend</h3>
                    <p>Premium silk blended with other natural fibers for special occasion wear, offering elegance and durability.</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <h3 class="text-white mb-4">Shop</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="mens.php" class="text-decoration-none text-light">Men's Collection</a></li>
                        <li class="mb-2"><a href="womens.php" class="text-decoration-none text-light">Women's Collection</a></li>
                        <li class="mb-2"><a href="children.php" class="text-decoration-none text-light">Children's Collection</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">Wedding Attire</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">Accessories</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3 class="text-white mb-4">Help</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">Size Guide</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">Care Instructions</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">Shipping & Returns</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">FAQ</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">Contact Us</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3 class="text-white mb-4">About</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="about.php" class="text-decoration-none text-light">Our Story</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">Artisans</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">Sustainability</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">Blog</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-light">Press</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3 class="text-white mb-4">Contact</h3>
                    <ul class="list-unstyled">
                        <li class="mb-3"><i class="fas fa-map-marker-alt me-2"></i> Ason Marg, Kathmandu</li>
                        <li class="mb-3"><i class="fas fa-phone me-2"></i> +977 1 4223344</li>
                        <li class="mb-3"><i class="fas fa-envelope me-2"></i> info@lugabazar.com</li>
                    </ul>
                    
                    <div class="social-links d-flex gap-3">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-pinterest-p"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="text-center pt-4 mt-4 border-top border-secondary">
                <p class="mb-0">&copy; 2023 LugaBazar. Preserving Nepali Heritage Through Fashion.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>