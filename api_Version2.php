<?php
/*
================== API Backend ==================
*/

require_once 'db_Version1.php';

header('Content-Type: application/json; charset=utf-8');

$request = $_GET['action'] ?? '';

switch($request) {
    case 'get_products':
        getProducts();
        break;
    case 'search':
        searchProducts();
        break;
    case 'add_to_cart':
        addToCart();
        break;
    case 'create_order':
        createOrder();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
}

function getProducts() {
    global $pdo;
    
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $category = isset($_GET['category']) ? sanitize_input($_GET['category']) : 'all';
    $sort = isset($_GET['sort']) ? sanitize_input($_GET['sort']) : 'all';
    
    $limit = 6;
    $offset = ($page - 1) * $limit;
    
    $query = "SELECT * FROM products WHERE 1=1";
    
    if ($category !== 'all') {
        $query .= " AND category = '$category'";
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
        
        $countStmt = $pdo->query("SELECT COUNT(*) as total FROM products");
        $total = $countStmt->fetch()['total'];
        
        echo json_encode([
            'success' => true,
            'data' => [
                'products' => $products,
                'pagination' => [
                    'currentPage' => $page,
                    'totalPages' => ceil($total / $limit),
                    'totalItems' => $total
                ]
            ]
        ]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function searchProducts() {
    global $pdo;
    
    $q = isset($_GET['q']) ? sanitize_input($_GET['q']) : '';
    
    if (empty($q)) {
        echo json_encode(['success' => false, 'message' => 'جستجو خالی است']);
        return;
    }
    
    try {
        $stmt = $pdo->prepare("
            SELECT * FROM products 
            WHERE name LIKE :q OR description LIKE :q
            LIMIT 20
        ");
        $stmt->execute([':q' => "%$q%"]);
        $results = $stmt->fetchAll();
        
        echo json_encode([
            'success' => true,
            'data' => [
                'results' => $results,
                'count' => count($results)
            ]
        ]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

function addToCart() {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['productId']) || !isset($input['quantity'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid data']);
        return;
    }
    
    echo json_encode(['success' => true, 'message' => 'Added to cart']);
}

function createOrder() {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['items']) || !isset($input['customer'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid data']);
        return;
    }
    
    echo json_encode(['success' => true, 'orderId' => uniqid()]);
}

function sanitize_input($data) {
    global $pdo;
    return $pdo->quote($data);
}
?>