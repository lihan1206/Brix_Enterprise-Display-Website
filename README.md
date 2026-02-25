# 企业展示网站

一个基于PHP+MySQL+Vue3的现代化企业展示网站系统，支持PC端和移动端自适应，预留小程序对接接口。

## 🛠 技术栈

### 前端
- Vue 3 - 渐进式JavaScript框架
- Element Plus - Vue 3 UI组件库
- Vue Router - 路由管理
- Pinia - 状态管理
- Axios - HTTP客户端
- Vite - 构建工具
- Sass - CSS预处理器

### 后端
- PHP 8.2 - 服务端语言
- MySQL 8.0 - 关系型数据库
- Apache - Web服务器
- PDO - 数据库抽象层
- JWT - 身份认证

### 容器化
- Docker - 容器化平台
- Docker Compose - 容器编排工具

## ✨ 功能特性

### 前台功能
- 🏠 **首页** - 轮播图展示、公司简介、产品推荐
- 📖 **关于我们** - 公司介绍、企业文化、发展历程
- 📞 **联系我们** - 联系方式、地图定位
- 📦 **产品中心** - 产品分类、产品列表、产品详情
- 🛠 **技术支持** - 常见问题、使用教程、技术文档
- 📰 **新闻中心** - 新闻分类、新闻列表、新闻详情

### 后台功能
- 🔐 **管理员登录** - JWT身份认证
- 🎨 **轮播图管理** - 首页轮播图的增删改查
- 📝 **内容管理** - 关于我们、联系我们内容管理
- 📦 **产品管理** - 产品及分类的完整管理
- 🛠 **技术支持管理** - 技术文档及分类管理
- 📰 **新闻管理** - 新闻及分类的完整管理
- ⚙️ **网站配置** - 网站基本信息配置
- 📤 **文件上传** - 图片上传功能

### 技术特性
- ✅ 响应式设计，完美适配PC端和移动端
- ✅ RESTful API设计，预留小程序对接接口
- ✅ JWT身份认证，安全可靠
- ✅ 完全容器化部署，一键启动
- ✅ 数据库自动初始化，包含演示数据
- ✅ 图片上传功能，支持多种格式
- ✅ 优雅的错误处理和用户提示

## 🚀 快速开始

### 前置要求
- Docker Desktop 已安装并运行
- 端口 32015（前端）、8215（后端）、33015（数据库）未被占用

### 启动步骤

1. **克隆项目**
```bash
git clone <repository-url>
cd label-2015
```

2. **启动服务**
```bash
docker compose up --build
```

3. **等待启动完成**
首次启动需要下载镜像和构建，大约需要3-5分钟。看到以下日志表示启动成功：
```
enterprise_frontend  | ... Nginx started
enterprise_backend   | ... Apache started
enterprise_db        | ... MySQL ready
```

4. **访问应用**
- 前台网站: http://localhost:32015
- 后台管理: http://localhost:32015/admin/login
- 后端 API 基础地址: http://localhost:8215/api

## 🔗 服务地址

| 服务 | 地址 | 说明 |
|------|------|------|
| 前端 | http://localhost:32015 | Vue3前台页面 |
| 后台 | http://localhost:32015/admin | 管理后台 |
| 后端API | http://localhost:8215/api | RESTful API |
| 数据库 | localhost:33015 | MySQL数据库 |

## 🧪 测试账号

### 管理员账号
- 用户名: `admin`
- 密码: `admin123`

### 数据库连接
- 主机: `localhost`
- 端口: `33015`
- 用户名: `root`
- 密码: `phpts`
- 数据库: `23049`

## 📁 项目结构

```
label-2015/
├── backend/                 # PHP后端
│   ├── api/                # API接口
│   │   ├── admin/         # 管理员接口
│   │   └── public/        # 公开接口
│   ├── classes/           # 核心类
│   ├── config/            # 配置文件
│   ├── Dockerfile         # 后端Docker配置
│   └── index.php          # 入口文件
├── frontend/               # Vue3前端
│   ├── src/
│   │   ├── api/          # API请求
│   │   ├── assets/       # 静态资源
│   │   ├── components/   # 组件
│   │   ├── layouts/      # 布局
│   │   ├── router/       # 路由
│   │   ├── stores/       # 状态管理
│   │   ├── utils/        # 工具函数
│   │   ├── views/        # 页面
│   │   ├── App.vue       # 根组件
│   │   └── main.js       # 入口文件
│   ├── Dockerfile        # 前端Docker配置
│   ├── nginx.conf        # Nginx配置
│   ├── package.json      # 依赖配置
│   └── vite.config.js    # Vite配置
├── database/              # 数据库
│   └── init.sql          # 初始化SQL
├── docker-compose.yml    # Docker编排配置
├── .gitignore           # Git忽略配置
├── .dockerignore        # Docker忽略配置
└── README.md            # 项目文档
```

## 🔌 API接口说明

### 公开接口
- `GET /api/banners` - 获取轮播图
- `GET /api/about` - 获取关于我们
- `GET /api/contact` - 获取联系我们
- `GET /api/products` - 获取产品列表
- `GET /api/products/:id` - 获取产品详情
- `GET /api/product-categories` - 获取产品分类
- `GET /api/support` - 获取技术支持列表
- `GET /api/support/:id` - 获取技术支持详情
- `GET /api/support-categories` - 获取技术支持分类
- `GET /api/news` - 获取新闻列表
- `GET /api/news/:id` - 获取新闻详情
- `GET /api/news-categories` - 获取新闻分类
- `GET /api/site-config` - 获取网站配置

### 管理员接口（需要JWT认证）
- `POST /api/admin/login` - 管理员登录
- `GET/POST/PUT/DELETE /api/admin/banners` - 轮播图管理
- `GET/POST/PUT/DELETE /api/admin/about` - 关于我们管理
- `GET/PUT /api/admin/contact` - 联系我们管理
- `GET/POST/PUT/DELETE /api/admin/products` - 产品管理
- `GET/POST/PUT/DELETE /api/admin/product-categories` - 产品分类管理
- `GET/POST/PUT/DELETE /api/admin/support` - 技术支持管理
- `GET/POST/PUT/DELETE /api/admin/support-categories` - 技术支持分类管理
- `GET/POST/PUT/DELETE /api/admin/news` - 新闻管理
- `GET/POST/PUT/DELETE /api/admin/news-categories` - 新闻分类管理
- `GET/PUT /api/admin/site-config` - 网站配置管理
- `POST /api/admin/upload` - 文件上传

## 📱 小程序对接

所有公开API接口均可直接用于小程序对接，只需修改小程序中的API基础地址：

```javascript
// 小程序配置示例
const API_BASE_URL = 'http://your-domain.com/api'
```

## 🛡️ 安全特性

- ✅ SQL注入防护（使用PDO预处理语句）
- ✅ XSS防护（输出转义）
- ✅ CSRF防护（JWT令牌验证）
- ✅ 文件上传安全检查
- ✅ 密码加密存储（bcrypt）
- ✅ HTTP安全头配置

## 🔧 常见问题

### 1. 端口被占用
如果端口被占用，可以修改 [`docker-compose.yml`](docker-compose.yml:1) 中的端口映射：
```yaml
ports:
  - "32015:80"  # 修改左侧端口号
```

### 2. 数据库连接失败
确保MySQL容器已完全启动，可以查看日志：
```bash
docker compose logs db
```

### 3. 前端无法访问后端API
检查Docker网络配置，确保容器在同一网络中：
```bash
docker network inspect label-2015_enterprise_network
```

### 4. 重新构建容器
如果修改了代码，需要重新构建：
```bash
docker compose down
docker compose up --build
```

### 5. 清除所有数据
```bash
docker compose down -v  # 删除容器和数据卷
```

## 📝 开发说明

### 本地开发

如需本地开发调试，可以：

1. **后端开发**
```bash
cd backend
php -S localhost:8000
```

2. **前端开发（开发代理已配置）**
```bash
cd frontend
npm install
npm run dev
```
开发模式下：
- /api 代理到 http://localhost:8215
- /uploads 代理到 http://localhost:8215

### 数据库管理

可以使用任何 MySQL 客户端连接数据库：
- 主机: localhost
- 端口: 33015
- 用户: root
- 密码: phpts
- 数据库: 23049

### 图片与上传
- 生产前端 Nginx 对 /uploads 使用 ^~ 提升优先级并代理到后端根，避免被静态资源正则覆盖。
- 开发模式 Vite 同样代理 /uploads 到 http://localhost:8215。
- 前台与后台均内置图片错误占位 /placeholder.svg，外链不可用时自动回退，避免“加载失败”。

## 📄 许可证

MIT License

## 👥 贡献

欢迎提交Issue和Pull Request！

## 📧 联系方式

如有问题，请通过以下方式联系：
- Email: contact@example.com
- Website: http://localhost:32015
