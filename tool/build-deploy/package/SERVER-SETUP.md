# RskyCMS 服务器部署包（cms.rsky.cn）

> 本包已包含全部编译产物与 PHP 依赖（vendor），服务器上**无需 Node / composer**，只需 Nginx + PHP 8.2 + MySQL + Redis。
> 完整版文档见仓库 `docs/线上部署指南-cms.rsky.cn.md`；本文件是上传后的最短操作清单。

## 包内容

```
rsky-deploy-package/
├── backend/                  # 后端完整代码（含 vendor 依赖，免 composer install）
│   ├── public/               # 站点根目录（Nginx root 指向这里）
│   │   ├── admin/            # 后台管理 SPA（已编译，含 .gz 预压缩）
│   │   ├── app/              # 前台展示 SPA（已编译，含 .gz 预压缩）
│   │   ├── readme/           # 项目文档站（静态）
│   │   ├── uploads/          # 用户上传目录（需写权限）
│   │   └── index.php         # 唯一入口
│   ├── sql/                  # 数据库初始化脚本（cms_rsky_cn.sql）
│   └── vendor/               # PHP 依赖（已安装）
└── deploy/                   # 部署辅助文件
    ├── nginx-cms.rsky.cn.conf            # Nginx 配置（宝塔版，与仓库 server.conf 相同）
    └── SERVER-SETUP.md                   # 本文件

> `backend/.env` 已预置 cms.rsky.cn 生产参数（APP_DEBUG=false、APP_URL=https://cms.rsky.cn），
> 上传后仅需修改 DB_USER / DB_PASS / REDIS_PASSWORD / JWT_SECRET 四项。
```

## 上传后 5 步上线

> 以下路径按服务器现有宝塔站点 `/www/wwwroot/cms.rsky.cn/` 编写（Nginx root 已指向其 `public/` 子目录）。

### 1. 放置代码

把包内 `backend/` **的内容**复制到站点目录 `/www/wwwroot/cms.rsky.cn/`（最终 `public/index.php` 应位于 `/www/wwwroot/cms.rsky.cn/public/index.php`）：

```bash
# 本地打包上传示例（或用宝塔面板上传 zip 后解压）
scp rsky-deploy-package.zip root@<服务器IP>:/tmp/
ssh root@<服务器IP> 'cd /tmp && unzip -o rsky-deploy-package.zip && cp -a rsky-deploy-package/backend/. /www/wwwroot/cms.rsky.cn/'
```

### 2. 建库导入

```bash
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS cms_rsky_cn DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; CREATE USER IF NOT EXISTS 'rsky_user'@'localhost' IDENTIFIED BY '<强密码>'; GRANT ALL ON cms_rsky_cn.* TO 'rsky_user'@'localhost'; FLUSH PRIVILEGES;"
mysql -u rsky_user -p cms_rsky_cn < /www/wwwroot/cms.rsky.cn/sql/cms_rsky_cn.sql
```

### 3. 配置环境变量

包内 `.env` 已随代码复制到 `/www/wwwroot/cms.rsky.cn/.env`，直接编辑即可：

```bash
cd /www/wwwroot/cms.rsky.cn
vim .env
# 必改 4 项：
#   DB_USER / DB_PASS          → 你创建的数据库账号
#   REDIS_PASSWORD             → Redis 密码（未设可留空）
#   JWT_SECRET                 → php -r "echo bin2hex(random_bytes(32));"
```

### 4. 权限与 Nginx

```bash
cd /www/wwwroot/cms.rsky.cn
chown -R www:www runtime/ public/uploads/     # www 按实际 PHP-FPM 用户
```

Nginx 用仓库/包内 `deploy/nginx-cms.rsky.cn.conf`（宝塔版，root 已是 `/www/wwwroot/cms.rsky.cn/public`）：

- **宝塔面板**：站点设置 → 配置文件 → 用该 conf 全量替换保存（SSL 证书路径、HTTP/HTTPS 跳转等宝塔标记已保留）
- 或命令行替换 `/www/server/panel/vhost/nginx/cms.rsky.cn.conf` 后：

```bash
nginx -t && nginx -s reload
```

### 5. HTTPS 证书

服务器已在宝塔配置证书（conf 中 `/www/server/panel/vhost/cert/cms.rsky.cn/`），**无需 certbot**；只需确认证书在有效期内，宝塔会自动续签（Let's Encrypt）。

## 上线验证（全部应为 200/JSON）

| 链接 | 预期 |
|------|------|
| https://cms.rsky.cn/admin/ | 后台登录页 |
| https://cms.rsky.cn/app/ | 前台首页 |
| https://cms.rsky.cn/readme/ | 文档站 |
| https://cms.rsky.cn/api/v1/config/list | JSON 数据 |
| https://cms.rsky.cn/uploads/ | 目录存在（图片上传后可访问） |

微信回调（需在微信后台配置）：
- 公众号服务器地址：`https://cms.rsky.cn/wechat/handle`
- 支付回调：`https://cms.rsky.cn/order/index/notify`
- 小程序 request/web-view 合法域名：`https://cms.rsky.cn`

## 安全提示

- `APP_DEBUG=false`、`APP_ENV=production` 已预置，请勿开启调试
- `JWT_SECRET` 必须重新生成，不可沿用示例值
- 数据库使用专用账号，禁用 root 直连
- 首次登录后台后请立即修改管理员密码
