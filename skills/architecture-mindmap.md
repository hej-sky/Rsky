# RskyCMS 项目架构思维导图

> 基于优化后的 [rskycms-skill.md](./rskycms-skill.md) 与 [rskycms-config.json](./rskycms-config.json) 生成

## 方式一：Mermaid Mindmap（推荐）

> 适用于 VSCode（mermaid 插件）、Typora、GitLab、GitHub（部分支持）、Obsidian 等。

**源文件**：[architecture-mindmap.mmd](./architecture-mindmap.mmd)

```mermaid
mindmap
  root((RskyCMS<br/>项目架构))

    技术栈
      后端
        PHP 8.2+
        ThinkPHP 8.x
        MySQL 5.7+
        Composer
      后台前端
        Vue 3
        TypeScript
        Element Plus
        Pinia
        Vite
      前台前端
        Vue 3
        TypeScript
        Element Plus
        Vite
      静态页
        Vue CDN 版
        jQuery 版
        H5 移动端
        CDN 后台

    目录结构
      backend
        app 应用代码
        config 配置
        route 路由
        modules 11个插件
        sql 数据库
        public 入口
      admin
        views 页面
        router 路由
        stores 状态
        theme 主题
        components 组件
      frontend
        views 页面
        router 路由
        utils 工具
      skills
        rskycms-skill Skill文档
        documents 详细文档

    11个内置模块
      codegen 代码生成器
        可视化CRUD生成
        零侵入安装卸载
      wechat 微信管理
        自动回复
        粉丝群发
        菜单场景
      content 内容管理
        分类+内容
        自定义接口输出
      page 单页管理
        单页创建
        内容管理
      tag 标签管理
        标签关联
        标签地图
      advert 广告管理
        广告位
        广告投放
      friendlink 友情链接
        分类管理
        链接管理
      guestbook 留言管理
        前台提交
        后台审核
      customapi 万能API
        自定义输出规则
      order 订单系统
        商品/订单/支付
        微信支付回调验签
      miniapp 微信小程序
        页面配置
        用户与分享

    自动路由系统
      前端路由
        import.meta.glob扫描
        命名约定 PascalFunc
        路径 /module/{code}/{func}
        特殊映射 routeMappings.json
      后端路由
        ReflectionClass反射
        标准CRUD方法
        getConfig/saveConfig
        24h缓存

    后端架构
      控制器层
        BaseController
        ResponseTrait
        PaginatorTrait
        TreeBuilderTrait
      中间件链 10个
        Auth JWT认证
        Cors 跨域
        ModuleCheck 模块检查
        PermissionCheck 权限
        ContentAccessCheck 内容
        Csrf 防护
        RateLimit 限流
        WechatApiCheck 微信
        OperationLog 操作日志
        PaymentNotify 支付回调验签
      服务层 8个
        ModuleService
        ModuleLoader
        AutoRouteService
        AuthService
        PermissionService
        ContentAccessService
        JwtService
        OperationLogService
      助手类
        RouteHelper
        ModuleConfigTrait

    前端架构
      路由系统
        auto-routes.ts
        index.ts
        动态导入
      状态管理
        user 用户状态
        settings 偏好设置
        rskycms_settings localStorage
      主题系统
        8套预设主题
        CSS变量 --rs-*
        暗黑模式 html.dark
        主题切换引擎
      布局模式
        侧边 side 默认
        顶部 top 横向一级菜单
        混合 mix 顶栏一级 + 侧栏子菜单
        偏好设置抽屉 SettingsDrawer
        移动端强制回退 side 抽屉
      响应式设计
        桌面 >=1200px
        中屏 992-1199px
        平板 768-991px
        移动 <768px
      全局组件 7类
        ThemeSwitcher 主题
        SettingsDrawer 偏好设置
        GlobalSearch 搜索
        NotificationCenter 通知
        FullscreenToggle 全屏
        Tabs 标签
        ErrorPage 错误页

    视图与模板
      Think模板引擎
        type=Think
        view_suffix=html
        路径 public/site
        标签 {$var}{foreach}{include}
      模板约束
        .htaccess禁止直访
        /site 前缀访问
        自动htmlspecialchars
      静态页路径
        public/page VueCDN
        public/page-jquery jQuery
        public/h5 H5
        public/admin-cdn CDN后台

    数据库规范
      命名约定
        小写+下划线
        id主键自增
        create_time/update_time
        status TINYINT
        utf8mb4字符集
      安全机制
        UUID 防枚举
        Slug 短链分享
        password_hash 加密
      初始化
        cms_rsky_cn.sql
        PhpVersionTest.php

    工程规范
      硬性约束 19条
        PHP8.2+强制
        属性显式声明
        菜单路径一致
        router-link跳转
        Db::execute模块
        模板/.htaccess
        视图配置
        /site前缀
        静态页路径
        路由顺序
        中文分页
        CORS规则
        中文注释
        动态标识符白名单
        路径参数禁直用
        批量ids校验
        子组件排除路由
        编辑态?id参数
      注释规范
        中文强制
        类注释
        方法注释
        行内注释
        测试注释
        严禁移除
      工具链
        代码生成器
        自动路由
        PHPUnit ^11
        主题系统
        响应式
```

## 方式二：Mermaid Graph（关系图）

> 展示模块/中间件/服务之间的依赖关系，更适合理解数据流。

```mermaid
graph TD
    Root[RskyCMS 内容管理系统]

    Root --> Backend[后端<br/>PHP 8.2 + ThinkPHP 8]
    Root --> Frontend[前端<br/>Vue 3 + Element Plus]
    Root --> DB[(MySQL 5.7+)]

    Backend --> MW[中间件链]
    Backend --> SVC[服务层]
    Backend --> MOD[11 个插件模块]
    Backend --> ROUTE[自动路由<br/>AutoRouteService]

    MW --> M1[Auth JWT]
    MW --> M2[Cors]
    MW --> M3[ModuleCheck]
    MW --> M4[Permission]
    MW --> M5[Csrf]
    MW --> M6[RateLimit]
    MW --> M7[ContentAccess]
    MW --> M8[WechatApi]
    MW --> M9[OperationLog]
    MW --> M10[PaymentNotify]

    SVC --> S1[ModuleService]
    SVC --> S2[ModuleLoader]
    SVC --> S3[AutoRouteService]
    SVC --> S4[AuthService]
    SVC --> S5[PermissionService]
    SVC --> S6[ContentAccessService]
    SVC --> S7[JwtService]
    SVC --> S8[OperationLogService]

    MOD --> M_codegen[codegen<br/>代码生成器]
    MOD --> M_wechat[wechat<br/>微信管理]
    MOD --> M_content[content<br/>内容管理]
    MOD --> M_page[page<br/>单页管理]
    MOD --> M_tag[tag<br/>标签管理]
    MOD --> M_advert[advert<br/>广告管理]
    MOD --> M_friendlink[friendlink<br/>友情链接]
    MOD --> M_guestbook[guestbook<br/>留言管理]
    MOD --> M_customapi[customapi<br/>万能 API]
    MOD --> M_order[order<br/>订单系统]
    MOD --> M_miniapp[miniapp<br/>微信小程序]

    Frontend --> Admin[admin 后台]
    Frontend --> Front[frontend 前台]
    Frontend --> Static[静态页]

    Admin --> AR[auto-routes.ts]
    Admin --> Theme[主题系统]
    Admin --> State[Pinia 状态]
    Admin --> GC[全局组件]
    Admin --> Layout[布局模式 side/top/mix]

    Theme --> T1[ThemeSwitcher]
    Theme --> T2[CSS 变量 --rs-*]
    Theme --> T3[8 套预设]

    GC --> G1[ThemeSwitcher]
    GC --> G0[SettingsDrawer]
    GC --> G2[GlobalSearch]
    GC --> G3[NotificationCenter]
    GC --> G4[FullscreenToggle]
    GC --> G5[Tabs]
    GC --> G6[ErrorPage]

    Static --> P1[Vue CDN]
    Static --> P2[jQuery]
    Static --> P3[H5]

    DB --> SQL[sql/<br/>cms_rsky_cn.sql]
    DB --> UUID[UUID + Slug]

    style Root fill:#667eea,color:#fff
    style Backend fill:#409eff,color:#fff
    style Frontend fill:#67c23a,color:#fff
    style DB fill:#e6a23c,color:#fff
    style MW fill:#f56c6c,color:#fff
    style SVC fill:#f56c6c,color:#fff
    style Theme fill:#67c23a,color:#fff
```

## 方式三：纯文本层级（最高兼容）

```
RskyCMS 项目架构
│
├── 🎨 技术栈
│   ├── 后端: PHP 8.2+ · ThinkPHP 8.x · MySQL 5.7+
│   ├── 后台: Vue 3 · TypeScript · Element Plus · Pinia · Vite
│   ├── 前台: Vue 3 · TypeScript · Element Plus · Vite
│   └── 静态页: Vue CDN · jQuery · H5 · CDN 后台
│
├── 📁 目录结构
│   ├── backend/         ThinkPHP 8.x 后端
│   │   ├── app/         应用代码（controller/model/middleware/service/library）
│   │   ├── config/      配置
│   │   ├── route/       路由（混合模式）
│   │   ├── modules/     11 个插件
│   │   ├── sql/         数据库脚本
│   │   └── public/      入口
│   ├── admin/           后台前端
│   ├── frontend/        前台前端
│   └── skills/          Skill + 详细文档（根目录）
│
├── 🧩 11 个内置模块
│   ├── codegen          代码生成器（CRUD 可视化生成）
│   ├── wechat           微信管理（自动回复/群发/素材/菜单/场景）
│   ├── content          内容管理（分类+内容+自定义接口输出）
│   ├── page             单页管理
│   ├── tag              标签管理
│   ├── advert           广告管理
│   ├── friendlink       友情链接
│   ├── guestbook        留言管理
│   ├── customapi        万能 API（自定义输出规则）
│   ├── order            订单系统（商品/订单/支付）
│   └── miniapp          微信小程序（页面配置/用户/分享）
│
├── 🔀 自动路由系统
│   ├── 前端: import.meta.glob 扫描 → /module/{code}/{func}
│   └── 后端: ReflectionClass 反射 → 7 个标准方法
│
├── ⚙️ 后端架构
│   ├── 控制器: BaseController + 3 Trait
│   ├── 中间件: 10 个（Auth/Cors/ModuleCheck/...）
│   ├── 服务层: 8 个（Module/AutoRoute/Auth/Jwt/OperationLog/...）
│   └── 助手类: RouteHelper / ModuleConfigTrait
│
├── 🖥️ 前端架构
│   ├── 路由: auto-routes.ts + index.ts
│   ├── 状态: Pinia (user / settings)
│   ├── 主题: 8 套预设 + CSS 变量 + 暗黑模式
│   ├── 布局: side/top/mix + SettingsDrawer 偏好设置抽屉
│   ├── 响应式: 4 个断点（桌面/中屏/平板/移动）
│   └── 全局组件: ThemeSwitcher / SettingsDrawer / Tabs / ...
│
├── 📄 视图与模板
│   ├── Think 引擎: type=Think, view_suffix=html
│   ├── 模板: public/site/*.html
│   └── 静态页: page / page-jquery / h5 / admin-cdn
│
├── 🗃️ 数据库规范
│   ├── 命名: 小写下划线 / id 主键 / 状态 TINYINT / utf8mb4
│   ├── 安全: UUID + Slug / password_hash
│   └── 脚本: cms_rsky_cn.sql / PhpVersionTest
│
└── 📐 工程规范
    ├── 硬性约束: 19 条
    ├── 注释规范: 中文强制（类/方法/行内/测试）
    └── 工具链: 代码生成器 / 自动路由 / PHPUnit ^11
```

## 渲染建议

| 工具 | 支持方式 | 说明 |
|------|---------|------|
| **VSCode** | 安装 `Markdown Preview Mermaid Support` 插件 | 直接预览 |
| **Typora** | 原生支持 | 一键渲染 |
| **Obsidian** | 原生支持 | 社区插件增强 |
| **GitLab** | 原生支持 | Wiki / Issue 中可用 |
| **GitHub** | 部分支持（`graph TD` 较稳） | mindmap 仅部分场景 |
| **mermaid.live** | 在线渲染 | [https://mermaid.live](https://mermaid.live) |
| **导出 PNG** | 使用 `mermaid-cli`：`mmdc -i architecture-mindmap.mmd -o out.png` | 高清图片 |

> 如果你只想看 Mermaid 源文件，可以直接打开 [architecture-mindmap.mmd](./architecture-mindmap.mmd)。
