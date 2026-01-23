<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Smart Tech Store - أفضل منتجات التكنولوجيا بأسعار مذهلة">
    <meta name="keywords" content="e-commerce, smart tech, headphones, smartphones">
    <meta name="author" content="
    ">

    <title>y-tech-store</title>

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
                <h1 class="logo"><i class="fas fa-laptop-code"></i> y-tech-store</h1>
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
require_once 'db.php';


$products = [
    1 => [
        'name' => 'MacBook Pro M2',
        'price' => 4200,
        'image' => 'img/pc macbook.jpg',
        'description' => 'Powerful Apple laptop with the new M2 chip.',
        'category' => 'Laptops',
        'specs' => [
            'Processor' => 'Apple M2 chip',
            'RAM' => '16 GB',
            'Storage' => '512 GB SSD',
            'Display' => '13.3-inch Retina',
            'Battery' => '20 hours',
            'OS' => 'macOS Ventura',
            'Weight' => '1.4 kg'
        ]
    ],
    2 => [
        'name' => 'iPhone 15 Pro Max',
        'price' => 3900,
        'image' => 'img/pc+phone.jpg',
        'description' => 'Latest iPhone with powerful A17 chip and stunning display.',
        'category' => 'Phones',
        'specs' => [
            'Processor' => 'Apple A17 Pro',
            'RAM' => '8 GB',
            'Storage' => '256 GB',
            'Display' => '6.7-inch Super Retina XDR',
            'Battery' => 'Up to 29 hours',
            'OS' => 'iOS 17',
            'Weight' => '221 g'
        ]
    ],
    3 => [
        'name' => 'Wireless Mouse',
        'price' => 300,
        'image' => 'img/mouse.jpg',
        'description' => 'Comfortable wireless mouse with long battery life.',
        'category' => 'Accessories',
        'specs' => [
            'Connectivity' => 'Wireless (2.4GHz)',
            'Battery' => '12 months (1x AA)',
            'Buttons' => '3 buttons',
            'DPI' => '1000',
            'Compatibility' => 'Windows, macOS, Linux',
            'Weight' => '85 g'
        ]
    ],
    4 => [
        'name' => 'ASUS ROG Laptop',
        'price' => 5100,
        'image' => 'img/asus.jpg',
        'description' => 'High-performance gaming laptop from ASUS ROG series.',
        'category' => 'Laptops',
        'specs' => [
            'Processor' => 'Intel Core i9-13900H',
            'RAM' => '32 GB',
            'Storage' => '1 TB SSD',
            'Graphics' => 'NVIDIA RTX 4080',
            'Display' => '17.3-inch QHD 240Hz',
            'Battery' => '90Wh',
            'Weight' => '2.9 kg',
            'OS' => 'Windows 11 Pro'
        ]
    ],
    5 => [
        'name' => 'Samsung Galaxy S24',
        'price' => 3700,
        'image' => 'img/galaxy.jpg',
        'description' => 'Next-gen Samsung smartphone with cutting-edge features.',
        'category' => 'Phones',
        'specs' => [
            'Processor' => 'Snapdragon 8 Gen 3',
            'RAM' => '12 GB',
            'Storage' => '256 GB',
            'Display' => '6.8-inch Dynamic AMOLED 2X',
            'Battery' => '5000 mAh',
            'OS' => 'Android 14 (One UI)',
            'Weight' => '197 g'
        ]
        ],
        6 => [
            'name' => 'Sony WH-1000XM5 Headphones',
            'price' => 1200,
            'image' => 'img/po-blo.jpg',
            'description' => 'Premium noise-cancelling headphones with superior sound quality.',
            'category' => 'Accessories',
            'specs' => [
                'Type' => 'Over-ear, Wireless',
                'Noise Cancellation' => 'Active Noise Cancellation (ANC)',
                'Battery Life' => 'Up to 30 hours',
                'Charging' => 'USB-C Fast Charging',
                'Connectivity' => 'Bluetooth 5.2, NFC',
                'Weight' => '250 g',
                'Compatibility' => 'iOS / Android / Windows'
            ]
        ]       
];


// استلام معرف المنتج من الرابط
$id = $_GET['id'] ?? null;

// التحقق من وجود المنتج
if (!$id || !isset($products[$id])) {
    echo "<p>Product not found.</p>";
    exit;
}

$product = $products[$id];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $product['name']; ?> - Tech Store</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>



<section class="product-details-section">
    <div class="container product-details">
        <div class="image">
            <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
        </div>
        <div class="info">
            <h1><?php echo $product['name']; ?></h1>
            <p class="price"><?php echo number_format($product['price'], 2); ?> DZD</p>
            <p class="category">Category: <?php echo $product['category']; ?></p>
            <p class="description"><?php echo $product['description']; ?></p>
            <form method="post" action="cart.php">
                    <input type="hidden" name="product_id" value="<?= $id ?>">
                    <button type="submit" class="btn add-to-cart">Add to Cart 🛒</button>
                </form>
           <!-- <a href="#" class="btn">Add to Cart</a>-->
        </div>
    </div>
    <h2>Specifications</h2>
<table class="specs-table">
    <?php foreach ($product['specs'] as $key => $value): ?>
        <tr>
            <td><?php echo $key; ?></td>
            <td><?php echo $value; ?></td>
        </tr>
    <?php endforeach; ?>
</table>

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

</body>
</html>