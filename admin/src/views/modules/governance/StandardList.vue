<template>
  <div class="governance-standard-list">
    <el-card class="box-card">
      <template #header>
        <div class="card-header">
          <span>规范条款管理</span>
          <el-button type="primary" @click="handleAdd" size="small">添加条款</el-button>
        </div>
      </template>

      <!-- 搜索表单 -->
      <el-form :model="searchForm" inline size="small">
        <el-form-item label="关键词">
          <el-input v-model="searchForm.keyword" placeholder="标题/编号" clearable />
        </el-form-item>
        <el-form-item label="状态">
          <el-select v-model="searchForm.status" placeholder="全部" clearable>
            <el-option label="待确认" :value="0" />
            <el-option label="生效" :value="1" />
            <el-option label="废弃" :value="2" />
          </el-select>
        </el-form-item>
        <el-form-item label="适用范围">
          <el-select v-model="searchForm.scope" placeholder="全部" clearable>
            <el-option label="全部" value="all" />
            <el-option label="后端" value="backend" />
            <el-option label="前端" value="frontend" />
            <el-option label="数据库" value="database" />
          </el-select>
        </el-form-item>
        <el-form-item>
          <el-button type="primary" @click="handleSearch" size="small">查询</el-button>
          <el-button @click="handleReset" size="small">重置</el-button>
        </el-form-item>
      </el-form>

      <!-- 数据表格 -->
      <el-table :data="tableData" v-loading="loading" style="width: 100%">
        <el-table-column prop="code" label="条款编号" width="120" />
        <el-table-column prop="title" label="条款标题" show-overflow-tooltip />
        <el-table-column prop="scope" label="适用范围" width="100">
          <template #default="scope">
            <el-tag size="small" :type="getScopeType(scope.row.scope)">{{ getScopeLabel(scope.row.scope) }}</el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="status" label="状态" width="100">
          <template #default="scope">
            <el-tag size="small" :type="getStatusType(scope.row.status)">{{ getStatusLabel(scope.row.status) }}</el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="creator_id" label="创建人" width="100" />
        <el-table-column prop="create_time" label="创建时间" width="160" />
        <el-table-column label="操作" width="200" fixed="right">
          <template #default="scope">
            <el-button size="small" @click="handleDetail(scope.row)">详情</el-button>
            <el-button size="small" @click="handleEdit(scope.row)" type="primary">编辑</el-button>
            <el-button size="small" @click="handleDelete(scope.row)" type="danger">删除</el-button>
          </template>
        </el-table-column>
      </el-table>

      <!-- 分页 -->
      <el-pagination
        v-model:currentPage="pagination.page"
        v-model:page-size="pagination.pageSize"
        :total="pagination.total"
        layout="total, prev, pager, next, jumper"
        @size-change="handleSizeChange"
        @current-change="handleCurrentChange"
        style="margin-top: 20px; text-align: right"
      />
    </el-card>

    <!-- 详情/编辑弹窗 -->
    <el-dialog v-model="dialogVisible" :title="dialogTitle" width="800px">
      <el-form :model="form" label-width="120px" size="small" :rules="rules" ref="formRef">
        <el-form-item label="条款编号" prop="code">
          <el-input v-model="form.code" placeholder="如：PSR-001" clearable :disabled="isEdit" />
        </el-form-item>
        <el-form-item label="条款标题" prop="title">
          <el-input v-model="form.title" placeholder="请输入条款标题" clearable />
        </el-form-item>
        <el-form-item label="适用范围" prop="scope">
          <el-select v-model="form.scope" placeholder="请选择适用范围">
            <el-option label="全部" value="all" />
            <el-option label="后端" value="backend" />
            <el-option label="前端" value="frontend" />
            <el-option label="数据库" value="database" />
          </el-select>
        </el-form-item>
        <el-form-item label="条款内容" prop="content">
          <el-input v-model="form.content" type="textarea" :rows="5" placeholder="请输入条款内容" />
        </el-form-item>
        <el-form-item label="正面示例">
          <el-input v-model="form.positive_example" type="textarea" :rows="3" placeholder="请输入正面示例代码" />
        </el-form-item>
        <el-form-item label="反面示例">
          <el-input v-model="form.negative_example" type="textarea" :rows="3" placeholder="请输入反面示例代码" />
        </el-form-item>
        <el-form-item label="条款依据">
          <el-input v-model="form.rationale" type="textarea" :rows="3" placeholder="请输入条款依据" />
        </el-form-item>
        <el-form-item label="状态">
          <el-radio-group v-model="form.status">
            <el-radio :value="0">待确认</el-radio>
            <el-radio :value="1">生效</el-radio>
            <el-radio :value="2">废弃</el-radio>
          </el-radio-group>
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button size="small" @click="dialogVisible = false">取消</el-button>
        <el-button size="small" type="primary" @click="handleSubmit">确定</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script lang="ts" setup>
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import { getStandardList, addStandard, editStandard, deleteStandard, checkCodeUnique } from '@/api/governance/standard'

const loading = ref(false)
const dialogVisible = ref(false)
const isEdit = ref(false)
const formRef = ref()

const searchForm = reactive({
  keyword: '',
  status: '',
  scope: ''
})

const pagination = reactive({
  page: 1,
  pageSize: 10,
  total: 0
})

const tableData = ref([])

const form = reactive({
  id: 0,
  code: '',
  title: '',
  scope: 'all',
  content: '',
  positive_example: '',
  negative_example: '',
  rationale: '',
  status: 0
})

const rules = {
  code: [
    { required: true, message: '请输入条款编号', trigger: 'blur' },
    { validator: validateCode, trigger: 'blur' }
  ],
  title: [
    { required: true, message: '请输入条款标题', trigger: 'blur' }
  ],
  content: [
    { required: true, message: '请输入条款内容', trigger: 'blur' }
  ]
}

const dialogTitle = computed(() => isEdit.value ? '编辑规范条款' : '添加规范条款')

function getScopeType(scope: string): 'success' | 'primary' | 'warning' | 'info' | 'danger' {
  const map: Record<string, 'success' | 'primary' | 'warning' | 'info' | 'danger'> = {
    all: 'info',
    backend: 'primary',
    frontend: 'success',
    database: 'warning'
  }
  return map[scope] || 'info'
}

function getScopeLabel(scope: string) {
  const map: Record<string, string> = {
    all: '全部',
    backend: '后端',
    frontend: '前端',
    database: '数据库'
  }
  return map[scope] || scope
}

function getStatusType(status: number): 'success' | 'primary' | 'warning' | 'info' | 'danger' {
  const map: Record<number, 'success' | 'primary' | 'warning' | 'info' | 'danger'> = {
    0: 'info',
    1: 'success',
    2: 'danger'
  }
  return map[status] || 'info'
}

function getStatusLabel(status: number) {
  const map: Record<number, string> = {
    0: '待确认',
    1: '生效',
    2: '废弃'
  }
  return map[status] || '未知'
}

async function validateCode(_rule: any, value: string, callback: any) {
  if (!value) {
    return callback(new Error('请输入条款编号'))
  }
  if (isEdit.value && value === form.code) {
    return callback()
  }
  try {
    const res = await checkCodeUnique(value)
    if (!res.data.is_unique) {
      callback(new Error('条款编号已存在'))
    } else {
      callback()
    }
  } catch {
    callback(new Error('校验失败'))
  }
}

async function fetchData() {
  loading.value = true
  try {
    const res = await getStandardList({
      page: pagination.page,
      limit: pagination.pageSize,
      ...searchForm
    })
    tableData.value = res.data.list || []
    pagination.total = res.data.total || 0
  } catch (error) {
    console.error(error)
  } finally {
    loading.value = false
  }
}

function handleSearch() {
  pagination.page = 1
  fetchData()
}

function handleReset() {
  searchForm.keyword = ''
  searchForm.status = ''
  searchForm.scope = ''
  pagination.page = 1
  fetchData()
}

function handleSizeChange() {
  fetchData()
}

function handleCurrentChange() {
  fetchData()
}

function handleAdd() {
  isEdit.value = false
  Object.assign(form, {
    id: 0,
    code: '',
    title: '',
    scope: 'all',
    content: '',
    positive_example: '',
    negative_example: '',
    rationale: '',
    status: 0
  })
  dialogVisible.value = true
}

function handleEdit(row: any) {
  isEdit.value = true
  Object.assign(form, row)
  dialogVisible.value = true
}

function handleDetail(row: any) {
  isEdit.value = true
  Object.assign(form, row)
  dialogVisible.value = true
}

async function handleDelete(row: any) {
  try {
    await ElMessageBox.confirm('确定要删除该条款吗？', '提示', { type: 'warning' })
    await deleteStandard(row.id)
    ElMessage.success('删除成功')
    fetchData()
  } catch {
    // 取消删除
  }
}

async function handleSubmit() {
  try {
    await formRef.value.validate()
    if (isEdit.value) {
      await editStandard(form.id, form)
      ElMessage.success('编辑成功')
    } else {
      await addStandard(form)
      ElMessage.success('添加成功')
    }
    dialogVisible.value = false
    fetchData()
  } catch {
    console.error('提交失败')
  }
}

onMounted(() => {
  fetchData()
})
</script>

<style scoped>
.governance-standard-list {
  padding: 20px;
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
</style>