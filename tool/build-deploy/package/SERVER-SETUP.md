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
    ├── nginx-cms.rsky.cn.conf            # Nginx 配置模板
    └── SERVER-SETUP.md                   # 本文件

> `backend/.env` 已预置 cms.rsky.cn 生产参数（APP_DEBUG=false、APP_URL=https://cms.rsky.cn），
> 上传后仅需修改 DB_USER / DB_PASS / REDIS_PASSWORD / JWT_SECRET 四项。
```

## 上传后 5 步上线

### 1. 放置代码

把 `backend/` 上传到服务器，例如 `/www/wwwroot/rsky-cms/backend/`。

```bash
# 本地打包上传示例（或用宝塔/FTP 上传 zip 后解压）
scp rsky-deploy-package.zip root@<服务器IP>:/tmp/
ssh root@<服务器IP> 'cd /www/wwwroot && unzip /tmp/rsky-deploy-package.zip'
```

### 2. 建库导入

```bash
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS cms_rsky_cn DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; CREATE USER IF NOT EXISTS 'rsky_user'@'localhost' IDENTIFIED BY '<强密码>'; GRANT ALL ON cms_rsky_cn.* TO 'rsky_user'@'localhost'; FLUSH PRIVILEGES;"
mysql -u rsky_user -p cms_rsky_cn < /www/wwwroot/rsky-cms/backend/sql/cms_rsky_cn.sql
```

### 3. 配置环境变量

包内 `backend/.env` 已预置 cms.rsky.cn 生产参数，直接编辑即可：

```bash
cd /www/wwwroot/rsky-cms/backend
vim .env
# 必改 3 项：
#   DB_USER / DB_PASS          → 你创建的数据库账号
#   REDIS_PASSWORD             → Redis 密码（未设可留空）
#   JWT_SECRET                 → php -r "echo bin2hex(random_bytes(32));"
```

### 4. 权限与 Nginx

```bash
chown -R www:www runtime/ public/uploads/     # www 按实际 PHP-FPM 用户
cp ../deploy/nginx-cms.rsky.cn.conf /etc/nginx/conf.d/
# 修改 conf 中的 root 与 fastcgi_pass 后：
nginx -t && systemctl reload nginx
```

### 5. HTTPS 证书

```bash
certbot --nginx -d cms.rsky.cn       # 需先完成 DNS A 记录解析
```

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
