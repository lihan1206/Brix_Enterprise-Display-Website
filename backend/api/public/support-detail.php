<?php
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    Response::error('参数错误');
}

try {
    $db = Database::getInstance()->getConnection();
    
    // 更新浏览量
    $stmt = $db->prepare("UPDATE support SET views = views + 1 WHERE id = ?");
    $stmt->execute([$id]);
    
    // 获取详情
    $stmt = $db->prepare("SELECT s.*, c.name as category_name 
                          FROM support s 
                          LEFT JOIN support_category c ON s.category_id = c.id 
                          WHERE s.id = ? AND s.status = 1");
    $stmt->execute([$id]);
    $support = $stmt->fetch();
    
    if (!$support) {
        Response::notFound('技术支持不存在');
    }
    
    Response::success($support);
    
} catch (Exception $e) {
    error_log("获取技术支持详情失败: " . $e->getMessage());
    Response::serverError('获取技术支持详情失败');
}
