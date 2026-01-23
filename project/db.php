<?php
$host = 'localhost';
$dbname = 'tech_store'; // ✨ اكتبي اسم قاعدة البيانات هنا
$user = 'root';
$pass = ''; // ✨ عادةً في XAMPP يكون بدون كلمة مرور

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
