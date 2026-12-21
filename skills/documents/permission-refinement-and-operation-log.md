# RskyCMS 权限细化与操作日志功能实施计划

> **文档状态**：已实施（历史方案归档）。迁移脚本内容已合并进 `backend/sql/cms_rsky_cn.sql`；文中的历史路径已按当前代码修正，若与当前实现不一致，以代码与 `rskycms-skill.md` 为准。
> 最后校对：2026-12-19。


## 一、项目概述

### 1.1 目标

1. **权限管理细化**：为所有后台管理和插件模块的添加、修改、删除操作增加独立的权限控制点
2. **操作日志功能**：记录后台人员的所有操作日志，包括登录、查看、添加、编辑、删除等全部操作

### 1.2 当前状态分析

**权限系统现状：**

* 基于 RBAC（角色-权限）模型，通过 `role` 表的 `permission_ids` 字段关联权限

* 权限检查通过 `PermissionCheck` 中间件实现，基于路由前缀匹配

* 当前权限粒度为**菜单级**，只能控制用户能否访问某个模块，无法控制具体操作

**操作日志现状：**

* 系统无操作日志功能

* 仅记录管理员最后登录时间和 IP

***

## 二、权限细化方案

### 2.1 权限粒度设计

**权限层级结构：**

```
菜单权限（一级）
  └─ 操作权限（二级）
      ├─ 添加权限
      ├─ 编辑权限
      └─ 删除权限
```

**权限编码规范：**

* 菜单权限：`模块名:list`（如 `admin:list`）

* 添加权限：`模块名:add`（如 `admin:add`）

* 编辑权限：`模块名:edit`（如 `admin:edit`）

* 删除权限：`模块名:delete`（如 `admin:delete`）

### 2.2 数据库变更

**修改** **`permission`** **表结构：**

```sql
ALTER TABLE `permission` 
ADD COLUMN `action` varchar(20) DEFAULT 'list' COMMENT '操作类型：list/add/edit/delete/config' AFTER `code`,
ADD COLUMN `route_pattern` varchar(100) DEFAULT NULL COMMENT '路由匹配模式' AFTER `action`;
```

**初始化权限数据 SQL 脚本：**
为每个模块生成完整的权限记录，包括：

* 系统管理模块：admin、role、menu、config

* 用户管理模块：user、user-group

* 内容模块：content、category、page、tag

* 广告模块：advert、advert-position

* 友情链接模块：friendlink、friendlink-category

* 留言模块：guestbook

* 微信模块：wechat 相关

* 小程序模块：miniapp 相关

* 代码生成模块：codegen

* 万能API模块：custom-api-rule

### 2.3 后端改造

**修改文件：**

1. `backend/app/service/PermissionService.php`

   * 新增 `getOperationPermissions()` 方法，获取指定模块的操作级权限

   * 修改 `checkPermission()` 方法，支持操作级权限检查

2. `backend/app/middleware/PermissionCheck.php`

   * 修改权限检查逻辑，区分"查看列表"和"具体操作"

   * 对 POST 请求（添加/编辑/删除）进行额外权限验证

3. `backend/route/app.php`

   * 为每个需要权限控制的接口添加权限标识注释

**新增文件：**

* `backend/app/service/PermissionService.php` - 权限校验统一服务（操作权限逻辑已合并）

### 2.4 前端改造

**修改文件：**

1. `admin/src/views/RoleList.vue`

   * 修改权限选择组件，支持树形结构展示

   * 菜单权限下展开操作权限（添加/编辑/删除）

   * 保存时提交完整的权限 ID 列表

2. 各管理模块页面（如 `AdminList.vue`、`RoleList.vue` 等）

   * 添加按钮级权限控制指令（如 `v-permission="'admin:add'"`）

   * 无权限时隐藏对应按钮

***

## 三、操作日志功能

### 3.1 数据库设计

**新增** **`admin_operation_log`** **表：**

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
  `ip` varchar(50) NOT NULL COMMENT 'IP地址',
  `user_agent` varchar(255) DEFAULT '' COMMENT '用户代理',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '操作结果 1成功 0失败',
  `create_time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '操作时间',
  PRIMARY KEY (`id`),
  INDEX `idx_admin_id` (`admin_id`),
  INDEX `idx_operation_type` (`operation_type`),
  INDEX `idx_create_time` (`create_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='后台操作日志表';
```

### 3.2 后端实现

**新增文件：**

1. `backend/app/model/AdminOperationLog.php` - 日志模型
2. `backend/app/service/OperationLogService.php` - 日志服务
3. `backend/app/middleware/OperationLog.php` - 日志记录中间件
4. `backend/app/controller/admin/OperationLogController.php` - 日志控制器

**日志记录逻辑：**

* 中间件在请求完成后记录日志

* 自动识别操作类型（根据 URL 和方法）

* 异步写入数据库（避免影响响应速度）

* 排除公开接口（登录、验证码等）

**日志查询接口：**

* `GET api/admin/v1/operation-log/list` - 日志列表

* `GET api/admin/v1/operation-log/detail/:id` - 日志详情

* `POST api/admin/v1/operation-log/clean` - 清理旧日志

### 3.3 前端实现

**新增文件：**

* `admin/src/views/OperationLogList.vue` - 日志列表页面

**功能：**

* 表格展示日志列表

* 筛选条件：操作人、操作类型、时间范围

* 查看详情弹窗

* 清理旧日志按钮

***

## 四、实施步骤

### 阶段一：权限细化（3-4天）

1. **数据库迁移**

   * 执行 `permission` 表结构变更

   * 执行权限数据初始化脚本

2. **后端改造**

   * 修改权限服务和中间件

   * 添加操作权限检查逻辑

3. **前端改造**

   * 修改角色权限选择组件

   * 添加按钮级权限控制

### 阶段二：操作日志（2-3天）

1. **数据库创建**

   * 创建 `admin_operation_log` 表

2. **后端实现**

   * 创建模型、服务、中间件、控制器

   * 注册路由和权限

3. **前端实现**

   * 创建日志列表页面

   * 添加菜单和路由

***

## 五、验证步骤

### 权限验证：

1. 创建测试角色，分配菜单权限但不分配操作权限
2. 验证能看到列表但无法添加/编辑/删除
3. 分配操作权限后验证功能正常

### 日志验证：

1. 执行各种后台操作
2. 查看日志列表验证记录完整
3. 验证日志信息准确

***

## 六、风险和注意事项

1. **性能**：日志写入采用异步方式，定期清理旧日志
2. **兼容性**：超级管理员保持所有权限，现有角色需重新配置
3. **安全**：日志中敏感信息脱敏，日志清理操作本身需记录

***

## 七、交付物

1. 数据库迁移 SQL 脚本
2. 后端代码修改和新增文件
3. 前端代码修改和新增文件
4. 权限配置更新
5. 测试验证报告

