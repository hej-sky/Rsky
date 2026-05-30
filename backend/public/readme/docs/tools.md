# RskyCMS 工具集使用指南

## 1. CMS名称批量替换工具

### 功能说明
批量替换项目中的CMS名称，支持自定义中文名称、英文名称和驼峰命名，适用于项目初始化或品牌定制场景。

### 运行方式

**方式一：Windows批处理文件（推荐）**
```bash
cd tool/rename_cms
rename_cms.bat
```

**方式二：Python命令行**
```bash
cd tool/rename_cms
python rename_cms.py
```

### 三个核心名称输入
运行工具后，按提示输入：

1. **中文名称**：如 "瑞思云CMS"
2. **英文名称**：如 "RskyCMS"（用于目录名、文件名等）
3. **驼峰命名**：如 "RskyCms"（用于代码中的类名、变量名等）

### 替换模式
工具提供三种替换模式：

- **完全替换**：替换所有出现的目标名称
- **保留版权**：替换功能名称，但保留原始版权信息
- **试运行**：仅显示将要替换的内容，不实际执行替换（推荐首次使用）

### 使用示例
```
请输入CMS中文名称: 瑞思云CMS
请输入CMS英文名称: RskyCMS
请输入CMS驼峰命名: RskyCms
请选择替换模式 [1-完全替换/2-保留版权/3-试运行]: 3

[试运行模式] 将替换以下内容：
- old-cms -> RskyCMS (32处)
- OldCms -> RskyCms (45处)
- 旧系统 -> 瑞思云CMS (28处)

确认执行？[y/n]: y
替换完成！共修改 105 个文件。
```

---

## 2. 开发环境启动工具

### 功能说明
一键启动后端（Backend）、前台（Frontend）、后台（Admin）三个服务，简化开发环境配置流程。

### 运行方式
```bash
cd tool
dev-start.bat
```

### 启动流程说明

1. **检测环境**：检查 PHP、Node.js、Composer 是否已安装
2. **启动后端**：在 `backend` 目录执行 `php think run`，默认端口 8000
3. **启动前台**：在 `frontend` 目录执行 `npm run dev`，默认端口 5173
4. **启动后台**：在 `admin` 目录执行 `npm run dev`，默认端口 5174

### 输出示例
```
========================================
  RskyCMS 开发环境启动工具
========================================

[1/3] 正在启动后端服务...
后端服务已启动: http://localhost:8000

[2/3] 正在启动前台服务...
前台服务已启动: http://localhost:5173

[3/3] 正在启动后台服务...
后台服务已启动: http://localhost:5174

========================================
  所有服务已启动！
  后端API: http://localhost:8000
  前台:    http://localhost:5173
  后台:    http://localhost:5174
  按 Ctrl+C 停止所有服务
========================================
```

### 注意事项
- 确保三个子项目的依赖已安装完成
- 端口冲突时会自动尝试下一个可用端口
- 关闭命令行窗口即停止所有服务

---

## 3. 前端打包部署工具

### 功能说明
一键构建并部署前端项目（包括前台和后台），自动生成部署包并输出到指定目录。

### 运行方式
```bash
cd tool
deploy.bat
```

### 部署流程说明

1. **选择部署目标**：选择部署前台、后台或全部
2. **安装依赖**：自动执行 `npm install`
3. **代码检查**：执行 `npm run lint` 检查代码质量
4. **生产构建**：执行 `npm run build` 生成优化后的静态文件
5. **打包压缩**：将构建产物压缩为 `.zip` 文件
6. **输出部署包**：保存到 `tool/deploy-output/` 目录

### 使用示例
```
========================================
  RskyCMS 前端打包部署工具
========================================

请选择部署目标:
1. 仅前台 (Frontend)
2. 仅后台 (Admin)
3. 前台 + 后台
请输入选项 [1-3]: 3

[1/2] 正在构建前台项目...
✓ 前台构建成功: frontend/dist/

[2/2] 正在构建后台项目...
✓ 后台构建成功: admin/dist/

正在打包部署文件...
✓ 部署包已生成: tool/deploy-output/rsky-cms-deploy-20240101.zip

========================================
  部署完成！
  请将 zip 文件上传至服务器并解压
  Nginx/Apache 指向解压后的目录即可
========================================
```

### 自定义配置
编辑 `tool/deploy.bat` 可修改：
- 构建输出目录
- 打包文件名格式
- 是否启用代码压缩
- 是否生成 source map

---

## 4. Mock微信授权测试

### 功能说明
在本地开发环境中模拟微信授权登录流程，无需真实的微信账号和服务器配置即可测试授权功能。

### 使用场景
- 本地开发调试微信登录功能
- 无微信开放平台账号时的功能测试
- CI/CD 自动化测试

### 使用步骤

**第一步：启用 Mock 模式**
在 `.env` 文件中添加或修改：
```ini
WECHAT_MOCK_MODE = true
```

**第二步：配置 Mock 用户**
编辑 `config/mock.php`：
```php
return [
    'wechat' => [
        'user_id' => 'mock_user_001',
        'nickname' => '测试用户',
        'openid' => 'mock_openid_12345',
        'avatar' => '/static/mock/avatar.png',
    ]
];
```

**第三步：访问授权接口**
正常访问微信授权链接，系统会自动返回 Mock 用户信息：
```
http://localhost:8000/api/auth/wechat/login
```

**第四步：查看日志**
Mock 登录信息会记录在 `runtime/log/` 目录，便于调试。

### 注意事项
- 生产环境必须关闭 Mock 模式：`WECHAT_MOCK_MODE = false`
- Mock 模式仅用于开发测试，不可用于生产

---

## 5. PHPUnit单元测试

### 功能说明
使用 PHPUnit 进行后端自动化测试，覆盖控制器、模型、服务等核心功能。

### 运行方式

**运行全部测试**
```bash
cd backend
composer test
```

**运行单个测试文件**
```bash
vendor/bin/phpunit tests/ExampleTest.php
```

**运行指定测试方法**
```bash
vendor/bin/phpunit --filter testLogin tests/AuthTest.php
```

**生成测试覆盖率报告**
```bash
vendor/bin/phpunit --coverage-html coverage-report
```

### 测试文件结构
```
backend/tests/
├── Unit/           # 单元测试
│   ├── ModelTest.php
│   └── ServiceTest.php
├── Feature/        # 功能测试
│   ├── AuthTest.php
│   └── ArticleTest.php
└── TestCase.php    # 基础测试类
```

### 编写测试示例
```php
<?php
namespace tests\Unit;

use PHPUnit\Framework\TestCase;
use app\service\UserService;

class UserServiceTest extends TestCase
{
    public function testCreateUser()
    {
        $service = new UserService();
        $user = $service->create([
            'username' => 'testuser',
            'email' => 'test@example.com'
        ]);
        
        $this->assertNotNull($user->id);
        $this->assertEquals('testuser', $user->username);
    }
}
```

### 常用命令
```bash
# 运行测试
composer test

# 带覆盖率运行
composer test-coverage

# 只运行失败的测试
vendor/bin/phpunit --order-by=defects --stop-on-failure
```

---

## 6. SQL格式转换工具

### 功能说明
将 MySQL 5.7+ 导出的 SQL 文件转换为兼容 MySQL 5.5.62 的格式，解决低版本数据库导入高版本导出文件的语法问题。

### 运行方式
```bash
cd tool/sql-convert
```

**Windows 批处理**
```bash
sql-convert.bat input.sql
```

**Python 命令行**
```bash
python sql_convert.py input.sql
```

### 支持的转换项

| 转换项 | MySQL 5.7 | MySQL 5.5 |
|--------|-----------|-----------|
| 字符集 | utf8mb4 | utf8 |
| 排序规则 | utf8mb4_unicode_ci | utf8_general_ci |
| JSON类型 | 支持 | 不支持（转为TEXT） |
| 生成的列 | 支持 | 不支持 |
| 默认值表达式 | 支持 | 不支持（需手动处理） |

### 使用示例
```bash
# 转换SQL文件
sql-convert.bat database.sql

# 输出结果
[转换中] database.sql -> database_compatible.sql
[完成] 共转换 15 处语法，已保存至 database_compatible.sql
```

### 注意事项
- 转换前请先备份原始 SQL 文件
- JSON 类型字段转为 TEXT 后需在应用层处理
- 转换后建议在目标数据库测试导入

---

## 7. Postman接口测试

### 功能说明
提供预配置的 Postman 接口测试集合，包含用户管理、内容管理、系统设置等模块的 API 测试用例。

### 导入方式

**第一步：获取测试集合**
测试集合文件位于 `tool/postman/` 目录：
- `RskyCMS_API_Collection.json` - 接口测试集合
- `RskyCMS_Environment.json` - 环境变量配置

**第二步：导入Postman**
1. 打开 Postman，点击 `Import`
2. 选择上述 JSON 文件
3. 确认导入成功

### 环境变量配置
导入环境变量后，需根据实际情况修改：

| 变量名 | 说明 | 默认值 |
|--------|------|--------|
| `base_url` | API基础地址 | `http://localhost:8000` |
| `token` | 认证Token | （登录后自动设置） |
| `admin_username` | 管理员账号 | `admin` |
| `admin_password` | 管理员密码 | `admin123` |

### 使用步骤

**第一步：登录获取Token**
1. 打开 `Auth/用户登录` 请求
2. 修改 Body 中的用户名和密码
3. 点击 `Send` 发送请求
4. Token 会自动保存到环境变量

**第二步：测试接口**
按模块顺序测试接口：
```
├── Auth/          # 认证相关（先测试）
│   ├── 用户登录
│   ├── 刷新Token
│   └── 退出登录
├── User/          # 用户管理
│   ├── 获取用户列表
│   ├── 创建用户
│   ├── 更新用户
│   └── 删除用户
├── Article/       # 文章管理
│   ├── 获取文章列表
│   ├── 创建文章
│   └── 更新文章
└── System/        # 系统设置
    ├── 获取配置
    └── 更新配置
```

**第三步：运行集合测试**
1. 点击集合名称右侧的 `...` 菜单
2. 选择 `Run collection`
3. 配置迭代次数和延迟
4. 点击 `Run` 执行批量测试

### 注意事项
- 确保后端服务已启动
- 测试前请先登录获取 Token
- 部分接口有依赖关系，请按顺序执行
- 测试数据不会污染生产数据库（使用测试库）
