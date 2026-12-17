@echo off
setlocal enabledelayedexpansion

echo ========================================
echo   Batch Copy Tool
echo ========================================
echo.

echo [INFO] Current time: %date% %time%
echo.

:: Set default source directory = this script's folder (project root), no hardcoded path
for %%I in ("%~dp0.") do set "DEFAULT_SOURCE=%%~fI"
set "SOURCE_DIR=%DEFAULT_SOURCE%"
set /p "INPUT=Enter source directory [default: %DEFAULT_SOURCE%]: "
if not defined INPUT (
    echo [INFO] Using default: %SOURCE_DIR%
) else (
    set "SOURCE_DIR=!INPUT!"
)
echo [INFO] Source directory: %SOURCE_DIR%

if not exist "%SOURCE_DIR%" (
    echo [ERROR] Source directory does not exist!
    pause
    exit /b 1
)
echo.

:: Set default target directory
set "DEFAULT_TARGET=W:\RskyCMS"
set "TARGET_DIR=%DEFAULT_TARGET%"
set /p "INPUT=Enter target directory [default: %DEFAULT_TARGET%]: "
if not defined INPUT (
    echo [INFO] Using default: %TARGET_DIR%
) else (
    set "TARGET_DIR=!INPUT!"
)
echo [INFO] Target directory: %TARGET_DIR%

:: Auto-create target directory (missing drive letter still fails with a clear hint)
if not exist "%TARGET_DIR%" (
    echo [INFO] Target does not exist, creating: %TARGET_DIR%
    mkdir "%TARGET_DIR%" 2>nul
    if not exist "%TARGET_DIR%" (
        echo [ERROR] Cannot create target directory. Check the drive letter / path and try again.
        pause
        exit /b 1
    )
)
echo.

:: Generate timestamp using PowerShell
for /f "tokens=*" %%t in ('powershell -command "Get-Date -Format 'yyyyMMdd_HHmmss'"') do set "TIMESTAMP=%%t"
echo [INFO] Timestamp: %TIMESTAMP%

set "DEST_DIR=%TARGET_DIR%\%TIMESTAMP%"

:: Create target folder
echo [INFO] Creating target folder: %DEST_DIR%
mkdir "%DEST_DIR%"
echo.

:: Use robocopy to copy files, exclude specified folders
echo [INFO] Starting copy...
echo [INFO] From: %SOURCE_DIR%
echo [INFO] To: %DEST_DIR%
echo [INFO] Excluded folders: .git, .idea, node_modules, .cargo, .backup, .arts, .codeartsdoer, .screenshots, .security, .tool, .trae, .loomy-browser-downloads
echo.

robocopy "%SOURCE_DIR%" "%DEST_DIR%" /E /XD .git .idea node_modules .cargo .backup .arts .codeartsdoer .screenshots .security .tool .trae .loomy-browser-downloads

if errorlevel 8 (
    echo.
    echo [ERROR] Copy failed!
) else (
    echo.
    echo [SUCCESS] Copy completed!
    echo [Target path] %DEST_DIR%
)

echo.
echo ========================================
echo   Done!
echo ========================================
echo.
echo Press any key to exit...
pause >nul
