<template>
  <view class="page-card" @click="handleClick">
    <view class="card-content">
      <!-- 图标 -->
      <view class="card-icon">
        <image v-if="icon" :src="icon" class="icon-image" mode="aspectFill" />
        <u-icon v-else name="file-text" size="40" color="#999" />
      </view>

      <!-- 信息区域 -->
      <view class="card-info">
        <text class="card-title">{{ title }}</text>
        <view class="card-tags">
          <u-tag
            v-if="webviewType"
            :text="webviewTypeText"
            :type="webviewTypeColor"
            size="mini"
            plain
          />
          <u-tag
            v-if="requireLogin"
            text="需登录"
            type="warning"
            size="mini"
            plain
          />
        </view>
      </view>

      <!-- 箭头 -->
      <u-icon name="arrow-right" size="20" color="#ccc" />
    </view>
  </view>
</template>

<script setup>
/**
 * 页面卡片组件
 *
 * 用于页面列表中展示单个页面信息
 * 包含图标、标题、类型标签、登录要求标签
 */
import { computed } from 'vue'

const props = defineProps({
  title: { type: String, default: '' },
  icon: { type: String, default: '' },
  webviewType: { type: String, default: '' },
  requireLogin: { type: Boolean, default: false }
})

const emit = defineEmits(['click'])

// webview 类型文本
const webviewTypeText = computed(() => {
  const map = { page: '单页', content: '内容', custom: '自定义' }
  return map[props.webviewType] || props.webviewType
})

// webview 类型标签颜色
const webviewTypeColor = computed(() => {
  const map = { page: 'primary', content: 'success', custom: 'warning' }
  return map[props.webviewType] || 'info'
})

function handleClick() {
  emit('click')
}
</script>

<style scoped lang="scss">
.page-card {
  margin-bottom: 20rpx;
  background-color: #ffffff;
  border-radius: 16rpx;
  overflow: hidden;
}

.card-content {
  display: flex;
  align-items: center;
  padding: 24rpx;
}

.card-icon {
  width: 80rpx;
  height: 80rpx;
  border-radius: 12rpx;
  overflow: hidden;
  background-color: #f5f5f5;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.icon-image {
  width: 80rpx;
  height: 80rpx;
}

.card-info {
  flex: 1;
  margin-left: 24rpx;
  display: flex;
  flex-direction: column;
  gap: 12rpx;
}

.card-title {
  font-size: 30rpx;
  color: #333;
  font-weight: 500;
}

.card-tags {
  display: flex;
  gap: 12rpx;
}
</style>
