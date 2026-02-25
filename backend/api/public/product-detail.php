<?php
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    Response::error('参数错误');
}

try {
    $db = Database::getInstance()->getConnection();
    
    // 更新浏览量
    $stmt = $db->prepare("UPDATE products SET views = views + 1 WHERE id = ?");
    $stmt->execute([$id]);
    
    // 获取详情
    $stmt = $db->prepare("SELECT p.*, c.name as category_name 
                          FROM products p 
                          LEFT JOIN product_category c ON p.category_id = c.id 
                          WHERE p.id = ? AND p.status = 1");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    
    if (!$product) {
        Response::notFound('产品不存在');
    }
    
    Response::success($product);
    
} catch (Exception $e) {
    error_log("获取产品详情失败: " . $e->getMessage());
    Response::serverError('获取产品详情失败');
}
