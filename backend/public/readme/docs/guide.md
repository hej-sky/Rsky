# RskyCMS 综合使用指南

## 项目概述
RskyCMS 是一个基于 ThinkPHP 8 + Vue 3 的内容管理系统，采用前后端分离架构，包含三个子项目：Backend（后端API）、Admin（后台管理）、Frontend（前端展示）。

## 完整部署流程
### 第一步：环境准备
- 安装 PHP 8.0+、MySQL 5.7+、Node.js 16+、Composer 2.0+
- 验证环境

验证命令：
```bash
php -v
mysql --version
node -v
npm -v
composer --version
```

### 第二步：后端部署（Backend）
- 安装Composer依赖
```bash
cd backend
composer install
```
- 配置数据库
```bash
copy .example.env .env
```
编辑 `.env` 文件，修改数据库配置：
```
APP_DEBUG = false

[DATABASE]
TYPE = mysql
HOSTNAME = 127.0.0.1
DATABASE = rsky_cms
USERNAME = root
PASSWORD = your_password
HOSTPORT = 3306
```
- 导入数据库
```bash
mysql -u root -p rsky_cms < database/rsky_cms.sql
```
- 启动服务
```bash
php think run
```
访问地址：`http://localhost:8000`

### 第三步：前台部署（Frontend）
- 安装npm依赖
```bash
cd frontend
npm install
```
- 配置API地址
编辑 `frontend/.env.development` 文件：
```
VITE_API_BASE_URL = http://localhost:8000
```
- 开发模式运行
```bash
npm run dev
```
- 生产构建与部署
```bash
npm run build
```
构建产物位于 `frontend/dist` 目录，将文件部署到 Nginx/Apache 即可。

### 第四步：后台部署（Admin）
- 安装npm依赖
```bash
cd admin
npm install
```
- 配置API地址
编辑 `admin/.env.development` 文件：
```
VITE_API_BASE_URL = http://localhost:8000
```
- 开发模式运行
```bash
npm run dev
```
- 生产构建与部署
```bash
npm run build
```
构建产物位于 `admin/dist` 目录，部署方式与前台相同。

## Nginx 配置示例
### Backend Nginx配置
```nginx
server {
    listen 80;
    server_name api.example.com;
    root /path/to/backend/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\. {
        deny all;
    }
}
```

### 前端静态资源Nginx配置
```nginx
server {
    listen 80;
    server_name www.example.com;
    root /path/to/frontend/dist;
    index index.html;

    location / {
        try_files $uri $uri/ /index.html;
    }

    location /api/ {
        proxy_pass http://127.0.0.1:8000;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
    }
}
```

### 完整的Nginx server块配置
```nginx
server {
    listen 80;
    server_name rsky-cms.local;

    # 后端API
    location /api {
        alias /path/to/backend/public;
        try_files $uri $uri/ @backend;
    }

    location @backend {
        rewrite /api/(.*)$ /api/index.php/$1 last;
    }

    location ~ ^/api/.*\.php$ {
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # 前台
    location / {
        root /path/to/frontend/dist;
        try_files $uri $uri/ /index.html;
    }

    # 后台
    location /admin {
        alias /path/to/admin/dist;
        try_files $uri $uri/ /admin/index.html;
    }

    # 静态资源缓存
    location ~* \.(jpg|jpeg|png|gif|ico|css|js)$ {
        expires 30d;
        add_header Cache-Control "public, immutable";
    }
}
```

## 生产环境优化
### PHP配置优化
在 `php.ini` 中配置：
```ini
memory_limit = 256M
max_execution_time = 60
opcache.enable = 1
opcache.memory_consumption = 128
opcache.max_accelerated_files = 10000
```

### MySQL配置优化
在 `my.cnf` 中配置：
```ini
[mysqld]
innodb_buffer_pool_size = 1G
innodb_log_file_size = 256M
query_cache_size = 64M
max_connections = 200
```

### Nginx配置优化
```nginx
worker_processes auto;
worker_connections 1024;

gzip on;
gzip_types text/plain text/css application/json application/javascript text/xml;
gzip_min_length 1000;
```

## 数据库迁移
### 数据库备份方法
```bash
# 完整备份
mysqldump -u root -p rsky_cms > backup_$(date +%Y%m%d).sql

# 只备份结构
mysqldump -u root -p --no-data rsky_cms > structure.sql

# 只备份数据
mysqldump -u root -p --no-create-info rsky_cms > data.sql
```

### 数据库恢复方法
```bash
# 从备份恢复
mysql -u root -p rsky_cms < backup_20240101.sql

# 通过 ThinkPHP 命令（如果有迁移工具）
php think migrate:run
```

### 版本升级迁移
```bash
# 1. 备份现有数据库
mysqldump -u root -p rsky_cms > backup_before_upgrade.sql

# 2. 导入新版本的数据库脚本
mysql -u root -p rsky_cms < new_version.sql

# 3. 执行数据迁移（如果支持）
php think migrate:run

# 4. 清除缓存
php think clear
```

## 常用命令汇总
### 后端命令
```bash
# 启动开发服务器
php think run

# 清除缓存
php think clear

# 查看路由列表
php think route:list

# 安装模块
php think module:install

# 运行数据库迁移
php think migrate:run

# 创建控制器
php think make:controller ControllerName

# 创建模型
php think make:model ModelName

# 运行测试
composer test
```

### 前端命令
```bash
# 开发模式（前台）
cd frontend && npm run dev

# 开发模式（后台）
cd admin && npm run dev

# 生产构建（前台）
cd frontend && npm run build

# 生产构建（后台）
cd admin && npm run build

# 代码检查
npm run lint

# 预览构建结果
npm run preview
```

## 常见问题FAQ
### 安装相关
**Q: Composer 安装依赖失败？**
A: 检查 PHP 版本是否满足 8.0+，尝试清除 Composer 缓存：`composer clear-cache`

**Q: npm install 报错？**
A: 删除 `node_modules` 目录和 `package-lock.json`，重新执行 `npm install`

**Q: 数据库导入失败？**
A: 确保 MySQL 版本兼容，检查 SQL 文件中是否有不支持的语法

### 运行相关
**Q: 后端启动报错 "Class not found"？**
A: 执行 `composer dump-autoload` 重新生成自动加载文件

**Q: 前端页面空白？**
A: 检查浏览器控制台错误，确认 API 地址配置是否正确

**Q: 接口跨域问题？**
A: 在 `.env` 中配置 `CORS_ALLOWED_ORIGINS`，或配置 Nginx 代理

### 部署相关
**Q: 生产环境静态资源 404？**
A: 确保 Nginx 配置了正确的 `root` 路径和 `try_files` 规则

**Q: 后台登录 401 错误？**
A: 检查后端 JWT 密钥配置，确认数据库用户表数据正确

**Q: 上传文件失败？**
A: 检查 PHP 的 `upload_max_filesize` 和 `post_max_size` 配置

### 数据库相关
**Q: 数据库连接失败？**
A: 检查 `.env` 中的数据库配置，确认 MySQL 服务正常运行

**Q: 查询性能慢？**
A: 添加合适的索引，启用 MySQL 慢查询日志分析

**Q: 数据表损坏？**
A: 执行 `REPAIR TABLE table_name;` 修复表，或从备份恢复
