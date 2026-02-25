<?php
class Response {
    public static function json($data, $code = 200, $message = 'success') {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'code' => $code,
            'message' => $message,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    public static function success($data = null, $message = '操作成功') {
        self::json($data, 200, $message);
    }
    
    public static function error($message = '操作失败', $code = 400, $data = null) {
        self::json($data, $code, $message);
    }
    
    public static function unauthorized($message = '未授权访问') {
        self::json(null, 401, $message);
    }
    
    public static function forbidden($message = '禁止访问') {
        self::json(null, 403, $message);
    }
    
    public static function notFound($message = '资源不存在') {
        self::json(null, 404, $message);
    }
    
    public static function serverError($message = '服务器错误') {
        self::json(null, 500, $message);
    }
}
