<?php
// يمكنك تضمين session_start(); إذا لم تكن قد فعلتها
session_start();

// استدعاء بيانات السلة
$cart = $_SESSION['cart'] ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="y-Tech-Store - أفضل منتجات التكنولوجيا بأسعار مذهلة">
    <meta name="keywords" content="e-commerce, smart tech, headphones, smartphones">
    <meta name="author" content="
    ">

    <title>y-Tech-Store</title>

    <!-- Favicon -->
    <link rel="icon" href="images/favicon.png" type="image/png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">

    <!-- Font Awesome for Icons -->
    <script src="https://kit.fontawesome.com/your_kit_code.js" crossorigin="anonymous"></script>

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

<div class="checkout-container">
    <h1>Checkout</h1>

    <!-- معلومات الزبون -->
    <form action="place_order.php" method="post" class="checkout-form">
        <h2>Customer Information</h2>
        <label>Full Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Address:</label>
        <textarea name="address" required></textarea>

        <label>Payment Method:</label>
        <select name="payment_method" required>
            <option value="cash">Cash on Delivery</option>
            <option value="card">Credit/Debit Card</option>
        </select>

        <!-- مراجعة السلة -->
        <h2>Order Summary</h2>
        <ul class="order-summary">
            <?php foreach ($cart as $item): ?>
                <li><?= htmlspecialchars($item['name']) ?> - <?= $item['quantity'] ?> x <?= number_format($item['price'], 2) ?> DZD</li>
            <?php endforeach; ?>
        </ul>

        <!-- زر التأكيد -->
        <button type="submit" class="btn confirm-btn">Place Order</button>
    </form>
</div>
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
