/**
 * 应用入口文件
 * 创建 Vue 实例，注册 Element Plus（中文语言包）、路由、Pinia 状态管理
 * 注意：图标采用按需 import，不再全局注册所有 Element Plus 图标
 */
import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import pinia from './stores'
import ElementPlus from 'element-plus'
import 'element-plus/dist/index.css'
import zhCn from 'element-plus/es/locale/lang/zh-cn'

const app = createApp(App)

// 注册 Element Plus 并设置中文语言包
app.use(ElementPlus, { locale: zhCn })
// 注册路由
app.use(router)
// 注册 Pinia 状态管理
app.use(pinia)
// 挂载应用到 #app
app.mount('#app')
