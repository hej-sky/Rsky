# RskyCMS 权限细化与操作日志实施规划

> **文档状态**：已实施（历史方案归档）。迁移脚本内容已合并进 `backend/sql/cms_rsky_cn.sql`；文中的历史路径已按当前代码修正，若与当前实现不一致，以代码与 `rskycms-skill.md` 为准。
> 最后校对：2026-12-19。


## 项目概述

为 RskyCMS 实现两个核心功能：

1. **权限管理细化**：为所有后台管理和插件模块的添加、修改、删除操作增加独立的权限控制（按钮级权限）
2. **操作日志功能**：记录后台人员的所有操作日志

***

## 当前状态分析

### 已完成工作

#### 1. 数据库迁移脚本 ✅

* 文件：`backend/sql/cms_rsky_cn.sql`（原 `cms_rsky_cn.sql` 已合并）

* 状态：已创建完整的权限数据初始化脚本

* 内容：

  * 修改 `permission` 表结构，添加 `action`、`route_pattern`、`module_code` 字段

  * 插入 240+ 条权限记录，覆盖所有模块的菜单权限和操作权限

  * 权限编码规范：`模块名:操作类型`（如 `admin:add`、`admin:edit`、`admin:delete`）

#### 2. 后端权限服务 ✅

* 文件：`backend/app/service/PermissionService.php`

* 状态：已完成操作级权限检查逻辑

* 新增方法：

  * `getOperationPermissions(array $permissionIds): array` - 获取角色拥有的操作权限编码

  * `hasOperationPermission(array $permissionIds, string $permissionCode): bool` - 检查是否拥有指定操作权限

  * `getRequiredOperationPermission(string $routePath, string $method): ?string` - 根据路由推断需要的操作权限

  * `getPermissionTree(): array` - 获取权限树（菜单+操作权限）

  * `clearPermissionCache(): void` - 清除权限缓存

#### 3. 权限检查中间件 ✅

* 文件：`backend/app/middleware/PermissionCheck.php`

* 状态：已完成菜单级和操作级双重权限检查

* 逻辑：

  * GET 请求：只检查菜单权限

  * POST/PUT/DELETE 请求：检查菜单权限 + 操作权限

  * 超级管理员（ID=1）和全权限角色（permission\_ids='\*'）跳过检查

#### 4. 角色控制器 ✅

* 文件：`backend/app/controller/admin/RoleController.php`

* 状态：已添加权限树接口

* 新增方法：

  * `getPermissionTree()` - 获取权限树（包含菜单和操作权限）

* 修改方法：

  * `validatePermissionIds()` - 同时验证 menu 表和 permission 表中的 ID

#### 5. 路由配置 ✅

* 文件：`backend/route/app.php`

* 状态：已添加权限树路由

* 新增路由：`Route::get('role/permissionTree', '\\app\\controller\\admin\\RoleController/getPermissionTree')`

#### 6. 前端角色管理页面 ✅

* 文件：`admin/src/views/RoleList.vue`

* 状态：已更新权限树加载逻辑

* 修改内容：

  * `loadPermissionTree()` 方法调用新的 `/role/permissionTree` 接口

  * 权限树组件已支持树形结构展示

***

### 待完成工作

#### 阶段一：权限细化 - 前端改造（进行中）

**任务 1.1：完善权限树展示**

* 文件：`admin/src/views/RoleList.vue`

* 问题：当前权限树已能加载，但需要优化展示效果

* 改造内容：

  1. 为操作权限节点添加图标区分（如使用 `Button` 图标）
  2. 添加权限类型标签（菜单/操作）
  3. 优化权限节点的缩进和层级展示

**任务 1.2：添加按钮级权限控制指令**

* 目标：在各管理页面中，根据用户权限动态显示/隐藏操作按钮

* 实现方式：

  1. 创建全局权限指令 `v-permission`
  2. 创建权限判断工具函数 `hasPermission(code)`
  3. 在以下页面应用权限控制：

     * `admin/src/views/AdminList.vue` - 管理员管理（添加、编辑、删除、重置密码等按钮）

     * `admin/src/views/RoleList.vue` - 角色管理（添加、编辑、删除、权限设置等按钮）

     * `admin/src/views/MenuList.vue` - 菜单管理（添加、编辑、删除按钮）

     * `admin/src/views/ConfigList.vue` - 系统配置（保存配置按钮）

     * `admin/src/views/UserList.vue` - 用户管理（添加、编辑、删除、重置密码等按钮）

     * `admin/src/views/modules/user/UserGroupList.vue` - 会员组管理（添加、编辑、删除按钮）

     * `admin/src/views/modules/content/CategoryList.vue` - 分类管理（添加、编辑、删除按钮）

     * `admin/src/views/NavList.vue` - 导航管理（添加、编辑、删除按钮）

     * 各插件模块的管理页面（内容、广告、友情链接、留言等）

**任务 1.3：权限数据同步**

* 问题：用户登录后需要获取其拥有的操作权限列表

* 改造内容：

  1. 修改登录接口返回数据，包含操作权限编码列表
  2. 前端存储操作权限到 Vuex/Pinia
  3. 提供全局权限判断方法

***

#### 阶段二：操作日志 - 数据库创建

**任务 2.1：创建操作日志表**

* 文件：`backend/sql/cms_rsky_cn.sql`（含 `admin_operation_log` 建表；历史迁移脚本已合并）

* 表结构：

```sql
CREATE TABLE `admin_operation_log` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id` int(11) NOT NULL COMMENT '操作人ID',
  `admin_name` varchar(50) NOT NULL COMMENT '操作人姓名',
  `operation_type` varchar(20) NOT NULL COMMENT '操作类型：login/logout/add/edit/delete/config/other',
  `module` varchar(50) NOT NULL COMMENT '操作模块',
  `action` varchar(50) NOT NULL COMMENT '操作动作',
  `request_url` varchar(255) NOT NULL COMMENT '请求URL',
  `request_method` varchar(10) NOT NULL COMMENT '请求方法',
  `request_data` text DEFAULT NULL COMMENT '请求数据（JSON）',
  `ip` varchar(50) NOT NULL COMMENT 'IP地址',
  `user_agent` varchar(255) DEFAULT '' COMMENT '用户代理',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '操作结果 1成功 0失败',
  `error_message` varchar(255) DEFAULT NULL COMMENT '错误信息',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '操作时间',
  PRIMARY KEY (`id`),
  INDEX `idx_admin_id` (`admin_id`),
  INDEX `idx_operation_type` (`operation_type`),
  INDEX `idx_module` (`module`),
  INDEX `idx_create_time` (`create_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='后台操作日志表';
```

**任务 2.2：插入操作日志菜单权限**

* 已在 `cms_rsky_cn.sql` 中包含

* 菜单权限 ID=240：`operation-log:list`

* 操作权限 ID=241：`operation-log:clean`

***

#### 阶段二：操作日志 - 后端实现

**任务 2.3：创建日志模型**

* 文件：`backend/app/model/AdminOperationLog.php`

* 内容：

```php
<?php
namespace app\model;

use think\Model;

class AdminOperationLog extends Model
{
    protected $name = 'admin_operation_log';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = false; // 日志不需要更新时间
    
    // 操作类型常量
    const TYPE_LOGIN = 'login';
    const TYPE_LOGOUT = 'logout';
    const TYPE_ADD = 'add';
    const TYPE_EDIT = 'edit';
    const TYPE_DELETE = 'delete';
    const TYPE_CONFIG = 'config';
    const TYPE_OTHER = 'other';
}
```

**任务 2.4：创建日志服务**

* 文件：`backend/app/service/OperationLogService.php`

* 方法：

  * `log(array $data): void` - 记录日志

  * `getList(array $params): array` - 获取日志列表

  * `getDetail(int $id): array` - 获取日志详情

  * `clean(int $days = 30): int` - 清理旧日志

  * `parseOperationType(string $url, string $method): string` - 解析操作类型

  * `parseModule(string $url): string` - 解析模块名

**任务 2.5：创建日志中间件**

* 文件：`backend/app/middleware/OperationLog.php`

* 逻辑：

  1. 在请求完成后记录日志（使用 `think\Response` 的 `send` 方法）
  2. 自动识别操作类型（根据 URL 和方法）
  3. 排除公开接口（登录、验证码等）
  4. 异步写入数据库（使用 ThinkPHP 的延迟队列或直接在响应后写入）

**任务 2.6：创建日志控制器**

* 文件：`backend/app/controller/admin/OperationLogController.php`

* 方法：

  * `list()` - 日志列表（支持分页、筛选）

  * `detail($id)` - 日志详情

  * `clean()` - 清理旧日志（需要 `operation-log:clean` 权限）

**任务 2.7：注册路由和中间件**

* 文件：`backend/route/app.php`

* 添加路由：

```php
// 操作日志
Route::get('operation-log/list', '\\app\\controller\\admin\\OperationLogController/list');
Route::get('operation-log/detail/:id', '\\app\\controller\\admin\\OperationLogController/detail');
Route::post('operation-log/clean', '\\app\\controller\\admin\\OperationLogController/clean');
```

* 注册中间件到全局中间件组（在 `PermissionCheck` 之后）

***

#### 阶段二：操作日志 - 前端实现

**任务 2.8：创建日志列表页面**

* 文件：`admin/src/views/OperationLogList.vue`

* 功能：

  1. 表格展示日志列表（操作人、操作类型、模块、动作、IP、时间）
  2. 筛选条件：操作人、操作类型、时间范围
  3. 查看详情弹窗（显示完整请求数据）
  4. 清理旧日志按钮（需要 `operation-log:clean` 权限）
  5. 分页功能

**任务 2.9：添加菜单和路由**

* 文件：`admin/src/router/index.ts`（或相应路由配置）

* 添加路由：

```typescript
{
  path: '/operation-log/list',
  name: 'OperationLogList',
  component: () => import('@/views/OperationLogList.vue'),
  meta: { title: '操作日志', permission: 'operation-log:list' }
}
```

* 在菜单配置中添加"操作日志"菜单项（已在 SQL 脚本中包含）

***

#### 验证测试

**任务 3.1：权限细化验证**

1. 创建测试角色，只分配菜单权限不分配操作权限
2. 验证能看到列表但无法添加/编辑/删除（按钮隐藏或点击提示无权限）
3. 分配操作权限后验证功能正常

**任务 3.2：操作日志验证**

1. 执行各种后台操作（登录、添加、编辑、删除等）
2. 查看日志列表验证记录完整
3. 验证日志信息准确（操作人、操作类型、模块、动作、IP、时间）
4. 验证日志清理功能正常

***

## 实施步骤

### 第一步：完成权限细化前端改造（1-2天）

1. 完善权限树展示（任务 1.1）
2. 创建权限指令和工具函数（任务 1.2 部分）
3. 在各管理页面应用权限控制（任务 1.2 部分）
4. 同步权限数据到前端（任务 1.3）

### 第二步：创建操作日志数据库表（0.5天）

1. 创建 `admin_operation_log` 表（任务 2.1）
2. 执行数据库迁移脚本

### 第三步：实现操作日志后端功能（1-2天）

1. 创建日志模型（任务 2.3）
2. 创建日志服务（任务 2.4）
3. 创建日志中间件（任务 2.5）
4. 创建日志控制器（任务 2.6）
5. 注册路由和中间件（任务 2.7）

### 第四步：实现操作日志前端功能（1天）

1. 创建日志列表页面（任务 2.8）
2. 添加菜单和路由（任务 2.9）

### 第五步：验证测试（0.5-1天）

1. 权限细化验证（任务 3.1）
2. 操作日志验证（任务 3.2）

***

## 文件清单

### 已修改文件

1. `backend/app/service/PermissionService.php` - 权限服务
2. `backend/app/middleware/PermissionCheck.php` - 权限检查中间件
3. `backend/app/controller/admin/RoleController.php` - 角色控制器
4. `backend/route/app.php` - 路由配置
5. `admin/src/views/RoleList.vue` - 角色管理页面

### 已创建文件

1. `backend/sql/cms_rsky_cn.sql`（原 `cms_rsky_cn.sql` 已合并） - 权限迁移脚本

### 待修改文件

1. `admin/src/views/AdminList.vue` - 管理员管理页面（添加权限控制）
2. `admin/src/views/MenuList.vue` - 菜单管理页面（添加权限控制）
3. `admin/src/views/ConfigList.vue` - 系统配置页面（添加权限控制）
4. `admin/src/views/UserList.vue` - 用户管理页面（添加权限控制）
5. `admin/src/views/modules/user/UserGroupList.vue` - 会员组管理页面（添加权限控制）
6. `admin/src/views/modules/content/CategoryList.vue` - 分类管理页面（添加权限控制）
7. `admin/src/views/NavList.vue` - 导航管理页面（添加权限控制）
8. 各插件模块的管理页面

### 待创建文件

1. `backend/sql/cms_rsky_cn.sql`（原 `migration_operation_log_20260612.sql` 已合并） - 操作日志迁移脚本
2. `backend/app/model/AdminOperationLog.php` - 日志模型
3. `backend/app/service/OperationLogService.php` - 日志服务
4. `backend/app/middleware/OperationLog.php` - 日志中间件
5. `backend/app/controller/admin/OperationLogController.php` - 日志控制器
6. `admin/src/views/OperationLogList.vue` - 日志列表页面
7. `admin/src/utils/permission.ts` - 权限工具函数（或添加到现有工具文件）
8. `admin/src/directives/permission.ts` - 权限指令

***

## 风险和注意事项

1. **性能**：

   * 日志写入采用异步方式，避免影响响应速度

   * 定期清理旧日志（建议保留 30-90 天）

   * 权限缓存使用 Redis/文件缓存，缓存时间 5 分钟

2. **兼容性**：

   * 超级管理员（ID=1）保持所有权限，跳过权限检查

   * 全权限角色（permission\_ids='\*'）跳过权限检查

   * 现有角色需要重新配置操作权限

3. **安全**：

   * 日志中敏感信息（如密码）需要脱敏处理

   * 日志清理操作本身需要记录日志

   * 权限检查失败返回 403，不泄露具体权限信息

4. **数据库迁移**：

   * 执行迁移脚本前备份数据库

   * 迁移脚本包含事务，失败时自动回滚

   * 迁移完成后验证权限数据完整性

***

## 交付物

1. ✅ 数据库迁移 SQL 脚本（权限细化）
2. ⏳ 数据库迁移 SQL 脚本（操作日志）
3. ✅ 后端代码修改（权限服务、中间件、控制器）
4. ⏳ 后端代码新增（日志模型、服务、中间件、控制器）
5. ⏳ 前端代码修改（各管理页面权限控制）
6. ⏳ 前端代码新增（日志列表页面、权限工具）
7. ⏳ 权限配置更新（菜单、路由）
8. ⏳ 测试验证报告

***

## 下一步行动

**立即执行：**

1. 完善权限树展示效果（任务 1.1）
2. 创建权限指令和工具函数（任务 1.2 部分）
3. 在各管理页面应用权限控制（任务 1.2 部分）

**随后执行：**

1. 创建操作日志数据库表（任务 2.1）
2. 实现操作日志后端功能（任务 2.3-2.7）
3. 实现操作日志前端功能（任务 2.8-2.9）
4. 验证测试（任务 3.1-3.2）

