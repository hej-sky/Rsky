<template>
  <div class="route-test-container">
    <h1>🧪 自动路由测试页面</h1>
    <p class="subtitle">此页面用于验证自动路由系统是否正常工作</p>
    
    <div class="test-section">
      <h2>📊 路由信息</h2>
      <div class="info-card">
        <div class="info-item">
          <label>当前路径:</label>
          <code>{{ currentRoute.path }}</code>
        </div>
        <div class="info-item">
          <label>路由名称:</label>
          <code>{{ currentRoute.name }}</code>
        </div>
        <div class="info-item">
          <label>完整路径:</label>
          <code>{{ currentRoute.fullPath }}</code>
        </div>
        <div class="info-item">
          <label>路由元数据:</label>
          <pre>{{ JSON.stringify(currentRoute.meta, null, 2) }}</pre>
        </div>
      </div>
    </div>
    
    <div class="test-section">
      <h2>🔗 自动生成的路由列表</h2>
      <div class="route-list">
        <div v-for="(route, index) in availableRoutes" :key="index" class="route-item">
          <router-link :to="route.path" class="route-link">
            <span class="route-path">{{ route.path }}</span>
            <span class="route-name">{{ route.name }}</span>
            <span v-if="route.module" class="route-module">{{ route.module }}</span>
          </router-link>
        </div>
      </div>
    </div>
    
    <div class="test-section">
      <h2>🧪 测试功能</h2>
      <div class="test-actions">
        <button @click="testNavigation('/')" class="btn">
          导航到首页
        </button>
        <button @click="testNavigation('/login')" class="btn">
          导航到登录
        </button>
        <button @click="testNavigation('/module/content/content-list')" class="btn">
          导航到内容列表
        </button>
        <button @click="testNavigation('/non-existent-page')" class="btn btn-danger">
          测试 404 页面
        </button>
      </div>
    </div>
    
    <div class="test-section">
      <h2>📋 测试检查清单</h2>
      <ul class="checklist">
        <li>✅ 页面是否成功加载？</li>
        <li>✅ 路由信息是否正确显示？</li>
        <li>✅ 自动生成的路由列表是否正确？</li>
        <li>✅ 点击路由链接是否正常跳转？</li>
        <li>✅ 浏览器控制台是否有详细日志输出？</li>
      </ul>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()

const currentRoute = computed(() => route)

const availableRoutes = computed(() => {
  const allRoutes = router.getRoutes()
  return allRoutes
    .filter(r => r.name && r.name !== 'NotFound')
    .map(r => ({
      path: r.path,
      name: r.name as string,
      module: (r.meta as any)?.module
    }))
})

function testNavigation(path: string) {
  console.log('[RouteTest] 测试导航到:', path)
  router.push(path)
}
</script>

<style scoped>
.route-test-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

h1 {
  color: #2c3e50;
  margin-bottom: 10px;
}

.subtitle {
  color: #7f8c8d;
  margin-bottom: 30px;
}

.test-section {
  margin-bottom: 30px;
  padding: 20px;
  background: #f8f9fa;
  border-radius: 8px;
}

.test-section h2 {
  margin-top: 0;
  color: #34495e;
}

.info-card {
  background: white;
  padding: 15px;
  border-radius: 6px;
}

.info-item {
  margin-bottom: 10px;
}

.info-item label {
  font-weight: bold;
  margin-right: 10px;
}

.info-item code,
.info-item pre {
  background: #ecf0f1;
  padding: 5px 10px;
  border-radius: 4px;
  font-family: monospace;
}

.route-list {
  display: grid;
  gap: 10px;
}

.route-item {
  background: white;
  padding: 10px;
  border-radius: 6px;
}

.route-link {
  display: flex;
  align-items: center;
  gap: 10px;
  text-decoration: none;
  color: #2c3e50;
  transition: background 0.2s;
  padding: 5px;
  border-radius: 4px;
}

.route-link:hover {
  background: #ecf0f1;
}

.route-path {
  font-family: monospace;
  color: #3498db;
  min-width: 300px;
}

.route-name {
  font-weight: bold;
}

.route-module {
  background: #e74c3c;
  color: white;
  padding: 2px 8px;
  border-radius: 4px;
  font-size: 12px;
}

.test-actions {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
}

.btn {
  padding: 10px 20px;
  border: none;
  border-radius: 6px;
  background: #3498db;
  color: white;
  cursor: pointer;
  transition: background 0.2s;
}

.btn:hover {
  background: #2980b9;
}

.btn-danger {
  background: #e74c3c;
}

.btn-danger:hover {
  background: #c0392b;
}

.checklist {
  list-style: none;
  padding: 0;
}

.checklist li {
  padding: 8px 0;
  border-bottom: 1px solid #ecf0f1;
}

.checklist li:last-child {
  border-bottom: none;
}
</style>
