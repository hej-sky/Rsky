<!--
  微信插件 Demo - 演示微信相关 API 的调用方式

  包含以下演示场景：
  1. 检查微信配置/功能开关
  2. 触发微信授权登录（跳转）
  3. 微信授权回调处理
  4. JSSDK 配置获取与初始化
  5. 后台管理接口演示（菜单/用户/素材）
-->
<template>
  <AppLayout>
  <div class="wechat-demo">
    <h2>💚 微信插件 Demo</h2>
    <p class="desc">演示微信授权登录、JSSDK、后台管理接口等调用方式</p>

    <el-tabs v-model="activeTab" type="border-card">
      <!-- 场景1：配置检查 -->
      <el-tab-pane label="① 微信配置" name="config">
        <p class="api-info">GET /wechat/config</p>
        <p class="desc">检查微信功能开关，决定是否显示"微信登录"按钮</p>
        <el-button type="primary" @click="loadConfig" :loading="loading1">加载配置</el-button>
        <pre class="code">{{ codeConfig }}</pre>
        <div v-if="config" class="result">
          <h4>微信配置：</h4>
          <el-descriptions :column="2" border size="small">
            <el-descriptions-item label="AppID">
              {{ config.appid_configured ? '已配置（公开接口不返回明文）' : '未配置' }}
            </el-descriptions-item>
            <el-descriptions-item label="AppSecret">
              由后端安全管理，公开接口不返回
            </el-descriptions-item>
            <el-descriptions-item label="服务启用">
              <el-tag :type="config.service_enabled ? 'success' : 'danger'">
                {{ config.service_enabled ? '已启用' : '未启用' }}
              </el-tag>
            </el-descriptions-item>
            <el-descriptions-item label="微信登录">
              <el-tag :type="config.login_enabled ? 'success' : 'info'">
                {{ config.login_enabled ? '已启用' : '未启用' }}
              </el-tag>
            </el-descriptions-item>
            <el-descriptions-item label="网页授权">
              <el-tag :type="config.web_auth_enabled ? 'success' : 'info'">
                {{ config.web_auth_enabled ? '已启用' : '未启用' }}
              </el-tag>
            </el-descriptions-item>
            <el-descriptions-item label="授权作用域">
              <el-tag>{{ config.auth_scope || 'snsapi_userinfo' }}</el-tag>
            </el-descriptions-item>
          </el-descriptions>
        </div>
      </el-tab-pane>

      <!-- 场景2：触发授权 -->
      <el-tab-pane label="② 触发授权" name="authorize">
        <p class="api-info">GET /wechat/authorize</p>
        <p class="desc">通过后端构造授权 URL，前台跳转</p>
        <el-form label-width="100px" style="max-width: 600px">
          <el-form-item label="回调地址">
            <el-input v-model="redirectUri" placeholder="如：https://yoursite.com/wechat/callback" />
          </el-form-item>
          <el-form-item label="授权作用域">
            <el-radio-group v-model="scope">
              <el-radio value="snsapi_base">静默授权（无用户信息）</el-radio>
              <el-radio value="snsapi_userinfo">确认授权（可获取用户信息）</el-radio>
            </el-radio-group>
          </el-form-item>
          <el-form-item label="state">
            <el-input v-model="state" placeholder="自定义状态值" />
          </el-form-item>
          <el-form-item>
            <el-button type="primary" :loading="loading2" @click="startAuthorize">开始授权</el-button>
            <el-button @click="buildAndOpen">直接拼接 URL（备用）</el-button>
          </el-form-item>
        </el-form>
        <pre class="code">{{ codeAuthorize }}</pre>
      </el-tab-pane>

      <!-- 场景3：回调处理 -->
      <el-tab-pane label="③ 授权回调" name="callback">
        <p class="api-info">GET /wechat/callback?code=&state=</p>
        <p class="desc">在微信回调页面调用，完成登录</p>
        <el-form label-width="100px" style="max-width: 600px">
          <el-form-item label="code">
            <el-input v-model="codeInput" placeholder="微信返回的授权码（测试用）" />
          </el-form-item>
          <el-form-item label="state">
            <el-input v-model="stateInput" placeholder="可选，校验 state" />
          </el-form-item>
          <el-form-item>
            <el-button type="primary" :loading="loading3" @click="handleCallback">调用回调</el-button>
          </el-form-item>
        </el-form>
        <pre class="code">{{ codeCallback }}</pre>
        <div v-if="callbackResult" class="result">
          <h4>回调结果：</h4>
          <el-alert
            :title="callbackResultText"
            :type="callbackResult.need_bind ? 'warning' : 'success'"
            :closable="false"
            show-icon
          />
          <pre class="json-block">{{ JSON.stringify(callbackResult, null, 2) }}</pre>
        </div>
      </el-tab-pane>

      <!-- 场景4：JSSDK -->
      <el-tab-pane label="④ JSSDK 配置" name="jssdk">
        <p class="api-info">GET /wechat/jssdk?url=当前页面URL</p>
        <p class="desc">用于在 H5 中调用微信 JSSDK（分享/支付/扫一扫等）</p>
        <el-input v-model="currentUrl" placeholder="当前页面URL" style="width: 100%" />
        <el-button type="primary" :loading="loading4" @click="loadJssdk">获取配置</el-button>
        <pre class="code">{{ codeJssdk }}</pre>
        <div v-if="jssdkConfig" class="result">
          <h4>JSSDK 配置：</h4>
          <el-descriptions :column="1" border size="small">
            <el-descriptions-item label="appId">{{ jssdkConfig.appId }}</el-descriptions-item>
            <el-descriptions-item label="timestamp">{{ jssdkConfig.timestamp }}</el-descriptions-item>
            <el-descriptions-item label="nonceStr">{{ jssdkConfig.nonceStr }}</el-descriptions-item>
            <el-descriptions-item label="signature">{{ jssdkConfig.signature }}</el-descriptions-item>
          </el-descriptions>
          <p class="desc" style="margin-top: 12px">
            拿到配置后，调用 <code>wx.config()</code> 初始化 JSSDK，然后调用 <code>wx.ready()</code> 即可使用。
          </p>
        </div>
      </el-tab-pane>

      <!-- 场景5：登录按钮集成 -->
      <el-tab-pane label="⑤ 登录页集成" name="login">
        <p class="desc">完整业务：登录页根据配置显示微信登录按钮</p>
        <pre class="code">{{ codeLogin }}</pre>
        <el-card style="max-width: 400px; margin: 20px auto;">
          <h3 style="text-align: center; margin: 0 0 20px">用户登录</h3>
          <el-form>
            <el-form-item>
              <el-input v-model="form.username" placeholder="用户名" />
            </el-form-item>
            <el-form-item>
              <el-input v-model="form.password" type="password" placeholder="密码" />
            </el-form-item>
            <el-form-item>
              <el-button type="primary" style="width: 100%">登录</el-button>
            </el-form-item>
            <el-form-item v-if="config?.login_enabled">
              <el-button
                type="success"
                style="width: 100%; background: #07c160; border-color: #07c160"
                @click="startAuthorize"
              >
                <el-icon><ChatDotRound /></el-icon>
                微信登录
              </el-button>
            </el-form-item>
            <el-form-item v-else>
              <el-alert
                type="info"
                title="微信登录未启用"
                :closable="false"
                show-icon
              />
            </el-form-item>
          </el-form>
        </el-card>
      </el-tab-pane>
    </el-tabs>
  </div>
  </AppLayout>
</template>

<script setup lang="ts">
/**
 * 微信 Demo 主组件
 *
 * 演示微信相关 API 的调用方式。
 * 重点演示：OAuth 授权流程、JSSDK 集成、登录页集成。
 */
import AppLayout from '@/components/AppLayout.vue'
import { ref, reactive, onMounted, computed } from 'vue'
import { ElMessage } from 'element-plus'
import { ChatDotRound } from '@element-plus/icons-vue'
import {
  getWechatConfig,
  getWechatAuthorizeUrl,
  wechatCallback,
  getWechatJssdkConfig,
  buildWechatAuthUrl,
} from './api'
import type { WechatConfig, WechatLoginResult } from './types'
import { publicUrl } from '@/utils/publicUrl'

const activeTab = ref('config')

/* ---------- 场景1：配置 ---------- */
const config = ref<WechatConfig | null>(null)
const loading1 = ref(false)

const loadConfig = async () => {
  loading1.value = true
  try {
    const res = await getWechatConfig()
    config.value = res.data
  } catch (e) {
    config.value = null
  } finally {
    loading1.value = false
  }
}

onMounted(loadConfig)

/* ---------- 场景2：触发授权 ---------- */
// 回调地址来自环境变量（publicUrl 统一拼接），代码内不写死域名端口
const redirectUri = ref(publicUrl('/wechat/callback'))
const scope = ref<'snsapi_base' | 'snsapi_userinfo'>('snsapi_userinfo')
const state = ref(Math.random().toString(36).slice(2))
const loading2 = ref(false)

const startAuthorize = async () => {
  if (!redirectUri.value) {
    ElMessage.warning('请填写回调地址')
    return
  }
  loading2.value = true
  try {
    // 方式1：后端构造 URL
    const res = await getWechatAuthorizeUrl(redirectUri.value, scope.value, state.value)
    window.location.href = res.data.url
  } catch (e) {
    loading2.value = false
  }
}

/**
 * 备用方案：前端直接拼接 URL（无需后端）
 */
const buildAndOpen = async () => {
  if (!config.value?.appid) {
    await loadConfig()
  }
  if (!config.value?.appid) {
    ElMessage.error('请先配置微信 AppID')
    return
  }
  const url = buildWechatAuthUrl(config.value.appid, redirectUri.value, scope.value, state.value)
  window.location.href = url
}

/* ---------- 场景3：回调处理 ---------- */
const codeInput = ref('test_code_12345')
const stateInput = ref('')
const callbackResult = ref<WechatLoginResult | null>(null)
const loading3 = ref(false)

const callbackResultText = computed(() => {
  if (!callbackResult.value) return ''
  if (callbackResult.value.need_bind) return '需要绑定已有账号'
  if (callbackResult.value.is_new) return '新用户注册成功'
  return '登录成功'
})

const handleCallback = async () => {
  if (!codeInput.value) {
    ElMessage.warning('请输入 code')
    return
  }
  loading3.value = true
  try {
    const res = await wechatCallback(codeInput.value, stateInput.value)
    callbackResult.value = res.data
  } catch (e) {
    callbackResult.value = null
  } finally {
    loading3.value = false
  }
}

/* ---------- 场景4：JSSDK ---------- */
const currentUrl = ref(window.location.href)
const jssdkConfig = ref<any>(null)
const loading4 = ref(false)

const loadJssdk = async () => {
  if (!currentUrl.value) {
    ElMessage.warning('请输入当前页面URL')
    return
  }
  loading4.value = true
  try {
    const res = await getWechatJssdkConfig(currentUrl.value)
    jssdkConfig.value = res.data
  } catch (e) {
    jssdkConfig.value = null
  } finally {
    loading4.value = false
  }
}

/* ---------- 场景5：登录页 ---------- */
const form = reactive({
  username: '',
  password: '',
})

/* ---------- 代码片段 ---------- */
const codeConfig = `// 1. 获取微信配置
import { getWechatConfig } from '@/views/modules/wechat/demo/api'

const config = ref<WechatConfig | null>(null)
const load = async () => {
  const res = await getWechatConfig()
  config.value = res.data

  // 根据配置决定是否显示"微信登录"按钮
  if (config.value?.login_enabled) {
    showWechatLogin.value = true
  }
}`

const codeAuthorize = `// 2. 触发微信授权
import { getWechatAuthorizeUrl } from '@/views/modules/wechat/demo/api'

const startAuthorize = async () => {
  // 构造回调地址（通常是当前站点+wechat/callback路由）
  const redirectUri = encodeURIComponent(publicUrl('/wechat/callback'))

  // 方式1：通过后端构造授权URL
  const res = await getWechatAuthorizeUrl(redirectUri, 'snsapi_userinfo', 'state')
  window.location.href = res.data.url
}

// 方式2：前端直接拼接URL（需要先获取 appid）
import { getWechatConfig, buildWechatAuthUrl } from '@/views/modules/wechat/demo/api'

const { data: cfg } = await getWechatConfig()
const url = buildWechatAuthUrl(cfg.appid, redirectUri, 'snsapi_userinfo', 'state')
window.location.href = url`

const codeCallback = `// 3. 微信授权回调
// 路由：/wechat/callback
// 微信会重定向到：/wechat/callback?code=xxx&state=xxx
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
    // 已有 openid 但未绑定本系统账号，跳到绑定页
    router.push(\`/bind-account?openid=\${res.data.openid}\`)
  } else {
    // 登录成功
    userStore.setToken(res.data.token)
    userStore.setUser(res.data.user)
    router.push('/')
  }
})`

const codeJssdk = `// 4. JSSDK 配置与初始化
import { getWechatJssdkConfig } from '@/views/modules/wechat/demo/api'

// 4.1 获取配置
const res = await getWechatJssdkConfig(window.location.href)
const { appId, timestamp, nonceStr, signature } = res.data

// 4.2 引入微信 JSSDK
// <scr${'ipt'} src="https://res.wx.qq.com/open/js/jweixin-1.6.0.js"></scr${'ipt'}>

// 4.3 初始化
wx.config({
  appId, timestamp, nonceStr, signature,
  debug: false,                                  // 生产环境关掉
  jsApiList: ['updateAppMessageShareData',      // 自定义分享
              'updateTimelineShareData',         // 朋友圈分享
              'scanQRCode',                      // 扫一扫
              'chooseWXPay'],                    // 微信支付
})

// 4.4 注入分享内容
wx.ready(() => {
  // 分享给朋友
  wx.updateAppMessageShareData({
    title, desc, link, imgUrl,
    success: () => console.log('分享配置成功'),
  })
})`

const codeLogin = `<!-- 5. 登录页集成：根据配置显示微信登录按钮 -->
&lt;template&gt;
  &lt;el-form&gt;
    &lt;el-form-item&gt;
      &lt;el-input v-model="form.username" placeholder="用户名" /&gt;
    &lt;/el-form-item&gt;
    &lt;el-form-item&gt;
      &lt;el-input v-model="form.password" type="password" placeholder="密码" /&gt;
    &lt;/el-form-item&gt;
    &lt;el-form-item&gt;
      &lt;el-button type="primary" @click="onSubmit" style="width: 100%"&gt;登录&lt;/el-button&gt;
    &lt;/el-form-item&gt;
    &lt;el-form-item v-if="showWechatLogin"&gt;
      &lt;el-button
        type="success"
        style="width: 100%; background: #07c160; border-color: #07c160"
        @click="startAuthorize"
      &gt;
        &lt;el-icon&gt;&lt;ChatDotRound /&gt;&lt;/el-icon&gt;
        微信登录
      &lt;/el-button&gt;
    &lt;/el-form-item&gt;
  &lt;/el-form&gt;
&lt;/template&gt;

&lt;script setup lang="ts"&gt;
import { ref, onMounted } from 'vue'
import { getWechatConfig, getWechatAuthorizeUrl } from '@/views/modules/wechat/demo/api'

const showWechatLogin = ref(false)

onMounted(async () => {
  // 检查微信登录是否启用
  const res = await getWechatConfig()
  showWechatLogin.value = res.data.login_enabled
})

const startAuthorize = async () => {
  const redirectUri = encodeURIComponent(publicUrl('/wechat/callback'))
  const r = await getWechatAuthorizeUrl(redirectUri)
  window.location.href = r.data.url
}
&lt;/script&gt;`
</script>

<style scoped>
.wechat-demo {
  max-width: 1100px;
  margin: 0 auto;
  padding: 20px;
}
.wechat-demo h2 {
  margin: 0 0 8px;
  color: #2c3e50;
}
.desc {
  color: #909399;
  margin-bottom: 16px;
}
.api-info {
  background: #ecf5ff;
  color: #409eff;
  padding: 8px 12px;
  border-left: 3px solid #409eff;
  font-family: 'Consolas', monospace;
  font-size: 13px;
  margin-bottom: 12px;
}
.code {
  background: #1e1e1e;
  color: #d4d4d4;
  padding: 14px;
  border-radius: 6px;
  font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
  font-size: 13px;
  line-height: 1.6;
  overflow-x: auto;
  margin: 12px 0;
}
.result {
  margin-top: 16px;
  padding: 12px;
  background: #f8f9fb;
  border-radius: 6px;
}
.result h4 {
  margin: 0 0 12px;
  font-size: 14px;
  color: #303133;
}
.json-block {
  background: #f5f5f5;
  color: #333;
  padding: 12px;
  border-radius: 4px;
  font-size: 12px;
  max-height: 300px;
  overflow: auto;
  margin-top: 12px;
}
</style>
