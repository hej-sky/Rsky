<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <span class="card-title">系统诊断工具</span>
        </div>
      </template>

      <div class="diagnostic-container">
        <el-button type="primary" @click="runDiagnostics" :loading="loading">
          <el-icon><Refresh /></el-icon>
          运行诊断
        </el-button>

        <div v-if="results" class="results-container">
          <el-divider>诊断结果</el-divider>

          <div v-if="results.database" class="result-section">
            <h4>📊 数据库状态</h4>
            <el-descriptions :column="2" border>
              <el-descriptions-item label="数据库名称">
                {{ results.database }}
              </el-descriptions-item>
            </el-descriptions>
          </div>

          <div v-if="results.tables" class="result-section">
            <h4>📋 数据表检查</h4>
            <el-table :data="tableData" stripe>
              <el-table-column prop="name" label="表名" width="180" />
              <el-table-column prop="status" label="状态" width="100" align="center">
                <template #default="{ row }">
                  <el-tag :type="row.exists ? 'success' : 'danger'" size="small">
                    {{ row.exists ? '存在' : '不存在' }}
                  </el-tag>
                </template>
              </el-table-column>
              <el-table-column prop="count" label="记录数" width="100" align="center" />
              <el-table-column prop="error" label="错误信息">
                <template #default="{ row }">
                  <span v-if="row.error" class="error-text">{{ row.error }}</span>
                </template>
              </el-table-column>
            </el-table>
          </div>

          <div v-if="results.wechatConfig" class="result-section">
            <h4>⚙️ 微信配置状态</h4>
            <el-descriptions :column="2" border>
              <el-descriptions-item label="微信服务启用">
                <el-tag :type="results.wechatConfig.enabled ? 'success' : 'info'" size="small">
                  {{ results.wechatConfig.enabled ? '是' : '否' }}
                </el-tag>
              </el-descriptions-item>
              <el-descriptions-item label="AppID配置">
                <el-tag :type="results.wechatConfig.appid ? 'success' : 'warning'" size="small">
                  {{ results.wechatConfig.appid ? '已配置' : '未配置' }}
                </el-tag>
              </el-descriptions-item>
            </el-descriptions>
          </div>

          <div class="result-section">
            <h4>🔧 快速修复建议</h4>
            <el-alert
              v-if="!allTablesExist"
              title="缺少必要的数据库表"
              type="warning"
              :description="fixInstructions"
              show-icon
              :closable="false"
            >
              <template #default>
                <p>检测到缺少微信相关的数据库表。请执行以下操作：</p>
                <ol>
                  <li>检查是否已安装微信模块</li>
                  <li>手动执行安装 SQL：<code>backend/modules/wechat/backend/sql/install.sql</code></li>
                  <li>或者在后台管理界面找到模块管理，重新安装微信模块</li>
                </ol>
              </template>
            </el-alert>

            <el-alert
              v-else
              title="数据库表检查通过"
              type="success"
              description="所有必要的数据库表都已存在"
              show-icon
              :closable="false"
            />
          </div>
        </div>
      </div>
    </el-card>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { Refresh } from '@element-plus/icons-vue'
import { ElMessage } from 'element-plus'
import request from '@/utils/request'

const loading = ref(false)
const results = ref<any>(null)

const tableData = computed(() => {
  if (!results.value?.tables) return []
  return Object.entries(results.value.tables).map(([name, data]: [string, any]) => ({
    name,
    exists: data.exists,
    count: data.count,
    error: data.error || ''
  }))
})

const allTablesExist = computed(() => {
  if (!results.value?.tables) return false
  return Object.values(results.value.tables).every((table: any) => table.exists)
})

const fixInstructions = computed(() => {
  const missingTables = tableData.value
    .filter(t => !t.exists)
    .map(t => t.name)
    .join(', ')
  return `缺少以下表：${missingTables}`
})

const runDiagnostics = async () => {
  loading.value = true
  try {
    const [dbCheck, config] = await Promise.all([
      request.get('/wechat/check-database'),
      request.get('/wechat/config')
    ])

    results.value = {
      database: dbCheck.data?.database,
      tables: dbCheck.data?.tables,
      wechatConfig: config.data
    }

    ElMessage.success('诊断完成')
  } catch (error: any) {
    console.error('诊断失败:', error)
    ElMessage.error('诊断失败：' + (error.message || '请检查网络连接'))
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  runDiagnostics()
})
</script>

<style scoped>
.diagnostic-container {
  padding: 20px;
}

.results-container {
  margin-top: 30px;
}

.result-section {
  margin-bottom: 30px;
}

.result-section h4 {
  margin-bottom: 15px;
  color: #409eff;
  font-size: 16px;
}

.error-text {
  color: #f56c6c;
  font-size: 12px;
}

ol {
  margin: 10px 0;
  padding-left: 20px;
}

ol li {
  margin: 5px 0;
  color: #606266;
}

code {
  background: #f5f7fa;
  padding: 2px 6px;
  border-radius: 4px;
  font-family: Consolas, Monaco, 'Andale Mono', monospace;
  color: #409eff;
}
</style>
