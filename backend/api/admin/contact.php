<?php
$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

try {
    $db = Database::getInstance()->getConnection();
    
    switch ($method) {
        case 'GET':
            $stmt = $db->prepare("SELECT * FROM contact ORDER BY id ASC LIMIT 1");
            $stmt->execute();
            $row = $stmt->fetch();
            Response::success($row);
            break;
            
        case 'PUT':
            if ($id <= 0) {
                // 如果未传 id，则更新第一条
                $stmt = $db->prepare("SELECT id FROM contact ORDER BY id ASC LIMIT 1");
                $stmt->execute();
                $found = $stmt->fetch();
                if ($found) {
                    $id = intval($found['id']);
                } else {
                    $stmt = $db->prepare("INSERT INTO contact (company_name) VALUES ('')");
                    $stmt->execute();
                    $id = $db->lastInsertId();
                }
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            $stmt = $db->prepare("UPDATE contact SET company_name = ?, address = ?, phone = ?, email = ?, wechat = ?, qq = ?, map_lng = ?, map_lat = ?, working_hours = ? WHERE id = ?");
            $stmt->execute([
                $input['company_name'] ?? '',
                $input['address'] ?? '',
                $input['phone'] ?? '',
                $input['email'] ?? '',
                $input['wechat'] ?? '',
                $input['qq'] ?? '',
                isset($input['map_lng']) ? $input['map_lng'] : null,
                isset($input['map_lat']) ? $input['map_lat'] : null,
                $input['working_hours'] ?? '',
                $id
            ]);
            
            Response::success(null, '更新成功');
            break;
            
        default:
            Response::error('不支持的请求方法');
    }
    
} catch (Exception $e) {
    error_log("联系我们管理失败: " . $e->getMessage());
    Response::serverError('操作失败');
}
