/**
 * 图片懒加载指令（v-lazy）
 *
 * 修复 P1-24: 为 <img> 提供懒加载 + 尺寸占位，避免布局抖动（CLS）
 *
 * 使用方法：
 *   <img v-lazy="item.image" :data-width="800" :data-height="600" alt="..." />
 *
 * 原理：
 * - 监听 IntersectionObserver，进入视口后才设置 src
 * - 未加载前显示一个低成本的占位（data-uri 灰色 svg 或 CSS 背景）
 * - 通过预留 width/height 减少 CLS
 */
import type { Directive, DirectiveBinding } from 'vue'

const PLACEHOLDER =
  "data:image/svg+xml;utf8," +
  encodeURIComponent(
    '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1 1" preserveAspectRatio="none">' +
    '<rect width="1" height="1" fill="#f0f0f0"/></svg>'
  )

interface LazyState {
  observer?: IntersectionObserver
  loaded: boolean
}

const lazyStates = new WeakMap<HTMLImageElement, LazyState>()

function loadImage(el: HTMLImageElement, src: string): void {
  // 预加载新图，加载完成后才替换 src，避免闪白
  const tmp = new Image()
  tmp.onload = () => {
    el.src = src
    el.classList.add('lazy-loaded')
    el.classList.remove('lazy-loading')
  }
  tmp.onerror = () => {
    el.classList.add('lazy-error')
    el.classList.remove('lazy-loading')
  }
  tmp.src = src
}

function initObserver(el: HTMLImageElement, src: string): void {
  // 不支持 IntersectionObserver 时直接加载
  if (typeof IntersectionObserver === 'undefined') {
    loadImage(el, src)
    return
  }
  const state: LazyState = { loaded: false }
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting && !state.loaded) {
          state.loaded = true
          observer.unobserve(el)
          loadImage(el, src)
        }
      })
    },
    { rootMargin: '200px' } // 提前 200px 开始加载，体验更流畅
  )
  observer.observe(el)
  state.observer = observer
  lazyStates.set(el, state)
}

export const lazy: Directive<HTMLImageElement, string> = {
  mounted(el, binding: DirectiveBinding<string>) {
    const src = binding.value
    if (!src) return
    // 保存真实地址到 data-src，并先放占位图
    el.dataset.src = src
    el.src = PLACEHOLDER
    el.classList.add('lazy-loading')
    initObserver(el, src)
  },
  updated(el, binding: DirectiveBinding<string>) {
    const src = binding.value
    if (!src || src === el.dataset.src) return
    // 列表项 src 变化时重新触发
    el.dataset.src = src
    el.classList.add('lazy-loading')
    el.classList.remove('lazy-loaded', 'lazy-error')
    const state = lazyStates.get(el)
    if (state?.observer && !state.loaded) {
      // 仍在观察中，无需重新初始化
      return
    }
    initObserver(el, src)
  },
  unmounted(el) {
    const state = lazyStates.get(el)
    if (state?.observer) {
      state.observer.disconnect()
    }
    lazyStates.delete(el)
  }
}

export default lazy
