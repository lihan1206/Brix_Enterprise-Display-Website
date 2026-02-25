<?php
try {
    $db = Database::getInstance()->getConnection();
    
    $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
    $pageSize = isset($_GET['pageSize']) ? min(100, max(1, intval($_GET['pageSize']))) : 10;
    $categoryId = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;
    $offset = ($page - 1) * $pageSize;
    
    $where = "WHERE n.status = 1";
    $params = [];
    
    if ($categoryId > 0) {
        $where .= " AND n.category_id = ?";
        $params[] = $categoryId;
    }
    
    // 获取总数
    $countSql = "SELECT COUNT(*) as total FROM news n $where";
    $stmt = $db->prepare($countSql);
    $stmt->execute($params);
    $total = $stmt->fetch()['total'];
    
    // 获取列表
    $sql = "SELECT n.id, n.title, n.summary, n.image, n.author, n.views, n.created_at, 
            c.name as category_name 
            FROM news n 
            LEFT JOIN news_category c ON n.category_id = c.id 
            $where 
            ORDER BY n.sort_order ASC, n.id DESC 
            LIMIT ? OFFSET ?";
    $params[] = $pageSize;
    $params[] = $offset;
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $news = $stmt->fetchAll();
    
    Response::success([
        'list' => $news,
        'total' => $total,
        'page' => $page,
        'pageSize' => $pageSize
    ]);
    
} catch (Exception $e) {
    error_log("获取新闻列表失败: " . $e->getMessage());
    Response::serverError('获取新闻列表失败');
}
