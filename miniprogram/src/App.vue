<script setup>
/**
 * App.vue - 小程序根组件
 *
 * 全局生命周期：
 * - onLaunch：小程序启动时执行，检查登录态
 * - onShow：小程序从后台进入前台
 * - onHide：小程序从前台进入后台
 */
import { onLaunch, onShow, onHide } from '@dcloudio/uni-app'

onLaunch(() => {
  console.log('小程序启动')
})

onShow(() => {
  console.log('小程序显示')
})

onHide(() => {
  console.log('小程序隐藏')
})
</script>

<style lang="scss">
/* 引入 uView Pro 基础样式 */
@import "uview-pro/index.scss";

/* 全局样式 */
page {
  background-color: #f5f5f5;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
}
</style>
