<?php
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['username']) || !isset($input['password'])) {
    Response::error('用户名和密码不能为空');
}

$username = trim($input['username']);
$password = trim($input['password']);

try {
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT id, username, password FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    if (!$admin || !password_verify($password, $admin['password'])) {
        Response::error('用户名或密码错误', 401);
    }
    
    $token = JWT::encode([
        'admin_id' => $admin['id'],
        'username' => $admin['username']
    ]);
    
    Response::success([
        'token' => $token,
        'admin' => [
            'id' => $admin['id'],
            'username' => $admin['username']
        ]
    ], '登录成功');
    
} catch (Exception $e) {
    error_log("登录失败: " . $e->getMessage());
    Response::serverError('登录失败');
}
