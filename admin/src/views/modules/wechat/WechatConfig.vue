<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">微信设置</span>
            <span class="card-desc">配置微信公众号参数</span>
          </div>
          <el-button type="primary" @click="handleSave">
            <el-icon><Check /></el-icon>保存配置
          </el-button>
        </div>
      </template>
      <el-form :model="form" label-width="160px" class="config-form">
        <el-form-item label="启用微信公众号服务">
          <el-switch v-model="form.wechat_service_enabled" :active-value="'1'" :inactive-value="'0'" />
          <span style="margin-left:10px;color:#909399;">开启后，前端所有微信功能可用</span>
        </el-form-item>
        <el-form-item label="启用微信快捷登录">
          <el-switch v-model="form.wechat_login_enabled" :active-value="'1'" :inactive-value="'0'" />
          <span style="margin-left:10px;color:#909399;">开启后，前端登录页显示微信快捷登录按钮</span>
        </el-form-item>
        <el-form-item label="启用网页授权">
          <el-switch v-model="form.wechat_web_auth_enabled" :active-value="'1'" :inactive-value="'0'" />
          <span style="margin-left:10px;color:#909399;">开启后，微信浏览器中自动进行网页授权获取用户信息</span>
        </el-form-item>
        <el-form-item label="AppID">
          <el-input v-model="form.wechat_appid" placeholder="请输入微信公众号AppID" />
        </el-form-item>
        <el-form-item label="AppSecret">
          <el-input v-model="form.wechat_appsecret" placeholder="请输入微信公众号AppSecret" show-password />
        </el-form-item>
        <el-form-item label="Token">
          <el-input v-model="form.wechat_token" placeholder="请输入微信公众号Token" />
        </el-form-item>
        <el-form-item label="EncodingAESKey">
          <el-input v-model="form.wechat_encoding_aes_key" placeholder="请输入EncodingAESKey" />
        </el-form-item>
        <el-form-item label="网页授权Scope">
          <el-select v-model="form.wechat_auth_scope" style="width: 240px">
            <el-option label="snsapi_userinfo（弹出授权页面，可获取用户基本信息）" value="snsapi_userinfo" />
            <el-option label="snsapi_base（静默授权，只能获取用户openid）" value="snsapi_base" />
          </el-select>
          <span style="margin-left:10px;color:#909399;">默认使用此scope进行微信授权登录</span>
        </el-form-item>
      </el-form>
      <el-divider />
      <div class="url-notice">
        <h4>微信公众号服务器配置</h4>
        <p>请在微信公众号后台 <strong>设置与开发 &gt; 基本配置 &gt; 服务器配置</strong> 中填写以下信息：</p>
        <ul>
          <li><strong>服务器地址(URL)：</strong><code>{{ serverUrl }}</code>
            <el-button type="primary" link size="small" @click="copyServerUrl" style="margin-left: 8px;">
              复制
            </el-button>
          </li>
          <li><strong>令牌(Token)：</strong>与上方Token保持一致</li>
          <li><strong>消息加解密密钥(EncodingAESKey)：</strong>与上方保持一致</li>
          <li><strong>消息加密方式：</strong>兼容模式或安全模式</li>
        </ul>
      </div>
    </el-card>

    <!-- 授权方式说明 -->
    <el-card style="margin-top: 16px; background: #fff7ed; border-color: #f0ad4e;">
      <template #header>
        <span style="font-weight: 600;">⚠️ 授权方式说明</span>
      </template>
      <div style="line-height: 1.8; color: #606266;">
        <ul style="margin: 0; padding-left: 20px;">
          <li><strong>静默授权(snsapi_base)</strong>：用户无感知，只能获取openid，适用于仅需用户身份的场景</li>
          <li><strong>确认授权(snsapi_userinfo)</strong>：需用户点击同意，可获取用户昵称、头像等详细信息</li>
        </ul>
        <p style="margin: 8px 0 0 0; font-size: 12px; color: #909399;">
          提示：可在上方"网页授权Scope"中切换，或在 .env 文件中配置 WECHAT_AUTH_SCOPE 变量
        </p>
      </div>
    </el-card>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted, computed } from 'vue'
import { ElMessage } from 'element-plus'
import { Check } from '@element-plus/icons-vue'
import request from '@/utils/request'

const form = reactive({
  wechat_service_enabled: '0',
  wechat_login_enabled: '0',
  wechat_web_auth_enabled: '0',
  wechat_appid: '',
  wechat_appsecret: '',
  wechat_token: '',
  wechat_encoding_aes_key: '',
  wechat_auth_scope: 'snsapi_userinfo'
})

const serverUrl = computed(() => {
  const origin = window.location.origin
  return `${origin}/wechat/handle`
})

const copyServerUrl = async () => {
  try {
    await navigator.clipboard.writeText(serverUrl.value)
    ElMessage.success('服务器地址已复制到剪贴板')
  } catch {
    ElMessage.error('复制失败，请手动复制')
  }
}

const loadData = async () => {
  try {
    const res = await request.get('/wechat/settings')
    if (res.data) {
      Object.keys(res.data).forEach(key => {
        if (key in form) {
          (form as any)[key] = res.data[key]
        }
      })
    }
  } catch (error) {
    console.error(error)
  }
}

const handleSave = async () => {
  try {
    await request.post('/wechat/saveSettings', form)
    ElMessage.success('保存成功')
  } catch (error) {
    console.error(error)
  }
}

onMounted(() => {
  loadData()
})
</script>

<style scoped>
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.card-title-area {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.card-title {
  font-size: 16px;
  font-weight: 600;
  color: #303133;
}

.card-desc {
  font-size: 12px;
  color: #909399;
}

.config-form {
  max-width: 700px;
  padding: 20px 0;
}

.url-notice {
  max-width: 700px;
  padding: 0 20px;
}

.url-notice h4 {
  margin: 0 0 8px;
  font-size: 14px;
  color: #303133;
}

.url-notice p {
  margin: 0 0 12px;
  font-size: 13px;
  color: #606266;
}

.url-notice ul {
  margin: 0;
  padding-left: 20px;
  list-style: disc;
}

.url-notice li {
  margin-bottom: 6px;
  font-size: 13px;
  color: #606266;
}

.url-notice code {
  display: inline-block;
  margin-top: 4px;
  padding: 4px 8px;
  font-family: monospace;
  background: #f5f7fa;
  border: 1px solid #e4e7ed;
  border-radius: 4px;
  color: #409eff;
  font-size: 13px;
}
</style>
