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
            
            $where = "WHERE s.status = 1";
            $params = [];
            if ($categoryId > 0) {
                $where .= " AND s.category_id = ?";
                $params[] = $categoryId;
            }
            
            $countSql = "SELECT COUNT(*) as total FROM support s $where";
            $stmt = $db->prepare($countSql);
            $stmt->execute($params);
            $total = $stmt->fetch()['total'];
            
            $sql = "SELECT s.id, s.category_id, s.title, s.content, s.image, s.sort_order, s.status, s.views, s.created_at, c.name as category_name
                    FROM support s
                    LEFT JOIN support_category c ON s.category_id = c.id
                    $where
                    ORDER BY s.sort_order ASC, s.id DESC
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
            
            $stmt = $db->prepare("INSERT INTO support (category_id, title, content, image, sort_order, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                intval($input['category_id']),
                $input['title'],
                $input['content'] ?? '',
                $input['image'] ?? '',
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
            
            $stmt = $db->prepare("UPDATE support SET category_id = ?, title = ?, content = ?, image = ?, sort_order = ?, status = ? WHERE id = ?");
            $stmt->execute([
                intval($input['category_id'] ?? 0),
                $input['title'] ?? '',
                $input['content'] ?? '',
                $input['image'] ?? '',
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
            
            $stmt = $db->prepare("DELETE FROM support WHERE id = ?");
            $stmt->execute([$id]);
            
            Response::success(null, '删除成功');
            break;
            
        default:
            Response::error('不支持的请求方法');
    }
    
} catch (Exception $e) {
    error_log("技术支持管理失败: " . $e->getMessage());
    Response::serverError('操作失败');
}
