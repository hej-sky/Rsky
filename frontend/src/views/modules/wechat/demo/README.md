# 微信插件 - 前端 Demo 使用说明

## 目录结构

```
wechat/
└── demo/
    ├── WechatDemo.vue    # 主交互Demo（5个场景）
    ├── api.ts            # API 封装
    ├── types.ts          # TypeScript 类型定义
    └── README.md         # 本文档
```

## Demo 访问路径

启动前端后访问：`/module/wechat/wechat-demo`

## 模块定位

微信插件**主要面向后台管理**（菜单/素材/用户/自动回复/群发），**前台只使用 OAuth 授权相关接口**。

| 功能 | 前台 | 后台 |
|------|------|------|
| OAuth 授权登录 | ✓ | ✗ |
| JSSDK 配置 | ✓ | ✗ |
| 菜单管理 | ✗ | ✓ |
| 素材管理 | ✗ | ✓ |
| 用户管理 | ✗ | ✓ |
| 自动回复 | ✗ | ✓ |
| 消息群发 | ✗ | ✓ |

## 前台可用 API

| API | 方法 | 路径 | 说明 |
|-----|------|------|------|
| `getWechatConfig()` | GET | `/wechat/config` | 微信配置/开关 |
| `getWechatAuthorizeUrl(uri, scope, state)` | GET | `/wechat/authorize` | 获取授权URL |
| `wechatCallback(code, state)` | GET | `/wechat/callback` | 授权回调 |
| `getWechatJssdkConfig(url)` | GET | `/wechat/jssdk` | JSSDK配置 |
| `buildWechatAuthUrl(appid, uri, scope, state)` | 工具方法 | - | 拼接OAuth URL |

## 5 大演示场景

### 场景① 微信配置检查

```ts
import { getWechatConfig } from '@/views/modules/wechat/demo/api'

const config = ref<WechatConfig | null>(null)
const load = async () => {
  const res = await getWechatConfig()
  config.value = res.data
}
```

**用途**：登录页根据 `login_enabled` 决定是否显示"微信登录"按钮。

### 场景② 触发授权登录

```ts
import { getWechatAuthorizeUrl } from '@/views/modules/wechat/demo/api'

const startAuthorize = async () => {
  const redirectUri = encodeURIComponent(`${window.location.origin}/wechat/callback`)
  const res = await getWechatAuthorizeUrl(redirectUri, 'snsapi_userinfo', 'state')
  window.location.href = res.data.url
}
```

**OAuth 流程**：
```
用户点击"微信登录"
  → 后端构造微信OAuth URL并返回
  → 前台 window.location.href 跳转
  → 用户在微信中确认授权
  → 微信回调到 redirect_uri，附带 code
  → 后端用 code 换取 openid + access_token
  → 后端判断账号关系（已绑定/未绑定/新用户）
  → 返回登录结果或引导绑定
```

### 场景③ 授权回调处理

```ts
// 路由：/wechat/callback
import { useRoute } from 'vue-router'
import { wechatCallback } from '@/views/modules/wechat/demo/api'

const route = useRoute()
onMounted(async () => {
  const code = String(route.query.code || '')
  const state = String(route.query.state || '')

  if (!code) {
    ElMessage.error('未获取到微信 code')
    return
  }

  const res = await wechatCallback(code, state)
  if (res.data.need_bind) {
    // 已有 openid 但未绑定本系统账号
    router.push(`/bind-account?openid=${res.data.openid}`)
  } else {
    // 登录成功
    userStore.setToken(res.data.token)
    userStore.setUser(res.data.user)
    router.push('/')
  }
})
```

**三种返回结果**：
| 场景 | 返回字段 | 处理 |
|------|----------|------|
| 已有账号 | `token`, `user` | 直接登录 |
| 新用户 | `is_new=true`, `token` | 自动注册并登录 |
| 已关注但未绑定 | `need_bind=true`, `openid` | 跳绑定页 |

### 场景④ JSSDK 集成

```ts
import { getWechatJssdkConfig } from '@/views/modules/wechat/demo/api'

// 1. 获取配置
const res = await getWechatJssdkConfig(window.location.href)
const { appId, timestamp, nonceStr, signature } = res.data

// 2. 引入 JSSDK（index.html）
// <script src="https://res.wx.qq.com/open/js/jweixin-1.6.0.js"></script>

// 3. 初始化
wx.config({
  appId, timestamp, nonceStr, signature,
  debug: false,                            // 生产环境关掉
  jsApiList: [
    'updateAppMessageShareData',           // 自定义分享
    'updateTimelineShareData',              // 朋友圈分享
    'scanQRCode',                           // 扫一扫
    'chooseWXPay',                          // 微信支付
  ],
})

// 4. ready 后注入分享内容
wx.ready(() => {
  wx.updateAppMessageShareData({
    title: '分享标题',
    desc: '分享描述',
    link: window.location.href,
    imgUrl: '分享缩略图',
  })
})
```

### 场景⑤ 登录页完整集成

```vue
<template>
  <el-form>
    <el-input v-model="form.username" placeholder="用户名" />
    <el-input v-model="form.password" type="password" placeholder="密码" />
    <el-button type="primary" @click="onSubmit" style="width: 100%">登录</el-button>

    <!-- 根据配置动态显示 -->
    <el-button
      v-if="showWechatLogin"
      type="success"
      style="width: 100%; background: #07c160; border-color: #07c160"
      @click="startAuthorize"
    >
      <el-icon><ChatDotRound /></el-icon>
      微信登录
    </el-button>
  </el-form>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { getWechatConfig, getWechatAuthorizeUrl } from '@/views/modules/wechat/demo/api'

const showWechatLogin = ref(false)
onMounted(async () => {
  const res = await getWechatConfig()
  showWechatLogin.value = res.data.login_enabled
})

const startAuthorize = async () => {
  const redirectUri = encodeURIComponent(`${window.location.origin}/wechat/callback`)
  const r = await getWechatAuthorizeUrl(redirectUri)
  window.location.href = r.data.url
}
</script>
```

## 数据结构

### WechatConfig

```ts
interface WechatConfig {
  appid: string
  appsecret: string
  service_enabled: boolean       // 公众号服务
  login_enabled: boolean         // 微信快捷登录
  web_auth_enabled: boolean      // 网页授权
  auth_scope: 'snsapi_base' | 'snsapi_userinfo'
}
```

### WechatLoginResult

```ts
interface WechatLoginResult {
  token?: string                  // 登录token
  user?: {
    id: number
    username: string
    nickname: string
    avatar?: string
  }
  is_new?: boolean                // 是否新用户
  need_bind?: boolean             // 是否需要绑定
  openid?: string                 // 微信 openid
}
```

## 授权作用域说明

| scope | 行为 | 可获取信息 |
|-------|------|------------|
| `snsapi_base` | 静默授权，用户无感知 | 仅 openid |
| `snsapi_userinfo` | 弹窗让用户确认 | openid + 昵称/头像/性别等 |

**建议**：
- 仅用于"识别用户身份" → snsapi_base
- 需要显示用户信息 → snsapi_userinfo

## 注意事项

1. **回调地址必须 URL 编码**：`encodeURIComponent(window.location.origin + '/wechat/callback')`
2. **state 防 CSRF**：授权前生成随机 state，回调时校验
3. **测试环境需配置**：微信公众号后台的"网页授权域名"必须包含当前域名
4. **公众号必须认证**：snsapi_userinfo 需要认证服务号才可使用
5. **code 只能用一次**：5 分钟内未使用会自动过期
6. **AppSecret 必须后端持有**：不要放在前端代码中

## 后台管理接口

下列接口在 `admin` 后台使用，前台业务一般用不到：

| API | 路径 | 说明 |
|-----|------|------|
| `getWechatUserList(params)` | `/wechat/user/list` | 关注用户列表 |
| `getWechatMenuList()` | `/wechat/menu/list` | 自定义菜单 |
| `getWechatMaterialList(params)` | `/wechat/material/list` | 素材列表 |
| `getWechatMessageList(params)` | `/wechat/message/list` | 消息记录 |
| `getWechatAutoReplyList()` | `/wechat/autoReply/list` | 自动回复 |
| `getWechatSceneList()` | `/wechat/scene/list` | 场景二维码 |
| `getMassSendList()` | `/wechat/mass/list` | 群发任务 |
