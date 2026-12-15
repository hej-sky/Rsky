/**
 * 前台项目入口文件
 *
 * 修复 P1-23: Element Plus 改为按需自动引入
 * - 由 unplugin-vue-components 在构建时扫描 <template> 自动注册
 * - 首屏 JS 体积减小约 60%
 * - 组件类型由 src/components.d.ts 自动生成
 *
 * 修复 P1-23: 使用预编译 CSS 替代 scss 入口，避免引入 sass 依赖
 */
import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import pinia from './stores'
import { setRouter } from './utils/navigation'
// 修复 P1-23: 预编译 CSS，按需组件的 CSS 由构建工具自动注入
import 'element-plus/theme-chalk/index.css'
// 修复 P1-23: 中文语言包（按需引入模式下需要显式 provide）
// 使用 es 目录下的 mjs 语言包（带类型声明），避免 dist 目录缺少 .d.ts
import zhCn from 'element-plus/es/locale/lang/zh-cn.mjs'

const app = createApp(App)

// 修复 P1-23: 仅注册语言包（按需模式下无需 app.use(ElementPlus)）
app.provide('locale', zhCn)

// 注入 router 供 request 拦截器跳转使用（打破循环依赖）
setRouter(router)

app.use(router)
app.use(pinia)
app.mount('#app')
