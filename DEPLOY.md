# RskyCMS 部署文档

本文档详细说明 RskyCMS 三个子项目的独立部署及配置处理。

## 环境要求

| 组件 | 最低版本 | 推荐版本 |
|------|---------|---------|
| PHP | 8.0+ | 8.2+ |
| MySQL | 5.7+ | 8.0+ |
| Node.js | 16+ | 18+ |
| NPM | 8+ | 9+ |
| Composer | 2.0+ | 最新 |
| Nginx | 1.18+ | 最新 |

PHP 扩展要求：pdo_mysql、mbstring、json、openssl、gd、fileinfo、redis（可选）

---

## 一、后端服务部署 (backend)

### 1.1 项目配置

```bash
cd backend
cp .example.env .env
```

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

# 路由前缀配置
ROUTE_PREFIX_FRONTEND = api_url
ROUTE_PREFIX_ADMIN = adminapi_url
```

### 1.2 安装依赖

```bash
composer install --no-dev --optimize-autoloader
```

### 1.3 数据库初始化

```bash
mysql -u your_db_user -p your_db_name < ../database.sql
```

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

使用 Nginx + PHP-FPM 部署：

```nginx
server {
    listen 80;
    server_name api.yourdomain.com;
    root /path/to/rsky-cms/backend/public;
    index index.php;

    location / {
        if (!-e $request_filename) {
            rewrite ^(.*)$ /index.php?s=/$1 last;
        }
    }

    # 管理后台
    location /admin {
        alias E:/rsky/public/admin;
        index index.html index.htm;
        try_files $uri $uri/ /admin/index.html;
    }

    # 静态资源缓存 (JS/CSS/图片等)
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff2)$ {
        root "E:/rsky/public/dist";
        expires 1y;
        add_header Cache-Control "public";
    }

    # API 接口重写 (适配 ThinkPHP/Laravel 等框架)
    location /api/ {
        if (!-e $request_filename) {
            rewrite ^/api/(.*)$ /index.php/api/$1 last;
        }
    }
     # API 接口重写 (适配 ThinkPHP/Laravel 等框架)
    location /api/admin/v1/ {
        if (!-e $request_filename) {
            rewrite ^/api/admin/v1/(.*)$ /index.php/api/admin/v1/$1 last;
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

    location ~ /\. {
        deny all;
    }
}
```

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

编辑 `admin/src/utils/request.ts`，修改 `baseURL`：

```typescript
const service = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000',
  timeout: 30000
})
```

或使用环境变量文件 `.env.production`：

```
VITE_API_BASE_URL=https://api.yourdomain.com
```

### 2.4 生产环境构建

```bash
npm run build
```

构建产物在 `dist/` 目录。

### 2.5 Nginx 部署

```nginx
server {
    listen 80;
    server_name admin.yourdomain.com;
    root /path/to/rsky-cms/admin/dist;
    index index.html;

    location / {
        try_files $uri $uri/ /index.html;
    }

    location /assets/ {
        expires 30d;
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

编辑 `frontend/src/utils/request.ts`，修改 `baseURL`：

```typescript
const service = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000',
  timeout: 30000
})
```

或使用环境变量文件 `.env.production`：

```
VITE_API_BASE_URL=https://api.yourdomain.com
```

### 3.4 生产环境构建

```bash
npm run build
```

构建产物在 `dist/` 目录。

### 3.5 Nginx 部署

```nginx
server {
    listen 80;
    server_name www.yourdomain.com;
    root /path/to/rsky-cms/frontend/dist;
    index index.html;

    location / {
        try_files $uri $uri/ /index.html;
    }

    location /assets/ {
        expires 30d;
        access_log off;
    }
}
```

---

## 四、跨平台开发启动

项目提供三种跨平台启动脚本，均使用相对路径：

| 脚本文件 | 适用平台 | 说明 |
|---------|---------|------|
| start-dev.py | Windows / Linux / macOS | 跨平台 Python 脚本（推荐），自动检测操作系统 |
| start-dev.bat | Windows | 批处理脚本 |
| start-dev.sh | Linux / macOS | Shell 脚本 |

### 4.1 使用跨平台 Python 脚本（推荐）

```bash
# Windows / Linux / macOS 通用
python start-dev.py
```

### 4.2 使用平台特定脚本

**Windows：**
```bash
start-dev.bat
```

**Linux/macOS：**
```bash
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

## 七、Docker 部署（可选）

### 7.1 创建 docker-compose.yml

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
      - ./database.sql:/docker-entrypoint-initdb.d/database.sql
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

如果启动脚本提示路径错误，请确保脚本使用的是相对路径。项目已更新脚本使用相对路径：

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

- [ ] 创建数据库并导入 `database.sql`
- [ ] 配置 `backend/.env` 环境变量
- [ ] 安装后端依赖（composer install）
- [ ] 安装前端依赖（npm install）
- [ ] 构建前端项目（npm run build）
- [ ] 配置 Nginx 虚拟主机
- [ ] 配置 SSL 证书（推荐）
- [ ] 设置目录权限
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