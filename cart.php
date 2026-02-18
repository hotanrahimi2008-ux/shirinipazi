<?php
/*
================== صفحه سبد خرید ==================
*/

require_once 'db_Version1.php';


?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سبد خرید - شیرینی‌پزی</title>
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
            max-width: 1000px;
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

        .cart-container {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
            margin-bottom: 30px;
        }

        .cart-items {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .cart-items h2 {
            margin-bottom: 20px;
            color: var(--secondary-color);
            font-size: 20px;
        }

        .cart-item {
            display: flex;
            gap: 15px;
            padding: 15px;
            border-bottom: 1px solid #eee;
            align-items: flex-start;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .item-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 5px;
        }

        .item-price {
            color: var(--accent-color);
            font-weight: 700;
            margin-bottom: 10px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 5px;
            margin-bottom: 10px;
        }

        .qty-btn {
            width: 30px;
            height: 30px;
            border: 1px solid #ddd;
            background: white;
            cursor: pointer;
            border-radius: 4px;
            transition: all 0.3s;
        }

        .qty-btn:hover {
            background: var(--primary-color);
            border-color: var(--secondary-color);
        }

        .qty-input {
            width: 40px;
            text-align: center;
            border: 1px solid #ddd;
            padding: 5px;
            border-radius: 4px;
        }

        .remove-btn {
            background: #ff6b6b;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s;
        }

        .remove-btn:hover {
            background: #cc0000;
        }

        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-cart i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .summary {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            height: fit-content;
            position: sticky;
            top: 100px;
        }

        .summary h3 {
            margin-bottom: 20px;
            color: var(--secondary-color);
            font-size: 18px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .summary-row.total {
            border-bottom: 2px solid var(--secondary-color);
            font-weight: 700;
            font-size: 16px;
            color: var(--secondary-color);
            padding-top: 10px;
        }

        .discount-info {
            background: #e6ffe6;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            color: #00cc00;
            font-size: 12px;
            text-align: center;
        }

        .checkout-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: transform 0.2s;
            margin-top: 10px;
        }

        .checkout-btn:hover:not(:disabled) {
            transform: translateY(-2px);
        }

        .checkout-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        @media (max-width: 768px) {
            .cart-container {
                grid-template-columns: 1fr;
            }

            .summary {
                position: static;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container header-content">
            <div class="header-title">
                <i class="fas fa-shopping-bag"></i>
                سبد خرید شما
            </div>
            <a href="index.php" class="back-btn">
                <i class="fas fa-arrow-left"></i> بازگشت
            </a>
        </div>
    </header>

    <div class="container">
        <div class="cart-container">
            <!-- لیست محصولات سبد -->
            <div class="cart-items">
                <h2>محصولات سبد خرید</h2>
                <div id="cartItemsList"></div>
            </div>

            <!-- خلاصه سفارش -->
            <div class="summary">
                <h3>خلاصه سفارش</h3>
                
                <div class="summary-row">
                    <span>تعداد محصولات:</span>
                    <span id="itemCount">0</span>
                </div>

                <div class="summary-row">
                    <span>قیمت کل:</span>
                    <span id="totalPrice">0 تومان</span>
                </div>

                <div id="discountSection" style="display: none;">
                    <div class="discount-info">
                        🎉 تخفیف 20% اعمال شد!
                    </div>
                    
                    <div class="summary-row">
                        <span>تخفیف:</span>
                        <span id="discountAmount">0 تومان</span>
                    </div>
                </div>

                <div class="summary-row total">
                    <span>مجموع نهایی:</span>
                    <span id="finalTotal">0 تومان</span>
                </div>

                <form method="POST" action="checkout_Version1.php" id="checkoutForm">
                    <input type="hidden" name="cart_data" id="cartDataInput" value="">
                    <button type="submit" class="checkout-btn" id="checkoutBtn" disabled>
                        <i class="fas fa-credit-card"></i> ادامه خرید
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // بارگذاری و نمایش سبد
        function loadCart() {
            let cart = JSON.parse(localStorage.getItem('cartItems') || '[]');
            const cartList = document.getElementById('cartItemsList');

            if (cart.length === 0) {
                cartList.innerHTML = `
                    <div class="empty-cart">
                        <i class="fas fa-inbox"></i>
                        <h3>سبد خرید شما خالی است</h3>
                        <p style="margin-top: 10px;">برای شروع خرید به صفحه اصلی برگردید</p>
                    </div>
                `;
                document.getElementById('checkoutBtn').disabled = true;
                updateSummary(cart);
                return;
            }

            let html = '';
            cart.forEach(item => {
                html += `
                    <div class="cart-item">
                        <div class="item-image">
                            <img src="${item.image}" alt="${item.name}">
                        </div>
                        <div class="item-details">
                            <div class="item-name">${item.name}</div>
                            <div class="item-price">${formatNumber(item.price)} تومان</div>
                            <div class="quantity-control">
                                <button type="button" class="qty-btn" onclick="updateQty(${item.id}, -1)">−</button>
                                <input type="number" class="qty-input" value="${item.quantity}" min="1" onchange="updateQty(${item.id}, this.value)">
                                <button type="button" class="qty-btn" onclick="updateQty(${item.id}, 1)">+</button>
                            </div>
                            <button type="button" class="remove-btn" onclick="removeItem(${item.id})">
                                <i class="fas fa-trash"></i> حذف
                            </button>
                        </div>
                    </div>
                `;
            });

            cartList.innerHTML = html;
            document.getElementById('checkoutBtn').disabled = false;
            updateSummary(cart);
        }

        // به روز رسانی مقدار
        function updateQty(id, change) {
            let cart = JSON.parse(localStorage.getItem('cartItems') || '[]');
            const item = cart.find(i => i.id === id);
            
            if (item) {
                const newQty = typeof change === 'string' ? parseInt(change) : item.quantity + change;
                item.quantity = Math.max(1, newQty);
                localStorage.setItem('cartItems', JSON.stringify(cart));
                loadCart();
            }
        }

        // حذف محصول
        function removeItem(id) {
            if (confirm('آیا می‌خواهید این محصول را حذف کنید؟')) {
                let cart = JSON.parse(localStorage.getItem('cartItems') || '[]');
                cart = cart.filter(i => i.id !== id);
                localStorage.setItem('cartItems', JSON.stringify(cart));
                loadCart();
            }
        }

        // به روز رسانی خلاصه
        function updateSummary(cart) {
            let totalItems = 0;
            let totalPrice = 0;

            cart.forEach(item => {
                totalItems += item.quantity;
                totalPrice += item.price * item.quantity;
            });

            let discount = 0;
            if (totalPrice > 200000) {
                discount = totalPrice * 0.20;
            }

            let finalTotal = totalPrice - discount;

            document.getElementById('itemCount').textContent = totalItems + ' عدد';
            document.getElementById('totalPrice').textContent = formatNumber(totalPrice) + ' تومان';
            document.getElementById('finalTotal').textContent = formatNumber(finalTotal) + ' تومان';

            if (discount > 0) {
                document.getElementById('discountSection').style.display = 'block';
                document.getElementById('discountAmount').textContent = '-' + formatNumber(discount) + ' تومان';
            } else {
                document.getElementById('discountSection').style.display = 'none';
            }

            // آپدیت input برای ارسال
            document.getElementById('cartDataInput').value = JSON.stringify(cart);
        }

        // فرمت کردن اعداد
        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }

        // بارگذاری هنگام باز شدن
        loadCart();
    </script>
</body>
</html>