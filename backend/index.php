<?php
// 设置CORS头
header('Access-Control-Allow-Origin: ' . (defined('ALLOW_ORIGIN') ? ALLOW_ORIGIN : '*'));
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Max-Age: 86400');

// 处理OPTIONS预检请求
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// 加载配置和类文件
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Response.php';
require_once __DIR__ . '/classes/JWT.php';

// 获取请求路径和方法
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

// 移除查询字符串
$path = parse_url($requestUri, PHP_URL_PATH);
$path = str_replace('/api', '', $path);

// 路由映射
$routes = [
    // 公开接口
    'GET /banners' => 'api/public/banners.php',
    'GET /about' => 'api/public/about.php',
    'GET /contact' => 'api/public/contact.php',
    'GET /products' => 'api/public/products.php',
    'GET /products/(\d+)' => 'api/public/product-detail.php',
    'GET /product-categories' => 'api/public/product-categories.php',
    'GET /support' => 'api/public/support.php',
    'GET /support/(\d+)' => 'api/public/support-detail.php',
    'GET /support-categories' => 'api/public/support-categories.php',
    'GET /news' => 'api/public/news.php',
    'GET /news/(\d+)' => 'api/public/news-detail.php',
    'GET /news-categories' => 'api/public/news-categories.php',
    'GET /site-config' => 'api/public/site-config.php',
    
    // 管理员登录
    'POST /admin/login' => 'api/admin/login.php',
    
    // 管理员接口（需要认证）
    'GET /admin/banners' => 'api/admin/banners.php',
    'POST /admin/banners' => 'api/admin/banners.php',
    'PUT /admin/banners/(\d+)' => 'api/admin/banners.php',
    'DELETE /admin/banners/(\d+)' => 'api/admin/banners.php',
    
    'GET /admin/about' => 'api/admin/about.php',
    'POST /admin/about' => 'api/admin/about.php',
    'PUT /admin/about/(\d+)' => 'api/admin/about.php',
    'DELETE /admin/about/(\d+)' => 'api/admin/about.php',
    
    'GET /admin/contact' => 'api/admin/contact.php',
    'PUT /admin/contact/(\d+)' => 'api/admin/contact.php',
    
    'GET /admin/products' => 'api/admin/products.php',
    'POST /admin/products' => 'api/admin/products.php',
    'PUT /admin/products/(\d+)' => 'api/admin/products.php',
    'DELETE /admin/products/(\d+)' => 'api/admin/products.php',
    
    'GET /admin/product-categories' => 'api/admin/product-categories.php',
    'POST /admin/product-categories' => 'api/admin/product-categories.php',
    'PUT /admin/product-categories/(\d+)' => 'api/admin/product-categories.php',
    'DELETE /admin/product-categories/(\d+)' => 'api/admin/product-categories.php',
    
    'GET /admin/support' => 'api/admin/support.php',
    'POST /admin/support' => 'api/admin/support.php',
    'PUT /admin/support/(\d+)' => 'api/admin/support.php',
    'DELETE /admin/support/(\d+)' => 'api/admin/support.php',
    
    'GET /admin/support-categories' => 'api/admin/support-categories.php',
    'POST /admin/support-categories' => 'api/admin/support-categories.php',
    'PUT /admin/support-categories/(\d+)' => 'api/admin/support-categories.php',
    'DELETE /admin/support-categories/(\d+)' => 'api/admin/support-categories.php',
    
    'GET /admin/news' => 'api/admin/news.php',
    'POST /admin/news' => 'api/admin/news.php',
    'PUT /admin/news/(\d+)' => 'api/admin/news.php',
    'DELETE /admin/news/(\d+)' => 'api/admin/news.php',
    
    'GET /admin/news-categories' => 'api/admin/news-categories.php',
    'POST /admin/news-categories' => 'api/admin/news-categories.php',
    'PUT /admin/news-categories/(\d+)' => 'api/admin/news-categories.php',
    'DELETE /admin/news-categories/(\d+)' => 'api/admin/news-categories.php',
    
    'GET /admin/site-config' => 'api/admin/site-config.php',
    'PUT /admin/site-config' => 'api/admin/site-config.php',
    
    'POST /admin/upload' => 'api/admin/upload.php',
];

// 路由匹配
$matched = false;
foreach ($routes as $route => $file) {
    list($method, $pattern) = explode(' ', $route);
    
    if ($method !== $requestMethod) {
        continue;
    }
    
    $pattern = '#^' . $pattern . '$#';
    if (preg_match($pattern, $path, $matches)) {
        array_shift($matches);
        $_GET['id'] = $matches[0] ?? null;
        
        // 检查是否需要认证
        if (strpos($file, 'admin') !== false && strpos($file, 'login') === false) {
            $payload = JWT::verify();
            if (!$payload) {
                Response::unauthorized('请先登录');
            }
            $_SESSION['admin_id'] = $payload['admin_id'];
        }
        
        $filePath = __DIR__ . '/' . $file;
        if (file_exists($filePath)) {
            require $filePath;
            $matched = true;
            break;
        }
    }
}

if (!$matched) {
    Response::notFound('接口不存在');
}
