# RskyCMS 后台 UI 现代化改造文档

## 改造概述

本次改造针对后台管理系统（admin）进行了全面的 UI 现代化升级，主要解决了以下问题：
- 缺少主题切换/换肤功能
- 缺少移动端自适应/响应式设计
- 缺少全局搜索、通知中心、全屏切换等现代后台标配功能
- 缺少错误页面（404/500）
- 存在性能优化空间

## 改造范围

### 新增文件（7个）

| 文件路径 | 说明 |
|---------|------|
| `admin/src/theme/index.ts` | 主题系统核心：8套预设主题 + CSS变量应用引擎 |
| `admin/src/stores/settings.ts` | 用户偏好设置 Store：主题/布局/侧边栏等偏好持久化 |
| `admin/src/components/ThemeSwitcher.vue` | 主题切换器：明暗模式切换 + 8种主题色选择面板 |
| `admin/src/components/GlobalSearch.vue` | 全局搜索：Ctrl+K 快捷键搜索菜单和页面 |
| `admin/src/components/NotificationCenter.vue` | 通知中心：消息提醒列表 + 未读标记 |
| `admin/src/components/FullscreenToggle.vue` | 全屏切换：一键全屏/退出全屏 |
| `admin/src/views/ErrorPage.vue` | 错误页面：404/500 统一错误展示 |

### 修改文件（7个）

| 文件路径 | 改动内容 |
|---------|---------|
| `admin/src/App.vue` | 全部硬编码颜色替换为CSS变量 + 暗黑模式Element Plus变量覆盖 + 对话框/分页移动端适配 |
| `admin/src/views/Layout.vue` | 移动端响应式（抽屉式侧边栏+遮罩层）+ 集成4个全局功能组件 + 菜单缓存 + 主题感知 |
| `admin/src/components/Tabs.vue` | 响应式适配 + CSS变量替换 + 菜单数据缓存 |
| `admin/src/views/Login.vue` | 左右分栏布局 + 品牌展示区 + 动画效果 + 移动端响应式适配 |
| `admin/src/views/Dashboard.vue` | CSS变量替换 + el-col响应式断点(xs/sm/md) + 移动端媒体查询 |
| `admin/src/router/index.ts` | 404/500错误路由 + 通配符路由兜底 + scrollBehavior |
| `admin/src/main.ts` | 移除全局图标注册（性能优化） |

---

## 一、主题系统

### 设计思路

采用 CSS 变量驱动的主题系统，而非 Element Plus 内置的 CSS 变量覆盖方案。原因：
1. 需要控制侧边栏、头部等自定义区域的颜色，这些不在 Element Plus 变量范围内
2. 需要支持多套预设主题（不仅仅是亮色/暗色），CSS 变量方案更灵活
3. 切换主题时只需修改 CSS 变量值，无需重新加载样式文件

### 架构设计

```
用户选择主题
    ↓
settingsStore.setTheme(name)
    ↓
getThemePreset(name) → 获取 ThemePreset 对象
    ↓
applyThemeToDocument(preset) → 批量设置 document.documentElement.style 的 CSS 变量
    ↓
浏览器即时渲染新主题
```

### 主题预设

系统内置 8 套预设主题，分为亮色和暗色两组：

**亮色主题**（5套）：
- `default` - 默认蓝紫：主色 #667eea，侧边栏 #1a1a2e
- `tech-blue` - 科技蓝：主色 #409eff，侧边栏 #001529
- `fresh-green` - 清新绿：主色 #67c23a，侧边栏 #1b2a1b
- `warm-orange` - 活力橙：主色 #e6a23c，侧边栏 #2b1d0e
- `elegant-red` - 中国红：主色 #f56c6c，侧边栏 #2b1010

**暗色主题**（3套）：
- `dark` - 暗黑模式：主色 #667eea，侧边栏 #141414
- `dark-blue` - 深蓝暗黑：主色 #409eff，侧边栏 #0a1628
- `dark-green` - 深绿暗黑：主色 #67c23a，侧边栏 #0a1a0a

### CSS 变量清单

所有主题色通过 `--rs-*` 前缀的 CSS 变量控制，共 22 个变量：

| 变量 | 用途 | 示例值（默认蓝紫亮色） |
|------|------|----------------------|
| `--rs-primary` | 主题色 | #667eea |
| `--rs-primary-light` | 主题色浅色 | #667eea20 |
| `--rs-primary-dark` | 主题色深色 | #667eeacc |
| `--rs-sidebar-bg` | 侧边栏背景 | #1a1a2e |
| `--rs-sidebar-text` | 侧边栏文字 | rgba(255,255,255,0.7) |
| `--rs-sidebar-active-bg` | 侧边栏激活项背景 | #667eea |
| `--rs-sidebar-active-text` | 侧边栏激活项文字 | #ffffff |
| `--rs-sidebar-hover-bg` | 侧边栏悬停背景 | rgba(255,255,255,0.08) |
| `--rs-header-bg` | 顶部导航栏背景 | #ffffff |
| `--rs-header-text` | 顶部导航栏文字 | #606266 |
| `--rs-main-bg` | 主内容区背景 | #f0f2f5 |
| `--rs-card-bg` | 卡片背景 | #ffffff |
| `--rs-text-primary` | 主要文字 | #303133 |
| `--rs-text-regular` | 常规文字 | #606266 |
| `--rs-text-secondary` | 次要文字 | #909399 |
| `--rs-text-placeholder` | 占位文字 | #c0c4cc |
| `--rs-border` | 边框色 | #e4e7ed |
| `--rs-border-light` | 浅色边框 | #f0f0f0 |
| `--rs-shadow` | 阴影色 | rgba(0,0,0,0.06) |
| `--rs-dialog-header-bg` | 对话框头部背景 | linear-gradient(...) |
| `--rs-dialog-header-text` | 对话框头部文字 | #ffffff |

### 暗黑模式实现

暗黑模式通过两个机制协同工作：

1. **自定义 CSS 变量**：`applyThemeToDocument()` 设置暗色主题的 `--rs-*` 变量值
2. **Element Plus 暗黑模式**：给 `<html>` 添加 `dark` 类名，触发 Element Plus 内置的暗黑 CSS 变量覆盖

在 `App.vue` 的全局样式中，通过 `html.dark` 选择器覆盖了 Element Plus 的以下变量：
- `--el-bg-color` / `--el-bg-color-overlay` / `--el-bg-color-page`
- `--el-text-color-primary` / `--el-text-color-regular` / `--el-text-color-secondary` / `--el-text-color-placeholder`
- `--el-border-color` / `--el-border-color-light` / `--el-border-color-lighter` / `--el-border-color-extra-light`
- `--el-fill-color` / `--el-fill-color-light` / `--el-fill-color-lighter` / `--el-fill-color-extra-light`
- `--el-mask-color` / `--el-box-shadow` / `--el-box-shadow-light` / `--el-box-shadow-lighter` / `--el-box-shadow-dark`

### 用户偏好持久化

`useSettingsStore` 管理以下用户偏好，自动保存到 `localStorage`：

| 设置项 | 类型 | 默认值 | 说明 |
|--------|------|--------|------|
| themeName | string | 'default' | 当前主题名 |
| layoutMode | 'side' \| 'top' \| 'mix' | 'side' | 布局模式 |
| sidebarCollapsed | boolean | false | 侧边栏是否折叠 |
| showTagsView | boolean | true | 是否显示标签页 |
| fixedHeader | boolean | true | 是否固定头部 |
| showBreadcrumb | boolean | true | 是否显示面包屑 |
| showLogo | boolean | true | 是否显示 Logo |
| fontSize | number | 14 | 字体大小 |
| animationEnabled | boolean | true | 是否启用动画 |

### 新增主题步骤

1. 在 `admin/src/theme/index.ts` 的 `themePresets` 数组中添加新预设
2. 调用 `buildTheme()` 工厂函数，传入主题名、标签、模式、主色、侧边栏色等参数
3. ThemeSwitcher 组件会自动读取 `availableThemes` 并展示新主题

---

## 二、响应式设计

### 断点策略

| 断点 | 宽度范围 | 布局策略 | 侧边栏行为 |
|------|---------|---------|-----------|
| 大屏桌面 | ≥1200px | 完整布局 | 常驻，可手动折叠 |
| 中屏 | 992px-1199px | 缩小间距 | 常驻，可手动折叠 |
| 平板 | 768px-991px | 侧边栏默认折叠 | 默认折叠，可手动展开 |
| 移动端 | <768px | 抽屉式布局 | 抽屉弹出 + 遮罩层 |

### 移动端核心实现

**1. 移动端检测**
```typescript
const isMobile = ref(false)
const checkMobile = () => {
  isMobile.value = window.innerWidth < 768
  if (isMobile.value) {
    settingsStore.sidebarCollapsed = true
  }
}
onMounted(() => {
  checkMobile()
  window.addEventListener('resize', checkMobile)
})
```

**2. 抽屉式侧边栏**
- 侧边栏使用 `position: fixed` + `transform: translateX(-100%)` 默认隐藏
- 展开时添加 `mobile-open` 类，`transform: translateX(0)` 滑入
- 遮罩层使用 `position: fixed` + `background: rgba(0,0,0,0.5)` 覆盖主内容
- 点击遮罩层关闭侧边栏

**3. 文字标签隐藏**
- 使用 `.hide-on-mobile` CSS 类，在 `@media (max-width: 768px)` 下 `display: none`
- 应用于：顶部导航栏的"搜索"、"清除缓存"文字、用户名等

**4. 对话框适配**
- 768px 以下：宽度 92%，上边距 5vh
- 480px 以下：宽度 96%，上边距 2vh，圆角缩小

**5. 表格适配建议**
- 当前表格在移动端仍使用 el-table 横向滚动
- 后续可考虑在移动端切换为卡片式布局

### 各页面响应式适配

| 页面 | 适配策略 |
|------|---------|
| Layout | 抽屉式侧边栏 + 遮罩层 + 隐藏面包屑 |
| Tabs | 隐藏图标 + 缩小标签宽度 + 隐藏滚动按钮 |
| Dashboard | el-col 响应式断点 + 统计卡片 2列/1列 + 隐藏欢迎装饰 |
| Login | 隐藏左侧品牌区 + 右侧全屏 + 顶部小 Logo |
| App.vue 全局 | 对话框/分页组件移动端适配 |

---

## 三、全局功能组件

### ThemeSwitcher（主题切换器）

- **位置**：顶部导航栏
- **交互**：点击弹出 Popover 面板
- **功能**：
  - 明暗模式一键切换（两个大按钮）
  - 8 种主题色选择（4x2 网格）
  - 重置按钮恢复默认设置
- **实现**：使用 `el-popover` + `useSettingsStore`

### GlobalSearch（全局搜索）

- **位置**：顶部导航栏
- **快捷键**：Ctrl+K 打开搜索对话框
- **功能**：
  - 搜索菜单和页面（基于菜单树数据）
  - 搜索结果高亮关键词
  - 键盘导航（上下箭头 + Enter 选择）
  - ESC 关闭搜索
- **数据源**：从 `/menu/tree` API 加载菜单数据，展平为搜索列表
- **实现**：使用 `el-dialog` + 自定义搜索输入框 + 结果列表

### NotificationCenter（通知中心）

- **位置**：顶部导航栏
- **交互**：点击弹出 Popover 面板
- **功能**：
  - 未读消息数量 Badge 提示
  - 通知列表（支持 success/warning/info/error 四种类型）
  - 点击标记已读
  - 全部标记已读按钮
- **当前状态**：UI 框架已完成，通知数据为空列表，后续可对接后端 WebSocket 或轮询 API

### FullscreenToggle（全屏切换）

- **位置**：顶部导航栏
- **功能**：调用 Fullscreen API 切换全屏/退出全屏
- **图标**：全屏时显示 Aim 图标，非全屏时显示 FullScreen 图标

### ErrorPage（错误页面）

- **路由**：`/404`（页面未找到）、`/500`（服务器错误）
- **通配符**：`/:pathMatch(.*)*` 重定向到 `/404`
- **功能**：
  - 大号错误码（渐变色文字）
  - 错误标题和描述
  - "返回首页"和"返回上页"按钮
- **Props**：`code`（错误码）、`title`（标题）、`description`（描述）

---

## 四、登录页面设计

### 布局方案

采用现代流行的左右分栏布局：

**左侧品牌展示区**（`login-brand`）：
- 深色渐变背景（`#0f0c29 → #1a1a3e → #24243e`）
- 网格纹理背景（`background-image` 线性渐变模拟网格线）
- 3 个光球动画（`radial-gradient` + `blur(80px)` + `orbFloat` 关键帧动画）
- 3 条斜线装饰增加层次感
- Logo 带呼吸光晕动画（`logoPulse` 关键帧）
- 产品标题使用渐变文字效果（`-webkit-background-clip: text`）
- 4 个产品特性卡片（毛玻璃效果 + 悬停位移动画）
- 底部版权信息

**右侧登录表单区**（`login-form-side`）：
- 纯白背景，简洁专注
- "欢迎回来"大标题 + 副标题引导
- 输入框圆角 10px + 聚焦时主题色光晕
- 验证码图片悬停：边框变色 + 刷新图标覆盖层
- 登录按钮 48px 高 + 悬停上浮阴影

**移动端适配**（≤768px）：
- 隐藏左侧品牌展示区
- 右侧全屏显示
- 顶部显示小 Logo（`mobile-logo`，桌面端隐藏）
- 表单标题居中

### 动画效果

| 动画 | 关键帧 | 效果 |
|------|--------|------|
| orbFloat | 10s/12s/8s | 光球缓慢浮动 + 缩放 |
| logoPulse | 3s | Logo 呼吸光晕（box-shadow 扩散收缩） |

---

## 五、性能优化

### 菜单数据缓存

- **缓存位置**：`sessionStorage`
- **键名**：`rskycms_menu_tree`
- **写入时机**：首次加载菜单 API 成功后
- **读取时机**：Layout 和 Tabs 组件加载菜单时优先读取缓存
- **清除时机**：退出登录时清除

### 图标按需引用

**改造前**：
```typescript
// main.ts - 全局注册所有图标（约 280 个组件）
for (const [key, component] of Object.entries(ElementPlusIconsVue)) {
  app.component(key, component)
}
```

**改造后**：
```typescript
// 各组件内按需 import
import { User, Setting, Document } from '@element-plus/icons-vue'
```

**Layout 中的图标缓存**：
```typescript
const iconCache = new Map<string, any>()
const getIcon = (iconName?: string) => {
  if (!iconName) return Document
  if (iconCache.has(iconName)) return iconCache.get(iconName)
  const icon = ElementPlusIconsVue[iconName as keyof typeof ElementPlusIconsVue]
  if (icon) {
    iconCache.set(iconName, icon)
    return icon
  }
  iconCache.set(iconName, Document)
  return Document
}
```

### 路由懒加载

所有页面组件均使用动态 `import()`：
```typescript
component: () => import('../views/Login.vue')
component: () => import('../views/Dashboard.vue')
component: () => import('../views/ErrorPage.vue')
```

### 滚动行为优化

路由切换自动回到顶部：
```typescript
scrollBehavior(_to, _from, savedPosition) {
  if (savedPosition) return savedPosition
  return { top: 0 }
}
```

---

## 六、后续优化建议

### 短期可做

1. **通知中心对接后端**：通过 WebSocket 或轮询 API 获取实时通知
2. **全局搜索增强**：支持搜索页面内容、快捷操作、最近访问
3. **表格移动端卡片布局**：在移动端将 el-table 切换为卡片列表
4. **骨架屏加载**：关键页面使用 el-skeleton 替代 loading

### 中期可做

5. **布局模式切换**：实现顶部导航模式和混合导航模式（layoutMode 已预留）
6. **自定义主题色**：允许用户通过颜色选择器自定义主色调
7. **页面切换动画优化**：增加更多过渡效果选项
8. **键盘快捷键系统**：全局快捷键管理面板

### 长期可做

9. **无障碍访问（A11y）**：ARIA 标签、键盘导航、屏幕阅读器支持
10. **国际化（i18n）**：多语言支持框架
11. **PWA 支持**：离线缓存、安装到桌面
12. **微前端架构**：支持插件模块独立部署

---

## 七、开发规范总结

### 新增页面开发规范

1. **颜色**：必须使用 `--rs-*` CSS 变量，禁止硬编码颜色值
2. **响应式**：新增页面需考虑移动端适配，参考 768px/992px/1200px 断点
3. **移动端隐藏**：使用 `.hide-on-mobile` 类隐藏不需要的文字标签
4. **图标**：按需 import，不要全局注册
5. **菜单缓存**：读取菜单数据时优先从 `sessionStorage` 缓存获取
6. **对话框**：移动端需考虑宽度自适应
7. **主题感知**：新增组件的颜色应跟随主题变化，使用 CSS 变量而非固定值
