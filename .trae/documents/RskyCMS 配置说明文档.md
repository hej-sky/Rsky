# RskyCMS 配置说明文档

## 概述

本文档详细说明 RskyCMS 项目的配置方式，包括管理后台（admin）和后端（PHP）的多环境配置、代理配置、子目录部署等功能的配置方法及其影响。

---

## 一、前端项目配置

### 1.1 项目结构

RskyCMS 的前端分为管理后台和前台展示两部分：

- **admin**：管理后台系统，Vue 3 + TypeScript + Element Plus + Pinia + Vite，开发服务器端口 5173
- **前台展示页面**：静态 HTML 页面，位于 `backend/public/` 目录下，包含多个版本：
  - `backend/public/page/`：Vue CDN 版本（使用 Vue 3 CDN + Element Plus CDN）
  - `backend/public/page-jquery/`：jQuery 版本（使用 jQuery + Bootstrap）
  - `backend/public/h5/`：移动端 H5 页面
  - `backend/public/admin-cdn/`：CDN 版管理后台（纯静态 HTML，无需构建）

> **注意**：项目没有独立的 `frontend/` 目录，前台页面均为后端 public 目录下的静态 HTML 文件。

### 1.2 环境变量配置（admin）

admin 项目支持三种环境模式：
- **development**：开发环境
- **test**：测试环境
- **production**：生产环境

#### 配置文件命名规则

| 环境 | 配置文件 | 加载时机 |
|------|----------|----------|
| 开发 | `.env.development` | `npm run dev` |
| 测试 | `.env.test` | `npm run dev:test` / `npm run build:test` |
| 生产 | `.env.production` | `npm run build:prod` |

#### 配置项说明

| 配置项 | 默认值 | 说明 | 影响范围 |
|--------|--------|------|----------|
| `VITE_ROUTE_PREFIX` | api/admin/v1 | API 路由前缀，对应后台管理接口 | axios 请求路径 |
| `VITE_BASE_PATH` | `/admin/` | 部署基础路径（子目录） | 资源加载路径、路由基础路径 |
| `VITE_API_BASE_URL` | `http://localhost:8000/api/admin/v1` | API 基础 URL | axios baseURL |
| `VITE_PROXY_TARGET` | `http://localhost:8000` | 开发环境代理目标地址 | 开发时 API 请求转发 |
| `VITE_APP_ENV` | development/test/production | 当前环境标识 | 可用于代码中环境判断 |

#### 配置文件示例

**admin/.env.development**
```env
VITE_ROUTE_PREFIX=api/admin/v1
VITE_BASE_PATH=/admin/
VITE_API_BASE_URL=http://localhost:8000/api/admin/v1
VITE_PROXY_TARGET=http://localhost:8000
VITE_APP_ENV=development
```

**admin/.env.production**
```env
VITE_ROUTE_PREFIX=api/admin/v1
VITE_BASE_PATH=/admin/
VITE_API_BASE_URL=https://cms.rsky.com/api/admin/v1
VITE_PROXY_TARGET=https://cms.rsky.com
VITE_APP_ENV=production
```

### 1.3 Vite 配置文件

**配置位置**：`admin/vite.config.ts`

#### 关键配置项

```typescript
export default defineConfig(({ command, mode }) => {
    const env = loadEnv(mode, process.cwd(), '')
    return {
        base: env.VITE_BASE_PATH || '/',
        resolve: {
            alias: {
                '@': fileURLToPath(new URL('./src', import.meta.url))
            }
        },
        server: {
            port: 5173,
            proxy: {
                '/api/admin/v1': {
                    target: env.VITE_PROXY_TARGET || 'http://localhost:8000',
                    changeOrigin: true,
                }
            }
        }
    }
})
```

#### 配置影响说明

| 配置项 | 影响 |
|--------|------|
| `base` | HTML 中引用的 JS/CSS/图片路径前缀 |
| `server.port` | 开发服务器监听端口（5173） |
| `server.proxy` | 开发环境 API 请求转发规则（代理 `/api/admin/v1` 前缀） |
| `resolve.alias` | TypeScript 中 `@` 符号的路径映射 |

### 1.4 Vue Router 配置

**配置位置**：`admin/src/router/index.ts`

```typescript
const router = createRouter({
  history: createWebHistory(import.meta.env.VITE_BASE_PATH || '/'),
  routes
})
```

**配置影响**：`createWebHistory` 的参数决定路由的基础路径，必须与 Vite 的 `base` 配置保持一致。

### 1.5 API 请求配置

**配置位置**：`admin/src/config/index.ts`

```typescript
export default {
  route: {
    prefix: import.meta.env.VITE_ROUTE_PREFIX || 'adminApi',
  },
  api: {
    baseURL: import.meta.env.VITE_API_BASE_URL || `/${import.meta.env.VITE_ROUTE_PREFIX || 'adminApi'}`,
  },
}
```

**配置影响**：`api.baseURL` 作为 axios 的基础路径，所有 API 请求都会以此为前缀。

### 1.6 脚本命令（admin）

| 命令 | 环境 | 说明 |
|------|------|------|
| `npm run dev` | development | 启动开发服务器（默认） |
| `npm run dev:test` | test | 以测试环境配置启动开发服务器 |
| `npm run build` | production | 生产环境构建（默认） |
| `npm run build:test` | test | 测试环境构建 |
| `npm run build:prod` | production | 生产环境构建 |
| `npm run preview` | production | 预览生产构建结果 |
| `npm run preview:test` | test | 预览测试环境构建结果 |

### 1.7 前台静态页面配置

前台页面为静态 HTML 文件，无需 npm 构建，配置方式如下：

#### page/ 目录（Vue CDN 版）

- 配置文件：`backend/public/page/js/config.js`
- API 基础路径在此文件中设置
- 使用 Vue 3 CDN + Element Plus CDN，无需构建工具

#### page-jquery/ 目录（jQuery 版）

- 配置文件：`backend/public/page-jquery/js/config.js`
- 使用 jQuery + Bootstrap，无需构建工具

#### h5/ 目录（移动端）

- 移动端 H5 页面，独立 HTML 文件
- API 地址在各自页面中配置

#### admin-cdn/ 目录（CDN 版管理后台）

- 配置文件：`backend/public/admin-cdn/js/config.js`
- 纯静态 HTML 版本的管理后台，使用 Vue CDN + Element Plus CDN
- 无需 Node.js 环境，直接通过后端服务访问

---

## 二、后端 PHP 项目配置

### 2.1 环境变量配置

**配置文件**：`.env`（ThinkPHP 标准方式）

| 环境 | 配置文件 | 使用方式 |
|------|----------|----------|
| 开发 | `.env.development` | `cp .env.development .env` |
| 测试 | `.env.test` | `cp .env.test .env` |
| 生产 | `.env.production` | `cp .env.production .env` |

### 2.2 配置项分类说明

#### 2.2.1 应用基础配置

| 配置项 | 开发环境 | 生产环境 | 说明 |
|--------|----------|----------|------|
| `APP_DEBUG` | true | false | 是否开启调试模式，true 时显示详细错误信息 |
| `APP_ENV` | local | production | 当前环境标识 |

#### 2.2.2 数据库配置

| 配置项 | 说明 |
|--------|------|
| `DB_TYPE` | 数据库类型（mysql） |
| `DB_HOST` | 数据库主机地址 |
| `DB_NAME` | 数据库名称 |
| `DB_USER` | 数据库用户名 |
| `DB_PASS` | 数据库密码 |
| `DB_PORT` | 数据库端口（默认 3306） |
| `DB_CHARSET` | 数据库字符集（utf8mb4） |
| `DB_PREFIX` | 数据表前缀 |

#### 2.2.3 Redis 配置

| 配置项 | 说明 |
|--------|------|
| `REDIS_HOST` | Redis 主机地址 |
| `REDIS_PORT` | Redis 端口（默认 6379） |
| `REDIS_PASSWORD` | Redis 密码 |
| `REDIS_SELECT` | Redis 数据库索引 |

#### 2.2.4 缓存与会话配置

| 配置项 | 开发环境 | 生产环境 | 说明 |
|--------|----------|----------|------|
| `CACHE_DRIVER` | file | redis | 缓存驱动 |
| `SESSION_DRIVER` | file | redis | 会话驱动 |
| `SESSION_EXPIRE` | 7200 | 7200 | 会话过期时间（秒） |

#### 2.2.5 JWT 配置

| 配置项 | 说明 |
|--------|------|
| `JWT_SECRET` | JWT 签名密钥，**生产环境必须修改** |
| `JWT_EXPIRE` | Token 过期时间（秒） |

#### 2.2.6 日志配置

| 配置项 | 开发环境 | 生产环境 | 说明 |
|--------|----------|----------|------|
| `LOG_CHANNEL` | file | file | 日志通道 |
| `LOG_LEVEL` | debug | warning | 日志级别 |
| `LOG_MAX_FILES` | 30 | 90 | 日志文件保留数量 |

#### 2.2.7 文件上传配置

| 配置项 | 说明 |
|--------|------|
| `UPLOAD_MAX_SIZE` | 最大上传文件大小（字节） |
| `UPLOAD_ALLOW_TYPES` | 允许上传的文件类型 |

#### 2.2.8 CORS 配置

| 配置项 | 开发环境 | 生产环境 | 说明 |
|--------|----------|----------|------|
| `CORS_ORIGINS` | 多个域名 | 指定域名 | 允许的跨域来源 |
| `CORS_ALLOWED_METHODS` | GET,POST,PUT,DELETE,PATCH,OPTIONS | 同上 | 允许的 HTTP 方法 |
| `CORS_ALLOWED_HEADERS` | Content-Type,Authorization,X-Requested-With | 同上 | 允许的请求头 |
| `CORS_ALLOW_CREDENTIALS` | true | true | 是否允许携带凭证 |
| `CORS_MAX_AGE` | 86400 | 86400 | 预检请求缓存时间（秒） |

> **重要提示**：当 `CORS_ORIGINS=*` 且 `CORS_ALLOW_CREDENTIALS=true` 时，浏览器会拒绝此组合（CORS 规范不允许通配符来源与凭证模式同时使用）。如果需要携带凭证，必须指定具体的域名列表。

#### 2.2.9 登录安全配置

| 配置项 | 说明 |
|--------|------|
| `LOGIN_MAX_ATTEMPTS` | 最大登录尝试次数 |
| `LOGIN_LOCKOUT_TIME` | 登录锁定时间（秒） |

#### 2.2.10 密码策略配置

| 配置项 | 开发环境 | 生产环境 | 说明 |
|--------|----------|----------|------|
| `PASSWORD_MIN_LENGTH` | 6 | 8 | 密码最小长度 |
| `PASSWORD_REQUIRE_SPECIAL` | false | true | 是否要求特殊字符 |
| `PASSWORD_REQUIRE_NUMBER` | false | true | 是否要求数字 |
| `PASSWORD_REQUIRE_UPPERCASE` | false | true | 是否要求大写字母 |

#### 2.2.11 微信配置

| 配置项 | 说明 |
|--------|------|
| `WECHAT_APPID` | 微信公众号 AppID |
| `WECHAT_APPSECRET` | 微信公众号 AppSecret |
| `WECHAT_TOKEN` | 微信服务器配置 Token |
| `WECHAT_ENCODING_AES_KEY` | 消息加密密钥 |

#### 2.2.12 路由前缀配置

| 配置项 | 默认值 | 说明 |
|--------|--------|------|
| `ROUTE_PREFIX_FRONTEND` | api/v1 | 前台 API 路由前缀 |
| `ROUTE_PREFIX_ADMIN` | api/admin/v1 | 后台管理 API 路由前缀 |

路由前缀配置文件位于 `backend/config/route-prefix.php`，路由定义在 `backend/route/app.php` 中使用分组前缀：
- 前台接口：`/api/v1/xxx`（如 `/api/v1/user/login`）
- 后台接口：`/api/admin/v1/xxx`（如 `/api/admin/v1/auth/login`）

---

## 三、子目录部署配置

### 3.1 场景说明

当管理后台需要部署到网站的子目录时（如 `http://example.com/admin/`），需要进行以下配置：

### 3.2 配置步骤

#### 步骤 1：设置环境变量

```env
VITE_BASE_PATH=/admin/
```

**注意**：路径必须以 `/` 开头和结尾。

#### 步骤 2：验证配置一致性

确保以下配置保持一致：

| 配置位置 | 配置项 | 值 |
|----------|--------|------|
| vite.config.ts | `base` | `env.VITE_BASE_PATH` |
| router/index.ts | `createWebHistory()` | `import.meta.env.VITE_BASE_PATH` |
| index.html | 资源引用 | 自动使用 base 路径 |

#### 步骤 3：构建部署

```bash
# 设置环境变量
echo "VITE_BASE_PATH=/admin/" > .env.production

# 构建
npm run build:prod

# 将 dist 目录部署到服务器的 /admin/ 目录
```

### 3.3 配置影响示例

假设部署路径为 `/admin/`：

**配置前**（默认根路径）：
- JS 文件路径：`/assets/app.js`
- CSS 文件路径：`/assets/style.css`
- 路由路径：`/login`, `/dashboard`

**配置后**（子目录路径）：
- JS 文件路径：`/admin/assets/app.js`
- CSS 文件路径：`/admin/assets/style.css`
- 路由路径：`/admin/login`, `/admin/dashboard`

---

## 四、代理配置

### 4.1 开发环境代理

**用途**：开发环境下将 API 请求转发到后端服务器，避免跨域问题。

**配置位置**：`admin/vite.config.ts`

```typescript
server: {
  proxy: {
    '/api/admin/v1': {
      target: env.VITE_PROXY_TARGET || 'http://localhost:8000',
      changeOrigin: true,
    }
  }
}
```

### 4.2 配置说明

| 配置项 | 说明 |
|--------|------|
| `/api/admin/v1` | 需要代理的路径前缀（后台管理 API） |
| `target` | 目标服务器地址 |
| `changeOrigin` | 是否修改请求头的 Host 字段 |

### 4.3 工作原理

```
浏览器请求 → http://localhost:5173/api/admin/v1/auth/login
           ↓ (Vite 代理转发)
           http://localhost:8000/api/admin/v1/auth/login
           ↓ (后端处理)
           返回响应
```

### 4.4 生产环境注意事项

生产环境不需要 Vite 代理，需要通过以下方式处理：

1. **Nginx 反向代理**（推荐）：
```nginx
location /api/admin/v1/ {
  proxy_pass http://backend:8000/api/admin/v1/;
  proxy_set_header Host $host;
}

location /api/v1/ {
  proxy_pass http://backend:8000/api/v1/;
  proxy_set_header Host $host;
}
```

2. **前端直接请求后端地址**：
```typescript
// 在生产环境配置中设置完整的 API 地址
VITE_API_BASE_URL=https://cms.rsky.com/api/admin/v1
```

---

## 五、配置最佳实践

### 5.1 环境分离原则

- **开发环境**：使用本地数据库，开启调试模式
- **测试环境**：使用独立测试数据库，数据可随时清空
- **生产环境**：使用正式数据库，关闭调试模式，加强安全配置

### 5.2 敏感信息管理

- 不要将 `.env` 文件提交到版本控制
- 使用环境变量管理敏感信息（数据库密码、密钥等）
- 生产环境的 JWT_SECRET 必须与开发/测试环境不同

### 5.3 配置文件管理

```
# .gitignore 应包含
.env
.env.local
dist/
node_modules/
```

### 5.4 多环境切换命令

**管理后台（admin）**：
```bash
# 开发环境
cd admin && npm run dev

# 测试环境开发
cd admin && npm run dev:test

# 生产环境构建
cd admin && npm run build:prod
```

**后端**：
```bash
# 切换到开发环境
cd backend && cp .env.development .env

# 切换到生产环境
cd backend && cp .env.production .env

# 启动后端服务
cd backend && php think run
```

---

## 六、常见问题

### Q1：资源加载失败（404）

**原因**：部署到子目录时 `VITE_BASE_PATH` 配置不正确

**解决方案**：
1. 确认 `VITE_BASE_PATH` 以 `/` 开头和结尾
2. 确认所有配置文件中的 `base` 和路由配置使用相同的值
3. 重新构建项目

### Q2：开发环境 API 请求失败

**原因**：代理配置不正确或后端服务未启动

**解决方案**：
1. 确认后端服务运行在 `VITE_PROXY_TARGET` 指定的地址（默认 `http://localhost:8000`）
2. 确认代理路径前缀 `/api/admin/v1` 与后端路由前缀一致
3. 检查浏览器控制台的网络请求是否正确转发

### Q3：生产环境跨域问题

**原因**：后端 CORS 配置未允许前端域名

**解决方案**：
1. 在 `.env` 中设置 `CORS_ORIGINS` 为前端域名列表（逗号分隔）
2. **切勿**将 `CORS_ORIGINS` 设为 `*` 同时将 `CORS_ALLOW_CREDENTIALS` 设为 `true`，浏览器会拒绝此组合
3. 配置 Nginx 添加正确的 CORS 响应头

### Q4：JWT Token 验证失败

**原因**：前后端 JWT_SECRET 不一致

**解决方案**：
1. 确认前端请求携带的 Token 使用正确的密钥生成
2. 确保前后端使用相同的 `JWT_SECRET`

### Q5：前台静态页面 API 请求失败

**原因**：静态页面中的 API 地址配置不正确

**解决方案**：
1. 检查 `backend/public/page/js/config.js` 中的 API 基础路径
2. 检查 `backend/public/page-jquery/js/config.js` 中的 API 基础路径
3. 确保路径指向正确的后端地址和路由前缀（`/api/v1/`）

---

## 附录：配置文件清单

### 管理后台配置文件

| 文件路径 | 说明 |
|----------|------|
| `admin/.env.development` | admin 开发环境配置 |
| `admin/.env.test` | admin 测试环境配置 |
| `admin/.env.production` | admin 生产环境配置 |
| `admin/vite.config.ts` | admin Vite 配置 |
| `admin/src/router/index.ts` | admin 路由配置 |
| `admin/src/config/index.ts` | admin API 配置 |

### 前台静态页面配置文件

| 文件路径 | 说明 |
|----------|------|
| `backend/public/page/js/config.js` | Vue CDN 版前台配置 |
| `backend/public/page-jquery/js/config.js` | jQuery 版前台配置 |
| `backend/public/admin-cdn/js/config.js` | CDN 版管理后台配置 |

### 后端配置文件

| 文件路径 | 说明 |
|----------|------|
| `backend/.env` | 后端环境变量配置（ThinkPHP 标准） |
| `backend/.env.example` | 后端环境变量示例 |
| `backend/config/app.php` | 应用配置 |
| `backend/config/database.php` | 数据库配置 |
| `backend/config/cors.php` | CORS 配置 |
| `backend/config/route-prefix.php` | 路由前缀配置 |

---

**文档版本**：v1.1
**更新时间**：2026-05-24
**适用项目**：RskyCMS
