<?php
require_once 'db_Version1.php';
session_start();

define('ZARINPAL_MERCHANT_ID', 'YOUR_MERCHANT_ID_HERE');
define('ZARINPAL_VERIFY_URL', 'https://api.zarinpal.com/pg/v4/payment/verify');

// دریافت Authority از URL
$authority = isset($_GET['authority']) ? $_GET['authority'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

if (empty($authority)) {
    die('خطا: اطلاعات پرداخت ناقص است');
}

// اگر پرداخت لغو شد
if ($status !== 'OK') {
    header('Location: payment-failed.php?authority=' . $authority);
    exit;
}

// تایید پرداخت با Zarinpal
$verify_data = [
    'merchant_id' => ZARINPAL_MERCHANT_ID,
    'authority' => $authority
];

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => ZARINPAL_VERIFY_URL,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($verify_data),
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Accept: application/json'
    ],
    CURLOPT_TIMEOUT => 10
]);

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

if (isset($result['data']['code']) && $result['data']['code'] == 100) {
    // پرداخت موفق
    $ref_id = $result['data']['ref_id'];

    // یافتن سفارش و به‌روزرسانی
    try {
        $stmt = $pdo->prepare('SELECT id, order_number FROM orders WHERE authority = ?');
        $stmt->execute([$authority]);
        $order = $stmt->fetch();

        if ($order) {
            $updateStmt = $pdo->prepare('
                UPDATE orders 
                SET status = ?, ref_id = ? 
                WHERE id = ?
            ');
            $updateStmt->execute(['completed', $ref_id, $order['id']]);

            // پاک کردن سبد
            if (isset($_SESSION['cartItems'])) {
                unset($_SESSION['cartItems']);
            }

            header('Location: payment-success.php?order=' . $order['order_number'] . '&ref=' . $ref_id);
            exit;
        }
    } catch (PDOException $e) {
        die('خطا در دیتابیس');
    }
} else {
    header('Location: payment-failed.php?authority=' . $authority);
    exit;
}
?>