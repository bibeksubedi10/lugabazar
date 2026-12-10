<!DOCTYPE html>
<html lang="en">
    bb
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LugaBazar - Premium Nepali Traditional Clothing</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Custom styles that override or complement Bootstrap */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9f5f0;
            line-height: 1.8;
        }
        
        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .logo {
            color: #d14031;
            font-weight: bold;
        }
        
        .logo img {
            height: 40px;
        }
        
        .nav-link:hover {
            color: #d14031 !important;
        }
        
        .dropdown-item:hover {
            color: #d14031 !important;
            background-color: #f8f9fa;
        }
        
        .cart-count {
            position: absolute;
            top: -5px;
            right: -5px;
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
        
        .about-hero {
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                             url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSYbsotLzD7JGj768ziwb7Zy86AS9QBG03ozw&s');
            background-size: cover;
            background-position: center;
            height: 400px;
        }
        
        .btn-custom {
            background-color: #d14031;
            color: white;
            border-radius: 30px;
            padding: 12px 30px;
            font-weight: bold;
        }
        
        .btn-custom:hover {
            background-color: #b33629;
            color: white;
        }
        
        .section-title {
            color: #d14031;
            position: relative;
            padding-bottom: 15px;
        }
        
        .section-title:after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background-color: #d14031;
            margin: 15px auto 0;
        }
        
        .value-card {
            transition: transform 0.3s;
            text-align: center;
            padding: 30px;
            border-radius: 10px;
        }
        
        .value-card:hover {
            transform: translateY(-10px);
        }
        
        .value-icon {
            font-size: 50px;
            color: #d14031;
            margin-bottom: 20px;
        }
        
        .team-member {
            transition: transform 0.3s;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .team-member:hover {
            transform: translateY(-10px);
        }
        
        .team-member img {
            height: 300px;
            object-fit: cover;
            border-bottom: 4px solid #d14031;
        }
        
        .member-info p {
            color: #d14031;
            font-weight: 500;
        }
        
        .heritage-section {
            background-color: #d14031;
            color: white;
        }
        
        .heritage-image img {
            border: 5px solid white;
            border-radius: 10px;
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
            color: #d14031;
        }
        
        .copyright {
            border-top: 1px solid #444;
        }
        
        @media (max-width: 768px) {
            .about-hero {
                height: 300px;
            }
            
            .about-hero h1 {
                font-size: 2rem;
            }
            
            .about-hero p {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top py-3">
            <div class="container">
                <a class="navbar-brand logo d-flex align-items-center" href="index.php">
                    <img src="logo.JPG" alt="LugaBazar Logo" class="me-2">
                    <span class="fw-bold">LugaBazar</span>
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="about.php">About Us</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="shopDropdown" role="button" data-bs-toggle="dropdown">
                                Shop
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Men's Daura Suruwal</a></li>
                                <li><a class="dropdown-item" href="#">Women's Gunyu Cholo</a></li>
                                <li><a class="dropdown-item" href="#">Children's Traditional</a></li>
                                <li><a class="dropdown-item" href="#">Dhaka Topi & Shawls</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">New Arrivals</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Handicrafts</a>
                        </li>
                    </ul>
                    
                    <div class="d-flex align-items-center">
                        <form class="d-flex me-3">
                            <div class="input-group">
                                <input class="form-control rounded-pill" type="search" placeholder="Search...">
                                <button class="btn btn-outline-secondary rounded-pill" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                        
                        <a href="login.php" class="btn btn-outline-dark me-3">Login</a>
                        
                        <a href="#" class="position-relative">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count">3</span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- About Hero Section -->
    <section class="about-hero d-flex align-items-center justify-content-center text-white">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-4">Our Nepali Heritage</h1>
            <p class="lead mb-4">Preserving tradition through authentic Nepali clothing since 2005</p>
            <a href="#" class="btn btn-custom">Explore Our Collection</a>
        </div>
    </section>
    
    <!-- About Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center section-title mb-5">Our Story</h2>
            
            <div class="row align-items-center mb-5">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="mb-4">From Kathmandu to the World</h2>
                    <p class="mb-3">Founded in 2005 in the heart of Kathmandu, LugaBazar began as a small family-run shop dedicated to preserving and promoting Nepal's rich textile heritage. What started as a humble storefront in Ason market has grown into Nepal's premier destination for authentic, high-quality traditional clothing.</p>
                    <p class="mb-3">Our founder, Rajesh Thapa, envisioned a place where both Nepalis and international visitors could find genuine, well-crafted traditional attire. With his background in textile engineering and deep appreciation for Nepali culture, Rajesh set out to create clothing that honors tradition while meeting modern standards of comfort and durability.</p>
                    <p>Today, LugaBazar works directly with over 50 local artisans and weaving cooperatives across Nepal, helping to preserve ancient techniques while providing fair wages and sustainable livelihoods.</p>
                </div>
                <div class="col-lg-6">
                    <img src="https://bucketlistbombshells.com/wp-content/uploads/2018/06/ShayCass-Outfit-3.jpg" class="img-fluid rounded shadow" alt="Nepali traditional clothing">
                </div>
            </div>
            
            <div class="row align-items-center flex-lg-row-reverse">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="mb-4">Authentic Craftsmanship</h2>
                    <p class="mb-3">At LugaBazar, every garment tells a story of Nepali heritage. Our signature Daura Suruwal and Gunyu Cholo are handcrafted using traditional methods passed down through generations.</p>
                    <p class="mb-3">We specialize in authentic Dhaka fabric, woven on traditional wooden looms by master weavers in Palpa and Terhathum. Each intricate pattern requires weeks of meticulous work, resulting in textiles that are both beautiful and meaningful.</p>
                    <p>From the symbolic eight strings of the Daura to the precise pleating of the Gunyu, our clothing maintains the authentic details that make Nepali traditional wear unique while incorporating subtle modern improvements for better fit and comfort.</p>
                </div>
                <div class="col-lg-6">
                    <img src="logo.JPG" class="img-fluid rounded shadow" alt="LugaBazar logo">
                </div>
            </div>
        </div>
    </section>
    
    <!-- Our Values Section -->
    <section class="py-5 bg-white shadow-sm">
        <div class="container">
            <h2 class="text-center section-title mb-5">Our Values</h2>
            
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="value-card h-100">
                        <div class="value-icon">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <h3 class="h4">Cultural Preservation</h3>
                        <p>We are committed to preserving Nepal's textile heritage by supporting traditional artisans and maintaining authentic designs and techniques.</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="value-card h-100">
                        <div class="value-icon">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <h3 class="h4">Sustainable Practices</h3>
                        <p>From natural dyes to ethical sourcing, we prioritize environmentally responsible production methods at every stage.</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="value-card h-100">
                        <div class="value-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="h4">Fair Trade</h3>
                        <p>We maintain direct relationships with our artisans, ensuring fair wages and safe working conditions throughout our supply chain.</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="value-card h-100">
                        <div class="value-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <h3 class="h4">Quality Assurance</h3>
                        <p>Every LugaBazar garment undergoes rigorous quality checks to ensure it meets our high standards for craftsmanship and durability.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Our Team Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center section-title mb-5">Meet Our Team</h2>
            
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="team-member h-100">
                        <img src="https://randomuser.me/api/portraits/men/65.jpg" class="img-fluid w-100" alt="Bibek Subedi">
                        <div class="p-3 text-center">
                            <h3 class="h5">Bibek Subedi</h3>
                            <p>Founder & CEO</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="team-member h-100">
                        <img src="https://randomuser.me/api/portraits/women/45.jpg" class="img-fluid w-100" alt="Anjali Gurung">
                        <div class="p-3 text-center">
                            <h3 class="h5">Anjali Gurung</h3>
                            <p>Head Designer</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="team-member h-100">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" class="img-fluid w-100" alt="Bikram Rai">
                        <div class="p-3 text-center">
                            <h3 class="h5">Bikram Rai</h3>
                            <p>Production Manager</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="team-member h-100">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" class="img-fluid w-100" alt="Priya Shrestha">
                        <div class="p-3 text-center">
                            <h3 class="h5">Priya Shrestha</h3>
                            <p>Customer Relations</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Nepali Heritage Section -->
    <section class="py-5 heritage-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h2 class="mb-4">The Art of Nepali Clothing</h2>
                    <p class="mb-3">Nepali traditional clothing is more than just fabric - it's a living expression of our culture, history, and identity. Each element, from the patterns in Dhaka fabric to the structure of the Daura Suruwal, carries deep symbolic meaning.</p>
                    <p class="mb-3">The Daura Suruwal, recognized as Nepal's national dress for men, features eight strings that represent the eight mother goddesses (Astamatrikas) in Nepali tradition. The closed neck symbolizes the snake around Lord Shiva's neck, while the five pleats in the Suruwal represent the five elements.</p>
                    <p class="mb-4">Women's Gunyu Cholo, with its vibrant colors and intricate designs, reflects the diversity of Nepal's ethnic groups. The red color traditionally worn by married women symbolizes fertility and prosperity.</p>
                    <a href="#" class="btn btn-light">Learn About Our Traditions</a>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1600189261867-30c5a9b4b833?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" class="img-fluid heritage-image" alt="Traditional Nepali clothing details">
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <h3 class="h5 text-white mb-4">Shop</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Men's Collection</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Women's Collection</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Children's Wear</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Wedding Attire</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Accessories</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3 class="h5 text-white mb-4">Help</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Size Guide</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Care Instructions</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Shipping & Returns</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">FAQ</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Contact Us</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3 class="h5 text-white mb-4">About</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Our Story</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Artisans</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Sustainability</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Blog</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-secondary">Press</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3 class="h5 text-white mb-4">Contact</h3>
                    <ul class="list-unstyled text-secondary mb-4">
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> Ason Marg, Kathmandu</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i> +977 1 4223344</li>
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i> info@lugabazar.com</li>
                    </ul>
                    
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-pinterest-p"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="text-center text-secondary pt-4 mt-4 copyright">
                <p class="mb-0">&copy; 2023 LugaBazar. Preserving Nepali Heritage Through Fashion.</p>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>