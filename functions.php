<?php
require_once 'config.php';

// ۱. تابع بررسی لاگین بودن کاربر
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

// ۲. تابع بررسی ادمین بودن کاربر
function require_admin() {
    require_login();
    if ($_SESSION['role'] !== 'admin') {
        header('Location: index.php'); // اگر ادمین نبود، به صفحه اصلی برگردد
        exit;
    }
}

// ۳. تابع ثبت لاگ فعالیت‌ها
function log_action($action) {
    global $pdo;
    if (isset($_SESSION['user_id'])) {
        $stmt = $pdo->prepare("INSERT INTO logs (user_id, action) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $action]);
    }
}

// ۴. تابع محافظت در برابر کدهای مخرب (XSS)
function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}
?>