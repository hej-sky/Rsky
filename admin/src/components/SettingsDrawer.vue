<template>
  <!-- 偏好设置抽屉：布局模式 / 主题风格 / 界面开关 / 字号（参考 vue-pure-admin、SoybeanAdmin 的设置面板） -->
  <el-drawer
    v-model="visible"
    :with-header="false"
    :size="drawerSize"
    append-to-body
    class="rs-settings-drawer"
    modal-class="rs-settings-drawer-mask"
  >
    <div class="settings-panel">
      <!-- 头部 -->
      <div class="panel-header">
        <div class="panel-heading">
          <h3 class="panel-title">偏好设置</h3>
          <p class="panel-sub">调整布局与主题，设置自动保存在本地</p>
        </div>
        <button type="button" class="panel-close" title="关闭" @click="visible = false">
          <el-icon><Close /></el-icon>
        </button>
      </div>

      <!-- 内容区 -->
      <div class="panel-body">
        <!-- 布局模式 -->
        <section class="setting-section">
          <div class="section-title">布局模式</div>
          <div class="layout-grid">
            <button
              v-for="mode in layoutModes"
              :key="mode.value"
              type="button"
              class="layout-card"
              :class="{ active: settingsStore.layoutMode === mode.value }"
              @click="settingsStore.layoutMode = mode.value"
            >
              <span class="layout-preview" :class="mode.value">
                <i class="lp-top"></i>
                <i class="lp-side"></i>
                <i class="lp-body"></i>
              </span>
              <span class="layout-name">{{ mode.label }}</span>
            </button>
          </div>
        </section>

        <!-- 主题风格 -->
        <section class="setting-section">
          <div class="section-title">主题风格</div>
          <div class="theme-grid">
            <button
              v-for="theme in themeList"
              :key="theme.name"
              type="button"
              class="theme-item"
              :class="{ active: settingsStore.themeName === theme.name }"
              :title="theme.label"
              @click="settingsStore.setTheme(theme.name)"
            >
              <span class="theme-swatch" :style="{ background: theme.colors.primary }">
                <el-icon v-if="settingsStore.themeName === theme.name"><Check /></el-icon>
              </span>
              <span class="theme-label">{{ theme.label }}</span>
            </button>
          </div>
        </section>

        <!-- 界面开关 -->
        <section class="setting-section">
          <div class="section-title">界面显示</div>
          <div class="toggle-list">
            <div v-for="item in toggleItems" :key="item.key" class="toggle-row">
              <div class="toggle-text">
                <span class="toggle-label">{{ item.label }}</span>
                <span class="toggle-desc">{{ item.desc }}</span>
              </div>
              <el-switch :model-value="item.value" @update:model-value="item.set" />
            </div>
          </div>
        </section>

        <!-- 字体大小 -->
        <section class="setting-section">
          <div class="section-title">
            字体大小
            <span class="section-value">{{ settingsStore.fontSize }}px</span>
          </div>
          <el-slider
            :model-value="settingsStore.fontSize"
            :min="12"
            :max="18"
            :step="1"
            show-stops
            @update:model-value="handleFontSize"
          />
          <div class="size-labels">
            <span>紧凑</span>
            <span>标准</span>
            <span>宽松</span>
          </div>
        </section>
      </div>

      <!-- 底部 -->
      <div class="panel-footer">
        <el-button class="reset-btn" @click="handleReset">
          <el-icon><RefreshLeft /></el-icon>
          <span>恢复默认设置</span>
        </el-button>
      </div>
    </div>
  </el-drawer>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { Close, Check, RefreshLeft } from '@element-plus/icons-vue'
import { useSettingsStore } from '@/stores/settings'
import type { LayoutMode } from '@/stores/settings'

const props = defineProps<{ modelValue: boolean }>()
const emit = defineEmits<{ (e: 'update:modelValue', value: boolean): void }>()

const settingsStore = useSettingsStore()

const visible = computed({
  get: () => props.modelValue,
  set: (val: boolean) => emit('update:modelValue', val),
})

const drawerSize = computed(() => (window.innerWidth < 768 ? '86%' : '380px'))

interface LayoutOption {
  value: LayoutMode
  label: string
}

const layoutModes: LayoutOption[] = [
  { value: 'side', label: '侧边菜单' },
  { value: 'top', label: '顶部菜单' },
  { value: 'mix', label: '混合菜单' },
]

const themeList = computed(() => settingsStore.availableThemes)

interface ToggleItem {
  key: string
  label: string
  desc: string
  value: boolean
  set: (val: string | number | boolean) => void
}

// 使用 getter 读取 store，保证开关状态随 store 变化实时刷新
const toggleItems: ToggleItem[] = [
  {
    key: 'showTagsView',
    label: '标签页',
    desc: '在内容区顶部显示已访问页面标签',
    get value() { return settingsStore.showTagsView },
    set: (val: string | number | boolean) => { settingsStore.showTagsView = Boolean(val) },
  },
  {
    key: 'showBreadcrumb',
    label: '面包屑',
    desc: '显示当前页面在菜单中的层级位置',
    get value() { return settingsStore.showBreadcrumb },
    set: (val: string | number | boolean) => { settingsStore.showBreadcrumb = Boolean(val) },
  },
  {
    key: 'showLogo',
    label: '品牌标识',
    desc: '在侧边栏或顶栏显示 Logo 与名称',
    get value() { return settingsStore.showLogo },
    set: (val: string | number | boolean) => { settingsStore.showLogo = Boolean(val) },
  },
  {
    key: 'fixedHeader',
    label: '固定顶栏',
    desc: '页面滚动时顶栏始终保持可见',
    get value() { return settingsStore.fixedHeader },
    set: (val: string | number | boolean) => { settingsStore.fixedHeader = Boolean(val) },
  },
  {
    key: 'animationEnabled',
    label: '页面动效',
    desc: '页面切换与组件过渡动画',
    get value() { return settingsStore.animationEnabled },
    set: (val: string | number | boolean) => { settingsStore.animationEnabled = Boolean(val) },
  },
]

const handleFontSize = (val: number | number[]) => {
  settingsStore.fontSize = Array.isArray(val) ? val[0] : val
}

const handleReset = () => {
  settingsStore.resetSettings()
}
</script>

<style scoped>
/* 让抽屉内部结构撑满高度 */
:deep(.el-drawer__body) {
  padding: 0;
  overflow: hidden;
}

.settings-panel {
  display: flex;
  flex-direction: column;
  height: 100%;
  background: var(--rs-card-bg, #fff);
  color: var(--rs-text-primary, #1f2937);
}

/* 头部 */
.panel-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 12px;
  padding: 20px 20px 16px;
  border-bottom: 1px solid var(--rs-border-light, #eef1f6);
}

.panel-title {
  margin: 0;
  font-size: 17px;
  font-weight: 700;
  color: var(--rs-text-primary, #1f2937);
}

.panel-sub {
  margin: 6px 0 0;
  font-size: 12px;
  color: var(--rs-text-secondary, #6b7280);
}

.panel-close {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 32px;
  height: 32px;
  border: none;
  border-radius: 8px;
  background: transparent;
  color: var(--rs-text-secondary, #6b7280);
  cursor: pointer;
  transition: background-color 0.2s ease, color 0.2s ease;
}

.panel-close:hover {
  background: var(--rs-primary-light, rgba(102, 126, 234, 0.1));
  color: var(--rs-primary, #667eea);
}

/* 内容区 */
.panel-body {
  flex: 1;
  overflow-y: auto;
  padding: 8px 20px 20px;
}

.setting-section {
  padding: 16px 0;
  border-bottom: 1px dashed var(--rs-border-light, #eef1f6);
}

.setting-section:last-child {
  border-bottom: none;
}

.section-title {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 12px;
  font-size: 13px;
  font-weight: 600;
  color: var(--rs-text-primary, #1f2937);
}

.section-value {
  font-size: 12px;
  font-weight: 500;
  color: var(--rs-primary, #667eea);
}

/* 布局模式卡片 */
.layout-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 10px;
}

.layout-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  padding: 10px 6px 8px;
  border: 1px solid var(--rs-border, #e5e7eb);
  border-radius: 10px;
  background: var(--rs-card-bg, #fff);
  cursor: pointer;
  transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
}

.layout-card:hover {
  border-color: var(--rs-primary, #667eea);
}

.layout-card.active {
  border-color: var(--rs-primary, #667eea);
  box-shadow: 0 0 0 2px var(--rs-primary-light, rgba(102, 126, 234, 0.2));
}

.layout-name {
  font-size: 12px;
  color: var(--rs-text-regular, #4b5563);
}

.layout-card.active .layout-name {
  color: var(--rs-primary, #667eea);
  font-weight: 600;
}

/* 迷你布局预览图 */
.layout-preview {
  position: relative;
  display: block;
  width: 100%;
  height: 46px;
  border-radius: 6px;
  overflow: hidden;
  background: var(--rs-main-bg, #f5f7fb);
  border: 1px solid var(--rs-border-light, #eef1f6);
}

.layout-preview i {
  position: absolute;
  display: block;
  border-radius: 2px;
}

.layout-preview .lp-top {
  top: 0;
  left: 0;
  right: 0;
  height: 10px;
  background: var(--rs-primary, #667eea);
  opacity: 0.85;
}

.layout-preview .lp-side {
  top: 10px;
  bottom: 0;
  left: 0;
  width: 22%;
  background: var(--rs-sidebar-bg, #1a1a2e);
  opacity: 0.85;
}

.layout-preview .lp-body {
  top: 14px;
  right: 6px;
  left: 28%;
  bottom: 6px;
  background: var(--rs-border, #e5e7eb);
}

/* 顶部菜单模式：没有侧栏 */
.layout-preview.top .lp-side {
  display: none;
}

.layout-preview.top .lp-body {
  left: 6px;
}

/* 混合菜单模式：顶栏 + 窄侧栏 */
.layout-preview.mix .lp-side {
  width: 30%;
  background: var(--rs-sidebar-bg, #1a1a2e);
  opacity: 0.45;
}

.layout-preview.mix .lp-body {
  left: 36%;
}

/* 主题网格 */
.theme-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 10px;
}

.theme-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
  padding: 4px 0;
  border: none;
  background: transparent;
  cursor: pointer;
}

.theme-swatch {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 34px;
  height: 34px;
  border-radius: 50%;
  color: #fff;
  box-shadow: 0 2px 6px rgba(15, 23, 42, 0.16);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.theme-item:hover .theme-swatch {
  transform: scale(1.08);
}

.theme-item.active .theme-swatch {
  box-shadow: 0 0 0 3px var(--rs-card-bg, #fff), 0 0 0 5px var(--rs-primary, #667eea);
}

.theme-label {
  font-size: 11px;
  color: var(--rs-text-secondary, #6b7280);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  max-width: 100%;
}

.theme-item.active .theme-label {
  color: var(--rs-primary, #667eea);
  font-weight: 600;
}

/* 开关列表 */
.toggle-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.toggle-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}

.toggle-text {
  display: flex;
  flex-direction: column;
  min-width: 0;
}

.toggle-label {
  font-size: 13px;
  color: var(--rs-text-primary, #1f2937);
}

.toggle-desc {
  margin-top: 2px;
  font-size: 11px;
  color: var(--rs-text-secondary, #6b7280);
}

/* 字号滑杆 */
.size-labels {
  display: flex;
  justify-content: space-between;
  margin-top: 2px;
  font-size: 11px;
  color: var(--rs-text-placeholder, #9ca3af);
}

/* 底部 */
.panel-footer {
  padding: 14px 20px 18px;
  border-top: 1px solid var(--rs-border-light, #eef1f6);
  background: var(--rs-card-bg, #fff);
}

.reset-btn {
  width: 100%;
  border-radius: 10px;
}

.reset-btn .el-icon {
  margin-right: 6px;
}
</style>