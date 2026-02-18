<?php
/*
================== ویرایش محصول ==================
توضیح: صفحه ویرایش محصول موجود
مقصد: به‌روز‌رسانی اطلاعات محصول
*/

require_once 'db_Version1.php';

// 🔐 بررسی لاگین
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// بررسی شناسه محصول
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$product_id = (int)$_GET['id'];
$success = false;
$error = '';

try {
    // دریافت اطلاعات محصول موجود
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
    $stmt->bindParam(':id', $product_id, PDO::PARAM_INT);
    $stmt->execute();
    $product = $stmt->fetch();
    
    if (!$product) {
        header('Location: dashboard.php');
        exit();
    }
    
} catch (PDOException $e) {
    die('❌ خطا: ' . $e->getMessage());
}

// بررسی ارسال فرم
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $category = isset($_POST['category']) ? trim($_POST['category']) : '';
    $price = isset($_POST['price']) ? trim($_POST['price']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $image = isset($_POST['image']) ? trim($_POST['image']) : '';
    $date = isset($_POST['date']) ? trim($_POST['date']) : date('Y-m-d');
    
    // ✅ بررسی فیلد‌های الزامی
    if (empty($name) || empty($category) || empty($price) || empty($description)) {
        $error = 'تمام فیلد‌های الزامی را پر کنید';
    } elseif (!in_array($category, ['cake', 'cookie', 'pastry'])) {
        $error = 'دسته‌بندی نامعتبر است';
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = 'قیمت باید عدد مثبت باشد';
    } else {
        try {
            // 🛡️ استفاده از Prepared Statement
            $stmt = $pdo->prepare('
                UPDATE products 
                SET name = :name, 
                    category = :category, 
                    price = :price, 
                    description = :description, 
                    image = :image, 
                    date = :date 
                WHERE id = :id
            ');
            
            $stmt->bindParam(':name', $name, PDO::PARAM_STR);
            $stmt->bindParam(':category', $category, PDO::PARAM_STR);
            $stmt->bindParam(':price', $price, PDO::PARAM_INT);
            $stmt->bindParam(':description', $description, PDO::PARAM_STR);
            $stmt->bindParam(':image', $image, PDO::PARAM_STR);
            $stmt->bindParam(':date', $date, PDO::PARAM_STR);
            $stmt->bindParam(':id', $product_id, PDO::PARAM_INT);
            
            $stmt->execute();
            
            $success = true;
            
            // بازخوانی اطلاعات به‌روز‌شده
            $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
            $stmt->bindParam(':id', $product_id, PDO::PARAM_INT);
            $stmt->execute();
            $product = $stmt->fetch();
            
        } catch (PDOException $e) {
            $error = 'خطا در بروزرسانی محصول: ' . $e->getMessage();
        }
    }
}

?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ویرایش محصول - پنل ادمین</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            color: #333;
        }
        
        .navbar {
            background: linear-gradient(135deg, #a64d79, #ff6b6b);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .navbar h1 {
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .navbar-user {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .navbar-user p {
            font-size: 14px;
        }
        
        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid white;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
        }
        
        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: white;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            padding-top: 80px;
            overflow-y: auto;
        }
        
        .sidebar ul {
            list-style: none;
        }
        
        .sidebar li {
            border-bottom: 1px solid #eee;
        }
        
        .sidebar a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 20px;
            color: #333;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .sidebar a:hover,
        .sidebar a.active {
            background: #f8b5b5;
            color: #a64d79;
            border-right: 4px solid #a64d79;
            padding-right: 16px;
        }
        
        .main-content {
            margin-right: 250px;
            margin-top: 70px;
            padding: 30px;
        }
        
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            max-width: 600px;
        }
        
        .form-container h2 {
            margin-bottom: 25px;
            color: #a64d79;
            display: flex;
            align-items: center;
            gap: 10px;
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
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #a64d79;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        
        .submit-btn {
            flex: 1;
            padding: 12px;
            background: linear-gradient(135deg, #a64d79, #ff6b6b);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: transform 0.2s;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
        }
        
        .cancel-btn {
            flex: 1;
            padding: 12px;
            background: #ddd;
            color: #333;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }
        
        .cancel-btn:hover {
            background: #ccc;
        }
        
        .success-message {
            background: #e6ffe6;
            color: #00cc00;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-right: 4px solid #00cc00;
            display: none;
        }
        
        .success-message.show {
            display: block;
        }
        
        .error-message {
            background: #ffe6e6;
            color: #cc0000;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-right: 4px solid #cc0000;
            display: none;
        }
        
        .error-message.show {
            display: block;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }
            
            .main-content {
                margin-right: 0;
                padding: 15px;
            }
            
            .form-container {
                padding: 20px;
            }
            
            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <!-- نوار بالایی -->
    <div class="navbar">
        <h1><i class="fas fa-cupcake"></i> شیرینی‌پزی</h1>
        <div class="navbar-user">
            <p>👤 <?php echo htmlspecialchars($_SESSION['admin_username']); ?></p>
            <form method="POST" action="logout.php" style="margin: 0;">
                <button type="submit" class="logout-btn">خروج</button>
            </form>
        </div>
    </div>
    
    <!-- منو جانبی -->
    <div class="sidebar">
        <ul>
            <li><a href="dashboard.php"><i class="fas fa-chart-line"></i> داشبورد</a></li>
            <li><a href="add-product.php"><i class="fas fa-plus-circle"></i> افزودن محصول</a></li>
            <li><a href="dashboard.php#products"><i class="fas fa-list"></i> مدیریت محصولات</a></li>
        </ul>
    </div>
    
    <!-- محتوای اصلی -->
    <div class="main-content">
        <div class="form-container">
            <h2><i class="fas fa-edit"></i> ویرایش محصول</h2>
            
            <!-- نمایش پیام موفقیت -->
            <?php if ($success): ?>
                <div class="success-message show">
                    <strong>✅ موفق!</strong> محصول با موفقیت بروزرسانی شد
                    <br>
                    <a href="dashboard.php" style="color: #00cc00; margin-top: 10px; display: inline-block;">بازگشت به داشبورد</a>
                </div>
            <?php endif; ?>
            
            <!-- نمایش پیام خطا -->
            <?php if ($error): ?>
                <div class="error-message show">
                    <strong>❌ خطا:</strong> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <!-- نام محصول -->
                <div class="form-group">
                    <label for="name"><i class="fas fa-tag"></i> نام محصول *</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        required
                        value="<?php echo htmlspecialchars($product['name']); ?>"
                    >
                </div>
                
                <!-- دسته‌بندی -->
                <div class="form-group">
                    <label for="category"><i class="fas fa-folder"></i> دسته‌بندی *</label>
                    <select id="category" name="category" required>
                        <option value="cake" <?php echo ($product['category'] === 'cake') ? 'selected' : ''; ?>>
                            🎂 کیک
                        </option>
                        <option value="cookie" <?php echo ($product['category'] === 'cookie') ? 'selected' : ''; ?>>
                            🍪 کلوچه
                        </option>
                        <option value="pastry" <?php echo ($product['category'] === 'pastry') ? 'selected' : ''; ?>>
                            🥐 شیرینی
                        </option>
                    </select>
                </div>
                
                <!-- قیمت -->
                <div class="form-group">
                    <label for="price"><i class="fas fa-money-bill"></i> قیمت (تومان) *</label>
                    <input 
                        type="number" 
                        id="price" 
                        name="price" 
                        min="1"
                        required
                        value="<?php echo $product['price']; ?>"
                    >
                </div>
                
                <!-- توضیحات -->
                <div class="form-group">
                    <label for="description"><i class="fas fa-align-left"></i> توضیحات *</label>
                    <textarea 
                        id="description" 
                        name="description" 
                        required
                    ><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>
                
                <!-- لینک تصویر -->
                <div class="form-group">
                    <label for="image"><i class="fas fa-image"></i> لینک تصویر</label>
                    <input 
                        type="url" 
                        id="image" 
                        name="image" 
                        value="<?php echo htmlspecialchars($product['image']); ?>"
                    >
                </div>
                
                <!-- تاریخ -->
                <div class="form-group">
                    <label for="date"><i class="fas fa-calendar"></i> تاریخ</label>
                    <input 
                        type="date" 
                        id="date" 
                        name="date"
                        value="<?php echo $product['date']; ?>"
                    >
                </div>
                
                <!-- دکمه‌های فرم -->
                <div class="form-actions">
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-save"></i> ذخیره تغییرات
                    </button>
                    <a href="dashboard.php" class="cancel-btn">
                        <i class="fas fa-times"></i> لغو
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>