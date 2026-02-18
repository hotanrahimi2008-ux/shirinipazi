CREATE DATABASE IF NOT EXISTS shirinpazi;
USE shirinpazi;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price INT NOT NULL,
    description TEXT,
    image VARCHAR(500),
    badge VARCHAR(50),
    views INT DEFAULT 0,
    date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products VALUES
(1, 'کیک شکلاتی ویژه', 'cake', 120000, 'کیک شکلاتی با تکه‌های شکلات', 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'پرفروش', 250, '2023-10-15', NOW()),
(2, 'کلوچه کشمشی', 'cookie', 45000, 'کلوچه‌های نرم با کشمش', 'https://images.unsplash.com/photo-1590080874088-eec64895b423?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'جدید', 180, '2023-10-20', NOW()),
(3, 'شیرینی تر کاراملی', 'pastry', 95000, 'شیرینی با خامه کاراملی', 'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'پربازدید', 320, '2023-10-10', NOW()),
(4, 'کیک وانیلی', 'cake', 110000, 'کیک وانیلی با میوه', 'https://images.unsplash.com/photo-1535141192574-5d4897c12636?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', NULL, 190, '2023-10-18', NOW()),
(5, 'کلوچه شکلات', 'cookie', 50000, 'کلوچه شکلاتی نرم', 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'تخفیف', 220, '2023-10-05', NOW()),
(6, 'شیرینی خشک مخلوط', 'pastry', 75000, 'شیرینی‌های سنتی', 'https://images.unsplash.com/photo-1519861531473-920034658307?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', NULL, 140, '2023-10-22', NOW()),
(7, 'کیک میوه‌ای', 'cake', 130000, 'کیک با میوه‌های فصل', 'https://images.unsplash.com/photo-1542826438-bd32f43d626f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'پربازدید', 280, '2023-10-12', NOW()),
(8, 'کلوچه نارگیلی', 'cookie', 40000, 'کلوچه نارگیلی', 'https://images.unsplash.com/photo-1612203985729-70726954388c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'ارزان', 110, '2023-10-25', NOW()),
(9, 'کیک هویج', 'cake', 105000, 'کیک هویج با گردو', 'https://images.unsplash.com/photo-1606890737304-57a1ca8a5b62?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'جدید', 200, '2023-10-08', NOW()),
(10, 'شیرینی خامه‌ای', 'pastry', 85000, 'شیرینی با خامه', 'https://images.unsplash.com/photo-1559620192-032c64bc86af?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', NULL, 170, '2023-10-14', NOW());