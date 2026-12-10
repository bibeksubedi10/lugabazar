<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LugaBazar - Authentic Nepali Fashion | Limited-Time Offers</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Custom Styles */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9f5f0;
            color: #333;
            line-height: 1.8;
        }
        
        .sales-header {
            background-color: #d14031;
            color: white;
            padding: 15px 0;
            font-weight: 600;
            font-size: 18px;
        }
        
        .hero {
            background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 80vh;
            color: white;
        }
        
        .hero h1 {
            font-size: 48px;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.5);
        }
        
        .hero p {
            font-size: 22px;
        }
        
        .cta-button {
            background-color: #d14031;
            color: white;
            padding: 15px 40px;
            border-radius: 30px;
            font-weight: bold;
            font-size: 18px;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .cta-button:hover {
            background-color: #b33629;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            color: white;
        }
        
        .countdown {
            background-color: #333;
            color: white;
            padding: 20px 0;
        }
        
        .timer-segment {
            background-color: #d14031;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: bold;
        }
        
        .timer-number {
            font-size: 32px;
        }
        
        .benefit-card, .testimonial-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            height: 100%;
            padding: 30px;
        }
        
        .benefit-icon {
            font-size: 40px;
            color: #d14031;
            margin-bottom: 20px;
        }
        
        .section-header h2 {
            color: #d14031;
        }
        
        .product-card {
            background-color: #f9f5f0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
        }
        
        .discount-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: #d14031;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
        }
        
        .product-image {
            height: 300px;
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
        
        .add-to-cart {
            background-color: #333;
            color: white;
            font-weight: 600;
        }
        
        .add-to-cart:hover {
            background-color: #d14031;
            color: white;
        }
        
        .author-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 15px;
        }
        
        .author-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .guarantee-badge {
            font-size: 60px;
            color: #d14031;
            margin-bottom: 20px;
        }
        
        .final-cta {
            background-color: #333;
            color: white;
            padding: 80px 0;
        }
        
        footer {
            background-color: #222;
            color: #ddd;
        }
        
        .footer-links a {
            color: #ddd;
            text-decoration: none;
        }
        
        .footer-links a:hover {
            color: #d14031;
        }
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 36px;
            }
            
            .hero p {
                font-size: 18px;
            }
            
            .final-cta h2 {
                font-size: 32px;
            }
            
            .final-cta p {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <!-- Sales Header -->
    <div class="sales-header text-center">
        🎉 LIMITED-TIME OFFER: Get 20% OFF all new arrivals! Use code: NEPALI20 at checkout 🎉
    </div>
    
    <!-- Hero Section -->
    <section class="hero d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h1 class="mb-4">Authentic Nepali Fashion for Modern Living</h1>
                    <p class="mb-5">Handcrafted traditional wear with contemporary elegance - exclusively at LugaBazar</p>
                    <a href="#featured" class="cta-button text-decoration-none">SHOP NOW & SAVE 20%</a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Countdown Timer -->
    <section class="countdown my-5">
        <div class="container text-center">
            <h2 class="mb-4">HURRY! Offer Ends In:</h2>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <div class="timer-segment">
                    <div class="timer-number" id="days">03</div>
                    <div>Days</div>
                </div>
                <div class="timer-segment">
                    <div class="timer-number" id="hours">12</div>
                    <div>Hours</div>
                </div>
                <div class="timer-segment">
                    <div class="timer-number" id="minutes">45</div>
                    <div>Minutes</div>
                </div>
                <div class="timer-segment">
                    <div class="timer-number" id="seconds">30</div>
                    <div>Seconds</div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Benefits Section -->
    <section class="benefits py-5">
        <div class="container">
            <h2 class="text-center mb-5">Why Choose LugaBazar?</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="benefit-card">
                        <div class="benefit-icon text-center">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <h3 class="text-center mb-3">Support Local Artisans</h3>
                        <p class="text-center">Each purchase helps preserve Nepal's rich textile heritage and supports fair wages for skilled craftspeople.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="benefit-card">
                        <div class="benefit-icon text-center">
                            <i class="fas fa-award"></i>
                        </div>
                        <h3 class="text-center mb-3">Premium Quality</h3>
                        <p class="text-center">Handmade with natural fabrics like dhaka, hemp, and organic cotton for unmatched comfort and durability.</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="benefit-card">
                        <div class="benefit-icon text-center">
                            <i class="fas fa-truck"></i>
                        </div>
                        <h3 class="text-center mb-3">Fast Shipping</h3>
                        <p class="text-center">Free shipping on orders over Rs. 5,000 with delivery across Nepal in 3-5 business days.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Featured Products -->
    <section class="featured-products py-5 bg-white" id="featured">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2>Bestselling New Arrivals</h2>
                <p>Limited stock available at these exclusive prices</p>
            </div>
            
            <div class="row g-4">
                <!-- Product 1 -->
                <div class="col-md-4">
                    <div class="product-card h-100">
                        <div class="discount-badge">20% OFF</div>
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1591047139829-d91aecb6caea?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" alt="Modern Daura Suruwal" class="img-fluid">
                        </div>
                        <div class="product-info p-4">
                            <h3 class="product-title">Modern Daura Suruwal</h3>
                            <div class="product-price d-flex align-items-center mb-3">
                                <span class="current-price">Rs. 6,999</span>
                                <span class="original-price">Rs. 8,749</span>
                            </div>
                            <button class="add-to-cart btn w-100">ADD TO CART</button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 2 -->
                <div class="col-md-4">
                    <div class="product-card h-100">
                        <div class="discount-badge">20% OFF</div>
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1525507119028-ed4c629a60a3?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" alt="Contemporary Gunyu Cholo" class="img-fluid">
                        </div>
                        <div class="product-info p-4">
                            <h3 class="product-title">Contemporary Gunyu Cholo</h3>
                            <div class="product-price d-flex align-items-center mb-3">
                                <span class="current-price">Rs. 8,499</span>
                                <span class="original-price">Rs. 10,624</span>
                            </div>
                            <button class="add-to-cart btn w-100">ADD TO CART</button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 3 -->
                <div class="col-md-4">
                    <div class="product-card h-100">
                        <div class="discount-badge">20% OFF</div>
                        <div class="product-image">
                            <img src="https://images.unsplash.com/photo-1604911199146-3d9c4d23aae4?ixlib=rb-1.2.1&auto=format&fit=crop&w=634&q=80" alt="Kids Festive Set" class="img-fluid">
                        </div>
                        <div class="product-info p-4">
                            <h3 class="product-title">Kids Festive Set</h3>
                            <div class="product-price d-flex align-items-center mb-3">
                                <span class="current-price">Rs. 3,299</span>
                                <span class="original-price">Rs. 4,124</span>
                            </div>
                            <button class="add-to-cart btn w-100">ADD TO CART</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5">
                <a href="new-arrivals.html" class="cta-button text-decoration-none">VIEW ALL NEW ARRIVALS</a>
            </div>
        </div>
    </section>
    
    <!-- Testimonials -->
    <section class="testimonials py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2>What Our Customers Say</h2>
                <p>Join 5,000+ satisfied customers who love our authentic Nepali fashion</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-text mb-4">
                            "The quality of the Dhaka fabric is exceptional! I've received so many compliments on my Gunyu Cholo. LugaBazar has become my go-to for traditional wear with a modern twist."
                        </div>
                        <div class="testimonial-author d-flex align-items-center">
                            <div class="author-avatar">
                                <img src="https://randomuser.me/api/portraits/women/43.jpg" alt="Anjali S.">
                            </div>
                            <div>
                                <div class="author-name fw-bold">Anjali S.</div>
                                <div>Kathmandu</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-text mb-4">
                            "I ordered the Modern Daura Suruwal for my brother's wedding. The craftsmanship is outstanding and it arrived perfectly tailored. Will definitely shop here again!"
                        </div>
                        <div class="testimonial-author d-flex align-items-center">
                            <div class="author-avatar">
                                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Rajesh K.">
                            </div>
                            <div>
                                <div class="author-name fw-bold">Rajesh K.</div>
                                <div>Pokhara</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <div class="testimonial-text mb-4">
                            "As someone living abroad, LugaBazar makes it so easy to stay connected to my culture. The shipping was faster than expected and the packaging was beautiful."
                        </div>
                        <div class="testimonial-author d-flex align-items-center">
                            <div class="author-avatar">
                                <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="Priya M.">
                            </div>
                            <div>
                                <div class="author-name fw-bold">Priya M.</div>
                                <div>New York, USA</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Guarantee Section -->
    <section class="guarantee py-5 bg-white">
        <div class="container text-center">
            <div class="guarantee-badge">
                <i class="fas fa-shield-alt"></i>
            </div>
            <h2 class="mb-4">Our Happiness Guarantee</h2>
            <p class="mb-5 mx-auto" style="max-width: 700px;">
                We stand behind every item we sell. If you're not completely satisfied with your purchase, return it within 14 days for a full refund. No questions asked.
            </p>
            <div class="d-flex justify-content-center gap-4 flex-wrap">
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle me-2" style="color: #d14031; font-size: 24px;"></i>
                    <span>14-Day Returns</span>
                </div>
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle me-2" style="color: #d14031; font-size: 24px;"></i>
                    <span>Free Shipping Over Rs. 5,000</span>
                </div>
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle me-2" style="color: #d14031; font-size: 24px;"></i>
                    <span>Secure Payment</span>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Final CTA -->
    <section class="final-cta text-center">
        <div class="container">
            <h2 class="mb-4">Don't Miss This Limited-Time Offer!</h2>
            <p class="mb-5 mx-auto" style="max-width: 700px;">
                Now's your chance to own premium Nepali traditional wear at 20% off. This exclusive sale won't last long - shop now before these items sell out!
            </p>
            <a href="#featured" class="cta-button text-decoration-none" style="background-color: #d14031; font-size: 20px; padding: 18px 50px;">SHOP THE SALE</a>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="py-5">
        <div class="container text-center">
            <div class="footer-links d-flex justify-content-center flex-wrap gap-4 mb-4">
                <a href="about.html">About Us</a>
                <a href="#">Contact</a>
                <a href="#">Shipping Policy</a>
                <a href="#">Returns</a>
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
            </div>
            <div class="copyright">
                &copy; 2023 LugaBazar. All rights reserved.
            </div>
        </div>
    </footer>
    
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Countdown Timer Script
        function updateCountdown() {
            const now = new Date();
            const endDate = new Date();
            endDate.setDate(now.getDate() + 3); // Set to 3 days from now
            
            const totalSeconds = (endDate - now) / 1000;
            
            const days = Math.floor(totalSeconds / 3600 / 24);
            const hours = Math.floor(totalSeconds / 3600) % 24;
            const minutes = Math.floor(totalSeconds / 60) % 60;
            const seconds = Math.floor(totalSeconds) % 60;
            
            document.getElementById('days').textContent = formatTime(days);
            document.getElementById('hours').textContent = formatTime(hours);
            document.getElementById('minutes').textContent = formatTime(minutes);
            document.getElementById('seconds').textContent = formatTime(seconds);
        }
        
        function formatTime(time) {
            return time < 10 ? `0${time}` : time;
        }
        
        // Update every second
        setInterval(updateCountdown, 1000);
        updateCountdown(); // Initial call
    </script>
</body>
</html>