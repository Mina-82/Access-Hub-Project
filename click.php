<?php
use phpseclib3\Net\SSH2;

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

// ۱. اگر لینک (URL) دارد → Portal یا Grafana
if (!empty($item['url'])) {
    header("Location: " . $item['url']);
    exit;
}

// ۲. بخش ROP → تولید و دانلود فایل .rdp
if ($item['section'] === 'rop' && !empty($item['ip_address'])) {
    $ip = $item['ip_address'];

    $rdp_content = "screen mode id:i:2\r\n"
        . "desktopwidth:i:1436\r\n"
        . "desktopheight:i:925\r\n"
        . "session bpp:i:16\r\n"
        . "auto connect:i:1\r\n"
        . "full address:s:{$ip}\r\n"
        . "compression:i:1\r\n"
        . "keyboardhook:i:2\r\n"
        . "audiomode:i:2\r\n"
        . "redirectdrives:i:0\r\n"
        . "redirectprinters:i:0\r\n"
        . "redirectcomports:i:0\r\n"
        . "redirectsmartcards:i:0\r\n"
        . "displayconnectionbar:i:1\r\n"
        . "disable wallpaper:i:1\r\n"
        . "disable full window drag:i:1\r\n"
        . "disable menu anims:i:1\r\n"
        . "disable themes:i:1\r\n"
        . "bitmapcachepersistenable:i:1\r\n"
        . "redirectclipboard:i:1\r\n"
        . "autoreconnection enabled:i:1\r\n"
        . "authentication level:i:0\r\n"
        . "prompt for credentials:i:0\r\n"
        . "negotiate security layer:i:1\r\n";

    header("Content-Disposition: attachment; filename=\"{$item['title']}.rdp\"");
    header("Content-Type: application/rdp");
    print $rdp_content;
    exit;
}

// ۳. بخش SSH → اتصال واقعی با phpseclib
if ($item['section'] === 'ssh' && !empty($item['ip_address'])) {

    if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
        die("خطا: کتابخانه phpseclib نصب نشده است. دستور 'composer require phpseclib/phpseclib:~3.0' را اجرا کنید.");
    }
    require_once __DIR__ . '/vendor/autoload.php';

    $ssh = new SSH2($item['ip_address']);
    $ssh->setTimeout(10);

    $login_ok = @$ssh->login($item['ssh_username'], $item['ssh_password']);

    if (!$login_ok) {
        $error_msg = "اتصال SSH ناموفق بود. آی‌پی، نام کاربری یا رمز عبور را بررسی کنید.";
        $output = '';
    } else {
        $error_msg = '';
        $output = $ssh->exec('whoami && hostname && uptime');
    }
    ?>
    <!DOCTYPE html>
    <html lang="fa" dir="rtl">
    <head>
        <meta charset="UTF-8">
        <title>نتیجه اتصال SSH - <?= e($item['title']) ?></title>
        <style>
            * { box-sizing: border-box; margin: 0; padding: 0; }
            body { font-family: Tahoma, sans-serif; background: #f8f5ff; padding: 40px; }
            .box { max-width: 750px; margin: auto; background: #fff; padding: 30px; border-radius: 12px; border-top: 5px solid #10b981; box-shadow: 0 8px 25px rgba(118,75,162,0.15); }
            h2 { color: #047857; margin-bottom: 15px; }
            .meta { font-size: 13px; color: #6b7280; margin-bottom: 15px; font-family: monospace; }
            pre { background: #1f2937; color: #10b981; padding: 20px; border-radius: 8px; direction: ltr; text-align: left; overflow-x: auto; font-size: 13px; line-height: 1.7; }
            .err { background: #fee2e2; color: #dc2626; padding: 15px; border-radius: 8px; margin-bottom: 15px; }
            .btn { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #10b981; color: #fff; text-decoration: none; border-radius: 6px; font-weight: bold; }
            .btn:hover { background: #059669; }
        </style>
    </head>
    <body>
        <div class="box">
            <h2>💻 نتیجه اتصال SSH</h2>
            <div class="meta">
                سرور: <?= e($item['title']) ?> | IP: <?= e($item['ip_address']) ?> | User: <?= e($item['ssh_username']) ?>
            </div>

            <?php if ($error_msg): ?>
                <div class="err"><?= e($error_msg) ?></div>
            <?php else: ?>
                <p style="color:#16a34a; font-weight:bold; margin-bottom:10px;">✅ اتصال با موفقیت برقرار شد:</p>
                <pre><?= e($output) ?></pre>
            <?php endif; ?>

            <a href="index.php" class="btn">بازگشت به صفحه اصلی</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// ۴. در غیر این صورت
header("Location: index.php");
exit;