# RskyCMS 线上部署指南（cms.rsky.cn）

> 目标：把 RskyCMS 部署到线上服务器，统一使用域名 **`https://cms.rsky.cn`**（单域名同源拓扑：API、后台、前台、文档站全部在同一个域名下）。
> 本文是针对 cms.rsky.cn 的实操手册；通用部署说明见 [DEPLOY.md](../DEPLOY.md)，打包脚本见 [打包部署.md](./打包部署.md)，域名/链接生成规则见 [URL与域名统一方案](./URL与域名统一方案-2026-12-20.md)。

---

## 一、部署拓扑总览

```
                        https://cms.rsky.cn (Nginx, root=backend/public)
                        ├── /api/v1/...            前台 API（ThinkPHP）
                        ├── /api/admin/v1/...      后台 API（ThinkPHP）
                        ├── /admin/                后台管理 SPA（Vue）
                        ├── /app/                  前台展示 SPA（Vue）
                        ├── /readme/               项目文档站（静态）
                        ├── /h5-mini/              小程序 H5 包（可选）
                        ├── /h5/ /site/ /page/     其他前端方案（可选）
                        ├── /uploads/              用户上传文件
                        ├── /static/               静态资源（预压缩 .gz）
                        ├── /wechat/handle         微信公众号服务器回调
                        └── /order/index/notify    微信支付回调
```

所有链接都是**同源相对路径**，前端构建时 `VITE_PUBLIC_ORIGIN` 留空即可；对外域名只由后端 `.env` 的 `APP_URL` 决定。

---

## 二、服务器环境要求

| 组件 | 版本要求 | 说明 |
|------|---------|------|
| Linux | Ubuntu 22.04 / Debian 12 / Rocky 9 | 亦可 Docker / 宝塔 |
| Nginx | 1.18+ | Web 入口 + HTTPS |
| PHP | **8.2+** | 扩展：pdo_mysql、mbstring、openssl、gd、fileinfo、redis、curl |
| MySQL | 5.7+（推荐 8.0） | 数据库名建议 `cms_rsky_cn` |
| Redis | 6.0+ | 缓存 + 会话（生产推荐） |
| Node.js | 22.12+ | 仅构建机需要（可在本地构建后上传） |
| Composer | 2.x | PHP 依赖 |

---

## 三、部署步骤

### 步骤 1：获取代码

```bash
# 方式 A：服务器上 git 拉取
cd /www/wwwroot
git clone https://gitee.com/hejsky/rsky-cms.git rsky-cms
cd rsky-cms

# 方式 B：本地构建后整体上传（推荐，构建机需 Node 22）
# 本地执行构建（见步骤 2），然后把整个项目（或 backend/public + backend 核心）上传服务器
```

### 步骤 2：构建前端产物（本地或 CI 执行）

```powershell
# Windows 本地（一键构建并部署到 backend/public）
cd tool\build-deploy
.\build-and-deploy.ps1
```

```bash
# Linux/macOS 手动构建
cd admin     && npm ci && npm run build:prod   # 产物 admin/dist  → backend/public/admin/
cd frontend  && npm ci && npm run build:prod   # 产物 frontend/dist → backend/public/app/

# 小程序 H5 包（可选）
cd miniprogram && npm ci && npm run build:h5   # 产物 → backend/public/h5-mini/
```

构建前确认 `frontend/.env.production`、`admin/.env.production`：
- `VITE_PUBLIC_ORIGIN` **留空**（生产同源，链接生成 `https://cms.rsky.cn/...` 由后端 `APP_URL` 决定）
- `VITE_BASE_PATH=/app/`（前台基础路径，保持默认）

> 构建会生成 `.gz` 预压缩文件，配合 Nginx `gzip_static on;` 生效。

### 步骤 3：安装后端依赖

```bash
cd /www/wwwroot/rsky-cms/backend
composer install --no-dev --optimize-autoloader
```

### 步骤 4：创建数据库并导入

```bash
mysql -u root -p -e "CREATE DATABASE cms_rsky_cn DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p cms_rsky_cn < sql/cms_rsky_cn.sql
# 可选：测试数据 sql/data_test.sql（生产不要导入）
```

### 步骤 5：配置生产环境变量

```bash
cd /www/wwwroot/rsky-cms/backend
cp .example.env .env
vim .env.production      # 生产参数写在这里（不要提交到 git）
```

**生产 `.env.production` 关键项（cms.rsky.cn 专用）：**

```env
# —— 应用（生产必须）——
APP_DEBUG = false
APP_ENV = production

# ★ 站点对外访问基址：全站唯一对外域名真源（分享链接/回调/二维码都由它生成）
APP_URL = https://cms.rsky.cn

# 前台 SPA 基础路径（与 frontend 的 VITE_BASE_PATH 一致）
FRONTEND_BASE_PATH = /app

# —— 数据库 ——
DB_HOST = 127.0.0.1
DB_NAME = cms_rsky_cn
DB_USER = rsky_user            # 专用账号，不要用 root
DB_PASS = <强密码>
DB_PORT = 3306

# —— Redis（生产推荐）——
REDIS_HOST = 127.0.0.1
REDIS_PORT = 6379
REDIS_PASSWORD = <如设置了密码>
CACHE_DRIVER = redis
SESSION_DRIVER = redis

# —— 安全 ——
JWT_SECRET = <64位强随机hex，可用: php -r "echo bin2hex(random_bytes(32));">
JWT_EXPIRE = 7200

# CORS：单域名同源部署时留空即可（自动回退 APP_URL）
# CORS_ORIGINS = https://cms.rsky.cn

LOG_CHANNEL = file
LOG_LEVEL = warning
```

### 步骤 6：目录权限

```bash
cd /www/wwwroot/rsky-cms/backend
chmod -R 755 runtime/
chmod -R 755 public/uploads/
chown -R www:www runtime/ public/uploads/     # 用户名按实际 PHP-FPM 运行身份
```

### 步骤 7：Nginx 配置（cms.rsky.cn）

**首选：直接使用仓库根目录的 `server.conf`（服务器宝塔版，已按实际站点调好）**，内容与部署包 `deploy/nginx-cms.rsky.cn.conf` 一致。要点：

- `root /www/wwwroot/cms.rsky.cn/public` — 与宝塔站点目录一致，`backend/` 内容复制到 `/www/wwwroot/cms.rsky.cn/`
- SSL/QUIC、HTTP→HTTPS 跳转、宝塔证书路径均已按服务器现状保留
- `include enable-php-84.conf` — 服务器 PHP 8.4（包基于 8.2 开发测试，ThinkPHP 8 兼容；如有问题且面板装有 8.2 可改回 `enable-php-82.conf`）
- `gzip_static on` — 直接使用前端产物自带的 `.gz` 预压缩文件
- 上传目录 `^~ /uploads/` 内嵌 PHP 执行禁止（403）
- API（`^/api/`）、原生视图（`^/web/`、`^/manage/`）→ `try_files ... /index.php?s=$uri&$query_string` 交给 ThinkPHP
- SPA 回退：`/admin/`、`/app/` alias + `try_files ... /xxx/index.html`；`/readme/`、`/runtime/`、`/page/` 等静态目录 `=404`
- 根路径 `/` → 302 `/app/`；未知路径 → `rewrite ^(.*)$ /index.php?s=$1 last`（微信回调 `/wechat/handle`、支付回调 `/order/index/notify` 均走此规则）
- 静态资源指纹文件缓存 1 年；`.env/.git/.htaccess` 等敏感文件 404

应用方式（二选一）：

```bash
# 宝塔面板：站点设置 → 配置文件 → 全量替换保存
# 或命令行：
cp server.conf /www/server/panel/vhost/nginx/cms.rsky.cn.conf
nginx -t && nginx -s reload
```

<details>
<summary>附：通用裸 Nginx 版配置（非宝塔环境参考）</summary>

```nginx
# /etc/nginx/conf.d/cms.rsky.cn.conf
server {
    listen 80;
    server_name cms.rsky.cn;
    return 301 https://$host$request_uri;      # 强制 HTTPS
}

server {
    listen 443 ssl http2;
    server_name cms.rsky.cn;

    # 证书（certbot 或自行购买，见步骤 8）
    ssl_certificate     /etc/letsencrypt/live/cms.rsky.cn/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/cms.rsky.cn/privkey.pem;

    root /www/wwwroot/rsky-cms/backend/public;   # ← 唯一入口：backend/public
    index index.php;
    charset utf-8;
    client_max_body_size 20m;

    # 预压缩静态文件（前端构建已生成 .gz）
    gzip_static on;
    gzip on;
    gzip_types text/css application/javascript application/json image/svg+xml;

    # 所有未知路径交给 ThinkPHP（API + 回调路由都在这里）
    location / {
        try_files $uri $uri/ /index.php$is_args$args;
    }

    # 后台管理 SPA（history 路由回退）
    location /admin/ {
        try_files $uri $uri/ /admin/index.html;
    }

    # 前台展示 SPA（history 路由回退）
    location /app/ {
        try_files $uri $uri/ /app/index.html;
    }

    # 项目文档站（纯静态）
    location /readme/ {
        expires 1h;
        try_files $uri $uri/ /readme/index.html;
    }

    # 上传目录：禁止执行脚本
    location /uploads/ {
        expires 30d;
        access_log off;
        location ~ \.(php|php5|phtml)$ { deny all; }
    }

    # 静态资源长缓存
    location ^~ /static/ {
        expires 1y;
        add_header Cache-Control "public, immutable";
        access_log off;
    }

    # PHP-FPM
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;   # 按实际调整（宝塔等）
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # 禁止访问隐藏文件
    location ~ /\.(env|git|ht) { deny all; }
    location ~ ^/(runtime|vendor|app|config|route|modules|sql|tests)/ { deny all; }  # public 之外的保护（若 root 指到 backend/ 则必须；指到 backend/public/ 时可去掉）
}
```

> 注：`root` 指向 `backend/public` 时，最后一条目录保护通常不需要（敏感目录不在 public 内），保留 `location ~ /\.(env|git)` 即可。

```bash
nginx -t && systemctl reload nginx
```

</details>

### 步骤 8：HTTPS 证书

> 服务器已通过宝塔配置证书（`/www/server/panel/vhost/cert/cms.rsky.cn/`），此步骤仅适用于非宝塔的裸环境。

```bash
# Let's Encrypt 免费证书（自动续期）
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d cms.rsky.cn
sudo systemctl status certbot.timer    # 自动续期定时器
```

**前提**：域名 `cms.rsky.cn` 的 DNS A 记录已解析到本服务器公网 IP（`ping cms.rsky.cn` 验证）。

### 步骤 9：重启与验证

```bash
systemctl restart php8.2-fpm nginx
# 健康检查
curl -I https://cms.rsky.cn/api/v1/config/list
curl -I https://cms.rsky.cn/admin/
curl -I https://cms.rsky.cn/app/
curl -I https://cms.rsky.cn/readme/
```

---

## 四、访问链接清单（部署完成后的全部入口）

### 4.1 用户/管理员入口

| 链接 | 说明 |
|------|------|
| `https://cms.rsky.cn/app/` | **前台展示站首页**（Vue SPA） |
| `https://cms.rsky.cn/admin/` | **后台管理登录页** |
| `https://cms.rsky.cn/readme/` | **项目文档站首页** |
| `https://cms.rsky.cn/readme/docs/guide.html` | 快速上手指南 |
| `https://cms.rsky.cn/readme/docs/backend.html` / `admin.html` / `frontend.html` / `tools.html` | 各端文档 |
| `https://cms.rsky.cn/readme/about.html` | 项目综合介绍 |

### 4.2 前台页面路由（/app/ 之下，Vue history 路由）

| 链接 | 说明 |
|------|------|
| `https://cms.rsky.cn/app/login` / `register` | 登录 / 注册 |
| `https://cms.rsky.cn/app/user` | 用户中心（需登录） |
| `https://cms.rsky.cn/app/module/{模块}/{页面}` | 模块页面（如 `/app/module/content/content-list`） |
| `https://cms.rsky.cn/app/module/content/content-detail/{slug}` | 内容详情 |
| `https://cms.rsky.cn/app/module/page/page-detail/{slug}` | 单页详情 |
| `https://cms.rsky.cn/app/content/{slug}` | 内容分享短链（后台复制链接生成） |
| `https://cms.rsky.cn/app/page/{slug}` | 单页分享短链 |

### 4.3 API 接口

| 前缀 | 说明 |
|------|------|
| `https://cms.rsky.cn/api/v1/...` | **前台 API**（如 `/api/v1/config/list`、`/api/v1/nav/tree`） |
| `https://cms.rsky.cn/api/admin/v1/...` | **后台 API**（JWT 鉴权，如 `/api/admin/v1/auth/login`） |

### 4.4 第三方回调（需要在微信后台配置）

| 链接 | 用途 | 配置位置 |
|------|------|---------|
| `https://cms.rsky.cn/wechat/handle` | 公众号服务器回调（消息/事件） | 公众号后台 → 基本配置 → 服务器地址(URL) |
| `https://cms.rsky.cn/order/index/notify` | 微信支付回调 | 微信支付商户平台 + 后台「支付配置页」显示的地址 |
| `https://cms.rsky.cn/wechat/callback` | 网页授权 OAuth 回调 | 公众号后台 → 网页授权域名 |

### 4.5 其他前端方案（按需部署，未部署则 404）

| 链接 | 说明 |
|------|------|
| `https://cms.rsky.cn/h5-mini/` | 小程序 H5 包（`miniprogram build:h5` 后部署） |
| `https://cms.rsky.cn/h5/` | 小程序 H5（旧目录） |
| `https://cms.rsky.cn/site/` | ThinkPHP 模板站方案 |
| `https://cms.rsky.cn/admin-cdn/` | CDN 版后台方案 |
| `https://cms.rsky.cn/admin-layui/` | Layui 版后台方案 |
| `https://cms.rsky.cn/page/` / `page-jquery/` | jQuery 轻量方案 |
| `https://cms.rsky.cn/static/images/...` | 共享静态资源（分享缩略图等） |

### 4.6 微信小程序（appid wxeee30db4277a5bd2）需要在微信公众平台配置

| 配置项 | 值 |
|--------|-----|
| request 合法域名 | `https://cms.rsky.cn` |
| web-view 业务域名 | `https://cms.rsky.cn`（需下载校验文件放到 `backend/public/` 根目录） |
| 小程序内 H5 页 | `https://cms.rsky.cn/app/page/{slug}` 等 |

> 小程序 API 地址：在 `miniprogram` 构建时通过 `VITE_API_BASE_URL=https://cms.rsky.cn/api/v1` 指定（或发布前在 `src/utils/api.js` 校验处确认已配置）。

---

## 五、部署验收清单

按 [URL与域名统一方案 §4.5](./URL与域名统一方案-2026-12-20.md) 逐项核对（生产列）：

- [ ] `https://cms.rsky.cn/admin/` 登录后台成功
- [ ] 后台「内容列表 → 复制链接」生成 `https://cms.rsky.cn/app/module/content/content-detail/<slug>` 且能打开
- [ ] 支付配置页显示回调地址 = `https://cms.rsky.cn/order/index/notify`（不带端口）
- [ ] 微信配置页显示服务器地址 = `https://cms.rsky.cn/wechat/handle`
- [ ] 分享二维码指向 `https://cms.rsky.cn/app/content/<slug>` 能打开
- [ ] 前台「项目介绍」跳转 `https://cms.rsky.cn/readme/`
- [ ] `https://cms.rsky.cn/api/v1/` 正常返回 JSON（404 路由也应返回 JSON 而非 HTML 错误页）
- [ ] 上传一张图片成功且 `https://cms.rsky.cn/uploads/...` 可访问
- [ ] 检查 `.env` 中 `APP_DEBUG=false`（访问不存在的路由不暴露堆栈）
- [ ] `php think` 命令行可用（如需执行任务）

## 六、常见问题

| 现象 | 原因/解决 |
|------|----------|
| 页面 404 但首页正常 | Nginx 缺 `/app/`、`/admin/` 的 `try_files` 回退规则 |
| 接口全部 500 | `.env` 未配置 / `runtime/` 无写权限 / PHP 扩展缺失，看 `backend/runtime/log/` |
| 分享链接带端口或 localhost | `APP_URL` 未配置或前端构建时误配 `VITE_PUBLIC_ORIGIN`，生产应为空 |
| 静态资源 404 | 构建产物未复制到 `backend/public/admin|app`；`root` 必须指到 `backend/public` |
| CORS 报错 | 单域名同源不应出现；若分域名部署需配置 `CORS_ORIGINS` |
| Redis 连接失败 | `REDIS_PASSWORD` 未对齐、`CACHE_DRIVER=redis` 但未装 redis 扩展（可临时改回 `file`） |
| 微信回调验签失败 | 公众号后台 IP 白名单、服务器 Token 与后台「微信配置」不一致 |
