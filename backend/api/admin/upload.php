<?php
if (!isset($_FILES['file'])) {
    Response::error('请选择文件');
}

$file = $_FILES['file'];

// 检查文件大小
if ($file['size'] > MAX_FILE_SIZE) {
    Response::error('文件大小不能超过5MB');
}

// 检查文件类型
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!in_array($mimeType, $allowedTypes)) {
    Response::error('只支持上传图片文件');
}

// 生成文件名
$ext = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = date('YmdHis') . '_' . uniqid() . '.' . $ext;
$uploadDir = UPLOAD_PATH . date('Y/m/');

// 创建目录
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$filepath = $uploadDir . $filename;

// 移动文件
if (move_uploaded_file($file['tmp_name'], $filepath)) {
    $url = UPLOAD_URL . date('Y/m/') . $filename;
    Response::success(['url' => $url], '上传成功');
} else {
    Response::error('上传失败');
}
