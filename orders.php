<?php
/*
================== صفحه سفارش‌ها ==================
*/

require_once 'db_Version1.php';

// دریافت تمام سفارش‌ها
try {
    $stmt = $pdo->prepare('
        SELECT * FROM orders 
        ORDER BY created_at DESC
    ');
    $stmt->execute();
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    $orders = [];
    $error = 'خطا در دریافت سفارش‌ها: ' . $e->getMessage();
}

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سفارش‌ها - شیرینی‌پزی</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary-color: #f8b5b5;
            --secondary-color: #a64d79;
            --accent-color: #ff6b6b;
            --light-color: #fff5f5;
            --dark-color: #4a2c2c;
        }

        body {
            background-color: var(--light-color);
            color: var(--dark-color);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            background: linear-gradient(135deg, #fff 0%, #fff5f5 100%);
            padding: 20px 0;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-title {
            font-size: 24px;
            color: var(--secondary-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .back-btn {
            padding: 10px 20px;
            background: var(--secondary-color);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .back-btn:hover {
            background: var(--accent-color);
        }

        .orders-table {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: linear-gradient(135deg, var(--secondary-color), #8b4c8b);
            color: white;
        }

        th {
            padding: 15px;
            text-align: right;
            font-weight: 600;
        }

        tbody tr {
            border-bottom: 1px solid #eee;
            transition: background 0.3s;
        }

        tbody tr:hover {
            background: #f9f9f9;
        }

        td {
            padding: 15px;
            font-size: 14px;
        }

        .order-number {
            font-weight: 600;
            color: var(--secondary-color);
        }

        .customer-name {
            font-weight: 500;
        }

        .status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status.pending {
            background: #fff3cd;
            color: #856404;
        }

        .status.completed {
            background: #d4edda;
            color: #155724;
        }

        .status.cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .price {
            color: var(--accent-color);
            font-weight: 700;
        }

        .details-btn {
            background: var(--primary-color);
            color: var(--secondary-color);
            border: none;
            padding: 8px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 12px;
            transition: all 0.3s;
        }

        .details-btn:hover {
            background: var(--secondary-color);
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 12px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .close {
            color: #aaa;
            float: left;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .close:hover,
        .close:focus {
            color: black;
        }

        .modal h2 {
            color: var(--secondary-color);
            margin-bottom: 20px;
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 10px;
        }

        .modal-section {
            margin-bottom: 20px;
        }

        .modal-section h3 {
            color: var(--secondary-color);
            font-size: 16px;
            margin-bottom: 10px;
        }

        .modal-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }

        .modal-row strong {
            color: var(--secondary-color);
        }

        .items-list {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 8px;
        }

        .item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
        }

        .item:last-child {
            border-bottom: none;
        }

        @media (max-width: 768px) {
            table {
                font-size: 12px;
            }

            th, td {
                padding: 10px;
            }

            .modal-content {
                width: 95%;
                margin: 20% auto;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container header-content">
            <div class="header-title">
                <i class="fas fa-list"></i>
                سفارش‌های شما
            </div>
            <a href="index.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> بازگشت
            </a>
        </div>
    </header>

    <div class="container">
        <?php if (isset($error)): ?>
            <div style="background: #ffe6e6; color: #cc0000; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="orders-table">
            <?php if (empty($orders)): ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>هنوز سفارشی ثبت نشده است</h3>
                    <p>برای شروع خرید به صفحه اصلی برگردید</p>
                </div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>شماره سفارش</th>
                            <th>نام مشتری</th>
                            <th>مجموع</th>
                            <th>وضعیت</th>
                            <th>تاریخ</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td class="order-number"><?php echo htmlspecialchars($order['order_number']); ?></td>
                                <td class="customer-name"><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                <td class="price"><?php echo number_format($order['total_amount']); ?> تومان</td>
                                <td>
                                    <span class="status <?php echo strtolower($order['status']); ?>">
                                        <?php 
                                            $statusText = [
                                                'pending' => 'در انتظار',
                                                'completed' => 'تکمیل شده',
                                                'cancelled' => 'لغو شده'
                                            ];
                                            echo $statusText[strtolower($order['status'])] ?? $order['status'];
                                        ?>
                                    </span>
                                </td>
                                <td><?php echo date('Y/m/d H:i', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <button class="details-btn" onclick="showOrderDetails(<?php echo htmlspecialchars(json_encode($order)); ?>)">
                                        <i class="fas fa-eye"></i> جزئیات
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal جزئیات سفارش -->
    <div id="orderModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            
            <h2><i class="fas fa-receipt"></i> جزئیات سفارش</h2>

            <div class="modal-section">
                <h3>اطلاعات سفارش</h3>
                <div class="modal-row">
                    <span>شماره سفارش:</span>
                    <strong id="modalOrderNumber"></strong>
                </div>
                <div class="modal-row">
                    <span>وضعیت:</span>
                    <strong id="modalStatus"></strong>
                </div>
                <div class="modal-row">
                    <span>تاریخ سفارش:</span>
                    <strong id="modalDate"></strong>
                </div>
            </div>

            <div class="modal-section">
                <h3>اطلاعات مشتری</h3>
                <div class="modal-row">
                    <span>نام:</span>
                    <strong id="modalName"></strong>
                </div>
                <div class="modal-row">
                    <span>تلفن:</span>
                    <strong id="modalPhone"></strong>
                </div>
                <div class="modal-row">
                    <span>ایمیل:</span>
                    <strong id="modalEmail"></strong>
                </div>
                <div class="modal-row">
                    <span>آدرس:</span>
                    <strong id="modalAddress"></strong>
                </div>
            </div>

            <div class="modal-section">
                <h3>محصولات سفارش شده</h3>
                <div class="items-list" id="modalItems"></div>
            </div>

            <div class="modal-section">
                <div class="modal-row" style="font-weight: 700; font-size: 16px; border-top: 2px solid var(--secondary-color); padding-top: 10px;">
                    <span>مجموع نهایی:</span>
                    <strong id="modalTotal"></strong>
                </div>
            </div>

            <div class="modal-section">
                <h3>روش پرداخت</h3>
                <div class="modal-row">
                    <span>روش:</span>
                    <strong id="modalPaymentMethod"></strong>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showOrderDetails(order) {
            // پر کردن اطلاعات
            document.getElementById('modalOrderNumber').textContent = order.order_number;
            document.getElementById('modalStatus').textContent = order.status;
            document.getElementById('modalDate').textContent = new Date(order.created_at).toLocaleDateString('fa-IR');
            document.getElementById('modalName').textContent = order.customer_name;
            document.getElementById('modalPhone').textContent = order.phone;
            document.getElementById('modalEmail').textContent = order.email || '-';
            document.getElementById('modalAddress').textContent = order.address;
            document.getElementById('modalTotal').textContent = formatNumber(order.total_amount) + ' تومان';
            
            // روش پرداخت
            const paymentMethods = {
                'online': 'پرداخت آنلاین',
                'cod': 'درب منزل',
                'bank': 'انتقال بانکی'
            };
            document.getElementById('modalPaymentMethod').textContent = paymentMethods[order.payment_method] || order.payment_method;

            // نمایش اقلام
            try {
                const items = JSON.parse(order.items);
                let itemsHTML = '';
                
                items.forEach(item => {
                    itemsHTML += `
                        <div class="item">
                            <span>${item.name} × ${item.quantity}</span>
                            <span class="price">${formatNumber(item.price * item.quantity)}</span>
                        </div>
                    `;
                });
                
                document.getElementById('modalItems').innerHTML = itemsHTML;
            } catch (e) {
                document.getElementById('modalItems').innerHTML = '<p>خطا در بارگذاری اقلام</p>';
            }

            // نمایش Modal
            document.getElementById('orderModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('orderModal').style.display = 'none';
        }

        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }

        // بستن modal وقتی روی بیرون کلیک کرد
        window.onclick = function(event) {
            const modal = document.getElementById('orderModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>