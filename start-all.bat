@echo off
rem 兼容入口：转交给隐藏 VBS 启动器，避免直接开 cmd 窗口
start "" wscript.exe "%~dp0start-all.vbs"
exit /b
