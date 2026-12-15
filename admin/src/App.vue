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
