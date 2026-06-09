/**
 * main.js - 小程序入口文件
 *
 * 创建 SSR 应用实例，注册 uView Pro UI 框架
 */
import { createSSRApp } from 'vue'
import App from './App.vue'
import uviewPro from 'uview-pro'

export function createApp() {
  const app = createSSRApp(App)
  // 注册 uView Pro UI 框架
  app.use(uviewPro)
  return { app }
}
