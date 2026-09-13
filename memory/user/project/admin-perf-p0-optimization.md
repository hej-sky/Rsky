---
name: admin端性能P0优化完成
description: 2026-09-13 admin白屏问题P0优化实施完成：前端路由守卫本地JWT解码+后端PermissionCheck缓存
type: project
---

# admin 端加载性能 P0 优化完成（2026-09-13）

## 实施内容

### 1. 前端路由守卫改造（admin/src/router/index.ts）
- 移除 `await validateToken()` 对 `/auth/info` 接口的阻塞等待
- 改为本地 JWT payload 解码检查 exp 过期（base64url 解码，同步零网络开销）
- 移除 axios import 和 5 分钟 AuthCache 缓存机制
- 保留 `clearAuthCache()` 导出（stores/user.ts logout 依赖）与 routeLoading 机制
- 安全边界：本地仅判断 exp，真正鉴权由后端中间件完成，401 由 axios 拦截器统一跳登录

### 2. 后端 PermissionCheck 缓存（backend/app/middleware/PermissionCheck.php）
- `Admin::with('role')->find($adminId)` 改为 `Cache::remember('perm_admin_' . $adminId, 60, ...)`
- 新增常量 `SystemConstants::PERM_ADMIN_CACHE_TTL = 60`
- admin 不存在时主动 `Cache::delete` 清理空值缓存

## 验证结果
- php -l 两个后端文件：无语法错误
- vue-tsc --noEmit：router/index.ts 无类型错误

## 遗留说明
- 权限/角色变更最迟 60 秒生效（可接受权衡）；如需即时生效，可在 AdminController 变更操作后清 `perm_admin_*` 缓存
- P1/P2 优化（生产构建+gzip、菜单 hover prefetch、API 并行化）未实施，用户如继续反馈慢可推进

**Why:** 用户确认"按最优优化"后实施 P0 两项，目标是消除点击菜单白屏等待。
**How to apply:** 后续性能问题排查可基于此基线；权限即时生效需求出现时补充缓存清理点。