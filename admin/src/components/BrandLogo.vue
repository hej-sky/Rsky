<template>
  <svg
    class="brand-logo-svg"
    :width="size"
    :height="size"
    viewBox="0 0 512 512"
    xmlns="http://www.w3.org/2000/svg"
    role="img"
    aria-label="RskyCMS"
  >
    <defs>
      <!-- 背景中心微光 -->
      <radialGradient :id="`${uid}-bgGlow`" cx="50%" cy="38%" r="70%">
        <stop offset="0%" stop-color="#2A2836" />
        <stop offset="60%" stop-color="#1C1B24" />
        <stop offset="100%" stop-color="#121118" />
      </radialGradient>
      <!-- R 字母渐变：顶部深紫蓝 → 底部薰衣草紫 -->
      <linearGradient :id="`${uid}-rGrad`" x1="0" y1="120" x2="0" y2="431" gradientUnits="userSpaceOnUse">
        <stop offset="0%" stop-color="#5A4CD6" />
        <stop offset="100%" stop-color="#C9A6FF" />
      </linearGradient>
    </defs>

    <!-- 深色底 -->
    <rect width="512" height="512" rx="112" :fill="`url(#${uid}-bgGlow)`" />

    <!-- 字母 R：竖杠 + 顶横杠 + 圆弧 bowl（带内孔） -->
    <path
      :fill="`url(#${uid}-rGrad)`"
      fill-rule="evenodd"
      d="M 128 120 H 260 A 88 88 0 0 1 260 296 H 203 V 360 H 128 Z M 203 158 H 256 A 50 50 0 0 1 256 258 H 203 Z"
    />
    <!-- 字母 R：修长斜腿 -->
    <path :fill="`url(#${uid}-rGrad)`" d="M 250 294 L 302 252 L 407 385 L 349 431 Z" />

    <!--
      SKY 品牌署名：仅组合标模式显示。
      主版同款白色粗体（Arial Black 900），居中对齐竖杠中心，与 R 共同构成 Rsky。
    -->
    <text
      v-if="wordmark"
      x="165" y="452"
      fill="#FFFFFF"
      font-family="'Arial Black','Arial Bold',Arial,sans-serif"
      font-size="84"
      font-weight="900"
      letter-spacing="6"
      text-anchor="middle"
    >SKY</text>
  </svg>
</template>

<script setup lang="ts">
import { useId } from 'vue'

/**
 * 统一品牌 Logo（与 frontend/public/logo.svg 主版同款：深底 + 紫渐变几何 R + 白色粗体 SKY，无星芒）
 *
 * wordmark=false（默认）：纯图形标，适合侧边栏、favicon 等小尺寸场景
 * wordmark=true：R + SKY 组合标，适合登录页等大尺寸展示位
 */
withDefaults(defineProps<{ size?: number | string; wordmark?: boolean }>(), {
  size: 36,
  wordmark: false,
})

// 同页面多实例渲染时保证渐变 id 唯一，避免 SVG 定义互相串色
const uid = useId()
</script>

<style scoped>
.brand-logo-svg {
  display: block;
  flex-shrink: 0;
}
</style>
