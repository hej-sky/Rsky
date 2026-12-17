# RskyCMS 前端一键打包部署脚本
# 功能：构建 admin 和 frontend 项目，并部署到 backend/public 目录

# 设置错误处理策略：遇到错误立即停止
$ErrorActionPreference = "Stop"

# 设置控制台输出编码为 UTF-8，确保中文正常显示
[Console]::OutputEncoding = [System.Text.Encoding]::UTF8
$OutputEncoding = [System.Text.Encoding]::UTF8

# ========================================
# 定义目录路径
# ========================================

# 计算项目根目录（脚本位于 tool/build-deploy/，向上两级到根目录）
$ProjectRoot = Split-Path (Split-Path $PSScriptRoot -Parent) -Parent

# 前端项目目录
$AdminDir    = Join-Path $ProjectRoot "admin"      # 管理后台源码目录
$FrontendDir = Join-Path $ProjectRoot "frontend"    # 前台页面源码目录

# 后端部署目标目录
$BackendPublic = Join-Path $ProjectRoot "backend\public"
$AdminAppDir   = Join-Path $BackendPublic "admin"   # 管理后台部署目录
$AppDir        = Join-Path $BackendPublic "app"     # 前台页面部署目录

# ========================================
# 打印脚本标题
# ========================================
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  RskyCMS 前端一键打包部署" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# ========================================
# 第0步：选择打包环境
# ========================================
Write-Host "请选择打包环境：" -ForegroundColor Yellow
Write-Host ""
Write-Host "  [1] 开发环境 (development)" -ForegroundColor White
Write-Host "      - 使用 .env.development 配置" -ForegroundColor Gray
Write-Host "      - 保留 console 日志" -ForegroundColor Gray
Write-Host ""
Write-Host "  [2] 生产环境 (production)" -ForegroundColor White
Write-Host "      - 使用 .env.production 配置" -ForegroundColor Gray
Write-Host "      - 移除所有 console 日志" -ForegroundColor Gray
Write-Host ""

$envChoice = Read-Host "请输入选项 (1 或 2，默认 2)"

if ($envChoice -eq "1") {
    $BuildMode = "development"
    $EnvFile = ".env.development"
    $BuildCommand = "npm run build"
    $EnvLabel = "开发环境"
} else {
    $BuildMode = "production"
    $EnvFile = ".env.production"
    $BuildCommand = "npm run build:prod"
    $EnvLabel = "生产环境"
}

Write-Host ""
Write-Host "已选择: $EnvLabel ($BuildMode)" -ForegroundColor Green
Write-Host "  使用配置文件: $EnvFile" -ForegroundColor Gray
Write-Host "  执行命令: $BuildCommand" -ForegroundColor Gray
Write-Host ""

# ========================================
# 第1步：构建 admin 管理后台项目
# ========================================
Write-Host "[1/4] 构建 admin 项目 ($EnvLabel)..." -ForegroundColor Yellow
Set-Location $AdminDir
Invoke-Expression $BuildCommand

# 检查构建是否成功（npm 退出码为 0 表示成功）
if ($LASTEXITCODE -ne 0) {
    Write-Host "错误: admin 构建失败!" -ForegroundColor Red
    exit 1
}
Write-Host "admin 构建成功!" -ForegroundColor Green
Write-Host ""

# ========================================
# 第2步：构建 frontend 前台项目
# ========================================
Write-Host "[2/4] 构建 frontend 项目 ($EnvLabel)..." -ForegroundColor Yellow
Set-Location $FrontendDir
Invoke-Expression $BuildCommand

# 检查构建是否成功
if ($LASTEXITCODE -ne 0) {
    Write-Host "错误: frontend 构建失败!" -ForegroundColor Red
    exit 1
}
Write-Host "frontend 构建成功!" -ForegroundColor Green
Write-Host ""

# ========================================
# 第3步：验证构建输出目录是否存在
# ========================================
Write-Host "[3/4] 验证构建输出..." -ForegroundColor Yellow

# npm run build 生成的 dist 目录
$AdminDist    = Join-Path $AdminDir "dist"
$FrontendDist = Join-Path $FrontendDir "dist"

# 检查 admin 构建输出是否存在
if (-not (Test-Path $AdminDist)) {
    Write-Host "错误: admin dist 目录不存在!" -ForegroundColor Red
    exit 1
}

# 检查 frontend 构建输出是否存在
if (-not (Test-Path $FrontendDist)) {
    Write-Host "错误: frontend dist 目录不存在!" -ForegroundColor Red
    exit 1
}
Write-Host "构建输出验证通过!" -ForegroundColor Green
Write-Host ""

# ========================================
# 第4步：清空旧文件并部署新文件
# ========================================
Write-Host "[4/4] 部署到 backend/public..." -ForegroundColor Yellow

# --- 清空 admin/app 部署目录 ---
# 安全(2026-12-17): 删除前先将旧目录备份为 .bak（可回滚），避免误删人工放入的静态文件。
# 备份目录名带时间戳，同一秒内多次部署用 GUID 后缀避免冲突。
function Clear-DeployDir([string]$dir) {
    if (-not (Test-Path $dir)) { return }
    $bak = "$dir.bak"
    if (Test-Path $bak) {
        $bak = "$($bak)-$([guid]::NewGuid().ToString('N').Substring(0,8))"
    }
    try {
        Move-Item -Path $dir -Destination $bak -Force -ErrorAction Stop
        Write-Host "  旧目录已备份: $bak" -ForegroundColor DarkGray
    } catch {
        Write-Host "  [警告] 备份失败，跳过删除以避免数据丢失: $dir" -ForegroundColor Yellow
        throw
    }
}
Clear-DeployDir $AdminAppDir
New-Item -Path $AdminAppDir -ItemType Directory -Force | Out-Null
Clear-DeployDir $AppDir
New-Item -Path $AppDir -ItemType Directory -Force | Out-Null

# --- 复制 admin 构建文件 ---
Write-Host "  复制 admin 文件..." -ForegroundColor Gray
Copy-Item -Path "$AdminDist\*" -Destination $AdminAppDir -Recurse -Force

# --- 复制 frontend 构建文件 ---
Write-Host "  复制 frontend 文件..." -ForegroundColor Gray
Copy-Item -Path "$FrontendDist\*" -Destination $AppDir -Recurse -Force

# ========================================
# 部署完成，打印结果
# ========================================
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  部署完成!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "  打包环境: $EnvLabel ($BuildMode)" -ForegroundColor White
Write-Host "  admin: $AdminAppDir" -ForegroundColor White
Write-Host "  app:   $AppDir" -ForegroundColor White
Write-Host ""

# 返回项目根目录
Set-Location $ProjectRoot
