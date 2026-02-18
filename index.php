<?php
/*
================== صفحه اصلی فروشگاه ==================
*/

require_once 'db_Version1.php';

if (!function_exists('sanitize_input')) {
    function sanitize_input($data) {
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
}

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$category = isset($_GET['category']) ? sanitize_input($_GET['category']) : 'all';
$sort = isset($_GET['sort']) ? sanitize_input($_GET['sort']) : 'all';
$search = isset($_GET['q']) ? sanitize_input($_GET['q']) : '';

$limit = 6;
$offset = ($page - 1) * $limit;

$query = "SELECT * FROM products WHERE 1=1";

if ($category !== 'all') {
    $query .= " AND category = '$category'";
}

if (!empty($search)) {
    $query .= " AND (name LIKE '%$search%' OR description LIKE '%$search%')";
}

switch($sort) {
    case 'popular':
        $query .= " ORDER BY views DESC";
        break;
    case 'expensive':
        $query .= " ORDER BY price DESC";
        break;
    case 'cheap':
        $query .= " ORDER BY price ASC";
        break;
    case 'new':
        $query .= " ORDER BY date DESC";
        break;
    default:
        $query .= " ORDER BY date DESC";
}

try {
    $stmt = $pdo->prepare($query . " LIMIT :limit OFFSET :offset");
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $products = $stmt->fetchAll();

    $countQuery = "SELECT COUNT(*) as total FROM products WHERE 1=1";
    if ($category !== 'all') {
        $countQuery .= " AND category = '$category'";
    }
    if (!empty($search)) {
        $countQuery .= " AND (name LIKE '%$search%' OR description LIKE '%$search%')";
    }
    
    $countStmt = $pdo->prepare($countQuery);
    $countStmt->execute();
    $total = $countStmt->fetch()['total'];
    $totalPages = ceil($total / $limit);

} catch (PDOException $e) {
    $products = [];
    $totalPages = 0;
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>شیرینی‌پزی | فروشگاه شیرینی و کیک خانگی</title>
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
            --shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            --border-radius: 12px;
            --transition: all 0.3s ease;
        }
        
        body {
            background-color: var(--light-color);
            color: var(--dark-color);
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        header {
            background: linear-gradient(135deg, #fff 0%, #fff5f5 100%);
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 15px 0;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .cart-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .cart-icon {
            position: relative;
            cursor: pointer;
            font-size: 1.8rem;
            color: var(--secondary-color);
            transition: var(--transition);
        }
        
        .cart-icon:hover {
            color: var(--accent-color);
            transform: scale(1.1);
        }
        
        .cart-count {
            position: absolute;
            top: -10px;
            left: -10px;
            background-color: var(--accent-color);
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 0.9rem;
            font-weight: bold;
        }
        
        .search-section {
            flex: 1;
            margin: 0 30px;
            max-width: 500px;
        }
        
        .search-box {
            display: flex;
            background: white;
            border: 2px solid #f0e6e6;
            border-radius: 30px;
            overflow: hidden;
            transition: var(--transition);
        }
        
        .search-box:focus-within {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(248, 181, 181, 0.2);
        }
        
        .search-box input {
            flex: 1;
            padding: 12px 20px;
            border: none;
            outline: none;
            font-size: 1rem;
            background: transparent;
        }
        
        .search-btn {
            background: var(--primary-color);
            color: var(--secondary-color);
            border: none;
            padding: 0 25px;
            cursor: pointer;
            font-size: 1.2rem;
            transition: var(--transition);
        }
        
        .search-btn:hover {
            background: var(--accent-color);
            color: white;
        }
        
        .category-nav {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .category-btn {
            padding: 10px 20px;
            background: white;
            border: 2px solid #f0e6e6;
            border-radius: 30px;
            color: var(--dark-color);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            white-space: nowrap;
            text-decoration: none;
        }
        
        .category-btn:hover, .category-btn.active {
            background: var(--secondary-color);
            color: white;
            border-color: var(--secondary-color);
        }
        
        .filters-section {
            background: white;
            padding: 20px;
            margin: 20px auto;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            padding: 10px 25px;
            background: white;
            border: 2px solid #f0e6e6;
            border-radius: 30px;
            color: var(--dark-color);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
        }
        
        .filter-btn:hover, .filter-btn.active {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .products-section {
            padding: 40px 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
        }
        
        .section-title h2 {
            color: var(--secondary-color);
            font-size: 2.2rem;
            display: inline-block;
            padding-bottom: 10px;
        }
        
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .product-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            cursor: pointer;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .product-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--accent-color);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
            z-index: 2;
        }
        
        .product-image {
            height: 220px;
            overflow: hidden;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .product-card:hover .product-image img {
            transform: scale(1.1);
        }
        
        .product-info {
            padding: 20px;
        }
        
        .product-category {
            color: var(--primary-color);
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        
        .product-name {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: var(--secondary-color);
        }
        
        .product-description {
            color: #777;
            margin-bottom: 15px;
            font-size: 0.95rem;
            line-height: 1.5;
        }
        
        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
        }
        
        .product-price {
            color: var(--accent-color);
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 40px;
        }
        
        .page-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid #f0e6e6;
            background: white;
            color: var(--dark-color);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }
        
        .page-btn:hover, .page-btn.active {
            background: var(--secondary-color);
            color: white;
            border-color: var(--secondary-color);
        }
        
        footer {
            background: linear-gradient(135deg, var(--secondary-color) 0%, #7a3661 100%);
            color: white;
            padding: 50px 0 20px;
            margin-top: 50px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .footer-column h3 {
            font-size: 1.3rem;
            margin-bottom: 20px;
            color: var(--primary-color);
        }
        
        .footer-column p, .footer-column li {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 10px;
        }
        
        .footer-links li {
            list-style: none;
            margin-bottom: 10px;
        }
        
        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: var(--transition);
        }
        
        .footer-links a:hover {
            color: var(--primary-color);
        }
        
        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }
        
        .social-icons a {
            color: white;
            background: rgba(255, 255, 255, 0.1);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }
        
        .social-icons a:hover {
            background: var(--primary-color);
            transform: translateY(-3px);
        }
        
        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
        }
        
        .notification {
            position: fixed;
            bottom: 30px;
            left: 30px;
            background: var(--secondary-color);
            color: white;
            padding: 15px 25px;
            border-radius: var(--border-radius);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 1001;
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.5s ease;
        }
        
        .notification.show {
            transform: translateY(0);
            opacity: 1;
        }
        
        .special-offer {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            padding: 30px;
            border-radius: var(--border-radius);
            margin: 40px 0;
            text-align: center;
            box-shadow: var(--shadow);
        }
        
        .special-offer h3 {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
            grid-column: 1 / -1;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s ease;
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 0;
            border-radius: var(--border-radius);
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .modal-header {
            background: linear-gradient(135deg, var(--secondary-color), #8b4c8b);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 20px;
        }

        .close {
            background: none;
            border: none;
            color: white;
            font-size: 28px;
            cursor: pointer;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .close:hover {
            color: #ddd;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-image {
            width: 100%;
            height: 250px;
            border-radius: var(--border-radius);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .modal-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .modal-info {
            margin-bottom: 20px;
        }

        .modal-info h3 {
            color: var(--secondary-color);
            font-size: 18px;
            margin-bottom: 10px;
        }

        .modal-category {
            color: var(--primary-color);
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .modal-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .modal-price {
            font-size: 24px;
            color: var(--accent-color);
            font-weight: 700;
            margin-bottom: 20px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .qty-btn {
            width: 35px;
            height: 35px;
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
            width: 50px;
            text-align: center;
            border: 1px solid #ddd;
            padding: 8px;
            border-radius: 4px;
        }

        .modal-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-add-cart {
            flex: 1;
            padding: 12px;
            background: var(--secondary-color);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-add-cart:hover {
            background: var(--accent-color);
        }

        .btn-close-modal {
            flex: 1;
            padding: 12px;
            background: #ddd;
            color: #333;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-close-modal:hover {
            background: #bbb;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease forwards;
        }

        @media (max-width: 768px) {
            .header-content {
                flex-wrap: wrap;
                gap: 15px;
            }
            
            .search-section {
                order: 3;
                margin: 15px 0 0;
                max-width: 100%;
            }
            
            .category-nav {
                order: 2;
                width: 100%;
            }
            
            .cart-section {
                order: 1;
            }

            .modal-content {
                width: 95%;
                margin: 10% auto;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container header-content">
            <div class="cart-section">
                <div class="cart-icon" onclick="goToCart()">
                    <i class="fas fa-shopping-basket"></i>
                    <span class="cart-count">0</span>
                </div>
                <span onclick="goToCart()" style="cursor: pointer;">سبد خرید</span>
            </div>
            
            <div class="search-section">
                <form class="search-box" method="GET" action="index.php">
                    <input type="hidden" name="page" value="1">
                    <input type="text" name="q" placeholder="جستجوی شیرینی مورد نظر..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="search-btn"><i class="fas fa-search"></i></button>
                </form>
            </div>
            
            <nav class="category-nav">
                <a href="?category=all" class="category-btn <?php echo ($category === 'all') ? 'active' : ''; ?>">همه محصولات</a>
                <a href="?category=cake" class="category-btn <?php echo ($category === 'cake') ? 'active' : ''; ?>">کیک</a>
                <a href="?category=cookie" class="category-btn <?php echo ($category === 'cookie') ? 'active' : ''; ?>">کلوچه</a>
                <a href="?category=pastry" class="category-btn <?php echo ($category === 'pastry') ? 'active' : ''; ?>">شیرینی</a>
            </nav>
        </div>
    </header>
    
    <section class="container">
        <div class="filters-section">
            <a href="?sort=all" class="filter-btn <?php echo ($sort === 'all') ? 'active' : ''; ?>">همه</a>
            <a href="?sort=popular" class="filter-btn <?php echo ($sort === 'popular') ? 'active' : ''; ?>">پربازدیدترین</a>
            <a href="?sort=expensive" class="filter-btn <?php echo ($sort === 'expensive') ? 'active' : ''; ?>">گرون‌ترین</a>
            <a href="?sort=cheap" class="filter-btn <?php echo ($sort === 'cheap') ? 'active' : ''; ?>">ارزان‌ترین</a>
            <a href="?sort=new" class="filter-btn <?php echo ($sort === 'new') ? 'active' : ''; ?>">جدیدترین</a>
        </div>
    </section>
    
    <section class="container">
        <div class="special-offer">
            <h3>تخفیف ویژه!</h3>
            <p>با خرید بیش از 200 هزار تومان، از 20% تخفیف بهره‌مند شوید</p>
        </div>
    </section>
    
    <section class="products-section container">
        <div class="section-title">
            <h2>
                <?php 
                if (!empty($search)) {
                    echo "نتایج جستجو: " . htmlspecialchars($search);
                } else {
                    $categories = ['all' => 'همه محصولات', 'cake' => 'کیک', 'cookie' => 'کلوچه', 'pastry' => 'شیرینی'];
                    echo $categories[$category] ?? 'محصولات';
                }
                ?>
            </h2>
        </div>
        
        <div class="products-grid">
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-card fade-in" onclick="openProductModal(<?php echo htmlspecialchars(json_encode($product)); ?>)">
                        <?php if ($product['badge']): ?>
                            <div class="product-badge"><?php echo htmlspecialchars($product['badge']); ?></div>
                        <?php endif; ?>
                        <div class="product-image">
                            <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        </div>
                        <div class="product-info">
                            <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                            <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="product-description"><?php echo htmlspecialchars(substr($product['description'], 0, 60)) . '...'; ?></p>
                            <div class="product-footer">
                                <div class="product-price"><?php echo number_format($product['price']); ?> تومان</div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h3>محصولی یافت نشد</h3>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>&category=<?php echo $category; ?>&sort=<?php echo $sort; ?>" class="page-btn <?php echo ($page === $i) ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </section>
    
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>درباره شیرینی‌پزی</h3>
                    <p>فروشگاه آنلاین شیرینی‌های خانگی با بیش از ۲۰ سال سابقه</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-telegram"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>دسترسی سریع</h3>
                    <ul class="footer-links">
                        <li><a href="#">صفحه اصلی</a></li>
                        <li><a href="#">درباره ما</a></li>
                        <li><a href="#">تماس با ما</a></li>
                        <li><a href="#">سوالات متداول</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>تماس با ما</h3>
                    <p><i class="fas fa-phone"></i> ۰۲۱-۱۲۳۴۵۶۷۸</p>
                    <p><i class="fas fa-envelope"></i> info@shirinpazi.com</p>
                    <p><i class="fas fa-clock"></i> شنبه تا پنجشنبه: ۸ صبح تا ۱۰ شب</p>
                </div>
            </div>
            <div class="copyright">
                <p>© ۱۴۰۳ کلیه حقوق برای شیرینی‌پزی محفوظ است.</p>
            </div>
        </div>
    </footer>
    
    <div class="notification" id="notification">
        <i class="fas fa-check-circle"></i>
        <span id="notification-text">محصول با موفقیت به سبد خرید اضافه شد!</span>
    </div>

    <!-- Modal جزئیات محصول -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>جزئیات محصول</h2>
                <button class="close" onclick="closeProductModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="modal-image">
                    <img id="modalImage" src="" alt="">
                </div>
                
                <div class="modal-info">
                    <div class="modal-category" id="modalCategory"></div>
                    <h3 id="modalName"></h3>
                    <div class="modal-description" id="modalDescription"></div>
                    <div class="modal-price" id="modalPrice"></div>
                </div>

                <div class="quantity-control">
                    <span>تعداد:</span>
                    <button class="qty-btn" onclick="decreaseQty()">−</button>
                    <input type="number" class="qty-input" id="quantity" value="1" min="1">
                    <button class="qty-btn" onclick="increaseQty()">+</button>
                </div>

                <div class="modal-buttons">
                    <button class="btn-add-cart" onclick="addToCartFromModal()">
                        <i class="fas fa-shopping-basket"></i> افزودن به سبد خرید
                    </button>
                    <button class="btn-close-modal" onclick="closeProductModal()">بستن</button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        let currentProduct = null;

        function loadCart() {
            const cart = JSON.parse(localStorage.getItem('cartItems') || '[]');
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            document.querySelector('.cart-count').textContent = totalItems;
        }

        function openProductModal(product) {
            currentProduct = product;
            document.getElementById('modalImage').src = product.image;
            document.getElementById('modalCategory').textContent = product.category;
            document.getElementById('modalName').textContent = product.name;
            document.getElementById('modalDescription').textContent = product.description;
            document.getElementById('modalPrice').textContent = formatNumber(product.price) + ' تومان';
            document.getElementById('quantity').value = 1;
            document.getElementById('productModal').style.display = 'block';
        }

        function closeProductModal() {
            document.getElementById('productModal').style.display = 'none';
            currentProduct = null;
        }

        function increaseQty() {
            const qty = document.getElementById('quantity');
            qty.value = parseInt(qty.value) + 1;
        }

        function decreaseQty() {
            const qty = document.getElementById('quantity');
            if (parseInt(qty.value) > 1) {
                qty.value = parseInt(qty.value) - 1;
            }
        }

        function addToCartFromModal() {
            if (!currentProduct) return;

            const quantity = parseInt(document.getElementById('quantity').value);
            addToCart(currentProduct.id, currentProduct.name, currentProduct.price, currentProduct.image, quantity);
            closeProductModal();
        }

        function addToCart(id, name, price, image, quantity = 1) {
            let cart = JSON.parse(localStorage.getItem('cartItems') || '[]');
            
            const existingItem = cart.find(item => item.id === id);
            
            if (existingItem) {
                existingItem.quantity += quantity;
            } else {
                cart.push({
                    id: id,
                    name: name,
                    price: price,
                    image: image,
                    quantity: quantity
                });
            }
            
            localStorage.setItem('cartItems', JSON.stringify(cart));
            loadCart();
            showNotification(name + ' به سبد خرید اضافه شد');
        }

        function showNotification(message) {
            const notif = document.getElementById('notification');
            document.getElementById('notification-text').textContent = message;
            notif.classList.add('show');
            setTimeout(() => notif.classList.remove('show'), 3000);
        }

        function goToCart() {
            window.location.href = 'cart.php';
        }

        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }

        window.onclick = function(event) {
            const modal = document.getElementById('productModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }

        loadCart();
    </script>
</body>
</html>