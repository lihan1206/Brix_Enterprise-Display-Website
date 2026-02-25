-- 强制使用UTF8MB4连接编码
SET NAMES utf8mb4;

-- 创建数据库
CREATE DATABASE IF NOT EXISTS `23049` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `23049`;

-- 管理员表
CREATE TABLE IF NOT EXISTS `admin_users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 关于我们
CREATE TABLE IF NOT EXISTS `about` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NOT NULL,
  `content` TEXT NOT NULL,
  `image` VARCHAR(500),
  `sort_order` INT DEFAULT 0,
  `status` TINYINT DEFAULT 1 COMMENT '1:启用 0:禁用',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 联系我们
CREATE TABLE IF NOT EXISTS `contact` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `company_name` VARCHAR(200) NOT NULL,
  `address` VARCHAR(500),
  `phone` VARCHAR(50),
  `email` VARCHAR(100),
  `wechat` VARCHAR(100),
  `qq` VARCHAR(50),
  `map_lng` DECIMAL(10, 7),
  `map_lat` DECIMAL(10, 7),
  `working_hours` VARCHAR(200),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 产品分类
CREATE TABLE IF NOT EXISTS `product_category` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `sort_order` INT DEFAULT 0,
  `status` TINYINT DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 产品中心
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT NOT NULL,
  `name` VARCHAR(200) NOT NULL,
  `description` TEXT,
  `content` TEXT,
  `image` VARCHAR(500),
  `images` TEXT COMMENT 'JSON格式存储多图',
  `price` DECIMAL(10, 2),
  `sort_order` INT DEFAULT 0,
  `status` TINYINT DEFAULT 1,
  `views` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `product_category`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 技术支持分类
CREATE TABLE IF NOT EXISTS `support_category` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `sort_order` INT DEFAULT 0,
  `status` TINYINT DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 技术支持
CREATE TABLE IF NOT EXISTS `support` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `content` TEXT NOT NULL,
  `image` VARCHAR(500),
  `sort_order` INT DEFAULT 0,
  `status` TINYINT DEFAULT 1,
  `views` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `support_category`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 新闻分类
CREATE TABLE IF NOT EXISTS `news_category` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `sort_order` INT DEFAULT 0,
  `status` TINYINT DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 新闻中心
CREATE TABLE IF NOT EXISTS `news` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT NOT NULL,
  `title` VARCHAR(200) NOT NULL,
  `summary` VARCHAR(500),
  `content` TEXT NOT NULL,
  `image` VARCHAR(500),
  `author` VARCHAR(50),
  `sort_order` INT DEFAULT 0,
  `status` TINYINT DEFAULT 1,
  `views` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`category_id`) REFERENCES `news_category`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 轮播图
CREATE TABLE IF NOT EXISTS `banners` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200),
  `image` VARCHAR(500) NOT NULL,
  `link` VARCHAR(500),
  `sort_order` INT DEFAULT 0,
  `status` TINYINT DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 网站配置
CREATE TABLE IF NOT EXISTS `site_config` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `config_key` VARCHAR(100) NOT NULL UNIQUE,
  `config_value` TEXT,
  `description` VARCHAR(200),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 插入默认管理员账号 (密码: admin123)
INSERT INTO `admin_users` (`username`, `password`) VALUES 
('admin', '$2y$10$2mMAYnzdj9bNs9.hKAl1pOyKNgAcVNRJ2OAndfJBB8FOtAuTfVrsq');

-- 插入示例数据 - 关于我们
INSERT INTO `about` (`title`, `content`, `sort_order`, `status`) VALUES 
('公司简介', '我们是一家专注于创新技术的企业，致力于为客户提供优质的产品和服务。公司成立于2015年，经过多年的发展，已经成为行业内的领先企业。我们拥有专业的技术团队和完善的服务体系，为客户创造更大的价值。', 1, 1),
('企业文化', '诚信、创新、专业、共赢是我们的核心价值观。我们始终坚持以客户为中心，以质量为生命，以创新为动力，不断追求卓越。', 2, 1),
('发展历程', '2015年公司成立\n2017年获得行业认证\n2019年业务拓展至全国\n2021年成立研发中心\n2023年获得多项专利技术', 3, 1);

-- 插入示例数据 - 联系我们
INSERT INTO `contact` (`company_name`, `address`, `phone`, `email`, `wechat`, `qq`, `working_hours`) VALUES 
('某某科技有限公司', '北京市朝阳区某某大厦10层', '400-123-4567', 'contact@example.com', 'company_wechat', '123456789', '周一至周五 9:00-18:00');

-- 插入示例数据 - 产品分类
INSERT INTO `product_category` (`name`, `description`, `sort_order`, `status`) VALUES 
('智能硬件', '各类智能硬件产品', 1, 1),
('软件系统', '企业级软件解决方案', 2, 1),
('云服务', '云计算相关服务', 3, 1);

-- 插入示例数据 - 产品
INSERT INTO `products` (`category_id`, `name`, `description`, `content`, `sort_order`, `status`) VALUES 
(1, '智能传感器A1', '高精度智能传感器，适用于工业自动化场景', '产品详细介绍：该传感器采用先进的技术，具有高精度、高稳定性的特点。广泛应用于工业自动化、智能制造等领域。', 1, 1),
(1, '智能控制器B2', '多功能智能控制器，支持多种通信协议', '产品详细介绍：支持Modbus、TCP/IP等多种通信协议，可实现远程监控和控制。', 2, 1),
(2, '企业管理系统', '一体化企业管理解决方案', '产品详细介绍：涵盖人事、财务、项目管理等多个模块，帮助企业提升管理效率。', 1, 1),
(2, '数据分析平台', '大数据分析与可视化平台', '产品详细介绍：提供强大的数据分析和可视化功能，帮助企业做出更明智的决策。', 2, 1),
(3, '云存储服务', '安全可靠的云存储解决方案', '产品详细介绍：提供高可用、高安全的云存储服务，支持多种数据备份策略。', 1, 1);

-- 插入示例数据 - 技术支持分类
INSERT INTO `support_category` (`name`, `description`, `sort_order`, `status`) VALUES 
('常见问题', '用户常见问题解答', 1, 1),
('使用教程', '产品使用教程', 2, 1),
('技术文档', '技术相关文档', 3, 1);

-- 插入示例数据 - 技术支持
INSERT INTO `support` (`category_id`, `title`, `content`, `sort_order`, `status`) VALUES 
(1, '如何注册账号？', '点击网站右上角的"注册"按钮，填写相关信息即可完成注册。注册后请及时验证邮箱。', 1, 1),
(1, '忘记密码怎么办？', '点击登录页面的"忘记密码"链接，输入注册邮箱，系统会发送重置密码的链接到您的邮箱。', 2, 1),
(2, '产品安装指南', '1. 下载安装包\n2. 解压到指定目录\n3. 运行安装程序\n4. 按照提示完成安装\n5. 重启系统', 1, 1),
(2, '快速入门教程', '本教程将帮助您快速了解产品的基本功能和使用方法。首先，请登录系统...', 2, 1),
(3, 'API接口文档', 'API接口说明：\n1. 认证方式：Bearer Token\n2. 请求格式：JSON\n3. 响应格式：JSON', 1, 1);

-- 插入示例数据 - 新闻分类
INSERT INTO `news_category` (`name`, `description`, `sort_order`, `status`) VALUES 
('公司新闻', '公司最新动态', 1, 1),
('行业资讯', '行业相关资讯', 2, 1),
('技术分享', '技术文章分享', 3, 1);

-- 插入示例数据 - 新闻
INSERT INTO `news` (`category_id`, `title`, `summary`, `content`, `author`, `sort_order`, `status`) VALUES 
(1, '公司荣获2024年度最佳创新企业奖', '在刚刚结束的行业年度盛典上，我公司凭借卓越的创新能力荣获"2024年度最佳创新企业"奖项。', '在刚刚结束的行业年度盛典上，我公司凭借卓越的创新能力和突出的市场表现，荣获"2024年度最佳创新企业"奖项。这是对我们多年来坚持技术创新、服务创新的充分肯定。未来，我们将继续秉承创新精神，为客户提供更优质的产品和服务。', '管理员', 1, 1),
(1, '新产品发布会圆满举行', '我公司新一代智能产品发布会于本月15日在北京成功举办。', '我公司新一代智能产品发布会于本月15日在北京成功举办。发布会上，我们展示了多款创新产品，获得了与会嘉宾的高度评价。这些产品将于下月正式上市，敬请期待。', '管理员', 2, 1),
(2, '行业发展趋势分析报告发布', '最新行业发展趋势分析报告显示，智能化、数字化将成为未来发展的主要方向。', '最新行业发展趋势分析报告显示，智能化、数字化将成为未来发展的主要方向。报告指出，随着5G、物联网、人工智能等技术的快速发展，行业将迎来新的变革机遇。企业需要加快数字化转型步伐，提升核心竞争力。', '行业分析师', 1, 1),
(3, '如何构建高可用的分布式系统', '本文将介绍构建高可用分布式系统的关键技术和最佳实践。', '构建高可用的分布式系统需要考虑多个方面：1. 服务拆分与微服务架构 2. 负载均衡与容错机制 3. 数据一致性保证 4. 监控与告警系统。本文将详细介绍这些关键技术点，并分享实际项目中的经验。', '技术团队', 1, 1),
(3, '前端性能优化实践指南', '分享前端性能优化的实用技巧和方法。', '前端性能优化是提升用户体验的重要手段。本文将从以下几个方面介绍优化方法：1. 资源加载优化 2. 渲染性能优化 3. 代码分割与懒加载 4. 缓存策略。通过这些优化手段，可以显著提升页面加载速度和交互体验。', '技术团队', 2, 1);

-- 插入示例数据 - 轮播图
INSERT INTO `banners` (`title`, `image`, `link`, `sort_order`, `status`) VALUES 
('欢迎访问我们的网站', 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1600&q=80', '#', 1, 1),
('创新科技，引领未来', 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1600&q=80', '#', 2, 1),
('专业服务，值得信赖', 'https://images.unsplash.com/photo-1518773553398-650c184e0bb3?auto=format&fit=crop&w=1600&q=80', '#', 3, 1);

-- 插入示例数据 - 网站配置
INSERT INTO `site_config` (`config_key`, `config_value`, `description`) VALUES 
('site_name', '某某科技有限公司', '网站名称'),
('site_keywords', '企业网站,科技公司,产品展示', '网站关键词'),
('site_description', '专注于创新技术的企业，提供优质的产品和服务', '网站描述'),
('icp_number', '京ICP备12345678号', 'ICP备案号'),
('copyright', '© 2015-2024 某某科技有限公司 版权所有', '版权信息');
 
-- 为产品设置示例图片（使用可公开访问的图片URL）
UPDATE `products` SET `image` = 'https://images.unsplash.com/photo-1518779574178-84a5a599a3aa?auto=format&fit=crop&w=1200&q=80' WHERE `name` = '智能控制器B2';
UPDATE `products` SET `image` = 'https://images.unsplash.com/photo-1517433456452-f9633a875f6f?auto=format&fit=crop&w=1200&q=80' WHERE `name` = '企业管理系统';
UPDATE `products` SET `image` = 'https://images.unsplash.com/photo-1556157382-97eda2d62296?auto=format&fit=crop&w=1200&q=80' WHERE `name` = '数据分析平台';
UPDATE `products` SET `image` = 'https://images.unsplash.com/photo-1580584128409-10e8a4e5d85e?auto=format&fit=crop&w=1200&q=80' WHERE `name` = '云存储服务';
UPDATE `products` SET `image` = 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1200&q=80' WHERE `name` = '智能传感器A1';

-- 为新闻设置示例图片
UPDATE `news` SET `image` = 'https://images.unsplash.com/photo-1515165562835-c8f3b1d9f9ca?auto=format&fit=crop&w=1200&q=80' WHERE `title` = '新产品发布会圆满举行';
UPDATE `news` SET `image` = 'https://images.unsplash.com/photo-1556157382-97eda2d62296?auto=format&fit=crop&w=1200&q=80' WHERE `title` = '行业发展趋势分析报告发布';
UPDATE `news` SET `image` = 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1200&q=80' WHERE `title` = '前端性能优化实践指南';
UPDATE `news` SET `image` = 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1200&q=80' WHERE `title` = '公司荣获2024年度最佳创新企业奖';
UPDATE `news` SET `image` = 'https://images.unsplash.com/photo-1581091054501-4d23e12ce219?auto=format&fit=crop&w=1200&q=80' WHERE `title` = '如何构建高可用的分布式系统';

-- 通过ID保证图片更新的稳定性（避免不同环境下编码导致标题匹配失败）
UPDATE `news` SET `image` = 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1200&q=80' WHERE `id` = 1;
UPDATE `news` SET `image` = 'https://images.unsplash.com/photo-1515165562835-c8f3b1d9f9ca?auto=format&fit=crop&w=1200&q=80' WHERE `id` = 2;
UPDATE `news` SET `image` = 'https://images.unsplash.com/photo-1556157382-97eda2d62296?auto=format&fit=crop&w=1200&q=80' WHERE `id` = 3;
UPDATE `news` SET `image` = 'https://images.unsplash.com/photo-1581091054501-4d23e12ce219?auto=format&fit=crop&w=1200&q=80' WHERE `id` = 4;
UPDATE `news` SET `image` = 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1200&q=80' WHERE `id` = 5;
