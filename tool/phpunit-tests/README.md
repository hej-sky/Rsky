# PHPUnit 单元测试

本目录包含后端项目的 PHPUnit 单元测试文件。

## 测试文件

| 文件 | 说明 |
|------|------|
| [PluginControllerTest.php](./PluginControllerTest.php) | 测试插件控制器和模型是否存在（Content、Page 模块） |
| [RouteTest.php](./RouteTest.php) | 测试路由配置是否正确（content、page 路由及 checkModule 函数） |
| [CustomApiRuleTest.php](./CustomApiRuleTest.php) | 万能API接口插件单元测试（SQL注入拦截、参数验证、敏感表过滤） |

## 运行测试

### 环境要求

- PHP 8.0+
- PHPUnit（通过 Composer 安装）

### 安装 PHPUnit

```bash
cd backend
composer require --dev phpunit/phpunit
```

### 运行命令

```bash
cd backend
vendor/bin/phpunit ../tool/phpunit-tests/
```

### 单独运行某个测试

```bash
# 运行路由测试
cd backend
vendor/bin/phpunit ../tool/phpunit-tests/RouteTest.php

# 运行插件控制器测试
cd backend
vendor/bin/phpunit ../tool/phpunit-tests/PluginControllerTest.php

# 运行万能API接口插件测试
cd backend
vendor/bin/phpunit ../tool/phpunit-tests/CustomApiRuleTest.php
```

## CustomApiRuleTest 测试说明

### 测试覆盖范围

该测试文件针对 `customapi` 模块的 `CustomApiRule` 模型，共 63 个测试用例，覆盖以下维度：

| 测试分类 | 用例数 | 说明 |
|---------|--------|------|
| 合法SQL校验 | 5 | 简单SELECT、JOIN、子查询、ORDER BY、GROUP BY |
| 非SELECT语句拦截 | 10 | INSERT/UPDATE/DELETE/DROP/ALTER/CREATE/TRUNCATE/GRANT/SHUTDOWN/REPLACE INTO |
| SELECT中危险关键字 | 8 | SLEEP/BENCHMARK/INTO OUTFILE/INTO DUMPFILE/LOAD_FILE/INFORMATION_SCHEMA/PERFORMANCE_SCHEMA/EXEC |
| 多语句攻击 | 3 | 堆叠查询、注释绕过多语句 |
| 敏感表过滤 | 7 | admin/config/role/permission表 + JOIN方式访问 + 合法表通过 |
| 参数解析 | 5 | 无参数/必填参数/可选参数/多参数/重复参数 |
| 参数绑定构建 | 7 | 默认值/传入值/缺少必填/多参数/未声明参数过滤/空值/无参数 |
| 综合攻击模拟 | 7 | UNION注入/时间盲注/报错注入/数据库枚举/文件读写/RENAME |
| 边界条件 | 6 | 空白SQL/纯注释/大小写/特殊字符默认值/下划线参数名 |
| SQL注释移除 | 2 | 行注释/块注释 |

### 安全测试重点

以下攻击场景均被拦截，确保前台API接口安全：

- **SQL注入**：多语句攻击、UNION注入、时间盲注、报错注入
- **文件操作**：LOAD_FILE读文件、INTO OUTFILE/DUMPFILE写文件
- **权限提升**：GRANT/REVOKE、SHUTDOWN、RENAME TABLE
- **信息泄露**：INFORMATION_SCHEMA/PERFORMANCE_SCHEMA枚举
- **敏感表保护**：admin/config/role/permission表禁止查询
- **参数安全**：未声明参数自动过滤、PDO参数绑定防注入

### 配套测试数据

测试数据文件位于 `tool/test-data/custom-api-test-data.json`，包含5条接口规则、调用示例和安全测试场景。

## 注意事项

- 测试文件路径使用相对路径引用 `backend/` 目录，需在 `backend/` 目录下运行 PHPUnit
- 测试会检查路由文件和模块类是否存在，确保后端代码结构完整
- CustomApiRuleTest 不依赖数据库连接，纯逻辑测试，可在任何环境运行
