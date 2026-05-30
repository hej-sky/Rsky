@echo off
setlocal enabledelayedexpansion

echo ========================================
echo   Batch Copy Tool
echo ========================================
echo.

echo [INFO] Current time: %date% %time%
echo.

:: Set default source directory
set "SOURCE_DIR=D:\gitee\rsky-cms"
set /p "SOURCE_DIR=Enter source directory [default: %SOURCE_DIR%]: "
if "%SOURCE_DIR%"=="" set "SOURCE_DIR=D:\gitee\rsky-cms"
echo [INFO] Source directory: %SOURCE_DIR%

if not exist "%SOURCE_DIR%" (
    echo [ERROR] Source directory does not exist!
    pause
    exit /b 1
)
echo.

:: Set default target directory
set "TARGET_DIR=W:\RskyCMS"
set /p "TARGET_DIR=Enter target directory [default: %TARGET_DIR%]: "
if "%TARGET_DIR%"=="" set "TARGET_DIR=W:\RskyCMS"
echo [INFO] Target directory: %TARGET_DIR%

if not exist "%TARGET_DIR%" (
    echo [ERROR] Target directory does not exist!
    pause
    exit /b 1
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
echo [INFO] Excluded folders: .git, .idea, node_modules
echo.

robocopy "%SOURCE_DIR%" "%DEST_DIR%" /E /XD .git .idea node_modules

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
