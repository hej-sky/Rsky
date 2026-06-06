# 微信功能共通JS库使用说明

## 📦 文件位置

```
/static/lib/wechat/wechat.js
```

## 🚀 快速开始

### 1. 引入文件

```html
<!-- 在页面底部引入 -->
<script src="/static/lib/wechat/wechat.js"></script>
```

### 2. 初始化

```javascript
Wechat.init({
    apiBase: '/api/v1',           // API基础路径（必填）
    state: 'my_app',              // 状态参数（可选）
    showLoginButton: true,        // 是否显示登录按钮（可选）
    buttonPosition: 'bottom',     // 按钮位置：top|bottom（可选）
    buttonBottom: '20px',         // 底部距离（可选）
    buttonRight: '20px',          // 右侧距离（可选）
    debug: false,                  // 是否开启调试
    onLoginSuccess: function(data) {
        console.log('登录成功', data.openid);
    },
    onLoginFail: function(error) {
        console.log('登录失败', error);
    }
});
```

### 3. 使用功能

```javascript
// 微信登录
Wechat.login(function(data) {
    console.log('登录成功', data.openid);
});

// 配置分享
Wechat.share({
    title: '分享标题',
    desc: '分享描述',
    link: window.location.href,
    imgUrl: window.location.origin + '/static/images/share.png'
});

// 获取openid
var openid = Wechat.getOpenid();

// 检查是否登录
if (Wechat.isLoggedIn()) {
    console.log('已登录');
}

// 检查是否在微信浏览器
if (Wechat.isInWechatBrowser()) {
    console.log('在微信中');
}
```

---

## 📚 API文档

### init(options)

初始化微信功能库。

**参数：**
```javascript
Wechat.init({
    apiBase: '/api/v1',           // API基础路径（必填）
    state: 'wechat_h5',            // 状态参数，用于区分不同场景
    debug: false,                  // 是否开启调试模式
    authScope: '',                // 授权作用域（从后端配置自动获取）
    storageKey: 'wechat_openid',   // localStorage键名
    
    // 登录按钮配置
    showLoginButton: false,        // 是否显示登录按钮
    buttonPosition: 'bottom',      // 按钮位置：top|bottom
    buttonBottom: '20px',          // 底部距离
    buttonRight: '20px',           // 右侧距离
    buttonTop: '20px',             // 顶部距离
    buttonLeft: '20px',            // 左侧距离
    buttonZIndex: 9999,            // z-index
    buttonText: '微信快速登录',    // 按钮文字
    buttonLoginText: '已登录',    // 已登录文字
    buttonColor: '#07c160',        // 按钮颜色
    buttonWidth: '140px',          // 按钮宽度
    buttonHeight: '44px',          // 按钮高度
    buttonTextColor: '#fff',       // 文字颜色
    buttonIcon: true,              // 是否显示图标
    buttonRound: true,             // 是否圆角
    buttonShadow: true,            // 是否显示阴影
    
    // 回调函数（可选）
    onReady: function() {},       // JSSDK就绪回调
    onLoginSuccess: function(data) {},  // 登录成功回调
    onLoginFail: function(err) {},      // 登录失败回调
    onButtonClick: function(data) {}    // 按钮点击回调
});
```

**注意：**
- 只有在微信浏览器中才会显示登录按钮
- 如果需要显示登录按钮，必须设置 `showLoginButton: true`

---

### loadAuthConfig()

从后端加载授权配置（authScope），login() 方法会自动调用。

**示例：**
```javascript
Wechat.loadAuthConfig();
```

**说明：**
- 初始化时会自动调用此方法
- 获取后端配置的 `wechat_auth_scope` 值（snsapi_base 或 snsapi_userinfo）
- login() 方法使用此配置决定授权方式

---

### login(successCallback, failCallback)

微信静默授权登录。

**参数：**
```javascript
Wechat.login(
    function(data) {
        // 成功回调
        // data.openid    - 用户openid
        // data.userInfo  - 用户信息
        // data.token     - JWT token
    },
    function(error) {
        // 失败回调
    }
);
```

**示例：**
```javascript
document.getElementById('login-btn').onclick = function() {
    Wechat.login(
        function(data) {
            alert('登录成功，openid: ' + data.openid);
            document.getElementById('openid-input').value = data.openid;
        },
        function(error) {
            alert('登录失败: ' + error);
        }
    );
};
```

---

### share(shareConfig)

配置微信分享。

**参数：**
```javascript
Wechat.share({
    title: '分享标题',           // 分享标题
    desc: '分享描述',            // 分享描述
    link: '分享链接',            // 分享链接（可选，默认当前页）
    imgUrl: '图片URL',          // 分享图标（可选）
    
    success: function() {},     // 分享成功回调
    cancel: function() {}       // 分享取消回调
});
```

**示例：**
```javascript
Wechat.share({
    title: '青枣读书 - 培养孩子阅读习惯',
    desc: '阅读+写作训练+120万字有效阅读，越早开始越好！',
    link: window.location.href,
    imgUrl: window.location.origin + '/static/images/share.png',
    success: function() {
        console.log('分享成功');
    }
});
```

---

### showLoginButton()

显示登录按钮（如果还没有创建会自动创建）。

**示例：**
```javascript
Wechat.showLoginButton();
```

---

### hideLoginButton()

隐藏登录按钮。

**示例：**
```javascript
Wechat.hideLoginButton();
```

---

### removeLoginButton()

移除登录按钮。

**示例：**
```javascript
Wechat.removeLoginButton();
```

---

### updateButtonConfig(options)

更新按钮配置。

**参数：**
```javascript
Wechat.updateButtonConfig({
    buttonPosition: 'top',       // 改为顶部
    buttonTop: '20px',
    buttonLeft: '20px',
    buttonColor: '#009e5f',      // 改颜色
    buttonWidth: '150px'         // 改宽度
});
```

---

### getOpenid()

获取当前用户openid。

**返回值：** `string` - openid，未登录返回空字符串

**示例：**
```javascript
var openid = Wechat.getOpenid();
if (openid) {
    console.log('已登录，openid:', openid);
} else {
    console.log('未登录');
}
```

---

### getUserInfo()

获取当前用户信息。

**返回值：** `object` - 用户信息对象，未登录返回null

**示例：**
```javascript
var userInfo = Wechat.getUserInfo();
if (userInfo) {
    console.log('用户昵称:', userInfo.nickname);
    console.log('用户头像:', userInfo.headimgurl);
}
```

---

### isLoggedIn()

检查是否已登录。

**返回值：** `boolean`

**示例：**
```javascript
if (Wechat.isLoggedIn()) {
    console.log('已登录');
} else {
    console.log('未登录');
}
```

---

### isInWechatBrowser()

检查是否在微信浏览器中。

**返回值：** `boolean`

**示例：**
```javascript
if (Wechat.isInWechatBrowser()) {
    console.log('在微信中');
} else {
    console.log('不在微信中');
}
```

---

### logout()

清除登录状态。

**示例：**
```javascript
Wechat.logout();
```

---

### chooseImage(options)

选择图片（调起微信相册/相机）。

**参数：**
```javascript
Wechat.chooseImage({
    count: 9,                    // 选择图片数量（默认9张）
    success: function(localIds) {},  // 成功回调，返回本地图片ID数组
    fail: function(err) {}       // 失败回调
});
```

**示例：**
```javascript
Wechat.chooseImage({
    count: 4,
    success: function(localIds) {
        console.log('选择的图片ID:', localIds);
        // 可以用于预览
        localIds.forEach(function(id) {
            var img = document.createElement('img');
            img.src = id;
            document.body.appendChild(img);
        });
    }
});
```

---

### uploadImage(options)

上传图片到微信服务器。

**参数：**
```javascript
Wechat.uploadImage({
    localIds: ['localId1', 'localId2'],  // 本地图片ID数组
    success: function(serverIds) {},       // 成功回调，返回服务器图片ID数组
    fail: function(err) {}                // 失败回调
});
```

**示例：**
```javascript
Wechat.chooseImage({
    count: 3,
    success: function(localIds) {
        Wechat.uploadImage({
            localIds: localIds,
            success: function(serverIds) {
                console.log('上传成功，服务器ID:', serverIds);
                // 可以将serverIds发送到自己的服务器
                fetch('/api/upload', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ media_ids: serverIds.join(',') })
                });
            }
        });
    }
});
```

---

### getLocation(success, fail)

获取地理位置。

**示例：**
```javascript
Wechat.getLocation(
    function(location) {
        console.log('纬度:', location.latitude);
        console.log('经度:', location.longitude);
    },
    function(error) {
        console.error('获取位置失败:', error);
    }
);
```

---

### scanQRCode(options)

扫一扫。

**参数：**
```javascript
Wechat.scanQRCode({
    needResult: 1,               // 扫码结果类型（0:返回结果，1:返回二维码内容）
    success: function(result) {}, // 成功回调
    fail: function(err) {}       // 失败回调
});
```

**示例：**
```javascript
Wechat.scanQRCode({
    needResult: 1,
    success: function(result) {
        console.log('扫码结果:', result);
    }
});
```

---

## 💡 完整示例

### 示例1：显示登录按钮并提交表单

```html
<!DOCTYPE html>
<html>
<head>
    <title>问卷调查</title>
</head>
<body>
    <form id="survey-form">
        <input type="hidden" name="openid" id="openid-input">
        <input type="text" name="studentname" placeholder="学生姓名">
        <!-- 其他表单字段... -->
        <button type="submit">提交</button>
    </form>
    
    <script src="/static/lib/wechat/wechat.js"></script>
    <script>
        // 初始化，显示登录按钮
        Wechat.init({
            apiBase: '/api/v1',
            state: 'survey',
            showLoginButton: true,
            buttonPosition: 'bottom',
            onLoginSuccess: function(data) {
                document.getElementById('openid-input').value = data.openid;
            },
            onButtonClick: function(data) {
                if (data.isLoggedIn) {
                    console.log('按钮点击，已登录');
                } else {
                    console.log('按钮点击，登录失败:', data.error);
                }
            }
        });
        
        // 表单提交
        document.getElementById('survey-form').onsubmit = function(e) {
            e.preventDefault();
            
            if (!Wechat.isLoggedIn()) {
                alert('请先登录');
                return;
            }
            
            var formData = new FormData(this);
            fetch('/api/v1/survey/h5-add', {
                method: 'POST',
                body: formData
            }).then(function(response) {
                return response.json();
            }).then(function(res) {
                if (res.code === 0 || res.code === 200) {
                    alert('提交成功');
                }
            });
        };
        
        // 配置分享
        Wechat.share({
            title: '课前须知',
            desc: '阅读+写作训练，培养孩子的阅读兴趣和习惯'
        });
    </script>
</body>
</html>
```

### 示例2：动态显示/隐藏登录按钮

```javascript
Wechat.init({
    apiBase: '/api/v1',
    state: 'my_page',
    showLoginButton: true,
    buttonPosition: 'bottom',
    buttonBottom: '50px'
});

// 可以根据业务逻辑动态控制按钮
if (someCondition) {
    Wechat.hideLoginButton();
} else {
    Wechat.showLoginButton();
}

// 也可以动态更新按钮样式
Wechat.updateButtonConfig({
    buttonColor: '#ff6b6b',
    buttonWidth: '160px'
});
```

---

## 🔧 后端配置

### 1. 微信公众平台配置

1. **JS接口安全域名**：配置你的H5页面域名
2. **网页授权域名**：配置你的H5页面域名
3. **IP白名单**：添加服务器IP

### 2. 后台系统配置

在系统配置中设置：
- `wechat_service_enabled` = `1`
- `wechat_appid` = 你的AppID
- `wechat_appsecret` = 你的AppSecret
- `wechat_login_enabled` = `1`（启用微信快捷登录）
- `wechat_web_auth_enabled` = `1`（启用网页授权）

### 3. 后端接口

确保后端有以下公开接口：

| 接口 | 方法 | 说明 |
|------|------|------|
| `/api/v1/wechat/jssdk-config` | GET | 获取JSSDK配置 |
| `/api/v1/wechat/authorize` | GET | 获取授权URL |
| `/api/v1/wechat/callback` | GET | 处理授权回调 |

---

## ⚠️ 注意事项

1. **微信浏览器检测**：只有在微信浏览器中才会显示登录按钮，非微信浏览器不会显示
2. **按钮位置**：可以选择 top 或 bottom 位置，根据需求配置
3. **按钮样式**：可以自定义颜色、大小、文字等样式
4. **依赖库**：支持jQuery，没有jQuery会使用原生fetch
5. **快捷登录与网页授权**：快捷登录只显示按钮不自动跳转，网页授权才会自动跳转授权页
6. **scope配置**：authScope 从后端配置自动获取，无需前端手动设置
7. **调试模式**：开启debug模式可以看到更多日志信息

---

## 📝 更新日志

### v1.2.0 (2026-05-31)
- 新增 `authScope` 配置项，从后端自动获取授权作用域
- 新增 `loadAuthConfig()` 方法，加载后端授权配置
- `login()` 方法使用后端配置的 authScope，不再硬编码
- 新增 `wechat_web_auth_enabled` 配置支持
- 快捷登录只显示按钮不自动跳转，网页授权才自动跳转
- 非微信浏览器不显示登录按钮

### v1.1.0 (2026-05-23)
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
