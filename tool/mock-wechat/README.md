# Mock 微信授权测试工具

## 概述

Mock 微信授权功能用于本地开发环境模拟完整的微信授权登录流程，无需真实的微信公众号配置即可测试用户注册、登录、Token 生成等完整流程。

## 环境配置

### 1. 开发环境启用 Mock

在 `backend/.env.development` 中添加：

```ini
# Mock 测试配置（开发环境启用，生产环境关闭）
MOCK_ENABLED = true
MOCK_WECHAT = true
```

### 2. 生产环境禁用 Mock

在 `backend/.env.production` 中设置：

```ini
# Mock 测试配置（生产环境必须关闭！）
MOCK_ENABLED = false
MOCK_WECHAT = false
```

## 接口说明

### 1. Mock 登录接口（简单模式）

**接口**: `GET/POST /api/v1/wechat/mock-login`

**参数**:

| 参数 | 类型 | 必填 | 说明 | 默认值 |
|------|------|------|------|--------|
| openid | string | 否 | 微信用户唯一标识 | mock_openid_时间戳 |
| unionid | string | 否 | 微信开放平台统一标识 | 空 |
| nickname | string | 否 | 用户昵称 | 微信用户_随机 |
| avatar | string | 否 | 用户头像URL | 空 |
| sex | int | 否 | 性别 0=未知 1=男 2=女 | 0 |

**响应示例**:

```json
{
  "code": 200,
  "message": "新用户注册成功",
  "data": {
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "user": {
      "id": 1,
      "username": "wechat_mock_op",
      "nickname": "测试用户A",
      "avatar": "",
      "openid": "mock_openid_001",
      "unionid": "",
      "status": 1
    },
    "is_new_user": true,
    "mock_info": {
      "openid": "mock_openid_001",
      "unionid": "",
      "nickname": "测试用户A"
    }
  }
}
```

### 2. Mock 回调接口（完整 OAuth 流程）

**接口**: `GET /api/v1/wechat/mock-callback`

模拟微信 OAuth2.0 回调，返回 access_token 和 user_info。

**参数**: 同 Mock 登录接口

**响应示例**:

```json
{
  "code": 200,
  "message": "Mock 登录成功",
  "data": {
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "user": { "id": 1, "username": "wechat_mock_ca", "nickname": "回调用户B", ... },
    "mock_access_token": {
      "access_token": "mock_access_token_1234567890",
      "expires_in": 7200,
      "openid": "mock_callback_001",
      "scope": "snsapi_userinfo",
      "unionid": "mock_unionid_001"
    },
    "mock_user_info": {
      "openid": "mock_callback_001",
      "nickname": "回调用户B",
      "sex": 1,
      "city": "北京",
      "province": "北京",
      "country": "中国"
    }
  }
}
```

## 使用方式

### 方式一：可视化测试页面

将 `mock-wechat-test.html` 复制到 `backend/public/` 目录后访问:

```bash
# Windows PowerShell
Copy-Item mock-wechat-test.html ..\..\backend\public\

# Linux/macOS
cp mock-wechat-test.html ../../backend/public/
```

然后访问: `http://localhost:8000/mock-wechat-test.html`

### 方式二：命令行测试

```bash
# 简单登录测试
curl.exe "http://localhost:8000/api/v1/wechat/mock-login?openid=test_001&nickname=测试用户"

# 回调流程测试
curl.exe "http://localhost:8000/api/v1/wechat/mock-callback?openid=callback_001&nickname=回调用户"

# Token 验证
curl.exe -H "Authorization: Bearer {token}" "http://localhost:8000/api/v1/user/info"
```

### 方式三：前端集成

```javascript
// 前端登录请求示例
const res = await fetch('http://localhost:8000/api/v1/wechat/mock-login', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    openid: 'test_openid_001',
    nickname: '测试用户',
    avatar: 'https://example.com/avatar.jpg'
  })
});
const data = await res.json();

// 保存 token
localStorage.setItem('token', data.data.token);

// 后续请求携带 token
fetch('http://localhost:8000/api/v1/user/info', {
  headers: { 'Authorization': 'Bearer ' + data.data.token }
});
```

## 测试场景

### 场景1: 新用户首次登录

```bash
curl.exe "http://localhost:8000/api/v1/wechat/mock-login?openid=new_user_001&nickname=新用户"
```

预期结果:
- 创建新的 user 记录
- 返回 is_new_user: true
- 生成 JWT Token

### 场景2: 老用户再次登录

```bash
# 第一次登录（创建用户）
curl.exe "http://localhost:8000/api/v1/wechat/mock-login?openid=existing_user_001&nickname=老用户"

# 第二次登录（匹配已存在用户）
curl.exe "http://localhost:8000/api/v1/wechat/mock-login?openid=existing_user_001&nickname=老用户新昵称"
```

预期结果:
- 更新已存在的用户信息
- 返回 is_new_user: false

### 场景3: 验证 Token 有效性

```bash
# 获取 token 后验证
curl.exe -H "Authorization: Bearer {token}" "http://localhost:8000/api/v1/user/info"
```

### 场景4: 完整 OAuth 回调流程测试

```bash
curl.exe "http://localhost:8000/api/v1/wechat/mock-callback?openid=oauth_user_001&unionid=union_001&nickname=OAuth用户&sex=1"
```

## 数据库验证

```sql
-- 查看用户表
SELECT id, username, nickname, openid, unionid, status FROM user WHERE openid LIKE 'mock_%';

-- 查看用户总数
SELECT COUNT(*) FROM user;
```

## 注意事项

1. **生产环境必须关闭 Mock 功能**，否则任何人都可以绕过微信授权直接登录
2. Mock 接口与真实微信接口逻辑一致，但使用模拟数据
3. 每次登录都会生成新的 JWT Token
4. openid 是唯一标识，相同 openid 会匹配到同一用户

## 文件结构

```
后端代码（无需移动）:
backend/
├── app/controller/index/
│   └── WechatMockController.php     # Mock 控制器
├── route/
│   └── app.php                      # 路由配置（已集成）
└── .env.development                 # 开发环境配置

工具文件（在 tool/mock-wechat/ 中）:
tool/mock-wechat/
├── README.md                        # 本说明文档
└── mock-wechat-test.html            # 可视化测试页面（使用时需复制到 backend/public/）
```

## 持续集成

在 CI/CD 流程中可以集成 Mock 测试：

```yaml
# GitHub Actions 示例
- name: Run Mock Tests
  run: |
    curl -f "http://localhost:8000/api/v1/wechat/mock-login?openid=ci_test_001&nickname=CI测试"
    curl -f "http://localhost:8000/api/v1/wechat/mock-callback?openid=ci_callback_001&nickname=CI回调"
```
