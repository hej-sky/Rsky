# Backend 使用文档

RskyCMS 后端服务基于 **ThinkPHP 8** + **PHP 8** 构建，采用 RESTful API 架构，提供完整的内容管理系统后端能力。

---

## 环境要求

| 环境 | 版本要求 | 说明 |
| :--- | :--- | :--- |
| PHP | >= 8.0.0 | 推荐使用 PHP 8.1+ 以获得最佳性能 |
| MySQL | >= 5.7 | 推荐使用 MySQL 8.0+，字符集 `utf8mb4` |
| Composer | >= 2.0 | PHP 依赖管理工具 |
| 扩展要求 | PDO, MBString, OpenSSL, JSON | PHP 必须启用的扩展 |

---

## 安装部署流程

### 1. 下载项目

```bash
git clone https://gitee.com/your-repo/rsky-cms.git
cd rsky-cms/backend
```

### 2. 安装 Composer 依赖

```bash
composer install
```

如果安装过程中遇到网络问题，可以使用国内镜像：

```bash
composer config -g repo.packagist composer https://mirrors.aliyun.com/composer/
composer install
```

### 3. 配置数据库

复制环境变量配置文件：

```bash
cp .env.production .env
```

编辑 `.env` 文件，修改数据库配置：

```env
# 应用配置
APP_DEBUG = true
APP_ENV = development

# 数据库配置
DB_TYPE = mysql
DB_HOST = 127.0.0.1
DB_NAME = rsky_cms
DB_USER = root
DB_PASS = your_password
DB_PORT = 3306
DB_CHARSET = utf8mb4
DB_PREFIX =

# JWT 配置（使用 openssl rand -base64 48 生成密钥）
JWT_SECRET = your_jwt_secret_key
JWT_EXPIRE = 7200

# CORS 配置（根据前端地址修改）
CORS_ORIGINS = http://localhost:8000,http://localhost:5173
```

### 4. 导入数据库

执行数据库初始化脚本：

```bash
mysql -u root -p rsky_cms < sql/init.sql
```

或者在 MySQL 客户端中执行：

```sql
CREATE DATABASE rsky_cms DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rsky_cms;
SOURCE sql/init.sql;
```

### 5. 安装模块

使用 ThinkPHP 命令行工具安装所需模块：

```bash
php think module:install content
php think module:install page
php think module:install advert
php think module:install tag
php think module:install friendlink
php think module:install guestbook
php think module:install wechat
```

### 6. 启动服务

```bash
# 默认端口（8000）
php think run

# 指定端口
php think run -p 8000
```

启动成功后，访问以下地址验证服务：

- 首页：`http://localhost:8000/`
- 后台管理：`http://localhost:8000/manage/`
- 前台展示：`http://localhost:8000/web/`
- API 服务：`http://localhost:8000/api/v1/`

默认管理员账号：

| 字段 | 值 |
| :--- | :--- |
| 用户名 | `admin` |
| 密码 | `admin123` |

---

## 配置文件说明

项目采用 `.env` 环境变量文件进行配置，所有配置项均从 `.env` 文件中读取。

### 应用配置

```env
APP_DEBUG = true          # 调试模式，生产环境必须设为 false
APP_ENV = development     # 应用环境：development / production
DEFAULT_LANG = zh-cn      # 默认语言
```

### 数据库配置

```env
DB_TYPE = mysql           # 数据库类型：mysql / sqlite
DB_HOST = 127.0.0.1       # 数据库主机地址
DB_NAME = rsky_cms        # 数据库名称
DB_USER = root            # 数据库用户名（生产环境请勿使用 root）
DB_PASS = your_password   # 数据库密码
DB_PORT = 3306            # 数据库端口
DB_CHARSET = utf8mb4      # 字符集
DB_PREFIX =               # 表前缀，可为空
```

### Redis 配置（可选）

```env
REDIS_HOST = 127.0.0.1    # Redis 主机
REDIS_PORT = 6379         # Redis 端口
REDIS_PASSWORD =          # Redis 密码
REDIS_SELECT = 0          # 数据库索引
REDIS_TIMEOUT = 0         # 超时时间
REDIS_POOL = 5            # 连接池大小
```

### 缓存和会话配置

```env
CACHE_DRIVER = file       # 缓存驱动：file / redis
SESSION_DRIVER = file     # 会话驱动：file / redis
SESSION_EXPIRE = 7200     # 会话过期时间（秒）
```

### JWT 配置

```env
JWT_SECRET = your_secret  # JWT 签名密钥（生产环境必须使用强随机密钥）
JWT_EXPIRE = 7200         # Token 过期时间（秒）
```

生成 JWT 密钥：

```bash
openssl rand -base64 48
```

### 日志配置

```env
LOG_CHANNEL = file        # 日志通道：file
LOG_LEVEL = warning       # 日志级别：debug / info / notice / warning / error
LOG_MAX_FILES = 30        # 日志文件保留天数
```

### 上传配置

```env
UPLOAD_MAX_SIZE = 10485760                    # 最大上传大小（字节），默认 10MB
UPLOAD_ALLOW_TYPES = jpg,jpeg,png,gif,bmp,webp,svg  # 允许的文件类型
```

### CORS 配置

```env
CORS_ORIGINS = http://localhost:8000,http://localhost:5173  # 允许的源，多个用逗号分隔
CORS_ALLOWED_METHODS = GET,POST,PUT,DELETE,PATCH,OPTIONS    # 允许的 HTTP 方法
CORS_ALLOWED_HEADERS = Content-Type,Authorization,X-Requested-With  # 允许的请求头
CORS_ALLOW_CREDENTIALS = true     # 是否允许携带凭证
CORS_MAX_AGE = 86400              # 预检请求缓存时间（秒）
```

### 登录安全配置

```env
LOGIN_MAX_ATTEMPTS = 5      # 最大登录尝试次数
LOGIN_LOCKOUT_TIME = 900    # 锁定时间（秒），默认 15 分钟
```

### 密码策略（符合 OWASP 推荐标准）

```env
PASSWORD_MIN_LENGTH = 8             # 最小密码长度
PASSWORD_REQUIRE_SPECIAL = true     # 必须包含特殊字符
PASSWORD_REQUIRE_NUMBER = true      # 必须包含数字
PASSWORD_REQUIRE_UPPERCASE = true   # 必须包含大写字母
```

### 微信配置

```env
WECHAT_APPID = your_appid                       # 微信公众号 AppID
WECHAT_APPSECRET = your_appsecret               # 微信公众号 AppSecret
WECHAT_TOKEN = your_token                       # 微信服务器配置 Token
WECHAT_ENCODING_AES_KEY = your_aes_key          # 微信消息加密 AES Key
WECHAT_AUTH_SCOPE = snsapi_userinfo             # 微信授权作用域
WECHAT_LOGIN_ENABLED = 1                        # 启用微信快捷登录（1启用/0禁用）
WECHAT_WEB_AUTH_ENABLED = 0                     # 启用网页授权（1启用/0禁用）
```

### 路由前缀配置

```env
ROUTE_PREFIX_FRONTEND = api/v1      # 前台 API 前缀
ROUTE_PREFIX_ADMIN = api/admin/v1   # 后台 API 前缀
```

### Mock 测试配置

```env
MOCK_ENABLED = false    # 是否启用 Mock 模式（生产环境必须关闭）
MOCK_WECHAT = false     # 是否启用微信 Mock 模式（仅开发环境使用）
```

---

## API 开发指南

### 基础路径

| API 类型 | 路径前缀 | 说明 |
| :--- | :--- | :--- |
| 前台 API | `/api/v1/` | 供前端用户端调用 |
| 后台 API | `/api/admin/v1/` | 供后台管理端调用 |

### 认证方式

后端采用 **JWT（JSON Web Token）** 进行身份认证。

**获取 Token**

```bash
# 管理员登录
POST /api/admin/v1/auth/login

# 请求体
{
  "username": "admin",
  "password": "admin123"
}

# 响应
{
  "code": 200,
  "message": "登录成功",
  "data": {
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
  }
}
```

**携带 Token 请求**

在所有需要认证的接口请求头中添加：

```
Authorization: Bearer <token>
```

### 响应格式

所有 API 接口统一采用以下 JSON 响应格式：

```json
{
  "code": 200,
  "message": "success",
  "data": {}
}
```

| 状态码 | 说明 |
| :--- | :--- |
| 0 / 200 | 请求成功 |
| 400 | 请求参数错误 |
| 401 | 未授权（Token 无效或过期） |
| 403 | 无权限访问 |
| 404 | 资源不存在 |
| 500 | 服务器内部错误 |

### 分页响应格式

列表接口采用以下分页格式：

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "list": [
      { "id": 1, "title": "文章标题" },
      { "id": 2, "title": "文章标题2" }
    ],
    "total": 100,
    "page": 1,
    "size": 10
  }
}
```

分页参数说明：

| 参数 | 类型 | 默认值 | 说明 |
| :--- | :--- | :--- | :--- |
| `page` | int | 1 | 当前页码 |
| `size` | int | 10 | 每页条数 |

### 前台 API 接口（`/api/v1/`）

#### 用户模块

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/v1/user/register` | POST | 用户注册 | 无 |
| `/api/v1/user/login` | POST | 用户登录 | 无 |
| `/api/v1/user/info` | GET | 获取用户信息 | 需要 |
| `/api/v1/user/update` | POST | 更新用户信息 | 需要 |

#### 内容模块

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/v1/content/list` | GET | 内容列表 | 无 |
| `/api/v1/content/detail/:id` | GET | 内容详情 | 无 |
| `/api/v1/content/all` | GET | 获取所有内容 | 无 |

#### 分类模块

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/v1/category/all` | GET | 分类列表 | 无 |
| `/api/v1/category/tree` | GET | 分类树 | 无 |
| `/api/v1/category/allWithChildren` | GET | 带子级的分类列表 | 无 |

#### 单页模块

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/v1/page/all` | GET | 单页列表 | 无 |
| `/api/v1/page/detail/:id` | GET | 单页详情 | 无 |
| `/api/v1/page/list` | GET | 分页单页列表 | 无 |

#### 配置模块

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/v1/config/list` | GET | 配置列表 | 无 |
| `/api/v1/config/all` | GET | 获取所有配置 | 无 |
| `/api/v1/config/getValue` | GET | 获取配置值 | 无 |

#### 导航模块

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/v1/nav/all` | GET | 导航列表 | 无 |
| `/api/v1/nav/tree` | GET | 导航树 | 无 |
| `/api/v1/nav/allWithChildren` | GET | 带子级的导航列表 | 无 |

#### 验证码

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/v1/captcha` | GET | 获取验证码图片 | 无 |

#### 微信模块（前台）

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/v1/wechat/config` | GET | 获取微信配置 | 无 |
| `/api/v1/wechat/authorize` | GET | 微信授权跳转 | 无 |
| `/api/v1/wechat/callback` | GET | 微信授权回调 | 无 |
| `/api/v1/wechat/jssdk-config` | GET | 获取 JSSDK 配置 | 无 |

### 后台 API 接口（`/api/admin/v1/`）

#### 认证模块

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/admin/v1/auth/login` | POST | 管理员登录 | 无 |
| `/api/admin/v1/auth/logout` | POST | 管理员退出 | 需要 |
| `/api/admin/v1/auth/info` | GET | 获取管理员信息 | 需要 |

#### 管理员管理

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/admin/v1/admin/list` | GET | 管理员列表 | 需要 |
| `/api/admin/v1/admin/detail/:id` | GET | 管理员详情 | 需要 |
| `/api/admin/v1/admin/profile` | GET | 当前管理员资料 | 需要 |
| `/api/admin/v1/admin/add` | POST | 添加管理员 | 需要 |
| `/api/admin/v1/admin/edit/:id` | POST | 编辑管理员 | 需要 |
| `/api/admin/v1/admin/delete/:id` | POST | 删除管理员 | 需要 |
| `/api/admin/v1/admin/password` | POST | 修改密码 | 需要 |
| `/api/admin/v1/admin/changePassword/:id` | POST | 超管修改其他管理员密码 | 需要 |
| `/api/admin/v1/admin/resetPassword/:id` | POST | 超管重置其他管理员密码 | 需要 |
| `/api/admin/v1/admin/updateStatus/:id` | POST | 更新管理员状态 | 需要 |

#### 角色管理

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/admin/v1/role/list` | GET | 角色列表 | 需要 |
| `/api/admin/v1/role/all` | GET | 所有角色 | 需要 |
| `/api/admin/v1/role/detail/:id` | GET | 角色详情 | 需要 |
| `/api/admin/v1/role/add` | POST | 添加角色 | 需要 |
| `/api/admin/v1/role/edit/:id` | POST | 编辑角色 | 需要 |
| `/api/admin/v1/role/delete/:id` | POST | 删除角色 | 需要 |
| `/api/admin/v1/role/permission/:id` | GET | 获取角色权限 | 需要 |
| `/api/admin/v1/role/permission/:id` | POST | 设置角色权限 | 需要 |

#### 菜单管理

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/admin/v1/menu/list` | GET | 菜单列表 | 需要 |
| `/api/admin/v1/menu/tree` | GET | 菜单树 | 无 |
| `/api/admin/v1/menu/detail/:id` | GET | 菜单详情 | 需要 |
| `/api/admin/v1/menu/add` | POST | 添加菜单 | 需要 |
| `/api/admin/v1/menu/edit/:id` | POST | 编辑菜单 | 需要 |
| `/api/admin/v1/menu/delete/:id` | POST | 删除菜单 | 需要 |
| `/api/admin/v1/menu/updateSort` | POST | 更新菜单排序 | 需要 |

#### 系统配置

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/admin/v1/config/list` | GET | 配置列表 | 需要 |
| `/api/admin/v1/config/all` | GET | 所有配置 | 无 |
| `/api/admin/v1/config/getValue` | GET | 获取配置值 | 无 |
| `/api/admin/v1/config/save` | POST | 保存配置 | 需要 |
| `/api/admin/v1/config/adminUiType` | GET | 获取后台 UI 主题 | 需要 |

#### 内容管理

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/admin/v1/content/list` | GET | 内容列表 | 需要 |
| `/api/admin/v1/content/detail/:id` | GET | 内容详情 | 需要 |
| `/api/admin/v1/content/add` | POST | 添加内容 | 需要 |
| `/api/admin/v1/content/edit/:id` | POST | 编辑内容 | 需要 |
| `/api/admin/v1/content/delete/:id` | POST | 删除内容 | 需要 |
| `/api/admin/v1/content/batchDelete` | POST | 批量删除 | 需要 |
| `/api/admin/v1/content/batchMoveCategory` | POST | 批量移动分类 | 需要 |
| `/api/admin/v1/content/batchAddFlag` | POST | 批量添加标识 | 需要 |
| `/api/admin/v1/content/batchRemoveFlag` | POST | 批量移除标识 | 需要 |

#### 分类管理

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/admin/v1/category/list` | GET | 分类列表 | 需要 |
| `/api/admin/v1/category/tree` | GET | 分类树 | 需要 |
| `/api/admin/v1/category/all` | GET | 所有分类 | 需要 |
| `/api/admin/v1/category/allWithChildren` | GET | 带子级分类 | 需要 |
| `/api/admin/v1/category/detail/:id` | GET | 分类详情 | 需要 |
| `/api/admin/v1/category/add` | POST | 添加分类 | 需要 |
| `/api/admin/v1/category/edit/:id` | POST | 编辑分类 | 需要 |
| `/api/admin/v1/category/delete/:id` | POST | 删除分类 | 需要 |

#### 导航管理

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/admin/v1/nav/list` | GET | 导航列表 | 需要 |
| `/api/admin/v1/nav/tree` | GET | 导航树 | 需要 |
| `/api/admin/v1/nav/all` | GET | 所有导航 | 需要 |
| `/api/admin/v1/nav/allWithChildren` | GET | 带子级导航 | 需要 |
| `/api/admin/v1/nav/detail/:id` | GET | 导航详情 | 需要 |
| `/api/admin/v1/nav/add` | POST | 添加导航 | 需要 |
| `/api/admin/v1/nav/edit/:id` | POST | 编辑导航 | 需要 |
| `/api/admin/v1/nav/delete/:id` | POST | 删除导航 | 需要 |

#### 用户管理

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/admin/v1/user/list` | GET | 用户列表 | 需要 |
| `/api/admin/v1/user/detail/:id` | GET | 用户详情 | 需要 |
| `/api/admin/v1/user/add` | POST | 添加用户 | 需要 |
| `/api/admin/v1/user/edit/:id` | POST | 编辑用户 | 需要 |
| `/api/admin/v1/user/delete/:id` | POST | 删除用户 | 需要 |
| `/api/admin/v1/user/search-fans` | GET | 搜索微信粉丝 | 需要 |
| `/api/admin/v1/user/:id/wechat-fan` | GET | 获取关联微信粉丝 | 需要 |
| `/api/admin/v1/user/:id/bindWechat/:id` | POST | 绑定微信 | 需要 |
| `/api/admin/v1/user/:id/unbindWechat/:id` | POST | 解绑微信 | 需要 |
| `/api/admin/v1/user/:id/bind-fan` | POST | 绑定粉丝 | 需要 |
| `/api/admin/v1/user/:id/unbind-fan` | POST | 解绑粉丝 | 需要 |
| `/api/admin/v1/user/changePassword/:id` | POST | 修改会员密码 | 需要 |
| `/api/admin/v1/user/resetPassword/:id` | POST | 重置会员密码 | 需要 |

#### 单页管理

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/admin/v1/page/list` | GET | 单页列表 | 需要 |
| `/api/admin/v1/page/all` | GET | 所有单页 | 需要 |
| `/api/admin/v1/page/detail/:id` | GET | 单页详情 | 需要 |
| `/api/admin/v1/page/add` | POST | 添加单页 | 需要 |
| `/api/admin/v1/page/edit/:id` | POST | 编辑单页 | 需要 |
| `/api/admin/v1/page/delete/:id` | POST | 删除单页 | 需要 |

#### 上传模块

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/admin/v1/upload/image` | POST | 单图上传 | 需要 |
| `/api/admin/v1/upload/images` | POST | 多图上传 | 需要 |

#### 仪表盘

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/admin/v1/dashboard/stats` | GET | 获取统计数据 | 需要 |

#### 模块管理

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/admin/v1/module/list` | GET | 模块列表 | 需要 |
| `/api/admin/v1/module/available` | GET | 可用模块列表 | 需要 |
| `/api/admin/v1/module/all` | GET | 所有模块 | 需要 |
| `/api/admin/v1/module/detail/:code` | GET | 模块详情 | 需要 |
| `/api/admin/v1/module/config/:code` | GET | 获取模块配置 | 需要 |
| `/api/admin/v1/module/config/:code` | POST | 保存模块配置 | 需要 |
| `/api/admin/v1/module/install/:code` | POST | 安装模块 | 需要 |
| `/api/admin/v1/module/uninstall/:code` | POST | 卸载模块 | 需要 |
| `/api/admin/v1/module/sync` | POST | 同步模块 | 需要 |

#### 系统管理

| 接口 | 方法 | 说明 | 认证 |
| :--- | :--- | :--- | :--- |
| `/api/admin/v1/system/info` | GET | 获取系统信息 | 需要 |
| `/api/admin/v1/system/clearCache` | POST | 清除缓存 | 需要 |

---

## UUID + Slug 防爬取机制

### 设计目的

内容管理、单页、问卷调查、信息反馈等模块使用自增 ID 作为主键，恶意用户可通过顺序遍历 ID（如 `/content/detail/1`, `/content/detail/2`）爬取所有数据。为防止此类攻击，引入 UUID + Slug 双字段机制。

### 适用模块

| 模块 | 数据表 | uuid 字段 | slug 字段 |
|------|--------|-----------|-----------|
| 内容管理 | `content` | ✅ | ✅ |
| 单页模块 | `page` | ✅ | ✅ |
| 问卷调查 | `survey` | ✅ | ✅ |
| 信息反馈 | `feedback202605` | ✅ | ✅ |

### 字段说明

| 字段 | 类型 | 说明 | 用途 |
|------|------|------|------|
| `uuid` | CHAR(32) | 全局唯一标识（32位无横杠hex） | 内部数据关联、数据迁移、防枚举 |
| `slug` | VARCHAR(8) | 8位短哈希 | 对外分享链接，URL友好 |

### 生成逻辑

数据插入时由模型 `onBeforeInsert` 事件自动生成，无需手动赋值：

```php
protected static function onBeforeInsert($model)
{
    $uuid = bin2hex(random_bytes(16));  // 32位随机hex
    $model->uuid = $uuid;
    $model->slug = substr(md5($uuid), 0, 8); // 取前8位作为短码
}
```

### 查询方式

```php
// 按 ID 查询（向后兼容）
Content::where('id', 1)->find();

// 按 slug 查询（对外分享链接）
Content::where('slug', 'a3f7b1c2')->find();

// 按 uuid 查询（内部关联）
Content::where('uuid', 'a3f7b1c2d3e4f5a6b7c8d9e0f1a2b3c4')->find();
```

### 数据库迁移

已有数据库需执行迁移脚本：

```bash
mysql -u root -p cms_rsky_cn < sql/migrate_add_uuid_slug.sql
```

历史数据需执行刷入脚本：

```bash
php script/backfill_uuid_slug.php
```

### 安全建议

1. **列表接口不返回 uuid/slug**，防止批量抓取
2. **对外分享链接使用 slug**，8位短码足够且URL友好
3. **内部关联使用 uuid**，32位确保全局唯一
4. 可选：slug 加盐哈希 `substr(md5($uuid . $salt), 0, 8)` 增加逆向难度
5. 可选：配合 Redis 做接口限流，防止暴力枚举 slug

---

## 插件开发指南

RskyCMS 采用模块化架构，业务功能以**插件模块**的形式组织，可插拔、易扩展。

### 模块目录结构

```
modules/{module_name}/
├── backend/                     # 后端代码目录
│   ├── controller/              # 控制器
│   │   ├── XxxController.php    # 控制器文件
│   │   └── ...
│   ├── model/                   # 模型
│   │   ├── Xxx.php              # 模型文件
│   │   └── ...
│   ├── service/                 # 服务层（可选）
│   ├── middleware/              # 中间件（可选）
│   ├── command/                 # 命令行工具（可选）
│   └── sql/                     # 数据库脚本
│       ├── install.sql          # 安装脚本
│       └── uninstall.sql        # 卸载脚本
├── sql/                         # 模块注册 SQL（可选）
│   └── register.sql             # 菜单注册、权限初始化等
├── module.json                  # 模块配置文件
└── README.md                    # 模块说明文档
```

### module.json 配置说明

每个模块根目录下必须有 `module.json` 文件，用于描述模块信息。

```json
{
  "code": "tag",                           // 模块唯一标识（小写字母+下划线）
  "name": "标签管理",                       // 模块显示名称
  "description": "内容标签管理模块",         // 模块描述
  "version": "1.0.0",                      // 模块版本号
  "author": "RskyCMS",                     // 作者
  "icon": "Goods",                         // 后台菜单图标（Element Plus 图标名）
  "is_system": false,                      // 是否系统模块（系统模块不可卸载）
  "sort": 14,                              // 排序值，越小越靠前
  "dependencies": [],                      // 依赖的其他模块代码列表
  "menus": [                               // 后台菜单配置
    {
      "name": "模块配置",
      "path": "/module/tag/config",
      "component": "ModuleConfig"
    },
    {
      "name": "标签管理",
      "path": "/module/tag/list",
      "component": "TagList"
    }
  ],
  "config": {                              // 模块自定义配置（可选）
    "frontend_domain": "http://localhost:5174",
    "detail_path": "/"
  }
}
```

#### 字段说明

| 字段 | 类型 | 必填 | 说明 |
| :--- | :--- | :--- | :--- |
| `code` | string | 是 | 模块唯一标识，仅支持小写字母和下划线 |
| `name` | string | 是 | 模块显示名称 |
| `description` | string | 是 | 模块功能描述 |
| `version` | string | 是 | 遵循语义化版本号（MAJOR.MINOR.PATCH） |
| `author` | string | 是 | 模块作者 |
| `icon` | string | 否 | Element Plus 图标名称 |
| `is_system` | bool | 否 | 是否系统模块，默认为 `false` |
| `sort` | int | 否 | 排序权重，默认 `0` |
| `dependencies` | array | 否 | 依赖模块代码列表 |
| `menus` | array | 否 | 后台菜单项配置 |
| `config` | object | 否 | 模块自定义配置 |

### 自动路由方法命名规范

后端采用**混合路由模式**：手动路由 + 自动路由。自动路由基于 PHP 反射机制扫描控制器方法并自动注册。

控制器方法命名与 HTTP 方法、路由路径的对应关系：

| 方法名 | HTTP 方法 | 路由路径 | 说明 |
| :--- | :--- | :--- | :--- |
| `list()` | GET | `/{module}/list` | 分页列表查询 |
| `all()` | GET | `/{module}/all` | 获取所有数据 |
| `detail($id)` | GET | `/{module}/detail/:id` | 详情查询 |
| `add()` | POST | `/{module}/add` | 新增数据 |
| `edit($id)` | POST | `/{module}/edit/:id` | 编辑数据 |
| `delete($id)` | POST | `/{module}/delete/:id` | 删除数据 |
| `getConfig()` | GET | `/{module}/getConfig` | 获取模块配置 |
| `saveConfig()` | POST | `/{module}/saveConfig` | 保存模块配置 |

#### 命名规则推导逻辑

自动路由服务会根据方法名关键词自动推断 HTTP 方法：

- **GET** 方法关键词：`list`, `all`, `detail`, `get`, `show`, `info`, `view`, `tree`, `count`, `export`
- **POST** 方法关键词：`add`, `save`, `create`, `check`, `approve`, `reject`, `submit`, `import`, `sync`
- **PUT** 方法关键词：`edit`, `update`, `modify`
- **DELETE** 方法关键词：`delete`, `remove`, `destroy`

#### 控制器示例

```php
<?php
declare(strict_types=1);

namespace app\modules\tag\controller;

use app\controller\BaseController;
use app\modules\tag\model\Tag;
use think\Response;

/**
 * 标签控制器
 */
class TagController extends BaseController
{
    /**
     * 获取标签列表
     * 
     * @return Response
     */
    public function list(): Response
    {
        $page = (int) $this->request->param('page', 1);
        $size = (int) $this->request->param('size', 10);
        
        $list = Tag::where('status', 1)
            ->order('sort', 'desc')
            ->order('id', 'desc')
            ->paginate($size, false, ['page' => $page]);
        
        return $this->success([
            'list' => $list->items(),
            'total' => $list->total(),
            'page' => $page,
            'size' => $size,
        ]);
    }

    /**
     * 获取所有标签
     * 
     * @return Response
     */
    public function all(): Response
    {
        $list = Tag::where('status', 1)
            ->order('sort', 'desc')
            ->select();
        
        return $this->success($list);
    }

    /**
     * 获取标签详情
     * 
     * @param int $id 标签ID
     * @return Response
     */
    public function detail(int $id): Response
    {
        $tag = Tag::find($id);
        if (!$tag) {
            return $this->error('标签不存在', 404);
        }
        
        return $this->success($tag);
    }

    /**
     * 添加标签
     * 
     * @return Response
     */
    public function add(): Response
    {
        $data = $this->request->post();
        
        $tag = new Tag();
        $tag->save($data);
        
        return $this->success($tag, '添加成功');
    }

    /**
     * 编辑标签
     * 
     * @param int $id 标签ID
     * @return Response
     */
    public function edit(int $id): Response
    {
        $tag = Tag::find($id);
        if (!$tag) {
            return $this->error('标签不存在', 404);
        }
        
        $data = $this->request->post();
        $tag->save($data);
        
        return $this->success($tag, '编辑成功');
    }

    /**
     * 删除标签
     * 
     * @param int $id 标签ID
     * @return Response
     */
    public function delete(int $id): Response
    {
        $tag = Tag::find($id);
        if (!$tag) {
            return $this->error('标签不存在', 404);
        }
        
        $tag->delete();
        
        return $this->success(null, '删除成功');
    }

    /**
     * 获取模块配置
     * 
     * @return Response
     */
    public function getConfig(): Response
    {
        $modulePath = root_path() . 'modules/tag/module.json';
        if (!is_file($modulePath)) {
            return $this->error('模块配置文件不存在', 404);
        }
        
        $config = json_decode(file_get_contents($modulePath), true);
        
        return $this->success($config['config'] ?? []);
    }

    /**
     * 保存模块配置
     * 
     * @return Response
     */
    public function saveConfig(): Response
    {
        $modulePath = root_path() . 'modules/tag/module.json';
        if (!is_file($modulePath)) {
            return $this->error('模块配置文件不存在', 404);
        }
        
        $module = json_decode(file_get_contents($modulePath), true);
        $module['config'] = $this->request->post();
        
        file_put_contents($modulePath, json_encode($module, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        
        return $this->success(null, '保存成功');
    }
}
```

### 模块安装/卸载命令

```bash
# 安装模块（执行 install.sql 并注册到模块表）
php think module:install <module_code>

# 示例
php think module:install content
php think module:install page
php think module:install advert
php think module:install tag
php think module:install friendlink
php think module:install guestbook
php think module:install wechat

# 卸载模块（执行 uninstall.sql 并从模块表中移除）
php think module:uninstall <module_code>

# 示例
php think module:uninstall advert
php think module:uninstall tag

# 同步模块（扫描模块目录并同步到模块表）
php think module:sync
```

### 模块介绍

以下是当前系统提供的 7 个核心插件模块：

#### 1. content（内容管理）

| 字段 | 值 |
| :--- | :--- |
| 名称 | 内容管理 |
| 描述 | 用于管理文章、新闻等内容发布 |
| 版本 | 1.0.0 |
| 图标 | Document |

**功能**：
- 文章增删改查
- 分类关联管理
- 批量操作（删除、移动分类、添加/移除标识）
- 内容详情查询

**后台接口**：

| 接口 | 方法 | 说明 |
| :--- | :--- | :--- |
| `/api/admin/v1/content/list` | GET | 内容列表 |
| `/api/admin/v1/content/detail/:id` | GET | 内容详情 |
| `/api/admin/v1/content/add` | POST | 添加内容 |
| `/api/admin/v1/content/edit/:id` | POST | 编辑内容 |
| `/api/admin/v1/content/delete/:id` | POST | 删除内容 |
| `/api/admin/v1/content/batchDelete` | POST | 批量删除 |
| `/api/admin/v1/content/batchMoveCategory` | POST | 批量移动分类 |
| `/api/admin/v1/content/batchAddFlag` | POST | 批量添加标识 |
| `/api/admin/v1/content/batchRemoveFlag` | POST | 批量移除标识 |

**前台接口**：

| 接口 | 方法 | 说明 |
| :--- | :--- | :--- |
| `/api/v1/content/list` | GET | 内容列表 |
| `/api/v1/content/detail/:id` | GET | 内容详情 |
| `/api/v1/content/all` | GET | 获取所有内容 |

---

#### 2. page（单页面管理）

| 字段 | 值 |
| :--- | :--- |
| 名称 | 单页面管理 |
| 描述 | 用于管理独立页面如关于我们、联系方式等 |
| 版本 | 1.0.0 |
| 图标 | Document |

**功能**：
- 单页面增删改查
- 富文本编辑支持
- 页面列表与详情查询

**后台接口**：

| 接口 | 方法 | 说明 |
| :--- | :--- | :--- |
| `/api/admin/v1/page/list` | GET | 单页列表 |
| `/api/admin/v1/page/all` | GET | 所有单页 |
| `/api/admin/v1/page/detail/:id` | GET | 单页详情 |
| `/api/admin/v1/page/add` | POST | 添加单页 |
| `/api/admin/v1/page/edit/:id` | POST | 编辑单页 |
| `/api/admin/v1/page/delete/:id` | POST | 删除单页 |

**前台接口**：

| 接口 | 方法 | 说明 |
| :--- | :--- | :--- |
| `/api/v1/page/all` | GET | 单页列表 |
| `/api/v1/page/detail/:id` | GET | 单页详情 |
| `/api/v1/page/list` | GET | 分页单页列表 |

---

#### 3. advert（广告管理）

| 字段 | 值 |
| :--- | :--- |
| 名称 | 广告管理 |
| 描述 | 广告管理模块，支持广告位管理、广告链接管理 |
| 版本 | 1.1.0 |
| 图标 | Ad |

**功能**：
- 广告位管理（增删改查）
- 广告内容管理
- 按广告位查询广告
- 广告点击统计

**后台接口**：

| 接口 | 方法 | 说明 |
| :--- | :--- | :--- |
| `/api/admin/v1/advert/list` | GET | 广告列表 |
| `/api/admin/v1/advert/all` | GET | 所有广告 |
| `/api/admin/v1/advert/add` | POST | 添加广告 |
| `/api/admin/v1/advert/edit/:id` | POST | 编辑广告 |
| `/api/admin/v1/advert/delete/:id` | POST | 删除广告 |
| `/api/admin/v1/advert/position/list` | GET | 广告位列表 |
| `/api/admin/v1/advert/position/all` | GET | 所有广告位 |
| `/api/admin/v1/advert/position/detail/:id` | GET | 广告位详情 |
| `/api/admin/v1/advert/position/add` | POST | 添加广告位 |
| `/api/admin/v1/advert/position/edit/:id` | POST | 编辑广告位 |
| `/api/admin/v1/advert/position/delete/:id` | POST | 删除广告位 |

**前台接口**：

| 接口 | 方法 | 说明 |
| :--- | :--- | :--- |
| `/api/v1/advert/detail/:id` | GET | 广告详情 |
| `/api/v1/advert/position` | GET | 获取广告位 |
| `/api/v1/advert/position/:slug` | GET | 按标识获取广告位 |
| `/api/v1/advert/byPosition` | GET | 按广告位查询广告 |
| `/api/v1/advert/click/:id` | POST | 记录广告点击 |

---

#### 4. tag（标签管理）

| 字段 | 值 |
| :--- | :--- |
| 名称 | 标签管理 |
| 描述 | 内容标签管理模块，用于文章分类标签 |
| 版本 | 1.0.0 |
| 图标 | Goods |

**功能**：
- 标签增删改查
- 标签关联内容
- 替换所有标签

**后台接口**：

| 接口 | 方法 | 说明 |
| :--- | :--- | :--- |
| `/api/admin/v1/tag/list` | GET | 标签列表 |
| `/api/admin/v1/tag/add` | POST | 添加标签 |
| `/api/admin/v1/tag/edit/:id` | POST | 编辑标签 |
| `/api/admin/v1/tag/delete/:id` | POST | 删除标签 |
| `/api/admin/v1/tag/replaceAll` | POST | 替换所有标签 |

**前台接口**：

| 接口 | 方法 | 说明 |
| :--- | :--- | :--- |
| `/api/v1/tag/all` | GET | 所有标签 |
| `/api/v1/tag/detail/:id` | GET | 标签详情 |
| `/api/v1/tag/map` | GET | 标签映射 |

---

#### 5. friendlink（友情链接）

| 字段 | 值 |
| :--- | :--- |
| 名称 | 友情链接 |
| 描述 | 友情链接管理模块，支持分类管理、链接管理 |
| 版本 | 1.0.0 |
| 图标 | Link |

**功能**：
- 友情链接分类管理
- 友情链接增删改查
- 链接排序与状态控制

**后台接口**：

| 接口 | 方法 | 说明 |
| :--- | :--- | :--- |
| `/api/admin/v1/friendlink/list` | GET | 友情链接列表 |
| `/api/admin/v1/friendlink/add` | POST | 添加友情链接 |
| `/api/admin/v1/friendlink/edit/:id` | POST | 编辑友情链接 |
| `/api/admin/v1/friendlink/delete/:id` | POST | 删除友情链接 |
| `/api/admin/v1/friendlinkcategory/list` | GET | 友情链接分类列表 |
| `/api/admin/v1/friendlinkcategory/all` | GET | 所有分类 |
| `/api/admin/v1/friendlinkcategory/add` | POST | 添加分类 |
| `/api/admin/v1/friendlinkcategory/edit/:id` | POST | 编辑分类 |
| `/api/admin/v1/friendlinkcategory/delete/:id` | POST | 删除分类 |

**前台接口**：

| 接口 | 方法 | 说明 |
| :--- | :--- | :--- |
| `/api/v1/friendlink/list` | GET | 友情链接列表 |
| `/api/v1/friendlink/all` | GET | 所有友情链接 |
| `/api/v1/friendlink/detail/:id` | GET | 友情链接详情 |
| `/api/v1/friendlinkcategory/all` | GET | 所有分类 |
| `/api/v1/friendlinkcategory/detail/:id` | GET | 分类详情 |

---

#### 6. guestbook（留言管理）

| 字段 | 值 |
| :--- | :--- |
| 名称 | 留言管理 |
| 描述 | 网站留言管理模块 |
| 版本 | 1.0.0 |
| 图标 | Setting |

**功能**：
- 留言提交与展示
- 留言审核功能
- 批量操作（审核、设置状态、删除）

**后台接口**：

| 接口 | 方法 | 说明 |
| :--- | :--- | :--- |
| `/api/admin/v1/guestbook/list` | GET | 留言列表 |
| `/api/admin/v1/guestbook/detail/:id` | GET | 留言详情 |
| `/api/admin/v1/guestbook/edit/:id` | POST | 编辑留言 |
| `/api/admin/v1/guestbook/delete/:id` | POST | 删除留言 |
| `/api/admin/v1/guestbook/check/:id` | POST | 审核留言 |
| `/api/admin/v1/guestbook/batchCheck` | POST | 批量审核 |
| `/api/admin/v1/guestbook/batchSetStatus` | POST | 批量设置状态 |
| `/api/admin/v1/guestbook/batchDelete` | POST | 批量删除 |

**前台接口**：

| 接口 | 方法 | 说明 |
| :--- | :--- | :--- |
| `/api/v1/guestbook/add` | POST | 提交留言 |
| `/api/v1/guestbook/frontList` | GET | 前台留言列表 |

---

#### 7. wechat（微信管理）

| 字段 | 值 |
| :--- | :--- |
| 名称 | 微信管理 |
| 描述 | 微信公众号管理模块 |
| 版本 | 1.0.0 |
| 图标 | Tickets |

**功能**：
- 微信基础配置（快捷登录/网页授权独立开关）
- 粉丝管理（同步、绑定、解绑）
- 分组管理
- 自动回复配置（关注回复/关键词回复/默认回复Tab分类管理）
- 图文回复News XML生成（link_type/link_id关联内容生效）
- 微信菜单管理
- 消息管理与回复
- 场景二维码管理
- 素材管理
- 高级群发

**后台接口**：

| 接口 | 方法 | 说明 |
| :--- | :--- | :--- |
| `/api/admin/v1/wechat/config` | GET | 获取微信配置 |
| `/api/admin/v1/wechat/settings` | GET | 获取微信设置 |
| `/api/admin/v1/wechat/saveSettings` | POST | 保存微信设置 |
| `/api/admin/v1/wechat/check-database` | GET | 检查数据库状态 |
| `/api/admin/v1/wechatautoreply/list` | GET | 自动回复列表 |
| `/api/admin/v1/wechatautoreply/detail/:id` | GET | 自动回复详情 |
| `/api/admin/v1/wechatautoreply/add` | POST | 添加自动回复 |
| `/api/admin/v1/wechatautoreply/edit/:id` | POST | 编辑自动回复 |
| `/api/admin/v1/wechatautoreply/delete/:id` | POST | 删除自动回复 |
| `/api/admin/v1/wechatuser/list` | GET | 粉丝列表 |
| `/api/admin/v1/wechatuser/detail/:id` | GET | 粉丝详情 |
| `/api/admin/v1/wechatuser/sync` | POST | 同步粉丝 |
| `/api/admin/v1/wechat/group/list` | GET | 分组列表 |
| `/api/admin/v1/wechat/group/detail/:id` | GET | 分组详情 |
| `/api/admin/v1/wechat/group/add` | POST | 添加分组 |
| `/api/admin/v1/wechat/group/edit/:id` | POST | 编辑分组 |
| `/api/admin/v1/wechat/group/delete/:id` | POST | 删除分组 |
| `/api/admin/v1/wechat/menu/list` | GET | 菜单列表 |
| `/api/admin/v1/wechat/menu/add` | POST | 添加菜单 |
| `/api/admin/v1/wechat/menu/edit/:id` | POST | 编辑菜单 |
| `/api/admin/v1/wechat/menu/delete/:id` | POST | 删除菜单 |
| `/api/admin/v1/wechat/menu/sync` | POST | 同步菜单到微信 |
| `/api/admin/v1/wechat/message/list` | GET | 消息列表 |
| `/api/admin/v1/wechat/message/reply` | POST | 回复消息 |
| `/api/admin/v1/wechat/scene/list` | GET | 场景列表 |
| `/api/admin/v1/wechat/scene/detail/:id` | GET | 场景详情 |
| `/api/admin/v1/wechat/scene/add` | POST | 添加场景 |
| `/api/admin/v1/wechat/scene/edit/:id` | POST | 编辑场景 |
| `/api/admin/v1/wechat/scene/delete/:id` | POST | 删除场景 |
| `/api/admin/v1/wechat/scene/generate/:id` | POST | 生成场景二维码 |
| `/api/admin/v1/wechat/material/list` | GET | 素材列表 |
| `/api/admin/v1/wechat/material/upload` | POST | 上传素材 |
| `/api/admin/v1/wechat/material/delete/:id` | POST | 删除素材 |
| `/api/admin/v1/wechat/material/sync` | POST | 同步素材到微信 |
| `/api/admin/v1/masssend/list` | GET | 群发记录列表 |
| `/api/admin/v1/masssend/add` | POST | 添加群发 |
| `/api/admin/v1/masssend/edit/:id` | POST | 编辑群发 |
| `/api/admin/v1/masssend/delete/:id` | POST | 删除群发 |
| `/api/admin/v1/masssend/send` | POST | 执行群发 |

**前台接口**：

| 接口 | 方法 | 说明 |
| :--- | :--- | :--- |
| `/api/v1/wechat/config` | GET | 获取微信配置 |
| `/api/v1/wechat/authorize` | GET | 微信授权跳转 |
| `/api/v1/wechat/callback` | GET | 微信授权回调 |
| `/api/v1/wechat/jssdk-config` | GET | 获取 JSSDK 配置 |

**微信公众平台回调接口**（无需认证）：

| 接口 | 方法 | 说明 |
| :--- | :--- | :--- |
| `/wechat/authorize` | GET | 微信授权 |
| `/wechat/callback` | GET | 授权回调 |
| `/wechat/handle` | GET/POST | 微信消息接收与回复 |

---

### 开发规范

#### 代码风格

- 遵循 **PSR-2** 编码规范
- 所有 PHP 文件必须添加严格类型声明 `declare(strict_types=1);`
- 类名采用**大驼峰命名**（PascalCase）
- 方法名采用**小驼峰命名**（camelCase）
- 数据库表名采用**下划线命名**（snake_case）

#### 类型声明

所有方法必须使用类型声明：

```php
<?php
declare(strict_types=1);

public function list(): Response
{
    $page = (int) $this->request->param('page', 1);
    // ...
}

public function detail(int $id): Response
{
    // ...
}

public function add(): Response
{
    $data = $this->request->post();
    // ...
}
```

#### PHPDoc 注释规范

所有公共方法必须添加 PHPDoc 注释：

```php
/**
 * 获取标签列表
 * 
 * @return Response
 */
public function list(): Response
{
    // ...
}

/**
 * 获取标签详情
 * 
 * @param int $id 标签ID
 * @return Response
 */
public function detail(int $id): Response
{
    // ...
}
```

#### 控制器基类

所有模块控制器应继承 `BaseController`：

```php
<?php
declare(strict_types=1);

namespace app\modules\{module}\controller;

use app\controller\BaseController;
use think\Response;

class XxxController extends BaseController
{
    // ...
}
```

`BaseController` 提供了以下便捷方法：

| 方法 | 说明 |
| :--- | :--- |
| `$this->success($data, $message)` | 返回成功响应 |
| `$this->error($message, $code)` | 返回错误响应 |
| `$this->request` | 当前请求对象 |

#### 模型规范

模型继承 ThinkPHP ORM Model 类：

```php
<?php
declare(strict_types=1);

namespace app\modules\{module}\model;

use think\Model;

class Xxx extends Model
{
    // 设置表名
    protected $name = 'xxx';
    
    // 自动写入时间戳
    protected $autoWriteTimestamp = true;
    
    // 字段类型转换
    protected $type = [
        'status' => 'integer',
    ];
}
```

#### SQL 脚本规范

**install.sql**：模块安装时执行的 SQL 脚本

```sql
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `xxx`;
CREATE TABLE `xxx` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL DEFAULT '' COMMENT '名称',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '状态',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='xxx表';

SET FOREIGN_KEY_CHECKS = 1;
```

**uninstall.sql**：模块卸载时执行的 SQL 脚本

```sql
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `xxx`;

SET FOREIGN_KEY_CHECKS = 1;
```

---

## 部署上线指南

### Nginx 配置示例

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/rsky-cms/backend/public;
    index index.php;

    # 日志配置
    access_log /var/log/nginx/rsky-cms-access.log;
    error_log /var/log/nginx/rsky-cms-error.log;

    # ThinkPHP URL 重写
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # PHP 处理
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
        
        # 超时设置
        fastcgi_connect_timeout 300;
        fastcgi_send_timeout 300;
        fastcgi_read_timeout 300;
    }

    # 静态资源缓存
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2|ttf|eot)$ {
        expires 30d;
        add_header Cache-Control "public, immutable";
    }

    # 禁止访问隐藏文件
    location ~ /\. {
        deny all;
    }

    # 禁止访问敏感目录
    location ~ ^/(app|config|extend|runtime|vendor)/ {
        deny all;
    }
}
```

### PHP-FPM 配置

编辑 PHP-FPM 配置文件（通常在 `/etc/php/8.x/fpm/pool.d/www.conf`）：

```ini
[www]
user = www-data
group = www-data

listen = /var/run/php-fpm.sock
listen.owner = www-data
listen.group = www-data
listen.mode = 0660

pm = dynamic
pm.max_children = 50
pm.start_servers = 5
pm.min_spare_servers = 5
pm.max_spare_servers = 35

; 超时设置
request_terminate_timeout = 300

; 日志
slowlog = /var/log/php-fpm/www-slow.log
php_admin_value[error_log] = /var/log/php-fpm/www-error.log
```

### 生产环境优化

#### 1. 关闭调试模式

编辑 `.env` 文件：

```env
APP_DEBUG = false
APP_ENV = production
```

#### 2. 开启路由缓存

在 `route/app.php` 中启用自动路由缓存：

```php
// 取消注释以下行
AutoRouteService::registerCachedRoutes('frontend');
AutoRouteService::registerCachedRoutes('admin');
```

清除路由缓存：

```bash
php think clear
```

#### 3. 开启缓存优化

使用 Redis 作为缓存驱动（推荐）：

```env
CACHE_DRIVER = redis
REDIS_HOST = 127.0.0.1
REDIS_PORT = 6379
```

或使用文件缓存：

```env
CACHE_DRIVER = file
```

#### 4. 优化日志级别

生产环境建议将日志级别调整为 `warning` 或 `error`：

```env
LOG_LEVEL = warning
LOG_MAX_FILES = 30
```

#### 5. 生成强随机 JWT 密钥

```bash
openssl rand -base64 48
```

将生成的密钥更新到 `.env`：

```env
JWT_SECRET = <生成的密钥>
```

#### 6. 关闭 Mock 模式

```env
MOCK_ENABLED = false
MOCK_WECHAT = false
```

#### 7. 文件权限设置

```bash
# 设置目录所有者
chown -R www-data:www-data /path/to/rsky-cms/backend

# 设置目录权限
chmod -R 755 /path/to/rsky-cms/backend

# runtime 目录需要写权限
chmod -R 775 /path/to/rsky-cms/backend/runtime
chmod -R 775 /path/to/rsky-cms/backend/public/uploads
```

---

## 常见问题

### 1. 数据库连接失败

**错误信息**：`SQLSTATE[HY000] [2002] Connection refused`

**解决方法**：

1. 检查 MySQL 服务是否正常运行：

```bash
# Linux
systemctl status mysql
# 或
service mysql status

# Windows
net start MySQL80
```

2. 检查 `.env` 文件中的数据库配置是否正确：

```env
DB_HOST = 127.0.0.1
DB_NAME = rsky_cms
DB_USER = root
DB_PASS = your_password
DB_PORT = 3306
```

3. 验证数据库连接：

```bash
mysql -h 127.0.0.1 -u root -p -P 3306
```

4. 如果使用 `localhost` 无法连接，尝试改为 `127.0.0.1`（使用 TCP 而非 Unix Socket）。

---

### 2. 权限错误

**错误信息**：`Permission denied` 或 `runtime directory is not writable`

**解决方法**：

1. 检查 `runtime` 目录权限：

```bash
# Linux
chmod -R 775 runtime/
chown -R www-data:www-data runtime/

# Windows（以管理员身份运行）
icacls runtime /grant Everyone:F /T
```

2. 检查 `public/uploads` 目录权限：

```bash
chmod -R 775 public/uploads/
chown -R www-data:www-data public/uploads/
```

3. 确保 PHP-FPM 运行用户对 `public` 目录有读写权限。

---

### 3. 模块加载失败

**错误信息**：`模块未安装或未启用`

**解决方法**：

1. 检查模块是否已安装：

```bash
php think module:list
```

2. 如果未安装，执行安装命令：

```bash
php think module:install <module_code>
```

3. 清除缓存：

```bash
php think clear
```

4. 检查 `modules/{module}/module.json` 文件格式是否正确。

5. 检查模块的 `backend/controller/` 目录是否存在且包含正确的控制器文件。

6. 检查 `composer.json` 中是否配置了模块的 PSR-4 自动加载：

```json
"autoload": {
  "psr-4": {
    "app\\modules\\{module}\\": "modules/{module}/backend/"
  }
}
```

重新加载 Composer 自动加载：

```bash
composer dump-autoload
```

---

### 4. CORS 错误

**错误信息**：`Access to XMLHttpRequest at '...' from origin '...' has been blocked by CORS policy`

**解决方法**：

1. 检查 `.env` 文件中的 CORS 配置：

```env
CORS_ORIGINS = http://localhost:8000,http://localhost:5173,https://your-domain.com
CORS_ALLOWED_METHODS = GET,POST,PUT,DELETE,PATCH,OPTIONS
CORS_ALLOWED_HEADERS = Content-Type,Authorization,X-Requested-With
CORS_ALLOW_CREDENTIALS = true
```

2. 确保前端请求的 `Origin` 在允许的源列表中。

3. 如果使用 `*` 允许所有源，注意 `CORS_ALLOW_CREDENTIALS` 必须为 `false`（二者不能同时使用）。

4. 检查 Nginx 是否配置了额外的 CORS 头，可能会与 PHP 的 CORS 中间件冲突。

---

### 5. 视图渲染错误

**错误信息**：`template not exists` 或 `view file not found`

**解决方法**：

1. 检查视图文件是否存在于 `view/` 目录：

```
view/
├── admin/               # 后台视图
│   └── view_example/
│       └── index.php
└── index/               # 前台视图
    └── view_example/
        └── index.php
```

2. 检查 `config/view.php` 配置是否正确：

```php
return [
    'view_path'    => root_path() . 'view/',
    'view_suffix'  => 'php',
    'view_engine'  => 'Think',
];
```

3. 控制器中使用正确的视图渲染方法：

```php
// 后台视图
return view('admin/view_example/index', ['data' => $data]);

// 前台视图
return view('index/view_example/index', ['data' => $data]);
```

4. 检查视图模板语法是否正确，PHP 标签是否闭合。

---

## 命令行工具

```bash
# 启动开发服务器
php think run

# 指定端口
php think run -p 8000

# 清除所有缓存
php think clear

# 查看路由列表
php think route:list

# 安装模块
php think module:install <module_code>

# 卸载模块
php think module:uninstall <module_code>

# 同步模块
php think module:sync
```

---

## 技术栈

| 分类 | 技术 | 版本 |
| :--- | :--- | :--- |
| 语言 | PHP | >= 8.0.0 |
| 框架 | ThinkPHP | ^8.0 |
| ORM | think-orm | ^3.0 / ^4.0 |
| 认证 | firebase/php-jwt | ^7.0 |
| 数据库 | MySQL | >= 5.7 |
| CORS | topthink/think-cors | ^1.0 |
| 多应用 | topthink/think-multi-app | ^1.1 |

---

## 安全建议

1. **生产环境必须关闭 `APP_DEBUG`**，避免泄露敏感信息
2. **数据库用户不要使用 root**，创建专用数据库用户并限制权限
3. **JWT 密钥使用强随机字符串**，定期更换
4. **定期备份数据库**，建议每天自动备份
5. **启用 HTTPS**，保护数据传输安全
6. **定期更新 ThinkPHP 版本**，修复已知安全漏洞
7. **文件上传做类型和大小限制**，防止恶意文件上传
8. **密码使用 BCrypt 加密**，符合 OWASP 安全标准

---

**RskyCMS Backend** - 现代化内容管理系统后端服务
