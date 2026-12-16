import { defineConfig } from 'vite'
import uni from '@dcloudio/vite-plugin-uni'

export default defineConfig({
  plugins: [uni()],
  css: {
    preprocessorOptions: {
      scss: {
        // 治理 Dart Sass 弃用告警刷屏：
        // - legacy-js-api：Vite 5 走旧版 JS API（uni-app 锁定 vite 5.2.8，无法切换 modern API）
        // - import / global-builtin / color-functions：
        //   uview-pro 组件与 uni.scss 仍使用 @import 与旧全局函数（上游未迁移 @use，无法在本地根治）
        // 待 uview-pro 迁移后可移除本段配置
        silenceDeprecations: ['legacy-js-api', 'import', 'global-builtin', 'color-functions'],
        quietDeps: true
      }
    }
  },
  server: {
    port: 5175  // 避免与 admin(5173) 和其他服务冲突
  }
})
