# RskyCMS 工具集

本目录包含 RskyCMS 项目开发和维护过程中使用的各种工具。

---

## 📁 工具列表

| 工具名称 | 目录 | 说明 |
|---------|------|------|
| CMS名称批量替换工具 | `rename_cms/` | 一键替换整个CMS项目名称，支持完全替换和保留版权两种模式 |
| 开发环境启动工具 | `start-dev/` | 一键启动后端、前台、后台三个开发服务 |
| 前端打包部署工具 | `build-deploy/` | 一键构建 admin 和 frontend 项目并部署到 backend/public |
| Mock微信授权测试 | `mock-wechat/` | 本地开发环境模拟微信授权登录流程，无需真实公众号配置 |
| PHPUnit单元测试 | `phpunit-tests/` | 后端插件控制器和路由配置的自动化测试 |
| 测试数据 | `test-data/` | 各模块测试用的JSON数据文件，方便测试环境复用 |
| SQL格式转换工具 | `sql-converter/` | MySQL 5.7 导出的 SQL 转换为 MySQL 5.5.62 兼容格式 |
| Postman接口测试 | `api-tests/` | Postman API 接口测试集合文件 |
| 批量复制工具 | `batch_copy.bat` | 批量复制目录，自动排除指定文件夹并创建时间戳目录 |

---

## 🔧 工具详细说明

### CMS名称批量替换工具 (`rename_cms/`)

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

### 开发环境启动工具 (`start-dev/`)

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
| 后端 API | http://localhost:8000 | 8000 |
| 前台页面 | http://localhost:5174 | 5174 |
| 后台管理 | http://localhost:5173 | 5173 |

#### ⚠️ 注意事项

1. **环境要求**：
   - PHP 8.0+ 已安装并配置到系统 PATH
   - Node.js 16+ 已安装
   - 三个项目目录的依赖已安装（`composer install`、`npm install`）

2. **端口占用**：确保 8000、5173、5174 端口未被占用

3. **停止服务**：
   - `start-dev.bat`：分别关闭弹出的命令行窗口
   - `start-dev.py`：按 `Ctrl+C` 统一停止所有服务

---

### 前端打包部署工具 (`build-deploy/`)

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

### 6. SQL格式转换工具 (`sql-converter/`)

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

### 7. Postman接口测试 (`api-tests/`)

#### 📋 功能说明

包含 RSky CMS 所有 API 接口的 Postman 测试集合文件。

#### 🚀 使用方法

**导入 Postman：**
1. 打开 Postman → 点击 **Import** → 选择 `RSky_CMS_API_Tests.postman_collection.json`
2. 设置环境变量 `base_url` 为 `http://localhost:8000`

**命令行运行（Newman）：**
```bash
npm install -g newman
newman run tool/api-tests/RSky_CMS_API_Tests.postman_collection.json
```

#### ⚠️ 注意事项

- 运行测试前请确保后端服务已启动
- 部分接口需要登录认证，请先调用登录接口获取 Token

---

### 8. 测试数据 (`test-data/`)

#### 📋 功能说明

存放各模块测试用的 JSON 数据文件，方便在测试环境中快速复用。

#### 📂 文件列表

| 文件 | 说明 |
|------|------|
| [custom-api-test-data.json](./test-data/custom-api-test-data.json) | 万能API接口插件测试数据 |

#### custom-api-test-data.json 说明

该文件包含万能API接口插件（`customapi` 模块）的完整测试数据：

| 数据项 | 说明 |
|--------|------|
| `rules` | 5条接口规则定义（含SQL模板、缓存配置、状态等） |
| `rules[].test_cases` | 每条规则附带的测试用例（URL、参数、预期结果） |
| `security_test_cases` | 4个安全测试场景（SQL注入、频率限制、路径遍历等） |
| `seed_data` | 种子数据（3个分类 + 5条内容），用于初始化测试环境 |

**接口规则列表：**

| rule_key | 说明 | 参数 |
|----------|------|------|
| `latest-content` | 最新内容列表 | `status`（可选，默认1） |
| `category-content` | 分类内容查询（JOIN） | `catid`（必填）、`status`（可选，默认1） |
| `search-content` | 内容搜索 | `keyword`（必填） |
| `category-list` | 分类列表 | `status`（可选，默认1） |
| `content-detail` | 内容详情 | `id`（必填） |

**调用示例：**

```bash
# 获取最新内容（使用默认status=1）
curl http://localhost:8000/api/v1/custom-api/latest-content

# 按分类查询内容
curl http://localhost:8000/api/v1/custom-api/category-content?catid=1

# 搜索内容
curl "http://localhost:8000/api/v1/custom-api/search-content?keyword=%25CMS%25"

# 获取内容详情
curl http://localhost:8000/api/v1/custom-api/content-detail?id=1
```

#### 🔄 在测试环境中复用

1. 导入规则数据到数据库：

```bash
cd backend
php -r "
require 'vendor/autoload.php';
(new think\App())->initialize();
\$data = json_decode(file_get_contents('../tool/test-data/custom-api-test-data.json'), true);
foreach (\$data['rules'] as \$rule) {
    \$rule['create_time'] = date('Y-m-d H:i:s');
    \$rule['update_time'] = date('Y-m-d H:i:s');
    think\facade\Db::name('api_custom_rules')->insert(\$rule);
}
echo 'Imported ' . count(\$data['rules']) . ' rules.';
"
```

2. 导入种子数据（分类和内容）：

```bash
cd backend
php -r "
require 'vendor/autoload.php';
(new think\App())->initialize();
\$data = json_decode(file_get_contents('../tool/test-data/custom-api-test-data.json'), true);
\$seed = \$data['seed_data'];
foreach (\$seed['categories'] as \$cat) {
    \$cat['create_time'] = date('Y-m-d H:i:s');
    \$cat['update_time'] = date('Y-m-d H:i:s');
    think\facade\Db::name('category')->insert(\$cat);
}
echo 'Imported ' . count(\$seed['categories']) . ' categories.';
"
```

---

### 9. PHPUnit单元测试 - CustomApiRuleTest (`phpunit-tests/CustomApiRuleTest.php`)

#### 📋 功能说明

万能API接口插件（`customapi` 模块）的单元测试，覆盖SQL注入拦截、参数验证、敏感表过滤等核心安全逻辑。

#### 🚀 运行方法

```bash
cd backend
vendor/bin/phpunit ../tool/phpunit-tests/CustomApiRuleTest.php
```

#### 📊 测试覆盖

共 63 个测试用例，详细分类如下：

| 测试分类 | 用例数 | 说明 |
|---------|--------|------|
| 合法SQL校验 | 5 | 简单SELECT、JOIN、子查询、ORDER BY、GROUP BY |
| 非SELECT语句拦截 | 10 | INSERT/UPDATE/DELETE/DROP/ALTER/CREATE/TRUNCATE/GRANT/SHUTDOWN/REPLACE INTO |
| SELECT中危险关键字 | 8 | SLEEP/BENCHMARK/INTO OUTFILE/INTO DUMPFILE/LOAD_FILE/INFORMATION_SCHEMA等 |
| 多语句攻击 | 3 | 堆叠查询、注释绕过多语句 |
| 敏感表过滤 | 7 | admin/config/role/permission表禁止查询 |
| 参数解析与绑定 | 12 | 必填/可选参数、默认值、未声明参数过滤、PDO绑定 |
| 综合攻击模拟 | 7 | UNION注入/时间盲注/报错注入/数据库枚举/文件读写 |
| 边界条件 | 6 | 空白SQL/纯注释/大小写/特殊字符 |
| SQL注释移除 | 2 | 行注释/块注释 |

#### 🔒 安全拦截验证

测试验证了以下攻击场景均被成功拦截：

```
✅ INSERT/UPDATE/DELETE/DROP/ALTER/CREATE/TRUNCATE  → 只允许SELECT
✅ REPLACE INTO/GRANT/SHUTDOWN/RENAME               → 关键字黑名单
✅ SLEEP/BENCHMARK                                   → 时间注入拦截
✅ INTO OUTFILE/INTO DUMPFILE/LOAD_FILE              → 文件操作拦截
✅ INFORMATION_SCHEMA/PERFORMANCE_SCHEMA             → 系统表访问拦截
✅ 多语句攻击（;分隔）                                 → 多语句拦截
✅ admin/config/role/permission表                     → 敏感表过滤
✅ UNION注入查询admin表                               → 敏感表JOIN过滤
```

#### ⚠️ 注意事项

- 该测试为纯逻辑测试，不依赖数据库连接，可在任何环境运行
- 详细说明见 [phpunit-tests/README.md](./phpunit-tests/README.md)

---

### 批量复制工具 (`batch_copy.bat`)

#### 📋 功能说明

该工具用于批量复制目录，自动在目标目录创建带时间戳的文件夹，并排除指定的文件夹（如 `.git`、`.idea`、`node_modules`）。

**主要功能：**
- 支持自定义源目录和目标目录（带默认值）
- 自动在目标目录创建时间戳文件夹（格式：`yyyyMMdd_HHmmss`）
- 自动排除以下文件夹：`.git`、`.idea`、`node_modules`
- 显示详细执行日志和进度
- 复制完成后等待用户确认才关闭窗口

#### 🚀 使用方法

```
双击 tool/batch_copy.bat
```

按提示输入目录路径（直接回车使用默认值）：

```
========================================
  Batch Copy Tool
========================================

[INFO] Current time: 2026-05-26 14:30:25

Enter source directory [default: D:\gitee\rsky-cms]: 
Enter target directory [default: W:\RskyCMS]: 

[INFO] Starting copy...
[INFO] From: D:\gitee\rsky-cms
[INFO] To: W:\RskyCMS\20260526_143025
[INFO] Excluded folders: .git, .idea, node_modules
```

#### ⚠️ 注意事项

1. **环境要求**：Windows 系统，需要 `robocopy` 命令（Windows 自带）
2. **默认路径**：
   - 源目录：`D:\gitee\rsky-cms`
   - 目标目录：`W:\RskyCMS`
3. **排除文件夹**：使用 `robocopy /XD` 参数排除，这些文件夹及其内容都不会被复制

---

## 📂 目录结构

```
tool/
├── README.md                              # 本说明文档
├── batch_copy.bat                         # 批量复制工具
├── rename_cms/                            # CMS名称批量替换工具
│   ├── rename_cms.py                      # Python主脚本
│   └── rename_cms.bat                     # Windows批处理入口
├── start-dev/                             # 开发环境启动工具
│   ├── start-dev.bat                      # Windows版本
│   ├── start-dev.py                       # Python跨平台版本
│   └── start-dev.sh                       # Linux/macOS版本
├── build-deploy/                          # 前端打包部署工具
│   └── build-and-deploy.ps1               # PowerShell脚本
├── mock-wechat/                           # Mock微信授权测试
│   ├── README.md                          # 使用说明
│   └── mock-wechat-test.html              # 可视化测试页面
├── phpunit-tests/                         # PHPUnit单元测试
│   ├── README.md                          # 使用说明
│   ├── CustomApiRuleTest.php              # 万能API接口插件测试（SQL注入拦截+参数验证）
│   ├── PluginControllerTest.php           # 插件控制器测试
│   └── RouteTest.php                      # 路由配置测试
├── sql-converter/                         # SQL格式转换工具
│   ├── README.md                          # 使用说明
│   └── convert_for_mysql55.php            # PHP转换脚本
└── api-tests/                             # Postman接口测试
    ├── README.md                          # 使用说明
    └── RSky_CMS_API_Tests.postman_collection.json  # Postman集合文件
└── test-data/                             # 测试数据
    └── custom-api-test-data.json          # 万能API接口插件测试数据
```

## 🆕 添加工具

如需添加新工具，请按以下规范：

1. 在 `tool/` 下创建新目录，如 `tool/新工具名/`
2. 工具文件放在该目录内
3. 如需要，在根目录创建快捷入口脚本（`工具名.bat` / `工具名.py` / `工具名.ps1`）
4. 在本 README.md 中添加说明

---

**最后更新**：2026-06-01
