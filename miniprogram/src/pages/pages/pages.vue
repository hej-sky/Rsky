<template>
  <view class="page-list-container">
    <u-navbar title="页面列表" :border="true" :placeholder="true" />

    <!-- 页面列表 -->
    <view class="page-list">
      <view v-if="loading" class="loading-wrapper">
        <u-loading mode="circle" />
        <text class="loading-text">加载中...</text>
      </view>

      <view v-else-if="pageList.length === 0" class="empty-wrapper">
        <u-empty text="暂无页面" mode="data" />
      </view>

      <view v-else>
        <page-card
          v-for="item in pageList"
          :key="item.id"
          :title="item.title"
          :icon="item.icon"
          :webview-type="item.webview_type"
          :require-login="item.require_login"
          @click="goToPage(item)"
        />
      </view>
    </view>
  </view>
</template>

<script setup>
/**
 * 页面列表
 *
 * 展示所有启用的页面配置，点击跳转到 webview 页
 */
import { ref, onMounted } from 'vue'
import { onShow } from '@dcloudio/uni-app'
import { api } from '@/utils/api'
import { ensureLogin, isLoggedIn } from '@/utils/auth'
import PageCard from '@/components/page-card/page-card.vue'

const pageList = ref([])
const loading = ref(true)

onMounted(async () => {
  await loadPages()
})

onShow(async () => {
  // 每次显示时刷新列表（可能后台有更新）
  if (!loading.value) {
    await loadPages()
  }
})

async function loadPages() {
  loading.value = true
  try {
    await ensureLogin()
    const res = await api.get('/miniapppage/pages')
    pageList.value = res.data || []
  } catch (e) {
    console.error('加载页面列表失败:', e)
  } finally {
    loading.value = false
  }
}

function goToPage(item) {
  if (item.webview_type) {
    // H5 webview 页面，跳转到 webview 容器
    uni.navigateTo({ url: `/pages/webview/webview?id=${item.id}` })
  } else if (item.native_path) {
    // 纯原生页面，直接跳转
    uni.navigateTo({ url: item.native_path })
  }
}
</script>

<style scoped lang="scss">
.page-list-container {
  min-height: 100vh;
  background-color: #f5f5f5;
}

.page-list {
  padding: 20rpx;
}

.loading-wrapper {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding-top: 200rpx;
}

.loading-text {
  font-size: 28rpx;
  color: #999;
  margin-top: 20rpx;
}

.empty-wrapper {
  padding-top: 200rpx;
}
</style>
