<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">API规则管理</span>
            <span class="card-desc">管理内容API接口规则，配置字段、查询条件与缓存策略</span>
          </div>
          <el-button type="primary" @click="handleAdd" v-permission="'content-api-rules:add'">
            <el-icon><Plus /></el-icon>新增规则
          </el-button>
        </div>
      </template>

      <!-- 查询区域 -->
      <div class="query-area">
        <el-form :inline="true" :model="queryForm" class="query-form">
          <el-form-item>
            <el-input
              v-model="queryForm.keyword"
              placeholder="搜索规则名称/规则标识"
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

      <!-- 数据表格 -->
      <el-table :data="tableData" style="width: 100%" stripe v-loading="loading">
        <el-table-column prop="id" label="ID" width="70" align="center" />
        <el-table-column prop="name" label="规则名称" min-width="150" show-overflow-tooltip />
        <el-table-column prop="rule_key" label="规则标识" min-width="150" show-overflow-tooltip>
          <template #default="{ row }">
            <el-tag type="info" effect="plain">{{ row.rule_key }}</el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="table_name" label="数据表" width="120" align="center">
          <template #default="{ row }">
            <el-tag effect="plain">{{ row.table_name }}</el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="status" label="状态" width="100" align="center">
          <template #default="{ row }">
            <el-switch
              v-model="row.status"
              :active-value="1"
              :inactive-value="0"
              @change="handleToggleStatus(row)"
              v-permission="'content-api-rules:toggleStatus'"
            />
          </template>
        </el-table-column>
        <el-table-column prop="sort" label="排序" width="80" align="center" />
        <el-table-column prop="update_time" label="更新时间" min-width="170" />
        <el-table-column label="操作" width="200" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleEdit(row)" v-permission="'content-api-rules:edit'">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="warning" size="small" link @click="handleCopy(row)">复制</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)" v-permission="'content-api-rules:delete'">删除</el-button>
          </template>
        </el-table-column>
      </el-table>

      <!-- 分页区域 -->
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

    <!-- 新增/编辑规则弹窗 -->
    <ApiRuleForm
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
import ApiRuleForm from './ApiRuleForm.vue'

/** 规则列表数据 */
const tableData = ref<any[]>([])
/** 数据总条数 */
const total = ref(0)
/** 加载状态 */
const loading = ref(false)

/** 查询表单参数 */
const queryForm = reactive({
  page: 1,
  limit: 10,
  keyword: '',
  status: '' as string | number
})

/** 表单弹窗是否可见 */
const formVisible = ref(false)
/** 当前编辑的规则ID，0表示新增 */
const currentRuleId = ref(0)

/** 加载列表数据 */
const loadData = async () => {
  loading.value = true
  try {
    const res = await request.get('/content/api-rules', {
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

/** 重置查询条件 */
const resetQuery = () => {
  queryForm.keyword = ''
  queryForm.status = ''
  queryForm.page = 1
  loadData()
}

/** 新增规则 */
const handleAdd = () => {
  currentRuleId.value = 0
  formVisible.value = true
}

/** 编辑规则 */
const handleEdit = (row: any) => {
  currentRuleId.value = row.id
  formVisible.value = true
}

/** 切换规则状态 */
const handleToggleStatus = async (row: any) => {
  try {
    await request.post(`/content/api-rules/toggleStatus/${row.id}`)
    ElMessage.success('状态切换成功')
  } catch (error) {
    // 切换失败时恢复原状态
    row.status = row.status === 1 ? 0 : 1
    console.error(error)
  }
}

/** 复制规则 */
const handleCopy = async (row: any) => {
  try {
    await ElMessageBox.confirm(`确定要复制规则「${row.name}」吗？`, '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/content/api-rules/copy/${row.id}`)
    ElMessage.success('复制成功')
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

/** 删除规则 */
const handleDelete = async (row: any) => {
  try {
    await ElMessageBox.confirm(`确定要删除规则「${row.name}」吗？删除后不可恢复。`, '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/content/api-rules/delete/${row.id}`)
    ElMessage.success('删除成功')
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

/** 页面挂载时加载数据 */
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
</style>
