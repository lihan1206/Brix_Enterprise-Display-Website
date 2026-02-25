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
            
            $where = "WHERE p.status = 1";
            $params = [];
            if ($categoryId > 0) {
                $where .= " AND p.category_id = ?";
                $params[] = $categoryId;
            }
            
            $countSql = "SELECT COUNT(*) as total FROM products p $where";
            $stmt = $db->prepare($countSql);
            $stmt->execute($params);
            $total = $stmt->fetch()['total'];
            
            $sql = "SELECT p.id, p.category_id, p.name, p.description, p.content, p.image, p.price, p.sort_order, p.status, p.views, p.created_at, c.name as category_name
                    FROM products p
                    LEFT JOIN product_category c ON p.category_id = c.id
                    $where
                    ORDER BY p.sort_order ASC, p.id DESC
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
            
            if (empty($input['category_id']) || empty($input['name'])) {
                Response::error('分类和名称不能为空');
            }
            
            $stmt = $db->prepare("INSERT INTO products (category_id, name, description, content, image, price, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                intval($input['category_id']),
                $input['name'],
                $input['description'] ?? '',
                $input['content'] ?? '',
                $input['image'] ?? '',
                isset($input['price']) ? $input['price'] : null,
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
            
            $stmt = $db->prepare("UPDATE products SET category_id = ?, name = ?, description = ?, content = ?, image = ?, price = ?, sort_order = ?, status = ? WHERE id = ?");
            $stmt->execute([
                intval($input['category_id'] ?? 0),
                $input['name'] ?? '',
                $input['description'] ?? '',
                $input['content'] ?? '',
                $input['image'] ?? '',
                isset($input['price']) ? $input['price'] : null,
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
            
            $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$id]);
            
            Response::success(null, '删除成功');
            break;
            
        default:
            Response::error('不支持的请求方法');
    }
    
} catch (Exception $e) {
    error_log("产品管理失败: " . $e->getMessage());
    Response::serverError('操作失败');
}
