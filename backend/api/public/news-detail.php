<?php
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    Response::error('参数错误');
}

try {
    $db = Database::getInstance()->getConnection();
    
    // 更新浏览量
    $stmt = $db->prepare("UPDATE news SET views = views + 1 WHERE id = ?");
    $stmt->execute([$id]);
    
    // 获取详情
    $stmt = $db->prepare("SELECT n.*, c.name as category_name 
                          FROM news n 
                          LEFT JOIN news_category c ON n.category_id = c.id 
                          WHERE n.id = ? AND n.status = 1");
    $stmt->execute([$id]);
    $news = $stmt->fetch();
    
    if (!$news) {
        Response::notFound('新闻不存在');
    }
    
    Response::success($news);
    
} catch (Exception $e) {
    error_log("获取新闻详情失败: " . $e->getMessage());
    Response::serverError('获取新闻详情失败');
}
