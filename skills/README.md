# RskyCMS 项目 Skill 配置

本目录是 RskyCMS 项目的开发规范与 Skill 配置中心，AI Agent 与开发人员应参考这些文件以保持一致的代码风格和架构。

## 文件清单

| 文件 | 类型 | 用途 | 何时使用 |
|------|------|------|----------|
| [rskycms-skill.md](./rskycms-skill.md) | 详细规范 | 完整的开发规范文档（含硬性约束、自动路由、主题系统、UI 架构等） | 开发新功能 / 修改模块 / 排查规范问题 |
| [rskycms.skil](./rskycms.skil) | 快速参考 | 精简速查表（路由、路径、命令、约束速记） | 快速查找路径、命令、约定 |
| [rskycms-config.json](./rskycms-config.json) | 结构化配置 | 机器可读的项目元数据（技术栈、模块、主题、命令等） | 工具自动读取、配置生成、上下文注入 |
| [architecture-mindmap.md](./architecture-mindmap.md) | 可视化 | 项目架构思维导图（Mermaid / Graph / 文本） | 理解整体架构、新人 onboarding |
| [architecture-mindmap.mmd](./architecture-mindmap.mmd) | 源文件 | Mermaid mindmap 源文件 | 用 mermaid-cli 导出图片 |

## 三者关系

```
┌─────────────────────────────────┐
│  rskycms-skill.md  详细规范     │  ← 完整文档（人读为主）
│  ~400 行 · 含代码示例           │
└────────────┬────────────────────┘
             │ 摘要
             ▼
┌─────────────────────────────────┐
│  rskycms.skil  快速参考          │  ← 速查表（人读为主）
│  ~150 行 · 表格化              │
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

## 相关文档

更多专项文档位于 [./documents/](./documents/)（当前收录：权限细化、操作日志、验证清单三篇；其余主题待补充）：

| 主题 | 文档 | 状态 |
|------|------|------|
| 权限细化与操作日志 | [permission-and-operation-log-implementation-plan.md](./documents/permission-and-operation-log-implementation-plan.md) | 已收录 |
| 权限细化方案 | [permission-refinement-and-operation-log.md](./documents/permission-refinement-and-operation-log.md) | 已收录 |
| 实施验证清单 | [verification-checklist.md](./documents/verification-checklist.md) | 已收录 |
| 后台 UI 现代化 / 自动路由 / 插件开发标准 等 | 待编写（欢迎按主题补充到 documents/） | 待补充 |
