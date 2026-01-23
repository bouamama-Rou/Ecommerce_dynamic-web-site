<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Smart Tech Store - أفضل منتجات التكنولوجيا بأسعار مذهلة">
    <meta name="keywords" content="e-commerce, smart tech, headphones, smartphones">
    <meta name="author" content="
    ">

    <title>Y-Tech-Store</title>

    <!-- Favicon -->
    <link rel="icon" href="images/favicon.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">

    <!-- Font Awesome for Icons -->
    <script src="https://kit.fontawesome.com/your_kit_code.js" crossorigin="anonymous"></script>
    <link rel="icon"  type="image/x-icon" href="img/icon.webp">

    <!-- CSS -->
    <link rel="stylesheet" href="index.css">
</head>


<body>
    <!-- Header -->
    <header class="main-header">
        <div class="container">
            <div class="logo-search">
                <h1 class="logo"><i class="fas fa-laptop-code"></i>y-Tech-Store</h1>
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

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h2>The Latest Tech Gadgets at Amazing Prices</h2>
                <p>Explore our wide selection of laptops, smartphones, tablets, and accessories</p>
                <a href="products.php" class="btn">Shop Now</a>
            </div>
        </div>
    </section>
<!--about us-->
   
<section class="about-preview">
    <div class="container about-preview-content">
        <div class="about-preview-text">
            <h2>About y-Tech -Store</h2>
            <p>
                At y-Tech-Store, we are passionate about providing the latest and greatest in technology. Whether you're looking for a powerful laptop, a cutting-edge smartphone, or high-quality accessories, we’ve got you covered. 
                <br><br>
                Our team is dedicated to delivering fast shipping, reliable service, and excellent value for your money. Join thousands of happy customers and experience the future of online tech shopping today.
            </p>
            <a href="about.php" class="btn">Read More</a>
        </div>
        <div class="about-preview-image">
            <img src="img/pho1 backg.jpg" alt="About Us">
        </div>
    </div>
</section>

    <!-- Categories -->
    <section class="categories">
        <div class="container">
            <h2 class="section-title">Browse by Category</h2>
            <div class="category-grid">
                <div class="category-card">
                    <img src="img/pc+phone.jpg" alt="Laptops">
                    <h3>Laptops</h3>
                    <a href="products.php?category=laptops" class="btn">View Products</a>
                </div>
                <div class="category-card">
                    <img src="img/galaxy.jpg" alt="Phones">
                    <h3>Smartphones</h3>
                    <a href="products.php?category=phones" class="btn">View Products</a>
                </div>
                <div class="category-card">
                    <img src="img/cask.jpg" alt="Accessories">
                    <h3>Accessories</h3>
                    <a href="products.php?category=accessories" class="btn">View Products</a>
                </div>
            </div>
        </div>
    </section>
     
    

    <!-- Featured Products -->
    <?php
$featuredProducts = [
 ['id'=>1, 'name'=>'MacBook Pro M2', 'price'=>42000, 'image'=>'img/pc macbook.jpg'],
  ['id'=>2, 'name'=>'iPhone 15 Pro Max', 'price'=>2800, 'image'=>'img/photo_2025.jpg'],
 ['id'=>3, 'name'=>'Wireless Mouse', 'price'=>1200, 'image'=>'img/mouse.jpg'],
['id'=>4, 'name'=>'ASUS ROG Laptop', 'price'=>400, 'image'=>'img/asus.jpg'],
['id'=>5, 'name'=>'Samsung Galaxy S24', 'price'=>400, 'image'=>'img/galaxy.jpg'],
['id'=>6, 'name'=>'Sony WH-1000XM5 Headphones', 'price'=>400, 'image'=>'img/po-blo.jpg']
];
?>

<section class="featured-products">
 <div class="container">
<h2 class="section-title">Featured Products</h2>
<div class="products-grid">
<?php
 foreach($featuredProducts as $product) {
 echo '<div class="product-card">
<div class="product-image">
 <img src="'.$product['image'].'" alt="'.$product['name'].'">
<div class="product-actions">
<form method="post" action="cart.php">
<input type="hidden" name="product_id" value="'.$product['id'].'">
<button type="submit" class="add-to-cart"><i class="fas fa-shopping-cart"></i></button>
 </form>
<a href="product.php?id='.$product['id'].'" class="quick-view"><i class="fas fa-eye"></i></a>
 </div>
</div>
 <div class="product-details">
 <h3>'.$product['name'].'</h3>
 <div class="price">'.number_format($product['price'], 2).' DZD</div>
 <a href="product.php?id='.$product['id'].'" class="btn">View Details</a>
</div>
 </div>';
}
?>
 </div>
 </div>
</section>




    <!-- Features -->
    <section class="features">
        <h2>features</h2>
        <div class="container">
            <div class="feature-box">
                <i class="fas fa-truck"></i>
                <h3>Fast Delivery</h3>
                <p>Receive your order within 24-48 hours</p>
            </div>
            <div class="feature-box">
                <i class="fas fa-shield-alt"></i>
                <h3>1-Year Warranty</h3>
                <p>Warranty on all products</p>
            </div>
            <div class="feature-box">
                <i class="fas fa-headset"></i>
                <h3>24/7 Support</h3>
                <p>Our support team is always available</p>
            </div>
            <div class="feature-box">
                <i class="fas fa-undo"></i>
                <h3>Easy Returns</h3>
                <p>14-day return policy</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    
    <footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-column">
                <h3>y-Tech-Store</h3>
                <p>y-Tech-Store specializes in selling the latest tech gadgets and accessories with high quality and competitive prices.</p>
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
            <p>&copy; <?php echo date('Y'); ?>y-Tech-Store. All rights reserved.</p>
        </div>
    </div>
</footer>

    








</body>
</html>


    


   

    
