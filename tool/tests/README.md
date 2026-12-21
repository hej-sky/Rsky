# 全量测试工具

本目录包含项目的全量测试脚本，用于在代码变更（模块移除、功能更新等）后执行系统性检查。

## 可用脚本

### check-docs.py

**用途**: 文档与 Skill 一致性校验（无需安装第三方依赖，Python 3.8+）。

**检查项目**:
1. Markdown 相对链接目标是否存在（自动跳过 `vendor` / `node_modules` / `dist` / `runtime` / `.git`）
2. 文档中反引号引用的项目路径是否存在（仅校验 `backend/`、`admin/`、`frontend/`、`tool/`、`skills/`、`docs/`、`code-wiki/`、根目录文件等明确路径；支持通配符跳过）
3. 文档中的模块数量与实际 `backend/modules/` 目录数一致
4. `package.json` 与 skills 中列出的命令脚本存在
5. `skills/rskycms-config.json`、`routeMappings.json`、`cms_rsky_cn.sql` 等 JSON 可解析
6. Skill frontmatter（`rskycms-skill.md`、`rskycms.skil`、`vue3-ts-dev-rules/SKILL.md`）存在必要字段
7. 关键事实校对：菜单 ID / 模块清单与 `backend/modules/` 一致；文档中不再出现已废弃路径（如 `/wechat-config`、`/order/list` 跳转说明除外）
8. 生成标记清理：文档中不得残留生成来源声明 / 元数据尾注（如生成来源、流水号等字段）
9. 代码内不写死域名 / 端口：`window.location.origin`、`http(s)://localhost`、`127.0.0.1`、写死开发端口（应读 `APP_URL` / `VITE_PUBLIC_ORIGIN`）
10. Node 版本要求：根目录 `.nvmrc` 存在且版本满足三个子项目 `package.json` 的 `engines.node`（且三者一致）

**使用方法**:
```bash
cd d:\gitee\rsky-cms
python tool/tests/check-docs.py
# 指定根目录（默认自动定位到仓库根）
python tool/tests/check-docs.py --root .
```

**退出码**: `0` 全部通过；`1` 存在不通过项（控制台列出 `[FAIL]`）。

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
