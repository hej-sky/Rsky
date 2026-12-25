@echo off
echo 启动后端服务...
start "后端" /d "%~dp0..\..\backend" cmd /k php think run -p 8000

echo 等待后端启动...
timeout /t 3

echo 启动前台服务...
start "前台" /d "%~dp0..\..\frontend" cmd /k npm run dev

echo 启动后台服务...
start "后台" /d "%~dp0..\..\admin" cmd /k npm run dev

echo 所有服务已启动！
echo 后端 API: http://localhost:8000
echo 前台页面: http://localhost:5174
echo 后台管理: http://localhost:5173
