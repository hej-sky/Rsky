# RSky CMS API 接口测试 (Postman)

## 文件说明

`RSky_CMS_API_Tests.postman_collection.json` — Postman 接口测试集合文件，包含 RSky CMS 所有 API 接口的测试用例。

## 使用方法

### 方式一：导入 Postman 桌面端

1. 打开 Postman 桌面应用
2. 点击左上角 **Import** 按钮
3. 选择 `RSky_CMS_API_Tests.postman_collection.json` 文件
4. 导入后即可使用

### 方式二：导入 Postman Web 端

1. 访问 [https://web.postman.co/](https://web.postman.co/) 并登录
2. 点击 **Import** 按钮
3. 上传 `RSky_CMS_API_Tests.postman_collection.json` 文件

### 方式三：使用 Newman 命令行运行

```bash
# 安装 Newman
npm install -g newman

# 运行全部测试
newman run RSky_CMS_API_Tests.postman_collection.json

# 指定环境变量文件
newman run RSky_CMS_API_Tests.postman_collection.json -e environment.json

# 输出 HTML 报告
newman run RSky_CMS_API_Tests.postman_collection.json -r html --reporter-html-export report.html
```

## 配置说明

### 设置 Base URL

导入后，建议在 Postman 中创建环境变量：

| 变量名 | 值 | 说明 |
|--------|-----|------|
| `base_url` | `http://localhost:8000` | 后端 API 地址 |
| `token` | （登录后获取） | JWT 认证 Token |

### 认证方式

需要认证的接口使用 `Bearer Token` 认证：

```
Authorization: Bearer {token}
```

## 测试接口分类

| 分类 | 接口示例 |
|------|---------|
| 配置管理 | `/api/v1/config/list` |
| 导航管理 | `/api/v1/nav/tree`, `/api/v1/nav/list` |
| 内容管理 | `/api/v1/content/list`, `/api/v1/content/detail` |
| 单页管理 | `/api/v1/page/all`, `/api/v1/page/detail` |
| 用户管理 | `/api/v1/user/info`, `/api/v1/user/login` |
| 微信授权 | `/api/v1/wechat/auth`, `/api/v1/wechat/callback` |
| 留言反馈 | `/api/v1/guestbook`, `/api/v1/feedback` |
| 文件上传 | `/api/v1/upload/image` |
| Mock测试 | `/api/v1/wechat/mock-login`, `/api/v1/wechat/mock-callback` |

## 注意事项

- 运行测试前请确保后端服务已启动：`php think run -p 8000`
- 部分接口需要登录认证，请先调用登录接口获取 Token
- Mock 测试接口仅在开发环境启用（需设置 `MOCK_ENABLED=true`）
