<!DOCTYPE html>
<html lang="en">
    gg
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - LUGA BAZAR</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Custom styles that override or enhance Bootstrap */
        body {
            background-color: #f8f9fa;
            color: #333;
        }
        
        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .logo img {
            height: 40px;
            margin-right: 10px;
        }
        
        .cart-count {
            position: absolute;
            top: -5px;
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
        
        .cart-hero {
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 200px;
            display: flex;
            align-items: center;
            text-align: center;
            color: white;
            margin-bottom: 50px;
        }
        
        .product-img {
            width: 80px;
            height: 80px;
            border-radius: 5px;
            overflow: hidden;
            margin-right: 15px;
        }
        
        .product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-price {
            color: #ff6b6b;
            font-weight: bold;
        }
        
        .quantity-btn {
            width: 30px;
            height: 30px;
            background-color: #f1f1f1;
            border: none;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .quantity-input {
            width: 50px;
            height: 30px;
            text-align: center;
            border: 1px solid #ddd;
            margin: 0 5px;
        }
        
        .remove-btn {
            color: #ff6b6b;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        
        .summary-card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .summary-title {
            font-size: 20px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .summary-total {
            font-weight: bold;
            font-size: 18px;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }
        
        .checkout-btn {
            background-color: #ff6b6b;
            color: white;
            border: none;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        
        .checkout-btn:hover {
            background-color: #ff5252;
            color: white;
        }
        
        .continue-shopping {
            color: #333;
            font-weight: 500;
        }
        
        .continue-shopping:hover {
            color: #ff6b6b;
        }
        
        footer {
            background-color: #222;
            color: #ddd;
            padding: 50px 0 20px;
        }
        
        .footer-column h3 {
            color: white;
            margin-bottom: 20px;
            font-size: 18px;
        }
        
        .footer-column ul {
            list-style: none;
            padding-left: 0;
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
            color: #ff6b6b;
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
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #444;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
            <div class="container">
                <a class="navbar-brand logo" href="index.php">
                    <img src="logo.JPG" alt="LUGA BAZAR Logo">
                    LUGA BAZAR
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
                            <a class="nav-link" href="about.php">About Us</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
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
                        <div class="input-group me-3 search-bar">
                            <input type="text" class="form-control rounded-pill" placeholder="Search...">
                            <button class="btn btn-outline-secondary rounded-pill" type="button">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                        <a href="login.php" class="btn btn-outline-secondary me-3">Login</a>
                        <a href="cart.php" class="cart-icon position-relative">
                            <i class="fas fa-shopping-cart fa-lg"></i>
                            <span class="cart-count position-absolute">3</span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Cart Hero Section -->
    <section class="cart-hero">
        <div class="container text-center">
            <h1 class="display-4 mb-3">Your Shopping Cart</h1>
            <p class="lead">Review your items and proceed to checkout</p>
        </div>
    </section>

    <!-- Cart Section -->
    <section class="container mb-5">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="product-img">
                                                    <img src="https://images.unsplash.com/photo-1529374255404-311a2a4f1fd9?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" alt="Denim Jacket">
                                                </div>
                                                <div>
                                                    <div class="fw-medium">Classic Denim Jacket</div>
                                                    <div class="text-muted small">Size: M</div>
                                                    <div class="text-muted small">Color: Blue</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="product-price align-middle">$59.99</td>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <button class="quantity-btn">-</button>
                                                <input type="number" value="1" min="1" class="quantity-input">
                                                <button class="quantity-btn">+</button>
                                            </div>
                                        </td>
                                        <td class="product-price align-middle">$59.99</td>
                                        <td class="align-middle"><button class="remove-btn">Remove</button></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="product-img">
                                                    <img src="https://images.unsplash.com/photo-1527719327859-c6ce80353573?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" alt="Cotton T-Shirt">
                                                </div>
                                                <div>
                                                    <div class="fw-medium">Premium Cotton T-Shirt</div>
                                                    <div class="text-muted small">Size: L</div>
                                                    <div class="text-muted small">Color: White</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="product-price align-middle">$29.99</td>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <button class="quantity-btn">-</button>
                                                <input type="number" value="2" min="1" class="quantity-input">
                                                <button class="quantity-btn">+</button>
                                            </div>
                                        </td>
                                        <td class="product-price align-middle">$59.98</td>
                                        <td class="align-middle"><button class="remove-btn">Remove</button></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <a href="index.php" class="continue-shopping mt-3 d-inline-block">
                    <i class="fas fa-arrow-left me-2"></i> Continue Shopping
                </a>
            </div>
            
            <div class="col-lg-4">
                <div class="summary-card">
                    <h3 class="summary-title">Order Summary</h3>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>$119.97</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <span>$5.99</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax</span>
                        <span>$9.60</span>
                    </div>
                    <div class="d-flex justify-content-between summary-total">
                        <span>Total</span>
                        <span>$135.56</span>
                    </div>
                    <button class="checkout-btn btn w-100 py-3 mt-3">Proceed to Checkout</button>
                    <p class="text-center mt-2 small">
                        <i class="fas fa-lock me-2"></i> Secure Checkout
                    </p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Empty Cart State (hidden by default) -->
    <!-- <section class="container">
        <div class="card text-center py-5">
            <div class="card-body">
                <h2 class="card-title mb-3">Your cart is empty</h2>
                <p class="card-text mb-4">Looks like you haven't added anything to your cart yet</p>
                <a href="index.php" class="btn btn-primary">Continue Shopping</a>
            </div>
        </div>
    </section> -->
    
    <!-- Footer -->
    <footer class="mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <h3>Shop</h3>
                    <ul class="list-unstyled">
                        <li><a href="mens.php">Men's Clothing</a></li>
                        <li><a href="womens.php">Women's Clothing</a></li>
                        <li><a href="children.php">Kids' Clothing</a></li>
                        <li><a href="#">Accessories</a></li>
                        <li><a href="newarrival.php">New Arrivals</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3>Help</h3>
                    <ul class="list-unstyled">
                        <li><a href="#">Customer Service</a></li>
                        <li><a href="#">Track Order</a></li>
                        <li><a href="#">Returns & Exchanges</a></li>
                        <li><a href="#">Shipping Information</a></li>
                        <li><a href="#">FAQ</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3>About</h3>
                    <ul class="list-unstyled">
                        <li><a href="about.php">Our Story</a></li>
                        <li><a href="#">Careers</a></li>
                        <li><a href="#">Sustainability</a></li>
                        <li><a href="#">Blog</a></li>
                        <li><a href="#">Press</a></li>
                    </ul>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <h3>Contact Us</h3>
                    <ul class="list-unstyled">
                        <li>123 Fashion Avenue</li>
                        <li>New York, NY 10001</li>
                        <li>Email: info@lugabazar.com</li>
                        <li>Phone: (555) 123-4567</li>
                    </ul>
                    
                    <div class="social-links mt-3">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-pinterest-p"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="copyright mt-4">
                <p>&copy; 2023 LUGA BAZAR. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Cart Functionality -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Quantity controls
            const quantityBtns = document.querySelectorAll('.quantity-btn');
            const quantityInputs = document.querySelectorAll('.quantity-input');
            const removeBtns = document.querySelectorAll('.remove-btn');
            
            // Update quantity
            quantityBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const input = this.parentElement.querySelector('.quantity-input');
                    let value = parseInt(input.value);
                    
                    if (this.textContent === '+') {
                        value++;
                    } else {
                        if (value > 1) value--;
                    }
                    
                    input.value = value;
                    updateCartTotals();
                });
            });
            
            // Manual quantity input
            quantityInputs.forEach(input => {
                input.addEventListener('change', function() {
                    if (this.value < 1) this.value = 1;
                    updateCartTotals();
                });
            });
            
            // Remove items
            removeBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    this.closest('tr').remove();
                    updateCartTotals();
                    checkEmptyCart();
                });
            });
            
            // Update cart totals
            function updateCartTotals() {
                let subtotal = 0;
                const rows = document.querySelectorAll('.table tbody tr');
                
                rows.forEach(row => {
                    const price = parseFloat(row.querySelector('.product-price').textContent.replace('$', ''));
                    const quantity = parseInt(row.querySelector('.quantity-input').value);
                    const total = price * quantity;
                    
                    row.querySelectorAll('.product-price')[1].textContent = '$' + total.toFixed(2);
                    subtotal += total;
                });
                
                const shipping = 5.99;
                const tax = subtotal * 0.08; // 8% tax
                const total = subtotal + shipping + tax;    
                
                document.querySelector('.summary-card div:nth-child(2) span:last-child').textContent = '$' + subtotal.toFixed(2);
                document.querySelector('.summary-card div:nth-child(4) span:last-child').textContent = '$' + tax.toFixed(2);
                document.querySelector('.summary-total span:last-child').textContent = '$' + total.toFixed(2);
                
                // Update cart count in header
                const itemCount = rows.length;
                document.querySelector('.cart-count').textContent = itemCount;
            }
            
            // Check if cart is empty
            function checkEmptyCart() {
                const rows = document.querySelectorAll('.table tbody tr');
                if (rows.length === 0) {
                    // In a real implementation, you would show the empty cart state
                    // and hide the cart table and summary
                    console.log('Cart is empty');
                }
            }
            
            // Initialize cart totals
            updateCartTotals();
        });
    </script>
</body>
</html>
