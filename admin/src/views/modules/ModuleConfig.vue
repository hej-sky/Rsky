<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">{{ moduleName }} - 模块配置</span>
            <span class="card-desc">配置模块的基本信息</span>
          </div>
        </div>
      </template>

      <el-form :model="form" :rules="rules" ref="formRef" label-width="180px" label-position="right">
        <el-divider content-position="left">基本信息</el-divider>

        <el-form-item label="模块名称" prop="name">
          <el-input 
            v-model="form.name" 
            placeholder="请输入模块名称"
            style="width: 400px;"
          />
        </el-form-item>

        <el-form-item label="模块描述" prop="description">
          <el-input 
            v-model="form.description" 
            placeholder="请输入模块描述"
            style="width: 400px;"
          />
        </el-form-item>

        <el-form-item label="作者" prop="author">
          <el-input 
            v-model="form.author" 
            placeholder="请输入作者名称"
            style="width: 400px;"
          />
        </el-form-item>

        <el-form-item label="图标" prop="icon">
          <el-input 
            v-model="form.icon" 
            placeholder="请输入图标名称（Element Plus图标）"
            style="width: 400px;"
          />
        </el-form-item>

        <el-form-item label="排序" prop="sort">
          <el-input 
            v-model.number="form.sort" 
            type="number"
            placeholder="请输入排序数字"
            style="width: 200px;"
          />
        </el-form-item>

        <template v-if="showFrontendConfig">
          <el-divider content-position="left">前端访问配置</el-divider>

          <el-form-item label="前端域名" prop="frontend_domain">
            <el-input 
              v-model="form.frontend_domain" 
              placeholder="请输入前端域名，如 http://localhost:5174"
              style="width: 400px;"
            />
          </el-form-item>

          <el-form-item label="详情页路径" prop="detail_path">
            <el-input 
              v-model="form.detail_path" 
              placeholder="请输入详情页路径，如 /feedback/show/"
              style="width: 400px;"
            />
          </el-form-item>

          <el-form-item label="预览">
            <el-input 
              :value="previewUrl" 
              disabled 
              style="width: 500px;"
              placeholder="预览生成的完整URL"
            />
          </el-form-item>
        </template>

        <el-form-item>
          <el-button type="primary" @click="handleSubmit">保存配置</el-button>
          <el-button @click="handleReset">重置</el-button>
        </el-form-item>
      </el-form>
    </el-card>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { FormInstance, ElMessage } from 'element-plus'
import request from '@/utils/request'

const route = useRoute()

const moduleCode = computed(() => {
  const path = route.path
  const match = path.match(/\/module\/([^/]+)/)
  if (match) {
    return match[1]
  }
  return route.params.code || route.params.moduleCode || ''
})

const showFrontendConfig = computed(() => {
  return moduleCode.value === 'feedback'
})

const moduleName = ref('')

const formRef = ref<FormInstance>()

const form = reactive({
  name: '',
  description: '',
  author: '',
  icon: '',
  sort: 0,
  frontend_domain: 'http://localhost:5174',
  detail_path: '/'
})

const originalForm = reactive({})

const previewUrl = computed(() => {
  return `${form.frontend_domain}${form.detail_path}123`
})

const rules = {
  name: [
    { required: true, message: '请输入模块名称', trigger: 'blur' }
  ],
  description: [
    { required: true, message: '请输入模块描述', trigger: 'blur' }
  ],
  author: [
    { required: true, message: '请输入作者', trigger: 'blur' }
  ],
  icon: [
    { required: true, message: '请输入图标名称', trigger: 'blur' }
  ],
  sort: [
    { required: true, message: '请输入排序', trigger: 'blur' },
    { type: 'number', message: '排序必须为数字', trigger: 'blur' }
  ],
  frontend_domain: [
    { required: false },
    { type: 'url', message: '请输入有效的URL地址', trigger: 'blur' }
  ],
  detail_path: [
    { required: false }
  ]
}

const handleSubmit = async () => {
  if (!formRef.value) return
  
  formRef.value.validate(async (valid) => {
    if (valid) {
      try {
        await request.post(`/module/config/${moduleCode.value}`, form)
        ElMessage.success('配置保存成功')
        Object.assign(originalForm, form)
      } catch (error) {
        ElMessage.error('保存失败')
      }
    }
  })
}

const handleReset = () => {
  if (!formRef.value) return
  formRef.value.resetFields()
  Object.assign(form, originalForm)
}

const loadConfig = async () => {
  try {
    const res = await request.get(`/module/config/${moduleCode.value}`)
    if (res.data) {
      moduleName.value = res.data.name || ''
      form.name = res.data.name || ''
      form.description = res.data.description || ''
      form.author = res.data.author || ''
      form.icon = res.data.icon || ''
      form.sort = res.data.sort || 0
      if (res.data.config) {
        form.frontend_domain = res.data.config.frontend_domain || 'http://localhost:5174'
        form.detail_path = res.data.config.detail_path || '/'
      } else {
        form.frontend_domain = 'http://localhost:5174'
        form.detail_path = '/'
      }
      Object.assign(originalForm, form)
    }
  } catch (error) {
    console.error('加载配置失败:', error)
  }
}

onMounted(() => {
  loadConfig()
})
</script>

<style scoped>
.page {
  padding: 20px;
}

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
  font-size: 18px;
  font-weight: 600;
  color: #303133;
}

.card-desc {
  font-size: 14px;
  color: #909399;
}
</style>