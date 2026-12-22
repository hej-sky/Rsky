<template>
  <div class="dashboard">
    <!-- 欢迎横幅 -->
    <div class="welcome-banner">
      <div class="welcome-content">
        <h2>欢迎回来，{{ userStore.userInfo?.username || '管理员' }}</h2>
        <p>RskyCMS 内容管理系统，祝您工作愉快！</p>
      </div>
      <!-- 欢迎横幅装饰圆圈 -->
      <div class="welcome-decoration">
        <div class="deco-circle c1"></div>
        <div class="deco-circle c2"></div>
        <div class="deco-circle c3"></div>
      </div>
    </div>

    <!-- 统计卡片行 -->
    <el-row :gutter="gutterSize" class="stat-row">
      <!-- 管理员数量卡片 -->
      <el-col :xs="12" :sm="12" :md="6">
        <div class="stat-card" style="--accent: var(--rs-primary, #667eea)">
          <div class="stat-card-inner">
            <div class="stat-icon-wrap">
              <el-icon :size="28"><User /></el-icon>
            </div>
            <div class="stat-info">
              <div class="stat-value">{{ stats.adminCount || 0 }}</div>
              <div class="stat-label">管理员</div>
            </div>
          </div>
          <div class="stat-bg-icon">
            <el-icon :size="60"><User /></el-icon>
          </div>
        </div>
      </el-col>
      <!-- 用户数量卡片 -->
      <el-col :xs="12" :sm="12" :md="6">
        <div class="stat-card" style="--accent: #43e97b">
          <div class="stat-card-inner">
            <div class="stat-icon-wrap">
              <el-icon :size="28"><UserFilled /></el-icon>
            </div>
            <div class="stat-info">
              <div class="stat-value">{{ stats.userCount || 0 }}</div>
              <div class="stat-label">用户</div>
            </div>
          </div>
          <div class="stat-bg-icon">
            <el-icon :size="60"><UserFilled /></el-icon>
          </div>
        </div>
      </el-col>
      <!-- 内容模块卡片（条件显示） -->
      <el-col :xs="12" :sm="12" :md="6" v-if="moduleStats.content && moduleStats.content.installed">
        <div class="stat-card" style="--accent: #43a9ff">
          <div class="stat-card-inner">
            <div class="stat-icon-wrap">
              <el-icon :size="28"><Document /></el-icon>
            </div>
            <div class="stat-info">
              <div class="stat-value">{{ moduleStats.content?.count || 0 }}</div>
              <div class="stat-label">内容</div>
            </div>
          </div>
          <div class="stat-bg-icon">
            <el-icon :size="60"><Document /></el-icon>
          </div>
        </div>
      </el-col>
      <!-- 单页模块卡片（条件显示） -->
      <el-col :xs="12" :sm="12" :md="6" v-if="moduleStats.page && moduleStats.page.installed">
        <div class="stat-card" style="--accent: #fee140">
          <div class="stat-card-inner">
            <div class="stat-icon-wrap">
              <el-icon :size="28"><Tickets /></el-icon>
            </div>
            <div class="stat-info">
              <div class="stat-value">{{ moduleStats.page?.count || 0 }}</div>
              <div class="stat-label">单页</div>
            </div>
          </div>
          <div class="stat-bg-icon">
            <el-icon :size="60"><Tickets /></el-icon>
          </div>
        </div>
      </el-col>
      <!-- 留言模块卡片（条件显示） -->
      <el-col :xs="12" :sm="12" :md="6" v-if="moduleStats.guestbook && moduleStats.guestbook.installed">
        <div class="stat-card" style="--accent: #fa709a">
          <div class="stat-card-inner">
            <div class="stat-icon-wrap">
              <el-icon :size="28"><ChatDotRound /></el-icon>
            </div>
            <div class="stat-info">
              <div class="stat-value">{{ moduleStats.guestbook?.count || 0 }}</div>
              <div class="stat-label">留言</div>
            </div>
          </div>
          <div class="stat-bg-icon">
            <el-icon :size="60"><ChatDotRound /></el-icon>
          </div>
        </div>
      </el-col>
    </el-row>

    <!-- 系统信息 + 快捷操作行 -->
    <el-row :gutter="gutterSize" style="margin-top: 20px;">
      <!-- 系统信息卡片 -->
      <el-col :xs="24" :md="16">
        <el-card class="info-card">
          <template #header>
            <div class="card-header">
              <span class="card-title">系统信息</span>
            </div>
          </template>
          <div class="info-grid">
            <div class="info-item">
              <span class="info-label">系统版本</span>
              <span class="info-value">RskyCMS v1.0.0</span>
            </div>
            <div class="info-item">
              <span class="info-label">前端框架</span>
              <span class="info-value">Vue 3 + Element Plus</span>
            </div>
            <div class="info-item">
              <span class="info-label">后端框架</span>
              <span class="info-value">ThinkPHP 8</span>
            </div>
            <div class="info-item">
              <span class="info-label">服务器环境</span>
              <span class="info-value">PHP 8.x</span>
            </div>
            <div class="info-item">
              <span class="info-label">已安装模块</span>
              <span class="info-value">{{ installedModulesCount }} 个</span>
            </div>
            <div class="info-item">
              <span class="info-label">模块总数</span>
              <span class="info-value">{{ totalModulesCount }} 个</span>
            </div>
          </div>
        </el-card>
      </el-col>
      <!-- 快捷操作卡片 -->
      <el-col :xs="24" :md="8">
        <el-card class="info-card quick-card">
          <template #header>
            <div class="card-header">
              <span class="card-title">快捷操作</span>
            </div>
          </template>
          <div class="quick-links">
            <router-link v-if="moduleStats.content && moduleStats.content.installed" to="/module/content/list" class="quick-link-item">
              <el-icon :size="20"><Document /></el-icon>
              <span>内容管理</span>
            </router-link>
            <router-link v-if="moduleStats.category && moduleStats.category.installed" to="/module/content/category/list" class="quick-link-item">
              <el-icon :size="20"><Folder /></el-icon>
              <span>分类管理</span>
            </router-link>
            <router-link v-if="moduleStats.page && moduleStats.page.installed" to="/module/page/list" class="quick-link-item">
              <el-icon :size="20"><Tickets /></el-icon>
              <span>单页面</span>
            </router-link>
            <router-link v-if="moduleStats.guestbook && moduleStats.guestbook.installed" to="/module/guestbook/list" class="quick-link-item">
              <el-icon :size="20"><ChatDotRound /></el-icon>
              <span>留言管理</span>
            </router-link>
            <router-link to="/config/list" class="quick-link-item">
              <el-icon :size="20"><Setting /></el-icon>
              <span>系统配置</span>
            </router-link>
          </div>
        </el-card>
      </el-col>
    </el-row>

    <!-- 插件数据统计行（有已安装模块时显示） -->
    <el-row :gutter="gutterSize" style="margin-top: 20px;" v-if="installedModulesCount > 0">
      <el-col :span="24">
        <el-card class="info-card">
          <template #header>
            <div class="card-header">
              <span class="card-title">插件数据统计</span>
              <el-button type="primary" link @click="$router.push('/module/list')">管理模块</el-button>
            </div>
          </template>
          <el-row :gutter="16">
            <template v-for="(stat, key) in moduleStats" :key="key">
              <el-col :xs="12" :sm="8" :md="6" v-if="stat && stat.installed">
                <div class="module-stat-card" :class="'module-' + key">
                  <div class="module-icon">
                    <el-icon :size="32"><component :is="getModuleIcon(key)" /></el-icon>
                  </div>
                  <div class="module-info">
                    <div class="module-name">{{ stat.name }}</div>
                    <div class="module-count">{{ stat.count || 0 }} 条</div>
                  </div>
                </div>
              </el-col>
            </template>
          </el-row>
        </el-card>
      </el-col>
    </el-row>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { User, UserFilled, Document, Folder, Tickets, Setting, ChatDotRound, Link, PriceTag, Bell, Male, Connection, MagicStick, Iphone } from '@element-plus/icons-vue'
import { useUserStore } from '@/stores/user'
import request from '@/utils/request'

// 用户状态管理
const userStore = useUserStore()

// 基础统计数据（管理员数、用户数）
const stats = ref({
  adminCount: 0,
  userCount: 0
})

// 各模块统计数据（包含安装状态和数据条数）
const moduleStats = ref<Record<string, any>>({})

// 响应式栅格间距：移动端缩小间距
const gutterSize = computed(() => window.innerWidth < 768 ? 12 : 20)

// 已安装模块数量
const installedModulesCount = computed(() => {
  return Object.values(moduleStats.value).filter(m => m.installed).length
})

// 模块总数
const totalModulesCount = computed(() => {
  return Object.keys(moduleStats.value).length
})

// 加载仪表盘统计数据
const loadStats = async () => {
  try {
    const res = await request.get('/dashboard/stats')
    if (res.code === 0 || res.code === 200) {
      const data = res.data || {}
      // 更新基础统计
      stats.value = {
        adminCount: data.adminCount || 0,
        userCount: data.userCount || 0
      }
      // 更新模块统计
      const modulesData = data.modules || {}
      moduleStats.value = (typeof modulesData === 'object' && !Array.isArray(modulesData)) ? modulesData : {}
    }
  } catch (error) {
    console.error('Dashboard.vue - 加载统计数据失败:', error)
  }
}

// 根据模块编码获取对应图标组件
const getModuleIcon = (moduleCode: string) => {
  const iconMap: Record<string, any> = {
    content: Document,
    page: Tickets,
    category: Folder,
    guestbook: ChatDotRound,
    advert: Bell,
    friendlink: Link,
    tag: PriceTag,
    wechat: Male,
    customapi: Connection,
    codegen: MagicStick,
    miniapp: Iphone,
    default: Document
  }
  return iconMap[moduleCode] || iconMap.default
}

// 组件挂载时加载统计数据
onMounted(() => {
  loadStats()
})
</script>

<style scoped>
/* 仪表盘页面容器 */
.dashboard {
  animation: fadeInUp 0.4s ease;
}

/* 页面进入动画 */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(12px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* 欢迎横幅 */
.welcome-banner {
  background: linear-gradient(135deg, var(--rs-primary, #667eea) 0%, var(--rs-primary-dark, #764ba2) 100%);
  border-radius: 12px;
  padding: 28px 32px;
  color: #fff;
  position: relative;
  overflow: hidden;
  margin-bottom: 20px;
}

.welcome-content h2 {
  margin: 0 0 6px;
  font-size: 22px;
  font-weight: 600;
}

.welcome-content p {
  margin: 0;
  opacity: 0.85;
  font-size: 14px;
}

/* 欢迎横幅装饰圆圈 */
.welcome-decoration {
  position: absolute;
  right: 30px;
  top: 50%;
  transform: translateY(-50%);
}

.deco-circle {
  position: absolute;
  border-radius: 50%;
  border: 2px solid rgba(255, 255, 255, 0.15);
}

.c1 { width: 100px; height: 100px; right: 0; top: -50px; }
.c2 { width: 60px; height: 60px; right: 70px; top: -10px; }
.c3 { width: 40px; height: 40px; right: 20px; top: 30px; }

/* 统计卡片行底部间距 */
.stat-row .el-col {
  margin-bottom: 16px;
}

/* 统计卡片 */
.stat-card {
  background: var(--rs-card-bg, #fff);
  border: 1px solid var(--rs-border-light, #eef1f6);
  border-radius: var(--rs-radius-lg, 14px);
  padding: 20px 24px;
  position: relative;
  overflow: hidden;
  box-shadow: var(--rs-shadow-sm, 0 1px 3px rgba(15, 23, 42, 0.06));
  transition: transform 0.24s ease, box-shadow 0.24s ease;
  cursor: default;
}

.stat-card:hover {
  transform: translateY(-3px);
  box-shadow: var(--rs-shadow-md, 0 8px 24px rgba(15, 23, 42, 0.1));
}

/* 统计卡片内容布局 */
.stat-card-inner {
  display: flex;
  align-items: center;
  gap: 16px;
  position: relative;
  z-index: 1;
}

/* 统计图标容器 */
.stat-icon-wrap {
  width: 52px;
  height: 52px;
  border-radius: 12px;
  background: color-mix(in srgb, var(--accent) 12%, transparent);
  color: var(--accent);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.stat-info { flex: 1; }

/* 统计数值 */
.stat-value {
  font-size: 28px;
  font-weight: 700;
  color: var(--rs-text-primary, #303133);
  line-height: 1.2;
}

/* 统计标签 */
.stat-label {
  font-size: 13px;
  color: var(--rs-text-secondary, #909399);
  margin-top: 2px;
}

/* 统计卡片背景大图标 */
/* 卡片右下角柔光球（纯装饰，弱化到不干扰文字） */
.stat-bg-icon {
  position: absolute;
  right: -40px;
  bottom: -46px;
  width: 96px;
  height: 96px;
  border-radius: 50%;
  background: radial-gradient(circle at 30% 30%, color-mix(in srgb, var(--accent) 16%, transparent), transparent 72%);
  opacity: 0.7;
  z-index: 0;
  pointer-events: none;
}

.stat-bg-icon .el-icon {
  display: none;
}

/* 信息卡片 */
.info-card { height: 100%; }

/* 卡片头部 */
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

/* 卡片标题 */
.card-title {
  font-size: 16px;
  font-weight: 600;
  color: var(--rs-text-primary, #303133);
}

/* 系统信息网格布局 */
.info-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}

/* 系统信息项 */
.info-item {
  display: flex;
  flex-direction: column;
  gap: 4px;
  padding: 12px 16px;
  background: var(--rs-main-bg, #f8f9fb);
  border-radius: 8px;
}

/* 信息标签 */
.info-label {
  font-size: 12px;
  color: var(--rs-text-secondary, #909399);
}

/* 信息值 */
.info-value {
  font-size: 14px;
  font-weight: 500;
  color: var(--rs-text-primary, #303133);
}

/* 快捷操作网格布局 */
.quick-links {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
}

/* 快捷操作项 */
.quick-link-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  padding: 16px 12px;
  border-radius: 10px;
  background: var(--rs-main-bg, #f8f9fb);
  color: var(--rs-text-regular, #606266);
  text-decoration: none;
  transition: all 0.3s ease;
  cursor: pointer;
}

.quick-link-item:hover {
  background: linear-gradient(135deg, var(--rs-primary, #667eea) 0%, var(--rs-primary-dark, #764ba2) 100%);
  color: #fff;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.quick-link-item span {
  font-size: 13px;
  font-weight: 500;
}

/* 插件数据统计卡片 */
.module-stat-card {
  background: var(--rs-card-bg, #fff);
  border-radius: 10px;
  padding: 16px;
  display: flex;
  align-items: center;
  gap: 12px;
  box-shadow: 0 1px 3px var(--rs-shadow, rgba(0, 0, 0, 0.08));
  transition: all 0.3s ease;
  margin-bottom: 12px;
}

.module-stat-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px var(--rs-shadow, rgba(0, 0, 0, 0.1));
}

/* 模块图标容器 */
.module-icon {
  width: 48px;
  height: 48px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
}

/* 各模块图标渐变色 */
.module-content .module-icon { background: linear-gradient(135deg, #43a9ff 0%, #00d4ff 100%); }
.module-page .module-icon { background: linear-gradient(135deg, #fee140 0%, #fa709a 100%); }
.module-guestbook .module-icon { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
.module-advert .module-icon { background: linear-gradient(135deg, #ff6b6b 0%, #feca57 100%); }
.module-friendlink .module-icon { background: linear-gradient(135deg, #48dbfb 0%, #0abde3 100%); }
.module-tag .module-icon { background: linear-gradient(135deg, #a29bfe 0%, #6c5ce7 100%); }
.module-wechat .module-icon { background: linear-gradient(135deg, #00b894 0%, #00cec9 100%); }
.module-customapi .module-icon { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
.module-codegen .module-icon { background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%); }
.module-miniapp .module-icon { background: linear-gradient(135deg, #0ba360 0%, #3cba92 100%); }
.module-category .module-icon { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }

.module-info { flex: 1; }

/* 模块名称 */
.module-name {
  font-size: 14px;
  font-weight: 600;
  color: var(--rs-text-primary, #303133);
}

/* 模块数据条数 */
.module-count {
  font-size: 12px;
  color: var(--rs-text-secondary, #909399);
  margin-top: 2px;
}

/* 平板端适配（≤768px） */
@media (max-width: 768px) {
  .welcome-banner {
    padding: 20px;
  }
  .welcome-content h2 {
    font-size: 18px;
  }
  .welcome-decoration {
    display: none;
  }
  .stat-value {
    font-size: 22px;
  }
  .info-grid {
    grid-template-columns: 1fr;
  }
  .quick-links {
    grid-template-columns: repeat(3, 1fr);
  }
}

/* 手机端适配（≤480px） */
@media (max-width: 480px) {
  .quick-links {
    grid-template-columns: repeat(2, 1fr);
  }
  .stat-card {
    padding: 14px 16px;
  }
  .stat-icon-wrap {
    width: 40px;
    height: 40px;
  }
  .stat-value {
    font-size: 20px;
  }
}
</style>
