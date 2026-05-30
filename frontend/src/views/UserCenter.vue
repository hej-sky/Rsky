<template>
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
        </div>
      </el-card>

      <el-card v-else>
        <div class="not-logged-in">
          <p>您还未登录</p>
          <el-button type="primary" @click="$router.push('/login')">去登录</el-button>
        </div>
      </el-card>
    </div>

    <el-dialog v-model="dialogVisible" title="编辑资料" width="680px" destroy-on-close>
      <el-form :model="editForm" :rules="editRules" ref="editFormRef" label-width="90px">
        <el-divider content-position="left">基本信息</el-divider>
        <el-row :gutter="16">
          <el-col :span="12">
            <el-form-item label="昵称" prop="nickname">
              <el-input v-model="editForm.nickname" placeholder="请输入昵称" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="真实姓名" prop="realname">
              <el-input v-model="editForm.realname" placeholder="请输入真实姓名" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="16">
          <el-col :span="12">
            <el-form-item label="邮箱" prop="email">
              <el-input v-model="editForm.email" placeholder="请输入邮箱" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="手机号" prop="mobile">
              <el-input v-model="editForm.mobile" placeholder="请输入手机号" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="16">
          <el-col :span="12">
            <el-form-item label="电话" prop="phone">
              <el-input v-model="editForm.phone" placeholder="请输入电话" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="座机" prop="tel">
              <el-input v-model="editForm.tel" placeholder="请输入座机" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="16">
          <el-col :span="12">
            <el-form-item label="性别" prop="gender">
              <el-select v-model="editForm.gender" placeholder="请选择" style="width: 100%">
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
              <el-input v-model="editForm.birthyear" placeholder="如：2000" />
            </el-form-item>
          </el-col>
          <el-col :span="8">
            <el-form-item label="月" prop="birthmonth">
              <el-input v-model="editForm.birthmonth" placeholder="1-12" />
            </el-form-item>
          </el-col>
          <el-col :span="8">
            <el-form-item label="日" prop="birthday">
              <el-input v-model="editForm.birthday" placeholder="1-31" />
            </el-form-item>
          </el-col>
        </el-row>

        <el-divider content-position="left">证件与学籍</el-divider>
        <el-row :gutter="16">
          <el-col :span="12">
            <el-form-item label="身份证号" prop="idcard">
              <el-input v-model="editForm.idcard" placeholder="请输入身份证号" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="学号" prop="studentid">
              <el-input v-model="editForm.studentid" placeholder="请输入学号" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="16">
          <el-col :span="12">
            <el-form-item label="年级" prop="grade">
              <el-input v-model="editForm.grade" placeholder="请输入年级" />
            </el-form-item>
          </el-col>
        </el-row>

        <el-divider content-position="left">地址信息</el-divider>
        <el-row :gutter="16">
          <el-col :span="12">
            <el-form-item label="地址" prop="address">
              <el-input v-model="editForm.address" placeholder="请输入地址" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="邮编" prop="zipcode">
              <el-input v-model="editForm.zipcode" placeholder="请输入邮编" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="16">
          <el-col :span="8">
            <el-form-item label="国籍" prop="nationality">
              <el-input v-model="editForm.nationality" placeholder="请输入国籍" />
            </el-form-item>
          </el-col>
          <el-col :span="8">
            <el-form-item label="省份" prop="resideprovince">
              <el-input v-model="editForm.resideprovince" placeholder="请输入省份" />
            </el-form-item>
          </el-col>
          <el-col :span="8">
            <el-form-item label="城市" prop="residecity">
              <el-input v-model="editForm.residecity" placeholder="请输入城市" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="16">
          <el-col :span="8">
            <el-form-item label="区/县" prop="residedist">
              <el-input v-model="editForm.residedist" placeholder="请输入区/县" />
            </el-form-item>
          </el-col>
        </el-row>

        <el-divider content-position="left">安全设置</el-divider>
        <el-form-item label="新密码" prop="password">
          <el-input v-model="editForm.password" type="password" placeholder="留空则不修改密码" show-password />
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="dialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleUpdate" :loading="updateLoading">保存</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage, type FormInstance, type FormRules } from 'element-plus'
import { useUserStore } from '@/stores/user'

const router = useRouter()
const userStore = useUserStore()
const dialogVisible = ref(false)
const updateLoading = ref(false)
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
  residedist: '',
  password: ''
})

const editRules: FormRules = {
  email: [
    { type: 'email', message: '邮箱格式不正确', trigger: 'blur' }
  ]
}

const editFormRef = ref<FormInstance>()

const openEditDialog = () => {
  const u = userInfo.value as any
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
    residedist: u?.residedist || '',
    password: ''
  })
  dialogVisible.value = true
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

const handleUpdate = async () => {
  await editFormRef.value?.validate(async (valid) => {
    if (valid) {
      updateLoading.value = true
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
        if (editForm.password) data.password = editForm.password

        await userStore.updateUserInfo(data)
        ElMessage.success('更新成功')
        dialogVisible.value = false
        if (userStore.userInfo) {
          userInfo.value = { ...userStore.userInfo }
        }
      } catch (error: any) {
        ElMessage.error(error.message || '更新失败')
      } finally {
        updateLoading.value = false
      }
    }
  })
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
}
.not-logged-in {
  text-align: center;
  padding: 40px;
}
.not-logged-in p {
  margin-bottom: 20px;
  color: #666;
}
</style>
