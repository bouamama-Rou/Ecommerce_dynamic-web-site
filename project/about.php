<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us Y-Tech-Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

     <!-- Header -->
     <header class="main-header">
        <div class="container">
            <div class="logo-search">
                <h1 class="logo"><i class="fas fa-laptop-code"></i>Y-Tech-Store </h1>
                <div class="search-box">
                    <input type="text" placeholder="Search for products...">
                    <button><i class="fas fa-search"></i></button>
                </div>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php" class="active"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="products.php"><i class="fas fa-mobile-alt"></i> Products</a></li>
                    <li><a href="about.php"><i class="fas fa-info-circle"></i> About Us</a></li>
                    <li><a href="contact.php"><i class="fas fa-envelope"></i> Contact</a></li>
                    <li><a href="login.php"><i class="fas fa-user"></i> Login</a></li>
                    <li><a href="cart.php"><i class="fas fa-shopping-cart"></i> Cart <span class="cart-count">0</span></a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="about-intro">
    <div class="about-intro-container">
        <div class="intro-text">
            <h2>Welcome to Y-Tech-Store</h2>
            <p>
                At Y-Tech-Store, we're passionate about connecting people with the technology they love.
                Our store is dedicated to offering the latest and most reliable tech products—from laptops and smartphones
                to accessories and gadgets—all in one convenient place.
            </p>
            <p>
                We believe that technology should be accessible, affordable, and reliable. That’s why we carefully select our products,
                collaborate with trusted suppliers, and ensure fast, secure delivery right to your door.
            </p>
            <p>
                Since our launch, we’ve built a loyal customer base thanks to our strong focus on quality, service, and innovation.
                Whether you're a gamer, student, or professional—we’re here to power your digital lifestyle.
            </p>
        </div>
        <div class="intro-image">
            <img src="img/pic1.jpg" alt="Tech Store Introduction">
        </div>
    </div>
    <!--why choose usl-->
    
    <section class="why-choose-us">
        <div class="container">
            <h2 class="section-title">Why Choose Us</h2>
            <div class="why-grid">
                <div class="why-box">
                    <i class="fas fa-star"></i>
                    <h3>High Quality Products</h3>
                    <p>We only offer original and high-quality products that meet global standards.</p>
                </div>
                <div class="why-box">
                    <i class="fas fa-shipping-fast"></i>
                    <h3>Fast Shipping</h3>
                    <p>We ensure fast and reliable delivery within 24-48 hours across the country.</p>
                </div>
                <div class="why-box">
                    <i class="fas fa-headset"></i>
                    <h3>24/7 Support</h3>
                    <p>Our customer service team is always available to help you anytime.</p>
                </div>
                <div class="why-box">
                    <i class="fas fa-lock"></i>
                    <h3>Secure Payments</h3>
                    <p>Your data and payments are 100% safe with us using encrypted technologies.</p>
                </div>
            </div>
        </div>
    </section>
                


<!--our team-->
<section class="our-team">
    <h2>Meet Our Team</h2>
    <div class="team-container">
        <div class="team-member">
            <img src="img/per1.jpg" alt="Team Member 1">
            <h3>Ahmed Salim</h3>
            <p>Founder & CEO</p>
        </div>
        <div class="team-member">
            <img src="img/prs2.jpg" alt="Team Member 2">
            <h3>Ali Mohamed</h3>
            <p>Product Manager</p>
        </div>
        <div class="team-member">
            <img src="img/per3.avif" alt="Team Member 3">
            <h3>Lina Hayat</h3>
            <p>Customer Support</p>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-column">
                <h3>About Tech Store</h3>
                <p>Tech Store specializes in selling the latest tech gadgets and accessories with high quality and competitive prices.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            
            <div class="footer-column">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="privacy.php">Privacy Policy</a></li>
                </ul>
            </div>
            
            <div class="footer-column">
                <h3>Customer Service</h3>
                <ul>
                    <li><a href="faq.php">FAQ</a></li>
                    <li><a href="shipping.php">Shipping & Delivery</a></li>
                    <li><a href="returns.php">Return Policy</a></li>
                    <li><a href="terms.php">Terms & Conditions</a></li>
                </ul>
            </div>
            
            <div class="footer-column">
                <h3>Contact Us</h3>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> Algiers, Algeria</li>
                    <li><i class="fas fa-phone"></i> +213 123 456 789</li>
                    <li><i class="fas fa-envelope"></i> info@techstore.com</li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Tech Store. All rights reserved.</p>
        </div>
    </div>
</footer>

    
</body>
</html>

    