# RskyCMS 工具集使用文档

> 项目根 `tool/` 目录下 12 个辅助工具的完整使用指南，覆盖开发、测试、部署、文档生成全流程。

## 一、工具集总览

RskyCMS 在项目根 `tool/` 目录内置了 12 个开发与部署辅助工具，所有工具均与项目主体（Backend / Admin / Frontend）解耦，可独立运行。每个工具只解决一个具体问题，方便按需使用。

### 1.1 工具清单

| 工具 | 路径 | 用途 | 技术栈 |
| :--- | :--- | :--- | :--- |
| rename_cms | `tool/rename_cms/` | 批量替换 CMS 名称 | Python + Bat |
| start-all + dev-launcher | `start-all.bat` + `tool/dev-launcher/` | 交互式开发管理器（推荐） | PowerShell |
| start-dev | `tool/start-dev/` | 一键启动开发环境 | Python + Bat + Shell |
| build-deploy | `tool/build-deploy/` | 打包并部署前端 | PowerShell |
| mock-wechat | `tool/mock-wechat/` | Mock 微信授权 | Node.js |
| phpunit-tests | `tool/phpunit-tests/` | PHPUnit 接口测试 | PHPUnit ^11.0 |
| phpunit-unit-tests | `tool/phpunit-unit-tests/` | PHPUnit 单元测试 | PHPUnit ^11.0 |
| api-tests | `tool/api-tests/` | Postman / Apifox 接口测试 | Postman + Apifox |
| api-docs | `tool/api-docs/` | OpenAPI 文档生成 | OpenAPI 3.0 |
| sql-converter | `tool/sql-converter/` | SQL 语法降级 | PHP |
| wechat-tests | `tool/wechat-tests/` | 微信接口联调测试 | Node.js |
| test-data | `tool/test-data/` | 测试数据管理 | JSON |
| tests | `tool/tests/` | 全量检查脚本 | PowerShell |

### 1.2 目录结构

```text
tool/
├── README.md
├── rename_cms/
│   ├── rename_cms.py          # 名称替换主脚本
│   └── rename_cms.bat         # Windows 入口
├── start-dev/
│   ├── start-dev.py           # 多进程启动器
│   ├── start-dev.bat          # Windows 入口
│   └── start-dev.sh           # Linux/macOS 入口
├── build-deploy/
│   └── build-and-deploy.ps1   # 打包部署脚本
├── mock-wechat/
│   ├── mock-wechat-test.html  # 授权测试页
│   └── README.md
├── phpunit-tests/
│   ├── CustomApiRuleTest.php
│   ├── PluginControllerTest.php
│   └── RouteTest.php
├── phpunit-unit-tests/
│   ├── AuthTest.php
│   ├── ModuleTest.php
│   └── PermissionTest.php
├── api-tests/
│   └── RSky_CMS_API_Tests.postman_collection.json
├── api-docs/
│   ├── RSky_CMS_Frontend_API.md
│   └── apiUtils.js
├── sql-converter/
│   └── convert_for_mysql55.php
├── wechat-tests/
│   ├── wechat-menu-test.js
│   └── README.md
├── test-data/
│   ├── custom-api-test-data.json
│   └── governance-test-data.json
└── tests/
    └── full-check.ps1
```

---

## 二、rename_cms — CMS 名称批量替换

### 2.1 用途

项目初始化或品牌定制时，将代码中所有 RskyCMS 相关标识（`rsky-cms`、`rsky_cms`、`RskyCMS`、`RskyCms`）一次性替换为新项目名，避免手工查找遗漏。

### 2.2 文件清单

- `tool/rename_cms/rename_cms.py` — Python 主脚本
- `tool/rename_cms/rename_cms.bat` — Windows 一键入口
- `tool/rename_cms/README.md` — 详细说明

### 2.3 用法

**方式一：Bat 一键运行（推荐 Windows）**

```bash
cd tool/rename_cms
rename_cms.bat
```

**方式二：Python 命令行**

```bash
cd tool/rename_cms
python rename_cms.py
```

按交互提示依次输入新项目名称（中文 / 英文 / 驼峰），脚本会扫描整个项目并完成替换。

### 2.4 替换范围

| 类型 | 原始值 | 替换后 | 示例 |
|------|--------|--------|------|
| 包名（kebab） | `rsky-cms` | 新项目短横线名 | `new-project` |
| 包名（snake） | `rsky_cms` | 新项目下划线名 | `new_project` |
| 品牌（Pascal） | `RskyCMS` | 新项目品牌名 | `NewCMS` |
| 类名（Camel） | `RskyCms` | 新项目类名 | `NewCms` |
| 命名空间 | `Rsky\\Cms` | 新项目命名空间 | `New\\Cms` |

### 2.5 注意事项

- 替换前请使用 Git 提交当前状态，便于回滚
- 脚本默认排除 `.git/`、`node_modules/`、`vendor/`、`dist/` 目录
- 包含二进制资源（图片、字体、压缩包）的目录不会被扫描
- 替换完成后需重新 `composer install` 与 `npm install`

---

## 三、start-dev — 一键启动开发环境

### 3.1 用途

同时启动后端（Backend）、前台（Frontend）、后台（Admin）三个独立进程，输出统一日志，避免开发者分别打开三个终端。

### 3.2 文件清单

- `tool/start-dev/start-dev.py` — Python 多进程管理器
- `tool/start-dev/start-dev.bat` — Windows 入口
- `tool/start-dev/start-dev.sh` — Linux / macOS 入口

### 3.3 用法

**Windows**

```bash
cd tool/start-dev
./start-dev.bat
```

**Linux / macOS**

```bash
cd tool/start-dev
chmod +x start-dev.sh
./start-dev.sh
```

### 3.4 启动的服务

| 服务 | 命令 | 默认端口 | 访问地址 |
|------|------|----------|----------|
| Backend | `php think run` | 8000 | http://localhost:8000 |
| Admin | `npm run dev` | 5174 | http://localhost:5174 |
| Frontend | `npm run dev` | 5173 | http://localhost:5173 |

### 3.5 启动流程

1. 检测 PHP、Node.js、Composer 是否安装
2. 检测三个子项目的 `vendor/` 与 `node_modules/` 是否就绪
3. 在新进程中启动 Backend（8000）
4. 在新进程中启动 Frontend（5173）
5. 在新进程中启动 Admin（5174）
6. 统一捕获 stdout / stderr 实时输出

### 3.6 停止服务

- 关闭启动窗口即终止所有子进程
- 或在终端按 `Ctrl + C`，脚本会向子进程组发送终止信号

### 3.7 端口冲突处理

如目标端口被占用，脚本会优先沿用项目内 `.env` 中显式声明的端口；若仍冲突，会在日志中提示 `EADDRINUSE`，需手动释放后重试。

---

## 四、build-deploy — 打包部署

### 4.1 用途

打包前端代码（Frontend + Admin），构建完成后自动将产物复制到 `backend/public/`，使后端可作为统一入口对外提供静态资源。

### 4.2 文件清单

- `tool/build-deploy/build-and-deploy.ps1` — PowerShell 主脚本

### 4.3 用法

```powershell
cd tool/build-deploy
./build-and-deploy.ps1 -Env production
```

### 4.4 流程说明

1. 清理上次构建产物
2. 在 `frontend/` 中执行 `npm install --no-audit --no-fund`
3. 在 `frontend/` 中执行 `npm run build`（生产模式）
4. 在 `admin/` 中执行 `npm install --no-audit --no-fund`
5. 在 `admin/` 中执行 `npm run build`（生产模式）
6. 将 `frontend/dist/*` 复制到 `backend/public/`
7. 将 `admin/dist/*` 复制到 `backend/public/admin/`

### 4.5 输出示例

```text
[1/4] 清理构建目录...
[2/4] 构建 frontend...
      Vite 构建完成，耗时 23.4s
[3/4] 构建 admin...
      Vite 构建完成，耗时 18.7s
[4/4] 复制到 backend/public/...
      frontend -> backend/public/        (124 文件)
      admin    -> backend/public/admin/  (87 文件)
部署完成
```

### 4.6 自定义配置

可通过参数控制构建行为：

```powershell
./build-and-deploy.ps1 -Env production -SkipInstall -FrontendOnly
```

| 参数 | 说明 |
|------|------|
| `-Env` | `production` / `staging`，影响 Vite mode |
| `-SkipInstall` | 跳过 `npm install` 步骤 |
| `-FrontendOnly` | 仅构建并部署 Frontend |
| `-AdminOnly` | 仅构建并部署 Admin |

---

## 五、mock-wechat — Mock 微信授权

### 5.1 用途

在没有真实微信公众号、无法走通线上 OAuth 2.0 授权的情况下，模拟微信授权流程（code -> access_token -> userinfo），使本地开发与联调不受外部依赖影响。

### 5.2 文件清单

- `tool/mock-wechat/mock-wechat-test.html` — 浏览器端授权测试页
- `tool/mock-wechat/README.md` — 使用说明

### 5.3 用法

**第一步：开启后端 Mock 模式**

编辑 `backend/.env`：

```ini
WECHAT_MOCK_MODE = true
```

**第二步：访问 Mock 授权页**

直接打开 `mock-wechat-test.html`，或在本地服务中通过浏览器访问：

```text
http://localhost:8000/mock-wechat-test.html
```

**第三步：完成模拟授权**

测试页会生成模拟 `code`、`openid`、`access_token`，并按真实授权的回调路径跳转回后端。

### 5.4 Mock 返回数据结构

```json
{
  "openid": "mock_openid_xxxxxxxx",
  "nickname": "测试用户",
  "headimgurl": "/assets/mock/avatar.png",
  "unionid": "mock_unionid_xxxxxxxx",
  "access_token": "mock_access_token_xxx",
  "expires_in": 7200
}
```

### 5.5 注意事项

- 生产环境必须将 `WECHAT_MOCK_MODE` 设为 `false`
- Mock 数据不会持久化到数据库，仅用于功能联调
- 涉及真实支付的接口务必走真实微信环境验证

---

## 六、phpunit-tests — 单元测试

### 6.1 用途

使用 PHPUnit ^11.0（与 `backend/composer.json` 一致）对后端核心类（Controller、Plugin、Route、自定义 API 规则）进行自动化测试，保障重构与新功能开发的安全性。

### 6.2 文件清单

- `tool/phpunit-tests/RouteTest.php` — 路由注册与匹配测试
- `tool/phpunit-tests/PluginControllerTest.php` — 插件控制器测试
- `tool/phpunit-tests/CustomApiRuleTest.php` — 自定义 API 规则测试
- `tool/phpunit-tests/README.md` — 详细说明

### 6.3 用法

**运行全部测试**

```bash
cd backend
composer test
```

等价于：

```bash
vendor/bin/phpunit --configuration phpunit.xml
```

**仅运行工具集测试**

```bash
cd backend
vendor/bin/phpunit ../tool/phpunit-tests/RouteTest.php
vendor/bin/phpunit ../tool/phpunit-tests/PluginControllerTest.php
vendor/bin/phpunit ../tool/phpunit-tests/CustomApiRuleTest.php
```

**按筛选器运行**

```bash
vendor/bin/phpunit --filter testRouteGrouping
```

**生成覆盖率报告**

```bash
vendor/bin/phpunit --coverage-html coverage-report
```

### 6.4 测试范围

| 文件 | 覆盖点 |
|------|--------|
| `RouteTest.php` | 路由分组、参数绑定、域名路由、RESTful 资源路由 |
| `PluginControllerTest.php` | 插件安装、启用、停用、卸载流程 |
| `CustomApiRuleTest.php` | 自定义 API 注解解析、参数校验、权限拦截 |

### 6.5 编写新测试

在 `tool/phpunit-tests/` 中新建 `*Test.php` 并继承 `PHPUnit\Framework\TestCase`：

```php
<?php

namespace tests\Tool;

use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    public function testSample()
    {
        $this->assertSame(1 + 1, 2);
    }
}
```

随后在 `backend/phpunit.xml` 的 `<testsuite>` 中追加该目录即可。

---

## 七、phpunit-unit-tests — 单元测试

### 7.1 用途

对后端核心类（Auth、Permission、Module 等）进行细粒度单元测试，与 `phpunit-tests` 的接口测试形成互补——接口测试验证 HTTP 链路，单元测试验证内部逻辑正确性。

### 7.2 文件清单

- `tool/phpunit-unit-tests/AuthTest.php` — 认证逻辑单元测试
- `tool/phpunit-unit-tests/ModuleTest.php` — 模块加载逻辑测试
- `tool/phpunit-unit-tests/PermissionTest.php` — 权限校验逻辑测试

### 7.3 用法

```bash
cd backend
vendor/bin/phpunit ../tool/phpunit-unit-tests/
```

### 7.4 与 phpunit-tests 的区别

| 维度 | phpunit-tests | phpunit-unit-tests |
| :--- | :--- | :--- |
| 测试类型 | 接口测试（HTTP 链路） | 单元测试（内部逻辑） |
| 启动方式 | 启动后端服务 | 无需启动服务 |
| 执行速度 | 较慢（需建连接） | 极快（纯内存） |
| 覆盖范围 | Controller 层 | Service / Model 层 |

---

## 八、wechat-tests — 微信接口联调测试

### 8.1 用途

在真实微信公众号环境下，对菜单创建、消息收发、素材管理、群发等接口进行联调测试，验证后端微信模块与微信服务器的通信正确性。

### 8.2 文件清单

- `tool/wechat-tests/wechat-menu-test.js` — 菜单创建与匹配测试
- `tool/wechat-tests/README.md` — 配置与运行说明

### 8.3 用法

**第一步：配置微信环境**

编辑 `backend/.env`：

```ini
WECHAT_APPID = your_appid
WECHAT_APPSECRET = your_appsecret
WECHAT_TOKEN = your_token
```

**第二步：运行测试**

```bash
cd tool/wechat-tests
node wechat-menu-test.js
```

### 8.4 测试范围

- 菜单创建 / 查询 / 删除
- 自动回复规则匹配
- 素材上传 / 下载 / 列表
- 用户标签管理
- 群发消息发送

---

## 九、test-data — 测试数据管理

### 9.1 用途

集中管理各工具与测试场景所需的 JSON 测试数据，避免数据分散在多个工具目录中，便于统一维护与版本控制。

### 9.2 文件清单

- `tool/test-data/custom-api-test-data.json` — 自定义 API 测试数据
- `tool/test-data/governance-test-data.json` — 质量治理模块测试数据

### 9.3 用法

各工具通过相对路径引用测试数据：

```javascript
// api-tests 中引用
const testData = require('../../test-data/custom-api-test-data.json');
```

```php
// phpunit 中引用
$data = json_decode(file_get_contents(__DIR__ . '/../../test-data/governance-test-data.json'), true);
```

---

## 十、api-tests — Postman / Apifox 接口测试

### 7.1 用途

提供覆盖 Backend 全量 API 的 Postman 集合，配套 `test-data/` 中的测试数据，可在 CI 环境中通过 Newman 命令行无头执行。

### 7.2 文件清单

- `tool/api-tests/RSky_CMS_API_Tests.postman_collection.json` — 接口集合
- `tool/api-tests/README.md` — 导入与运行说明
- `tool/test-data/custom-api-test-data.json` — 自定义 API 测试数据

### 7.3 用法

**Postman 桌面端导入**

1. 打开 Postman，点击左上角 `Import`
2. 选择 `RSky_CMS_API_Tests.postman_collection.json`
3. 在弹窗中确认 `Rsky CMS` 工作区归属后点击 `Import`

**Apifox 导入**

1. 打开 Apifox -> 项目设置 -> 导入数据
2. 选择 `Postman` 格式
3. 上传集合文件即可

**Newman 命令行运行（CI 推荐）**

```bash
npm install -g newman
newman run tool/api-tests/RSky_CMS_API_Tests.postman_collection.json \
  --env-var "base_url=http://localhost:8000" \
  --reporters cli,html \
  --reporter-html-export report.html
```

### 7.4 集合目录结构

```text
Rsky CMS API
├── Auth/                   # 认证相关
│   ├── 管理员登录
│   ├── 刷新 Token
│   └── 退出登录
├── User/                   # 用户管理
├── Article/                # 内容管理
├── Category/               # 分类管理
├── Plugin/                 # 插件管理
└── System/                 # 系统设置
```

### 7.5 环境变量

| 变量 | 说明 | 默认值 |
|------|------|--------|
| `base_url` | API 基础地址 | `http://localhost:8000` |
| `token` | 鉴权 Token | 登录后自动写入 |
| `admin_username` | 管理员账号 | `admin` |
| `admin_password` | 管理员密码 | `admin123` |

---

## 十一、api-docs — API 文档生成

### 8.1 用途

基于 OpenAPI 3.0 规范自动生成前端 API 文档，统一前后端契约，并提供 `apiUtils.js` 作为前端调用 SDK 的工具函数。

### 8.2 文件清单

- `tool/api-docs/RSky_CMS_Frontend_API.md` — 前端 API 文档（Markdown）
- `tool/api-docs/apiUtils.js` — 前端调用工具函数

### 8.3 用法

**生成 OpenAPI 文档**

```bash
cd backend
php think api:doc --format=json --output=../tool/api-docs/openapi.json
```

**校验 OpenAPI 规范**

```bash
npx @apidevtools/swagger-cli validate tool/api-docs/openapi.json
```

**前端引用工具函数**

```javascript
import { request, upload } from '@/utils/apiUtils';

export async function fetchArticles(params) {
  return request({
    url: '/api/articles',
    method: 'get',
    params
  });
}
```

### 8.4 文档维护

- 新增接口后必须同步更新 `RSky_CMS_Frontend_API.md`
- 接口路径、参数、响应结构变更需在 PR 中明确说明
- 建议在 CI 中加入 `swagger-cli validate` 步骤

---

## 十二、sql-converter — SQL 格式转换

### 9.1 用途

将 MySQL 8.0 导出的 SQL 文件转换为 MySQL 5.7 兼容格式，解决低版本数据库导入高版本导出文件时的语法错误（如 `utf8mb4_0900_ai_ci` 排序规则、生成列、不可见列等）。

### 9.2 文件清单

- `tool/sql-converter/convert_for_mysql55.php` — 转换主脚本

### 9.3 用法

```bash
cd tool/sql-converter
php convert_for_mysql55.php input.sql output.sql
```

也可以直接通过 PHP 内置服务器预览转换日志：

```bash
php -S 127.0.0.1:8088 convert_for_mysql55.php
```

### 9.4 转换项

| 转换项 | MySQL 8.0 | MySQL 5.7 |
|--------|-----------|-----------|
| 默认排序规则 | `utf8mb4_0900_ai_ci` | `utf8mb4_general_ci` |
| 生成列（GENERATED） | 支持 | 不支持（已注释） |
| 不可见列（INVISIBLE） | 支持 | 不支持（已去除） |
| CHECK 约束 | 支持 | 不支持（已去除） |
| 字符集别名 | `utf8mb4_0900_ai_ci` | `utf8mb4_general_ci` |

### 9.5 使用示例

```bash
php convert_for_mysql55.php dump_8.0.sql dump_5.7_compatible.sql
```

输出：

```text
[1/4] 读取 dump_8.0.sql (12.3 MB)
[2/4] 替换排序规则 (38 处)
[3/4] 注释生成列 (4 处)
[4/4] 写入 dump_5.7_compatible.sql
完成：累计转换 42 处语法。
```

### 9.6 注意事项

- 转换前请先备份原始 SQL
- 转换后务必在目标 MySQL 5.7 实例中执行 `source dump_5.7_compatible.sql` 验证
- 应用层连接字符串中字符集需同步调整为 `utf8mb4`

---

## 十三、tests — 全量检查脚本

### 10.1 用途

在发布前一次性跑完 PHP 语法检查、PHPUnit 单元测试、ESLint 前端检查与前端构建验证，避免漏检导致线上问题。

### 10.2 文件清单

- `tool/tests/full-check.ps1` — PowerShell 全量检查脚本
- `tool/tests/README.md` — 详细说明

### 10.3 用法

```powershell
cd tool/tests
./full-check.ps1
```

可选参数：

```powershell
./full-check.ps1 -SkipFrontendBuild
./full-check.ps1 -OnlyPhpunit
```

### 10.4 检查项

| 阶段 | 工具 | 范围 |
|------|------|------|
| 1. PHP 语法 | `php -l` | `backend/app/`、`backend/plugin/` |
| 2. 单元测试 | `phpunit` | `backend/tests/`、`tool/phpunit-tests/` |
| 3. 前端 Lint | `eslint` | `frontend/src/`、`admin/src/` |
| 4. 前端构建 | `vite build` | `frontend/`、`admin/` |
| 5. 部署验证 | 自定义 | `backend/public/` 资源完整性 |

### 10.5 输出示例

```text
=== RskyCMS 全量检查 ===

[1/5] PHP 语法检查...
      通过 (1247 个文件)

[2/5] PHPUnit 单元测试...
      OK (56 tests, 132 assertions)

[3/5] ESLint 前端检查...
      通过 (frontend + admin)

[4/5] 前端构建验证...
      frontend  dist/  1.2MB
      admin     dist/  0.9MB

[5/5] 部署资源完整性...
      OK

全部检查通过 ✅
```

### 10.6 退出码

- `0` — 全部通过
- `1` — 任意阶段失败
- `2` — 用户中断（Ctrl+C）

可在 CI 流水线中通过 `$LASTEXITCODE` 捕获并决定是否阻断合并。

---

## 十四、最佳实践

### 14.1 推荐开发流程

1. **环境启动**：使用 `start-dev` 一键拉起后端 + 前台 + 后台
2. **接口联调**：使用 `mock-wechat` 跳过外部依赖
3. **接口验证**：使用 `api-tests` 验证主流程接口
4. **单元测试**：使用 `phpunit-unit-tests` 覆盖核心类逻辑
5. **微信联调**：使用 `wechat-tests` 验证微信模块
6. **发布前**：使用 `tests/full-check.ps1` 全量检查
7. **上线打包**：使用 `build-deploy` 产出统一部署包
8. **品牌定制**：使用 `rename_cms` 完成新项目初始化
9. **降级兼容**：使用 `sql-converter` 处理低版本 MySQL 部署
10. **文档维护**：使用 `api-docs` 同步前后端契约

### 14.2 工具组合示例

**新项目初始化**

```bash
# 1. 复制框架
cp -r rsky-cms my-new-cms && cd my-new-cms

# 2. 替换品牌
cd tool/rename_cms && python rename_cms.py

# 3. 安装依赖
cd ../../backend && composer install
cd ../frontend && npm install
cd ../admin && npm install

# 4. 启动开发
cd ../tool/start-dev && ./start-dev.bat
```

**生产发布**

```powershell
# 1. 全量检查
cd tool/tests && ./full-check.ps1

# 2. 打包部署
cd ../build-deploy && ./build-and-deploy.ps1 -Env production

# 3. 推送代码 & 部署 backend
git push origin main
ssh user@server "cd /var/www/rsky-cms && git pull"
```

### 14.3 常见问题

| 现象 | 可能原因 | 解决方案 |
| :--- | :--- | :--- |
| `start-dev` 启动后某服务未响应 | 端口被占用 | 关闭占用进程或修改子项目 `.env` |
| `build-deploy` 构建失败 | 依赖未安装或网络问题 | 先执行 `npm install` 后重试 |
| `mock-wechat` 无回调 | 后端 Mock 模式未开启 | 检查 `WECHAT_MOCK_MODE=true` |
| `phpunit` 找不到类 | Composer 自动加载未生成 | 执行 `composer dump-autoload` |
| `sql-converter` 转换后导入仍报错 | 存在未覆盖的高版本特性 | 手动调整 SQL 后再导入 |
| `full-check` 在前端 lint 阶段卡住 | ESLint 缓存过期 | 删除 `.eslintcache` 后重试 |
| `wechat-tests` 认证失败 | AppID/Secret 配置错误 | 检查 `.env` 中微信配置 |
| `phpunit-unit-tests` 覆盖率偏低 | 新增类未编写测试 | 参考现有测试模板补充 |

---

## 十五、扩展开发

如需新增自定义工具，建议遵循以下约定：

1. 工具目录放置在 `tool/` 根下，目录名使用小写 + 下划线
2. 入口脚本使用项目主语言（PHP / Python / PowerShell / Bat）
3. 提供 README.md 说明用途、入参、输出
4. 在 `tool/README.md` 中追加到工具清单
5. CI 中将工具的关键检查纳入 `full-check.ps1`

---

> 工具集遵循「一个工具解决一个问题」的原则，任何工具缺失或异常，请通过 Issue 反馈。
