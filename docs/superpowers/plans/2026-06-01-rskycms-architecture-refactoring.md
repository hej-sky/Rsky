# RskyCMS 架构级重构实施计划

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** 将 RskyCMS 从传统的 MVC 架构升级为 Service-Repository-DTO 分层架构，同时重构前端引入 API 层和类型增强，提升代码可维护性、可测试性和可扩展性。

**Architecture:** 采用分层架构模式：Controller（薄层，仅处理请求/响应） -> Service（业务逻辑） -> Repository（数据访问） -> Model（数据定义）。前端引入 API 层分离请求逻辑，使用 DTO 统一数据传输，配置化路由映射。

**Tech Stack:** PHP 8.0+ / ThinkPHP 8.x / Vue 3 + TypeScript / Element Plus / Pinia

---

## 文件变更总览

### 后端新建文件

| 文件路径 | 职责 |
|---------|------|
| `backend/app/library/ResponseTrait.php` | 统一响应 Trait |
| `backend/app/library/TreeBuilderTrait.php` | 树形结构构建 Trait |
| `backend/app/library/PaginatorTrait.php` | 分页处理 Trait |
| `backend/app/dto/ListQueryDTO.php` | 列表查询数据传输对象 |
| `backend/app/dto/ContentAccessDTO.php` | 内容权限配置数据传输对象 |
| `backend/app/dto/BatchAccessDTO.php` | 批量权限配置数据传输对象 |
| `backend/app/dto/CheckAccessDTO.php` | 权限检查数据传输对象 |
| `backend/app/repository/BaseRepository.php` | 基础数据仓储 |
| `backend/app/repository/ContentRepository.php` | 内容数据仓储 |
| `backend/app/repository/ModuleRepository.php` | 模块数据仓储 |
| `backend/app/service/ContentAccessService.php` | 内容访问权限服务 |
| `backend/app/service/AuthService.php` | 认证服务 |
| `backend/app/service/PermissionService.php` | 权限检查服务 |
| `backend/app/constants/ErrorCode.php` | 业务错误码常量 |
| `backend/config/route-permissions.json` | 路由权限配置文件 |

### 后端修改文件

| 文件路径 | 变更内容 |
|---------|---------|
| `backend/app/controller/BaseController.php` | 移除 success/error/paginate/buildTree 方法，改用 Trait |
| `backend/app/controller/admin/BaseController.php` | 引入 ResponseTrait，添加 listQuery 方法 |
| `backend/app/controller/admin/ContentAccessController.php` | 瘦身：业务逻辑委托给 ContentAccessService |
| `backend/app/controller/admin/ModuleController.php` | 瘦身：业务逻辑委托给 ModuleService |
| `backend/app/model/ContentAccessControl.php` | 瘦身：移除 setAccess/getAccess/checkAccess 等静态服务方法 |
| `backend/app/service/ModuleLoader.php` | 修复 SQL 安全隐患，改进 parseSql 方法 |
| `backend/app/service/ModuleService.php` | 改为实例服务类，使用 Repository |
| `backend/app/middleware/Auth.php` | 补充注释，优化异常处理 |
| `backend/app/middleware/PermissionCheck.php` | 从 JSON 配置读取路由映射 |
| `backend/app/middleware/ModuleCheck.php` | 从 JSON 配置读取模块映射 |
| `backend/modules/content/backend/controller/AdminController.php` | 瘦身：委托给 Service |
| `backend/modules/page/backend/controller/AdminController.php` | 同上 |

### 前端新建文件

| 文件路径 | 职责 |
|---------|------|
| `admin/src/api/index.ts` | API 统一导出 |
| `admin/src/api/content.ts` | 内容管理 API |
| `admin/src/api/access.ts` | 权限管理 API |
| `admin/src/api/module.ts` | 模块管理 API |
| `admin/src/types/api.ts` | API 响应类型定义 |
| `admin/src/types/access.ts` | 权限相关类型 |
| `admin/src/types/content.ts` | 内容相关类型 |
| `admin/src/utils/errorCode.ts` | 错误码常量 |
| `admin/src/config/routeMappings.json` | 路由映射配置文件 |

### 前端修改文件

| 文件路径 | 变更内容 |
|---------|---------|
| `admin/src/utils/request.ts` | 消除重复代码，使用错误码常量 |
| `admin/src/composables/useListPage.ts` | 补充中文注释，增强类型定义 |
| `admin/src/composables/useFormPage.ts` | 补充中文注释，增强类型定义 |
| `admin/src/router/auto-routes.ts` | 从 JSON 配置读取路由映射 |

---

## 实施阶段

本计划分为 4 个阶段，每阶段可独立测试和验证：

- **阶段一**：后端基础设施（Trait、DTO、Repository、Service 框架）
- **阶段二**：后端业务重构（ContentAccess、Module、Content 控制器瘦身）
- **阶段三**：前端重构（API 层、类型增强、配置化）
- **阶段四**：安全修复、配置化、文档更新

---

### 阶段一：后端基础设施建设

#### Task 1: 创建 ResponseTrait

**Files:**
- Create: `backend/app/library/ResponseTrait.php`

- [ ] **Step 1: 创建 ResponseTrait**

```php
<?php
declare (strict_types = 1);

namespace app\library;

/**
 * 统一响应 Trait
 * 
 * 提供标准化的 API 响应格式，所有控制器通过此 Trait 返回统一的 JSON 响应
 * 
 * 响应格式:
 * {
 *   "code": 200,
 *   "message": "success",
 *   "data": null
 * }
 */
trait ResponseTrait
{
    /**
     * 返回成功响应
     * 
     * @param mixed $data 响应数据
     * @param string $message 提示信息
     * @return \think\response\Json
     */
    protected function success($data = null, string $message = 'success')
    {
        return json(['code' => 200, 'message' => $message, 'data' => $data]);
    }

    /**
     * 返回错误响应
     * 
     * @param string $message 错误信息
     * @param int $code 业务错误码
     * @return \think\response\Json
     */
    protected function error(string $message = 'error', int $code = 400)
    {
        return json(['code' => $code, 'message' => $message, 'data' => null]);
    }
}
```

- [ ] **Step 2: 验证语法**

```bash
cd backend && php -l app/library/ResponseTrait.php
```

Expected: `No syntax errors detected`

---

#### Task 2: 创建 TreeBuilderTrait

**Files:**
- Create: `backend/app/library/TreeBuilderTrait.php`

- [ ] **Step 1: 创建 TreeBuilderTrait**

```php
<?php
declare (strict_types = 1);

namespace app\library;

/**
 * 树形结构构建 Trait
 * 
 * 提供通用的树形数据构建方法，适用于菜单、栏目等无限级分类场景
 */
trait TreeBuilderTrait
{
    /**
     * 构建树形结构
     * 
     * 将扁平数组转换为树形嵌套结构
     * 
     * @param array $data 扁平数据数组
     * @param int $parentId 根节点父级 ID
     * @param string $childrenKey 子级字段名
     * @param string $parentKey 父级 ID 字段名
     * @param string $idKey 主键字段名
     * @return array 树形结构数组
     */
    protected function buildTree(
        array $data,
        int $parentId = 0,
        string $childrenKey = 'children',
        string $parentKey = 'parent_id',
        string $idKey = 'id'
    ): array {
        $tree = [];
        foreach ($data as $item) {
            $currentParentId = $item[$parentKey] ?? ($item['parentid'] ?? 0);
            $currentId = $item[$idKey] ?? ($item['catid'] ?? 0);

            if ($currentParentId == $parentId) {
                $children = $this->buildTree($data, (int)$currentId, $childrenKey, $parentKey, $idKey);
                if ($children) {
                    $item[$childrenKey] = $children;
                }
                $tree[] = $item;
            }
        }
        return $tree;
    }

    /**
     * 将树形结构展平为列表
     * 
     * @param array $tree 树形结构数组
     * @param string $childrenKey 子级字段名
     * @param string $nameField 名称字段
     * @param int $level 当前层级
     * @return array 展平后的数组
     */
    protected function flattenTree(
        array $tree,
        string $childrenKey = 'children',
        string $nameField = 'name',
        int $level = 0
    ): array {
        $result = [];
        foreach ($tree as $item) {
            $item['level'] = $level;
            $item['indent'] = str_repeat('  ', $level);
            $item['name_with_indent'] = $item['indent'] . ($item[$nameField] ?? '');
            $result[] = $item;
            if (isset($item[$childrenKey]) && is_array($item[$childrenKey])) {
                $result = array_merge($result, $this->flattenTree($item[$childrenKey], $childrenKey, $nameField, $level + 1));
            }
        }
        return $result;
    }
}
```

- [ ] **Step 2: 验证语法**

```bash
cd backend && php -l app/library/TreeBuilderTrait.php
```

---

#### Task 3: 创建 PaginatorTrait

**Files:**
- Create: `backend/app/library/PaginatorTrait.php`

- [ ] **Step 1: 创建 PaginatorTrait**

```php
<?php
declare (strict_types = 1);

namespace app\library;

/**
 * 分页处理 Trait
 * 
 * 提供标准化的分页查询功能
 */
trait PaginatorTrait
{
    /**
     * 执行分页查询
     * 
     * @param \think\db\Query $query ThinkPHP 查询对象
     * @param int|null $page 页码
     * @param int|null $limit 每页条数
     * @return array 分页结果
     */
    protected function paginateQuery($query, ?int $page = null, ?int $limit = null): array
    {
        $page = $page ?? (int)request()->get('page', 1);
        $limit = $limit ?? (int)request()->get('limit', 10);
        $limit = min($limit, 100);
        $limit = max($limit, 1);
        $page = max($page, 1);
        
        $total = $query->count();
        $list = $query->page($page, $limit)->select();
        
        return ['list' => $list, 'total' => $total, 'page' => $page, 'limit' => $limit];
    }

    /**
     * 执行带关系加载的分页查询
     * 
     * @param \think\Model $model 模型实例
     * @param array $with 需要预加载的关联列表
     * @param int|null $page 页码
     * @param int|null $limit 每页条数
     * @return array 分页结果
     */
    protected function paginateWith($model, array $with = [], ?int $page = null, ?int $limit = null): array
    {
        $query = $model->newQuery();
        foreach ($with as $relation) {
            $query->with($relation);
        }
        return $this->paginateQuery($query, $page, $limit);
    }
}
```

- [ ] **Step 2: 验证语法**

```bash
cd backend && php -l app/library/PaginatorTrait.php
```

---

#### Task 4: 创建 ListQueryDTO

**Files:**
- Create: `backend/app/dto/ListQueryDTO.php`

- [ ] **Step 1: 创建 ListQueryDTO**

```php
<?php
declare (strict_types = 1);

namespace app\dto;

use think\Request;

/**
 * 列表查询数据传输对象
 * 
 * 封装列表查询的所有参数，包括分页、筛选、排序等
 */
class ListQueryDTO
{
    public int $page;
    public int $limit;
    public array $filters;
    public array $orderBy;
    public array $with;
    public ?string $keyword;

    /**
     * 从 ThinkPHP Request 对象构建 DTO
     */
    public static function fromRequest(?Request $request = null): self
    {
        $request = $request ?? request();
        $dto = new self();
        $dto->page = max(1, (int)$request->get('page', 1));
        $dto->limit = max(1, min(100, (int)$request->get('limit', 10)));
        $dto->keyword = trim((string)$request->get('keyword', '')) ?: null;
        
        $sortParam = $request->get('sort', '');
        if ($sortParam) {
            $parts = explode(',', $sortParam);
            $dto->orderBy = [['field' => trim($parts[0]), 'direction' => isset($parts[1]) ? strtolower(trim($parts[1])) : 'desc']];
        } else {
            $dto->orderBy = [];
        }
        
        $withParam = $request->get('with', '');
        $dto->with = $withParam ? array_map('trim', explode(',', $withParam)) : [];
        $dto->filters = [];
        
        $allParams = $request->get();
        $excludeKeys = ['page', 'limit', 'keyword', 'sort', 'with'];
        foreach ($allParams as $key => $value) {
            if (in_array($key, $excludeKeys) || $value === null || $value === '') continue;
            $dto->filters[] = ['field' => $key, 'value' => $value];
        }
        return $dto;
    }

    public static function make(int $page = 1, int $limit = 10, array $filters = [], array $orderBy = [], array $with = [], ?string $keyword = null): self
    {
        $dto = new self();
        $dto->page = $page;
        $dto->limit = $limit;
        $dto->filters = $filters;
        $dto->orderBy = $orderBy;
        $dto->with = $with;
        $dto->keyword = $keyword;
        return $dto;
    }
}
```

- [ ] **Step 2: 验证语法**

```bash
cd backend && php -l app/dto/ListQueryDTO.php
```

---

#### Task 5: 创建权限相关 DTO

**Files:**
- Create: `backend/app/dto/ContentAccessDTO.php`
- Create: `backend/app/dto/BatchAccessDTO.php`
- Create: `backend/app/dto/CheckAccessDTO.php`

- [ ] **Step 1: 创建 ContentAccessDTO**

```php
<?php
declare (strict_types = 1);

namespace app\dto;

/**
 * 内容权限配置数据传输对象
 */
class ContentAccessDTO
{
    public string $contentType;
    public int $targetId;
    public string $targetType;
    public string $accessType;
    public array $accessValue;
    public bool $allowGuestPreview;
    public int $previewLength;

    public static function fromRequest(array $data): self
    {
        $dto = new self();
        if (empty($data['content_type'])) throw new \InvalidArgumentException('内容类型不能为空');
        if (!isset($data['target_id']) || (int)$data['target_id'] <= 0) throw new \InvalidArgumentException('目标ID无效');
        if (empty($data['target_type'])) throw new \InvalidArgumentException('目标类型不能为空');
        if (empty($data['access_type'])) throw new \InvalidArgumentException('访问类型不能为空');
        
        $validAccessTypes = ['free', 'member', 'group', 'user'];
        if (!in_array($data['access_type'], $validAccessTypes)) throw new \InvalidArgumentException('无效的访问类型');
        
        $dto->contentType = $data['content_type'];
        $dto->targetId = (int)$data['target_id'];
        $dto->targetType = $data['target_type'];
        $dto->accessType = $data['access_type'];
        $dto->accessValue = (in_array($data['access_type'], ['group', 'user']) && is_array($data['access_value'] ?? null)) ? $data['access_value'] : [];
        $dto->allowGuestPreview = (bool)($data['allow_guest_preview'] ?? false);
        $dto->previewLength = (int)($data['preview_length'] ?? 0);
        return $dto;
    }
}
```

- [ ] **Step 2: 创建 BatchAccessDTO**

```php
<?php
declare (strict_types = 1);

namespace app\dto;

/**
 * 批量权限配置数据传输对象
 */
class BatchAccessDTO
{
    public string $contentType;
    public array $targetIds;
    public string $targetType;
    public string $accessType;
    public array $accessValue;
    public bool $allowGuestPreview;
    public int $previewLength;

    public static function fromRequest(array $data): self
    {
        $dto = new self();
        if (empty($data['content_type'])) throw new \InvalidArgumentException('内容类型不能为空');
        if (empty($data['target_ids']) || !is_array($data['target_ids'])) throw new \InvalidArgumentException('请选择要设置权限的内容');
        if (empty($data['target_type'])) throw new \InvalidArgumentException('目标类型不能为空');
        if (empty($data['access_type'])) throw new \InvalidArgumentException('访问类型不能为空');
        
        $dto->contentType = $data['content_type'];
        $dto->targetIds = array_map('intval', $data['target_ids']);
        $dto->targetType = $data['target_type'];
        $dto->accessType = $data['access_type'];
        $dto->accessValue = $data['access_value'] ?? [];
        $dto->allowGuestPreview = (bool)($data['allow_guest_preview'] ?? false);
        $dto->previewLength = (int)($data['preview_length'] ?? 0);
        return $dto;
    }
}
```

- [ ] **Step 3: 创建 CheckAccessDTO**

```php
<?php
declare (strict_types = 1);

namespace app\dto;

/**
 * 权限检查数据传输对象
 */
class CheckAccessDTO
{
    public string $contentType;
    public int $targetId;
    public string $targetType;
    public ?int $userId;

    public static function fromRequest(array $data): self
    {
        $dto = new self();
        $dto->contentType = $data['content_type'] ?? 'content';
        $dto->targetId = (int)($data['target_id'] ?? 0);
        $dto->targetType = $data['target_type'] ?? 'content';
        $dto->userId = isset($data['user_id']) && $data['user_id'] > 0 ? (int)$data['user_id'] : null;
        return $dto;
    }
}
```

- [ ] **Step 4: 验证所有 DTO 语法**

```bash
cd backend && php -l app/dto/ContentAccessDTO.php && php -l app/dto/BatchAccessDTO.php && php -l app/dto/CheckAccessDTO.php
```

---

#### Task 6: 创建 BaseRepository

**Files:**
- Create: `backend/app/repository/BaseRepository.php`

- [ ] **Step 1: 创建 BaseRepository**

```php
<?php
declare (strict_types = 1);

namespace app\repository;

use think\Model;
use think\db\Query;

/**
 * 基础数据仓储
 * 
 * 封装通用的数据访问操作，作为所有 Repository 的基类
 * Repository 层负责与数据库交互，Model 之上的一层抽象
 */
abstract class BaseRepository
{
    /**
     * 获取模型类名（子类必须实现）
     */
    abstract protected function model(): string;

    protected function modelInstance(): Model
    {
        $modelClass = $this->model();
        return new $modelClass();
    }

    /**
     * 根据主键查找记录
     */
    public function find($id, array $with = []): ?Model
    {
        $query = $this->modelInstance()::where($this->modelInstance()->getPk(), $id);
        foreach ($with as $relation) { $query->with($relation); }
        return $query->find();
    }

    /**
     * 根据条件查找单条记录
     */
    public function findOne(array $where, array $with = []): ?Model
    {
        $query = $this->modelInstance()::where($where);
        foreach ($with as $relation) { $query->with($relation); }
        return $query->find();
    }

    /**
     * 查询多条记录
     */
    public function findMany(array $where = [], array $orderBy = [], array $with = [])
    {
        $query = $this->modelInstance()::where($where);
        foreach ($with as $relation) { $query->with($relation); }
        foreach ($orderBy as $order) { $query->order($order[0], $order[1] ?? 'desc'); }
        return $query->select();
    }

    /**
     * 创建记录
     */
    public function create(array $data): Model
    {
        $modelClass = $this->model();
        return $modelClass::create($data);
    }

    /**
     * 更新记录
     */
    public function update($id, array $data): bool
    {
        $model = $this->find($id);
        if (!$model) return false;
        $model->save($data);
        return true;
    }

    /**
     * 删除记录
     */
    public function delete($id): bool
    {
        $model = $this->find($id);
        if (!$model) return false;
        $model->delete();
        return true;
    }

    /**
     * 批量删除
     */
    public function deleteMany(array $ids): int
    {
        $modelClass = $this->model();
        return $modelClass::destroy($ids);
    }

    /**
     * 获取查询构建器
     */
    public function query(): Query
    {
        return $this->modelInstance()::where([]);
    }

    /**
     * 统计记录数
     */
    public function count(array $where = []): int
    {
        return $this->modelInstance()::where($where)->count();
    }
}
```

- [ ] **Step 2: 验证语法**

```bash
cd backend && php -l app/repository/BaseRepository.php
```

---

#### Task 7: 创建 ContentRepository

**Files:**
- Create: `backend/app/repository/ContentRepository.php`

- [ ] **Step 1: 创建 ContentRepository**

```php
<?php
declare (strict_types = 1);

namespace app\repository;

use app\modules\content\model\Content;
use think\Collection;

/**
 * 内容数据仓储
 * 
 * 负责内容模块的所有数据库交互操作
 */
class ContentRepository extends BaseRepository
{
    protected function model(): string { return Content::class; }

    /**
     * 按分类查询内容
     */
    public function findByCategory(int $categoryId, int $status = 1): Collection
    {
        return $this->findMany(['catid' => $categoryId, 'status' => $status], [['listorder', 'asc'], ['id', 'desc']], ['category']);
    }

    /**
     * 关键词搜索内容
     */
    public function searchByKeyword(string $keyword, int $status = 1): Collection
    {
        $escapedKeyword = str_replace(['%', '_'], ['\%', '\_'], $keyword);
        return Content::where('status', $status)
            ->where(function ($query) use ($escapedKeyword) {
                $query->whereLike('title', "%{$escapedKeyword}%")->whereOr('subtitle', 'like', "%{$escapedKeyword}%");
            })
            ->order('listorder', 'asc')->order('id', 'desc')->select();
    }

    /**
     * 批量更新分类
     */
    public function batchMoveCategory(array $ids, int $categoryId): int
    {
        return Content::where('id', 'in', $ids)->update(['catid' => $categoryId]);
    }

    /**
     * 批量添加标记
     */
    public function batchAddFlag(array $ids, string $flag): int
    {
        $count = 0;
        foreach ($ids as $id) {
            $content = $this->find($id);
            if ($content) {
                $flags = array_filter(explode(',', $content->flag ?? ''));
                if (!in_array($flag, $flags)) {
                    $flags[] = $flag;
                    $content->flag = implode(',', $flags);
                    $content->save();
                    $count++;
                }
            }
        }
        return $count;
    }

    /**
     * 批量移除标记
     */
    public function batchRemoveFlag(array $ids, string $flag): int
    {
        $count = 0;
        foreach ($ids as $id) {
            $content = $this->find($id);
            if ($content) {
                $flags = array_filter(explode(',', $content->flag ?? ''));
                $flags = array_diff($flags, [$flag]);
                $content->flag = implode(',', $flags);
                $content->save();
                $count++;
            }
        }
        return $count;
    }
}
```

- [ ] **Step 2: 验证语法**

```bash
cd backend && php -l app/repository/ContentRepository.php
```

---

#### Task 8: 创建 ModuleRepository

**Files:**
- Create: `backend/app/repository/ModuleRepository.php`

- [ ] **Step 1: 创建 ModuleRepository**

```php
<?php
declare (strict_types = 1);

namespace app\repository;

use app\model\Module;

/**
 * 模块数据仓储
 */
class ModuleRepository extends BaseRepository
{
    protected function model(): string { return Module::class; }

    /**
     * 根据模块代码查找
     */
    public function findByCode(string $code): ?Module
    {
        return $this->findOne(['code' => $code]);
    }

    /**
     * 获取所有已安装的模块
     */
    public function getInstalledModules()
    {
        return $this->findMany(['is_installed' => 1], [['sort', 'asc']]);
    }

    /**
     * 获取所有模块代码列表
     */
    public function getAllCodes(): array { return Module::column('code'); }
}
```

- [ ] **Step 2: 验证语法**

```bash
cd backend && php -l app/repository/ModuleRepository.php
```

---

#### Task 9: 创建 ContentAccessService

**Files:**
- Create: `backend/app/service/ContentAccessService.php`

- [ ] **Step 1: 创建 ContentAccessService**

```php
<?php
declare (strict_types = 1);

namespace app\service;

use app\model\ContentAccessControl;
use app\model\User;
use app\model\UserGroupRelation;
use app\dto\ContentAccessDTO;
use app\dto\BatchAccessDTO;
use app\dto\CheckAccessDTO;

/**
 * 内容访问权限服务
 * 
 * 负责内容/单页访问权限的所有业务逻辑
 * 从 ContentAccessControl 模型中剥离服务逻辑
 */
class ContentAccessService
{
    /**
     * 创建或更新内容权限配置
     */
    public function setAccess(ContentAccessDTO $dto): array
    {
        $control = ContentAccessControl::where('content_type', $dto->contentType)
            ->where('target_id', $dto->targetId)->where('target_type', $dto->targetType)->find();
        
        $data = [
            'content_type' => $dto->contentType, 'target_id' => $dto->targetId,
            'target_type' => $dto->targetType, 'access_type' => $dto->accessType,
            'access_value' => $dto->accessValue,
            'allow_guest_preview' => $dto->allowGuestPreview ? 1 : 0,
            'preview_length' => $dto->previewLength,
        ];
        
        if ($control) {
            $control->save($data);
            return ['success' => true, 'message' => '权限配置更新成功', 'id' => $control->id];
        }
        $control = ContentAccessControl::create($data);
        return ['success' => true, 'message' => '权限配置创建成功', 'id' => $control->id];
    }

    /**
     * 批量设置内容权限
     */
    public function batchSetAccess(BatchAccessDTO $dto): array
    {
        $successCount = 0; $failCount = 0;
        foreach ($dto->targetIds as $targetId) {
            $accessDTO = new ContentAccessDTO();
            $accessDTO->contentType = $dto->contentType;
            $accessDTO->targetId = (int)$targetId;
            $accessDTO->targetType = $dto->targetType;
            $accessDTO->accessType = $dto->accessType;
            $accessDTO->accessValue = $dto->accessValue;
            $accessDTO->allowGuestPreview = $dto->allowGuestPreview;
            $accessDTO->previewLength = $dto->previewLength;
            $result = $this->setAccess($accessDTO);
            $result['success'] ? $successCount++ : $failCount++;
        }
        return ['success' => true, 'message' => "批量设置完成，成功{$successCount}个，失败{$failCount}个", 'success_count' => $successCount, 'fail_count' => $failCount];
    }

    /**
     * 获取内容权限配置
     */
    public function getAccess(string $contentType, int $targetId, string $targetType = 'content'): ?ContentAccessControl
    {
        return ContentAccessControl::where('content_type', $contentType)->where('target_id', $targetId)->where('target_type', $targetType)->find();
    }

    /**
     * 删除内容权限配置
     */
    public function removeAccess(string $contentType, int $targetId, string $targetType = 'content'): bool
    {
        $control = $this->getAccess($contentType, $targetId, $targetType);
        if ($control) { $control->delete(); return true; }
        return false;
    }

    /**
     * 检查用户访问权限
     */
    public function checkAccess(CheckAccessDTO $dto): array
    {
        $control = $this->getAccess($dto->contentType, $dto->targetId, $dto->targetType);
        if (!$control) return ['allowed' => true, 'reason' => '公开内容', 'preview' => ['allowed' => false, 'length' => 0]];
        if ($control->access_type === ContentAccessControl::ACCESS_TYPE_FREE) return ['allowed' => true, 'reason' => '免费公开', 'preview' => ['allowed' => false, 'length' => 0]];
        if (!$dto->userId) {
            if ($control->allow_guest_preview && $control->preview_length > 0) {
                return ['allowed' => false, 'reason' => '需要登录', 'preview' => ['allowed' => true, 'length' => $control->preview_length, 'is_guest' => true]];
            }
            return ['allowed' => false, 'reason' => '需要登录才能访问', 'preview' => []];
        }
        $user = User::find($dto->userId);
        if (!$user || $user->status != 1) return ['allowed' => false, 'reason' => '账户状态异常', 'preview' => []];
        
        switch ($control->access_type) {
            case ContentAccessControl::ACCESS_TYPE_MEMBER:
                return ['allowed' => true, 'reason' => '会员内容', 'preview' => []];
            case ContentAccessControl::ACCESS_TYPE_GROUP:
                foreach ($control->access_value_arr as $groupId) {
                    if (UserGroupRelation::isUserInGroup($dto->userId, (int)$groupId)) return ['allowed' => true, 'reason' => '会员组权限', 'preview' => []];
                }
                return ['allowed' => false, 'reason' => '不在允许的会员组中', 'preview' => []];
            case ContentAccessControl::ACCESS_TYPE_USER:
                return in_array($dto->userId, $control->access_value_arr) ? ['allowed' => true, 'reason' => '指定用户权限', 'preview' => []] : ['allowed' => false, 'reason' => '不在允许的用户列表中', 'preview' => []];
            default:
                return ['allowed' => false, 'reason' => '未知权限类型', 'preview' => []];
        }
    }

    /**
     * 获取内容预览文本
     */
    public function getPreviewText(string $content, int $previewLength): string
    {
        if ($previewLength <= 0) return '';
        $text = strip_tags($content);
        return mb_strlen($text) > $previewLength ? mb_substr($text, 0, $previewLength) . '...' : $text;
    }
}
```

- [ ] **Step 2: 验证语法**

```bash
cd backend && php -l app/service/ContentAccessService.php
```

---

#### Task 10: 创建 AuthService

**Files:**
- Create: `backend/app/service/AuthService.php`

- [ ] **Step 1: 创建 AuthService**

```php
<?php
declare (strict_types = 1);

namespace app\service;

use app\model\Admin;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use think\facade\Cache;

/**
 * 认证服务
 * 
 * 负责管理员认证相关的所有业务逻辑
 */
class AuthService
{
    const TOKEN_BLACKLIST_PREFIX = 'token_blacklist:';

    /**
     * 生成 JWT Token
     */
    public function generateToken(Admin $admin, int $expire = 86400): string
    {
        $key = env('JWT_SECRET');
        if (empty($key) || strlen($key) < 32) throw new \RuntimeException('系统安全配置错误：JWT_SECRET 未设置或长度不足');
        $payload = ['admin_id' => $admin->id, 'username' => $admin->username, 'role_id' => $admin->role_id ?? null, 'iat' => time(), 'exp' => time() + $expire];
        return JWT::encode($payload, $key, 'HS256');
    }

    /**
     * 验证 JWT Token
     */
    public function verifyToken(string $token): object
    {
        if (Cache::get(self::TOKEN_BLACKLIST_PREFIX . md5($token))) throw new \RuntimeException('登录已过期，请重新登录');
        $key = env('JWT_SECRET');
        if (empty($key) || strlen($key) < 32) throw new \RuntimeException('系统安全配置错误');
        return JWT::decode($token, new Key($key, 'HS256'));
    }

    /**
     * 将 Token 加入黑名单
     */
    public function blacklistToken(string $token, int $ttl = 86400): void
    {
        Cache::set(self::TOKEN_BLACKLIST_PREFIX . md5($token), true, $ttl);
    }

    /**
     * 验证管理员账户状态
     */
    public function verifyAdminStatus(int $adminId): ?Admin
    {
        $admin = Admin::find($adminId);
        return ($admin && $admin->status == 1) ? $admin : null;
    }
}
```

- [ ] **Step 2: 验证语法**

```bash
cd backend && php -l app/service/AuthService.php
```

---

#### Task 11: 创建 PermissionService 和配置文件

**Files:**
- Create: `backend/app/service/PermissionService.php`
- Create: `backend/config/route-permissions.json`

- [ ] **Step 1: 创建 route-permissions.json**

```json
{
  "public_routes": [
    "auth/logout", "auth/info", "auth/password", "dashboard/stats",
    "upload/image", "upload/images", "admin/profile", "admin/password",
    "menu/authorizedTree", "system/info", "system/clearCache", "config/adminUiType"
  ],
  "menu_api_map": {
    "/dashboard": ["dashboard"], "/admin/list": ["admin"], "/role/list": ["role"],
    "/menu/list": ["menu"], "/config/list": ["config"], "/nav/list": ["nav"],
    "/system/user": ["user", "user-group"], "/module/list": ["module"],
    "/module/content/list": ["content", "content-access"],
    "/module/content/category/list": ["content", "category", "content-access"],
    "/module/page/list": ["page", "content-access"],
    "/module/wechat/config": ["wechat"], "/module/wechat/groups": ["wechat/group", "wechatuser"],
    "/module/guestbook/list": ["guestbook"], "/module/codegen/list": ["codegen"]
  }
}
```

- [ ] **Step 2: 创建 PermissionService**

```php
<?php
declare (strict_types = 1);

namespace app\service;

use app\model\Menu;
use think\facade\Cache;

/**
 * 权限检查服务
 * 
 * 负责 RBAC 权限检查的所有业务逻辑
 */
class PermissionService
{
    const CONFIG_PATH = 'route-permissions.json';

    public function getPublicRoutes(): array { $config = $this->loadConfig(); return $config['public_routes'] ?? []; }
    public function getMenuApiMap(): array { $config = $this->loadConfig(); return $config['menu_api_map'] ?? []; }

    public function isPublicRoute(string $routePath): bool
    {
        foreach ($this->getPublicRoutes() as $publicRoute) {
            if ($routePath === $publicRoute || strpos($routePath, $publicRoute) === 0) return true;
        }
        return false;
    }

    /**
     * 获取角色允许访问的 API 前缀列表
     */
    public function getAllowedApiPrefixes(array $permissionIds): array
    {
        $cacheKey = 'permission_api_prefixes:' . implode(',', $permissionIds);
        $cached = Cache::get($cacheKey);
        if ($cached !== null) return $cached;
        
        $menus = Menu::where('status', 1)->whereIn('id', $permissionIds)->select()->toArray();
        $prefixes = [];
        $menuApiMap = $this->getMenuApiMap();
        
        foreach ($menus as $menu) {
            $menuPath = $menu['path'] ?? '';
            if (empty($menuPath)) continue;
            if (isset($menuApiMap[$menuPath])) {
                $prefixes = array_merge($prefixes, $menuApiMap[$menuPath]);
            } else {
                $apiPrefix = preg_replace('/^module\//', '', ltrim($menuPath, '/'));
                if (!empty($apiPrefix)) $prefixes[] = $apiPrefix;
            }
        }
        $prefixes = array_values(array_unique($prefixes));
        Cache::set($cacheKey, $prefixes, 300);
        return $prefixes;
    }

    protected function loadConfig(): array
    {
        $configPath = config_path() . self::CONFIG_PATH;
        if (!file_exists($configPath)) return [];
        $content = file_get_contents($configPath);
        return $content ? (json_decode($content, true) ?: []) : [];
    }
}
```

- [ ] **Step 3: 验证语法**

```bash
cd backend && php -l app/service/PermissionService.php
```

---

#### Task 12: 创建 ErrorCode 常量

**Files:**
- Create: `backend/app/constants/ErrorCode.php`

- [ ] **Step 1: 创建 ErrorCode**

```php
<?php
declare (strict_types = 1);

namespace app\constants;

/**
 * 业务错误码常量
 */
class ErrorCode
{
    const UNAUTHORIZED = 401;
    const FORBIDDEN = 403;
    const NOT_FOUND = 404;
    const SERVER_ERROR = 500;
    const MODULE_NOT_INSTALLED = 1001;
    const MODULE_DISABLED = 1002;
    const WECHAT_SERVICE_DISABLED = 1003;
    const WECHAT_CONFIG_MISSING = 1004;
    const TOKEN_EXPIRED = 2001;
    const TOKEN_INVALID = 2002;
    const ACCOUNT_DISABLED = 2003;
    const NO_ROLE_ASSIGNED = 3001;
    const ROLE_DISABLED = 3002;
    const NO_PERMISSION = 3003;
}
```

- [ ] **Step 2: 验证语法**

```bash
cd backend && mkdir -p app/constants && php -l app/constants/ErrorCode.php
```

---

### 阶段二：后端业务重构

#### Task 13: 重构 BaseController 使用 Trait

**Files:**
- Modify: `backend/app/controller/BaseController.php`

- [ ] **Step 1: 重构 BaseController**

完全替换原文件内容：

```php
<?php
declare (strict_types = 1);

namespace app;

use think\App;
use think\exception\ValidateException;
use think\Validate;
use app\library\ResponseTrait;
use app\library\TreeBuilderTrait;
use app\library\PaginatorTrait;

/**
 * 控制器基础类
 * 
 * 提供控制器通用功能：
 * - 统一响应格式（ResponseTrait）
 * - 树形结构构建（TreeBuilderTrait）
 * - 分页处理（PaginatorTrait）
 */
abstract class BaseController
{
    use ResponseTrait;
    use TreeBuilderTrait;
    use PaginatorTrait;

    protected $request;
    protected $app;
    protected $batchValidate = false;
    protected $middleware = [];

    public function __construct(App $app)
    {
        $this->app = $app;
        $this->request = $this->app->request;
        $this->initialize();
    }

    protected function initialize() {}

    protected function validate(array $data, string|array $validate, array $message = [], bool $batch = false)
    {
        if (is_array($validate)) {
            $v = new Validate();
            $v->rule($validate);
        } else {
            if (strpos($validate, '.')) [$validate, $scene] = explode('.', $validate);
            $class = false !== strpos($validate, '\\') ? $validate : $this->app->parseClass('validate', $validate);
            $v = new $class();
            if (!empty($scene)) $v->scene($scene);
        }
        $v->message($message);
        if ($batch || $this->batchValidate) $v->batch(true);
        return $v->failException(true)->check($data);
    }

    /**
     * 查找模型或抛出 404 异常
     */
    protected function findModelOrFail(string $modelClass, $id, string $notFoundMessage = '记录不存在', array $with = [])
    {
        $modelInstance = new $modelClass();
        $pkField = $modelInstance->getPk() ?? 'id';
        $query = $modelClass::where($pkField, $id);
        if ($with) $query->with($with);
        $model = $query->find();
        if (!$model) throw new \think\exception\HttpException(404, $notFoundMessage);
        return $model;
    }

    /**
     * 标准列表查询方法
     */
    protected function listQuery(string $modelClass, array $conditions = [], array $orderBy = [['id', 'desc']], array $with = [])
    {
        $page = (int)request()->get('page', 1);
        $limit = (int)request()->get('limit', 10);
        $query = new $modelClass();
        if ($with) foreach ($with as $relation) $query = $query->with($relation);
        if ($orderBy) foreach ($orderBy as $order) $query = $query->order($order[0], $order[1] ?? 'desc');
        foreach ($conditions as $condition) {
            $field = $condition['field'];
            $type = $condition['type'] ?? 'exact';
            $param = request()->get($field);
            if ($param === null || $param === '' || (is_string($param) && trim($param) === '')) continue;
            if ($type === 'keyword') {
                $searchFields = $condition['search_fields'] ?? $field;
                $fields = explode('|', (string)$searchFields);
                $searchValue = (string)$param;
                if ($searchValue === '') continue;
                $escapedValue = str_replace(['%', '_'], ['\%', '\_'], $searchValue);
                $query = $query->where(function ($q) use ($fields, $escapedValue) {
                    foreach ($fields as $i => $f) {
                        if ($i === 0) $q->where(trim($f), 'like', '%' . $escapedValue . '%');
                        else $q->whereOr(trim($f), 'like', '%' . $escapedValue . '%');
                    }
                });
            } elseif ($type === 'like') {
                $escapedParam = str_replace(['%', '_'], ['\%', '\_'], (string)$param);
                $query = $query->where($field, 'like', '%' . $escapedParam . '%');
            } else {
                $query = $query->where($field, $param);
            }
        }
        return $this->paginateQuery($query, $page, $limit);
    }

    /**
     * 获取当前登录管理员 ID
     */
    protected function getAdminId(): int { return (int)(request()->admin_id ?? 0); }
}
```

- [ ] **Step 2: 验证语法**

```bash
cd backend && php -l app/controller/BaseController.php
```

---

#### Task 14: 重构 admin/BaseController

**Files:**
- Modify: `backend/app/controller/admin/BaseController.php`

- [ ] **Step 1: 替换 admin/BaseController**

```php
<?php
declare (strict_types = 1);

namespace app\controller\admin;

use app\controller\BaseController as Base;

/**
 * 后台管理控制器基类
 */
class BaseController extends Base
{
    protected string $modelName = '';
    protected string $notFoundMessage = '记录不存在';

    protected function initialize(): void { parent::initialize(); }
}
```

- [ ] **Step 2: 验证语法**

```bash
cd backend && php -l app/controller/admin/BaseController.php
```

---

#### Task 15: 重构 ContentAccessController

**Files:**
- Modify: `backend/app/controller/admin/ContentAccessController.php`

- [ ] **Step 1: 替换 ContentAccessController**

```php
<?php
declare (strict_types = 1);

namespace app\controller\admin;

use app\service\ContentAccessService;
use app\dto\ContentAccessDTO;
use app\dto\BatchAccessDTO;
use app\dto\CheckAccessDTO;
use app\model\ContentAccessControl;
use app\model\UserGroup;
use app\model\User;

/**
 * 内容访问权限配置控制器
 * 
 * 所有业务逻辑已委托给 ContentAccessService
 */
class ContentAccessController extends BaseController
{
    protected ContentAccessService $accessService;

    public function __construct(\think\App $app)
    {
        parent::__construct($app);
        $this->accessService = new ContentAccessService();
    }

    public function list()
    {
        $data = $this->listQuery(ContentAccessControl::class, [
            ['field' => 'content_type'], ['field' => 'target_type'], ['field' => 'access_type'], ['field' => 'target_id'],
        ], [['id', 'desc']]);
        return $this->success($data);
    }

    public function get($contentType, $targetId, $targetType = 'content')
    {
        $control = $this->accessService->getAccess($contentType, $targetId, $targetType);
        if (!$control) {
            return $this->success(['content_type' => $contentType, 'target_id' => $targetId, 'target_type' => $targetType, 'access_type' => 'free', 'access_value' => [], 'allow_guest_preview' => 0, 'preview_length' => 0, 'is_configured' => false]);
        }
        return $this->success(['content_type' => $control->content_type, 'target_id' => $control->target_id, 'target_type' => $control->target_type, 'access_type' => $control->access_type, 'access_value' => $control->access_value_arr, 'allow_guest_preview' => $control->allow_guest_preview, 'preview_length' => $control->preview_length, 'is_configured' => true]);
    }

    public function save()
    {
        try { $dto = ContentAccessDTO::fromRequest(request()->post()); }
        catch (\InvalidArgumentException $e) { return $this->error($e->getMessage()); }
        $result = $this->accessService->setAccess($dto);
        return $result['success'] ? $this->success(['id' => $result['id']], $result['message']) : $this->error($result['message']);
    }

    public function batchSet()
    {
        try { $dto = BatchAccessDTO::fromRequest(request()->post()); }
        catch (\InvalidArgumentException $e) { return $this->error($e->getMessage()); }
        $result = $this->accessService->batchSetAccess($dto);
        return $this->success($result, $result['message']);
    }

    public function delete($contentType, $targetId, $targetType = 'content')
    {
        return $this->accessService->removeAccess($contentType, $targetId, $targetType)
            ? $this->success(null, '权限配置已删除，内容恢复为公开状态')
            : $this->error('权限配置不存在');
    }

    public function batchDelete()
    {
        $ids = request()->post('ids', []);
        if (empty($ids)) return $this->error('请选择要删除的权限配置');
        $count = ContentAccessControl::whereIn('id', $ids)->delete();
        return $this->success(null, "已删除{$count}个权限配置");
    }

    public function checkAccess()
    {
        try { $dto = CheckAccessDTO::fromRequest(request()->post()); }
        catch (\InvalidArgumentException $e) { return $this->error($e->getMessage()); }
        return $this->success($this->accessService->checkAccess($dto));
    }

    public function getGroups()
    {
        $groups = UserGroup::where('status', 1)->order('level', 'asc')->select();
        $list = [];
        foreach ($groups as $group) $list[] = ['id' => $group->id, 'name' => $group->name, 'level' => $group->level, 'level_text' => $group->level_text, 'price_format' => $group->price_format, 'duration_text' => $group->duration_text];
        return $this->success($list);
    }

    public function getUsers()
    {
        $keyword = request()->get('keyword', '');
        $query = User::where('status', 1);
        if ($keyword) $query->where(function($q) use ($keyword) { $q->whereLike('username', "%{$keyword}%")->whereOr('nickname', 'like', "%{$keyword}%"); });
        $users = $query->order('id', 'desc')->limit(50)->select();
        $list = [];
        foreach ($users as $user) $list[] = ['id' => $user->id, 'username' => $user->username, 'nickname' => $user->nickname, 'vip_status' => $user->getVipStatusText()];
        return $this->success($list);
    }

    public function getStats()
    {
        $stats = [
            'total' => ContentAccessControl::count(),
            'free' => ContentAccessControl::where('access_type', 'free')->count(),
            'member' => ContentAccessControl::where('access_type', 'member')->count(),
            'group' => ContentAccessControl::where('access_type', 'group')->count(),
            'user' => ContentAccessControl::where('access_type', 'user')->count(),
            'content' => ContentAccessControl::where('content_type', 'content')->count(),
            'page' => ContentAccessControl::where('content_type', 'page')->count(),
        ];
        return $this->success($stats);
    }
}
```

- [ ] **Step 2: 验证语法**

```bash
cd backend && php -l app/controller/admin/ContentAccessController.php
```

---

#### Task 16: 重构 Auth 中间件

**Files:**
- Modify: `backend/app/middleware/Auth.php`

- [ ] **Step 1: 替换 Auth 中间件**

```php
<?php
declare (strict_types = 1);

namespace app\middleware;

use app\service\AuthService;
use think\Request;

/**
 * 管理员认证中间件
 * 
 * 业务逻辑已委托给 AuthService
 */
class Auth
{
    protected AuthService $authService;

    public function __construct() { $this->authService = new AuthService(); }

    public function handle(Request $request, \Closure $next)
    {
        $token = $request->header('Authorization');
        if (!$token) return json(['code' => 401, 'message' => '未登录', 'data' => null], 401);

        $token = str_replace('Bearer ', '', $token);

        try {
            $decoded = $this->authService->verifyToken($token);
            $admin = $this->authService->verifyAdminStatus($decoded->admin_id);
            if (!$admin) return json(['code' => 401, 'message' => '账号已被禁用或删除', 'data' => null], 401);
            $request->admin_id = $decoded->admin_id;
            $request->admin = (array)$decoded;
        } catch (\Firebase\JWT\ExpiredException $e) {
            return json(['code' => 401, 'message' => '登录已过期，请重新登录', 'data' => null], 401);
        } catch (\Firebase\JWT\SignatureInvalidException $e) {
            return json(['code' => 401, 'message' => '登录验证失败', 'data' => null], 401);
        } catch (\RuntimeException $e) {
            return json(['code' => 401, 'message' => $e->getMessage(), 'data' => null], 401);
        } catch (\Exception $e) {
            return json(['code' => 401, 'message' => '登录已过期', 'data' => null], 401);
        }

        return $next($request);
    }
}
```

- [ ] **Step 2: 验证语法**

```bash
cd backend && php -l app/middleware/Auth.php
```

---

#### Task 17: 重构 PermissionCheck 中间件

**Files:**
- Modify: `backend/app/middleware/PermissionCheck.php`

- [ ] **Step 1: 替换 PermissionCheck 中间件**

```php
<?php
declare (strict_types = 1);

namespace app\middleware;

use app\model\Admin;
use app\service\PermissionService;
use think\Request;

/**
 * 权限检查中间件
 * 
 * 业务逻辑已委托给 PermissionService
 */
class PermissionCheck
{
    protected PermissionService $permissionService;

    public function __construct() { $this->permissionService = new PermissionService(); }

    public function handle(Request $request, \Closure $next)
    {
        $adminId = $request->admin_id ?? 0;
        if (!$adminId) return json(['code' => 401, 'message' => '未登录', 'data' => null], 401);

        $admin = Admin::with('role')->find($adminId);
        if (!$admin) return json(['code' => 401, 'message' => '账号不存在', 'data' => null], 401);
        if ($admin->id == 1) { $request->admin = $admin; return $next($request); }

        $role = $admin->role;
        if (!$role) return json(['code' => 403, 'message' => '未分配角色，请联系管理员', 'data' => null], 403);
        if ($role->status != 1) return json(['code' => 403, 'message' => '角色已禁用，请联系管理员', 'data' => null], 403);
        if ($role->permission_ids === '*') { $request->admin = $admin; return $next($request); }

        $routePath = $this->getRoutePath($request);
        if ($this->permissionService->isPublicRoute($routePath)) { $request->admin = $admin; return $next($request); }
        if (!$this->checkPermission($role, $routePath)) return json(['code' => 403, 'message' => '无权限访问', 'data' => null], 403);

        $request->admin = $admin;
        return $next($request);
    }

    protected function getRoutePath(Request $request): string
    {
        $path = $request->path();
        $prefix = config('route-prefix.admin.prefix', 'api/admin/v1');
        if (strpos($path, $prefix . '/') === 0) $path = substr($path, strlen($prefix) + 1);
        return preg_replace('/\/\d+(?=\/|$)/', '', $path);
    }

    protected function checkPermission($role, string $routePath): bool
    {
        if (empty($role->permission_ids)) return false;
        $permissionIds = array_filter(array_map('intval', explode(',', $role->permission_ids)));
        if (empty($permissionIds)) return false;
        $allowedApiPrefixes = $this->permissionService->getAllowedApiPrefixes($permissionIds);
        foreach ($allowedApiPrefixes as $prefix) {
            if ($routePath === $prefix || strpos($routePath, $prefix . '/') === 0) return true;
        }
        return false;
    }
}
```

- [ ] **Step 2: 验证语法**

```bash
cd backend && php -l app/middleware/PermissionCheck.php
```

---

#### Task 18: 修复 ModuleLoader SQL 安全隐患

**Files:**
- Modify: `backend/app/service/ModuleLoader.php`

- [ ] **Step 1: 修改 backupTable 方法（替换第 266-302 行）**

将 `SHOW TABLES LIKE '{$tableName}'` 改为参数化查询：

```php
    public static function backupTable(string $tableName): ?string
    {
        try {
            // 使用参数化查询检查表是否存在
            $tables = Db::query("SHOW TABLES LIKE ?", [$tableName]);
            if (empty($tables)) {
                Log::info("Table not found: {$tableName}, skip backup");
                return 'skipped_' . $tableName;
            }

            $backupTableName = $tableName . '_' . date('YmdHis');
            $existingBackup = Db::query("SHOW TABLES LIKE ?", [$backupTableName]);
            if (!empty($existingBackup)) $backupTableName .= '_' . mt_rand(1000, 9999);

            // 使用 PDO 执行 DDL，表名由系统生成，非用户输入，不存在注入风险
            $pdo = Db::getPdo();
            $safeTableName = '`' . str_replace('`', '``', $tableName) . '`';
            $safeBackupTableName = '`' . str_replace('`', '``', $backupTableName) . '`';
            $pdo->exec("CREATE TABLE {$safeBackupTableName} LIKE {$safeTableName}");
            try { $pdo->exec("INSERT INTO {$safeBackupTableName} SELECT * FROM {$safeTableName}"); }
            catch (\Exception $e) { Log::warning("Copy data failed for table {$tableName}: " . $e->getMessage()); }

            Log::info("Table backed up: {$tableName} -> {$backupTableName}");
            return $backupTableName;
        } catch (\Exception $e) {
            Log::error("Failed to backup table {$tableName}: " . $e->getMessage());
            return null;
        }
    }
```

- [ ] **Step 2: 修改 executeSql 方法使用事务**

```php
    public static function executeSql(string $code, string $type = 'install'): bool
    {
        $sqlFile = self::getSqlPath($code, $type);
        if (!file_exists($sqlFile)) {
            Log::warning("Module SQL file not found: {$code}/{$type}.sql");
            return true;
        }

        try {
            $sql = file_get_contents($sqlFile);
            $statements = self::parseSql($sql);
            $pdo = Db::getPdo();
            $pdo->beginTransaction();
            foreach ($statements as $statement) {
                if (trim($statement)) $pdo->exec($statement);
            }
            $pdo->commit();
            Log::info("Execute {$code} {$type} SQL success");
            return true;
        } catch (\Exception $e) {
            if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
            Log::error("Execute {$code} {$type} SQL failed: " . $e->getMessage());
            return false;
        }
    }
```

- [ ] **Step 3: 验证语法**

```bash
cd backend && php -l app/service/ModuleLoader.php
```

---

#### Task 19: 瘦身 Content/AdminController

**Files:**
- Modify: `backend/modules/content/backend/controller/AdminController.php`

- [ ] **Step 1: 替换内容管理控制器**

```php
<?php
declare (strict_types = 1);

namespace app\modules\content\controller;

use app\modules\content\model\Content as ContentModel;
use app\controller\admin\BaseController;
use app\service\ContentAccessService;
use app\dto\CheckAccessDTO;
use app\repository\ContentRepository;

/**
 * 内容管理后台控制器
 * 
 * 业务逻辑已委托给 ContentRepository 和 ContentAccessService
 */
class AdminController extends BaseController
{
    protected ContentRepository $contentRepository;
    protected ContentAccessService $accessService;
    protected string $modelName = ContentModel::class;
    protected string $notFoundMessage = '内容不存在';

    public function __construct(\think\App $app)
    {
        parent::__construct($app);
        $this->contentRepository = new ContentRepository();
        $this->accessService = new ContentAccessService();
    }

    public function list()
    {
        $data = $this->listQuery($this->modelName, [
            ['field' => 'catid'],
            ['field' => 'keyword', 'type' => 'keyword', 'search_fields' => 'title|subtitle'],
            ['field' => 'status'],
            ['field' => 'flag', 'type' => 'like'],
        ], [['listorder', 'asc'], ['id', 'desc']], ['category']);
        return $this->success($data);
    }

    public function listWithAccess()
    {
        $categoryId = request()->get('catid', 0);
        $keyword = request()->get('keyword', '');
        $page = request()->get('page', 1);
        $limit = request()->get('limit', 10);
        $userId = $this->getUserId();
        
        $query = ContentModel::where('status', 1);
        if ($categoryId > 0) $query->where('category_id', $categoryId);
        if ($keyword) $query->whereLike('title|subtitle', "%{$keyword}%");
        
        $total = $query->count();
        $contents = $query->order('listorder', 'asc')->order('id', 'desc')->page($page, $limit)->select();
        
        $list = [];
        foreach ($contents as $content) {
            $item = $content->toArray();
            $checkDTO = new CheckAccessDTO();
            $checkDTO->contentType = 'content';
            $checkDTO->targetId = $content->id;
            $checkDTO->targetType = 'content';
            $checkDTO->userId = $userId > 0 ? (int)$userId : null;
            $accessResult = $this->accessService->checkAccess($checkDTO);
            $item['access_info'] = ['allowed' => $accessResult['allowed'], 'reason' => $accessResult['reason'], 'preview' => $accessResult['preview']];
            if (!$accessResult['allowed'] && $accessResult['preview']['allowed']) {
                $item['preview_content'] = $this->accessService->getPreviewText($content->content, $accessResult['preview']['length']);
                $item['content'] = '【需要权限才能查看完整内容】';
            } elseif (!$accessResult['allowed']) {
                $item['content'] = '【无访问权限】';
            }
            if ($accessResult['allowed']) $item['has_full_access'] = true;
            $list[] = $item;
        }
        
        return $this->success(['list' => $list, 'total' => $total, 'page' => (int)$page, 'limit' => (int)$limit, 'user_id' => $userId, 'has_login' => $userId > 0]);
    }

    public function checkAccess($slug)
    {
        $userId = $this->getUserId();
        $content = is_numeric($slug) ? ContentModel::find((int)$slug) : ContentModel::where('slug', $slug)->find();
        if (!$content) throw new \think\exception\HttpException(404, $this->notFoundMessage);

        $checkDTO = new CheckAccessDTO();
        $checkDTO->contentType = 'content';
        $checkDTO->targetId = (int)$content->id;
        $checkDTO->targetType = 'content';
        $checkDTO->userId = $userId > 0 ? (int)$userId : null;
        $result = $this->accessService->checkAccess($checkDTO);

        if ($result['allowed']) $result['content'] = $content;
        elseif ($result['preview']['allowed']) $result['preview_content'] = $this->accessService->getPreviewText($content->content, $result['preview']['length']);

        return $this->success($result);
    }

    public function detail($id)
    {
        $content = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage, ['category']);
        return $this->success($content);
    }

    public function add()
    {
        $data = request()->only(['title', 'subtitle', 'catid', 'thumb', 'description', 'content', 'seo_title', 'seo_keywords', 'seo_description', 'flag', 'status', 'listorder', 'author', 'source']);
        if (empty($data['title'])) return $this->error('标题不能为空');
        $data['catid'] = $data['catid'] ?? 0;
        $data['status'] = $data['status'] ?? 1;
        $data['listorder'] = $data['listorder'] ?? 0;
        $data['inputtime'] = time();
        $data['updatetime'] = time();
        if (isset($data['flag']) && is_array($data['flag'])) $data['flag'] = implode(',', $data['flag']);
        $content = ContentModel::create($data);
        return $this->success($content, '添加成功');
    }

    public function edit($id)
    {
        $content = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $data = request()->only(['title', 'subtitle', 'catid', 'thumb', 'description', 'content', 'seo_title', 'seo_keywords', 'seo_description', 'flag', 'status', 'listorder', 'author', 'source']);
        if (isset($data['flag']) && is_array($data['flag'])) $data['flag'] = implode(',', $data['flag']);
        $data['updatetime'] = time();
        $content->save($data);
        return $this->success($content, '编辑成功');
    }

    public function delete($id)
    {
        $content = $this->findModelOrFail($this->modelName, $id, $this->notFoundMessage);
        $content->delete();
        return $this->success(null, '删除成功');
    }

    public function batchDelete()
    {
        $ids = request()->post('ids', []);
        if (empty($ids)) return $this->error('请选择要删除的内容');
        ContentModel::destroy($ids);
        return $this->success(null, '批量删除成功');
    }

    public function batchMoveCategory()
    {
        $ids = request()->post('ids', []);
        $catid = request()->post('catid', 0);
        if (empty($ids)) return $this->error('请选择要移动的内容');
        $this->contentRepository->batchMoveCategory($ids, $catid);
        return $this->success(null, '批量移动成功');
    }

    public function batchAddFlag()
    {
        $ids = request()->post('ids', []);
        $flag = request()->post('flag', '');
        if (empty($ids) || empty($flag)) return $this->error('参数错误');
        $this->contentRepository->batchAddFlag($ids, $flag);
        return $this->success(null, '操作成功');
    }

    public function batchRemoveFlag()
    {
        $ids = request()->post('ids', []);
        $flag = request()->post('flag', '');
        if (empty($ids) || empty($flag)) return $this->error('参数错误');
        $this->contentRepository->batchRemoveFlag($ids, $flag);
        return $this->success(null, '操作成功');
    }

    public function getConfig()
    {
        $moduleJsonPath = root_path() . 'modules/content/module.json';
        if (file_exists($moduleJsonPath)) return $this->success(json_decode(file_get_contents($moduleJsonPath), true));
        return $this->success(['code' => 'content', 'name' => '内容管理', 'description' => '内容管理模块', 'version' => '1.0.0', 'author' => 'RskyCMS', 'icon' => 'Document', 'sort' => 10]);
    }

    public function saveConfig()
    {
        $data = request()->post();
        $moduleJsonPath = root_path() . 'modules/content/module.json';
        if (!file_exists($moduleJsonPath)) return $this->error('模块配置文件不存在');
        $moduleData = json_decode(file_get_contents($moduleJsonPath), true);
        foreach (['name', 'description', 'author', 'icon', 'sort'] as $field) {
            if (isset($data[$field])) $moduleData[$field] = $field === 'sort' ? (int)$data[$field] : $data[$field];
        }
        if (!isset($moduleData['config'])) $moduleData['config'] = [];
        foreach (['frontend_domain', 'detail_path', 'list_path'] as $field) {
            if (isset($data[$field])) $moduleData['config'][$field] = $data[$field];
        }
        return file_put_contents($moduleJsonPath, json_encode($moduleData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE))
            ? $this->success(null, '配置保存成功') : $this->error('配置保存失败');
    }

    protected function getUserId(): int
    {
        $userId = request()->header('X-User-Id', 0);
        return (int)($userId ?: session('user_id', 0));
    }
}
```

- [ ] **Step 2: 验证语法**

```bash
cd backend && php -l modules/content/backend/controller/AdminController.php
```

---

### 阶段三：前端重构

#### Task 20-22: 创建前端类型定义

**Files:**
- Create: `admin/src/types/api.ts`
- Create: `admin/src/types/access.ts`
- Create: `admin/src/types/content.ts`

- [ ] **Step 1: 创建 types/api.ts**

```typescript
/**
 * API 响应类型定义
 */

export interface ApiResponse<T = any> {
  code: number
  message: string
  data: T
  type?: string
}

export interface ApiData<T = any> extends ApiResponse<T> {
  code: 200 | 0
}

export interface PaginatedData<T> {
  list: T[]
  total: number
  page: number
  limit: number
}

export interface ListQueryParams {
  page?: number
  limit?: number
  keyword?: string
  sort?: string
  [key: string]: any
}
```

- [ ] **Step 2: 创建 types/access.ts**

```typescript
/**
 * 权限管理相关类型定义
 */

export enum AccessType {
  FREE = 'free',
  MEMBER = 'member',
  GROUP = 'group',
  USER = 'user',
}

export enum ContentType {
  CONTENT = 'content',
  PAGE = 'page',
}

export enum TargetType {
  CATEGORY = 'category',
  CONTENT = 'content',
  PAGE = 'page',
}

export interface AccessConfig {
  content_type: ContentType
  target_id: number
  target_type: TargetType
  access_type: AccessType
  access_value: number[]
  allow_guest_preview: number
  preview_length: number
  is_configured: boolean
}

export interface AccessCheckResult {
  allowed: boolean
  reason: string
  preview: { allowed: boolean; length: number; is_guest?: boolean }
  preview_content?: string
}

export interface UserGroupInfo {
  id: number; name: string; level: number; level_text: string; price_format: string; duration_text: string
}

export interface UserInfo {
  id: number; username: string; nickname: string; vip_status: string
}
```

- [ ] **Step 3: 创建 types/content.ts**

```typescript
/**
 * 内容管理相关类型定义
 */

export interface ContentItem {
  id: number; title: string; subtitle?: string; catid: number; thumb?: string;
  description?: string; content?: string; seo_title?: string; seo_keywords?: string;
  seo_description?: string; flag?: string; status: number; listorder: number;
  author?: string; source?: string; inputtime?: number; updatetime?: number;
  access_info?: { allowed: boolean; reason: string; preview: any }
}

export interface ContentFormData {
  title: string; subtitle?: string; catid: number; thumb?: string;
  description?: string; content?: string; seo_title?: string; seo_keywords?: string;
  seo_description?: string; flag?: string[]; status: number; listorder: number;
  author?: string; source?: string
}
```

- [ ] **Step 4: 验证 TypeScript 编译**

```bash
cd admin && npx tsc --noEmit src/types/api.ts src/types/access.ts src/types/content.ts 2>&1 | head -20
```

---

#### Task 23: 创建错误码常量

**Files:**
- Create: `admin/src/utils/errorCode.ts`

- [ ] **Step 1: 创建 errorCode.ts**

```typescript
/**
 * 业务错误码常量
 */

export const HttpStatus = {
  UNAUTHORIZED: 401,
  FORBIDDEN: 403,
  NOT_FOUND: 404,
  SERVER_ERROR: 500,
} as const

export const ErrorType = {
  WECHAT_SERVICE_DISABLED: 'wechat_service_disabled',
  WECHAT_CONFIG_MISSING: 'wechat_config_missing',
} as const

export const REQUEST_TIMEOUT = 10000
```

---

#### Task 24-26: 创建 API 层

**Files:**
- Create: `admin/src/api/content.ts`
- Create: `admin/src/api/access.ts`
- Create: `admin/src/api/module.ts`
- Create: `admin/src/api/index.ts`

- [ ] **Step 1: 创建 api/content.ts**

```typescript
/**
 * 内容管理相关 API
 */
import request from '@/utils/request'
import type { ApiResponse, PaginatedData, ListQueryParams } from '@/types/api'
import type { ContentItem, ContentFormData } from '@/types/content'

export const contentApi = {
  getList: (params: ListQueryParams = {}) => request.get<ApiResponse<PaginatedData<ContentItem>>>('/content/list', { params }),
  getDetail: (id: number) => request.get<ApiResponse<ContentItem>>(`/content/detail/${id}`),
  add: (data: ContentFormData) => request.post<ApiResponse>('/content/add', data),
  edit: (id: number, data: ContentFormData) => request.post<ApiResponse>(`/content/edit/${id}`, data),
  delete: (id: number) => request.post<ApiResponse>('/content/delete', { id }),
  batchDelete: (ids: number[]) => request.post<ApiResponse>('/content/batch-delete', { ids }),
  batchMoveCategory: (ids: number[], catid: number) => request.post<ApiResponse>('/content/batch-move-category', { ids, catid }),
  batchAddFlag: (ids: number[], flag: string) => request.post<ApiResponse>('/content/batch-add-flag', { ids, flag }),
  batchRemoveFlag: (ids: number[], flag: string) => request.post<ApiResponse>('/content/batch-remove-flag', { ids, flag }),
  getConfig: () => request.get<ApiResponse>('/content/config'),
  saveConfig: (data: Record<string, any>) => request.post<ApiResponse>('/content/config', data),
}
```

- [ ] **Step 2: 创建 api/access.ts**

```typescript
/**
 * 权限管理相关 API
 */
import request from '@/utils/request'
import type { ApiResponse, PaginatedData, ListQueryParams } from '@/types/api'
import type { AccessConfig, AccessCheckResult, UserGroupInfo, UserInfo } from '@/types/access'

export const accessApi = {
  getList: (params: ListQueryParams = {}) => request.get<ApiResponse<PaginatedData<AccessConfig>>>('/access/list', { params }),
  get: (contentType: string, targetId: number, targetType = 'content') => request.get<ApiResponse<AccessConfig>>(`/access/${contentType}/${targetId}/${targetType}`),
  save: (data: Partial<AccessConfig>) => request.post<ApiResponse>('/access/save', data),
  batchSet: (data: { content_type: string; target_ids: number[]; target_type: string; access_type: string; access_value?: number[]; allow_guest_preview?: boolean; preview_length?: number }) => request.post<ApiResponse>('/access/batch-set', data),
  delete: (contentType: string, targetId: number, targetType = 'content') => request.post<ApiResponse>(`/access/delete/${contentType}/${targetId}/${targetType}`),
  batchDelete: (ids: number[]) => request.post<ApiResponse>('/access/batch-delete', { ids }),
  checkAccess: (data: { content_type: string; target_id: number; target_type: string; user_id?: number }) => request.post<ApiResponse<AccessCheckResult>>('/access/check-access', data),
  getGroups: () => request.get<ApiResponse<UserGroupInfo[]>>('/access/groups'),
  getUsers: (keyword = '') => request.get<ApiResponse<UserInfo[]>>('/access/users', { params: { keyword } }),
  getStats: () => request.get<ApiResponse<Record<string, number>>>('/access/stats'),
}
```

- [ ] **Step 3: 创建 api/module.ts**

```typescript
/**
 * 模块管理相关 API
 */
import request from '@/utils/request'
import type { ApiResponse, ListQueryParams } from '@/types/api'

export interface ModuleInfo {
  code: string; name: string; description: string; version: string;
  author: string; icon: string; is_system: number; is_installed: number; status: number; sort: number
}

export const moduleApi = {
  getList: (params: ListQueryParams = {}) => request.get<ApiResponse<ModuleInfo[]>>('/module/list', { params }),
  sync: () => request.post<ApiResponse>('/module/sync'),
  getDetail: (code: string) => request.get<ApiResponse<ModuleInfo>>(`/module/detail/${code}`),
  install: (code: string) => request.post<ApiResponse>(`/module/install/${code}`),
  uninstall: (code: string, keepData = false) => request.post<ApiResponse>(`/module/uninstall/${code}`, { keepData }),
  getConfig: (code: string) => request.get<ApiResponse>(`/module/config/${code}`),
  saveConfig: (code: string, data: Record<string, any>) => request.post<ApiResponse>(`/module/config/${code}`, data),
}
```

- [ ] **Step 4: 创建 api/index.ts**

```typescript
/**
 * API 统一导出
 */
export { contentApi } from './content'
export { accessApi } from './access'
export { moduleApi } from './module'
```

---

#### Task 27: 重构 request.ts

**Files:**
- Modify: `admin/src/utils/request.ts`

- [ ] **Step 1: 替换 request.ts**

```typescript
/**
 * HTTP 请求工具封装
 */
import axios from 'axios'
import { ElMessage, ElMessageBox } from 'element-plus'
import { useUserStore } from '@/stores/user'
import router from '@/router'
import config from '@/config'
import { HttpStatus, ErrorType, REQUEST_TIMEOUT } from './errorCode'

const request = axios.create({ baseURL: config.api.baseURL, timeout: REQUEST_TIMEOUT })

request.interceptors.request.use(
  (config) => {
    const userStore = useUserStore()
    if (userStore.token) config.headers.Authorization = `Bearer ${userStore.token}`
    return config
  },
  (error) => Promise.reject(error)
)

/**
 * 处理微信服务错误
 */
function handleWechatError(message: string): void {
  ElMessageBox.alert(message || '微信公众号服务未配置', '提示', {
    confirmButtonText: '前往配置',
    callback: () => router.push('/wechat-config'),
  })
}

/**
 * 记录请求失败详情（开发模式）
 */
function logRequestError(url: string | undefined, details: Record<string, any>): void {
  if (import.meta.env.VITE_ENABLE_REQUEST_LOG === 'true') {
    console.error('请求失败详情:', { url, ...details })
  }
}

request.interceptors.response.use(
  (response) => {
    const res = response.data as any
    if (typeof res !== 'object' || res === null) {
      logRequestError(response.config?.url, { message: '服务器返回了无效的数据格式' })
      ElMessage.error('服务器返回了无效的数据格式，请联系管理员')
      return Promise.reject(new Error('服务器返回了无效的数据格式'))
    }
    if (res.code !== 200 && res.code !== 0) {
      logRequestError(response.config?.url, { code: res.code, message: res.message, type: res.type })
      if (res.type === ErrorType.WECHAT_SERVICE_DISABLED || res.type === ErrorType.WECHAT_CONFIG_MISSING) {
        handleWechatError(res.message)
      } else {
        ElMessage.error(res.message || res.msg || '请求失败')
      }
      return Promise.reject(new Error(res.message || res.msg || '请求失败'))
    }
    return res
  },
  (error) => {
    const status = error.response?.status
    const data = error.response?.data as any
    let message = data?.message || error.message || '网络错误'
    logRequestError(error.config?.url, { status, code: data?.code, message, type: data?.type })

    if (data?.type === ErrorType.WECHAT_SERVICE_DISABLED || data?.type === ErrorType.WECHAT_CONFIG_MISSING) {
      handleWechatError(data.message)
    } else if (status === HttpStatus.UNAUTHORIZED) {
      const userStore = useUserStore()
      userStore.logout()
      ElMessage.error('登录已过期，请重新登录')
      window.location.href = '/login'
    } else if (status === HttpStatus.SERVER_ERROR) {
      ElMessage.error('服务器内部错误，请联系管理员')
    } else if (status === HttpStatus.NOT_FOUND) {
      ElMessage.error('接口不存在: ' + (error.config?.url || ''))
    } else if (!status && error.code === 'ECONNABORTED') {
      ElMessage.error('请求超时，请稍后重试')
    } else if (!status && !error.response) {
      ElMessage.error('网络连接失败，请检查网络或服务器状态')
    } else {
      ElMessage.error(message)
    }
    return Promise.reject(error)
  }
)

export default request
```

---

#### Task 28: 增强 useListPage.ts

**Files:**
- Modify: `admin/src/composables/useListPage.ts`

- [ ] **Step 1: 替换 useListPage.ts**

```typescript
/**
 * 列表页面组合式函数
 * 
 * 封装列表页的通用逻辑：分页、搜索、加载、删除、批量删除
 * 
 * 使用示例:
 * ```typescript
 * const { tableData, total, loading, queryForm, loadData, handleDelete } = useListPage({
 *   apiUrl: '/content/list',
 *   pageSize: 20,
 *   defaultSort: 'id,desc',
 * })
 * ```
 */
import { ref, reactive } from 'vue'
import request from '@/utils/request'
import { ElMessage, ElMessageBox } from 'element-plus'
import type { ListQueryParams, PaginatedData, ApiResponse } from '@/types/api'

export interface SearchField {
  key: string
  label: string
  type?: 'input' | 'select' | 'date' | 'daterange'
}

export interface UseListPageOptions {
  apiUrl: string
  searchFields?: SearchField[]
  defaultSort?: string
  pageSize?: number
}

export interface UseListPageReturn<T = any> {
  tableData: ReturnType<typeof ref<T[]>>
  total: ReturnType<typeof ref<number>>
  loading: ReturnType<typeof ref<boolean>>
  moduleUninstalled: ReturnType<typeof ref<boolean>>
  queryForm: Record<string, any>
  loadData: () => Promise<void>
  resetFilter: () => void
  handleDelete: (row: T, idField?: string) => Promise<void>
  handleBatchDelete: (ids: number[], idField?: string) => Promise<void>
  handleSizeChange: (size: number) => void
  handleCurrentChange: (page: number) => void
}

export function useListPage<T = any>(options: UseListPageOptions): UseListPageReturn<T> {
  const { apiUrl, defaultSort, pageSize = 10 } = options

  const tableData = ref<T[]>([])
  const total = ref(0)
  const loading = ref(false)
  const moduleUninstalled = ref(false)

  const queryForm = reactive<ListQueryParams>({
    page: 1,
    limit: pageSize,
    keyword: '',
    ...(defaultSort ? { sort: defaultSort } : {}),
  })

  const initialQueryForm = { ...queryForm }

  /**
   * 加载数据
   */
  async function loadData(): Promise<void> {
    loading.value = true
    moduleUninstalled.value = false
    try {
      const params: Record<string, any> = { page: queryForm.page, limit: queryForm.limit }
      if (queryForm.keyword) params.keyword = queryForm.keyword
      for (const key of Object.keys(queryForm)) {
        if (key !== 'page' && key !== 'limit' && key !== 'keyword' && queryForm[key] !== '' && queryForm[key] !== undefined && queryForm[key] !== null) {
          params[key] = queryForm[key]
        }
      }
      const res = await request.get<ApiResponse<PaginatedData<T>>>({ url: apiUrl, params })
      if (res.code === 403 && res.data?.module) {
        moduleUninstalled.value = true
        tableData.value = []
        total.value = 0
        return
      }
      if (res.code === 200) {
        tableData.value = res.data?.list || []
        total.value = res.data?.total || 0
        queryForm.page = res.data?.page || queryForm.page
        queryForm.limit = res.data?.limit || queryForm.limit
      }
    } catch {
      tableData.value = []
      total.value = 0
    } finally {
      loading.value = false
    }
  }

  /**
   * 重置筛选条件
   */
  function resetFilter() {
    Object.assign(queryForm, { ...initialQueryForm, page: 1, limit: pageSize })
    loadData()
  }

  /**
   * 删除单条记录
   */
  async function handleDelete(row: T, idField: string = 'id') {
    try {
      await ElMessageBox.confirm('确定要删除该记录吗？', '提示', { confirmButtonText: '确定', cancelButtonText: '取消', type: 'warning' })
      const res = await request({ url: `${apiUrl}/delete`, method: 'POST', data: { [idField]: (row as any)[idField] } })
      if (res.code === 200) { ElMessage.success('删除成功'); loadData() }
      else ElMessage.error(res.message || '删除失败')
    } catch { /* cancelled */ }
  }

  /**
   * 批量删除记录
   */
  async function handleBatchDelete(ids: number[], idField: string = 'id') {
    if (!ids.length) { ElMessage.warning('请选择要删除的记录'); return }
    try {
      await ElMessageBox.confirm(`确定要删除选中的 ${ids.length} 条记录吗？`, '提示', { confirmButtonText: '确定', cancelButtonText: '取消', type: 'warning' })
      const res = await request({ url: `${apiUrl}/batch-delete`, method: 'POST', data: { ids } })
      if (res.code === 200) { ElMessage.success('批量删除成功'); loadData() }
      else ElMessage.error(res.message || '批量删除失败')
    } catch { /* cancelled */ }
  }

  function handleSizeChange(size: number) { queryForm.limit = size; queryForm.page = 1; loadData() }
  function handleCurrentChange(page: number) { queryForm.page = page; loadData() }

  return { tableData, total, loading, queryForm, moduleUninstalled, loadData, resetFilter, handleDelete, handleBatchDelete, handleSizeChange, handleCurrentChange }
}
```

---

#### Task 29: 增强 useFormPage.ts

**Files:**
- Modify: `admin/src/composables/useFormPage.ts`

- [ ] **Step 1: 替换 useFormPage.ts**

```typescript
/**
 * 表单页面组合式函数
 * 
 * 封装表单页的通用逻辑：加载详情、提交表单、重置表单
 * 
 * 使用示例:
 * ```typescript
 * const { form, loading, isEdit, handleSubmit, resetForm } = useFormPage({
 *   apiUrl: '/content',
 *   listRoute: '/content/list',
 *   defaultForm: { status: 1, listorder: 0 },
 * })
 * ```
 */
import { reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
import request from '@/utils/request'

export interface UseFormPageOptions {
  /** API 接口基础路径 */
  apiUrl: string
  /** 主键字段名 */
  idField?: string
  /** 表单默认值 */
  defaultForm?: Record<string, any>
  /** 提交成功后跳转的路由 */
  listRoute?: string
}

export interface UseFormPageReturn {
  /** 表单数据 */
  form: Record<string, any>
  /** 加载状态 */
  loading: ReturnType<typeof ref<boolean>>
  /** 是否为编辑模式 */
  isEdit: ReturnType<typeof ref<boolean>>
  /** 编辑的 ID */
  editId: ReturnType<typeof ref<number | null>>
  /** 加载详情 */
  loadDetail: (id: number) => Promise<void>
  /** 提交表单 */
  handleSubmit: () => Promise<void>
  /** 重置表单 */
  resetForm: () => void
}

export function useFormPage(options: UseFormPageOptions): UseFormPageReturn {
  const { apiUrl, idField = 'id', defaultForm = {}, listRoute } = options
  const route = useRoute()
  const router = useRouter()

  const form = reactive<Record<string, any>>({ ...defaultForm })
  const loading = ref(false)
  const editId = ref<number | null>(null)
  const isEdit = ref(false)

  const routeId = route.params[idField]
  if (routeId) { editId.value = Number(routeId); isEdit.value = true }

  /**
   * 加载详情数据
   */
  async function loadDetail(id: number) {
    loading.value = true
    try {
      const res = await request.get(`${apiUrl}/detail/${id}`)
      if (res.code === 200) {
        Object.keys(defaultForm).forEach((key) => { form[key] = defaultForm[key] })
        Object.keys(res.data).forEach((key) => { form[key] = res.data[key] })
      }
    } finally { loading.value = false }
  }

  /**
   * 提交表单
   */
  async function handleSubmit() {
    loading.value = true
    try {
      let res
      if (isEdit.value && editId.value !== null) {
        res = await request.post(`${apiUrl}/edit/${editId.value}`, form)
      } else {
        res = await request.post(`${apiUrl}/add`, form)
      }
      if (res.code === 200) {
        ElMessage.success(res.message || (isEdit.value ? '编辑成功' : '新增成功'))
        if (listRoute) router.push(listRoute)
        else router.back()
      }
    } finally { loading.value = false }
  }

  /**
   * 重置表单
   */
  function resetForm() {
    Object.keys(form).forEach((key) => { delete form[key] })
    Object.assign(form, { ...defaultForm })
  }

  if (isEdit.value && editId.value !== null) loadDetail(editId.value)

  return { form, loading, isEdit, editId, loadDetail, handleSubmit, resetForm }
}
```

---

#### Task 30: 创建路由映射配置

**Files:**
- Create: `admin/src/config/routeMappings.json`

- [ ] **Step 1: 创建 routeMappings.json**

```json
{
  "special_routes": {
    "WechatConfig": "config",
    "WechatGroupList": "groups",
    "WechatSceneList": "scenes",
    "WechatMessageList": "messages",
    "WechatUserList": "users",
    "WechatMenuList": "menu",
    "WechatMaterialList": "material",
    "AutoReplyList": "auto-reply",
    "WechatDiagnostics": "diagnostics",
    "MassSendList": "mass-send",
    "MassSend": "mass-send",
    "ApiRuleList": "api-rules"
  },
  "shared_components": {
    "ModuleConfig": "config-base"
  }
}
```

- [ ] **Step 2: 修改 auto-routes.ts 从配置读取**

在 `auto-routes.ts` 文件顶部添加导入，替换硬编码的 `SPECIAL_ROUTE_MAPPINGS` 和 `SHARED_COMPONENTS`：

```typescript
// 在文件顶部添加
import routeMappings from '@/config/routeMappings.json'

// 替换原有的 SPECIAL_ROUTE_MAPPINGS 常量
const SPECIAL_ROUTE_MAPPINGS: Record<string, string> = routeMappings.special_routes

// 替换原有的 SHARED_COMPONENTS 常量
const SHARED_COMPONENTS: Record<string, string> = routeMappings.shared_components
```

---

### 阶段四：文档更新

#### Task 31: 更新 RskyCMS 项目分析报告

**Files:**
- Modify: `.trae/documents/RskyCMS项目分析报告.md`

- [ ] **Step 1: 在文件末尾添加架构重构说明**

```markdown
---

## 六、架构重构记录（v3.6.0）

### 重构时间
2026-06-01

### 重构内容

#### 后端
1. **引入 Service 层**：业务逻辑从 Controller 和 Model 剥离到 Service 层
   - `ContentAccessService` - 内容访问权限服务
   - `AuthService` - 认证服务
   - `PermissionService` - 权限检查服务

2. **引入 Repository 模式**：数据访问层统一抽象
   - `BaseRepository` - 基础数据仓储
   - `ContentRepository` - 内容数据仓储
   - `ModuleRepository` - 模块数据仓储

3. **引入 DTO（数据传输对象）**：统一参数传递
   - `ListQueryDTO` - 列表查询 DTO
   - `ContentAccessDTO` - 权限配置 DTO
   - `BatchAccessDTO` - 批量权限 DTO
   - `CheckAccessDTO` - 权限检查 DTO

4. **Trait 复用**：替代多层继承
   - `ResponseTrait` - 统一响应
   - `TreeBuilderTrait` - 树形结构构建
   - `PaginatorTrait` - 分页处理

5. **配置化路由映射**：从硬编码改为 JSON 配置文件
   - `config/route-permissions.json` - 路由权限配置

6. **修复 SQL 安全隐患**：`ModuleLoader` 中的 SQL 执行改为 PDO 事务

#### 前端
1. **引入 API 层**：请求逻辑与组件解耦
   - `api/content.ts` - 内容管理 API
   - `api/access.ts` - 权限管理 API
   - `api/module.ts` - 模块管理 API

2. **类型增强**：完善 TypeScript 类型定义
   - `types/api.ts` - API 响应类型
   - `types/access.ts` - 权限类型
   - `types/content.ts` - 内容类型

3. **错误码常量**：消除硬编码
   - `utils/errorCode.ts` - 错误码常量

4. **配置化路由映射**：
   - `config/routeMappings.json` - 路由映射配置

### 架构对比

| 维度 | 重构前 | 重构后 |
|------|--------|--------|
| 架构模式 | MVC | Controller-Service-Repository-Model |
| 控制器职责 | 混合业务逻辑 | 仅处理请求/响应转换 |
| 模型职责 | 混合服务逻辑 | 纯数据定义和关联 |
| 代码复用 | 多层继承 | Trait 组合 |
| 参数传递 | 数组参数 | DTO 对象 |
| 前端请求 | 直接在组件中调用 | API 层封装 |
| 类型安全 | 大量 any | 完整 TypeScript 类型 |
| 路由映射 | 硬编码在类中 | JSON 配置文件 |

### 兼容性说明
- 所有 API 接口保持不变，前端无需修改调用方式
- 新增的 API 层是可选的，原有请求方式仍然可用
- 建议新开发的代码使用新的 API 层和类型定义
```

---

#### Task 32: 创建架构重构记录文档

**Files:**
- Create: `.trae/documents/架构重构记录.md`

- [ ] **Step 1: 创建完整的架构重构记录**

```markdown
# RskyCMS 架构重构记录

## 概述

本文档记录 RskyCMS v3.5.0 到 v3.6.0 的架构级重构过程，包括重构原因、方案、实施步骤和迁移指南。

## 重构原因

1. **控制器职责过重**：业务逻辑混在 Controller 和 Model 中，违反单一职责原则
2. **缺少 Service 层**：权限检查、认证等业务逻辑散落在控制器和模型中
3. **缺少 Repository 模式**：数据访问没有统一抽象
4. **缺少 DTO**：参数传递使用裸数组，缺乏类型安全
5. **前端请求逻辑分散**：API 调用直接在组件中编写，缺乏统一管理
6. **SQL 安全隐患**：ModuleLoader 中存在直接拼接 SQL 的问题
7. **硬编码严重**：路由映射、错误码等硬编码在类中

## 重构方案

采用 Service-Repository-DTO 分层架构，前端引入 API 层和完整 TypeScript 类型。

## 文件变更清单

### 新建文件（后端）
- `backend/app/library/ResponseTrait.php`
- `backend/app/library/TreeBuilderTrait.php`
- `backend/app/library/PaginatorTrait.php`
- `backend/app/dto/ListQueryDTO.php`
- `backend/app/dto/ContentAccessDTO.php`
- `backend/app/dto/BatchAccessDTO.php`
- `backend/app/dto/CheckAccessDTO.php`
- `backend/app/repository/BaseRepository.php`
- `backend/app/repository/ContentRepository.php`
- `backend/app/repository/ModuleRepository.php`
- `backend/app/service/ContentAccessService.php`
- `backend/app/service/AuthService.php`
- `backend/app/service/PermissionService.php`
- `backend/app/constants/ErrorCode.php`
- `backend/config/route-permissions.json`

### 新建文件（前端）
- `admin/src/api/index.ts`
- `admin/src/api/content.ts`
- `admin/src/api/access.ts`
- `admin/src/api/module.ts`
- `admin/src/types/api.ts`
- `admin/src/types/access.ts`
- `admin/src/types/content.ts`
- `admin/src/utils/errorCode.ts`
- `admin/src/config/routeMappings.json`

### 修改文件
- 后端：12 个文件（Controller、Middleware、Service、Model）
- 前端：4 个文件（request.ts、useListPage.ts、useFormPage.ts、auto-routes.ts）

## 迁移指南

### 后端迁移

#### 1. 控制器瘦身
将业务逻辑从控制器移到 Service：

```php
// 重构前
public function save() {
    $data = request()->post();
    // 业务逻辑...
    ContentAccessControl::setAccess(...);
    return $this->success(...);
}

// 重构后
public function save() {
    try {
        $dto = ContentAccessDTO::fromRequest(request()->post());
    } catch (\InvalidArgumentException $e) {
        return $this->error($e->getMessage());
    }
    $result = $this->accessService->setAccess($dto);
    return $result['success'] ? $this->success(['id' => $result['id']], $result['message']) : $this->error($result['message']);
}
```

#### 2. 使用 Repository 进行数据访问

```php
// 重构前
$contents = Content::where('catid', $categoryId)->select();

// 重构后
$contents = $this->contentRepository->findByCategory($categoryId);
```

#### 3. 使用 DTO 传递参数

```php
// 重构前
public function save() {
    $data = request()->post();
    // 手动验证...
}

// 重构后
public function save() {
    $dto = ContentAccessDTO::fromRequest(request()->post());
    // DTO 已包含验证...
}
```

### 前端迁移

#### 1. 使用 API 层

```typescript
// 重构前
const res = await request.get('/content/list', { params })

// 重构后
const res = await contentApi.getList(params)
```

#### 2. 使用类型定义

```typescript
// 重构前
const tableData = ref<any[]>([])

// 重构后
const tableData = ref<ContentItem[]>([])
```

## 测试建议

1. 所有现有 API 接口应保持兼容
2. 重点测试权限检查、认证、模块安装/卸载等核心功能
3. 前端所有列表页和表单页应正常工作
```

---

## 自审清单

### 1. 规格覆盖检查

| 需求 | 对应 Task | 状态 |
|------|-----------|------|
| 后端 Service 层 | Task 9, 10, 11 | ✅ |
| 后端 Repository 层 | Task 6, 7, 8 | ✅ |
| 后端 DTO | Task 4, 5 | ✅ |
| 后端 Trait | Task 1, 2, 3, 13 | ✅ |
| 后端控制器瘦身 | Task 15, 19 | ✅ |
| 中间件优化 | Task 16, 17 | ✅ |
| SQL 安全修复 | Task 18 | ✅ |
| 前端 API 层 | Task 24, 25, 26, 27 | ✅ |
| 前端类型增强 | Task 20, 21, 22 | ✅ |
| 前端错误码常量 | Task 23 | ✅ |
| 前端 Composables 增强 | Task 28, 29 | ✅ |
| 配置化路由映射 | Task 11, 30 | ✅ |
| 文档更新 | Task 31, 32 | ✅ |

### 2. 占位符扫描
- 无 TBD/TODO
- 所有步骤均包含完整代码
- 所有验证命令均已提供

### 3. 类型一致性
- 所有 DTO 使用一致的命名规范（XxxDTO）
- 所有 Service 使用一致的命名规范（XxxService）
- 所有 Repository 使用一致的命名规范（XxxRepository）
- 前端 API 模块统一导出方式
- 前端类型定义遵循统一接口命名

---

## 执行建议

**推荐执行方式**：按阶段顺序执行，每个阶段完成后进行语法验证。

- 阶段一：`Task 1 -> Task 2 -> Task 3 -> Task 4 -> Task 5 -> Task 6 -> Task 7 -> Task 8 -> Task 9 -> Task 10 -> Task 11 -> Task 12`
- 阶段二：`Task 13 -> Task 14 -> Task 15 -> Task 16 -> Task 17 -> Task 18 -> Task 19`
- 阶段三：`Task 20 -> Task 21 -> Task 22 -> Task 23 -> Task 24 -> Task 25 -> Task 26 -> Task 27 -> Task 28 -> Task 29 -> Task 30`
- 阶段四：`Task 31 -> Task 32`

每个 Task 完成后运行对应的 `php -l` 或 `npx tsc --noEmit` 验证语法正确性。
