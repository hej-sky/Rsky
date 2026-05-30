# 全量测试工具

本目录包含项目的全量测试脚本，用于在代码变更（模块移除、功能更新等）后执行系统性检查。

## 可用脚本

### full-check.ps1

**用途**: 项目全量检查，确保没有编译错误、构建失败和路由残留。

**检查项目**:
1. 后端 PHP 语法检查
2. Composer autoload 重建
3. 前端 vitest 单元测试
4. 前端 TypeScript 类型检查
5. 前端构建测试
6. Admin TypeScript 类型检查
7. Admin 构建测试
8. 路由残留检查（检查是否引用了不存在的模块）
9. 数据库表残留检查

**使用方法**:
```powershell
cd d:\gitee\rsky-cms\tool\tests
.\full-check.ps1
```

**参数**:
- `-BackendOnly`: 仅运行后端检查
- `-FrontendOnly`: 仅运行前端检查
- `-SkipBuild`: 跳过构建测试（加快速度）
- `-SkipTests`: 跳过单元测试

**示例**:
```powershell
# 完整检查
.\full-check.ps1

# 仅后端检查
.\full-check.ps1 -BackendOnly

# 仅前端检查
.\full-check.ps1 -FrontendOnly

# 跳过构建测试
.\full-check.ps1 -SkipBuild
```

**退出码**:
- `0`: 所有检查通过
- `1`: 存在错误或失败

## 维护说明

- 每次移除模块后，需要更新脚本中的 `$removedModules` 变量
- 路由残留检查会根据此变量扫描路由文件和代码文件
- 数据库表检查会列出可能残留的表，供手动清理
