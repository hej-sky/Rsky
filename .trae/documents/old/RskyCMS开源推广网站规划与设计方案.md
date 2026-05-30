# RskyCMS 开源推广网站规划与设计方案

## 一、项目分析总结

### 1.1 项目概述

RskyCMS 是一个功能完善的内容管理系统，基于 PHP 8.0+ + ThinkPHP 8.x + MySQL 5.7+，采用前后端分离架构，支持插件化扩展，跨平台（Windows/Linux/macOS）。

### 1.2 三大核心子项目

| 子项目          | 技术栈                               | 定位      | 核心亮点                         |
| ------------ | --------------------------------- | ------- | ---------------------------- |
| **backend**  | ThinkPHP 8 + PHP 8                | 后端API服务 | 插件化架构、自动路由系统、安全特性完善、多种静态资源方案 |
| **admin**    | Vue 3 + Element Plus + TypeScript | 后台管理系统  | 自动路由生成、混合路由模式、权限管理、菜单管理、角色管理 |
| **frontend** | Vue 3 + Element Plus + TypeScript | 前端展示系统  | 自动路由生成、动态栏目导航、用户系统、多模块展示     |

### 1.3 项目技术亮点

1. **自动路由系统**：前端基于 `import.meta.glob` 扫描自动生成路由，后端基于 PHP ReflectionClass 自动生成路由
2. **插件化架构**：支持模块安装/卸载/启用/禁用，7个功能插件（微信管理、广告、标签、友情连接、留言、内容、单页）
3. **安全特性完善**：JWT认证、登录保护、CORS、批量赋值防护、SQL注入防护、XSS防护、CSRF防护、密码哈希、路由鉴权、错误脱敏、上传安全
4. **多部署方案**：提供 Vite 打包版、Vue CDN版、Layui版、jQuery版等多种选择
5. **跨平台支持**：Windows 10/11、Linux、macOS
6. **MIT开源协议**

### 1.4 工具集

| 工具          | 说明                      |
| ----------- | ----------------------- |
| CMS名称批量替换工具 | 上下文感知替换，一键替换品牌名称        |
| 开发环境启动工具    | 一键启动后端、前台、后台三个服务        |
| 前端打包部署工具    | 一键构建并部署                 |
| Mock微信授权测试  | 本地模拟微信授权登录              |
| PHPUnit单元测试 | 后端自动化测试                 |
| SQL格式转换工具   | MySQL 5.7 → 5.5.62 兼容转换 |
| Postman接口测试 | API接口测试集合               |

***

## 二、网站页面规划

### 2.1 页面清单

共 **8个页面**，基于 CDN + Vue 3 模式生成 HTML 静态页面：

| 序号 | 页面            | 文件名                | 说明                   |
| -- | ------------- | ------------------ | -------------------- |
| 1  | 首页            | `index.html`       | 项目概览、快速导航、核心特性展示     |
| 2  | 综合介绍页         | `about.html`       | 项目详细介绍、技术架构、功能特性总览   |
| 3  | Backend 项目页   | `backend.html`     | 后端项目功能介绍、技术栈、API文档   |
| 4  | Admin 项目页     | `admin.html`       | 后台管理系统介绍、功能截图、使用场景   |
| 5  | Frontend 项目页  | `frontend.html`    | 前端展示系统介绍、功能特性、用户体验   |
| 6  | Backend 使用文档  | `docs/backend.md`  | 后端部署、配置、API开发、插件开发指南 |
| 7  | Admin 使用文档    | `docs/admin.md`    | 后台系统安装、配置、使用手册       |
| 8  | Frontend 使用文档 | `docs/frontend.md` | 前台系统安装、配置、使用手册       |

**额外页面**（综合使用文档和工具使用）：

| 序号 | 页面     | 文件名             | 说明                |
| -- | ------ | --------------- | ----------------- |
| 9  | 综合使用文档 | `docs/guide.md` | 安装部署全流程、环境配置、常见问题 |
| 10 | 工具使用文档 | `docs/tools.md` | 工具集详细说明、使用教程      |

### 2.2 页面目录结构

```
backend/public/readme/
├── index.html              # 首页
├── about.html              # 综合介绍
├── backend.html            # Backend项目介绍
├── admin.html              # Admin项目介绍
├── frontend.html           # Frontend项目介绍
├── docs/
│   ├── backend.md          # Backend使用文档
│   ├── admin.md            # Admin使用文档
│   ├── frontend.md         # Frontend使用文档
│   ├── guide.md            # 综合使用文档
│   └── tools.md            # 工具使用文档
└── assets/                 # 静态资源（可选）
    ├── css/
    │   └── style.css       # 统一样式
    └── js/
        └── main.js         # 共享JS逻辑
```

***

## 三、技术架构设计

### 3.1 技术选型（本地化CDN）

所有第三方依赖**全部本地化引入**，不依赖外部CDN，确保离线可用和加载稳定性：

| 资源                 | 版本  | 本地路径                                  | 说明              |
| ------------------ | --- | ------------------------------------- | --------------- |
| Vue 3              | 3.x | `assets/js/vue.global.js`             | Vue 3 全局构建      |
| Element Plus       | 最新版 | `assets/css/element-plus.css`         | Element Plus 样式 |
| Element Plus JS    | 最新版 | `assets/js/element-plus.full.js`      | Element Plus 脚本 |
| Element Plus Icons | 最新版 | `assets/js/icons-vue.js`              | Element Plus 图标 |
| Marked.js          | 最新版 | `assets/js/marked.min.js`             | Markdown 解析器    |
| Highlight.js       | 最新版 | `assets/css/highlight-github.min.css` | 代码高亮样式          |
| Highlight.js JS    | 最新版 | `assets/js/highlight.min.js`          | 代码高亮脚本          |

**本地化资源下载方式**：

* Vue 3：从 `https://unpkg.com/vue@3/dist/vue.global.js` 下载

* Element Plus：从 `https://unpkg.com/element-plus/dist/` 下载

* Marked.js：从 `https://cdn.jsdelivr.net/npm/marked/marked.min.js` 下载

* Highlight.js：从 `https://cdn.jsdelivr.net/npm/highlight.js/` 下载

### 3.2 页面结构模板

每个页面统一采用以下布局：

```
┌─────────────────────────────────┐
│           导航栏 (Header)         │
│  Logo | 首页 | 介绍 | Backend    │
│         | Admin | Frontend | 文档  │
├─────────────────────────────────┤
│                                 │
│           内容区域 (Main)         │
│                                 │
├─────────────────────────────────┤
│           页脚 (Footer)          │
│  Copyright | GitHub | Gitee     │
└─────────────────────────────────┘
```

### 3.3 核心组件设计

#### 导航栏组件

* 响应式设计，支持移动端汉堡菜单

* 当前页面高亮标识

* 跳转链接：首页、综合介绍、三个子项目、文档

#### 首页组件

* Hero Banner：项目名称 + 一句话介绍 + 快速开始按钮

* 核心特性卡片网格（自动路由、插件化、安全特性、跨平台）

* 三个子项目快速导航卡片

* 技术栈展示

* GitHub/Gitee 仓库链接

#### 综合介绍页组件

* 项目架构总览图（文字描述）

* 功能特性详细列表

* 安全特性详解

* 插件模块列表

* 多部署方案对比表

#### 子项目介绍页组件（通用）

* 项目概述

* 技术栈详情

* 核心功能列表

* 目录结构说明

* 快速开始指南

* 与其他项目的关系

#### 文档页面组件

* Markdown 内容渲染

* 目录导航（侧边栏）

* 代码高亮

* 锚点链接

* 上一篇/下一篇导航

### 3.4 样式设计

* **配色方案**：采用 Element Plus 默认主题（蓝色系）

* **响应式设计**：支持 PC、平板、手机

* **暗色模式**：可选支持

* **字体**：系统默认字体，中文优先

***

## 四、页面详细设计

### 4.1 首页（index.html）

**布局分区**：

1. **Hero Banner**

   * 标题：RskyCMS 内容管理系统

   * 副标题：基于 ThinkPHP 8 + Vue 3 的现代化内容管理系统，支持插件化扩展

   * 按钮：快速开始、查看文档、GitHub

2. **核心特性**（4列网格）

   * 🚀 自动路由系统

   * 🧩 插件化架构

   * 🔒 完善的安全特性

   * 🌐 跨平台支持

3. **三大子项目**（3列卡片）

   * Backend：ThinkPHP 8 后端API

   * Admin：Vue 3 后台管理

   * Frontend：Vue 3 前端展示

4. **技术栈展示**

   * PHP 8.0+ | ThinkPHP 8.x | MySQL 5.7+

   * Vue 3 | Element Plus | TypeScript

   * Vite | Composer | Node.js

5. **快速开始**

   * 环境要求表格

   * 3步快速启动指南

6. **页脚**

   * MIT License

   * GitHub / Gitee 链接

### 4.2 综合介绍页（about.html）

**内容分区**：

1. 项目定位与介绍
2. 整体架构图解
3. 功能特性详解（基本功能、内容管理、模块管理、安全特性、前端展示）
4. 插件模块列表

| 插件         | 功能说明                               |
| ---------- | ---------------------------------- |
| wechat     | 微信公众平台管理（消息处理、自动回复、粉丝管理、群发消息、素材管理） |
| advert     | 广告管理（广告位管理、广告投放）                   |
| tag        | 标签管理（内容标签关联、标签云展示）                 |
| friendlink | 友情链接管理（分类管理、链接管理）                  |
| guestbook  | 留言管理（前台留言提交、后台审核回复）                |
| content    | 内容管理（分类管理、内容管理）                    |
| page       | 单页管理（单页面创建、内容管理）                   |

> **说明**：feedback（信息反馈）和 survey（问卷调查）插件未来会移除，不在推广网站中介绍。
5. 前后端分离静态资源模块（3种后台 + 4种前台方案对比）
6. UI主题支持
7. 部署架构说明
8. 跨平台支持详情

### 4.3 Backend 项目页（backend.html）

**内容分区**：

1. 项目概述
2. 技术栈详情
3. 核心特性（自动路由、插件化、安全、API服务）
4. 目录结构说明
5. 插件模块开发指南
6. 快速开始（环境要求、安装依赖、配置、启动）
7. API文档概览
8. 与 Admin/Frontend 的协作关系

### 4.4 Admin 项目页（admin.html）

**内容分区**：

1. 项目概述
2. 技术栈详情
3. 核心功能（用户认证、系统配置、内容管理、业务模块）
4. 自动路由系统说明
5. 目录结构
6. 快速开始
7. 与 Backend 的交互方式
8. 开发指南

### 4.5 Frontend 项目页（frontend.html）

**内容分区**：

1. 项目概述
2. 技术栈详情
3. 核心功能（用户功能、交互功能、内容管理）
4. 自动路由系统说明
5. 目录结构
6. 快速开始
7. 与 Backend 的交互方式
8. 开发指南

### 4.6 文档页面

每个文档页面采用 Markdown 渲染，包含：

* 侧边栏目录导航

* 内容区域（Markdown 渲染 + 代码高亮）

* 上一篇/下一篇导航

**docs/backend.md** 内容：

* 环境要求

* 安装部署流程

* 配置文件说明

* API开发指南

* 插件开发指南

* 部署上线指南

* 常见问题

**docs/admin.md** 内容：

* 安装与配置

* 功能使用手册（管理员管理、角色管理、菜单管理、内容管理等）

* 开发指南

* 常见问题

**docs/frontend.md** 内容：

* 安装与配置

* 功能使用手册

* 主题定制

* 常见问题

**docs/guide.md** 内容：

* 完整部署流程（后端 + 前台 + 后台）

* Nginx 配置示例

* Docker 部署（可选）

* 生产环境优化

* 数据库迁移

* 常见问题FAQ

**docs/tools.md** 内容：

* CMS名称批量替换工具使用指南

* 开发环境启动工具

* 前端打包部署工具

* Mock微信授权测试

* PHPUnit单元测试

* SQL格式转换工具

* Postman接口测试

> **注意**：feedback（信息反馈）和 survey（问卷调查）插件未来会移除，当前文档中不再介绍这两个插件。

***

## 五、实施步骤

### 阶段一：项目骨架搭建

1. 创建 `backend/public/readme/` 目录结构
2. 创建统一的页面模板（HTML骨架）
3. 下载本地化依赖资源（Vue 3、Element Plus、marked.js、highlight.js）到 `assets/` 目录
4. 创建全局样式文件

### 阶段二：首页开发

1. 实现 Hero Banner 组件
2. 实现核心特性展示组件
3. 实现子项目导航卡片
4. 实现技术栈展示
5. 实现快速开始区块
6. 实现页脚组件

### 阶段三：介绍页开发

1. 实现综合介绍页（about.html）
2. 实现 Backend 项目页
3. 实现 Admin 项目页
4. 实现 Frontend 项目页

### 阶段四：文档页开发

1. 创建 docs/ 目录
2. 实现 Markdown 渲染组件
3. 编写 Backend 使用文档
4. 编写 Admin 使用文档
5. 编写 Frontend 使用文档
6. 编写综合使用文档
7. 编写工具使用文档

### 阶段五：优化与测试

1. 响应式适配测试（PC、平板、手机）
2. 浏览器兼容性测试
3. 页面加载性能优化
4. 链接完整性检查
5. 代码高亮测试
6. 锚点导航测试

***

## 六、技术实现细节

### 6.1 本地化资源列表

所有依赖**本地化引入**，文件存放于 `backend/public/readme/assets/` 目录下：

```
backend/public/readme/assets/
├── css/
│   ├── element-plus.css          # Element Plus 样式
│   └── highlight-github.min.css  # 代码高亮样式（GitHub主题）
└── js/
    ├── vue.global.js             # Vue 3 全局构建
    ├── element-plus.full.js      # Element Plus 脚本
    ├── icons-vue.js              # Element Plus 图标
    ├── marked.min.js             # Markdown 解析器
    └── highlight.min.js          # 代码高亮脚本
```

**页面中的引用方式**：

```html
<head>
  <!-- Element Plus 样式 -->
  <link rel="stylesheet" href="assets/css/element-plus.css">
  <!-- 代码高亮样式 -->
  <link rel="stylesheet" href="assets/css/highlight-github.min.css">
</head>
<body>
  <!-- Vue 3 -->
  <script src="assets/js/vue.global.js"></script>
  <!-- Element Plus -->
  <script src="assets/js/element-plus.full.js"></script>
  <script src="assets/js/icons-vue.js"></script>
  <!-- Markdown 解析 -->
  <script src="assets/js/marked.min.js"></script>
  <!-- 代码高亮 -->
  <script src="assets/js/highlight.min.js"></script>
</body>
```

**资源下载脚本（一键获取）**：

可创建一个 `download-assets.ps1` 脚本用于下载所有依赖：

```powershell
# download-assets.ps1
$assetsDir = Join-Path $PSScriptRoot "assets"
$cssDir = Join-Path $assetsDir "css"
$jsDir = Join-Path $assetsDir "js"

New-Item -Path $cssDir -ItemType Directory -Force | Out-Null
New-Item -Path $jsDir -ItemType Directory -Force | Out-Null

Invoke-WebRequest -Uri "https://unpkg.com/vue@3/dist/vue.global.js" -OutFile (Join-Path $jsDir "vue.global.js")
Invoke-WebRequest -Uri "https://unpkg.com/element-plus/dist/index.css" -OutFile (Join-Path $cssDir "element-plus.css")
Invoke-WebRequest -Uri "https://unpkg.com/element-plus/dist/index.full.js" -OutFile (Join-Path $jsDir "element-plus.full.js")
Invoke-WebRequest -Uri "https://cdn.jsdelivr.net/npm/marked/marked.min.js" -OutFile (Join-Path $jsDir "marked.min.js")
Invoke-WebRequest -Uri "https://cdn.jsdelivr.net/npm/highlight.js/styles/github.min.css" -OutFile (Join-Path $cssDir "highlight-github.min.css")
Invoke-WebRequest -Uri "https://cdn.jsdelivr.net/npm/highlight.js/lib/highlight.min.js" -OutFile (Join-Path $jsDir "highlight.min.js")

Write-Host "All assets downloaded successfully!"
```

### 6.2 Vue 应用初始化模板

```javascript
const { createApp, ref, computed, onMounted } = Vue;

const app = createApp({
  setup() {
    const activeMenu = ref('home');
    const isMobileMenuOpen = ref(false);
    
    const menuItems = [
      { key: 'home', label: '首页', href: 'index.html' },
      { key: 'about', label: '综合介绍', href: 'about.html' },
      { key: 'backend', label: 'Backend', href: 'backend.html' },
      { key: 'admin', label: 'Admin', href: 'admin.html' },
      { key: 'frontend', label: 'Frontend', href: 'frontend.html' },
    ];
    
    return {
      activeMenu,
      isMobileMenuOpen,
      menuItems,
    };
  }
});

app.use(ElementPlus);
app.mount('#app');
```

### 6.3 Markdown 文档渲染组件

```javascript
const MarkdownViewer = {
  props: ['content'],
  template: `
    <div class="markdown-body" v-html="renderedContent"></div>
  `,
  computed: {
    renderedContent() {
      return marked.parse(this.content);
    }
  },
  mounted() {
    // 代码高亮
    this.$nextTick(() => {
      document.querySelectorAll('pre code').forEach((block) => {
        hljs.highlightElement(block);
      });
    });
  }
};
```

***

## 七、预期效果

### 7.1 用户体验

* 页面加载速度快（CDN缓存）

* 响应式设计，移动端友好

* 清晰的导航结构

* 内容易读，代码高亮

### 7.2 SEO优化

* 静态HTML页面，搜索引擎友好

* 合理的 meta 标签

* 结构化数据标记

* 清晰的页面层级

### 7.3 可维护性

* 统一的页面模板

* 组件化设计

* Markdown 文档易于更新

* CDN 资源版本管理

