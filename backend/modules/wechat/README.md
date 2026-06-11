# 微信管理模块

微信公众号管理模块，包含自动回复、粉丝管理、群发消息、微信配置等功能。

## 模块信息

- 模块代码: `wechat`
- 版本: `2.0.0`
- 作者: `RskyCMS`
- 类型: `系统模块`

## 功能特性

1. 自动回复规则管理（支持关注回复/关键词回复/默认回复Tab分类管理、关联内容详情、单页内容、导航路径）
2. 粉丝用户管理（支持粉丝列表、详情、同步、搜索、与系统用户双向关联）
3. 群发消息发送（支持文本/图片消息全量群发）
4. 微信公众号配置（AppID/AppSecret/Token/EncodingAESKey）
5. 微信快捷登录与网页授权（独立开关控制）
6. 用户管理关联微信粉丝
7. 客服消息（支持文本/图片/语音/视频/音乐/图文主动推送）
8. 模板消息（业务通知推送、模板管理、发送记录追踪）
9. 用户标签管理（标签CRUD、批量打标、按标签查询用户）
10. 用户增强（备注名修改、批量信息获取、黑名单管理）
11. 永久素材管理（图片/语音/视频永久存储、图文素材管理、素材下载）
12. 高级群发（按标签/按OpenID/图文/视频/语音群发、预览、撤销、状态查询）
13. 草稿箱管理（创建/编辑/删除草稿、从内容管理一键创建）
14. 发布管理（草稿发布、发布状态查询、已发布文章管理）
15. 永久场景二维码（永久有效扫码二维码生成）
16. 数据统计（用户增长/图文统计/消息分析/接口分析/分享统计）
17. 辅助工具（清除API配额、获取服务器IP、长链接转短链接、健康检查）
18. 微信自定义菜单管理（支持click/view类型，同步到微信服务器）
19. 微信场景二维码管理（支持临时二维码生成、扫码统计）
20. 素材管理（图片上传、微信同步、本地管理）
21. 消息记录管理（接收用户消息、事件记录、消息列表）
22. 粉丝分组管理
23. JSSDK配置（签名生成、JS接口授权）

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
  - 微信配置
  - 分组管理
  - 微信菜单
  - 消息回复
  - 消息管理
  - 微信场景
  - 素材管理
  - 高级群发
  - 粉丝管理
  - 客服消息 [新增]
  - 模板消息 [新增]
  - 标签管理 [新增]
  - 草稿箱 [新增]
  - 发布管理 [新增]
  - 数据统计 [新增]
  - 辅助工具 [新增]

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
| wechat_tag | 标签表 |
| wechat_template | 模板表 |
| wechat_template_log | 模板发送记录表 |
| wechat_draft | 草稿表 |
| wechat_publish | 发布记录表 |
| wechat_mass_send | 群发记录表 |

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

## 客服消息

### 功能说明

微信公众号允许在用户主动发消息给公众号后的 **48小时** 内，通过客服接口主动向用户推送消息。超过48小时则无法发送（需通过模板消息等其他方式触达）。

### 支持的消息类型

| 类型 | 说明 | 必填字段 |
|------|------|----------|
| text | 文本消息 | content（内容） |
| image | 图片消息 | media_id（素材ID） |
| voice | 语音消息 | media_id（素材ID） |
| video | 视频消息 | media_id、title、description |
| music | 音乐消息 | title、description、musicurl、hqmusicurl、thumb_media_id |
| news | 图文消息 | articles（图文数组） |

### 接口说明

#### 发送客服文本消息
```
POST /api/admin/v1/wechat-custom/send-text
```
请求参数：`openid`（必填）、`content`（必填）

#### 发送客服图片消息
```
POST /api/admin/v1/wechat-custom/send-image
```
请求参数：`openid`（必填）、`media_id`（必填）

#### 发送客服语音消息
```
POST /api/admin/v1/wechat-custom/send-voice
```
请求参数：`openid`（必填）、`media_id`（必填）

#### 发送客服视频消息
```
POST /api/admin/v1/wechat-custom/send-video
```
请求参数：`openid`（必填）、`media_id`（必填）、`title`、`description`

#### 发送客服音乐消息
```
POST /api/admin/v1/wechat-custom/send-music
```
请求参数：`openid`（必填）、`title`（必填）、`description`、`musicurl`（必填）、`hqmusicurl`（必填）、`thumb_media_id`（必填）

#### 发送客服图文消息
```
POST /api/admin/v1/wechat-custom/send-news
```
请求参数：`openid`（必填）、`articles`（必填，图文数组）

#### 设置正在输入状态
```
POST /api/admin/v1/wechat-custom/typing
```
请求参数：`openid`（必填）、`command`（Typing/CancelTyping）

#### 客服会话记录查询
```
GET /api/admin/v1/wechat-custom/records?openid=&page=1&limit=20
```

### 使用示例

```javascript
// 发送文本消息
POST /api/admin/v1/wechat-custom/send-text
{
  "openid": "oXXXXXX",
  "content": "您好，感谢您的关注！"
}

// 发送图文消息
POST /api/admin/v1/wechat-custom/send-news
{
  "openid": "oXXXXXX",
  "articles": [
    {
      "title": "文章标题",
      "description": "文章描述",
      "url": "https://example.com/article",
      "picurl": "https://example.com/thumb.jpg"
    }
  ]
}
```

## 模板消息

### 功能说明

模板消息用于向用户发送业务通知（如订单状态、物流通知、审核结果等），不受48小时限制。需先在微信公众号后台申请模板，获取模板ID后使用。

### 模板申请与配置

1. 登录微信公众号后台，进入 **功能 > 模板消息**
2. 选择合适的行业（每月可修改一次）
3. 从模板库中选择所需模板，获取模板ID
4. 在后台模板消息管理中添加模板，配置字段说明

### 发送模板消息

#### 接口说明
```
POST /api/admin/v1/wechat-template/send
```

请求参数格式：
```json
{
  "openid": "oXXXXXX",
  "template_id": "模板ID",
  "url": "https://example.com/detail",
  "data": {
    "first": { "value": "订单通知", "color": "#173177" },
    "keyword1": { "value": "20260604001", "color": "#173177" },
    "keyword2": { "value": "已发货", "color": "#173177" },
    "remark": { "value": "请注意查收", "color": "#173177" }
  },
  "miniprogram": {
    "appid": "小程序AppID",
    "pagepath": "pages/index/index"
  }
}
```

支持跳转链接（`url`）和小程序跳转（`miniprogram`），两者选其一。

### 模板管理

#### 模板列表
```
GET /api/admin/v1/wechat-template/list?page=1&limit=20
```

#### 新增模板
```
POST /api/admin/v1/wechat-template/add
```
请求参数：`template_id`（必填）、`title`（必填）、`content`（必填）、`remark`

#### 删除模板
```
POST /api/admin/v1/wechat-template/delete/:id
```

#### 同步微信模板
```
POST /api/admin/v1/wechat-template/sync
```

### 发送记录追踪

#### 发送记录列表
```
GET /api/admin/v1/wechat-template/log?openid=&template_id=&page=1&limit=20
```

记录包含：接收者openid、模板ID、发送内容、发送状态、发送时间。

### 行业设置

#### 获取当前行业
```
GET /api/admin/v1/wechat-template/industry
```

#### 设置行业
```
POST /api/admin/v1/wechat-template/industry
```
请求参数：`industry_id1`（必填）、`industry_id2`（必填）

行业设置后每月仅可修改一次。

## 用户标签管理

### 功能说明

微信标签是微信服务器提供的用户分组能力，与本地分组不同，标签由微信服务器管理，同步到本地使用。

### 标签CRUD操作

#### 同步微信标签
```
POST /api/admin/v1/wechat-tag/sync
```
从微信服务器同步所有标签到本地数据库。

#### 标签列表
```
GET /api/admin/v1/wechat-tag/list?page=1&limit=50
```

#### 新增标签
```
POST /api/admin/v1/wechat-tag/add
```
请求参数：`name`（必填）

#### 更新标签
```
POST /api/admin/v1/wechat-tag/update/:id
```
请求参数：`name`（必填）

#### 删除标签
```
POST /api/admin/v1/wechat-tag/delete/:id
```

### 批量打标

#### 批量为用户打标签
```
POST /api/admin/v1/wechat-tag/batch-tag
```
请求参数：`tag_id`（必填）、`openid_list`（必填，OpenID数组）

#### 批量取消标签
```
POST /api/admin/v1/wechat-tag/batch-untag
```
请求参数：`tag_id`（必填）、`openid_list`（必填，OpenID数组）

### 按标签查询用户

#### 获取标签下用户列表
```
GET /api/admin/v1/wechat-tag/users/:tag_id?next_openid=&page=1&limit=20
```

#### 获取用户标签列表
```
GET /api/admin/v1/wechat-tag/user-tags/:openid
```

### 与分组的区别

| 对比项 | 标签 | 分组 |
|--------|------|------|
| 管理方 | 微信服务器 | 本地数据库 |
| 数量限制 | 100个标签 | 无限制 |
| 用户可拥有 | 多个标签 | 仅一个分组 |
| 群发支持 | 支持按标签群发 | 不支持 |
| 微信后台可见 | 是 | 否 |

## 永久素材

### 功能说明

永久素材存储在微信服务器，不会过期，可重复使用。与临时素材（上传后仅保留3天）不同，永久素材适合长期使用的图片、语音、视频等内容。

### 与临时素材的区别

| 对比项 | 临时素材 | 永久素材 |
|--------|----------|----------|
| 有效期 | 3天 | 永久 |
| 数量限制 | 无限制 | 有上限（图片5000、其他1000） |
| 获取方式 | media_id + 下载接口 | media_id + 获取接口 |
| 适用场景 | 临时发送 | 长期复用 |

### 支持的素材类型

| 类型 | 说明 | 上传限制 |
|------|------|----------|
| image | 图片素材 | 1MB，JPG/PNG格式 |
| voice | 语音素材 | 2MB，AMR格式 |
| video | 视频素材 | 10MB，MP4格式 |
| thumb | 缩略图 | 64KB，JPG格式 |

### 接口说明

#### 上传永久图片素材
```
POST /api/admin/v1/wechat-material-plus/upload-image
```
请求参数：`file`（图片文件）、`name`

#### 上传永久语音素材
```
POST /api/admin/v1/wechat-material-plus/upload-voice
```
请求参数：`file`（语音文件）、`name`

#### 上传永久视频素材
```
POST /api/admin/v1/wechat-material-plus/upload-video
```
请求参数：`file`（视频文件）、`title`、`description`

#### 上传缩略图
```
POST /api/admin/v1/wechat-material-plus/upload-thumb
```
请求参数：`file`（图片文件）、`name`

#### 素材列表
```
GET /api/admin/v1/wechat-material-plus/list?type=image&offset=0&count=20
```

#### 素材数量统计
```
GET /api/admin/v1/wechat-material-plus/count
```

#### 删除素材
```
POST /api/admin/v1/wechat-material-plus/delete
```
请求参数：`media_id`（必填）

#### 素材下载
```
GET /api/admin/v1/wechat-material-plus/download?media_id=xxx
```

### 图文素材管理

#### 获取素材列表
```
GET /api/admin/v1/wechat-material-plus/news-list?offset=0&count=20
```

#### 上传图文素材
```
POST /api/admin/v1/wechat-material-plus/upload-news
```
请求参数：`articles`（图文数组）

#### 修改图文素材
```
POST /api/admin/v1/wechat-material-plus/update-news
```
请求参数：`media_id`（必填）、`articles`（必填）

## 高级群发

### 功能说明

高级群发支持按标签精准群发、按OpenID定向群发、群发预览、群发撤销等功能。

### 群发方式

| 方式 | 说明 | 使用场景 |
|------|------|----------|
| 全量群发 | 向所有粉丝群发 | 全局通知 |
| 按标签群发 | 向指定标签用户群发 | 精准推送 |
| 按OpenID群发 | 向指定OpenID列表群发 | 定向推送 |

### 支持的群发类型

| 类型 | 说明 |
|------|------|
| text | 文本群发 |
| image | 图片群发 |
| mpnews | 图文群发 |
| mpvideo | 视频群发（需先上传为永久素材） |
| voice | 语音群发 |

### 接口说明

#### 按标签群发图文
```
POST /api/admin/v1/mass-send-plus/send-by-tag
```
请求参数：`tag_id`（必填）、`media_id`（必填）

#### 按OpenID群发图文
```
POST /api/admin/v1/mass-send-plus/send-by-openid
```
请求参数：`openid_list`（必填）、`media_id`（必填）

#### 全量群发文本
```
POST /api/admin/v1/mass-send-plus/send-all-text
```
请求参数：`content`（必填）

#### 群发预览
```
POST /api/admin/v1/mass-send-plus/preview
```
请求参数：`openid` 或 `wxname`（必填）、群发内容

预览不会真正发送给所有用户，仅发送给自己测试。

#### 群发撤销（仅图文）
```
POST /api/admin/v1/mass-send-plus/cancel/:msg_id
```
仅图文消息可撤销，发送后短时间内可撤销。

#### 群发状态查询
```
GET /api/admin/v1/mass-send-plus/status/:msg_id
```

#### 群发记录列表
```
GET /api/admin/v1/mass-send-plus/list?page=1&limit=20
```

## 草稿箱与发布管理

### 草稿箱

#### 创建草稿
```
POST /api/admin/v1/wechat-draft/add
```
请求参数：`articles`（图文数组，必填）

#### 草稿列表
```
GET /api/admin/v1/wechat-draft/list?offset=0&count=20
```

#### 获取草稿详情
```
GET /api/admin/v1/wechat-draft/get?media_id=xxx
```

#### 更新草稿
```
POST /api/admin/v1/wechat-draft/update
```
请求参数：`media_id`（必填）、`index`（必填）、`articles`（必填）

#### 删除草稿
```
POST /api/admin/v1/wechat-draft/delete
```
请求参数：`media_id`（必填）

### 从内容管理一键创建

内容管理模块提供"创建微信草稿"功能，一键将已有文章转为微信图文草稿：
1. 进入内容管理，选择文章
2. 点击"创建微信草稿"按钮
3. 自动提取标题、封面、正文内容
4. 同步到微信草稿箱

### 发布管理

#### 发布草稿
```
POST /api/admin/v1/wechat-publish/publish
```
请求参数：`media_id`（草稿media_id，必填）

#### 发布列表
```
GET /api/admin/v1/wechat-publish/list?offset=0&count=20
```

#### 获取发布状态
```
GET /api/admin/v1/wechat-publish/get?article_id=xxx
```

#### 已发布文章管理

本地 `wechat_publish` 表记录已发布文章信息，包含：文章标题、media_id、发布时间、阅读数、转发数等。

## 场景二维码增强

### 临时二维码

- 类型：`QR_SCENE`
- 有效期：7天（604800秒）
- 场景值：整型（scene_id）

### 永久二维码

- 类型：`QR_LIMIT_STR_SCENE`（字符串场景值）或 `QR_LIMIT_SCENE`（整型场景值）
- 有效期：永久有效
- 场景值：字符串（最长64字符）或整型

### 接口说明

#### 生成永久二维码
```
POST /api/admin/v1/wechat-scene-plus/generate-permanent/:id
```

#### 快捷生成临时二维码
```
POST /api/admin/v1/wechat-scene-plus/generate-temporary/:id
```

#### 场景字符串二维码
```
POST /api/admin/v1/wechat-scene-plus/generate-string
```
请求参数：`scene_str`（必填，场景字符串）、`name`

### 场景值管理

场景值用于区分不同的推广渠道、活动等。每个场景值对应一个二维码，用户扫码关注时携带该场景值。

### 扫码统计

- `scan_count` 字段记录扫码次数
- 区分首次关注扫码和非关注扫码
- 扫码时间记录

## 数据统计

### 用户增长概况

统计指定日期范围内的用户增长数据：

```
GET /api/admin/v1/wechat-stats/user-summary?begin_date=2026-06-01&end_date=2026-06-04
```

返回数据：新增用户数、取消关注数、净增用户数、累积用户数。

### 用户累积数据

```
GET /api/admin/v1/wechat-stats/user-cumulate?begin_date=2026-06-01&end_date=2026-06-04
```

返回每日累积用户数。

### 图文统计

#### 图文群发统计
```
GET /api/admin/v1/wechat-stats/article-summary?begin_date=2026-06-01&end_date=2026-06-04
```

#### 图文7日统计
```
GET /api/admin/v1/wechat-stats/article-total?begin_date=2026-06-01&end_date=2026-06-04
```

### 消息分析

#### 消息发送概况
```
GET /api/admin/v1/wechat-stats/message-summary?begin_date=2026-06-01&end_date=2026-06-04
```

#### 消息分布统计
```
GET /api/admin/v1/wechat-stats/message-distribution?begin_date=2026-06-01&end_date=2026-06-04
```

#### 消息分时统计
```
GET /api/admin/v1/wechat-stats/message-hourly?begin_date=2026-06-01&end_date=2026-06-04
```

### 接口分析

#### 接口调用概况
```
GET /api/admin/v1/wechat-stats/interface-summary?begin_date=2026-06-01&end_date=2026-06-04
```

#### 接口分时统计
```
GET /api/admin/v1/wechat-stats/interface-hourly?begin_date=2026-06-01&end_date=2026-06-04
```

### 分享转发统计

#### 分享统计
```
GET /api/admin/v1/wechat-stats/share-summary?begin_date=2026-06-01&end_date=2026-06-04
```

#### 分享7日汇总
```
GET /api/admin/v1/wechat-stats/share-total?begin_date=2026-06-01&end_date=2026-06-04
```

## 微信API封装类

### WechatApi 服务类

新增 `WechatApi` 服务类，统一封装所有微信API调用，自动管理 access_token、jsapi_ticket，并提供统一错误处理。

### 核心特性

- **access_token 自动管理**：内部缓存，过期自动刷新
- **jsapi_ticket 自动管理**：内部缓存，过期自动刷新
- **统一错误处理**：所有API调用返回统一格式，自动检测错误码
- **HTTP 请求封装**：统一GET/POST方法，自动拼接完整URL

### 支持的API方法

#### 基础支持
| 方法 | 说明 |
|------|------|
| `getAccessToken()` | 获取 access_token |
| `getJsapiTicket()` | 获取 jsapi_ticket |
| `getServerIp()` | 获取微信服务器IP列表 |
| `clearQuota()` | 清除API调用配额 |
| `shortUrl(longUrl)` | 长链接转短链接 |

#### 用户管理
| 方法 | 说明 |
|------|------|
| `getUserList(nextOpenid)` | 获取用户列表 |
| `getUserInfo(openid)` | 获取用户基本信息 |
| `batchGetUserInfo(openidList)` | 批量获取用户信息 |
| `updateRemark(openid, remark)` | 修改用户备注名 |
| `getUserBlacklist(openid)` | 获取黑名单 |
| `batchBlacklist(openidList)` | 批量拉黑 |
| `batchUnblacklist(openidList)` | 批量取消拉黑 |

#### 用户标签
| 方法 | 说明 |
|------|------|
| `getTagList()` | 获取标签列表 |
| `createTag(name)` | 创建标签 |
| `updateTag(tagId, name)` | 更新标签 |
| `deleteTag(tagId)` | 删除标签 |
| `batchTagUser(tagId, openidList)` | 批量打标 |
| `batchUntagUser(tagId, openidList)` | 批量取消标签 |
| `getUserTags(openid)` | 获取用户标签 |
| `getUserByTag(tagId, nextOpenid)` | 按标签获取用户 |

#### 消息管理
| 方法 | 说明 |
|------|------|
| `sendCustomMessage(data)` | 发送客服消息 |
| `setTyping(openid, command)` | 设置输入状态 |
| `sendTemplateMessage(data)` | 发送模板消息 |
| `getTemplateList()` | 获取模板列表 |
| `addTemplate(templateId)` | 添加模板 |
| `deleteTemplate(templateId)` | 删除模板 |
| `setIndustry(id1, id2)` | 设置行业 |
| `getIndustry()` | 获取行业 |

#### 素材管理
| 方法 | 说明 |
|------|------|
| `uploadMaterial(type, file)` | 上传临时素材 |
| `uploadPermanentMaterial(type, file)` | 上传永久素材 |
| `uploadVideoMaterial(file, title, desc)` | 上传永久视频素材 |
| `uploadNews(articles)` | 上传图文素材 |
| `updateNews(mediaId, articles)` | 修改图文素材 |
| `getMaterial(mediaId)` | 获取永久素材 |
| `deleteMaterial(mediaId)` | 删除永久素材 |
| `getMaterialCount()` | 获取素材数量 |
| `getMaterialList(type, offset, count)` | 获取素材列表 |

#### 群发消息
| 方法 | 说明 |
|------|------|
| `massSendAll(data)` | 全量群发 |
| `massSendByTag(tagId, data)` | 按标签群发 |
| `massSendByOpenid(openidList, data)` | 按OpenID群发 |
| `massPreview(data)` | 群发预览 |
| `massCancel(msgId)` | 撤销群发 |
| `massGetStatus(msgId)` | 查询群发状态 |

#### 草稿与发布
| 方法 | 说明 |
|------|------|
| `addDraft(articles)` | 创建草稿 |
| `getDraft(mediaId)` | 获取草稿 |
| `updateDraft(mediaId, index, articles)` | 更新草稿 |
| `deleteDraft(mediaId)` | 删除草稿 |
| `getDraftList(offset, count)` | 获取草稿列表 |
| `publish(mediaId)` | 发布草稿 |
| `getPublish(articleId)` | 获取发布状态 |
| `getPublishList(offset, count)` | 获取发布列表 |

#### 菜单管理
| 方法 | 说明 |
|------|------|
| `createMenu(menu)` | 创建菜单 |
| `getMenu()` | 获取菜单 |
| `deleteMenu()` | 删除菜单 |
| `createConditionalMenu(menu)` | 创建个性化菜单 |
| `deleteConditionalMenu(menuId)` | 删除个性化菜单 |
| `tryConditionalMenu(openid)` | 测试个性化菜单 |

#### 二维码
| 方法 | 说明 |
|------|------|
| `createQrcode(sceneId, expire)` | 创建临时二维码 |
| `createLimitQrcode(sceneId)` | 创建永久二维码（整型） |
| `createLimitStrQrcode(sceneStr)` | 创建永久二维码（字符串） |

#### 数据统计
| 方法 | 说明 |
|------|------|
| `getUserSummary(beginDate, endDate)` | 用户增长概况 |
| `getUserCumulate(beginDate, endDate)` | 用户累积数据 |
| `getArticleSummary(beginDate, endDate)` | 图文统计 |
| `getArticleTotal(beginDate, endDate)` | 图文7日汇总 |
| `getMessageSummary(beginDate, endDate)` | 消息概况 |
| `getMessageDistribution(beginDate, endDate)` | 消息分布 |
| `getMessageHourly(beginDate, endDate)` | 消息分时 |
| `getInterfaceSummary(beginDate, endDate)` | 接口概况 |
| `getInterfaceHourly(beginDate, endDate)` | 接口分时 |
| `getShareSummary(beginDate, endDate)` | 分享统计 |
| `getShareTotal(beginDate, endDate)` | 分享7日汇总 |

#### 辅助工具
| 方法 | 说明 |
|------|------|
| `checkHealth()` | 健康检查 |
| `getCallbackIp()` | 获取微信服务器IP |
| `shortenUrl(longUrl)` | 长链接转短链接 |

## 路由列表

### 客服消息
| 路由 | 方法 | 说明 |
|------|------|------|
| `/api/admin/v1/wechat-custom/send-text` | POST | 发送客服文本消息 |
| `/api/admin/v1/wechat-custom/send-image` | POST | 发送客服图片消息 |
| `/api/admin/v1/wechat-custom/send-voice` | POST | 发送客服语音消息 |
| `/api/admin/v1/wechat-custom/send-video` | POST | 发送客服视频消息 |
| `/api/admin/v1/wechat-custom/send-music` | POST | 发送客服音乐消息 |
| `/api/admin/v1/wechat-custom/send-news` | POST | 发送客服图文消息 |
| `/api/admin/v1/wechat-custom/typing` | POST | 设置正在输入状态 |
| `/api/admin/v1/wechat-custom/records` | GET | 客服会话记录查询 |

### 模板消息
| 路由 | 方法 | 说明 |
|------|------|------|
| `/api/admin/v1/wechat-template/send` | POST | 发送模板消息 |
| `/api/admin/v1/wechat-template/list` | GET | 模板列表 |
| `/api/admin/v1/wechat-template/add` | POST | 新增模板 |
| `/api/admin/v1/wechat-template/delete/:id` | POST | 删除模板 |
| `/api/admin/v1/wechat-template/sync` | POST | 同步微信模板 |
| `/api/admin/v1/wechat-template/log` | GET | 发送记录列表 |
| `/api/admin/v1/wechat-template/industry` | GET | 获取当前行业 |
| `/api/admin/v1/wechat-template/industry` | POST | 设置行业 |

### 标签管理
| 路由 | 方法 | 说明 |
|------|------|------|
| `/api/admin/v1/wechat-tag/list` | GET | 标签列表 |
| `/api/admin/v1/wechat-tag/add` | POST | 新增标签 |
| `/api/admin/v1/wechat-tag/update/:id` | POST | 更新标签 |
| `/api/admin/v1/wechat-tag/delete/:id` | POST | 删除标签 |
| `/api/admin/v1/wechat-tag/sync` | POST | 同步微信标签 |
| `/api/admin/v1/wechat-tag/batch-tag` | POST | 批量打标 |
| `/api/admin/v1/wechat-tag/batch-untag` | POST | 批量取消标签 |
| `/api/admin/v1/wechat-tag/users/:tag_id` | GET | 按标签查询用户 |
| `/api/admin/v1/wechat-tag/user-tags/:openid` | GET | 获取用户标签列表 |

### 用户增强
| 路由 | 方法 | 说明 |
|------|------|------|
| `/api/admin/v1/wechat-user-plus/detail/:id` | GET | 用户详细信息 |
| `/api/admin/v1/wechat-user-plus/batch-get` | POST | 批量获取用户信息 |
| `/api/admin/v1/wechat-user-plus/remark` | POST | 修改备注名 |
| `/api/admin/v1/wechat-user-plus/batch-remark` | POST | 批量修改备注 |
| `/api/admin/v1/wechat-user-plus/blacklist` | GET | 黑名单列表 |
| `/api/admin/v1/wechat-user-plus/blacklist` | POST | 拉黑用户 |
| `/api/admin/v1/wechat-user-plus/blacklist` | DELETE | 取消拉黑 |

### 永久素材
| 路由 | 方法 | 说明 |
|------|------|------|
| `/api/admin/v1/wechat-material-plus/upload-image` | POST | 上传永久图片 |
| `/api/admin/v1/wechat-material-plus/upload-voice` | POST | 上传永久语音 |
| `/api/admin/v1/wechat-material-plus/upload-video` | POST | 上传永久视频 |
| `/api/admin/v1/wechat-material-plus/upload-thumb` | POST | 上传缩略图 |
| `/api/admin/v1/wechat-material-plus/list` | GET | 素材列表 |
| `/api/admin/v1/wechat-material-plus/count` | GET | 素材数量统计 |
| `/api/admin/v1/wechat-material-plus/delete` | POST | 删除素材 |
| `/api/admin/v1/wechat-material-plus/download` | GET | 素材下载 |
| `/api/admin/v1/wechat-material-plus/news-list` | GET | 图文素材列表 |
| `/api/admin/v1/wechat-material-plus/upload-news` | POST | 上传图文素材 |
| `/api/admin/v1/wechat-material-plus/update-news` | POST | 修改图文素材 |

### 高级群发
| 路由 | 方法 | 说明 |
|------|------|------|
| `/api/admin/v1/mass-send-plus/send-by-tag` | POST | 按标签群发 |
| `/api/admin/v1/mass-send-plus/send-by-openid` | POST | 按OpenID群发 |
| `/api/admin/v1/mass-send-plus/send-all-text` | POST | 全量文本群发 |
| `/api/admin/v1/mass-send-plus/send-all-image` | POST | 全量图片群发 |
| `/api/admin/v1/mass-send-plus/send-all-mpnews` | POST | 全量图文群发 |
| `/api/admin/v1/mass-send-plus/send-all-video` | POST | 全量视频群发 |
| `/api/admin/v1/mass-send-plus/send-all-voice` | POST | 全量语音群发 |
| `/api/admin/v1/mass-send-plus/preview` | POST | 群发预览 |
| `/api/admin/v1/mass-send-plus/cancel/:msg_id` | POST | 群发撤销 |
| `/api/admin/v1/mass-send-plus/status/:msg_id` | GET | 群发状态查询 |
| `/api/admin/v1/mass-send-plus/list` | GET | 群发记录列表 |

### 草稿箱
| 路由 | 方法 | 说明 |
|------|------|------|
| `/api/admin/v1/wechat-draft/add` | POST | 创建草稿 |
| `/api/admin/v1/wechat-draft/list` | GET | 草稿列表 |
| `/api/admin/v1/wechat-draft/get` | GET | 草稿详情 |
| `/api/admin/v1/wechat-draft/update` | POST | 更新草稿 |
| `/api/admin/v1/wechat-draft/delete` | POST | 删除草稿 |

### 发布管理
| 路由 | 方法 | 说明 |
|------|------|------|
| `/api/admin/v1/wechat-publish/publish` | POST | 发布草稿 |
| `/api/admin/v1/wechat-publish/list` | GET | 发布列表 |
| `/api/admin/v1/wechat-publish/get` | GET | 发布状态 |
| `/api/admin/v1/wechat-publish/delete` | POST | 删除发布记录 |

### 场景二维码增强
| 路由 | 方法 | 说明 |
|------|------|------|
| `/api/admin/v1/wechat-scene-plus/generate-permanent/:id` | POST | 生成永久二维码 |
| `/api/admin/v1/wechat-scene-plus/generate-temporary/:id` | POST | 生成临时二维码 |
| `/api/admin/v1/wechat-scene-plus/generate-string` | POST | 生成字符串场景二维码 |
| `/api/admin/v1/wechat-scene-plus/list` | GET | 场景列表 |

### 数据统计
| 路由 | 方法 | 说明 |
|------|------|------|
| `/api/admin/v1/wechat-stats/user-summary` | GET | 用户增长概况 |
| `/api/admin/v1/wechat-stats/user-cumulate` | GET | 用户累积数据 |
| `/api/admin/v1/wechat-stats/article-summary` | GET | 图文群发统计 |
| `/api/admin/v1/wechat-stats/article-total` | GET | 图文7日汇总 |
| `/api/admin/v1/wechat-stats/message-summary` | GET | 消息发送概况 |
| `/api/admin/v1/wechat-stats/message-distribution` | GET | 消息分布统计 |
| `/api/admin/v1/wechat-stats/message-hourly` | GET | 消息分时统计 |
| `/api/admin/v1/wechat-stats/interface-summary` | GET | 接口调用概况 |
| `/api/admin/v1/wechat-stats/interface-hourly` | GET | 接口分时统计 |
| `/api/admin/v1/wechat-stats/share-summary` | GET | 分享转发统计 |
| `/api/admin/v1/wechat-stats/share-total` | GET | 分享7日汇总 |

### 辅助工具
| 路由 | 方法 | 说明 |
|------|------|------|
| `/api/admin/v1/wechat-helper/clear-quota` | POST | 清除API调用配额 |
| `/api/admin/v1/wechat-helper/server-ip` | GET | 获取微信服务器IP |
| `/api/admin/v1/wechat-helper/short-url` | POST | 长链接转短链接 |
| `/api/admin/v1/wechat-helper/health` | GET | 微信API健康检查 |

### 菜单增强
| 路由 | 方法 | 说明 |
|------|------|------|
| `/api/admin/v1/wechat-menu-plus/sync-from-wechat` | POST | 从微信服务器拉取菜单 |
| `/api/admin/v1/wechat-menu-plus/create-conditional` | POST | 创建个性化菜单 |
| `/api/admin/v1/wechat-menu-plus/delete-conditional` | POST | 删除个性化菜单 |
| `/api/admin/v1/wechat-menu-plus/try` | POST | 测试个性化菜单 |
| `/api/admin/v1/wechat-menu-plus/delete` | POST | 删除菜单 |

## 更新日志

### v2.0.0 (2026-06-04)

**微信API统一封装：**
- 新增 WechatApi 服务类，统一处理 access_token、HTTP 请求、错误处理
- 支持 68+ 个微信 API 方法
- access_token 自动缓存管理
- jsapi_ticket 自动缓存管理

**客服消息：**
- 新增 WechatCustomController，支持 6 种消息类型主动推送
- 支持文本/图片/语音/视频/音乐/图文消息
- 支持正在输入状态
- 客服会话记录查询

**模板消息：**
- 新增 WechatTemplateController，完整模板消息管理
- 模板本地配置与发送记录追踪
- 支持跳转链接和小程序跳转
- 行业设置与获取

**用户标签管理：**
- 新增 WechatTagController，完整标签 CRUD
- 同步微信标签到本地
- 批量打标/取消标签
- 按标签查询用户列表

**用户增强功能：**
- 新增 WechatUserPlusController
- 用户详细信息获取（合并API和本地数据）
- 备注名修改与批量修改
- 黑名单管理（拉黑/取消拉黑）
- 批量获取用户信息

**永久素材管理：**
- 新增 WechatMaterialPlusController
- 永久素材上传/删除/获取/下载
- 支持图片/语音/视频/缩略图
- 素材数量统计
- 图文素材草稿箱与发布管理

**高级群发：**
- 新增 MassSendPlusController
- 按标签/按OpenID精准群发
- 支持图文/视频/语音群发
- 群发预览功能
- 群发撤销（仅图文）
- 群发状态查询

**草稿箱与发布管理：**
- 新增 WechatDraftController 和 WechatPublishController
- 草稿创建/编辑/删除
- 从内容管理模块一键创建草稿
- 草稿发布与状态查询
- 已发布文章管理

**场景二维码增强：**
- 新增 WechatScenePlusController
- 永久二维码生成（永久有效）
- 场景字符串支持
- 快捷生成临时/永久二维码

**数据统计：**
- 新增 WechatStatsController
- 用户增长/累积数据分析
- 图文群发统计与7日汇总
- 消息发送概况/分布/分时统计
- 接口调用分析
- 分享转发统计

**辅助工具：**
- 新增 WechatHelperController
- API调用配额清除
- 微信服务器IP列表获取
- 长链接转短链接
- 微信API健康检查

**菜单增强：**
- 新增 WechatMenuPlusController
- 从微信服务器拉取菜单
- 9种高级菜单类型支持（扫码/拍照/地理位置/小程序）
- 个性化菜单创建与测试
- 菜单删除功能

**消息处理增强：**
- WechatMessageController 新增 5 种消息类型处理
- 语音消息识别与关键词回复
- 地理位置消息保存
- 链接消息处理
- 扫码事件处理（SCAN）
- 上报地理位置事件（LOCATION）
- 消息记录新增 openid 关联

**数据库升级：**
- 新增 wechat_tag 标签表
- 新增 wechat_template 模板表
- 新增 wechat_template_log 发送记录表
- 新增 wechat_draft 草稿表
- 新增 wechat_publish 发布记录表
- wechat_message 新增 openid 字段
- wechat_user 新增关注场景字段
- wechat_scene 新增永久二维码字段
- wechat_mass_send 新增精准群发字段
