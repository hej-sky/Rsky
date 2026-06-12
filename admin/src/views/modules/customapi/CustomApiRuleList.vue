<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">万能API接口管理</span>
            <span class="card-desc">自定义SQL查询接口，通过配置SQL模板动态返回数据库数据</span>
          </div>
          <el-button type="primary" @click="handleAdd" v-permission="'custom-api-rule:add'">
            <el-icon><Plus /></el-icon>新增接口
          </el-button>
        </div>
      </template>

      <div class="query-area">
        <el-form :inline="true" :model="queryForm" class="query-form">
          <el-form-item>
            <el-input
              v-model="queryForm.keyword"
              placeholder="搜索接口名称/标识"
              clearable
              :prefix-icon="Search"
              style="width: 240px"
              @keyup.enter="loadData"
            />
          </el-form-item>
          <el-form-item>
            <el-select v-model="queryForm.status" placeholder="状态" clearable style="width: 110px">
              <el-option label="全部" :value="''" />
              <el-option label="启用" :value="1" />
              <el-option label="禁用" :value="0" />
            </el-select>
          </el-form-item>
          <el-form-item>
            <el-button type="primary" @click="loadData">搜索</el-button>
            <el-button @click="resetQuery">重置</el-button>
          </el-form-item>
        </el-form>
      </div>

      <el-table :data="tableData" style="width: 100%" stripe v-loading="loading">
        <el-table-column prop="id" label="ID" width="70" align="center" />
        <el-table-column prop="name" label="接口名称" min-width="150" show-overflow-tooltip />
        <el-table-column prop="rule_key" label="接口标识" min-width="150" show-overflow-tooltip>
          <template #default="{ row }">
            <el-tag type="info" effect="plain">{{ row.rule_key }}</el-tag>
          </template>
        </el-table-column>
        <el-table-column label="API地址" min-width="220" show-overflow-tooltip>
          <template #default="{ row }">
            <code class="api-url">/api/v1/custom-api/{{ row.rule_key }}</code>
          </template>
        </el-table-column>
        <el-table-column prop="max_rows" label="最大行数" width="100" align="center" />
        <el-table-column prop="cache_enabled" label="缓存" width="80" align="center">
          <template #default="{ row }">
            <el-tag :type="row.cache_enabled ? 'success' : 'info'" size="small">
              {{ row.cache_enabled ? '开' : '关' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="status" label="状态" width="100" align="center">
          <template #default="{ row }">
            <el-switch
              v-model="row.status"
              :active-value="1"
              :inactive-value="0"
              @change="handleToggleStatus(row)"
              v-permission="'custom-api-rule:toggleStatus'"
            />
          </template>
        </el-table-column>
        <el-table-column prop="sort" label="排序" width="80" align="center" />
        <el-table-column prop="update_time" label="更新时间" min-width="170" />
        <el-table-column label="操作" width="240" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleEdit(row)" v-permission="'custom-api-rule:edit'">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="success" size="small" link @click="handleCopy(row)">复制</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)" v-permission="'custom-api-rule:delete'">删除</el-button>
          </template>
        </el-table-column>
      </el-table>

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

    <CustomApiRuleForm
      v-model:visible="formVisible"
      :rule-id="currentRuleId"
      @success="loadData"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import { Plus, Search } from '@element-plus/icons-vue'
import request from '@/utils/request'
import CustomApiRuleForm from './CustomApiRuleForm.vue'

const tableData = ref<any[]>([])
const total = ref(0)
const loading = ref(false)

const queryForm = reactive({
  page: 1,
  limit: 10,
  keyword: '',
  status: '' as string | number
})

const formVisible = ref(false)
const currentRuleId = ref(0)

const loadData = async () => {
  loading.value = true
  try {
    const res = await request.get('/custom-api-rule/list', {
      params: {
        page: queryForm.page,
        limit: queryForm.limit,
        keyword: queryForm.keyword,
        status: queryForm.status
      }
    })
    tableData.value = res.data.list || []
    total.value = res.data.total || 0
  } catch (error) {
    console.error(error)
  } finally {
    loading.value = false
  }
}

const resetQuery = () => {
  queryForm.keyword = ''
  queryForm.status = ''
  queryForm.page = 1
  loadData()
}

const handleAdd = () => {
  currentRuleId.value = 0
  formVisible.value = true
}

const handleEdit = (row: any) => {
  currentRuleId.value = row.id
  formVisible.value = true
}

const handleToggleStatus = async (row: any) => {
  try {
    await request.post(`/custom-api-rule/toggleStatus/${row.id}`)
    ElMessage.success('状态切换成功')
  } catch (error) {
    row.status = row.status === 1 ? 0 : 1
    console.error(error)
  }
}

const handleCopy = async (row: any) => {
  try {
    await ElMessageBox.confirm(`确定要复制接口「${row.name}」吗？`, '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/custom-api-rule/copy/${row.id}`)
    ElMessage.success('复制成功')
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

const handleDelete = async (row: any) => {
  try {
    await ElMessageBox.confirm(`确定要删除接口「${row.name}」吗？删除后不可恢复。`, '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/custom-api-rule/delete/${row.id}`)
    ElMessage.success('删除成功')
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

onMounted(() => {
  loadData()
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

.api-url {
  font-size: 12px;
  color: #409eff;
  background: #ecf5ff;
  padding: 2px 6px;
  border-radius: 4px;
}
</style>
