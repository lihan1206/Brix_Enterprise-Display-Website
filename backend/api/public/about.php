<?php
try {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT id, title, content, image, sort_order FROM about WHERE status = 1 ORDER BY sort_order ASC, id ASC");
    $stmt->execute();
    $about = $stmt->fetchAll();
    
    Response::success($about);
    
} catch (Exception $e) {
    error_log("获取关于我们失败: " . $e->getMessage());
    Response::serverError('获取关于我们失败');
}
