<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title> y-Tech-Store</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<!-- Header -->
<header class="main-header">
        <div class="container">
            <div class="logo-search">
                <h1 class="logo"><i class="fas fa-laptop-code"></i> y-Tech-Store</h1>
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

<section class="products-page">
    <div class="container">
        <h2 class="section-title">Our Products</h2>

        <!-- الفلاتر -->
        <div class="filter-bar">
            <form method="GET" action="products.php">
                <select name="category" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <option value="laptops">Laptops</option>
                    <option value="phones">Smartphones</option>
                    <option value="accessories">Accessories</option>
                </select>
            </form>
        </div>

        <!-- شبكة المنتجات -->
        <div class="products-grid">
            <?php
            require_once 'db.php';

            
            $products = [
                ['id'=>1, 'name'=>'MacBook Pro M2', 'price'=>4200, 'image'=>'img/pc macbook.jpg', 'category'=>'laptops'],
                ['id'=>2, 'name'=>'iPhone 15 Pro Max', 'price'=>3900, 'image'=>'img/photo_2025.jpg', 'category'=>'phones'],
                ['id'=>3, 'name'=>'Wireless Mouse', 'price'=>300, 'image'=>'img/mouse.jpg', 'category'=>'accessories'],
                ['id'=>4, 'name'=>'ASUS ROG Laptop', 'price'=>5100, 'image'=>'img/asus.jpg', 'category'=>'laptops'],
                ['id'=>5, 'name'=>'Samsung Galaxy S24', 'price'=>3700, 'image'=>'img/galaxy.jpg', 'category'=>'phones'],
                ['id'=>6, 'name'=>'Sony WH-1000XM5 Headphones', 'price'=>400, 'image'=>'img/po-blo.jpg', 'category=>accessories']
            ];

            $selectedCategory = $_GET['category'] ?? '';

            foreach ($products as $product) {
                if ($selectedCategory && $product['category'] !== $selectedCategory) continue;

                echo '<div class="product-card">
                        <div class="product-image">
                            <img src="'.$product['image'].'" alt="'.$product['name'].'">
                        </div>
                        <div class="product-details">
                            <h3>'.$product['name'].'</h3>
                            <p class="price">'.number_format($product['price'], 2).' DZD</p>
                            <a href="product.php?id='.$product['id'].'" class="btn">View Details</a>
                        </div>
                    </div>';
            }
            ?>
        </div>
    </div>
</section>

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