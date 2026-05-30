<template>
  <!-- 主题设置弹出框 -->
  <el-popover placement="bottom-end" :width="320" trigger="click" popper-class="theme-popover">
    <!-- 触发按钮：显示当前模式图标和文字 -->
    <template #reference>
      <div class="header-icon-btn" :title="isDark ? '切换亮色模式' : '切换暗色模式'">
        <el-icon class="header-icon"><Sunny v-if="isDark" /><Moon v-else /></el-icon>
        <span class="header-icon-text hide-on-mobile">{{ isDark ? '亮色' : '暗色' }}</span>
      </div>
    </template>
    <!-- 主题面板内容 -->
    <div class="theme-panel">
      <!-- 面板头部：标题与重置按钮 -->
      <div class="theme-panel-header">
        <span class="theme-panel-title">主题设置</span>
        <el-button link size="small" @click="handleReset">重置</el-button>
      </div>
      <!-- 明暗模式切换区域 -->
      <div class="theme-section">
        <div class="theme-section-label">明暗模式</div>
        <div class="mode-switch">
          <div
            class="mode-item"
            :class="{ active: !isDark }"
            @click="settingsStore.setTheme('default')"
          >
            <el-icon :size="18"><Sunny /></el-icon>
            <span>亮色</span>
          </div>
          <div
            class="mode-item"
            :class="{ active: isDark }"
            @click="settingsStore.setTheme('dark')"
          >
            <el-icon :size="18"><Moon /></el-icon>
            <span>暗色</span>
          </div>
        </div>
      </div>
      <!-- 主题色选择区域 -->
      <div class="theme-section">
        <div class="theme-section-label">主题色</div>
        <div class="color-grid">
          <div
            v-for="theme in filteredThemes"
            :key="theme.name"
            class="color-item"
            :class="{ active: settingsStore.themeName === theme.name }"
            @click="settingsStore.setTheme(theme.name)"
          >
            <div class="color-preview" :style="{ background: theme.colors.primary }"></div>
            <span class="color-label">{{ theme.label }}</span>
          </div>
        </div>
      </div>
    </div>
  </el-popover>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { Sunny, Moon } from '@element-plus/icons-vue'
import { useSettingsStore } from '@/stores/settings'

// 设置状态仓库
const settingsStore = useSettingsStore()
// 是否处于暗黑模式
const isDark = computed(() => settingsStore.isDark)

// 过滤后的可用主题列表
const filteredThemes = computed(() => {
  return settingsStore.availableThemes
})

// 重置主题设置
const handleReset = () => {
  settingsStore.resetSettings()
}
</script>

<style scoped>
/* 头部图标按钮样式 */
.header-icon-btn {
  display: flex;
  align-items: center;
  gap: 4px;
  cursor: pointer;
  color: var(--rs-header-text, #606266);
  transition: color 0.3s, background-color 0.3s;
  padding: 6px 12px;
  border-radius: 6px;
}

.header-icon-btn:hover {
  color: var(--rs-primary, #667eea);
  background-color: var(--rs-primary-light, rgba(102, 126, 234, 0.08));
}

.header-icon {
  font-size: 18px;
}

.header-icon-text {
  font-size: 14px;
  font-weight: 500;
}

/* 主题面板样式 */
.theme-panel {
  padding: 4px 0;
}

/* 面板头部样式 */
.theme-panel-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0 4px 12px;
  border-bottom: 1px solid var(--rs-border-light, #f0f0f0);
  margin-bottom: 16px;
}

.theme-panel-title {
  font-size: 16px;
  font-weight: 600;
  color: var(--rs-text-primary, #303133);
}

/* 主题分区样式 */
.theme-section {
  margin-bottom: 16px;
}

.theme-section-label {
  font-size: 13px;
  color: var(--rs-text-secondary, #909399);
  margin-bottom: 10px;
  font-weight: 500;
}

/* 明暗模式切换样式 */
.mode-switch {
  display: flex;
  gap: 8px;
}

.mode-item {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  padding: 10px;
  border-radius: 8px;
  cursor: pointer;
  border: 2px solid var(--rs-border-light, #f0f0f0);
  transition: all 0.2s ease;
  color: var(--rs-text-regular, #606266);
  font-size: 13px;
  font-weight: 500;
}

.mode-item:hover {
  border-color: var(--rs-primary, #667eea);
  color: var(--rs-primary, #667eea);
}

.mode-item.active {
  border-color: var(--rs-primary, #667eea);
  background-color: var(--rs-primary-light, rgba(102, 126, 234, 0.08));
  color: var(--rs-primary, #667eea);
}

/* 主题色网格样式 */
.color-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 8px;
}

.color-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
  padding: 10px 4px;
  border-radius: 8px;
  cursor: pointer;
  border: 2px solid transparent;
  transition: all 0.2s ease;
}

.color-item:hover {
  background-color: var(--rs-primary-light, rgba(102, 126, 234, 0.06));
}

.color-item.active {
  border-color: var(--rs-primary, #667eea);
  background-color: var(--rs-primary-light, rgba(102, 126, 234, 0.08));
}

.color-preview {
  width: 28px;
  height: 28px;
  border-radius: 50%;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
}

.color-label {
  font-size: 11px;
  color: var(--rs-text-secondary, #909399);
  white-space: nowrap;
}

/* 移动端隐藏文字 */
@media (max-width: 768px) {
  .hide-on-mobile {
    display: none;
  }
}
</style>
