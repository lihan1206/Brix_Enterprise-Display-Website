<?php
$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    $db = Database::getInstance()->getConnection();
    
    switch ($method) {
        case 'GET':
            $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
            $pageSize = isset($_GET['pageSize']) ? min(100, max(1, intval($_GET['pageSize']))) : 10;
            $offset = ($page - 1) * $pageSize;
            
            $stmt = $db->prepare("SELECT COUNT(*) as total FROM about");
            $stmt->execute();
            $total = $stmt->fetch()['total'];
            
            $stmt = $db->prepare("SELECT * FROM about ORDER BY sort_order ASC, id ASC LIMIT ? OFFSET ?");
            $stmt->execute([$pageSize, $offset]);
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
            
            $stmt = $db->prepare("INSERT INTO about (title, content, image, sort_order, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $input['title'] ?? '',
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
            
            $stmt = $db->prepare("UPDATE about SET title = ?, content = ?, image = ?, sort_order = ?, status = ? WHERE id = ?");
            $stmt->execute([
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
            
            $stmt = $db->prepare("DELETE FROM about WHERE id = ?");
            $stmt->execute([$id]);
            
            Response::success(null, '删除成功');
            break;
            
        default:
            Response::error('不支持的请求方法');
    }
    
} catch (Exception $e) {
    error_log("关于我们管理失败: " . $e->getMessage());
    Response::serverError('操作失败');
}
