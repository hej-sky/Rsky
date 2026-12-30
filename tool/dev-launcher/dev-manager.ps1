#Requires -Version 5.1
<#
.SYNOPSIS
  通用开发管理器：按配置启动 / 停止 / 升级开发服务，配置化适配任意项目。
.DESCRIPTION
  纯 PowerShell 5.1 实现，无第三方依赖。
  -Gui 使用 WinForms 图形界面（关闭按钮可弹窗选择，推荐）；不带参数时为原控制台菜单。
  -Init 在当前目录生成通用化配置模板（project-config.json / sites-config.json）。
  项目档案 project-config.json：项目名 / 项目根 / 图标 / 站点分组 / 默认服务·打包·备份 / PATH 自愈清单 —— 换项目只改它。
  本机配置 dev-config.json（首次由项目档案自动生成，不入库）；子站清单 sites-config.json（弹窗/主页快速访问/控制台 S 菜单共用，改完重开弹窗即生效）。
  服务可按配置以后台无窗口 / 最小化窗口 / 可见窗口方式启动；后台模式写入 logs/ 日志。
#>
param([switch]$Gui, [switch]$NoHide, [switch]$Init)

# PS2EXE 编译产物（存在内置变量 $ScriptRoot）没有控制台：必须强制 GUI 模式，
# 否则控制台菜单的 Read-Host/Write-Host 会被 PS2EXE 转成消息框连环弹窗
if ($ScriptRoot) { $Gui = $true }

$script:GuiMode = [bool]$Gui
$script:UiOutput = $null
$script:PendingOutput = @()
$ErrorActionPreference = 'Stop'


# ---------- 通用自绘标题栏：统一所有弹窗标题栏（暗色底 + 文字左留白 + 关闭按钮 + 可拖动） ----------
# 系统标题栏由 Windows 绘制，背景染色不稳、文字贴边无法留白；自绘后样式完全可控。
function Set-CustomTitleBar($form, [string]$titleText) {
    Add-Type -AssemblyName System.Windows.Forms
    Add-Type -AssemblyName System.Drawing
    if (-not ('RskyCMS.TitleBarDrag' -as [type])) {
        Add-Type -MemberDefinition @'
[DllImport("user32.dll")] public static extern bool ReleaseCapture();
[DllImport("user32.dll")] public static extern IntPtr SendMessage(IntPtr hWnd, uint Msg, IntPtr wParam, IntPtr lParam);
'@ -Name TitleBarDrag -Namespace RskyCMS
    }
    $dpiG = [System.Drawing.Graphics]::FromHwnd([IntPtr]::Zero)
    $sc = [Math]::Max(1.0, $dpiG.DpiX / 96.0)
    $dpiG.Dispose()
    function PX([double]$v) { [int][Math]::Round($v * $sc) }

    $barH  = PX 40
    $bgBar = [System.Drawing.Color]::FromArgb(24, 24, 39)
    $line  = [System.Drawing.Color]::FromArgb(60, 60, 92)
    $fg    = [System.Drawing.Color]::FromArgb(226, 226, 240)

    # 去掉系统标题栏：加高客户区，并用 Dock=Top 的 spacer 把原有 Dock 控件整体下移腾出标题栏位置
    # （绝对定位控件上面已逐个下移；Dock 控件靠 spacer 自动下移，两种布局都能正确让位）
    $oldH = $form.ClientSize.Height
    $form.FormBorderStyle = 'None'
    $form.ClientSize = New-Object System.Drawing.Size($form.ClientSize.Width, ($oldH + $barH))
    $spacer = New-Object System.Windows.Forms.Panel
    $spacer.Dock = 'Top'
    $spacer.Height = $barH
    $spacer.BackColor = [System.Drawing.Color]::FromArgb(30, 30, 48)
    $form.Controls.Add($spacer)
    $form.Controls.SetChildIndex($spacer, 0)
    foreach ($c in @($form.Controls)) {
        if ($c -ne $spacer -and $c.Dock -eq [System.Windows.Forms.DockStyle]::None) { $c.Top = $c.Top + $barH }
    }

    $bar = New-Object System.Windows.Forms.Panel
    # 绝对定位钉在左上角，宽度随窗体拉伸（Anchor 左右上），避免被 Dock 布局重排
    $bar.Location = New-Object System.Drawing.Point(0, 0)
    $bar.Size = New-Object System.Drawing.Size(($form.ClientSize.Width - (PX 2)), $barH)
    $bar.Anchor = ([System.Windows.Forms.AnchorStyles]::Top -bor [System.Windows.Forms.AnchorStyles]::Left -bor [System.Windows.Forms.AnchorStyles]::Right)
    $bar.BackColor = $bgBar
    $bar.Padding = New-Object System.Windows.Forms.Padding((PX 18), 0, (PX 12), 0)

    $lbl = New-Object System.Windows.Forms.Label
    $lbl.Text = $titleText
    $lbl.Dock = 'Left'
    $lbl.Width = PX 420
    $lbl.TextAlign = 'MiddleLeft'
    $lbl.ForeColor = $fg
    $lbl.BackColor = $bgBar
    $lbl.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5, [System.Drawing.FontStyle]::Bold)
    $bar.Controls.Add($lbl)

    $close = New-Object System.Windows.Forms.Label
    $close.Text = [char]0x2715
    $close.Dock = 'Right'
    $close.Width = PX 30
    $close.TextAlign = 'MiddleCenter'
    $close.ForeColor = [System.Drawing.Color]::FromArgb(160, 160, 185)
    $close.BackColor = $bgBar
    $close.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 11)
    $close.Cursor = 'Hand'
    $close.Add_Click({ param($sd, $ev) $sd.FindForm().Close() })
    $close.Add_MouseEnter({ param($sd, $ev) $sd.ForeColor = [System.Drawing.Color]::FromArgb(243, 139, 168) })
    $close.Add_MouseLeave({ param($sd, $ev) $sd.ForeColor = [System.Drawing.Color]::FromArgb(160, 160, 185) })
    $bar.Controls.Add($close)

    # 标题栏按住可拖动窗体
    $drag = {
        param($sd, $ev)
        [void][RskyCMS.TitleBarDrag]::ReleaseCapture()
        [void][RskyCMS.TitleBarDrag]::SendMessage($sd.FindForm().Handle, 0x00A1, [IntPtr]2, [IntPtr]::Zero)
    }
    $bar.Add_MouseDown($drag)
    $lbl.Add_MouseDown($drag)

    # 标题栏底部分隔线
    $bar.Add_Paint({
        param($sd, $ev)
        $pen = New-Object System.Drawing.Pen([System.Drawing.Color]::FromArgb(60, 60, 92), 1)
        $ev.Graphics.DrawLine($pen, 0, ($sd.Height - 1), $sd.Width, ($sd.Height - 1))
        $pen.Dispose()
    })

    # 最后加入并置顶：标题栏绘制在所有控件之上，盖住 spacer
    $form.Controls.Add($bar)
    $bar.BringToFront()
}

# ---------- 路径 + 项目档案（project-config.json，通用化核心） ----------
# 目录定位：PS2EXE 编译后 $MyInvocation 失效，编译环境使用其内置的 $ScriptRoot 变量。
# exe/脚本可放在 dev-launcher 目录或项目根目录：按所在目录能否找到标志文件自动定位。
# 修复(2026-12-18)：dev-config.json 是运行时生成的个人配置，历史版本可能散落在项目根目录，
#   若把它当定位标志，根目录 exe 会被误判为 launcher 目录，读不到 tool/dev-launcher/project-config.json，
#   导致 pathHeal 为空、跳过 PATH 自愈，预检误报「未找到 php」。故定位标志只认 launcher 自带的项目档案文件。
$launcherMarkers = @('project-config.json', 'sites-config.json', 'dev-manager.ps1')
$scriptDirCandidate = if ($ScriptRoot) { $ScriptRoot } else { Split-Path -Parent $MyInvocation.MyCommand.Path }
$ScriptDir = $scriptDirCandidate
if (@($launcherMarkers | Where-Object { Test-Path (Join-Path $scriptDirCandidate $_) }).Count -eq 0) {
    $subDir = Join-Path $scriptDirCandidate 'tool\dev-launcher'
    if (@($launcherMarkers | Where-Object { Test-Path (Join-Path $subDir $_) }).Count -gt 0) { $ScriptDir = $subDir }
}
$ProjectConfigPath = Join-Path $ScriptDir 'project-config.json'
$ConfigPath = Join-Path $ScriptDir 'dev-config.json'
# 向后兼容：旧版 exe 在项目根目录运行会把个人配置生成在根目录；修复后 ScriptDir 指向 tool/dev-launcher，
#   若新位置没有个人配置而根目录有，则沿用根目录那份，避免用户既有设置（默认启动项等）丢失。
if (-not (Test-Path $ConfigPath) -and $ScriptDir -ne $scriptDirCandidate -and (Test-Path (Join-Path $scriptDirCandidate 'dev-config.json'))) {
    $ConfigPath = Join-Path $scriptDirCandidate 'dev-config.json'
}
$SitesConfigPath = Join-Path $ScriptDir 'sites-config.json'
$LogDir = Join-Path $ScriptDir 'logs'

# 项目档案读取：换项目只需改 project-config.json（或 dev-manager.ps1 -Init 生成模板）。
# 解析失败 / 缺文件时不阻断：按通用默认运行（项目名取项目根目录名）。
$script:ProjectInfo = $null
if (Test-Path $ProjectConfigPath) {
    try { $script:ProjectInfo = Get-Content -Path $ProjectConfigPath -Raw -Encoding UTF8 | ConvertFrom-Json }
    catch { Write-Host "  [!] project-config.json 解析失败，已按通用默认运行：$($_.Exception.Message)" -ForegroundColor Yellow }
}
if (-not $script:ProjectInfo) { $script:ProjectInfo = [pscustomobject]@{} }
# 本机配置同步版本：项目档案提高 configVersion 后，自动刷新旧 dev-config.json 的默认名称与排序
$script:ArchiveConfigVersion = 0
if ($script:ProjectInfo.PSObject.Properties['configVersion']) {
    try { $script:ArchiveConfigVersion = [int]$script:ProjectInfo.configVersion } catch { }
}

# ProjectRoot 定位：优先 project-config.json 的 projectRoot（相对本目录）；未配置时按目录名推断
$resolvedRoot = $null
if ($script:ProjectInfo.PSObject.Properties['projectRoot'] -and $script:ProjectInfo.projectRoot) {
    $cand = Join-Path $ScriptDir ([string]$script:ProjectInfo.projectRoot)
    if (Test-Path -LiteralPath $cand) { $resolvedRoot = (Resolve-Path -LiteralPath $cand).Path }
}
if (-not $resolvedRoot) {
    if ((Split-Path -Leaf $ScriptDir) -eq 'dev-launcher') {
        $cand = Join-Path $ScriptDir '..\..'
        if (Test-Path -LiteralPath $cand) { $resolvedRoot = (Resolve-Path -LiteralPath $cand).Path }
    }
}
if (-not $resolvedRoot) { $resolvedRoot = (Resolve-Path -LiteralPath $ScriptDir).Path }
$ProjectRoot = $resolvedRoot

# 项目名/窗口标题：projectName 缺省用项目根目录名；全脚本不再写死项目品牌
$script:ProjectName = ''
if ($script:ProjectInfo.PSObject.Properties['projectName'] -and $script:ProjectInfo.projectName) { $script:ProjectName = [string]$script:ProjectInfo.projectName }
if (-not $script:ProjectName) { $script:ProjectName = Split-Path -Leaf $ProjectRoot }
$script:AppTitle = "$($script:ProjectName) 开发管理器"

# 使用说明文档：project-config.json 的 usageDoc（相对本目录）→ 同目录 usage.md → README.md 依次查找
$script:UsageDocPath = $null
$usageCandidates = @()
if ($script:ProjectInfo.PSObject.Properties['usageDoc'] -and $script:ProjectInfo.usageDoc) {
    $usageCandidates += (Join-Path $ScriptDir ([string]$script:ProjectInfo.usageDoc))
}
$usageCandidates += (Join-Path $ScriptDir 'usage.md')
$usageCandidates += (Join-Path $ScriptDir 'README.md')
foreach ($uc in $usageCandidates) {
    if ($uc -and (Test-Path -LiteralPath $uc)) { $script:UsageDocPath = (Resolve-Path -LiteralPath $uc).Path; break }
}

# ---------- -Init：为当前目录生成通用化配置模板（项目档案 + 子站清单；已存在的文件不覆盖） ----------
if ($Init) {
    $projRelJson = '.'
    if ((Split-Path -Leaf $ScriptDir) -eq 'dev-launcher') { $projRelJson = '..\\..' }
    $enc = New-Object System.Text.UTF8Encoding($false)
    $wrote = @()
    if (-not (Test-Path $ProjectConfigPath)) {
        $tpl = @"
{
  "_说明": "项目档案（dev-manager 通用化配置）：换项目只改本文件。projectName 窗口/提示中显示的项目名；projectRoot 相对本目录的项目根路径；icon 窗口/任务栏图标（可留 dev-manager.ico）；launcherVersion exe 默认版本号（build-exe.ps1 读取）；configVersion 本机配置同步版本（提高后自动刷新旧 dev-config.json 的默认名称与排序）；pathHeal 启动时自动补 PATH 的工具清单（php/composer/node/npm，不需要就 []，配了才会全盘扫描）；siteGroups 子站弹窗分组顺序与标题；defaults 首次生成 dev-config.json（个人本机配置，不入库）时用的默认服务 / 打包任务 / 备份设置。",
  "projectName": "$($script:ProjectName)",
  "projectRoot": "$projRelJson",
  "icon": "dev-manager.ico",
  "launcherVersion": "1.0.0",
  "configVersion": 1,
  "usageDoc": "usage.md",
  "pathHeal": [],
  "siteGroups": [
    { "key": "local", "label": "本地服务" },
    { "key": "other", "label": "其他" }
  ],
  "defaults": {
    "services": [
      { "key": "web", "name": "前端开发", "dir": ".", "port": 3000, "startCmd": "npm run dev -- --port {port}", "upgradeCmd": "npm update", "depsCheck": "node_modules", "depsInstall": "npm ci", "startDefault": true }
    ],
    "builds": [],
    "backup": { "sourceDir": "{projectRoot}", "targetRoot": "", "exclude": [".git", "node_modules"], "useTimestamp": true }
  }
}
"@
        [System.IO.File]::WriteAllText($ProjectConfigPath, $tpl, $enc)
        $wrote += $ProjectConfigPath
    }
    if (-not (Test-Path $SitesConfigPath)) {
        $tpl2 = @"
{
  "_说明": "子站导航清单（dev-manager 弹窗 / 主页快速访问 / 控制台 S 菜单共用；改完保存重开弹窗即生效）。key 必填唯一；name/url 必填（url 需 http(s):// 开头）；group 对应 project-config.json 的 siteGroups（未知分组归 other）；port 填了才显示运行状态点；favorite=true 进主页快速访问（最多前 4 条）；enabled=false 临时隐藏。",
  "sites": [
    { "key": "web", "name": "前端开发", "url": "http://localhost:3000", "group": "local", "port": 3000, "favorite": true, "enabled": true }
  ]
}
"@
        [System.IO.File]::WriteAllText($SitesConfigPath, $tpl2, $enc)
        $wrote += $SitesConfigPath
    }
    $usagePath = Join-Path $ScriptDir 'usage.md'
    if (-not (Test-Path $usagePath)) {
        $tpl3 = @"
# $($script:ProjectName) 开发管理器 · 使用说明

（示例模板：请改成你项目的实际使用说明，管理器「使用说明」弹窗会读取本文件）

- 启动：双击 dev-manager.exe（或 start-all.vbs）
- 左侧服务列表：单击勾选，顶部按钮启动 / 停止 / 升级 / 打包
- 子站导航：顶部按钮或按 S，数据来自 sites-config.json
- 快捷键：Q 退出 · X 停服务退出 · S 子站导航
"@
        [System.IO.File]::WriteAllText($usagePath, $tpl3, $enc)
        $wrote += $usagePath
    }
    Write-Host ''
    Write-Host "  [$($script:ProjectName)] 通用化配置初始化完成" -ForegroundColor Cyan
    if ($wrote.Count -gt 0) { Write-Host ("  已生成模板：{0}" -f ($wrote -join '、')) -ForegroundColor Green }
    else { Write-Host '  配置文件已存在，未覆盖' -ForegroundColor DarkGray }
    Write-Host '  后续：改 project-config.json 的 defaults.services / siteGroups 为实际项目配置，再改 sites-config.json 的站点清单' -ForegroundColor DarkGray
    Write-Host '  然后双击 dev-manager.exe（或运行 dev-manager.ps1 -Gui）即可使用；dev-config.json 首次会自动生成' -ForegroundColor DarkGray
    exit 0
}

# ---------- 环境变量去重：存在大小写不同的重复项（如 HTTPS_PROXY 与 https_proxy 并存）时，
# Start-Process 构建子进程环境字典会抛"已添加项"异常导致服务无法启动。静默去重（保留每组首项）----------
try {
    $rawEnvLines = & cmd.exe /d /c set 2>$null
    $envGroups = @{}
    foreach ($line in $rawEnvLines) {
        $eq = $line.IndexOf('=')
        if ($eq -lt 1) { continue }
        $n = $line.Substring(0, $eq)
        $key = $n.ToUpperInvariant()
        if (-not $envGroups.ContainsKey($key)) { $envGroups[$key] = New-Object System.Collections.ArrayList }
        [void]$envGroups[$key].Add(@{ name = $n; value = $line.Substring($eq + 1) })
    }
    foreach ($g in $envGroups.Values) {
        if ($g.Count -gt 1) {
            foreach ($item in $g) { [Environment]::SetEnvironmentVariable($item.name, $null, 'Process') }
            [Environment]::SetEnvironmentVariable($g[0].name, $g[0].value, 'Process')
        }
    }
} catch { }

# 单实例提示弹窗：出现时机在 GUI 函数定义之前，故这里独立实现（深色底 + 单按钮）
function Show-InstanceNoticeDialog([string]$message) {
    $dpiG = [System.Drawing.Graphics]::FromHwnd([IntPtr]::Zero)
    $scale = [Math]::Max(1.0, $dpiG.DpiX / 96.0)
    $dpiG.Dispose()
    $dlg = New-Object System.Windows.Forms.Form
    $dlg.Text = $script:AppTitle
    $dlg.FormBorderStyle = 'FixedDialog'
    $dlg.MaximizeBox = $false
    $dlg.MinimizeBox = $false
    $dlg.ShowInTaskbar = $false
    $dlg.StartPosition = 'CenterScreen'
    $dlg.BackColor = [System.Drawing.Color]::FromArgb(30, 30, 48)
    $dlg.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5)
    $dlg.ClientSize = New-Object System.Drawing.Size([int](480 * $scale), [int](200 * $scale))

    $head = New-Object System.Windows.Forms.Label
    $head.Location = New-Object System.Drawing.Point([int](18 * $scale), [int](14 * $scale))
    $head.Size = New-Object System.Drawing.Size([int](444 * $scale), [int](24 * $scale))
    $head.Text = '提示'
    $head.ForeColor = [System.Drawing.Color]::FromArgb(137, 110, 255)
    $head.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 10.5, [System.Drawing.FontStyle]::Bold)
    $head.TextAlign = 'MiddleLeft'
    $dlg.Controls.Add($head)

    $lbl = New-Object System.Windows.Forms.Label
    $lbl.Location = New-Object System.Drawing.Point([int](18 * $scale), [int](48 * $scale))
    $lbl.Size = New-Object System.Drawing.Size([int](444 * $scale), [int](84 * $scale))
    $lbl.Text = $message
    $lbl.ForeColor = [System.Drawing.Color]::FromArgb(220, 220, 235)
    $lbl.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 10)
    $dlg.Controls.Add($lbl)

    $btn = New-Object System.Windows.Forms.Button
    $btn.Text = '知道了'
    $btn.Size = New-Object System.Drawing.Size([int](110 * $scale), [int](36 * $scale))
    $btn.Location = New-Object System.Drawing.Point([int]((480 - 18 - 110) * $scale), [int]((200 - 16 - 36) * $scale))
    $btn.FlatStyle = 'Flat'
    $btn.UseVisualStyleBackColor = $false
    $btn.BackColor = [System.Drawing.Color]::FromArgb(137, 110, 255)
    $btn.ForeColor = [System.Drawing.Color]::White
    $btn.Cursor = 'Hand'
    $btn.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5, [System.Drawing.FontStyle]::Bold)
    $btn.Add_Click({ $dlg.Close() })
    $dlg.Controls.Add($btn)
    $dlg.AcceptButton = $btn

    Set-CustomTitleBar $dlg $script:AppTitle
    [void]$dlg.ShowDialog()
}

# ---------- 单实例检测：检测到已运行则提示后退出 ----------
# 互斥锁按项目根路径区分：同一项目只能开一个窗口；不同项目（不同目录）可同时运行
$script:SingleInstanceMutex = $null
$mutexCreatedNew = $false
try {
    $mutexSuffix = $ProjectRoot.ToLowerInvariant() -replace '[^a-z0-9]', '_'
    if ($mutexSuffix.Length -gt 180) { $mutexSuffix = $mutexSuffix.Substring(0, 180) }
    $script:SingleInstanceMutex = New-Object System.Threading.Mutex($true, ("Local\DevManager_" + $mutexSuffix), [ref]$mutexCreatedNew)
} catch {
    # Mutex 创建失败（权限受限等）不阻断启动
    $mutexCreatedNew = $true
}
if (-not $mutexCreatedNew) {
    if ($script:GuiMode) {
        Add-Type -AssemblyName System.Windows.Forms
        Add-Type -AssemblyName System.Drawing
        Show-InstanceNoticeDialog "$($script:AppTitle)已在运行，请先关闭已有窗口后再执行。"
    } else {
        Write-Host '  检测到开发管理器已在运行，请先关闭后再执行。' -ForegroundColor Yellow
    }
    exit 1
}

if ($Gui) {
    Add-Type -AssemblyName System.Windows.Forms
    Add-Type -AssemblyName System.Drawing
    if (-not ('RskyCMS.ConsoleHider' -as [type])) {
        Add-Type -TypeDefinition @'
using System;
using System.Runtime.InteropServices;
namespace RskyCMS
{
    public static class ConsoleHider
    {
        [DllImport("kernel32.dll")]
        public static extern IntPtr GetConsoleWindow();
        [DllImport("user32.dll")]
        public static extern bool ShowWindow(IntPtr hWnd, int nCmdShow);
        [DllImport("user32.dll")]
        public static extern bool SetProcessDPIAware();
    }
}
'@
    }
    if (-not ('RskyCMS.UiButton' -as [type])) {
        Add-Type -ReferencedAssemblies System.Drawing,System.Windows.Forms -TypeDefinition @'
using System;
using System.Drawing;
using System.Drawing.Drawing2D;
using System.Windows.Forms;

namespace RskyCMS
{
    // 自绘按钮：圆角填充 + 抗锯齿描边 + 双行文字（主行大、副行小而灰），解决原生按钮直角描边与圆角裁剪叠加的毛边
    public class UiButton : Control
    {
        string _subText = "";
        public string SubText { get { return _subText; } set { _subText = value; Invalidate(); } }
        public Color BorderColor { get; set; }
        public int BorderWidth { get; set; }
        public int CornerRadius { get; set; }
        public Color MainTextColor { get; set; }
        public Color SubTextColor { get; set; }
        public Color HoverColor { get; set; }
        public Color PressColor { get; set; }
        bool _hover, _down;

        public UiButton()
        {
            SetStyle(ControlStyles.AllPaintingInWmPaint | ControlStyles.OptimizedDoubleBuffer |
                     ControlStyles.UserPaint | ControlStyles.ResizeRedraw | ControlStyles.SupportsTransparentBackColor, true);
            Cursor = Cursors.Hand;
            TabStop = false;
            BorderWidth = 0;
            CornerRadius = 8;
        }

        GraphicsPath RoundPath(Rectangle r, int radius)
        {
            GraphicsPath p = new GraphicsPath();
            int d = radius * 2;
            if (d <= 0 || d > r.Width || d > r.Height) { p.AddRectangle(r); return p; }
            p.AddArc(r.X, r.Y, d, d, 180, 90);
            p.AddArc(r.Right - d, r.Y, d, d, 270, 90);
            p.AddArc(r.Right - d, r.Bottom - d, d, d, 0, 90);
            p.AddArc(r.X, r.Bottom - d, d, d, 90, 90);
            p.CloseFigure();
            return p;
        }

        protected override void OnPaintBackground(PaintEventArgs e)
        {
            // 用父容器底色填充四角，保证圆角外区域与面板无缝
            Color bg = (Parent != null) ? Parent.BackColor : BackColor;
            using (SolidBrush b = new SolidBrush(bg)) e.Graphics.FillRectangle(b, ClientRectangle);
        }

        protected override void OnPaint(PaintEventArgs e)
        {
            Graphics g = e.Graphics;
            g.SmoothingMode = SmoothingMode.AntiAlias;
            Color fill = BackColor;
            if (!Enabled) fill = Color.FromArgb(30, 30, 46);
            else if (_down && PressColor.A != 0) fill = PressColor;
            else if (_hover && HoverColor.A != 0) fill = HoverColor;
            Rectangle rect = new Rectangle(0, 0, Width - 1, Height - 1);
            using (GraphicsPath p = RoundPath(rect, CornerRadius))
            {
                using (SolidBrush b = new SolidBrush(fill)) g.FillPath(b, p);
                if (BorderWidth > 0 && BorderColor.A != 0)
                {
                    using (Pen pen = new Pen(BorderColor, BorderWidth)) g.DrawPath(pen, p);
                }
            }
            Color mainCol = Enabled ? MainTextColor : Color.FromArgb(105, 105, 130);
            Color subCol = Enabled ? SubTextColor : Color.FromArgb(85, 85, 108);
            Font subFont = new Font(Font.FontFamily, Font.Size * 0.78f, FontStyle.Regular, GraphicsUnit.Point);
            TextFormatFlags nf = TextFormatFlags.NoPadding | TextFormatFlags.HorizontalCenter;
            Size mainSize = TextRenderer.MeasureText(Text, Font, Size.Empty, TextFormatFlags.NoPadding);
            bool hasSub = !string.IsNullOrEmpty(SubText);
            Size subSize = hasSub ? TextRenderer.MeasureText(SubText, subFont, Size.Empty, TextFormatFlags.NoPadding) : Size.Empty;
            int gap = 2;
            int totalH = mainSize.Height + (hasSub ? subSize.Height + gap : 0);
            int y = Math.Max(0, (Height - totalH) / 2);
            TextRenderer.DrawText(g, Text, Font, new Rectangle(0, y, Width, mainSize.Height), mainCol, nf);
            if (hasSub)
                TextRenderer.DrawText(g, SubText, subFont, new Rectangle(0, y + mainSize.Height + gap, Width, subSize.Height), subCol, nf);
            subFont.Dispose();
        }

        protected override void OnMouseEnter(EventArgs e) { _hover = true; Invalidate(); base.OnMouseEnter(e); }
        protected override void OnMouseLeave(EventArgs e) { _hover = false; _down = false; Invalidate(); base.OnMouseLeave(e); }
        protected override void OnMouseDown(MouseEventArgs e) { if (e.Button == MouseButtons.Left) { _down = true; Invalidate(); } base.OnMouseDown(e); }
        protected override void OnMouseUp(MouseEventArgs e) { _down = false; Invalidate(); base.OnMouseUp(e); }
        protected override void OnEnabledChanged(EventArgs e) { Invalidate(); base.OnEnabledChanged(e); }
    }
}
'@
    }
    if (-not ('RskyCMS.LogScroller' -as [type])) {
        Add-Type -ReferencedAssemblies System.Windows.Forms -TypeDefinition @'
using System;
using System.Runtime.InteropServices;
namespace RskyCMS
{
    public static class LogScroller
    {
        [DllImport("user32.dll")] public static extern IntPtr SendMessage(IntPtr hWnd, uint msg, IntPtr wParam, IntPtr lParam);
        // EM_LINESCROLL：相对滚动 N 行，无需控件焦点（ScrollToCaret 在焦点不在日志框时是无效调用，
        // 这正是“按钮日志看不到”的根因——焦点一直在被点击的按钮上）
        public const uint EM_LINESCROLL = 0x00B6;
        public static void ScrollLines(IntPtr hWnd, int lines) { SendMessage(hWnd, EM_LINESCROLL, IntPtr.Zero, (IntPtr)lines); }
    }
}
'@
    }
    [void][RskyCMS.ConsoleHider]::SetProcessDPIAware()
    [System.Windows.Forms.Application]::SetCompatibleTextRenderingDefault($false)
    $script:ConsoleHwnd = [RskyCMS.ConsoleHider]::GetConsoleWindow()
    if (-not $NoHide -and $script:ConsoleHwnd -ne [IntPtr]::Zero) {
        [void][RskyCMS.ConsoleHider]::ShowWindow($script:ConsoleHwnd, 0) # SW_HIDE
    }
    # GUI 模式始终定义 UI 日志函数：-NoHide（保留控制台调试）下事件回调同样会调用它们
    if ($Gui) {
        # 统一日志追加：颜色作用于插入点；滚动用 EM_LINESCROLL（ScrollToCaret 需要焦点，
        # 按钮点击后焦点在按钮上，日志框永远滚不动 → 新日志看不到）
        function Add-UiText([string]$text, [string]$colorName) {
            if (-not ($script:UiOutput -and -not $script:UiOutput.IsDisposed)) { return $false }
            $out = $script:UiOutput
            if ($out.TextLength -gt 260000) {
                # 日志超长时裁掉最前面 300 行，防止长期运行内存/渲染变慢
                $cut = $out.GetFirstCharIndexFromLine(300)
                if ($cut -gt 0) { $out.Select(0, $cut); $out.SelectedText = '' }
            }
            $out.SelectionStart = $out.TextLength
            $out.SelectionLength = 0
            $out.SelectionColor = Get-UiConsoleColor $colorName
            $out.AppendText($text)
            $newLines = [regex]::Matches($text, "\r?\n").Count
            if ($newLines -gt 0) { [void][RskyCMS.LogScroller]::ScrollLines($out.Handle, $newLines) }
            return $true
        }
        function Write-Host {
            [CmdletBinding()]
            param(
                # 注意：这里不能用 ValueFromRemainingArguments——exe(GUI 宿主)中事件处理器调用本函数时
                # 位置参数会静默丢失（$Object 变 null），按钮日志全部消失；Position=0 绑定正常
                [Parameter(Position = 0)] [object[]] $Object,
                [string] $ForegroundColor,
                [switch] $NoNewline,
                [string] $Separator = ' '
            )
            $text = if ($Object -and $Object.Count -gt 0) { ($Object | ForEach-Object { [string]$_ }) -join $Separator } else { '' }
            $line = $text + $(if ($NoNewline) { '' } else { "`r`n" })
            if (-not (Add-UiText $line $ForegroundColor)) {
                $script:PendingOutput += @{ Text = $line; Color = $ForegroundColor }
            }
        }

        # 子进程日志流式读取：npm/vite 输出 UTF-8，robocopy/cmd 输出 GBK（ANSI）。
        # 首次读到内容时用严格 UTF-8 校验探测编码（GBK 中文几乎必然不是合法 UTF-8），
        # 之后 StreamReader 跨轮询保持打开（按字节偏移重开会切断多字节字符导致乱码）
        function Read-GuiProcLogLines($st) {
            if (-not $st.Reader) {
                try { $bytes = [System.IO.File]::ReadAllBytes($st.Log) } catch { return @() }
                if (-not $bytes -or $bytes.Length -eq 0) { return @() }
                $enc = [System.Text.Encoding]::Default
                try {
                    $strict = New-Object System.Text.UTF8Encoding($false, $true)
                    [void]$strict.GetString($bytes)
                    $enc = New-Object System.Text.UTF8Encoding($false)
                } catch { }
                $fs = [System.IO.File]::Open($st.Log, 'Open', 'Read', 'ReadWrite')
                $st.Reader = New-Object System.IO.StreamReader($fs, $enc)
            }
            $lines = @()
            while (-not $st.Reader.EndOfStream) { $lines += $st.Reader.ReadLine() }
            return $lines
        }

        # 去掉终端颜色转义序列（[32m…[39m），保留纯文本
        function Remove-AnsiEscapes([string]$s) {
            $s = $s -replace "\x1B\[[0-9;]*[A-Za-z]", ''
            $s = $s -replace "\[[0-9;]+m", ''
            return $s
        }
    }
}

# ---------- GUI 像素尺寸 DPI 缩放 ----------
# 固定像素尺寸必须随系统 DPI 缩放，否则高缩放率下字体（磅值自动放大）会溢出容器被裁切
$script:GuiScale = 1.0
function Get-GuiPx([double]$v) { [int][Math]::Round($v * $script:GuiScale) }

# ---------- PATH 自愈：FlyEnv 等集成环境装的 PHP/Node/Composer 常不在系统 PATH，双击 exe 时找不到。
# 遍历所有固定盘符查找（不假设 FlyEnv 在 C 盘），只补当前进程 PATH，不改系统环境变量。----------
function Add-ToolToPath {
    param([string]$ExeName, [string[]]$SubDirs, [scriptblock]$Rank)
    if (Get-Command $ExeName -ErrorAction SilentlyContinue) { return }
    $drives = @(Get-PSDrive -PSProvider FileSystem -ErrorAction SilentlyContinue | Where-Object { $_.Root -match '^[A-Z]:\\$' } | ForEach-Object { $_.Root })
    $candidates = @()
    foreach ($d in $drives) {
        foreach ($sub in $SubDirs) {
            $root = Join-Path $d $sub
            try {
                if (Test-Path $root -PathType Container -ErrorAction Stop) {
                    $candidates += @(Get-ChildItem -Path $root -Filter $ExeName -File -Recurse -ErrorAction SilentlyContinue)
                }
            } catch {
                # 部分映射盘/无权限目录不可访问，忽略继续扫描
            }
        }
    }
    if ($candidates.Count -eq 0) { return }
    if ($Rank) { $best = $candidates | Sort-Object $Rank -Descending | Select-Object -First 1 }
    else { $best = $candidates | Sort-Object { $_.FullName.Length } | Select-Object -First 1 }
    $env:Path = (Split-Path -Parent $best.FullName) + ';' + $env:Path
}
# 哪些工具需要 PATH 自愈由 project-config.json 的 pathHeal 决定（未配置则一个都不扫，避免全盘搜索拖慢启动）
$script:PathHeal = @()
if ($script:ProjectInfo.PSObject.Properties['pathHeal'] -and $script:ProjectInfo.pathHeal) {
    $script:PathHeal = @($script:ProjectInfo.pathHeal | ForEach-Object { ([string]$_).ToLowerInvariant() })
}
if ($script:PathHeal -contains 'php') {
    # PHP：优先 8.x 高版本（ThinkPHP/composer 要求 8.0+），php 需在 PATH 供 composer.bat 内部调用
    $phpRank = {
        param($p)
        $m = [regex]::Match($p.FullName, 'php-?(\d+)\.(\d+)')
        if ($m.Success) { [int]$m.Groups[1].Value * 100 + [int]$m.Groups[2].Value } else { 0 }
    }
    Add-ToolToPath -ExeName 'php.exe' -SubDirs @('FlyEnv\FlyEnv-Data\app', 'php', 'php\php-8*', 'Program Files\php') -Rank $phpRank
    Add-ToolToPath -ExeName 'composer.bat' -SubDirs @('FlyEnv\FlyEnv-Data\env\composer')
}
if ($script:PathHeal -contains 'node') {
    # node/npm 若由 FlyEnv 等集成环境安装且不在 PATH，预检会误报缺失，这里一并自愈
    $nodeRank = {
        param($p)
        $m = [regex]::Match($p.FullName, 'node[\\/]?v?(\d+)\.(\d+)')
        if ($m.Success) { [int]$m.Groups[1].Value * 100 + [int]$m.Groups[2].Value } else { 0 }
    }
    Add-ToolToPath -ExeName 'node.exe' -SubDirs @('FlyEnv\FlyEnv-Data\env', 'FlyEnv\FlyEnv-Data\app', 'nodejs', 'Program Files\nodejs') -Rank $nodeRank
    Add-ToolToPath -ExeName 'npm.cmd' -SubDirs @('FlyEnv\FlyEnv-Data\env', 'FlyEnv\FlyEnv-Data\app', 'nodejs', 'Program Files\nodejs')
    if ($script:PathHeal -contains 'pnpm') {
        # pnpm：Vben Admin 等 pnpm monorepo 项目需要，常见安装位置为 npm 全局目录或 Corepack
        Add-ToolToPath -ExeName 'pnpm.cmd' -SubDirs @('FlyEnv\FlyEnv-Data\env', 'FlyEnv\FlyEnv-Data\app', 'nodejs', 'Program Files\nodejs', 'AppData\Roaming\npm', 'AppData\Local\pnpm')
        Add-ToolToPath -ExeName 'pnpm.exe' -SubDirs @('FlyEnv\FlyEnv-Data\env', 'FlyEnv\FlyEnv-Data\app', 'nodejs', 'Program Files\nodejs')
    }
}
# ---------- GUI 日志颜色映射（协调的暗色色板） ----------
function Get-UiConsoleColor([string]$name) {
    switch ($name) {
        'DarkGray'   { return [System.Drawing.Color]::FromArgb(147, 147, 170) }
        'DarkYellow' { return [System.Drawing.Color]::FromArgb(249, 226, 175) }
        'Green'      { return [System.Drawing.Color]::FromArgb(166, 227, 161) }
        'Red'        { return [System.Drawing.Color]::FromArgb(243, 139, 168) }
        'Yellow'     { return [System.Drawing.Color]::FromArgb(249, 226, 175) }
        'Cyan'       { return [System.Drawing.Color]::FromArgb(137, 180, 250) }
        default {
            try { return [System.Drawing.Color]::FromName($name) }
            catch { return [System.Drawing.Color]::FromArgb(205, 214, 244) }
        }
    }
}

# ---------- 关闭按钮拦截（无服务运行直接关 / 有服务运行弹窗） ----------
$script:ManagedPorts = @()
if (-not ('RskyCMS.CloseGuard' -as [type])) {
    try {
        Add-Type -ReferencedAssemblies 'System.Windows.Forms' -TypeDefinition @'
using System;
using System.Diagnostics;
using System.IO;
using System.Runtime.InteropServices;
using System.Text.RegularExpressions;
using System.Threading;
using System.Windows.Forms;

namespace RskyCMS
{
    public static class CloseGuard
    {
        private delegate bool HandlerRoutine(uint ctrlType);
        [DllImport("kernel32.dll", SetLastError = true)]
        private static extern bool SetConsoleCtrlHandler(HandlerRoutine handler, bool add);

        private static HandlerRoutine _handler;
        private static Thread _dialogThread;
        private static int[] _ports = new int[0];
        private static string _logPath = "";
        private static string _appTitle = "开发管理器";
        public static bool Registered { get; private set; }

        public static void SetLogPath(string path)
        {
            _logPath = path ?? "";
        }

        public static void SetAppTitle(string title)
        {
            _appTitle = string.IsNullOrEmpty(title) ? "开发管理器" : title;
        }

        public static void Register()
        {
            if (_handler != null) return;
            _handler = new HandlerRoutine(OnControlEvent);
            Registered = SetConsoleCtrlHandler(_handler, true);
            Log("Register result=" + Registered);
        }

        public static void SetPorts(int[] ports)
        {
            _ports = ports ?? new int[0];
        }

        // 日志单个文件上限 512KB：超过后把当前日志重命名为 .old（仅保留一份历史），再继续写新日志
        private const long MaxLogBytes = 512 * 1024;

        private static void Log(string message)
        {
            try
            {
                if (string.IsNullOrEmpty(_logPath)) return;

                // 体积上限保护：避免长期使用 close-guard.log 无限增长
                FileInfo fi = new FileInfo(_logPath);
                if (fi.Exists && fi.Length > MaxLogBytes)
                {
                    string oldPath = _logPath + ".old";
                    try
                    {
                        if (File.Exists(oldPath)) File.Delete(oldPath);
                        File.Move(_logPath, oldPath);
                    }
                    catch
                    {
                        // 重命名失败（被占用等）时退化为清空当前文件
                        try { File.WriteAllText(_logPath, ""); } catch { }
                    }
                }

                File.AppendAllText(_logPath, DateTime.Now.ToString("HH:mm:ss") + " " + message + Environment.NewLine);
            }
            catch { }
        }

        private static bool OnControlEvent(uint ctrlType)
        {
            Log("ControlEvent ctrlType=" + ctrlType);
            if (ctrlType != 2) return false; // CTRL_CLOSE_EVENT
            int[] ports = (int[])_ports.Clone();
            if (!AnyPortListening(ports))
            {
                Log("No managed service running; close directly");
                return false; // 没有项目服务运行，直接关闭，不弹窗
            }
            if (_dialogThread != null && _dialogThread.IsAlive)
            {
                Log("Dialog already open; ignore repeated close event");
                return true;
            }
            _dialogThread = new Thread(delegate()
            {
                try
                {
                    DialogResult r = MessageBox.Show(
                        "检测到关闭启动器窗口，项目服务仍在运行。\n\n" +
                        "是(Y)：退出并停止运行中的项目服务\n" +
                        "否(N)：仅退出启动器，保留服务\n" +
                        "取消：不关闭启动器",
                        _appTitle,
                        MessageBoxButtons.YesNoCancel,
                        MessageBoxIcon.Question,
                        MessageBoxDefaultButton.Button3);
                    Log("DialogResult=" + r);
                    if (r == DialogResult.Yes)
                    {
                        StopPorts(ports);
                        Environment.Exit(0);
                    }
                    else if (r == DialogResult.No)
                    {
                        Environment.Exit(0);
                    }
                }
                catch (Exception ex)
                {
                    Log("Dialog error: " + ex.Message);
                }
            });
            _dialogThread.SetApartmentState(ApartmentState.STA);
            _dialogThread.IsBackground = false;
            _dialogThread.Start();
            Log("Dialog thread started");
            return true; // 立即取消关闭，避免 Windows 对 CTRL_CLOSE_EVENT 的超时强杀
        }

        private static bool AnyPortListening(int[] ports)
        {
            foreach (int port in ports)
            {
                try
                {
                    ProcessStartInfo psi = new ProcessStartInfo("netstat", "-ano");
                    psi.RedirectStandardOutput = true;
                    psi.UseShellExecute = false;
                    psi.CreateNoWindow = true;
                    using (Process p = Process.Start(psi))
                    {
                        string output = p.StandardOutput.ReadToEnd();
                        p.WaitForExit();
                        if (output.IndexOf(":" + port + " ", StringComparison.Ordinal) >= 0 &&
                            output.IndexOf("LISTENING", StringComparison.OrdinalIgnoreCase) >= 0)
                            return true;
                    }
                }
                catch { }
            }
            return false;
        }

        private static void StopPorts(int[] ports)
        {
            foreach (int port in ports)
            {
                try
                {
                    ProcessStartInfo psi = new ProcessStartInfo("netstat", "-ano");
                    psi.RedirectStandardOutput = true;
                    psi.UseShellExecute = false;
                    psi.CreateNoWindow = true;
                    using (Process p = Process.Start(psi))
                    {
                        string output = p.StandardOutput.ReadToEnd();
                        p.WaitForExit();
                        foreach (string raw in output.Split('\n'))
                        {
                            string line = raw.Trim();
                            if (line.IndexOf("LISTENING", StringComparison.OrdinalIgnoreCase) < 0) continue;
                            Match m = Regex.Match(line, @":" + port + @"\s+\S+\s+(\d+)\s*$");
                            if (!m.Success) continue;
                            int pid;
                            if (!int.TryParse(m.Groups[1].Value, out pid)) continue;
                            try { Process.GetProcessById(pid).Kill(); } catch { }
                        }
                    }
                }
                catch { }
            }
        }
    }
}
'@
    } catch {
        Write-Host "  [!] 关闭按钮弹窗初始化失败：$($_.Exception.Message)" -ForegroundColor Yellow
    }
}
if ('RskyCMS.CloseGuard' -as [type]) {
    [RskyCMS.CloseGuard]::SetLogPath((Join-Path $ScriptDir 'close-guard.log'))
    [RskyCMS.CloseGuard]::SetAppTitle($script:AppTitle)
    [RskyCMS.CloseGuard]::Register()
    [RskyCMS.CloseGuard]::SetPorts([int[]]@())
    if ([RskyCMS.CloseGuard]::Registered) {
        Write-Host '  [OK] 关闭按钮拦截已启用（点右上角 X 会弹窗）' -ForegroundColor DarkGray
    } else {
        Write-Host '  [!] 关闭按钮拦截注册失败，点 X 将直接退出' -ForegroundColor Yellow
    }
} else {
    Write-Host '  [!] 关闭按钮弹窗不可用，点 X 将直接退出' -ForegroundColor Yellow
}

# ---------- 默认配置（dev-config.json 缺失/损坏时的兜底，内容来自项目档案 project-config.json 的 defaults） ----------
# 通用兜底：没有项目档案时界面仍可启动，但服务/打包为空 —— 需先在 project-config.json 配好 defaults（或 -Init 生成模板）。
$DefaultConfig = @{
    version = 2
    configVersion = $script:ArchiveConfigVersion
    launchMode = 'hidden'
    builds = @()
    backup = @{
        sourceDir = '{projectRoot}'
        targetRoot = ''
        exclude = @('.git', 'node_modules', '.backup')
        useTimestamp = $true
    }
    services = @()
}
if ($script:ProjectInfo.PSObject.Properties['defaults'] -and $script:ProjectInfo.defaults) {
    $pd = $script:ProjectInfo.defaults
    if ($pd.services) { $DefaultConfig.services = @($pd.services) }
    if ($pd.builds) { $DefaultConfig.builds = @($pd.builds) }
    if ($pd.backup) {
        if ($pd.backup.sourceDir) { $DefaultConfig.backup.sourceDir = [string]$pd.backup.sourceDir }
        if ($pd.backup.PSObject.Properties['targetRoot'] -and $null -ne $pd.backup.targetRoot) { $DefaultConfig.backup.targetRoot = [string]$pd.backup.targetRoot }
        if ($pd.backup.exclude) { $DefaultConfig.backup.exclude = @($pd.backup.exclude) }
        if ($null -ne $pd.backup.useTimestamp) { $DefaultConfig.backup.useTimestamp = [bool]$pd.backup.useTimestamp }
    }
}

# ---------- 工具函数 ----------
# 按项目档案（defaults）的功能顺序整理服务/打包任务，并补齐缺失项；保留用户自定义字段，追加用户独有项
function Merge-ConfigListByDefaults($current, $defaults, [string]$label, [switch]$SyncNames) {
    $cur = @($current)
    $def = @($defaults)
    $curKeys = @($cur | Where-Object { $_.key } | ForEach-Object { [string]$_.key })
    $defKeys = @($def | Where-Object { $_.key } | ForEach-Object { [string]$_.key })
    $added = @($def | Where-Object { $_.key -and ($curKeys -notcontains [string]$_.key) })
    $result = @()
    foreach ($d in $def) {
        if (-not $d.key) { continue }
        $hit = @($cur | Where-Object { $_.key -eq $d.key } | Select-Object -First 1)
        if ($hit.Count -gt 0) {
            $item = $hit[0]
            # 项目档案升级时同步最新展示名，保留用户改过的端口/命令/默认启动项等字段
            if ($SyncNames -and $d.name -and $item.PSObject.Properties['name'] -and ([string]$item.name -ne [string]$d.name)) {
                $item.name = [string]$d.name
            }
            $result += $item
        } else { $result += $d }
    }
    foreach ($c in $cur) {
        if (-not $c.key -or ($defKeys -notcontains [string]$c.key)) { $result += $c }
    }
    if ($added.Count -gt 0) {
        Write-Host "  [i] 已从项目档案补充 $($added.Count) 项默认$label：$((($added | ForEach-Object { $_.name }) -join '、'))" -ForegroundColor DarkGray
    }
    return $result
}

function Read-Config {
    if (-not (Test-Path $ConfigPath)) {
        Write-Config $DefaultConfig
        return $DefaultConfig
    }
    try {
        $raw = Get-Content -Path $ConfigPath -Raw -Encoding UTF8
        $cfg = $raw | ConvertFrom-Json
        if ($null -eq $cfg.services) { throw '缺少 services 配置' }
        $cfg.services = @($cfg.services)
        # 兼容旧配置：缺字段时补默认值（用属性存在性判断，避免已有空数组/空字符串时 Add-Member 报"成员已存在"）
        if (-not $cfg.PSObject.Properties['builds']) { $cfg | Add-Member -NotePropertyName builds -NotePropertyValue $DefaultConfig.builds }
        # 服务/打包任务按项目档案的功能顺序排列，并自动补充新增项；档案版本提高时同步最新显示名
        $cfgVersion = 0
        if ($cfg.PSObject.Properties['configVersion']) {
            try { $cfgVersion = [int]$cfg.configVersion } catch { }
        }
        $syncNames = $script:ArchiveConfigVersion -gt 0 -and $cfgVersion -lt $script:ArchiveConfigVersion
        $cfg.services = @(Merge-ConfigListByDefaults $cfg.services $DefaultConfig.services '服务' -SyncNames:$syncNames)
        $cfg.builds = @(Merge-ConfigListByDefaults $cfg.builds $DefaultConfig.builds '打包任务' -SyncNames:$syncNames)
        if ($syncNames) {
            if (-not $cfg.PSObject.Properties['configVersion']) {
                $cfg | Add-Member -NotePropertyName configVersion -NotePropertyValue $script:ArchiveConfigVersion
            } else {
                $cfg.configVersion = $script:ArchiveConfigVersion
            }
            Write-Config $cfg
            Write-Host "  [i] 已按项目档案同步最新服务名称与排序（配置版本 $cfgVersion -> $script:ArchiveConfigVersion），个人端口/启动项设置已保留" -ForegroundColor DarkGray
        }
        if (-not $cfg.PSObject.Properties['backup'] -or $null -eq $cfg.backup) {
            $cfg | Add-Member -NotePropertyName backup -NotePropertyValue $DefaultConfig.backup -Force
        } else {
            if (-not $cfg.backup.PSObject.Properties['sourceDir'])    { $cfg.backup | Add-Member -NotePropertyName sourceDir -NotePropertyValue '{projectRoot}' }
            if (-not $cfg.backup.PSObject.Properties['targetRoot'])   { $cfg.backup | Add-Member -NotePropertyName targetRoot -NotePropertyValue $DefaultConfig.backup.targetRoot }
            if (-not $cfg.backup.PSObject.Properties['exclude'])      { $cfg.backup | Add-Member -NotePropertyName exclude -NotePropertyValue $DefaultConfig.backup.exclude }
            if (-not $cfg.backup.PSObject.Properties['useTimestamp']) { $cfg.backup | Add-Member -NotePropertyName useTimestamp -NotePropertyValue $true }
        }
        if (-not $cfg.PSObject.Properties['launchMode']) { $cfg | Add-Member -NotePropertyName launchMode -NotePropertyValue 'hidden' }
        return $cfg
    } catch {
        Write-Host "  [!] 配置文件解析失败，已恢复默认配置：$($_.Exception.Message)" -ForegroundColor Yellow
        # 覆盖前先保留损坏文件，避免用户既有配置永久丢失
        try {
            if (Test-Path $ConfigPath) {
                $backup = "$ConfigPath.bak." + (Get-Date -Format 'yyyyMMdd-HHmmss')
                Copy-Item -Path $ConfigPath -Destination $backup -Force
                Write-Host "  [i] 原配置已备份：$backup" -ForegroundColor DarkGray
            }
        } catch { }
        Write-Config $DefaultConfig
        return $DefaultConfig
    }
}

function Write-Config($cfg) {
    $json = $cfg | ConvertTo-Json -Depth 6
    [System.IO.File]::WriteAllText($ConfigPath, $json, (New-Object System.Text.UTF8Encoding($false)))
}

function Save-Config($cfg) {
    Write-Config $cfg
    Write-Host '  [OK] 已保存' -ForegroundColor Green
}

# ---------- 子站导航配置（sites-config.json，只读不写，改完重开弹窗即生效） ----------
# 弹窗/主页快速访问/控制台 S 菜单共用同一份数据源；解析失败时按当前服务清单生成临时入口，保证功能不瘫痪。
# 分组顺序与标题来自 project-config.json 的 siteGroups（未配置时只有 other 一组）；未知分组值统一归入 other
$script:SiteGroupOrder = @('other')
$script:SiteGroupLabels = @{ other = '其他' }
if ($script:ProjectInfo.PSObject.Properties['siteGroups'] -and $script:ProjectInfo.siteGroups) {
    $gOrder = @(); $gLabels = @{}
    foreach ($g in @($script:ProjectInfo.siteGroups)) {
        $gk = [string]$g.key
        if (-not $gk) { continue }
        $gOrder += $gk
        $gLabels[$gk] = if ($g.label) { [string]$g.label } else { $gk }
    }
    if ($gOrder.Count -gt 0) { $script:SiteGroupOrder = $gOrder; $script:SiteGroupLabels = $gLabels }
}
if ($script:SiteGroupOrder -notcontains 'other') {
    $script:SiteGroupOrder = @($script:SiteGroupOrder) + 'other'
    if (-not $script:SiteGroupLabels.ContainsKey('other')) { $script:SiteGroupLabels['other'] = '其他' }
}

# 兜底清单：sites-config.json 不可用时，按当前服务配置自动生成基础入口（每个带端口的服务一条，分组 other）
function Get-DefaultSites {
    $out = @()
    try { $c = Read-Config } catch { return @() }
    if (-not $c -or -not $c.services) { return @() }
    foreach ($s in @($c.services)) {
        if (-not $s) { continue }
        $port = 0
        try { $port = [int]$s.port } catch { continue }
        if ($port -le 0) { continue }
        $nm = if ($s.name) { [string]$s.name } else { [string]$s.key }
        $sk = if ($s.key) { [string]$s.key } else { "port$port" }
        $out += [pscustomobject]@{ key = "auto-$sk"; name = $nm; url = "http://localhost:$port"; group = 'other'; port = $port; favorite = $false; enabled = $true }
    }
    return $out
}

# 读取并校验 sites-config.json：缺 name/url、url 非 http(s)、key 重复的条目跳过并计入 InvalidCount；
# 文件缺失 / JSON 解析失败 / 全部条目无效时按服务清单生成临时入口（FromDefault=true）。每次调用都重新读文件（热加载）。
function Get-SiteConfig {
    $r = [pscustomobject]@{ Sites = $null; Error = $null; InvalidCount = 0; FromDefault = $false }
    $list = @()
    if (Test-Path $SitesConfigPath) {
        try {
            $raw = Get-Content $SitesConfigPath -Raw -Encoding UTF8 | ConvertFrom-Json
            $seenKeys = @{}
            foreach ($s in @($raw.sites)) {
                if (-not $s) { continue }
                $name = [string]$s.name
                $url = [string]$s.url
                $key = [string]$s.key
                if (-not $name -or -not $url) { $r.InvalidCount++; continue }
                if ($url -notmatch '^https?://') { $r.InvalidCount++; continue }
                if ($key) {
                    if ($seenKeys.ContainsKey($key)) { $r.InvalidCount++; continue }
                    $seenKeys[$key] = $true
                }
                $group = [string]$s.group
                if ($script:SiteGroupOrder -notcontains $group) { $group = 'other' }
                $port = $null
                if ($null -ne $s.port) { try { $port = [int]$s.port } catch { $port = $null } }
                $list += [pscustomobject]@{
                    key = $key; name = $name; url = $url; group = $group; port = $port
                    favorite = [bool]$s.favorite; enabled = ($s.enabled -ne $false)
                }
            }
            if ($list.Count -gt 0) {
                $r.Sites = @($list | Where-Object { $_.enabled })
                if ($r.Sites.Count -eq 0) { $r.Error = '所有站点均被设为 enabled=false' }
            }
            else { $r.Error = 'sites 列表为空或全部条目无效' }
        } catch {
            $r.Error = "JSON 解析失败：$($_.Exception.Message)"
        }
    } else {
        $r.Error = "未找到 $SitesConfigPath"
    }
    if ($null -eq $r.Sites) {
        $r.Sites = Get-DefaultSites
        $r.FromDefault = $true
    }
    return $r
}

# 主页快速访问数据：favorite=true 的前 4 条（常驻入口不超过一屏可扫的量）
function Get-FavoriteSites {
    $r = Get-SiteConfig
    return @($r.Sites | Where-Object { $_.favorite -and $_.enabled } | Select-Object -First 4)
}

function Update-CloseGuardPorts {
    if ('RskyCMS.CloseGuard' -as [type]) { [RskyCMS.CloseGuard]::SetPorts([int[]]$script:ManagedPorts) }
}

function Stop-ManagedServices {
    $ports = @($script:ManagedPorts | Where-Object { -not (Test-PortFree $_) })
    if ($ports.Count -eq 0) {
        Write-Host '  [-] 当前没有运行中的项目服务' -ForegroundColor DarkGray
        return
    }
    Write-Host ''
    Write-Host '  正在停止运行中的项目服务...' -ForegroundColor Cyan
    foreach ($port in $ports) { Stop-ByPort $port }
}

function Get-PortPids($port) {
    $pids = @()
    try {
        $lines = netstat -ano | Select-String ":$port\s"
        foreach ($line in $lines) {
            if ($line.ToString() -match 'LISTENING') {
                $col = ($line.ToString() -split '\s+') | Where-Object { $_ -ne '' }
                $pidVal = $col[-1]
                if ($pidVal -match '^\d+$' -and $pids -notcontains $pidVal) { $pids += $pidVal }
            }
        }
    } catch {}
    return $pids
}

function Test-PortFree($port) {
    return ((Get-PortPids $port).Count -eq 0)
}

# 停止后端口释放有延迟，重启前等待一小段时间（有界，避免卡死）
function Wait-PortFree($port, [int]$attempts = 10, [int]$delayMs = 200) {
    for ($i = 0; $i -lt $attempts; $i++) {
        if (Test-PortFree $port) { return $true }
        Start-Sleep -Milliseconds $delayMs
    }
    return (Test-PortFree $port)
}

# 一次 netstat 取样所有监听端口，供列表批量刷新使用，避免每个服务/每个 Tick 各起一个 netstat 进程
function Get-ListeningPortMap {
    $map = @{}
    try {
        $lines = netstat -ano | Select-String 'LISTENING'
        foreach ($line in $lines) {
            $col = ($line.ToString() -split '\s+') | Where-Object { $_ -ne '' }
            if ($col.Count -lt 2) { continue }
            $local = [string]$col[1]
            $pidVal = [string]$col[-1]
            if ($local -match ':(\d+)$') {
                $p = $Matches[1]
                if ($pidVal -match '^\d+$') {
                    if (-not $map.ContainsKey($p)) { $map[$p] = @() }
                    if ($map[$p] -notcontains $pidVal) { $map[$p] += $pidVal }
                }
            }
        }
    } catch {}
    return $map
}

function Resolve-Cmd($template, $port) {
    return ($template -replace '\{port\}', $port)
}

function Get-LaunchMode($cfg) {
    $mode = 'hidden'
    if ($cfg.PSObject.Properties['launchMode'] -and $cfg.launchMode) { $mode = [string]$cfg.launchMode }
    if ($mode -notin @('hidden', 'minimized', 'visible')) { $mode = 'hidden' }
    return $mode
}

function Get-SafeKey($key) {
    return [regex]::Replace([string]$key, '[^A-Za-z0-9_-]', '_')
}

function Get-LogPaths($svc) {
    $safeKey = Get-SafeKey $svc.key
    return @(
        (Join-Path $LogDir ($safeKey + '.out.log')),
        (Join-Path $LogDir ($safeKey + '.err.log'))
    )
}

function Show-Services($cfg) {
    Write-Host ''
    Write-Host '  服务列表：' -ForegroundColor Cyan
    $i = 0
    foreach ($svc in $cfg.services) {
        $i++
        $pids = Get-PortPids $svc.port
        if ($pids.Count -gt 0) {
            $status = "占用中(PID $($pids -join ','))"
            $color = 'Yellow'
        } else {
            $status = '空闲'
            $color = 'DarkGray'
        }
        $def = if ($svc.startDefault) { '默认启动' } else { '手动启动' }
        Write-Host ("    [{0}] {1,-10} 端口 {2,-5} [{3}]  {4}" -f $i, $svc.name, $svc.port, $status, $def) -ForegroundColor $color
    }
}

function Read-ServiceSelection($cfg, $prompt) {
    Write-Host ''
    for ($i = 0; $i -lt $cfg.services.Count; $i++) {
        Write-Host ("    [{0}] {1}" -f ($i + 1), $cfg.services[$i].name)
    }
    Write-Host '    Q) 返回'
    $sel = (Read-Host $prompt).Trim()
    if ($sel -in @('Q', 'q', '0')) { return -1 }
    $idx = 0
    if (-not [int]::TryParse($sel, [ref]$idx) -or $idx -lt 1 -or $idx -gt $cfg.services.Count) {
        Write-Host '  [X] 无效选择' -ForegroundColor Red
        return -1
    }
    return ($idx - 1)
}

function Show-ServiceLog($cfg) {
    Write-Host ''
    Write-Host '  --- 查看服务日志（最近 80 行）---' -ForegroundColor Cyan
    $idx = Read-ServiceSelection $cfg '  选择服务编号'
    if ($idx -lt 0) { return }
    $svc = $cfg.services[$idx]
    $paths = Get-LogPaths $svc
    foreach ($path in $paths) {
        Write-Host ''
        Write-Host "  --- $path ---" -ForegroundColor DarkGray
        if (Test-Path $path) {
            Get-Content -Path $path -Tail 80
        } else {
            Write-Host '  [-] 暂无日志（后台模式启动后生成）' -ForegroundColor DarkYellow
        }
    }
}

function Test-Prereq($cfg, $servicesToStart) {
    $ok = $true
    # 运行命令
    $needPhp = $false; $needNode = $false; $needPnpm = $false
    foreach ($svc in $servicesToStart) {
        if ($svc.startCmd -match 'php') { $needPhp = $true }
        if ($svc.startCmd -match 'npm|node|pnpm') { $needNode = $true }
        if ($svc.startCmd -match '\bpnpm\b') { $needPnpm = $true }
    }
    if ($needPhp -and -not (Get-Command php -ErrorAction SilentlyContinue)) {
        Write-Host '  [X] 未找到 php，请安装 PHP 8.0+ 并加入 PATH' -ForegroundColor Red; $ok = $false
    }
    if ($needNode) {
        if (-not (Get-Command node -ErrorAction SilentlyContinue)) { Write-Host '  [X] 未找到 node' -ForegroundColor Red; $ok = $false }
        if (-not (Get-Command npm -ErrorAction SilentlyContinue)) { Write-Host '  [X] 未找到 npm' -ForegroundColor Red; $ok = $false }
    }
    if ($needPnpm -and -not (Get-Command pnpm -ErrorAction SilentlyContinue)) {
        Write-Host '  [X] 未找到 pnpm，请安装 pnpm >= 11 并加入 PATH' -ForegroundColor Red; $ok = $false
    }
    if ($ok) { Write-Host '  [OK] 运行环境（php / node / npm / pnpm）' -ForegroundColor Green }

    # 依赖目录
    foreach ($svc in $servicesToStart) {
        if ([string]::IsNullOrEmpty($svc.depsCheck)) { continue }
        $depPath = Join-Path (Join-Path $ProjectRoot $svc.dir) $svc.depsCheck
        if (-not (Test-Path $depPath)) {
            Write-Host "  [X] $($svc.name) 依赖缺失：$($svc.dir)/$($svc.depsCheck)" -ForegroundColor Red
            Write-Host "      请执行：$($svc.depsInstall)（在 $($svc.dir) 目录）" -ForegroundColor Yellow
            $ok = $false
        }
    }
    if ($ok) { Write-Host '  [OK] 依赖目录齐全' -ForegroundColor Green }

    # 端口占用
    foreach ($svc in $servicesToStart) {
        if (-not (Test-PortFree $svc.port)) {
            Write-Host "  [X] 端口 $($svc.port)（$($svc.name)）已被占用，本次跳过该服务" -ForegroundColor Yellow
        }
    }
    return $ok
}

function Start-DevService($svc, $mode) {
    if (-not (Test-PortFree $svc.port)) {
        Write-Host "  [-] 跳过 $($svc.name)：端口 $($svc.port) 已占用" -ForegroundColor DarkYellow
        return
    }
    $workDir = Join-Path $ProjectRoot $svc.dir
    if (-not (Test-Path $workDir)) {
        Write-Host "  [X] 跳过 $($svc.name)：目录不存在 $workDir" -ForegroundColor Red
        return
    }
    $cmd = Resolve-Cmd $svc.startCmd $svc.port
    $title = "$($script:ProjectName)-$($svc.name)-$($svc.port)"
    $inner = 'title ' + $title + ' && ' + $cmd
    if ($mode -eq 'hidden') {
        if (-not (Test-Path $LogDir)) { New-Item -ItemType Directory -Path $LogDir -Force | Out-Null }
        $paths = Get-LogPaths $svc
        $outLog = $paths[0]
        $errLog = $paths[1]
        Start-Process -FilePath 'cmd.exe' -ArgumentList @('/c', $inner) -WorkingDirectory $workDir -WindowStyle Hidden -RedirectStandardOutput $outLog -RedirectStandardError $errLog
        Write-Host "  [OK] 已后台启动 $($svc.name)  ->  http://localhost:$($svc.port)" -ForegroundColor Green
        Write-Host "       日志：$outLog / $errLog（菜单 V 查看）" -ForegroundColor DarkGray
        return
    }
    if ($mode -eq 'minimized') {
        Start-Process -FilePath 'cmd.exe' -ArgumentList @('/k', $inner) -WorkingDirectory $workDir -WindowStyle Minimized
        Write-Host "  [OK] 已最小化窗口启动 $($svc.name)  ->  http://localhost:$($svc.port)" -ForegroundColor Green
        return
    }
    Start-Process -FilePath 'cmd.exe' -ArgumentList @('/k', $inner) -WorkingDirectory $workDir
    Write-Host "  [OK] 已启动 $($svc.name)  ->  http://localhost:$($svc.port)" -ForegroundColor Green
}

function Start-DevServices($cfg, $targets, $mode) {
    Write-Host ''
    Write-Host '  预检中...' -ForegroundColor Cyan
    if (-not (Test-Prereq $cfg $targets)) {
        if ($script:GuiMode) {
            $ans = Show-DarkConfirm -OwnerForm ([System.Windows.Forms.Form]::ActiveForm) -message '预检发现阻断项，仍要继续启动吗？' -headline '启动预检' -yesText '继续启动' -noText '取消'
            if (-not $ans) { return }
        } else {
            $ans = Read-Host '  存在阻断项，是否仍继续启动? (y/n)'
            if ($ans -notmatch '^[yY]') { return }
        }
    }
    Write-Host ''
    foreach ($svc in $targets) { Start-DevService $svc $mode }
}

function Stop-ByPort($port) {
    $pids = Get-PortPids $port
    if ($pids.Count -eq 0) { Write-Host "  [-] 端口 $port 无监听进程" -ForegroundColor DarkGray; return }
    foreach ($p in $pids) {
        try {
            Stop-Process -Id $p -Force -ErrorAction Stop
            Write-Host "  [OK] 已停止 PID $p (端口 $port)" -ForegroundColor Green
        } catch {
            Write-Host "  [X] 停止 PID $p 失败：$($_.Exception.Message)" -ForegroundColor Red
        }
    }
}

function Upgrade-Service($svc) {
    $workDir = Join-Path $ProjectRoot $svc.dir
    if (-not (Test-Path $workDir)) {
        Write-Host "  [X] 跳过升级 $($svc.name)：目录不存在" -ForegroundColor Red; return
    }
    $cmd = $svc.upgradeCmd
    if ([string]::IsNullOrWhiteSpace($cmd)) {
        Write-Host "  [-] $($svc.name) 未配置升级命令，跳过" -ForegroundColor DarkGray; return
    }
    # 预检：升级命令引用的工具必须能在 PATH 找到，否则弹出的窗口只会报"不是内部或外部命令"
    # 注：composer.bat 内部调用 php，因此用到 composer 时连带检查 php
    # 注意管道结果必须用 @() 包成数组：单元素时是标量，+= 'php' 会变成字符串拼接
    $tools = @(@('php', 'composer', 'npm', 'node', 'pnpm', 'yarn') | Where-Object { $cmd -match ("\b" + $_ + "\b") })
    if ($tools -contains 'composer' -and $tools -notcontains 'php') { $tools += 'php' }
    $missing = @($tools | Where-Object { -not (Get-Command $_ -ErrorAction SilentlyContinue) })
    if ($missing.Count -gt 0) {
        Write-Host "  [X] 跳过升级 $($svc.name)：未找到 $(($missing -join '、'))（不在 PATH）" -ForegroundColor Red
        Write-Host '      请先安装该工具，或将其所在目录加入系统环境变量 Path 后重试' -ForegroundColor Yellow
        return
    }
    # 生成临时批处理执行：title 独立成行，避开内联 && 的引号/转义问题；按退出码区分升级完成/失败
    # 批处理用 ANSI(GBK) 编码写入，与 cmd 默认代码页 936 一致，中文不会乱码
    $key = if ($svc.key) { $svc.key } else { ($svc.dir -replace '\W', '_') }
    $bat = Join-Path $env:TEMP ("devmgr-upgrade-{0}.cmd" -f $key)
    $lines = @(
        '@echo off',
        "title $($script:ProjectName)-升级-$($svc.name)",
        "cd /d `"$workDir`"",
        "echo 正在执行: $cmd",
        'echo.',
        $cmd,
        'if errorlevel 1 (',
        '    echo.',
        '    echo [升级失败] 上方为错误信息',
        '    echo 提示: npm 依赖冲突 ERESOLVE 可尝试 npm update --legacy-peer-deps',
        ') else (',
        '    echo.',
        '    echo [升级完成] 关闭本窗口即可',
        ')'
    )
    Set-Content -Path $bat -Value $lines -Encoding Default
    Start-Process -FilePath 'cmd.exe' -ArgumentList ("/k `"$bat`"") -WorkingDirectory $workDir | Out-Null
    Write-Host "  [OK] 已在新窗口升级 $($svc.name)：$cmd" -ForegroundColor Green
}

function Edit-LaunchMode($cfg) {
    $current = Get-LaunchMode $cfg
    Write-Host ''
    Write-Host '  --- 启动窗口模式（只影响之后启动的服务）---' -ForegroundColor Cyan
    Write-Host "    当前：$current"
    Write-Host '    1) hidden    后台运行，无窗口，日志写入 logs/（推荐）'
    Write-Host '    2) minimized 保留独立窗口但最小化'
    Write-Host '    3) visible   保持原来的可见窗口'
    Write-Host '    Q) 返回'
    $sel = (Read-Host '  选择').Trim().ToUpper()
    $map = @{ '1' = 'hidden'; '2' = 'minimized'; '3' = 'visible' }
    if ($sel -in @('Q', '0')) { return }
    if (-not $map.ContainsKey($sel)) { Write-Host '  [X] 无效选择' -ForegroundColor Red; return }
    $cfg.launchMode = $map[$sel]
    Write-Config $cfg
    Write-Host "  [OK] 已保存：启动模式 = $($cfg.launchMode)" -ForegroundColor Green
    Write-Host '  提示：已启动的服务需先用菜单 C 停止，再重新启动才会生效。' -ForegroundColor DarkGray
}

function Edit-Config($cfg) {
    Write-Host ''
    Write-Host '  --- 修改配置 ---' -ForegroundColor Cyan
    $idx = Read-ServiceSelection $cfg '  选择要修改的服务编号'
    if ($idx -lt 0) { return }
    $svc = $cfg.services[$idx]
    Write-Host ''
    Write-Host "  正在修改：$($svc.name)"
    Write-Host '    1) 端口      当前:' $svc.port
    Write-Host '    2) 启动命令  当前:' $svc.startCmd
    Write-Host '    3) 升级命令  当前:' $svc.upgradeCmd
    Write-Host '    4) 默认启动  当前:' $svc.startDefault
    Write-Host '    5) 显示名称  当前:' $svc.name
    Write-Host '    Q) 返回'
    $field = (Read-Host '  选择字段').Trim().ToUpper()
    switch ($field) {
        '1' {
            $v = Read-Host '  新端口(整数)'
            $pv = 0
            if ([int]::TryParse($v, [ref]$pv) -and $pv -gt 0 -and $pv -lt 65536) {
                $svc.port = $pv; Save-Config $cfg
            } else { Write-Host '  [X] 端口无效' -ForegroundColor Red }
        }
        '2' { $v = Read-Host '  新启动命令({port}代表端口)'; if ($v) { $svc.startCmd=$v; Save-Config $cfg } }
        '3' { $v = Read-Host '  新升级命令'; if ($v) { $svc.upgradeCmd=$v; Save-Config $cfg } }
        '4' {
            $v = Read-Host '  默认启动? (y/n)'
            $svc.startDefault = ($v -match '^[yY]'); Save-Config $cfg
        }
        '5' { $v = Read-Host '  新显示名称'; if ($v) { $svc.name=$v; Save-Config $cfg } }
        'Q' { return }
        '0' { return }
        default { Write-Host '  [X] 无效选择' -ForegroundColor Red }
    }
}

# ---------- 备份/复制项目子菜单 ----------
function Resolve-SourceDir($src) {
    if ([string]::IsNullOrWhiteSpace($src) -or $src -eq '{projectRoot}') {
        return $ProjectRoot
    }
    return $src
}

function Edit-BackupMenu($cfg) {
    $b = $cfg.backup
    while ($true) {
        $srcShown = Resolve-SourceDir $b.sourceDir
        Write-Host ''
        Write-Host '  --- 备份/复制项目 ---' -ForegroundColor Cyan
        Write-Host "    源目录    ：$srcShown"
        Write-Host "    目标根目录：$($b.targetRoot)"
        Write-Host "    排除目录  ：$($b.exclude -join ', ')"
        Write-Host "    时间戳子目录：$($b.useTimestamp)"
        Write-Host '    ----------------------------------'
        Write-Host '    1) 修改源目录（留空=项目根目录）'
        Write-Host '    2) 修改目标根目录'
        Write-Host '    3) 修改排除目录（逗号分隔）'
        Write-Host '    4) 切换是否用时间戳子目录'
        Write-Host '    S) 立即执行备份/复制'
        Write-Host '    Q) 返回'
        $c = (Read-Host '  请选择').Trim()
        switch ($c.ToUpper()) {
            '1' {
                $v = (Read-Host '  新源目录').Trim()
                $b.sourceDir = if ($v) { $v } else { '{projectRoot}' }
                Save-Config $cfg
            }
            '2' {
                $v = (Read-Host '  新目标根目录').Trim()
                if ($v) { $b.targetRoot = $v; Save-Config $cfg }
                else { Write-Host '  [X] 目标目录不能为空' -ForegroundColor Red }
            }
            '3' {
                $v = (Read-Host '  新排除目录(逗号分隔)').Trim()
                if ($v) {
                    $b.exclude = @($v -split '[,，]' | ForEach-Object { $_.Trim() } | Where-Object { $_ })
                    Save-Config $cfg
                }
            }
            '4' {
                $b.useTimestamp = (-not $b.useTimestamp)
                Write-Config $cfg; Write-Host "  [OK] 已切换为：$($b.useTimestamp)" -ForegroundColor Green
            }
            'S' { Invoke-Backup $cfg; break }
            'Q' { break }
            '0' { break }
            default { Write-Host '  [X] 无效选择' -ForegroundColor Red }
        }
        if ($c.ToUpper() -in @('S', 'Q', '0')) { return }
        Write-Host ''
        $null = Read-Host '  按回车继续'
    }
}

function Invoke-Backup($cfg) {
    $b = $cfg.backup
    $src = Resolve-SourceDir $b.sourceDir
    $target = $b.targetRoot

    Write-Host ''
    if (-not (Test-Path $src)) { Write-Host "  [X] 源目录不存在：$src" -ForegroundColor Red; return }
    if (-not (Test-Path $target)) {
        Write-Host "  [!] 目标根目录不存在，尝试创建：$target" -ForegroundColor Yellow
        try { New-Item -ItemType Directory -Path $target -Force | Out-Null }
        catch { Write-Host "  [X] 创建目标目录失败：$($_.Exception.Message)" -ForegroundColor Red; return }
    }

    $dest = if ($b.useTimestamp) {
        Join-Path $target (Get-Date -Format 'yyyyMMdd_HHmmss')
    } else { $target }

    # 用 robocopy 复制，/XD 排除指定目录
    $xdArgs = @($b.exclude)
    Write-Host '  ----------------------------------' -ForegroundColor DarkGray
    Write-Host "  源  ：$src"
    Write-Host "  目标：$dest"
    Write-Host "  排除：$($b.exclude -join ', ')"
    Write-Host '  正在复制，请稍候...' -ForegroundColor Cyan
    Write-Host '  ----------------------------------' -ForegroundColor DarkGray

    # robocopy 参数：路径单独作为数组元素传入，PowerShell 自动处理引号
    $rcArgs = @($src, $dest, '/E', '/NFL', '/NDL', '/NJH', '/NJS', '/NP')
    if ($xdArgs.Count -gt 0) { $rcArgs += @('/XD') + $xdArgs }
    & robocopy @rcArgs | Out-Null
    $code = $LASTEXITCODE

    if ($code -lt 8) {
        Write-Host '  [OK] 复制完成！' -ForegroundColor Green
        Write-Host "  目标路径：$dest" -ForegroundColor Green
    } else {
        Write-Host "  [X] 复制失败（robocopy 退出码 $code）" -ForegroundColor Red
    }
}

# ---------- 打包构建子菜单 ----------
function Show-BuildMenu($cfg) {
    while ($true) {
        $builds = @($cfg.builds)
        Write-Host ''
        Write-Host '  --- 打包构建 ---' -ForegroundColor Cyan
        if ($builds.Count -eq 0) {
            Write-Host '  （配置中没有打包任务，可在 dev-config.json 的 builds 段添加）' -ForegroundColor Yellow
            $null = Read-Host '  按回车返回'
            return
        }
        for ($i = 0; $i -lt $builds.Count; $i++) {
            $b = $builds[$i]
            Write-Host ("    [{0}] {1}  ({2})" -f ($i + 1), $b.name, $b.cmd)
        }
        Write-Host '    A  执行全部'
        Write-Host '    Q  返回'
        $choice = (Read-Host '  请选择').Trim()

        if ($choice -in @('Q', 'q', '0', '')) { return }
        if ($choice -eq 'A' -or $choice -eq 'a') {
            $idxList = 0..($builds.Count - 1)
        } else {
            $idxList = Parse-Multi $choice $builds.Count
        }
        if (@($idxList).Count -eq 0) {
            Write-Host '  [X] 无有效选择' -ForegroundColor Red
            continue
        }

        foreach ($bi in $idxList) {
            $b = $builds[$bi]
            $dir = Join-Path $ProjectRoot $b.dir
            if (-not (Test-Path $dir)) {
                Write-Host "  [X] 目录不存在：$dir" -ForegroundColor Red
                continue
            }
            Write-Host "  [..] 正在打包：$($b.name)" -ForegroundColor Yellow
            # 新窗口执行，结束后显示结果并暂停，便于查看日志
            $windowTitle = "$($script:ProjectName) 打包 - $($b.name)"

            # 自动部署段：配置了 deployTo 时，打包成功后用 robocopy /MIR 同步到部署目录
            # 注意 robocopy 退出码 <8 才是成功（1 表示有文件复制），不能用 && 判断
            $deployPart = ''
            if ($b.deployTo) {
                $deployDir = if ([System.IO.Path]::IsPathRooted($b.deployTo)) { $b.deployTo } else { Join-Path $ProjectRoot $b.deployTo }
                $outDir = if ([System.IO.Path]::IsPathRooted($b.output)) { $b.output } else { Join-Path $ProjectRoot $b.output }
                $hasOutput = $b.output -and (Test-Path $outDir -PathType Container) -and (Get-ChildItem $outDir -Force -ErrorAction SilentlyContinue | Select-Object -First 1)
                if (-not $hasOutput) {
                    Write-Host "  [X] 跳过部署：$($b.name) 的 output 未配置或产物目录为空，拒绝以 /MIR 镜像项目根目录" -ForegroundColor Red
                } else {
                    $deployPart = " && echo. && echo [部署] 同步产物到 $deployDir ... && robocopy `"$outDir`" `"$deployDir`" /MIR /NFL /NDL /NJH /NJS /NP & if errorlevel 8 (echo [X] 自动部署失败，请查看上方 robocopy 日志) else (echo [OK] 已部署：可通过后端站点直接访问)"
                }
            }

            Start-Process cmd -ArgumentList "/k", "title $windowTitle && cd /d `"$dir`" && echo [任务] $($b.cmd) && $($b.cmd) && echo. && echo [OK] 打包完成$deployPart && pause || (echo. && echo [X] 打包失败，请查看上方日志 && pause)"
        }
        Write-Host '  [OK] 已在新窗口启动打包任务，完成后窗口会暂停显示结果' -ForegroundColor Green
        return
    }
}

# 控制台子站导航：读 sites-config.json，分组打印全部子站与状态，输入编号用默认浏览器打开
function Show-SiteConsole {
    $r = Get-SiteConfig
    Write-Host ''
    Write-Host '  ---------------- 子站导航 ----------------' -ForegroundColor Cyan
    if ($r.Error) { Write-Host ("  [!] 配置读取失败：{0}，已按服务清单生成临时入口" -f $r.Error) -ForegroundColor Yellow }
    elseif ($r.InvalidCount -gt 0) { Write-Host ("  [!] 有 {0} 条无效条目被忽略" -f $r.InvalidCount) -ForegroundColor Yellow }
    Write-Host '  来源：sites-config.json（改完保存立即生效）' -ForegroundColor DarkGray
    $n = 0
    $all = @()
    foreach ($g in $script:SiteGroupOrder) {
        $items = @($r.Sites | Where-Object { $_.group -eq $g })
        if ($items.Count -eq 0) { continue }
        Write-Host ("  -- {0}" -f $script:SiteGroupLabels[$g]) -ForegroundColor DarkCyan
        foreach ($st in $items) {
            $n++
            $all += $st
            $stTxt = if ($null -eq $st.port) { '·' } elseif (Test-PortFree $st.port) { '○ 空闲' } else { '● 运行中' }
            Write-Host ("  [{0}] {1}  {2}  {3}" -f $n, $stTxt, $st.name, $st.url)
        }
    }
    if ($n -eq 0) { Write-Host '  [!] 清单为空，可在 sites-config.json 添加' -ForegroundColor Yellow; return }
    $raw = Read-Host '  输入编号打开(逗号分隔) / A 全部打开 / 回车返回'
    if ([string]::IsNullOrWhiteSpace($raw)) { return }
    $idx0 = if ($raw.Trim().ToUpper() -eq 'A') { @(0..($n - 1)) } else { Parse-Multi $raw $n }
    if ($idx0.Count -eq 0) { Write-Host '  [-] 未选择' -ForegroundColor Yellow; return }
    Write-Host ''
    foreach ($i in $idx0) {
        if ($i -ge 0 -and $i -lt $all.Count) {
            $st = $all[$i]
            try { Start-Process $st.url; Write-Host ("  [OK] 已打开 {0}：{1}" -f $st.name, $st.url) -ForegroundColor Green }
            catch { Write-Host ("  [X] 打开失败：{0}（{1}）" -f $st.name, $_.Exception.Message) -ForegroundColor Red }
        }
    }
}

function Parse-Multi($rawValue, $max) {
    # 返回 0-based 索引数组；支持 "1,3" / "A" / "all"
    $result = @()
    if ($null -eq $rawValue) { return $result }
    $s = ([string]$rawValue).Trim()
    if ($s -match '^(a|A|all|ALL)$') { return (0..($max-1)) }
    foreach ($part in ($s -split '[,，\s]+')) {
        $n = 0
        if ([int]::TryParse($part, [ref]$n) -and $n -ge 1 -and $n -le $max) { $result += ($n-1) }
    }
    return ($result | Select-Object -Unique)
}

# ================= GUI 启动器 =================
function Test-AnyManagedPortRunning {
    foreach ($port in $script:ManagedPorts) {
        if (-not (Test-PortFree $port)) { return $true }
    }
    return $false
}

function Start-GuiBuildTask($b) {
    # 启动单个打包任务（隐藏窗口、输出重定向临时日志，不弹 cmd）；目录缺失时返回 $false 由轮询跳过
    $dir = Join-Path $ProjectRoot $b.dir
    if (-not (Test-Path $dir)) {
        Write-Host "  [X] 跳过 $($b.name)：目录不存在 $dir" -ForegroundColor Red
        return $false
    }
    Write-Host "  [..] 正在打包：$($b.name)（$($b.cmd)）" -ForegroundColor Yellow
    $logFile = Join-Path $env:TEMP ("devmgr-build-" + [guid]::NewGuid().ToString('N') + ".log")
    $p = Start-Process cmd.exe -ArgumentList ("/c cd /d `"$dir`" && $($b.cmd) 2>&1") -RedirectStandardOutput $logFile -WindowStyle Hidden -PassThru
    $null = $p.Handle  # 提前缓存句柄，否则进程退出后 ExitCode 读不到
    $script:GuiBuildState = @{ Proc = $p; Log = $logFile; Offset = 0; Phase = 'build'; Build = $b }
    return $true
}

function Invoke-GuiBuilds($cfg, $services) {
    # 按勾选的服务打包：服务与打包任务按 key 匹配，其次按 dir 匹配（服务与打包任务同目录）
    $builds = @($cfg.builds)
    if ($builds.Count -eq 0) { Write-Host '  （配置中没有打包任务，可在 dev-config.json 的 builds 段添加）' -ForegroundColor Yellow; return }
    if ($script:GuiBuildTimer -and $script:GuiBuildTimer.Enabled) { Write-Host '  [!] 已有打包任务在进行中，请等待完成' -ForegroundColor DarkYellow; return }

    $matched = @()
    foreach ($svc in $services) {
        $hits = @($builds | Where-Object { $_.key -eq $svc.key -or $_.dir -eq $svc.dir })
        if ($hits.Count -eq 0) {
            $avail = ($builds | ForEach-Object { $_.name }) -join '、'
            Write-Host "  [-] $($svc.name)：没有对应的打包任务（当前可用：$avail；需 key 或 dir 与服务一致）" -ForegroundColor DarkGray
        } else {
            foreach ($h in $hits) {
                if (-not ($matched | Where-Object { $_.key -eq $h.key })) { $matched += $h }
            }
        }
    }
    if ($matched.Count -eq 0) { Write-Host '  [-] 勾选的服务中没有可执行的打包任务' -ForegroundColor DarkYellow; return }

    Write-Host "  共匹配到 $($matched.Count) 个打包任务：$(($matched | ForEach-Object { $_.name }) -join '、')" -ForegroundColor Cyan
    $script:GuiBuildQueue = $matched
    $script:GuiBuildNext = 0
    $script:GuiBuildState = $null
    $script:GuiBuildTimer = New-Object System.Windows.Forms.Timer
    $script:GuiBuildTimer.Interval = 300
    $script:GuiBuildTimer.Add_Tick({
        $st = $script:GuiBuildState
        if ($st) {
            # 流式输出当前任务日志（自动探测编码 + 滤除颜色转义）
            $lines = @(Read-GuiProcLogLines $st)
            foreach ($l in $lines) {
                $l = Remove-AnsiEscapes $l
                if ($l.Trim()) { Add-UiText ('    ' + $l + "`r`n") 'DarkGray' | Out-Null }
            }
            if (-not $st.Proc.HasExited) { return }
            $code = $st.Proc.ExitCode
            if ($st.Reader) { $st.Reader.Dispose(); $st.Reader = $null }
            Remove-Item $st.Log -Force -ErrorAction SilentlyContinue
            if ($st.Phase -eq 'build') {
                if ($code -eq 0) {
                    Write-Host "  [OK] 打包完成：$($st.Build.name)" -ForegroundColor Green
                    # 自动部署：打包成功且配置了 deployTo 时，robocopy /MIR 同步产物（退出码 <8 才是成功）
                    if ($st.Build.deployTo) {
                        $deployDir = if ([System.IO.Path]::IsPathRooted($st.Build.deployTo)) { $st.Build.deployTo } else { Join-Path $ProjectRoot $st.Build.deployTo }
                        $outDir = if ([System.IO.Path]::IsPathRooted($st.Build.output)) { $st.Build.output } else { Join-Path $ProjectRoot $st.Build.output }
                        $hasOutput = $st.Build.output -and (Test-Path $outDir -PathType Container) -and (Get-ChildItem $outDir -Force -ErrorAction SilentlyContinue | Select-Object -First 1)
                        if (-not $hasOutput) {
                            Write-Host "  [X] 跳过部署：$($st.Build.name) 的 output 未配置或产物目录为空，拒绝以 /MIR 镜像项目根目录" -ForegroundColor Red
                        } else {
                            Write-Host "  [..] 部署产物：$outDir -> $deployDir" -ForegroundColor Cyan
                            $logFile = Join-Path $env:TEMP ("devmgr-deploy-" + [guid]::NewGuid().ToString('N') + ".log")
                            $p = Start-Process robocopy -ArgumentList "`"$outDir`" `"$deployDir`" /MIR /NFL /NDL /NJH /NJS /NP /R:1 /W:1" -RedirectStandardOutput $logFile -WindowStyle Hidden -PassThru
                            $null = $p.Handle
                            $script:GuiBuildState = @{ Proc = $p; Log = $logFile; Offset = 0; Phase = 'deploy'; Build = $st.Build }
                            return
                        }
                    }
                } else {
                    Write-Host "  [X] 打包失败：$($st.Build.name)（退出码 $code）" -ForegroundColor Red
                }
            } else {
                if ($code -lt 8) { Write-Host "  [OK] 已部署到 $($st.Build.deployTo)（robocopy 退出码 $code）" -ForegroundColor Green }
                else { Write-Host "  [X] 自动部署失败（robocopy 退出码 $code）" -ForegroundColor Red }
            }
            $script:GuiBuildState = $null
        }
        # 启动队列中下一个任务（跳过目录缺失的）
        while ($script:GuiBuildNext -lt $script:GuiBuildQueue.Count) {
            $b = $script:GuiBuildQueue[$script:GuiBuildNext]
            $script:GuiBuildNext++
            if (Start-GuiBuildTask $b) { return }
        }
        $script:GuiBuildTimer.Stop()
        Write-Host '  [OK] 已选打包任务全部结束' -ForegroundColor Green
    })
    $script:GuiBuildTimer.Start()
}

function New-RoundedRectPath([int]$x, [int]$y, [int]$w, [int]$h, [int]$r) {
    $p = New-Object System.Drawing.Drawing2D.GraphicsPath
    $d = $r * 2
    $p.AddArc($x, $y, $d, $d, 180, 90)
    $p.AddArc($x + $w - $d, $y, $d, $d, 270, 90)
    $p.AddArc($x + $w - $d, $y + $h - $d, $d, $d, 0, 90)
    $p.AddArc($x, $y + $h - $d, $d, $d, 90, 90)
    $p.CloseFigure()
    return $p
}

# 备份地址弹窗：默认 targetRoot 盘符不存在时，让用户输入新地址
# 返回动作：'none'（取消/关闭） | 'save'（保存为默认） | 'backup'（用输入地址立即备份）
# 新地址写入 $script:GuiBackupTarget
# 深色标题栏：让窗体/弹窗标题栏跟随暗色主题（新系统属性号 20，旧系统 19，失败静默不影响使用）
function Set-DarkTitleBar($f) {
    try {
        Add-Type -Name Dwm -Namespace Rsky -MemberDefinition '
            [DllImport("dwmapi.dll")] public static extern int DwmSetWindowAttribute(IntPtr h, int a, ref int v, int s);' -ErrorAction SilentlyContinue
        $v = 1
        $r = [Rsky.Dwm]::DwmSetWindowAttribute($f.Handle, 20, [ref]$v, 4)
        if ($r -ne 0) { [void][Rsky.Dwm]::DwmSetWindowAttribute($f.Handle, 19, [ref]$v, 4) }
    } catch { }
}

function Show-BackupTargetDialog([string]$currentTarget) {
    $script:GuiBackupAction = 'none'
    $script:GuiBackupTarget = ''
    $dlg = New-Object System.Windows.Forms.Form
    $dlg.Text = '备份目标不可用'
    $dlg.FormBorderStyle = 'FixedDialog'
    $dlg.MaximizeBox = $false
    $dlg.MinimizeBox = $false
    $dlg.ShowInTaskbar = $false
    $dlg.StartPosition = 'CenterParent'
    $dlg.ClientSize = New-Object System.Drawing.Size((Get-GuiPx 480), (Get-GuiPx 150))
    $dlg.BackColor = [System.Drawing.Color]::FromArgb(30, 30, 48)
    $dlg.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5)

    $lbl = New-Object System.Windows.Forms.Label
    $lbl.Location = New-Object System.Drawing.Point((Get-GuiPx 14), (Get-GuiPx 10))
    $lbl.Size = New-Object System.Drawing.Size((Get-GuiPx 452), (Get-GuiPx 44))
    $lbl.ForeColor = [System.Drawing.Color]::FromArgb(220, 220, 235)
    $lbl.Text = "默认备份地址不可用（盘符不存在或无法访问）：`n$currentTarget"
    $dlg.Controls.Add($lbl)

    $txt = New-Object System.Windows.Forms.TextBox
    $txt.Location = New-Object System.Drawing.Point((Get-GuiPx 14), (Get-GuiPx 58))
    $txt.Width = Get-GuiPx 368
    $txt.Text = $currentTarget
    $dlg.Controls.Add($txt)

    $btnBrowse = New-Object System.Windows.Forms.Button
    $btnBrowse.Location = New-Object System.Drawing.Point((Get-GuiPx 390), (Get-GuiPx 57))
    $btnBrowse.Size = New-Object System.Drawing.Size((Get-GuiPx 76), (Get-GuiPx 26))
    $btnBrowse.Text = '浏览...'
    $btnBrowse.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9)
    $btnBrowse.FlatStyle = 'Flat'
    $btnBrowse.UseVisualStyleBackColor = $false
    $btnBrowse.BackColor = [System.Drawing.Color]::FromArgb(37, 37, 60)
    $btnBrowse.ForeColor = [System.Drawing.Color]::FromArgb(220, 220, 235)
    $btnBrowse.Cursor = 'Hand'
    $btnBrowse.Add_Click({
        $fbd = New-Object System.Windows.Forms.FolderBrowserDialog
        $fbd.Description = '选择备份保存的根目录'
        if ($fbd.ShowDialog($dlg) -eq [System.Windows.Forms.DialogResult]::OK -and $fbd.SelectedPath) {
            $txt.Text = $fbd.SelectedPath
        }
    })
    $dlg.Controls.Add($btnBrowse)

    $btnSave = New-Object System.Windows.Forms.Button
    $btnSave.Location = New-Object System.Drawing.Point((Get-GuiPx 268), (Get-GuiPx 100))
    $btnSave.Size = New-Object System.Drawing.Size((Get-GuiPx 98), (Get-GuiPx 32))
    $btnSave.Text = '保存默认'
    $btnSave.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9)
    $btnSave.FlatStyle = 'Flat'
    $btnSave.UseVisualStyleBackColor = $false
    $btnSave.BackColor = [System.Drawing.Color]::FromArgb(46, 42, 76)
    $btnSave.ForeColor = [System.Drawing.Color]::FromArgb(180, 164, 255)
    $btnSave.Cursor = 'Hand'
    $btnSave.Add_Click({
        $p = $txt.Text.Trim()
        if (-not $p) { Show-DarkInfo -OwnerForm $dlg -message '请输入备份地址'; return }
        $script:GuiBackupTarget = $p
        $script:GuiBackupAction = 'save'
        $dlg.Close()
    })
    $dlg.Controls.Add($btnSave)

    $btnGo = New-Object System.Windows.Forms.Button
    $btnGo.Location = New-Object System.Drawing.Point((Get-GuiPx 376), (Get-GuiPx 100))
    $btnGo.Size = New-Object System.Drawing.Size((Get-GuiPx 90), (Get-GuiPx 32))
    $btnGo.Text = '备份'
    $btnGo.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9)
    $btnGo.FlatStyle = 'Flat'
    $btnGo.UseVisualStyleBackColor = $false
    $btnGo.BackColor = [System.Drawing.Color]::FromArgb(137, 110, 255)
    $btnGo.ForeColor = [System.Drawing.Color]::White
    $btnGo.Cursor = 'Hand'
    $btnGo.Add_Click({
        $p = $txt.Text.Trim()
        if (-not $p) { Show-DarkInfo -OwnerForm $dlg -message '请输入备份地址'; return }
        if ($p -match '^[A-Za-z]:' -and -not (Test-Path $p.Substring(0, 3))) {
            Show-DarkInfo -OwnerForm $dlg -message "盘符不存在：$($p.Substring(0, 2))，请换一个地址"
            return
        }
        $script:GuiBackupTarget = $p
        $script:GuiBackupAction = 'backup'
        $dlg.Close()
    })
    $dlg.Controls.Add($btnGo)

    $dlg.AcceptButton = $btnGo
    Set-CustomTitleBar $dlg '备份目标不可用'
    [void]$dlg.ShowDialog()
    return $script:GuiBackupAction
}

# 日志选择弹窗：服务的标准输出与错误日志同时存在时，让用户选择打开哪个
# 返回 'out' | 'err' | 'both' | 'none'
function Show-LogChooseDialog([string]$svcName) {
    $script:GuiLogChoice = 'none'
    $dlg = New-Object System.Windows.Forms.Form
    $dlg.Text = '选择日志'
    $dlg.FormBorderStyle = 'FixedDialog'
    $dlg.MaximizeBox = $false
    $dlg.MinimizeBox = $false
    $dlg.ShowInTaskbar = $false
    $dlg.StartPosition = 'CenterParent'
    $dlg.ClientSize = New-Object System.Drawing.Size((Get-GuiPx 500), (Get-GuiPx 120))
    $dlg.BackColor = [System.Drawing.Color]::FromArgb(30, 30, 48)
    $dlg.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5)

    $lbl = New-Object System.Windows.Forms.Label
    $lbl.Location = New-Object System.Drawing.Point((Get-GuiPx 14), (Get-GuiPx 12))
    $lbl.Size = New-Object System.Drawing.Size((Get-GuiPx 472), (Get-GuiPx 40))
    $lbl.ForeColor = [System.Drawing.Color]::FromArgb(220, 220, 235)
    $lbl.Text = "$svcName 同时存在标准输出与错误日志，选择要打开的："
    $dlg.Controls.Add($lbl)

    $mkBtn = {
        param($x, $w, $text, $bg, $fg)
        $btn = New-Object System.Windows.Forms.Button
        $btn.Location = New-Object System.Drawing.Point((Get-GuiPx $x), (Get-GuiPx 62))
        $btn.Size = New-Object System.Drawing.Size((Get-GuiPx $w), (Get-GuiPx 34))
        $btn.Text = $text
        $btn.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9)
        $btn.FlatStyle = 'Flat'
        $btn.UseVisualStyleBackColor = $false
        $btn.BackColor = $bg
        $btn.ForeColor = $fg
        $btn.Cursor = 'Hand'
        return $btn
    }

    $btnOut = & $mkBtn 14 150 '标准输出 (out)' ([System.Drawing.Color]::FromArgb(46, 42, 76)) ([System.Drawing.Color]::FromArgb(180, 164, 255))
    $btnOut.Add_Click({ $script:GuiLogChoice = 'out'; $dlg.Close() })
    $dlg.Controls.Add($btnOut)

    $btnErr = & $mkBtn 174 150 '错误日志 (err)' ([System.Drawing.Color]::FromArgb(64, 40, 58)) ([System.Drawing.Color]::FromArgb(243, 139, 168))
    $btnErr.Add_Click({ $script:GuiLogChoice = 'err'; $dlg.Close() })
    $dlg.Controls.Add($btnErr)

    $btnBoth = & $mkBtn 334 152 '两个都打开' ([System.Drawing.Color]::FromArgb(137, 110, 255)) ([System.Drawing.Color]::White)
    $btnBoth.Add_Click({ $script:GuiLogChoice = 'both'; $dlg.Close() })
    $dlg.Controls.Add($btnBoth)

    Set-CustomTitleBar $dlg '选择日志'
    [void]$dlg.ShowDialog()
    return $script:GuiLogChoice
}

# 子站导航弹窗：分组列出 sites-config.json 全部子站（名称 + 地址 + 运行状态），点击条目用默认浏览器打开；
# 底部可编辑/重载配置；每次打开都重新读文件（热加载），改完 JSON 保存后重新打开弹窗即生效。
# 滚轮驱动内容面板滚动：滚轮消息只发给焦点控件（行内 LinkLabel 可获得焦点），
# 统一在弹窗 / 按钮 / 行控件上挂同一处理器，手动驱动 AutoScroll，保证任何位置滚轮都有效
$script:SiteWheelScroll = {
    param($s, $e)
    $p = $script:SiteDlgContent
    if (-not $p -or -not $p.VerticalScroll.Visible) { return }
    $new = [Math]::Max(0, ($p.VerticalScroll.Value - $e.Delta))
    if ($new -ne $p.VerticalScroll.Value) {
        $p.AutoScrollPosition = New-Object System.Drawing.Point(0, $new)
        $e.Handled = $true
    }
}
# 构建子站行内容面板：分组（dev -> hosted -> custom）+ 每行（状态点 + 名称链接 + 地址），整行可点开浏览器
function New-SiteRowsPanel([pscustomobject]$cfgResult, $bgColor) {
    # 绝对定位布局（不用嵌套 FlowLayoutPanel，避免测量时序导致的渲染异常）；
    # 不设 Dock/尺寸，由调用方按可用区域指定 Bounds（含自绘标题栏场景下的确定性布局）
    $content = New-Object System.Windows.Forms.Panel
    $content.AutoScroll = $true
    $content.BackColor = $bgColor
    $openScript = { Start-Process ([string]$this.Tag) }
    $nameColW = Get-GuiPx 240
    $y = Get-GuiPx 8
    $presentGroups = @($script:SiteGroupOrder | Where-Object { $g = $_; @($cfgResult.Sites | Where-Object { $_.group -eq $g }).Count -gt 0 })
    $firstGroup = $true
    foreach ($g in $presentGroups) {
        # 组间留 8px 空隙（首组除外），避免组标签贴住上一行
        if (-not $firstGroup) { $y += Get-GuiPx 8 }
        $firstGroup = $false
        $gLbl = New-Object System.Windows.Forms.Label
        $gLbl.Location = New-Object System.Drawing.Point((Get-GuiPx 14), $y)
        $gLbl.Size = New-Object System.Drawing.Size((Get-GuiPx 600), (Get-GuiPx 20))
        $gLbl.Text = "  $($script:SiteGroupLabels[$g])"
        $gLbl.ForeColor = [System.Drawing.Color]::FromArgb(147, 147, 170)
        $gLbl.BackColor = $bgColor
        $gLbl.TextAlign = 'MiddleLeft'
        $content.Controls.Add($gLbl)
        $y += Get-GuiPx 26
        foreach ($st in @($cfgResult.Sites | Where-Object { $_.group -eq $g })) {
            $dot = New-Object System.Windows.Forms.Label
            $dot.Location = New-Object System.Drawing.Point((Get-GuiPx 14), ($y + (Get-GuiPx 6)))
            $dot.Size = New-Object System.Drawing.Size((Get-GuiPx 18), (Get-GuiPx 18))
            $dot.ForeColor = if ($null -eq $st.port) { [System.Drawing.Color]::FromArgb(120, 120, 148) }
                             elseif (Test-PortFree $st.port) { [System.Drawing.Color]::FromArgb(120, 120, 148) }
                             else { [System.Drawing.Color]::FromArgb(166, 227, 161) }
            # 用 Paint 画抗锯齿圆形状态点（● 字符在小字号下会渲染成方块）
            $dot.Add_Paint({
                param($s, $e)
                $e.Graphics.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
                $pad = [int]($s.Width * 0.22)
                $b = New-Object System.Drawing.SolidBrush($s.ForeColor)
                $e.Graphics.FillEllipse($b, $pad, $pad, ($s.Width - 2 * $pad), ($s.Height - 2 * $pad))
                $b.Dispose()
            })
            $dot.Tag = [string]$st.url
            $dot.Add_Click($openScript)
            $dot.Cursor = 'Hand'
            $content.Controls.Add($dot)
            $nameLbl = New-Object System.Windows.Forms.LinkLabel
            $nameLbl.Location = New-Object System.Drawing.Point((Get-GuiPx 42), ($y + (Get-GuiPx 4)))
            $nameLbl.AutoSize = $true
            $nameLbl.Text = [string]$st.name
            $nameLbl.LinkArea = New-Object System.Windows.Forms.LinkArea(0, $nameLbl.Text.Length)
            $nameLbl.LinkColor = [System.Drawing.Color]::FromArgb(220, 220, 235)
            $nameLbl.ActiveLinkColor = [System.Drawing.Color]::FromArgb(137, 110, 255)
            $nameLbl.LinkBehavior = 'HoverUnderline'
            $nameLbl.Tag = [string]$st.url
            $nameLbl.Add_Click($openScript)
            $nameLbl.Cursor = 'Hand'
            $content.Controls.Add($nameLbl)
            $urlLbl = New-Object System.Windows.Forms.Label
            $urlLbl.Location = New-Object System.Drawing.Point(((Get-GuiPx 42) + $nameColW), ($y + (Get-GuiPx 7)))
            $urlLbl.AutoSize = $true
            $urlLbl.Text = [string]$st.url
            $urlLbl.ForeColor = [System.Drawing.Color]::FromArgb(125, 125, 152)
            $urlLbl.BackColor = $bgColor
            $urlLbl.Tag = [string]$st.url
            $urlLbl.Add_Click($openScript)
            $urlLbl.Cursor = 'Hand'
            $content.Controls.Add($urlLbl)
            # 垂直对齐：标签加入父容器继承字体后高度才是最终值，这里按文字标签实测高度取行中心，圆点和 URL 统一对齐
            $rowCenterY = $nameLbl.Top + ($nameLbl.Height / 2)
            # 圆点视觉重心微调：汉字字形墨迹重心偏下，圆点按几何中心对齐时会显得略偏上，下移约 1.5px（随 DPI 缩放）
            $dot.Top = [int]($rowCenterY - ($dot.Height / 2) + (Get-GuiPx 1.5))
            $urlLbl.Top = [int]($rowCenterY - ($urlLbl.Height / 2))
            $y += Get-GuiPx 27
        }
    }
    if ($cfgResult.InvalidCount -gt 0) {
        $invLbl = New-Object System.Windows.Forms.Label
        $invLbl.Location = New-Object System.Drawing.Point((Get-GuiPx 14), ($y + (Get-GuiPx 4)))
        $invLbl.AutoSize = $true
        $invLbl.Text = "  有 $($cfgResult.InvalidCount) 条无效条目被忽略（缺 name/url 或 url 非 http(s) 或 key 重复）"
        $invLbl.ForeColor = [System.Drawing.Color]::FromArgb(147, 147, 170)
        $invLbl.BackColor = $bgColor
        $content.Controls.Add($invLbl)
        $y += Get-GuiPx 24
    }
    if ($cfgResult.Sites.Count -eq 0) {
        $emptyLbl = New-Object System.Windows.Forms.Label
        $emptyLbl.Location = New-Object System.Drawing.Point((Get-GuiPx 14), ($y + (Get-GuiPx 4)))
        $emptyLbl.AutoSize = $true
        $emptyLbl.Text = '  清单为空：请在 sites-config.json 添加站点（或把 enabled 改回 true）'
        $emptyLbl.ForeColor = [System.Drawing.Color]::FromArgb(147, 147, 170)
        $emptyLbl.BackColor = $bgColor
        $content.Controls.Add($emptyLbl)
        $y += Get-GuiPx 24
    }
    $content.VerticalScroll.Visible = $true
    # 行控件挂滚轮处理：焦点落在行内 LinkLabel 时滚轮消息会发给它，统一转发给内容面板
    if ($script:SiteWheelScroll) {
        foreach ($c in $content.Controls) { $c.Add_MouseWheel($script:SiteWheelScroll) }
    }
    return $content
}

# 子站导航弹窗：分组列出 sites-config.json 全部子站（名称 + 地址 + 运行状态），点击条目用默认浏览器打开；
# 底部可编辑/重载配置；每次打开都重新读文件（热加载），改完 JSON 保存后重新打开弹窗即生效。
function Show-SitesDialog {
    param($OwnerForm)
    $r = Get-SiteConfig
    $dlg = New-Object System.Windows.Forms.Form
    $dlg.Text = "$($script:ProjectName) 子站导航"
    $dlg.FormBorderStyle = 'FixedDialog'
    $dlg.MaximizeBox = $false
    $dlg.MinimizeBox = $false
    $dlg.ShowInTaskbar = $false
    $dlg.StartPosition = 'CenterParent'
    $dlg.BackColor = [System.Drawing.Color]::FromArgb(30, 30, 48)
    $dlg.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5)

    # 尺寸：与主窗口对齐——弹窗外框总高（ClientSize + 自绘标题栏 40）不超过主窗口高度
    # （主窗口 = min(Get-GuiPx 640, 屏高-20)），即 ClientSize 封顶 Get-GuiPx 600；
    # 条目再多窗口高度也恒定，超出部分由内容面板（AutoScroll）出滚动条
    $waArea = [System.Windows.Forms.Screen]::PrimaryScreen.WorkingArea
    if ($OwnerForm) { try { $waArea = [System.Windows.Forms.Screen]::FromControl($OwnerForm).WorkingArea } catch { } }
    $dlgW = [Math]::Min((Get-GuiPx 760), ($waArea.Width - 40))
    $presentGroups = @($script:SiteGroupOrder | Where-Object { $g = $_; @($r.Sites | Where-Object { $_.group -eq $g }).Count -gt 0 })
    $contentH = ($presentGroups.Count * (Get-GuiPx 28)) + (([Math]::Max(0, ($presentGroups.Count - 1))) * (Get-GuiPx 8)) + ($r.Sites.Count * (Get-GuiPx 27)) + (Get-GuiPx 14)
    if ($r.Error) { $contentH += Get-GuiPx 40 }
    $needH = (Get-GuiPx 40) + $contentH + (Get-GuiPx 56) + (Get-GuiPx 6)
    $capH = [Math]::Min((Get-GuiPx 600), ([int]($waArea.Height * 0.85) - (Get-GuiPx 40)))
    if ($capH -lt (Get-GuiPx 360)) { $capH = Get-GuiPx 360 }
    $dlgH = [Math]::Min($needH, $capH)
    $dlg.ClientSize = New-Object System.Drawing.Size($dlgW, $dlgH)

    # 布局：全部绝对定位（Set-CustomTitleBar 会把 Dock=None 控件整体下移一个栏高并加高窗口，
    # 因此这里按"移位前"坐标计算：header y0 / errLbl y0 / content y=0，footer y=H-56，
    # 移位后正好是 栏40 → header → content → footer贴底）；有错误横幅时整体再让出 40
    $topExtra = 0
    if ($r.Error) { $topExtra = Get-GuiPx 40 }
    $contentRectH = $dlgH - (Get-GuiPx 96) - $topExtra

    $header = New-Object System.Windows.Forms.Label
    $header.Location = New-Object System.Drawing.Point(0, $topExtra)
    $header.Size = New-Object System.Drawing.Size($dlgW, (Get-GuiPx 40))
    $header.Text = '  子站导航  ·  点击条目用默认浏览器打开'
    $header.ForeColor = [System.Drawing.Color]::FromArgb(137, 110, 255)
    $header.BackColor = $dlg.BackColor
    $header.TextAlign = 'MiddleLeft'
    $header.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 10.5, [System.Drawing.FontStyle]::Bold)

    if ($r.Error) {
        $errLbl = New-Object System.Windows.Forms.Label
        $errLbl.Location = New-Object System.Drawing.Point(0, 0)
        $errLbl.Size = New-Object System.Drawing.Size($dlgW, (Get-GuiPx 40))
        $errLbl.Text = "  [!] 配置读取失败：$($r.Error)，已按服务清单生成临时入口"
        $errLbl.ForeColor = [System.Drawing.Color]::FromArgb(235, 154, 174)
        $errLbl.BackColor = [System.Drawing.Color]::FromArgb(49, 33, 43)
        $errLbl.TextAlign = 'MiddleLeft'
    }

    $footer = New-Object System.Windows.Forms.Panel
    $footer.Location = New-Object System.Drawing.Point(0, ($dlgH - (Get-GuiPx 56)))
    $footer.Size = New-Object System.Drawing.Size($dlgW, (Get-GuiPx 56))
    $footer.BackColor = $dlg.BackColor
    # 按钮先加（绝对定位在最前），提示 Label 最后加（Dock=Fill 垫底，避免盖住按钮）；
    # 圆角按钮与主界面同款 RskyCMS.UiButton / 同套配色，右对齐随宽度计算（与使用说明弹窗一致）
    $btnEdit = New-Object RskyCMS.UiButton
    $btnEdit.Location = New-Object System.Drawing.Point(($dlgW - (Get-GuiPx 350)), (Get-GuiPx 12))
    $btnEdit.Size = New-Object System.Drawing.Size((Get-GuiPx 150), (Get-GuiPx 32))
    $btnEdit.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5, [System.Drawing.FontStyle]::Bold)
    $btnEdit.CornerRadius = Get-GuiPx 6
    $btnEdit.Text = '编辑 sites-config'
    $btnEdit.BackColor = [System.Drawing.Color]::FromArgb(37, 37, 60)
    $btnEdit.HoverColor = [System.Drawing.Color]::FromArgb(51, 51, 80)
    $btnEdit.PressColor = [System.Drawing.Color]::FromArgb(60, 60, 92)
    $btnEdit.BorderColor = [System.Drawing.Color]::FromArgb(58, 58, 88)
    $btnEdit.BorderWidth = 0
    $btnEdit.MainTextColor = [System.Drawing.Color]::FromArgb(220, 220, 235)
    $btnEdit.SubTextColor = [System.Drawing.Color]::FromArgb(140, 140, 168)
    $btnEdit.Add_Click({ Start-Process notepad.exe $SitesConfigPath })
    $footer.Controls.Add($btnEdit)
    $btnClose = New-Object RskyCMS.UiButton
    $btnClose.Location = New-Object System.Drawing.Point(($dlgW - (Get-GuiPx 96)), (Get-GuiPx 12))
    $btnClose.Size = New-Object System.Drawing.Size((Get-GuiPx 80), (Get-GuiPx 32))
    $btnClose.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5, [System.Drawing.FontStyle]::Bold)
    $btnClose.CornerRadius = Get-GuiPx 6
    $btnClose.Text = '关闭'
    $btnClose.BackColor = [System.Drawing.Color]::FromArgb(37, 37, 60)
    $btnClose.HoverColor = [System.Drawing.Color]::FromArgb(51, 51, 80)
    $btnClose.PressColor = [System.Drawing.Color]::FromArgb(60, 60, 92)
    $btnClose.BorderColor = [System.Drawing.Color]::FromArgb(58, 58, 88)
    $btnClose.BorderWidth = 0
    $btnClose.MainTextColor = [System.Drawing.Color]::FromArgb(220, 220, 235)
    $btnClose.SubTextColor = [System.Drawing.Color]::FromArgb(140, 140, 168)
    $btnClose.Add_Click({ $dlg.Close() })
    $footer.Controls.Add($btnClose)
    $btnReload = New-Object RskyCMS.UiButton
    $btnReload.Location = New-Object System.Drawing.Point(($dlgW - (Get-GuiPx 184)), (Get-GuiPx 12))
    $btnReload.Size = New-Object System.Drawing.Size((Get-GuiPx 80), (Get-GuiPx 32))
    $btnReload.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5, [System.Drawing.FontStyle]::Bold)
    $btnReload.CornerRadius = Get-GuiPx 6
    $btnReload.Text = '重载'
    $btnReload.BackColor = [System.Drawing.Color]::FromArgb(37, 37, 60)
    $btnReload.HoverColor = [System.Drawing.Color]::FromArgb(51, 51, 80)
    $btnReload.PressColor = [System.Drawing.Color]::FromArgb(60, 60, 92)
    $btnReload.BorderColor = [System.Drawing.Color]::FromArgb(58, 58, 88)
    $btnReload.BorderWidth = 0
    $btnReload.MainTextColor = [System.Drawing.Color]::FromArgb(220, 220, 235)
    $btnReload.SubTextColor = [System.Drawing.Color]::FromArgb(140, 140, 168)
    $btnReload.Add_Click({
        # 重载：重建内容区（改完 JSON 不重开弹窗也能刷），保持原位置尺寸
        $nr = Get-SiteConfig
        $dlg.Controls.Remove($script:SiteDlgContent)
        $script:SiteDlgContent.Dispose()
        $script:SiteDlgContent = New-SiteRowsPanel $nr $dlg.BackColor
        $script:SiteDlgContent.Location = $contentRectLoc
        $script:SiteDlgContent.Size = $contentRectSize
        $dlg.Controls.Add($script:SiteDlgContent)
    })
    $footer.Controls.Add($btnReload)
    $footTip = New-Object System.Windows.Forms.Label
    $footTip.Dock = 'Fill'
    $footTip.Text = "  点击条目用默认浏览器打开`n  改 sites-config.json 后：保存 → 重开弹窗即生效"
    $footTip.ForeColor = [System.Drawing.Color]::FromArgb(110, 110, 135)
    $footTip.TextAlign = 'MiddleLeft'
    $footer.Controls.Add($footTip)

    # 内容区（AutoScroll）：固定于 header 之下、footer 之上，超出即出滚动条
    $contentRectLoc = New-Object System.Drawing.Point(0, ((Get-GuiPx 40) + $topExtra))
    $contentRectSize = New-Object System.Drawing.Size($dlgW, $contentRectH)
    $script:SiteDlgContent = New-SiteRowsPanel $r $dlg.BackColor
    $script:SiteDlgContent.Location = $contentRectLoc
    $script:SiteDlgContent.Size = $contentRectSize
    $dlg.Controls.Add($script:SiteDlgContent)
    if ($errLbl) { $dlg.Controls.Add($errLbl) }
    $dlg.Controls.Add($footer)
    $dlg.Controls.Add($header)
    # UiButton 不实现 IButtonControl，CancelButton 不能用；改为 KeyDown 处理 Esc
    $dlg.KeyPreview = $true
    $dlg.Add_KeyDown({
        param($s, $e)
        if ($e.KeyCode -eq [System.Windows.Forms.Keys]::Escape) { $dlg.Close() }
    })
    # 滚轮统一驱动内容面板：焦点在弹窗/按钮/行控件时滚轮消息只发给焦点控件，逐个挂同一处理器
    $dlg.Add_MouseWheel($script:SiteWheelScroll)
    foreach ($fb in @($btnEdit, $btnClose, $btnReload)) { $fb.Add_MouseWheel($script:SiteWheelScroll) }
    Set-CustomTitleBar $dlg "$($script:ProjectName) 子站导航"
    # 显式居中到主窗体上方：不依赖 StartPosition.CenterParent（多屏/DPI 下偶发偏移到屏幕外）
    if ($OwnerForm) {
        $dlg.StartPosition = 'Manual'
        $dlg.Location = New-Object System.Drawing.Point(
            [int]($OwnerForm.Location.X + (($OwnerForm.Width - $dlg.Width) / 2)),
            [int]($OwnerForm.Location.Y + (($OwnerForm.Height - $dlg.Height) / 2)))
        [void]$dlg.ShowDialog($OwnerForm)
    } else { [void]$dlg.ShowDialog() }
}

# ---------- 使用说明：读取外部 md 文档并在弹窗内轻量渲染（Markdown 基本语法：#标题 / - 列表 / **加粗** / `代码`） ----------
function Add-UsageMarkdown($rtb, [string]$md) {
    $fontBody = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5)
    $fontBold = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5, [System.Drawing.FontStyle]::Bold)
    $fontH1   = New-Object System.Drawing.Font('Microsoft YaHei UI', 14, [System.Drawing.FontStyle]::Bold)
    $fontH2   = New-Object System.Drawing.Font('Microsoft YaHei UI', 12, [System.Drawing.FontStyle]::Bold)
    $fontH3   = New-Object System.Drawing.Font('Microsoft YaHei UI', 11, [System.Drawing.FontStyle]::Bold)
    $fontCode = New-Object System.Drawing.Font('Consolas', 9.5)
    $cBody = [System.Drawing.Color]::FromArgb(205, 214, 244)
    $cHead = [System.Drawing.Color]::FromArgb(160, 140, 255)
    $cCode = [System.Drawing.Color]::FromArgb(170, 185, 215)
    $inCode = $false
    foreach ($ln in ($md -split "`r?`n")) {
        if ($ln -match '^\s*```') { $inCode = -not $inCode; continue }
        if ($inCode) {
            $rtb.SelectionFont = $fontCode
            $rtb.SelectionColor = $cCode
            $rtb.AppendText("  $ln`n")
            continue
        }
        if ($ln -match '^(#{1,3})\s+(.+?)\s*$') {
            $lvl = $Matches[1].Length
            $rtb.SelectionFont = @($fontH1, $fontH2, $fontH3)[$lvl - 1]
            $rtb.SelectionColor = $cHead
            $rtb.AppendText("$($Matches[2])`n")
            continue
        }
        $prefix = ''
        $body = $ln
        if ($ln -match '^\s*[-*]\s+(.+)$') { $prefix = "  •  "; $body = $Matches[1] }
        if ($prefix) {
            $rtb.SelectionFont = $fontBody
            $rtb.SelectionColor = $cHead
            $rtb.AppendText($prefix)
        }
        $tokens = [System.Text.RegularExpressions.Regex]::Split($body, '(\*\*[^*]+\*\*|`[^`]+`)')
        foreach ($tk in $tokens) {
            if ($tk -eq '') { continue }
            if ($tk.Length -ge 4 -and $tk.StartsWith('**') -and $tk.EndsWith('**')) {
                $rtb.SelectionFont = $fontBold
                $rtb.SelectionColor = $cBody
                $rtb.AppendText($tk.Substring(2, $tk.Length - 4))
            } elseif ($tk.Length -ge 2 -and $tk.StartsWith('`') -and $tk.EndsWith('`')) {
                $rtb.SelectionFont = $fontCode
                $rtb.SelectionColor = $cCode
                $rtb.AppendText($tk.Substring(1, $tk.Length - 2))
            } else {
                $rtb.SelectionFont = $fontBody
                $rtb.SelectionColor = $cBody
                $rtb.AppendText($tk)
            }
        }
        $rtb.AppendText("`n")
    }
    $rtb.SelectionStart = 0
    $rtb.SelectionLength = 0
    $rtb.ScrollToCaret()
}

# 使用说明链接定位：贴标题区右下角（副标题行右端，随窗口宽度变化）
function Set-UsageLinkPos {
    $u = $script:UsageLink
    $p = $script:UsageTopPanel
    if (-not $u -or -not $p) { return }
    $x = [int]($p.ClientSize.Width - $u.Width - (Get-GuiPx 16))
    $y = [int]((Get-GuiPx 40) + (((Get-GuiPx 24) - $u.Height) / 2))
    $u.Location = New-Object System.Drawing.Point($x, $y)
}

# ---------- 退出确认弹窗：暗色自定义弹窗（配色 / 圆角按钮与主界面统一，替代系统 MessageBox） ----------
# 返回：'yes' = 停止服务并退出；'no' = 仅退出保留服务；'cancel' = 取消
function Show-ExitChoiceDialog {
    param($OwnerForm, [string]$message)
    $script:ExitChoice = 'cancel'

    $dlg = New-Object System.Windows.Forms.Form
    $dlg.Text = $script:AppTitle
    $dlg.FormBorderStyle = 'FixedDialog'
    $dlg.MaximizeBox = $false
    $dlg.MinimizeBox = $false
    $dlg.ShowInTaskbar = $false
    $dlg.StartPosition = 'CenterParent'
    $dlg.BackColor = [System.Drawing.Color]::FromArgb(30, 30, 48)
    $dlg.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5)
    $dlg.ClientSize = New-Object System.Drawing.Size((Get-GuiPx 560), (Get-GuiPx 300))

    $head = New-Object System.Windows.Forms.Label
    $head.Location = New-Object System.Drawing.Point((Get-GuiPx 18), (Get-GuiPx 14))
    $head.Size = New-Object System.Drawing.Size((Get-GuiPx 524), (Get-GuiPx 24))
    $head.Text = '退出确认'
    $head.ForeColor = [System.Drawing.Color]::FromArgb(137, 110, 255)
    $head.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 10.5, [System.Drawing.FontStyle]::Bold)
    $head.TextAlign = 'MiddleLeft'
    $dlg.Controls.Add($head)

    $lblMsg = New-Object System.Windows.Forms.Label
    $lblMsg.Location = New-Object System.Drawing.Point((Get-GuiPx 18), (Get-GuiPx 48))
    $lblMsg.Size = New-Object System.Drawing.Size((Get-GuiPx 524), (Get-GuiPx 40))
    $lblMsg.Text = $message
    $lblMsg.ForeColor = [System.Drawing.Color]::FromArgb(220, 220, 235)
    $lblMsg.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 12, [System.Drawing.FontStyle]::Bold)
    $lblMsg.TextAlign = 'MiddleLeft'
    $dlg.Controls.Add($lblMsg)

    $lblHint = New-Object System.Windows.Forms.Label
    $lblHint.Location = New-Object System.Drawing.Point((Get-GuiPx 18), (Get-GuiPx 96))
    $lblHint.Size = New-Object System.Drawing.Size((Get-GuiPx 524), (Get-GuiPx 96))
    $lblHint.Text = "  停止服务并退出  —  停止由管理器启动的服务后再关闭`n  仅退出 · 保留服务  —  只关闭管理器，服务继续运行`n  取消  —  返回，不关闭管理器"
    $lblHint.ForeColor = [System.Drawing.Color]::FromArgb(147, 147, 170)
    $lblHint.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5)
    $dlg.Controls.Add($lblHint)

    # 圆角按钮（与主界面同款 RskyCMS.UiButton / 同套配色）
    $btnYes = New-Object RskyCMS.UiButton
    $btnYes.Text = '停止服务并退出'
    $btnYes.Size = New-Object System.Drawing.Size((Get-GuiPx 150), (Get-GuiPx 36))
    $btnYes.Location = New-Object System.Drawing.Point((Get-GuiPx 122), (Get-GuiPx 238))
    $btnYes.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5, [System.Drawing.FontStyle]::Bold)
    $btnYes.CornerRadius = Get-GuiPx 6
    $btnYes.BackColor = [System.Drawing.Color]::FromArgb(137, 110, 255)
    $btnYes.HoverColor = [System.Drawing.Color]::FromArgb(154, 130, 255)
    $btnYes.PressColor = [System.Drawing.Color]::FromArgb(154, 130, 255)
    $btnYes.BorderColor = [System.Drawing.Color]::FromArgb(137, 110, 255)
    $btnYes.BorderWidth = 0
    $btnYes.MainTextColor = [System.Drawing.Color]::White
    $btnYes.SubTextColor = [System.Drawing.Color]::FromArgb(222, 217, 255)
    $btnYes.Add_Click({ $script:ExitChoice = 'yes'; $dlg.Close() })
    $dlg.Controls.Add($btnYes)

    $btnNo = New-Object RskyCMS.UiButton
    $btnNo.Text = '仅退出 · 保留服务'
    $btnNo.Size = New-Object System.Drawing.Size((Get-GuiPx 170), (Get-GuiPx 36))
    $btnNo.Location = New-Object System.Drawing.Point((Get-GuiPx 282), (Get-GuiPx 238))
    $btnNo.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5, [System.Drawing.FontStyle]::Bold)
    $btnNo.CornerRadius = Get-GuiPx 6
    $btnNo.BackColor = [System.Drawing.Color]::FromArgb(37, 37, 60)
    $btnNo.HoverColor = [System.Drawing.Color]::FromArgb(51, 51, 80)
    $btnNo.PressColor = [System.Drawing.Color]::FromArgb(60, 60, 92)
    $btnNo.BorderColor = [System.Drawing.Color]::FromArgb(58, 58, 88)
    $btnNo.BorderWidth = 0
    $btnNo.MainTextColor = [System.Drawing.Color]::FromArgb(220, 220, 235)
    $btnNo.SubTextColor = [System.Drawing.Color]::FromArgb(140, 140, 168)
    $btnNo.Add_Click({ $script:ExitChoice = 'no'; $dlg.Close() })
    $dlg.Controls.Add($btnNo)

    $btnCancel = New-Object RskyCMS.UiButton
    $btnCancel.Text = '取消'
    $btnCancel.Size = New-Object System.Drawing.Size((Get-GuiPx 80), (Get-GuiPx 36))
    $btnCancel.Location = New-Object System.Drawing.Point((Get-GuiPx 462), (Get-GuiPx 238))
    $btnCancel.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5, [System.Drawing.FontStyle]::Bold)
    $btnCancel.CornerRadius = Get-GuiPx 6
    $btnCancel.BackColor = [System.Drawing.Color]::FromArgb(30, 30, 48)
    $btnCancel.HoverColor = [System.Drawing.Color]::FromArgb(37, 37, 60)
    $btnCancel.PressColor = [System.Drawing.Color]::FromArgb(51, 51, 80)
    $btnCancel.BorderColor = [System.Drawing.Color]::FromArgb(58, 58, 88)
    $btnCancel.BorderWidth = 1
    $btnCancel.MainTextColor = [System.Drawing.Color]::FromArgb(147, 147, 170)
    $btnCancel.SubTextColor = [System.Drawing.Color]::FromArgb(110, 110, 140)
    $btnCancel.Add_Click({ $script:ExitChoice = 'cancel'; $dlg.Close() })
    $dlg.Controls.Add($btnCancel)

    # UiButton 不实现 IButtonControl，CancelButton 不能用；改为 KeyDown 处理 Esc
    $dlg.KeyPreview = $true
    $dlg.Add_KeyDown({
        param($s, $e)
        if ($e.KeyCode -eq [System.Windows.Forms.Keys]::Escape) { $script:ExitChoice = 'cancel'; $dlg.Close() }
    })
    Set-CustomTitleBar $dlg $script:AppTitle

    if ($OwnerForm) {
        $dlg.StartPosition = 'Manual'
        $dlg.Location = New-Object System.Drawing.Point(
            [int]($OwnerForm.Location.X + (($OwnerForm.Width - $dlg.Width) / 2)),
            [int]($OwnerForm.Location.Y + (($OwnerForm.Height - $dlg.Height) / 2)))
        [void]$dlg.ShowDialog($OwnerForm)
    } else { [void]$dlg.ShowDialog() }
    return $script:ExitChoice
}

# ---------- 通用暗色信息 / 确认弹窗（与主界面统一风格，替代系统 MessageBox） ----------
function Show-DarkInfo {
    param($OwnerForm, [string]$message, [string]$headline = '提示', [string]$caption = '')
    if (-not $caption) { $caption = $script:AppTitle }
    $dlg = New-Object System.Windows.Forms.Form
    $dlg.Text = $caption
    $dlg.FormBorderStyle = 'FixedDialog'
    $dlg.MaximizeBox = $false
    $dlg.MinimizeBox = $false
    $dlg.ShowInTaskbar = $false
    $dlg.StartPosition = 'CenterParent'
    $dlg.BackColor = [System.Drawing.Color]::FromArgb(30, 30, 48)
    $dlg.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5)
    $dlg.ClientSize = New-Object System.Drawing.Size((Get-GuiPx 480), (Get-GuiPx 200))

    $head = New-Object System.Windows.Forms.Label
    $head.Location = New-Object System.Drawing.Point((Get-GuiPx 18), (Get-GuiPx 14))
    $head.Size = New-Object System.Drawing.Size((Get-GuiPx 444), (Get-GuiPx 24))
    $head.Text = $headline
    $head.ForeColor = [System.Drawing.Color]::FromArgb(137, 110, 255)
    $head.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 10.5, [System.Drawing.FontStyle]::Bold)
    $head.TextAlign = 'MiddleLeft'
    $dlg.Controls.Add($head)

    $lbl = New-Object System.Windows.Forms.Label
    $lbl.Location = New-Object System.Drawing.Point((Get-GuiPx 18), (Get-GuiPx 48))
    $lbl.Size = New-Object System.Drawing.Size((Get-GuiPx 444), (Get-GuiPx 84))
    $lbl.Text = $message
    $lbl.ForeColor = [System.Drawing.Color]::FromArgb(220, 220, 235)
    $lbl.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 10)
    $dlg.Controls.Add($lbl)

    $btnOk = New-Object RskyCMS.UiButton
    $btnOk.Text = '知道了'
    $btnOk.Size = New-Object System.Drawing.Size((Get-GuiPx 110), (Get-GuiPx 36))
    $btnOk.Location = New-Object System.Drawing.Point((Get-GuiPx 352), (Get-GuiPx 148))
    $btnOk.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5, [System.Drawing.FontStyle]::Bold)
    $btnOk.CornerRadius = Get-GuiPx 6
    $btnOk.BackColor = [System.Drawing.Color]::FromArgb(137, 110, 255)
    $btnOk.HoverColor = [System.Drawing.Color]::FromArgb(154, 130, 255)
    $btnOk.PressColor = [System.Drawing.Color]::FromArgb(154, 130, 255)
    $btnOk.BorderColor = [System.Drawing.Color]::FromArgb(137, 110, 255)
    $btnOk.BorderWidth = 0
    $btnOk.MainTextColor = [System.Drawing.Color]::White
    $btnOk.SubTextColor = [System.Drawing.Color]::FromArgb(222, 217, 255)
    $btnOk.Add_Click({ $dlg.Close() })
    $dlg.Controls.Add($btnOk)

    # UiButton 不是 IButtonControl，不能设 AcceptButton；用 KeyDown 处理 Enter / Esc 关闭
    $dlg.KeyPreview = $true
    $dlg.Add_KeyDown({
        param($s, $e)
        if ($e.KeyCode -eq [System.Windows.Forms.Keys]::Enter -or $e.KeyCode -eq [System.Windows.Forms.Keys]::Escape) { $dlg.Close() }
    })
    Set-CustomTitleBar $dlg $caption
    if ($OwnerForm) {
        $dlg.StartPosition = 'Manual'
        $dlg.Location = New-Object System.Drawing.Point(
            [int]($OwnerForm.Location.X + (($OwnerForm.Width - $dlg.Width) / 2)),
            [int]($OwnerForm.Location.Y + (($OwnerForm.Height - $dlg.Height) / 2)))
        [void]$dlg.ShowDialog($OwnerForm)
    } else { [void]$dlg.ShowDialog() }
}

function Show-DarkConfirm {
    param($OwnerForm, [string]$message, [string]$headline = '确认', [string]$yesText = '确定', [string]$noText = '取消', [switch]$Danger, [string]$caption = '')
    $script:DarkConfirmResult = $false
    if (-not $caption) { $caption = $script:AppTitle }
    $dlg = New-Object System.Windows.Forms.Form
    $dlg.Text = $caption
    $dlg.FormBorderStyle = 'FixedDialog'
    $dlg.MaximizeBox = $false
    $dlg.MinimizeBox = $false
    $dlg.ShowInTaskbar = $false
    $dlg.StartPosition = 'CenterParent'
    $dlg.BackColor = [System.Drawing.Color]::FromArgb(30, 30, 48)
    $dlg.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5)
    $dlg.ClientSize = New-Object System.Drawing.Size((Get-GuiPx 480), (Get-GuiPx 210))

    $head = New-Object System.Windows.Forms.Label
    $head.Location = New-Object System.Drawing.Point((Get-GuiPx 18), (Get-GuiPx 14))
    $head.Size = New-Object System.Drawing.Size((Get-GuiPx 444), (Get-GuiPx 24))
    $head.Text = $headline
    $head.ForeColor = [System.Drawing.Color]::FromArgb(137, 110, 255)
    $head.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 10.5, [System.Drawing.FontStyle]::Bold)
    $head.TextAlign = 'MiddleLeft'
    $dlg.Controls.Add($head)

    $lbl = New-Object System.Windows.Forms.Label
    $lbl.Location = New-Object System.Drawing.Point((Get-GuiPx 18), (Get-GuiPx 48))
    $lbl.Size = New-Object System.Drawing.Size((Get-GuiPx 444), (Get-GuiPx 84))
    $lbl.Text = $message
    $lbl.ForeColor = [System.Drawing.Color]::FromArgb(220, 220, 235)
    $lbl.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 10)
    $dlg.Controls.Add($lbl)

    $btnYes = New-Object RskyCMS.UiButton
    $btnYes.Text = $yesText
    $btnYes.Size = New-Object System.Drawing.Size((Get-GuiPx 120), (Get-GuiPx 36))
    $btnYes.Location = New-Object System.Drawing.Point((Get-GuiPx 242), (Get-GuiPx 156))
    $btnYes.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5, [System.Drawing.FontStyle]::Bold)
    $btnYes.CornerRadius = Get-GuiPx 6
    if ($Danger) {
        $btnYes.BackColor = [System.Drawing.Color]::FromArgb(64, 40, 58)
        $btnYes.HoverColor = [System.Drawing.Color]::FromArgb(82, 50, 72)
        $btnYes.PressColor = [System.Drawing.Color]::FromArgb(82, 50, 72)
        $btnYes.BorderColor = [System.Drawing.Color]::FromArgb(120, 74, 96)
        $btnYes.BorderWidth = 1
        $btnYes.MainTextColor = [System.Drawing.Color]::FromArgb(243, 139, 168)
        $btnYes.SubTextColor = [System.Drawing.Color]::FromArgb(205, 130, 152)
    } else {
        $btnYes.BackColor = [System.Drawing.Color]::FromArgb(137, 110, 255)
        $btnYes.HoverColor = [System.Drawing.Color]::FromArgb(154, 130, 255)
        $btnYes.PressColor = [System.Drawing.Color]::FromArgb(154, 130, 255)
        $btnYes.BorderColor = [System.Drawing.Color]::FromArgb(137, 110, 255)
        $btnYes.BorderWidth = 0
        $btnYes.MainTextColor = [System.Drawing.Color]::White
        $btnYes.SubTextColor = [System.Drawing.Color]::FromArgb(222, 217, 255)
    }
    $btnYes.Add_Click({ $script:DarkConfirmResult = $true; $dlg.Close() })
    $dlg.Controls.Add($btnYes)

    $btnNo = New-Object RskyCMS.UiButton
    $btnNo.Text = $noText
    $btnNo.Size = New-Object System.Drawing.Size((Get-GuiPx 90), (Get-GuiPx 36))
    $btnNo.Location = New-Object System.Drawing.Point((Get-GuiPx 372), (Get-GuiPx 156))
    $btnNo.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5, [System.Drawing.FontStyle]::Bold)
    $btnNo.CornerRadius = Get-GuiPx 6
    $btnNo.BackColor = [System.Drawing.Color]::FromArgb(30, 30, 48)
    $btnNo.HoverColor = [System.Drawing.Color]::FromArgb(37, 37, 60)
    $btnNo.PressColor = [System.Drawing.Color]::FromArgb(51, 51, 80)
    $btnNo.BorderColor = [System.Drawing.Color]::FromArgb(58, 58, 88)
    $btnNo.BorderWidth = 1
    $btnNo.MainTextColor = [System.Drawing.Color]::FromArgb(147, 147, 170)
    $btnNo.SubTextColor = [System.Drawing.Color]::FromArgb(110, 110, 140)
    $btnNo.Add_Click({ $script:DarkConfirmResult = $false; $dlg.Close() })
    $dlg.Controls.Add($btnNo)

    # UiButton 不是 IButtonControl，不能设 AcceptButton / CancelButton；用 KeyDown 处理 Esc
    $dlg.KeyPreview = $true
    $dlg.Add_KeyDown({
        param($s, $e)
        if ($e.KeyCode -eq [System.Windows.Forms.Keys]::Escape) { $script:DarkConfirmResult = $false; $dlg.Close() }
    })
    Set-CustomTitleBar $dlg $caption
    if ($OwnerForm) {
        $dlg.StartPosition = 'Manual'
        $dlg.Location = New-Object System.Drawing.Point(
            [int]($OwnerForm.Location.X + (($OwnerForm.Width - $dlg.Width) / 2)),
            [int]($OwnerForm.Location.Y + (($OwnerForm.Height - $dlg.Height) / 2)))
        [void]$dlg.ShowDialog($OwnerForm)
    } else { [void]$dlg.ShowDialog() }
    return $script:DarkConfirmResult
}

function Show-UsageDialog {
    param($OwnerForm)
    $path = $script:UsageDocPath
    if (-not $path -or -not (Test-Path -LiteralPath $path)) {
        Show-DarkInfo -OwnerForm $OwnerForm -headline '使用说明' -caption "$($script:ProjectName) 使用说明" -message "未找到使用说明文档。`n`n请在 tool/dev-launcher 下放置 usage.md（或在 project-config.json 的 usageDoc 指定）。"
        return
    }
    try { $md = Get-Content -LiteralPath $path -Raw -Encoding UTF8 }
    catch {
        Show-DarkInfo -OwnerForm $OwnerForm -headline '使用说明' -caption "$($script:ProjectName) 使用说明" -message "读取使用说明失败：$($_.Exception.Message)"
        return
    }
    if (-not $md) { $md = '（文档为空）' }

    $waArea = [System.Windows.Forms.Screen]::PrimaryScreen.WorkingArea
    if ($OwnerForm) { try { $waArea = [System.Windows.Forms.Screen]::FromControl($OwnerForm).WorkingArea } catch { } }
    $dlgW = [Math]::Min((Get-GuiPx 860), ($waArea.Width - 40))
    $dlgH = [Math]::Min((Get-GuiPx 640), [int]($waArea.Height * 0.85))

    $dlg = New-Object System.Windows.Forms.Form
    $dlg.Text = "$($script:ProjectName) 使用说明"
    $dlg.FormBorderStyle = 'FixedDialog'
    $dlg.MaximizeBox = $false
    $dlg.MinimizeBox = $false
    $dlg.ShowInTaskbar = $false
    $dlg.StartPosition = 'CenterParent'
    $dlg.BackColor = [System.Drawing.Color]::FromArgb(30, 30, 48)
    $dlg.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5)
    $dlg.ClientSize = New-Object System.Drawing.Size($dlgW, $dlgH)

    $header = New-Object System.Windows.Forms.Label
    $header.Dock = 'Top'
    $header.Height = Get-GuiPx 40
    $header.Text = "  使用说明  ·  $([System.IO.Path]::GetFileName($path))"
    $header.ForeColor = [System.Drawing.Color]::FromArgb(137, 110, 255)
    $header.BackColor = $dlg.BackColor
    $header.TextAlign = 'MiddleLeft'
    $header.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 10.5, [System.Drawing.FontStyle]::Bold)

    $footer = New-Object System.Windows.Forms.Panel
    $footer.Dock = 'Bottom'
    $footer.Height = Get-GuiPx 56
    $footer.BackColor = $dlg.BackColor
    $btnOpen = New-Object System.Windows.Forms.Button
    $btnOpen.Location = New-Object System.Drawing.Point(($dlgW - (Get-GuiPx 254)), (Get-GuiPx 14))
    $btnOpen.Size = New-Object System.Drawing.Size((Get-GuiPx 150), (Get-GuiPx 28))
    $btnOpen.Text = '打开 md 原文件'
    $btnOpen.FlatStyle = 'Flat'
    $btnOpen.UseVisualStyleBackColor = $false
    $btnOpen.BackColor = [System.Drawing.Color]::FromArgb(37, 37, 60)
    $btnOpen.ForeColor = [System.Drawing.Color]::FromArgb(220, 220, 235)
    $btnOpen.Cursor = 'Hand'
    $btnOpen.Add_Click({ Start-Process notepad.exe $path })
    $footer.Controls.Add($btnOpen)
    $btnClose = New-Object System.Windows.Forms.Button
    $btnClose.Location = New-Object System.Drawing.Point(($dlgW - (Get-GuiPx 96)), (Get-GuiPx 14))
    $btnClose.Size = New-Object System.Drawing.Size((Get-GuiPx 80), (Get-GuiPx 28))
    $btnClose.Text = '关闭'
    $btnClose.FlatStyle = 'Flat'
    $btnClose.UseVisualStyleBackColor = $false
    $btnClose.BackColor = [System.Drawing.Color]::FromArgb(37, 37, 60)
    $btnClose.ForeColor = [System.Drawing.Color]::FromArgb(220, 220, 235)
    $btnClose.Cursor = 'Hand'
    $dlg.CancelButton = $btnClose
    $btnClose.Add_Click({ $dlg.Close() })
    $footer.Controls.Add($btnClose)
    $footTip = New-Object System.Windows.Forms.Label
    $footTip.Dock = 'Fill'
    $footTip.Text = "  $path"
    $footTip.ForeColor = [System.Drawing.Color]::FromArgb(110, 110, 135)
    $footTip.TextAlign = 'MiddleLeft'
    $footTip.AutoEllipsis = $true
    $footer.Controls.Add($footTip)

    $rtb = New-Object System.Windows.Forms.RichTextBox
    $rtb.Dock = 'Fill'
    $rtb.ReadOnly = $true
    $rtb.BorderStyle = 'None'
    $rtb.BackColor = [System.Drawing.Color]::FromArgb(24, 24, 39)
    $rtb.ForeColor = [System.Drawing.Color]::FromArgb(205, 214, 244)
    $rtb.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5)
    $rtb.DetectUrls = $false
    $rtb.WordWrap = $true
    $rtb.TabStop = $false
    Add-UsageMarkdown $rtb $md

    # 加入顺序：内容 Fill 最先，footer/header 后加（先布局且 z 序在内容之上）
    $dlg.Controls.Add($rtb)
    $dlg.Controls.Add($footer)
    $dlg.Controls.Add($header)
    Set-DarkTitleBar $dlg
    if ($OwnerForm) {
        $dlg.StartPosition = 'Manual'
        $dlg.Location = New-Object System.Drawing.Point(
            [int]($OwnerForm.Location.X + (($OwnerForm.Width - $dlg.Width) / 2)),
            [int]($OwnerForm.Location.Y + (($OwnerForm.Height - $dlg.Height) / 2)))
        [void]$dlg.ShowDialog($OwnerForm)
    } else { [void]$dlg.ShowDialog() }
}

function Show-LauncherGui {
    $script:GuiSkipClosePrompt = $false
    $cfg = Read-Config
    $mode = Get-LaunchMode $cfg
    $script:ManagedPorts = @($cfg.services | ForEach-Object { [int]$_.port })
    Update-CloseGuardPorts

    # ---- 设计令牌：暗色主题，四级按钮层次（primary / tonal / neutral / ghost）----
    $bg              = [System.Drawing.Color]::FromArgb(24, 24, 37)    # 窗体底色
    $panelBg         = [System.Drawing.Color]::FromArgb(30, 30, 48)    # 面板底色
    $outputBg        = [System.Drawing.Color]::FromArgb(17, 17, 27)    # 日志区底色
    $surface         = [System.Drawing.Color]::FromArgb(37, 37, 60)    # 中性表面
    $surfaceHover    = [System.Drawing.Color]::FromArgb(51, 51, 80)
    $surfaceDown     = [System.Drawing.Color]::FromArgb(60, 60, 92)
    $border          = [System.Drawing.Color]::FromArgb(72, 72, 108)   # 描边
    $hairline        = [System.Drawing.Color]::FromArgb(49, 49, 74)    # 发丝分隔线
    $accent          = [System.Drawing.Color]::FromArgb(137, 110, 255)
    $accentHover     = [System.Drawing.Color]::FromArgb(154, 130, 255)
    $accentText      = [System.Drawing.Color]::FromArgb(180, 164, 255) # 色调按钮文字
    $accentTint      = [System.Drawing.Color]::FromArgb(46, 42, 76)    # 色调按钮底
    $accentTintHover = [System.Drawing.Color]::FromArgb(58, 53, 94)
    $accentBorder    = [System.Drawing.Color]::FromArgb(92, 76, 152)
    $dangerText      = [System.Drawing.Color]::FromArgb(243, 139, 168)
    $dangerTint      = [System.Drawing.Color]::FromArgb(64, 40, 58)    # 危险色调底
    $dangerTintHover = [System.Drawing.Color]::FromArgb(82, 50, 72)
    $dangerBorder    = [System.Drawing.Color]::FromArgb(120, 74, 96)
    $textColor       = [System.Drawing.Color]::FromArgb(220, 220, 235)
    $mutedColor      = [System.Drawing.Color]::FromArgb(147, 147, 170)
    $green           = [System.Drawing.Color]::FromArgb(166, 227, 161)
    $uiFont = New-Object System.Drawing.Font('Microsoft YaHei UI', 10)
    $uiFontBold = New-Object System.Drawing.Font('Microsoft YaHei UI', 10, [System.Drawing.FontStyle]::Bold)
    $titleFont = New-Object System.Drawing.Font('Microsoft YaHei UI', 15, [System.Drawing.FontStyle]::Bold)
    $subtitleFont = New-Object System.Drawing.Font('Microsoft YaHei UI', 9)

    # ---- DPI 测量：像素尺寸随系统缩放；窗口超屏时钳制 ----
    $dpiG = [System.Drawing.Graphics]::FromHwnd([IntPtr]::Zero)
    $script:GuiScale = [Math]::Max(1.0, $dpiG.DpiX / 96.0)
    $dpiG.Dispose()
    $waArea = [System.Windows.Forms.Screen]::PrimaryScreen.WorkingArea
    $fw = [Math]::Min((Get-GuiPx 990), ($waArea.Width - 20))
    $fh = [Math]::Min((Get-GuiPx 640), ($waArea.Height - 20))

    # 按钮等事件处理器抛异常时，记录到日志区而不是弹系统错误对话框（必须建窗口句柄前设置）
    [System.Windows.Forms.Application]::SetUnhandledExceptionMode([System.Windows.Forms.UnhandledExceptionMode]::CatchException)
    [System.Windows.Forms.Application]::add_ThreadException({
        param($s, $e)
        Write-Host "  [X] 操作失败：$($e.Exception.Message)" -ForegroundColor Red
        if ($e.Exception.InnerException) {
            Write-Host "      内部异常：$($e.Exception.InnerException.Message)" -ForegroundColor DarkGray
        }
    })

    $form = New-Object System.Windows.Forms.Form
    $form.Text = $script:AppTitle
    $form.Size = New-Object System.Drawing.Size($fw, $fh)
    $form.MinimumSize = New-Object System.Drawing.Size((Get-GuiPx 900), (Get-GuiPx 480))
    $form.StartPosition = 'CenterScreen'
    # 窗口/任务栏图标：project-config.json 的 icon（相对本目录，缺省 dev-manager.ico），逐级回退保证总能找到
    $iconRel = 'dev-manager.ico'
    if ($script:ProjectInfo.PSObject.Properties['icon'] -and $script:ProjectInfo.icon) { $iconRel = [string]$script:ProjectInfo.icon }
    $iconPath = if ([System.IO.Path]::IsPathRooted($iconRel)) { $iconRel } else { Join-Path $ScriptDir $iconRel }
    if (-not (Test-Path $iconPath)) { $iconPath = Join-Path $ProjectRoot (Join-Path 'tool\dev-launcher' $iconRel) }
    if (-not (Test-Path $iconPath)) { $iconPath = Join-Path $ScriptDir 'dev-manager.ico' }
    if (-not (Test-Path $iconPath)) { $iconPath = Join-Path $ProjectRoot 'tool\dev-launcher\dev-manager.ico' }
    $form.ShowIcon = $false
    if (Test-Path $iconPath) {
        try {
            $form.Icon = New-Object System.Drawing.Icon($iconPath)
            $form.ShowIcon = $true
        } catch {
            # 图标损坏不应阻断整个 GUI 启动
        }
    }
    $form.BackColor = $bg
    $form.ForeColor = $textColor
    $form.Font = $uiFont
    $form.Padding = New-Object System.Windows.Forms.Padding(0)
    Set-DarkTitleBar $form

    $output = New-Object System.Windows.Forms.RichTextBox
    $output.Dock = 'Fill'
    $output.ReadOnly = $true
    $output.Font = New-Object System.Drawing.Font('Cascadia Mono', 10.5)
    $output.BackColor = [System.Drawing.Color]::FromArgb(17, 17, 27)
    $output.ForeColor = [System.Drawing.Color]::FromArgb(205, 214, 244)
    $output.BorderStyle = 'None'
    $script:UiOutput = $output

    # 清屏：浮动在日志区右下角的小按钮（不属于顶部按钮区）
    $script:BtnClearLog = New-Object System.Windows.Forms.Button
    $script:BtnClearLog.Text = '清屏'
    $script:BtnClearLog.Size = New-Object System.Drawing.Size((Get-GuiPx 58), (Get-GuiPx 26))
    $script:BtnClearLog.FlatStyle = 'Flat'
    $script:BtnClearLog.FlatAppearance.BorderSize = 1
    $script:BtnClearLog.FlatAppearance.BorderColor = [System.Drawing.Color]::FromArgb(72, 72, 108)
    $script:BtnClearLog.FlatAppearance.MouseOverBackColor = [System.Drawing.Color]::FromArgb(45, 45, 74)
    $script:BtnClearLog.UseVisualStyleBackColor = $false
    $script:BtnClearLog.BackColor = [System.Drawing.Color]::FromArgb(30, 30, 48)
    $script:BtnClearLog.ForeColor = [System.Drawing.Color]::FromArgb(147, 147, 170)
    $script:BtnClearLog.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9)
    $script:BtnClearLog.Cursor = 'Hand'
    $output.Controls.Add($script:BtnClearLog)
    # 日志区尺寸变化时（首次布局/窗口缩放）把按钮钉在右下角
    $output.Add_Resize({
        $b = $script:BtnClearLog
        if ($b) {
            $b.Location = New-Object System.Drawing.Point(
                ($script:UiOutput.ClientSize.Width - $b.Width - (Get-GuiPx 12)),
                ($script:UiOutput.ClientSize.Height - $b.Height - (Get-GuiPx 8)))
        }
    })
    $script:BtnClearLog.Add_Click({
        $script:UiOutput.Clear()
        Write-Host '  [OK] 日志已清屏' -ForegroundColor Green
    })

    $listPanel = New-Object System.Windows.Forms.Panel
    $listPanel.Dock = 'Left'
    $listPanel.Width = Get-GuiPx 400
    $listPanel.BackColor = $panelBg
    $listPanel.Padding = New-Object System.Windows.Forms.Padding((Get-GuiPx 12), (Get-GuiPx 10), (Get-GuiPx 8), (Get-GuiPx 10))
    $listLabel = New-Object System.Windows.Forms.Label
    $listLabel.Dock = 'Top'
    $listLabel.Text = '  服务列表（单击勾选）'
    $listLabel.Height = Get-GuiPx 36
    $listLabel.BackColor = $panelBg
    $listLabel.ForeColor = $accent
    $listLabel.Font = $uiFontBold
    $listLabel.TextAlign = 'MiddleLeft'
    $listLabel.Padding = New-Object System.Windows.Forms.Padding((Get-GuiPx 6), 0, 0, 0)
    $list = New-Object System.Windows.Forms.ListBox
    $list.Dock = 'Fill'
    $list.DrawMode = 'OwnerDrawFixed'
    $list.SelectionMode = 'One'
    $list.BackColor = $panelBg
    $list.ForeColor = $textColor
    $list.BorderStyle = 'None'
    $list.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 10.5)
    $list.ItemHeight = Get-GuiPx 34
    $list.IntegralHeight = $false
    $script:CheckedStates = New-Object 'System.Collections.Generic.HashSet[int]'
    $list.Add_DrawItem({
        param($s, $e)
        if ($e.Index -lt 0 -or $e.Index -ge $s.Items.Count) { return }
        $g = $e.Graphics
        $g.SmoothingMode = 'AntiAlias'
        $it = $s.Items[$e.Index]
        $sel = (($e.State -band [System.Windows.Forms.DrawItemState]::Selected) -ne 0)
        $rowBg = if ($sel) { [System.Drawing.Color]::FromArgb(49, 49, 78) } else { [System.Drawing.Color]::FromArgb(30, 30, 48) }
        $bgBrush = New-Object System.Drawing.SolidBrush($rowBg)
        $g.FillRectangle($bgBrush, $e.Bounds)
        $bgBrush.Dispose()
        if ($sel) {
            $barBrush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(137, 110, 255))
            $g.FillRectangle($barBrush, $e.Bounds.X, $e.Bounds.Y, (Get-GuiPx 3), $e.Bounds.Height)
            $barBrush.Dispose()
        }
        $box = Get-GuiPx 18
        $bx = $e.Bounds.X + (Get-GuiPx 8)
        $by = $e.Bounds.Y + [int](($e.Bounds.Height - $box) / 2)
        if ($script:CheckedStates.Contains($e.Index)) {
            $path = New-RoundedRectPath $bx $by $box $box (Get-GuiPx 3)
            $chkBrush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(137, 110, 255))
            $g.FillPath($chkBrush, $path)
            $chkBrush.Dispose()
            $path.Dispose()
            $chkPen = New-Object System.Drawing.Pen([System.Drawing.Color]::White, (Get-GuiPx 2))
            $pts = @(
                (New-Object System.Drawing.Point(($bx + (Get-GuiPx 4)), ($by + (Get-GuiPx 9)))),
                (New-Object System.Drawing.Point(($bx + (Get-GuiPx 8)), ($by + (Get-GuiPx 13)))),
                (New-Object System.Drawing.Point(($bx + (Get-GuiPx 14)), ($by + (Get-GuiPx 4))))
            )
            $g.DrawLines($chkPen, $pts)
            $chkPen.Dispose()
        } else {
            $path = New-RoundedRectPath $bx $by $box $box (Get-GuiPx 3)
            $boxPen = New-Object System.Drawing.Pen([System.Drawing.Color]::FromArgb(120, 120, 160), 1.6)
            $g.DrawPath($boxPen, $path)
            $boxPen.Dispose()
            $path.Dispose()
        }
        $main = "{0}  ·  {1}" -f $it.Name, $it.Port
        $mainSize = [System.Windows.Forms.TextRenderer]::MeasureText($g, $main, $s.Font)
        $textY = $e.Bounds.Y + [int](($e.Bounds.Height - $mainSize.Height) / 2)
        $textX = $bx + $box + (Get-GuiPx 10)
        [System.Windows.Forms.TextRenderer]::DrawText($g, $main, $s.Font, (New-Object System.Drawing.Point($textX, $textY)), [System.Drawing.Color]::FromArgb(220, 220, 235))
        # 状态圆点 + 文字（运行中=绿 / 空闲=灰）
        $dotColor = if ($it.State -eq '运行中') { [System.Drawing.Color]::FromArgb(166, 227, 161) } else { [System.Drawing.Color]::FromArgb(110, 110, 135) }
        $dotSize = Get-GuiPx 8
        $dotX = $textX + $mainSize.Width + (Get-GuiPx 10)
        $dotY = $e.Bounds.Y + [int](($e.Bounds.Height - $dotSize) / 2)
        $dotBrush = New-Object System.Drawing.SolidBrush($dotColor)
        $g.FillEllipse($dotBrush, $dotX, $dotY, $dotSize, $dotSize)
        $dotBrush.Dispose()
        [System.Windows.Forms.TextRenderer]::DrawText($g, $it.State, $s.Font, (New-Object System.Drawing.Point(($dotX + $dotSize + (Get-GuiPx 6)), $textY)), $dotColor)
    })
    $list.Add_MouseDown({
        param($s, $e)
        $i = $s.IndexFromPoint($e.Location)
        if ($i -ge 0 -and $i -lt $s.Items.Count) {
            if ($e.Clicks -ge 2) {
                # 双击行：撤销这次双击产生的勾选变动，用默认浏览器打开该服务站点（隐式快捷入口，不影响单击勾选）
                if ($script:CheckedStates.Contains($i)) { [void]$script:CheckedStates.Remove($i) }
                $s.Invalidate($s.GetItemRectangle($i))
                Update-CheckedButtonStates
                $c = Read-Config
                if ($i -lt $c.services.Count) {
                    $svc = $c.services[$i]
                    $url = "http://localhost:$($svc.port)"
                    try { Start-Process $url; Append-UiLine "  [OK] 已在浏览器打开 $($svc.name)：$url" 'Green' }
                    catch { Append-UiLine "  [X] 打开失败：$($_.Exception.Message)" 'Red' }
                }
                return
            }
            if ($script:CheckedStates.Contains($i)) { [void]$script:CheckedStates.Remove($i) } else { [void]$script:CheckedStates.Add($i) }
            $s.Invalidate($s.GetItemRectangle($i))
            Update-CheckedButtonStates
        }
    })
    $list.Add_KeyDown({
        param($s, $e)
        if ($e.KeyCode -eq [System.Windows.Forms.Keys]::Space -and $s.SelectedIndex -ge 0) {
            $i = $s.SelectedIndex
            if ($script:CheckedStates.Contains($i)) { [void]$script:CheckedStates.Remove($i) } else { [void]$script:CheckedStates.Add($i) }
            $s.Invalidate($s.GetItemRectangle($i))
            Update-CheckedButtonStates
            $e.SuppressKeyPress = $true
        }
    })
    $listPanel.Controls.Add($list)

    # 快速访问：sites-config.json 中 favorite=true 的前 4 条，常驻服务列表底部；
    # 与子站导航弹窗共用数据源，弹窗编辑/重载后通过 Refresh-QuickAccess 同步
    $quickLabel = New-Object System.Windows.Forms.Label
    $quickLabel.Dock = 'Top'
    $quickLabel.Text = '  快速访问'
    $quickLabel.Height = Get-GuiPx 30
    $quickLabel.BackColor = $panelBg
    $quickLabel.ForeColor = $accent
    $quickLabel.Font = $uiFontBold
    $quickLabel.TextAlign = 'MiddleLeft'
    $quickLabel.Padding = New-Object System.Windows.Forms.Padding((Get-GuiPx 6), 0, 0, 0)
    $quickFlow = New-Object System.Windows.Forms.FlowLayoutPanel
    $quickFlow.Dock = 'Fill'
    $quickFlow.FlowDirection = 'TopDown'
    $quickFlow.WrapContents = $false
    $quickFlow.BackColor = $panelBg
    $quickTip = New-Object System.Windows.Forms.ToolTip
    function Refresh-QuickAccess {
        $quickFlow.Controls.Clear()
        $favs = @(Get-FavoriteSites)
        foreach ($st in $favs) {
            $ll = New-Object System.Windows.Forms.LinkLabel
            $ll.Text = "{0}   {1}" -f $st.name, $st.url
            $ll.AutoSize = $true
            $ll.LinkArea = New-Object System.Windows.Forms.LinkArea(0, ([string]$st.name).Length)
            $ll.LinkColor = $accent
            $ll.ActiveLinkColor = $accentHover
            $ll.ForeColor = [System.Drawing.Color]::FromArgb(125, 125, 152)
            $ll.LinkBehavior = 'HoverUnderline'
            $ll.Cursor = 'Hand'
            $ll.Margin = New-Object System.Windows.Forms.Padding((Get-GuiPx 8), (Get-GuiPx 3), 0, 0)
            $ll.Tag = [string]$st.url
            $ll.Add_Click({ Start-Process ([string]$this.Tag) })
            $quickTip.SetToolTip($ll, "打开 $([string]$st.url)")
            $quickFlow.Controls.Add($ll)
        }
        if ($favs.Count -eq 0) {
            $hint = New-Object System.Windows.Forms.Label
            $hint.Text = '  （sites-config.json 中无 favorite=true 的站点）'
            $hint.AutoSize = $true
            $hint.ForeColor = [System.Drawing.Color]::FromArgb(110, 110, 135)
            $hint.Margin = New-Object System.Windows.Forms.Padding((Get-GuiPx 8), (Get-GuiPx 3), 0, 0)
            $quickFlow.Controls.Add($hint)
        }
        $quickPanel.Height = (Get-GuiPx 30) + (Get-GuiPx ([Math]::Max($favs.Count, 1) * 24)) + (Get-GuiPx 8)
    }
    $quickPanel = New-Object System.Windows.Forms.Panel
    $quickPanel.Dock = 'Bottom'
    $quickPanel.BackColor = $panelBg
    $quickPanel.Height = Get-GuiPx (30 + (4 * 24) + 8)
    $quickPanel.Controls.Add($quickFlow)
    $quickPanel.Controls.Add($quickLabel)
    Refresh-QuickAccess
    $listPanel.Controls.Add($quickPanel)
    $listPanel.Controls.Add($listLabel)

    # 头部高度：固定两行紧凑工具栏（分组：服务 / 构建 / 工具 / 系统）
    # 按钮保留「中文主行 + 英文简写副行」，但宽度按文字实测自适应（不再固定 124x44），不再随按钮数量膨胀成 3~4 行
    $script:GuiBtnH = Get-GuiPx 40
    $script:GuiRowH = $script:GuiBtnH + (Get-GuiPx 6)
    $script:GuiToolbarH = (Get-GuiPx 5) + ($script:GuiRowH * 2) + (Get-GuiPx 5)

    $topPanel = New-Object System.Windows.Forms.Panel
    $topPanel.Dock = 'Top'
    $topPanel.Height = (Get-GuiPx 40) + (Get-GuiPx 24) + 2 + $script:GuiToolbarH
    $topPanel.BackColor = $panelBg
    $topPanel.Padding = New-Object System.Windows.Forms.Padding((Get-GuiPx 4))
    $titleLabel = New-Object System.Windows.Forms.Label
    $titleLabel.Dock = 'Top'
    $titleLabel.Height = Get-GuiPx 40
    $titleLabel.Text = "$($script:ProjectName)  开发管理器"
    $titleLabel.BackColor = $panelBg
    $titleLabel.ForeColor = [System.Drawing.Color]::White
    $titleLabel.Font = $titleFont
    $titleLabel.TextAlign = 'MiddleLeft'
    $titleLabel.Padding = New-Object System.Windows.Forms.Padding((Get-GuiPx 18), (Get-GuiPx 4), 0, 0)
    $subtitleLabel = New-Object System.Windows.Forms.Label
    $subtitleLabel.Dock = 'Top'
    $subtitleLabel.Height = Get-GuiPx 24
    $subtitleLabel.Text = '本地开发服务编排  ·  Dev Launcher'
    $subtitleLabel.BackColor = $panelBg
    $subtitleLabel.ForeColor = $mutedColor
    $subtitleLabel.Font = $subtitleFont
    $subtitleLabel.TextAlign = 'MiddleLeft'
    $subtitleLabel.Padding = New-Object System.Windows.Forms.Padding((Get-GuiPx 20), 0, 0, (Get-GuiPx 6))

    $titleAccent = New-Object System.Windows.Forms.Panel
    $titleAccent.Dock = 'Top'
    $titleAccent.Height = 2
    $titleAccent.BackColor = $accent

    # 两行固定排版：每行拆成「左列 / 右列」两列 FlowLayoutPanel（左列 = 服务 / 工具，右列 = 构建 / 系统）
    # 左列宽度统一取两行左列内容宽度的较大值（见下方对齐代码），右列起始 x 上下一致 —— 分组天然对齐
    # 行高按「按钮高 + 上下各 3px」预留；按钮宽度由 Add-GuiButton 按两行文字实测
    $buttonPanel = New-Object System.Windows.Forms.Panel
    $buttonPanel.Dock = 'Fill'
    $buttonPanel.BackColor = $panelBg
    $buttonPanel.Padding = New-Object System.Windows.Forms.Padding((Get-GuiPx 6), 0, (Get-GuiPx 6), 0)
    $script:GuiRow1 = New-Object System.Windows.Forms.Panel
    $script:GuiRow2 = New-Object System.Windows.Forms.Panel
    foreach ($rp in @($script:GuiRow1, $script:GuiRow2)) {
        $rp.Dock = 'Top'
        $rp.Height = $script:GuiRowH
        $rp.BackColor = $panelBg
        $rp.Margin = New-Object System.Windows.Forms.Padding(0)
        $rp.Padding = New-Object System.Windows.Forms.Padding(0)
    }
    $script:GuiRow1L = New-Object System.Windows.Forms.FlowLayoutPanel
    $script:GuiRow1R = New-Object System.Windows.Forms.FlowLayoutPanel
    $script:GuiRow2L = New-Object System.Windows.Forms.FlowLayoutPanel
    $script:GuiRow2R = New-Object System.Windows.Forms.FlowLayoutPanel
    foreach ($fl in @($script:GuiRow1L, $script:GuiRow1R, $script:GuiRow2L, $script:GuiRow2R)) {
        $fl.Height = $script:GuiRowH
        $fl.WrapContents = $false
        $fl.AutoScroll = $false
        $fl.BackColor = $panelBg
        $fl.Margin = New-Object System.Windows.Forms.Padding(0)
        $fl.Padding = New-Object System.Windows.Forms.Padding(0)
    }
    $script:GuiRow1L.Dock = 'Left'
    $script:GuiRow2L.Dock = 'Left'
    $script:GuiRow1R.Dock = 'Fill'
    $script:GuiRow2R.Dock = 'Fill'
    # Dock 布局：Fill 先加、Left 后加，Left 先占据左边缘
    $script:GuiRow1.Controls.Add($script:GuiRow1R)
    $script:GuiRow1.Controls.Add($script:GuiRow1L)
    $script:GuiRow2.Controls.Add($script:GuiRow2R)
    $script:GuiRow2.Controls.Add($script:GuiRow2L)
    # Dock 布局逆序生效：先加 Row2 再加 Row1，Row1 落在上方
    $buttonPanel.Controls.Add($script:GuiRow2)
    $buttonPanel.Controls.Add($script:GuiRow1)
    $script:CurBtnRow = $script:GuiRow1L
    $topPanel.Controls.Add($buttonPanel)
    $topPanel.Controls.Add($titleAccent)
    $topPanel.Controls.Add($subtitleLabel)
    $topPanel.Controls.Add($titleLabel)

    # 使用说明链接：标题行右下角（副标题行右端），点击打开外部 md 文档（project-config.json 的 usageDoc → usage.md → README.md）
    if ($script:UsageDocPath) {
        $script:UsageLink = New-Object System.Windows.Forms.LinkLabel
        $script:UsageLink.Text = '使用说明'
        $script:UsageLink.AutoSize = $true
        $script:UsageLink.LinkBehavior = 'HoverUnderline'
        $script:UsageLink.LinkColor = [System.Drawing.Color]::FromArgb(137, 110, 255)
        $script:UsageLink.ActiveLinkColor = [System.Drawing.Color]::White
        $script:UsageLink.BackColor = $panelBg
        $script:UsageLink.Font = $subtitleFont
        $script:UsageLink.Cursor = 'Hand'
        $script:UsageLink.Add_Click({ Show-UsageDialog $form })
        $topPanel.Controls.Add($script:UsageLink)
        $script:UsageLink.BringToFront()
        $script:UsageTopPanel = $topPanel
        $topPanel.Add_Resize({ Set-UsageLinkPos })
        # 窗体显示完成后再定位一次：AutoSize 后的实际高度此时才稳定
        $form.Add_Shown({ Set-UsageLinkPos })
        Set-UsageLinkPos
    }

    # 按钮区（顶部工具栏）与下方内容区之间的分隔条：1px 强调色高光线 + 2px 深色阴影，明确划分两块区域
    $toolbarDivider = New-Object System.Windows.Forms.Panel
    $toolbarDivider.Dock = 'Top'
    $toolbarDivider.Height = Get-GuiPx 4
    $toolbarDivider.BackColor = $bg
    $toolbarDivider.Add_Paint({
        param($s, $e)
        $g = $e.Graphics
        $w = $s.Width
        $line = New-Object System.Drawing.Pen([System.Drawing.Color]::FromArgb(112, 96, 226), 1)
        $g.DrawLine($line, 0, 0, ($w - 1), 0)
        $line.Dispose()
        $sh = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(15, 15, 25))
        $g.FillRectangle($sh, 0, 1, $w, ($s.Height - 1))
        $sh.Dispose()
    })

    # 左右分区之间的发丝分隔线
    $divider = New-Object System.Windows.Forms.Panel
    $divider.Dock = 'Right'
    $divider.Width = 1
    $divider.BackColor = $hairline

    $statusAccent = New-Object System.Windows.Forms.Panel
    $statusAccent.Dock = 'Bottom'
    $statusAccent.Height = 1
    $statusAccent.BackColor = $hairline

    $status = New-Object System.Windows.Forms.Label
    $status.Dock = 'Bottom'
    $status.Height = Get-GuiPx 32
    $status.Text = "  启动模式：$mode  |  快捷键：Q 退出 · X 退出并停服务 · S 子站导航  |  配置：$ConfigPath"
    $status.TextAlign = 'MiddleLeft'
    $status.AutoEllipsis = $true
    $status.BackColor = [System.Drawing.Color]::FromArgb(26, 26, 41)
    $status.ForeColor = $mutedColor
    $status.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5)
    $status.Padding = New-Object System.Windows.Forms.Padding((Get-GuiPx 12), 0, 0, 0)

    # Dock 布局按添加顺序的逆序生效：status(Bottom) -> statusAccent -> topPanel -> listPanel -> divider(Right) -> output(Fill)
    $form.Controls.Add($output)
    $form.Controls.Add($divider)
    $form.Controls.Add($listPanel)
    $form.Controls.Add($toolbarDivider)
    $form.Controls.Add($topPanel)
    $form.Controls.Add($statusAccent)
    $form.Controls.Add($status)

    # 变体说明：
    #   primary = 实心强调色、无边框（唯一主操作）
    #   tonal   = 强调色调底 + 圆角描边（次级操作）
    #   danger  = 危险色调底 + 圆角描边（停止类，避免大块实心红）
    #   neutral = 中性表面、无描边（常规操作）
    #   ghost   = 低对比描边（低频/破坏性确认操作）
    # 工具栏按钮：中文主行 + 英文简写副行（如 启动选中 / Start），宽度按两行实测较大者 + 左右内边距自适应，高度统一 40px
    function Add-GuiButton([string]$text, [string]$variant, [scriptblock]$action) {
        $parts = $text -split "`n", 2
        $btn = New-Object RskyCMS.UiButton
        $btn.Text = $parts[0]
        if ($parts.Count -gt 1) { $btn.SubText = $parts[1].Trim() }
        $btn.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9, [System.Drawing.FontStyle]::Bold)
        $mainW = [System.Windows.Forms.TextRenderer]::MeasureText($btn.Text, $btn.Font).Width
        $subW = 0
        if ($btn.SubText) {
            # 副行字号与 UiButton.OnPaint 一致（Font.Size * 0.78）
            $subFont = New-Object System.Drawing.Font($btn.Font.FontFamily, ($btn.Font.Size * 0.78), [System.Drawing.FontStyle]::Regular)
            $subW = [System.Windows.Forms.TextRenderer]::MeasureText($btn.SubText, $subFont).Width
            $subFont.Dispose()
        }
        $btn.Size = New-Object System.Drawing.Size([Math]::Max((Get-GuiPx 56), ([Math]::Max($mainW, $subW) + (Get-GuiPx 12))), $script:GuiBtnH)
        $btn.Margin = New-Object System.Windows.Forms.Padding((Get-GuiPx 2), (Get-GuiPx 3), (Get-GuiPx 2), (Get-GuiPx 3))
        $btn.CornerRadius = Get-GuiPx 5
        switch ($variant) {
            'primary' {
                $btn.BackColor = $accent
                $btn.HoverColor = $accentHover
                $btn.PressColor = $accentHover
                $btn.BorderColor = $accent
                $btn.BorderWidth = 0
                $btn.MainTextColor = [System.Drawing.Color]::White
                $btn.SubTextColor = [System.Drawing.Color]::FromArgb(222, 217, 255)
            }
            'tonal' {
                $btn.BackColor = $accentTint
                $btn.HoverColor = $accentTintHover
                $btn.PressColor = $accentTintHover
                $btn.BorderColor = $accentBorder
                $btn.BorderWidth = 1
                $btn.MainTextColor = $accentText
                $btn.SubTextColor = [System.Drawing.Color]::FromArgb(150, 138, 210)
            }
            'danger' {
                $btn.BackColor = $dangerTint
                $btn.HoverColor = $dangerTintHover
                $btn.PressColor = $dangerTintHover
                $btn.BorderColor = $dangerBorder
                $btn.BorderWidth = 1
                $btn.MainTextColor = $dangerText
                $btn.SubTextColor = [System.Drawing.Color]::FromArgb(205, 130, 152)
            }
            'ghost' {
                $btn.BackColor = $panelBg
                $btn.HoverColor = $surface
                $btn.PressColor = $surfaceHover
                $btn.BorderColor = [System.Drawing.Color]::FromArgb(58, 58, 88)
                $btn.BorderWidth = 1
                $btn.MainTextColor = $mutedColor
                $btn.SubTextColor = [System.Drawing.Color]::FromArgb(110, 110, 140)
            }
            default { # neutral
                $btn.BackColor = $surface
                $btn.HoverColor = $surfaceHover
                $btn.PressColor = $surfaceDown
                $btn.BorderColor = [System.Drawing.Color]::FromArgb(58, 58, 88)
                $btn.BorderWidth = 0
                $btn.MainTextColor = $textColor
                $btn.SubTextColor = [System.Drawing.Color]::FromArgb(140, 140, 168)
            }
        }
        $btn.Add_Click($action)
        if (-not $script:CurBtnRow) { $script:CurBtnRow = $script:GuiRow1L }
        $script:CurBtnRow.Controls.Add($btn)
        return $btn
    }

    # 工具栏分组标题：小号主色标题 + 紧跟一枚「!」圆形图标；悬停图标时用 ToolTip 显示分组说明
    $script:GroupTips = @()
    $script:GroupIconColor = [System.Drawing.Color]::FromArgb(128, 132, 170)
    $script:GroupIconHover = [System.Drawing.Color]::FromArgb(150, 160, 250)
    function Add-GuiGroupLabel([string]$text, [string]$desc = '', [string]$tip = '') {
        $lbl = New-Object System.Windows.Forms.Label
        $lbl.Text = $text
        $lbl.AutoSize = $true
        $lbl.ForeColor = $accent
        $lbl.BackColor = $panelBg
        $lbl.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 8.5, [System.Drawing.FontStyle]::Bold)
        $lbl.Margin = New-Object System.Windows.Forms.Padding((Get-GuiPx 10), (Get-GuiPx 15), (Get-GuiPx 0), 0)
        $script:CurBtnRow.Controls.Add($lbl)
        $iconLbl = $null
        if ($desc) {
            $iconLbl = New-Object System.Windows.Forms.Label
            $iconLbl.Text = ''
            $iconLbl.Size = New-Object System.Drawing.Size((Get-GuiPx 15), (Get-GuiPx 15))
            $iconLbl.BackColor = $panelBg
            $iconLbl.ForeColor = $script:GroupIconColor
            $iconLbl.Margin = New-Object System.Windows.Forms.Padding((Get-GuiPx 4), (Get-GuiPx 17), (Get-GuiPx 2), 0)
            $iconLbl.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 7.5, [System.Drawing.FontStyle]::Bold)
            $iconLbl.Cursor = 'Hand'
            # 自绘「!」圆形图标（ⓘ 类字符在小字号下会渲染成方块，改用 GDI 画）
            $iconLbl.Add_Paint({
                param($s, $e)
                $g = $e.Graphics
                $g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
                $pen = New-Object System.Drawing.Pen($s.ForeColor, 1)
                $g.DrawEllipse($pen, 0.5, 0.5, ($s.Width - 2.5), ($s.Height - 2.5))
                $pen.Dispose()
                $sf = New-Object System.Drawing.StringFormat
                $sf.Alignment = [System.Drawing.StringAlignment]::Center
                $sf.LineAlignment = [System.Drawing.StringAlignment]::Center
                $brush = New-Object System.Drawing.SolidBrush($s.ForeColor)
                $g.DrawString('!', $s.Font, $brush, (New-Object System.Drawing.RectangleF(0, 0, $s.Width, ($s.Height + 1))), $sf)
                $brush.Dispose()
                $sf.Dispose()
            })
            $iconLbl.Add_MouseEnter({ param($s, $e) $s.ForeColor = $script:GroupIconHover })
            $iconLbl.Add_MouseLeave({ param($s, $e) $s.ForeColor = $script:GroupIconColor })
            $script:CurBtnRow.Controls.Add($iconLbl)
        }
        $script:GroupTips += [pscustomobject]@{ Label = $lbl; Icon = $iconLbl; Tip = $(if ($tip) { $tip } else { $desc }) }
        return $lbl
    }

    # 组间发丝分隔线：1px 竖线，与按钮等高居中
    function Add-GuiSeparator {
        $sep = New-Object System.Windows.Forms.Panel
        $sep.Size = New-Object System.Drawing.Size(1, (Get-GuiPx 18))
        $sep.Margin = New-Object System.Windows.Forms.Padding((Get-GuiPx 7), (Get-GuiPx 14), (Get-GuiPx 7), 0)
        $sep.BackColor = [System.Drawing.Color]::FromArgb(58, 58, 88)
        $script:CurBtnRow.Controls.Add($sep)
    }

    function Get-CheckedIndices {
        $idx = @()
        foreach ($k in $script:CheckedStates) { if ($k -ge 0 -and $k -lt $list.Items.Count) { $idx += $k } }
        if ($idx.Count -eq 0 -and $list.SelectedIndex -ge 0) { $idx = @($list.SelectedIndex) }
        return $idx
    }

    # 勾选联动：无勾选时置灰所有依赖勾选的按钮，有勾选时恢复
    function Update-CheckedButtonStates {
        $has = @(Get-CheckedIndices).Count -gt 0
        foreach ($b in $script:BtnCheckDeps) {
            if ($b -and -not $b.IsDisposed -and $b.Enabled -ne $has) { $b.Enabled = $has }
        }
    }

    function Refresh-ServiceList([int[]]$checkedOverride = $null) {
        if ($null -ne $checkedOverride) { $script:CheckedStates.Clear() }
        # 只恢复显式勾选；不用 Get-CheckedIndices（它会在无勾选时回退到 SelectedIndex，
        # 导致键盘选中或双击撤销勾选后被轮询重新勾上）
        $checked = if ($null -ne $checkedOverride) { @($checkedOverride) } else { @($script:CheckedStates) }
        # 每次都读当前配置：外部改过 dev-config.json 后列表不会停留在启动时的旧快照
        $cfgNow = Read-Config

        # 一次 netstat 取样所有监听端口，避免每个服务各起一个进程
        $listening = Get-ListeningPortMap
        $desired = @()
        for ($i = 0; $i -lt $cfgNow.services.Count; $i++) {
            $svc = $cfgNow.services[$i]
            $state = if ($listening.ContainsKey([string]$svc.port)) { '运行中' } else { '空闲' }
            $desired += $state
        }

        $sameShape = $list.Items.Count -eq $cfgNow.services.Count
        if ($sameShape) {
            for ($i = 0; $i -lt $cfgNow.services.Count; $i++) {
                $it = $list.Items[$i]
                if ($it.Name -ne $cfgNow.services[$i].name -or [int]$it.Port -ne [int]$cfgNow.services[$i].port) { $sameShape = $false; break }
            }
        }

        if ($sameShape) {
            # 就地更新：只改真正变化的行，并对这些行单独 Invalidate。
            # 自绘 ListBox 不会感知 pscustomobject 属性变化，EndUpdate 不触发重绘，
            # 缺少 Invalidate 会导致状态数据已变但画面停留在旧值（2026-12-20 修复）。
            $changedIdx = @()
            for ($i = 0; $i -lt $cfgNow.services.Count; $i++) {
                if ($list.Items[$i].State -ne $desired[$i]) { $changedIdx += $i }
            }
            if ($changedIdx.Count -gt 0) {
                foreach ($i in $changedIdx) { $list.Items[$i].State = $desired[$i] }
                foreach ($i in $changedIdx) {
                    try { $list.Invalidate($list.GetItemRectangle($i)) } catch { $list.Invalidate() }
                }
            }
        } else {
            # 服务配置变化才重建列表
            $list.BeginUpdate()
            try {
                $list.Items.Clear()
                for ($i = 0; $i -lt $cfgNow.services.Count; $i++) {
                    $svc = $cfgNow.services[$i]
                    [void]$list.Items.Add([pscustomobject]@{ Name = $svc.name; Port = $svc.port; State = $desired[$i] })
                }
            } finally { $list.EndUpdate() }
        }

        foreach ($i in $checked) { if ($i -ge 0 -and $i -lt $list.Items.Count) { [void]$script:CheckedStates.Add($i) } }
        Update-CheckedButtonStates
    }

    # 启动/停止后子进程监听端口需要时间（hidden 模式尤甚），日志的 [OK] 只表示进程已拉起。
    # 用短时轮询纠正状态显示，避免按钮处阻塞 UI；轮询 6 秒后自动停止。
    function Schedule-StateRefresh {
        if ($form.IsDisposed) { return }
        Refresh-ServiceList
        if (-not $script:StateRefreshTimer) {
            $script:StateRefreshTimer = New-Object System.Windows.Forms.Timer
            $script:StateRefreshTimer.Interval = 500
            $script:StateRefreshTimer.Add_Tick({
                $timer = $script:StateRefreshTimer
                if (-not $timer -or $form.IsDisposed) { if ($timer) { $timer.Stop() }; return }
                $script:StateRefreshTicks++
                Refresh-ServiceList
                if ($script:StateRefreshTicks -ge 12) { $timer.Stop() }
            })
        }
        if (-not $script:StateRefreshTimer.Enabled) {
            $script:StateRefreshTicks = 0
            $script:StateRefreshTimer.Start()
        }
    }

    function Write-PendingOutput {
        foreach ($p in @($script:PendingOutput)) { Add-UiText $p.Text $p.Color | Out-Null }
        $script:PendingOutput = @()
    }

    function Append-UiLine($text, $color) {
        Add-UiText ($text + "`r`n") $color | Out-Null
    }

    # 依赖勾选状态的按钮：无勾选时自动置灰（Update-CheckedButtonStates 联动）
    $script:BtnCheckDeps = @()

    # ---------- 工具栏第一行左列：服务（高频操作） ----------
    $script:CurBtnRow = $script:GuiRow1L
    $null = Add-GuiGroupLabel '服务' '启停服务' '启动 / 停止 / 重启开发服务'
    $script:BtnCheckDeps += Add-GuiButton "启动选中`nStart" 'primary' {
        $c = Read-Config
        $script:ManagedPorts = @($c.services | ForEach-Object { [int]$_.port }); Update-CloseGuardPorts
        $idx = @(Get-CheckedIndices)
        if ($idx.Count -eq 0) { Write-Host '  [-] 未勾选任何服务' -ForegroundColor DarkYellow; return }
        Start-DevServices $c @($idx | ForEach-Object { $c.services[$_] }) (Get-LaunchMode $c)
        Schedule-StateRefresh
    }

    $null = Add-GuiButton "启动全部`nStart All" 'tonal' {
        $c = Read-Config
        $script:ManagedPorts = @($c.services | ForEach-Object { [int]$_.port }); Update-CloseGuardPorts
        Start-DevServices $c @($c.services) (Get-LaunchMode $c)
        Schedule-StateRefresh
    }

    $script:BtnCheckDeps += Add-GuiButton "重启选中`nRestart" 'tonal' {
        $c = Read-Config
        $script:ManagedPorts = @($c.services | ForEach-Object { [int]$_.port }); Update-CloseGuardPorts
        $idx = @(Get-CheckedIndices)
        if ($idx.Count -eq 0) { Write-Host '  [-] 未勾选任何服务' -ForegroundColor DarkYellow; return }
        foreach ($i in $idx) {
            Stop-ByPort $c.services[$i].port
            Wait-PortFree $c.services[$i].port | Out-Null
        }
        Start-DevServices $c @($idx | ForEach-Object { $c.services[$_] }) (Get-LaunchMode $c)
        Schedule-StateRefresh
    }

    $script:BtnCheckDeps += Add-GuiButton "停止选中`nStop" 'danger' {
        $c = Read-Config
        $idx = @(Get-CheckedIndices)
        if ($idx.Count -eq 0) { Write-Host '  [-] 未勾选任何服务' -ForegroundColor DarkYellow; return }
        foreach ($i in $idx) { Stop-ByPort $c.services[$i].port }
        Schedule-StateRefresh
    }

    $null = Add-GuiButton "停止全部`nStop All" 'danger' {
        $c = Read-Config
        foreach ($s in $c.services) { Stop-ByPort $s.port }
        Schedule-StateRefresh
    }

    # ---------- 工具栏第一行右列：构建 ----------
    $script:CurBtnRow = $script:GuiRow1R
    Add-GuiSeparator
    $null = Add-GuiGroupLabel '构建' '依赖与打包' '安装依赖 / 升级依赖 / 打包产物'
    $script:BtnCheckDeps += Add-GuiButton "打包选中`nBuild" 'neutral' {
        $c = Read-Config
        $idx = @(Get-CheckedIndices)
        if ($idx.Count -eq 0) { Write-Host '  [-] 未勾选任何服务' -ForegroundColor DarkYellow; return }
        Invoke-GuiBuilds $c @($idx | ForEach-Object { $c.services[$_] })
    }

    # 安装依赖：对勾选服务执行 depsInstall（依赖目录已存在则跳过），在独立 cmd 窗口可见进度
    $script:BtnCheckDeps += Add-GuiButton "安装依赖`nDeps" 'tonal' {
        $c = Read-Config
        $idx = @(Get-CheckedIndices)
        if ($idx.Count -eq 0) { Write-Host '  [-] 未勾选任何服务' -ForegroundColor DarkYellow; return }
        foreach ($i in $idx) {
            $svc = $c.services[$i]
            if ([string]::IsNullOrWhiteSpace([string]$svc.depsInstall)) {
                Write-Host "  [-] $($svc.name) 未配置 depsInstall，跳过" -ForegroundColor DarkGray; continue
            }
            $workDir = Join-Path $ProjectRoot $svc.dir
            if (-not (Test-Path $workDir)) {
                Write-Host "  [X] 跳过 $($svc.name)：目录不存在 $workDir" -ForegroundColor Red; continue
            }
            if ($svc.depsCheck) {
                $depPath = Join-Path $workDir $svc.depsCheck
                if (Test-Path $depPath) {
                    Write-Host "  [-] $($svc.name) 依赖已存在（$($svc.depsCheck)），跳过" -ForegroundColor DarkGray; continue
                }
            }
            $title = "$($script:ProjectName)-安装依赖-$($svc.name)"
            $inner = "title $title && cd /d `"$workDir`" && $($svc.depsInstall)"
            Write-Host "  [..] $($svc.name)：正在新窗口执行 $($svc.depsInstall)" -ForegroundColor Cyan
            try {
                Start-Process -FilePath 'cmd.exe' -ArgumentList @('/k', $inner) -WorkingDirectory $workDir
            } catch {
                Write-Host "  [X] $($svc.name) 依赖安装启动失败：$($_.Exception.Message)" -ForegroundColor Red
            }
        }
    }

    $script:BtnCheckDeps += Add-GuiButton "升级选中`nUpgrade" 'tonal' {
        $c = Read-Config
        $idx = @(Get-CheckedIndices)
        if ($idx.Count -eq 0) { Write-Host '  [-] 未勾选任何服务' -ForegroundColor DarkYellow; return }
        foreach ($i in $idx) { Upgrade-Service $c.services[$i] }
    }

    # ---------- 工具栏第二行左列：工具 ----------
    $script:CurBtnRow = $script:GuiRow2L
    $null = Add-GuiGroupLabel '工具' '日志·站点·备份·配置' '查看日志 / 子站导航 / 备份产物 / 打开配置 / 打开目录'
    # 查看日志：用记事本打开选中服务的日志文件（独立窗口，不与 GUI 日志混淆）
    $script:BtnCheckDeps += Add-GuiButton "查看日志`nLogs" 'neutral' {
        $c = Read-Config
        $idx = @(Get-CheckedIndices)
        if ($idx.Count -eq 0) { Write-Host '  [-] 未勾选任何服务' -ForegroundColor DarkYellow; return }
        $svc = $c.services[$idx[0]]
        $paths = @(Get-LogPaths $svc) | Where-Object { (Test-Path $_) -and ((Get-Item $_).Length -gt 0) }
        if ($paths.Count -eq 0) {
            Write-Host "  [!] $($svc.name) 暂无日志内容：日志由管理器启动服务时生成，目录 $LogDir" -ForegroundColor DarkYellow
            return
        }
        $toOpen = $paths
        if ($paths.Count -gt 1) {
            # 标准输出与错误日志同时存在：弹窗让用户选择，避免两个记事本无从区分
            $choice = Show-LogChooseDialog $svc.name
            if ($choice -eq 'none') { Write-Host '  [-] 已取消' -ForegroundColor DarkYellow; return }
            if ($choice -eq 'out') { $toOpen = @($paths[0]) }
            elseif ($choice -eq 'err') { $toOpen = @($paths[1]) }
        }
        foreach ($p in $toOpen) { Start-Process notepad.exe $p }
        Write-Host "  [OK] 已打开 $($svc.name) 日志：$($toOpen -join '、')" -ForegroundColor Green
    }

    # 子站导航：弹窗列出 sites-config.json 全部子站（名称/地址/运行状态），点击条目用默认浏览器打开；
    # 关闭弹窗后刷新主页快速访问区（支持在弹窗里编辑配置后主页同步更新）
    $null = Add-GuiButton "子站导航`nSites" 'tonal' {
        Show-SitesDialog $form
        Refresh-QuickAccess
    }

    # 备份产物：独立 cmd 窗口执行 robocopy（GUI 不冻结），进度与结果在新窗口实时显示
    # 默认备份地址盘符不存在/为空时，先弹窗让用户输入新地址（可保存为默认或直接备份）
    $null = Add-GuiButton "备份产物`nBackup" 'neutral' {
        $c = Read-Config
        $b = $c.backup
        if (-not $b) { Write-Host '  [X] 配置缺少 backup 段（dev-config.json）' -ForegroundColor Red; return }
        $targetRoot = [string]$b.targetRoot
        $targetBad = [string]::IsNullOrWhiteSpace($targetRoot) -or (
            $targetRoot -match '^[A-Za-z]:' -and -not (Test-Path $targetRoot.Substring(0, 3)))
        if ($targetBad) {
            $act = Show-BackupTargetDialog $targetRoot
            if ($act -eq 'none') { Write-Host '  [-] 已取消备份' -ForegroundColor DarkYellow; return }
            $targetRoot = $script:GuiBackupTarget
            if ($act -eq 'save') {
                try {
                    $c.backup.targetRoot = $targetRoot
                    Save-Config $c
                    Write-Host "  [OK] 已保存默认备份地址：$targetRoot" -ForegroundColor Green
                    Write-Host '  （再次点击“备份产物”即用该地址执行备份）' -ForegroundColor DarkGray
                } catch { Write-Host "  [X] 保存配置失败：$($_.Exception.Message)" -ForegroundColor Red }
                return
            }
            Write-Host "  [i] 本次使用备份地址：$targetRoot" -ForegroundColor Cyan
        }
        $src = Resolve-SourceDir $b.sourceDir
        $dest = if ($b.useTimestamp) { Join-Path $targetRoot (Get-Date -Format 'yyyyMMdd_HHmmss') } else { $targetRoot }
        if (-not (Test-Path $src)) { Write-Host "  [X] 源目录不存在：$src" -ForegroundColor Red; return }
        if ($script:GuiBackupTimer -and $script:GuiBackupTimer.Enabled) { Write-Host '  [!] 已有备份在进行中，请等待其完成' -ForegroundColor DarkYellow; return }
        try { New-Item -ItemType Directory -Path $dest -Force -ErrorAction Stop | Out-Null }
        catch { Write-Host "  [X] 创建目标目录失败：$($_.Exception.Message)" -ForegroundColor Red; return }

        # robocopy 隐藏后台执行，stdout 重定向到临时日志；定时器轮询新行流式打印到右侧日志区（不弹 cmd、不冻结界面）
        $logFile = Join-Path $env:TEMP ("devmgr-backup-" + (Get-Date -Format 'yyyyMMdd_HHmmss') + ".log")
        $rcArgs = "`"$src`" `"$dest`" /E /NJH /NP /R:1 /W:1"
        if ($b.exclude -and @($b.exclude).Count -gt 0) { $rcArgs += ' /XD ' + ((@($b.exclude) | ForEach-Object { "`"$_`"" }) -join ' ') }
        $proc = Start-Process robocopy -ArgumentList $rcArgs -RedirectStandardOutput $logFile -WindowStyle Hidden -PassThru
        $null = $proc.Handle  # 提前缓存句柄，否则进程退出后 ExitCode 读不到

        Write-Host '  ----------------------------------' -ForegroundColor DarkGray
        Write-Host "  源  ：$src"
        Write-Host "  目标：$dest"
        Write-Host "  排除：$($b.exclude -join ', ')"
        Write-Host '  [..] 备份进行中，文件明细实时显示在下方...' -ForegroundColor Cyan
        Write-Host '  ----------------------------------' -ForegroundColor DarkGray

        $script:GuiBackupState = @{ Proc = $proc; Log = $logFile; Offset = 0; Dest = $dest }
        $script:GuiBackupTimer = New-Object System.Windows.Forms.Timer
        $script:GuiBackupTimer.Interval = 300
        $script:GuiBackupTimer.Add_Tick({
        $st = $script:GuiBackupState
        $lines = @(Read-GuiProcLogLines $st)
        foreach ($l in $lines) {
            $l = Remove-AnsiEscapes $l
            if ($l.Trim()) { Append-UiLine ('    ' + $l) 'DarkGray' }
        }
        if ($st.Proc.HasExited) {
            $script:GuiBackupTimer.Stop()
            if ($st.Reader) { $st.Reader.Dispose(); $st.Reader = $null }
            $code = $st.Proc.ExitCode
                if ($code -lt 8) {
                    Append-UiLine "  [OK] 备份完成（robocopy 退出码 $code）" 'Green'
                    Append-UiLine "      目标目录：$($st.Dest)" 'Green'
                } else {
                    Append-UiLine "  [X] 备份失败（robocopy 退出码 $code，明细见上方）" 'Red'
                }
                Remove-Item $st.Log -ErrorAction SilentlyContinue
            }
        })
        $script:GuiBackupTimer.Start()
    }

    # 打开配置：记事本直接编辑 dev-config.json（端口 / 启动命令 / 打包任务）
    $null = Add-GuiButton "打开配置`nConfig" 'neutral' { Start-Process notepad.exe $ConfigPath }

    # 打开目录：资源管理器直接定位到项目根（不受服务勾选状态限制）
    $null = Add-GuiButton "打开目录`nFolder" 'neutral' {
        if (Test-Path $ProjectRoot) { Start-Process explorer.exe $ProjectRoot }
        else { Write-Host "  [X] 项目目录不存在：$ProjectRoot" -ForegroundColor Red }
    }

    # ---------- 工具栏第二行右列：系统 ----------
    $script:CurBtnRow = $script:GuiRow2R
    Add-GuiSeparator
    $null = Add-GuiGroupLabel '系统' '模式·重置·退出' '切换启动模式 / 恢复默认配置 / 退出'
    # 启动模式：循环切换按钮（后台 → 最小化 → 可见窗口），按钮文字实时显示当前模式
    $script:ModeOrder = @('hidden', 'minimized', 'visible')
    $script:ModeLabels = @{ hidden = '后台'; minimized = '最小化'; visible = '可见' }
    $script:BtnMode = Add-GuiButton "模式:后台`nMode" 'neutral' {
        $c = Read-Config
        $current = Get-LaunchMode $c
        $next = $script:ModeOrder[($script:ModeOrder.IndexOf($current) + 1) % $script:ModeOrder.Count]
        $c.launchMode = $next
        Save-Config $c
        $script:BtnMode.Text = "模式:$($script:ModeLabels[$next])"
        $script:BtnMode.Invalidate()
        $status.Text = "  启动模式：$next  |  快捷键：Q 退出 · X 退出并停服务 · S 子站导航  |  配置：$ConfigPath"
        Write-Host "  [OK] 启动窗口模式已切换为 $next（下次启动服务时生效）" -ForegroundColor Green
    }
    $script:BtnMode.Width = Get-GuiPx 96
    $script:BtnMode.Text = "模式:$($script:ModeLabels[(Get-LaunchMode $cfg)])"

    # 恢复默认：二次确认后重置 dev-config.json（自定义端口/命令会丢失），并关闭窗口
    $null = Add-GuiButton "恢复默认`nReset" 'ghost' {
        $r = Show-DarkConfirm -OwnerForm $form -message '确认恢复默认配置？自定义端口/命令会丢失。' -headline '恢复默认配置' -yesText '恢复默认' -noText '取消' -Danger
        if ($r) {
            Write-Config $DefaultConfig
            Write-Host '  [OK] 已恢复默认配置' -ForegroundColor Green
            $script:GuiSkipClosePrompt = $true
            $form.Close()
        }
    }


    # 退出：有服务在跑时弹窗三选一（停服务后退出 / 仅关闭 / 取消）；无服务运行时直接退出不弹窗
    $script:BtnQuit = Add-GuiButton "退出`nQuit (Q)" 'ghost' {
        if (-not (Test-AnyManagedPortRunning)) {
            $script:GuiSkipClosePrompt = $true
            $form.Close()
            return
        }
        $r = Show-ExitChoiceDialog $form '是否同时停止由管理器启动的服务？'
        if ($r -eq 'cancel') { return }
        if ($r -eq 'yes') {
            $c = Read-Config
            $script:ManagedPorts = @($c.services | ForEach-Object { [int]$_.port }); Update-CloseGuardPorts
            Stop-ManagedServices
        }
        $script:GuiSkipClosePrompt = $true
        $form.Close()
    }

    # 分组对齐：左列（服务 / 工具）宽度统一取两行左列内容宽度的较大值 → 右列（构建 / 系统）起始 x 一致
    $leftW = 0
    foreach ($fl in @($script:GuiRow1L, $script:GuiRow2L)) {
        $w = $fl.Padding.Left + $fl.Padding.Right
        foreach ($c in $fl.Controls) { $w += $c.Width + $c.Margin.Left + $c.Margin.Right }
        if ($w -gt $leftW) { $leftW = $w }
    }
    $script:GuiRow1L.Width = $leftW
    $script:GuiRow2L.Width = $leftW
    # 最小窗口宽度兜底：保证两行右列（构建 / 系统）在最小宽度下也不被裁切
    $rightW = 0
    foreach ($fl in @($script:GuiRow1R, $script:GuiRow2R)) {
        $w = $fl.Padding.Left + $fl.Padding.Right
        foreach ($c in $fl.Controls) { $w += $c.Width + $c.Margin.Left + $c.Margin.Right }
        if ($w -gt $rightW) { $rightW = $w }
    }
    $needW = $leftW + $rightW + (Get-GuiPx 40)
    if ($needW -gt $form.MinimumSize.Width) {
        $form.MinimumSize = New-Object System.Drawing.Size($needW, $form.MinimumSize.Height)
    }

    # 依赖勾选的按钮：悬停提示，避免置灰被误认为按钮失效
    $script:Tip = New-Object System.Windows.Forms.ToolTip
    $script:Tip.AutoPopDelay = 6000
    $script:Tip.InitialDelay = 300
    foreach ($b in $script:BtnCheckDeps) { $script:Tip.SetToolTip($b, '需先在左侧列表单击勾选（或点选）至少一个服务') }
    # 分组说明：悬停标题后的「!」图标弹出（标题本身也可悬停查看）
    foreach ($g in @($script:GroupTips)) {
        if ($g.Label) { $script:Tip.SetToolTip($g.Label, $g.Tip) }
        if ($g.Icon) { $script:Tip.SetToolTip($g.Icon, $g.Tip) }
    }

    $form.KeyPreview = $true
    $form.Add_KeyDown({
        param($s, $e)
        if ($e.KeyCode -eq [System.Windows.Forms.Keys]::Q) {
            $script:BtnQuit.PerformClick()   # 与退出按钮一致：弹窗询问是否停服务
        } elseif ($e.KeyCode -eq [System.Windows.Forms.Keys]::S) {
            Show-SitesDialog $form
            Refresh-QuickAccess
        } elseif ($e.KeyCode -eq [System.Windows.Forms.Keys]::X) {
            $c = Read-Config
            $script:ManagedPorts = @($c.services | ForEach-Object { [int]$_.port }); Update-CloseGuardPorts
            Stop-ManagedServices
            $script:GuiSkipClosePrompt = $true
            $s.Close()
        }
    })

    $form.Add_FormClosing({
        param($sender, $e)
        # 不再在这里停止 StateRefreshTimer：用户可能选“取消”关闭，定时器需继续运行；
        # 真正关闭时由 FormClosed 统一停止并释放。
        if ($script:GuiSkipClosePrompt) { $script:GuiSkipClosePrompt = $false; return }
        if ($e.CloseReason -eq [System.Windows.Forms.CloseReason]::UserClosing -and (Test-AnyManagedPortRunning)) {
            $r = Show-ExitChoiceDialog $sender '检测到项目服务仍在运行。'
            if ($r -eq 'cancel') { $e.Cancel = $true; return }
            if ($r -eq 'yes') { Stop-ManagedServices }
        }
    })

    # 窗体真正关闭后释放定时器（避免已销毁窗体上继续 Tick 抛异常/资源泄漏）
    $form.Add_FormClosed({
        foreach ($t in @($script:StateRefreshTimer, $script:GuiBackupTimer, $script:GuiBuildTimer)) {
            if ($t) {
                try { $t.Stop() } catch { }
                try { $t.Dispose() } catch { }
            }
        }
        $script:StateRefreshTimer = $null
        $script:GuiBackupTimer = $null
        $script:GuiBuildTimer = $null
    })

    $defaultChecked = @()
    for ($i = 0; $i -lt $cfg.services.Count; $i++) { if ($cfg.services[$i].startDefault) { $defaultChecked += $i } }
    Refresh-ServiceList $defaultChecked
    Write-PendingOutput
    Append-UiLine '  --- 端口检测 ---' 'Cyan'
    for ($i = 0; $i -lt $cfg.services.Count; $i++) {
        $svc = $cfg.services[$i]
        $pids = @(Get-PortPids $svc.port)
        if ($pids.Count -gt 0) {
            Append-UiLine ("  [{0}] {1} | 端口 {2} | 占用中(PID {3})" -f ($i + 1), $svc.name, $svc.port, ($pids -join ',')) 'Yellow'
        } else {
            Append-UiLine ("  [{0}] {1} | 端口 {2} | 空闲" -f ($i + 1), $svc.name, $svc.port) 'DarkGray'
        }
    }
    Append-UiLine '  [OK] GUI 启动器已就绪' 'Green'
    [System.Windows.Forms.Application]::Run($form)
}

# ================= 主循环 =================
if ($Gui) {
    try {
        Show-LauncherGui
    } catch {
        # GUI 启动失败：错误写入临时日志（exe 无控制台时这是唯一的排错入口）
        try {
            Set-Content -Path (Join-Path $env:TEMP 'devmgr-gui-error.log') -Encoding UTF8 -Value (
                "[$(Get-Date -Format 'yyyy-MM-dd HH:mm:ss')] GUI 启动失败`n" +
                ($_ | Out-String) + "`n" + $_.ScriptStackTrace)
        } catch { }
        if ($script:ConsoleHwnd -ne [IntPtr]::Zero) {
            [void][RskyCMS.ConsoleHider]::ShowWindow($script:ConsoleHwnd, 5) # SW_SHOW
        }
        [Console]::WriteLine("GUI 启动失败：`n$($_ | Out-String)")
        [void][Console]::ReadLine()
        throw
    }
    return
}

$shouldExit = $false
while (-not $shouldExit) {
    $cfg = Read-Config
    $mode = Get-LaunchMode $cfg
    $script:ManagedPorts = @($cfg.services | ForEach-Object { [int]$_.port })
    Update-CloseGuardPorts

    Write-Host ''
    Write-Host '============================================================' -ForegroundColor Cyan
    Write-Host "  $($script:AppTitle)" -ForegroundColor Cyan
    Write-Host "  项目根目录：$ProjectRoot" -ForegroundColor DarkGray
    Write-Host "  启动模式：$mode（菜单 L 切换，V 查看日志）" -ForegroundColor DarkGray
    Write-Host '============================================================' -ForegroundColor Cyan
    Show-Services $cfg
    Write-Host '------------------------------------------------------------' -ForegroundColor DarkGray
    $mainMenu = @(
        @{ key='A'; text='按配置启动全部（默认启动=是）' },
        @{ key='B'; text='选择服务启动（可多选，如 1,3）' },
        @{ key='C'; text='停止服务（按服务编号）' },
        @{ key='D'; text='一键升级依赖（可多选 / A 全部）' },
        @{ key='E'; text='修改配置（端口 / 命令 / 默认启动 / 名称）' },
        @{ key='F'; text='查看配置文件路径' },
        @{ key='G'; text='备份/复制项目（源/目标路径可配置）' },
        @{ key='H'; text='打包构建（小程序H5 等，可多选）' },
        @{ key='S'; text='子站导航（浏览器打开各站点，可多选）' },
        @{ key='L'; text='切换启动窗口模式（后台/最小化/可见）' },
        @{ key='V'; text='查看服务日志（后台模式）' },
        @{ key='R'; text='恢复默认配置' },
        @{ key='Q'; text='退出（保留服务）' },
        @{ key='X'; text='退出并停止运行中的项目服务' }
    )
    foreach ($item in $mainMenu) { Write-Host ("  {0}  {1}" -f $item.key, $item.text) }
    Write-Host '  提示：菜单输入不区分大小写（如 A / a 等效）' -ForegroundColor DarkGray
    Write-Host '============================================================' -ForegroundColor Cyan
    $rawChoice = Read-Host '  请选择'
    $choice = if ($null -eq $rawChoice) { 'Q' } else { $rawChoice.Trim() }

    switch ($choice.ToUpper()) {
        'A' {
            $targets = @($cfg.services | Where-Object { $_.startDefault })
            if ($targets.Count -eq 0) { Write-Host '  [-] 没有标记为「默认启动」的服务' -ForegroundColor Yellow; break }
            Start-DevServices $cfg $targets $mode
            Write-Host ''
            Write-Host '  已完成。首次启动 Vite 需预构建依赖，稍等几秒再访问。' -ForegroundColor DarkGray
        }
        'B' {
            $idx = Parse-Multi (Read-Host '  输入服务编号(逗号分隔)') $cfg.services.Count
            if ($idx.Count -eq 0) { Write-Host '  [-] 未选择' -ForegroundColor Yellow; break }
            $targets = @($idx | ForEach-Object { $cfg.services[$_] })
            Start-DevServices $cfg $targets $mode
        }
        'C' {
            $idx = Parse-Multi (Read-Host '  输入要停止的服务编号(逗号分隔)') $cfg.services.Count
            if ($idx.Count -eq 0) { Write-Host '  [-] 未选择' -ForegroundColor Yellow; break }
            Write-Host ''
            foreach ($i in $idx) {
                $svc = $cfg.services[$i]
                Write-Host "  停止 $($svc.name) (端口 $($svc.port)):" -ForegroundColor Cyan
                Stop-ByPort $svc.port
            }
        }
        'D' {
            Write-Host ''
            Write-Host '  可升级项目：'
            for ($i=0; $i -lt $cfg.services.Count; $i++) {
                Write-Host ("    [{0}] {1}  ->  {2}" -f ($i+1), $cfg.services[$i].name, $cfg.services[$i].upgradeCmd)
            }
            $idx = Parse-Multi (Read-Host '  输入编号(逗号分隔) 或 A 全部') $cfg.services.Count
            if ($idx.Count -eq 0) { Write-Host '  [-] 未选择' -ForegroundColor Yellow; break }
            Write-Host ''
            foreach ($i in $idx) { Upgrade-Service $cfg.services[$i] }
            Write-Host ''
            Write-Host '  升级在各服务独立窗口执行，完成后看窗口里的 [升级完成] 提示。' -ForegroundColor DarkGray
        }
        'E' { Edit-Config $cfg }
        'F' { Write-Host ''; Write-Host "  配置文件：$ConfigPath" -ForegroundColor Cyan; Write-Host '  可直接用记事本打开编辑。' }
        'G' { Edit-BackupMenu $cfg }
        'H' { Show-BuildMenu $cfg }
        'S' { Show-SiteConsole }
        'L' { Edit-LaunchMode $cfg }
        'V' { Show-ServiceLog $cfg }
        'R' {
            $ans = Read-Host '  确认恢复默认配置? 当前自定义端口/命令将丢失 (y/n)'
            if ($ans -match '^[yY]') { Write-Config $DefaultConfig; Write-Host '  [OK] 已恢复默认配置' -ForegroundColor Green }
        }
        'X' {
            Stop-ManagedServices
            Write-Host '  再见！已按选择停止运行中的项目服务。' -ForegroundColor Cyan
            $shouldExit = $true
        }
        'Q' { Write-Host '  再见！服务保持运行。' -ForegroundColor Cyan; $shouldExit = $true }
        'O' { Write-Host '  再见！服务保持运行。' -ForegroundColor Cyan; $shouldExit = $true }
        '0' { Write-Host '  再见！服务保持运行。' -ForegroundColor Cyan; $shouldExit = $true }
        default { Write-Host '  [X] 无效选择' -ForegroundColor Red }
    }
    if (-not $shouldExit) {
        Write-Host ''
        $null = Read-Host '  按回车返回主菜单'
    }
}
