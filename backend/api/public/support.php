<?php
try {
    $db = Database::getInstance()->getConnection();
    
    $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
    $pageSize = isset($_GET['pageSize']) ? min(100, max(1, intval($_GET['pageSize']))) : 10;
    $categoryId = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;
    $offset = ($page - 1) * $pageSize;
    
    $where = "WHERE s.status = 1";
    $params = [];
    
    if ($categoryId > 0) {
        $where .= " AND s.category_id = ?";
        $params[] = $categoryId;
    }
    
    // 获取总数
    $countSql = "SELECT COUNT(*) as total FROM support s $where";
    $stmt = $db->prepare($countSql);
    $stmt->execute($params);
    $total = $stmt->fetch()['total'];
    
    // 获取列表
    $sql = "SELECT s.id, s.title, s.content, s.image, s.views, s.created_at, 
            c.name as category_name 
            FROM support s 
            LEFT JOIN support_category c ON s.category_id = c.id 
            $where 
            ORDER BY s.sort_order ASC, s.id DESC 
            LIMIT ? OFFSET ?";
    $params[] = $pageSize;
    $params[] = $offset;
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $support = $stmt->fetchAll();
    
    Response::success([
        'list' => $support,
        'total' => $total,
        'page' => $page,
        'pageSize' => $pageSize
    ]);
    
} catch (Exception $e) {
    error_log("获取技术支持列表失败: " . $e->getMessage());
    Response::serverError('获取技术支持列表失败');
}
