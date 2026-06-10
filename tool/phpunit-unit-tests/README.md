# PHPUnit 单元测试

本目录包含后端核心服务的 **纯逻辑单元测试**，不依赖数据库连接，可在任何环境运行。

## 与 `phpunit-tests/` 的区别

| 目录 | 说明 |
|------|------|
| `phpunit-unit-tests/`（本目录） | 纯单元测试，测试核心服务的纯函数逻辑，**不依赖数据库** |
| `phpunit-tests/` | 集成测试，测试插件控制器、路由配置等，需要完整的 ThinkPHP 环境 |

## 测试文件列表

| 文件 | 说明 |
|------|------|
| `AuthServiceTest.php` | 认证服务测试：JWT Token 生成/验证/黑名单机制、管理员状态验证 |
| `BackupServiceTest.php` | 备份服务测试：目录操作（空目录判定、递归删除）、注入标记清除逻辑 |
| `CodegenServiceTest.php` | 代码生成服务测试：命名转换（toPascalCase）、preview/uninstall/generate 返回结构 |
| `ModuleConfigTraitTest.php` | 模块配置 Trait 测试：配置读写、字段更新、sort 类型转换、配置合并、Unicode 处理 |
| `PhpVersionTest.php` | PHP 8.2+ 兼容性测试：版本门槛检查、AllowDynamicProperties 特性、联合类型声明 |
| `ResponseTraitTest.php` | 响应 Trait 测试：成功/错误响应格式、各种数据类型兼容性、响应结构一致性 |
| `UserControllerTest.php` | 用户控制器测试：注册验证、登录防暴力破解、修改密码流程、Token 生成、密码哈希安全、重置密码随机性 |

## 运行测试

```bash
cd backend
vendor/bin/phpunit ../tool/phpunit-unit-tests/
```

### 单独运行某个测试

```bash
# 运行认证服务测试
cd backend
vendor/bin/phpunit ../tool/phpunit-unit-tests/AuthServiceTest.php

# 运行 PHP 版本兼容性测试
cd backend
vendor/bin/phpunit ../tool/phpunit-unit-tests/PhpVersionTest.php
```

## 注意事项

- 所有测试均为纯逻辑测试，**不依赖数据库连接**
- 测试使用临时目录（`sys_get_temp_dir()`）进行文件操作，自动清理
- 部分需要 DB 的测试（如 CodegenServiceTest 的 generate/preview）已标记为 `markTestSkipped`
