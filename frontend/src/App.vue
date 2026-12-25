<template>
  <!-- 根组件，渲染当前路由匹配的组件 -->
  <router-view />
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import { useWechatShare } from '@/composables/useWechatShare'

const { init } = useWechatShare()

onMounted(() => {
  init()
})
</script>

<style>
/* 全局设计令牌与基础排版（与后台 --rs-* 体系保持一致） */
:root {
  --rs-primary: #667eea;
  --rs-primary-dark: #764ba2;
  --rs-text-primary: #1f2937;
  --rs-text-secondary: #6b7280;
  --rs-border-light: #eef1f6;
  --rs-radius-sm: 8px;
  --el-border-radius-base: var(--rs-radius-sm);
}

/* 全局样式重置 */
*,
*::before,
*::after {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

html, body, #app {
  width: 100%;
  height: 100%;
}

body {
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial,
    'Noto Sans', 'PingFang SC', 'Microsoft YaHei', sans-serif;
  font-size: 14px;
  line-height: 1.6;
  color: var(--rs-text-primary);
  background: #f5f7fa;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

a {
  color: var(--rs-primary);
  text-decoration: none;
}

/* 键盘导航可见焦点 */
:focus-visible {
  outline: 2px solid var(--rs-primary);
  outline-offset: 2px;
}

::selection {
  background: rgba(102, 126, 234, 0.2);
}

/* 尊重「减少动态效果」系统偏好 */
@media (prefers-reduced-motion: reduce) {
  *,
  *::before,
  *::after {
    animation-duration: 0.001ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.001ms !important;
    scroll-behavior: auto !important;
  }
}
</style>
