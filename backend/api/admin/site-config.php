<?php
$method = $_SERVER['REQUEST_METHOD'];

try {
    $db = Database::getInstance()->getConnection();
    
    switch ($method) {
        case 'GET':
            $stmt = $db->prepare("SELECT config_key, config_value FROM site_config");
            $stmt->execute();
            $rows = $stmt->fetchAll();
            $data = [];
            foreach ($rows as $r) {
                $data[$r['config_key']] = $r['config_value'];
            }
            Response::success($data);
            break;
            
        case 'PUT':
            $input = json_decode(file_get_contents('php://input'), true);
            if (!is_array($input)) {
                Response::error('请求数据格式错误');
            }
            $db->beginTransaction();
            foreach ($input as $key => $value) {
                $stmt = $db->prepare("INSERT INTO site_config (config_key, config_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE config_value = VALUES(config_value)");
                $stmt->execute([$key, $value]);
            }
            $db->commit();
            Response::success(null, '更新成功');
            break;
            
        default:
            Response::error('不支持的请求方法');
    }
    
} catch (Exception $e) {
    if ($db && $db->inTransaction()) {
        $db->rollBack();
    }
    error_log("网站配置管理失败: " . $e->getMessage());
    Response::serverError('操作失败');
}
