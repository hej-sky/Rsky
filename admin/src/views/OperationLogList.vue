<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">操作日志</span>
            <span class="card-desc">记录后台管理人员的所有操作</span>
          </div>
          <el-button type="danger" @click="handleClean" v-permission="'operation-log:clean'">
            <el-icon><Delete /></el-icon>清理日志
          </el-button>
        </div>
      </template>

      <!-- 统计信息 -->
      <div class="stats-area">
        <el-row :gutter="20">
          <el-col :span="4">
            <div class="stat-card">
              <div class="stat-label">总日志数</div>
              <div class="stat-value">{{ stats.total || 0 }}</div>
            </div>
          </el-col>
          <el-col :span="5">
            <div class="stat-card">
              <div class="stat-label">今日操作</div>
              <div class="stat-value">{{ stats.today || 0 }}</div>
            </div>
          </el-col>
          <el-col :span="5">
            <div class="stat-card">
              <div class="stat-label">昨日操作</div>
              <div class="stat-value">{{ stats.yesterday || 0 }}</div>
            </div>
          </el-col>
          <el-col :span="5">
            <div class="stat-card success">
              <div class="stat-label">成功操作</div>
              <div class="stat-value">{{ stats.success || 0 }}</div>
            </div>
          </el-col>
          <el-col :span="5">
            <div class="stat-card danger">
              <div class="stat-label">失败操作</div>
              <div class="stat-value">{{ stats.failed || 0 }}</div>
            </div>
          </el-col>
        </el-row>
      </div>

      <!-- 查询区域 -->
      <div class="query-area">
        <el-form :inline="true" :model="queryForm" class="query-form">
          <el-form-item label="操作人">
            <el-input v-model="queryForm.admin_name" placeholder="搜索操作人" clearable style="width: 150px" />
          </el-form-item>
          <el-form-item label="操作类型">
            <el-select v-model="queryForm.operation_type" placeholder="全部" clearable style="width: 120px">
              <el-option v-for="(label, key) in operationTypes" :key="key" :label="label" :value="key" />
            </el-select>
          </el-form-item>
          <el-form-item label="模块">
            <el-select v-model="queryForm.module" placeholder="全部" clearable style="width: 120px">
              <el-option v-for="module in modules" :key="module" :label="module" :value="module" />
            </el-select>
          </el-form-item>
          <el-form-item label="状态">
            <el-select v-model="queryForm.status" placeholder="全部" clearable style="width: 100px">
              <el-option label="成功" :value="1" />
              <el-option label="失败" :value="0" />
            </el-select>
          </el-form-item>
          <el-form-item label="操作时间">
            <el-date-picker
              v-model="dateRange"
              type="daterange"
              range-separator="至"
              start-placeholder="开始日期"
              end-placeholder="结束日期"
              value-format="YYYY-MM-DD"
              style="width: 240px"
            />
          </el-form-item>
          <el-form-item>
            <el-button type="primary" @click="loadData">搜索</el-button>
            <el-button @click="resetQuery">重置</el-button>
          </el-form-item>
        </el-form>
      </div>

      <!-- 表格 -->
      <el-table :data="tableData" style="width: 100%" stripe v-loading="loading">
        <el-table-column prop="id" label="ID" width="80" align="center" />
        <el-table-column prop="admin_name" label="操作人" width="120" />
        <el-table-column prop="operation_type_text" label="操作类型" width="100" align="center">
          <template #default="{ row }">
            <el-tag :type="getOperationTypeTagType(row.operation_type)" effect="dark" round size="small">
              {{ row.operation_type_text }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="module" label="模块" width="120" />
        <el-table-column prop="action" label="动作" width="120" />
        <el-table-column prop="request_url" label="请求URL" min-width="250" show-overflow-tooltip />
        <el-table-column prop="ip" label="IP地址" width="140" />
        <el-table-column prop="status_text" label="状态" width="80" align="center">
          <template #default="{ row }">
            <el-tag :type="row.status === 1 ? 'success' : 'danger'" effect="dark" round size="small">
              {{ row.status_text }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="create_time" label="操作时间" width="180" />
        <el-table-column label="操作" width="100" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleDetail(row)">详情</el-button>
          </template>
        </el-table-column>
      </el-table>

      <!-- 分页 -->
      <div class="pagination-area">
        <el-pagination
          v-model:current-page="queryForm.page"
          v-model:page-size="queryForm.limit"
          :total="total"
          layout="total, sizes, prev, pager, next, jumper"
          :page-sizes="[10, 20, 50, 100]"
          @current-change="loadData"
          @size-change="loadData"
          background
        />
      </div>
    </el-card>

    <!-- 详情对话框 -->
    <el-dialog v-model="detailDialogVisible" title="日志详情" width="700px" destroy-on-close>
      <div class="detail-info" v-if="detailRow">
        <el-descriptions :column="2" border>
          <el-descriptions-item label="日志ID">{{ detailRow.id }}</el-descriptions-item>
          <el-descriptions-item label="操作人">{{ detailRow.admin_name }}</el-descriptions-item>
          <el-descriptions-item label="操作类型">{{ detailRow.operation_type_text }}</el-descriptions-item>
          <el-descriptions-item label="模块">{{ detailRow.module }}</el-descriptions-item>
          <el-descriptions-item label="动作">{{ detailRow.action }}</el-descriptions-item>
          <el-descriptions-item label="状态">
            <el-tag :type="detailRow.status === 1 ? 'success' : 'danger'" effect="dark" round size="small">
              {{ detailRow.status_text }}
            </el-tag>
          </el-descriptions-item>
          <el-descriptions-item label="请求URL" :span="2">{{ detailRow.request_url }}</el-descriptions-item>
          <el-descriptions-item label="请求方法">{{ detailRow.request_method }}</el-descriptions-item>
          <el-descriptions-item label="IP地址">{{ detailRow.ip }}</el-descriptions-item>
          <el-descriptions-item label="操作时间" :span="2">{{ detailRow.create_time }}</el-descriptions-item>
          <el-descriptions-item label="用户代理" :span="2">{{ detailRow.user_agent || '-' }}</el-descriptions-item>
          <el-descriptions-item label="错误信息" :span="2" v-if="detailRow.error_message">
            <span class="error-message">{{ detailRow.error_message }}</span>
          </el-descriptions-item>
        </el-descriptions>

        <div v-if="detailRow.request_data" class="request-data-section">
          <h4>请求数据</h4>
          <pre class="request-data">{{ formatJson(detailRow.request_data) }}</pre>
        </div>
      </div>
      <template #footer>
        <el-button @click="detailDialogVisible = false">关闭</el-button>
      </template>
    </el-dialog>

    <!-- 清理日志对话框 -->
    <el-dialog v-model="cleanDialogVisible" title="清理日志" width="400px" destroy-on-close>
      <el-form :model="cleanForm" label-width="100px">
        <el-form-item label="保留天数">
          <el-input-number v-model="cleanForm.days" :min="1" :max="365" style="width: 100%" />
          <div class="form-tip">将删除 {{ cleanForm.days }} 天前的日志记录</div>
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="cleanDialogVisible = false">取消</el-button>
        <el-button type="danger" @click="submitClean" :loading="cleanLoading">确定清理</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import { Delete } from '@element-plus/icons-vue'
import request from '@/utils/request'

const tableData = ref<any[]>([])
const total = ref(0)
const loading = ref(false)
const dateRange = ref<[string, string] | null>(null)

const queryForm = reactive({
  page: 1,
  limit: 20,
  admin_name: '',
  operation_type: '',
  module: '',
  status: null as number | null,
  start_time: '',
  end_time: ''
})

const stats = ref({
  total: 0,
  today: 0,
  yesterday: 0,
  success: 0,
  failed: 0
})

const operationTypes = ref<Record<string, string>>({})
const modules = ref<string[]>([])

const detailDialogVisible = ref(false)
const detailRow = ref<any>(null)

const cleanDialogVisible = ref(false)
const cleanLoading = ref(false)
const cleanForm = reactive({
  days: 30
})

// 加载数据
const loadData = async () => {
  loading.value = true
  try {
    // 处理日期范围
    if (dateRange.value) {
      queryForm.start_time = dateRange.value[0]
      queryForm.end_time = dateRange.value[1]
    } else {
      queryForm.start_time = ''
      queryForm.end_time = ''
    }

    const res = await request.get('/operation-log/list', { params: queryForm })
    tableData.value = res.data.list || []
    total.value = res.data.total || 0
  } catch (error) {
    console.error(error)
  } finally {
    loading.value = false
  }
}

// 加载统计信息
const loadStats = async () => {
  try {
    const res = await request.get('/operation-log/stats')
    stats.value = res.data || {}
  } catch (error) {
    console.error(error)
  }
}

// 加载操作类型
const loadOperationTypes = async () => {
  try {
    const res = await request.get('/operation-log/operationTypes')
    operationTypes.value = res.data || {}
  } catch (error) {
    console.error(error)
  }
}

// 加载模块列表
const loadModules = async () => {
  try {
    const res = await request.get('/operation-log/modules')
    modules.value = res.data || []
  } catch (error) {
    console.error(error)
  }
}

// 重置查询
const resetQuery = () => {
  queryForm.admin_name = ''
  queryForm.operation_type = ''
  queryForm.module = ''
  queryForm.status = null
  dateRange.value = null
  queryForm.page = 1
  loadData()
}

// 查看详情
const handleDetail = async (row: any) => {
  try {
    const res = await request.get(`/operation-log/detail/${row.id}`)
    detailRow.value = res.data
    detailDialogVisible.value = true
  } catch (error) {
    console.error(error)
  }
}

// 清理日志
const handleClean = () => {
  cleanForm.days = 30
  cleanDialogVisible.value = true
}

const submitClean = async () => {
  try {
    await ElMessageBox.confirm(
      `确定要删除 ${cleanForm.days} 天前的日志吗？此操作不可恢复！`,
      '确认清理',
      {
        confirmButtonText: '确定',
        cancelButtonText: '取消',
        type: 'warning'
      }
    )

    cleanLoading.value = true
    const res = await request.post('/operation-log/clean', { days: cleanForm.days })
    ElMessage.success(res.message || '清理成功')
    cleanDialogVisible.value = false
    loadData()
    loadStats()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  } finally {
    cleanLoading.value = false
  }
}

// 获取操作类型标签类型
const getOperationTypeTagType = (type: string): 'success' | 'primary' | 'warning' | 'info' | 'danger' => {
  const typeMap: Record<string, 'success' | 'primary' | 'warning' | 'info' | 'danger'> = {
    login: 'primary',
    logout: 'info',
    add: 'success',
    edit: 'warning',
    delete: 'danger',
    config: 'info',
    other: 'info'
  }
  return typeMap[type] || 'info'
}

// 格式化 JSON
const formatJson = (str: string): string => {
  try {
    const obj = JSON.parse(str)
    return JSON.stringify(obj, null, 2)
  } catch {
    return str
  }
}

onMounted(() => {
  loadData()
  loadStats()
  loadOperationTypes()
  loadModules()
})
</script>

<style scoped>
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.card-title-area {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.card-title {
  font-size: 16px;
  font-weight: 600;
  color: #303133;
}

.card-desc {
  font-size: 12px;
  color: #909399;
}

.stats-area {
  margin-bottom: 20px;
  padding: 16px;
  background: #f8f9fb;
  border-radius: 8px;
}

.stat-card {
  padding: 16px;
  background: #fff;
  border-radius: 6px;
  text-align: center;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.stat-card.success {
  background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
}

.stat-card.danger {
  background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
}

.stat-label {
  font-size: 13px;
  color: #909399;
  margin-bottom: 8px;
}

.stat-value {
  font-size: 24px;
  font-weight: 600;
  color: #303133;
}

.query-area {
  margin-bottom: 16px;
  padding: 16px;
  background: #f8f9fb;
  border-radius: 8px;
}

.query-form {
  margin-bottom: 0;
}

.query-form :deep(.el-form-item) {
  margin-bottom: 0;
}

.pagination-area {
  display: flex;
  justify-content: flex-end;
  margin-top: 20px;
}

.detail-info {
  padding: 0 8px;
}

.request-data-section {
  margin-top: 20px;
}

.request-data-section h4 {
  margin: 0 0 12px 0;
  font-size: 14px;
  color: #303133;
}

.request-data {
  background: #f5f7fa;
  border: 1px solid #e4e7ed;
  border-radius: 4px;
  padding: 12px;
  font-family: 'Courier New', monospace;
  font-size: 13px;
  line-height: 1.6;
  max-height: 300px;
  overflow-y: auto;
  white-space: pre-wrap;
  word-break: break-all;
}

.error-message {
  color: #f56c6c;
  font-weight: 500;
}

.form-tip {
  margin-top: 8px;
  font-size: 12px;
  color: #909399;
}
</style>
