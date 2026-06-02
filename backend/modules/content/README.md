# 内容管理模块 (content)

## 模块说明

内容管理模块，提供文章/新闻等内容的增删改查、栏目管理、API输出规则、会员组访问权限控制及UUID/Slug防爬取机制。

## 数据表

- `content` - 内容表
- `category` - 内容分类表
- `content_access_control` - 内容访问权限配置表（新增）

## 功能特性

- 内容的增删改查
- 分类管理
- 属性标记（置顶、头条、特荐、推荐、热点、幻灯、跳转）
- SEO 优化
- 批量操作

## 会员组权限控制

### 功能说明

内容管理模块已与会员组系统关联，支持为每个内容设置访问权限规则。权限配置通过内容编辑表单中的权限设置区域或列表页的批量设置权限功能完成。

### 权限配置方式

**方式一：编辑表单中设置**
- 在新增/编辑内容时，表单底部包含"访问权限设置"区域
- 可直接设置访问类型、会员组、用户ID等权限参数
- 保存内容时同时保存权限配置

**方式二：列表页批量设置**
- 在内容列表勾选多个内容项
- 点击"设置权限"按钮
- 批量为选中内容设置相同的权限规则

### 访问类型

| 类型 | 说明 | 适用场景 |
|------|------|----------|
| free | 免费公开 | 所有人可访问，包括未登录用户 |
| member | 所有会员 | 需要登录才能访问 |
| group | 指定会员组 | 只有特定会员组的用户可访问 |
| user | 指定用户 | 只有指定的用户ID可访问 |

### 预览功能

支持为无权限的用户配置预览内容：
- `allow_guest_preview`: 是否允许预览
- `preview_length`: 预览长度（字符数）

### 数据存储

权限配置数据存储在 `content_access_control` 表中，通过 `content_type='content'` 和 `target_type='content'` 区分。

### API 接口

| 接口 | 方法 | 说明 |
|------|------|------|
| `/api/admin/v1/content-access/get/content/:id/content` | GET | 获取内容权限配置 |
| `/api/admin/v1/content-access/save` | POST | 保存内容权限配置 |
| `/api/admin/v1/content-access/batch-set` | POST | 批量设置内容权限 |
| `/api/admin/v1/content-access/check` | GET/POST | 检查内容访问权限 |

### 前端组件

- `ContentList.vue` - 内容列表，支持批量设置权限和编辑表单中的权限设置
- `ContentDetail.vue` - 内容详情页，检查内容权限并支持预览模式

## UUID + Slug 防爬取机制

### 设计目的

防止通过自增 ID（如 `/content/detail/1`, `/content/detail/2`）顺序遍历爬取数据。

### 字段说明

| 字段 | 类型 | 说明 | 用途 |
|------|------|------|------|
| `uuid` | CHAR(32) | 全局唯一标识 | 内部数据关联、数据迁移 |
| `slug` | VARCHAR(8) | 8位短哈希 | 对外分享链接 |

### 生成逻辑

数据插入时由模型 `onBeforeInsert` 事件自动生成，无需手动赋值：

```php
protected static function onBeforeInsert($model)
{
    $uuid = bin2hex(random_bytes(16));  // 32位随机hex
    $model->uuid = $uuid;
    $model->slug = substr(md5($uuid), 0, 8); // 取前8位作为短码
}
```

### 查询方式

```php
// 按 ID 查询（向后兼容）
Content::where('id', 1)->find();

// 按 slug 查询（对外分享链接）
Content::where('slug', 'a3f7b1c2')->find();

// 按 uuid 查询（内部关联）
Content::where('uuid', 'a3f7b1c2d3e4f5a6...')->find();
```

### 数据库迁移

已有数据库需执行迁移脚本：`sql/migrate_add_uuid_slug.sql`

历史数据需执行刷入脚本：`php script/backfill_uuid_slug.php`
