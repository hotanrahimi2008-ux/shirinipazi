<?php
/*
================== داشبورد ادمین ==================
توضیح: صفحه اصلی پنل ادمین
مقصد: نمایش خلاصه و مدیریت محصولات و سفارش‌ها
*/

require_once 'db_Version1.php';

// 🔐 بررسی لاگین
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// 📊 دریافت آمار
try {
    // تعداد کل محصولات
    $stmt = $pdo->prepare('SELECT COUNT(*) as total FROM products');
    $stmt->execute();
    $total_products = $stmt->fetch()['total'];
    
    // مجموع قیمت تمام محصولات
    $stmt = $pdo->prepare('SELECT SUM(price) as total_value FROM products');
    $stmt->execute();
    $total_value = $stmt->fetch()['total_value'] ?? 0;
    
    // محصولات پربازدید
    $stmt = $pdo->prepare('SELECT COUNT(*) as total FROM products WHERE views > 100');
    $stmt->execute();
    $popular_products = $stmt->fetch()['total'];

    // تعداد سفارش‌های در انتظار
    $stmt = $pdo->prepare('SELECT COUNT(*) as total FROM orders WHERE status = "pending"');
    $stmt->execute();
    $pending_orders = $stmt->fetch()['total'];

    // مجموع فروش
    $stmt = $pdo->prepare('SELECT SUM(total_amount) as total FROM orders WHERE status = "completed"');
    $stmt->execute();
    $total_sales = $stmt->fetch()['total'] ?? 0;
    
} catch (PDOException $e) {
    die('❌ خطا: ' . $e->getMessage());
}

// دریافت محصولات اخیر (5 مورد آخر)
try {
    $stmt = $pdo->prepare('
        SELECT id, name, category, price, date 
        FROM products 
        ORDER BY date DESC 
        LIMIT 5
    ');
    $stmt->execute();
    $recent_products = $stmt->fetchAll();
} catch (PDOException $e) {
    $recent_products = [];
}

// دریافت سفارش‌های اخیر
try {
    $stmt = $pdo->prepare('
        SELECT id, order_number, customer_name, total_amount, status, created_at 
        FROM orders 
        ORDER BY created_at DESC 
        LIMIT 5
    ');
    $stmt->execute();
    $recent_orders = $stmt->fetchAll();
} catch (PDOException $e) {
    $recent_orders = [];
}

?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>داشبورد - پنل ادمین شیرینی‌پزی</title>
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
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border-top: 4px solid #a64d79;
        }
        
        .stat-card h3 {
            color: #777;
            font-size: 14px;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .stat-card .number {
            font-size: 32px;
            font-weight: bold;
            color: #a64d79;
        }
        
        .section-title {
            font-size: 22px;
            margin-bottom: 20px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            overflow-x: auto;
            margin-bottom: 30px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        table thead {
            background: #f8b5b5;
            color: #a64d79;
        }
        
        table th {
            padding: 15px;
            text-align: right;
            font-weight: 600;
        }
        
        table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        table tbody tr:hover {
            background: #f9f9f9;
        }
        
        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-cake {
            background: #ffe6e6;
            color: #cc0000;
        }
        
        .badge-cookie {
            background: #e6f7ff;
            color: #0066cc;
        }
        
        .badge-pastry {
            background: #f0e6ff;
            color: #6600cc;
        }

        .badge-pending {
            background: #fff3cd;
            color: #856404;
        }

        .badge-completed {
            background: #d4edda;
            color: #155724;
        }

        .badge-cancelled {
            background: #f8d7da;
            color: #721c24;
        }
        
        .add-product-btn {
            background: linear-gradient(135deg, #a64d79, #ff6b6b);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 600;
            transition: transform 0.2s;
            margin-bottom: 20px;
        }
        
        .add-product-btn:hover {
            transform: translateY(-2px);
        }

        .view-all-btn {
            background: #a64d79;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s;
            margin-top: 15px;
        }

        .view-all-btn:hover {
            background: #ff6b6b;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        
        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }
            
            .main-content {
                margin-right: 0;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .navbar {
                flex-direction: column;
                gap: 10px;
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
            <li><a href="dashboard.php" class="active"><i class="fas fa-chart-line"></i> داشبورد</a></li>
            <li><a href="add-product.php"><i class="fas fa-plus-circle"></i> افزودن محصول</a></li>
            <li><a href="#products"><i class="fas fa-list"></i> مدیریت محصولات</a></li>
            <li><a href="#orders"><i class="fas fa-receipt"></i> سفارش‌ها</a></li>
        </ul>
    </div>
    
    <!-- محتوای اصلی -->
    <div class="main-content">
        <h2 style="margin-bottom: 30px; color: #a64d79;">
            <i class="fas fa-home"></i> خوش‌آمدید به پنل ادمین
        </h2>
        
        <!-- کارت‌های آمار -->
        <div class="stats-grid">
            <div class="stat-card">
                <h3>📦 تعداد محصولات</h3>
                <div class="number"><?php echo $total_products; ?></div>
            </div>
            
            <div class="stat-card">
                <h3>💰 ارزش کل محصولات</h3>
                <div class="number"><?php echo number_format($total_value); ?></div>
                <p style="font-size: 12px; color: #999; margin-top: 5px;">تومان</p>
            </div>
            
            <div class="stat-card">
                <h3>⭐ محصولات پربازدید</h3>
                <div class="number"><?php echo $popular_products; ?></div>
            </div>

            <div class="stat-card">
                <h3>🚚 سفارش‌های درانتظار</h3>
                <div class="number"><?php echo $pending_orders; ?></div>
            </div>

            <div class="stat-card">
                <h3>✅ کل فروش</h3>
                <div class="number"><?php echo number_format($total_sales); ?></div>
                <p style="font-size: 12px; color: #999; margin-top: 5px;">تومان</p>
            </div>
        </div>
        
        <!-- بخش محصولات اخیر -->
        <h2 class="section-title" id="products">
            <i class="fas fa-history"></i> محصولات اخیری
        </h2>
        
        <a href="add-product.php" class="add-product-btn">
            <i class="fas fa-plus"></i> افزودن محصول جدید
        </a>
        
        <div class="table-container">
            <?php if (count($recent_products) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>نام محصول</th>
                            <th>دسته‌بندی</th>
                            <th>قیمت</th>
                            <th>تاریخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_products as $product): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $product['category']; ?>">
                                        <?php echo $product['category']; ?>
                                    </span>
                                </td>
                                <td><?php echo number_format($product['price']); ?> تومان</td>
                                <td><?php echo $product['date']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>هنوز محصولی اضافه نشده است</p>
                    <a href="add-product.php" class="add-product-btn" style="margin-top: 20px;">
                        <i class="fas fa-plus"></i> افزودن محصول
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- بخش سفارش‌های اخیر -->
        <h2 class="section-title" id="orders">
            <i class="fas fa-receipt"></i> سفارش‌های اخیری
        </h2>
        
        <div class="table-container">
            <?php if (count($recent_orders) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>شماره سفارش</th>
                            <th>نام مشتری</th>
                            <th>مبلغ</th>
                            <th>وضعیت</th>
                            <th>تاریخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_orders as $order): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($order['order_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                <td><?php echo number_format($order['total_amount']); ?> تومان</td>
                                <td>
                                    <span class="badge badge-<?php echo strtolower($order['status']); ?>">
                                        <?php 
                                            $statusText = [
                                                'pending' => 'درانتظار',
                                                'completed' => 'تکمیل شده',
                                                'cancelled' => 'لغو شده'
                                            ];
                                            echo $statusText[strtolower($order['status'])] ?? $order['status'];
                                        ?>
                                    </span>
                                </td>
                                <td><?php echo date('Y/m/d H:i', strtotime($order['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <a href="orders-list.php" class="view-all-btn">
                    <i class="fas fa-eye"></i> مشاهده تمام سفارش‌ها
                </a>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>هنوز سفارشی ثبت نشده است</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>