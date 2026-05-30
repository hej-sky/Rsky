/**
 * 前台项目入口文件
 * 
 * 负责初始化 Vue 应用，配置插件和全局设置
 */
import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import pinia from './stores'
import ElementPlus from 'element-plus'
import 'element-plus/dist/index.css'
import zhCn from 'element-plus/dist/locale/zh-cn.mjs'

console.log('[App] 开始初始化 Vue 应用...')

const app = createApp(App)

console.log('[App] 配置 Element Plus (中文语言)')
app.use(ElementPlus, { locale: zhCn })

console.log('[App] 配置路由')
app.use(router)

console.log('[App] 配置状态管理 (Pinia)')
app.use(pinia)

console.log('[App] 挂载应用到 #app 元素')
app.mount('#app')

console.log('[App] Vue 应用初始化完成')
