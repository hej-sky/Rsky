<template>
  <div class="fullscreen-toggle">
    <!-- 全屏切换按钮 -->
    <div class="header-icon-btn" :title="isFullscreen ? '退出全屏' : '全屏'" @click="toggleFullscreen">
      <el-icon class="header-icon">
        <Aim v-if="isFullscreen" />
        <FullScreen v-else />
      </el-icon>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'
import { FullScreen, Aim } from '@element-plus/icons-vue'

// 是否处于全屏状态
const isFullscreen = ref(false)

// 切换全屏状态
const toggleFullscreen = () => {
  if (!document.fullscreenElement) {
    document.documentElement.requestFullscreen().catch(() => {})
  } else {
    document.exitFullscreen().catch(() => {})
  }
}

// 全屏状态变化回调
const onFullscreenChange = () => {
  isFullscreen.value = !!document.fullscreenElement
}

// 注册全屏变化事件监听
onMounted(() => {
  document.addEventListener('fullscreenchange', onFullscreenChange)
})

// 移除全屏变化事件监听
onUnmounted(() => {
  document.removeEventListener('fullscreenchange', onFullscreenChange)
})
</script>

<style scoped>
/* 头部图标按钮样式 */
.header-icon-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  color: var(--rs-header-text, #606266);
  transition: color 0.3s, background-color 0.3s;
  padding: 6px 10px;
  border-radius: 6px;
}

.header-icon-btn:hover {
  color: var(--rs-primary, #667eea);
  background-color: var(--rs-primary-light, rgba(102, 126, 234, 0.08));
}

.header-icon {
  font-size: 18px;
}
</style>
