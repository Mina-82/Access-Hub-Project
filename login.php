<?php
require_once 'config.php'; // اتصال به دیتابیس

$error = '';

// اگر فرم ارسال شد
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'لطفاً نام کاربری و رمز عبور را وارد کنید.';
    } else {
        // جستجوی کاربر در دیتابیس (چون رمزها ساده هستند، مستقیم چک می‌کنیم)
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? AND password = ?');
        $stmt->execute([$username, $password]);
        $user = $stmt->fetch();

        if ($user) {
            // ورود موفق: ذخیره اطلاعات در سشن
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // ثبت در جدول لاگ‌ها که ادمین بعداً ببیند
            $log_stmt = $pdo->prepare("INSERT INTO logs (user_id, action) VALUES (?, 'ورود به سیستم')");
            $log_stmt->execute([$user['id']]);

            // هدایت به صفحه اصلی
            header('Location: index.php');
            exit;
        } else {
            $error = 'نام کاربری یا رمز عبور اشتباه است.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ورود به Access Hub</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        /* پس‌زمینه گرادیان بنفش و صورتی */
        body { 
            font-family: Tahoma, sans-serif; 
            background: linear-gradient(135deg, #e0c3fc 0%, #8ec5fc 100%); /* گرادیان ملایم */
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); /* گرادیان صورتی */
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); /* گرادیان بنفش اصلی */
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
        }
        
        /* باکس سفید وسط */
        .auth-box { 
            background: #ffffff; 
            padding: 35px 30px; 
            border-radius: 16px; 
            width: 360px; 
            box-shadow: 0 10px 30px rgba(118, 75, 162, 0.3); /* سایه بنفش ملایم */
            border-top: 5px solid #d946ef; /* نوار صورتی بالای باکس */
        }
        
        /* عنوان */
        h2 { 
            text-align: center; 
            color: #6b21a8; /* رنگ بنفش تیره */
            margin-bottom: 25px; 
            font-size: 24px;
        }
        
        /* فیلدهای ورودی */
        input { 
            width: 100%; 
            padding: 12px; 
            margin: 10px 0; 
            border: 2px solid #e9d5ff; 
            border-radius: 8px; 
            font-family: inherit;
            transition: all 0.3s ease;
        }
        
        /* وقتی روی فیلد کلیک می‌کنیم */
        input:focus {
            border-color: #d946ef; /* حاشیه صورتی */
            outline: none;
            box-shadow: 0 0 8px rgba(217, 70, 239, 0.2);
        }
        
        /* دکمه */
        button { 
            width: 100%; 
            padding: 12px; 
            background: linear-gradient(135deg, #9333ea 0%, #ec4899 100%); /* گرادیان بنفش به صورتی */
            color: #fff; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            margin-top: 15px; 
            font-family: inherit;
            font-size: 16px;
            font-weight: bold;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        /* افکت هاور دکمه */
        button:hover { 
            transform: translateY(-2px); /* کمی بالا می‌پرد */
            box-shadow: 0 6px 15px rgba(236, 72, 153, 0.4); /* سایه صورتی */
        }
        
        /* پیام خطا */
        .error { 
            color: #dc2626; 
            text-align: center; 
            margin-bottom: 15px; 
            font-size: 14px; 
            background: #fee2e2;
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #fca5a5;
        }
    </style>
</head>
<body>
<div class="auth-box">
    <h2>🚀 Access Hub</h2>
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    
    <form method="post">
        <input type="text" name="username" placeholder="نام کاربری" required>
        <input type="password" name="password" placeholder="رمز عبور" required>
        <button type="submit">ورود به پنل</button>
    </form>
        <div style="text-align: center; margin-top: 20px; font-size: 13px;">
        حساب کاربری ندارید؟ <a href="register.php" style="color: #6b21a8; text-decoration: none; font-weight: bold;">ثبت‌نام کنید</a>
    </div>
</div>
</body>
</html>