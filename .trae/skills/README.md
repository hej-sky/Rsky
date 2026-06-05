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

更多专项文档位于 [../documents/](../documents/)：

| 主题 | 文档 |
|------|------|
| 后台 UI 现代化（主题 / 响应式 / 全局组件） | [后台UI现代化改造文档.md](../documents/后台UI现代化改造文档.md) |
| 代码生成器完整使用 | [代码生成插件详细文档.md](../documents/代码生成插件详细文档.md) |
| 自动路由系统使用 | [自动路由系统使用指南.md](../documents/自动路由系统使用指南.md) |
| 插件模块开发标准 | [CMS插件模块开发标准规范.md](../documents/CMS插件模块开发标准规范.md) |
| 内容管理 - 自定义接口输出 | [内容管理插件-自定义接口输出功能实施记录.md](../documents/内容管理插件-自定义接口输出功能实施记录.md) |
| 模块路由配置检查 | [模块路由配置检查报告.md](../documents/模块路由配置检查报告.md) |
| 微信 JSSDK 与前端共通库 | [微信JSSDK与前端共通库文档.md](../documents/微信JSSDK与前端共通库文档.md) |
| 修复变更日志 | [修复变更日志-2026-06-04.md](../documents/修复变更日志-2026-06-04.md) |
