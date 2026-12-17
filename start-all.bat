@echo off
rem Entry stub: forward to start-all.vbs (avoid showing cmd window)
start "" wscript.exe "%~dp0start-all.vbs"
exit /b
