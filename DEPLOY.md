# RskyCMS 部署文档

本文档详细说明 RskyCMS 三个子项目的独立部署及配置处理。前端产物的**打包流程**（build-and-deploy 脚本）见 [docs/打包部署.md](./docs/打包部署.md)。

## 环境要求

| 组件 | 最低版本 | 推荐版本 |
|------|---------|---------|
| PHP | 8.0+ | 8.2+ |
| MySQL | 5.7+ | 8.0+ |
| Node.js | 20.19+ / 22.12+ | 22.12+ |
| NPM | 10+ | 10+ |
| Composer | 2.0+ | 最新 |
| Nginx | 1.18+ | 最新 |

PHP 扩展要求：pdo_mysql、mbstring、json、openssl、gd、fileinfo、redis（可选）

---

## 一、后端服务部署 (backend)

### 1.1 项目配置

```bash
cd backend
cp .example.env .env             # 基础配置（本地必填）
```

环境变量分层加载规则：`.env` → `.env.{APP_ENV}`（如 `.env.production`）。生产环境建议：

- `.env` 只保留环境标识（`APP_ENV = production`）与本机差异化配置
- 生产专用参数写在 `.env.production`，切勿提交到版本库（已在 `.gitignore` 中）

编辑 `.env` 文件，配置以下参数：

> **重要**：生产环境必须将 `APP_DEBUG` 设为 `false`，`APP_ENV` 设为 `production`，`LOG_LEVEL` 设为 `warning` 或 `error`。

```env
# 应用调试模式（生产环境必须关闭）
APP_DEBUG = false
# 应用环境
APP_ENV = production

# 数据库配置
DB_TYPE = mysql
DB_HOST = 127.0.0.1
DB_NAME = db_name
DB_USER = your_db_user
DB_PASS = your_db_password
DB_PORT = 3306
DB_CHARSET = utf8mb4
DB_PREFIX =
DB_DSN =

# Redis配置
REDIS_HOST = 127.0.0.1
REDIS_PORT = 6379
REDIS_PASSWORD =
REDIS_SELECT = 0
REDIS_TIMEOUT = 0
REDIS_POOL = 5

# 缓存和会话配置
CACHE_DRIVER = file
SESSION_DRIVER = file
SESSION_EXPIRE = 7200

# JWT配置
JWT_SECRET = your_strong_random_secret_key_here
JWT_EXPIRE = 7200

# 日志配置
LOG_CHANNEL = file
LOG_LEVEL = warning
LOG_MAX_FILES = 30

# 上传配置
UPLOAD_MAX_SIZE = 10485760
UPLOAD_ALLOW_TYPES = jpg,jpeg,png,gif,bmp,webp,svg

# CORS配置
CORS_ORIGINS = https://admin.yourdomain.com,https://www.yourdomain.com
CORS_ALLOWED_METHODS = GET,POST,PUT,DELETE,PATCH,OPTIONS
CORS_ALLOWED_HEADERS = Content-Type,Authorization,X-Requested-With
CORS_ALLOW_CREDENTIALS = true
CORS_MAX_AGE = 86400

# 登录配置
LOGIN_MAX_ATTEMPTS = 5
LOGIN_LOCKOUT_TIME = 900

# 默认语言
DEFAULT_LANG = zh-cn

# 密码策略
PASSWORD_MIN_LENGTH = 6
PASSWORD_REQUIRE_SPECIAL = false
PASSWORD_REQUIRE_NUMBER = false
PASSWORD_REQUIRE_UPPERCASE = false

# 微信配置
WECHAT_APPID = your_wechat_dev_appid
WECHAT_APPSECRET = your_wechat_dev_appsecret
WECHAT_TOKEN = your_wechat_dev_token
WECHAT_ENCODING_AES_KEY = your_wechat_dev_encoding_aes_key

# 路由前缀配置（与 backend/config/route-prefix.php 默认值一致）
# 修改后需同步调整 admin / frontend 的 VITE_ROUTE_PREFIX 与 VITE_API_BASE_URL
ROUTE_PREFIX_FRONTEND = api/v1
ROUTE_PREFIX_ADMIN = api/admin/v1
```

### 1.2 安装依赖

```bash
composer install --no-dev --optimize-autoloader
```

### 1.3 数据库初始化

```bash
# 完整初始化（建表 + 基础数据 + 菜单/权限）
mysql -u your_db_user -p your_db_name < ../backend/sql/cms_rsky_cn.sql

# 仅建表（不含初始数据）
# mysql -u your_db_user -p your_db_name < ../backend/sql/init.sql
```

> 脚本文件位于 `backend/sql/`（`cms_rsky_cn.sql`、`init.sql`、`data_test.sql`、`module_init.sql` 等），仓库根目录没有 `database.sql`。

### 1.4 目录权限

```bash
chmod -R 755 runtime/
chmod -R 755 public/uploads/
```

### 1.5 开发模式启动

```bash
php think run -p 8000
```

默认运行在 http://localhost:8000

### 1.6 生产环境部署

使用 Nginx + PHP-FPM 部署（推荐把前端产物统一部署到 `backend/public`，同域访问可免去 CORS 与 cookie 域配置）：

```nginx
server {
    listen 80;
    server_name api.yourdomain.com;
    root /path/to/rsky-cms/backend/public;
    index index.php;
    charset utf-8;
    client_max_body_size 20m;

    # 静态资源预压缩（前端生产构建会生成 .gz 文件）
    gzip_static on;
    gzip on;
    gzip_types text/css application/javascript application/json image/svg+xml;

    # API 请求交给 ThinkPHP（保留 query string）
    location / {
        try_files $uri $uri/ /index.php$is_args$args;
    }

    # 后台管理 SPA（history 路由回退到 index.html）
    location /admin/ {
        try_files $uri $uri/ /admin/index.html;
    }

    # 前台展示 SPA
    location /app/ {
        try_files $uri $uri/ /app/index.html;
    }

    # 用户上传目录（禁止执行脚本）
    location /uploads/ {
        expires 30d;
        access_log off;
        location ~ \.(php|php5|phtml)$ { deny all; }
    }

    # 静态资源缓存（目录名为 static，由 vite.config 的 assetsDir 决定）
    location ^~ /static/ {
        expires 1y;
        add_header Cache-Control "public, immutable";
        access_log off;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # 隐藏文件与敏感目录
    location ~ /\. {
        deny all;
    }
    location ~ ^/(runtime|vendor|sql|script|scripts)/ {
        deny all;
    }
}
```

> 注意：`backend/public` 下已有 `admin/`、`app/`、`page/`、`wechat/` 等静态目录，统一由同一域名提供；如拆分为独立域名部署，请参考第二、三节并同步配置 `CORS_ORIGINS`。

---

## 二、后台管理系统部署 (admin)

### 2.1 安装依赖

```bash
cd admin
npm install
```

### 2.2 开发模式启动

```bash
npm run dev
```

默认运行在 http://localhost:5173

### 2.3 API 请求地址配置

无需修改源码，通过环境变量控制（`.env` → `.env.{mode}` 分层加载）：

```env
# admin/.env.production
VITE_ROUTE_PREFIX=api/admin/v1
VITE_BASE_PATH=/admin/
VITE_API_BASE_URL=/api/admin/v1
VITE_PROXY_TARGET=https://api.yourdomain.com
VITE_APP_ENV=production
VITE_DROP_CONSOLE=true
```

- 同域部署（后端同时提供 `/admin/`）：`VITE_API_BASE_URL=/api/admin/v1`
- 独立域名部署：`VITE_API_BASE_URL=https://api.yourdomain.com/api/admin/v1`，并把后台域名加入后端 `CORS_ORIGINS`
- 配置解析逻辑见 `admin/src/config/index.ts`

### 2.4 生产环境构建

```bash
npm run build:prod    # 生产：terser + 去 console + 生成 .gz
npm run build         # 开发模式构建（保留 sourcemap 与 console，便于排查）
```

构建产物在 `dist/` 目录，静态资源位于 `dist/static/`。

### 2.5 Nginx 部署

```nginx
server {
    listen 80;
    server_name admin.yourdomain.com;
    root /path/to/rsky-cms/admin/dist;
    index index.html;
    gzip_static on;

    location / {
        try_files $uri $uri/ /index.html;
    }

    location ^~ /static/ {
        expires 1y;
        add_header Cache-Control "public, immutable";
        access_log off;
    }
}
```

---

## 三、前端展示系统部署 (frontend)

### 3.1 安装依赖

```bash
cd frontend
npm install
```

### 3.2 开发模式启动

```bash
npm run dev
```

默认运行在 http://localhost:5174

### 3.3 API 请求地址配置

同样通过环境变量控制（`frontend/.env.production`）：

```env
VITE_ROUTE_PREFIX=api/v1
VITE_BASE_PATH=/app/
VITE_API_BASE_URL=/api/v1
VITE_PROXY_TARGET=https://api.yourdomain.com
VITE_APP_ENV=production
VITE_DROP_CONSOLE=true
```

配置解析逻辑见 `frontend/src/config/index.ts`。

### 3.4 生产环境构建

```bash
npm run build:prod    # 生产：terser + 去 console + 生成 .gz
npm run build         # 开发模式构建
npm test              # Vitest 单元测试
```

构建产物在 `dist/` 目录，静态资源位于 `dist/static/`。

### 3.5 Nginx 部署

```nginx
server {
    listen 80;
    server_name www.yourdomain.com;
    root /path/to/rsky-cms/frontend/dist;
    index index.html;
    gzip_static on;

    location / {
        try_files $uri $uri/ /index.html;
    }

    location ^~ /static/ {
        expires 1y;
        add_header Cache-Control "public, immutable";
        access_log off;
    }
}
```

---

## 四、跨平台开发启动

项目提供三种跨平台启动脚本，均使用相对路径：

| 脚本文件 | 适用平台 | 说明 |
|---------|---------|------|
| `tool/start-dev/start-dev.py` | Windows / Linux / macOS | 跨平台 Python 脚本（推荐），自动检测操作系统 |
| `tool/start-dev/start-dev.bat` | Windows | 批处理脚本 |
| `tool/start-dev/start-dev.sh` | Linux / macOS | Shell 脚本 |

### 4.1 使用跨平台 Python 脚本（推荐）

```bash
cd tool/start-dev
# Windows / Linux / macOS 通用
python start-dev.py
```

### 4.2 使用平台特定脚本

**Windows：**
```bat
cd tool\start-dev
start-dev.bat
```

**Linux/macOS：**
```bash
cd tool/start-dev
bash start-dev.sh
```

### 4.3 脚本特性

- **自动路径检测**：脚本自动获取自身所在目录，无需硬编码路径
- **服务管理**：支持按 Ctrl+C 停止所有服务（仅 Python 脚本）
- **新窗口启动**：Windows 下自动打开新命令窗口

---

## 五、SSL 配置（HTTPS）

使用 Let's Encrypt 免费证书：

```bash
apt install certbot python3-certbot-nginx
certbot --nginx -d api.yourdomain.com -d admin.yourdomain.com -d www.yourdomain.com
```

自动续期：

```bash
certbot renew --dry-run
```

---

## 六、完整 Nginx 配置示例

```nginx
# 后端 API
server {
    listen 80;
    server_name api.yourdomain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name api.yourdomain.com;

    ssl_certificate /etc/letsencrypt/live/api.yourdomain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/api.yourdomain.com/privkey.pem;

    root /path/to/rsky-cms/backend/public;
    index index.php;

    location / {
        if (!-e $request_filename) {
            rewrite ^(.*)$ /index.php?s=/$1 last;
        }
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location /uploads/ {
        expires 30d;
        access_log off;
    }
}

# 后台管理
server {
    listen 80;
    server_name admin.yourdomain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name admin.yourdomain.com;

    ssl_certificate /etc/letsencrypt/live/admin.yourdomain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/admin.yourdomain.com/privkey.pem;

    root /path/to/rsky-cms/admin/dist;
    index index.html;

    location / {
        try_files $uri $uri/ /index.html;
    }
}

# 前端展示
server {
    listen 80;
    server_name www.yourdomain.com yourdomain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name www.yourdomain.com yourdomain.com;

    ssl_certificate /etc/letsencrypt/live/www.yourdomain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/www.yourdomain.com/privkey.pem;

    root /path/to/rsky-cms/frontend/dist;
    index index.html;

    location / {
        try_files $uri $uri/ /index.html;
    }
}
```

---

## 七、Docker 部署（可选参考模板）

> ⚠️ 本仓库未内置 `Dockerfile` 与 `docker-compose.yml`。以下为参考模板，使用前需自行补齐 `backend/Dockerfile`、`admin/Dockerfile`、`frontend/Dockerfile`（生产环境推荐直接用 Nginx 托管构建产物，不必容器化前端开发服务器）。

### 7.1 参考 docker-compose.yml

```yaml
version: '3.8'

services:
  mysql:
    image: mysql:8.0
    container_name: rsky-cms-mysql
    environment:
      MYSQL_ROOT_PASSWORD: your_root_password
      MYSQL_DATABASE: rsky_cms
      MYSQL_USER: your_db_user
      MYSQL_PASSWORD: your_db_password
    volumes:
      - mysql_data:/var/lib/mysql
      - ./backend/sql/cms_rsky_cn.sql:/docker-entrypoint-initdb.d/01-init.sql
    ports:
      - "3306:3306"
    restart: always

  redis:
    image: redis:latest
    container_name: rsky-cms-redis
    ports:
      - "6379:6379"
    restart: always

  backend:
    build: ./backend
    container_name: rsky-cms-backend
    environment:
      - APP_DEBUG=false
      - APP_ENV=production
      - DB_HOST=mysql
      - DB_NAME=rsky_cms
      - DB_USER=your_db_user
      - DB_PASS=your_db_password
      - REDIS_HOST=redis
    volumes:
      - ./backend:/var/www/html
      - ./backend/runtime:/var/www/html/runtime
      - ./backend/public/uploads:/var/www/html/public/uploads
    ports:
      - "8000:8000"
    depends_on:
      - mysql
      - redis
    restart: always

  admin:
    build: ./admin
    container_name: rsky-cms-admin
    environment:
      - VITE_API_BASE_URL=https://api.yourdomain.com
    volumes:
      - ./admin:/app
    ports:
      - "5173:5173"
    depends_on:
      - backend
    restart: always

  frontend:
    build: ./frontend
    container_name: rsky-cms-frontend
    environment:
      - VITE_API_BASE_URL=https://api.yourdomain.com
    volumes:
      - ./frontend:/app
    ports:
      - "5174:5174"
    depends_on:
      - backend
    restart: always

volumes:
  mysql_data:
```

### 7.2 运行容器

```bash
docker-compose up -d
```

---

## 八、常见问题

### 8.1 跨域问题

确保后端 `.env` 中的 CORS 配置正确：

```env
CORS_ORIGINS = https://admin.yourdomain.com,https://www.yourdomain.com
```

### 8.2 上传文件大小限制

修改 PHP 配置 `php.ini`：

```ini
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 60
```

同时修改 Nginx 配置：

```nginx
client_max_body_size 10m;
```

### 8.3 路由404问题

确保 Nginx 配置了 ThinkPHP 的 URL 重写规则，且 `public` 目录为网站根目录。

### 8.4 JWT 密钥安全

生产环境必须修改 `JWT_SECRET` 为一个足够复杂的随机字符串。

### 8.5 启动脚本路径问题

启动脚本已统一放在 `tool/start-dev/`，内部使用相对路径，可在任意目录运行：

- `start-dev.bat` 使用 `%~dp0` 获取脚本目录
- `start-dev.sh` 使用 `dirname` 获取脚本目录
- `start-dev.py` 使用 Python 内置方法获取脚本目录

### 8.6 Windows 开发环境

Windows 下推荐使用以下工具：

- **PHP**：使用 XAMPP 或 WAMP 集成环境
- **Node.js**：从官网下载安装
- **Python**：用于运行跨平台启动脚本

---

## 九、部署检查清单

- [ ] 创建数据库并导入 `backend/sql/cms_rsky_cn.sql`
- [ ] 复制 `backend/.example.env` 为 `backend/.env` 并填写真实密钥（切勿提交）
- [ ] 安装后端依赖（composer install）
- [ ] 安装前端依赖（npm install）
- [ ] 构建前端项目（`npm run build:prod`）
- [ ] 配置 Nginx 虚拟主机（`try_files` + `gzip_static`）
- [ ] 配置 SSL 证书（推荐）
- [ ] 设置目录权限（`runtime/`、`public/uploads/`）
- [ ] 将后台/前台域名写入 `CORS_ORIGINS`（同域部署可省略）
- [ ] 测试各服务是否正常运行
- [ ] 修改默认管理员密码

---

## 十、服务监控

### 10.1 日志位置

- 后端日志：`backend/runtime/log/`
- Nginx 日志：`/var/log/nginx/`

### 10.2 常用命令

```bash
# 查看 Nginx 状态
systemctl status nginx

# 查看 PHP-FPM 状态
systemctl status php8.2-fpm

# 查看 MySQL 状态
systemctl status mysql

# 重启 Nginx
systemctl restart nginx

# 重启 PHP-FPM
systemctl restart php8.2-fpm
```

内容由AI生成

---
AIGC:
  Label: "1"
  ContentProducer: 001191340100MA8QP9WJ5400000
  ProduceID: 1be6aa43-23fe-437e-a7c2-5d6a1d0a9041:52e78637-624b-4d1b-94c9-99e9f5512a18
  ReservedCode1: ""
  ContentPropagator: 001191340100MA8QP9WJ5400000
  PropagateID: 1be6aa43-23fe-437e-a7c2-5d6a1d0a9041:52e78637-624b-4d1b-94c9-99e9f5512a18
  ReservedCode2: ""
---
