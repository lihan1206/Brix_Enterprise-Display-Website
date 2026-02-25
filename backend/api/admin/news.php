<?php
$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    $db = Database::getInstance()->getConnection();
    
    switch ($method) {
        case 'GET':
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
            
            $countSql = "SELECT COUNT(*) as total FROM news n $where";
            $stmt = $db->prepare($countSql);
            $stmt->execute($params);
            $total = $stmt->fetch()['total'];
            
            $sql = "SELECT n.id, n.category_id, n.title, n.summary, n.content, n.image, n.author, n.sort_order, n.status, n.views, n.created_at, c.name as category_name
                    FROM news n
                    LEFT JOIN news_category c ON n.category_id = c.id
                    $where
                    ORDER BY n.sort_order ASC, n.id DESC
                    LIMIT ? OFFSET ?";
            $params[] = $pageSize;
            $params[] = $offset;
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            $list = $stmt->fetchAll();
            
            Response::success([
                'list' => $list,
                'total' => $total,
                'page' => $page,
                'pageSize' => $pageSize
            ]);
            break;
            
        case 'POST':
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (empty($input['category_id']) || empty($input['title'])) {
                Response::error('分类和标题不能为空');
            }
            
            $stmt = $db->prepare("INSERT INTO news (category_id, title, summary, content, image, author, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                intval($input['category_id']),
                $input['title'],
                $input['summary'] ?? '',
                $input['content'] ?? '',
                $input['image'] ?? '',
                $input['author'] ?? '',
                $input['sort_order'] ?? 0,
                $input['status'] ?? 1
            ]);
            
            Response::success(['id' => $db->lastInsertId()], '添加成功');
            break;
            
        case 'PUT':
            if ($id <= 0) {
                Response::error('参数错误');
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            $stmt = $db->prepare("UPDATE news SET category_id = ?, title = ?, summary = ?, content = ?, image = ?, author = ?, sort_order = ?, status = ? WHERE id = ?");
            $stmt->execute([
                intval($input['category_id'] ?? 0),
                $input['title'] ?? '',
                $input['summary'] ?? '',
                $input['content'] ?? '',
                $input['image'] ?? '',
                $input['author'] ?? '',
                $input['sort_order'] ?? 0,
                $input['status'] ?? 1,
                $id
            ]);
            
            Response::success(null, '更新成功');
            break;
            
        case 'DELETE':
            if ($id <= 0) {
                Response::error('参数错误');
            }
            
            $stmt = $db->prepare("DELETE FROM news WHERE id = ?");
            $stmt->execute([$id]);
            
            Response::success(null, '删除成功');
            break;
            
        default:
            Response::error('不支持的请求方法');
    }
    
} catch (Exception $e) {
    error_log("新闻管理失败: " . $e->getMessage());
    Response::serverError('操作失败');
}
