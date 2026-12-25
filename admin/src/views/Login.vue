<template>
  <!-- 登录页面：左右分栏布局 -->
  <div class="login-page">
    <!-- 左侧品牌展示区 -->
    <div class="login-brand" :class="isTyping ? 'is-typing' : ''">
      <!-- 品牌背景装饰层 -->
      <div class="brand-bg">
        <div class="brand-grid"></div>
        <div class="brand-orb orb-1"></div>
        <div class="brand-orb orb-2"></div>
        <div class="brand-orb orb-3"></div>
        <div class="brand-line line-1"></div>
        <div class="brand-line line-2"></div>
        <div class="brand-line line-3"></div>
      </div>
      <!-- 粒子连线背景：鼠标聚光 + 表单聚焦联动（参考科技感登录页效果） -->
      <ParticleBackground :active="isTyping" />
      <!-- 品牌核心内容：表单聚焦时轻微倾斜/缩放，呼应参考创意登录页的互动反馈 -->
      <div class="brand-content" :style="brandMotionStyle">
        <!-- Logo标识：R+sky 组合标 -->
        <div class="brand-logo">
          <BrandLogo class="logo-mark" :size="88" wordmark />
        </div>
        <h1 class="brand-title">RskyCMS</h1>
        <p class="brand-desc">高效、灵活、现代化的内容管理系统</p>
        <!-- 品牌特性列表 -->
        <div class="brand-features">
          <div class="feature-item">
            <div class="feature-dot"></div>
            <span>模块化插件架构</span>
          </div>
          <div class="feature-item">
            <div class="feature-dot"></div>
            <span>多主题自由切换</span>
          </div>
          <div class="feature-item">
            <div class="feature-dot"></div>
            <span>响应式全端适配</span>
          </div>
          <div class="feature-item">
            <div class="feature-dot"></div>
            <span>安全可靠的权限体系</span>
          </div>
        </div>
      </div>
      <!-- 品牌底部版权信息 -->
      <div class="brand-footer">
        <span>&copy; {{ new Date().getFullYear() }} RskyCMS</span>
      </div>
    </div>
    <!-- 右侧登录表单区 -->
    <div class="login-form-side">
      <div class="form-wrapper">
        <!-- 表单头部：移动端Logo + 标题 -->
        <div class="form-header">
          <!-- 移动端显示的Logo（PC端隐藏） -->
          <div class="mobile-logo">
            <BrandLogo class="logo-mark-sm" :size="48" />
          </div>
          <h2 class="form-title">欢迎回来</h2>
          <p class="form-subtitle">请登录您的管理员账号</p>
        </div>
        <!-- 登录表单 -->
        <el-form :model="loginForm" :rules="rules" ref="loginFormRef" label-position="left" label-width="60px" hide-required-asterisk class="login-form">
          <!-- 用户名输入 -->
          <el-form-item label="账号" prop="username">
            <el-input
              v-model="loginForm.username"
              placeholder="请输入用户名/邮箱/手机号"
              :prefix-icon="User"
              size="large"
              class="login-input"
              @focus="setFocusField('username')"
              @blur="clearFocusField"
            />
          </el-form-item>
          <!-- 密码输入 -->
          <el-form-item label="密码" prop="password">
            <el-input
              v-model="loginForm.password"
              type="password"
              placeholder="请输入密码"
              :prefix-icon="Lock"
              show-password
              size="large"
              class="login-input"
              @focus="setFocusField('password')"
              @blur="clearFocusField"
              @keyup.enter="handleLogin"
            />
          </el-form-item>
          <!-- 验证码输入（条件显示） -->
          <el-form-item label="验证码" prop="captcha" v-if="showCaptcha">
            <div class="captcha-row">
              <el-input
                v-model="loginForm.captcha"
                placeholder="请输入验证码"
                :prefix-icon="Key"
                size="large"
                class="login-input"
                @focus="setFocusField('captcha')"
                @blur="clearFocusField"
                @keyup.enter="handleLogin"
              />
              <!-- 验证码图片（点击刷新） -->
              <div class="captcha-img-wrapper" @click="refreshCaptcha">
                <img :src="captchaUrl" alt="验证码" title="点击刷新" />
                <div class="captcha-refresh-overlay">
                  <el-icon><Refresh /></el-icon>
                </div>
              </div>
            </div>
          </el-form-item>
          <!-- 登录按钮 -->
          <el-form-item class="login-btn-item">
            <el-button
              type="primary"
              @click="handleLogin"
              :loading="loading"
              size="large"
              class="login-btn"
            >
              <span v-if="!loading">登 录</span>
              <span v-else>登录中...</span>
            </el-button>
          </el-form-item>
        </el-form>
        <!-- 表单底部信息 -->
        <div class="form-footer">
          <span class="footer-text">RskyCMS 内容管理系统</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { reactive, ref, computed, onMounted, onBeforeUnmount } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
// 引入 Element Plus 图标：
// - User / Lock / Key：登录表单输入框前缀图标
// - Refresh：验证码刷新遮罩图标
// 注意：必须显式 import 后以组件引用方式传入 :prefix-icon，
// 因为项目用 unplugin-vue-components 按需引入，prefix-icon 字符串不会触发图标自动注册
import { Refresh, User, Lock, Key } from '@element-plus/icons-vue'
import { useUserStore } from '@/stores/user'
import request from '@/utils/request'
import { setPermissions } from '@/utils/permission'
import type { FormInstance, FormRules } from 'element-plus'
import config from '@/config'
import ParticleBackground from '@/components/ParticleBackground.vue'

// 路由实例
const route = useRoute()
const router = useRouter()
// 用户状态管理
const userStore = useUserStore()
// 登录表单引用，用于调用表单验证方法
const loginFormRef = ref<FormInstance>()
// 登录按钮加载状态
const loading = ref(false)
// 是否显示验证码
const showCaptcha = ref(true)
// 验证码图片地址
const captchaUrl = ref('')

// ---- 登录互动效果：表单聚焦时左侧品牌区联动 ----
// 当前聚焦的字段名（username/password/captcha），空表示未聚焦
const focusField = ref('')
// 是否有任一输入框处于聚焦态
const isTyping = computed(() => focusField.value !== '')
// 根据聚焦字段动态计算品牌区倾斜/缩放/位移，呼应参考创意登录页的焦点跟随反馈
const brandMotionStyle = computed(() => {
  if (!isTyping.value) return {}
  const presets: Record<string, Record<string, string>> = {
    username: { transform: 'skewX(-4deg) scale(1.02) translate(6px, -2px)' },
    password: { transform: 'skewX(-7deg) scale(1.04) translate(-8px, 4px)' },
    captcha: { transform: 'skewX(-3deg) scale(1.01) translate(6px, -4px)' },
  }
  return presets[focusField.value] ?? {}
})
const setFocusField = (field: string) => { focusField.value = field }
// 失焦时延迟清空，避免输入框之间切换造成闪烁
let blurTimer: ReturnType<typeof setTimeout> | null = null
const clearFocusField = () => {
  if (blurTimer) clearTimeout(blurTimer)
  blurTimer = setTimeout(() => { focusField.value = '' }, 120)
}

// 登录表单数据
const loginForm = reactive({
  username: '',
  password: '',
  captcha: ''
})

// 表单验证规则
const rules: FormRules = {
  username: [{ required: true, message: '请输入账号', trigger: 'blur' }],
  password: [{ required: true, message: '请输入密码', trigger: 'blur' }],
  captcha: showCaptcha.value ? [{ required: true, message: '请输入验证码', trigger: 'blur' }] : []
}

// 刷新验证码：通过时间戳参数避免浏览器缓存
const refreshCaptcha = () => {
  captchaUrl.value = config.api.baseURL + '/captcha?t=' + new Date().getTime()
}

// 处理登录：表单验证通过后发送登录请求
const handleLogin = async () => {
  if (!loginFormRef.value) {
    console.error('Form ref is not initialized')
    return
  }

  try {
    const valid = await loginFormRef.value.validate()
    if (valid) {
      loading.value = true
      // 发送登录请求
      const res = await request.post('/auth/login', {
        username: loginForm.username,
        password: loginForm.password,
        captcha: loginForm.captcha
      })
      // 保存登录凭证和用户信息
      userStore.setToken(res.data.token)
      userStore.setUserInfo(res.data.user)
      // 获取用户权限信息并存储到 localStorage
      try {
        const infoRes = await request.get('/auth/info')
        if (infoRes.data && infoRes.data.permissions) {
          setPermissions(infoRes.data.permissions)
        }
      } catch (err) {
        console.error('获取权限信息失败', err)
      }
      ElMessage.success('登录成功')
      // 登录前若因 401 被重定向到 /login?redirect=...，登录后返回原页面
      // 仅接受站内路径，防止 open redirect
      const rawRedirect = typeof route.query.redirect === 'string' ? route.query.redirect : ''
      const redirect = rawRedirect.startsWith('/') && !rawRedirect.startsWith('//') ? rawRedirect : ''
      // 使用 replace 避免历史栈问题；延迟跳转确保权限数据已保存
      setTimeout(() => {
        router.replace(redirect || '/')
      }, 100)
    }
  } catch (error: any) {
    console.error(error)
    // 验证码错误时自动刷新验证码
    if (error.message && error.message.includes('验证码')) {
      refreshCaptcha()
    }
  } finally {
    loading.value = false
  }
}

// 组件挂载时初始化验证码
onMounted(() => {
  refreshCaptcha()
})
// 组件卸载时清理聚焦延迟定时器
onBeforeUnmount(() => {
  if (blurTimer) clearTimeout(blurTimer)
})
</script>

<style scoped>
/* 登录页面整体布局：左右分栏 */
.login-page {
  display: flex;
  height: 100%;
  min-height: 100vh;
  background: #f8fafc;
}

/* 左侧品牌展示区 */
.login-brand {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  position: relative;
  background: linear-gradient(160deg, #0f0c29 0%, #1a1a3e 40%, #24243e 100%);
  overflow: hidden;
  padding: 60px;
}

/* 品牌背景装饰层 */
.brand-bg {
  position: absolute;
  inset: 0;
  pointer-events: none;
}

/* 网格背景 */
.brand-grid {
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
  background-size: 60px 60px;
}

/* 光球装饰基础样式 */
.brand-orb {
  position: absolute;
  border-radius: 50%;
  filter: blur(80px);
}

/* 光球1：右上角主色 */
.orb-1 {
  width: 400px;
  height: 400px;
  background: radial-gradient(circle, var(--rs-primary, #667eea), transparent 70%);
  top: -100px;
  right: -80px;
  opacity: 0.35;
  animation: orbFloat 10s ease-in-out infinite;
}

/* 光球2：左下角绿色 */
.orb-2 {
  width: 300px;
  height: 300px;
  background: radial-gradient(circle, #43e97b, transparent 70%);
  bottom: -50px;
  left: -60px;
  opacity: 0.2;
  animation: orbFloat 12s ease-in-out infinite reverse;
}

/* 光球3：右侧粉色 */
.orb-3 {
  width: 200px;
  height: 200px;
  background: radial-gradient(circle, #fa709a, transparent 70%);
  top: 60%;
  right: 20%;
  opacity: 0.15;
  animation: orbFloat 8s ease-in-out infinite 2s;
}

/* 线条装饰基础样式 */
.brand-line {
  position: absolute;
  height: 1px;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.08), transparent);
}

.line-1 { top: 25%; left: 0; right: 0; transform: rotate(-5deg); }
.line-2 { top: 55%; left: 0; right: 0; transform: rotate(3deg); }
.line-3 { top: 80%; left: 0; right: 0; transform: rotate(-2deg); }

/* 光球浮动动画 */
@keyframes orbFloat {
  0%, 100% { transform: translate(0, 0) scale(1); }
  33% { transform: translate(20px, -30px) scale(1.05); }
  66% { transform: translate(-15px, 15px) scale(0.95); }
}

/* 品牌核心内容区：聚焦联动的倾斜/缩放由行内 style 驱动，此处负责平滑过渡 */
.brand-content {
  position: relative;
  z-index: 2;
  text-align: center;
  max-width: 400px;
  transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
  will-change: transform;
}

/* 表单聚焦时：品牌区整体色调与光晕增强，呼应粒子连线提亮 */
.login-brand.is-typing .brand-content {
  filter: drop-shadow(0 12px 40px rgba(201, 166, 255, 0.45));
}

/* 品牌标题/描述在聚焦时轻微提亮 */
.login-brand.is-typing .brand-title {
  background: linear-gradient(120deg, #fff 20%, #c9a6ff 100%);
  -webkit-background-clip: text;
  background-clip: text;
}

/* Logo容器 */
.brand-logo {
  margin-bottom: 28px;
  display: flex;
  justify-content: center;
}

/* Logo标识样式：统一品牌 SVG Logo（见 components/BrandLogo.vue） */
.logo-mark {
  filter: drop-shadow(0 8px 32px rgba(102, 126, 234, 0.45));
  animation: logoPulse 3s ease-in-out infinite;
}

/* Logo脉冲呼吸动画 */
@keyframes logoPulse {
  0%,
  100% {
    filter: drop-shadow(0 8px 32px rgba(102, 126, 234, 0.45)) drop-shadow(0 0 0 rgba(102, 126, 234, 0));
  }
  50% {
    filter: drop-shadow(0 8px 36px rgba(102, 126, 234, 0.55)) drop-shadow(0 0 16px rgba(102, 126, 234, 0.35));
  }
}

/* 品牌标题 */
.brand-title {
  font-size: 40px;
  font-weight: 800;
  color: #fff;
  margin: 0 0 12px;
  letter-spacing: 2px;
  background: linear-gradient(135deg, #fff 0%, rgba(255, 255, 255, 0.8) 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

/* 品牌描述文字 */
.brand-desc {
  font-size: 16px;
  color: rgba(255, 255, 255, 0.55);
  margin: 0 0 48px;
  letter-spacing: 3px;
  font-weight: 300;
}

/* 品牌特性列表 */
.brand-features {
  display: flex;
  flex-direction: column;
  gap: 16px;
  text-align: left;
}

/* 特性项 */
.feature-item {
  display: flex;
  align-items: center;
  gap: 14px;
  color: rgba(255, 255, 255, 0.7);
  font-size: 14px;
  font-weight: 400;
  letter-spacing: 0.5px;
  padding: 10px 16px;
  border-radius: 10px;
  background: rgba(255, 255, 255, 0.04);
  border: 1px solid rgba(255, 255, 255, 0.06);
  backdrop-filter: blur(8px);
  transition: all 0.3s ease;
}

.feature-item:hover {
  background: rgba(255, 255, 255, 0.08);
  border-color: rgba(255, 255, 255, 0.12);
  transform: translateX(4px);
}

/* 特性圆点指示器 */
.feature-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--rs-primary, #667eea), var(--rs-primary-dark, #764ba2));
  flex-shrink: 0;
  box-shadow: 0 0 8px rgba(102, 126, 234, 0.5);
}

/* 品牌底部版权信息 */
.brand-footer {
  position: absolute;
  bottom: 32px;
  left: 0;
  right: 0;
  text-align: center;
  color: rgba(255, 255, 255, 0.25);
  font-size: 12px;
  letter-spacing: 1px;
}

/* 右侧登录表单区：宽度随视口弹性伸缩，宽屏下占比更大 */
.login-form-side {
  width: clamp(520px, 44vw, 760px);
  flex-shrink: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  background:
    radial-gradient(600px 320px at 100% 0%, rgba(102, 126, 234, 0.1), transparent 60%),
    radial-gradient(520px 300px at 0% 100%, rgba(118, 75, 162, 0.08), transparent 55%),
    #f6f8fc;
}

/* 表单容器 */
.form-wrapper {
  width: 100%;
  max-width: 460px;
  padding: 44px 44px 36px;
  background: #fff;
  border: 1px solid #eef1f6;
  border-radius: 24px;
  box-shadow: 0 32px 80px rgba(15, 23, 42, 0.1), 0 2px 8px rgba(15, 23, 42, 0.04);
  position: relative;
  overflow: hidden;
}

/* 卡片顶部品牌渐变装饰条 */
.form-wrapper::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 4px;
  background: linear-gradient(90deg, var(--rs-primary, #667eea) 0%, var(--rs-primary-dark, #764ba2) 60%, transparent 100%);
}

/* 移动端Logo（PC端隐藏） */
.mobile-logo {
  display: none;
  justify-content: center;
  margin-bottom: 20px;
}

/* 移动端小尺寸Logo */
.logo-mark-sm {
  filter: drop-shadow(0 6px 20px rgba(102, 126, 234, 0.4));
}

/* 表单头部 */
.form-header {
  margin-bottom: 32px;
}

/* 表单标题：深色到品牌色渐变文字 */
.form-title {
  font-size: 30px;
  font-weight: 800;
  margin: 0 0 8px;
  letter-spacing: 0.5px;
  color: #1a1a2e;
  background: linear-gradient(120deg, #1a1a2e 30%, var(--rs-primary, #667eea) 100%);
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
}

/* 表单副标题 */
.form-subtitle {
  font-size: 14px;
  color: #909399;
  margin: 0;
  font-weight: 400;
}

/* 表单标签样式覆盖：文字与输入框同一行、垂直居中 */
.login-form :deep(.el-form-item__label) {
  display: inline-flex;
  align-items: center;
  height: 50px;
  line-height: 1;
  font-weight: 500;
  color: #606266;
  font-size: 14px;
  padding: 0 12px 0 0;
  justify-content: flex-start;
}

/* 登录按钮无标签，右侧内容区与上方输入框左边缘对齐 */
.login-form :deep(.login-btn-item .el-form-item__content) {
  margin-left: 60px !important;
}

/* 输入框默认状态：浅灰底、更高更饱满 */
.login-input :deep(.el-input__wrapper) {
  border-radius: 12px !important;
  padding: 5px 14px !important;
  background: #f7f8fc !important;
  box-shadow: 0 0 0 1px #e8ebf2 inset !important;
  transition: all 0.3s ease !important;
}

/* 输入框悬停状态 */
.login-input :deep(.el-input__wrapper:hover) {
  background: #f3f5fb !important;
  box-shadow: 0 0 0 1px #c0c4cc inset !important;
}

/* 输入框聚焦状态：白底 + 品牌色光晕 */
.login-input :deep(.el-input__wrapper.is-focus) {
  background: #fff !important;
  box-shadow: 0 0 0 1px var(--rs-primary, #667eea) inset, 0 0 0 3px var(--rs-primary-light, rgba(102, 126, 234, 0.12)) !important;
}

/* 输入文字：更大更清晰 */
.login-input :deep(.el-input__inner) {
  height: 40px;
  font-size: 15px;
}

/* 前缀图标随输入框加大 */
.login-input :deep(.el-input__prefix-inner svg) {
  width: 18px;
  height: 18px;
}

/* 验证码行：输入框与图片并排 */
.captcha-row {
  display: flex;
  gap: 12px;
  width: 100%;
}

/* 验证码图片容器 */
.captcha-img-wrapper {
  position: relative;
  cursor: pointer;
  border-radius: 10px;
  overflow: hidden;
  flex-shrink: 0;
  border: 1px solid #e8ebf2;
  background: #f7f8fc;
  height: 50px;
  transition: all 0.3s;
}

.captcha-img-wrapper:hover {
  border-color: var(--rs-primary, #667eea);
  box-shadow: 0 0 0 3px var(--rs-primary-light, rgba(102, 126, 234, 0.12));
}

.captcha-img-wrapper img {
  height: 100%;
  display: block;
}

/* 验证码刷新遮罩（悬停显示） */
.captcha-refresh-overlay {
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.45);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.25s;
  color: #fff;
  font-size: 18px;
  backdrop-filter: blur(2px);
}

.captcha-img-wrapper:hover .captcha-refresh-overlay {
  opacity: 1;
}

/* 登录按钮：品牌渐变底色 */
.login-btn {
  width: 100%;
  height: 50px !important;
  font-size: 16px !important;
  border-radius: 12px !important;
  border: none !important;
  letter-spacing: 6px;
  font-weight: 600;
  margin-top: 8px;
  background: linear-gradient(135deg, var(--rs-primary, #667eea) 0%, var(--rs-primary-dark, #764ba2) 100%) !important;
  box-shadow: 0 8px 24px rgba(102, 126, 234, 0.35);
  transition: all 0.3s ease !important;
}

.login-btn:hover {
  transform: translateY(-2px);
  filter: brightness(1.06);
  box-shadow: 0 12px 28px rgba(102, 126, 234, 0.45) !important;
}

.login-btn:active {
  transform: translateY(0);
  filter: brightness(0.98);
}

/* 表单底部 */
.form-footer {
  text-align: center;
  margin-top: 32px;
  padding-top: 24px;
  border-top: 1px solid #f0f0f0;
}

.footer-text {
  font-size: 12px;
  color: #c0c4cc;
  letter-spacing: 1px;
}

/* 平板端适配（≤1024px） */
@media (max-width: 1024px) {
  .login-brand {
    padding: 40px;
  }
  .brand-title {
    font-size: 32px;
  }
  .login-form-side {
    width: 460px;
  }
}

/* 手机端适配（≤768px）：隐藏左侧品牌区，显示移动端Logo */
@media (max-width: 768px) {
  .login-page {
    flex-direction: column;
  }
  .login-brand {
    display: none;
  }
  .mobile-logo {
    display: flex;
  }
  .login-form-side {
    width: 100%;
    min-height: 100vh;
    background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
  }
  .form-wrapper {
    max-width: 440px;
    padding: 40px 28px;
  }
  .form-title {
    text-align: center;
  }
  .form-subtitle {
    text-align: center;
  }
}

/* 小屏适配（≤480px） */
@media (max-width: 480px) {
  .form-wrapper {
    padding: 32px 20px;
  }
  .form-title {
    font-size: 24px;
  }
}
</style>
