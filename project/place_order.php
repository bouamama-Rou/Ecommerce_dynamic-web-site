<?php
session_start();
require_once 'db.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
echo "<p>Please <a href='login.php'>login</a> to place your order.</p>";
exit;
}

$user_id = $_SESSION['user_id'];

// التحقق من أن السلة غير فارغة
if (empty($_SESSION['cart'])) {
echo "<p>Your cart is empty.</p>";
echo '<a href="products.php">Return to Shop</a>';
exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // قراءة بيانات النموذج بأمان
$name = htmlspecialchars($_POST['name']);
 $email = htmlspecialchars($_POST['email']);
 $address = htmlspecialchars($_POST['address']);
 $paymentMethod = htmlspecialchars($_POST['payment_method']);
 $cart = $_SESSION['cart'];
 $grandTotal = 0;

// حساب المجموع الكلي
foreach ($cart as $item) { $grandTotal += $item['price'] * $item['quantity'];
}

try {
 $pdo->beginTransaction();

// إدخال الطلب في جدول orders
$stmt = $pdo->prepare("INSERT INTO orders (user_id, name, email, address, payment_method, total_price, order_date)
VALUES (:user_id, :name, :email, :address, :payment_method, :total_price, NOW())");
$stmt->execute([
':user_id' => $user_id,
':name' => $name,
 ':email' => $email,
':address' => $address,
 ':payment_method' => $paymentMethod,
':total_price' => $grandTotal
]);
 $order_id = $pdo->lastInsertId();
// إدخال تفاصيل المنتجات في جدول order_items
$itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price)
VALUES (:order_id, :product_id, :quantity, :price)");
 foreach ($cart as $item) {
 $product_id = (int)$item['id'];
$quantity = (int)$item['quantity'];
 $price = (float)$item['price'];

 $itemStmt->execute([
 ':order_id' => $order_id,
 ':product_id' => $product_id,
 ':quantity' => $quantity,
':price' => $price]);
}

 $pdo->commit();
unset($_SESSION['cart']);
} catch (PDOException $e) {
 $pdo->rollBack();
 echo "Error placing order: " . $e->getMessage();
 exit;
}
}
?>

<!-- صفحة تأكيد الطلب -->
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Confirmation - Tech Store</title>
 <link rel="stylesheet" href="index.css">
 <style>
 .confirmation-container {
 max-width: 700px;
 margin: 60px auto;
 padding: 30px;
 background: #f9f9f9;
 border-radius: 10px;
text-align: center;
box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
 .confirmation-container h1 {
 color: #28a745;
 }
 .order-details {
 margin-top: 20px;
text-align: left;
 }
 .order-details ul {
list-style: none;
padding: 0;
 }
 .order-details li {
 padding: 8px 0;
border-bottom: 1px solid #ccc;
}
.back-link {
 margin-top: 30px;
 display: inline-block;
background: #007bff;
color: #fff;
 padding: 10px 20px;
border-radius: 6px;
text-decoration: none;
}
.back-link:hover {
 background: #0056b3;
}
 </style>
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="container">
            <div class="logo-search">
                <h1 class="logo"><i class="fas fa-laptop-code"></i> Y-tech-store</h1>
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

<div class="confirmation-container">
<h1>Thank You, <?= htmlspecialchars($name) ?>!</h1>
 <p>Your order has been placed successfully.</p>

 <div class="order-details">
 <h3>Order Summary:</h3>
 <ul>
<?php foreach ($cart as $item): ?>
    <li>
<?= htmlspecialchars($item['name']) ?> -
<?= $item['quantity'] ?> x <?= number_format($item['price'], 2) ?> DZD =
 <strong><?= number_format($item['price'] * $item['quantity'], 2) ?> DZD</strong>
</li>
<?php endforeach; ?>
</ul>
<p><strong>Total: <?= number_format($grandTotal, 2) ?> DZD</strong></p>
<p>Payment Method: <?= ucfirst(htmlspecialchars($paymentMethod)) ?></p>
<p>Shipping to: <?= htmlspecialchars($address) ?></p>
 <p>Confirmation sent to: <?= htmlspecialchars($email) ?></p>
</div>

 <a href="index.php" class="back-link">← Back to Home</a>
</div>

 <!-- Footer -->
    
 <footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-column">
                <h3>About Y-Tech-Store</h3>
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