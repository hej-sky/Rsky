<!-- 错误页面组件 -->
<template>
  <!-- 错误页面容器 -->
  <div class="error-page">
    <!-- 错误内容区域 -->
    <div class="error-content">
      <!-- 错误码插图区域 -->
      <div class="error-illustration">
        <div class="error-code">{{ code }}</div>
      </div>
      <!-- 错误标题 -->
      <h2 class="error-title">{{ title }}</h2>
      <!-- 错误描述 -->
      <p class="error-desc">{{ description }}</p>
      <!-- 操作按钮区域 -->
      <div class="error-actions">
        <el-button type="primary" @click="goHome">返回首页</el-button>
        <el-button @click="goBack">返回上页</el-button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
// 路由相关
import { useRouter } from 'vue-router'

// 组件属性定义（支持自定义错误码、标题和描述）
const props = withDefaults(defineProps<{
  code?: number
  title?: string
  description?: string
}>(), {
  code: 404,
  title: '页面未找到',
  description: '抱歉，您访问的页面不存在或已被移除。'
})

const router = useRouter()

// 返回首页（仪表盘）
const goHome = () => {
  router.push('/dashboard')
}

// 返回上一页
const goBack = () => {
  router.back()
}
</script>

<style scoped>
/* 错误页面容器样式 */
.error-page {
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 100%;
  padding: 40px 20px;
  background: var(--rs-main-bg, #f0f2f5);
}

/* 错误内容区域样式 */
.error-content {
  text-align: center;
  max-width: 480px;
}

/* 错误码插图区域样式 */
.error-illustration {
  margin-bottom: 24px;
}

/* 错误码渐变文字样式 */
.error-code {
  font-size: 120px;
  font-weight: 800;
  background: linear-gradient(135deg, var(--rs-primary, #667eea), var(--rs-primary-dark, #764ba2));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  line-height: 1;
  user-select: none;
}

/* 错误标题样式 */
.error-title {
  font-size: 24px;
  font-weight: 600;
  color: var(--rs-text-primary, #303133);
  margin: 0 0 8px;
}

/* 错误描述样式 */
.error-desc {
  font-size: 14px;
  color: var(--rs-text-secondary, #909399);
  margin: 0 0 32px;
  line-height: 1.6;
}

/* 操作按钮区域样式 */
.error-actions {
  display: flex;
  justify-content: center;
  gap: 12px;
}

/* 手机端适配样式 */
@media (max-width: 480px) {
  .error-code {
    font-size: 80px;
  }
  .error-title {
    font-size: 20px;
  }
}
</style>
