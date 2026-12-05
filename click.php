<?php
require_once 'functions.php';
require_login();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$item_id = (int)$_GET['id'];
global $pdo;

$stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
$stmt->execute([$item_id]);
$item = $stmt->fetch();

if (!$item) {
    die("آیتم مورد نظر پیدا نشد.");
}

// ثبت لاگ کلیک
$action_text = "کلیک روی: " . $item['title'] . " (بخش " . $item['section'] . ")";
log_action($action_text);

// اگر آیتم لینک داشت (پورتال یا گرافانا) به آنجا برو
if (!empty($item['url'])) {
    header("Location: " . $item['url']);
    exit;
}

// اگر آیتم لینک نداشت (سرور SSH یا ROP) اطلاعات را نشان بده
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>جزئیات اتصال</title>
    <style>
        body { font-family: Tahoma, sans-serif; background: #f8f5ff; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .box { background: #fff; padding: 30px; border-radius: 12px; width: 400px; box-shadow: 0 10px 30px rgba(118, 75, 162, 0.3); border-top: 5px solid #d946ef; text-align: center; }
        h2 { color: #6b21a8; margin-bottom: 20px; }
        .info { background: #f3f4f6; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-size: 15px; text-align: right; line-height: 2; }
        .info span { font-family: monospace; color: #2563eb; font-weight: bold; }
        .btn { display: inline-block; padding: 10px 20px; background: #9333ea; color: #fff; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
<div class="box">
    <h2>🔗 اطلاعات اتصال</h2>
    <div class="info">
        <div><strong>سرور:</strong> <?= e($item['title']) ?></div>
        <?php if ($item['ip_address']): ?><div><strong>آی‌پی:</strong> <span><?= e($item['ip_address']) ?></span></div><?php endif; ?>
        <?php if ($item['ssh_username']): ?><div><strong>نام کاربری:</strong> <span><?= e($item['ssh_username']) ?></span></div><?php endif; ?>
        <?php if ($item['ssh_password']): ?><div><strong>رمز عبور:</strong> <span><?= e($item['ssh_password']) ?></span></div><?php endif; ?>
    </div>
    <a href="index.php" class="btn">بازگشت</a>
</div>
</body>
</html>