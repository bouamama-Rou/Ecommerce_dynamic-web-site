<?php
session_start();
require_once 'db.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    // التحقق من صحة البيانات
    if ($password !== $confirm) {
        $error = "❌ كلمتا المرور غير متطابقتين.";
    } else {
        // التحقق إذا كان الإيميل موجود مسبقًا
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $error = "❌ هذا البريد مسجل بالفعل.";
        } else {
            // تشفير كلمة المرور
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // إضافة المستخدم إلى قاعدة البيانات
            $insertStmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $insertStmt->execute([$name, $email, $hashedPassword]);

            $success = "✅ تم إنشاء الحساب بنجاح! يمكنك تسجيل الدخول الآن.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Tech Store</title>
    <link rel="stylesheet" href="index.css">
    <style>
        body {
            background: #eef3f7;
            font-family: 'Segoe UI', sans-serif;
        }
        .register-container {
            max-width: 450px;
            margin: 70px auto;
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
        }
        h2 {
            color: #007bff;
            text-align: center;
            margin-bottom: 20px;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            width: 100%;
            background: #007bff;
            color: white;
            padding: 12px;
            font-weight: bold;
            border: none;
            border-radius: 6px;
        }
        button:hover {
            background: #0056b3;
        }
        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
        .success {
            color: green;
            text-align: center;
            margin-bottom: 10px;
        }
        .link {
            display: block;
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="register-container">
    <h2>📝 Create Account</h2>

    <?php if (!empty($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <input type="text" name="name" placeholder="👤 Full Name" required>
        <input type="email" name="email" placeholder="📧 Email" required>
        <div style="position: relative;">
    <input type="password" id="password" name="password" placeholder="🔒 Password" required>
    <span onclick="togglePassword('password')" style="position: absolute; right: 10px; top: 14px; cursor: pointer;">👁️</span>
</div>
<div style="position: relative;">
    <input type="password" id="confirm" name="confirm" placeholder="🔒 Confirm Password" required>
    <span onclick="togglePassword('confirm')" style="position: absolute; right: 10px; top: 14px; cursor: pointer;">👁️</span>
</div>

        <button type="submit">Register</button>
    </form>

    <a class="link" href="login.php">Already have an account? Login</a>
</div>
<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    field.type = field.type === 'password' ? 'text' : 'password';
}
</script>

</body>
</html>
