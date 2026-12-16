@echo off
setlocal
title RskyCMS 开发管理器

rem ============================================================
rem  RskyCMS 开发管理器 - 双击入口
rem  实际逻辑在 tool\dev-launcher\dev-manager.ps1
rem  配置在 tool\dev-launcher\dev-config.json
rem ============================================================

set "ROOT=%~dp0"
if "%ROOT:~-1%"=="\" set "ROOT=%ROOT:~0,-1%"
set "PS1=%ROOT%\tool\dev-launcher\dev-manager.ps1"

if not exist "%PS1%" (
  echo [错误] 找不到核心脚本：%PS1%
  pause
  exit /b 1
)

rem 用 Windows PowerShell 5.1 + Bypass 执行策略运行核心脚本
powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%PS1%"

endlocal
