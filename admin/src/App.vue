<template>
  <!-- 全局中文语言包配置，所有分页组件显示中文 -->
  <el-config-provider :locale="zhCn">
    <!-- 根路由视图 -->
    <router-view />
  </el-config-provider>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import { useSettingsStore } from '@/stores/settings'
import zhCn from 'element-plus/es/locale/lang/zh-cn'

const settingsStore = useSettingsStore()

// 应用初始化时，恢复用户上次选择的主题
onMounted(() => {
  settingsStore.setTheme(settingsStore.themeName)
})
</script>

<style>
/* 全局重置样式 */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* 根元素全屏 + 系统字体栈 */
html, body, #app {
  width: 100%;
  height: 100%;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Noto Sans', sans-serif;
  font-size: var(--rs-font-size, 14px);
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

/* 自定义滚动条样式 */
::-webkit-scrollbar {
  width: 6px;
  height: 6px;
}

::-webkit-scrollbar-thumb {
  background: var(--rs-text-placeholder, #c0c4cc);
  border-radius: 3px;
}

::-webkit-scrollbar-thumb:hover {
  background: var(--rs-text-secondary, #909399);
}

::-webkit-scrollbar-track {
  background: transparent;
}

/* ========== Element Plus 组件全局样式覆盖 ========== */

/* 卡片组件：圆角 + 无边框 + 主题感知背景和阴影 */
.el-card {
  border-radius: 8px !important;
  border: none !important;
  box-shadow: 0 1px 4px var(--rs-shadow, rgba(0, 0, 0, 0.06)) !important;
  background: var(--rs-card-bg, #fff) !important;
  transition: box-shadow 0.3s ease;
}

.el-card:hover {
  box-shadow: 0 2px 12px var(--rs-shadow, rgba(0, 0, 0, 0.1)) !important;
}

/* 表格组件：主题感知颜色 */
.el-table {
  border-radius: 6px;
  overflow: hidden;
  --el-table-bg-color: var(--rs-card-bg, #fff);
  --el-table-tr-bg-color: var(--rs-card-bg, #fff);
  --el-table-header-bg-color: var(--rs-main-bg, #f5f7fa);
  --el-table-row-hover-bg-color: var(--rs-primary-light, rgba(102, 126, 234, 0.06));
  --el-table-text-color: var(--rs-text-regular, #606266);
  --el-table-header-text-color: var(--rs-text-secondary, #909399);
  --el-table-border-color: var(--rs-border-light, #f0f0f0);
}

.el-table th.el-table__cell {
  background-color: var(--rs-main-bg, #f5f7fa) !important;
  color: var(--rs-text-secondary, #909399);
  font-weight: 600;
  font-size: 13px;
}

.el-table td.el-table__cell {
  font-size: 13px;
}

/* 对话框组件：圆角 + 渐变头部 + 白色标题 */
.el-dialog {
  border-radius: 12px !important;
  overflow: hidden;
  --el-dialog-bg-color: var(--rs-card-bg, #fff);
}

/* 对话框头部：渐变背景 + flex 布局 */
.el-dialog__header {
  background: var(--rs-dialog-header-bg, linear-gradient(135deg, #667eea 0%, #764ba2 100%));
  border-radius: 8px !important;
  padding: 14px 20px !important;
  margin-right: 0 !important;
  display: flex;
  align-items: center;
  justify-content: space-between;
  min-height: 48px;
}

.el-dialog__headerbtn {
  width: 30px !important;
  height: 30px !important;
}

.el-dialog__title {
  color: var(--rs-dialog-header-text, #fff) !important;
  font-size: 15px !important;
  font-weight: 600;
  margin: 0 !important;
}

/* 对话框关闭按钮：静态定位 + 居中 */
.el-dialog__headerbtn {
  position: static !important;
  margin: 0 !important;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* 关闭按钮：圆形 + 悬停效果 */
.el-dialog__headerbtn .el-dialog__close {
  color: rgba(255, 255, 255, 0.8) !important;
  font-size: 18px;
  width: 28px;
  height: 28px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  transition: all 0.2s ease;
}

.el-dialog__headerbtn:hover .el-dialog__close {
  color: #fff !important;
  background-color: rgba(255, 255, 255, 0.15);
}

.el-dialog__body {
  padding: 24px !important;
}

.el-dialog__footer {
  padding: 12px 24px 20px !important;
}

/* 主要按钮：主题色 + 圆角 + 阴影 + 悬停上浮 */
.el-button--primary {
  background: var(--rs-primary, #667eea) !important;
  border: none !important;
  border-radius: 6px !important;
  font-weight: 500;
  letter-spacing: 0.5px;
  transition: all 0.3s ease !important;
  box-shadow: 0 2px 8px var(--rs-primary-light, rgba(102, 126, 234, 0.3));
}

.el-button.el-button--primary.is-link {
  padding: 6px 10px!important;
  color: #fff !important;
}

.el-button--primary:hover {
  opacity: 0.9;
  transform: translateY(-1px);
  box-shadow: 0 4px 16px var(--rs-primary-light, rgba(102, 126, 234, 0.4)) !important;
}

.el-button--primary:active {
  transform: translateY(0);
}

/* 危险按钮：圆角 + 悬停上浮 */
.el-button--danger {
  border-radius: 6px !important;
  font-weight: 500;
  transition: all 0.2s ease !important;
}

.el-button.el-button--danger.is-link {
  box-shadow: none !important;
}

.el-button--danger:hover {
  transform: translateY(-1px);
  box-shadow: 0 2px 8px rgba(245, 108, 108, 0.3) !important;
}

/* 成功按钮 */
.el-button--success {
  border-radius: 6px !important;
  font-weight: 500;
}

/* 默认按钮 */
.el-button--default {
  border-radius: 6px !important;
}

/* 表格内的文字按钮 */
.el-table .el-button--text {
  padding: 4px 10px !important;
  border-radius: 4px !important;
  font-size: 13px;
  transition: all 0.2s ease;
}

.el-table .el-button--text:hover {
  background-color: var(--rs-primary-light, rgba(102, 126, 234, 0.08));
}

.el-table .el-button--primary.el-button--text {
  color: var(--rs-primary, #667eea);
}

.el-table .el-button--primary.el-button--text:hover {
  color: var(--rs-primary-dark, #764ba2);
  background-color: var(--rs-primary-light, rgba(102, 126, 234, 0.12));
}

.el-table .el-button--danger.el-button--text {
  color: #f56c6c;
}

.el-table .el-button--danger.el-button--text:hover {
  color: #e74c3c;
  background-color: rgba(245, 108, 108, 0.12);
}

/* 标签圆角 */
.el-tag {
  border-radius: 4px !important;
}

/* 输入框圆角 */
.el-input__wrapper {
  border-radius: 6px !important;
  transition: box-shadow 0.3s ease !important;
}

/* 选择器圆角 */
.el-select__wrapper {
  border-radius: 6px !important;
}

/* 分页组件右对齐 */
.el-pagination {
  margin-top: 20px;
  justify-content: flex-end;
}

/* 页面容器淡入动画 */
.page {
  animation: fadeInUp 0.3s ease;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* 路由切换过渡动画 */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease, transform 0.3s ease;
}

.fade-enter-from {
  opacity: 0;
  transform: translateY(10px);
}

.fade-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}

/* 侧边栏菜单项文字颜色 */
.el-menu-item {
  color: var(--rs-sidebar-text, #F0F0F0) !important;
}

/* 弹出子菜单项使用常规文字色（非侧边栏内） */
.el-menu--popup-container .el-menu-item {
  color: var(--rs-text-regular, #333) !important;
}

/* ========== 暗黑模式：覆盖 Element Plus CSS 变量 ========== */
html.dark {
  color-scheme: dark;
  --el-bg-color: #141414;
  --el-bg-color-overlay: #1d1d1d;
  --el-bg-color-page: #0a0a0a;
  --el-text-color-primary: #e5eaf3;
  --el-text-color-regular: #cfd3dc;
  --el-text-color-secondary: #a3a6ad;
  --el-text-color-placeholder: #6c6e72;
  --el-border-color: #414243;
  --el-border-color-light: #363637;
  --el-border-color-lighter: #2e2e2f;
  --el-border-color-extra-light: #262627;
  --el-fill-color: #303030;
  --el-fill-color-light: #262627;
  --el-fill-color-lighter: #1d1d1d;
  --el-fill-color-extra-light: #191919;
  --el-fill-color-blank: transparent;
  --el-mask-color: rgba(0, 0, 0, 0.8);
  --el-box-shadow: 0px 12px 32px 4px rgba(0, 0, 0, 0.36), 0px 8px 20px rgba(0, 0, 0, 0.72);
  --el-box-shadow-light: 0px 0px 12px rgba(0, 0, 0, 0.72);
  --el-box-shadow-lighter: 0px 0px 6px rgba(0, 0, 0, 0.72);
  --el-box-shadow-dark: 0px 16px 48px 16px rgba(0, 0, 0, 0.72), 0px 12px 32px rgba(0, 0, 0, 0.72), 0px 8px 16px -8px rgba(0, 0, 0, 0.72);
}

/* ========== 移动端适配 ========== */

/* 平板及以下：对话框自适应宽度 */
@media (max-width: 768px) {
  .el-dialog {
    width: 92% !important;
    margin-top: 5vh !important;
  }
  .el-dialog__body {
    padding: 16px !important;
  }
  /* 分页组件居中换行 */
  .el-pagination {
    flex-wrap: wrap;
    justify-content: center;
  }
}

/* 小屏手机：对话框几乎全屏 */
@media (max-width: 480px) {
  .el-dialog {
    width: 96% !important;
    margin-top: 2vh !important;
    border-radius: 8px !important;
  }
}
</style>
