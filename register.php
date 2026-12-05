<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm'] ?? '');

    // اعتبارسنجی ساده
    if ($username === '' || $password === '' || $confirm === '') {
        $error = 'لطفاً همه فیلدها را پر کنید.';
    } elseif (strlen($username) < 3) {
        $error = 'نام کاربری باید حداقل ۳ کاراکتر باشد.';
    } elseif (strlen($password) < 4) {
        $error = 'رمز عبور باید حداقل ۴ کاراکتر باشد.';
    } elseif ($password !== $confirm) {
        $error = 'رمز عبور و تکرار آن یکسان نیستند.';
    } else {
        // چک کردن اینکه نام کاربری تکراری نباشد
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        
        if ($check->fetch()) {
            $error = 'این نام کاربری قبلاً گرفته شده است. لطفاً نام دیگری انتخاب کنید.';
        } else {
            // ثبت کاربر جدید (به صورت ساده)
            $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'user')");
            $stmt->execute([$username, $password]);
            $success = 'ثبت‌نام با موفقیت انجام شد! <br> <a href="login.php" style="color:#6b21a8;font-weight:bold;">همین حالا وارد شوید</a>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ثبت‌نام - Access Hub</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: Tahoma, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex; justify-content: center; align-items: center; height: 100vh; 
        }
        .auth-box { 
            background: #fff; padding: 35px 30px; border-radius: 16px; width: 380px; 
            box-shadow: 0 10px 30px rgba(118, 75, 162, 0.3); 
            border-top: 5px solid #d946ef;
        }
        h2 { text-align: center; color: #6b21a8; margin-bottom: 20px; font-size: 22px; }
        input { 
            width: 100%; padding: 12px; margin: 8px 0; 
            border: 2px solid #e9d5ff; border-radius: 8px; font-family: inherit;
            transition: all 0.3s ease;
        }
        input:focus { border-color: #d946ef; outline: none; box-shadow: 0 0 8px rgba(217, 70, 239, 0.2); }
        button { 
            width: 100%; padding: 12px; 
            background: linear-gradient(135deg, #9333ea 0%, #ec4899 100%);
            color: #fff; border: none; border-radius: 8px; cursor: pointer; 
            margin-top: 15px; font-family: inherit; font-size: 16px; font-weight: bold;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        button:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(236, 72, 153, 0.4); }
        .error { 
            color: #dc2626; text-align: center; margin-bottom: 15px; 
            font-size: 13px; background: #fee2e2; padding: 8px; border-radius: 6px; 
        }
        .success { 
            color: #16a34a; text-align: center; margin-bottom: 15px; 
            font-size: 14px; background: #dcfce7; padding: 10px; border-radius: 6px; 
            line-height: 1.6;
        }
        .links { text-align: center; margin-top: 20px; font-size: 13px; }
        .links a { color: #6b21a8; text-decoration: none; font-weight: bold; }
        .links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="auth-box">
    <h2>📝 ثبت‌نام در Access Hub</h2>
    
    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="success"><?= $success ?></div>
    <?php else: ?>
        <form method="post">
            <input type="text" name="username" placeholder="نام کاربری جدید" required>
            <input type="password" name="password" placeholder="رمز عبور" required>
            <input type="password" name="confirm" placeholder="تکرار رمز عبور" required>
            <button type="submit">ثبت‌نام</button>
        </form>
    <?php endif; ?>
    
    <div class="links">
        قبلاً ثبت‌نام کرده‌اید؟ <a href="login.php">ورود به سیستم</a>
    </div>
</div>
</body>
</html>