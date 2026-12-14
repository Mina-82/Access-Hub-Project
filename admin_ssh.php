<?php
require_once 'functions.php';
require_admin();

global $pdo;
$message = '';
$section = 'ssh'; // بخش SSH / Telnet

// حذف آیتم
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM items WHERE id = ? AND section = ?");
    $stmt->execute([$id, $section]);
    $message = "سرور با موفقیت حذف شد.";
}

// افزودن یا ویرایش
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_item'])) {
    $id       = $_POST['id'] ?? null;
    $title    = trim($_POST['title']);
    $ip       = trim($_POST['ip_address'] ?? '');
    $ssh_user = trim($_POST['ssh_username'] ?? '');
    $ssh_pass = trim($_POST['ssh_password'] ?? '');

    if ($id) {
        $stmt = $pdo->prepare("UPDATE items SET title=?, ip_address=?, ssh_username=?, ssh_password=? WHERE id=? AND section=?");
        $stmt->execute([$title, $ip, $ssh_user, $ssh_pass, $id, $section]);
        $message = "سرور با موفقیت ویرایش شد.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO items (section, title, ip_address, ssh_username, ssh_password) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$section, $title, $ip, $ssh_user, $ssh_pass]);
        $message = "سرور جدید با موفقیت اضافه شد.";
    }
}

// دریافت آیتم‌ها
$stmt = $pdo->prepare("SELECT * FROM items WHERE section = ? ORDER BY id DESC");
$stmt->execute([$section]);
$items = $stmt->fetchAll();

// آیتم در حال ویرایش
$edit_item = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM items WHERE id = ? AND section = ?");
    $stmt->execute([(int)$_GET['edit'], $section]);
    $edit_item = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>مدیریت SSH - Telnet</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Tahoma, sans-serif; background: #f8f5ff; color: #333; }
        .topbar { background: linear-gradient(135deg, #764ba2 0%, #667eea 100%); color: #fff; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .topbar h1 { font-size: 22px; }
        .topbar a { color: #fff; text-decoration: none; background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 6px; }
        .container { max-width: 900px; margin: 30px auto; padding: 0 20px; }
        .msg { background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: bold; }
        .panel { background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 20px; border-top: 4px solid #10b981; } /* خط سبز */
        .panel h2 { font-size: 18px; color: #047857; margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px; } /* عنوان سبز */
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { padding: 10px; text-align: right; border-bottom: 1px solid #eee; }
        th { background: #f9fafb; color: #4b5563; }
        input { width: 100%; padding: 8px; margin: 5px 0; border: 1px solid #ccc; border-radius: 6px; font-family: inherit; }
        button { background: #10b981; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-family: inherit; margin-top: 10px; } /* دکمه سبز */
        button:hover { background: #059669; }
        .btn-edit { color: #2563eb; text-decoration: none; font-weight: bold; margin-left: 10px; }
        .btn-del { color: #dc2626; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
<div class="topbar">
    <h1>🛡️ مدیریت ROP (Remote Desktop)</h1>
    <div style="display:flex; gap:10px;">
        <a href="index.php" style="background: rgba(255,255,255,0.2);">🏠 صفحه اصلی</a>
        <a href="admin.php" style="background: rgba(255,255,255,0.2);">بازگشت به داشبورد</a>
    </div>
</div>
<div class="container">
    <?php if ($message): ?><div class="msg"><?= e($message) ?></div><?php endif; ?>

    <div class="panel">
        <h2><?= $edit_item ? 'ویرایش سرور' : 'افزودن سرور جدید' ?></h2>
        <form method="post">
            <input type="hidden" name="save_item" value="1">
            <?php if ($edit_item): ?><input type="hidden" name="id" value="<?= $edit_item['id'] ?>"><?php endif; ?>
            
            <label>عنوان سرور:</label>
            <input type="text" name="title" value="<?= $edit_item ? e($edit_item['title']) : '' ?>" placeholder="مثلاً Server 1" required>
            
            <label>آی‌پی (IP):</label>
            <input type="text" name="ip_address" value="<?= $edit_item ? e($edit_item['ip_address']) : '' ?>" placeholder="192.168.1.20">
            
            <label>نام کاربری SSH:</label>
            <input type="text" name="ssh_username" value="<?= $edit_item ? e($edit_item['ssh_username']) : '' ?>" placeholder="root">
            
            <label>رمز عبور SSH:</label>
            <input type="text" name="ssh_password" value="<?= $edit_item ? e($edit_item['ssh_password']) : '' ?>" placeholder="123456">
            
            <button type="submit"><?= $edit_item ? 'ذخیره تغییرات' : 'افزودن سرور' ?></button>
            <?php if ($edit_item): ?><a href="admin_ssh.php" style="margin-right:10px; color:#666;">انصراف</a><?php endif; ?>
        </form>
    </div>

    <div class="panel">
        <h2>سرورهای موجود</h2>
        <table>
            <tr><th>عنوان</th><th>آی‌پی</th><th>کاربر</th><th>رمز</th><th>عملیات</th></tr>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?= e($item['title']) ?></td>
                <td style="direction:ltr; text-align:left; font-family:monospace;"><?= e($item['ip_address']) ?></td>
                <td style="font-family:monospace;"><?= e($item['ssh_username']) ?></td>
                <td style="font-family:monospace;"><?= e($item['ssh_password']) ?></td>
                <td>
                    <a href="admin_ssh.php?edit=<?= $item['id'] ?>" class="btn-edit">ویرایش</a>
                    <a href="admin_ssh.php?delete=<?= $item['id'] ?>" class="btn-del" onclick="return confirm('حذف شود؟')">حذف</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
</body>
</html>