<template>
  <AppLayout>
  <div class="user-center-page">
    <div class="user-container">
      <el-card v-if="userInfo">
        <template #header>
          <div class="card-header">
            <span>用户中心</span>
            <el-button type="danger" size="small" @click="handleLogout">退出登录</el-button>
          </div>
        </template>
        <div class="user-info">
          <div class="avatar-section">
            <el-avatar :size="80" :src="userInfo.avatar || defaultAvatar">
              {{ userInfo.nickname?.charAt(0) || userInfo.username?.charAt(0) }}
            </el-avatar>
          </div>
          <div class="info-section">
            <el-descriptions :column="2" border>
              <el-descriptions-item label="用户名">{{ userInfo.username }}</el-descriptions-item>
              <el-descriptions-item label="昵称">{{ userInfo.nickname || '-' }}</el-descriptions-item>
              <el-descriptions-item label="邮箱">{{ userInfo.email || '-' }}</el-descriptions-item>
              <el-descriptions-item label="手机号">{{ userInfo.mobile || '-' }}</el-descriptions-item>
              <el-descriptions-item label="注册时间">{{ userInfo.create_time || '-' }}</el-descriptions-item>
              <el-descriptions-item label="更新时间">{{ userInfo.update_time || '-' }}</el-descriptions-item>
            </el-descriptions>
          </div>
        </div>
        <div class="actions-section">
          <el-button type="primary" @click="openEditDialog">编辑资料</el-button>
          <el-button type="warning" @click="openChangePasswordDialog">修改密码</el-button>
        </div>
      </el-card>

      <el-card v-else>
        <div class="not-logged-in">
          <p>您还未登录</p>
          <el-button type="primary" @click="$router.push('/login')">去登录</el-button>
        </div>
      </el-card>
    </div>

    <!-- 编辑资料对话框 -->
    <el-dialog v-model="editDialogVisible" title="编辑资料" width="720px" destroy-on-close @closed="onEditDialogClosed">
      <div class="view-toolbar">
        <el-button v-if="!isEditing" type="primary" @click="startEdit">
          <el-icon><Edit /></el-icon>编辑
        </el-button>
        <template v-else>
          <el-button type="primary" @click="submitEdit" :loading="editLoading">保存</el-button>
          <el-button @click="cancelEdit">取消</el-button>
        </template>
      </div>

      <el-form :model="editForm" label-width="90px" :class="{ 'is-readonly': !isEditing }">
        <el-divider content-position="left">基本信息</el-divider>
        <el-row :gutter="16">
          <el-col :span="12">
            <el-form-item label="昵称" prop="nickname">
              <el-input v-model="editForm.nickname" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="真实姓名" prop="realname">
              <el-input v-model="editForm.realname" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="16">
          <el-col :span="12">
            <el-form-item label="邮箱" prop="email">
              <el-input v-model="editForm.email" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="手机号" prop="mobile">
              <el-input v-model="editForm.mobile" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="16">
          <el-col :span="12">
            <el-form-item label="电话" prop="phone">
              <el-input v-model="editForm.phone" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="座机" prop="tel">
              <el-input v-model="editForm.tel" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="16">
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
        <el-row :gutter="16">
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
        <el-row :gutter="16">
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
        <el-row :gutter="16">
          <el-col :span="12">
            <el-form-item label="年级" prop="grade">
              <el-input v-model="editForm.grade" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
        </el-row>

        <el-divider content-position="left">地址信息</el-divider>
        <el-row :gutter="16">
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
        <el-row :gutter="16">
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
        <el-row :gutter="16">
          <el-col :span="8">
            <el-form-item label="区/县" prop="residedist">
              <el-input v-model="editForm.residedist" :readonly="!isEditing" />
            </el-form-item>
          </el-col>
        </el-row>
      </el-form>
      <template #footer v-if="isEditing">
        <el-button @click="cancelEdit">取消</el-button>
        <el-button type="primary" @click="submitEdit" :loading="editLoading">保存</el-button>
      </template>
    </el-dialog>

    <!-- 修改密码对话框 -->
    <el-dialog v-model="changePasswordVisible" title="修改密码" width="450px" destroy-on-close>
      <el-form :model="passwordForm" :rules="passwordRules" ref="passwordFormRef" label-width="80px">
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
  </AppLayout>
</template>

<script setup lang="ts">
import AppLayout from '@/components/AppLayout.vue'
import { ref, reactive, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage, type FormInstance, type FormRules } from 'element-plus'
import { Edit } from '@element-plus/icons-vue'
import { useUserStore } from '@/stores/user'
import request from '@/utils/request'

const router = useRouter()
const userStore = useUserStore()
const editDialogVisible = ref(false)
const isEditing = ref(false)
const editLoading = ref(false)
const editBackup = ref<any>({})
const defaultAvatar = ''

const userInfo = ref(userStore.userInfo)

const editForm = reactive({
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
  residedist: ''
})

const changePasswordVisible = ref(false)
const changePasswordLoading = ref(false)
const passwordFormRef = ref<FormInstance>()
const passwordForm = reactive({
  new_password: '',
  confirm_password: ''
})

const validateConfirmPassword = (_rule: any, value: string, callback: any) => {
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

const openEditDialog = async () => {
  isEditing.value = false
  const u = userStore.userInfo as any
  Object.assign(editForm, {
    nickname: u?.nickname || '',
    realname: u?.realname || '',
    email: u?.email || '',
    mobile: u?.mobile || '',
    phone: u?.phone || '',
    tel: u?.tel || '',
    gender: u?.gender ?? u?.sex ?? 0,
    birthyear: u?.birthyear || '',
    birthmonth: u?.birthmonth || '',
    birthday: u?.birthday || '',
    idcard: u?.idcard || '',
    studentid: u?.studentid || '',
    grade: u?.grade || '',
    address: u?.address || '',
    zipcode: u?.zipcode || '',
    nationality: u?.nationality || '',
    resideprovince: u?.resideprovince || '',
    residecity: u?.residecity || '',
    residedist: u?.residedist || ''
  })
  editBackup.value = { ...editForm }
  editDialogVisible.value = true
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
    const data: any = {}
    const editableFields = [
      'nickname', 'realname', 'email', 'mobile', 'phone', 'tel', 'gender',
      'birthyear', 'birthmonth', 'birthday', 'idcard', 'studentid', 'grade',
      'address', 'zipcode', 'nationality', 'resideprovince', 'residecity', 'residedist'
    ]
    for (const field of editableFields) {
      if (editForm[field as keyof typeof editForm] !== '') {
        data[field] = editForm[field as keyof typeof editForm]
      }
    }
    await userStore.updateUserInfo(data)
    ElMessage.success('更新成功')
    isEditing.value = false
    if (userStore.userInfo) {
      userInfo.value = { ...userStore.userInfo }
    }
  } catch (error: any) {
    ElMessage.error(error.message || '更新失败')
  } finally {
    editLoading.value = false
  }
}

const onEditDialogClosed = () => {
  isEditing.value = false
}

const openChangePasswordDialog = () => {
  passwordForm.new_password = ''
  passwordForm.confirm_password = ''
  changePasswordVisible.value = true
}

const submitChangePassword = async () => {
  await passwordFormRef.value?.validate(async (valid) => {
    if (valid) {
      changePasswordLoading.value = true
      try {
        await request.post('/user/changePassword', {
          new_password: passwordForm.new_password
        })
        ElMessage.success('密码修改成功')
        changePasswordVisible.value = false
      } catch (error: any) {
        ElMessage.error(error.message || '密码修改失败')
      } finally {
        changePasswordLoading.value = false
      }
    }
  })
}

onMounted(async () => {
  if (userStore.isLoggedIn && !userStore.userInfo) {
    await userStore.fetchUserInfo()
    userInfo.value = userStore.userInfo
  }
})

const handleLogout = () => {
  userStore.logout()
  ElMessage.success('已退出登录')
  router.push('/')
}
</script>

<style scoped>
.user-center-page {
  min-height: 100vh;
  background: #f5f5f5;
  padding: 40px 20px;
}
.user-container {
  max-width: 800px;
  margin: 0 auto;
}
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.user-info {
  display: flex;
  gap: 30px;
  margin-bottom: 20px;
}
.avatar-section {
  flex-shrink: 0;
}
.info-section {
  flex: 1;
}
.actions-section {
  margin-top: 20px;
  text-align: center;
  display: flex;
  gap: 12px;
  justify-content: center;
}
.not-logged-in {
  text-align: center;
  padding: 40px;
}
.not-logged-in p {
  margin-bottom: 20px;
  color: #666;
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
</style>
