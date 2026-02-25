<?php
// 数据库配置
define('DB_HOST', 'db');
define('DB_USER', 'root');
define('DB_PASS', 'phpts');
define('DB_NAME', '23049');
define('DB_CHARSET', 'utf8mb4');

// JWT密钥
define('JWT_SECRET', 'your-secret-key-change-in-production');
define('JWT_EXPIRE', 86400); // 24小时

// 上传配置
define('UPLOAD_PATH', '/var/www/html/uploads/');
define('UPLOAD_URL', '/uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// 跨域配置
define('ALLOW_ORIGIN', '*');

// 时区设置
date_default_timezone_set('Asia/Shanghai');

// 错误报告（生产环境应关闭）
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', '/var/log/php_errors.log');
ini_set('default_charset', 'UTF-8');
