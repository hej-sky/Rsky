# 微信JSSDK与前端共通库文档

## 文档信息

- 功能名称：微信JSSDK配置与前端共通库
- 创建日期：2026-05-23
- 更新日期：2026-05-31
- 状态：已完成

---

## 一、功能概述

本项目已实现微信JSSDK配置功能和前端共通JS库，支持微信分享、图片选择、地理位置、静默授权登录等微信特有功能。

### 核心能力

- ✅ 微信JSSDK动态配置（分享、图片、位置、扫一扫等）
- ✅ 微信静默授权登录（snsapi_base）和点击授权登录（snsapi_userinfo）
- ✅ 自动创建微信登录按钮（零配置）
- ✅ 前端共通JS库封装（`/static/lib/wechat/wechat.js`）

---

## 二、配置步骤

### 2.1 后台配置参数

登录后台管理系统，在系统配置中设置以下参数：

| 参数名称 | 说明 | 获取方式 |
|---------|------|---------|
| `wechat_service_enabled` | 微信公众号服务是否启用 | 填写 `1` 启用，`0` 禁用 |
| `wechat_appid` | 微信公众号AppID | 登录微信公众平台 → 开发 → 基本配置 → AppID |
| `wechat_appsecret` | 微信公众号AppSecret | 登录微信公众平台 → 开发 → 基本配置 → AppSecret |
| `wechat_token` | 微信公众号Token | 自定义设置，需与公众平台配置一致 |
| `wechat_encoding_aes_key` | 消息加密密钥 | 自定义设置或随机生成 |
| `wechat_login_enabled` | 是否启用微信快捷登录 | 填写 `1` 启用，`0` 禁用 |
| `wechat_web_auth_enabled` | 是否启用网页授权 | 填写 `1` 启用，`0` 禁用 |
| `wechat_auth_scope` | 网页授权作用域 | `snsapi_userinfo`（默认）/ `snsapi_base` |

### 2.2 微信公众平台配置

#### JS接口安全域名

1. 登录微信公众平台：https://mp.weixin.qq.com
2. 进入 **设置 → 公众号设置 → 功能设置**
3. 配置 **JS接口安全域名**：
   - 填写您的域名（不含http://和路径）
   - 例如：`www.example.com` 或 `h5.example.com`
   - **注意**：需要下载验证文件并放到网站根目录

#### IP白名单

1. 进入 **开发 → 基本配置**
2. 配置 **IP白名单**：添加您的服务器IP地址

#### 网页授权域名（如需微信登录）

1. 进入 **设置 → 公众号设置 → 功能设置**
2. 配置 **网页授权域名**

---

## 三、接口说明

### 3.1 获取JSSDK配置接口

**接口地址**：`GET /api/admin/v1/wechat/jssdk-config`

**请求参数**：
- `url`：当前页面的完整URL（必填）

**返回示例**：
```json
{
  "code": 0,
  "msg": "success",
  "data": {
    "appId": "wx1234567890abcdef",
    "timestamp": 1234567890,
    "nonceStr": "abcdef123456",
    "signature": "1234567890abcdef1234567890abcdef",
    "jsApiList": [
      "updateAppMessageShareData",
      "updateTimelineShareData",
      "onMenuShareTimeline",
      "onMenuShareAppMessage"
    ]
  }
}
```

### 3.2 前端API接口（公开）

| 接口 | 方法 | 说明 |
|------|------|------|
| `/api/v1/wechat/jssdk-config` | GET | 获取JSSDK配置 |
| `/api/v1/wechat/authorize` | GET | 获取授权URL |
| `/api/v1/wechat/callback` | GET | 处理授权回调 |

### 3.3 微信配置接口

**接口地址**：`GET /api/v1/wechat/config`

**返回示例**：
```json
{
  "code": 0,
  "msg": "success",
  "data": {
    "wechat_enabled": true,
    "wechat_login_enabled": true,
    "wechat_web_auth_enabled": true,
    "wechat_auth_scope": "snsapi_userinfo"
  }
}
```

**配置项说明**：

| 配置项 | 类型 | 说明 |
|--------|------|------|
| wechat_enabled | boolean | 微信公众号服务是否启用（总开关） |
| wechat_login_enabled | boolean | 微信快捷登录是否启用 |
| wechat_web_auth_enabled | boolean | 网页授权是否启用 |
| wechat_auth_scope | string | 网页授权作用域（snsapi_base/snsapi_userinfo） |

---

## 四、前端共通JS库使用

### 4.1 快速开始

#### 步骤1：引入文件

```html
<script src="/static/lib/wechat/wechat.js"></script>
```

#### 步骤2：初始化

```javascript
Wechat.init({
    apiBase: '/api/v1',
    state: 'my_app',
    onLoginSuccess: function(data) {
        console.log('openid:', data.openid);
    }
});
```

#### 步骤3：调用功能

```javascript
// 登录
Wechat.login(function(data) {
    $('#openid').val(data.openid);
});

// 分享
Wechat.share({
    title: '分享标题',
    desc: '分享描述',
    link: window.location.href,
    imgUrl: '图片URL'
});

// 获取openid
var openid = Wechat.getOpenid();

// 检查是否登录
if (Wechat.isLoggedIn()) {
    // 已登录
}
```

### 4.2 完整配置示例

```javascript
Wechat.init({
    apiBase: '/api/v1',
    state: 'my_app',
    debug: false,
    
    // 登录按钮配置
    showLoginButton: true,
    buttonPosition: 'bottom',      // top 或 bottom
    buttonBottom: '20px',
    buttonRight: '20px',
    buttonTop: '20px',
    buttonLeft: '20px',
    buttonZIndex: 9999,
    buttonText: '微信快速登录',
    buttonLoginText: '已登录',
    buttonColor: '#07c160',
    buttonWidth: '140px',
    buttonHeight: '44px',
    buttonTextColor: '#fff',
    buttonIcon: true,
    buttonRound: true,
    buttonShadow: true,
    
    // 回调函数
    onReady: function() { /* JSSDK就绪 */ },
    onLoginSuccess: function(data) { /* 登录成功 */ },
    onLoginFail: function(error) { /* 登录失败 */ },
    onButtonClick: function(data) { /* 按钮点击 */ }
});
```

### 4.3 API文档

#### 初始化

```javascript
Wechat.init(options)
```

#### 登录

```javascript
Wechat.login(successCallback, failCallback)
```

#### 分享

```javascript
Wechat.share({
    title: '分享标题',
    desc: '分享描述',
    link: '链接',
    imgUrl: '图片URL'
})
```

#### 获取信息

```javascript
Wechat.getOpenid()         // 获取openid
Wechat.getUserInfo()       // 获取用户信息
Wechat.isLoggedIn()        // 检查登录状态
Wechat.isInWechatBrowser() // 检查是否在微信浏览器
```

#### 按钮控制

```javascript
Wechat.showLoginButton()    // 显示按钮
Wechat.hideLoginButton()    // 隐藏按钮
Wechat.removeLoginButton()  // 移除按钮
Wechat.updateButtonConfig(options) // 更新按钮配置
```

#### 其他功能

```javascript
Wechat.chooseImage(options)   // 选择图片
Wechat.uploadImage(options)   // 上传图片
Wechat.getLocation(success, fail) // 获取位置
Wechat.scanQRCode(options)    // 扫一扫
Wechat.logout()               // 退出登录
```

---

## 五、支持的JS接口列表

### 分享类
- `updateAppMessageShareData` - 自定义"分享给朋友"及"分享到QQ"按钮
- `updateTimelineShareData` - 自定义"分享到朋友圈"及"分享到QQ空间"按钮
- `onMenuShareTimeline` - 获取"分享到朋友圈"按钮点击状态（旧版）
- `onMenuShareAppMessage` - 获取"分享给朋友"按钮点击状态（旧版）
- `onMenuShareQQ` - 获取"分享到QQ"按钮点击状态（旧版）
- `onMenuShareWeibo` - 获取"分享到腾讯微博"按钮点击状态
- `onMenuShareQZone` - 获取"分享到QQ空间"按钮点击状态

### 图像类
- `chooseImage` - 拍照或从手机相册中选图
- `previewImage` - 预览图片
- `uploadImage` - 上传图片
- `downloadImage` - 下载图片
- `getLocalImgData` - 获取本地图片接口

### 音频类
- `startRecord` - 开始录音
- `stopRecord` - 停止录音
- `onVoiceRecordEnd` - 监听录音自动停止
- `playVoice` - 播放语音
- `pauseVoice` - 暂停播放
- `stopVoice` - 停止播放
- `onVoicePlayEnd` - 监听语音播放完毕
- `uploadVoice` - 上传语音
- `downloadVoice` - 下载语音
- `translateVoice` - 识别音频并返回识别结果

### 智能类
- `scanQRCode` - 调起微信扫一扫

### 位置类
- `openLocation` - 使用微信内置地图查看位置
- `getLocation` - 获取地理位置

### 界面类
- `hideOptionMenu` - 隐藏右上角菜单
- `showOptionMenu` - 显示右上角菜单
- `hideMenuItems` - 批量隐藏功能按钮
- `showMenuItems` - 批量显示功能按钮
- `hideAllNonBaseMenuItem` - 隐藏所有非基础按钮
- `showAllNonBaseMenuItem` - 显示所有被隐藏的非基础按钮
- `closeWindow` - 关闭当前网页窗口

---

## 六、使用示例

### 示例1：留言页面

```html
<script src="/static/lib/wechat/wechat.js"></script>
<script>
Wechat.init({
    apiBase: '/api/v1',
    state: 'guestbook',
    onLoginSuccess: function(data) {
        localStorage.setItem('guestbook_openid', data.openid);
    }
});

$(function() {
    // 登录按钮
    $('#wechat-login').click(function() {
        Wechat.login(
            function(data) {
                alert('登录成功');
            },
            function(error) {
                alert('登录失败');
            }
        );
    });
    
    // 分享
    Wechat.share({
        title: '在线留言',
        desc: '欢迎留言交流'
    });
});
</script>
```

### 示例2：活动页面

```html
<script src="/static/lib/wechat/wechat.js"></script>
<script>
Wechat.init({
    apiBase: '/api/v1',
    state: 'activity_2024'
});

$(function() {
    // 获取用户位置
    $('#location-btn').click(function() {
        Wechat.getLocation(
            function(loc) {
                console.log('位置:', loc.latitude, loc.longitude);
            },
            function(err) {
                alert('获取位置失败');
            }
        );
    });
    
    // 扫一扫
    $('#scan-btn').click(function() {
        Wechat.scanQRCode({
            needResult: 1,
            success: function(result) {
                console.log('扫码结果:', result);
            }
        });
    });
});
</script>
```

### 示例3：图片上传

```html
<script src="/static/lib/wechat/wechat.js"></script>
<script>
Wechat.init({
    apiBase: '/api/v1'
});

function uploadImages() {
    // 选择图片
    Wechat.chooseImage({
        count: 3,
        success: function(localIds) {
            // 上传图片
            Wechat.uploadImage({
                localIds: localIds,
                success: function(serverIds) {
                    // 发送到服务器
                    $.post('/api/upload', {
                        media_ids: serverIds.join(',')
                    });
                }
            });
        }
    });
}
</script>
```

---

## 七、常见问题

### 7.1 提示"invalid signature"

**原因**：
- URL参数不正确
- JS接口安全域名未配置或配置错误
- AppID或AppSecret错误

**解决方案**：
- 确保传递给接口的URL与当前页面URL完全一致
- 检查微信公众平台中的JS接口安全域名配置
- 检查后台配置的AppID和AppSecret是否正确

### 7.2 提示"config:ok"但分享功能不生效

**原因**：
- 分享链接域名与JS接口安全域名不一致
- 图片URL不正确

**解决方案**：
- 确保分享链接的域名已配置为JS接口安全域名
- 确保图片URL可访问且为完整URL

### 7.3 提示"permission denied"

**原因**：
- 公众号未开通相关接口权限
- 公众号类型不支持该接口

**解决方案**：
- 登录微信公众平台查看接口权限
- 部分接口需要微信认证后才能使用

---

## 八、生产环境部署

### 8.1 域名配置

确保生产环境的域名已在微信公众平台配置：
- JS接口安全域名
- 网页授权域名（如需微信登录）

### 8.2 HTTPS要求

微信JSSDK要求页面必须使用HTTPS协议，请确保：
- 服务器配置了SSL证书
- 页面使用HTTPS访问

### 8.3 缓存配置

系统已自动缓存access_token和jsapi_ticket：
- 缓存时间：7000秒（约2小时）
- 缓存键：`wechat_access_token_{appid}` 和 `wechat_jsapi_ticket_{appid}`

如需手动清除缓存，可使用：
```php
Cache::delete('wechat_access_token_' . $appid);
Cache::delete('wechat_jsapi_ticket_' . $appid);
```

---

## 九、使用建议

### 9.1 按钮位置选择
- **底部位置**：适合表单提交页面，不遮挡内容
- **顶部位置**：适合内容展示页面，方便快速登录

### 9.2 样式定制
- 可以根据品牌色调整按钮颜色
- 根据页面风格选择是否显示圆角和阴影

### 9.3 状态管理
- 登录成功后自动更新按钮文字和颜色
- 可以通过回调函数处理业务逻辑

### 9.4 浏览器兼容
- 自动检测微信浏览器，非微信环境不显示按钮
- 支持jQuery和原生fetch两种方式

### 9.5 快捷登录与网页授权

- **快捷登录**：仅在微信浏览器中显示登录按钮，用户主动点击触发，不自动跳转
- **网页授权**：仅在微信浏览器中自动跳转授权页，根据 scope 配置决定授权方式
- **scope配置**：从后端 `/api/v1/wechat/config` 接口获取，前端不硬编码
- **非微信浏览器**：不显示微信登录按钮，不执行授权跳转

---

## 十、文件清单

```
backend/public/static/lib/wechat/
├── wechat.js          # 共通JS库 (核心文件)
└── README.md          # 使用文档

backend/public/h5/
└── index.html         # 已集成共通库的示例页面
```

---

## 十一、特性总结

| 特性 | 说明 |
|------|------|
| 零配置 | 引入文件即可使用 |
| 自动化 | 自动检测微信浏览器 |
| 可定制 | 按钮样式位置完全自定义 |
| 易扩展 | 模块化设计，便于新增功能 |
| 文档全 | 完整的使用说明和示例 |
| 兼容性 | 支持jQuery和原生fetch |

---

## 十二、更新日志

### v1.2.0 (2026-05-31)
- 新增微信快捷登录与网页授权独立开关配置
- 新增 `wechat_web_auth_enabled` 和 `wechat_auth_scope` 配置项
- 前端 scope 参数从后端配置获取，不再硬编码
- 快捷登录只显示按钮不自动跳转，网页授权才自动跳转
- 非微信浏览器不显示微信登录按钮
- 新增 `/api/v1/wechat/config` 接口返回完整配置

### v1.1.0 (2026-05-23)
- 新增微信JSSDK配置功能
- 新增自动创建微信登录按钮功能
- 新增按钮位置配置（顶部/底部）
- 新增按钮样式自定义配置
- 新增显示/隐藏/移除/更新按钮API
- 新增微信浏览器检测功能
- 新增按钮点击回调
- 支持原生fetch（兼容无jQuery环境）
- 优化代码结构，提升可维护性

### v1.0.0 (2026-05-23)
- 初始版本
- 支持JSSDK配置
- 支持静默授权登录
- 支持微信分享
- 支持图片选择和上传
- 支持地理位置获取
- 支持扫一扫

---

## 相关文档

- [微信管理模块说明](../backend/modules/wechat/README.md)
- [系统配置说明](RskyCMS%20配置说明文档.md)
