<?php
/*
================== حذف محصول ==================
توضیح: حذف محصول از دیتابیس
مقصد: مدیریت محصولات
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

try {
    // 🛡️ استفاده از Prepared Statement برای حذف امن
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
    $stmt->bindParam(':id', $product_id, PDO::PARAM_INT);
    $stmt->execute();
    
    // ✅ تغییر مسیر با پیام موفقیت
    header('Location: dashboard.php?message=deleted');
    exit();
    
} catch (PDOException $e) {
    die('❌ خطا در حذف محصول: ' . $e->getMessage());
}

?>