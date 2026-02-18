<?php
/*
================== صفحه لاگین ==================
توضیح: احراز هویت ساده ادمین
مقصد: دسترسی امن به پنل ادمین
*/

require_once 'db_Version1.php';

// ========== تنظیمات اعتبار دهی ==========
// ⚠️ در Production، این اطلاعات را از دیتابیس بارگذاری کنید
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'admin123');

// بررسی اینکه کاربر قبلاً لاگین کرده یا نه
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

// بررسی ارسال فرم
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    
    // 🔐 بررسی اعتبارات (بدون SQL Injection چون از متغیرهای ثابت استفاده می‌کنیم)
    if ($username === ADMIN_USERNAME && $password === ADMIN_PASSWORD) {
        // ✅ لاگین موفق
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        $_SESSION['login_time'] = date('Y-m-d H:i:s');
        
        // تغییر مسیر به داشبورد
        header('Location: dashboard.php');
        exit();
    } else {
        // ❌ لاگین ناموفق
        $error = 'نام کاربری یا رمز عبور اشتباه است';
    }
}

?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لاگین پنل ادمین - شیرینی‌پزی</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #a64d79 0%, #f8b5b5 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-header h1 {
            color: #a64d79;
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .login-header p {
            color: #777;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #a64d79;
        }
        
        .login-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #a64d79, #ff6b6b);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .login-btn:hover {
            transform: translateY(-2px);
        }
        
        .login-btn:active {
            transform: translateY(0);
        }
        
        .error-message {
            background: #ffe6e6;
            color: #cc0000;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-right: 4px solid #cc0000;
            display: none;
        }
        
        .error-message.show {
            display: block;
        }
        
        .login-footer {
            text-align: center;
            margin-top: 20px;
            color: #999;
            font-size: 12px;
        }
        
        /* حالت Responsive */
        @media (max-width: 480px) {
            .login-container {
                padding: 30px 20px;
            }
            
            .login-header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>🔐 پنل ادمین</h1>
            <p>فروشگاه شیرینی‌پزی</p>
        </div>
        
        <!-- نمایش پیام خطا -->
        <?php if ($error): ?>
            <div class="error-message show">
                <strong>❌ خطا:</strong> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">👤 نام کاربری</label>
                <input 
                    type="text" 
                    id="username" 
                    name="username" 
                    placeholder="نام کاربری خود را وارد کنید"
                    required 
                    autofocus
                >
            </div>
            
            <div class="form-group">
                <label for="password">🔑 رمز عبور</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="رمز عبور خود را وارد کنید"
                    required
                >
            </div>
            
            <button type="submit" class="login-btn">ورود به پنل</button>
        </form>
        
        <div class="login-footer">
            <p>📝 اطلاعات تستی:</p>
            <p>نام کاربری: <strong>admin</strong></p>
            <p>رمز عبور: <strong>admin123</strong></p>
        </div>
    </div>
</body>
</html>