# build-exe.ps1 —— 一键编译开发管理器 exe（通用：项目名 / 图标 / 项目根 读 project-config.json）
# 用法（在任意机器同步代码后执行）：
#   powershell -ExecutionPolicy Bypass -File build-exe.ps1 [-Version 1.3.2]
# 说明：
#   - 源码 dev-manager.ps1 与图标（project-config.json 的 icon，缺省 dev-manager.ico）均在仓库中
#   - 默认版本号读 project-config.json 的 launcherVersion（未配置时回退 1.3.2），避免编译出的 exe 版本号与仓库不一致
#   - 输出到项目根目录的 dev-manager.exe（项目根读 project-config.json 的 projectRoot，缺省按 ..\.. 推断）
#   - 编译器 PS2EXE 不入库（.gitignore 已排除），本脚本自动获取：
#     1) 优先用本目录已有的 ps2exe.ps1（之前本地编译过就会存在）
#     2) 没有则从 PowerShell Gallery 安装 ps2exe 模块（一次性，约 100KB）
param([string]$Version = '')

$ErrorActionPreference = 'Stop'
$dir = Split-Path -Parent $MyInvocation.MyCommand.Path
$src = Join-Path $dir 'dev-manager.ps1'

# 读项目档案：项目名（exe 标题/产品名）、图标、项目根；缺省按 tool\dev-launcher 的默认层级推断
$projName = Split-Path -Leaf (Split-Path -Parent (Split-Path -Parent $dir))
$projRootRel = '..\..'
$iconRel = 'dev-manager.ico'
$pcPath = Join-Path $dir 'project-config.json'
if (Test-Path $pcPath) {
    try {
        $pc = Get-Content $pcPath -Raw -Encoding UTF8 | ConvertFrom-Json
        if ($pc.projectName) { $projName = [string]$pc.projectName }
        if ($pc.projectRoot) { $projRootRel = [string]$pc.projectRoot }
        if ($pc.icon) { $iconRel = [string]$pc.icon }
        if (-not $Version -and $pc.launcherVersion) { $Version = [string]$pc.launcherVersion }
    } catch { Write-Host "[!] project-config.json 解析失败，按缺省值编译：$($_.Exception.Message)" -ForegroundColor Yellow }
}
if (-not $Version) { $Version = '1.3.2' }
$root = Join-Path $dir $projRootRel
if (-not (Test-Path $root)) { $root = Split-Path -Parent (Split-Path -Parent $dir) }
$root = (Resolve-Path $root).Path
$ico = Join-Path $dir $iconRel
if (-not (Test-Path $ico)) { $ico = Join-Path $dir 'dev-manager.ico' }
$out = Join-Path $root 'dev-manager.exe'

foreach ($f in @($src, $ico)) {
    if (-not (Test-Path $f)) { Write-Host "[X] 缺少必要文件: $f" -ForegroundColor Red; exit 1 }
}

$localPs2exe = Join-Path $dir 'ps2exe.ps1'
if (Test-Path $localPs2exe) {
    Write-Host '[i] 使用本地 ps2exe.ps1' -ForegroundColor DarkGray
    . $localPs2exe
}
else {
    if (-not (Get-Module -ListAvailable ps2exe)) {
        Write-Host '[i] 首次编译：从 PowerShell Gallery 安装 ps2exe 模块（一次性）...' -ForegroundColor Cyan
        try {
            [Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12
            Install-Module ps2exe -Scope CurrentUser -Force -AllowClobber
        }
        catch {
            Write-Host "[X] 模块安装失败：$($_.Exception.Message)" -ForegroundColor Red
            Write-Host '    可手动下载: https://www.powershellgallery.com/packages/ps2exe' -ForegroundColor Yellow
            Write-Host '    下载 nupkg 改后缀 zip 解压，把 ps2exe.ps1 放到本目录后再运行本脚本' -ForegroundColor Yellow
            exit 1
        }
    }
    Import-Module ps2exe
}

Write-Host "[i] 开始编译 $projName v$Version ..." -ForegroundColor Cyan
Invoke-ps2exe -inputFile $src -outputFile $out -noConsole -x64 -iconFile $ico `
    -title "$projName 开发管理器" -product $projName -copyright $projName -version $Version

if (Test-Path $out) {
    $exe = Get-Item $out
    Write-Host "[OK] 编译完成: $out ($([Math]::Round($exe.Length/1KB)) KB)" -ForegroundColor Green
}
else {
    Write-Host '[X] 编译失败：未生成输出文件，请查看上方错误' -ForegroundColor Red
    exit 1
}
