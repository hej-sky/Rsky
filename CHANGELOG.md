# RskyCMS 修改记录

完整版本更新历史。最新版本见顶部；文档入口回到 [README.md](./README.md)。

## 更新日志

### v3.9.7 (2026-12-18)

**开发管理器弹窗标题栏样式统一：**

- 新增通用自绘标题栏 `Set-CustomTitleBar`：暗色底 + 标题文字左留白 + 右上角关闭按钮 + 可拖动；替代系统白底标题栏（背景染色不稳、文字贴边无法留白）
- 备份目标、选择日志、退出确认、预检确认、信息/确认等弹窗接入自绘标题栏；子站导航与使用说明因自带标题行，保留 DWM 暗色标题栏避免重叠
- 修复闭包中颜色变量丢失导致标题栏分隔线绘制报错的问题
- dev-manager.exe 重编译至 v1.2.16

### v3.9.6 (2026-12-18)

**开发管理器通用化（配置驱动，可复用到其他项目）：**

- 新增项目档案 `tool/dev-launcher/project-config.json`（入库）：项目名、项目根、图标、PATH 自愈工具清单、子站分组、默认服务 / 打包任务 / 备份设置，全部由它驱动；脚本内不再写死 RskyCMS 品牌、服务清单与 12 项子站默认表
- 新增 `dev-manager.ps1 -Init`：在新项目目录一键生成 `project-config.json` / `sites-config.json` 模板（不覆盖已有文件）
- 通用化改造：窗口/弹窗/任务栏/临时文件名/备份默认值改读配置；单实例锁按项目根目录区分（不同项目可同时运行）；`sites-config.json` 不可用时按当前服务清单自动生成 `http://localhost:{port}` 临时入口；`pathHeal` 未配置时不再全盘扫描 PATH（启动更快）；目录定位改用标志文件判断（不再依赖 backend/admin/frontend 子目录）；`build-exe.ps1` 读项目档案定项目名/图标/项目根；`start-all.vbs` 启动失败提示改为通用文案并兼容脚本放项目根
- 修复通用场景下的旧配置兼容问题：空数组/空字符串字段被误判"缺失"后 Add-Member 报成员已存在；dev-config.json 的 services 为空时报错文案
- 子站导航弹窗条目过多时高度封顶到屏幕可用高度 85%（不再无限拉长超出屏幕），内容区自动出竖向滚动条
- 子站导航行内垂直对齐：以文字标签实测高度取行中心，圆点与 URL 统一对齐（原来圆点偏低、URL 比名称低约 4px）
- 圆点视觉重心微调：汉字字形墨迹重心偏下，圆点几何居中时显得略偏上，再下移约 1.5px（随 DPI 缩放）；dev-manager.exe 重编译至 v1.2.12
- 新增「使用说明」入口：主窗口标题区右下角链接文字，点击弹窗读取外部 md 文档（`project-config.json` 的 `usageDoc` → `usage.md` → `README.md`）并轻量渲染（#标题 / - 列表 / **加粗** / `代码`）；弹窗底部可「打开 md 原文件」；新增 `tool/dev-launcher/usage.md`；`-Init` 一并生成 usage.md 模板；dev-manager.exe 重编译至 v1.2.13
- 退出确认弹窗改为暗色自定义弹窗（与主界面统一配色 + 圆角 UiButton 按钮，替代系统 MessageBox）：三选一「停止服务并退出 / 仅退出 · 保留服务 / 取消」，Esc 等同取消；退出按钮与关闭窗口两处都用它；dev-manager.exe 重编译至 v1.2.14
- 其余系统 MessageBox 一并换成暗色自定义弹窗：新增通用 Show-DarkInfo（信息提示）与 Show-DarkConfirm（确认/危险操作），覆盖「恢复默认配置」确认、启动预检确认、备份地址提示、使用说明缺失/读取失败提示；单实例重复启动提示也用暗色弹窗（较早时机，独立实现）；`dev-manager.exe` 重编译至 v1.2.15
- README / tool/README / 项目结构文档同步「通用化：在其他项目中使用」说明；dev-manager.exe 重编译至 v1.2.10

### v3.9.5 (2026-12-18)

**开发管理器子站导航：**

- 新增「子站导航」入口（GUI 按钮 / 控制台 S 菜单 / 键盘 S）：弹窗分组展示全部子站的名称、访问地址与运行状态点，点击条目用默认浏览器打开
- 子站清单配置化：新增 `tool/dev-launcher/sites-config.json`（入库），弹窗/主页快速访问/控制台菜单三处共用；改完保存重开弹窗即生效（热加载），管理器对该文件只读不写，解析失败自动回退内置默认清单；默认清单与主 README「4. 访问地址」表一致（12 项，按 API 服务/后台管理/前端展示/其他页面分组，全部经由后端 8000）
- 主页「快速访问」常驻区：服务列表底部展示 `favorite=true` 的前 4 条，链接与弹窗同步刷新
- 服务列表新增双击行打开对应站点（不影响单击勾选）
- 弹窗底部支持「编辑 sites-config」「重载」；GUI/控制台/标题栏描述同步，dev-manager.exe 重编译至 v1.2.8
- 弹窗视觉修正：状态点改为抗锯齿圆形并与行文字垂直对齐；底部提示改为两行不再被按钮遮挡；URL 列与名称列间距修正（修 PowerShell 参数解析导致的列坐标计算错误）

### v3.9.4 (2026-12-17)

**开发管理器（GUI）完善：**

- GUI 全面优化：深色主题、自绘勾选列表、双语两行按钮、功能分组排序、清屏浮动按钮
- 备份产物：目标盘不可用弹窗换址（保存默认/备份）、隐藏后台执行、日志流式显示、自动探测 UTF-8/GBK 编码
- 打包选中：按勾选服务匹配打包任务（key/dir），隐藏执行、日志流式、deployTo 自动部署；默认任务补齐 admin/frontend
- 查看日志：双文件时弹窗三选一（标准输出/错误日志/都打开）
- 退出按钮无服务运行时不弹窗；Q/X 键盘快捷键（X=停服务直接退出）
- 一键编译 build-exe.ps1，编译产物 dev-manager.exe 入库随仓库分发；start-all.vbs 无黑窗入口
- batch_copy.bat 修复 BOM 与延迟展开取值错误，目标目录自动创建

**文档体系重构：**

- README 按主题拆分，新增 docs/ 目录（配置说明、数据库表结构、Redis缓存、功能特性、项目结构、自动路由、打包部署）
- 版本修改记录独立为 CHANGELOG.md，主 README 保留链接入口
- 文档索引全面更新；batch_copy 行为与编码注意事项补入 tool/README.md

### v3.9.3 (2026-12-16)

**小程序 H5 工作流完善：**

- 打包任务新增 `deployTo`：H5 打包成功后自动同步到 `backend/public/h5-mini` 由后端托管；`manifest.json` 配置 `h5.router.base` 与部署路径一致，避免资源根路径引用导致白屏
- 管理器新增第 4 项服务「小程序H5(开发)」（端口 5175，热重载）：`manifest.json` 配置 devServer 将 `/api` 代理到后端 8000，开发无跨域
- `api.js` API 地址按平台默认化：H5 走同源 `/api/v1`（免配置），小程序支持 `.env` 覆盖（见 `.env.example`）
- Sass 弃用告警治理：`vite.config.js` 用 `silenceDeprecations + quietDeps` 消除刷屏告警（uview-pro 仍用 `@import`，上游迁移后移除），H5 / 微信小程序双目标构建告警归零

### v3.9.2 (2026-12-16)

**开发工具增强：**

- 新增交互式开发管理器：根目录 `start-all.bat` + `tool/dev-launcher/`（PowerShell 5.1，无第三方依赖）
  - 单项/多项启动、按端口停止、一键升级依赖、启动前环境/依赖/端口预检
  - 端口与启动/升级命令可在 `dev-config.json` 自定义，菜单内也可改，支持一键恢复默认
  - 菜单 G「备份/复制项目」整合了 batch_copy 功能，源目录/目标目录/排除项均可配置（基于 robocopy）
- `tool/batch_copy.bat` 移至项目根目录，默认源目录改为脚本自定位（不再写死绝对路径）
- 补充开发管理器文档 `tool/dev-launcher/README.md`，同步更新 README / tool/README 引用

### v3.9.1 (2026-12-15)

**依赖升级到最新（admin / frontend / miniprogram）：**

- 构建链：Vite 5 → **8.4.3**（Rolldown 内核）、`@vitejs/plugin-vue` 6.1.1、`vue-tsc` 3.4.1
- 框架：Vue 3.5.47、Pinia 2 → **4.1.0**、vue-router 4 → **5.7.1**、Element Plus 2.14.9
- 工程：unplugin-auto-import 21.1.0、unplugin-vue-components 32.1.0、rollup-plugin-visualizer 7.3.0
- TypeScript 使用 **6.0.3**（7.x 原生版与 vue-tsc 3 尚不兼容：`typescript/lib/tsc` 不再导出）
- 小程序：uni-app 全家桶 → `3.0.0-5030920261208003`（官方 vue3 通道）、uview-pro 0.6.24、wujie 2.1.1
- 适配改动：
  - `tsconfig.json` 移除已废弃的 `baseUrl`（TS 6 起 paths 相对 tsconfig 解析）
  - 移除 `manualChunks` 强制分包，交给 Vite/Rolldown 自动拆分（避免库之间循环依赖触发 TDZ）
  - 修复 `webview.vue` 中 `defineOptions()` 引用 setup 局部变量的问题（改用普通 `<script>` 模块级变量中转）
- 验证：admin/frontend `vue-tsc` 0 错误、两端生产构建通过、frontend Vitest 91/91、小程序 `build:mp-weixin` 通过

### v3.9.0 (2026-12-15)

**后台 UI 现代化与首屏性能优化：**

- 视觉系统升级：统一设计令牌（圆角/阴影/间距），侧边栏、顶栏、标签页、卡片、表格、表单整体重绘
- 侧边栏：品牌区 + 菜单分组标题 + 渐变激活胶囊 + 底部收起按钮；折叠态图标居中
- 顶栏：轻玻璃质感、面包屑支持多级菜单、用户信息胶囊化
- 标签页：白底卡片 + 主色指示条，悬停/关闭交互更清晰
- 页面切换加入淡入位移动画；新增全局回到顶部；保留 8 套主题与暗黑模式
- 登录页表单升级为悬浮卡片式布局

**加载与性能：**

- 修复 `import * as ElementPlusIconsVue` 全量引入（改为菜单图标白名单，图标块 165KB → 37KB）
- 修复 `manualChunks` 把所有 Element Plus 组件强制打进首屏的问题（首屏元素库 929KB → 按需拆分）
- 移除 360KB 的 `theme-chalk/index.css` 全量样式，改为按需组件样式 + 函数式组件样式
- 首屏 JS+CSS 由约 1.74MB（gzip ≈ 473KB）降至约 258KB（gzip ≈ 81KB）
- 路由空闲预取常用菜单 chunk；KeepAlive 增加 `max` 上限；NProgress 异常兜底
- `index.html` 增加品牌化首屏占位与错误提示，避免白屏等待
- 分包策略回归 Rollup 自动拆分，消除手动分包导致的 TDZ 初始化错误

### v3.8.1 (2026-12-15)

**与远程合并后的复核与治理模块整改（详见 [工程约束与待办](code-wiki/docs/11-工程约束与待办.md)）：**

- 逐文件比对合并后差异，确认远程新增内容未被覆盖，保留上一轮全部修复
- 治理模块可运行化：修正 Service 错误基类、补齐 3 个缺失模型、修复批次 ID 溢出
- 新增 `app\library\ProjectRoot` 与 `app\library\FileScanner`，修复治理扫描路径与递归扫描
- 治理页面/接口从 `frontend` 迁入 `admin`，URL 改为 `/governance/*`，修复页面调用与列表数据字段
- 新增 `frontend/src/utils/navigation.ts` 打破 `request ↔ router` 循环依赖
- 前台 `request` 类型与运行时对齐；补全 `ContentItem` 字段
- 质量闸门：`admin` / `frontend` 的 `vue-tsc` 均为 0 条错误，`vitest` 91/91 通过，`php -l` 全量通过

### v3.8.0 (2026-12)

**全量审查与缺陷修复（阶段性报告本地留存，要点见 [工程约束与待办](code-wiki/docs/11-工程约束与待办.md)）：**

- 修复后台三级菜单渲染崩溃（`v-if` 与 `v-for` 同元素导致引用未定义变量）
- 修复单页列表「删除」按钮调用未定义方法
- 修复权限指令使用非法 `activated` 钩子导致 KeepAlive 恢复后不再校验
- 修复小程序配置页 placeholder 恒空（解构了 composable 未返回的字段）
- 收敛安全暴露面：前台配置接口过滤 `type=password` 与密钥类配置，后台 `config/all|getValue` 移入鉴权组
- 新增 `QueryHelper` 统一 LIKE 转义（含反斜杠），替换 11 处重复实现，代码生成器模板同步更新
- 分页 `limit` 钳制为 1–100，防全表扫描
- 8 个模块配置页重复的域名提示/预览逻辑收敛到 `useGlobalFrontendDomain` composable
- 移除调试路由 `/test`、`/demo`
- 新增 `backend/.example.env` 环境变量模板
- 文档同步：修正 README 目录树/数据库路径/脚本位置，重写 DEPLOY 的 Nginx 与构建说明，新增文档索引
- 类型收敛：admin `vue-tsc` 错误 40 → 27；前端响应拦截器增加空 header 容错

### v3.7.0 (2026-06)

**权限管理细化到按钮级别：**

- 权限系统从菜单级细化到按钮级，支持 add/edit/delete 等操作权限控制
- 新增 `PermissionCheck` 中间件，基于路由前缀匹配进行权限校验
- 新增 `PermissionService` 权限服务类，提供统一权限校验方法
- 角色权限配置支持树形结构展示，菜单权限下展开操作权限
- 前端按钮级权限控制指令 `v-permission="'module:action'"`

**操作日志功能：**

- 新增 `admin_operation_log` 表，记录后台人员所有操作日志
- 新增 `OperationLogController` 操作日志控制器
- 新增 `AdminOperationLog` 模型
- 日志记录包括登录、查看、添加、编辑、删除等全部操作
- 日志查询接口：列表、详情、清理旧日志
- 前端日志列表页面，支持筛选条件（操作人、操作类型、时间范围）

**订单系统插件（Order）：**

- 新增订单系统模块，商品管理、订单管理、微信支付一体化
- 商品管理（Product）：商品列表、详情、添加、编辑、删除
- 订单管理（Order）：订单列表、详情、状态管理
- 微信支付（WechatPayService）：签名生成、XML转换、回调验证
- 支付回调中间件（PaymentNotify）：处理支付结果回调
- 订单超时自动关闭功能
- 依赖 wechat 模块

**微信小程序插件（Miniapp）：**

- 新增微信小程序模块，提供页面配置、用户管理、分享功能
- 支持 uni-app + Vue3 + uView Pro + 无界微前端
- 小程序页面管理（MiniappPage）：页面列表、配置
- 小程序用户管理（MiniappUser）：用户信息、OpenID关联
- 小程序配置管理：appid、appsecret 等参数配置

**测试体系重构：**

- 统一测试目录结构：`tests/Unit`（单元测试）、`tests/Integration`（集成测试）
- 新增订单模块单元测试：OrderServiceTest、WechatPayServiceTest、OrderIntegrationTest
- 新增集成测试：订单集成测试、权限集成测试
- 更新 PHPUnit 配置，支持 Unit 和 Integration 测试套件
- 测试文件整理到 `tests/` 目录，删除旧的 `test/` 目录

**运维脚本整理：**

- 新增 `scripts/` 目录，集中管理运维脚本
- `deploy.php`：一键部署（数据库迁移、缓存清理、权限重置）
- `fix_permissions.php`：权限修复脚本
- `init_permissions.php`：权限初始化脚本
- 所有脚本路径引用已更新，支持在 `backend/` 目录下执行

### v3.6.0 (2026-05)

**微信快捷登录与网页授权功能拆分：**

- 新增 `wechat_web_auth_enabled` 配置项，微信快捷登录与网页授权独立控制
- 三个独立开关：启用微信公众号服务、启用微信快捷登录、启用网页授权
- 快捷登录只显示按钮不自动跳转，网页授权才自动跳转授权页
- 非微信浏览器不显示微信登录按钮
- 前端 scope 参数从后端配置获取，不再硬编码
- `authorize()` 接口新增 `purpose` 参数区分 login/auth 用途

**消息回复Tab分类管理：**

- 自动回复页面重构为Tab分类：关注回复/关键词回复/默认回复
- 关注回复和默认回复采用卡片式展示，关键词回复采用表格展示
- 编辑对话框自动根据类型隐藏无关字段

**图文回复News XML生成逻辑补全：**

- `link_type` 和 `link_id` 关联内容在回复中真正生效
- 新增 `createReplyFromModel()`、`buildNewsItems()`、`createNewsReply()` 方法
- 关联内容返回数据新增 `thumb` 缩略图字段

**用户管理关联微信粉丝：**

- 用户列表新增"关联微信"/"查看微信"按钮
- 新增微信粉丝详情对话框和关联粉丝搜索对话框
- 新增 `useWechatPlugin.ts` composable 检查微信插件状态
- 按钮显示条件：微信插件已安装 && 微信服务已启用

**静态HTML页面同步更新：**

- page/、page-jquery/ 目录下的 index.html 和 login.html 同步更新微信逻辑
- wechat.js 新增 `authScope` 配置和 `loadAuthConfig()` 方法

### v3.5.0 (2026-05)

**代码生成器插件（Codegen）：**

- 新增代码生成器模块，支持可视化配置自动生成 CRUD 代码和页面
- 支持 11 种字段表单类型：text/textarea/number/date/datetime/select/radio/checkbox/image/file/other
- 自动生成后端代码：Controller（8个标准方法）+ Model + SQL + module.json
- 自动生成 admin 后台页面：List.vue（搜索+分页+增删改查）+ Add.vue（添加/编辑）
- 自动生成 frontend 前台页面：{PascalName}List.vue（卡片布局+分页）+ {PascalName}Detail.vue（详情展示）
- 零侵入设计：路由自动注册，无需修改现有路由文件
- 完整卸载还原：备份→生成→注入→记录，卸载时精准清理
- 四层防护策略：零侵入设计→基础设施依赖→精准注入标记→完整备份还原
- 9 个 API 接口：list/detail/add/edit/delete/generate/uninstall/preview/cleanup
- 前台页面支持模块卸载检测（403→友好提示）
- 前台页面自带 header/footer，无布局组件依赖

**环境变量分层配置：**

- 后端：`.env`（基础）→ `.env.development` → `.env.production`
- admin：`.env`（基础）→ `.env.development` → `.env.production`
- frontend：`.env`（基础）→ `.env.development` → `.env.production`
- 三个独立开关：`VITE_ENABLE_ROUTE_LOG`、`VITE_ENABLE_REQUEST_LOG`、`VITE_ENABLE_DEBUG_TOOL`

**通用组件和 Composable：**

- 新增 admin 通用组件：UploadImage.vue（图片上传）、UploadFile.vue（文件上传）
- 新增 admin Composable：useListPage.ts（列表页通用逻辑）、useFormPage.ts（表单页通用逻辑）

### v3.4.0 (2026-05)

**插件系统重构 - 前端插件化：**

- 将单页功能(page)和内容管理(content)拆分为独立插件
- 为所有插件创建前端 Vue 3 组件
- 新增前端插件目录 `frontend/src/views/modules/`
- 插件列表：
  - `advert` - 广告插件（AdvertList.vue）
  - `content` - 内容插件（ContentList.vue, ContentDetail.vue）
  - `customapi` - 万能API插件（CustomApiDemo.vue）
  - `friendlink` - 友情连接插件（FriendlinkList.vue）
  - `guestbook` - 留言板插件（Guestbook.vue）
  - `page` - 单页插件（PageList.vue, PageDetail.vue）
  - `tag` - 标签插件（TagList.vue）
- 所有插件前端组件都支持模块卸载检测
- 更新路由配置，指向模块化组件目录
- 后端 ModuleCheck 中间件添加 page 和 content 模块支持
- 更新 ModuleService 添加新模块菜单路径和组件映射

**文档更新：**

- README.md 补充新的前端插件目录结构
- README.md 更新插件模块列表
- README.md 补充前端展示功能列表
- 更新插件开发规范文档

### v3.3.0 (2026-05)

**安全加固：**

- 修复上传接口未鉴权漏洞：upload 路由移至 Auth 中间件保护区域
- 修复微信配置接口公开访问风险：wechat 路由移至 Auth 中间件保护区域
- 修复登录用户名枚举漏洞：统一返回"用户名或密码错误"提示
- 修复批量赋值漏洞：所有控制器改用 `Request::only()` 白名单过滤
- 修复 SQL LIKE 注入风险：搜索关键词转义 `%` 和 `_` 通配符
- 修复 AdminController 编辑密码无法修改的 bug
- 修复 ExceptionHandle `isAjax` 判断过于宽泛（移除 `isGet` 判断）
- 修复 Upload 控制器暴露内部错误信息
- 修复 CaptchaController 硬编码字体路径，优先使用项目字体
- 生产环境 `.env` 配置修正：关闭调试模式、日志级别调整为 warning

**代码优化：**

- 消除 BaseController 三重代码重复：admin/index BaseController 继承公共 `app\controller\BaseController`
- 统一 API 响应格式：`common.php` 中 `msg` 字段统一为 `message`
- ModuleService 统一各模块菜单配置

**文档更新：**

- README.md 更新插件开发规范文档
- README.md 新增安全特性章节
- DEPLOY.md 修正生产环境配置说明

### v3.2.0 (2026-05)

**文档完善与静态资源模块说明：**

- 完善根目录 README.md，添加前后端分离静态资源模块说明
- 更新 backend/README.md，详细介绍 public 目录下各静态资源模块
- 补充访问地址列表，完整列出所有可用的前端/后台访问入口
- 整理项目结构，清晰说明多种技术栈的前端方案

### v3.1.0 (2026-05)

**插件文件整理：**

- 插件文件统一归类到 `modules/{plugin}/backend/` 目录
- 插件控制器移至 `backend/modules/{plugin}/backend/controller/`
- 插件模型移至 `backend/modules/{plugin}/backend/model/`
- 插件中间件移至 `backend/modules/{plugin}/backend/middleware/`
- 插件命令移至 `backend/modules/{plugin}/backend/command/`
- 插件服务移至 `backend/modules/{plugin}/backend/service/`
- 所有插件文件使用统一的命名空间 `app\modules\{plugin}\*`
- 新增诊断工具：`backend/public/diagnose_module.php`

**维护工具：**

- `diagnose_module.php` - 模块诊断工具
- `test_plugin_structure.php` - 插件结构验证工具
- `plugin_structure_report.php` - 项目结构报告工具

**启动脚本：**

- 新增跨平台启动脚本 `start-dev.py`
- 更新 `start-dev.bat` 使用相对路径 `%~dp0`
- 更新 `start-dev.sh` 使用相对路径 `dirname`

**相关文档**：

- [code-wiki/docs/05-插件系统.md](code-wiki/docs/05-插件系统.md) - 插件开发标准规范

### v3.0.0 (2026-05)

**完善功能：**

- 管理员管理完善：增加状态管理、个人信息修改、密码修改
- 角色管理完善：增加权限关联、排序
- 菜单管理完善：增加内链/外链类型、排序、图标
- 前台栏目管理完善：增加副标题、链接类型、SEO设置、无限子类
- 用户管理完善：增加微信OpenID关联（绑定/解绑）
- 系统配置完善：增加分组管理、动态配置
- 单页面管理完善：增加SEO设置
- 分类管理完善：增加列表直接修改排序、无限子类
- 内容管理完善：增加批量操作（删除/移动分类/属性标记）
- 模块管理完善：增加安装/卸载/同步功能
- 留言管理完善：增加审核、批量操作
- 数据库脚本完善：根据现有数据结构重新生成完整的database.sql

**前端展示完善：**

- 动态栏目导航：根据后台栏目配置动态渲染
- 内容列表：分类筛选、分页、缩略图
- 内容详情：完整展示、相关推荐、SEO
- 单页面展示：内容渲染、SEO
- 留言板：提交、列表、管理员回复
- UI美化：统一配色、响应式布局、动画效果
