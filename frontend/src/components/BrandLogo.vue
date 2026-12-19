<template>
  <!-- 前台品牌图形标：public/logo.svg（深底 + 紫渐变 R + 白色 SKY），随 VITE_BASE_PATH 部署在 /app/logo.svg -->
  <img class="brand-logo" :src="logoSrc" :width="size" :height="size" :alt="alt" draggable="false" />
</template>

<script setup lang="ts">
/**
 * 前台品牌 Logo 图标
 *
 * 与后台 BrandLogo 同款图形标，放在站点名称文字前，点击整块回首页。
 */
withDefaults(defineProps<{ size?: number; alt?: string }>(), {
  size: 32,
  alt: 'RskyCMS',
})

// BASE_URL 由 VITE_BASE_PATH 注入（开发/生产均为 /app/），末尾自带斜杠
const logoSrc = `${import.meta.env.BASE_URL || '/'}logo.svg`
</script>

<style scoped>
.brand-logo {
  display: block;
  flex-shrink: 0;
  border-radius: 8px;
  object-fit: contain;
}
</style>