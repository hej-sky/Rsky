#!/bin/bash
SCRIPT_DIR=$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)

echo "启动后端服务..."
cd "$SCRIPT_DIR/../../backend" && php think run -p 8000 &

echo "等待后端启动..."
sleep 3

echo "启动前台服务..."
cd "$SCRIPT_DIR/../../frontend" && npm run dev &

echo "启动后台服务..."
cd "$SCRIPT_DIR/../../admin" && npm run dev &

echo "所有服务已启动！"
echo "后端 API: http://localhost:8000"
echo "前台页面: http://localhost:5174"
echo "后台管理: http://localhost:5173"