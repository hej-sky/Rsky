#Requires -Version 5.1
<#
.SYNOPSIS
  RskyCMS 开发管理器：按配置启动 / 停止 / 升级前后端服务。
.DESCRIPTION
  纯 PowerShell 5.1 实现，无第三方依赖。
  -Gui 使用 WinForms 图形界面（关闭按钮可弹窗选择，推荐）；不带参数时为原控制台菜单。
  配置文件与本脚本同目录的 dev-config.json。
  服务可按配置以后台无窗口 / 最小化窗口 / 可见窗口方式启动；后台模式写入 logs/ 日志。
#>
param([switch]$Gui, [switch]$NoHide)

$script:GuiMode = [bool]$Gui
$script:UiOutput = $null
$script:PendingOutput = @()
$ErrorActionPreference = 'Stop'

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
    [void][RskyCMS.ConsoleHider]::SetProcessDPIAware()
    [System.Windows.Forms.Application]::SetCompatibleTextRenderingDefault($false)
    $script:ConsoleHwnd = [RskyCMS.ConsoleHider]::GetConsoleWindow()
    if (-not $NoHide -and $script:ConsoleHwnd -ne [IntPtr]::Zero) {
        [void][RskyCMS.ConsoleHider]::ShowWindow($script:ConsoleHwnd, 0) # SW_HIDE
    }
    if (-not $NoHide) {
        function Write-Host {
            [CmdletBinding()]
            param(
                [Parameter(ValueFromRemainingArguments = $true)] [object[]] $Object,
                [string] $ForegroundColor,
                [switch] $NoNewline,
                [string] $Separator = ' '
            )
            $text = if ($Object -and $Object.Count -gt 0) { ($Object | ForEach-Object { [string]$_ }) -join $Separator } else { '' }
            $line = $text + $(if ($NoNewline) { '' } else { "`r`n" })
            if ($script:UiOutput -and -not $script:UiOutput.IsDisposed) {
                if ($ForegroundColor -eq 'DarkGray') {
                    $script:UiOutput.SelectionColor = [System.Drawing.Color]::FromArgb(147, 147, 170)
                } elseif ($ForegroundColor -eq 'DarkYellow') {
                    $script:UiOutput.SelectionColor = [System.Drawing.Color]::FromArgb(249, 226, 175)
                } else {
                    try { $script:UiOutput.SelectionColor = [System.Drawing.Color]::FromName($ForegroundColor) }
                    catch { $script:UiOutput.SelectionColor = [System.Drawing.Color]::FromArgb(205, 214, 244) }
                }
                $script:UiOutput.AppendText($line)
                $script:UiOutput.ScrollToCaret()
            } else {
                $script:PendingOutput += @{ Text = $line; Color = $ForegroundColor }
            }
        }
    }
}

# ---------- 路径 ----------
$ScriptDir = Split-Path -Parent $MyInvocation.MyCommand.Path
$ProjectRoot = (Resolve-Path (Join-Path $ScriptDir '..\..')).Path
$ConfigPath = Join-Path $ScriptDir 'dev-config.json'
$LogDir = Join-Path $ScriptDir 'logs'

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
        public static bool Registered { get; private set; }

        public static void SetLogPath(string path)
        {
            _logPath = path ?? "";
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

        private static void Log(string message)
        {
            try
            {
                if (!string.IsNullOrEmpty(_logPath))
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
                        "RskyCMS 开发管理器",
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

# ---------- 默认配置（配置损坏时的兜底） ----------
$DefaultConfig = @{
    version = 2
    launchMode = 'hidden'
    builds = @(
        @{ key='miniapp-h5'; name='小程序H5包'; dir='miniprogram'; cmd='npm run build:h5'; output='miniprogram/dist/build/h5'; deployTo='backend/public/h5-mini' }
    )
    backup = @{
        sourceDir = '{projectRoot}'
        targetRoot = 'W:\RskyCMS'
        exclude = @('.git', '.idea', 'node_modules', '.cargo', '.backup', '.arts', '.codeartsdoer', '.screenshots', '.security', '.tool', '.trae', '.loomy-browser-downloads')
        useTimestamp = $true
    }
    services = @(
        @{ key='backend';  name='后端 API'; dir='backend';  port=8000; startCmd='php think run -p {port}';      upgradeCmd='composer update --no-interaction'; depsCheck='vendor/autoload.php'; depsInstall='composer install'; startDefault=$true },
        @{ key='admin';    name='后台管理'; dir='admin';    port=5173; startCmd='npm run dev -- --port {port}'; upgradeCmd='npm update'; depsCheck='node_modules'; depsInstall='npm ci'; startDefault=$true },
        @{ key='frontend'; name='前台展示'; dir='frontend'; port=5174; startCmd='npm run dev -- --port {port}'; upgradeCmd='npm update'; depsCheck='node_modules'; depsInstall='npm ci'; startDefault=$true },
        @{ key='miniapp-h5-dev'; name='小程序H5(开发)'; dir='miniprogram'; port=5175; startCmd='npm run dev:h5'; upgradeCmd='npm update'; depsCheck='node_modules'; depsInstall='npm ci'; startDefault=$false }
    )
}

# ---------- 工具函数 ----------
function Read-Config {
    if (-not (Test-Path $ConfigPath)) {
        Write-Config $DefaultConfig
        return $DefaultConfig
    }
    try {
        $raw = Get-Content -Path $ConfigPath -Raw -Encoding UTF8
        $cfg = $raw | ConvertFrom-Json
        if (-not $cfg.services -or $cfg.services.Count -eq 0) { throw 'empty services' }
        # 兼容旧配置：services 缺少 miniapp-h5-dev 时追加（旧配置文件自动获得新服务）
        if (-not ($cfg.services | Where-Object { $_.key -eq 'miniapp-h5-dev' })) {
            $miniSvc = $DefaultConfig.services | Where-Object { $_.key -eq 'miniapp-h5-dev' }
            if ($miniSvc) { $cfg.services += $miniSvc }
        }
        # 兼容旧配置：缺少 builds 段时补默认值
        if (-not $cfg.builds) {
            $cfg | Add-Member -NotePropertyName builds -NotePropertyValue $DefaultConfig.builds
        }
        # 兼容旧配置：缺少 backup 段时补默认值
        if (-not $cfg.backup) {
            $cfg | Add-Member -NotePropertyName backup -NotePropertyValue $DefaultConfig.backup
        } else {
            if (-not $cfg.backup.sourceDir)    { $cfg.backup | Add-Member -NotePropertyName sourceDir -NotePropertyValue '{projectRoot}' }
            if (-not $cfg.backup.targetRoot)   { $cfg.backup | Add-Member -NotePropertyName targetRoot -NotePropertyValue 'W:\RskyCMS' }
            if (-not $cfg.backup.exclude)      { $cfg.backup | Add-Member -NotePropertyName exclude -NotePropertyValue @('.git', '.idea', 'node_modules') }
            if ($null -eq $cfg.backup.useTimestamp) { $cfg.backup | Add-Member -NotePropertyName useTimestamp -NotePropertyValue $true }
        }
        if (-not ($cfg.PSObject.Properties['launchMode'])) { $cfg | Add-Member -NotePropertyName launchMode -NotePropertyValue 'hidden' }
        return $cfg
    } catch {
        Write-Host "  [!] 配置文件解析失败，已恢复默认配置：$($_.Exception.Message)" -ForegroundColor Yellow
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
    $needPhp = $false; $needNode = $false
    foreach ($svc in $servicesToStart) {
        if ($svc.startCmd -match 'php') { $needPhp = $true }
        if ($svc.startCmd -match 'npm|node') { $needNode = $true }
    }
    if ($needPhp -and -not (Get-Command php -ErrorAction SilentlyContinue)) {
        Write-Host '  [X] 未找到 php，请安装 PHP 8.0+ 并加入 PATH' -ForegroundColor Red; $ok = $false
    }
    if ($needNode) {
        if (-not (Get-Command node -ErrorAction SilentlyContinue)) { Write-Host '  [X] 未找到 node' -ForegroundColor Red; $ok = $false }
        if (-not (Get-Command npm -ErrorAction SilentlyContinue)) { Write-Host '  [X] 未找到 npm' -ForegroundColor Red; $ok = $false }
    }
    if ($ok) { Write-Host '  [OK] 运行环境（php / node / npm）' -ForegroundColor Green }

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
    $title = "RskyCMS-$($svc.name)-$($svc.port)"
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
            $ans = [System.Windows.Forms.MessageBox]::Show(
                '预检发现阻断项，仍要继续启动吗？',
                'RskyCMS 开发管理器',
                [System.Windows.Forms.MessageBoxButtons]::YesNo,
                [System.Windows.Forms.MessageBoxIcon]::Warning)
            if ($ans -ne [System.Windows.Forms.DialogResult]::Yes) { return }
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
    $title = "RskyCMS-升级-$($svc.name)"
    $inner = 'title ' + $title + ' && ' + $cmd + ' && echo. && echo [升级完成] 关闭本窗口即可'
    Start-Process -FilePath 'cmd.exe' -ArgumentList @('/k', $inner) -WorkingDirectory $workDir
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
            $windowTitle = "RskyCMS 打包 - $($b.name)"

            # 自动部署段：配置了 deployTo 时，打包成功后用 robocopy /MIR 同步到部署目录
            # 注意 robocopy 退出码 <8 才是成功（1 表示有文件复制），不能用 && 判断
            $deployPart = ''
            if ($b.deployTo) {
                $deployDir = Join-Path $ProjectRoot $b.deployTo
                $outDir = Join-Path $ProjectRoot $b.output
                $deployPart = " && echo. && echo [部署] 同步产物到 $deployDir ... && robocopy `"$outDir`" `"$deployDir`" /MIR /NFL /NDL /NJH /NJS /NP & if errorlevel 8 (echo [X] 自动部署失败，请查看上方 robocopy 日志) else (echo [OK] 已部署：可通过后端站点直接访问)"
            }

            Start-Process cmd -ArgumentList "/k", "title $windowTitle && cd /d `"$dir`" && echo [任务] $($b.cmd) && $($b.cmd) && echo. && echo [OK] 打包完成$deployPart && pause || (echo. && echo [X] 打包失败，请查看上方日志 && pause)"
        }
        Write-Host '  [OK] 已在新窗口启动打包任务，完成后窗口会暂停显示结果' -ForegroundColor Green
        return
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

function Invoke-GuiBuilds($cfg) {
    $builds = @($cfg.builds)
    if ($builds.Count -eq 0) { Write-Host '  （配置中没有打包任务）' -ForegroundColor Yellow; return }
    foreach ($b in $builds) {
        $dir = Join-Path $ProjectRoot $b.dir
        if (-not (Test-Path $dir)) { Write-Host "  [X] 目录不存在：$dir" -ForegroundColor Red; continue }
        Write-Host "  [..] 正在打包：$($b.name)" -ForegroundColor Yellow
        $windowTitle = "RskyCMS 打包 - $($b.name)"
        $deployPart = ''
        if ($b.deployTo) {
            $deployDir = Join-Path $ProjectRoot $b.deployTo
            $outDir = Join-Path $ProjectRoot $b.output
            $deployPart = " && echo. && echo [部署] 同步产物到 $deployDir ... && robocopy `"$outDir`" `"$deployDir`" /MIR /NFL /NDL /NJH /NJS /NP & if errorlevel 8 (echo [X] 自动部署失败) else (echo [OK] 已部署)"
        }
        Start-Process cmd -ArgumentList "/k", "title $windowTitle && cd /d `"$dir`" && echo [任务] $($b.cmd) && $($b.cmd) && echo. && echo [OK] 打包完成$deployPart && pause || (echo. && echo [X] 打包失败 && pause)"
    }
    Write-Host '  [OK] 已在新窗口启动打包任务' -ForegroundColor Green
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

function Show-LauncherGui {
    $script:GuiSkipClosePrompt = $false
    $cfg = Read-Config
    $mode = Get-LaunchMode $cfg
    $script:ManagedPorts = @($cfg.services | ForEach-Object { [int]$_.port })
    Update-CloseGuardPorts

    $bg = [System.Drawing.Color]::FromArgb(24, 24, 37)
    $panelBg = [System.Drawing.Color]::FromArgb(30, 30, 48)
    $accent = [System.Drawing.Color]::FromArgb(137, 110, 255)
    $accentHover = [System.Drawing.Color]::FromArgb(160, 138, 255)
    $danger = [System.Drawing.Color]::FromArgb(225, 112, 128)
    $dangerHover = [System.Drawing.Color]::FromArgb(240, 138, 152)
    $neutral = [System.Drawing.Color]::FromArgb(58, 58, 92)
    $neutralHover = [System.Drawing.Color]::FromArgb(78, 78, 120)
    $textColor = [System.Drawing.Color]::FromArgb(220, 220, 235)
    $mutedColor = [System.Drawing.Color]::FromArgb(147, 147, 170)
    $uiFont = New-Object System.Drawing.Font('Microsoft YaHei UI', 10)
    $uiFontBold = New-Object System.Drawing.Font('Microsoft YaHei UI', 10, [System.Drawing.FontStyle]::Bold)
    $titleFont = New-Object System.Drawing.Font('Microsoft YaHei UI', 18, [System.Drawing.FontStyle]::Bold)

    $form = New-Object System.Windows.Forms.Form
    $form.Text = 'RskyCMS 开发管理器'
    $form.Size = New-Object System.Drawing.Size(990, 640)
    $form.MinimumSize = New-Object System.Drawing.Size(760, 480)
    $form.StartPosition = 'CenterScreen'
    $form.ShowIcon = $false
    $form.BackColor = $bg
    $form.ForeColor = $textColor
    $form.Font = $uiFont
    $form.Padding = New-Object System.Windows.Forms.Padding(0)

    $output = New-Object System.Windows.Forms.RichTextBox
    $output.Dock = 'Fill'
    $output.ReadOnly = $true
    $output.Font = New-Object System.Drawing.Font('Cascadia Mono', 11)
    $output.BackColor = [System.Drawing.Color]::FromArgb(17, 17, 27)
    $output.ForeColor = [System.Drawing.Color]::FromArgb(205, 214, 244)
    $output.BorderStyle = 'None'
    $script:UiOutput = $output

    $listPanel = New-Object System.Windows.Forms.Panel
    $listPanel.Dock = 'Left'
    $listPanel.Width = 372
    $listPanel.BackColor = $panelBg
    $listPanel.Padding = New-Object System.Windows.Forms.Padding(12, 10, 8, 10)
    $listLabel = New-Object System.Windows.Forms.Label
    $listLabel.Dock = 'Top'
    $listLabel.Text = '  服务列表（单击勾选）'
    $listLabel.Height = 36
    $listLabel.BackColor = $panelBg
    $listLabel.ForeColor = $accent
    $listLabel.Font = $uiFontBold
    $listLabel.TextAlign = 'MiddleLeft'
    $listLabel.Padding = New-Object System.Windows.Forms.Padding(6, 0, 0, 0)
    $list = New-Object System.Windows.Forms.ListBox
    $list.Dock = 'Fill'
    $list.DrawMode = 'OwnerDrawFixed'
    $list.SelectionMode = 'One'
    $list.BackColor = $panelBg
    $list.ForeColor = $textColor
    $list.BorderStyle = 'None'
    $list.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 10.5)
    $list.ItemHeight = 34
    $list.IntegralHeight = $false
    $script:CheckedStates = New-Object 'System.Collections.Generic.HashSet[int]'
    $list.Add_DrawItem({
        param($s, $e)
        if ($e.Index -lt 0 -or $e.Index -ge $s.Items.Count) { return }
        $g = $e.Graphics
        $g.SmoothingMode = 'AntiAlias'
        $it = $s.Items[$e.Index]
        $sel = (($e.State -band [System.Windows.Forms.DrawItemState]::Selected) -ne 0)
        $rowBg = if ($sel) { [System.Drawing.Color]::FromArgb(45, 45, 74) } else { [System.Drawing.Color]::FromArgb(30, 30, 48) }
        $bgBrush = New-Object System.Drawing.SolidBrush($rowBg)
        $g.FillRectangle($bgBrush, $e.Bounds)
        $bgBrush.Dispose()
        $box = 18
        $bx = $e.Bounds.X + 6
        $by = $e.Bounds.Y + [int](($e.Bounds.Height - $box) / 2)
        if ($script:CheckedStates.Contains($e.Index)) {
            $path = New-RoundedRectPath $bx $by $box $box 5
            $chkBrush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(137, 110, 255))
            $g.FillPath($chkBrush, $path)
            $chkBrush.Dispose()
            $path.Dispose()
            $chkPen = New-Object System.Drawing.Pen([System.Drawing.Color]::White, 2)
            $pts = @(
                (New-Object System.Drawing.Point(($bx + 4), ($by + 9))),
                (New-Object System.Drawing.Point(($bx + 8), ($by + 13))),
                (New-Object System.Drawing.Point(($bx + 14), ($by + 4)))
            )
            $g.DrawLines($chkPen, $pts)
            $chkPen.Dispose()
        } else {
            $path = New-RoundedRectPath $bx $by $box $box 5
            $boxPen = New-Object System.Drawing.Pen([System.Drawing.Color]::FromArgb(120, 120, 160), 1.6)
            $g.DrawPath($boxPen, $path)
            $boxPen.Dispose()
            $path.Dispose()
        }
        $main = "{0} | {1} | " -f $it.Name, $it.Port
        $mainSize = [System.Windows.Forms.TextRenderer]::MeasureText($g, $main, $s.Font)
        $textY = $e.Bounds.Y + [int](($e.Bounds.Height - $mainSize.Height) / 2)
        $textX = $bx + $box + 10
        [System.Windows.Forms.TextRenderer]::DrawText($g, $main, $s.Font, (New-Object System.Drawing.Point($textX, $textY)), [System.Drawing.Color]::FromArgb(220, 220, 235))
        $stateColor = if ($it.State -eq '运行中') { [System.Drawing.Color]::FromArgb(166, 227, 161) } else { [System.Drawing.Color]::FromArgb(147, 147, 170) }
        [System.Windows.Forms.TextRenderer]::DrawText($g, $it.State, $s.Font, (New-Object System.Drawing.Point(($textX + $mainSize.Width), $textY)), $stateColor)
    })
    $list.Add_MouseDown({
        param($s, $e)
        $i = $s.IndexFromPoint($e.Location)
        if ($i -ge 0 -and $i -lt $s.Items.Count) {
            if ($script:CheckedStates.Contains($i)) { [void]$script:CheckedStates.Remove($i) } else { [void]$script:CheckedStates.Add($i) }
            $s.Invalidate($s.GetItemRectangle($i))
        }
    })
    $list.Add_KeyDown({
        param($s, $e)
        if ($e.KeyCode -eq [System.Windows.Forms.Keys]::Space -and $s.SelectedIndex -ge 0) {
            $i = $s.SelectedIndex
            if ($script:CheckedStates.Contains($i)) { [void]$script:CheckedStates.Remove($i) } else { [void]$script:CheckedStates.Add($i) }
            $s.Invalidate($s.GetItemRectangle($i))
            $e.SuppressKeyPress = $true
        }
    })
    $listPanel.Controls.Add($list)
    $listPanel.Controls.Add($listLabel)

    $topPanel = New-Object System.Windows.Forms.Panel
    $topPanel.Dock = 'Top'
    $topPanel.Height = 178
    $topPanel.BackColor = $panelBg
    $topPanel.Padding = New-Object System.Windows.Forms.Padding(4)
    $titleLabel = New-Object System.Windows.Forms.Label
    $titleLabel.Dock = 'Top'
    $titleLabel.Height = 46
    $titleLabel.Text = 'RskyCMS  开发管理器'
    $titleLabel.BackColor = $panelBg
    $titleLabel.ForeColor = [System.Drawing.Color]::White
    $titleLabel.Font = $titleFont
    $titleLabel.TextAlign = 'MiddleLeft'
    $titleLabel.Padding = New-Object System.Windows.Forms.Padding(18, 0, 0, 0)

    $titleAccent = New-Object System.Windows.Forms.Panel
    $titleAccent.Dock = 'Top'
    $titleAccent.Height = 2
    $titleAccent.BackColor = $accent

    $buttonPanel = New-Object System.Windows.Forms.FlowLayoutPanel
    $buttonPanel.Dock = 'Fill'
    $buttonPanel.BackColor = $panelBg
    $buttonPanel.Padding = New-Object System.Windows.Forms.Padding(10, 8, 10, 8)
    $buttonPanel.WrapContents = $true
    $buttonPanel.AutoScroll = $true
    $topPanel.Controls.Add($buttonPanel)
    $topPanel.Controls.Add($titleAccent)
    $topPanel.Controls.Add($titleLabel)

    $status = New-Object System.Windows.Forms.Label
    $status.Dock = 'Bottom'
    $status.Height = 30
    $status.Text = "  启动模式：$mode  |  配置：$ConfigPath"
    $status.TextAlign = 'MiddleLeft'
    $status.BackColor = [System.Drawing.Color]::FromArgb(35, 35, 56)
    $status.ForeColor = $mutedColor
    $status.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9.5)
    $status.Padding = New-Object System.Windows.Forms.Padding(12, 0, 0, 0)

    $form.Controls.Add($output)
    $form.Controls.Add($listPanel)
    $form.Controls.Add($topPanel)
    $form.Controls.Add($status)

    function Add-GuiButton($text, [scriptblock]$action) {
        $btn = New-Object System.Windows.Forms.Button
        $btn.Text = $text
        $btn.AutoSize = $false
        $btn.Size = New-Object System.Drawing.Size(146, 46)
        $btn.Margin = New-Object System.Windows.Forms.Padding(4, 4, 4, 4)
        $btn.TextAlign = 'MiddleCenter'
        $btn.UseCompatibleTextRendering = $true
        $btn.UseVisualStyleBackColor = $false
        $btn.FlatStyle = 'Flat'
        $btn.FlatAppearance.BorderSize = 0
        if ($text -match '停止|退出并停服务') {
            $btn.BackColor = $danger
            $btn.FlatAppearance.MouseOverBackColor = $dangerHover
        } elseif ($text -match '退出|恢复默认') {
            $btn.BackColor = $neutral
            $btn.FlatAppearance.MouseOverBackColor = $neutralHover
        } else {
            $btn.BackColor = $accent
            $btn.FlatAppearance.MouseOverBackColor = $accentHover
        }
        $btn.ForeColor = [System.Drawing.Color]::White
        $btn.Font = New-Object System.Drawing.Font('Microsoft YaHei UI', 9, [System.Drawing.FontStyle]::Bold)
        $btn.Cursor = 'Hand'
        $btn.Add_Click($action)
        $buttonPanel.Controls.Add($btn)
    }

    function Get-CheckedIndices {
        $idx = @()
        foreach ($k in $script:CheckedStates) { if ($k -ge 0 -and $k -lt $list.Items.Count) { $idx += $k } }
        if ($idx.Count -eq 0 -and $list.SelectedIndex -ge 0) { $idx = @($list.SelectedIndex) }
        return $idx
    }

    function Refresh-ServiceList([int[]]$checkedOverride = $null) {
        if ($null -ne $checkedOverride) { $script:CheckedStates.Clear() }
        $checked = if ($null -ne $checkedOverride) { @($checkedOverride) } else { @(Get-CheckedIndices) }
        $list.Items.Clear()
        for ($i = 0; $i -lt $cfg.services.Count; $i++) {
            $svc = $cfg.services[$i]
            $state = if (Test-PortFree $svc.port) { '空闲' } else { '运行中' }
            [void]$list.Items.Add([pscustomobject]@{ Name = $svc.name; Port = $svc.port; State = $state })
        }
        foreach ($i in $checked) { if ($i -ge 0 -and $i -lt $list.Items.Count) { [void]$script:CheckedStates.Add($i) } }
        $list.Invalidate()
    }

    function Write-PendingOutput {
        foreach ($p in @($script:PendingOutput)) {
            if ($p.Color -eq 'DarkGray') { $output.SelectionColor = [System.Drawing.Color]::FromArgb(147, 147, 170) }
            elseif ($p.Color -eq 'DarkYellow') { $output.SelectionColor = [System.Drawing.Color]::FromArgb(249, 226, 175) }
            else {
                try { $output.SelectionColor = [System.Drawing.Color]::FromName($p.Color) }
                catch { $output.SelectionColor = [System.Drawing.Color]::FromArgb(205, 214, 244) }
            }
            $output.AppendText($p.Text)
        }
        $script:PendingOutput = @()
        $output.ScrollToCaret()
    }

    function Append-UiLine($text, $color) {
        if ($color -eq 'DarkGray') { $output.SelectionColor = [System.Drawing.Color]::FromArgb(147, 147, 170) }
        elseif ($color -eq 'DarkYellow') { $output.SelectionColor = [System.Drawing.Color]::FromArgb(249, 226, 175) }
        else {
            try { $output.SelectionColor = [System.Drawing.Color]::FromName($color) }
            catch { $output.SelectionColor = [System.Drawing.Color]::FromArgb(205, 214, 244) }
        }
        $output.AppendText($text + "`r`n")
        $output.ScrollToCaret()
    }

    Add-GuiButton "启动选中`nStart" {
        $c = Read-Config
        $script:ManagedPorts = @($c.services | ForEach-Object { [int]$_.port }); Update-CloseGuardPorts
        $idx = @(Get-CheckedIndices)
        if ($idx.Count -eq 0) { Write-Host '  [-] 未勾选任何服务' -ForegroundColor DarkYellow; return }
        Start-DevServices $c @($idx | ForEach-Object { $c.services[$_] }) (Get-LaunchMode $c)
        Refresh-ServiceList
    }

    Add-GuiButton "启动全部`nStart All" {
        $c = Read-Config
        $script:ManagedPorts = @($c.services | ForEach-Object { [int]$_.port }); Update-CloseGuardPorts
        $targets = @($c.services | Where-Object { $_.startDefault })
        Start-DevServices $c $targets (Get-LaunchMode $c)
        Refresh-ServiceList
    }

    Add-GuiButton "停止选中`nStop" {
        $c = Read-Config
        $idx = @(Get-CheckedIndices)
        if ($idx.Count -eq 0) { Write-Host '  [-] 未勾选任何服务' -ForegroundColor DarkYellow; return }
        foreach ($i in $idx) { Stop-ByPort $c.services[$i].port }
        Refresh-ServiceList
    }

    Add-GuiButton "升级选中`nUpgrade" {
        $c = Read-Config
        $idx = @(Get-CheckedIndices)
        if ($idx.Count -eq 0) { Write-Host '  [-] 未勾选任何服务' -ForegroundColor DarkYellow; return }
        foreach ($i in $idx) { Upgrade-Service $c.services[$i] }
    }

    Add-GuiButton "查看日志`nLogs" {
        $c = Read-Config
        $idx = @(Get-CheckedIndices)
        if ($idx.Count -eq 0) { Write-Host '  [-] 未勾选任何服务' -ForegroundColor DarkYellow; return }
        $svc = $c.services[$idx[0]]
        foreach ($path in (Get-LogPaths $svc)) {
            Write-Host "  --- $path ---" -ForegroundColor DarkGray
            if (Test-Path $path) { Get-Content -Path $path -Tail 200 | ForEach-Object { Write-Host $_ } }
            else { Write-Host '  [-] 暂无日志' -ForegroundColor DarkYellow }
        }
    }

    Add-GuiButton "打开配置`nConfig" { Start-Process notepad.exe $ConfigPath }

    Add-GuiButton "备份/复制`nBackup" {
        $c = Read-Config
        Invoke-Backup $c
    }

    Add-GuiButton "打包全部`nBuild" {
        $c = Read-Config
        Invoke-GuiBuilds $c
    }

    Add-GuiButton "启动模式`nMode" {
        $c = Read-Config
        $current = Get-LaunchMode $c
        $r = [System.Windows.Forms.MessageBox]::Show(
            "当前：$current`n`n是(Y)=hidden 后台无窗口`n否(N)=minimized 最小化窗口`n取消=visible 可见窗口",
            '选择启动窗口模式',
            [System.Windows.Forms.MessageBoxButtons]::YesNoCancel,
            [System.Windows.Forms.MessageBoxIcon]::Question)
        $newMode = if ($r -eq [System.Windows.Forms.DialogResult]::Yes) { 'hidden' }
                   elseif ($r -eq [System.Windows.Forms.DialogResult]::No) { 'minimized' }
                   elseif ($r -eq [System.Windows.Forms.DialogResult]::Cancel) { 'visible' }
                   else { $current }
        $c.launchMode = $newMode
        Save-Config $c
        $status.Text = "  启动模式：$newMode  |  配置：$ConfigPath"
    }

    Add-GuiButton "恢复默认`nReset" {
        $r = [System.Windows.Forms.MessageBox]::Show(
            '确认恢复默认配置？自定义端口/命令会丢失。',
            'RskyCMS 开发管理器',
            [System.Windows.Forms.MessageBoxButtons]::YesNo,
            [System.Windows.Forms.MessageBoxIcon]::Warning)
        if ($r -eq [System.Windows.Forms.DialogResult]::Yes) {
            Write-Config $DefaultConfig
            Write-Host '  [OK] 已恢复默认配置' -ForegroundColor Green
            $script:GuiSkipClosePrompt = $true
            $form.Close()
        }
    }

    Add-GuiButton "退出`nQuit (Q)" { $script:GuiSkipClosePrompt = $true; $form.Close() }

    Add-GuiButton "退出并停服务`nQuit+Stop (X)" {
        $c = Read-Config
        $script:ManagedPorts = @($c.services | ForEach-Object { [int]$_.port }); Update-CloseGuardPorts
        Stop-ManagedServices
        $script:GuiSkipClosePrompt = $true
        $form.Close()
    }

    $form.KeyPreview = $true
    $form.Add_KeyDown({
        param($s, $e)
        if ($e.KeyCode -eq [System.Windows.Forms.Keys]::Q) {
            $script:GuiSkipClosePrompt = $true
            $s.Close()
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
        if ($script:GuiSkipClosePrompt) { $script:GuiSkipClosePrompt = $false; return }
        if ($e.CloseReason -eq [System.Windows.Forms.CloseReason]::UserClosing -and (Test-AnyManagedPortRunning)) {
            $r = [System.Windows.Forms.MessageBox]::Show(
                "检测到项目服务仍在运行。`n`n是(Y)：退出并停止运行中的项目服务`n否(N)：退出但保留服务`n取消：不关闭启动器",
                'RskyCMS 开发管理器',
                [System.Windows.Forms.MessageBoxButtons]::YesNoCancel,
                [System.Windows.Forms.MessageBoxIcon]::Question,
                [System.Windows.Forms.MessageBoxDefaultButton]::Button3)
            if ($r -eq [System.Windows.Forms.DialogResult]::Cancel) { $e.Cancel = $true; return }
            if ($r -eq [System.Windows.Forms.DialogResult]::Yes) { Stop-ManagedServices }
        }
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
    Write-Host '  RskyCMS 开发管理器' -ForegroundColor Cyan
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
