# Redis 智能缓存系统

> 本文自 README「Redis 智能缓存系统」章节拆分，内容与原章节一致。返回 [README](../README.md)。

RskyCMS 采用智能 Redis 缓存驱动（AutoRedis），自动在 Redis 可用时提供高性能缓存，不可用时自动降级到 File 缓存，确保系统高可用性。

### 核心特性

| 特性 | 说明 |
|------|------|
| **自动降级** | Redis 连接失败（超时2秒）时自动切换到 File 缓存 |
| **零侵入设计** | 应用代码只需调用 `Cache::get/set/delete` |
| **标签缓存** | 支持 Tag 机制，便于批量清理 |
| **路由缓存** | 自动路由扫描结果缓存24小时 |

> 客户端说明：优先使用 PHP 扩展 `redis`（phpredis）；未安装时自动使用 composer 依赖内置的 Predis 客户端，两种方式均可正常工作。
> 注：`REDIS_POOL` 为保留配置项，当前框架核心 Redis 驱动不消费该值（无连接池实现）。

### 配置示例

```env
# Redis 配置
REDIS_HOST = 127.0.0.1
REDIS_PORT = 6379
REDIS_PASSWORD =
REDIS_SELECT = 0
# auto_redis 探测/连接超时（秒），超时即降级 File（默认 2）
REDIS_CONNECT_TIMEOUT = 2
# 降级冷却期（秒），降级后此期间直接用 File，不再重试 Redis（默认 60）
REDIS_FALLBACK_RETRY = 60

# 缓存驱动（auto_redis / redis / file）
CACHE_DRIVER = auto_redis

# 会话驱动（redis / file）：redis 时会话存入 auto_redis 缓存存储
SESSION_DRIVER = redis
```

### 缓存应用场景

| 场景 | 说明 |
|------|------|
| **路由缓存** | 自动路由扫描结果，大幅提升启动速度 |
| **权限缓存** | API 权限前缀列表缓存；`PermissionCheck` 对管理员+角色查询缓存 60 秒（键 `perm_admin_{adminId}`，改角色/权限后最迟 60 秒生效） |
| **模块缓存** | 模块路由检查缓存 |
| **API输出缓存** | API 输出规则结果缓存 |
| **登录限制** | 登录失败次数限制 |
| **验证码** | 图形验证码缓存 |
| **Token黑名单** | JWT Token 黑名单管理 |

### 排错提示

- 修改路由 / 菜单 / 权限后访问仍异常：后台右上角「清除缓存」（`POST /api/admin/v1/system/clearCache`）——会清理登录/验证、模块检查、自动路由、权限、标签映射等缓存键。
  注意 `php think clear` 只清 runtime 文件（File 缓存），**清不到 Redis 里的键**；使用 Redis 缓存时请用后台「清除缓存」或直接删除对应 Redis 键。
- 模块安装后页面 403：先查 `module` 表是否有对应记录且 `is_installed=1`，再看 `module_check_routes` 缓存
- 权限缓存临时刷新：删除 `perm_admin_{adminId}`（或等 60 秒自动失效）

### 降级机制

```
Redis 可用 → 高性能 Redis 缓存
     ↓（连接超时2秒）
Redis 不可用 → 自动降级到 File 缓存
     ↓（Redis 恢复后）
自动切换回 Redis 缓存
```

### 环境推荐配置

| 环境 | CACHE_DRIVER | SESSION_DRIVER |
|------|--------------|----------------|
| **开发环境** | `auto_redis` | `file` |
| **生产环境** | `auto_redis` | `redis` |
| **无 Redis** | `file` | `file` |
