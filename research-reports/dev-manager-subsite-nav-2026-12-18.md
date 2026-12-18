# Research Report: 开发管理器「子站总览」入口设计方案

- Date: 2026-12-18
- Goal: 在 dev-manager（WinForms GUI）中设计「子站项目名称 + 访问地址」的展示方案——新增弹窗按钮 + 主页快捷入口
- Status: completed（设计方案已定稿，待用户确认后实施）
- 输出格式: 高管摘要（Executive Summary，用户选定）

---

## 🔬 研究主题

dev-manager「子站总览」入口设计：弹窗全量清单 + 主页快捷入口

## ⚡ 核心结论

采用与 Google App Launcher 同构的**两层入口结构**：
1. 顶部按钮区新增「子站导航」按钮 → 模态弹窗分组展示全部子站（名称 + 地址 + 运行状态），点击条目用默认浏览器打开；
2. 主页在服务列表底部加「快速访问」常驻小区块放 2~3 个最高频地址，另给服务列表加「双击打开」作为隐式捷径。

## 📊 置信度：高

本地一手代码盘点（dev-manager.ps1 全文、dev-config.json）+ 8 次联网检索、15 个有效来源（其中 Microsoft Learn、NN/g、Material Design 3、PatternFly、Google 官方支持 5 个高权威）+ 4 项关键事实交叉验证一致。

---

## 关键发现

### 1. 本地现状（一手代码）

- GUI 布局：标题/副标题 → 2px 紫色分隔线 → 按钮区（FlowLayoutPanel，13 个自绘 UiButton，124×44，中文主行+英文副行，5 种变体）→ 左侧服务列表（400px，自绘 ListBox：名称·端口 + 状态圆点）→ 右侧日志区（右下浮动清屏）→ 底部状态栏（32px）。
- 交互现状：列表单击=勾选、Space=勾选；**没有任何打开浏览器/展示地址的能力**——需求是真实空白。
- 代码钩子：按钮总数 `13` 硬编码在行数计算里（`$btnRows = [Math]::Ceiling(13 / $perRow)`，代码注释已自我提醒需同步）；已有多个 ShowDialog 弹窗先例（日志选择、端口输入、退出确认）；DPI 缩放统一走 `Get-GuiPx`；深色 Catppuccin 风格配色（accent 紫 137,110,255、绿 166,227,161）。

### 2. 子站全量清单（一手盘点，dev-config.json + backend/public + route/app.php）

**开发服务**（dev-config.json `services`，地址 `http://localhost:{port}`）：

| 名称 | 端口 | 默认启动 |
|---|---|---|
| 后端 API | 8000 | 是 |
| 后台管理 | 5173 | 是 |
| 前台展示 | 5174 | 是 |
| 小程序H5(开发) | 5175 | 否 |

**后端托管站点**（均依赖 8000 端口的后端服务启动）：

| 名称 | 地址 |
|---|---|
| 后台管理（生产包） | http://localhost:8000/admin/ |
| 小程序H5（生产包） | http://localhost:8000/h5-mini/ |
| 文档站 | http://localhost:8000/readme/index.html |
| 前台模板页（site） | http://localhost:8000/site |

admin-cdn、admin-layui、page、page-jquery 为模板存档，非活跃站点，不列入。

### 3. 业界设计模式（网络调研）

- **两层入口结构**（Google App Launcher 官方支持文档 + 2026-01 Material 3 Expressive 重设计报道）：高频 favorites 置顶常驻 + 完整应用列表收进启动器面板。与本项目「主页快捷入口 + 弹窗全量」完全同构。
- **Quick links 数量纪律**（NN/g《Quicklinks is a vague term》2014 + TYPENORM 2026）：可扫读集合为 **4~8 个**；常驻区放静态核心 + 明确分区；header/顶部是错误位置（空间贵、与主操作竞争）；例外是单个高频动作可升格为按钮；标签要可扫读（名词开头、避免共享前缀）。
- **弹窗合规性**（NN/g《Modal & Nonmodal Dialogs》2017 + Material Design 3 Dialogs guidelines）：模态要 sparingly，但「响应用户主动任务」的查看型弹窗是合规用法；MD3 明确 basic dialogs 常见形态就包括 lists（quick selection）。dev-manager 的弹窗是用户点按钮主动打开的参考面板，打断成本低。
- **Context selector 不适用**（PatternFly 官方）：上下文选择器用于「切换应用上下文」，本项目场景是「打开外部站点」，语义不符；且 50+ 站点塞小下拉很糟糕（Signal Sciences 重设计案例）——反向佐证数量不大时弹窗是正确容器。

### 4. WinForms 落地路径（Microsoft Learn 官方文档）

- 打开浏览器：`Start-Process "http://..."`（协议关联，系统选择默认浏览器），Start-Process 官方文档与 LinkLabel 官方文档（`System.Diagnostics.Process.Start(url)`）双源一致；`Start-Process` 文档注明非可执行目标走关联程序打开。
- 常驻链接控件：`LinkLabel`（官方推荐，支持 LinkData 存 URL、LinkClicked 事件、Visited 状态）。
- 双击惯例：Windows UX 指南（Win32 uxguide inter-mouse）——可选对象单击=选中、双击=打开默认命令；同时明确「双击不直觉，不能作为唯一路径」→ 双击只能作为加分捷径，弹窗与常驻链接才是显式主路径。
- 冲突核查：列表勾选逻辑在 `MouseDown`（单击），`DoubleClick` 事件独立触发，二者不冲突。

---

## 设计方案（综合结论）

### 方案总览：两层入口结构

```
层2 常驻（主页，高频）
├─ 服务列表底部「快速访问」小区块：后台管理 / 前台展示 / 文档站（3 个 LinkLabel，accent 色）
└─ 服务列表双击 = 打开该项服务地址（隐式捷径，单击勾选语义不变）

层1 全量（弹窗，需求1）
└─ 按钮区新增「子站导航\nSites」（neutral 变体，置于「查看日志」之后）
   → ShowDialog 模态弹窗「子站总览 · Sites」：
     第一组「开发服务」：4 行，名称 + 完整地址 + 状态圆点（运行中绿/未启动灰，与主列表同源）
     第二组「后端托管站点 · 需启动后端」：4 行，名称 + 完整地址
     每行「打开」动作：点击 → Start-Process 打开默认浏览器
     底部单个「关闭」按钮（MD3：确认钮靠边、最多两个动作）
```

### 布局示意（弹窗）

```
┌──────────────────────────────────────────────┐
│  子站总览 · Sites                              │
│  ──────────────────────────────────────────  │
│  开发服务                                      │
│  ● 后端 API        http://localhost:8000  [打开] │
│  ● 后台管理        http://localhost:5173  [打开] │
│  ● 前台展示        http://localhost:5174  [打开] │
│  ○ 小程序H5(开发)  http://localhost:5175  [打开] │
│  后端托管站点 · 需启动后端                       │
│  ○ 后台管理(生产)  http://localhost:8000/admin/ [打开] │
│  ○ 小程序H5(生产)  http://localhost:8000/h5-mini/ [打开] │
│  ○ 文档站          http://localhost:8000/readme/index.html [打开] │
│  ○ 前台模板页      http://localhost:8000/site  [打开] │
│                                    [ 关闭 ]   │
└──────────────────────────────────────────────┘
```

### 实施要点（WinForms / PS 5.1）

1. **按钮总数常量 13 → 14**：`$btnRows` 计算与按钮区注释同步改，否则新按钮被裁切（代码内已有自我提醒注释）。
2. **地址动态读取**：端口从 dev-config.json `services` 推导（每次打开弹窗时读当前配置），用户改过端口也能显示正确地址；托管站点前缀同样用配置中的后端端口拼接，不写死 8000。
3. **状态实时性**：弹窗打开瞬间按主列表同源的端口探测刷新状态点；未启动的开发服务行「打开」可保留可点（浏览器会显示连接失败，但行内给出灰色提示「未启动」），避免禁用逻辑引入误判。
4. **快速访问区块**：`listPanel` 内 `Dock=Bottom` 高约 90px 的 Panel，标题「快速访问」+ 3 个 LinkLabel（LinkColor 用 accent 紫、Visited 变灰），高度计入左栏布局不挤占列表（列表本身 Fill）。
5. **双击打开**：`$list.Add_DoubleClick` → 取选中项端口 → `Start-Process`；状态栏文案追加「双击服务行打开站点」提示。
6. **样式统一**：弹窗复用现有配色/圆角/字体变量，所有尺寸过 `Get-GuiPx`；按钮用现有 `UiButton` 变体，不引入新控件风格。
7. **控制台菜单形态**：同步给控制台菜单加一个对应选项（如 `S` 子站总览），保持双形态功能对齐（README 同步更新）。

### 被否备选（记录理由）

- **状态栏放链接**：32px 高已含模式/快捷键/配置路径三段信息，再塞链接必溢出；TYPENORM 亦指出顶部/状态条是 quick links 的错误位置。
- **下拉菜单式切换器**：PatternFly 语义是切换上下文而非打开外部站点；空间装不下完整地址列。
- **侧边抽屉**：WinForms 无现成组件，自绘成本高收益低；本项目场景一屏弹窗已够。

---

## 矛盾与不确定性

- NN/g 与 MD3 都强调模态要少用；本项目弹窗为用户主动触发的查看面板，属两家准则允许的用法，但若未来子站数量大幅增长（>12），弹窗需引入滚动或考虑升级为独立窗口。
- 「打开」在服务未启动时的行为有两种流派（禁用 vs 保持可点+提示）：方案选择保持可点+行内灰字提示，理由是禁用逻辑依赖端口探测准确性，误禁用比让用户看到浏览器连接失败更糟。此点实施时如用户有偏好可调。

## 信息缺口

- 端口探测（TCP connect）在 PS 5.1 GUI 内的执行时机若造成弹窗打开卡顿，需改异步/后测——实施阶段验证，不影响方案结构。

## 来源

1. Microsoft Learn — Start-Process（高权威）：https://learn.microsoft.com/en-us/powershell/module/microsoft.powershell.management/start-process
2. Microsoft Learn — LinkLabel 控件链接网页（高权威）：https://learn.microsoft.com/en-us/dotnet/desktop/winforms/controls/link-to-an-object-or-web-page-with-wf-linklabel-control
3. Microsoft Learn — LinkLabel.Link / LinkClicked API（高权威）：https://learn.microsoft.com/en-us/dotnet/api/system.windows.forms.linklabel.linkclicked
4. Microsoft Win32 UX Guide — inter-mouse 双击惯例（高权威，Win7 版但原则仍适用）：https://learn.microsoft.com/en-us/windows/win32/uxguide/inter-mouse
5. NN/g — Modal & Nonmodal Dialogs: When (& When Not) to Use Them（高权威，2017-04-23）：https://www.nngroup.com/articles/modal-nonmodal-dialog/
6. NN/g — Quicklinks is a vague term…（高权威，2014-09）：https://www.nngroup.com/articles/quicklinks-label-intranet/
7. Material Design 3 — Dialogs guidelines（高权威）：https://m3.material.io/components/dialogs/guidelines
8. PatternFly — Context selector design guidelines（高权威）：https://www.patternfly.org/components/menus/context-selector/design-guidelines/
9. Google 官方支持 — Use the Google bar（高权威）：https://support.google.com/accounts/answer/1714464
10. 9to5Google — Google app launcher Material 3 Expressive 重设计（行业媒体，2026-01-26）：https://9to5google.com/2026/01/26/google-app-launcher-m3e-redesign/
11. TYPENORM — Quick Links: Designing Shortcut Navigation（行业文章，2026-09-20）：https://typenorm.com/articles/quick-links-designing-shortcut-navigation
12. OdeToCode（Scott Allen）— On the Design of App Launchers（技术博客，2019-04-04）：https://odetocode.com/blogs/scott/archive/2019/04/04/on-the-design-of-app-launchers.aspx
13. UX StackExchange — 9-dots apps menu 讨论（社区，用于发现线索）：https://ux.stackexchange.com/questions/82391/
14. Thomas Maurer — Open website from PowerShell（技术博客，2017-02-14）：https://www.thomasmaurer.ch/2017/02/open-website-from-powershell/
15. 本地一手来源：tool/dev-launcher/dev-manager.ps1、dev-config.json、README.md；backend/route/app.php；backend/public/ 目录结构（D:/gitee/rsky-cms 仓库工作区）

## 方法说明

- 检索：8 轮（site switcher/app launcher、NN/g modal、MD3 dialogs、Start-Process 官方文档、app launcher 真实产品、quick links 模式、WinForms LinkLabel、双击交互惯例），Bing 优先语义组织查询词，官方文档优先。
- 交叉验证：Start-Process 打开 URL（微软官方 + 3 个独立技术来源）；弹窗适用性（NN/g 与 MD3 双规范互证）；两层入口结构（Google 官方支持文档与重设计报道互证）；双击惯例（微软 UX 指南 + 桌面交互书籍/社区一致）。
- 本地盘点：dev-manager.ps1 全文关键段（GUI 构建、按钮定义、布局代码）、dev-config.json 全文、backend/public 与 route/app.php 实际结构核对。


---

## 🔁 修订 v1.2（2026-12-18 上午）：子站清单 JSON 配置化

### 需求变更

用户新增要求：子站列表做成**可配置的 JSON 文件**，改 JSON 即更新弹窗与主页快捷入口，不改代码。

### 关键事实（决定配置文件形态）

- 管理器已有配置驱动先例：dev-config.json 的 services/builds/backup 段（start-all 打包子菜单即"加配置不改代码"）。
- 但 dev-config.json 会被管理器**整体重写**：控制台菜单改端口/命令/名称、备份设置等操作触发 `Save-Config`（ConvertTo-Json 回写）。用户手改内容若混入该文件，一次控制台编辑就可能被格式化/冲掉。
- exe 已有"按 dev-config.json 自动定位项目根"的逻辑，新配置文件沿用同一定位方式即可。

### 设计决策：独立只读配置文件 `sites-config.json`

- 位置：tool/dev-launcher/sites-config.json（与 dev-config.json 同目录，exe 定位逻辑复用）。
- 管理器对它**只读不写**，杜绝被 Save-Config 冲掉的风险；user 随便改。
- 每次打开弹窗/刷新主页时重新读取 → **改完 JSON 立即生效，无需重启管理器**（热加载）。

### JSON 结构约定

{
  "sites": [
    {
      "key":      "admin-dev",          // 必填、唯一：状态跟踪与日志标识
      "name":     "后台管理(开发)",      // 必填：显示名称
      "url":      "http://localhost:5173", // 必填：完整访问地址（http/https 开头）
      "group":    "dev",                // 可选：dev | hosted | custom，决定弹窗分组；默认 custom
      "port":     5173,                 // 可选：填了才做运行状态探测（绿点/灰点）
      "favorite": true,                 // 可选：true 进主页「快速访问」区，最多取前 4 条
      "enabled":  true                  // 可选：false 时弹窗隐藏该条（临时下架不用删）
    }
  ]
}

### 容错与校验（保证配置错误不瘫痪功能）

- JSON 解析失败：弹窗顶部红字提示 + **回退内置默认 8 条清单**，日志区同步提示；功能永不因手误瘫痪。
- 字段校验：缺 key/name/url 或 url 非 http(s) 开头的条目跳过，弹窗底部列出「N 条无效条目已忽略」；key 重复取后值并提示。
- 主页快捷区最多取 favorite=true 的前 4 条（NN/g 快捷区数量纪律 4~8 的下限侧）。

### 交互闭环

- 弹窗底部加「编辑 sites-config.json」小按钮 → 记事本打开文件；保存后关弹窗重开即生效（读时加载天然支持）。
- 主页快捷区与弹窗同源同刷新逻辑；控制台菜单「S 子站导航」读同一文件，双形态一致。

### 文档同步（按项目约定）

- 新增配置文件后，须同步 dev-launcher README、docs 目录树与端口/文件清单描述（docs-structure-sync 约定）。

### 对原方案的影响面

- 需求一/需求二的交互形态不变（按钮弹窗 + 主页快捷区 + 双击捷径），仅数据源从"内置常量"改为"sites-config.json 驱动 + 内置清单兜底"。
- 实现顺序建议：先写默认 sites-config.json（内容即原方案 8 条）→ 改造 GUI 数据层 → 再挂交互。

内容由AI生成

---
AIGC:
  Label: "1"
  ContentProducer: 001191340100MA8QP9WJ5400000
  ProduceID: f9695a8b-1474-4968-ae9c-e755ee09770e:15d9c45d-65db-418e-a895-eb54d9a09628
  ReservedCode1: ""
  ContentPropagator: 001191340100MA8QP9WJ5400000
  PropagateID: f9695a8b-1474-4968-ae9c-e755ee09770e:15d9c45d-65db-418e-a895-eb54d9a09628
  ReservedCode2: ""
---
