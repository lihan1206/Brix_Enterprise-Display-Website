<?php
try {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT * FROM contact ORDER BY id DESC LIMIT 1");
    $stmt->execute();
    $contact = $stmt->fetch();
    
    Response::success($contact);
    
} catch (Exception $e) {
    error_log("获取联系我们失败: " . $e->getMessage());
    Response::serverError('获取联系我们失败');
}
