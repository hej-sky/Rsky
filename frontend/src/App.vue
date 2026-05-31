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
/* 全局样式重置 */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

html, body, #app {
  width: 100%;
  height: 100%;
}
</style>
