# Vben Admin 新后台接入说明

新后台基于官方 [vue-vben-admin](https://github.com/vbenjs/vue-vben-admin) 5.7（pnpm monorepo，主应用 `apps/web-antd`，Ant Design Vue）二次开发，复用 `/admin/` 的同一套 ThinkPHP 后端接口与权限体系。

## 访问与目录

| 项目 | 路径 |
|------|------|
| 源码目录 | `VbenAdmin/`（主应用 `VbenAdmin/apps/web-antd/`） |
| 构建产物（后端托管） | `backend/public/vben-admin/` |
| 访问地址 | `http://localhost:8000/vben-admin/` |
| 开发地址 | `http://localhost:5666/vben-admin/` |

路由采用 hash 模式，静态托管无需额外 rewrite；`VITE_BASE=/vben-admin/`，接口 `VITE_GLOB_API_URL=/api/admin/v1`。

## 开发与构建

```bash
# 首次安装（需要 pnpm >= 11，Node ^22.18 或 ^24.12）
cd VbenAdmin
pnpm install

# 开发模式（代理 /api/admin/v1 -> http://localhost:8000）
pnpm -F @vben/web-antd run dev

# 生产构建
pnpm -F @vben/web-antd run build

# 部署到后端静态目录
rm -rf backend/public/vben-admin
cp -r VbenAdmin/apps/web-antd/dist/* backend/public/vben-admin/
```

## 与后端接口契约

| 项目 | 说明 |
|------|------|
| 登录 | `POST /api/admin/v1/auth/login`，参数 `username/password/captcha`，返回 `{ token, user }` |
| 验证码 | 登录页采用官方 `SliderCaptcha` 拖动验证；拖动通过后调 `POST /api/admin/v1/captcha/slider` 申请一次性凭证（绑定 IP+session、300 秒有效）作为 `captcha` 提交；原图形验证码 `GET /api/admin/v1/captcha` 仍保留，供 `/admin/` 等后台使用 |
| 用户信息 | `GET /api/admin/v1/auth/info`，含 `permissions` 权限编码 |
| 登出 | `POST /api/admin/v1/auth/logout` |
| 菜单 | `GET /api/admin/v1/menu/authorizedTree`，映射为 Vben 后端模式路由 |
| CSRF | GET 响应 Cookie `csrf_token`，写操作携带 `X-CSRF-Token` |
| 成功码 | 统一 `200`（`src/api/request.ts` 的 `successCode: 200`） |

## 页面结构

- `apps/web-antd/src/views/rsky/<菜单path>.vue`：与 `/admin/` 菜单一一对应的原生页面入口。
- `apps/web-antd/src/views/rsky/configs/`：各页面的列、搜索、表单与接口配置（`core.ts` 系统管理、`content.ts` 内容与插件、`wechat.ts` 微信模块、`governance.ts` 规范治理、`index.ts` 模块配置页）。
- `apps/web-antd/src/views/rsky/components/`：`CrudPage.vue` 通用 CRUD 引擎（分页、搜索、表单弹窗、动态下拉、批量删除、状态与时间渲染）、`ModuleConfigPage.vue` 模块配置页。
- 特殊页面单独实现：仪表盘 `dashboard.vue`、系统配置 `config/system-config.vue`、模块列表 `module-list.vue`、微信配置 `wechat-config.vue`、微信统计 `wechat-stats.vue`、辅助工具 `wechat-helper.vue`、代码生成 `codegen-add.vue`。

新增菜单后，按菜单 `path` 在 `views/rsky/` 下新建 `.vue` 并在 `configs/` 补充配置即可；`api/core/menu.ts` 会自动把后端菜单树映射为 Vben 路由。

## 开发管理器集成

`tool/dev-launcher/`（及根目录 `dev-manager.exe` v1.3.0+）已内置 Vben Admin 支持：

| 功能 | 配置位置 | 说明 |
|------|----------|------|
| 服务启动 | `project-config.json` → `defaults.services` | key `vben-admin`、端口 `5666`、命令 `pnpm -F @vben/web-antd run dev --port {port}`、依赖安装 `pnpm install`、升级 `pnpm update`；默认不随「启动全部」启动 |
| 打包部署 | `project-config.json` → `defaults.builds` | key `vben-admin`、命令 `pnpm -F @vben/web-antd run build`、产物 `VbenAdmin/apps/web-antd/dist`、自动部署到 `backend/public/vben-admin` |
| 子站导航 | `sites-config.json` | `admin-vben`（8000 托管版）、`vben-admin-dev`（5666 开发版） |
| 环境自愈 | `project-config.json` → `pathHeal` | 含 `pnpm`，启动预检会校验 pnpm 是否可用 |

`dev-config.json` 已存在时，服务与打包任务会按项目档案的功能顺序排列（API → element-plus后台 → vben-admin后台 → 前端 → 小程序H5），并自动补充新增项，无需手动改本机配置。GUI 中勾选「vben-admin后台」后点「打包选中」即可完成构建并自动同步到后端托管目录。
