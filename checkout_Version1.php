<?php
/*
================== صفحه تکمیل سفارش با درگاه پرداخت ==================
*/

require_once 'db_Version1.php';
session_start();

// 🔴 اینجا مشکل بود - cart_data در فرم دوبار دریافت نمی‌شه
// بگذار از localStorage جاوااسکریپت دریافت کنیم

$error = '';
$success = false;

// تنظیمات درگاه Zarinpal
define('ZARINPAL_MERCHANT_ID', 'xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx'); // جایگزین کن
define('ZARINPAL_URL', 'https://api.zarinpal.com/pg/v4/payment');
define('ZARINPAL_VERIFY_URL', 'https://api.zarinpal.com/pg/v4/payment/verify');
define('ZARINPAL_START_URL', 'https://www.zarinpal.com/pg/StartPay/');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    // دریافت سبد از POST
    $cartJson = isset($_POST['cart_data']) ? $_POST['cart_data'] : '[]';
    $cartData = json_decode($cartJson, true);

    $fullName = isset($_POST['fullName']) ? trim($_POST['fullName']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';
    $paymentMethod = isset($_POST['paymentMethod']) ? trim($_POST['paymentMethod']) : '';

    // بررسی سبد خالی
    if (empty($cartData)) {
        $error = 'سبد خرید خالی است!';
    } elseif (empty($fullName) || empty($phone) || empty($address)) {
        $error = 'لطفا تمام فیلد‌های الزامی را پر کنید';
    } else {
        try {
            $totalAmount = 0;
            foreach ($cartData as $item) {
                $totalAmount += (int)$item['price'] * (int)$item['quantity'];
            }

            // محاسبه تخفیف
            $originalTotal = $totalAmount;
            if ($totalAmount > 200000) {
                $totalAmount = $totalAmount - ($totalAmount * 0.20);
            }

            $orderNumber = 'ORD-' . date('YmdHis') . '-' . rand(1000, 9999);

            // ثبت سفارش در دیتابیس
            $stmt = $pdo->prepare('
                INSERT INTO orders (order_number, customer_name, phone, email, address, total_amount, items, payment_method, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ');

            $itemsJson = json_encode($cartData);

            $stmt->execute([
                $orderNumber,
                $fullName,
                $phone,
                $email,
                $address,
                (int)$totalAmount,
                $itemsJson,
                $paymentMethod,
                'pending'
            ]);

            $orderId = $pdo->lastInsertId();

            // 🟢 اگر درب منزل است
            if ($paymentMethod === 'cod') {
                $_SESSION['order_id'] = $orderId;
                $_SESSION['order_number'] = $orderNumber;
                header('Location: payment-success.php?order=' . $orderNumber . '&method=cod');
                exit;
            }

            // 🟢 اگر درگاه آنلاین است
            if ($paymentMethod === 'online') {
                $description = "سفارش شیرینی‌پزی - $orderNumber";
                $callback_url = "http://" . $_SERVER['HTTP_HOST'] . "/payment-verify.php";

                $zarinpal_data = [
                    'merchant_id' => ZARINPAL_MERCHANT_ID,
                    'amount' => (int)$totalAmount,
                    'description' => $description,
                    'email' => $email,
                    'mobile' => $phone,
                    'callback_url' => $callback_url
                ];

                $ch = curl_init();
                curl_setopt_array($ch, [
                    CURLOPT_URL => ZARINPAL_URL,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_POST => true,
                    CURLOPT_POSTFIELDS => json_encode($zarinpal_data),
                    CURLOPT_HTTPHEADER => [
                        'Content-Type: application/json',
                        'Accept: application/json'
                    ],
                    CURLOPT_TIMEOUT => 10
                ]);

                $response = curl_exec($ch);
                $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                if ($http_status === 200) {
                    $result = json_decode($response, true);

                    if (isset($result['data']['authority'])) {
                        $authority = $result['data']['authority'];
                        
                        // ذخیره authority
                        $updateStmt = $pdo->prepare('UPDATE orders SET authority = ? WHERE id = ?');
                        $updateStmt->execute([$authority, $orderId]);

                        // رفتن به درگاه
                        header('Location: ' . ZARINPAL_START_URL . $authority);
                        exit;
                    } else {
                        $error = 'خطا در اتصال به درگاه: ' . json_encode($result);
                    }
                } else {
                    $error = 'خطا در ارتباط با درگاه (HTTP ' . $http_status . ')';
                }
            }

            // 🟢 اگر انتقال بانکی است
            if ($paymentMethod === 'bank') {
                $_SESSION['order_id'] = $orderId;
                $_SESSION['order_number'] = $orderNumber;
                header('Location: payment-bank-info.php?order=' . $orderNumber);
                exit;
            }

        } catch (PDOException $e) {
            $error = 'خطا در ثبت سفارش: ' . $e->getMessage();
        }
    }
} else {
    // اگر درخواست GET است یا اولین بار، سبد را دریافت کن
    $cartData = isset($_POST['cart_data']) ? json_decode($_POST['cart_data'], true) : [];
}

// محاسبه مجموع برای نمایش
$total = 0;
$itemCount = 0;
if (!empty($cartData)) {
    foreach ($cartData as $item) {
        $total += (int)$item['price'] * (int)$item['quantity'];
        $itemCount += (int)$item['quantity'];
    }
}
$discount = $total > 200000 ? $total * 0.20 : 0;
$finalTotal = $total - $discount;
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تکمیل سفارش - شیرینی‌پزی</title>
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
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .form-container {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
        }

        .form-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .form-section h2 {
            margin-bottom: 20px;
            color: var(--secondary-color);
            font-size: 18px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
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
            border-color: var(--secondary-color);
        }

        .error-message {
            background: #ffe6e6;
            color: #cc0000;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-right: 4px solid #cc0000;
        }

        .payment-info {
            background: #e6f3ff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            color: #0066cc;
            font-size: 13px;
            border-right: 4px solid #0066cc;
        }

        .order-summary {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            height: fit-content;
            position: sticky;
            top: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        .summary-row.total {
            border-bottom: 2px solid var(--secondary-color);
            font-weight: 700;
            font-size: 16px;
            color: var(--secondary-color);
        }

        .submit-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            margin-top: 20px;
            transition: transform 0.2s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
        }

        .back-link {
            color: var(--secondary-color);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 20px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .form-container {
                grid-template-columns: 1fr;
            }

            .order-summary {
                position: static;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="cart.php" class="back-link">
            <i class="fas fa-arrow-left"></i> بازگشت به سبد خرید
        </a>

        <?php if ($error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" class="form-section">
                <h2><i class="fas fa-user"></i> اطلاعات شخصی</h2>

                <div class="form-group">
                    <label>نام و نام خانوادگی *</label>
                    <input type="text" name="fullName" required value="<?php echo isset($_POST['fullName']) ? htmlspecialchars($_POST['fullName']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label>شماره تلفن *</label>
                    <input type="tel" name="phone" required value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label>ایمیل</label>
                    <input type="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <h2 style="margin-top: 30px;"><i class="fas fa-map-marker-alt"></i> آدرس تحویل</h2>

                <div class="form-group">
                    <label>آدرس کامل *</label>
                    <textarea name="address" rows="4" required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                </div>

                <h2 style="margin-top: 30px;"><i class="fas fa-credit-card"></i> روش پرداخت</h2>

                <div class="payment-info">
                    <strong>💳 پرداخت آنلاین:</strong> شما به درگاه Zarinpal منتقل می‌شوید
                </div>

                <div class="payment-info">
                    <strong>🚚 درب منزل:</strong> پرداخت هنگام تحویل
                </div>

                <div class="payment-info">
                    <strong>🏦 انتقال بانکی:</strong> شماره حساب برای انتقال ارائه می‌شود
                </div>

                <div class="form-group">
                    <label>روش پرداخت</label>
                    <select name="paymentMethod" required>
                        <option value="online">💳 پرداخت آنلاین</option>
                        <option value="cod">🚚 درب منزل</option>
                        <option value="bank">🏦 انتقال بانکی</option>
                    </select>
                </div>

                <input type="hidden" name="place_order" value="1">
                <input type="hidden" name="cart_data" id="cartDataInput" value="">
                <button type="submit" class="submit-btn">
                    <i class="fas fa-check"></i> ثبت سفارش و پرداخت
                </button>
            </form>

            <div class="order-summary">
                <h3 style="margin-bottom: 15px; color: var(--secondary-color);">خلاصه سفارش</h3>

                <?php if (empty($cartData)): ?>
                    <p style="text-align: center; color: #999; padding: 20px;">سبد خرید خالی است</p>
                <?php else: ?>
                    <?php foreach ($cartData as $item): ?>
                        <div class="summary-row">
                            <span><?php echo htmlspecialchars($item['name']); ?> × <?php echo $item['quantity']; ?></span>
                            <span><?php echo number_format($item['price'] * $item['quantity']); ?></span>
                        </div>
                    <?php endforeach; ?>

                    <div class="summary-row">
                        <span>قیمت کل:</span>
                        <span><?php echo number_format($total); ?></span>
                    </div>

                    <?php if ($discount > 0): ?>
                        <div class="summary-row">
                            <span>تخفیف 20%:</span>
                            <span>-<?php echo number_format($discount); ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="summary-row total">
                        <span>مجموع نهایی:</span>
                        <span><?php echo number_format($finalTotal); ?> تومان</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // ارسال سبد هنگام submit
        document.querySelector('form').addEventListener('submit', function() {
            const cart = JSON.parse(localStorage.getItem('cartItems') || '[]');
            document.getElementById('cartDataInput').value = JSON.stringify(cart);
        });
    </script>
</body>
</html>