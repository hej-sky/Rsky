import os
import sys
import subprocess
import time
import platform

def get_script_dir():
    return os.path.dirname(os.path.abspath(sys.argv[0]))

def main():
    script_dir = get_script_dir()
    os_name = platform.system()
    
    print(f"检测到操作系统: {os_name}")
    print(f"脚本所在目录: {script_dir}")
    print()
    
    project_root = os.path.dirname(os.path.dirname(script_dir))
    
    backend_dir = os.path.join(project_root, "backend")
    frontend_dir = os.path.join(project_root, "frontend")
    admin_dir = os.path.join(project_root, "admin")
    
    processes = []
    
    print("启动后端服务...")
    if os_name == "Windows":
        backend_cmd = ["cmd", "/k", f'cd /d "{backend_dir}" && php think run -p 8000']
    else:
        backend_cmd = ["bash", "-c", f"cd '{backend_dir}' && php think run -p 8000"]
    
    try:
        if os_name == "Windows":
            backend_proc = subprocess.Popen(backend_cmd, creationflags=subprocess.CREATE_NEW_CONSOLE)
        else:
            backend_proc = subprocess.Popen(backend_cmd)
        processes.append(("后端服务", backend_proc))
    except Exception as e:
        print(f"启动后端服务失败: {e}")
    
    print("等待后端启动...")
    time.sleep(3)
    
    print("启动前台服务...")
    if os_name == "Windows":
        frontend_cmd = ["cmd", "/k", f'cd /d "{frontend_dir}" && npm run dev']
    else:
        frontend_cmd = ["bash", "-c", f"cd '{frontend_dir}' && npm run dev"]
    
    try:
        if os_name == "Windows":
            frontend_proc = subprocess.Popen(frontend_cmd, creationflags=subprocess.CREATE_NEW_CONSOLE)
        else:
            frontend_proc = subprocess.Popen(frontend_cmd)
        processes.append(("前台服务", frontend_proc))
    except Exception as e:
        print(f"启动前台服务失败: {e}")
    
    print("启动后台管理服务...")
    if os_name == "Windows":
        admin_cmd = ["cmd", "/k", f'cd /d "{admin_dir}" && npm run dev']
    else:
        admin_cmd = ["bash", "-c", f"cd '{admin_dir}' && npm run dev"]
    
    try:
        if os_name == "Windows":
            admin_proc = subprocess.Popen(admin_cmd, creationflags=subprocess.CREATE_NEW_CONSOLE)
        else:
            admin_proc = subprocess.Popen(admin_cmd)
        processes.append(("后台管理服务", admin_proc))
    except Exception as e:
        print(f"启动后台管理服务失败: {e}")
    
    print()
    print("所有服务已启动！")
    print("后端 API: http://localhost:8000")
    print("前台页面: http://localhost:5174")
    print("后台管理: http://localhost:5173")
    print()
    print("按 Ctrl+C 停止所有服务...")
    
    try:
        while True:
            time.sleep(1)
    except KeyboardInterrupt:
        print("\n正在停止所有服务...")
        for name, proc in processes:
            try:
                if os_name == "Windows":
                    # CREATE_NEW_CONSOLE 启动的 cmd /k 会派生 php/node 子进程，
                    # 仅 terminate() 外壳会留下占用端口的孤儿进程
                    subprocess.run(["taskkill", "/PID", str(proc.pid), "/T", "/F"],
                                   stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL, check=False)
                else:
                    proc.terminate()
                print(f"已停止 {name}")
            except Exception as e:
                print(f"停止 {name} 失败: {e}")
        print("所有服务已停止")

if __name__ == "__main__":
    main()