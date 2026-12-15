<template>
  <div class="governance-defect-list">
    <el-card class="box-card">
      <template #header>
        <div class="card-header">
          <span>缺陷清单管理</span>
          <el-button type="primary" @click="handleAdd" size="small">添加缺陷</el-button>
        </div>
      </template>

      <!-- 搜索表单 -->
      <el-form :model="searchForm" inline size="small">
        <el-form-item label="关键词">
          <el-input v-model="searchForm.keyword" placeholder="标题/编号/位置" clearable />
        </el-form-item>
        <el-form-item label="状态">
          <el-select v-model="searchForm.status" placeholder="全部" clearable>
            <el-option label="待确认" :value="0" />
            <el-option label="已确认" :value="1" />
            <el-option label="修复中" :value="2" />
            <el-option label="待验证" :value="3" />
            <el-option label="已修复" :value="4" />
            <el-option label="已回退" :value="5" />
            <el-option label="关闭" :value="6" />
          </el-select>
        </el-form-item>
        <el-form-item label="严重程度">
          <el-select v-model="searchForm.severity" placeholder="全部" clearable>
            <el-option label="低" :value="0" />
            <el-option label="中" :value="1" />
            <el-option label="高" :value="2" />
            <el-option label="紧急" :value="3" />
          </el-select>
        </el-form-item>
        <el-form-item label="所属模块">
          <el-input v-model="searchForm.module" placeholder="模块名" clearable />
        </el-form-item>
        <el-form-item>
          <el-button type="primary" @click="handleSearch" size="small">查询</el-button>
          <el-button @click="handleReset" size="small">重置</el-button>
        </el-form-item>
      </el-form>

      <!-- 数据表格 -->
      <el-table :data="tableData" v-loading="loading" style="width: 100%">
        <el-table-column prop="code" label="缺陷编号" width="120" />
        <el-table-column prop="title" label="缺陷标题" show-overflow-tooltip />
        <el-table-column prop="module" label="所属模块" width="120" />
        <el-table-column prop="severity" label="严重程度" width="100">
          <template #default="scope">
            <el-tag size="small" :type="getSeverityType(scope.row.severity)">{{ getSeverityLabel(scope.row.severity) }}</el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="status" label="状态" width="100">
          <template #default="scope">
            <el-tag size="small" :type="getStatusType(scope.row.status)">{{ getStatusLabel(scope.row.status) }}</el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="create_time" label="创建时间" width="160" />
        <el-table-column label="操作" width="250" fixed="right">
          <template #default="scope">
            <el-button size="small" @click="handleDetail(scope.row)">详情</el-button>
            <el-button size="small" @click="handleEdit(scope.row)" type="primary">编辑</el-button>
            <el-button size="small" @click="handleVerify(scope.row)" type="success">验证</el-button>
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
        <el-form-item label="缺陷编号" prop="code">
          <el-input v-model="form.code" placeholder="如：DEF-001" clearable :disabled="isEdit" />
        </el-form-item>
        <el-form-item label="缺陷标题" prop="title">
          <el-input v-model="form.title" placeholder="请输入缺陷标题" clearable />
        </el-form-item>
        <el-form-item label="所属模块" prop="module">
          <el-input v-model="form.module" placeholder="请输入所属模块" clearable />
        </el-form-item>
        <el-form-item label="代码位置" prop="location">
          <el-input v-model="form.location" placeholder="如：backend/app/controller/admin/UserController.php:123" clearable />
        </el-form-item>
        <el-form-item label="严重程度" prop="severity">
          <el-select v-model="form.severity" placeholder="请选择严重程度">
            <el-option label="低" :value="0" />
            <el-option label="中" :value="1" />
            <el-option label="高" :value="2" />
            <el-option label="紧急" :value="3" />
          </el-select>
        </el-form-item>
        <el-form-item label="现象描述" prop="phenomenon">
          <el-input v-model="form.phenomenon" type="textarea" :rows="3" placeholder="请输入现象描述" />
        </el-form-item>
        <el-form-item label="影响范围">
          <el-input v-model="form.impact" type="textarea" :rows="2" placeholder="请输入影响范围" />
        </el-form-item>
        <el-form-item label="修复建议">
          <el-input v-model="form.suggestion" type="textarea" :rows="3" placeholder="请输入修复建议" />
        </el-form-item>
        <el-form-item label="状态">
          <el-radio-group v-model="form.status">
            <el-radio :value="0">待确认</el-radio>
            <el-radio :value="1">已确认</el-radio>
            <el-radio :value="2">修复中</el-radio>
            <el-radio :value="3">待验证</el-radio>
            <el-radio :value="4">已修复</el-radio>
            <el-radio :value="5">已回退</el-radio>
            <el-radio :value="6">关闭</el-radio>
          </el-radio-group>
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button size="small" @click="dialogVisible = false">取消</el-button>
        <el-button size="small" type="primary" @click="handleSubmit">确定</el-button>
      </template>
    </el-dialog>

    <!-- 验证弹窗 -->
    <el-dialog v-model="verifyDialogVisible" title="修复验证" width="600px">
      <el-form :model="verifyForm" label-width="120px" size="small" :rules="verifyRules" ref="verifyFormRef">
        <el-form-item label="修复前结果" prop="before_result">
          <el-input v-model="verifyForm.before_result" type="textarea" :rows="3" placeholder="请输入修复前的结果" />
        </el-form-item>
        <el-form-item label="修复后结果" prop="after_result">
          <el-input v-model="verifyForm.after_result" type="textarea" :rows="3" placeholder="请输入修复后的结果" />
        </el-form-item>
        <el-form-item label="验证步骤" prop="verify_steps">
          <el-input v-model="verifyForm.verify_steps" type="textarea" :rows="3" placeholder="请输入验证步骤" />
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button size="small" @click="verifyDialogVisible = false">取消</el-button>
        <el-button size="small" type="success" @click="handleVerifySubmit">确定验证</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script lang="ts" setup>
import { ref, reactive, onMounted, computed } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import {
  getDefectList,
  addDefect,
  editDefect,
  deleteDefect,
  checkDefectCodeUnique,
  verifyDefect
} from '@/api/governance/defect'

const loading = ref(false)
const dialogVisible = ref(false)
const verifyDialogVisible = ref(false)
const isEdit = ref(false)
const formRef = ref()
const verifyFormRef = ref()

const searchForm = reactive({
  keyword: '',
  status: '',
  severity: '',
  module: ''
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
  module: '',
  location: '',
  severity: 1,
  phenomenon: '',
  impact: '',
  suggestion: '',
  status: 0
})

const verifyForm = reactive({
  before_result: '',
  after_result: '',
  verify_steps: ''
})

const currentDefectId = ref(0)

const rules = {
  code: [
    { required: true, message: '请输入缺陷编号', trigger: 'blur' },
    { validator: validateCode, trigger: 'blur' }
  ],
  title: [
    { required: true, message: '请输入缺陷标题', trigger: 'blur' }
  ],
  module: [
    { required: true, message: '请输入所属模块', trigger: 'blur' }
  ],
  location: [
    { required: true, message: '请输入代码位置', trigger: 'blur' }
  ],
  phenomenon: [
    { required: true, message: '请输入现象描述', trigger: 'blur' }
  ]
}

const verifyRules = {
  before_result: [
    { required: true, message: '请输入修复前结果', trigger: 'blur' }
  ],
  after_result: [
    { required: true, message: '请输入修复后结果', trigger: 'blur' }
  ],
  verify_steps: [
    { required: true, message: '请输入验证步骤', trigger: 'blur' }
  ]
}

const dialogTitle = computed(() => isEdit.value ? '编辑缺陷' : '添加缺陷')

function getSeverityType(severity: number): 'success' | 'primary' | 'warning' | 'info' | 'danger' {
  const map: Record<number, 'success' | 'primary' | 'warning' | 'info' | 'danger'> = {
    0: 'info',
    1: 'warning',
    2: 'danger',
    3: 'danger'
  }
  return map[severity] || 'info'
}

function getSeverityLabel(severity: number) {
  const map: Record<number, string> = {
    0: '低',
    1: '中',
    2: '高',
    3: '紧急'
  }
  return map[severity] || '未知'
}

function getStatusType(status: number): 'success' | 'primary' | 'warning' | 'info' | 'danger' {
  const map: Record<number, 'success' | 'primary' | 'warning' | 'info' | 'danger'> = {
    0: 'info',
    1: 'primary',
    2: 'warning',
    3: 'success',
    4: 'success',
    5: 'danger',
    6: 'info'
  }
  return map[status] || 'info'
}

function getStatusLabel(status: number) {
  const map: Record<number, string> = {
    0: '待确认',
    1: '已确认',
    2: '修复中',
    3: '待验证',
    4: '已修复',
    5: '已回退',
    6: '关闭'
  }
  return map[status] || '未知'
}

async function validateCode(_rule: any, value: string, callback: any) {
  if (!value) {
    return callback(new Error('请输入缺陷编号'))
  }
  if (isEdit.value && value === form.code) {
    return callback()
  }
  try {
    const res = await checkDefectCodeUnique(value)
    if (!res.data.is_unique) {
      callback(new Error('缺陷编号已存在'))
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
    const res = await getDefectList({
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
  searchForm.severity = ''
  searchForm.module = ''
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
    module: '',
    location: '',
    severity: 1,
    phenomenon: '',
    impact: '',
    suggestion: '',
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

function handleVerify(row: any) {
  currentDefectId.value = row.id
  Object.assign(verifyForm, {
    before_result: '',
    after_result: '',
    verify_steps: ''
  })
  verifyDialogVisible.value = true
}

async function handleVerifySubmit() {
  try {
    await verifyFormRef.value.validate()
    await verifyDefect(currentDefectId.value, verifyForm)
    ElMessage.success('验证通过')
    verifyDialogVisible.value = false
    fetchData()
  } catch {
    console.error('验证失败')
  }
}

async function handleDelete(row: any) {
  try {
    await ElMessageBox.confirm('确定要删除该缺陷记录吗？', '提示', { type: 'warning' })
    await deleteDefect(row.id)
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
      await editDefect(form.id, form)
      ElMessage.success('编辑成功')
    } else {
      await addDefect(form)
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
.governance-defect-list {
  padding: 20px;
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
</style>