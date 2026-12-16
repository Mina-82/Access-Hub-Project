<?php
require_once 'functions.php';
require_login();

global $pdo;
$stmt = $pdo->query("SELECT * FROM items ORDER BY id ASC");
$items = $stmt->fetchAll();


$sections_data = [
    'grafana' => [],
    'portal'  => [],
    'rop'     => [],
    'ssh'     => []
];

foreach ($items as $item) {
    if (isset($sections_data[$item['section']])) {
        $sections_data[$item['section']][] = $item;
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Access Hub - صفحه اصلی</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Tahoma, sans-serif; background: #f8f5ff; color: #333; }
        .topbar { background: linear-gradient(135deg, #764ba2 0%, #667eea 100%); color: #fff; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 10px rgba(118, 75, 162, 0.2); }
        .topbar h1 { font-size: 22px; }
        .topbar .user-info { display: flex; gap: 15px; align-items: center; font-size: 14px; }
        .logout-btn { background: #ec4899; color: white; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-weight: bold; transition: 0.3s; }
        .logout-btn:hover { background: #be185d; }
        
        .main-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .section-box { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-top: 6px solid; }
        .section-box.grafana { border-top-color: #f97316; }
        .section-box.portal  { border-top-color: #3b82f6; }
        .section-box.rop     { border-top-color: #8b5cf6; }
        .section-box.ssh     { border-top-color: #10b981; }
        
        .section-box h2 { font-size: 18px; margin-bottom: 15px; color: #4c1d95; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        .items-container { display: flex; flex-direction: column; gap: 10px; margin-bottom: 15px; min-height: 40px; }
        
        /* استایل آیتم‌ها */
        .item-row { display: flex; justify-content: space-between; align-items: center; background: #f9fafb; border: 1px solid #e5e7eb; padding: 10px; border-radius: 8px; }
        .item-row:hover { background: #f3f4f6; }
        .item-info { display: flex; flex-direction: column; gap: 4px; font-size: 13px; }
        .item-title { font-weight: bold; color: #4c1d95; }
        .item-detail { color: #6b7280; font-family: monospace; }
        
        .item-actions { display: flex; gap: 8px; align-items: center; }
        .visit-btn { background: #e0e7ff; color: #4338ca; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: bold; }
        .visit-btn:hover { background: #c7d2fe; }
        
        .admin-actions { display: flex; gap: 5px; }
        .admin-actions a { font-size: 12px; text-decoration: none; padding: 4px 8px; border-radius: 4px; }
        .admin-actions .edit { color: #2563eb; background: #dbeafe; }
        .admin-actions .delete { color: #dc2626; background: #fee2e2; }
        
        .add-btn { display: block; text-align: center; padding: 10px; background: #fdf4ff; color: #a21caf; border: 2px dashed #f0abfc; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 14px; transition: 0.2s; cursor: pointer; }
        .add-btn:hover { background: #fae8ff; border-color: #d946ef; }
        .empty-text { color: #9ca3af; font-size: 13px; font-style: italic; }
    </style>
</head>
<body>

<div class="topbar">
    <h1>🚀 Access Hub</h1>
    <div class="user-info">
        <span>👤 <?= e($_SESSION['username']) ?> (<?= $_SESSION['role'] === 'admin' ? 'ادمین' : 'کاربر' ?>)</span>
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="admin.php" style="color:#fff; text-decoration:underline;">پنل مدیریت</a>
        <?php endif; ?>
        <a href="logout.php" class="logout-btn">خروج</a>
    </div>
</div>

<div class="main-grid">
    <!-- ۱. Grafana -->
    <div class="section-box grafana">
        <h2>📊 Grafana</h2>
        <div class="items-container">
            <?php if (empty($sections_data['grafana'])): ?>
                <span class="empty-text">هیچ داشبوردی ثبت نشده است.</span>
            <?php else: ?>
                <?php foreach ($sections_data['grafana'] as $item): ?>
                    <div class="item-row">
                        <div class="item-info">
                            <span class="item-title"><?= e($item['title']) ?></span>
                        </div>
                        <div class="item-actions">
                            <a href="click.php?id=<?= $item['id'] ?>" target="_blank" class="visit-btn">مشاهده</a>
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                                <div class="admin-actions">
                                    <a href="admin_grafana.php?edit=<?= $item['id'] ?>" class="edit">Edit</a>
                                    <a href="admin_grafana.php?delete=<?= $item['id'] ?>" class="delete" onclick="return confirm('حذف شود؟')">Delete</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="admin_grafana.php?add=grafana" class="add-btn">+ Add Dashboard</a>
        <?php endif; ?>
    </div>

    <!-- ۲. Open Portals -->
    <div class="section-box portal">
        <h2>🌐 Open Portals</h2>
        <div class="items-container">
            <?php if (empty($sections_data['portal'])): ?>
                <span class="empty-text">هیچ پورتالی ثبت نشده است.</span>
            <?php else: ?>
                <?php foreach ($sections_data['portal'] as $item): ?>
                    <div class="item-row">
                        <div class="item-info">
                            <span class="item-title"><?= e($item['title']) ?></span>
                        </div>
                        <div class="item-actions">
                            <a href="click.php?id=<?= $item['id'] ?>" target="_blank" class="visit-btn">ورود</a>
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                                <div class="admin-actions">
                                    <a href="admin_portal.php?edit=<?= $item['id'] ?>" class="edit">Edit</a>
                                    <a href="admin_portal.php?delete=<?= $item['id'] ?>" class="delete" onclick="return confirm('حذف شود؟')">Delete</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="admin_portal.php?add=portal" class="add-btn">+ Add Portal</a>
        <?php endif; ?>
    </div>

    <!-- ۳. ROP (Remote Desktop) -->
    <div class="section-box rop">
        <h2>🛡️ ROP (Remote Desktop)</h2>
        <div class="items-container">
            <?php if (empty($sections_data['rop'])): ?>
                <span class="empty-text">هیچ سروری ثبت نشده است.</span>
            <?php else: ?>
                <?php foreach ($sections_data['rop'] as $item): ?>
                    <div class="item-row">
                        <div class="item-info">
                            <span class="item-title"><?= e($item['title']) ?></span>
                            <span class="item-detail">IP: <?= e($item['ip_address']) ?></span>
                        </div>
                        <div class="item-actions">
                            <a href="click.php?id=<?= $item['id'] ?>" target="_blank" class="visit-btn">اتصال</a>
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                                <div class="admin-actions">
                                    <a href="admin_rop.php?edit=<?= $item['id'] ?>" class="edit">Edit</a>
                                    <a href="admin_rop.php?delete=<?= $item['id'] ?>" class="delete" onclick="return confirm('حذف شود؟')">Delete</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="admin_rop.php?add=rop" class="add-btn">+ Add Server</a>
        <?php endif; ?>
    </div>

    <!-- ۴. SSH - Telnet -->
    <div class="section-box ssh">
        <h2>💻 SSH - Telnet</h2>
        <div class="items-container">
            <?php if (empty($sections_data['ssh'])): ?>
                <span class="empty-text">هیچ سروری ثبت نشده است.</span>
            <?php else: ?>
                <?php foreach ($sections_data['ssh'] as $item): ?>
                    <div class="item-row">
                        <div class="item-info">
                            <span class="item-title"><?= e($item['title']) ?></span>
                            <span class="item-detail">IP: <?= e($item['ip_address']) ?> | User: <?= e($item['ssh_username']) ?> | Pass: <?= e($item['ssh_password']) ?></span>
                        </div>
                        <div class="item-actions">
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                                <div class="admin-actions">
                                    <a href="click.php?id=<?= $item['id'] ?>" target="_blank" class="visit-btn">اتصال</a>
                                    <a href="admin_ssh.php?edit=<?= $item['id'] ?>" class="edit">Edit</a>
                                    <a href="admin_ssh.php?delete=<?= $item['id'] ?>" class="delete" onclick="return confirm('حذف شود؟')">Delete</a>
                                    
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="admin_ssh.php?add=ssh" class="add-btn">+ Add SSH Server</a>
        <?php endif; ?>
    </div>
</div>

</body>
</html>