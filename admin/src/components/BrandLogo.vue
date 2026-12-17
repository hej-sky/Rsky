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
      <radialGradient :id="`${uid}-bgGlow`" cx="50%" cy="40%" r="65%">
        <stop offset="0%" stop-color="#2A2836" />
        <stop offset="55%" stop-color="#1C1B24" />
        <stop offset="100%" stop-color="#121118" />
      </radialGradient>
      <!-- R 字母渐变：顶部深紫蓝 → 底部薰衣草紫 -->
      <linearGradient :id="`${uid}-rGrad`" x1="0" y1="120" x2="0" y2="431" gradientUnits="userSpaceOnUse">
        <stop offset="0%" stop-color="#5A4CD6" />
        <stop offset="100%" stop-color="#C9A6FF" />
      </linearGradient>
      <!-- sky 字母渐变：天蓝色系，与紫色 R 形成色相区分，呼应 sky 语义 -->
      <linearGradient :id="`${uid}-skyGrad`" x1="0" y1="368" x2="0" y2="468" gradientUnits="userSpaceOnUse">
        <stop offset="0%" stop-color="#62B5EF" />
        <stop offset="100%" stop-color="#A9E8FF" />
      </linearGradient>
      <!-- 星芒光晕 -->
      <radialGradient :id="`${uid}-starGlow`" cx="50%" cy="50%" r="50%">
        <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.85" />
        <stop offset="45%" stop-color="#CDBBFF" stop-opacity="0.35" />
        <stop offset="100%" stop-color="#CDBBFF" stop-opacity="0" />
      </radialGradient>
      <!-- 拖尾渐隐 -->
      <linearGradient :id="`${uid}-trail`" x1="0" y1="0" x2="1" y2="0">
        <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.75" />
        <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0" />
      </linearGradient>
    </defs>

    <!-- 深色星空底 -->
    <rect width="512" height="512" rx="112" :fill="`url(#${uid}-bgGlow)`" />

    <!-- 背景星点 -->
    <circle cx="118" cy="112" r="3.5" fill="#E9E4FF" opacity="0.55" />
    <circle cx="330" cy="72" r="2.5" fill="#FFFFFF" opacity="0.4" />
    <circle cx="424" cy="292" r="3" fill="#DCD2FF" opacity="0.35" />
    <circle cx="98" cy="338" r="2.5" fill="#FFFFFF" opacity="0.3" />
    <circle cx="168" cy="430" r="3" fill="#DCD2FF" opacity="0.3" />
    <circle cx="356" cy="392" r="2" fill="#FFFFFF" opacity="0.28" />

    <!--
      R 主体：组合标模式时整体缩小上移，为右下 sky 字母留出空间；
      纯图形标模式时保持原居中构图
    -->
    <g :transform="wordmark ? 'translate(15 -12) scale(0.9)' : undefined">
      <!-- 字母 R：竖杠 + 顶横杠 + 圆弧 bowl（带内孔） -->
      <path
        :fill="`url(#${uid}-rGrad)`"
        fill-rule="evenodd"
        d="M 128 120 H 260 A 88 88 0 0 1 260 296 H 203 V 360 H 128 Z M 203 158 H 256 A 50 50 0 0 1 256 258 H 203 Z"
      />
      <!-- 字母 R：锐利切角右腿 -->
      <path :fill="`url(#${uid}-rGrad)`" d="M 250 294 L 302 252 L 407 385 L 349 431 Z" />

      <!-- 右上角主星芒 -->
      <circle cx="394" cy="118" r="30" :fill="`url(#${uid}-starGlow)`" />
      <path
        fill="#FFFFFF"
        d="M 394 82 C 396.5 104 402 112.5 424 118 C 402 123.5 396.5 132 394 154 C 391.5 132 386 123.5 364 118 C 386 112.5 391.5 104 394 82 Z"
      />
      <!-- 星芒拖尾光束 -->
      <rect
        x="394"
        y="116"
        width="86"
        height="3.5"
        rx="1.75"
        :fill="`url(#${uid}-trail)`"
        transform="rotate(-32 394 118)"
      />
    </g>

    <!--
      组合标模式：sky 缩小后左置，落在短腿（左竖杠）正下方，与竖杠左缘对齐；
      斜腿在右下自然收尾，整体对角呼应
    -->
    <g v-if="wordmark" transform="translate(33 85) scale(0.7)">
      <!-- sky：粗黑体风格，笔画全平直、粗细统一（20px）、端部平切 -->
      <g :fill="`url(#${uid}-skyGrad)`">
        <!-- s：顶横 + 左上竖 + 中横 + 右下竖 + 底横（五段式黑体 s，上下镂空各 10px） -->
        <path
          d="M 138 368 H 202 V 388 H 138 Z M 138 368 H 158 V 418 H 138 Z M 138 398 H 202 V 418 H 138 Z M 182 398 H 202 V 448 H 182 Z M 138 428 H 202 V 448 H 138 Z"
        />
        <!-- k：竖杠 + 上杈（顶边平）+ 下杈（底边平） -->
        <path d="M 220 368 H 240 V 448 H 220 Z M 240 414 L 264 368 H 288 L 264 414 Z M 240 410 L 292 448 H 272 L 220 410 Z" />
        <!-- y：两斜笔对称汇成 V 形（斜度与 k 杈一致）+ 尾巴从交点垂直下伸，端部平切 -->
        <path d="M 316 368 H 336 L 364 440 H 344 Z M 368 368 H 388 L 364 440 H 344 Z M 344 440 H 364 V 468 H 344 Z" />
      </g>
    </g>
  </svg>
</template>

<script setup lang="ts">
import { useId } from 'vue'

/**
 * 统一品牌 Logo（与 dev-launcher exe 图标同款的矢量版）
 * 深色星空底 + 紫渐变几何 R + 右上角星芒
 *
 * wordmark=false（默认）：纯图形标，适合侧边栏、favicon 等小尺寸场景
 * wordmark=true：R + sky 组合标，适合登录页等大尺寸展示位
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
