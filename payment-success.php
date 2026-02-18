<?php
require_once 'db_Version1.php';
session_start();

$order_number = isset($_GET['order']) ? $_GET['order'] : '';
$ref_id = isset($_GET['ref']) ? $_GET['ref'] : '';


?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پرداخت موفق - شیرینی‌پزی</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f8b5b5, #fff5f5);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .success-box {
            background: white;
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 500px;
        }

        .success-icon {
            font-size: 80px;
            color: #00cc00;
            margin-bottom: 20px;
            animation: bounce 0.6s ease-in-out;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        h1 {
            color: #a64d79;
            margin-bottom: 15px;
            font-size: 28px;
        }

        .order-details {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: right;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
            font-size: 14px;
        }

        .detail-row strong {
            color: #a64d79;
        }

        .back-btn {
            background: linear-gradient(135deg, #a64d79, #ff6b6b);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
            transition: transform 0.2s;
        }

        .back-btn:hover {
            transform: translateY(-2px);
        }

        p {
            color: #666;
            line-height: 1.6;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="success-box">
        <div class="success-icon">✓</div>
        <h1>پرداخت موفق!</h1>
        <p>سفارش شما با موفقیت ثبت و پرداخت شد</p>

        <div class="order-details">
            <div class="detail-row">
                <span><?php echo htmlspecialchars($order_number); ?></span>
                <strong>شماره سفارش:</strong>
            </div>
            <?php if (!empty($ref_id)): ?>
                <div class="detail-row">
                    <span><?php echo htmlspecialchars($ref_id); ?></span>
                    <strong>کد پیگیری:</strong>
                </div>
            <?php endif; ?>
        </div>

        <p>ما به زودی با شما برای تحویل محصول تماس می‌گیریم</p>

        <a href="index.php" class="back-btn">بازگشت به صفحه اصلی</a>
    </div>

    <script>
        // پاک کردن سبد از localStorage
        localStorage.removeItem('cartItems');
    </script>
</body>
</html>