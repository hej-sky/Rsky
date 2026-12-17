# RskyCMS 综合使用指南

> 基于 ThinkPHP 8 + Vue 3 的现代化 CMS 完全部署指南

## 一、项目概述

RskyCMS 是一套基于 **ThinkPHP 8 + Vue 3 + TypeScript** 的内容管理与质量治理系统，采用前后端分离架构，并提供多个开箱即用的传统版本。系统由三个核心子项目组成：

- **Backend** —— 基于 ThinkPHP 8 + PHP 8.2+ 的 RESTful API 后端
- **Admin** —— 基于 Vue 3 + Vite + TypeScript + Element Plus 的后台管理 SPA
- **Frontend** —— 基于 Vue 3 + Vite + TypeScript 的前台展示 SPA

同时提供三套可选方案：

- **CDN 版** —— 免构建，直接使用 `backend/public/app/`、`backend/public/admin-cdn/`
- **jQuery 版** —— 适配传统项目（`backend/public/page-jquery/`，使用 jQuery 3.7.0 + Bootstrap 5.3.3）
- **Layui 版** —— 经典后台（`backend/public/admin-layui/`，使用 Layui 2.9 + jQuery 3.7.0）
- **H5 版** —— 微信 H5 页面（`backend/public/h5/`）

核心特性：JWT 鉴权、模块化插件（11 个）、内置质量治理模块（规范治理/缺陷管理/漏洞检查/质量门禁/交付报告，49 个接口）、CSRF 防护、接口限流、操作审计、PHPUnit ^11.0 测试、代码生成器、微信公众号与小程序管理、订单支付、自定义 API、跨域配置等。

## 二、环境要求

### 2.1 基础环境

| 环境 | 版本要求 | 说明 |
| :--- | :--- | :--- |
| PHP | **>= 8.2** | **硬性要求**，8.0/8.1 不再支持 |
| MySQL | >= 5.7 | 推荐 8.0+，字符集 `utf8mb4` |
| Node.js | >= 18 | 推荐 20 LTS |
| Composer | >= 2.0 | PHP 依赖管理工具 |
| Web 服务器 | Nginx 或 Apache | 生产环境推荐 Nginx |

### 2.2 PHP 扩展要求

必装扩展：

```text
PDO, MBString, OpenSSL, JSON, cURL, ZIP, fileinfo, tokenizer, xml
```

### 2.3 系统支持

- **Windows 10/11** —— XAMPP, phpstudy, Docker Desktop
- **Linux** —— Ubuntu 20+, CentOS 7+, Debian 11+
- **macOS 12+** —— Homebrew, Docker

### 2.4 验证环境

```bash
php -v
mysql --version
node -v
npm -v
composer --version
```

## 三、目录结构

```text
项目根/
├── backend/                  # PHP 后端 (ThinkPHP 8)
│   ├── app/                  # 应用目录
│   │   ├── controller/admin/ # 28 个核心后台控制器（含治理模块 11 个）
│   │   ├── service/          # 服务层（14 个，含治理模块 6 个）
│   │   ├── model/            # 数据模型（20 个，含治理模块 6 个）
│   │   ├── middleware/       # 8 个中间件（含限流/CSRF/操作审计）
│   │   └── constants/        # 常量定义
│   ├── modules/              # 11 个插件
│   │   ├── advert/           # 广告管理
│   │   ├── codegen/          # 代码生成器（NEW）
│   │   ├── content/          # 内容管理（内置）
│   │   ├── customapi/        # 自定义 API（NEW）
│   │   ├── friendlink/       # 友情链接
│   │   ├── guestbook/        # 留言板
│   │   ├── miniapp/          # 微信小程序（NEW）
│   │   ├── order/            # 订单系统（NEW）
│   │   ├── page/             # 单页管理（内置）
│   │   ├── tag/              # 标签管理
│   │   └── wechat/           # 微信公众号
│   ├── sql/                  # cms_rsky_cn.sql（完整初始化）/ init.sql（仅结构）等
│   ├── public/               # 入口
│   │   ├── admin/            # 后台 SPA（构建版）
│   │   ├── admin-cdn/        # 后台 CDN 版
│   │   ├── admin-layui/      # 后台 Layui 版
│   │   ├── app/              # 前台 SPA（构建版）
│   │   ├── page/             # 前台无构建版
│   │   ├── page-jquery/      # 前台 jQuery 版
│   │   ├── site/             # 前台 Think 模板版
│   │   ├── h5/               # 微信 H5 工具页
│   │   └── readme/           # 文档
│   ├── route/                # app.php
│   ├── config/               # config.php 等
│   ├── .example.env          # 环境变量模板
│   └── composer.json         # PHP 8.2+, ^11.0 PHPUnit
├── admin/                    # Vue 3 + Vite + TS 后台
├── frontend/                 # Vue 3 + Vite + TS 前台
├── miniprogram/              # uni-app 小程序端
├── skills/                   # 项目 Skill 与专项文档
├── start-all.bat             # 开发管理器入口
├── batch_copy.bat            # 批量复制备份
└── tool/                     # 工具集
    ├── dev-launcher/         # 开发管理器核心（推荐）
    ├── rename_cms/           # CMS 重命名工具
    ├── start-dev/            # 一键启动开发环境（旧）
    ├── build-deploy/         # 构建部署
    ├── mock-wechat/          # 微信 Mock
    ├── phpunit-tests/        # PHPUnit 测试
    ├── phpunit-unit-tests/   # PHPUnit 单元测试
    ├── api-tests/            # API 接口测试
    ├── api-docs/             # API 文档生成
    ├── sql-converter/        # SQL 转换
    ├── wechat-tests/         # 微信接口测试
    ├── test-data/            # 测试数据
    └── tests/                # 综合测试
```

## 四、部署步骤

### 4.1 后端部署

1. 进入后端目录：

   ```bash
   cd backend
   ```

2. 安装依赖：

   ```bash
   composer install
   ```

3. 复制环境配置：

   ```bash
   cp .example.env .env
   ```

4. 修改 `.env` 中的数据库配置（见第六节）。

5. 生成 JWT Secret：

   ```bash
   openssl rand -base64 48
   ```

6. 初始化数据库：导入 `backend/sql/cms_rsky_cn.sql`。

7. 启动开发服务器：

   ```bash
   php think run
   ```

8. 验证：访问 `http://localhost:8000/api/v1/captcha`。

### 4.2 前台部署（任选一种方案）

#### 方案 A：完整构建版（推荐生产）

```bash
cd frontend
npm install
# 修改 .env.production 中的 API 地址
npm run dev      # 开发：http://localhost:5174
npm run build:prod  # 生产：输出到 backend/public/app/
```

#### 方案 B：无构建版（CDN 引入）

直接使用 `backend/public/page/`，无需 `npm` 构建。

#### 方案 C：jQuery 版（传统项目）

直接使用 `backend/public/page-jquery/`，依赖 jQuery 3.7.0 + Bootstrap 5.3.3。

#### 方案 D：微信 H5

直接使用 `backend/public/h5/`（微信分享等工具页）。

### 4.3 后台部署（任选一种方案）

- **admin** —— 同前台方案 A，构建产物到 `backend/public/admin/`
- **admin-cdn** —— 直接使用 `backend/public/admin-cdn/`
- **admin-layui** —— 直接使用 `backend/public/admin-layui/`

## 五、数据库初始化

### 5.1 导入主库

```bash
mysql -u root -p cms_rsky_cn < backend/sql/cms_rsky_cn.sql
```

### 5.2 导入模块 SQL

每个模块目录下都有自己的 `install.sql`：

```bash
# 示例：导入 content 模块
mysql -u root -p rsky_cms < modules/content/backend/sql/install.sql
```

### 5.3 数据库初始化

项目使用 SQL 脚本初始化（未提供 ThinkPHP migrate 命令）：

```bash
# 导入完整库（含初始数据）
mysql -u root -p cms_rsky_cn < backend/sql/cms_rsky_cn.sql

# 或仅导入表结构
mysql -u root -p cms_rsky_cn < backend/sql/init.sql
```

## 六、配置说明 (.env)

```env
# 应用配置
APP_DEBUG = false
APP_ENV = production

# 数据库配置
DB_TYPE = mysql
DB_HOST = 127.0.0.1
DB_NAME = rsky_cms
DB_USER = root
DB_PASS = your_password
DB_PORT = 3306
DB_CHARSET = utf8mb4
DB_PREFIX =

# JWT 配置
JWT_SECRET = your_jwt_secret_key
JWT_EXPIRE = 7200

# CORS 配置
CORS_ALLOWED_ORIGINS = http://localhost:8000,http://localhost:5173

# 路由前缀
ROUTE_PREFIX_ADMIN = api/admin/v1
ROUTE_PREFIX_FRONT = api/v1
ROUTE_PREFIX_H5 = api/h5/v1
```

## 七、Nginx 部署示例

### 7.1 API 服务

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

### 7.2 后台

```nginx
server {
    listen 80;
    server_name admin.example.com;
    root /path/to/backend/public/admin;
    index index.html;

    location / {
        try_files $uri $uri/ /index.html;
    }

    location /api/ {
        proxy_pass http://127.0.0.1:9000;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
    }
}
```

### 7.3 前台

```nginx
server {
    listen 80;
    server_name www.example.com;
    root /path/to/backend/public/app;
    index index.html;

    location / {
        try_files $uri $uri/ /index.html;
    }

    location /api/ {
        proxy_pass http://127.0.0.1:9000;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
    }
}
```

### 7.4 静态资源（无构建版）

```nginx
server {
    listen 80;
    server_name page.example.com;
    root /path/to/backend/public/page;
    index index.html;

    location / {
        try_files $uri $uri/ /index.html;
    }

    location /api/ {
        proxy_pass http://127.0.0.1:9000;
        proxy_set_header Host $host;
    }

    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2)$ {
        expires 30d;
        add_header Cache-Control "public, immutable";
    }
}
```

## 八、11 个插件模块

| 模块 | 标识 | 说明 |
| :--- | :--- | :--- |
| 广告管理 | advert | 广告位与广告内容管理 |
| 代码生成器 | codegen | **NEW** 一键生成前后端 CRUD 代码及 SQL |
| 内容管理 | content | 内置，文章/分类/扩展字段/自定义 API 输出 |
| 自定义 API | customapi | **NEW** 灵活配置对外 API 规则 |
| 友情链接 | friendlink | 友链分类与友链管理 |
| 留言板 | guestbook | 访客留言与回复 |
| 微信小程序 | miniapp | **NEW** 小程序配置/页面/分享/用户管理 |
| 订单系统 | order | **NEW** 商品/订单/支付管理 |
| 单页管理 | page | 内置，单页内容管理 |
| 标签管理 | tag | 内容标签体系 |
| 微信公众号 | wechat | 公众号菜单/素材/自动回复/用户/消息 |

此外，Backend 内置**质量治理模块**（规范治理、缺陷管理、漏洞检查、质量门禁、交付报告，49 个接口），详见 Backend 文档。

## 九、生产环境优化

### 9.1 OPcache 配置（php.ini）

```ini
memory_limit = 256M
max_execution_time = 60
opcache.enable = 1
opcache.memory_consumption = 128
opcache.max_accelerated_files = 10000
```

### 9.2 路由与配置缓存

```bash
php think optimize:route
php think optimize:config
```

### 9.3 静态资源 CDN

将 `backend/public/uploads/` 与前端构建产物接入 CDN，并配置资源预加载。

## 十、常用命令

### 10.1 后端

```bash
cd backend
composer install
composer dump-autoload
php think run                 # 启动开发服务器
php think clear               # 清除缓存
php think route:list          # 查看路由
php think optimize:route      # 生成路由缓存
php think optimize:config     # 生成配置缓存
php think make:controller X   # 创建控制器
php think make:model X        # 创建模型
composer test                 # 运行 PHPUnit 测试
```

### 10.2 前端

```bash
cd frontend
npm install
npm run dev                   # 开发模式
npm run build                 # 生产构建
npm run preview               # 预览构建结果
npm run lint                  # 代码检查
```

```bash
cd admin
npm install
npm run dev
npm run build
```

### 10.3 数据库备份与恢复

```bash
mysqldump -u root -p rsky_cms > backup_$(date +%Y%m%d).sql
mysql -u root -p rsky_cms < backup_20240101.sql
```

## 十一、API 路由前缀

| 用途 | 前缀 | 配置项 |
| :--- | :--- | :--- |
| 后台 | `api/admin/v1` | `ROUTE_PREFIX_ADMIN` |
| 前台 | `api/v1` | `ROUTE_PREFIX_FRONT` |
| H5 微信回调 | `api/h5/v1` | `ROUTE_PREFIX_H5` |

## 十二、常见问题

**Q：Composer 安装依赖失败？**
A：检查 PHP 版本是否满足 8.2+，尝试 `composer clear-cache` 后使用国内镜像。

**Q：npm install 报错？**
A：删除 `node_modules` 与 `package-lock.json` 后重试，建议使用 Node 20 LTS。

**Q：数据库导入失败？**
A：确认 MySQL 版本与字符集（`utf8mb4`），检查 SQL 中是否包含版本不兼容的语法。

**Q：后端启动报 "Class not found"？**
A：执行 `composer dump-autoload` 重新生成自动加载文件，并 `php think clear`。

**Q：前台页面空白？**
A：检查浏览器控制台错误，确认 `.env.production` 中 API 地址配置正确。

**Q：接口跨域问题？**
A：在 `.env` 中配置 `CORS_ALLOWED_ORIGINS`，或通过 Nginx 反向代理统一域名。

**Q：后台登录 401 错误？**
A：检查后端 `JWT_SECRET` 配置，确认管理员账号已在 `rs_admin_user` 表中初始化。

**Q：上传文件失败？**
A：检查 PHP 的 `upload_max_filesize` 与 `post_max_size`，并确认 `backend/public/uploads` 目录可写。

**Q：数据库连接失败？**
A：检查 `.env` 中 `DB_HOST` / `DB_USER` / `DB_PASS`，确认 MySQL 服务正常并放行端口。

**Q：查询性能慢？**
A：补充合适索引，启用 MySQL 慢查询日志分析；使用 OPcache 提升 PHP 性能。
