<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">会员组管理</span>
            <span class="card-desc">管理会员组、等级和价格配置</span>
          </div>
          <el-button type="primary" @click="handleAdd" v-permission="'user-group:add'">
            <el-icon><Plus /></el-icon>新增会员组
          </el-button>
        </div>
      </template>
      <div class="query-area">
        <el-form :inline="true" :model="queryForm" class="query-form">
          <el-form-item>
            <el-input v-model="queryForm.keyword" placeholder="搜索会员组名称或描述" clearable :prefix-icon="Search" style="width: 240px" />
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
      <div v-if="selectedRows.length > 0" class="batch-action-bar">
        <span class="batch-tip">已选择 {{ selectedRows.length }} 项</span>
        <el-button type="danger" size="small" @click="handleBatchDelete" v-permission="'user-group:batchDelete'">批量删除</el-button>
        <el-button size="small" @click="clearSelection">取消选择</el-button>
      </div>
      <el-table :data="tableData" style="width: 100%" stripe @selection-change="handleSelectionChange">
        <el-table-column type="selection" width="50" align="center" />
        <el-table-column prop="id" label="ID" width="70" align="center" />
        <el-table-column prop="name" label="会员组名称" min-width="150" />
        <el-table-column label="等级" width="100" align="center">
          <template #default="{ row }">
            <el-tag :type="getLevelTagType(row.level)" effect="dark" round>
              {{ row.level_text || '等级' + row.level }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="price_format" label="价格" width="100" align="center" />
        <el-table-column label="有效期" width="120" align="center">
          <template #default="{ row }">
            {{ row.duration_text || (row.duration_days > 0 ? row.duration_days + '天' : '永久') }}
          </template>
        </el-table-column>
        <el-table-column prop="description" label="描述" min-width="200" show-overflow-tooltip />
        <el-table-column label="用户数" width="90" align="center">
          <template #default="{ row }">
            <el-tag type="info" effect="plain" round>{{ row.user_count || 0 }}</el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="sort" label="排序" width="80" align="center" />
        <el-table-column label="状态" width="90" align="center">
          <template #default="{ row }">
            <el-tag :type="row.status === 1 ? 'success' : 'info'" effect="dark" round>
              {{ row.status_text }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column label="操作" width="200" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleEdit(row)" v-permission="'user-group:edit'">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button :type="row.status === 1 ? 'warning' : 'success'" size="small" link @click="handleToggleStatus(row)" v-permission="'user-group:updateStatus'">
              {{ row.status === 1 ? '禁用' : '启用' }}
            </el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)" v-permission="'user-group:delete'">删除</el-button>
          </template>
        </el-table-column>
      </el-table>
      <div class="pagination-area">
        <el-pagination
          v-model:current-page="queryForm.page"
          v-model:page-size="queryForm.limit"
          :total="total"
          layout="total, sizes, prev, pager, next, jumper"
          :page-sizes="[10, 20, 50]"
          @current-change="loadData"
          @size-change="loadData"
          background
        />
      </div>
    </el-card>

    <el-dialog v-model="dialogVisible" :title="dialogTitle" width="700px" destroy-on-close>
      <el-form :model="form" :rules="rules" ref="formRef" label-width="100px">
        <el-form-item label="会员组名称" prop="name">
          <el-input v-model="form.name" placeholder="请输入会员组名称" />
        </el-form-item>
        <el-form-item label="会员组描述" prop="description">
          <el-input v-model="form.description" type="textarea" :rows="3" placeholder="请输入会员组描述" />
        </el-form-item>
        <el-row :gutter="20">
          <el-col :span="8">
            <el-form-item label="会员等级" prop="level">
              <el-input-number v-model="form.level" :min="0" :max="100" style="width: 100%" />
            </el-form-item>
          </el-col>
          <el-col :span="8">
            <el-form-item label="价格(元)" prop="price">
              <el-input-number v-model="form.price" :min="0" :precision="2" style="width: 100%" />
            </el-form-item>
          </el-col>
          <el-col :span="8">
            <el-form-item label="有效期(天)" prop="duration_days">
              <el-input-number v-model="form.duration_days" :min="0" style="width: 100%" />
              <div style="font-size: 12px; color: #909399; margin-top: 4px">0表示永久</div>
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="状态" prop="status">
              <el-radio-group v-model="form.status">
                <el-radio :value="1">启用</el-radio>
                <el-radio :value="0">禁用</el-radio>
              </el-radio-group>
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="排序" prop="sort">
              <el-input-number v-model="form.sort" :min="0" :max="999" style="width: 100%" />
            </el-form-item>
          </el-col>
        </el-row>
      </el-form>
      <template #footer>
        <el-button @click="dialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleSubmit" :loading="submitting">确定</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, ElMessageBox, type FormInstance, type FormRules } from 'element-plus'
import { Plus, Search } from '@element-plus/icons-vue'
import request from '@/utils/request'

const tableData = ref<any[]>([])
const total = ref(0)
const queryForm = reactive({
  page: 1,
  limit: 10,
  keyword: '',
  status: '',
  level: ''
})
const dialogVisible = ref(false)
const dialogTitle = ref('新增会员组')
const formRef = ref<FormInstance>()
const submitting = ref(false)

const selectedRows = ref<any[]>([])

const form = reactive({
  id: null as number | null,
  name: '',
  description: '',
  level: 0,
  price: 0,
  duration_days: 0,
  status: 1,
  sort: 0
})

const rules: FormRules = {
  name: [{ required: true, message: '请输入会员组名称', trigger: 'blur' }]
}

/**
 * 获取等级标签类型
 */
// 修复 el-tag type 校验：level 在 1-9 时必须返回合法默认值
// （不能返回空字符串 ''，否则触发 Element Plus "Invalid prop: type" 警告）
const getLevelTagType = (level: number) => {
  if (level === 0) return 'info'
  if (level < 10) return 'info'
  if (level < 20) return 'primary'
  if (level < 30) return 'success'
  return 'warning'
}

/**
 * 加载会员组列表数据
 */
const loadData = async () => {
  try {
    const res = await request.get('/user-group/list', { params: queryForm })
    tableData.value = res.data.list
    total.value = res.data.total
  } catch (error) {
    console.error(error)
  }
}

/**
 * 重置查询条件
 */
const resetQuery = () => {
  queryForm.keyword = ''
  queryForm.status = ''
  queryForm.level = ''
  queryForm.page = 1
  loadData()
}

/**
 * 重置表单
 */
const resetForm = () => {
  Object.assign(form, {
    id: null,
    name: '',
    description: '',
    level: 0,
    price: 0,
    duration_days: 0,
    status: 1,
    sort: 0
  })
}

/**
 * 新增会员组
 */
const handleAdd = () => {
  dialogTitle.value = '新增会员组'
  resetForm()
  dialogVisible.value = true
}

/**
 * 编辑会员组
 */
const handleEdit = (row: any) => {
  dialogTitle.value = '编辑会员组'
  Object.assign(form, row)
  dialogVisible.value = true
}

/**
 * 切换会员组状态
 */
const handleToggleStatus = async (row: any) => {
  const newStatus = row.status === 1 ? 0 : 1
  const actionText = newStatus === 1 ? '启用' : '禁用'
  
  try {
    await ElMessageBox.confirm(`确定要${actionText}该会员组吗？`, '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/user-group/update-status/${row.id}`, { status: newStatus })
    ElMessage.success(`${actionText}成功`)
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

/**
 * 删除会员组
 */
const handleDelete = async (row: any) => {
  try {
    await ElMessageBox.confirm('确定要删除该会员组吗？删除后无法恢复。', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/user-group/delete/${row.id}`)
    ElMessage.success('删除成功')
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

/**
 * 处理表格选择变化
 */
const handleSelectionChange = (rows: any[]) => {
  selectedRows.value = rows
}

/**
 * 清除选择
 */
const clearSelection = () => {
  selectedRows.value = []
}

/**
 * 批量删除
 */
const handleBatchDelete = async () => {
  if (selectedRows.value.length === 0) {
    ElMessage.warning('请先选择要删除的会员组')
    return
  }
  try {
    await ElMessageBox.confirm(`确定要删除选中的 ${selectedRows.value.length} 个会员组吗？`, '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    const ids = selectedRows.value.map(row => row.id)
    await request.post('/user-group/batch-delete', { ids })
    ElMessage.success('批量删除成功')
    clearSelection()
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

/**
 * 提交表单
 */
const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (valid) {
      submitting.value = true
      try {
        if (form.id) {
          await request.post(`/user-group/edit/${form.id}`, form)
        } else {
          await request.post('/user-group/add', form)
        }
        ElMessage.success('操作成功')
        dialogVisible.value = false
        loadData()
      } catch (error) {
        console.error(error)
      } finally {
        submitting.value = false
      }
    }
  })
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

.batch-action-bar {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 16px;
  margin-bottom: 16px;
  background: #ecf5ff;
  border: 1px solid #d9ecff;
  border-radius: 6px;
}

.batch-tip {
  color: #409eff;
  font-weight: 500;
  margin-right: 8px;
}

.text-muted {
  color: #c0c4cc;
}

.pagination-area {
  display: flex;
  justify-content: flex-end;
  margin-top: 20px;
}
</style>
