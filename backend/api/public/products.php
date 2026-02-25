<?php
try {
    $db = Database::getInstance()->getConnection();
    
    $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
    $pageSize = isset($_GET['pageSize']) ? min(100, max(1, intval($_GET['pageSize']))) : 10;
    $categoryId = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;
    $offset = ($page - 1) * $pageSize;
    
    $where = "WHERE p.status = 1";
    $params = [];
    
    if ($categoryId > 0) {
        $where .= " AND p.category_id = ?";
        $params[] = $categoryId;
    }
    
    // 获取总数
    $countSql = "SELECT COUNT(*) as total FROM products p $where";
    $stmt = $db->prepare($countSql);
    $stmt->execute($params);
    $total = $stmt->fetch()['total'];
    
    // 获取列表
    $sql = "SELECT p.id, p.name, p.description, p.image, p.price, p.views, p.created_at, 
            c.name as category_name 
            FROM products p 
            LEFT JOIN product_category c ON p.category_id = c.id 
            $where 
            ORDER BY p.sort_order ASC, p.id DESC 
            LIMIT ? OFFSET ?";
    $params[] = $pageSize;
    $params[] = $offset;
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();
    
    Response::success([
        'list' => $products,
        'total' => $total,
        'page' => $page,
        'pageSize' => $pageSize
    ]);
    
} catch (Exception $e) {
    error_log("获取产品列表失败: " . $e->getMessage());
    Response::serverError('获取产品列表失败');
}
