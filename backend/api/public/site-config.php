<?php
try {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT config_key, config_value FROM site_config");
    $stmt->execute();
    $configs = $stmt->fetchAll();
    
    $result = [];
    foreach ($configs as $config) {
        $result[$config['config_key']] = $config['config_value'];
    }
    
    Response::success($result);
    
} catch (Exception $e) {
    error_log("获取网站配置失败: " . $e->getMessage());
    Response::serverError('获取网站配置失败');
}
