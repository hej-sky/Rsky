<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">页面列表</span>
            <span class="card-desc">管理小程序中展示的页面，支持原生页和 H5 webview 页</span>
          </div>
          <el-button type="primary" @click="handleAdd" v-permission="'miniapp-page:add'">新增页面</el-button>
        </div>
      </template>

      <!-- 搜索栏 -->
      <el-form inline class="query-form" :model="queryForm">
        <el-form-item label="关键词">
          <el-input v-model="queryForm.keyword" placeholder="搜索标题" clearable :prefix-icon="Search" @keyup.enter="handleSearch" />
        </el-form-item>
        <el-form-item label="状态">
          <el-select v-model="queryForm.status" placeholder="全部" clearable style="width: 120px;">
            <el-option label="启用" :value="1" />
            <el-option label="禁用" :value="0" />
          </el-select>
        </el-form-item>
        <el-form-item>
          <el-button type="primary" @click="handleSearch">搜索</el-button>
          <el-button @click="handleResetSearch">重置</el-button>
        </el-form-item>
      </el-form>

      <!-- 批量操作 -->
      <div class="batch-actions" v-if="selectedIds.length > 0">
        <el-button type="danger" @click="handleBatchDelete" v-permission="'miniapp-page:batchDelete'">批量删除（{{ selectedIds.length }}）</el-button>
      </div>

      <!-- 表格 -->
      <el-table :data="tableData" border stripe @selection-change="handleSelectionChange" v-loading="loading">
        <el-table-column type="selection" width="50" />
        <el-table-column prop="id" label="ID" width="70" />
        <el-table-column prop="title" label="标题" min-width="150" />
        <el-table-column prop="icon" label="图标" width="80">
          <template #default="{ row }">
            <el-image v-if="row.icon" :src="row.icon" style="width: 36px; height: 36px;" fit="cover" />
            <span v-else>-</span>
          </template>
        </el-table-column>
        <el-table-column prop="webview_type" label="H5来源" width="100">
          <template #default="{ row }">
            <el-tag v-if="row.webview_type" :type="webviewTypeTag(row.webview_type)" size="small">
              {{ webviewTypeText(row.webview_type) }}
            </el-tag>
            <el-tag v-else type="info" size="small">原生页</el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="webview_url_cached" label="webview URL" min-width="200" show-overflow-tooltip />
        <el-table-column prop="sort" label="排序" width="70" />
        <el-table-column prop="status" label="状态" width="80">
          <template #default="{ row }">
            <el-switch :model-value="row.status === 1" @change="(val) => handleUpdateStatus(row, Boolean(val))" v-permission="'miniapp-page:updateStatus'" />
          </template>
        </el-table-column>
        <el-table-column label="操作" width="180" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" link size="small" @click="handleEdit(row)" v-permission="'miniapp-page:edit'">编辑</el-button>
            <el-button type="danger" link size="small" @click="handleDelete(row)" v-permission="'miniapp-page:delete'">删除</el-button>
          </template>
        </el-table-column>
      </el-table>

      <!-- 分页 -->
      <div class="pagination-wrapper">
        <el-pagination
          v-model:current-page="queryForm.page"
          v-model:page-size="queryForm.limit"
          :total="total"
          :page-sizes="[10, 20, 50]"
          layout="total, sizes, prev, pager, next, jumper"
          @size-change="loadData"
          @current-change="loadData"
        />
      </div>
    </el-card>

    <!-- 新增/编辑弹窗 -->
    <MiniappPageConfig
      v-if="configVisible"
      :visible="configVisible"
      :edit-data="editData"
      @close="configVisible = false"
      @saved="handleSaved"
    />
  </div>
</template>

<script setup lang="ts">
/**
 * 小程序页面列表
 *
 * 展示所有小程序页面配置，支持搜索、分页、状态切换、批量删除
 */
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import { Search } from '@element-plus/icons-vue'
import request from '@/utils/request'
import MiniappPageConfig from './MiniappPageConfig.vue'

const loading = ref(false)
const tableData = ref([])
const total = ref(0)
const selectedIds = ref<number[]>([])
const configVisible = ref(false)
const editData = ref(null)

const queryForm = reactive({
  keyword: '',
  status: undefined as number | undefined,
  page: 1,
  limit: 10
})

// 加载数据
async function loadData() {
  loading.value = true
  try {
    const params: any = { ...queryForm }
    if (params.status === undefined) delete params.status
    const res = await request.get('/miniapppage/list', { params })
    tableData.value = res.data?.list || []
    total.value = res.data?.total || 0
  } catch (e) {
    console.error('加载页面列表失败', e)
  } finally {
    loading.value = false
  }
}

// 搜索
function handleSearch() {
  queryForm.page = 1
  loadData()
}

// 重置搜索
function handleResetSearch() {
  queryForm.keyword = ''
  queryForm.status = undefined
  queryForm.page = 1
  loadData()
}

// 选择变更
function handleSelectionChange(rows: any[]) {
  selectedIds.value = rows.map(r => r.id)
}

// 新增
function handleAdd() {
  editData.value = null
  configVisible.value = true
}

// 编辑
function handleEdit(row: any) {
  editData.value = { ...row }
  configVisible.value = true
}

// 保存回调
function handleSaved() {
  configVisible.value = false
  loadData()
}

// 状态切换
async function handleUpdateStatus(row: any, val: boolean) {
  try {
    await request.post(`/miniapppage/updateStatus/${row.id}`, { status: val ? 1 : 0 })
    ElMessage.success('状态更新成功')
    loadData()
  } catch (e) {
    console.error('状态更新失败', e)
  }
}

// 删除
async function handleDelete(row: any) {
  try {
    await ElMessageBox.confirm('确定删除该页面？', '提示', { type: 'warning' })
    await request.post(`/miniapppage/delete/${row.id}`)
    ElMessage.success('删除成功')
    loadData()
  } catch (e) { /* 取消 */ }
}

// 批量删除
async function handleBatchDelete() {
  try {
    await ElMessageBox.confirm(`确定删除选中的 ${selectedIds.value.length} 个页面？`, '提示', { type: 'warning' })
    await request.post('/miniapppage/batchDelete', { ids: selectedIds.value })
    ElMessage.success('批量删除成功')
    loadData()
  } catch (e) { /* 取消 */ }
}

// webview 类型文本
function webviewTypeText(type: string) {
  const map: Record<string, string> = { page: '单页', content: '内容', custom: '自定义' }
  return map[type] || type
}

// webview 类型标签颜色
function webviewTypeTag(type: string): 'success' | 'primary' | 'warning' | 'info' | 'danger' {
  const map: Record<string, 'success' | 'primary' | 'warning' | 'info' | 'danger'> = { page: 'primary', content: 'success', custom: 'warning' }
  return map[type] || 'info'
}

onMounted(() => {
  loadData()
})
</script>

<style scoped>
.page { padding: 20px; }
.card-header { display: flex; justify-content: space-between; align-items: center; }
.card-title-area { display: flex; flex-direction: column; gap: 4px; }
.card-title { font-size: 16px; font-weight: 600; }
.card-desc { font-size: 12px; color: #909399; }
.query-form { margin-bottom: 16px; }
.batch-actions { margin-bottom: 12px; }
.pagination-wrapper { margin-top: 16px; display: flex; justify-content: flex-end; }
</style>
