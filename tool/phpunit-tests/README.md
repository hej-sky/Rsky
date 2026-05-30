# PHPUnit 单元测试

本目录包含后端项目的 PHPUnit 单元测试文件。

## 测试文件

| 文件 | 说明 |
|------|------|
| [PluginControllerTest.php](./PluginControllerTest.php) | 测试插件控制器和模型是否存在（Content、Page 模块） |
| [RouteTest.php](./RouteTest.php) | 测试路由配置是否正确（content、page 路由及 checkModule 函数） |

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
```

## 注意事项

- 测试文件路径使用相对路径引用 `backend/` 目录，需在 `backend/` 目录下运行 PHPUnit
- 测试会检查路由文件和模块类是否存在，确保后端代码结构完整
