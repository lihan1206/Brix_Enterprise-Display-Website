<?php
try {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT id, name, description FROM support_category WHERE status = 1 ORDER BY sort_order ASC, id ASC");
    $stmt->execute();
    $categories = $stmt->fetchAll();
    
    Response::success($categories);
    
} catch (Exception $e) {
    error_log("获取技术支持分类失败: " . $e->getMessage());
    Response::serverError('获取技术支持分类失败');
}
