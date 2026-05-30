<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">用户管理</span>
            <span class="card-desc">管理前台注册用户信息</span>
          </div>
          <el-button type="primary" @click="handleAdd">
            <el-icon><Plus /></el-icon>新增
          </el-button>
        </div>
      </template>
      <div class="query-area">
        <el-form :inline="true" :model="queryForm" class="query-form">
          <el-form-item>
            <el-input v-model="queryForm.keyword" placeholder="搜索用户名、邮箱或手机号" clearable prefix-icon="Search" style="width: 260px" />
          </el-form-item>
          <el-form-item>
            <el-button type="primary" @click="loadData">搜索</el-button>
            <el-button @click="resetQuery">重置</el-button>
          </el-form-item>
        </el-form>
      </div>
      <el-table :data="tableData" style="width: 100%" stripe>
        <el-table-column prop="id" label="ID" width="80" align="center" />
        <el-table-column prop="username" label="用户名" min-width="120" />
        <el-table-column prop="nickname" label="昵称" min-width="100" />
        <el-table-column prop="email" label="邮箱" min-width="160" show-overflow-tooltip />
        <el-table-column prop="mobile" label="手机号" width="130" />
        <el-table-column prop="status" label="状态" width="80" align="center">
          <template #default="{ row }">
            <el-tag :type="row.status === 1 ? 'success' : 'danger'" effect="dark" round>
              {{ row.status === 1 ? '启用' : '禁用' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="create_time" label="创建时间" min-width="170" />
        <el-table-column label="操作" width="240" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleView(row)">查看</el-button>
            <el-divider direction="vertical" />
            <el-button type="warning" size="small" link @click="handleChangePassword(row)">改密</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)">删除</el-button>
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

    <!-- 新增用户对话框 -->
    <el-dialog v-model="addDialogVisible" title="新增用户" width="500px" destroy-on-close>
      <el-form :model="addForm" :rules="addRules" ref="addFormRef" label-width="80px">
        <el-form-item label="用户名" prop="username">
          <el-input v-model="addForm.username" placeholder="请输入用户名" />
        </el-form-item>
        <el-form-item label="密码" prop="password">
          <el-input v-model="addForm.password" type="password" placeholder="请输入密码" show-password />
        </el-form-item>
        <el-form-item label="昵称" prop="nickname">
          <el-input v-model="addForm.nickname" placeholder="请输入昵称" />
        </el-form-item>
        <el-form-item label="邮箱" prop="email">
          <el-input v-model="addForm.email" placeholder="请输入邮箱" />
        </el-form-item>
        <el-form-item label="手机号" prop="mobile">
          <el-input v-model="addForm.mobile" placeholder="请输入手机号" />
        </el-form-item>
        <el-form-item label="状态" prop="status">
          <el-radio-group v-model="addForm.status">
            <el-radio :value="1">启用</el-radio>
            <el-radio :value="0">禁用</el-radio>
          </el-radio-group>
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="addDialogVisible = false">取消</el-button>
        <el-button type="primary" @click="submitAdd">确定</el-button>
      </template>
    </el-dialog>

    <!-- 查看/编辑用户对话框 -->
    <el-dialog v-model="viewDialogVisible" title="用户详情" width="720px" destroy-on-close @closed="onViewDialogClosed">
      <div class="view-toolbar">
        <el-button v-if="!isEditing" type="primary" @click="startEdit">
          <el-icon><Edit /></el-icon>编辑
        </el-button>
        <template v-else>
          <el-button type="primary" @click="submitEdit" :loading="editLoading">保存</el-button>
          <el-button @click="cancelEdit">取消</el-button>
        </template>
      </div>

      <el-form :model="editForm" ref="editFormRef" label-width="90px" :class="{ 'is-readonly': !isEditing }">
        <el-divider content-position="left">基本信息</el-divider>
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="用户名">
              <el-input v-model="editForm.username" :disabled="true" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="昵称" prop="nickname">
              <el-input v-model="editForm.nickname" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="真实姓名" prop="realname">
              <el-input v-model="editForm.realname" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="邮箱" prop="email">
              <el-input v-model="editForm.email" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="手机号" prop="mobile">
              <el-input v-model="editForm.mobile" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="电话" prop="phone">
              <el-input v-model="editForm.phone" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="座机" prop="tel">
              <el-input v-model="editForm.tel" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="性别" prop="gender">
              <el-select v-model="editForm.gender" :disabled="!isEditing" placeholder="请选择" style="width: 100%">
                <el-option label="未知" :value="0" />
                <el-option label="男" :value="1" />
                <el-option label="女" :value="2" />
              </el-select>
            </el-form-item>
          </el-col>
        </el-row>

        <el-divider content-position="left">出生日期</el-divider>
        <el-row :gutter="20">
          <el-col :span="8">
            <el-form-item label="年" prop="birthyear">
              <el-input v-model="editForm.birthyear" :readonly="!isEditing" placeholder="如：2000" />
            </el-form-item>
          </el-col>
          <el-col :span="8">
            <el-form-item label="月" prop="birthmonth">
              <el-input v-model="editForm.birthmonth" :readonly="!isEditing" placeholder="1-12" />
            </el-form-item>
          </el-col>
          <el-col :span="8">
            <el-form-item label="日" prop="birthday">
              <el-input v-model="editForm.birthday" :readonly="!isEditing" placeholder="1-31" />
            </el-form-item>
          </el-col>
        </el-row>

        <el-divider content-position="left">证件与学籍</el-divider>
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="身份证号" prop="idcard">
              <el-input v-model="editForm.idcard" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="学号" prop="studentid">
              <el-input v-model="editForm.studentid" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="年级" prop="grade">
              <el-input v-model="editForm.grade" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
        </el-row>

        <el-divider content-position="left">地址信息</el-divider>
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="地址" prop="address">
              <el-input v-model="editForm.address" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="邮编" prop="zipcode">
              <el-input v-model="editForm.zipcode" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="20">
          <el-col :span="8">
            <el-form-item label="国籍" prop="nationality">
              <el-input v-model="editForm.nationality" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
          <el-col :span="8">
            <el-form-item label="省份" prop="resideprovince">
              <el-input v-model="editForm.resideprovince" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
          <el-col :span="8">
            <el-form-item label="城市" prop="residecity">
              <el-input v-model="editForm.residecity" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="20">
          <el-col :span="8">
            <el-form-item label="区/县" prop="residedist">
              <el-input v-model="editForm.residedist" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
        </el-row>

        <el-divider content-position="left">系统信息</el-divider>
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="状态">
              <el-tag :type="editForm.status === 1 ? 'success' : 'danger'" effect="dark" round>
                {{ editForm.status === 1 ? '启用' : '禁用' }}
              </el-tag>
              <el-switch v-if="isEditing" v-model="editForm.status" :active-value="1" :inactive-value="0" style="margin-left: 12px" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="创建时间">
              <el-input :model-value="editForm.create_time || '-'" :readonly="true" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="更新时间">
              <el-input :model-value="editForm.update_time || '-'" :readonly="true" />
            </el-form-item>
          </el-col>
        </el-row>
      </el-form>
    </el-dialog>

    <!-- 修改密码对话框 -->
    <el-dialog v-model="changePasswordVisible" title="修改会员密码" width="450px" destroy-on-close>
      <el-form :model="passwordForm" :rules="passwordRules" ref="passwordFormRef" label-width="80px">
        <el-form-item label="会员">
          <span>{{ currentUser?.username }} ({{ currentUser?.nickname || '-' }})</span>
        </el-form-item>
        <el-form-item label="新密码" prop="new_password">
          <el-input v-model="passwordForm.new_password" type="password" placeholder="请输入新密码" show-password />
        </el-form-item>
        <el-form-item label="确认密码" prop="confirm_password">
          <el-input v-model="passwordForm.confirm_password" type="password" placeholder="请再次输入新密码" show-password />
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="changePasswordVisible = false">取消</el-button>
        <el-button type="primary" @click="submitChangePassword" :loading="changePasswordLoading">确定</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, ElMessageBox, type FormInstance, type FormRules } from 'element-plus'
import { Plus, Edit } from '@element-plus/icons-vue'
import request from '@/utils/request'

const tableData = ref<any[]>([])
const total = ref(0)
const queryForm = reactive({
  page: 1,
  limit: 10,
  keyword: ''
})

const addDialogVisible = ref(false)
const addFormRef = ref<FormInstance>()
const addForm = reactive({
  username: '',
  password: '',
  nickname: '',
  email: '',
  mobile: '',
  status: 1
})
const addRules: FormRules = {
  username: [{ required: true, message: '请输入用户名', trigger: 'blur' }],
  password: [{ required: true, message: '请输入密码', trigger: 'blur' }, { min: 6, message: '密码长度不能少于6位', trigger: 'blur' }]
}

const viewDialogVisible = ref(false)
const isEditing = ref(false)
const editLoading = ref(false)
const editFormRef = ref<FormInstance>()
const editBackup = ref<any>({})
const editForm = reactive({
  id: null as number | null,
  username: '',
  nickname: '',
  realname: '',
  email: '',
  mobile: '',
  phone: '',
  tel: '',
  gender: 0,
  birthyear: '',
  birthmonth: '',
  birthday: '',
  idcard: '',
  studentid: '',
  grade: '',
  address: '',
  zipcode: '',
  nationality: '',
  resideprovince: '',
  residecity: '',
  residedist: '',
  status: 1,
  create_time: '',
  update_time: ''
})

const changePasswordVisible = ref(false)
const changePasswordLoading = ref(false)
const currentUser = ref<any>(null)
const passwordFormRef = ref<FormInstance>()
const passwordForm = reactive({
  new_password: '',
  confirm_password: ''
})

const validateConfirmPassword = (rule: any, value: string, callback: any) => {
  if (value !== passwordForm.new_password) {
    callback(new Error('两次输入的密码不一致'))
  } else {
    callback()
  }
}

const passwordRules: FormRules = {
  new_password: [
    { required: true, message: '请输入新密码', trigger: 'blur' },
    { min: 6, message: '密码长度不能少于6位', trigger: 'blur' }
  ],
  confirm_password: [
    { required: true, message: '请再次输入新密码', trigger: 'blur' },
    { validator: validateConfirmPassword, trigger: 'blur' }
  ]
}

const loadData = async () => {
  try {
    const res = await request.get('/user/list', { params: queryForm })
    tableData.value = res.data.list || []
    total.value = res.data.total || 0
  } catch (error) {
    console.error(error)
  }
}

const resetQuery = () => {
  queryForm.keyword = ''
  queryForm.page = 1
  loadData()
}

const handleAdd = () => {
  Object.assign(addForm, {
    username: '',
    password: '',
    nickname: '',
    email: '',
    mobile: '',
    status: 1
  })
  addDialogVisible.value = true
}

const submitAdd = async () => {
  await addFormRef.value?.validate(async (valid) => {
    if (valid) {
      try {
        await request.post('/user/add', addForm)
        ElMessage.success('添加成功')
        addDialogVisible.value = false
        loadData()
      } catch (error) {
        console.error(error)
      }
    }
  })
}

const handleView = async (row: any) => {
  isEditing.value = false
  try {
    const res = await request.get(`/user/detail/${row.id}`)
    const d = res.data
    Object.assign(editForm, {
      id: d.id,
      username: d.username || '',
      nickname: d.nickname || '',
      realname: d.realname || '',
      email: d.email || '',
      mobile: d.mobile || '',
      phone: d.phone || '',
      tel: d.tel || '',
      gender: d.gender ?? d.sex ?? 0,
      birthyear: d.birthyear || '',
      birthmonth: d.birthmonth || '',
      birthday: d.birthday || '',
      idcard: d.idcard || '',
      studentid: d.studentid || '',
      grade: d.grade || '',
      address: d.address || '',
      zipcode: d.zipcode || '',
      nationality: d.nationality || '',
      resideprovince: d.resideprovince || '',
      residecity: d.residecity || '',
      residedist: d.residedist || '',
      status: d.status ?? 1,
      create_time: d.create_time || '',
      update_time: d.update_time || ''
    })
    editBackup.value = { ...editForm }
    viewDialogVisible.value = true
  } catch (error) {
    console.error(error)
  }
}

const startEdit = () => {
  editBackup.value = { ...editForm }
  isEditing.value = true
}

const cancelEdit = () => {
  Object.assign(editForm, editBackup.value)
  isEditing.value = false
}

const submitEdit = async () => {
  editLoading.value = true
  try {
    await request.post(`/user/edit/${editForm.id}`, editForm)
    ElMessage.success('保存成功')
    isEditing.value = false
    loadData()
  } catch (error) {
    console.error(error)
  } finally {
    editLoading.value = false
  }
}

const onViewDialogClosed = () => {
  isEditing.value = false
}

const handleDelete = async (row: any) => {
  try {
    await ElMessageBox.confirm('确定要删除吗？', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/user/delete/${row.id}`)
    ElMessage.success('删除成功')
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

const handleChangePassword = (row: any) => {
  currentUser.value = row
  passwordForm.new_password = ''
  passwordForm.confirm_password = ''
  changePasswordVisible.value = true
}

const submitChangePassword = async () => {
  await passwordFormRef.value?.validate(async (valid) => {
    if (valid) {
      changePasswordLoading.value = true
      try {
        await request.post(`/user/changePassword/${currentUser.value.id}`, {
          new_password: passwordForm.new_password
        })
        ElMessage.success('密码修改成功')
        changePasswordVisible.value = false
      } catch (error) {
        console.error(error)
      } finally {
        changePasswordLoading.value = false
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

.pagination-area {
  display: flex;
  justify-content: flex-end;
  margin-top: 20px;
}

.view-toolbar {
  display: flex;
  justify-content: flex-end;
  gap: 8px;
  margin-bottom: 16px;
}

.is-readonly :deep(.el-input__wrapper) {
  background-color: #f5f7fa;
  box-shadow: 0 0 0 1px #e4e7ed inset;
  cursor: default;
}

.is-readonly :deep(.el-input__inner) {
  cursor: default;
  color: #606266;
}

.is-readonly :deep(.el-select) {
  pointer-events: none;
}

.is-readonly :deep(.el-select .el-input__wrapper) {
  background-color: #f5f7fa;
  cursor: default;
}

.is-readonly :deep(.el-switch) {
  display: none;
}
</style>
