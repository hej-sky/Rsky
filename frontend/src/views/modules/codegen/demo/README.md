# 代码生成器模块 - 前端 Demo 使用说明

## 目录结构

```
codegen/
└── demo/
    ├── CodegenDemo.vue   # 主交互Demo（6个场景）
    ├── api.ts            # API 封装
    ├── types.ts          # TypeScript 类型定义
    └── README.md         # 本文档
```

## Demo 访问路径

启动前端后访问：`/module/codegen/codegen-demo`

## ⚠️ 模块定位

**代码生成器是后台管理工具**，不直接面向前台业务。

它的作用是：**通过可视化配置快速生成完整 CMS 模块的代码**。

| 场景 | 角色 |
|------|------|
| 使用代码生成器生成模块 | 仅在 admin 后台 |
| 调用代码生成器的 API | 仅在 admin 后台 |
| 使用生成的模块的 API | 前台业务（参考其他模块 demo） |

## 模块能力

通过可视化配置（无需手写代码）一键生成完整的 CMS 模块：

- 📦 **后端**：Model、Controller、Service、SQL、路由、模块描述文件
- 🎨 **前端**：列表页、表单页、API 封装、类型定义
- 🔄 **完整生命周期**：生成 → 安装 → 卸载 → 备份恢复
- 🎯 **字段级别**：每个字段独立配置
- 💉 **注入点**：可在已有文件中插入自定义代码片段
- 📋 **预览**：生成前预览所有文件内容

## 状态机

```
0 (未生成)  ──生成──>  1 (已生成)  ──卸载──>  2 (已卸载)
   │                       │                       │
可编辑/删除            需先卸载才可删           可彻底删除
```

| 状态 | 含义 | 允许操作 |
|------|------|----------|
| 0=未生成 | 初始状态 | 编辑、删除、生成 |
| 1=已生成 | 代码已生成 | 编辑、卸载 |
| 2=已卸载 | 数据已清理 | 编辑、彻底删除 |

## 可用 API

| API | 方法 | 路径 | 说明 |
|-----|------|------|------|
| `getCodegenList(params)` | GET | `/codegen/list` | 配置列表（分页+搜索） |
| `getCodegenDetail(id)` | GET | `/codegen/detail/{id}` | 配置详情（含 fields） |
| `addCodegen(data)` | POST | `/codegen/add` | 新增配置 |
| `updateCodegen(id, data)` | POST | `/codegen/edit/{id}` | 修改配置 |
| `deleteCodegen(id)` | POST | `/codegen/delete/{id}` | 删除配置 |
| `getCodegenFields(id)` | GET | `/codegen/fields/{codegenId}` | 字段列表 |
| `saveCodegenFields(id, fields)` | POST | `/codegen/fields/{codegenId}` | 批量保存字段 |
| `generateCode(id)` | POST | `/codegen/generate/{id}` | 生成代码 |
| `previewCode(id)` | GET | `/codegen/preview/{id}` | 预览代码 |
| `uninstallCodegen(id)` | POST | `/codegen/uninstall/{id}` | 卸载已生成模块 |
| `getBackupList()` | GET | `/codegen/backup/list` | 备份列表 |
| `restoreBackup(id)` | POST | `/codegen/backup/restore/{id}` | 恢复备份 |

## 6 大演示场景

### 场景① 模块能力介绍
展示代码生成器能做什么、状态机说明。

### 场景② 配置管理
```ts
import { getCodegenList, addCodegen } from '@/views/modules/codegen/demo/api'

// 列表
const res = await getCodegenList({ page: 1, limit: 20, keyword: '新闻' })

// 新增
await addCodegen({
  name_zh: '新闻',
  name_en: 'news',
  table_name: 'rs_news',
})
```

### 场景③ 字段管理
```ts
import { getCodegenFields, saveCodegenFields } from '@/views/modules/codegen/demo/api'

// 获取字段
const fields = await getCodegenFields(1)

// 批量保存
await saveCodegenFields(1, [
  { field_name: 'name', field_label: '名称', field_type: 'varchar(100)', form_type: 'input', ... },
  { field_name: 'thumb', field_label: '缩略图', field_type: 'varchar(255)', form_type: 'image', ... },
])
```

### 场景④ 代码生成
```ts
import { generateCode, previewCode } from '@/views/modules/codegen/demo/api'

// 1. 预览（不实际生成）
const preview = await previewCode(1)
// preview.data = [{ file_path, content }, ...]

// 2. 实际生成
const res = await generateCode(1)
// res.data.files = 生成的文件路径
// res.data.backup_id = 备份ID
```

### 场景⑤ 卸载与备份恢复
```ts
import { uninstallCodegen, getBackupList, restoreBackup } from '@/views/modules/codegen/demo/api'

// 卸载（状态：1 → 2）
await uninstallCodegen(1)

// 查看备份
const backups = await getBackupList()

// 恢复
await restoreBackup(backupId)
```

### 场景⑥ 生成的代码如何使用
生成的模块与手动开发的模块完全一致，参考其他模块的 demo 目录即可。

## 字段类型配置

| 字段名 | 中文名 | 数据库类型 | 默认表单类型 |
|--------|--------|------------|--------------|
| `id` | ID | int(11) | hidden |
| `name` | 名称 | varchar(100) | input |
| `description` | 描述 | varchar(500) | textarea |
| `content` | 内容 | longtext | editor（富文本） |
| `status` | 状态 | tinyint(1) | switch |
| `category_id` | 分类 | int(11) | select |
| `thumb` | 缩略图 | varchar(255) | image |
| `images` | 相册 | text | images |
| `file` | 附件 | varchar(255) | file |
| `sort` | 排序 | int(11) | number |
| `inputtime` | 创建时间 | int(11) | datetime |

## 生成的代码结构

```
backend/modules/news/
├── module.json                       # 模块描述
├── install.sql                       # 安装 SQL
├── uninstall.sql                     # 卸载 SQL
├── README.md                         # 模块说明
└── backend/
    ├── controller/IndexController.php
    ├── model/News.php
    └── service/NewsService.php

frontend/src/views/modules/news/
├── NewsList.vue                      # 列表页
├── NewsAdd.vue                       # 新增/编辑
├── api.ts                            # API 封装
└── types.ts                          # 类型定义
```

## 业务场景示例

### 配置一个"新闻"模块

```ts
// 1. 创建配置
const codegen = await addCodegen({
  name_zh: '新闻',
  name_en: 'news',
  table_name: 'rs_news',
  description: '新闻发布管理',
  author: 'admin',
  version: '1.0.0',
})

// 2. 配置字段
await saveCodegenFields(codegen.data.id, [
  { field_name: 'title', field_label: '标题', field_type: 'varchar(200)',
    form_type: 'input', is_required: 1, is_list: 1, is_search: 1, is_form: 1, sort: 1 },
  { field_name: 'thumb', field_label: '缩略图', field_type: 'varchar(255)',
    form_type: 'image', is_list: 1, is_form: 1, sort: 2 },
  { field_name: 'summary', field_label: '摘要', field_type: 'varchar(500)',
    form_type: 'textarea', is_form: 1, sort: 3 },
  { field_name: 'content', field_label: '正文', field_type: 'longtext',
    form_type: 'editor', is_form: 1, sort: 4 },
  { field_name: 'catid', field_label: '栏目', field_type: 'int(11)',
    form_type: 'select', is_required: 1, is_search: 1, is_form: 1, sort: 5 },
  { field_name: 'status', field_label: '状态', field_type: 'tinyint(1)',
    form_type: 'switch', is_list: 1, is_form: 1, default_value: '1', sort: 6 },
  { field_name: 'sort', field_label: '排序', field_type: 'int(11)',
    form_type: 'number', default_value: '0', sort: 7 },
])

// 3. 预览
const preview = await previewCode(codegen.data.id)

// 4. 生成
await generateCode(codegen.data.id)
```

## 注意事项

1. **代码生成器仅在 admin 后台使用**：所有 API 都需要管理员权限
2. **生成前先预览**：避免生成后才发现问题
3. **生成后自动备份**：卸载前可恢复
4. **状态机限制**：已生成状态（1）的模块不能直接删除
5. **生成代码可修改**：系统不会覆盖已修改的文件
6. **命名规范**：name_en 仅允许英文数字下划线，且以英文开头
7. **表名唯一**：table_name 在数据库中必须唯一
