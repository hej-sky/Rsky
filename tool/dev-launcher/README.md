# RskyCMS 开发管理器

交互式开发管理器，用于按配置启动 / 停止 / 升级前后端服务。相比早期的 `tool/start-dev/`（固定启动三个服务、无交互），本管理器支持逐项选择、端口自定义和一键升级。

## 文件构成

| 文件 | 作用 |
|------|------|
| 项目根目录 `start-all.bat` | 双击入口，以 `-ExecutionPolicy Bypass` 调起核心脚本 |
| `dev-manager.ps1` | 核心逻辑（菜单 / 启动 / 停止 / 升级 / 配置），纯 PowerShell 5.1，无第三方依赖 |
| `dev-config.json` | 自定义配置：端口、启动命令、升级命令、默认启动项、显示名称 |
| `README.md` | 本文档 |

## 使用方法

双击项目根目录的 `start-all.bat`，出现交互式菜单：

```
============================================================
  RskyCMS 开发管理器  v2
============================================================

  服务列表：
    [1] 后端 API     端口 8000  [空闲]  默认启动
    [2] 后台管理     端口 5173  [空闲]  默认启动
    [3] 前台展示     端口 5174  [空闲]  默认启动
    [4] 小程序H5(开发) 端口 5175  [空闲]  手动启动
------------------------------------------------------------
  A  按配置启动全部（默认启动=是）
  B  选择服务启动（可多选，如 1,3）
  C  停止服务（按服务编号）
  D  一键升级依赖（可多选 / A 全部）
  E  修改配置（端口 / 命令 / 默认启动 / 名称）
  F  查看配置文件路径
  G  备份/复制项目（源/目标路径可配置）
  H  打包构建（小程序H5 等，可多选）
  R  恢复默认配置
  0  退出
============================================================
```

## 菜单功能说明

| 选项 | 功能 |
|------|------|
| **A** | 启动所有在配置里标记 `startDefault=true` 的服务（小程序H5 开发服务默认不随 A 启动，按 B 单独启动） |
| **B** | 输入编号（如 `1` 或 `1,3`）启动指定服务；支持空格/逗号分隔 |
| **C** | 输入编号，按端口停止对应服务（用于清理残留进程） |
| **D** | 输入编号或 `A`，在新窗口执行各服务的升级命令 |
| **E** | 修改配置：端口、启动命令、升级命令、默认启动、显示名称 |
| **F** | 显示配置文件绝对路径，可直接用记事本编辑 |
| **G** | 进入备份/复制子菜单，源目录、目标目录、排除项均可配置 |
| **H** | 进入打包构建子菜单，执行配置里的打包任务（新窗口运行，完成后暂停显示日志） |
| **R** | 恢复出厂默认配置（会丢失自定义项） |
| **0** | 退出 |

启动前会自动预检：运行环境（php / node / npm）、依赖目录（`vendor` / `node_modules`）、端口占用。存在阻断项时可选择是否继续；端口被占用的服务会跳过，避免访问到旧进程。

每个服务在**独立控制台窗口**运行，关闭窗口即停止该服务。

## 配置说明（`dev-config.json`）

```json
{
  "version": 2,
  "builds": [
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
      "name": "后端 API",
      "dir": "backend",
      "port": 8000,
      "startCmd": "php think run -p {port}",
      "upgradeCmd": "composer update --no-interaction",
      "depsCheck": "vendor/autoload.php",
      "depsInstall": "composer install",
      "startDefault": true
    },
    {
      "key": "miniapp-h5-dev",
      "name": "小程序H5(开发)",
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
| `targetRoot` | 目标根目录；不存在时会自动创建 |
| `exclude` | 要排除的文件夹名数组（默认 13 项：`.git`、`.idea`、`node_modules`、`.cargo`、`.backup`、`.arts`、`.codeartsdoer`、`.screenshots`、`.security`、`.tool`、`.trae`、`.loomy-browser-downloads`），用 robocopy 的 `/XD` 实现 |
| `useTimestamp` | 为 `true` 时在目标根目录下建 `yyyyMMdd_HHmmss` 时间戳子目录；`false` 则直接复制到目标根目录 |

**`builds` 段（打包构建任务，菜单 H）：**

| 字段 | 说明 |
|------|------|
| `key` | 任务标识 |
| `name` | 菜单中显示的名称 |
| `dir` | 相对项目根目录的执行目录 |
| `cmd` | 打包命令（在新窗口执行，结束后暂停以便查看日志） |
| `output` | 产物目录（相对项目根） |
| `deployTo` | 可选。打包成功后自动用 robocopy /MIR 同步到该目录（相对项目根），方便后端直接托管 |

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
    0) 返回
```

执行时基于 `robocopy`（Windows 自带），退出码 < 8 视为成功。根目录的 `batch_copy.bat` 仍保留为独立入口，其默认路径同样是脚本所在目录。

### 常用自定义示例

- **改端口**：把 `admin.port` 从 `5173` 改为其他值即可，启动命令里的 `--port {port}` 会自动生效。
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
