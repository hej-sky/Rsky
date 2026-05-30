<#
.SYNOPSIS
    RskyCMS 全量检查脚本
.DESCRIPTION
    在代码变更（模块移除、功能更新等）后执行系统性检查，确保没有编译错误、构建失败和路由残留。
.EXAMPLE
    .\full-check.ps1
    .\full-check.ps1 -BackendOnly
    .\full-check.ps1 -FrontendOnly
    .\full-check.ps1 -SkipBuild
    .\full-check.ps1 -SkipTests
#>

param(
    [switch]$BackendOnly,
    [switch]$FrontendOnly,
    [switch]$SkipBuild,
    [switch]$SkipTests
)

# ==================== 配置 ====================
$rootDir = Resolve-Path "$PSScriptRoot\..\.."
$backendDir = "$rootDir\backend"
$frontendDir = "$rootDir\frontend"
$adminDir = "$rootDir\admin"

# 已移除的模块列表（用于路由残留检查）
$removedModules = @("feedback", "survey")

# 错误计数器
$script:totalErrors = 0
$script:totalChecks = 0
$script:passedChecks = 0

# ==================== 辅助函数 ====================
function Write-CheckHeader {
    param([string]$Title)
    Write-Host "`n========================================" -ForegroundColor Cyan
    Write-Host "  $Title" -ForegroundColor Cyan
    Write-Host "========================================" -ForegroundColor Cyan
}

function Write-CheckResult {
    param(
        [string]$CheckName,
        [bool]$Passed,
        [string]$Message = ""
    )
    $script:totalChecks++
    if ($Passed) {
        $script:passedChecks++
        Write-Host "  [PASS] $CheckName" -ForegroundColor Green
    } else {
        $script:totalErrors++
        Write-Host "  [FAIL] $CheckName" -ForegroundColor Red
        if ($Message) {
            Write-Host "         $Message" -ForegroundColor Yellow
        }
    }
}

function Write-Summary {
    Write-Host "`n========================================" -ForegroundColor $(if ($script:totalErrors -eq 0) { "Green" } else { "Red" })
    Write-Host "  检查完成" -ForegroundColor $(if ($script:totalErrors -eq 0) { "Green" } else { "Red" })
    Write-Host "========================================" -ForegroundColor $(if ($script:totalErrors -eq 0) { "Green" } else { "Red" })
    Write-Host "  总检查项: $($script:totalChecks)"
    Write-Host "  通过: $($script:passedChecks)" -ForegroundColor Green
    Write-Host "  失败: $($script:totalErrors)" -ForegroundColor $(if ($script:totalErrors -eq 0) { "Green" } else { "Red" })
    Write-Host "========================================`n" -ForegroundColor $(if ($script:totalErrors -eq 0) { "Green" } else { "Red" })
}

# ==================== 后端检查 ====================
function Run-BackendChecks {
    Write-CheckHeader "后端检查"

    # 1. PHP 语法检查
    Write-Host "`n[1/4] PHP 语法检查..." -ForegroundColor White
    $phpFiles = @(
        "route\app.php",
        "app\controller\admin\Dashboard.php",
        "app\middleware\PermissionCheck.php"
    )
    
    $syntaxPassed = $true
    foreach ($file in $phpFiles) {
        $fullPath = "$backendDir\$file"
        if (Test-Path $fullPath) {
            $result = & php -l $fullPath 2>&1
            if ($LASTEXITCODE -ne 0) {
                $syntaxPassed = $false
            }
        }
    }
    Write-CheckResult "PHP语法检查" $syntaxPassed

    # 2. Composer autoload 检查
    Write-Host "`n[2/4] Composer autoload 重建..." -ForegroundColor White
    Set-Location $backendDir
    $composerResult = & composer dump-autoload 2>&1
    $composerPassed = $LASTEXITCODE -eq 0
    Write-CheckResult "Composer autoload重建" $composerPassed

    # 3. 路由残留检查
    Write-Host "`n[3/4] 路由残留检查..." -ForegroundColor White
    $routeLeftovers = @()
    
    foreach ($module in $removedModules) {
        # 检查路由文件
        $routeFile = "$backendDir\route\app.php"
        if (Test-Path $routeFile) {
            $routeContent = Get-Content $routeFile -Raw
            if ($routeContent -match "'$module'" -or $routeContent -match "\""$module\""" -or $routeContent -match "$module/") {
                $routeLeftovers += "route/app.php 中仍存在 '$module' 相关路由"
            }
        }
        
        # 检查权限中间件
        $permFile = "$backendDir\app\middleware\PermissionCheck.php"
        if (Test-Path $permFile) {
            $permContent = Get-Content $permFile -Raw
            if ($permContent -match "'$module'" -or $permContent -match "\""$module\""" -or $permContent -match "/module/$module") {
                $routeLeftovers += "PermissionCheck.php 中仍存在 '$module' 权限配置"
            }
        }
        
        # 检查 Dashboard
        $dashFile = "$backendDir\app\controller\admin\Dashboard.php"
        if (Test-Path $dashFile) {
            $dashContent = Get-Content $dashFile -Raw
            if ($dashContent -match "case '$module'" -or $dashContent -match "modules\\$module") {
                $routeLeftovers += "Dashboard.php 中仍存在 '$module' 统计代码"
            }
        }
        
        # 检查 composer.json autoload
        $composerJson = "$backendDir\composer.json"
        if (Test-Path $composerJson) {
            $composerContent = Get-Content $composerJson -Raw
            if ($composerContent -match "modules/$module") {
                $routeLeftovers += "composer.json autoload 中仍存在 '$module' 命名空间"
            }
        }
    }
    
    $routeClean = $routeLeftovers.Count -eq 0
    Write-CheckResult "路由残留检查" $routeClean ($routeLeftovers -join "; ")

    # 4. 模块目录残留检查
    Write-Host "`n[4/4] 模块目录检查..." -ForegroundColor White
    $dirLeftovers = @()
    foreach ($module in $removedModules) {
        $moduleDir = "$backendDir\modules\$module"
        if (Test-Path $moduleDir) {
            $dirLeftovers += "模块目录仍存在: $moduleDir"
        }
    }
    $dirsClean = $dirLeftovers.Count -eq 0
    Write-CheckResult "模块目录检查" $dirsClean ($dirLeftovers -join "; ")
}

# ==================== 前端检查 ====================
function Run-FrontendChecks {
    Write-CheckHeader "前端检查"

    # 1. 路由残留检查
    Write-Host "`n[1/4] 路由残留检查..." -ForegroundColor White
    $routeLeftovers = @()
    
    foreach ($module in $removedModules) {
        $routeFile = "$frontendDir\src\router\index.ts"
        if (Test-Path $routeFile) {
            $routeContent = Get-Content $routeFile -Raw
            if ($routeContent -match "$module" -or $routeContent -match "\/module\/$module" -or $routeContent -match "$module-list") {
                $routeLeftovers += "router/index.ts 中仍存在 '$module' 路由配置"
            }
        }
        
        # 检查 views 目录
        $moduleViews = "$frontendDir\src\views\modules\$module"
        if (Test-Path $moduleViews) {
            $routeLeftovers += "views/modules/$module 目录仍存在"
        }
        
        # 检查 constants
        $constFile = "$frontendDir\src\constants\${module}-dict.ts"
        if (Test-Path $constFile) {
            $routeLeftovers += "constants/${module}-dict.ts 仍存在"
        }
        
        # 检查 composables
        $compFile = "$frontendDir\src\composables\use${($module.Substring(0,1).ToUpper() + $module.Substring(1))}Dict.ts"
        if (Test-Path $compFile) {
            $routeLeftovers += "composables/use${($module.Substring(0,1).ToUpper() + $module.Substring(1))}Dict.ts 仍存在"
        }
    }
    
    $routeClean = $routeLeftovers.Count -eq 0
    Write-CheckResult "前端路由残留检查" $routeClean ($routeLeftovers -join "; ")

    # 2. 单元测试
    if (-not $SkipTests) {
        Write-Host "`n[2/4] 前端单元测试..." -ForegroundColor White
        Set-Location $frontendDir
        $testResult = & npm run test:run 2>&1 | Out-String
        $testPassed = $LASTEXITCODE -eq 0
        Write-CheckResult "前端单元测试" $testPassed
    } else {
        Write-Host "`n[2/4] 跳过单元测试" -ForegroundColor Gray
    }

    # 3. TypeScript 类型检查
    if (-not $SkipBuild) {
        Write-Host "`n[3/4] TypeScript 类型检查..." -ForegroundColor White
        Set-Location $frontendDir
        $tscResult = & npx vue-tsc --noEmit 2>&1 | Out-String
        # 注意：项目已有TS错误（非本次移除导致），这里只检查是否新增
        $tscErrors = ($tscResult | Select-String "error TS").Count
        Write-Host "         TypeScript 错误数: $tscErrors" -ForegroundColor $(if ($tscErrors -eq 0) { "Green" } else { "Yellow" })
        Write-CheckResult "TypeScript类型检查" ($tscErrors -eq 0) "存在 $tscErrors 个TS错误（可能是预先存在的）"
    } else {
        Write-Host "`n[3/4] 跳过 TypeScript 类型检查" -ForegroundColor Gray
    }

    # 4. 构建测试
    if (-not $SkipBuild) {
        Write-Host "`n[4/4] 前端构建测试..." -ForegroundColor White
        Set-Location $frontendDir
        $buildResult = & npm run build 2>&1 | Out-String
        $buildPassed = $LASTEXITCODE -eq 0
        Write-CheckResult "前端构建测试" $buildPassed
    } else {
        Write-Host "`n[4/4] 跳过前端构建测试" -ForegroundColor Gray
    }
}

# ==================== Admin 检查 ====================
function Run-AdminChecks {
    Write-CheckHeader "Admin 后台检查"

    # 1. 路由残留检查
    Write-Host "`n[1/3] 路由残留检查..." -ForegroundColor White
    $routeLeftovers = @()
    
    foreach ($module in $removedModules) {
        # 检查 views 目录
        $moduleViews = "$adminDir\src\views\modules\$module"
        if (Test-Path $moduleViews) {
            $routeLeftovers += "views/modules/$module 目录仍存在"
        }
        
        # 检查 Dashboard
        $dashFile = "$adminDir\src\views\Dashboard.vue"
        if (Test-Path $dashFile) {
            $dashContent = Get-Content $dashFile -Raw
            if ($dashContent -match "$module") {
                $routeLeftovers += "Dashboard.vue 中仍存在 '$module' 引用"
            }
        }
        
        # 检查 constants
        $constFile = "$adminDir\src\constants\${module}-dict.ts"
        if (Test-Path $constFile) {
            $routeLeftovers += "constants/${module}-dict.ts 仍存在"
        }
    }
    
    $routeClean = $routeLeftovers.Count -eq 0
    Write-CheckResult "Admin路由残留检查" $routeClean ($routeLeftovers -join "; ")

    # 2. TypeScript 类型检查
    if (-not $SkipBuild) {
        Write-Host "`n[2/3] TypeScript 类型检查..." -ForegroundColor White
        Set-Location $adminDir
        $tscResult = & npx vue-tsc --noEmit 2>&1 | Out-String
        $tscErrors = ($tscResult | Select-String "error TS").Count
        Write-Host "         TypeScript 错误数: $tscErrors" -ForegroundColor $(if ($tscErrors -eq 0) { "Green" } else { "Yellow" })
        Write-CheckResult "TypeScript类型检查" ($tscErrors -eq 0) "存在 $tscErrors 个TS错误（可能是预先存在的）"
    } else {
        Write-Host "`n[2/3] 跳过 TypeScript 类型检查" -ForegroundColor Gray
    }

    # 3. 构建测试
    if (-not $SkipBuild) {
        Write-Host "`n[3/3] Admin 构建测试..." -ForegroundColor White
        Set-Location $adminDir
        $buildResult = & npm run build 2>&1 | Out-String
        $buildPassed = $LASTEXITCODE -eq 0
        Write-CheckResult "Admin构建测试" $buildPassed
    } else {
        Write-Host "`n[3/3] 跳过 Admin 构建测试" -ForegroundColor Gray
    }
}

# ==================== 公共文件检查 ====================
function Run-PublicFileChecks {
    Write-CheckHeader "公共资源检查"

    $leftovers = @()
    
    foreach ($module in $removedModules) {
        # 检查 public 目录下的模块相关文件
        $publicDirs = @(
            "$backendDir\public\h5\$module",
            "$backendDir\public\admin-cdn"
        )
        
        foreach ($dir in $publicDirs) {
            if (Test-Path "$dir" -ErrorAction SilentlyContinue) {
                $files = Get-ChildItem "$dir" -Recurse -Filter "*$module*" -ErrorAction SilentlyContinue
                if ($files) {
                    foreach ($f in $files) {
                        $leftovers += "公共文件仍存在: $($f.FullName.Replace($rootDir, ''))"
                    }
                }
            }
        }
        
        # 检查 static 目录
        $staticDirs = @(
            "$backendDir\public\static\img\$module",
            "$backendDir\public\static\images\active\$module",
            "$backendDir\public\static\js"
        )
        
        foreach ($dir in $staticDirs) {
            if (Test-Path "$dir" -ErrorAction SilentlyContinue) {
                $files = Get-ChildItem "$dir" -Filter "*$module*" -ErrorAction SilentlyContinue
                if ($files) {
                    foreach ($f in $files) {
                        $leftovers += "静态文件仍存在: $($f.FullName.Replace($rootDir, ''))"
                    }
                }
            }
        }
    }
    
    $clean = $leftovers.Count -eq 0
    Write-CheckResult "公共资源检查" $clean ($leftovers -join "; ")
}

# ==================== 主执行流程 ====================
Write-Host "RskyCMS 全量检查脚本" -ForegroundColor Cyan
Write-Host "项目根目录: $rootDir" -ForegroundColor Gray
Write-Host "已移除模块: $($removedModules -join ', ')" -ForegroundColor Gray

$startTime = Get-Date

if (-not $FrontendOnly) {
    Run-BackendChecks
}

if (-not $BackendOnly) {
    Run-FrontendChecks
    Run-AdminChecks
}

if (-not $BackendOnly -and -not $FrontendOnly) {
    Run-PublicFileChecks
}

$endTime = Get-Date
$duration = ($endTime - $startTime).TotalSeconds

Write-Host "`n检查耗时: $([math]::Round($duration, 2)) 秒" -ForegroundColor Gray
Write-Summary

# 退出码
if ($script:totalErrors -gt 0) {
    exit 1
}
exit 0
