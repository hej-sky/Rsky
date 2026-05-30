@echo off
echo 启动后端服务...
start cmd /k "cd %~dp0..\..\backend && php think run -p 8000"

echo 等待后端启动...
timeout /t 3

echo 启动前台服务...
start cmd /k "cd %~dp0..\..\frontend && npm run dev"

echo 启动后台服务...
start cmd /k "cd %~dp0..\..\admin && npm run dev"

echo 所有服务已启动！
echo 后端 API: http://localhost:8000
echo 前台页面: http://localhost:5174
echo 后台管理: http://localhost:5173
