# 微信管理模块

微信公众号管理模块，包含自动回复、粉丝管理、群发消息、微信配置等功能。

## 模块信息

- 模块代码: `wechat`
- 版本: `1.0.0`
- 作者: `RskyCMS`
- 类型: `系统模块`

## 功能特性

1. 自动回复规则管理（支持关注回复/关键词回复/默认回复Tab分类管理、关联内容详情、单页内容、导航路径）
2. 粉丝用户管理（支持粉丝列表、详情、同步、搜索、与系统用户双向关联）
3. 群发消息发送（支持文本/图片消息全量群发）
4. 微信公众号配置（AppID/AppSecret/Token/EncodingAESKey）
5. 微信快捷登录与网页授权（独立开关控制）
6. 用户管理关联微信粉丝
7. 微信自定义菜单管理（支持click/view类型，同步到微信服务器）
8. 微信场景二维码管理（支持临时二维码生成、扫码统计）
9. 素材管理（图片上传、微信同步、本地管理）
10. 消息记录管理（接收用户消息、事件记录、消息列表）
11. 粉丝分组管理
12. JSSDK配置（签名生成、JS接口授权）

## 安装说明

本模块为系统模块，默认已安装，无需手动安装。

## 微信服务器配置

在微信公众号后台的 **设置与开发 > 基本配置 > 服务器配置** 中，填写以下信息：

- **服务器地址(URL)**：`https://你的域名/wechat/handle`
  - 例如：`https://rsky.com/wechat/handle`
  - `/wechat/handle` 是微信公众号消息接收与事件处理的统一入口
  - GET 请求用于服务器验证，POST 请求用于接收用户消息
- **令牌(Token)**：与后台微信配置中的 Token 保持一致
- **消息加解密密钥(EncodingAESKey)**：与后台配置保持一致
- **消息加密方式**：兼容模式或安全模式

## 网页授权 Scope 配置

- `snsapi_userinfo`（默认）：弹出授权页面，可获取用户昵称、头像等基本信息
- `snsapi_base`：静默授权，用户无感知，只能获取用户 openid

配置方式（任选一种）：

1. **后台配置**：在管理后台 > 微信管理 > 微信配置 > 网页授权Scope 中选择
2. **环境变量**：在 `.env` 文件中设置 `WECHAT_AUTH_SCOPE=snsapi_userinfo` 或 `snsapi_base`

## 微信快捷登录与网页授权配置

微信登录和网页授权是两个独立的功能，通过三个独立开关分别控制：

### 三个独立开关

| 配置项 | 说明 | 默认值 |
|--------|------|--------|
| `wechat_service_enabled` | 启用微信公众号服务（总开关） | `0` |
| `wechat_login_enabled` | 启用微信快捷登录 | `0` |
| `wechat_web_auth_enabled` | 启用网页授权 | `0` |

### 开关逻辑说明

1. **启用微信公众号服务**：总开关，关闭后所有微信相关功能不可用
2. **启用微信快捷登录**：
   - 关闭或非微信浏览器时，微信快捷登录按钮不显示也不可用
   - 快捷登录只显示按钮，不自动跳转授权页
   - 需要用户主动点击按钮触发
3. **启用网页授权**：
   - 关闭或非微信浏览器时，网页授权不跳转授权页也不可用
   - 开启后，微信浏览器中会根据"网页授权Scope"选项自动跳转授权页
   - `snsapi_base`：静默授权，用户无感知
   - `snsapi_userinfo`：弹出授权确认页面
4. **三个开关都开启**：所有微信功能可用

### 前端显示逻辑

- 微信快捷登录按钮：仅在微信浏览器中 && 启用微信快捷登录 时显示
- 网页授权自动跳转：仅在微信浏览器中 && 启用网页授权 时自动跳转
- 非微信浏览器：不显示任何微信相关按钮

### 配置方式

1. **后台配置**：在管理后台 > 微信管理 > 微信配置 中设置
2. **数据库配置**：配置存储在 `rsky_config` 表中
3. **前端获取**：通过 `/api/v1/wechat/config` 接口获取配置状态

## 菜单结构

- 微信管理
  - 自动回复（关注回复/关键词回复/默认回复Tab管理）
  - 粉丝管理
  - 群发消息
  - 微信配置

## 消息回复Tab分类管理

自动回复页面采用Tab分类管理，将回复规则分为三类：

### Tab分类

| Tab名称 | 说明 | 展示方式 |
|---------|------|---------|
| 关注回复 | 用户关注公众号时自动回复 | 卡片式展示，仅一条规则 |
| 默认回复 | 无法匹配关键词时自动回复 | 卡片式展示，仅一条规则 |
| 关键词回复 | 根据关键词匹配回复 | 表格展示，支持多条规则 |

### 功能特性

- 关注回复和默认回复各只允许一条规则，编辑时自动隐藏关键词和匹配类型字段
- 关键词回复支持全匹配和模糊匹配
- 所有类型均支持文本和图文回复
- 图文回复通过 `link_type` 和 `link_id` 关联系统内容

## 自动回复关联内容功能

### 功能说明

微信自动回复支持关联以下内容，方便在回复中引用系统中的内容：

1. **内容详情** - 关联内容管理模块的文章详情（需安装内容管理插件）
2. **单页内容** - 关联单页管理模块的页面内容（需安装单页管理插件）
3. **导航路径** - 关联系统导航菜单的路径链接

### 使用前提

- 关联内容详情：需安装 `content` 插件
- 关联单页内容：需安装 `page` 插件
- 关联导航路径：无需额外插件，系统默认支持

### 使用方法

1. 进入 **微信管理 > 自动回复** 页面
2. 点击 **新增规则** 或编辑现有规则
3. 在 **关联内容设置** 区域：
   - 选择关联类型（内容详情/单页内容/导航路径）
   - 选择具体的内容项
4. 保存规则

### 接口说明

#### 获取可用模块列表
```
GET /api/admin/v1/wechatautoreply/getAvailableModules
```
返回系统中已安装的模块状态，用于前端判断哪些关联类型可用。

#### 获取内容列表
```
GET /api/admin/v1/wechatautoreply/getContentList?page=1&limit=20&keyword=搜索词
```
获取内容管理模块的内容列表，支持关键词搜索。

#### 获取单页列表
```
GET /api/admin/v1/wechatautoreply/getPageList?page=1&limit=20&keyword=搜索词
```
获取单页管理模块的页面列表，支持关键词搜索。

#### 获取导航列表
```
GET /api/admin/v1/wechatautoreply/getNavList
```
获取系统所有导航菜单列表。

### 数据结构

自动回复表 `wechat_auto_reply` 新增字段：

| 字段名 | 类型 | 说明 |
|--------|------|------|
| link_type | varchar(20) | 关联类型：content=内容详情，page=单页内容，nav=导航路径 |
| link_id | int | 关联记录ID |

## 图文回复（News）XML生成逻辑

当自动回复的 `reply_type` 为 `news`，或设置了 `link_type` 和 `link_id` 时，系统会自动生成微信图文消息XML。

### 生成逻辑

1. 判断 `reply_type === 'news'` 或 `link_type` 和 `link_id` 不为空
2. 根据 `link_type` 获取关联内容：
   - `content`：从内容管理模块获取文章详情（含缩略图）
   - `page`：从单页管理模块获取页面内容（含缩略图）
   - `nav`：从系统导航获取链接路径
3. 构建图文消息数组（包含标题、描述、图片URL、跳转链接）
4. 生成微信图文消息XML格式响应

### WechatAutoReply 模型新增方法

| 方法 | 说明 |
|------|------|
| `getLinkedContentDetail()` | 获取关联内容详情，返回含 `thumb` 字段的数组 |
| `getLinkedPageDetail()` | 获取关联单页详情，返回含 `thumb` 字段的数组 |
| `getLinkedNavDetail()` | 获取关联导航详情，返回含 `thumb` 字段的数组 |

### WechatMessageController 新增方法

| 方法 | 说明 |
|------|------|
| `createReplyFromModel()` | 根据回复模型生成回复内容（自动判断图文/文本） |
| `buildNewsItems()` | 根据关联内容构建图文消息数组 |
| `createNewsReply()` | 生成微信图文消息XML |

### 注意事项

1. 关联的内容必须存在且有效，否则无法保存
2. 如果卸载了内容或单页插件，已关联的回复将显示关联内容不存在
3. 自动回复匹配接口 `match` 会返回关联内容信息
4. 数据库升级脚本：`backend/modules/wechat/backend/sql/upgrade_link_content.sql`
5. 微信快捷登录和网页授权是独立功能，互不影响

## 微信场景二维码管理

### 功能说明

支持创建带参数的二维码（场景二维码），用于渠道追踪、活动推广等场景。用户扫描场景二维码关注时，会触发 `subscribe` 事件并携带场景值（`EventKey`）。

### 场景表结构

`wechat_scene` 表字段：

| 字段名 | 类型 | 说明 |
|--------|------|------|
| id | int | 主键ID |
| name | varchar(100) | 场景名称 |
| scene_id | int | 场景值（唯一） |
| description | varchar(255) | 场景描述 |
| qr_code | varchar(255) | 二维码图片URL |
| scan_count | int | 扫码次数 |
| status | tinyint | 状态 1启用 0禁用 |

### 接口说明

#### 场景列表
```
GET /api/admin/v1/wechatscene/list?page=1&limit=10
```

#### 场景详情
```
GET /api/admin/v1/wechatscene/detail/:id
```

#### 新增场景
```
POST /api/admin/v1/wechatscene/add
```
请求参数：`name`（必填）、`scene_id`（必填）、`description`

#### 编辑场景
```
POST /api/admin/v1/wechatscene/edit/:id
```

#### 删除场景
```
POST /api/admin/v1/wechatscene/delete/:id
```

#### 生成二维码
```
POST /api/admin/v1/wechatscene/generate/:id
```
调用微信API生成临时二维码（有效期7天），返回二维码图片URL并自动保存到场景记录。

### 注意事项

1. `scene_id` 必须唯一
2. 当前仅支持临时二维码（`QR_SCENE`），有效期7天（604800秒）
3. 扫码统计通过 `scan_count` 字段记录，实际计数需在消息处理中手动累加
4. 微信服务器推送的 `scan` 事件需配合自动回复规则使用

## 微信消息处理机制

### 消息接收入口

微信公众号消息统一通过 `/wechat/handle` 接口接收处理：
- **GET 请求**：服务器URL验证，校验签名后返回 `echostr`
- **POST 请求**：接收用户消息、事件推送，并返回自动回复内容

### 签名验证

使用配置的 Token 进行签名校验，验证请求来源为微信服务器：
1. 将 `token`、`timestamp`、`nonce` 三个参数按字典序排序
2. 拼接成字符串并 SHA1 加密
3. 与 `signature` 参数对比，一致则验证通过

### 支持的消息类型

| 消息类型 | 说明 | 处理方式 |
|----------|------|----------|
| 文本消息（text） | 用户发送文本 | 关键词匹配自动回复 |
| 图片消息（image） | 用户发送图片 | 记录消息，返回默认回复 |
| 事件推送（event） | 关注/取关/菜单点击 | 对应事件处理逻辑 |

### 支持的事件类型

| 事件类型 | 说明 | 处理逻辑 |
|----------|------|----------|
| subscribe | 用户关注 | 保存/更新粉丝信息，返回关注自动回复 |
| unsubscribe | 用户取关 | 标记粉丝状态为已取消，记录取关时间 |
| click | 菜单点击 | 根据菜单KEY匹配关键词回复规则 |
| scan | 扫码（未关注/已关注） | 携带场景值，可用于渠道追踪 |
| view | 菜单跳转 | 记录访问链接 |

### 消息记录

所有接收到的消息均保存到 `wechat_message` 表：

| 字段名 | 类型 | 说明 |
|--------|------|------|
| from_username | varchar(100) | 发送者OpenID |
| to_username | varchar(100) | 公众号微信号 |
| msg_type | varchar(20) | 消息类型（text/image/event） |
| content | text | 消息内容/事件描述 |
| media_id | varchar(100) | 媒体ID（图片消息） |
| msg_id | varchar(50) | 微信消息ID |
| status | tinyint | 状态 1已读 0未读 |

### 接口说明

#### 消息列表
```
GET /api/admin/v1/wechatmessage/list?page=1&limit=10&keyword=&type=
```
支持按关键词、消息类型筛选。

#### 消息回复
```
POST /api/admin/v1/wechatmessage/reply
```
> 注意：当前版本仅记录回复数据，尚未调用客服消息API推送给用户。

## JSSDK配置

### 功能说明

提供微信JSSDK签名配置接口，用于前端调用微信JS接口（分享、拍照、地理位置等）。

### 接口说明

#### 获取JSSDK配置
```
GET /api/v1/wechat/jssdk-config?url=当前页面URL
```

返回数据：
```json
{
  "code": 0,
  "data": {
    "appId": "wx...",
    "timestamp": 1690000000,
    "nonceStr": "abc123",
    "signature": "sha1签名",
    "jsApiList": ["updateAppMessageShareData", "chooseImage", ...]
  }
}
```

### 支持的JS接口列表

| 类别 | JS接口 |
|------|--------|
| 分享 | `updateAppMessageShareData`、`updateTimelineShareData`、`onMenuShareTimeline`、`onMenuShareAppMessage`、`onMenuShareQQ`、`onMenuShareWeibo`、`onMenuShareQZone` |
| 图片 | `chooseImage`、`previewImage`、`uploadImage`、`downloadImage`、`getLocalImgData` |
| 音频 | `startRecord`、`stopRecord`、`playVoice`、`uploadVoice`、`downloadVoice`、`translateVoice` |
| 地理位置 | `openLocation`、`getLocation` |
| 界面操作 | `hideOptionMenu`、`showOptionMenu`、`hideMenuItems`、`showMenuItems`、`hideAllNonBaseMenuItem`、`showAllNonBaseMenuItem`、`closeWindow` |
| 其他 | `scanQRCode` |

### 签名生成逻辑

1. 获取 `access_token`（缓存2小时）
2. 通过 `access_token` 获取 `jsapi_ticket`（缓存2小时）
3. 组合 `jsapi_ticket`、`noncestr`、`timestamp`、`url` 进行 SHA1 签名

### 前端使用示例

```javascript
wx.config({
  debug: false,
  appId: config.appId,
  timestamp: config.timestamp,
  nonceStr: config.nonceStr,
  signature: config.signature,
  jsApiList: config.jsApiList
});

wx.ready(function() {
  wx.updateAppMessageShareData({
    title: '分享标题',
    desc: '分享描述',
    link: window.location.href,
    imgUrl: 'https://example.com/thumb.jpg'
  });
});
```

## 微信自定义菜单

### 菜单类型

| 类型 | 名称 | 说明 | 必填字段 |
|------|------|------|----------|
| click | 点击事件 | 用户点击后推送事件到服务器 | key（菜单KEY） |
| view | 跳转网页 | 用户点击后跳转指定URL | url（跳转链接） |

### 接口说明

#### 菜单列表
```
GET /api/admin/v1/wechatmenu/list
```
返回树形菜单列表，含父级菜单名称。

#### 菜单详情
```
GET /api/admin/v1/wechatmenu/detail/:id
```

#### 新增菜单
```
POST /api/admin/v1/wechatmenu/add
```
请求参数：`parent_id`、`name`、`type`（click/view）、`key`（click类型）、`url`（view类型）、`sort`、`status`

#### 编辑菜单
```
POST /api/admin/v1/wechatmenu/edit/:id
```

#### 删除菜单
```
POST /api/admin/v1/wechatmenu/delete/:id
```

#### 同步到微信服务器
```
POST /api/admin/v1/wechatmenu/sync
```
将后台配置的菜单推送到微信服务器，最多支持3个一级菜单，每个一级菜单最多5个二级菜单。

### 菜单表结构

`wechat_menu` 表字段：

| 字段名 | 类型 | 说明 |
|--------|------|------|
| id | int | 主键ID |
| parent_id | int | 父级菜单ID（0为一级菜单） |
| name | varchar(50) | 菜单名称 |
| type | varchar(20) | 菜单类型（click/view） |
| key | varchar(100) | 菜单KEY（click类型用） |
| url | varchar(255) | 跳转链接（view类型用） |
| sort | int | 排序 |
| status | tinyint | 状态 1启用 0禁用 |

## 粉丝分组管理

### 功能说明

管理微信公众号的粉丝分组，用于对用户进行分类管理和精准群发。

### 接口说明

#### 分组列表
```
GET /api/admin/v1/wechatgroup/list?page=1&limit=10
```

#### 新增分组
```
POST /api/admin/v1/wechatgroup/add
```
请求参数：`name`（必填）

#### 编辑分组
```
POST /api/admin/v1/wechatgroup/edit/:id
```
请求参数：`name`（必填）

#### 删除分组
```
POST /api/admin/v1/wechatgroup/delete/:id
```

### 分组表结构

`wechat_group` 表字段：

| 字段名 | 类型 | 说明 |
|--------|------|------|
| id | int | 主键ID |
| name | varchar(50) | 分组名称 |
| count | int | 粉丝数量 |

## 数据库检查工具

### 功能说明

提供微信模块数据库表健康检查，用于排查表缺失、数据异常等问题。

### 接口说明

#### 检查数据库
```
GET /api/v1/wechat/checkDatabase
```

返回各微信相关表的：
- 是否存在
- 数据量统计
- 错误信息（如表不存在）

### 检查的表

| 表名 | 说明 |
|------|------|
| wechat_group | 粉丝分组表 |
| wechat_menu | 自定义菜单表 |
| wechat_message | 消息记录表 |
| wechat_scene | 场景二维码表 |
| wechat_material | 素材表 |
| wechat_user | 粉丝表 |
| wechat_auto_reply | 自动回复表 |

## 更新日志

### v1.1.0 (2026-05-31)

**微信快捷登录与网页授权功能拆分：**
- 新增 `wechat_web_auth_enabled` 配置项，实现微信快捷登录与网页授权独立控制
- 三个独立开关：启用微信公众号服务、启用微信快捷登录、启用网页授权
- 快捷登录只显示按钮不自动跳转，网页授权才自动跳转授权页
- 非微信浏览器不显示微信登录按钮
- 前端 scope 参数从后端配置获取，不再硬编码
- `authorize()` 接口新增 `purpose` 参数区分 login/auth 用途

**消息回复Tab分类管理：**
- 自动回复页面重构为Tab分类：关注回复/关键词回复/默认回复
- 关注回复和默认回复采用卡片式展示
- 关键词回复采用表格展示
- 编辑对话框自动根据类型隐藏无关字段

**图文回复News XML生成逻辑补全：**
- 新增 `createReplyFromModel()` 方法，自动判断回复类型
- 新增 `buildNewsItems()` 方法，根据关联内容构建图文消息
- 新增 `createNewsReply()` 方法，生成微信图文消息XML
- `link_type` 和 `link_id` 关联内容在回复中真正生效
- 关联内容返回数据新增 `thumb` 缩略图字段

**用户管理关联微信粉丝：**
- 用户列表新增"关联微信"/"查看微信"按钮
- 新增微信粉丝详情对话框
- 新增关联粉丝搜索对话框
- 新增解除关联功能
- 按钮显示条件：微信插件已安装 && 微信服务已启用
- 新增 `useWechatPlugin.ts` composable 检查微信插件状态
