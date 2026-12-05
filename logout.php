<?php
require_once 'config.php'; // برای دسترسی به دیتابیس و سشن

// اگر کاربر لاگین بود، لاگ خروج ثبت شود
if (isset($_SESSION['user_id'])) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO logs (user_id, action) VALUES (?, 'خروج از سیستم')");
    $stmt->execute([$_SESSION['user_id']]);
}

// پاک کردن تمام اطلاعات سشن
$_SESSION = array();

// اگر می‌خواهید کوکی سشن هم پاک شود (برای امنیت بیشتر)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// نابود کردن سشن
session_destroy();

// هدایت به صفحه لاگین
header('Location: login.php');
exit;
?>