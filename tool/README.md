# RskyCMS 工具集

本目录包含 RskyCMS 项目开发、测试、部署和维护过程中使用的各种工具。

---

## 📁 工具列表

| 工具名称 | 目录/文件 | 说明 |
|---------|-----------|------|
| CMS名称批量替换工具 | `rename_cms/` | 一键替换整个CMS项目名称，支持完全替换和保留版权两种模式 |
| 开发管理器（推荐） | 根目录 `start-all.vbs` / `start-all.bat` / `dev-manager.exe` + `dev-launcher/` | GUI 启动器：双击 VBS 零 cmd 闪现，BAT 为兼容入口，`dev-manager.exe` 为编译产物免环境运行；支持勾选服务、启动/停止/重启/升级、日志（双文件弹窗选择）、备份（目标盘不可用弹窗换址）、按勾选服务打包（日志流式显示）、一键清屏，Q/X 快捷键，详见 [dev-launcher/README.md](./dev-launcher/README.md) |
| 管理器一键编译 | `dev-launcher/build-exe.ps1` | 生成根目录 `dev-manager.exe`（首次自动安装 ps2exe 编译器；编译前需关闭运行中的旧 exe） |
| 开发环境启动工具（旧） | `start-dev/` | 一键启动后端、前台、后台三个开发服务 |
| 前端打包部署工具 | `build-deploy/` | 一键构建 admin 和 frontend 项目并部署到 backend/public |
| Nginx 站点配置 | `conf/` | 本地 FlyEnv 与线上宝塔环境的 Nginx 虚拟主机配置示例，路径需按实际环境调整 |
| Mock微信授权测试 | `mock-wechat/` | 本地开发环境模拟微信授权登录流程，无需真实公众号配置 |
| PHPUnit单元测试（集成） | `phpunit-tests/` | 后端插件控制器、路由配置的集成测试 |
| PHPUnit单元测试（纯单元） | `phpunit-unit-tests/` | 后端核心服务的纯逻辑单元测试，不依赖数据库 |
| 微信插件测试脚本 | `wechat-tests/` | 微信公众号插件的多种测试脚本（消息处理、自动回复、API接口） |
| PHPUnit单元测试（微信插件） | `backend/tests/` | 微信公众号插件的 PHPUnit 单元测试 + Mock 数据 |
| 测试数据 | `test-data/` | 各模块测试用的JSON数据文件，方便测试环境复用 |
| 全量检查脚本 | `tests/` | 项目全量检查 `full-check.ps1` + 文档 / Skill 一致性校验 `check-docs.py`，用于代码变更后系统性检查 |
| SQL格式转换工具 | `sql-converter/` | MySQL 5.7 导出的 SQL 转换为 MySQL 5.5.62 兼容格式 |
| Postman接口测试 | `api-tests/` | Postman API 接口测试集合文件 |
| 批量复制工具 | 根目录 `batch_copy.bat` | 批量复制目录，自动排除指定文件夹并创建时间戳目录，目标目录不存在时自动创建 |

---

## 🔧 工具详细说明

### 1. CMS名称批量替换工具 (`rename_cms/`)

#### 📋 功能说明

该工具用于将CMS项目名称从"RskyCMS"批量替换为任意自定义名称。它会遍历项目中所有相关文件（admin、frontend、backend），自动替换以下变量：

| 变量类型 | 原始值 | 说明 |
|---------|--------|------|
| CMS名称 | `RskyCMS` | 项目显示名称 |
| 短横线名称 | `rsky-cms` | URL/包名格式（kebab-case） |
| 下划线名称 | `rsky_cms` | 变量/配置格式（snake_case） |
| 驼峰名称 | `RskyCms` | 类名格式（PascalCase） |
| 小写名称 | `rsky` | 前缀/命名空间（lowercase） |
| 数据库名 | `rskycms` | MySQL数据库名称 |
| 数据库前缀 | `rsky_` | 数据表名前缀 |
| API PHP URL | `http://localhost:8000/api.php` | API入口地址 |
| 默认URL | `localhost:8000` | 默认服务器地址 |

#### 🚀 使用方法

**方式一：双击运行（最简单）**

```
双击项目根目录下的 rename_cms.bat
```

**方式二：命令行运行**

```bash
# 在项目根目录下运行
python rename_cms.py --name "你的新CMS名称"
```

#### 📝 命令行参数

| 参数 | 简写 | 说明 |
|------|------|------|
| `--name "名称"` | `-n` | 指定新的CMS名称（必填） |
| `--reserved` | `-r` | 保留版权模式（不替换版权信息和注释） |
| `--dry-run` | `-d` | 试运行模式（预览变更，不修改文件） |
| `--no-backup` | - | 不创建备份 |
| `--dir "路径"` | - | 指定项目根目录（默认当前目录） |

#### 🎯 两种替换模式

**完全替换模式（默认）**
- 替换项目中所有相关名称
- 包括：代码、配置、注释、版权信息等

**保留版权模式（`--reserved`）**
- 保留包含以下关键词的行：
  - "版权"、"copyright"、"Copyright"、"COPYRIGHT"
  - "作者"、"author"
  - "维护者"、"Team"
  - "祝您工作愉快"
  - Markdown一级标题（`# `）
  - Markdown加粗格式（`**RskyCMS**`）

#### 🛡️ 安全特性

1. **自动备份**：执行前自动创建 `backup_时间戳` 目录，备份 admin、frontend、backend 三个核心目录
2. **试运行模式**：使用 `--dry-run` 可预览所有变更而不修改任何文件
3. **智能过滤**：自动忽略 `.git`、`node_modules`、`vendor`、`dist`、`build` 等目录
4. **文件类型过滤**：只处理文本文件，跳过二进制文件
5. **CSS类保护**：CSS类名不会被替换，避免破坏页面样式

#### 💡 使用示例

```bash
# 示例1：完全替换，新名称为"随心所欲CMS"
python rename_cms.py --name "随心所欲CMS"

# 示例2：保留版权模式
python rename_cms.py --name "随心所欲CMS" --reserved

# 示例3：先试运行预览
python rename_cms.py --name "随心所欲CMS" --dry-run
```

---

### 2. 开发环境启动工具 (`start-dev/`)

#### 📋 功能说明

一键启动RskyCMS开发环境所需的全部服务：
- **后端服务**：ThinkPHP 开发服务器（端口 8000）
- **前台服务**：Vue 前端开发服务器（端口 5174）
- **后台服务**：Vue 管理后台开发服务器（端口 5173）

支持 Windows、macOS、Linux 跨平台运行。

#### 🚀 使用方法

**方式一：双击运行（Windows）**

```
双击项目根目录下的 start-dev.bat
```

**方式二：命令行运行**

```bash
# Windows 批处理
start-dev.bat

# Python（跨平台）
python start-dev.py

# Linux/macOS Shell
bash start-dev.sh
```

#### 📂 文件说明

| 文件 | 说明 |
|------|------|
| `start-dev.bat` | Windows 批处理版本 |
| `start-dev.py` | Python 跨平台版本（支持 Ctrl+C 停止所有服务） |
| `start-dev.sh` | Linux/macOS Shell 版本 |

#### 🌐 启动后的服务地址

| 服务 | 地址 | 端口 |
|------|------|------|
| API | http://localhost:8000 | 8000 |
| 前端 | http://localhost:5174 | 5174 |
| element-plus后台 | http://localhost:5173 | 5173 |
| vben-admin后台 | http://localhost:5666/vben-admin/ | 5666 |

#### ⚠️ 注意事项

1. **环境要求**：
   - PHP 8.2+ 已安装并配置到系统 PATH
   - Node.js 16+ 已安装
   - 三个项目目录的依赖已安装（`composer install`、`npm install`）

2. **端口占用**：确保 8000、5173、5174、5666 端口未被占用

3. **停止服务**：
   - `start-dev.bat`：分别关闭弹出的命令行窗口
   - `start-dev.py`：按 `Ctrl+C` 统一停止所有服务

---

### 3. 前端打包部署工具 (`build-deploy/`)

#### 📋 功能说明

一键完成前端项目的构建和部署：
1. 构建 admin 管理后台项目（`npm run build:prod`）
2. 构建 frontend 前台项目（`npm run build:prod`）
3. 验证构建输出
4. 清空并复制构建文件到 `backend/public/admin` 和 `backend/public/app`

#### 🚀 使用方法

```powershell
# Windows PowerShell（在项目根目录运行）
.\build-and-deploy.ps1
```

#### 📂 部署路径

| 项目 | 构建输出 | 部署目标 |
|------|---------|---------|
| admin | `admin/dist/` | `backend/public/admin/` |
| frontend | `frontend/dist/` | `backend/public/app/` |

#### 🔄 执行流程

```
[1/4] 构建 admin 项目
  ↓
[2/4] 构建 frontend 项目
  ↓
[3/4] 验证构建输出
  ↓
[4/4] 移动构建文件到 backend/public
  ↓
部署完成！
```

#### ⚠️ 注意事项

1. **环境要求**：Node.js 已安装，项目依赖已安装（`npm install`）
2. **构建模式**：使用 `build:prod` 生产模式构建
3. **覆盖提示**：会清空目标目录并重新复制，请确保无重要文件
4. **失败处理**：任意步骤失败会自动终止，需检查错误信息后重新运行

---

### 4. Mock微信授权测试 (`mock-wechat/`)

#### 📋 功能说明

在本地开发环境模拟完整的微信授权登录流程，无需真实微信公众号配置即可测试用户注册、登录、Token 生成等完整流程。

**核心接口：**
- `GET/POST /api/v1/wechat/mock-login` — 简单模式 Mock 登录
- `GET /api/v1/wechat/mock-callback` — 完整 OAuth 流程 Mock 回调

#### 🚀 使用方法

**可视化测试页面：**
将 `mock-wechat-test.html` 复制到 `backend/public/` 目录后访问：`http://localhost:8000/mock-wechat-test.html`

**命令行测试：**
```bash
curl.exe "http://localhost:8000/api/v1/wechat/mock-login?openid=test_001&nickname=测试用户"
```

#### ⚠️ 注意事项

- **生产环境必须关闭 Mock 功能**（设置 `MOCK_ENABLED=false`）
- Mock 接口与真实微信接口逻辑一致，但使用模拟数据
- 详细说明见 [mock-wechat/README.md](./mock-wechat/README.md)

---

### 5. PHPUnit 单元测试 — 集成测试 (`phpunit-tests/`)

#### 📋 功能说明

后端项目的集成测试，测试插件控制器、路由配置等，需要完整的 ThinkPHP 环境。

| 文件 | 说明 |
|------|------|
| `CustomApiRuleTest.php` | 万能API接口插件测试（SQL注入拦截+参数验证，63个用例） |
| `PluginControllerTest.php` | 插件控制器存在性测试（Content、Page 模块） |
| `RouteTest.php` | 路由配置测试（content、page 路由及 checkModule 函数） |

#### 🚀 运行方法

```bash
cd backend
vendor/bin/phpunit ../tool/phpunit-tests/
```

#### ⚠️ 注意事项

- 测试文件路径使用相对路径引用 `backend/` 目录，需在 `backend/` 目录下运行
- CustomApiRuleTest 为纯逻辑测试，不依赖数据库连接
- 详细说明见 [phpunit-tests/README.md](./phpunit-tests/README.md)

---

### 6. PHPUnit 单元测试 — 纯单元测试 (`phpunit-unit-tests/`)

#### 📋 功能说明

后端核心服务的**纯逻辑单元测试**，不依赖数据库连接，可在任何环境运行。

| 文件 | 说明 |
|------|------|
| `AuthServiceTest.php` | 认证服务测试：JWT Token 生成/验证/黑名单机制、管理员状态验证 |
| `BackupServiceTest.php` | 备份服务测试：目录操作（空目录判定、递归删除）、注入标记清除逻辑 |
| `CodegenServiceTest.php` | 代码生成服务测试：命名转换（toPascalCase）、preview/uninstall/generate 返回结构 |
| `ModuleConfigTraitTest.php` | 模块配置 Trait 测试：配置读写、字段更新、sort 类型转换、配置合并、Unicode 处理 |
| `PhpVersionTest.php` | PHP 8.2+ 兼容性测试：版本门槛检查、AllowDynamicProperties 特性、联合类型声明 |
| `ResponseTraitTest.php` | 响应 Trait 测试：成功/错误响应格式、各种数据类型兼容性、响应结构一致性 |
| `UserControllerTest.php` | 用户控制器测试：注册验证、登录防暴力破解、修改密码流程、Token 生成、密码哈希安全、重置密码随机性 |

#### 🚀 运行方法

```bash
cd backend
vendor/bin/phpunit ../tool/phpunit-unit-tests/
```

#### ⚠️ 注意事项

- 所有测试均为纯逻辑测试，**不依赖数据库连接**
- 测试使用临时目录（`sys_get_temp_dir()`）进行文件操作，自动清理
- 部分需要 DB 的测试（如 CodegenServiceTest 的 generate/preview）已标记为 `markTestSkipped`
- 详细说明见 [phpunit-unit-tests/README.md](./phpunit-unit-tests/README.md)

---

### 7. 微信插件测试脚本 (`wechat-tests/`)

#### 📋 功能说明

微信公众号插件的多种测试脚本，用于验证微信消息处理、自动回复、API 接口等功能。

**核心测试脚本：**

| 文件 | 用途 |
|------|------|
| `test_wechat_reply_simulate.php` | 微信自动回复完整模拟测试（9大场景，含 Tab 过滤、图片/图文回复、关联单页/内容、完整消息流程） |
| `test_wechat_message.php` | 微信消息加解密与路由跳转测试（独立运行，30+用例，覆盖签名验证、AES 加解密、XML 解析、事件处理） |
| `test_wechat_reply_full.php` | 微信自动回复功能测试（图片回复、自定义图文单条/多条、关联单页 URL 验证） |

**调试辅助脚本：**

| 文件 | 用途 |
|------|------|
| `test_api_80.php` | 快速 API 调试：登录 + 测试自动回复列表 |
| `test_api_check.php` | API 检查脚本：登录 + 测试自动回复 API 接口 |
| `test_check_data.php` | 数据库数据检查：列出所有自动回复记录 |
| `test_cleanup.php` | 测试数据清理：删除测试产生的重复记录 |
| `test_wechat_reply_url.php` | 关注回复 URL 生成测试：验证完整 URL 含域名+slug+前端路径 |

#### 🚀 运行方法

```bash
# 核心测试（推荐）
cd backend
php ../tool/wechat-tests/test_wechat_message.php
php ../tool/wechat-tests/test_wechat_reply_simulate.php
php ../tool/wechat-tests/test_wechat_reply_full.php
```

#### ⚠️ 注意事项

- 需在 `backend/` 目录下运行（依赖 `vendor/autoload.php` 和 ThinkPHP 环境）
- 需要连接 MySQL 数据库（除 `test_wechat_message.php` 可独立运行外）
- 详细说明见 [wechat-tests/README.md](./wechat-tests/README.md)

---

### 7b. PHPUnit单元测试 — 微信插件 (`backend/tests/`)

#### 📋 功能说明

微信公众号插件的 **PHPUnit 标准单元测试**，使用 PHPUnit 11.5 框架，包含完整的 Mock 数据。
与 `wechat-tests/`（PHP 独立脚本测试）不同，本测试采用标准 PHPUnit TestCase 规范，
可在 CI/CD 中自动运行。

| 文件 | 用途 |
|------|------|
| `Mock/WechatMessageMock.php` | 微信回调消息 Mock 数据（14 种消息类型 XML 格式） |
| `Traits/DatabaseCleanerTrait.php` | 数据库测试辅助 Trait（数据自动清理） |
| `Unit/backend/controller/WechatMessageControllerTest.php` | 消息控制器单元测试（18 个测试用例，133 个断言） |
| `Unit/backend/controller/WechatControllerTest.php` | 授权控制器单元测试（14 个测试用例，58 个断言） |

#### 🚀 运行方法

```bash
cd backend

# 运行所有测试
vendor/bin/phpunit.bat tests/

# 仅运行消息控制器测试
vendor/bin/phpunit.bat tests\Unit\backend\controller\WechatMessageControllerTest.php

# 仅运行授权控制器测试
vendor/bin/phpunit.bat tests\Unit\backend\controller\WechatControllerTest.php
```

#### 📦 Mock 消息数据使用

`WechatMessageMock` 类提供 14 种微信推送消息的 XML 数据，可用于：

**1. PHPUnit 单元测试**
```php
use app\tests\Mock\WechatMessageMock;

$xml = WechatMessageMock::textMessage('你好');
$xml = WechatMessageMock::subscribeEvent();
$xml = WechatMessageMock::menuClickEvent('MENU_KEY_001');
```

**2. 本地 curl 调试**
```bash
# 将 XML 发送到本地微信回调 URL
curl -X POST "http://localhost:8000/wechat/message/valid" \
  -H "Content-Type: application/xml" \
  -d '<xml>...</xml>'
```

**3. 获取所有消息类型列表**
```php
$allTypes = WechatMessageMock::allMessageTypes();
foreach ($allTypes as $type => $mock) {
    echo "{$type}: {$mock['label']}\n";
}
```

#### 📋 测试覆盖场景

| 测试类别 | 测试内容 |
|---------|---------|
| **消息解析** | 文本、图片、语音、视频、小视频、地理位置、链接 |
| **事件处理** | 关注、扫码关注（含 qrscene 解析）、取消关注、菜单点击、已关注扫码、上报位置、菜单跳转 |
| **签名验证** | SHA1 签名生成与验证、hash_equals 防时序攻击 |
| **回复格式** | 文本回复 XML、图片回复 XML、图文回复 XML |
| **JSSDK** | JSSDK 签名算法、随机字符串生成、jsApiList 验证 |
| **OAuth** | 授权 URL 生成、state 安全验证、不同 scope 对比 |
| **安全** | JWT 载荷结构、state 防重放攻击、subscribe_time 格式一致性 |
| **用户关联** | 双向关联逻辑（user_id ↔ wechat_user_id）、已关联不需要更新 |
| **兼容性** | PHP 8 trim(null) 防御、SimpleXMLElement 转字符串 |

#### ⚠️ 注意事项

- 本测试均为**纯逻辑测试**，不依赖数据库连接，可在任何环境运行
- Mock XML 中的 `gh_xxxxxxxx` 和 `oAbc123456789` 为占位符，仅用于测试解析逻辑
- 如需测试真实数据库交互，请参考 `wechat-tests/` 中的 PHP 脚本
- 自动加载配置在 `backend/composer.json` 的 `autoload-dev` 中定义

---

### 8. 测试数据 (`test-data/`)

#### 📋 功能说明

存放各模块测试用的 JSON 数据文件，方便在测试环境中快速复用。

| 文件 | 说明 |
|------|------|
| `custom-api-test-data.json` | 万能API接口插件测试数据（5条接口规则 + 测试用例 + 安全测试场景 + 种子数据） |

详细说明见原 README。

---

### 9. 全量检查脚本 (`tests/`)

#### 📋 功能说明

项目全量检查脚本，用于在代码变更（模块移除、功能更新等）后执行系统性检查。

**检查项目：**
1. 后端 PHP 语法检查
2. Composer autoload 重建
3. 前端 vitest 单元测试
4. 前端 TypeScript 类型检查
5. 前端构建测试
6. Admin TypeScript 类型检查
7. Admin 构建测试
8. 路由残留检查
9. 数据库表残留检查

#### 🚀 使用方法

```powershell
cd tool\tests
.\full-check.ps1

# 仅后端检查
.\full-check.ps1 -BackendOnly

# 仅前端检查
.\full-check.ps1 -FrontendOnly

# 跳过构建测试
.\full-check.ps1 -SkipBuild
```

#### ⚠️ 注意事项

- 每次移除模块后，需要更新脚本中的 `$removedModules` 变量
- 退出码：`0` 表示所有检查通过，`1` 表示存在错误
- 详细说明见 [tests/README.md](./tests/README.md)

---

### 10. SQL格式转换工具 (`sql-converter/`)

#### 📋 功能说明

自动将 MySQL 5.7 导出的 SQL 文件转换为 MySQL 5.5.62 兼容格式。

**处理的语法差异：**

| 不兼容语法 | 处理方式 |
|-----------|---------|
| `DEFAULT CURRENT_TIMESTAMP` | 移除（MySQL 5.5 不支持） |
| `ON UPDATE CURRENT_TIMESTAMP` | 移除 |
| `DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP` | 整段移除 |

#### 🚀 使用方法

```bash
# 默认转换（输入 in.sql，输出 out_mysql55.sql）
cd tool/sql-converter
php convert_for_mysql55.php

# 自定义输入输出文件
php convert_for_mysql55.php 输入文件.sql 输出文件.sql
```

#### ⚠️ 注意事项

- 转换后的 datetime 字段不再有默认值，需在应用层手动设置时间
- 输入文件默认名为 `in.sql`，放在 `sql-converter/` 同目录下

---

### 11. Postman接口测试 (`api-tests/`)

#### 📋 功能说明

包含 RSky CMS 所有 API 接口的 Postman 测试集合文件。

**测试接口分类：**

| 分类 | 接口示例 |
|------|---------|
| 配置管理 | `/api/v1/config/list` |
| 导航管理 | `/api/v1/nav/tree`, `/api/v1/nav/list` |
| 内容管理 | `/api/v1/content/list`, `/api/v1/content/detail` |
| 单页管理 | `/api/v1/page/all`, `/api/v1/page/detail` |
| 用户管理 | `/api/v1/user/info`, `/api/v1/user/login` |
| 微信授权 | `/api/v1/wechat/auth`, `/api/v1/wechat/callback` |
| 留言反馈 | `/api/v1/guestbook` |
| 文件上传 | `/api/v1/upload/image` |
| Mock测试 | `/api/v1/wechat/mock-login`, `/api/v1/wechat/mock-callback` |

#### 🚀 使用方法

**导入 Postman：**
1. 打开 Postman → 点击 **Import** → 选择 `RSky_CMS_API_Tests.postman_collection.json`
2. 设置环境变量 `base_url` 为 `http://localhost:8000`

**命令行运行（Newman）：**
```bash
npm install -g newman
newman run tool/api-tests/RSky_CMS_API_Tests.postman_collection.json
```

---

### 12. 批量复制工具（项目根目录 `batch_copy.bat`）

#### 📋 功能说明

批量复制目录，自动在目标目录创建带时间戳的文件夹，并排除指定的文件夹（默认含 `.git`、`node_modules`、`.cargo`、`.trae`、`.loomy-browser-downloads` 等 12 项，可在配置中调整）。

**主要功能：**
- 支持自定义源目录和目标目录（带默认值）
- 自动在目标目录创建时间戳文件夹（格式：`yyyyMMdd_HHmmss`）
- 默认排除以下文件夹：`.git`、`.idea`、`node_modules`、`.cargo`、`.backup`、`.arts`、`.codeartsdoer`、`.screenshots`、`.security`、`.tool`、`.trae`、`.loomy-browser-downloads
- 显示详细执行日志和进度
- 目标目录不存在时自动创建（盘符无效才报错退出）

#### 🚀 使用方法

```
双击项目根目录的 batch_copy.bat
```

#### ⚠️ 注意事项

1. **环境要求**：Windows 系统，需要 `robocopy` 命令（Windows 自带）
2. **默认路径**：
   - 源目录：脚本所在的项目根目录（自动定位，无需改脚本）
   - 目标目录：`W:\RskyCMS`
3. **文件编码**：脚本为无 BOM 的 ASCII 编码——带 BOM 会导致 cmd 首行报“不是内部或外部命令”，编辑时请勿重新引入 BOM

---

### 13. 后端运维脚本（`backend/scripts/` 与 `backend/script/`）

自 README「工具脚本」章节并入。数据库部署、权限维护、内容数据修补等一次性/运维脚本：

| 脚本文件 | 功能说明 | 使用命令 |
|---------|---------|---------|
| `backend/scripts/deploy.php` | 一键部署（数据库迁移、缓存清理、权限重置） | `cd backend && php scripts/deploy.php` |
| `backend/scripts/fix_permissions.php` | 权限数据修复 | `php scripts/fix_permissions.php` |
| `backend/scripts/init_permissions.php` | 权限初始化 | `php scripts/init_permissions.php` |
| `backend/script/backfill_uuid_slug.php` | 为历史内容回填 uuid / slug | `php script/backfill_uuid_slug.php` |
| `backend/script/seed_upload_drivers.php` | 初始化上传驱动配置 | `php script/seed_upload_drivers.php` |

---

## 📂 目录结构

```
tool/
├── README.md                              # 本说明文档
├── bookmarks_2026_6_3.html                # 浏览器书签文件
├── rename_cms/                            # CMS名称批量替换工具
│   ├── README.md
│   ├── rename_cms.py                      # Python主脚本
│   └── rename_cms.bat                     # Windows批处理入口
├── dev-launcher/                          # 开发管理器核心（交互式，推荐；通用化可复用）
│   ├── README.md
│   ├── dev-manager.ps1                    # PowerShell 核心逻辑（通用，配置驱动）
│   ├── project-config.json                # 项目档案：项目名/图标/分组/默认服务·打包·备份（换项目只改它，入库）
│   ├── dev-config.json                    # 本机个人配置（不入库，缺失时按项目档案自动生成）
│   ├── sites-config.json                  # 子站导航清单（入库，可自行增删）
│   ├── usage.md                           # 使用说明（入库，「使用说明」链接弹窗显示）
│   └── build-exe.ps1                      # 一键编译根目录 dev-manager.exe（读项目档案）
├── start-dev/                             # 开发环境启动工具（旧）
│   ├── start-dev.bat                      # Windows版本
│   ├── start-dev.py                       # Python跨平台版本
│   └── start-dev.sh                       # Linux/macOS版本
├── build-deploy/                          # 前端打包部署工具
│   └── build-and-deploy.ps1               # PowerShell脚本
├── conf/                                  # Nginx站点配置示例（路径需按实际环境调整）
│   ├── group-rsky.com.conf                # 本地 FlyEnv 站点配置（Windows 路径）
│   ├── home-rsky.com.conf                 # 本地 FlyEnv 站点配置（Windows 路径）
│   └── linux-rsky.cn.conf                 # 线上宝塔站点配置（Linux 路径）
├── mock-wechat/                           # Mock微信授权测试
│   ├── README.md
│   └── mock-wechat-test.html              # 可视化测试页面
├── phpunit-tests/                         # PHPUnit集成测试
│   ├── README.md
│   ├── CustomApiRuleTest.php              # 万能API接口插件测试（63个用例）
│   ├── PluginControllerTest.php           # 插件控制器存在性测试
│   └── RouteTest.php                      # 路由配置测试
├── phpunit-unit-tests/                    # PHPUnit纯单元测试（新增）
│   ├── README.md
│   ├── AuthServiceTest.php                # JWT认证服务测试
│   ├── BackupServiceTest.php              # 备份服务测试
│   ├── CodegenServiceTest.php             # 代码生成服务测试
│   ├── ModuleConfigTraitTest.php          # 模块配置Trait测试
│   ├── PhpVersionTest.php                 # PHP 8.2+兼容性测试
│   ├── ResponseTraitTest.php              # 响应Trait测试
│   └── UserControllerTest.php             # 用户控制器测试
├── wechat-tests/                          # 微信插件测试脚本
│   ├── README.md
│   ├── test_wechat_reply_simulate.php     # 自动回复完整模拟（9大场景）
│   ├── test_wechat_message.php            # 消息加解密与路由（30+用例，可独立运行）
│   ├── test_wechat_reply_full.php         # 自动回复功能测试
│   ├── test_api_80.php                    # API调试脚本
│   ├── test_api_check.php                 # API检查脚本
│   ├── test_check_data.php                # 数据库数据检查
│   ├── test_cleanup.php                   # 测试数据清理
│   └── test_wechat_reply_url.php          # 关注回复URL生成测试
├── tests/                                 # 全量检查脚本
│   ├── README.md
│   └── full-check.ps1                     # 全量检查脚本
├── sql-converter/                         # SQL格式转换工具
│   ├── README.md
│   └── convert_for_mysql55.php            # PHP转换脚本
├── api-tests/                             # Postman接口测试
│   ├── README.md
│   └── RSky_CMS_API_Tests.postman_collection.json
└── test-data/                             # 测试数据
    └── custom-api-test-data.json          # 万能API接口插件测试数据

backend/tests/                             # 微信插件PHPUnit单元测试（新增）
├── Mock/
│   └── WechatMessageMock.php              # 14种微信消息类型Mock数据
├── Traits/
│   └── DatabaseCleanerTrait.php           # 数据库测试辅助Trait
└── Unit/backend/controller/
    ├── WechatMessageControllerTest.php    # 消息控制器测试（18用例）
    └── WechatControllerTest.php           # 授权控制器测试（14用例）
```

## 🆕 添加工具

如需添加新工具，请按以下规范：

1. 在 `tool/` 下创建新目录，如 `tool/新工具名/`
2. 工具文件放在该目录内
3. 在工具目录内创建 `README.md` 说明文档
4. 如需要，在根目录创建快捷入口脚本（`工具名.bat` / `工具名.py` / `工具名.ps1`）
5. 在本 README.md 中添加说明

---

**最后更新**：2026-06-04
