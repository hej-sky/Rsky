<template>
  <view class="index-container">
    <!-- 顶部欢迎区域 -->
    <view class="welcome-section">
      <u-icon name="home" size="60" color="#007AFF" />
      <text class="welcome-text">{{ appName }}</text>
      <text class="welcome-desc">基于 RskyCMS 的微信小程序</text>
    </view>

    <!-- 快捷入口 -->
    <view class="quick-actions">
      <u-button type="primary" @click="goToPages" class="enter-btn" :plain="false">
        浏览页面
      </u-button>
    </view>

    <!-- 用户信息 -->
    <view class="user-info" v-if="user">
      <u-avatar :src="user.avatar_url" size="40" />
      <text class="user-name">{{ user.nickname || '微信用户' }}</text>
    </view>
  </view>
</template>

<script setup>
/**
 * 首页
 *
 * 小程序启动页，展示应用名称和快捷入口
 */
import { ref, onMounted } from 'vue'
import { ensureLogin, getCurrentUser } from '@/utils/auth'
import { api } from '@/utils/api'

const appName = ref('RskyCMS')
const user = ref(null)

onMounted(async () => {
  try {
    await ensureLogin()
    user.value = getCurrentUser()
    // 获取公开配置（小程序名称）
    const res = await api.get('/miniapp/public-config')
    if (res.data?.miniapp_name) {
      appName.value = res.data.miniapp_name
    }
  } catch (e) {
    console.error('首页初始化失败:', e)
  }
})

function goToPages() {
  uni.switchTab({ url: '/pages/pages/pages' })
}
</script>

<style scoped lang="scss">
.index-container {
  padding: 40rpx;
  display: flex;
  flex-direction: column;
  align-items: center;
  min-height: 100vh;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.welcome-section {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-top: 120rpx;
  margin-bottom: 80rpx;
}

.welcome-text {
  font-size: 48rpx;
  font-weight: bold;
  color: #ffffff;
  margin-top: 30rpx;
}

.welcome-desc {
  font-size: 28rpx;
  color: rgba(255, 255, 255, 0.8);
  margin-top: 16rpx;
}

.quick-actions {
  width: 100%;
  padding: 0 40rpx;
}

.enter-btn {
  width: 100%;
  height: 88rpx;
  font-size: 32rpx;
}

.user-info {
  display: flex;
  align-items: center;
  margin-top: 60rpx;
  padding: 24rpx 40rpx;
  background: rgba(255, 255, 255, 0.15);
  border-radius: 16rpx;
}

.user-name {
  font-size: 28rpx;
  color: #ffffff;
  margin-left: 20rpx;
}
</style>
