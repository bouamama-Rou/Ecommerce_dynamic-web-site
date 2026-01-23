<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Smart Tech Store - أفضل منتجات التكنولوجيا بأسعار مذهلة">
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
                <h1 class="logo"><i class="fas fa-laptop-code"></i>y-Tech-Store </h1>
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
    <?php
session_start();

// إنشاء السلة إذا لم تكن موجودة
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// المنتجات الأصلية
$products = [
    1 => [ 'name' => 'MacBook Pro M2', 'price' => 4200, 'image' => 'product1.jpg', 'category' => 'Laptops' ],
    2 => [ 'name' => 'iPhone 15 Pro Max', 'price' => 3900, 'image' => 'product2.jpg', 'category' => 'Phones' ],
    3 => [ 'name' => 'Wireless Mouse', 'price' => 300, 'image' => 'product3.jpg', 'category' => 'Accessories' ],
    4 => [ 'name' => 'ASUS ROG Laptop', 'price' => 5100, 'image' => 'product4.jpg', 'category' => 'Laptops' ],
    5 => [ 'name' => 'Samsung Galaxy S24', 'price' => 3700, 'image' => 'product5.jpg', 'category' => 'Phones' ]
];

// إضافة منتج للسلة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $productId = (int)$_POST['product_id'];
    if (isset($products[$productId])) {
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['quantity']++;
        } else {
            $_SESSION['cart'][$productId] = [
                'id' => $productId,
                'name' => $products[$productId]['name'],
                'price' => $products[$productId]['price'],
                'image' => $products[$productId]['image'],
                'quantity' => 1
            ];
        }
    }
    header("Location: cart.php");
    exit;
}

// حذف منتج من السلة
if (isset($_GET['remove'])) {
    $removeId = (int)$_GET['remove'];
    unset($_SESSION['cart'][$removeId]);
    header("Location: cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title> -y-Tech-Store</title>
    <link rel="stylesheet" href="index.css">
    <style>
        .cart-page {
            padding: 60px 20px;
            background-color: #f2f6fa;
        }

        .cart-table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
        }

        .cart-table th, .cart-table td {
            padding: 16px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        .cart-table th {
            background-color: #007bff;
            color: white;
        }

        .cart-table img {
            height: 60px;
        }

        .cart-table .remove-btn {
            color: red;
            text-decoration: none;
            font-weight: bold;
        }

        .total {
            margin-top: 20px;
            text-align: right;
            width: 90%;
            margin-left: auto;
            margin-right: auto;
            font-size: 20px;
        }

        .empty-cart {
            text-align: center;
            font-size: 22px;
            color: #888;
            margin-top: 50px;
        }

        .cart-actions {
            text-align: right;
            width: 90%;
            margin: 20px auto 0;
        }

        .checkout-btn {
            background-color: #007bff;
            color: white;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .checkout-btn:hover {
            background-color: #0056b3;
        }
    </style>

<body>

<section class="cart-page">
    <h2 style="text-align: center;">🛒 Your Shopping Cart</h2>

    <?php if (empty($_SESSION['cart'])): ?>
        <p class="empty-cart">Your cart is empty.</p>
    <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Image</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Remove</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $grandTotal = 0;
                foreach ($_SESSION['cart'] as $item):
                    $total = $item['price'] * $item['quantity'];
                    $grandTotal += $total;
                ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><img src="images/<?= htmlspecialchars($item['image']) ?>" alt=""></td>
                        <td><?= number_format($item['price'], 2) ?> DZD</td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= number_format($total, 2) ?> DZD</td>
                        <td><a href="cart.php?remove=<?= $item['id'] ?>" class="remove-btn">X</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="cart-actions">
            <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
        </div>

        <div class="total">
            <strong>Total: <?= number_format($grandTotal, 2) ?> DZD</strong>
        </div>
    <?php endif; ?>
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