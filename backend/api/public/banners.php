<?php
try {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT id, title, image, link, sort_order FROM banners WHERE status = 1 ORDER BY sort_order ASC, id DESC");
    $stmt->execute();
    $banners = $stmt->fetchAll();
    
    Response::success($banners);
    
} catch (Exception $e) {
    error_log("获取轮播图失败: " . $e->getMessage());
    Response::serverError('获取轮播图失败');
}
