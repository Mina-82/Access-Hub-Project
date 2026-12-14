<?php
require_once 'functions.php';
require_admin();

global $pdo;
$message = '';
$section = 'grafana'; // این متغیر در هر صفحه تغییر می‌کند

// حذف آیتم
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM items WHERE id = ? AND section = ?");
    $stmt->execute([$id, $section]);
    $message = "داشبورد حذف شد.";
}

// افزودن یا ویرایش
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_item'])) {
    $id = $_POST['id'] ?? null;
    $title = trim($_POST['title']);
    $url = trim($_POST['url'] ?? '');

    if ($id) {
        $stmt = $pdo->prepare("UPDATE items SET title=?, url=? WHERE id=? AND section=?");
        $stmt->execute([$title, $url, $id, $section]);
        $message = "داشبورد ویرایش شد.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO items (section, title, url) VALUES (?, ?, ?)");
        $stmt->execute([$section, $title, $url]);
        $message = "داشبورد جدید اضافه شد.";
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
    <title>مدیریت Grafana</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Tahoma, sans-serif; background: #f8f5ff; color: #333; }
        .topbar { background: linear-gradient(135deg, #764ba2 0%, #667eea 100%); color: #fff; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .topbar h1 { font-size: 22px; }
        .topbar a { color: #fff; text-decoration: none; background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 6px; }
        .container { max-width: 900px; margin: 30px auto; padding: 0 20px; }
        .msg { background: #d1fae5; color: #065f46; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
        .panel { background: #fff; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin-bottom: 20px; border-top: 4px solid #f97316;}
        .panel h2 { font-size: 18px; color: #4c1d95; margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { padding: 10px; text-align: right; border-bottom: 1px solid #eee; }
        th { background: #f9fafb; color: #4b5563; }
        input { width: 100%; padding: 8px; margin: 5px 0; border: 1px solid #ccc; border-radius: 6px; font-family: inherit; }
        button { background: #f97316; color: #fff; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-family: inherit; margin-top: 10px; }
        .btn-edit { color: #2563eb; text-decoration: none; font-weight: bold; margin-left: 10px; }
        .btn-del { color: #dc2626; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
<div class="topbar">
    <h1>📊 مدیریت Grafana</h1>
    <div style="display:flex; gap:10px;">
        <a href="index.php" style="background: rgba(255,255,255,0.2);">🏠 صفحه اصلی</a>
        <a href="admin.php" style="background: rgba(255,255,255,0.2);">بازگشت به داشبورد</a>
    </div>
</div>
<div class="container">
    <?php if ($message): ?><div class="msg"><?= e($message) ?></div><?php endif; ?>

    <div class="panel">
        <h2><?= $edit_item ? 'ویرایش داشبورد' : 'افزودن داشبورد جدید' ?></h2>
        <form method="post">
            <input type="hidden" name="save_item" value="1">
            <?php if ($edit_item): ?><input type="hidden" name="id" value="<?= $edit_item['id'] ?>"><?php endif; ?>
            
            <label>عنوان داشبورد:</label>
            <input type="text" name="title" value="<?= $edit_item ? e($edit_item['title']) : '' ?>" placeholder="مثلاً Dashboard 1" required>
            
            <label>لینک (URL):</label>
            <input type="text" name="url" value="<?= $edit_item ? e($edit_item['url']) : '' ?>" placeholder="https://play.grafana.org">
            
            <button type="submit"><?= $edit_item ? 'ذخیره تغییرات' : 'افزودن' ?></button>
            <?php if ($edit_item): ?><a href="admin_grafana.php" style="margin-right:10px; color:#666;">انصراف</a><?php endif; ?>
        </form>
    </div>

    <div class="panel">
        <h2>داشبوردهای موجود</h2>
        <table>
            <tr><th>عنوان</th><th>لینک</th><th>عملیات</th></tr>
            <?php foreach ($items as $item): ?>
            <tr>
                <td><?= e($item['title']) ?></td>
                <td style="direction:ltr; text-align:left; font-size:11px;"><?= e($item['url']) ?></td>
                <td>
                    <a href="admin_grafana.php?edit=<?= $item['id'] ?>" class="btn-edit">ویرایش</a>
                    <a href="admin_grafana.php?delete=<?= $item['id'] ?>" class="btn-del" onclick="return confirm('حذف شود؟')">حذف</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>
</body>
</html>