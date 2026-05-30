# CMS 插件模块开发标准规范

## 一、概述

本文档定义了 RskyCMS 插件模块的标准开发规范，基于以下已分析模块提取的最佳实践：
- **微信管理模块** (wechat v1.0.0) - 复杂业务模块示例
- **广告管理模块** (advert v1.1.0) - 多表关联模块示例
- **友情链接模块** (friendlink v1.0.0) - 分类+内容模块示例
- **留言管理模块** (guestbook v1.0.0) - 简单业务模块示例
- **标签管理模块** (tag v1.0.0) - 轻量功能模块示例
- **内容管理模块** (content v1.0.0) - 内容+分类模块示例
- **单页管理模块** (page v1.0.0) - 单页内容模块示例

## 二、插件目录结构

```
modules/{code}/
├── backend/
│   ├── controller/          # 控制器目录
│   ├── model/               # 模型目录
│   ├── service/             # 服务层目录（可选）
│   ├── middleware/          # 中间件目录（可选）
│   ├── command/             # 命令行目录（可选）
│   └── sql/
│       ├── install.sql      # 安装SQL
│       ├── uninstall.sql    # 卸载SQL
│       └── upgrade_*.sql    # 升级SQL（可选）
├── sql/                     # 模块注册SQL（可选）
│   └── register.sql         # 模块菜单注册、权限初始化等SQL
├── module.json              # 模块配置文件
└── README.md                # 模块说明文档
```

### 目录说明

| 目录 | 必填 | 说明 |
|------|------|------|
| backend/controller | 是 | 控制器，处理请求逻辑 |
| backend/model | 是 | 数据模型，定义数据表映射 |
| backend/service | 否 | 服务层，封装业务逻辑（复杂模块建议使用） |
| backend/middleware | 否 | 模块专用中间件（如微信API校验） |
| backend/command | 否 | 命令行工具（如调试命令） |
| backend/sql | 是 | SQL脚本，包含安装和卸载脚本 |
| sql/ | 否 | 模块注册SQL（如 register.sql），用于模块菜单注册、权限初始化等 |

> **注意**：`sql/register.sql` 是可选的，用于模块安装时自动创建菜单和权限数据。大多数模块不需要此目录。

## 三、模块命名空间与自动加载

模块使用 `app\modules\{code}\` 命名空间，通过 PSR-4 在 `composer.json` 中注册：

```json
{
    "autoload": {
        "psr-4": {
            "app\\": "app",
            "app\\modules\\tag\\": "modules/tag/backend/",
            "app\\modules\\wechat\\": "modules/wechat/backend/"
        }
    }
}
```

### 命名空间示例

| 类型 | 命名空间 | 示例 |
|------|----------|------|
| 模型 | `app\modules\{code}\model` | `app\modules\tag\model\Tag` |
| 控制器 | `app\modules\{code}\controller` | `app\modules\tag\controller\TagController` |
| 服务 | `app\modules\{code}\service` | `app\modules\tag\service\TagService` |
| 中间件 | `app\modules\{code}\middleware` | `app\modules\wechat\middleware\WechatApiCheck` |

> **注意**：新增模块后需在 `composer.json` 中添加 PSR-4 映射，并执行 `composer dump-autoload`。

## 四、module.json 标准格式

```json
{
    "code": "{code}",
    "name": "{模块名称}",
    "description": "{模块描述}",
    "version": "1.0.0",
    "author": "RskyCMS",
    "icon": "{Element Plus图标名}",
    "is_system": false,
    "sort": {排序数字},
    "dependencies": [],
    "config": {
        "frontend_domain": "http://localhost:5174",
        "detail_path": "/{code}/show/"
    },
    "menus": [
        {
            "name": "模块配置",
            "path": "/module/{code}/config",
            "component": "ModuleConfig"
        },
        {
            "name": "{功能名称}",
            "path": "/module/{code}/list",
            "component": "{ComponentName}",
            "sort": {排序}
        }
    ]
}
```

### 字段说明

| 字段 | 类型 | 必填 | 说明 |
|------|------|------|------|
| code | string | 是 | 模块唯一标识，英文小写 |
| name | string | 是 | 模块显示名称 |
| description | string | 否 | 模块详细描述 |
| version | string | 是 | 版本号，格式 x.x.x |
| author | string | 是 | 作者/开发团队 |
| icon | string | 是 | Element Plus 图标名称 |
| is_system | boolean | 否 | 是否系统模块（系统模块不可卸载） |
| sort | number | 是 | 排序数字，越小越靠前 |
| dependencies | array | 否 | 依赖的其他模块 |
| config | object | 否 | 模块配置信息 |
| menus | array | 是 | 管理后台菜单配置 |

### menus 字段说明

- **模块配置菜单**：统一使用 `ModuleConfig` 组件，路径为 `/module/{code}/config`
- **功能菜单**：使用自定义组件名，路径为 `/module/{code}/...`
- **sort**：子菜单排序，数字越小越靠前

## 五、数据库设计标准

### 5.1 安装SQL模板 (install.sql)

```sql
-- {模块名称}模块安装 SQL

DROP TABLE IF EXISTS `{table_prefix}_{table_name}`;
CREATE TABLE `{table_prefix}_{table_name}` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '标题',
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL COMMENT '内容',
  `sort` int NULL DEFAULT 0 COMMENT '排序',
  `status` tinyint(1) NULL DEFAULT 1 COMMENT '状态 1启用 0禁用',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `update_time` datetime NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='{表注释}';
```

### 5.2 卸载SQL模板 (uninstall.sql)

```sql
-- {模块名称}模块卸载 SQL

DROP TABLE IF EXISTS `{table_prefix}_{table_name}`;
```

### 5.3 升级SQL模板 (upgrade_*.sql)

```sql
-- {模块名称}模块从 x.x.x 升级到 y.y.y SQL

ALTER TABLE `{table_name}` ADD COLUMN `new_field` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL COMMENT '新字段' AFTER `existing_field`;
```

### 5.4 表设计规范

| 规范 | 说明 |
|------|------|
| 主键 | 使用 `id` 作为主键，AUTO_INCREMENT |
| 字符集 | **必须使用 `utf8mb4`**，严禁使用 `utf8` 或 `utf8mb3` |
| 排序规则 | 推荐使用 `utf8mb4_unicode_ci` |
| 排序 | 使用 `sort` 字段，数字越小越靠前 |
| 状态 | 使用 `status` 字段，1=启用，0=禁用 |
| 时间 | 使用 `create_time` 和 `update_time` 字段 |
| 软删除 | 建议使用 `deleted` 字段（可选） |
| 字段字符集 | varchar/text 字段须显式指定 `CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci` |

> **重要**：`utf8` 在 MySQL 中是 `utf8mb3` 的别名，只支持3字节字符，无法存储 emoji 等特殊字符。所有表和字段必须使用 `utf8mb4`。

## 六、后端开发标准

### 6.1 模型文件 (Model)

**文件位置**: `modules/{code}/backend/model/{ModelName}.php`

**命名空间**: `app\modules\{code}\model`

```php
<?php

namespace app\modules\{code}\model;

use think\Model;

class {ModelName} extends Model
{
    protected $name = '{table_name}';
    protected $autoWriteTimestamp = true;

    // 可添加自定义查询方法
    public static function getActiveList()
    {
        return self::where('status', 1)->order('sort', 'asc')->select();
    }
}
```

> **注意**：`$autoWriteTimestamp = true` 启用 ThinkPHP 自动时间戳写入，框架会自动维护 `create_time` 和 `update_time` 字段。

### 6.2 控制器文件 (Controller)

**文件位置**: `modules/{code}/backend/controller/{ControllerName}.php`

**命名空间**: `app\modules\{code}\controller`

```php
<?php

namespace app\modules\{code}\controller;

use app\modules\{code}\model\{ModelName} as {ModelName}Model;
use app\controller\BaseController;
use think\facade\Request;

class {ControllerName} extends BaseController
{
    protected $modelName = {ModelName}Model::class;
    protected $notFoundMessage = '{资源}不存在';

    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'title|name'],
            ['field' => 'status'],
            ['field' => 'category_id']
        ], [['sort', 'asc'], ['id', 'desc']]);
        return $this->success($data);
    }

    public function all()
    {
        $list = {ModelName}Model::where('status', 1)->order('sort', 'asc')->select();
        return $this->success($list);
    }

    public function detail($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        return $this->success($model);
    }

    public function add()
    {
        $data = Request::post();

        if (empty($data['title'])) {
            return $this->error('标题不能为空');
        }

        $model = {ModelName}Model::create($data);
        return $this->success($model, '添加成功');
    }

    public function edit($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $data = Request::post();

        if (empty($data['title'])) {
            return $this->error('标题不能为空');
        }

        $model->save($data);
        return $this->success($model, '编辑成功');
    }

    public function delete($id)
    {
        $model = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $model->delete();
        return $this->success(null, '删除成功');
    }

    public function batchDelete()
    {
        $ids = Request::post('ids', []);
        if (empty($ids)) {
            return $this->error('请选择要删除的数据');
        }
        {ModelName}Model::destroy($ids);
        return $this->success(null, '批量删除成功');
    }
}
```

### 6.3 服务层文件 (Service)（可选）

**文件位置**: `modules/{code}/backend/service/{ServiceName}.php`

**命名空间**: `app\modules\{code}\service`

适用于复杂业务逻辑封装，将业务逻辑从控制器中抽离：

```php
<?php

namespace app\modules\{code}\service;

use app\modules\{code}\model\{ModelName};

class {ServiceName}
{
    public static function doSomething($param)
    {
        // 业务逻辑
    }
}
```

### 6.4 路由注册

本系统采用**混合路由模式**：手动路由 + 自动路由。

#### 后端自动路由系统

后端使用 `AutoRouteService` 实现控制器方法的自动路由注册。

**控制器方法命名规范**：

| 方法名 | HTTP 方法 | 路由路径 | 说明 |
|-------|----------|---------|------|
| `list()` | GET | `/{模块}/list` | 列表查询 |
| `all()` | GET | `/{模块}/all` | 获取全部 |
| `detail($id)` | GET | `/{模块}/detail/:id` | 详情查询 |
| `add()` | POST | `/{模块}/add` | 新增 |
| `save()` | POST | `/{模块}/save` | 保存 |
| `edit($id)` | POST | `/{模块}/edit/:id` | 编辑 |
| `delete($id)` | POST | `/{模块}/delete/:id` | 删除 |
| `getConfig()` | GET | `/{模块}/getConfig` | 获取模块配置 |
| `saveConfig()` | POST | `/{模块}/saveConfig` | 保存模块配置 |
| `batchDelete()` | POST | `/{模块}/batch-delete` | 批量删除 |

**模块配置接口**：
每个模块都应该实现 `getConfig()` 和 `saveConfig()` 方法，用于读取/写入 `modules/{模块}/module.json` 文件。

```php
<?php
namespace app\modules\{code}\controller;

use app\modules\BaseController;
use think\facade\Request;

class {ControllerName} extends BaseController
{
    /**
     * 获取模块配置
     * GET api/v1/{code}/getConfig
     */
    public function getConfig()
    {
        $configFile = app()->getRootPath() . 'modules/{code}/module.json';
        if (!file_exists($configFile)) {
            return $this->error('配置文件不存在');
        }
        $config = json_decode(file_get_contents($configFile), true);
        return $this->success($config);
    }

    /**
     * 保存模块配置
     * POST api/v1/{code}/saveConfig
     */
    public function saveConfig()
    {
        $config = Request::post();
        $configFile = app()->getRootPath() . 'modules/{code}/module.json';
        
        // 读取现有配置
        $existingConfig = json_decode(file_get_contents($configFile), true);
        
        // 更新 config 字段
        if (!isset($existingConfig['config'])) {
            $existingConfig['config'] = [];
        }
        $existingConfig['config'] = array_merge($existingConfig['config'], $config);
        
        // 保存
        file_put_contents($configFile, json_encode($existingConfig, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        
        return $this->success(null, '配置保存成功');
    }
}
```

> **注意**：自动路由系统内置缓存机制（24小时），开发环境可关闭缓存。手动路由优先于自动路由。

#### 手动路由

以下情况需要在 `backend/route/app.php` 中手动定义路由：
- 特殊接口（微信回调等）
- 需要复杂参数绑定的接口
- 系统核心接口

**手动路由示例**：
```php
// 使用 checkModule 辅助函数检查模块状态
Route::get('{module}/list', function () {
    return checkModule('{module}', '\\app\\modules\\{code}\\controller\\{ControllerName}', 'list');
});
```

### 6.5 ModuleCheck 中间件

`ModuleCheck` 中间件在全局中间件中注册，自动检查模块路由请求：

- 检查模块是否已安装（`is_installed`）
- 检查模块是否已启用（`status == 1`）
- 未安装或已禁用时返回 403 错误

```php
// 中间件已注册在 config/middleware.php
'module_check' => ModuleCheck::class,
```

### 6.6 ModuleService 核心服务

`ModuleService` 负责模块的完整生命周期管理：

| 方法 | 功能 |
|------|------|
| `install($code)` | 安装模块：执行SQL、创建菜单、更新状态 |
| `uninstall($code, $keepData)` | 卸载模块：备份表、执行SQL、删除菜单、更新状态 |
| `syncModules()` | 同步模块：扫描模块目录，同步到数据库 |
| `getAvailableModules()` | 获取可用模块列表 |
| `getModuleInfo($code)` | 获取模块详细信息 |
| `createModuleMenu($code)` | 自动创建模块菜单（安装时调用） |
| `removeModuleMenu($code)` | 自动删除模块菜单（卸载时调用） |

**安装流程**：
1. 检查模块是否存在且未安装
2. 执行 `install.sql`
3. 调用 `createModuleMenu()` 自动创建菜单
4. 更新模块状态为已安装

**卸载流程**：
1. 检查模块是否存在且已安装
2. 检查是否为系统模块（系统模块不可卸载）
3. 调用 `removeModuleMenu()` 删除菜单
4. 备份模块数据表
5. 执行 `uninstall.sql`
6. 更新模块状态为未安装

## 七、前端开发标准

### 7.1 管理后台组件

**文件位置**: `admin/src/views/modules/{code}/{ComponentName}.vue`

**模块配置页面**：使用共享的 `ModuleConfig.vue` 组件，位于 `admin/src/views/modules/ModuleConfig.vue`。

```vue
<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">{模块名称}</span>
            <span class="card-desc">{模块描述}</span>
          </div>
          <el-button type="primary" @click="handleAdd">
            <el-icon><Plus /></el-icon>新增
          </el-button>
        </div>
      </template>

      <!-- 搜索区域 -->
      <div class="query-area">
        <el-form :inline="true" :model="queryForm" class="query-form">
          <el-form-item>
            <el-input v-model="queryForm.keyword" placeholder="搜索关键词" clearable />
          </el-form-item>
          <el-form-item>
            <el-button type="primary" @click="loadData">搜索</el-button>
            <el-button @click="resetQuery">重置</el-button>
          </el-form-item>
        </el-form>
      </div>

      <!-- 数据表格 -->
      <el-table :data="tableData" style="width: 100%" stripe>
        <el-table-column prop="id" label="ID" width="80" align="center" />
        <el-table-column prop="title" label="标题" min-width="200" />
        <el-table-column prop="sort" label="排序" width="80" align="center" />
        <el-table-column prop="status" label="状态" width="100" align="center">
          <template #default="{ row }">
            <el-tag :type="row.status === 1 ? 'success' : 'info'">
              {{ row.status === 1 ? '启用' : '禁用' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column label="操作" width="160" align="center">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleEdit(row)">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)">删除</el-button>
          </template>
        </el-table-column>
      </el-table>

      <!-- 分页 -->
      <div class="pagination-area">
        <el-pagination
          v-model:current-page="queryForm.page"
          v-model:page-size="queryForm.limit"
          :total="total"
          layout="total, prev, pager, next"
          @current-change="loadData"
        />
      </div>
    </el-card>

    <!-- 编辑弹窗 -->
    <el-dialog v-model="dialogVisible" :title="dialogTitle" width="600px">
      <el-form :model="form" :rules="rules" ref="formRef" label-width="100px">
        <el-form-item label="标题" prop="title">
          <el-input v-model="form.title" placeholder="请输入标题" />
        </el-form-item>
        <el-form-item label="排序" prop="sort">
          <el-input-number v-model="form.sort" :min="0" />
        </el-form-item>
        <el-form-item label="状态" prop="status">
          <el-switch v-model="form.status" :active-value="1" :inactive-value="0" />
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="dialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleSubmit">确定</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, type FormInstance, type FormRules } from 'element-plus'
import { Plus } from '@element-plus/icons-vue'
import request from '@/utils/request'

const tableData = ref<any[]>([])
const total = ref(0)
const dialogVisible = ref(false)
const dialogTitle = ref('新增')
const formRef = ref<FormInstance>()

const queryForm = reactive({
  page: 1,
  limit: 10,
  keyword: '',
  status: ''
})

const form = reactive({
  id: null as number | null,
  title: '',
  sort: 0,
  status: 1
})

const rules: FormRules = {
  title: [{ required: true, message: '请输入标题', trigger: 'blur' }]
}

const loadData = async () => {
  try {
    const res = await request.get('/{code}/list', { params: queryForm })
    tableData.value = res.data.list || res.data
    total.value = res.data.total || 0
  } catch (error) {
    console.error(error)
  }
}

const handleAdd = () => {
  dialogTitle.value = '新增'
  Object.assign(form, { id: null, title: '', sort: 0, status: 1 })
  dialogVisible.value = true
}

const handleEdit = (row: any) => {
  dialogTitle.value = '编辑'
  Object.assign(form, row)
  dialogVisible.value = true
}

const handleDelete = async (row: any) => {
  try {
    await request.post(`/{code}/delete/${row.id}`)
    ElMessage.success('删除成功')
    loadData()
  } catch (error) {
    console.error(error)
  }
}

const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (valid) {
      try {
        if (form.id) {
          await request.post(`/{code}/edit/${form.id}`, form)
        } else {
          await request.post('/{code}/add', form)
        }
        ElMessage.success('操作成功')
        dialogVisible.value = false
        loadData()
      } catch (error) {
        console.error(error)
      }
    }
  })
}

const resetQuery = () => {
  Object.assign(queryForm, { page: 1, limit: 10, keyword: '', status: '' })
  loadData()
}

onMounted(() => {
  loadData()
})
</script>

<style scoped>
/* 样式代码 */
</style>
```

### 7.2 管理后台路由

管理后台采用**自动路由生成系统**，基于 Vite 的 `import.meta.glob` 扫描 `admin/src/views/modules/` 目录下的 `.vue` 文件自动生成路由。

#### 路由生成规则

| 文件路径 | 自动生成路由路径 | 说明 |
|---------|----------------|------|
| `views/modules/{code}/{Code}List.vue` | `/module/{code}/list` | 列表页 |
| `views/modules/{code}/{Code}Add.vue` | `/module/{code}/add` | 新增页 |
| `views/modules/{code}/{Code}Edit.vue` | `/module/{code}/edit/:id` | 编辑页（自动添加 `:id`） |
| `views/modules/{code}/{Code}Config.vue` | `/module/{code}/config` | 配置页 |
| `views/modules/{code}/{Code}Detail.vue` | `/module/{code}/detail/:id` | 详情页（自动添加 `:id`） |
| `views/modules/{code}/{Code}CategoryList.vue` | `/module/{code}/category/list` | 嵌套列表页 |

#### 组件命名规范

```
{模块名Pascal}{功能}.vue

示例：
- ContentList.vue     -> /module/content/list
- ContentAdd.vue      -> /module/content/add
- ContentEdit.vue     -> /module/content/edit/:id
- ContentConfig.vue   -> /module/content/config
- TagList.vue         -> /module/tag/list
- CategoryList.vue    -> /module/content/category/list (content模块下)
```

#### 特殊路由映射

某些组件不符合标准命名规范，需要在 `admin/src/router/auto-routes.ts` 的 `SPECIAL_ROUTE_MAPPINGS` 中配置：

```typescript
const SPECIAL_ROUTE_MAPPINGS: Record<string, string> = {
  'WechatConfig': 'config',
  'WechatGroupList': 'groups',
  'WechatMenuList': 'menu',
  'AutoReplyList': 'auto-reply',
  // ... 更多映射
}
```

#### 共享组件路由

`ModuleConfig.vue` 是放在 `views/modules/` 根目录的共享组件，用于所有模块的通用配置。由于自动路由生成器无法识别根目录文件的模块代码，需要在 `admin/src/router/index.ts` 中手动注册：

```typescript
// 共享组件路由（手动定义）
{
  path: 'module/{code}/config-base',
  name: '{Code}ModuleConfig',
  component: () => import('../views/modules/ModuleConfig.vue'),
  meta: { title: '{模块名称}模块配置', module: '{code}' }
}
```

> **重要**：新增模块时，如果使用 `ModuleConfig.vue` 作为模块配置页，需要在 `admin/src/router/index.ts` 的"共享组件路由"区域手动添加路由配置。

#### module.json 中的菜单配置

模块安装时，系统会根据 `module.json` 中的 `menus` 配置自动创建菜单数据。菜单中的 `path` 字段必须与自动生成的路由路径一致：

```json
{
  "menus": [
    {
      "name": "模块配置",
      "path": "/module/{code}/config-base",
      "component": "ModuleConfig",
      "sort": 0
    },
    {
      "name": "列表管理",
      "path": "/module/{code}/list",
      "component": "{Code}List",
      "sort": 1
    }
  ]
}
```

> **注意**：`component` 字段必须与 Vue 组件文件名（不含 `.vue` 后缀）一致。

### 7.3 模块配置页面

所有模块的配置页面统一使用共享组件 `ModuleConfig.vue`（位于 `admin/src/views/modules/ModuleConfig.vue`），通过模块管理接口获取和保存配置。

## 八、模块功能类型模板

### 8.1 简单列表模块（留言管理类型）

**特点**: 单表、基础 CRUD
- 留言管理 (`guestbook`) - 留言/审核/回复

### 8.2 分类+内容模块（友情链接类型）

**特点**: 两张表（分类表+内容表）
- 分类表结构: id, name, sort, status, create_time, update_time
- 内容表结构: id, category_id, name, url, logo, sort, status, create_time, update_time
- 友情链接 (`friendlink`) - 分类管理/链接管理

### 8.3 多表关联模块（广告管理类型）

**特点**: 多个关联表
- 广告位表 (advert_position)
- 广告表 (advert)
- 广告管理 (`advert`) - 广告位/广告管理

### 8.4 复杂业务模块（微信管理类型）

**特点**: 多个功能模块、第三方 API 集成、自定义中间件和命令
- 微信配置、分组管理、菜单管理、消息回复、消息管理、场景管理、素材管理、群发功能、粉丝管理
- 微信管理 (`wechat`) - 包含 service、middleware、command 目录

### 8.5 轻量功能模块（标签类型）

**特点**: 轻量级功能、简单增删改查
- 标签管理 (`tag`) - 标签定义/值/替换/标签云展示

## 九、开发流程检查清单

### 9.1 数据库阶段
- [ ] 编写 install.sql 安装脚本
- [ ] 编写 uninstall.sql 卸载脚本
- [ ] 确保所有表和字段使用 utf8mb4 字符集
- [ ] 确定表结构和字段

### 9.2 后端阶段
- [ ] 创建模块目录结构 `modules/{code}/backend/`
- [ ] 创建 Model 模型文件（设置 `$autoWriteTimestamp = true`）
- [ ] 创建 Controller 控制器
- [ ] 创建 Service 服务层（如需要）
- [ ] 在 `composer.json` 中注册 PSR-4 命名空间
- [ ] 执行 `composer dump-autoload`
- [ ] 实现 CRUD 功能
- [ ] 添加业务逻辑验证

### 9.3 前端阶段
- [ ] 创建管理后台组件 `admin/src/views/modules/{code}/`
- [ ] 实现列表页功能
- [ ] 实现新增/编辑功能
- [ ] 实现删除功能
- [ ] 实现批量操作（如需要）

### 9.4 模块配置阶段
- [ ] 创建 module.json 配置文件
- [ ] 添加菜单配置（模块配置使用 ModuleConfig 组件）
- [ ] 添加配置接口（如需要）

### 9.5 测试阶段
- [ ] 测试安装/卸载
- [ ] 测试 CRUD 功能
- [ ] 测试权限控制
- [ ] 测试模块状态检查（ModuleCheck 中间件）

## 十、命名规范

| 类型 | 规范 | 示例 |
|------|------|------|
| 模块代码 | 英文小写、无分隔符 | `friendlink` |
| 模块名称 | 中文或英文驼峰 | `友情链接` |
| 命名空间 | `app\modules\{code}\` 子目录 | `app\modules\tag\model\Tag` |
| 控制器 | 驼峰命名+Controller | `TagController` |
| 模型 | 驼峰命名 | `Tag` |
| 服务 | 驼峰命名+Service | `TagService` |
| 组件 | PascalCase | `TagList.vue` |
| 路由路径 | 小写、斜杠分隔 | `/module/tag/list` |
| 数据库表 | 下划线分隔 | `friendlink_category` |

## 十一、示例：创建新插件模块

### 需求：创建一个"产品展示"模块

### 步骤1: 创建目录结构
```
modules/product/
├── backend/
│   ├── controller/
│   │   └── ProductController.php
│   ├── model/
│   │   └── Product.php
│   └── sql/
│       ├── install.sql
│       └── uninstall.sql
├── README.md
└── module.json
```

### 步骤2: 编写 module.json
```json
{
    "code": "product",
    "name": "产品展示",
    "description": "产品展示管理模块",
    "version": "1.0.0",
    "author": "RskyCMS",
    "icon": "Goods",
    "is_system": false,
    "sort": 50,
    "dependencies": [],
    "menus": [
        {
            "name": "模块配置",
            "path": "/module/product/config",
            "component": "ModuleConfig"
        },
        {
            "name": "产品列表",
            "path": "/module/product/list",
            "component": "ProductList"
        },
        {
            "name": "产品分类",
            "path": "/module/product/category",
            "component": "ProductCategory"
        }
    ]
}
```

### 步骤3: 编写数据库脚本
参考 install.sql 和 uninstall.sql 模板，确保使用 `utf8mb4` 字符集。

### 步骤4: 创建后端代码
- Model: `modules/product/backend/model/Product.php`（命名空间 `app\modules\product\model`）
- Controller: `modules/product/backend/controller/ProductController.php`（命名空间 `app\modules\product\controller`）

### 步骤5: 注册命名空间
在 `composer.json` 的 `autoload.psr-4` 中添加：
```json
"app\\modules\\product\\": "modules/product/backend/"
```
然后执行 `composer dump-autoload`。

### 步骤6: 创建前端组件
- `admin/src/views/modules/product/ProductList.vue`
- `admin/src/views/modules/product/ProductCategory.vue`

### 步骤7: 测试
安装模块并测试所有功能

---

## 附录：已有模块功能对照表

| 模块 | 代码 | 版本 | 表结构 | 主要功能 | 复杂度 |
|------|------|------|--------|----------|--------|
| 微信管理 | wechat | 1.0.0 | 多表 | 配置/分组/菜单/消息/素材/群发/粉丝 | 高 |
| 广告管理 | advert | 1.1.0 | 多表 | 广告位/广告管理/前台展示 | 中 |
| 友情链接 | friendlink | 1.0.0 | 两表 | 分类管理/链接管理/前台展示 | 中 |
| 留言管理 | guestbook | 1.0.0 | 单表 | 留言/审核/回复 | 低 |
| 标签管理 | tag | 1.0.0 | 单表 | 标签定义/值/替换/标签云展示 | 低 |
| 内容管理 | content | 1.0.0 | 两表 | 分类管理/内容管理/前台展示 | 中 |
| 单页管理 | page | 1.0.0 | 单表 | 单页管理/前台展示 | 低 |

## 十二、维护工具

### 12.1 模块诊断工具

**文件位置**: `backend/public/diagnose_module.php`

**用途**：
- 快速诊断插件模块的健康状态
- 检查模块配置是否正确
- 验证数据库表是否存在
- 排查模块安装/卸载问题

**使用方法**：
```bash
cd backend
php public/diagnose_module.php
```

**功能说明**：

| 检查项 | 说明 |
|--------|------|
| 模块表记录 | 检查 is_system, is_installed, status 等字段 |
| module.json 配置 | 验证模块配置文件是否正确 |
| 数据库表 | 检查所有相关表是否存在 |
| 表名解析 | 测试 SQL 文件解析功能 |

**适用场景**：
- ✅ 模块安装失败排查
- ✅ 模块卸载失败排查
- ✅ 数据库表缺失问题定位
- ✅ 模块配置错误诊断

**示例输出**：
```
=== 微信模块诊断 ===

1. 检查模块表记录:
   找到模块记录:
   - ID: 5
   - 名称: 微信管理
   - is_installed: 1  ✓ 已安装
   - is_system: 0     ✓ 非系统模块
   - status: 1        ✓ 已启用

2. 检查 module.json 配置:
   ✓ 配置正常

3. 检查相关表是否存在:
   ✓ 所有表都存在

=== 诊断完成 ===
```

### 12.2 创建自定义诊断工具

如需为其他模块创建诊断工具，可参考以下模板：

```php
<?php
// 诊断 {模块名} 模块问题
require __DIR__ . '/../vendor/autoload.php';

$app = new think\App();
$app->initialize();

use think\facade\Db;

echo "=== {模块名} 模块诊断 ===\n\n";

// 1. 检查模块记录
echo "1. 检查模块表记录:\n";
$module = Db::name('module')->where('code', '{code}')->find();
if ($module) {
    echo "   - is_installed: " . $module['is_installed'] . "\n";
    echo "   - is_system: " . $module['is_system'] . "\n";
    echo "   - status: " . $module['status'] . "\n";
}

// 2. 检查相关表
echo "\n2. 检查相关表是否存在:\n";
$tables = ['{table1}', '{table2}'];
foreach ($tables as $table) {
    $exists = Db::query("SHOW TABLES LIKE '{$table}'");
    echo "   - {$table}: " . (!empty($exists) ? '存在' : '不存在') . "\n";
}

echo "\n=== 诊断完成 ===\n";
```

### 12.3 维护建议

| 操作 | 频率 | 工具 |
|------|------|------|
| 模块健康检查 | 每月 | diagnose_module.php |
| 数据库表完整性检查 | 每季度 | 自定义诊断脚本 |
| 模块配置审计 | 升级后 | 诊断工具 + 手动检查 |

---

**提示**: 定期使用诊断工具检查模块状态，可以提前发现潜在问题，避免在生产环境中出现故障。
