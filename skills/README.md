# RskyCMS 项目 Skill 配置

本目录是 RskyCMS 项目的开发规范与 Skill 配置中心，AI Agent 与开发人员应参考这些文件以保持一致的代码风格和架构。

## 文件清单

| 文件 | 类型 | 用途 | 何时使用 |
|------|------|------|----------|
| [rskycms-skill.md](./rskycms-skill.md) | 详细规范（Skill 主体） | 完整的开发规范文档（含硬性约束、自动路由、主题与布局、UI 架构、安全、文档同步约定） | 开发新功能 / 修改模块 / 排查规范问题 |
| [rskycms.skil](./rskycms.skil) | 快速参考（Skill） | 精简速查表（路由、路径、命令、约束、主题、布局速记） | 快速查找路径、命令、约定 |
| [rskycms-config.json](./rskycms-config.json) | 结构化配置 | 机器可读的项目元数据（技术栈、模块、主题、布局、组件、命令、文件） | 工具自动读取、配置生成、上下文注入 |
| [vue3-ts-dev-rules/SKILL.md](./vue3-ts-dev-rules/SKILL.md) | 通用前端 Skill | Vue 3 + TypeScript 通用开发规范（质量下限 + 安全），与项目无关 | 前端代码审查 / 新组件 / 重构 / 最佳实践 |
| [architecture-mindmap.md](./architecture-mindmap.md) | 可视化 | 项目架构思维导图（Mermaid Mindmap / Graph / 文本） | 理解整体架构、新人 onboarding |
| [architecture-mindmap.mmd](./architecture-mindmap.mmd) | 源文件 | Mermaid mindmap 源文件 | 用 mermaid-cli 导出图片 |

## 三者关系

```
┌─────────────────────────────────┐
│  rskycms-skill.md  详细规范     │  ← 完整文档（人读为主）
│  含代码示例 / 硬性约束          │
└────────────┬────────────────────┘
             │ 摘要
             ▼
┌─────────────────────────────────┐
│  rskycms.skil  快速参考          │  ← 速查表（人读为主）
│  表格化 · 路径 / 命令速记        │
└────────────┬────────────────────┘
             │ 结构化
             ▼
┌─────────────────────────────────┐
│  rskycms-config.json 配置       │  ← 数据（机器读）
│  完整字段 · 工具可用            │
└─────────────────────────────────┘
```

## 使用建议

- **新接手的开发者**：从 [rskycms-skill.md](./rskycms-skill.md) 开始读，了解完整规范
- **日常开发**：使用 [rskycms.skil](./rskycms.skil) 快速查找路径、命令、约定
- **AI Agent**：优先读取 [rskycms-config.json](./rskycms-config.json) 获取结构化上下文
- **改完代码**：按 `rskycms-skill.md` §7.5 同步文档，并运行 `python tool/tests/check-docs.py` 校验

## 维护约定

- skill 与项目代码同步维护：改路由 / 表结构 / 界面组件 / 安全策略 / 管理器 / 版本，都必须同步更新本目录对应内容
- `rskycms-config.json` 内引用的路径与命令必须真实存在（校验脚本会检查）
- 新增文档放进 `documents/` 时，同步更新下方清单与 `rskycms-skill.md` §9 索引

## 相关文档

更多专项文档位于 [./documents/](./documents/)：

| 主题 | 文档 | 状态 |
|------|------|------|
| 权限细化与操作日志（实施计划） | [permission-and-operation-log-implementation-plan.md](./documents/permission-and-operation-log-implementation-plan.md) | 已收录 |
| 权限细化方案 | [permission-refinement-and-operation-log.md](./documents/permission-refinement-and-operation-log.md) | 已收录 |
| 实施验证清单 | [verification-checklist.md](./documents/verification-checklist.md) | 已收录 |

项目级主题文档位于 [`../docs/`](../docs/)（配置说明 / 数据库表结构 / Redis 缓存 / 功能特性 / 项目结构 / 自动路由 / 打包部署 / 阶段审查报告），代码级文档位于 [`../code-wiki/`](../code-wiki/README.md)。

校验工具：[`tool/tests/check-docs.py`](../tool/tests/check-docs.py)（说明见 [`tool/tests/README.md`](../tool/tests/README.md)）。
