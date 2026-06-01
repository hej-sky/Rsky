# 万能API接口插件开发计划

## 需求概述

开发一个"万能API接口插件"，允许管理员在后台自定义SQL查询语句，通过配置的API路径对外返回数据库数据。与现有的内容管理模块的API输出功能（基于模型+规则配置）不同，本插件直接支持自定义SQL语句，灵活性更高，可查询任意数据库表和复杂关联数据。

## 现有系统分析

* **技术栈**：ThinkPHP 8 + Vue3 + Element Plus

* **现有类似功能**：内容管理模块的 `ApiOutputController`，基于模型+规则配置输出数据，但仅支持 `content` 和 `category` 两张表，不支持自定义SQL

* **模块结构**：每个模块位于 `backend/modules/{code}/`，包含 `module.json`、`backend/controller/`、`backend/model/`、`backend/sql/`

* **路由机制**：前台路由在 `route/app.php` 中手动注册，后台路由通过 `AutoRouteService` 自动扫描注册

* **安全机制**：`checkModule()` 函数检查模块是否安装启用，后台接口使用 `Auth` + `PermissionCheck` 中间件

## 核心设计

### 安全策略（关键）

自定义SQL执行存在极高的SQL注入风险，必须采取多层安全防护：

1. **SQL白名单机制**：只允许 SELECT 语句，禁止 INSERT/UPDATE/DELETE/DROP/ALTER/CREATE/TRUNCATE 等写操作
2. **关键字黑名单**：禁止 `INTO OUTFILE`、`INTO DUMPFILE`、`LOAD_FILE`、`INFORMATION_SCHEMA`、`SLEEP`、`BENCHMARK` 等危险关键字
3. **只读数据库连接**：使用独立的只读数据库连接执行自定义SQL，从根源上杜绝写操作
4. **结果行数限制**：强制限制返回最大行数（默认1000行），防止内存溢出
5. **敏感表过滤**：禁止查询 `admin`、`config`、`role`、`permission` 等敏感表
6. **参数绑定**：动态参数使用 PDO 参数绑定，防止SQL注入
7. **后台权限控制**：只有管理员可以创建和管理API接口规则

### 数据库设计

新建 `api_custom_rules` 表：

| 字段             | 类型              | 说明                        |
| -------------- | --------------- | ------------------------- |
| id             | int(11) PK      | 主键                        |
| name           | varchar(100)    | 接口名称                      |
| rule\_key      | varchar(100) UK | 接口标识（用于URL路径）             |
| sql\_template  | text            | SQL模板，支持 `{{param}}` 动态参数 |
| cache\_enabled | tinyint(1)      | 是否启用缓存                    |
| cache\_ttl     | int(11)         | 缓存时间（秒）                   |
| max\_rows      | int(11)         | 最大返回行数                    |
| status         | tinyint(1)      | 状态 1启用 0禁用                |
| sort           | int(11)         | 排序                        |
| description    | varchar(500)    | 接口描述                      |
| create\_time   | datetime        | 创建时间                      |
| update\_time   | datetime        | 更新时间                      |

### API设计

**前台公开接口**：

* `GET /api/v1/custom-api/:rule_key` — 根据规则标识执行SQL并返回数据，支持动态参数

**后台管理接口**（自动路由注册）：

* `GET  /api/admin/v1/custom-api-rule/list` — 规则列表

* `GET  /api/admin/v1/custom-api-rule/detail/:id` — 规则详情

* `POST /api/admin/v1/custom-api-rule/add` — 新增规则

* `POST /api/admin/v1/custom-api-rule/edit/:id` — 编辑规则

* `POST /api/admin/v1/custom-api-rule/delete/:id` — 删除规则

* `POST /api/admin/v1/custom-api-rule/toggleStatus/:id` — 切换状态

* `POST /api/admin/v1/custom-api-rule/copy/:id` — 复制规则

* `GET  /api/admin/v1/custom-api-rule/testSql` — 测试SQL语句（仅返回前10条，用于验证SQL正确性）

* `GET  /api/admin/v1/custom-api-rule/getTableList` — 获取数据库表列表（辅助编写SQL）

* `GET  /api/admin/v1/custom-api-rule/getTableFields` — 获取指定表字段列表（辅助编写SQL）

### SQL模板与参数机制

SQL模板支持 `{{param}}` 占位符，运行时从请求参数获取值并使用 PDO 参数绑定：

```
-- 示例1：简单查询
SELECT id, title, inputtime FROM content WHERE status = 1 ORDER BY id DESC

-- 示例2：带动态参数
SELECT id, title, thumb FROM content WHERE catid = {{catid}} AND status = {{status|1}} ORDER BY id DESC

-- 示例3：模糊搜索
SELECT id, title FROM content WHERE title LIKE {{keyword}} AND status = 1

-- 示例4：多表关联
SELECT c.id, c.title, cat.name as category_name FROM content c LEFT JOIN category cat ON c.catid = cat.id WHERE c.status = 1
```

参数语法：

* `{{param}}` — 必填参数，未提供时返回错误

* `{{param|default_value}}` — 可选参数，未提供时使用默认值

## 实施步骤

### 第1步：创建模块目录结构

创建 `backend/modules/custom-api/` 目录，包含：

* `module.json` — 模块配置

* `backend/controller/CustomApiRuleController.php` — 后台管理控制器

* `backend/controller/CustomApiController.php` — 前台API输出控制器

* `backend/model/CustomApiRule.php` — 规则模型

* `backend/sql/install.sql` — 安装SQL

* `backend/sql/uninstall.sql` — 卸载SQL

* `README.md` — 模块说明

### 第2步：编写安装SQL

创建 `api_custom_rules` 表的DDL语句。

### 第3步：编写模型

创建 `CustomApiRule` 模型，包含：

* 规则缓存管理（getRuleByKey / clearRuleCache）

* SQL安全校验（validateSql — 检查是否为SELECT、是否包含危险关键字等）

* SQL参数解析（parseSqlParams — 提取 `{{param}}` 占位符）

* SQL参数绑定执行（executeSql — 使用 PDO 参数绑定安全执行SQL）

### 第4步：编写前台API控制器

创建 `CustomApiController`，包含：

* `output($ruleKey)` — 根据规则标识执行SQL并返回数据

* SQL安全校验 → 参数解析与绑定 → 执行查询 → 结果格式化 → 缓存处理

* 强制结果行数限制

### 第5步：编写后台管理控制器

创建 `CustomApiRuleController`，包含：

* `list()` — 规则列表（分页、搜索、状态筛选）

* `detail($id)` — 规则详情

* `add()` — 新增规则（含SQL安全校验）

* `edit($id)` — 编辑规则

* `delete($id)` — 删除规则

* `toggleStatus($id)` — 切换状态

* `copy($id)` — 复制规则

* `testSql()` — 测试SQL（仅返回前10条）

* `getTableList()` — 获取数据库表列表

* `getTableFields()` — 获取指定表字段列表

### 第6步：注册路由

在 `backend/route/app.php` 中添加：

* 前台路由：`GET api/v1/custom-api/:rule_key`

* 后台路由：通过 AutoRouteService 自动注册（CustomApiRuleController）

### 第7步：创建前端管理页面

在 `admin/src/views/modules/custom-api/` 目录下创建：

* `CustomApiRuleList.vue` — 规则列表页

* `CustomApiRuleForm.vue` — 新增/编辑规则弹窗（含SQL编辑器、测试功能、表字段参考）

### 第8步：更新模块菜单配置

在 `module.json` 中配置菜单项，使后台管理界面可以访问。

## 文件清单

### 后端新增文件

1. `backend/modules/custom-api/module.json`
2. `backend/modules/custom-api/backend/controller/CustomApiRuleController.php`
3. `backend/modules/custom-api/backend/controller/CustomApiController.php`
4. `backend/modules/custom-api/backend/model/CustomApiRule.php`
5. `backend/modules/custom-api/backend/sql/install.sql`
6. `backend/modules/custom-api/backend/sql/uninstall.sql`

### 后端修改文件

1. `backend/route/app.php` — 添加前台自定义API路由

### 前端新增文件

1. `admin/src/views/modules/custom-api/CustomApiRuleList.vue`
2. `admin/src/views/modules/custom-api/CustomApiRuleForm.vue`

## 安全防护详细设计

### SQL安全校验流程

```
1. 去除注释（-- 和 /* */）
2. 转为大写后检查是否以 SELECT 开头
3. 检查是否包含危险关键字：
   - 写操作：INSERT, UPDATE, DELETE, DROP, ALTER, CREATE, TRUNCATE, RENAME, REPLACE
   - 文件操作：INTO OUTFILE, INTO DUMPFILE, LOAD_FILE
   - 系统访问：INFORMATION_SCHEMA, mysql., performance_schema, sys.
   - 注入攻击：SLEEP, BENCHMARK, WAITFOR, DBMS_LOCK
   - 子查询限制：可配置是否允许子查询
4. 检查是否包含敏感表名（admin, config, role, permission 等）
5. 通过校验后，使用参数绑定执行
```

### 参数绑定执行流程

```
1. 从SQL模板中提取所有 {{param}} 和 {{param|default}} 占位符
2. 从请求参数中获取对应值（未提供且有默认值则使用默认值，无默认值则报错）
3. 将SQL模板中的占位符替换为 ? 占位符
4. 使用 Db::query() 的参数绑定功能执行SQL
5. 限制结果行数
6. 返回数据
```

