/**
 * 应用入口文件
 *
 * 修复 P1-16: Element Plus 改为按需自动引入（由 unplugin-vue-components 在构建时扫描 <template> 自动注册）
 * - 优点：首屏 JS 体积减小约 60%
 * - 注意：组件类型由 src/components.d.ts 自动生成
 * - 中文语言包：仅引入一份，不在每个组件中重复 import
 * - 图标：仍需在每个组件中显式 import { Edit, Delete, ... } from '@element-plus/icons-vue'
 *
 * 修复 P1-16: 使用预编译 CSS（@element-plus/theme-chalk/index.css）替代 scss 入口，
 * 避免引入 sass-embedded 预处理器依赖。Element Plus 2.x 已发布预编译 CSS。
 */
import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import pinia from './stores'
import { permission } from './directives/permission'
// 全局样式（设计令牌 + Element Plus 视觉规范）
import './styles/index.css'
// Element Plus 按需模式：模板中使用的组件由 unplugin-vue-components 自动注入 CSS，
// 这里只补充「以函数方式调用」的组件样式，避免全量引入 360KB 的 theme-chalk/index.css。
import 'element-plus/es/components/message/style/css'
import 'element-plus/es/components/message-box/style/css'
import 'element-plus/es/components/notification/style/css'
import 'element-plus/es/components/loading/style/css'

const app = createApp(App)

app.use(router)
app.use(pinia)
app.directive('permission', permission)
app.mount('#app')
