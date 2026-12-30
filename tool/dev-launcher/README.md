# RskyCMS 开发管理器

交互式开发管理器，用于按配置启动 / 停止 / 升级前后端服务。相比早期的 `tool/start-dev/`（固定启动三个服务、无交互），本管理器支持逐项选择、端口自定义和一键升级。

脚本已**通用化**：项目名、服务清单、打包任务、备份设置、子站清单全部由配置 JSON 驱动，不写死在代码里；复制目录到其他项目、改两个 JSON 即可复用（见下方「通用化：在其他项目中使用」）。

`start-all.bat` 默认打开 **GUI 启动器**（WinForms 窗口）。图形界面的关闭按钮可以完全拦截，能正确实现“是 / 否 / 取消”弹窗。原控制台菜单保留为备用模式。

## 文件构成

| 文件 | 作用 |
|------|------|
| 项目根目录 `start-all.vbs` | **推荐双击入口**：隐藏运行 PowerShell 并调起 GUI 启动器，不闪 cmd |
| 项目根目录 `start-all.bat` | 兼容入口：内部转调 `start-all.vbs` |
| 项目根目录 `dev-manager.exe` | **免环境双击入口**：编译产物（已入库随仓库分发），双击直接打开 GUI 启动器；更新代码后用 `build-exe.ps1` 重新编译 |
| `dev-manager.ps1` | 核心逻辑（GUI / 控制台菜单 / 启动 / 停止 / 升级 / 配置 / 备份 / 打包），纯 PowerShell 5.1，无第三方依赖 |
| `build-exe.ps1` | 一键编译：读 `project-config.json` 的项目名/图标/项目根/`launcherVersion`（exe 默认版本号，无需手动传 `-Version`），调用 ps2exe 生成根目录 `dev-manager.exe`（首次自动从 PowerShell Gallery 安装编译器；编译前需先关闭运行中的旧 exe，否则文件被锁定会失败） |
| `project-config.json` | **项目档案（通用化核心，入库）**：项目名、项目根、图标、PATH 自愈工具清单、子站分组、默认服务/打包/备份。换项目只改它 |
| `dev-config.json` | 个人本地配置：端口、启动命令、升级命令、默认启动项、打包任务、备份设置（**不入库**；文件缺失时按 `project-config.json` 的 defaults 自动生成；已存在时按项目档案的功能顺序整理、自动补充新增项；项目档案 `configVersion` 提高时按档案刷新默认名称与排序，个人端口/启动项保留） |
| `sites-config.json` | 子站导航配置：弹窗/主页快速访问/控制台 S 菜单共用的子站清单（**入库**；管理器只读不写，改完保存重开弹窗即生效，解析失败时按当前服务清单生成临时入口兜底） |
| `usage.md` | 使用说明（**入库**；标题区右下角「使用说明」链接弹窗渲染显示本文件，改完保存重开弹窗即生效；也可在 `project-config.json` 的 `usageDoc` 指定其他 md 文件） |
| `logs/` | 后台模式运行时的服务日志（`*.out.log` / `*.err.log`，已由根 `.gitignore` 的 `*.log` 忽略） |
| `README.md` | 本文档 |

## 使用方法

双击项目根目录的 `start-all.vbs`（推荐，零 cmd 闪现；`start-all.bat` 也可双击，会转调 VBS），打开 **GUI 启动器**：

- 启动器采用深色现代 UI：顶部是标题与**两行两列分组工具栏**（中文主行 + 英文简写副行，按钮宽度按文字实测自适应，高度 40px），工具栏与下方内容区之间有一条**全宽分隔条**（1px 强调色高光线 + 深色阴影）；左侧是服务勾选区，右侧深色区域是日志/进度输出，日志区**右下角有「清屏」浮动按钮**，底部显示启动模式、快捷键与配置路径
- 左侧单击服务即可勾选/取消勾选（无需先选中再点复选框），可连续点击多个服务；默认勾选配置项 `startDefault=true` 的服务
- 顶部按钮分两行两列（左列：服务 / 工具，右列：构建 / 系统），每行之间**分组上下对齐**（左列宽度统一取两行左列内容宽度的较大值，右列起始 x 一致）；分组 = 小号主色标题 + 紧跟一枚圆形「!」图标，**悬停「!」图标弹出分组说明**（如 服务 → 启动 / 停止 / 重启开发服务），列间为发丝分隔线：
  - **第一行左列 · 服务**：`启动选中` / `启动全部` / `重启选中` / `停止选中` / `停止全部`
  - **第一行右列 · 构建**：`打包选中` / `安装依赖` / `升级选中`
  - **第二行左列 · 工具**：`查看日志` / `子站导航` / `备份产物` / `打开配置` / `打开目录`
  - **第二行右列 · 系统**：`模式` / `恢复默认` / `退出`
  - 全部按钮直接可见，无二级菜单；窗口最小宽度按两列内容宽度自动兜底（不小于 900px），保证最小宽度下右侧按钮不被裁切

  「选中」类按钮需先在左侧勾选服务（未勾选时置灰并悬停提示）；启动/打包/备份的执行日志会实时滚动显示在右侧日志区
- 键盘快捷键：`Q` = 退出（等同退出按钮：无服务运行直接退出，有服务运行弹窗选择）；`X` = 停止服务并**直接退出**（不弹窗，慎用）；`S` = 子站导航弹窗。底部状态栏有提示；「退出并停服务」只有键盘快捷键，没有对应按钮
- `使用说明`（标题区右下角链接）：弹窗内读取外部 md 文档（`project-config.json` 的 `usageDoc` → 同目录 `usage.md` → `README.md`）并渲染标题/列表/加粗/代码，底部可「打开 md 原文件」；改文档保存后重开弹窗即生效
- `子站导航`：弹窗分组展示 `sites-config.json` 里全部子站（名称 + 访问地址 + 运行状态点），点击条目用默认浏览器打开；底部可「编辑 sites-config」「重载」，改 JSON 后保存重开弹窗即生效（无需重启管理器）。数据源异常时自动按当前服务清单生成临时入口（http://localhost:{port}）并在弹窗顶部提示；条目多时弹窗高度封顶屏幕可用高度 85%、内容区出现竖向滚动条；主页服务列表底部有「快速访问」常驻区（`favorite=true` 的前 4 条同步展示）；服务列表**双击行**也可直接用浏览器打开该服务站点
- `打开目录`：资源管理器打开项目根目录（`project-config.json` 的 `projectRoot`），低频快捷入口、不受服务勾选状态限制
- `关闭保护日志`：与脚本同目录的 `close-guard.log` 只追加不轮转，单文件超过 512KB 时自动改名为 `close-guard.log.old`（仅保留一份历史），避免长期使用无限增长
- `备份产物`：默认备份盘符不可用（如 `W:` 不存在）时会弹窗输入新地址（输入框 + 浏览 + 「保存默认」/「备份」按钮）；执行时 robocopy **隐藏后台运行**，文件明细实时显示在右侧日志区，并按内容自动探测 UTF-8/GBK 编码避免乱码
- `打包选中`：按勾选的服务自动匹配打包任务（`builds` 的 `key` 与服务 `key` 一致，或 `dir` 同目录）；隐藏后台执行，vite/npm 编译明细实时显示；打包成功且任务配置了 `deployTo` 时自动 robocopy 部署产物
- `查看日志`：标准输出与错误日志同时存在时，弹窗选择打开哪个（标准输出 / 错误日志 / 两个都打开）；只有一个时直接打开
- `清屏`（日志区右下角浮动按钮）：一键清空右侧日志，不影响进行中的备份/打包继续输出
- 启动后右侧日志区会先显示一次**端口检测结果**（空闲 / 占用中 PID），服务输出仍按启动模式写入 `logs/`
- `start-all.vbs` 直接以隐藏方式拉起 GUI，不依赖 `mshta`，不会闪现 cmd 窗口；如果 PowerShell 启动失败，VBS 会弹窗提示退出码

如需原来的控制台菜单（备用），手动执行：

```powershell
powershell.exe -NoProfile -ExecutionPolicy Bypass -File tool\dev-launcher\dev-manager.ps1
```

控制台菜单如下：

```
============================================================
  RskyCMS 开发管理器
  启动模式：hidden（菜单 L 切换，V 查看日志）
============================================================

  服务列表：
    [1] API              端口 8000  [空闲]  默认启动
    [2] element-plus后台  端口 5173  [空闲]  默认启动
    [3] vben-admin后台    端口 5666  [空闲]  手动启动
    [4] 前端             端口 5174  [空闲]  默认启动
    [5] 小程序H5         端口 5175  [空闲]  手动启动
------------------------------------------------------------
  A  按配置启动全部（默认启动=是）
  B  选择服务启动（可多选，如 1,3）
  C  停止服务（按服务编号）
  D  一键升级依赖（可多选 / A 全部）
  E  修改配置（端口 / 命令 / 默认启动 / 名称）
  F  查看配置文件路径
  G  备份/复制项目（源/目标路径可配置）
  H  打包构建（小程序H5 / Vben Admin 等，可多选）
  S  子站导航（浏览器打开各站点，可多选）
  L  切换启动窗口模式（后台/最小化/可见）
  V  查看服务日志（后台模式）
  R  恢复默认配置
  Q  退出（保留服务）
  X  退出并停止运行中的项目服务
  提示：菜单输入不区分大小写（如 A / a 等效）
============================================================
```

## 菜单功能说明

| 选项 | 功能 |
|------|------|
| **A** | 启动所有在配置里标记 `startDefault=true` 的服务（小程序H5 开发服务与 Vben Admin 新后台默认不随 A 启动，按 B 单独启动） |
| **B** | 输入编号（如 `1` 或 `1,3`）启动指定服务；支持空格/逗号分隔 |
| **C** | 输入编号，按端口停止对应服务（用于清理残留进程） |
| **D** | 输入编号或 `A`，在新窗口执行各服务的升级命令 |
| **E** | 修改配置：端口、启动命令、升级命令、默认启动、显示名称 |
| **F** | 显示配置文件绝对路径，可直接用记事本编辑 |
| **G** | 进入备份/复制子菜单，源目录、目标目录、排除项均可配置 |
| **H** | 进入打包构建子菜单，执行配置里的打包任务（新窗口运行，完成后暂停显示日志） |
| **S** | 子站导航：分组列出 `sites-config.json` 全部子站与运行状态，输入编号（可多选）或 `A` 全部打开浏览器 |
| **L** | 切换服务启动窗口模式：`hidden`（后台无窗口+日志，默认）/ `minimized`（最小化窗口）/ `visible`（原可见窗口）。只影响之后启动的服务 |
| **V** | 查看指定服务最近 80 行日志（对应 `logs/<服务key>.out.log` 与 `.err.log`） |
| **R** | 恢复出厂默认配置（会丢失自定义项） |
| **Q** | 退出但**保留服务**；输入 `q` / `O` / `0` 等效，菜单只显示 `Q`，避免与字母 O 混淆 |
| **X** | 退出并**停止运行中的项目服务**（按 `dev-config.json` 配置的服务端口判断并停止） |

菜单输入不区分大小写，例如 `A` / `a`、`Q` / `q` 等效。

### 点击窗口关闭按钮时（GUI 模式）

点 GUI 启动器窗口右上角 `X` 时，先检查配置中的服务端口：

- **没有任何项目服务运行**：不弹窗，直接关闭
- **至少有一个项目服务在运行**：弹出选择框

| 弹窗按钮 | 等价按钮 | 行为 |
|---------|---------|------|
| **停止服务并退出** | `退出并停服务(X)` | 退出启动器，并停止运行中的项目服务 |
| **仅退出 · 保留服务** | `退出(Q)` | 退出启动器，但保留正在运行的服务 |
| **取消** | 无 | 不关闭窗口，回到启动器继续操作 |

> 退出确认弹窗为暗色自定义弹窗（与主界面统一配色 + 圆角按钮），替代系统 MessageBox；`Esc` 关闭弹窗等同「取消」。

> GUI 的关闭走 WinForms `FormClosing`，可以真正取消关闭，弹窗停留多久都不会被系统自动收掉。按钮 `退出(Q)` 自带同样的询问逻辑：**没有任何服务运行时直接退出（不弹窗）**，有服务运行时弹同款三选一确认弹窗；键盘 `X` 则停止服务并直接退出（不弹窗）。

> 备用的控制台菜单无法取消 Windows 的控制台关闭事件：系统只给极短清理时间，超时仍会强制结束进程。因此要实现完整的“取消=不关闭”，请使用默认的 GUI 模式。

启动前会自动预检：运行环境（php / node / npm）、依赖目录（`vendor` / `node_modules`）、端口占用。存在阻断项时可选择是否继续；端口被占用的服务会跳过，避免访问到旧进程。

服务默认以 **`hidden` 后台模式**启动：不会弹出多个 cmd 窗口，输出分别写入 `tool/dev-launcher/logs/<服务key>.out.log` 和 `.err.log`，用菜单 `V` 查看，用菜单 `C` 按端口停止。

如果仍需要看得见的窗口，用菜单 `L` 切换为 `minimized`（窗口最小化到任务栏）或 `visible`（原来的独立可见窗口）。模式切换只影响**之后启动**的服务；已启动的服务需先按 `C` 停止再启动。

## 通用化：在其他项目中使用

管理器代码不再写死项目名/服务/子站，全部由项目档案 `project-config.json` 驱动。复用到另一个项目的步骤：

1. 把 `tool/dev-launcher/` 整个目录复制到目标项目（推荐放 `tool/dev-launcher/`，`projectRoot` 保持 `..\\..`；若直接放项目根，把 `projectRoot` 改成 `.`）。
2. 在目录里运行 `powershell -ExecutionPolicy Bypass -File dev-manager.ps1 -Init`：自动生成 `project-config.json` / `sites-config.json` / `usage.md` 模板（已存在的文件不会被覆盖），模板带一份可直接跑的示例。
3. 改 `project-config.json`：`projectName`（窗口标题）、`defaults.services`（要启动的服务）、`defaults.builds`（打包任务，可空）、`siteGroups`（子站分组）、`pathHeal`（需要自动补 PATH 的工具）。
4. 改 `sites-config.json`：要展示的子站（可留空，缺省按服务清单自动生成 `http://localhost:{port}` 入口）。
5. 双击 `dev-manager.exe` 即可；想换窗口图标/标题/版本号，可替换 `dev-manager.ico` 或改 `project-config.json` 的 `launcherVersion` 后运行 `build-exe.ps1`（无需传参，会自动读取项目档案）。
6. 把 `dev-config.json` 加进目标项目 `.gitignore`（个人本机配置不入库）。

`project-config.json` 字段：

| 字段 | 作用 |
| --- | --- |
| `projectName` | 项目名：窗口/弹窗/任务栏标题均显示「{projectName} 开发管理器」；缺省取项目根目录名 |
| `projectRoot` | 项目根相对本目录路径（如 `..\\..` 或 `.`）；缺省按目录名推断 |
| `icon` | 窗口/exe 图标（相对本目录），缺省 `dev-manager.ico` |
| `pathHeal` | 启动时自动补 PATH 的工具清单：`php` / `composer` / `node` / `npm` / `pnpm`；不配则不做全盘扫描（会拖慢启动） |
| `siteGroups` | 子站分组顺序与标题（`key` 供 sites-config.json 的 `group` 引用，未知分组归 `other`） |
| `usageDoc` | 使用说明 md 文档（相对本目录，缺省 `usage.md`；找不到时退回 `README.md`） |
| `launcherVersion` | 编译 `dev-manager.exe` 的默认版本号（`build-exe.ps1` 不带 `-Version` 时读取） |
| `configVersion` | 本机配置同步版本；提高后旧 `dev-config.json` 自动按项目档案刷新服务/打包任务的显示名与排序，同时保留个人改过的端口、启动命令和默认启动项 |
| `defaults.services` | 服务默认清单（字段同原 dev-config.json 的 services） |
| `defaults.builds` | 打包任务默认清单 |
| `defaults.backup` | 备份默认设置（`targetRoot` 等） |

> `dev-config.json` 缺失时由 `defaults` 自动生成；已有 `dev-config.json` 时以它为准（个人改过的端口/命令不会被覆盖），但服务与打包任务会按 `defaults` 的功能顺序排列，并自动补充新增项；当项目档案的 `configVersion` 高于本机配置时，还会自动同步最新的默认名称与排序（只需把新版本号写进 `project-config.json`，无需手动删除旧配置）。`defaults` 同时是菜单 `R`「恢复默认配置」恢复出的内容，调整服务/打包顺序或名称只需改 `project-config.json` 并提高 `configVersion`。
> 单实例锁按项目根目录区分：同一个项目只能开一个管理器窗口，不同项目可以同时各开一个。

## 配置说明（`dev-config.json`）

```json
{
  "version": 2,
  "launchMode": "hidden",
  "builds": [
    { "key": "admin", "name": "后台管理包", "dir": "admin", "cmd": "npm run build:prod", "output": "admin/dist" },
    { "key": "vben-admin", "name": "Vben Admin新后台包", "dir": "VbenAdmin", "cmd": "pnpm -F @vben/web-antd run build", "output": "VbenAdmin/apps/web-antd/dist", "deployTo": "backend/public/vben-admin" },
    { "key": "frontend", "name": "前台展示包", "dir": "frontend", "cmd": "npm run build:prod", "output": "frontend/dist" },
    {
      "key": "miniapp-h5",
      "name": "小程序H5包",
      "dir": "miniprogram",
      "cmd": "npm run build:h5",
      "output": "miniprogram/dist/build/h5",
      "deployTo": "backend/public/h5-mini"
    }
  ],
  "backup": {
    "sourceDir": "{projectRoot}",
    "targetRoot": "W:\\RskyCMS",
    "exclude": [".git", ".idea", "node_modules", ".cargo", ".backup", ".arts", ".codeartsdoer", ".screenshots", ".security", ".tool", ".trae", ".loomy-browser-downloads"],
    "useTimestamp": true
  },
  "services": [
    {
      "key": "backend",
      "name": "API",
      "dir": "backend",
      "port": 8000,
      "startCmd": "php think run -p {port}",
      "upgradeCmd": "composer update --no-interaction",
      "depsCheck": "vendor/autoload.php",
      "depsInstall": "composer install",
      "startDefault": true
    },
    {
      "key": "admin",
      "name": "element-plus后台",
      "dir": "admin",
      "port": 5173,
      "startCmd": "npm run dev -- --port {port}",
      "upgradeCmd": "npm update",
      "depsCheck": "node_modules",
      "depsInstall": "npm ci",
      "startDefault": true
    },
    {
      "key": "vben-admin",
      "name": "vben-admin后台",
      "dir": "VbenAdmin",
      "port": 5666,
      "startCmd": "pnpm -F @vben/web-antd run dev --port {port}",
      "upgradeCmd": "pnpm update",
      "depsCheck": "node_modules",
      "depsInstall": "pnpm install",
      "startDefault": false
    },
    {
      "key": "frontend",
      "name": "前端",
      "dir": "frontend",
      "port": 5174,
      "startCmd": "npm run dev -- --port {port}",
      "upgradeCmd": "npm update",
      "depsCheck": "node_modules",
      "depsInstall": "npm ci",
      "startDefault": true
    },
    {
      "key": "miniapp-h5-dev",
      "name": "小程序H5",
      "dir": "miniprogram",
      "port": 5175,
      "startCmd": "npm run dev:h5",
      "upgradeCmd": "npm update",
      "depsCheck": "node_modules",
      "depsInstall": "npm ci",
      "startDefault": false
    }
  ]
}
```

顶层字段：

| 字段 | 说明 |
|------|------|
| `launchMode` | 启动窗口模式：`hidden`（默认，后台无窗口 + 日志）、`minimized`（最小化窗口）、`visible`（原来的可见窗口）；也可用菜单 `L` 修改，仅对之后启动的服务生效 |

`services[]` 字段：

| 字段 | 说明 |
|------|------|
| `name` | 菜单中显示的名称 |
| `dir` | 相对项目根目录的服务目录 |
| `port` | 服务端口；启动命令中的 `{port}` 会自动替换为该值 |
| `startCmd` | 启动命令模板，`{port}` 为端口占位符 |
| `upgradeCmd` | 该服务「一键升级」时执行的命令 |
| `depsCheck` | 启动前检查的依赖路径（相对 `dir`） |
| `depsInstall` | 依赖缺失时提示用户执行的安装命令 |
| `startDefault` | 是否为「启动全部」(A) 的默认启动项 |

其中 `backup` 段用于「备份/复制项目」(菜单 G)：

| 字段 | 说明 |
|------|------|
| `sourceDir` | 源目录；`{projectRoot}` 代表项目根目录（自定位，不写死路径） |
| `targetRoot` | 目标根目录；不存在时自动创建；GUI 中盘符不可用（如 `W:` 不存在）时会弹窗让输入新地址，可「保存默认」写回配置或直接用新地址备份 |
| `exclude` | 要排除的文件夹名数组（默认 12 项：`.git`、`.idea`、`node_modules`、`.cargo`、`.backup`、`.arts`、`.codeartsdoer`、`.screenshots`、`.security`、`.tool`、`.trae`、`.loomy-browser-downloads`），用 robocopy 的 `/XD` 实现 |
| `useTimestamp` | 为 `true` 时在目标根目录下建 `yyyyMMdd_HHmmss` 时间戳子目录；`false` 则直接复制到目标根目录 |

**`builds` 段（打包构建任务）：**

| 字段 | 说明 |
|------|------|
| `key` | 任务标识；GUI「打包选中」按它与服务 `key` 精确匹配 |
| `name` | 按钮/菜单中显示的名称 |
| `dir` | 相对项目根目录的执行目录；GUI 匹配规则的兜底——与服务 `dir` 同目录即视为该服务的打包任务 |
| `cmd` | 打包命令（GUI 中隐藏后台执行、输出实时显示在右侧日志区；控制台菜单 H 仍在独立窗口执行） |
| `output` | 产物目录（相对项目根） |
| `deployTo` | 可选。打包成功后自动用 robocopy /MIR 同步到该目录（相对项目根），方便后端直接托管 |

> **GUI 打包匹配规则**：「打包选中」按勾选的服务逐个匹配——先 `key` 精确相等，其次 `dir` 同目录；未匹配的服务会在日志区列出当前可用任务名。默认配置含四个任务（小程序H5包 / 后台管理包 / 前台展示包 / Vben Admin新后台包）；后台与前台用 `build:prod` 生产构建，产物只打包不部署（未配 `deployTo`）；小程序H5包与 Vben Admin新后台包配了 `deployTo`，打包成功后自动同步到 `backend/public/h5-mini` 与 `backend/public/vben-admin`。Vben Admin 是 pnpm monorepo，打包/升级/依赖安装分别走 `pnpm -F @vben/web-antd run build` / `pnpm update` / `pnpm install`。

> **H5 部署注意**：`deployTo` 指向子目录（如 `backend/public/h5-mini`）时，必须把 `miniprogram/src/manifest.json` 的 `h5.router.base` 设为同名的 `/h5-mini/`，否则产物资源按根路径引用，部署后整页白屏。`backend/public/h5-mini` 属于构建产物，已在根 `.gitignore` 中忽略。
>
> 可按需追加任务，例如小程序微信包：`{ "key": "miniapp-mp", "name": "微信小程序包", "dir": "miniprogram", "cmd": "npm run build:mp-weixin", "output": "miniprogram/dist/build/mp-weixin" }`。

### 备份/复制子菜单（G）

在主菜单选 `G` 进入，可改上面四个字段或立即执行：

```
  --- 备份/复制项目 ---
    源目录    ：D:\gitee\rsky-cms
    目标根目录：W:\RskyCMS
    排除目录  ：.git, .idea, node_modules, .cargo, .backup, .arts, .codeartsdoer, .screenshots, .security, .tool, .trae, .loomy-browser-downloads
    时间戳子目录：True
    1) 修改源目录（留空=项目根目录）
    2) 修改目标根目录
    3) 修改排除目录（逗号分隔）
    4) 切换是否用时间戳子目录
    S) 立即执行备份/复制
    Q) 返回
```

执行时基于 `robocopy`（Windows 自带），退出码 < 8 视为成功。根目录的 `batch_copy.bat` 仍保留为独立入口，其默认路径同样是脚本所在目录。

### 常用自定义示例

- **改端口**：把 `admin.port` 从 `5173` 改为其他值即可，启动命令里的 `--port {port}` 会自动生效；Vben Admin 新后台同理（`5666` → 其他值，`--port {port}` 透传给 Vite）。
- **开启小程序**：在 `services` 数组追加一条，`dir` 设为 `miniprogram`，`startCmd` 用 `npm run dev:h5`（或 `dev:mp-weixin`），`depsCheck` 用 `node_modules`。菜单会自动出现该服务。
- **升级命令只装不升版本**：把 `upgradeCmd` 从 `npm update` 改成 `npm ci` / `composer install`，避免改动 lock 文件。

> 提示：配置由菜单 E 修改后会自动保存；也可直接用记事本编辑本文件（UTF-8 编码）。改坏了用菜单 R 恢复默认。

## 与 `tool/start-dev/` 的区别

| 对比 | `tool/start-dev/`（旧） | 本管理器（新） |
|------|------------------------|---------------|
| 启动方式 | 固定启动三服务 | 可选单项 / 多项 / 默认组合 |
| 端口 | 写死 8000/5173/5174 | 可自定义 |
| 停止服务 | 无 | 按端口停止 |
| 依赖升级 | 无 | 一键升级 |
| 预检 | 无 | 环境 / 依赖 / 端口预检 |

旧脚本保留未删，可继续用；推荐用本管理器。
