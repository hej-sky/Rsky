#Requires -Version 5.1
<#
.SYNOPSIS
  RskyCMS 开发管理器：按配置启动 / 停止 / 升级前后端服务。
.DESCRIPTION
  纯 PowerShell 5.1 实现，无第三方依赖。
  配置文件与本脚本同目录的 dev-config.json。
  所有服务在独立控制台窗口运行，关闭窗口即停止该服务。
#>

$ErrorActionPreference = 'Stop'

# ---------- 路径 ----------
$ScriptDir = Split-Path -Parent $MyInvocation.MyCommand.Path
$ProjectRoot = (Resolve-Path (Join-Path $ScriptDir '..\..')).Path
$ConfigPath = Join-Path $ScriptDir 'dev-config.json'

# ---------- 默认配置（配置损坏时的兜底） ----------
$DefaultConfig = @{
    version = 2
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
        @{ key='frontend'; name='前台展示'; dir='frontend'; port=5174; startCmd='npm run dev -- --port {port}'; upgradeCmd='npm update'; depsCheck='node_modules'; depsInstall='npm ci'; startDefault=$true }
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

function Start-Service($svc) {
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
    # 用 cmd /k 打开常驻窗口，title 命令设置窗口标题
    $inner = 'title ' + $title + ' && ' + $cmd
    Start-Process -FilePath 'cmd.exe' -ArgumentList @('/k', $inner) -WorkingDirectory $workDir
    Write-Host "  [OK] 已启动 $($svc.name)  ->  http://localhost:$($svc.port)" -ForegroundColor Green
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

function Edit-Config($cfg) {
    Write-Host ''
    Write-Host '  --- 修改配置 ---' -ForegroundColor Cyan
    for ($i=0; $i -lt $cfg.services.Count; $i++) {
        $s = $cfg.services[$i]
        Write-Host ("    [{0}] {1}" -f ($i+1), $s.name)
    }
    Write-Host '    [0] 返回'
    $sel = Read-Host '  选择要修改的服务编号'
    if ($sel -eq '0') { return }
    $idx = 0
    if (-not [int]::TryParse($sel, [ref]$idx) -or $idx -lt 1 -or $idx -gt $cfg.services.Count) {
        Write-Host '  [X] 无效选择' -ForegroundColor Red; return
    }
    $svc = $cfg.services[$idx-1]
    Write-Host ''
    Write-Host "  正在修改：$($svc.name)"
    Write-Host '    1) 端口      当前:' $svc.port
    Write-Host '    2) 启动命令  当前:' $svc.startCmd
    Write-Host '    3) 升级命令  当前:' $svc.upgradeCmd
    Write-Host '    4) 默认启动  当前:' $svc.startDefault
    Write-Host '    5) 显示名称  当前:' $svc.name
    Write-Host '    0) 返回'
    $field = Read-Host '  选择字段'
    switch ($field) {
        '1' {
            $v = Read-Host '  新端口(整数)'
            $pv = 0
            if ([int]::TryParse($v, [ref]$pv) -and $pv -gt 0 -and $pv -lt 65536) {
                $svc.port = $pv; Write-Config $cfg; Write-Host '  [OK] 已保存' -ForegroundColor Green
            } else { Write-Host '  [X] 端口无效' -ForegroundColor Red }
        }
        '2' { $v = Read-Host '  新启动命令({port}代表端口)'; if ($v) { $svc.startCmd=$v; Write-Config $cfg; Write-Host '  [OK] 已保存' -ForegroundColor Green } }
        '3' { $v = Read-Host '  新升级命令'; if ($v) { $svc.upgradeCmd=$v; Write-Config $cfg; Write-Host '  [OK] 已保存' -ForegroundColor Green } }
        '4' {
            $v = Read-Host '  默认启动? (y/n)'
            $svc.startDefault = ($v -match '^[yY]'); Write-Config $cfg; Write-Host '  [OK] 已保存' -ForegroundColor Green
        }
        '5' { $v = Read-Host '  新显示名称'; if ($v) { $svc.name=$v; Write-Config $cfg; Write-Host '  [OK] 已保存' -ForegroundColor Green } }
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
        Write-Host '    0) 返回'
        $c = (Read-Host '  请选择').Trim()
        switch ($c.ToUpper()) {
            '1' {
                $v = (Read-Host '  新源目录').Trim()
                $b.sourceDir = if ($v) { $v } else { '{projectRoot}' }
                Write-Config $cfg; Write-Host '  [OK] 已保存' -ForegroundColor Green
            }
            '2' {
                $v = (Read-Host '  新目标根目录').Trim()
                if ($v) { $b.targetRoot = $v; Write-Config $cfg; Write-Host '  [OK] 已保存' -ForegroundColor Green }
                else { Write-Host '  [X] 目标目录不能为空' -ForegroundColor Red }
            }
            '3' {
                $v = (Read-Host '  新排除目录(逗号分隔)').Trim()
                if ($v) {
                    $b.exclude = @($v -split '[,，]' | ForEach-Object { $_.Trim() } | Where-Object { $_ })
                    Write-Config $cfg; Write-Host '  [OK] 已保存' -ForegroundColor Green
                }
            }
            '4' {
                $b.useTimestamp = (-not $b.useTimestamp)
                Write-Config $cfg; Write-Host "  [OK] 已切换为：$($b.useTimestamp)" -ForegroundColor Green
            }
            'S' { Invoke-Backup $cfg; break }
            '0' { break }
            default { Write-Host '  [X] 无效选择' -ForegroundColor Red }
        }
        if ($c.ToUpper() -in @('S','0')) { return }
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

    # 用 robocopy 复制，/.XD 排除指定目录
    $xdArgs = @()
    foreach ($d in $b.exclude) { $xdArgs += $d }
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
            Write-Host '  按任意键返回...'
            $null = $Host.UI.RawUI.ReadKey('NoEcho,IncludeKeyDown')
            return
        }
        for ($i = 0; $i -lt $builds.Count; $i++) {
            $b = $builds[$i]
            Write-Host ("    [{0}] {1}  ({2})" -f ($i + 1), $b.name, $b.cmd)
        }
        Write-Host '    A  执行全部'
        Write-Host '    0  返回'
        $choice = (Read-Host '  请选择').Trim()

        if ($choice -eq '0' -or $choice -eq '') { return }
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

# ================= 主循环 =================
$shouldExit = $false
while (-not $shouldExit) {
    $cfg = Read-Config

    Write-Host ''
    Write-Host '============================================================' -ForegroundColor Cyan
    Write-Host '  RskyCMS 开发管理器  v2' -ForegroundColor Cyan
    Write-Host "  项目根目录：$ProjectRoot" -ForegroundColor DarkGray
    Write-Host '============================================================' -ForegroundColor Cyan
    Show-Services $cfg
    Write-Host '------------------------------------------------------------' -ForegroundColor DarkGray
    Write-Host '  A  按配置启动全部（默认启动=是）'
    Write-Host '  B  选择服务启动（可多选，如 1,3）'
    Write-Host '  C  停止服务（按服务编号）'
    Write-Host '  D  一键升级依赖（可多选 / A 全部）'
    Write-Host '  E  修改配置（端口 / 命令 / 默认启动 / 名称）'
    Write-Host '  F  查看配置文件路径'
    Write-Host '  G  备份/复制项目（源/目标路径可配置）'
    Write-Host '  H  打包构建（小程序H5 等，可多选）'
    Write-Host '  R  恢复默认配置'
    Write-Host '  0  退出'
    Write-Host '============================================================' -ForegroundColor Cyan
    $rawChoice = Read-Host '  请选择'
    $choice = if ($null -eq $rawChoice) { '0' } else { $rawChoice.Trim() }

    switch ($choice.ToUpper()) {
        'A' {
            $targets = @($cfg.services | Where-Object { $_.startDefault })
            if ($targets.Count -eq 0) { Write-Host '  [-] 没有标记为「默认启动」的服务' -ForegroundColor Yellow; break }
            Write-Host ''
            Write-Host '  预检中...' -ForegroundColor Cyan
            $prereqOk = Test-Prereq $cfg $targets
            if (-not $prereqOk) {
                $ans = Read-Host '  存在阻断项，是否仍继续启动? (y/n)'
                if ($ans -notmatch '^[yY]') { break }
            }
            Write-Host ''
            foreach ($svc in $targets) { Start-Service $svc }
            Write-Host ''
            Write-Host '  已完成。首次启动 Vite 需预构建依赖，稍等几秒再访问。' -ForegroundColor DarkGray
        }
        'B' {
            $idx = Parse-Multi (Read-Host '  输入服务编号(逗号分隔)') $cfg.services.Count
            if ($idx.Count -eq 0) { Write-Host '  [-] 未选择' -ForegroundColor Yellow; break }
            $targets = @($idx | ForEach-Object { $cfg.services[$_] })
            Write-Host ''
            Write-Host '  预检中...' -ForegroundColor Cyan
            $prereqOk = Test-Prereq $cfg $targets
            if (-not $prereqOk) {
                $ans = Read-Host '  存在阻断项，是否仍继续启动? (y/n)'
                if ($ans -notmatch '^[yY]') { break }
            }
            Write-Host ''
            foreach ($svc in $targets) { Start-Service $svc }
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
        'R' {
            $ans = Read-Host '  确认恢复默认配置? 当前自定义端口/命令将丢失 (y/n)'
            if ($ans -match '^[yY]') { Write-Config $DefaultConfig; Write-Host '  [OK] 已恢复默认配置' -ForegroundColor Green }
        }
        '0' { Write-Host '  再见！' -ForegroundColor Cyan; $shouldExit = $true }
        default { Write-Host '  [X] 无效选择' -ForegroundColor Red }
    }
    if (-not $shouldExit) {
        Write-Host ''
        $null = Read-Host '  按回车返回主菜单'
    }
}
