# Codegen - 代码生成器模块

通过可视化配置自动生成 CRUD 代码和页面，支持零侵入安装与卸载。

## 目录结构

```
backend/modules/codegen/
├── module.json                          # 模块配置
├── backend/
│   ├── controller/
│   │   └── CodegenController.php        # API 控制器
│   ├── model/
│   │   ├── Codegen.php                  # 生成配置模型
│   │   ├── CodegenField.php             # 字段配置模型
│   │   └── CodegenInjection.php         # 注入记录模型
│   ├── service/
│   │   ├── CodegenService.php           # 核心业务逻辑
│   │   └── BackupService.php            # 备份还原服务
│   ├── generator/
│   │   ├── SqlGenerator.php             # SQL 生成器
│   │   ├── BackendGenerator.php         # 后端代码生成器
│   │   └── FrontendGenerator.php        # 前端代码生成器
│   └── sql/
│       ├── install.sql                  # 安装 SQL
│       └── uninstall.sql                # 卸载 SQL
```

## 生成代码目标位置

以 `news` 模块为例：

| 目标 | 路径 | 说明 |
|------|------|------|
| 后端模块 | `backend/modules/news/` | Controller + Model + SQL + module.json |
| 后台页面 | `admin/src/views/modules/news/` | List.vue + Add.vue |
| 前台页面 | `frontend/src/views/modules/news/` | NewsList.vue + NewsDetail.vue |

## API 接口

前缀：`/api/admin/v1/codegen/`

| 接口 | 方法 | 说明 |
|------|------|------|
| `/list` | GET | 配置列表 |
| `/detail/:id` | GET | 配置详情 |
| `/add` | POST | 新增配置 |
| `/edit/:id` | POST | 编辑配置 |
| `/delete/:id` | POST | 删除配置 |
| `/generate/:id` | POST | 执行生成 |
| `/uninstall/:id` | POST | 卸载模块 |
| `/preview/:id` | GET | 预览代码 |
| `/cleanup/:id` | POST | 清理模块 |
| `/backup-list/:id` | GET | 获取备份文件列表 |

## 字段表单类型

| form_type | 后台组件 | 前台展示 |
|-----------|---------|---------|
| text | el-input | 文本 |
| textarea | el-input textarea | 独立区块 |
| number | el-input-number | 文本 |
| date | el-date-picker | 文本 |
| datetime | el-date-picker | 文本 |
| select | el-select | 选项映射 |
| radio | el-radio-group | 选项映射 |
| checkbox | el-checkbox-group | 文本 |
| image | UploadImage | el-image |
| file | UploadFile | 下载链接 |
| other | UploadFile | 下载链接 |

## 卸载清理范围

1. `backend/modules/{name}/` 目录
2. `admin/src/views/modules/{name}/` 目录
3. `frontend/src/views/modules/{name}/` 目录
4. 数据库表（可选）
5. module / menu / injection 表记录
6. 路由缓存
