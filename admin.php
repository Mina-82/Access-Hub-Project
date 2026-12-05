<?php
require_once 'functions.php';
require_admin(); // فقط ادمین‌ها اجازه ورود دارند

global $pdo;
$message = '';

// --- ۱. پردازش درخواست‌های حذف ---
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM items WHERE id = ?");
    $stmt->execute([$id]);
    $message = "آیتم با موفقیت حذف شد.";
}

// --- ۲. پردازش درخواست‌های افزودن یا ویرایش ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_item'])) {
    $id = $_POST['id'] ?? null;
    $section = $_POST['section'];
    $title = trim($_POST['title']);
    $url = trim($_POST['url'] ?? '');
    $ip = trim($_POST['ip_address'] ?? '');
    $ssh_user = trim($_POST['ssh_username'] ?? '');
    $ssh_pass = trim($_POST['ssh_password'] ?? '');

    if ($id) {
        // ویرایش
        $stmt = $pdo->prepare("UPDATE items SET section=?, title=?, url=?, ip_address=?, ssh_username=?, ssh_password=? WHERE id=?");
        $stmt->execute([$section, $title, $url, $ip, $ssh_user, $ssh_pass, $id]);
        $message = "آیتم با موفقیت ویرایش شد.";
    } else {
        // افزودن جدید
        $stmt = $pdo->prepare("INSERT INTO items (section, title, url, ip_address, ssh_username, ssh_password) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$section, $title, $url, $ip, $ssh_user, $ssh_pass]);
        $message = "آیتم جدید با موفقیت اضافه شد.";
    }
}

// --- ۳. پردازش افزودن کاربر جدید ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $new_user = trim($_POST['new_username']);
    $new_pass = trim($_POST['new_password']);
    $new_role = $_POST['new_role'];
    
    // چک کردن اینکه تکراری نباشد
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

// --- ۴. پردازش حذف کاربر ---
if (isset($_GET['delete_user'])) {
    $uid = (int)$_GET['delete_user'];
    if ($uid !== $_SESSION['user_id']) { // ادمین خودش را حذف نکند
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$uid]);
        $message = "کاربر با موفقیت حذف شد.";
    }
}

// --- دریافت داده‌ها برای نمایش ---
$items = $pdo->query("SELECT * FROM items ORDER BY section, id DESC")->fetchAll();
$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
$logs = $pdo->query("SELECT logs.*, users.username FROM logs LEFT JOIN users ON logs.user_id = users.id ORDER BY logs.id DESC LIMIT 50")->fetchAll();

// اگر درخواست ویرایش داریم، اطلاعات آن آیتم را بیاور
$edit_item = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit_item = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>پنل مدیریت - Access Hub</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Tahoma, sans-serif; background: #f8f5ff; color: #333; }
        
        .topbar { background: linear-gradient(135deg, #764ba2 0%, #667eea 100%); color: #fff; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .topbar h1 { font-size: 22px; }
        .topbar a { color: #fff; text-decoration: none; background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 6px; }
        
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .msg { background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: bold; }
        
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        
        .panel { background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .panel h2 { font-size: 18px; color: #4c1d95; margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { padding: 10px; text-align: right; border-bottom: 1px solid #eee; }
        th { background: #f9fafb; color: #4b5563; }
        
        input, select { width: 100%; padding: 8px; margin: 5px 0; border: 1px solid #ccc; border-radius: 6px; font-family: inherit; }
        button { background: #9333ea; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-family: inherit; margin-top: 10px; }
        button:hover { background: #7e22ce; }
        
        .btn-edit { color: #2563eb; text-decoration: none; font-weight: bold; margin-left: 10px;}
        .btn-del { color: #dc2626; text-decoration: none; font-weight: bold; }
        
        .form-row { display: flex; gap: 10px; margin-bottom: 10px; }
        .form-row > div { flex: 1; }
        
        .log-action { color: #6b7280; }
        .log-time { font-size: 11px; color: #9ca3af; }
    </style>
</head>
<body>

<div class="topbar">
    <h1>⚙️ پنل مدیریت Access Hub</h1>
    <a href="index.php">بازگشت به صفحه اصلی</a>
</div>

<div class="container">
    <?php if ($message): ?>
        <div class="msg"><?= e($message) ?></div>
    <?php endif; ?>

    <div class="grid-2">
        <!-- ستون راست: مدیریت آیتم‌ها (لینک‌ها و سرورها) -->
        <div>
            <div class="panel">
                <h2><?= $edit_item ? 'ویرایش آیتم' : 'افزودن آیتم جدید' ?></h2>
                <form method="post">
                    <input type="hidden" name="save_item" value="1">
                    <?php if ($edit_item): ?>
                        <input type="hidden" name="id" value="<?= $edit_item['id'] ?>">
                    <?php endif; ?>
                    
                    <label>بخش:</label>
                    <select name="section" required>
                        <option value="grafana" <?= ($edit_item && $edit_item['section']=='grafana')?'selected':'' ?>>Grafana</option>
                        <option value="portal" <?= ($edit_item && $edit_item['section']=='portal')?'selected':'' ?>>Open Portals</option>
                        <option value="rop" <?= ($edit_item && $edit_item['section']=='rop')?'selected':'' ?>>ROP (Remote Desktop)</option>
                        <option value="ssh" <?= ($edit_item && $edit_item['section']=='ssh')?'selected':'' ?>>SSH - Telnet</option>
                    </select>
                    
                    <label>عنوان (مثلاً Portal 1):</label>
                    <input type="text" name="title" value="<?= $edit_item ? e($edit_item['title']) : '' ?>" required>
                    
                    <label>لینک (URL) - برای Grafana و Portal:</label>
                    <input type="text" name="url" value="<?= $edit_item ? e($edit_item['url']) : '' ?>">
                    
                    <label>آی‌پی - برای سرورها:</label>
                    <input type="text" name="ip_address" value="<?= $edit_item ? e($edit_item['ip_address']) : '' ?>">
                    
                    <label>نام کاربری SSH (اختیاری):</label>
                    <input type="text" name="ssh_username" value="<?= $edit_item ? e($edit_item['ssh_username']) : '' ?>">
                    
                    <label>رمز عبور SSH (اختیاری):</label>
                    <input type="text" name="ssh_password" value="<?= $edit_item ? e($edit_item['ssh_password']) : '' ?>">
                    
                    <button type="submit"><?= $edit_item ? 'ذخیره تغییرات' : 'افزودن' ?></button>
                    <?php if ($edit_item): ?>
                        <a href="admin.php" style="margin-right:10px; color:#666;">انصراف</a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="panel">
                <h2>مدیریت کاربران</h2>
                <form method="post" style="margin-bottom: 20px; background:#f9fafb; padding:15px; border-radius:8px;">
                    <input type="hidden" name="add_user" value="1">
                    <div class="form-row">
                        <div><input type="text" name="new_username" placeholder="نام کاربری" required></div>
                        <div><input type="text" name="new_password" placeholder="رمز عبور" required></div>
                        <div>
                            <select name="new_role">
                                <option value="user">کاربر عادی</option>
                                <option value="admin">ادمین</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" style="background:#10b981;">+ افزودن کاربر</button>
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
                                <a href="admin.php?delete_user=<?= $u['id'] ?>" class="btn-del" onclick="return confirm('کاربر حذف شود؟')">حذف</a>
                            <?php else: ?>
                                <span style="color:#9ca3af; font-size:11px;">(خودتان)</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>

        <!-- ستون چپ: مدیریت آیتم‌های موجود و لاگ‌ها -->
        <div>
            <div class="panel">
                <h2>آیتم‌های موجود</h2>
                <table>
                    <tr><th>بخش</th><th>عنوان</th><th>عملیات</th></tr>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= e($item['section']) ?></td>
                        <td><?= e($item['title']) ?></td>
                        <td>
                            <a href="admin.php?edit=<?= $item['id'] ?>" class="btn-edit">ویرایش</a>
                            <a href="admin.php?delete=<?= $item['id'] ?>" class="btn-del" onclick="return confirm('حذف شود؟')">حذف</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>

            <div class="panel">
                <h2>📋 لاگ فعالیت‌های کاربران (۵۰ مورد آخر)</h2>
                <table>
                    <tr><th>کاربر</th><th>عملیات</th><th>زمان</th></tr>
                    <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><strong><?= e($log['username'] ?? 'حذف شده') ?></strong></td>
                        <td class="log-action"><?= e($log['action']) ?></td>
                        <td class="log-time"><?= e($log['created_at']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>