@echo off
setlocal enabledelayedexpansion

chcp 65001 >nul 2>&1

set "SCRIPT_DIR=%~dp0"

echo ============================================
echo      CMS Name Batch Replacement Tool
echo ============================================
echo.
echo Script directory: %SCRIPT_DIR%
echo.

python --version >nul 2>&1
if %errorlevel% neq 0 (
    echo [ERROR] Python not found. Please install Python 3.x
    echo Download: https://www.python.org/downloads/
    echo.
    echo Press any key to exit...
    pause >nul
    exit /b 1
)

python --version
echo.

echo Please select replacement mode:
echo.
echo   1. Full - Replace all names including copyright
echo   2. Reserved - Keep copyright names
echo   3. Dry run - Preview changes without modifying
echo.
set /p mode="Enter option (1/2/3): "

if "%mode%"=="1" goto full
if "%mode%"=="2" goto reserved
if "%mode%"=="3" goto dryrun
echo [ERROR] Invalid option
echo.
pause
exit /b 1

:full
echo.
set /p cms_name="1. Enter CMS Chinese name: "
set /p english_name="2. Enter CMS English name (first letter uppercase): "
set /p camel_name="3. Enter camelCase name (first letter lowercase): "
python "%SCRIPT_DIR%rename_cms.py" --name "%cms_name%" --english "%english_name%" --camel "%camel_name%"
goto end

:reserved
echo.
set /p cms_name="1. Enter CMS Chinese name: "
set /p english_name="2. Enter CMS English name (first letter uppercase): "
set /p camel_name="3. Enter camelCase name (first letter lowercase): "
python "%SCRIPT_DIR%rename_cms.py" --name "%cms_name%" --english "%english_name%" --camel "%camel_name%" --reserved
goto end

:dryrun
echo.
set /p cms_name="1. Enter CMS Chinese name: "
set /p english_name="2. Enter CMS English name (first letter uppercase): "
set /p camel_name="3. Enter camelCase name (first letter lowercase): "
python "%SCRIPT_DIR%rename_cms.py" --name "%cms_name%" --english "%english_name%" --camel "%camel_name%" --dry-run
goto end

:end
echo.
echo Press any key to exit...
pause >nul