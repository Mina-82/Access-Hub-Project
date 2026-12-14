<?php
require_once 'functions.php';
require_admin();

global $pdo;
$message = '';

// پردازش افزودن کاربر جدید
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $new_user = trim($_POST['new_username']);
    $new_pass = trim($_POST['new_password']);
    $new_role = $_POST['new_role'];
    
    $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $check->execute([$new_user]);
    if ($check->fetch()) {
        $message = "خطا: این نام کاربری قبلاً وجود دارد.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->execute([$new_user, $new_pass, $new_role]);
        $message = "کاربر جدید با موفقیت ساخته شد.";
    }
}

// حذف کاربر
if (isset($_GET['delete_user'])) {
    $uid = (int)$_GET['delete_user'];
    if ($uid !== $_SESSION['user_id']) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$uid]);
        $message = "کاربر حذف شد.";
    }
}

$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
$logs = $pdo->query("SELECT logs.*, users.username FROM logs LEFT JOIN users ON logs.user_id = users.id ORDER BY logs.id DESC LIMIT 50")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>داشبورد ادمین - Access Hub</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Tahoma, sans-serif; background: #f8f5ff; color: #333; }
        .topbar { background: linear-gradient(135deg, #764ba2 0%, #667eea 100%); color: #fff; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .topbar h1 { font-size: 22px; }
        .topbar a { color: #fff; text-decoration: none; background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 6px; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .msg { background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: bold; }
        
        .dashboard-cards { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 30px; }
        .dash-card { background: #fff; padding: 25px 15px; border-radius: 12px; text-align: center; text-decoration: none; color: #333; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border-top: 5px solid; transition: 0.2s; }
        .dash-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .dash-card.grafana { border-top-color: #f97316; }
        .dash-card.portal { border-top-color: #3b82f6; }
        .dash-card.rop { border-top-color: #8b5cf6; }
        .dash-card.ssh { border-top-color: #10b981; }
        .dash-card .icon { font-size: 30px; margin-bottom: 10px; }
        .dash-card h3 { font-size: 15px; }
        
        .panel { background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .panel h2 { font-size: 18px; color: #4c1d95; margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { padding: 10px; text-align: right; border-bottom: 1px solid #eee; }
        th { background: #f9fafb; color: #4b5563; }
        input, select { padding: 8px; margin: 5px 0; border: 1px solid #ccc; border-radius: 6px; font-family: inherit; }
        button { background: #10b981; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-family: inherit; }
        .btn-del { color: #dc2626; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
<div class="topbar">
    <h1>⚙️ داشبورد مدیریت</h1>
    <a href="index.php">بازگشت به صفحه اصلی</a>
</div>
<div class="container">
    <?php if ($message): ?><div class="msg"><?= e($message) ?></div><?php endif; ?>

    <!-- کارت‌های مدیریت بخش‌ها -->
    <h2 style="color:#4c1d95; margin-bottom:15px;">مدیریت بخش‌ها</h2>
    <div class="dashboard-cards">
        <a href="admin_grafana.php" class="dash-card grafana"><div class="icon">📊</div><h3>Grafana</h3></a>
        <a href="admin_portal.php" class="dash-card portal"><div class="icon">🌐</div><h3>Open Portals</h3></a>
        <a href="admin_rop.php" class="dash-card rop"><div class="icon">🛡️</div><h3>ROP</h3></a>
        <a href="admin_ssh.php" class="dash-card ssh"><div class="icon">💻</div><h3>SSH - Telnet</h3></a>
    </div>

    <!-- مدیریت کاربران -->
    <div class="panel">
        <h2>مدیریت کاربران</h2>
        <form method="post" style="margin-bottom: 20px; background:#f9fafb; padding:15px; border-radius:8px; display:flex; gap:10px; flex-wrap:wrap;">
            <input type="hidden" name="add_user" value="1">
            <input type="text" name="new_username" placeholder="نام کاربری" required>
            <input type="text" name="new_password" placeholder="رمز عبور" required>
            <select name="new_role">
                <option value="user">کاربر عادی</option>
                <option value="admin">ادمین</option>
            </select>
            <button type="submit">+ افزودن کاربر</button>
        </form>
        <table>
            <tr><th>ID</th><th>نام کاربری</th><th>رمز عبور</th><th>نقش</th><th>عملیات</th></tr>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><?= e($u['username']) ?></td>
                <td style="color:#dc2626; direction:ltr; text-align:left;"><?= e($u['password']) ?></td>
                <td><?= $u['role'] == 'admin' ? 'ادمین' : 'کاربر' ?></td>
                <td>
                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                        <a href="admin.php?delete_user=<?= $u['id'] ?>" class="btn-del" onclick="return confirm('حذف شود؟')">حذف</a>
                    <?php else: ?>
                        <span style="color:#9ca3af; font-size:11px;">(خودتان)</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- لاگ‌ها -->
    <div class="panel">
        <h2>📋 لاگ فعالیت‌های کاربران (۵۰ مورد آخر)</h2>
        <table>
            <tr><th>کاربر</th><th>عملیات</th><th>زمان</th></tr>
            <?php foreach ($logs as $log): ?>
            <tr>
                <td><strong><?= e($log['username'] ?? 'حذف شده') ?></strong></td>
                <td><?= e($log['action']) ?></td>
                <td style="font-size:11px; color:#9ca3af;"><?= e($log['created_at']) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
</body>
</html>