# Redis 智能缓存系统

> 本文自 README「Redis 智能缓存系统」章节拆分，内容与原章节一致。返回 [README](../README.md)。

RskyCMS 采用智能 Redis 缓存驱动（AutoRedis），自动在 Redis 可用时提供高性能缓存，不可用时自动降级到 File 缓存，确保系统高可用性。

### 核心特性

| 特性 | 说明 |
|------|------|
| **自动降级** | Redis 连接失败（超时2秒）时自动切换到 File 缓存 |
| **零侵入设计** | 应用代码只需调用 `Cache::get/set/delete` |
| **连接池** | 支持 Redis 连接池配置，提高并发性能 |
| **标签缓存** | 支持 Tag 机制，便于批量清理 |
| **路由缓存** | 自动路由扫描结果缓存24小时 |

### 配置示例

```env
# Redis 配置
REDIS_HOST = 127.0.0.1
REDIS_PORT = 6379
REDIS_PASSWORD =
REDIS_SELECT = 0

# 缓存驱动（auto_redis / redis / file）
CACHE_DRIVER = auto_redis

# 会话驱动（redis / file）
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

- 修改路由 / 菜单 / 权限后访问仍异常：先 `cd backend && php think clear` 清缓存（路由缓存生产 24h）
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
