# build-exe.ps1 —— 一键编译 RskyCMS 开发管理器 exe
# 用法（在任意机器同步代码后执行）：
#   powershell -ExecutionPolicy Bypass -File build-exe.ps1 [-Version 1.2.5]
# 说明：
#   - 源码 dev-manager.ps1 与图标 dev-manager.ico 均在仓库中
#   - 编译器 PS2EXE 不入库（.gitignore 已排除），本脚本自动获取：
#     1) 优先用本目录已有的 ps2exe.ps1（之前本地编译过就会存在）
#     2) 没有则从 PowerShell Gallery 安装 ps2exe 模块（一次性，约 100KB）
param([string]$Version = '1.2.5')

$ErrorActionPreference = 'Stop'
$dir = Split-Path -Parent $MyInvocation.MyCommand.Path
$src = Join-Path $dir 'dev-manager.ps1'
$ico = Join-Path $dir 'dev-manager.ico'
$root = Split-Path -Parent (Split-Path -Parent $dir)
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

Write-Host "[i] 开始编译 v$Version ..." -ForegroundColor Cyan
Invoke-ps2exe -inputFile $src -outputFile $out -noConsole -x64 -iconFile $ico `
    -title 'RskyCMS 开发管理器' -product 'RskyCMS' -copyright 'RskyCMS' -version $Version

if (Test-Path $out) {
    $exe = Get-Item $out
    Write-Host "[OK] 编译完成: $out ($([Math]::Round($exe.Length/1KB)) KB)" -ForegroundColor Green
}
else {
    Write-Host '[X] 编译失败：未生成输出文件，请查看上方错误' -ForegroundColor Red
    exit 1
}
