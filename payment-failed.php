<?php
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پرداخت ناموفق - شیرینی‌پزی</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #ffe6e6, #fff5f5);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .error-box {
            background: white;
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 500px;
        }

        .error-icon {
            font-size: 80px;
            color: #cc0000;
            margin-bottom: 20px;
        }

        h1 {
            color: #a64d79;
            margin-bottom: 15px;
            font-size: 28px;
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
    <div class="error-box">
        <div class="error-icon">✕</div>
        <h1>پرداخت ناموفق!</h1>
        <p>متأسفانه پرداخت شما ناموفق بود</p>
        <p>لطفاً دوباره تلاش کنید یا روش پرداخت دیگری انتخاب کنید</p>

        <a href="cart.php" class="back-btn">بازگشت به سبد خرید</a>
    </div>
</body>
</html>