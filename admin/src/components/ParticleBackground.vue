<template>
  <canvas ref="canvasRef" class="particle-canvas" aria-hidden="true"></canvas>
</template>

<script setup lang="ts">
import { ref, onMounted, onBeforeUnmount } from 'vue'

/**
 * 粒子连线背景（参考科技感登录页效果）
 * - 品牌紫系配色的粒子随机漂移，近邻粒子自动连线
 * - 鼠标在容器内移动时，仅鼠标感应半径内显示连线，形成「聚光」交互
 * - active=true（表单聚焦中）时切换为全区域连线 + 提亮，配合登录页品牌区联动反馈
 * - DPI 适配、按容器面积控制粒子数、卸载时清理动画与监听
 */
const props = withDefaults(
  defineProps<{
    active?: boolean
    density?: number
  }>(),
  { active: false, density: 1 }
)

const canvasRef = ref<HTMLCanvasElement | null>(null)
let ctx: CanvasRenderingContext2D | null = null
let rafId = 0
let width = 0
let height = 0
const mouse = { x: -9999, y: -9999 }

interface Particle {
  x: number
  y: number
  vx: number
  vy: number
  r: number
  color: { r: number; g: number; b: number }
}

// 品牌紫系基色池：主色 / 深色 / 薰衣草紫 / R 渐变起点
const BASE_COLORS = [
  { r: 102, g: 126, b: 234 },
  { r: 118, g: 75, b: 162 },
  { r: 201, g: 166, b: 255 },
  { r: 90, g: 76, b: 214 },
]

const rand = (min: number, max: number) => Math.random() * (max - min) + min

function createParticle(): Particle {
  const c = BASE_COLORS[Math.floor(Math.random() * BASE_COLORS.length)]
  return {
    x: rand(0, width),
    y: rand(0, height),
    vx: rand(-0.45, 0.45),
    vy: rand(-0.45, 0.45),
    r: rand(0.8, 2.2),
    color: { ...c },
  }
}

let particles: Particle[] = []

function init() {
  const canvas = canvasRef.value
  if (!canvas) return
  ctx = canvas.getContext('2d')
  if (!ctx) return
  const rect = (canvas.parentElement ?? canvas).getBoundingClientRect()
  const dpr = Math.min(window.devicePixelRatio || 1, 2)
  width = Math.max(rect.width, 1)
  height = Math.max(rect.height, 1)
  canvas.width = width * dpr
  canvas.height = height * dpr
  ctx.setTransform(dpr, 0, 0, dpr, 0, 0)
  // 按面积决定粒子数，上限 110，避免大屏粒子爆炸
  const count = Math.min(110, Math.max(28, Math.round((width * height) / 9000 * props.density)))
  particles = Array.from({ length: count }, createParticle)
}

function draw() {
  const c = ctx
  if (!c) return
  c.clearRect(0, 0, width, height)

  const LINK = props.active ? 132 : 100
  const MOUSE_R = 165
  const linkR2 = LINK * LINK
  const mouseR2 = MOUSE_R * MOUSE_R
  const spotlight = mouse.x > -1000 // 鼠标是否在容器内
  const boost = props.active ? 1.6 : 1

  // 漂移 + 边界反弹
  for (const p of particles) {
    p.x += p.vx
    p.y += p.vy
    if (p.x <= 0 || p.x >= width) p.vx *= -1
    if (p.y <= 0 || p.y >= height) p.vy *= -1
  }

  // 连线：active 时全区域近邻连线（更饱满）；否则仅在鼠标聚光范围内连线
  for (let i = 0; i < particles.length; i++) {
    const a = particles[i]
    for (let j = i + 1; j < particles.length; j++) {
      const b = particles[j]
      const dx = a.x - b.x
      const dy = a.y - b.y
      const d2 = dx * dx + dy * dy
      if (d2 > linkR2) continue
      if (!props.active) {
        if (!spotlight) continue
        const mx = (a.x + b.x) / 2 - mouse.x
        const my = (a.y + b.y) / 2 - mouse.y
        if (mx * mx + my * my > mouseR2) continue
      }
      const alpha = Math.min(0.85, (1 - Math.sqrt(d2) / LINK) * 0.55 * boost)
      const r = (a.color.r + b.color.r) >> 1
      const g = (a.color.g + b.color.g) >> 1
      const bl = (a.color.b + b.color.b) >> 1
      c.beginPath()
      c.strokeStyle = `rgba(${r},${g},${bl},${alpha.toFixed(3)})`
      c.lineWidth = 0.7
      c.moveTo(a.x, a.y)
      c.lineTo(b.x, b.y)
      c.stroke()
    }
  }

  // 粒子点
  for (const p of particles) {
    c.beginPath()
    c.fillStyle = `rgba(${p.color.r},${p.color.g},${p.color.b},0.85)`
    c.arc(p.x, p.y, p.r, 0, Math.PI * 2)
    c.fill()
  }

  rafId = requestAnimationFrame(draw)
}

function onMouseMove(e: MouseEvent) {
  const rect = canvasRef.value?.getBoundingClientRect()
  if (!rect) return
  mouse.x = e.clientX - rect.left
  mouse.y = e.clientY - rect.top
}
function onMouseLeave() {
  mouse.x = -9999
  mouse.y = -9999
}
function onResize() {
  init()
}

onMounted(() => {
  const host = canvasRef.value?.parentElement
  init()
  rafId = requestAnimationFrame(draw)
  host?.addEventListener('mousemove', onMouseMove)
  host?.addEventListener('mouseleave', onMouseLeave)
  window.addEventListener('resize', onResize)
})
onBeforeUnmount(() => {
  cancelAnimationFrame(rafId)
  const host = canvasRef.value?.parentElement
  host?.removeEventListener('mousemove', onMouseMove)
  host?.removeEventListener('mouseleave', onMouseLeave)
  window.removeEventListener('resize', onResize)
})
</script>

<style scoped>
.particle-canvas {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  display: block;
  pointer-events: none;
}
</style>
