<template>
  <div class="guestbook-page">
    <header class="header">
      <div class="header-content">
        <h1 class="logo" @click="$router.push('/')">
          <BrandLogo class="logo-icon" :size="30" :alt="siteName" />
          <span class="logo-text">{{ siteName }}</span>
        </h1>
        <nav class="nav">
          <router-link to="/">首页</router-link>
          <router-link to="/content">内容列表</router-link>
          <router-link to="/feedback-list">反馈列表</router-link>
        </nav>
      </div>
    </header>
    <main class="main">
      <div class="breadcrumb-bar">
        <el-breadcrumb separator="/">
          <el-breadcrumb-item :to="{ path: '/' }">首页</el-breadcrumb-item>
          <el-breadcrumb-item>留言板</el-breadcrumb-item>
        </el-breadcrumb>
      </div>
      <el-row :gutter="24">
        <el-col :xs="24" :sm="16">
          <el-card class="form-card">
            <template #header>
              <span class="card-title">提交留言</span>
            </template>
            <el-form :model="form" :rules="rules" ref="formRef" label-width="80px">
              <el-form-item label="姓名" prop="name">
                <el-input v-model="form.name" placeholder="请输入您的姓名" />
              </el-form-item>
              <el-row :gutter="16">
                <el-col :span="12">
                  <el-form-item label="邮箱" prop="email">
                    <el-input v-model="form.email" placeholder="请输入邮箱" />
                  </el-form-item>
                </el-col>
                <el-col :span="12">
                  <el-form-item label="电话" prop="mobile">
                    <el-input v-model="form.mobile" placeholder="请输入电话" />
                  </el-form-item>
                </el-col>
              </el-row>
              <el-form-item label="主题" prop="title">
                <el-input v-model="form.title" placeholder="请输入留言主题" />
              </el-form-item>
              <el-form-item label="内容" prop="bookmsg">
                <el-input v-model="form.bookmsg" type="textarea" :rows="5" placeholder="请输入留言内容" />
              </el-form-item>
              <el-form-item>
                <el-button type="primary" @click="handleSubmit" :loading="submitting">提交留言</el-button>
                <el-button @click="resetForm">重置</el-button>
              </el-form-item>
            </el-form>
          </el-card>
          <el-card class="list-card">
            <template #header>
              <span class="card-title">留言列表</span>
            </template>
            <div v-loading="loading">
              <el-result v-if="moduleUninstalled" icon="warning" title="模块已卸载" sub-title="留言管理模块已被管理员卸载，此功能暂时不可用。">
                <template #extra>
                  <el-button type="primary" @click="$router.push('/')">返回首页</el-button>
                </template>
              </el-result>
              <template v-else>
                <div class="guestbook-list">
                  <div class="guestbook-item" v-for="item in guestbookList" :key="item.id">
                    <div class="item-header">
                      <span class="item-name">{{ item.name || '匿名' }}</span>
                      <span class="item-time">{{ formatTime(item.booktime) }}</span>
                    </div>
                    <div class="item-title" v-if="item.title">{{ item.title }}</div>
                    <div class="item-content">{{ item.bookmsg }}</div>
                    <div class="item-reply" v-if="item.reply">
                      <span class="reply-label">管理员回复：</span>
                      {{ item.reply }}
                    </div>
                  </div>
                  <el-empty v-if="!loading && guestbookList.length === 0" description="暂无留言" />
                </div>
                <div class="pagination-area" v-if="total > pageSize">
                  <el-pagination
                    v-model:current-page="currentPage"
                    :page-size="pageSize"
                    :total="total"
                    layout="prev, pager, next"
                    @current-change="loadList"
                  />
                </div>
              </template>
            </div>
          </el-card>
        </el-col>
        <el-col :xs="24" :sm="8">
          <el-card class="tips-card">
            <template #header><span class="card-title">留言须知</span></template>
            <div class="tips-content">
              <p>1. 请文明留言，遵守相关法律法规</p>
              <p>2. 留言提交后需管理员审核后才会显示</p>
              <p>3. 带有 * 号的为必填项</p>
              <p>4. 管理员会尽快回复您的留言</p>
            </div>
          </el-card>
        </el-col>
      </el-row>
    </main>
    <footer class="footer">
      <p>&copy; {{ new Date().getFullYear() }} {{ siteName }}</p>
    </footer>
  </div>
</template>

<script setup lang="ts">
import BrandLogo from '@/components/BrandLogo.vue'
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, type FormInstance, type FormRules } from 'element-plus'
import request from '@/utils/request'

const siteName = ref('RskyCMS')
const guestbookList = ref<any[]>([])
const loading = ref(false)
const submitting = ref(false)
const total = ref(0)
const currentPage = ref(1)
const pageSize = ref(10)
const formRef = ref<FormInstance>()
const moduleUninstalled = ref(false)

const form = reactive({
  name: '',
  email: '',
  mobile: '',
  title: '',
  bookmsg: ''
})

const rules: FormRules = {
  name: [{ required: true, message: '请输入姓名', trigger: 'blur' }],
  bookmsg: [{ required: true, message: '请输入留言内容', trigger: 'blur' }]
}

const formatTime = (timestamp: number) => {
  if (!timestamp) return ''
  return new Date(timestamp * 1000).toLocaleDateString()
}

const loadList = async () => {
  loading.value = true
  moduleUninstalled.value = false
  try {
    const res = await request.get('/guestbook/frontList', {
      params: { page: currentPage.value, limit: pageSize.value }
    })
    guestbookList.value = res.data.list || []
    total.value = res.data.total || 0
  } catch (error: any) {
    console.error('加载留言列表失败:', error)
    guestbookList.value = []
    if (error?.response?.status === 403) {
      moduleUninstalled.value = true
      ElMessage.error('留言模块未安装或未启用')
    } else {
      ElMessage.error('加载留言列表失败')
    }
  }
  loading.value = false
}

const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (valid) {
      submitting.value = true
      try {
        await request.post('/guestbook/add', form)
        ElMessage.success('留言提交成功，等待管理员审核')
        resetForm()
        loadList()
      } catch (error: any) {
        if (error?.response?.status === 403) {
          ElMessage.error('留言模块未安装或未启用')
        } else {
          ElMessage.error('提交失败，请稍后重试')
        }
      }
      submitting.value = false
    }
  })
}

const resetForm = () => {
  formRef.value?.resetFields()
}

onMounted(() => {
  loadList()
})
</script>

<style scoped>
.guestbook-page {
  min-height: 100%;
  display: flex;
  flex-direction: column;
  background-color: #f5f7fa;
}

.header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  padding: 0 20px;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
}

.header-content {
  max-width: 1200px;
  margin: 0 auto;
  height: 64px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.logo-icon {
  border-radius: 7px;
}

.logo {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  margin: 0;
  font-size: 24px;
  font-weight: 700;
  cursor: pointer;
}

.nav a {
  color: rgba(255, 255, 255, 0.85);
  text-decoration: none;
  padding: 8px 14px;
  border-radius: 6px;
  font-size: 15px;
  transition: all 0.2s ease;
}

.nav a:hover {
  color: #fff;
  background-color: rgba(255, 255, 255, 0.15);
}

.main {
  flex: 1;
  max-width: 1200px;
  margin: 0 auto;
  padding: 24px 20px;
  width: 100%;
}

.breadcrumb-bar {
  margin-bottom: 20px;
}

.card-title {
  font-weight: 600;
  font-size: 16px;
}

.form-card {
  margin-bottom: 24px;
}

.list-card {
  margin-bottom: 24px;
}

.guestbook-item {
  padding: 16px;
  border-bottom: 1px solid #f0f0f0;
}

.guestbook-item:last-child {
  border-bottom: none;
}

.item-header {
  display: flex;
  justify-content: space-between;
  margin-bottom: 8px;
}

.item-name {
  font-weight: 600;
  color: #303133;
  font-size: 15px;
}

.item-time {
  color: #c0c4cc;
  font-size: 13px;
}

.item-title {
  font-weight: 500;
  color: #303133;
  margin-bottom: 6px;
}

.item-content {
  color: #606266;
  font-size: 14px;
  line-height: 1.6;
}

.item-reply {
  margin-top: 10px;
  padding: 10px 14px;
  background: #f0f9eb;
  border-radius: 6px;
  font-size: 14px;
  color: #67c23a;
}

.reply-label {
  font-weight: 600;
}

.tips-card {
  margin-bottom: 16px;
}

.tips-content p {
  font-size: 14px;
  color: #606266;
  margin-bottom: 8px;
  line-height: 1.6;
}

.pagination-area {
  display: flex;
  justify-content: center;
  margin-top: 20px;
}

.footer {
  background: #1a1a2e;
  color: rgba(255, 255, 255, 0.6);
  text-align: center;
  padding: 24px;
}

.footer p {
  margin: 0;
  font-size: 14px;
}
</style>
