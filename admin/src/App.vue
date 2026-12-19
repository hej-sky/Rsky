<template>
  <!-- 全局中文语言包配置，所有分页组件显示中文 -->
  <el-config-provider :locale="zhCn">
    <!-- 根路由视图 -->
    <router-view />
  </el-config-provider>
</template>

<script setup lang="ts">
import { onMounted, watch } from 'vue'
import { useSettingsStore } from '@/stores/settings'
import zhCn from 'element-plus/es/locale/lang/zh-cn'

const settingsStore = useSettingsStore()

// 将字号 / 动画开关同步到根元素（全局生效，包含登录页与所有子页面）
const applyDisplaySettings = () => {
  const root = document.documentElement
  root.style.setProperty('--rs-font-size', `${settingsStore.fontSize}px`)
  root.classList.toggle('rs-no-animation', !settingsStore.animationEnabled)
}

// 应用初始化时，恢复用户上次选择的主题与显示设置
onMounted(() => {
  settingsStore.setTheme(settingsStore.themeName)
  applyDisplaySettings()
})

watch(
  () => [settingsStore.fontSize, settingsStore.animationEnabled],
  () => applyDisplaySettings()
)
</script>
