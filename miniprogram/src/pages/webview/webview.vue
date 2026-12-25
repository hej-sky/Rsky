<template>
  <view class="webview-container">
    <!-- #ifdef H5 -->
    <!-- H5端：使用无界微前端嵌入 RskyCMS 前台 H5 页面 -->
    <view v-if="loading" class="loading-wrapper">
      <u-loading mode="circle" />
      <text class="loading-text">正在加载页面...</text>
    </view>
    <view v-else-if="useWujie" id="wujie-container" :style="{ height: windowHeight + 'px' }" />
    <!-- useWujie=false 时（如 custom 类型或未启用无界），H5 端仍需渲染页面而非空白容器 -->
    <web-view v-else-if="h5Url" :src="h5Url" />
    <view v-else class="loading-wrapper">
      <u-loading mode="circle" />
      <text class="loading-text">正在加载页面...</text>
    </view>
    <!-- #endif -->

    <!-- #ifndef H5 -->
    <!-- 小程序端：使用原生 web-view 组件 -->
    <web-view v-if="h5Url" :src="h5Url" />
    <view v-else class="loading-wrapper">
      <u-loading mode="circle" />
      <text class="loading-text">正在加载页面...</text>
    </view>
    <!-- #endif -->
  </view>
</template>

<script>
/**
 * 模块级变量：页面级分享回调需要读取当前页面 ID。
 * defineOptions() 会被提升到模块作用域，不能直接引用 <script setup> 内的局部变量，
 * 因此用模块级变量中转，onLoad 时写入。
 */
let sharePageId = ''
</script>

<script setup>
/**
 * webview 页面 - H5 容器
 *
 * 核心页面，根据编译目标自动选择 H5 容器技术：
 * - H5 编译目标：使用无界微前端（wujie）嵌入 RskyCMS 前台页面
 *   支持子应用保活、props 通信、预加载
 * - 小程序编译目标：使用原生 <web-view> 组件
 *   简单直接，但每次进入都重新加载
 *
 * 两种模式都从后端 /miniapp/webview-resolve 接口获取 URL，
 * 防止前端篡改 URL
 */
import { ref, nextTick } from 'vue'
import { onLoad } from '@dcloudio/uni-app'
import { api } from '@/utils/api'
import { useShareMessage } from '@/utils/share'

// #ifdef H5
import { startApp } from 'wujie'
// #endif

const loading = ref(true)
const h5Url = ref('')
const useWujie = ref(false)
const pageId = ref('')
const windowHeight = ref(0)

onLoad(async (query) => {
  if (!query?.id) {
    uni.showToast({ title: '页面参数错误', icon: 'none' })
    return
  }

  pageId.value = query.id
  sharePageId = query.id

  try {
    // 关键代码：从后端获取 webview URL 和无界配置
    const res = await api.get(`/miniapp/webview-resolve?page_id=${query.id}`)
    h5Url.value = res.data.url
    useWujie.value = !!res.data.useWujie

    // #ifdef H5
    // 关键代码：H5端初始化无界子应用
    if (useWujie.value) {
      // 修复(2026-12-17): #wujie-container 在 v-else 分支，loading=true 时尚未挂载。
      // 必须先关闭 loading 并等待 DOM 更新，再 startApp，否则挂载节点不存在导致初始化失败。
      loading.value = false
      await nextTick()
      initWujie(res.data)
    }
    // #endif
  } catch (e) {
    console.error('加载 webview 页面失败:', e)
    uni.showToast({ title: '页面加载失败', icon: 'none' })
  } finally {
    loading.value = false
  }
})

// #ifdef H5
/**
 * 初始化无界子应用
 *
 * 将 RskyCMS 前台 H5 页面作为子应用嵌入，
 * 通过 props 传递 token、pageId 等信息
 */
function initWujie(config) {
  const sysInfo = uni.getSystemInfoSync()
  windowHeight.value = sysInfo.windowHeight

  // 安全加固(2026-12-19)：token 只传给同源子应用。
  // 子应用 URL 来自后端页面配置，若被配置为外部域名，传入 token 会导致 JWT 泄露给第三方。
  let token = ''
  try {
    const appUrl = new URL(config.url, window.location.href)
    if (appUrl.origin === window.location.origin) {
      token = uni.getStorageSync('miniapp_token') || ''
    } else {
      console.warn('[webview] 子应用非同源，已跳过 token 传递以防泄露:', appUrl.origin)
    }
  } catch (e) {
    console.warn('[webview] 无法解析子应用 URL，已跳过 token 传递')
  }

  startApp({
    name: `miniapp-page-${pageId.value}`,
    url: config.url,
    el: '#wujie-container',
    props: {
      // 向 H5 子应用传递数据（零修改 RskyCMS 前台）
      token,
      pageId: pageId.value,
      platform: 'miniapp',
    },
    alive: true,  // 子应用保活，切换不重新加载
    sync: true,   // URL 同步
  })
}
// #endif

// 关键代码：页面级分享（复用工具函数）
// 注意：回调中只能引用模块级变量（defineOptions 会被提升到模块作用域）
defineOptions({
  onShareAppMessage() {
    return useShareMessage(() => sharePageId).onShareAppMessage()
  }
})
</script>

<style scoped lang="scss">
.webview-container {
  width: 100%;
  height: 100vh;
  background-color: #f5f5f5;
}

.loading-wrapper {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  height: 100vh;
}

.loading-text {
  font-size: 28rpx;
  color: #999;
  margin-top: 20rpx;
}
</style>
