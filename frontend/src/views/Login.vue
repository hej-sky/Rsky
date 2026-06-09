<template>
  <AppLayout>
    <div class="login-page">
      <div class="login-container">
        <el-card class="login-card">
          <template #header>
            <div class="card-header">
              <span>用户登录</span>
              <el-button link type="primary" @click="goRegister">没有账号？去注册</el-button>
            </div>
          </template>
          <el-form :model="form" :rules="rules" ref="formRef" label-width="80px">
            <!-- 账号输入：使用 User 图标标识用户名字段 -->
            <el-form-item label="账号" prop="username">
              <el-input v-model="form.username" placeholder="请输入用户名/邮箱/手机号" :prefix-icon="User" />
            </el-form-item>
            <!-- 密码输入：使用 Lock 图标标识密码字段 -->
            <el-form-item label="密码" prop="password">
              <el-input v-model="form.password" type="password" placeholder="请输入密码" show-password :prefix-icon="Lock" @keyup.enter="handleSubmit" />
            </el-form-item>
            <el-form-item>
              <el-button type="primary" :loading="loading" @click="handleSubmit" style="width: 100%">登录</el-button>
            </el-form-item>
          </el-form>
          <div class="wechat-login" v-if="isWechat && wechatEnabled && wechatLoginEnabled">
            <el-divider content-position="center">其他登录方式</el-divider>
            <el-button type="success" style="width: 100%" @click="handleWechatLogin">
              <el-icon><ChatDotRound /></el-icon>
              微信快捷登录
            </el-button>
          </div>
        </el-card>
      </div>
    </div>
  </AppLayout>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { ElMessage, type FormInstance, type FormRules } from 'element-plus'
// 引入 Element Plus 图标：User（用户）、Lock（密码锁）用于登录表单输入框前缀
import { ChatDotRound, User, Lock } from '@element-plus/icons-vue'
import { useUserStore } from '@/stores/user'
import request from '@/utils/request'
import AppLayout from '@/components/AppLayout.vue'

const router = useRouter()
const route = useRoute()
const userStore = useUserStore()
const formRef = ref<FormInstance>()
const loading = ref(false)
const wechatEnabled = ref(false)
const wechatLoginEnabled = ref(false)
const wechatAuthScope = ref('snsapi_userinfo')
const isWechat = ref(false)

const isWechatBrowser = () => {
  const ua = navigator.userAgent.toLowerCase()
  return ua.indexOf('micromessenger') !== -1
}

const form = reactive({
  username: '',
  password: ''
})

const rules: FormRules = {
  username: [
    { required: true, message: '请输入账号', trigger: 'blur' }
  ],
  password: [
    { required: true, message: '请输入密码', trigger: 'blur' }
  ]
}

const checkWechatConfig = async () => {
  try {
    const res = await request.get('/wechat/config')
    wechatEnabled.value = res.data.wechat_service_enabled
    wechatLoginEnabled.value = res.data.wechat_login_enabled
    if (res.data.wechat_auth_scope) {
      wechatAuthScope.value = res.data.wechat_auth_scope
    }
  } catch (error) {
    wechatEnabled.value = false
    wechatLoginEnabled.value = false
  }
}

const handleWechatLogin = async () => {
  try {
    const currentUrl = window.location.href.split('?')[0]
    const res = await request.get('/wechat/authorize', {
      params: {
        redirect_uri: currentUrl,
        scope: wechatAuthScope.value,
        purpose: 'login'
      }
    })
    if (res.data.url) {
      window.location.href = res.data.url
    }
  } catch (error) {
    ElMessage.error('获取微信授权链接失败')
  }
}

const tryWechatAutoLogin = async () => {
  if (!isWechat.value || !wechatEnabled.value || !wechatLoginEnabled.value) return
  
  const urlParams = new URLSearchParams(window.location.search)
  const code = urlParams.get('code')
  const state = urlParams.get('state')
  
  if (code && state) {
    try {
      const res = await request.get('/wechat/callback', {
        params: { code, state }
      })
      if (res.code === 200 && res.data.token && res.data.user) {
        userStore.setUser(res.data.user, res.data.wechat_user)
        userStore.setToken(res.data.token)
        ElMessage.success('微信登录成功')
        window.history.replaceState({}, '', window.location.pathname)
        
        // 登录后跳转到原目标页面
        const redirectPath = route.query.redirect as string
        if (redirectPath) {
          router.push(redirectPath)
        } else {
          router.push('/')
        }
      }
    } catch (error) {
      console.error('微信自动登录失败:', error)
    }
  }
}

const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (valid) {
      loading.value = true
      try {
        const res = await request.post('/user/login', {
          username: form.username,
          password: form.password
        })
        ElMessage.success('登录成功')
        userStore.setToken(res.data.token)
        userStore.setUser(res.data.user)
        
        // 登录后跳转到原目标页面
        const redirectPath = route.query.redirect as string
        if (redirectPath) {
          router.push(redirectPath)
        } else {
          router.push('/')
        }
      } catch (error: any) {
        ElMessage.error(error.message || '登录失败')
      } finally {
        loading.value = false
      }
    }
  })
}

const goRegister = () => {
  router.push('/register')
}

onMounted(async () => {
  isWechat.value = isWechatBrowser()
  await checkWechatConfig()
  if (isWechat.value && wechatEnabled.value && wechatLoginEnabled.value) {
    tryWechatAutoLogin()
  }
})
</script>

<style scoped>
.login-page {
  min-height: 60vh;
  display: flex;
  align-items: center;
  justify-content: center;
}
.login-container {
  width: 100%;
  max-width: 450px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 4px;
  border-radius: 14px;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
}
.login-card {
  border-radius: 10px;
}
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
</style>
